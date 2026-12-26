<?php

declare(strict_types=1);

namespace Modules\Activity\Actions\Audit;

use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;

/**
 * Testa di una catena di hash sulle righe di un registro di audit: rende evidente ogni alterazione o cancellazione
 * (art. 8.1 lettera d Norme Tecniche, quaeris-tv/base_quaeris_fila5#327).
 *
 * Non impedisce di scrivere sulla tabella: lo fa vedere. Ogni riga entra nella catena con un HMAC-SHA256 che include la
 * testa precedente, quindi cambiare, togliere o inserire una riga dentro un tratto gia' ancorato cambia la testa. Chi
 * ha accesso al database ma non alla chiave non puo' ricalcolare una catena valida. L'impedimento vero (revocare
 * UPDATE e DELETE all'utente applicativo sulla tabella) e' un permesso del database, quindi dell'hosting.
 *
 * Funzione pura: le righe arrivano dal chiamante (lettura in ordine di id crescente) e la testa ancorata si conserva
 * fuori dal database applicativo. Chi custodisce la chiave, dove si ancora la testa e con quale cadenza e' una
 * decisione di sicurezza, non del codice: senza chiave di almeno 32 caratteri l'Action non calcola niente.
 *
 * `$anchor` e' la coppia (numero di righe, testa) registrata in precedenza: la catena si ricalcola sulle prime
 * `count` righe e si confronta. Meno righe di `count` vale come cancellazione. Le righe aggiunte dopo l'ancora non la
 * invalidano: un registro cresce.
 */
final class GetAuditChainHeadByRowsAction
{
    use QueueableAction;

    public const int MIN_KEY_LENGTH = 32;

    private const string CHAIN_LABEL = 'audit-chain-v1';

    /**
     * @param  iterable<mixed>  $rows  righe in ordine di `id` crescente; ogni riga e' un array con chiave `id` intera
     * @param  array{count: int, head: string}|null  $anchor
     * @return array{ready: bool, count: int, head: string|null, intact: bool|null, blockers: list<string>}
     */
    public function execute(iterable $rows, string $key, ?array $anchor = null): array
    {
        $blockers = [];
        if (\strlen($key) < self::MIN_KEY_LENGTH) {
            $blockers[] = 'key_missing_or_short';
        }
        if ($anchor !== null && ($anchor['count'] < 1 || $anchor['head'] === '')) {
            $blockers[] = 'anchor_malformed';
        }
        if ($blockers !== []) {
            return $this->notReady($blockers);
        }

        $head = hash_hmac('sha256', self::CHAIN_LABEL, $key);
        $count = 0;
        $anchoredHead = null;
        $previousId = null;

        foreach ($rows as $row) {
            $id = \is_array($row) ? ($row['id'] ?? null) : null;
            if (! \is_array($row) || ! \is_int($id)) {
                return $this->notReady(['row_without_integer_id']);
            }
            if ($previousId !== null && $id <= $previousId) {
                return $this->notReady(['rows_not_in_increasing_id_order']);
            }
            $previousId = $id;

            $head = hash_hmac('sha256', $head."\n".json_encode(self::canonical($row)), $key);
            $count++;
            if ($anchor !== null && $count === $anchor['count']) {
                $anchoredHead = $head;
            }
        }

        return [
            'ready' => true,
            'count' => $count,
            'head' => $head,
            'intact' => $anchor === null ? null : ($anchoredHead !== null && hash_equals($anchor['head'], $anchoredHead)),
            'blockers' => [],
        ];
    }

    /**
     * Le chiavi degli oggetti si ordinano (a ogni livello): la stessa riga con le proprieta' in altro ordine ha la stessa
     * impronta; l'ordine degli elementi di una lista conta, quindi resta.
     */
    private static function canonical(mixed $value): mixed
    {
        if (! \is_array($value)) {
            return $value;
        }

        $normalized = array_map(self::canonical(...), $value);
        if (! array_is_list($normalized)) {
            ksort($normalized);
        }

        return $normalized;
    }

    /**
     * @param  list<string>  $blockers
     * @return array{ready: bool, count: int, head: string|null, intact: bool|null, blockers: list<string>}
     */
    private function notReady(array $blockers): array
    {
        return ['ready' => false, 'count' => 0, 'head' => null, 'intact' => null, 'blockers' => $blockers];
    }
}
