<?php

declare(strict_types=1);

namespace Modules\Xot\Datas;

use Spatie\LaravelData\Data;

/**
 * Un dump di database dentro un archivio di spatie/laravel-backup (module_quaeris_fila5#169).
 *
 * @phpstan-consistent-constructor
 */
final class BackupDumpData extends Data
{
    /**
     * @param  'gzip'|'plain'|'unknown'  $format
     *
     * @phpstan-consistent-constructor
     */
    public function __construct(
        public readonly string $entry,
        public readonly string $database,
        public readonly string $format,
        public readonly ?string $problem = null,
    ) {
    }

    public function isUsable(): bool
    {
        return $this->problem === null;
    }
}
