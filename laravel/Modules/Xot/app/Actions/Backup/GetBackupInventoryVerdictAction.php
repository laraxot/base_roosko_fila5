<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Backup;

use DateTimeImmutable;
use DateTimeZone;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * Verdetto sull'inventario dei backup giornalieri conservati 24 mesi
 * (quaeris-tv/base_quaeris_fila5#1189), pura: riceve l'inventario dichiarato
 * e i parametri approvati, non legge dischi ne' bucket e non cancella nulla.
 *
 * La configurazione del backup e il suo controllo di coerenza esistono gia'
 * (config/backup.php, BackupConfigurationCheck): qui si verifica
 * l'inventario reale dichiarato contro gli AC dell'issue:
 *
 * - un backup per ogni giorno di calendario nel fuso dichiarato, dalla
 *   piu' recente fra inizio del servizio e 24 mesi fa fino a ieri (il
 *   backup di oggi lo dimostra l'eta' dell'ultimo, entro le 24 ore di RPO);
 * - ogni backup conservato cifrato, immutabile, in una regione UE
 *   approvata, con checksum, dimensione positiva e dominio di guasto
 *   dichiarato;
 * - copie attese in domini di guasto distinti sull'ultimo giorno;
 * - backup piu' vecchi di 24 mesi elencati come cancellabili, mai
 *   cancellati da qui e mai conteggiati come copertura.
 *
 * Fail-closed sui parametri non approvati: regioni UE approvate, numero di
 * copie attese, fuso e inizio del servizio arrivano come input; `null`
 * blocca il verdetto invece di inventare un valore. Senza inizio del
 * servizio un inventario corto non distingue «servizio giovane» da «backup
 * cancellati prima dei 24 mesi». `retention_24_months_proven` resta falso
 * finche' il servizio non ha 24 mesi di inventario completo: la politica
 * di conservazione si puo' rispettare da subito, la prova dei 24 mesi no.
 */
final class GetBackupInventoryVerdictAction
{
    use QueueableAction;

    private const int RETENTION_MONTHS = 24;

    private const int MAX_AGE_HOURS = 24;

    /**
     * @param  list<array{id: string, created_at: ?DateTimeImmutable, region: ?string, encrypted: ?bool, immutable: ?bool, checksum: ?string, size_bytes: ?int, storage_domain: ?string}>  $entries
     * @param  ?list<string>  $approvedEuRegions
     * @return array{ok: bool, retention_24_months_proven: bool, entry_count: int, newest_at: ?DateTimeImmutable, oldest_at: ?DateTimeImmutable, retention_cutoff: ?DateTimeImmutable, missing_days: list<string>, deletion_eligible_ids: list<string>, problems: list<string>}
     */
    public function execute(
        DateTimeImmutable $asOf,
        ?string $timezone,
        ?DateTimeImmutable $serviceStartedAt,
        array $entries,
        ?array $approvedEuRegions,
        ?int $expectedCopies,
    ): array {
        $problems = [];

        $tz = null;
        if ($timezone === null || trim($timezone) === '') {
            $problems[] = 'Manca il fuso orario dell\'inventario: il giorno di calendario del backup giornaliero non si indovina.';
        } else {
            try {
                $tz = new DateTimeZone($timezone);
            } catch (Throwable) {
                $problems[] = 'Il fuso orario dell\'inventario non e\' valido.';
            }
        }

        if ($serviceStartedAt === null) {
            $problems[] = 'Manca la data di inizio del servizio: un inventario corto non distingue servizio giovane da conservazione violata.';
        } elseif ($serviceStartedAt->getTimestamp() > $asOf->getTimestamp()) {
            $problems[] = 'L\'inizio del servizio risulta nel futuro rispetto alla verifica.';
        }

        $regions = [];
        if ($approvedEuRegions === null || $approvedEuRegions === []) {
            $problems[] = 'Mancano le regioni UE approvate: la collocazione dei backup non e\' valutabile.';
        } else {
            // Onda IB (#1189): regioni a mappa, recapito/host/segreto/
            // telefono/degenere o duplicate per separatore non sono
            // l'elenco UE approvato dichiarato.
            if (! array_is_list($approvedEuRegions)) {
                $problems[] = 'Le regioni UE approvate non sono una lista dichiarata.';
            }
            foreach ($approvedEuRegions as $region) {
                if (! \is_string($region) || ! $this->isDeclaredCode(trim($region))
                    || isset($regions[$this->compact(trim($region))])) {
                    $problems[] = 'Regione UE approvata non dichiarata come codice opaco o duplicata.';

                    continue;
                }
                $regions[$this->compact(trim($region))] = true;
            }
            if ($regions === []) {
                $problems[] = 'Le regioni UE approvate dichiarate non contengono nessun valore valido.';
            }
        }

        if ($expectedCopies === null) {
            $problems[] = 'Manca il numero approvato di copie in domini di guasto distinti.';
        } elseif ($expectedCopies < 1) {
            $problems[] = 'Il numero atteso di copie deve essere almeno uno.';
        }

        if ($entries === []) {
            $problems[] = 'Inventario vuoto: nessun backup giornaliero e\' dimostrato.';
        }
        // Onda IB (#1189): voci a mappa non sono l'inventario dichiarato.
        if (! array_is_list($entries)) {
            $problems[] = 'Inventario backup non dichiarato come lista.';
        }

        if ($tz === null || $serviceStartedAt === null) {
            return $this->result(false, false, \count($entries), null, null, null, [], [], $problems);
        }

        $asOfLocal = $asOf->setTimezone($tz);
        $cutoff = $this->minusMonths($asOfLocal, self::RETENTION_MONTHS);
        $serviceDay = $this->dayStart($serviceStartedAt->setTimezone($tz), $tz);
        $coverageStart = $serviceDay->getTimestamp() > $cutoff->getTimestamp() ? $serviceDay : $cutoff;
        $expectedUntil = $this->dayStart($asOfLocal, $tz)->modify('-1 day');

        $seenIds = [];
        $checksumDay = [];
        $presentDays = [];
        $deletionEligible = [];
        $newest = null;
        $oldest = null;
        $newestDayDomains = [];

        foreach ($entries as $entry) {
            $id = isset($entry['id']) && \is_string($entry['id']) ? trim($entry['id']) : '';
            // Onda IB (#1189): id recapito/host/segreto/telefono/
            // degenere non traccia nessun backup e non si riecheggia
            // nei problemi; duplicato per separatore e' lo stesso id.
            $label = $id !== '' && $this->isDeclaredCode($id) ? $id : '(id non opaco)';
            if (array_diff(array_keys($entry), ['id', 'created_at', 'region', 'encrypted', 'immutable', 'checksum', 'size_bytes', 'storage_domain']) !== []) {
                $problems[] = sprintf('Backup %s con campi fuori contratto in inventario.', $label);
            }
            if ($id === '') {
                $problems[] = 'Una voce di inventario non ha id: non e\' tracciabile.';
            } elseif (! $this->isDeclaredCode($id)) {
                $problems[] = 'Id di backup non dichiarato come codice opaco in inventario.';
            } elseif (isset($seenIds[$this->compact($id)])) {
                // Swarm10-C (#1189): id riscritto con maiuscole diverse
                // e' lo stesso backup, non una copia in piu'.
                $problems[] = sprintf('Id di backup duplicato in inventario: %s.', $id);
            } else {
                $seenIds[$this->compact($id)] = true;
            }

            $createdAt = $entry['created_at'];
            if (! $createdAt instanceof DateTimeImmutable) {
                $problems[] = sprintf('Backup %s senza timestamp di creazione: non dimostra ne\' cadenza ne\' conservazione.', $label);

                continue;
            }
            if ($createdAt->getTimestamp() > $asOf->getTimestamp()) {
                $problems[] = sprintf('Backup %s datato nel futuro rispetto alla verifica.', $label);

                continue;
            }

            if ($newest === null || $createdAt->getTimestamp() > $newest->getTimestamp()) {
                $newest = $createdAt;
            }
            if ($oldest === null || $createdAt->getTimestamp() < $oldest->getTimestamp()) {
                $oldest = $createdAt;
            }

            $createdDay = $this->dayStart($createdAt->setTimezone($tz), $tz);
            if ($createdDay->getTimestamp() < $cutoff->getTimestamp()) {
                // Oltre i 24 mesi: cancellabile, non copertura e non
                // soggetto ai controlli di conservazione.
                if ($id !== '' && $this->isDeclaredCode($id)) {
                    $deletionEligible[] = $id;
                }

                continue;
            }

            $presentDays[$createdDay->format('Y-m-d')] = true;

            $region = isset($entry['region']) && \is_string($entry['region']) ? trim($entry['region']) : '';
            if ($region === '' || ! $this->isDeclaredCode($region) || ! isset($regions[$this->compact($region)])) {
                $problems[] = sprintf('Backup %s fuori dalle regioni UE approvate o senza regione dichiarata.', $label);
            }
            if (($entry['encrypted']) !== true) {
                $problems[] = sprintf('Backup %s non risulta cifrato.', $label);
            }
            if (($entry['immutable']) !== true) {
                $problems[] = sprintf('Backup %s non risulta immutabile.', $label);
            }
            // #1189 swarm12-h: checksum/dominio segnaposto non provano
            // integrita' ne' separazione dei domini di guasto.
            if (! isset($entry['checksum']) || ! \is_string($entry['checksum']) || trim($entry['checksum']) === ''
                || ! $this->isDeclaredCode(trim($entry['checksum']))
                || preg_match('/da[-_ ]compilare|segnaposto|placeholder|\\bTODO\\b|^x{3,}$/i', trim($entry['checksum'])) === 1) {
                $problems[] = sprintf('Backup %s senza checksum dichiarato.', $label);
            } else {
                // Onda G2 (#1189): stesso checksum in giorni diversi e'
                // la stessa copia ridatata, non un backup giornaliero
                // nuovo. Copie dello stesso giorno restano lecite.
                // Swarm10-C (#1189): checksum esadecimale con maiuscole
                // diverse e' la stessa copia ridatata.
                // Onda IB (#1189): checksum duplicato per separatore
                // in giorni diversi e' la stessa copia ridatata.
                $checksum = $this->compact(trim($entry['checksum']));
                $day = $createdDay->format('Y-m-d');
                if (isset($checksumDay[$checksum]) && $checksumDay[$checksum] !== $day) {
                    $problems[] = sprintf('Backup %s con checksum gia visto il %s: copia ridatata, non backup del giorno.', $label, $checksumDay[$checksum]);
                } else {
                    $checksumDay[$checksum] = $day;
                }
            }
            if (! isset($entry['size_bytes']) || ! \is_int($entry['size_bytes']) || $entry['size_bytes'] <= 0) {
                $problems[] = sprintf('Backup %s senza dimensione positiva dichiarata.', $label);
            }
            if (! isset($entry['storage_domain']) || ! \is_string($entry['storage_domain']) || trim($entry['storage_domain']) === ''
                || ! $this->isDeclaredCode(trim($entry['storage_domain']))
                || preg_match('/da[-_ ]compilare|segnaposto|placeholder|\\bTODO\\b|^x{3,}$/i', trim($entry['storage_domain'])) === 1) {
                $problems[] = sprintf('Backup %s senza dominio di guasto dichiarato.', $label);
            }
        }

        // Copie in domini distinti sull'ultimo giorno con backup.
        if ($newest !== null && $expectedCopies !== null && $expectedCopies >= 1) {
            $newestDay = $this->dayStart($newest->setTimezone($tz), $tz)->format('Y-m-d');
            foreach ($entries as $entry) {
                $createdAt = $entry['created_at'];
                if ($createdAt instanceof DateTimeImmutable
                    && $createdAt->getTimestamp() <= $asOf->getTimestamp()
                    && $this->dayStart($createdAt->setTimezone($tz), $tz)->format('Y-m-d') === $newestDay
                    && isset($entry['storage_domain']) && \is_string($entry['storage_domain'])
                    && trim($entry['storage_domain']) !== ''
                    // #1189 swarm12-h: una copia non cifrata/immutabile o
                    // senza checksum/dimensione non e' una copia attesa.
                    && $entry['encrypted'] === true
                    && $entry['immutable'] === true
                    && isset($entry['checksum']) && \is_string($entry['checksum']) && $this->isDeclaredCode(trim($entry['checksum']))
                    && $this->isDeclaredCode(trim($entry['storage_domain']))
                    && isset($entry['size_bytes']) && \is_int($entry['size_bytes']) && $entry['size_bytes'] > 0) {
                    // Swarm10-C (#1189): dominio di guasto riscritto con
                    // maiuscole diverse non e' un secondo dominio.
                    // Onda IB (#1189): nemmeno riscritto per separatore.
                    $newestDayDomains[$this->compact(trim($entry['storage_domain']))] = true;
                }
            }
            if (\count($newestDayDomains) < $expectedCopies) {
                $problems[] = sprintf(
                    'Ultimo giorno con backup: %d domini di guasto distinti, attesi %d.',
                    \count($newestDayDomains),
                    $expectedCopies,
                );
            }
        }

        if ($newest === null) {
            $problems[] = 'Nessun backup valido in inventario: RPO di 24 ore non dimostrato.';
        } elseif ($asOf->getTimestamp() - $newest->getTimestamp() > self::MAX_AGE_HOURS * 3600) {
            $problems[] = 'Ultimo backup oltre le 24 ore: cadenza giornaliera e RPO non dimostrati.';
        }

        $missingDays = [];
        $cursor = $coverageStart;
        while ($cursor->getTimestamp() <= $expectedUntil->getTimestamp()) {
            $day = $cursor->format('Y-m-d');
            if (! isset($presentDays[$day])) {
                $missingDays[] = $day;
            }
            $cursor = $cursor->modify('+1 day');
        }
        if ($missingDays !== []) {
            $problems[] = sprintf(
                'Giorni senza backup giornaliero nel periodo di conservazione: %d (primo: %s).',
                \count($missingDays),
                $missingDays[0],
            );
        }

        $ok = $problems === [];
        $retentionProven = $ok && $serviceDay->getTimestamp() <= $cutoff->getTimestamp();

        return $this->result($ok, $retentionProven, \count($entries), $newest, $oldest, $cutoff, $missingDays, $deletionEligible, $problems);
    }

    /** Codice dichiarato vero: token opaco, mai recapito/host/segreto/telefono/degenere. */
    private function isDeclaredCode(string $code): bool
    {
        $compact = $this->compact($code);

        return preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]*$/', $code) === 1
            && ! \in_array($compact, ['none', 'null', 'latest', 'current', 'na', 'nd', 'todo', 'tbd', 'placeholder', 'segnaposto', 'dacompilare', 'readyforapproval'], true)
            && preg_match('/^(.)\1{2,}$/', $code) !== 1
            && preg_match('/\A\d{7,}\z/', $code) !== 1
            && preg_match('/(?:[a-z0-9-]+\.)+(?:test|example|invalid|internal|local|org|com|net|it)\z/i', $code) !== 1;
    }

    /** Forma compatta per duplicati: maiuscole e separatori non creano un valore distinto. */
    private function compact(string $value): string
    {
        return preg_replace('/[^a-z0-9]+/', '', mb_strtolower($value));
    }

    /** Stesso giorno di calendario N mesi prima, con clamp a fine mese. */
    private function minusMonths(DateTimeImmutable $instant, int $months): DateTimeImmutable
    {
        $tz = $instant->getTimezone();
        $year = (int) $instant->format('Y');
        $month = (int) $instant->format('m') - $months;
        while ($month <= 0) {
            $month += 12;
            $year--;
        }
        $first = new SafeDateTimeImmutable(sprintf('%04d-%02d-01 00:00:00', $year, $month), $tz);
        $day = min((int) $instant->format('d'), (int) $first->format('t'));

        return new SafeDateTimeImmutable(sprintf('%04d-%02d-%02d 00:00:00', $year, $month, $day), $tz);
    }

    private function dayStart(DateTimeImmutable $instant, DateTimeZone $tz): DateTimeImmutable
    {
        return new SafeDateTimeImmutable($instant->setTimezone($tz)->format('Y-m-d 00:00:00'), $tz);
    }

    /**
     * @param  list<string>  $missingDays
     * @param  list<string>  $deletionEligibleIds
     * @param  list<string>  $problems
     * @return array{ok: bool, retention_24_months_proven: bool, entry_count: int, newest_at: ?DateTimeImmutable, oldest_at: ?DateTimeImmutable, retention_cutoff: ?DateTimeImmutable, missing_days: list<string>, deletion_eligible_ids: list<string>, problems: list<string>}
     */
    private function result(bool $ok, bool $retentionProven, int $entryCount, ?DateTimeImmutable $newest, ?DateTimeImmutable $oldest, ?DateTimeImmutable $cutoff, array $missingDays, array $deletionEligibleIds, array $problems): array
    {
        return [
            'ok' => $ok,
            'retention_24_months_proven' => $retentionProven,
            'entry_count' => $entryCount,
            'newest_at' => $newest,
            'oldest_at' => $oldest,
            'retention_cutoff' => $cutoff,
            'missing_days' => $missingDays,
            'deletion_eligible_ids' => $deletionEligibleIds,
            'problems' => $problems,
        ];
    }
}
