<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use DateTimeImmutable;
use DateTimeZone;
use Safe\DateTimeImmutable as SafeDateTimeImmutable;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

use function Safe\preg_replace;

/**
 * Disponibilita' mensile e annua al 99,5% (quaeris-tv/base_quaeris_fila5#1186),
 * pura: riceve intervalli di fermo, finestre di manutenzione e copertura delle
 * sonde, non legge nulla e non misura niente da sola.
 *
 * Il calcolo del singolo periodo resta quello gia' provato di
 * GetAvailabilityByDowntimeIntervalsAction (manutenzione esclusa solo se
 * comunicata con l'anticipo richiesto e registrata; percentuale troncata a
 * due decimali). Qui si aggiunge cio' che mancava per l'AC di #1186:
 *
 * - i dodici mesi di calendario nel fuso dichiarato, calcolati uno per uno
 *   (un mese non ancora chiuso non ha percentuale: non si dichiara un mese
 *   a meta' come se fosse intero);
 * - l'anno calcolato sull'intero periodo, mai come media dei mesi (la media
 *   peserebbe febbraio quanto gennaio) e solo quando l'anno e' chiuso;
 * - le sonde esterne sulle funzionalita' critiche: ogni funzionalita'
 *   critica dichiarata deve avere una sonda esterna che copre tutto il
 *   periodo chiuso dichiarato. Senza sonda, o con sonda interna, il numero
 *   si calcola ma non e' dichiarabile (`ok` falso, `compliant` falso):
 *   un monitor sulla stessa macchina non vede il fermo della macchina.
 *
 * Fail-closed sui parametri non approvati: anticipo di comunicazione
 * manutenzione `null`, fuso `null`, elenco delle funzionalita' critiche
 * vuoto sono problemi nominati, non valori di difetto inventati.
 */
final class GetMonthlyAnnualAvailabilityAction
{
    use QueueableAction;

    private const float THRESHOLD_PERCENT = 99.5;

    /**
     * @param  list<string>  $criticalFunctions  funzionalita' critiche da sondare dall'esterno
     * @param  list<array{function: string, external: bool, coverage_start: ?DateTimeImmutable, coverage_end: ?DateTimeImmutable}>  $probes
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable}>  $downtimeIntervals
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}>  $maintenanceWindows
     * @return array{ok: bool, compliant: bool, threshold_percent: float, annual_closed: bool, annual_percent: ?float, closed_months: int, months: list<array{month: string, closed: bool, availability_percent: ?float, compliant: bool, counted_downtime_seconds: int, denominator_seconds: int, excluded_maintenance_seconds: int}>, problems: list<string>}
     */
    public function execute(
        int $year,
        ?string $timezone,
        array $criticalFunctions,
        array $probes,
        array $downtimeIntervals,
        array $maintenanceWindows,
        ?int $maintenanceLeadHours,
        DateTimeImmutable $asOf,
    ): array {
        $problems = [];

        if ($year < 2000 || $year > 2100) {
            $problems[] = 'L\'anno di misura non e\' plausibile: nessuna percentuale e\' dichiarabile.';
        }

        $tz = null;
        if ($timezone === null || trim($timezone) === '') {
            $problems[] = 'Manca il fuso orario del periodo di misura: i mesi di calendario non si indovinano.';
        } else {
            try {
                $tz = new DateTimeZone($timezone);
            } catch (Throwable) {
                $problems[] = 'Il fuso orario del periodo di misura non e\' valido.';
            }
        }

        if ($maintenanceLeadHours === null) {
            $problems[] = 'Manca l\'anticipo minimo approvato di comunicazione delle manutenzioni: nessuna finestra si esclude.';
        } elseif ($maintenanceLeadHours <= 0) {
            $problems[] = 'L\'anticipo minimo di comunicazione delle manutenzioni deve essere positivo.';
        }

        if ($problems !== [] || $tz === null || $maintenanceLeadHours === null) {
            return $this->result(false, false, false, null, 0, [], $problems);
        }

        $yearStart = new SafeDateTimeImmutable(sprintf('%04d-01-01 00:00:00', $year), $tz);
        $yearEnd = new SafeDateTimeImmutable(sprintf('%04d-01-01 00:00:00', $year + 1), $tz);
        $annualClosed = $asOf->getTimestamp() >= $yearEnd->getTimestamp();

        // Periodo chiuso dichiarato: l'intero anno se chiuso, altrimenti fino
        // alla fine dell'ultimo mese chiuso prima di $asOf.
        if ($annualClosed) {
            $closedUntil = $yearEnd;
        } else {
            $asOfLocal = $asOf->setTimezone($tz);
            $closedUntil = new SafeDateTimeImmutable($asOfLocal->format('Y-m-01 00:00:00'), $tz);
            if ($closedUntil->getTimestamp() < $yearStart->getTimestamp()) {
                $closedUntil = $yearStart;
            }
            if ($closedUntil->getTimestamp() > $yearEnd->getTimestamp()) {
                $closedUntil = $yearEnd;
            }
        }

        if ($closedUntil->getTimestamp() <= $yearStart->getTimestamp()) {
            $problems[] = 'Nessun mese del periodo e\' ancora chiuso: nessuna percentuale e\' dichiarabile.';

            return $this->result(false, false, $annualClosed, null, 0, [], $problems);
        }

        $problems = [...$problems, ...$this->probeProblems($criticalFunctions, $probes, $yearStart, $closedUntil)];

        $calculator = new GetAvailabilityByDowntimeIntervalsAction;
        $months = [];
        $closedMonths = 0;

        for ($month = 1; $month <= 12; $month++) {
            $monthStart = new SafeDateTimeImmutable(sprintf('%04d-%02d-01 00:00:00', $year, $month), $tz);
            $monthEnd = $month === 12
                ? $yearEnd
                : new SafeDateTimeImmutable(sprintf('%04d-%02d-01 00:00:00', $year, $month + 1), $tz);
            $label = sprintf('%04d-%02d', $year, $month);
            $closed = $monthEnd->getTimestamp() <= $closedUntil->getTimestamp();

            if (! $closed) {
                $months[] = [
                    'month' => $label,
                    'closed' => false,
                    'availability_percent' => null,
                    'compliant' => false,
                    'counted_downtime_seconds' => 0,
                    'denominator_seconds' => 0,
                    'excluded_maintenance_seconds' => 0,
                ];

                continue;
            }

            $closedMonths++;
            $monthly = $calculator->execute($monthStart, $monthEnd, $downtimeIntervals, $maintenanceWindows, $maintenanceLeadHours);
            foreach ($monthly['problems'] as $problem) {
                $problems[] = sprintf('Mese %s: %s', $label, $problem);
            }
            $months[] = [
                'month' => $label,
                'closed' => true,
                'availability_percent' => $monthly['availability_percent'],
                'compliant' => $monthly['compliant'],
                'counted_downtime_seconds' => $monthly['counted_downtime_seconds'],
                'denominator_seconds' => $monthly['denominator_seconds'],
                'excluded_maintenance_seconds' => $monthly['excluded_maintenance_seconds'],
            ];
        }

        $annualPercent = null;
        $annualCompliant = false;
        if ($annualClosed) {
            $annual = $calculator->execute($yearStart, $yearEnd, $downtimeIntervals, $maintenanceWindows, $maintenanceLeadHours);
            foreach ($annual['problems'] as $problem) {
                $problems[] = 'Anno: '.$problem;
            }
            $annualPercent = $annual['availability_percent'];
            $annualCompliant = $annual['compliant'];
        }

        $ok = $problems === [];

        return $this->result(
            $ok,
            $ok && $annualClosed && $annualCompliant,
            $annualClosed,
            $annualPercent,
            $closedMonths,
            $months,
            $problems,
        );
    }

    /**
     * Ogni funzionalita' critica deve avere una sonda esterna che copre
     * l'intero periodo chiuso dichiarato; una sonda interna o parziale
     * lascia il fermo non osservato proprio quando conta.
     *
     * @param  list<string>  $criticalFunctions
     * @param  list<array{function: string, external: bool, coverage_start: ?DateTimeImmutable, coverage_end: ?DateTimeImmutable}>  $probes
     * @return list<string>
     */
    private function probeProblems(array $criticalFunctions, array $probes, DateTimeImmutable $from, DateTimeImmutable $until): array
    {
        $problems = [];
        $critical = [];

        foreach ($criticalFunctions as $function) {
            if (! \is_string($function) || trim($function) === '') {
                $problems[] = 'Una funzionalita\' critica dichiarata non ha nome: non si sa cosa sondare.';

                continue;
            }
            $name = trim($function);
            if ($this->isPlaceholder($name)) {
                $problems[] = 'Una funzionalita\' critica dichiarata e\' un segnaposto: il perimetro sondato non e\' reale.';

                continue;
            }
            $canonical = $this->canonical($name);
            if (isset($critical[$canonical])) {
                $problems[] = sprintf('Funzionalita\' critica dichiarata due volte: %s.', $name);

                continue;
            }
            $critical[$canonical] = $name;
        }

        if ($critical === []) {
            $problems[] = 'Nessuna funzionalita\' critica e\' dichiarata: le sonde esterne non hanno un perimetro.';

            return $problems;
        }

        $covered = [];
        foreach ($probes as $probe) {
            if (! \is_array($probe)
                || ! isset($probe['function']) || ! \is_string($probe['function'])
                || ! isset($probe['external']) || ! \is_bool($probe['external'])
                || ! \array_key_exists('coverage_start', $probe)
                || ! \array_key_exists('coverage_end', $probe)
                || ($probe['coverage_start'] !== null && ! $probe['coverage_start'] instanceof DateTimeImmutable)
                || ($probe['coverage_end'] !== null && ! $probe['coverage_end'] instanceof DateTimeImmutable)) {
                $problems[] = 'Una sonda dichiarata non ha la forma prevista (function, external, coverage_start, coverage_end).';

                continue;
            }

            if (array_diff(array_keys($probe), ['function', 'external', 'coverage_start', 'coverage_end']) !== []) {
                $problems[] = 'Una sonda dichiarata ha campi fuori contratto.';

                continue;
            }

            $name = trim($probe['function']);
            $canonical = $this->canonical($name);
            if (! isset($critical[$canonical])) {
                $problems[] = sprintf('Sonda su una funzionalita\' non dichiarata critica: %s.', $name === '' ? '(senza nome)' : $name);

                continue;
            }

            if (! $probe['external']) {
                $problems[] = sprintf('La sonda su %s non e\' esterna: non vede il fermo della macchina che la ospita.', $name);

                continue;
            }

            if ($probe['coverage_start'] === null || $probe['coverage_end'] === null
                || $probe['coverage_start']->getTimestamp() > $from->getTimestamp()
                || $probe['coverage_end']->getTimestamp() < $until->getTimestamp()) {
                $problems[] = sprintf('La sonda esterna su %s non copre tutto il periodo chiuso dichiarato.', $name);

                continue;
            }

            $covered[$canonical] = true;
        }

        foreach ($critical as $canonical => $name) {
            if (! isset($covered[$canonical])) {
                $problems[] = sprintf('Manca una sonda esterna con copertura completa su: %s.', $name);
            }
        }

        return $problems;
    }

    private function isPlaceholder(string $value): bool
    {
        $canonical = preg_replace('/[\s_\-\/]+/u', ' ', mb_strtolower(trim($value)));
        $canonical = trim($canonical, ' .;:');
        $placeholders = ['todo', 'tbd', 'xxx', 'x', 'n d', 'nd', 'da compilare', 'da definire',
            'da completare', 'placeholder', 'ready for approval', 'non definito', 'non definita',
            'esempio', 'example', 'lorem ipsum'];

        return \in_array($canonical, $placeholders, true)
            || str_starts_with($canonical, 'todo ')
            || str_starts_with($canonical, 'da compilare ');
    }

    private function canonical(string $value): string
    {
        return preg_replace('/[\s_\-\/]+/u', ' ', mb_strtolower(trim($value)));
    }

    /**
     * @param  list<array{month: string, closed: bool, availability_percent: ?float, compliant: bool, counted_downtime_seconds: int, denominator_seconds: int, excluded_maintenance_seconds: int}>  $months
     * @param  list<string>  $problems
     * @return array{ok: bool, compliant: bool, threshold_percent: float, annual_closed: bool, annual_percent: ?float, closed_months: int, months: list<array{month: string, closed: bool, availability_percent: ?float, compliant: bool, counted_downtime_seconds: int, denominator_seconds: int, excluded_maintenance_seconds: int}>, problems: list<string>}
     */
    private function result(bool $ok, bool $compliant, bool $annualClosed, ?float $annualPercent, int $closedMonths, array $months, array $problems): array
    {
        return [
            'ok' => $ok,
            'compliant' => $compliant,
            'threshold_percent' => self::THRESHOLD_PERCENT,
            'annual_closed' => $annualClosed,
            'annual_percent' => $annualPercent,
            'closed_months' => $closedMonths,
            'months' => $months,
            'problems' => $problems,
        ];
    }
}
