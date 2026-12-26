<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use Spatie\QueueableAction\QueueableAction;

/**
 * Il calcolo della disponibilita' dichiarata (REQ-29, module_quaeris_fila5#167), puro: riceve periodo, intervalli di
 * fermo misurati dal monitor esterno e finestre di manutenzione, non legge nulla. Il metodo scritto e' in
 * `docs/audit/metodo-calcolo-disponibilita.md`; qui sta la stessa regola in codice, cosi' il numero dichiarato si
 * ricalcola invece di fidarsi di una percentuale gia' fatta da qualcun altro.
 *
 * Una finestra di manutenzione si esclude solo se era comunicata preventivamente (almeno `$maintenanceLeadHours` prima
 * dell'inizio, 48 di difetto come da ADR manutenzione #171) e registrata nel registro delle manutenzioni: senza una
 * delle due prove il fermo dentro la finestra conta come fermo normale. Si esclude l'intervallo dichiarato, non
 * quello effettivo: il fermo che sfora oltre la fine della finestra conta. Le finestre escluse escono sia dal fermo
 * contato sia dal denominatore (il periodo considerato e' quello fuori dalle finestre escluse): e' la lettura piu'
 * stretta, quindi una percentuale conforme qui resta conforme anche con la lettura piu' larga.
 *
 * Fail-closed: periodo o intervalli non validi, o un periodo interamente coperto da manutenzione esclusa, non danno
 * una percentuale dichiarabile (`availability_percent` null), non un 100% di cortesia. La percentuale si tronca a due
 * decimali, non si arrotonda: 99,497% si dichiara 99,49% e non e' conforme alla soglia del 99,50%. L'anticipo di
 * comunicazione deve essere positivo («preventivamente» con anticipo zero non e' preventivo) e gli orari devono
 * avere precisione al secondo: una frazione di secondo troncata in silenzio sposterebbe giorni di penale e
 * confini di anticipo, quindi e' un problema, non un arrotondamento (QA avversaria terzo giro, #167).
 *
 * Oltre alla percentuale esce `counted_downtime_days`: i **giorni di calendario** toccati dal fermo contato. La
 * percentuale e' l'unita' del REQ-29, ma l'art. 12 delle Norme Tecniche prezza il fermo a 30 euro «per ogni giorno di
 * non fruibilita' della piattaforma», e un giorno non si ricava da una percentuale — due fermi da un'ora in due giorni
 * diversi valgono due giorni di penale quanto due fermi da dodici ore. Il giorno si conta nel fuso del periodo
 * dichiarato (quello di `$periodStart`), perche' «giorno naturale e consecutivo» e' un giorno di calendario, non un
 * blocco di 24 ore: un fermo dalle 23:30 alle 00:30 tocca due giorni. La fine dell'intervallo e' esclusa, quindi un
 * fermo che finisce alle 00:00:00 in punto non tocca il giorno dopo.
 */
final class GetAvailabilityByDowntimeIntervalsAction
{
    use QueueableAction;

    private const float THRESHOLD_PERCENT = 99.5;

    /**
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable}>  $downtimeIntervals  fermi misurati dal monitor esterno
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}>  $maintenanceWindows
     * @return array{ok: bool, compliant: bool, availability_percent: ?float, period_seconds: int, denominator_seconds: int, counted_downtime_seconds: int, counted_downtime_days: int, excluded_maintenance_seconds: int, excluded_downtime_seconds: int, ineligible_maintenance_windows: int, problems: list<string>}
     */
    public function execute(
        DateTimeImmutable $periodStart,
        DateTimeImmutable $periodEnd,
        array $downtimeIntervals,
        array $maintenanceWindows,
        int $maintenanceLeadHours = 48,
    ): array {
        $problems = $this->shapeProblems($downtimeIntervals, $maintenanceWindows);
        if ($problems !== []) {
            return [
                'ok' => false,
                'compliant' => false,
                'availability_percent' => null,
                'period_seconds' => 0,
                'denominator_seconds' => 0,
                'counted_downtime_seconds' => 0,
                'counted_downtime_days' => 0,
                'excluded_maintenance_seconds' => 0,
                'excluded_downtime_seconds' => 0,
                'ineligible_maintenance_windows' => 0,
                'problems' => $problems,
            ];
        }

        $periodSeconds = $periodEnd->getTimestamp() - $periodStart->getTimestamp();

        if ($periodSeconds <= 0) {
            $problems[] = 'Il periodo di misura non e\' valido: la fine non e\' dopo l\'inizio.';
        }

        if ($maintenanceLeadHours <= 0) {
            $problems[] = 'L\'anticipo minimo di comunicazione della manutenzione deve essere positivo: con anticipo zero la comunicazione non e\' preventiva.';
        }

        if ($maintenanceLeadHours > intdiv(PHP_INT_MAX, 3600)) {
            $problems[] = 'L\'anticipo minimo di comunicazione della manutenzione e\' assurdo: non si calcola in silenzio.';
        }

        if ($this->hasFractionalSeconds($periodStart, $periodEnd, $downtimeIntervals, $maintenanceWindows)) {
            $problems[] = 'Gli orari devono avere precisione al secondo: una frazione di secondo non si tronca in silenzio.';
        }

        $downtime = $this->validIntervals($downtimeIntervals, 'fermo', $problems);
        $eligibleMaintenance = [];
        $ineligible = 0;

        foreach ($maintenanceWindows as $window) {
            if ($window['end']->getTimestamp() <= $window['start']->getTimestamp()) {
                $problems[] = 'Una finestra di manutenzione non e\' valida: la fine non e\' dopo l\'inizio.';

                continue;
            }

            if (! $this->isExcludable($window, $maintenanceLeadHours)) {
                $ineligible++;

                continue;
            }

            $eligibleMaintenance[] = [$window['start']->getTimestamp(), $window['end']->getTimestamp()];
        }

        $period = [$periodStart->getTimestamp(), $periodEnd->getTimestamp()];
        $excludedMaintenance = $this->mergedWithin($eligibleMaintenance, $period);
        $excludedMaintenanceSeconds = $this->totalSeconds($excludedMaintenance);
        $downtimeWithin = $this->mergedWithin($downtime, $period);
        // Il fermo contato si ricava togliendo le finestre escluse, non sottraendo due totali: dagli intervalli che
        // restano escono sia i secondi sia i giorni di calendario, e i due numeri non possono divergere.
        $countedDowntime = $this->subtract($downtimeWithin, $excludedMaintenance);
        $countedDowntimeSeconds = $this->totalSeconds($countedDowntime);
        $excludedDowntimeSeconds = $this->totalSeconds($downtimeWithin) - $countedDowntimeSeconds;
        $denominatorSeconds = max(0, $periodSeconds) - $excludedMaintenanceSeconds;

        if ($problems === [] && $denominatorSeconds <= 0) {
            $problems[] = 'Il periodo considerato e\' vuoto: le finestre escluse coprono tutto il periodo, nessuna percentuale e\' dichiarabile.';
        }

        $percent = null;
        if ($problems === []) {
            // Troncamento a due decimali in aritmetica intera: il confine 99,50% non dipende
            // dalla rappresentazione binaria di un float.
            $percent = (float) (intdiv(($denominatorSeconds - $countedDowntimeSeconds) * 10000, $denominatorSeconds) / 100);
        }

        return [
            'ok' => $problems === [],
            'compliant' => $percent !== null && $percent >= self::THRESHOLD_PERCENT,
            'availability_percent' => $percent,
            'period_seconds' => max(0, $periodSeconds),
            'denominator_seconds' => max(0, $denominatorSeconds),
            'counted_downtime_seconds' => $countedDowntimeSeconds,
            'counted_downtime_days' => $this->calendarDays($countedDowntime, $periodStart->getTimezone()),
            'excluded_maintenance_seconds' => $excludedMaintenanceSeconds,
            'excluded_downtime_seconds' => $excludedDowntimeSeconds,
            'ineligible_maintenance_windows' => $ineligible,
            'problems' => $problems,
        ];
    }

    /**
     * La forma dichiarata nei tipi, verificata a runtime: chi chiama con un DTO forgiato
     * (array da JSON non ripulito, `registered` stringa) deve ricevere un problema nominato,
     * non un'esclusione silenziosa ne' un crash.
     *
     * @param  list<mixed>  $downtimeIntervals
     * @param  list<mixed>  $maintenanceWindows
     * @return list<string>
     */
    private function shapeProblems(array $downtimeIntervals, array $maintenanceWindows): array
    {
        $problems = [];

        foreach ($downtimeIntervals as $interval) {
            $interval = \is_array($interval) ? $interval : [];
            $keys = array_keys($interval);
            sort($keys);
            if ($keys !== ['end', 'start']
                || ! ($interval['start'] ?? null) instanceof DateTimeImmutable
                || ! ($interval['end'] ?? null) instanceof DateTimeImmutable) {
                $problems[] = 'Un intervallo di fermo non ha la forma prevista (start ed end come orari): nessuna percentuale e\' dichiarabile.';
            }
        }

        foreach ($maintenanceWindows as $window) {
            $window = \is_array($window) ? $window : [];
            $keys = array_keys($window);
            sort($keys);
            $communicatedAt = $window['communicated_at'] ?? null;
            if ($keys !== ['communicated_at', 'end', 'registered', 'start']
                || ! ($window['start'] ?? null) instanceof DateTimeImmutable
                || ! ($window['end'] ?? null) instanceof DateTimeImmutable
                || ($communicatedAt !== null && ! $communicatedAt instanceof DateTimeImmutable)
                || ! \is_bool($window['registered'] ?? null)) {
                $problems[] = 'Una finestra di manutenzione non ha la forma prevista (start, end, communicated_at, registered booleano): nessuna percentuale e\' dichiarabile.';
            }
        }

        return $problems;
    }

    /**
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable}>  $downtimeIntervals
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}>  $maintenanceWindows
     */
    private function hasFractionalSeconds(
        DateTimeImmutable $periodStart,
        DateTimeImmutable $periodEnd,
        array $downtimeIntervals,
        array $maintenanceWindows,
    ): bool {
        $instants = [$periodStart, $periodEnd];
        foreach ($downtimeIntervals as $interval) {
            $instants[] = $interval['start'];
            $instants[] = $interval['end'];
        }
        foreach ($maintenanceWindows as $window) {
            $instants[] = $window['start'];
            $instants[] = $window['end'];
            if ($window['communicated_at'] !== null) {
                $instants[] = $window['communicated_at'];
            }
        }

        foreach ($instants as $instant) {
            if ($instant->format('u') !== '000000') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array{start: DateTimeImmutable, end: DateTimeImmutable, communicated_at: ?DateTimeImmutable, registered: bool}  $window
     */
    private function isExcludable(array $window, int $leadHours): bool
    {
        $communicatedAt = $window['communicated_at'];

        return $window['registered']
            && $communicatedAt !== null
            && $communicatedAt->getTimestamp() <= $window['start']->getTimestamp() - $leadHours * 3600;
    }

    /**
     * @param  list<array{start: DateTimeImmutable, end: DateTimeImmutable}>  $intervals
     * @param  list<string>  $problems
     * @return list<array{0: int, 1: int}>
     */
    private function validIntervals(array $intervals, string $label, array &$problems): array
    {
        $valid = [];
        foreach ($intervals as $interval) {
            if ($interval['end']->getTimestamp() <= $interval['start']->getTimestamp()) {
                $problems[] = sprintf('Un intervallo di %s non e\' valido: la fine non e\' dopo l\'inizio.', $label);

                continue;
            }

            $valid[] = [$interval['start']->getTimestamp(), $interval['end']->getTimestamp()];
        }

        return $valid;
    }

    /**
     * Ritaglia gli intervalli sul periodo e fonde quelli che si toccano o si sovrappongono: un fermo contato due
     * volte (due punti di osservazione, finestre sovrapposte) non deve pesare doppio.
     *
     * @param  list<array{0: int, 1: int}>  $intervals
     * @param  array{0: int, 1: int}  $period
     * @return list<array{0: int, 1: int}>
     */
    private function mergedWithin(array $intervals, array $period): array
    {
        $clipped = [];
        foreach ($intervals as [$start, $end]) {
            $start = max($start, $period[0]);
            $end = min($end, $period[1]);
            if ($end > $start) {
                $clipped[] = [$start, $end];
            }
        }

        usort($clipped, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $merged = [];
        foreach ($clipped as [$start, $end]) {
            $last = count($merged) - 1;
            if ($last >= 0 && $start <= $merged[$last][1]) {
                $merged[$last][1] = max($merged[$last][1], $end);

                continue;
            }

            $merged[] = [$start, $end];
        }

        return $merged;
    }

    /**
     * @param  list<array{0: int, 1: int}>  $intervals
     */
    private function totalSeconds(array $intervals): int
    {
        $total = 0;
        foreach ($intervals as [$start, $end]) {
            $total += $end - $start;
        }

        return $total;
    }

    /**
     * Gli intervalli di `$a` tolto cio' che cade dentro `$b`: il fermo che resta dopo aver escluso le finestre di
     * manutenzione escludibili. Entrambi gli elenchi arrivano gia' fusi e ordinati da `mergedWithin()`, quindi una
     * finestra puo' spezzare un fermo in due tronconi, e i tronconi restano separati: servono per contare i giorni.
     *
     * @param  list<array{0: int, 1: int}>  $a
     * @param  list<array{0: int, 1: int}>  $b
     * @return list<array{0: int, 1: int}>
     */
    private function subtract(array $a, array $b): array
    {
        // Lineare: gli intervalli di $a sono disgiunti e ordinati, quindi il cursore non
        // torna mai indietro e una finestra gia' superata non serve piu' (QA quinto giro:
        // la forma quadratica con intervalli alternati teneva il comando fermo).
        $result = [];
        $holeIndex = 0;
        $holeCount = \count($b);
        foreach ($a as [$start, $end]) {
            $cursor = $start;
            while ($holeIndex < $holeCount && $b[$holeIndex][1] <= $cursor) {
                $holeIndex++;
            }

            for ($i = $holeIndex; $i < $holeCount && $b[$i][0] < $end; $i++) {
                [$holeStart, $holeEnd] = $b[$i];
                if ($holeStart > $cursor) {
                    $result[] = [$cursor, $holeStart];
                }

                $cursor = max($cursor, $holeEnd);
                if ($cursor >= $end) {
                    break;
                }
            }

            if ($cursor < $end) {
                $result[] = [$cursor, $end];
            }
        }

        return $result;
    }

    /**
     * Quanti giorni di calendario distinti toccano questi intervalli, nel fuso dato: e' l'unita' della penale
     * dell'art. 12 (30 euro per ogni giorno di non fruibilita'). La fine e' esclusa, quindi si guarda l'ultimo secondo
     * dentro l'intervallo e non il primo fuori. Il passo e' `P1D`, non 86.400 secondi: nel giorno del cambio dell'ora
     * un giorno di calendario dura 23 o 25 ore.
     *
     * @param  list<array{0: int, 1: int}>  $intervals
     */
    private function calendarDays(array $intervals, DateTimeZone $timezone): int
    {
        /** @var array<string, true> $days */
        $days = [];
        $step = new DateInterval('P1D');

        foreach ($intervals as [$start, $end]) {
            $cursor = (new \Safe\DateTimeImmutable('@'.$start))->setTimezone($timezone);
            $lastDay = (new \Safe\DateTimeImmutable('@'.($end - 1)))->setTimezone($timezone)->format('Y-m-d');

            $day = $cursor->format('Y-m-d');
            while ($day <= $lastDay) {
                $days[$day] = true;
                $cursor = $cursor->add($step);
                $day = $cursor->format('Y-m-d');
            }
        }

        return \count($days);
    }
}
