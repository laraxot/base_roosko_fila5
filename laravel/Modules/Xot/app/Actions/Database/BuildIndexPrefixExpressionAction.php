<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Database;

use Illuminate\Database\Connection;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Espressione con prefissi (`provider(100), provider_id(100)`) per un indice che supera la lunghezza massima
 * della chiave del motore MySQL/MariaDB; null quando l'indice normale entra nel limite.
 *
 * Perche': su MyISAM la chiave arriva a 1000 byte, su InnoDB a 3072. Due `varchar(191)` utf8mb4 fanno 1528 byte:
 * `add_query_supporting_indexes` falliva con SQLSTATE 1071 su `socialite_users` (MyISAM) e bloccava `migrate`.
 * Un prefisso tiene l'indice utile per l'uguaglianza (l'uso reale: provider + provider_id) senza cambiare
 * le colonne. Story Xot 0387.
 */
class BuildIndexPrefixExpressionAction
{
    use QueueableAction;

    private const int MYISAM_MAX_KEY_BYTES = 1000;

    private const int INNODB_MAX_KEY_BYTES = 3072;

    /** Byte stimati per una colonna non testuale (bigint, datetime, ...). */
    private const int NON_STRING_COLUMN_BYTES = 8;

    /**
     * @param  list<string>  $columns
     */
    public function execute(Connection $connection, string $table, array $columns): ?string
    {
        if (! in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            return null;
        }

        $limit = $this->maxKeyBytes($connection, $table);
        $definitions = $this->columnDefinitions($connection, $table);

        $stringColumns = [];
        $fixedBytes = 0;
        $totalBytes = 0;
        foreach ($columns as $column) {
            $definition = $definitions[$column] ?? null;
            $length = $definition === null ? null : $this->stringLength($definition['type']);
            if ($definition === null || $length === null) {
                $fixedBytes += self::NON_STRING_COLUMN_BYTES;
                $totalBytes += self::NON_STRING_COLUMN_BYTES;

                continue;
            }

            $bytesPerChar = $this->bytesPerChar($definition['collation']);
            $stringColumns[$column] = [
                'length' => $length,
                'bytes' => $bytesPerChar,
            ];
            $totalBytes += $length * $bytesPerChar;
        }

        if ($totalBytes <= $limit || $stringColumns === []) {
            return null;
        }

        $parts = [];
        $budgetPerColumn = intdiv($limit - $fixedBytes, count($stringColumns));
        foreach ($columns as $column) {
            $info = $stringColumns[$column] ?? null;
            $quoted = '`'.str_replace('`', '``', $column).'`';
            if ($info === null) {
                $parts[] = $quoted;

                continue;
            }

            $prefix = max(1, min($info['length'], intdiv($budgetPerColumn, $info['bytes'])));
            $parts[] = $quoted.'('.$prefix.')';
        }

        return implode(', ', $parts);
    }

    private function maxKeyBytes(Connection $connection, string $table): int
    {
        $row = $connection->selectOne(
            'select engine from information_schema.tables where table_schema = database() and table_name = ?',
            [$connection->getTablePrefix().$table]
        );
        $engine = is_object($row) && isset($row->engine) && is_string($row->engine) ? $row->engine : '';

        return strtolower($engine) === 'myisam' ? self::MYISAM_MAX_KEY_BYTES : self::INNODB_MAX_KEY_BYTES;
    }

    /**
     * @return array<string, array{type: string, collation: string|null}>
     */
    private function columnDefinitions(Connection $connection, string $table): array
    {
        $definitions = [];
        foreach ($connection->getSchemaBuilder()->getColumns($table) as $column) {
            $definitions[$column['name']] = [
                'type' => $column['type'],
                'collation' => $column['collation'],
            ];
        }

        return $definitions;
    }

    private function stringLength(string $type): ?int
    {
        if (preg_match('/^(?:var)?char\((\d+)\)/i', $type, $matches) !== 1 || ! isset($matches[1])) {
            return null;
        }

        return (int) $matches[1];
    }

    private function bytesPerChar(?string $collation): int
    {
        $collation = strtolower($collation ?? '');

        return match (true) {
            str_starts_with($collation, 'latin1'), str_starts_with($collation, 'ascii'), str_starts_with($collation, 'binary') => 1,
            str_starts_with($collation, 'utf8mb3'), str_starts_with($collation, 'utf8_') => 3,
            default => 4,
        };
    }
}
