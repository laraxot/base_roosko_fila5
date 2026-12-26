<?php

declare(strict_types=1);

namespace Modules\User\Actions\Login;

use Carbon\CarbonImmutable;
use InvalidArgumentException;
use Modules\User\Actions\Login\Concerns\GetLoginLogQuery;
use Modules\Xot\Contracts\UserContract;

/**
 * Serie storica degli accessi da authentication_logs.
 *
 * Laravel Pulse aggrega al massimo 7 giorni (DatabaseStorage::store()
 * scarta le entry piu' vecchie e trim() purge gli aggregati): per
 * orizzonti superiori la sorgente di verita' resta authentication_logs.
 * Vengono conteggiate tutte le righe con timestamp valorizzato, anche
 * login_successful = false, in parita' con il backfill Pulse e con
 * GetLoginStatsAction ("tutto AuthenticationLog").
 *
 * I bucket sono calcolati sul timestamp naive della colonna configurata,
 * nel fuso di monitoraggio (di difetto quello applicativo, lo stesso con
 * cui le righe sono scritte): assumere UTC tagliava fuori le prime ore
 * del giorno locale (quarto giro, module_quaeris_fila5#165).
 * La serie e' ristretta al visualizzatore come ogni altra lettura del
 * registro (REQ-27, module_quaeris_fila5#165): senza utente autenticato
 * e' vuota, non globale.
 *
 * @see docs/contracts/registro-accessi.md
 *
 * @contract docs/contracts/registro-accessi.md
 */
final class GetLoginHistoryAction
{
    use GetLoginLogQuery;

    private const int MAX_BUCKETS = 5000;

    /**
     * @return array{labels: list<string>, data: list<int>}
     */
    public function execute(
        ?CarbonImmutable $since = null,
        string $granularity = 'day',
        ?UserContract $viewer = null,
    ): array {
        if (! in_array($granularity, ['hour', 'day', 'month'], true)) {
            throw new InvalidArgumentException(
                "Invalid granularity [{$granularity}]: hour|day|month."
            );
        }

        $column = $this->loginLogColumn();
        $timezone = $this->loginMonitoringTimezone();

        $query = $this->authenticationLogQuery($viewer);

        if ($since === null) {
            // Una data zero legacy non e' il primo accesso: da li'
            // la serie chiedeva migliaia di bucket e lanciava
            // invece di partire dal primo accesso credibile
            // (quindicesimo giro #165).
            $oldest = (clone $query)->where($column, '>=', '1000-01-01 00:00:00')->min($column);

            if (! is_string($oldest)) {
                return ['labels' => [], 'data' => []];
            }

            $since = CarbonImmutable::parse($oldest, $timezone)
                ->startOfDay();

            if ($granularity === 'hour') {
                $since = $since->startOfHour();
            }
        }

        // Chi chiama puo' passare l'inizio in un altro fuso (il widget
        // Pulse lo passa in UTC): si porta nella scala della colonna prima
        // di confrontarlo come stringa naive.
        $since = $since->setTimezone($timezone);
        $end = CarbonImmutable::now($timezone);

        // ponytail: scansione in PHP; authentication_logs e' nell'ordine di
        // 10^3-10^5 righe. Se cresce, spostare l'aggregazione in SQL.
        $bucketLength = match ($granularity) {
            'month' => 7,
            'hour' => 13,
            default => 10,
        };

        $counts = [];

        // toBase(): evita il cast datetime del modello e legge le stringhe
        // SQL grezze, cosi' substr() produce bucket coerenti.
        $timestamps = $query
            ->toBase()
            ->where($column, '>=', $since->toDateTimeString())
            ->where($column, '<=', $end->toDateTimeString())
            ->pluck($column);

        foreach ($timestamps as $timestamp) {
            if (! is_string($timestamp)) {
                continue;
            }

            $bucket = substr($timestamp, 0, $bucketLength);
            $counts[$bucket] = ($counts[$bucket] ?? 0) + 1;
        }

        $cursor = match ($granularity) {
            'month' => $since->startOfMonth(),
            'hour' => $since->startOfHour(),
            default => $since->startOfDay(),
        };

        $labels = [];
        $data = [];
        $bucketCount = 0;

        while ($cursor->lessThanOrEqualTo($end)) {
            if (++$bucketCount > self::MAX_BUCKETS) {
                throw new InvalidArgumentException(
                    'History too long for day granularity: use month.'
                );
            }

            $key = match ($granularity) {
                'month' => $cursor->format('Y-m'),
                'hour' => $cursor->format('Y-m-d H'),
                default => $cursor->format('Y-m-d'),
            };

            $labels[] = match ($granularity) {
                'month' => $cursor->format('m/Y'),
                'hour' => $cursor->format('d/m H:00'),
                default => $cursor->format('d/m/y'),
            };
            $data[] = $counts[$key] ?? 0;

            $cursor = match ($granularity) {
                'month' => $cursor->addMonth(),
                'hour' => $cursor->addHour(),
                default => $cursor->addDay(),
            };
        }

        return ['labels' => $labels, 'data' => $data];
    }
}
