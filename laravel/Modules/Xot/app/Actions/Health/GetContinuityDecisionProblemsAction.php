<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;

/**
 * Giudica la coerenza delle decisioni di continuita' D10 (config/continuity.php).
 *
 * Marco ha delegato le decisioni a Rat-Man il 2026-12-17
 * (module_quaeris_fila5#73, #75, #167, #168): retention e finestre backup,
 * checklist e cadence staging, soglie monitor/SLA, RTO/RPO e budget DR sono
 * default tecnici configurabili. Questa Action pura impedisce che una
 * configurazione li indebolisca in silenzio sotto i requisiti (24 mesi,
 * RPO 24 ore, 99,5%, 12 ore lavorative con buffer): un valore sotto soglia e'
 * un problema nominato, non un via libera.
 *
 * Non dichiara evidenze: bucket, staging vero, monitor esterno, SLA firmato
 * e restore provato restano esterni e le issue restano aperte finche' non
 * esistono. Qui si prova solo che il piano deciso regge sulla carta.
 *
 * D41 (#75, QA avversaria): il dichiarato non e' il reale. Una chiave
 * inventata che dichiara un'evidenza (`staging_reale_esiste`), un ruolo
 * approvatore diverso da quello deciso, weekday travestiti da stringa o
 * duplicati e una checklist con doppioni/voci ignote passavano in silenzio
 * (i non-interi venivano filtrati via): ora sono problemi nominati.
 * Staging reale dimostrato resta 0%.
 *
 * D53 (#75): la stessa strettezza mancava fuori dalla promozione staging:
 * `maintenance_weekday` non era letto affatto (0, 8 o '7' stringa
 * passavano) e i `working_days` DR filtravano via i non-interi in
 * silenzio, duplicati compresi. Ora giorno manutenzione intero 1-7 e
 * giorni lavorativi lista stretta 1-5 senza doppioni.
 *
 * D66 (#73): le finestre backup 01:00/02:00/03:00 Europe/Rome
 * cadevano nel cambio ora: le 02:00 dell'ultima domenica di marzo
 * non esistono (lo scheduler salta quel giorno, RPO oltre 24 ore)
 * e l'ultima di ottobre esistono due volte. Ora una finestra
 * nell'ora inesistente o ripetuta del fuso deciso e' un problema
 * nominato e i difetti sono 01:00/01:45/03:15, fuori dal buco.
 *
 * D62 (#75): il dichiarato inventato si nascondeva anche nel VALORE di
 * una chiave nota: `evidence: staging reale esiste` e un `decided_by`
 * qualunque passavano, il fuso del calendario DR non era validato
 * affatto (quello backup si'), la disponibilita' accettava stringhe e
 * valori oltre 100, la manutenzione poteva durare zero minuti e il
 * takeover negativo allargava il budget DR. Ora valori stretti ovunque.
 *
 * D76 (#75): le forme equivalenti restavano aperte: festivi `[]` o solo
 * passati dichiaravano «mai» senza scriverlo, la settimana lavorativa
 * di un solo giorno allungava le 12 ore RTO a settimane, i campioni di
 * conferma monitor senza tetto non dichiaravano mai il fermo, il fuso
 * backup diverso da quello DR spostava le finestre, l'endpoint
 * segnaposto (`/todo`, doppia barra) passava come percorso locale.
 *
 * D91 (#75): secondo strato sulle forme equivalenti: festivo solo nel
 * 9999 o solo di sabato (nessun festivo lavorativo nell'orizzonte RTO),
 * giornata lavorativa di 24 ore o notturna, endpoint segnaposto con
 * cifra (`/todo2`, `/tbd`, `/test`), manutenzione sopra le finestre
 * backup e fuso calendario con spazi che il trim dichiarava uguale.
 * Staging reale dimostrato resta 0%.
 *
 * D100 (#75): terzo strato: manutenzione a cavallo di mezzanotte
 * (23:30 + 120 minuti copre il clean delle 01:00) o dall'istante
 * esatto del monitor backup sfuggiva all'intervallo lineare;
 * endpoint segnaposto incollato (`/healthtodo`) o sinonimo
 * (`/mock`, `/pending`) passava; locations e storico monitor senza
 * tetto dichiaravano l'impossibile. Staging reale resta 0%.
 *
 * D113 (#75): quarto strato: segnaposto incollato alla parola salute
 * (`/mockhealth`, `/healthtest`) o italiano (`/bozza`, `/prova`)
 * passava; manutenzione domenicale alle 02:30 Europe/Rome, ora
 * inesistente a marzo e ripetuta a ottobre, non era controllata
 * come le finestre backup. Staging reale resta 0%.
 *
 * D129 (#75): quinto strato: cifra interposta (`/mock2health`,
 * `/health2test`), segnaposto italiano incollato (`/bozzahealth`),
 * suffisso cifra (`/bozza2`, `/wip2`) e sinonimi mai elencati
 * (`/draft`, `/stub`, `/skeleton`, `/coming-soon`) passavano;
 * manutenzione domenica 01:30 per 120 minuti attraversava l'ora
 * DST inesistente/ripetuta con l'inizio fuori dal buco.
 * Staging reale resta 0%.
 *
 * D145 (#75): sesto strato: endpoint segnaposto in leet (`/m0ck`,
 * `/t3st`, `/b0zza`, `/draf7`) e sinonimi ambiente/italiani mai
 * elencati (`/sandbox`, `/playground`, `/finto`, `/provvisorio`,
 * `/in-costruzione`) passavano come percorso locale.
 *
 * D177 (#75): ottavo strato: segnaposto in frase (`/to-do`,
 * `/work-in-progress`, `/in-corso`, `/da-fare`), composto incollato
 * (`/comingsoon`, `/underconstruction`), gerundio (`/testing`),
 * sinonimi ambiente mai elencati (`/testbed`, `/stage`, `/stg`,
 * `/nonprod`, `/canary`, `/pilota`, `/nightly`, `/snapshot`) e
 * plurali italiani (`/collaudi`, `/anteprime`, `/sviluppi`)
 * passavano come percorso locale. Staging reale resta 0%.
 *
 * D183 (#75): nono strato: segnaposto incollato a data
 * (`/testdata`, `/mockdata`), `loremipsum`, `foo`/`foobar`,
 * `nonproduction`, `pre-release`, `releasecandidate`, `rc`,
 * `notready`, `launching-soon`, `under-maintenance`,
 * `in-allestimento` e `prossimamente` passavano come percorso
 * locale. Staging reale resta 0%.
 */
class GetContinuityDecisionProblemsAction
{
    use QueueableAction;

    /** @var list<string> */
    private const array REQUIRED_CHECKLIST = [
        'staging-check-green',
        'synthetic-data-only',
        'no-production-credentials',
        'mail-sink-only',
        'migrations-rehearsed',
        'smoke-critical-flows',
        'backup-before-promotion',
        'rollback-plan',
        'promotion-approver-named',
    ];

    /**
     * @param  array<array-key, mixed>  $decisions  contenuto di config/continuity.php; una chiave numerica arriva come intero
     * @return list<string>
     */
    public function execute(array $decisions): array
    {
        $problems = $this->unknownKeyProblems($decisions, ['decided_by', 'evidence', 'backup', 'staging', 'monitor', 'disaster_recovery'], 'continuity');
        // D62 (#75): una chiave nota con un valore inventato dichiara
        // quanto una chiave ignota. Le evidenze esterne non si dichiarano
        // in configurazione: l'unico valore ammesso e' che non ci sono.
        if (($decisions['decided_by'] ?? null) !== 'Rat-Man (delega di Marco, 2026-12-17)') {
            $problems[] = 'Decisione di continuita senza delega registrata (continuity.decided_by): la decisione non ha un decisore deciso.';
        }
        if (($decisions['evidence'] ?? null) !== 'none: default decisi, evidenze esterne da produrre') {
            $problems[] = 'Evidenze di continuita dichiarate in configurazione (continuity.evidence): staging, restore e SLA veri sono fatti esterni da produrre, non valori da scrivere.';
        }

        // Segregazione dei fusi (D76 #75): backup e calendario DR in fusi
        // diversi spostano finestre e ore lavorative l'una rispetto
        // all'altro; il fuso deciso e' uno solo.
        $backupSection = $this->section($decisions, 'backup');
        $drSection = $this->section($decisions, 'disaster_recovery');
        $calendarSection = is_array($drSection['working_calendar'] ?? null) ? $drSection['working_calendar'] : [];
        // D94 (#73): niente trim nemmeno qui (D80 lo tolse dal fuso
        // backup): ' Europe/Rome ' nel calendario passava e il
        // consumatore legge il valore com'e'. Confronto grezzo.
        $backupTz = is_string($backupSection['timezone'] ?? null) ? $backupSection['timezone'] : null;
        $calendarTz = is_string($calendarSection['timezone'] ?? null) ? $calendarSection['timezone'] : null;
        if ($backupTz !== null && $calendarTz !== null && $backupTz !== $calendarTz) {
            $problems[] = 'Fusi orari diversi fra backup e calendario DR: le finestre backup e le ore lavorative RTO non stanno nello stesso fuso deciso.';
        }

        // Segregazione manutenzione/backup (D91 #75): la finestra di
        // manutenzione decisa sta dopo il monitor backup; una che copre
        // clean/run/monitor dichiara fermo proprio mentre il backup gira
        // e il monitor non distingue manutenzione da guasto.
        $monitorSection = $this->section($decisions, 'monitor');
        $maintStart = $this->minutes($monitorSection['maintenance_start'] ?? null);
        $maintMinutes = $this->int($monitorSection, 'maintenance_max_minutes');
        $cleanAt = $this->minutes($backupSection['clean_at'] ?? null);
        $monitorAt = $this->minutes($backupSection['monitor_at'] ?? null);
        // D100 (#75): intervallo circolare: 23:30 + 120 minuti copre il
        // clean delle 01:00 del giorno dopo e l'inizio esattamente
        // all'istante del monitor copre il monitor.
        $maintOverlaps = false;
        if ($maintStart !== null && $maintMinutes !== null && $cleanAt !== null && $monitorAt !== null) {
            foreach ([-1440, 0, 1440] as $shift) {
                if ($maintStart + $shift <= $monitorAt && $maintStart + $shift + $maintMinutes > $cleanAt) {
                    $maintOverlaps = true;
                }
            }
        }
        if ($maintOverlaps) {
            $problems[] = 'Finestra di manutenzione sopra le finestre backup: la manutenzione copre clean/run/monitor e il fermo dichiarato nasconde il backup.';
        }
        // D113 (#75): manutenzione nel giorno e ora del cambio ora:
        // domenica 02:30 Europe/Rome non esiste a marzo ed esiste
        // due volte a ottobre; il fermo dichiarato salta o raddoppia.
        $maintWeekday = $this->int($monitorSection, 'maintenance_weekday');
        if ($backupTz !== null && \in_array($backupTz, \DateTimeZone::listIdentifiers(), true)
            && $maintStart !== null && $maintWeekday !== null
            && $maintWeekday >= 1 && $maintWeekday <= 7
            && $this->inDstGapOrRepeatOnWeekday($backupTz, $maintStart, $maintWeekday, $maintMinutes ?? 0)) {
            $problems[] = 'Finestra di manutenzione nell ora inesistente o ripetuta del cambio ora nel fuso deciso: quel giorno la manutenzione salta o parte due volte.';
        }

        // D184 (#73): cadenze restore disallineate. Backup ogni 30
        // giorni e prova staging ogni 90 erano ognuna nei tetti,
        // insieme dichiarano una prova che lo staging non fa in
        // tempo a eseguire: la prova non puo' essere piu' rada
        // della cadenza backup dichiarata.
        $stagingSection = $this->section($decisions, 'staging');
        $restoreEvery = $this->int($backupSection, 'restore_test_every_days');
        $rehearsalEvery = $this->int($stagingSection, 'restore_rehearsal_days');
        if ($restoreEvery !== null && $rehearsalEvery !== null
            && $restoreEvery >= 1 && $restoreEvery <= 90
            && $rehearsalEvery >= 1 && $rehearsalEvery <= 90
            && $rehearsalEvery > $restoreEvery) {
            $problems[] = 'Restore backup piu frequente della prova in staging: la cadenza dichiarata non e eseguibile dallo staging.';
        }

        return [
            ...$problems,
            ...$this->backupProblems($backupSection),
            ...$this->stagingProblems($stagingSection),
            ...$this->monitorProblems($this->section($decisions, 'monitor')),
            ...$this->disasterRecoveryProblems($drSection),
        ];
    }

    /**
     * Chiavi fuori dal contratto deciso: una leva o un'evidenza inventata
     * in configurazione non deve restare un segnaposto che qualcuno crede
     * attivo (D41 #75). Il nome si stampa solo se e' un identificatore.
     *
     * @param  array<array-key, mixed>  $section
     * @param  list<string>  $known
     * @return list<string>
     */
    private function unknownKeyProblems(array $section, array $known, string $where): array
    {
        $problems = [];
        foreach (array_keys($section) as $key) {
            if (! \in_array($key, $known, true)) {
                $shown = is_string($key) && preg_match('/\A[a-z][a-z0-9_]{0,63}\z/', $key) === 1 ? $key : 'non valida';
                $problems[] = "Chiave di continuita' non prevista `{$shown}` in {$where}: le decisioni note sono solo quelle del contratto, un'evidenza inventata non dichiara niente.";
            }
        }

        return $problems;
    }

    /**
     * @param  array<array-key, mixed>  $decisions
     * @return array<string, mixed>
     */
    private function section(array $decisions, string $key): array
    {
        $section = $decisions[$key] ?? null;
        if (! is_array($section)) {
            return [];
        }
        $narrowed = [];
        foreach ($section as $name => $value) {
            // Chiave non stringa: resta visibile come ignota, non sparisce.
            $narrowed[is_string($name) ? $name : 'chiave_non_stringa'] = $value;
        }

        return $narrowed;
    }

    /** @param array<string, mixed> $section */
    private function int(array $section, string $key): ?int
    {
        $value = $section[$key] ?? null;

        return is_int($value) ? $value : null;
    }

    /**
     * La lista stretta di sole stringhe, null se il valore non lo e'
     * (non array, mappa, o con una voce di altro tipo).
     *
     * @return list<string>|null
     */
    private function stringList(mixed $value): ?array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            return null;
        }
        $strings = [];
        foreach ($value as $item) {
            if (! is_string($item)) {
                return null;
            }
            $strings[] = $item;
        }

        return $strings;
    }

    /**
     * La lista stretta di soli interi, null se il valore non lo e':
     * '5' stringa o 2.0 non sono interi.
     *
     * @return list<int>|null
     */
    private function intList(mixed $value): ?array
    {
        if (! is_array($value) || ! array_is_list($value)) {
            return null;
        }
        $ints = [];
        foreach ($value as $item) {
            if (! is_int($item)) {
                return null;
            }
            $ints[] = $item;
        }

        return $ints;
    }

    /**
     * Minuti da mezzanotte di un orario HH:MM valido, null altrimenti.
     * D80 (#73): niente trim, il consumatore legge il valore com'e' e
     * ' 01:00 ' dichiarato valido qui non e' un orario per lui.
     */
    private function minutes(mixed $value): ?int
    {
        if (! is_string($value) || preg_match('/\A([01]\d|2[0-3]):([0-5]\d)\z/', $value, $m) !== 1
            || ! isset($m[1], $m[2])) {
            return null;
        }

        return (int) $m[1] * 60 + (int) $m[2];
    }

    /**
     * @param  array<string, mixed>  $backup
     * @return list<string>
     */
    private function backupProblems(array $backup): array
    {
        $problems = $this->unknownKeyProblems($backup, ['timezone', 'clean_at', 'run_at', 'monitor_at', 'keep_all_days', 'keep_daily_days', 'keep_weekly_weeks', 'keep_monthly_months', 'keep_yearly_years', 'space_cap_deletes_oldest', 'maximum_age_days', 'storage_warn_percent', 'copies_target', 'restore_test_every_days'], 'continuity.backup');

        $timezone = $backup['timezone'] ?? null;
        if (! is_string($timezone) || ! \in_array($timezone, \DateTimeZone::listIdentifiers(), true)) {
            $problems[] = 'Fuso orario backup (continuity.backup.timezone) non valido: gli orari clean/run/monitor non sono definiti.';
        }
        // D94 (#73): tetti oltre ai pavimenti. Retention o copie
        // enormi riempiono il disco e il backup successivo fallisce:
        // indeboliscono il RPO dichiarando di rafforzarlo.
        $keepAll = $this->int($backup, 'keep_all_days') ?? 0;
        if ($keepAll < 7 || $keepAll > 90) {
            $problems[] = 'keep_all backup fuori dai 7-90 giorni decisi: la pulizia puo cancellare i backup recenti o non cancellare mai.';
        }
        $keepDaily = $this->int($backup, 'keep_daily_days') ?? 0;
        if ($keepDaily < 730 || $keepDaily > 3650) {
            $problems[] = 'Retention backup fuori dai 730-3650 giorni giornalieri decisi (REQ-32, 24 mesi).';
        }
        $keepWeekly = $this->int($backup, 'keep_weekly_weeks') ?? 0;
        $keepMonthly = $this->int($backup, 'keep_monthly_months') ?? 0;
        $keepYearly = $this->int($backup, 'keep_yearly_years') ?? 0;
        if ($keepWeekly < 104 || $keepWeekly > 520
            || $keepMonthly < 24 || $keepMonthly > 120
            || $keepYearly < 2 || $keepYearly > 10) {
            $problems[] = 'Retention backup fuori dai 24 mesi decisi con tetto (104-520 settimane, 24-120 mensili, 2-10 annuali: REQ-32).';
        }
        if (($backup['space_cap_deletes_oldest'] ?? true) !== false) {
            $problems[] = 'Un tetto di spazio che cancella i backup piu vecchi puo violare i 24 mesi (REQ-32).';
        }

        $clean = $this->minutes($backup['clean_at'] ?? null);
        $run = $this->minutes($backup['run_at'] ?? null);
        $monitor = $this->minutes($backup['monitor_at'] ?? null);
        // D148 (#73): anche un tetto alla distanza. Solo il minimo
        // lasciava clean a mezzanotte, run mezz'ora dopo e monitor
        // a fine giornata: il backup fallito si scopre quasi un
        // giorno dopo, dentro l'RPO sulla carta e fuori nella
        // sostanza. Finestra notturna compatta: 30-240 minuti.
        // D164 (#73): il tetto per coppia lasciava clean a
        // mezzanotte, run alle quattro e monitor alle otto (240 e
        // 240, totale otto ore) e una finestra compatta a
        // mezzogiorno passava come quella notturna decisa, con
        // clean e run in giornata lavorativa. Anche il totale sta
        // entro 240 minuti e le finestre fuori dalle 06:00-20:00.
        // D184 (#73): bordi inclusi erano diurni travestiti da
        // notte (monitor 06:00, clean 20:00): fuori vuol dire
        // strettamente prima delle 06:00 o dopo le 20:00.
        $night = static fn (?int $minute): bool => $minute !== null
            && ($minute > 1200 || $minute < 360);
        if ($clean === null || $run === null || $monitor === null
            || $run - $clean < 30 || $monitor - $run < 30
            || $run - $clean > 240 || $monitor - $run > 240
            || $monitor - $clean > 240
            || ! $night($clean) || ! $night($run) || ! $night($monitor)) {
            $problems[] = 'Finestre backup non ordinate con 30-240 minuti fra clean, run e monitor, totale entro 240 e fuori dalle 06:00-20:00.';
        }
        // D66 (#73): finestra nell'ora che il cambio ora cancella o
        // ripete nel fuso deciso. Le 02:00 Europe/Rome di fine marzo
        // non esistono: quel giorno il backup non parte e il RPO di
        // 24 ore (REQ-31) salta in silenzio fino al monitor.
        if (is_string($timezone) && \in_array($timezone, \DateTimeZone::listIdentifiers(), true)) {
            foreach ([$clean, $run, $monitor] as $window) {
                if ($window !== null && $this->inDstGapOrRepeat($timezone, $window)) {
                    $problems[] = 'Finestra backup nell ora inesistente o ripetuta del cambio ora nel fuso deciso: quel giorno il backup salta o parte due volte (REQ-31).';
                    break;
                }
            }
        }

        if (($this->int($backup, 'maximum_age_days') ?? 99) > 1 || ($this->int($backup, 'maximum_age_days') ?? 0) < 1) {
            $problems[] = 'Eta massima backup diversa da 1 giorno: il RPO di 24 ore (REQ-31) non regge.';
        }
        $copies = $this->int($backup, 'copies_target') ?? 0;
        if ($copies < 2 || $copies > 5) {
            $problems[] = 'Obiettivo fuori dalle due copie backup in domini di guasto distinti (2-5 decise).';
        }
        $restore = $this->int($backup, 'restore_test_every_days') ?? 999;
        if ($restore < 1 || $restore > 90) {
            $problems[] = 'Prova di restore non almeno trimestrale (90 giorni): un backup mai ripristinato non e dimostrato.';
        }
        $warn = $this->int($backup, 'storage_warn_percent') ?? 0;
        if ($warn < 50 || $warn > 95) {
            $problems[] = 'Soglia di avviso spazio backup fuori dal 50-95% deciso.';
        }

        return $problems;
    }

    /**
     * Vero se l'orario (minuti da mezzanotte locale) cade, in qualche
     * transizione DST del fuso, nell'intervallo locale cancellato
     * (offset che cresce) o ripetuto (offset che cala). Si guardano
     * le transizioni di un anno a cavallo di oggi: la regola del
     * fuso, non una data singola.
     */
    private function inDstGapOrRepeat(string $timezone, int $minutes): bool
    {
        $zone = new \DateTimeZone($timezone);
        $now = time();
        $transitions = $zone->getTransitions($now - 366 * 86400, $now + 366 * 86400);
        if (! is_array($transitions)) {
            return false;
        }
        $previousOffset = null;
        foreach ($transitions as $transition) {
            $offset = $transition['offset'];
            $ts = $transition['ts'];
            if ($previousOffset !== null && $offset !== $previousOffset) {
                // Intervallo locale colpito: da ts+min(offset) a
                // ts+max(offset) in ora locale; conta solo l'orario.
                // D80 (#73): intervallo a cavallo di mezzanotte
                // (America/Santiago ripete 23:00-24:00): il modulo
                // lo avvolgeva, start > end, e la finestra sfuggiva.
                // Salto di un giorno intero (offset +-24h): ogni
                // orario di quel giorno non esiste.
                if (abs($offset - $previousOffset) >= 86400) {
                    return true;
                }
                $start = ($ts + min($offset, $previousOffset)) % 86400;
                $end = ($ts + max($offset, $previousOffset)) % 86400;
                if ($start < 0) {
                    $start += 86400;
                }
                if ($end < 0) {
                    $end += 86400;
                }
                $at = $minutes * 60;
                if ($start < $end && $at >= $start && $at < $end) {
                    return true;
                }
                if ($start > $end && ($at >= $start || $at < $end)) {
                    return true;
                }
            }
            $previousOffset = $offset;
        }

        return false;
    }

    /**
     * Come inDstGapOrRepeat, ma solo se la transizione cade nel
     * giorno della settimana deciso (D113 #75): la manutenzione
     * domenicale alle 02:30 Europe/Rome e' nell'ora cancellata o
     * ripetuta, quella del lunedi' allo stesso orario no.
     * D129 (#75): conta l'intera finestra, non solo l'inizio:
     * domenica 01:30 per 120 minuti attraversa il buco 02:00-03:00
     * con l'inizio fuori. Aritmetica in minuti della settimana,
     * con gli spostamenti di una settimana ai bordi.
     */
    private function inDstGapOrRepeatOnWeekday(string $timezone, int $minutes, int $weekday, int $duration): bool
    {
        $zone = new \DateTimeZone($timezone);
        $now = time();
        $transitions = $zone->getTransitions($now - 366 * 86400, $now + 366 * 86400);
        if (! is_array($transitions)) {
            return false;
        }
        $maintStart = ($weekday - 1) * 1440 + $minutes;
        $maintEnd = $maintStart + max($duration, 1);
        $previousOffset = null;
        foreach ($transitions as $transition) {
            $offset = $transition['offset'];
            $ts = $transition['ts'];
            if ($previousOffset !== null && $offset !== $previousOffset) {
                // Giorno locale dell'intervallo colpito.
                $gapWeekday = (int) gmdate('N', $ts + min($offset, $previousOffset));
                if (abs($offset - $previousOffset) >= 86400) {
                    if ($gapWeekday === $weekday) {
                        return true;
                    }
                } else {
                    $start = ($ts + min($offset, $previousOffset)) % 86400;
                    $end = ($ts + max($offset, $previousOffset)) % 86400;
                    if ($start < 0) {
                        $start += 86400;
                    }
                    if ($end < 0) {
                        $end += 86400;
                    }
                    if ($end <= $start) {
                        $end += 86400;
                    }
                    $gapStart = ($gapWeekday - 1) * 1440 + intdiv($start, 60);
                    $gapEnd = ($gapWeekday - 1) * 1440 + intdiv($end, 60);
                    foreach ([-10080, 0, 10080] as $shift) {
                        if ($maintStart + $shift < $gapEnd && $gapStart < $maintEnd + $shift) {
                            return true;
                        }
                    }
                }
            }
            $previousOffset = $offset;
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $staging
     * @return list<string>
     */
    private function stagingProblems(array $staging): array
    {
        $problems = $this->unknownKeyProblems($staging, ['promotion_checklist', 'promotion_weekdays', 'hotfix_requires_approver', 'promotion_approver_role', 'synthetic_data_refresh_days', 'access_review_days', 'restore_rehearsal_days'], 'continuity.staging');

        // Checklist stretta (D41 #75): doppioni, voci ignote o non-stringa
        // non sono una checklist piu' completa, sono una copia divergente
        // da config/staging.php che nessuno ha deciso.
        $declaredChecklist = $staging['promotion_checklist'] ?? null;
        $checklist = $this->stringList($declaredChecklist);
        if ($checklist === null
            || \count($checklist) !== \count(array_unique($checklist))
            || array_diff($checklist, self::REQUIRED_CHECKLIST) !== []) {
            $problems[] = 'Checklist staging non valida: servono solo le voci decise, senza doppioni ne voci ignote.';
            $checklist = is_array($declaredChecklist) ? array_values(array_filter($declaredChecklist, is_string(...))) : [];
        }
        $missing = array_diff(self::REQUIRED_CHECKLIST, $checklist);
        if ($missing !== []) {
            $problems[] = 'Checklist staging incompleta, mancano: '.implode(', ', $missing).'.';
        }

        // Weekday stretti: '5' stringa o 2.0 non si filtrano via in
        // silenzio lasciando [2] come se il venerdi' non fosse dichiarato.
        $weekdays = $this->intList($staging['promotion_weekdays'] ?? null);
        if ($weekdays === null || $weekdays === []
            || \count($weekdays) !== \count(array_unique($weekdays))
            || array_diff($weekdays, [1, 2, 3, 4]) !== []) {
            $problems[] = 'Promozione staging ammessa fuori lun-gio o con giorni non validi: il venerdi e il fine settimana sono esclusi dalla decisione.';
        }
        if (($staging['hotfix_requires_approver'] ?? false) !== true) {
            $problems[] = 'Hotfix di promozione senza approvatore nominato.';
        }
        // Il ruolo deciso (D21) vale anche nella copia continuity: un
        // ruolo diverso qui e' la promozione approvata da chiunque.
        if (($staging['promotion_approver_role'] ?? null) !== 'responsabile-tecnico') {
            $problems[] = 'Ruolo approvatore staging diverso da responsabile-tecnico: la promozione non ha un approvatore deciso.';
        }
        $refresh = $this->int($staging, 'synthetic_data_refresh_days') ?? 999;
        if ($refresh < 1 || $refresh > 30) {
            $problems[] = 'Rigenerazione dati sintetici staging non almeno mensile (30 giorni).';
        }
        $review = $this->int($staging, 'access_review_days') ?? 999;
        if ($review < 1 || $review > 90) {
            $problems[] = 'Revisione accessi staging non almeno trimestrale (90 giorni).';
        }
        $rehearsal = $this->int($staging, 'restore_rehearsal_days') ?? 999;
        if ($rehearsal < 1 || $rehearsal > 90) {
            $problems[] = 'Prova di restore in staging non almeno trimestrale (90 giorni).';
        }

        return $problems;
    }

    /**
     * @param  array<string, mixed>  $monitor
     * @return list<string>
     */
    private function monitorProblems(array $monitor): array
    {
        $problems = $this->unknownKeyProblems($monitor, ['endpoint', 'probe_interval_seconds', 'confirm_samples', 'locations', 'history_days', 'availability_target_percent', 'error_budget_warn_percent', 'error_budget_critical_percent', 'ack_minutes', 'escalate_after_minutes', 'monthly_report_by_day', 'maintenance_weekday', 'maintenance_start', 'maintenance_max_minutes', 'maintenance_lead_hours'], 'continuity.monitor');

        $probe = $this->int($monitor, 'probe_interval_seconds') ?? 9999;
        if ($probe < 30 || $probe > 300) {
            $problems[] = 'Intervallo probe monitor fuori dai 30-300 secondi decisi (default 60).';
        }
        $confirmSamples = $this->int($monitor, 'confirm_samples') ?? 0;
        if ($confirmSamples < 2 || $confirmSamples > 5) {
            $problems[] = 'Fermo dichiarato con campioni consecutivi falliti fuori dai 2-5 decisi: troppi campioni non dichiarano mai il fermo.';
        }
        // D100 (#75): tetti oltre ai pavimenti, come retention e copie:
        // 999 punti o 99999 giorni di storico dichiarano l'impossibile.
        $locations = $this->int($monitor, 'locations') ?? 0;
        if ($locations < 2 || $locations > 10) {
            $problems[] = 'Monitor fuori dai 2-10 punti di osservazione indipendenti decisi.';
        }
        $historyDays = $this->int($monitor, 'history_days') ?? 0;
        if ($historyDays < 395 || $historyDays > 3650) {
            $problems[] = 'Storico monitor fuori dai 395-3650 giorni decisi (13 mesi richiesti dal periodo annuale REQ-29).';
        }
        $endpoint = $monitor['endpoint'] ?? null;
        // D145 (#75): leet ripiegato (`/m0ck`, `/t3st`, `/draf7`): la
        // cifra che si legge come lettera dichiara quanto la parola.
        // Si giudicano entrambe le forme: il ripiegamento non deve
        // nascondere il suffisso cifra vero (`/test123`).
        $endpointForms = is_string($endpoint)
            ? [$endpoint, strtr($endpoint, ['0' => 'o', '1' => 'l', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b'])]
            : [];
        $endpointPlaceholder = false;
        foreach ($endpointForms as $endpointForm) {
            // D100 (#75): segnaposto incollato senza separatore
            // (`/healthtodo`) o sinonimo (`/mock`, `/pending`, `/temp`).
            // D145 (#75): sinonimi ambiente/italiani (`/sandbox`,
            // `/playground`, `/finto`, `/provvisorio`, `/simulato`).
            $endpointPlaceholder = $endpointPlaceholder
                || preg_match('/(?:todo|placeholder|changeme)/', $endpointForm) === 1
                // D161 (#75): plurali (`/tests`, `/bozze`: la s finale
                // non e' un separatore), underscore nei composti
                // (`/in_costruzione`, `/coming_soon`) e sinonimi
                // ambiente mai elencati (`/preprod`, `/collaudo`,
                // `/sviluppo`, `/dev`, `/qa`, `/uat`, `/beta`,
                // `/alpha`, `/mockup`, `/anteprima`, `/preview`,
                // `/sperimentale`, `/trial`) dichiarano lo stesso
                // segnaposto. `/devops`, `/alphabetic`, `/betania`
                // restano percorsi veri: il confine di segmento resta.
                || preg_match('/(?:^|[\/_-])(?:examples?\d*|samples?\d*|dumm(?:y|ies)\d*|tbd\d*|xxx+|tests?\d*|staging\d*|mocks?\d*|fakes?\d*|demos?\d*|wips?\d*|fixmes?\d*|pendings?\d*|temps?\d*|tmp\d*|lorem\d*|bozz[ae]\d*|prov[ae]\d*|segnapost[oi]\d*|esemp(?:io|i)\d*|da[-_]definire\d*|dadefinire\d*|drafts?\d*|stubs?\d*|skeletons?\d*|coming[-_]soon|under[-_]construction|sandbox(?:es)?\d*|playgrounds?\d*|fint[oaie]\d*|provvisor(?:io|ia|ie|i)\d*|temporane[oaie]\d*|simulat[oaie]\d*|in[-_]costruzione|lavori[-_]in[-_]corso|pre-?prod(?:uction)?\d*|collaudo\d*|sviluppo\d*|dev(?:elop(?:ment)?)?\d*|qa\d*|uat\d*|beta\d*|alpha\d*|prototip[oi]\d*|prototypes?\d*|mockups?\d*|anteprima\d*|previews?\d*|sperimental[ei]\d*|experimental\d*|trials?\d*|to[-_]do|fix[-_]me|change[-_]me|place[-_]holder|work[-_]in[-_]progress|in[-_]progress|in[-_]corso|da[-_](?:fare|completare|verificare|aggiornare|decidere|inserire|compilare)|non[-_]definit[oaie]|comingsoon|underconstruction|incostruzione|lavoriincorso|testing|mocking|testbed|stage|stg|non-?prod|canary|pilota|pilot|nightly|snapshot|release[-_]candidate|collaudi|anteprime|sviluppi|betas|alphas|(?:test|mock|fake|demo|sample|dummy|seed|fixture|stub|draft)data|loremipsum|foo|foobar|asdf|qwerty|non-?production|pre-?release|releasecandidate|rc\d*|not[-_]?ready|(?:launching|opening|arriving)[-_]soon|under[-_]maintenance|in[-_](?:allestimento|preparazione|definizione)|prossimamente|presto[-_]disponibile|seeds?|fixtures?|faker|ipsum|dolor|hello[-_]world|helloworld|acme|globex|initech|john[-_]doe|jane[-_]doe|your[-_]domain|yourdomain|domain[-_]name|sitename|site[-_]name|company[-_]name|integration|acceptance|e2e|smoke(?:[-_]?test)?|load[-_]?test|perf(?:[-_]?test)?|sit|pre[-_]?live|soft[-_]?launch|dark[-_]?launch|in[-_]development|under[-_]development|in[-_]beta|beta[-_]testing|alpha[-_]testing|(?:test|testing|qa|uat)[-_]environment|maintenance(?:[-_]mode)?|in[-_]manutenzione|manutenzione|offline|not[-_]?live|unavailable|closed|chiuso|sospeso|disattivato|spento|down|johndoe|janedoe|johnsmith|janesmith|companyname|domainname|yourname|yourcompany|yourwebsite|mysite|mywebsite|website[-_]name|business[-_]name|amet|consectetur|adipiscing|elit|eiusmod|incididunt|aliqua|baz|qux|quux|corge|grault|garply|waldo|plugh|xyzzy|thud|integrations|load[-_]?tests|maintenancemode|undermaintenance|offlinemode|scheduledmaintenance|plannedmaintenance|disabled|inactive|deactivated|blocked|suspended|revoked|archived|expired|deleted|removed|hidden|locked|paused|frozen|standby|on[-_]hold|awaiting|unpublished|unreleased|unsupported|obsolete|deprecated|decommissioned|retired|terminated|sunset|end[-_]of[-_]life|eol|oos|out[-_]of[-_]service|out[-_]of[-_]order|under[-_]development|in[-_]progress|in[-_]review|under[-_]review|not[-_]approved|unapproved|not[-_]verified|unverified|early[-_]access|invite[-_]only|debug|outage|blackout|disruption|degraded|sospesa|chiusa|disattivata|spenta|bloccato|bloccata|archiviato|archiviata|scaduto|scaduta|revocato|revocata|inattivo|inattiva|non[-_]?attivo|non[-_]?attiva|indisponibile|irraggiungibile|inaccessibile|fuori[-_]servizio|fuori[-_]uso|in[-_]riparazione|in[-_]bozza|pre[-_]?produzione|non[-_]produzione|in[-_]verifica|in[-_]rilascio|in[-_]pubblicazione|in[-_]dismissione|in[-_]chiusura|obsoleto|obsoleta|dismesso|dismessa|ritirato|terminato|eliminato|soppresso|abolito|non[-_]supportato|fine[-_]vita|interruzione|disservizio|malfunzionamento|degradato|accesso[-_]anticipato|su[-_]invito|modalita[-_]debug|richard[-_]?roe|joe[-_]?bloggs|fred[-_]?bloggs|max[-_]?mustermann|mario[-_]?rossi|pinco[-_]?pallino|tizio[-_]?caio|sempronio|paperino|tempor|labore|dolore|magna|veniam|quis|nostrud|exercitation|ullamco|laboris|nisi|aliquip|commodo|consequat|duis|aute|irure|reprehenderit|voluptate|velit|esse|cillum|fugiat|pariatur|excepteur|sint|occaecat|cupidatat|proident|culpa|officia|deserunt|mollit|laborum|wibble|wobble|flob|toto|shutdown|powered[-_]?off|turned[-_]?off|switched[-_]?off|killed|stopped|halted|crashed|broken|faulty|unreachable|inaccessible|gone|missing|vanished|defunct|dormant|idle|waiting|queued|ferm[oa]|arrestat[oa]|interrott[oa]|guast[oa]|rott[oa]|mancante|scompars[oa]|dormiente|in[-_]?attesa|in[-_]?coda|non[-_]?operativ[oa]|john[-_]?public|joe[-_]?public|jane[-_]?public|average[-_]?joe|ordinary[-_]?joe|everyman|every[-_]?man|someone|somebody|anyone|anybody|nobody|anonymous|anon|unnamed|nameless|faceless|incognito|anonim[oa]|senza[-_]?nome|qualcuno|nessuno|chiunque|generic[oa]|utente[-_]?generico|persona[-_]?generica|signor[-_]?nessuno|mr[-_]?nobody|mister[-_]?x|mr[-_]?x|signor[-_]?x|persona[-_]?x|utente[-_]?x|user[-_]?x|person[-_]?x|dead|mort[oa]|deceased|lifeless|inert|inerte|immobile|motionless|disconnected|disconness[oa]|sconness[oa]|unplugged|scollegat[oa]|unresponsive|non[-_]?risponde|timeout|timed[-_]?out|failing|failed|failure|error|errore|crash|stuck|hung|hanging|jammed|kaput|malfunzionante|difettos[oa]|avariat[oa]|inutilizzabile|non[-_]?funzionante|inagibile|non[-_]?disponibile|non[-_]?raggiungibile|non[-_]?accessibile|fuori[-_]?linea|shut[-_]?down|powered[-_]?down|power[-_]?off|broken[-_]?down|downed|terminating|killing|stopping|halting|crashing|closing|passiv[oa]|quiescente|latente|congelat[oa]|incastrat[oa]|inchiodat[oa]|piantat[oa]|joe[-_]?schmo|joe[-_]?blow|john[-_]?q[-_]?public|jane[-_]?q[-_]?public|plain[-_]?jane|average[-_]?jane|ordinary[-_]?jane|joe[-_]?average|jane[-_]?average|zombies?|ghosts?|phantoms?|fantasm[ai]|spettr[oi]|cadaveri|cadavere|defunt[oaie]|estint[oaie]|corpse|cadaver|undead|revenant|sleeping|asleep|danneggiat[oaie]|irreparabile|inservibile|relitto|carcassa|scheletro|hollow|johnny[-_]?doe|joe[-_]?six[-_]?pack|common[-_](?:man|woman)|(?:man|woman)[-_]in[-_]the[-_]street|(?:uomo|donna)[-_]della[-_]strada|cittadin[oa][-_ ]medi[oa]|(?:average|ordinary)[-_](?:citizen|person)|typical[-_]user|utente[-_](?:tipic[oa]|medi[oa])|(?:uomo|donna|persona)[-_]qualunque|mumm(?:y|ies)|vampires?|werewol(?:f|ves)|demons?|devils?|monsters?|goblins?|witch(?:es)?|warlock|skulls?|tombs?|cemeter(?:y|ies)|graveyard|coffin|funeral|morgue|autopsy|buried|rotten|decayed|decomposing|bones|mummi[ae]|vampir[oi]|licantropo|demon[ei]|diavol[oi]|mostr[oi]|orco|orchi|strega|streghe|stregone|teschio|teschi|cranio|tomb[ae]|sepolcro|cimiter[oi]|bar[ae]|funerale|funerali|obitorio|autopsia|sepolt[oa]|marci[oa]|putrefatto|decomposto|ossa)(?:[\/_-]|$)/', $endpointForm) === 1
                // D113 (#75): segnaposto incollato alla parola salute, in
                // testa o in coda (`/mockhealth`, `/healthtest`): senza
                // separatore il segmento non lo tradiva. `/latest` e
                // `/contest` restano percorsi veri.
                // D129 (#75): cifra interposta (`/mock2health`), italiano
                // incollato (`/bozzahealth`) e draft/stub incollati.
                // D161 (#75): anche i sinonimi nuovi incollati
                // (`/preprodhealth`, `/healthbeta`, `/devhealth`).
                // D177 (#75): frase (`/to-do`, `/work-in-progress`),
                // composto incollato (`/comingsoon`), gerundio
                // (`/testing`) e sinonimi stage/stg/nonprod/canary/
                // pilota/nightly/snapshot/testbed, plurali italiani
                // collaudi/anteprime/sviluppi: stesso segnaposto.
                // `/progress`, `/corso`, `/stagecoach`, `/canarybird`
                // restano percorsi veri: il confine di segmento resta.
                // D194 (#75): seed/fixture/faker, ipsum, hello-world,
                // acme/globex, john-doe, your-domain, integration/
                // acceptance/e2e/smoke/perf/sit, prelive, soft/dark
                // launch, maintenance/offline/notlive/chiuso/sospeso/
                // spento/down e incollati a health: stesso segnaposto.
                // `/seedling`, `/performance`, `/site`, `/download`
                // restano percorsi veri: il confine di segmento resta.
                // D228 (#75): johnny-doe/joe-sixpack/common-man/
                // man-in-the-street/uomo-della-strada/cittadino-
                // medio/average-citizen/ordinary-person/typical-
                // user/utente-medio/uomo-qualunque e mummy/vampire/
                // werewolf/demon/devil/monster/goblin/witch/skull/
                // tomb/cemetery/coffin/funeral/morgue/autopsy/
                // buried/rotten/decayed e mummia/vampiro/
                // licantropo/demone/diavolo/mostro/orco/strega/
                // teschio/tomba/cimitero/bara/funerale/obitorio/
                // autopsia/sepolto/marcio/putrefatto/decomposto,
                // anche incollati a health: stesso segnaposto.
                // `/monstertruck`, `/witchcraft`, `/tombstone`,
                // `/skullcap`, `/mostra`, `/baratto` restano veri.
                // D219 (#75): joe-schmo/joe-blow/john-q-public/
                // plain-jane/average-jane e zombie/ghost/phantom/
                // fantasma/spettro/cadavere/defunto/estinto/corpse/
                // undead/sleeping/asleep/danneggiato/irreparabile/
                // inservibile/relitto/carcassa/scheletro,
                // anche incollati a health: stesso segnaposto.
                // `/ghostwriter`, `/zombieland`, `/phantomjs`,
                // `/sleepingbag` restano veri: il confine resta.
                // D215 (#75): john-public/average-joe/everyman/
                // someone/nobody/anonymous/anonimo/senza-nome/
                // qualcuno/nessuno/generico/signor-nessuno/mr-x e
                // morto/disconnesso/unresponsive/timeout/failed/
                // crash/stuck/kaput/malfunzionante/difettoso/
                // avariato/non-funzionante/inagibile/shut-down/
                // powered-down/broken-down/passivo/quiescente/
                // congelato/incastrato, anche incollati a health:
                // stesso segnaposto. `/deadline` e `/mortgage`
                // restano percorsi veri: il confine resta.
                // D207 (#75): richardroe/mariorossi/pincopallino/
                // sempronio/paperino, lorem tempor/labore/magna/
                // nostrud, wibble/wobble/toto, shutdown/powered-off/
                // stopped/broken/faulty/defunct/dormant/idle/waiting
                // e fermo/guasta/rotto/interrotto/mancante/in-attesa/
                // non-operativo, anche incollati a health: stesso
                // segnaposto. `/fermata` e `/waitingroom` restano veri.
                // D199 (#75): johndoe/companyname incollati, lorem
                // amet/consectetur, baz/qux/xyzzy, integrations/
                // loadtests, maintenancemode, disabled/standby/
                // deprecated/sunset/debug/outage e femminili
                // sospesa/chiusa/inattivo/indisponibile/obsoleto,
                // anche incollati a health: stesso segnaposto.
                // `/online`, `/uptime`, `/supported`, `/archive`
                // restano percorsi veri: il confine resta.
                // D183 (#75): incollato a data (`/testdata`),
                // `loremipsum`, `foo`, `nonproduction`, `rc`,
                // `notready` e frasi di attesa: stesso segnaposto.
                || preg_match('/(?:healthz?|ping|status|ready)\d*(?:todo|mock|fake|demo|test|temp|pending|wip|fixme|dummy|sample|example|staging|lorem|tbd|tmp|bozza|prova|segnaposto|esempio|draft|stub|skeleton|sandbox|playground|finto|finta|provvisorio|temporaneo|simulato|preprod|collaudo|beta|alpha|dev|mockup|anteprima|preview|prototipo|sviluppo|trial|testing|stage|canary|pilota|nightly|snapshot|testbed|comingsoon|nonproduction|notready|loremipsum|testdata|mockdata|prerelease|releasecandidate|offline|maintenance|seed|faker|acme|ipsum|fixture|disabled|standby|johndoe|janedoe|amet|baz|deprecated|sospesa|inattivo|obsoleto|hidden|locked|paused|frozen|archived|expired|deleted|removed|blocked|suspended|revoked|inactive|deactivated|unsupported|sunset|debug|outage|blackout|degraded|indisponibile|shutdown|richardroe|joebloggs|maxmustermann|mariorossi|pincopallino|wibble|wobble|fermo|ferma|guasto|guasta|rotto|broken|faulty|unavailable|unreachable|stopped|halted|crashed|defunct|dormant|paperino|sempronio|labore|magna|nostrud|dead|morto|morta|anonimo|anonima|timeout|crash|stuck|error|errore|disconnected|kaput|everyman|anonymous|nobody|failed|failure|unresponsive|malfunzionante|zombie|ghost|phantom|fantasma|spettro|cadavere|defunto|sleeping|danneggiato|corpse|mummy|monster|mostro|tomba|vampire|vampiro)/', $endpointForm) === 1
                || preg_match('/(?:todo|mock|fake|demo|test|temp|pending|wip|fixme|dummy|sample|example|staging|lorem|tbd|tmp|bozza|prova|segnaposto|esempio|draft|stub|skeleton|sandbox|playground|finto|finta|provvisorio|temporaneo|simulato|preprod|collaudo|beta|alpha|dev|mockup|anteprima|preview|prototipo|sviluppo|trial|testing|stage|canary|pilota|nightly|snapshot|testbed|comingsoon|nonproduction|notready|loremipsum|testdata|mockdata|prerelease|releasecandidate|offline|maintenance|seed|faker|acme|ipsum|fixture|disabled|standby|johndoe|janedoe|amet|baz|deprecated|sospesa|inattivo|obsoleto|hidden|locked|paused|frozen|archived|expired|deleted|removed|blocked|suspended|revoked|inactive|deactivated|unsupported|sunset|debug|outage|blackout|degraded|indisponibile|shutdown|richardroe|joebloggs|maxmustermann|mariorossi|pincopallino|wibble|wobble|fermo|ferma|guasto|guasta|rotto|broken|faulty|unavailable|unreachable|stopped|halted|crashed|defunct|dormant|paperino|sempronio|labore|magna|nostrud|dead|morto|morta|anonimo|anonima|timeout|crash|stuck|error|errore|disconnected|kaput|everyman|anonymous|nobody|failed|failure|unresponsive|malfunzionante|zombie|ghost|phantom|fantasma|spettro|cadavere|defunto|sleeping|danneggiato|corpse|mummy|monster|mostro|tomba|vampire|vampiro)\d*(?:healthz?|ping|status|ready)/', $endpointForm) === 1;
        }
        if (! is_string($endpoint) || preg_match('/\A\/[a-z0-9][a-z0-9\/_-]*\z/', $endpoint) !== 1
            || str_contains($endpoint, '//')
            || $endpointPlaceholder) {
            $problems[] = 'Endpoint monitor non valido: serve un percorso locale (deciso: /health), non un URL esterno, vuoto o segnaposto.';
        }
        $target = $monitor['availability_target_percent'] ?? null;
        if ((! is_int($target) && ! is_float($target)) || ! is_finite((float) $target)
            || (float) $target < 99.5 || (float) $target > 100.0) {
            $problems[] = 'Obiettivo di disponibilita fuori dal 99,5-100% del REQ-29 (numero vero, non stringa).';
        }
        $warn = $this->int($monitor, 'error_budget_warn_percent') ?? 0;
        $critical = $this->int($monitor, 'error_budget_critical_percent') ?? 0;
        if ($warn < 1 || $critical <= $warn || $critical > 100) {
            $problems[] = 'Soglie error budget non crescenti entro il 100% (deciso: avviso 50%, critico 80%).';
        }
        if (($this->int($monitor, 'ack_minutes') ?? 9999) > 30 || ($this->int($monitor, 'ack_minutes') ?? 0) < 1) {
            $problems[] = 'Presa in carico alert oltre i 30 minuti decisi.';
        }
        $escalate = $this->int($monitor, 'escalate_after_minutes') ?? 0;
        if ($escalate <= ($this->int($monitor, 'ack_minutes') ?? 0) || $escalate > 240) {
            $problems[] = 'Escalation alert non dopo la presa in carico entro 4 ore (deciso: 120 minuti).';
        }
        $reportDay = $this->int($monitor, 'monthly_report_by_day') ?? 99;
        if ($reportDay < 1 || $reportDay > 10) {
            $problems[] = 'Report mensile di disponibilita oltre il giorno 10 (deciso: entro il 5).';
        }
        $maintenanceWeekday = $this->int($monitor, 'maintenance_weekday') ?? 0;
        $maintenanceLead = $this->int($monitor, 'maintenance_lead_hours') ?? 0;
        if ($maintenanceWeekday < 1 || $maintenanceWeekday > 7
            || ($this->int($monitor, 'maintenance_max_minutes') ?? 9999) > 120
            || ($this->int($monitor, 'maintenance_max_minutes') ?? 0) < 1
            || $maintenanceLead < 48
            || $maintenanceLead > 720
            || $this->minutes($monitor['maintenance_start'] ?? null) === null) {
            $problems[] = 'Finestra di manutenzione con giorno non valido (intero 1-7), oltre 2 ore, preavviso fuori dalle 48-720 ore o inizio non valido.';
        }

        return $problems;
    }

    /**
     * @param  array<string, mixed>  $dr
     * @return list<string>
     */
    private function disasterRecoveryProblems(array $dr): array
    {
        $problems = $this->unknownKeyProblems($dr, ['rto_working_hours', 'rpo_hours', 'ack_minutes', 'status_update_every_minutes', 'provider_takeover_target_minutes', 'targets_minutes', 'minimum_buffer_minutes', 'working_calendar'], 'continuity.disaster_recovery');

        if (($this->int($dr, 'rto_working_hours') ?? 0) !== 12) {
            $problems[] = 'RTO diverso dalle 12 ore lavorative del REQ-30.';
        }
        if (($this->int($dr, 'rpo_hours') ?? 0) !== 24) {
            $problems[] = 'RPO diverso dalle 24 ore del REQ-31.';
        }
        if (($this->int($dr, 'ack_minutes') ?? 9999) > 30 || ($this->int($dr, 'ack_minutes') ?? 0) < 1) {
            $problems[] = 'Presa in carico segnalazione DR oltre i 30 minuti decisi.';
        }
        $update = $this->int($dr, 'status_update_every_minutes') ?? 0;
        if ($update < 30 || $update > 240) {
            $problems[] = 'Aggiornamento di stato DR fuori dai 30-240 minuti (deciso: ogni 120).';
        }

        $targets = $dr['targets_minutes'] ?? null;
        $targets = is_array($targets) ? $targets : [];
        $problems = [...$problems, ...$this->unknownKeyProblems(
            $this->section(['x' => $targets], 'x'),
            ['application', 'database_mysql', 'database_user', 'database_limesurvey', 'files', 'invite_smoke', 'token_smoke'],
            'continuity.disaster_recovery.targets_minutes',
        )];
        $sum = 0;
        foreach (['application', 'database_mysql', 'database_user', 'database_limesurvey', 'files', 'invite_smoke', 'token_smoke'] as $component) {
            $minutes = $targets[$component] ?? null;
            if (! is_int($minutes) || $minutes < 1) {
                $problems[] = 'Target DR mancante o non positivo per il componente '.$component.'.';
            } else {
                $sum += $minutes;
            }
        }
        $takeover = $this->int($dr, 'provider_takeover_target_minutes') ?? 9999;
        $buffer = $this->int($dr, 'minimum_buffer_minutes') ?? 0;
        if ($buffer < 60 || $takeover < 1 || $takeover + $sum + $buffer > 12 * 60) {
            $problems[] = 'Budget DR senza buffer di almeno 60 minuti dentro le 12 ore lavorative (target, non misure).';
        }

        $calendar = $dr['working_calendar'] ?? null;
        $calendar = is_array($calendar) ? $calendar : [];
        $problems = [...$problems, ...$this->unknownKeyProblems(
            $this->section(['x' => $calendar], 'x'),
            ['timezone', 'working_days', 'day_start', 'day_end', 'holidays'],
            'continuity.disaster_recovery.working_calendar',
        )];
        // Festivi: null = non dichiarati (readiness li nomina), oppure
        // lista stretta di date vere senza doppioni; 'mai' non e' un
        // calendario, e nemmeno la sua forma equivalente (D76 #75):
        // lista vuota o solo date passate dichiara nessun festivo futuro.
        // La lista si stringe a sole stringhe prima di cercare i doppioni:
        // array_unique su un festivo scritto come array alzava «Array to
        // string conversion» e il controllo cadeva invece di nominarlo.
        $holidays = $calendar['holidays'] ?? null;
        $holidayDays = $this->stringList($holidays);
        $holidaysValid = $holidays === null || ($holidayDays !== null && $holidayDays !== []
            && \count($holidayDays) === \count(array_unique($holidayDays))
            && array_filter($holidayDays, static function (string $day): bool {
                $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $day);

                return $parsed === false || $parsed->format('Y-m-d') !== $day;
            }) === []
            // D91 (#75) + D94 (#73): festivo feriale entro 366 giorni
            // (parse stretto, niente date impossibili) e orizzonte
            // calendario di almeno 365 giorni: una data sola domani
            // o fra dieci anni non copre l'RTO.
            // D103 (#73): due festivi soli (domani e fra un anno)
            // passavano copertura e orizzonte dichiarando un
            // calendario quasi senza feste. Un calendario vero ha
            // almeno sei festivi feriali nell'anno.
            // D116 (#73): sei festivi ammassati in due settimane piu'
            // uno fra un anno passavano conteggio e orizzonte,
            // dichiarando dieci mesi senza feste. Serve almeno un
            // festivo feriale in ogni trimestre dell'anno dichiarato.
            // D132 (#73): agli estremi dei trimestri (inizio del
            // primo, fine del secondo) restano circa 180 giorni
            // senza feste con trimestri tutti coperti: fra due
            // festivi feriali dichiarati non ci stanno piu' di 120
            // giorni, o mezzo anno resta senza feste sulla carta.
            && $this->holidaysCoverYear($holidayDays)
            && max($holidayDays) >= date('Y-m-d', time() + 365 * 86400));
        // Giorni lavorativi stretti (D53 #75): '5' stringa o 2.0 non si
        // filtrano via in silenzio, i doppioni non allargano la settimana.
        $days = $this->intList($calendar['working_days'] ?? null);
        // Settimana lavorativa decisa lun-ven (D76 #75): un solo giorno
        // allunga le 12 ore lavorative RTO a settimane di calendario.
        $daysValid = $days !== null
            && \count($days) === \count(array_unique($days))
            && array_diff([1, 2, 3, 4, 5], $days) === []
            && array_diff($days, [1, 2, 3, 4, 5]) === [];
        $start = $this->minutes($calendar['day_start'] ?? null);
        $end = $this->minutes($calendar['day_end'] ?? null);
        // D91 (#75): fascia decisa diurna (09:00-18:00): 6-12 ore fra
        // le 06:00 e le 20:00. Una giornata di 24 ore o notturna
        // accorcia le 12 ore RTO sulla carta. Fuso esatto, senza trim:
        // ' Europe/Rome ' non e' il fuso che il consumatore legge.
        if (! is_string($calendar['timezone'] ?? null)
            || ! \in_array($calendar['timezone'], \DateTimeZone::listIdentifiers(), true)
            || ! $holidaysValid
            || ! $daysValid
            || $start === null || $end === null
            || $end - $start < 6 * 60 || $end - $start > 12 * 60
            || $start < 6 * 60 || $end > 20 * 60) {
            $problems[] = 'Calendario lavorativo DR vuoto o fascia fuori dalle 6-12 ore diurne (06:00-20:00): le 12 ore lavorative non sono definite.';
        }

        return $problems;
    }

    /**
     * Festivi feriali dichiarati che coprono l'anno (D103 + D116 +
     * D132 #73): almeno sei entro 366 giorni, almeno uno in ogni
     * trimestre mobile (0-91, 92-183, 184-275, 276-366 giorni) e
     * mai piu' di 120 giorni fra due festivi feriali consecutivi.
     * Ammassati in una settimana, o agli estremi dei trimestri con
     * mezzo anno vuoto in mezzo, non sono un calendario: l'RTO in
     * ore lavorative si accorcia sulla carta per il resto dell'anno.
     *
     * @param  list<string>  $holidayDays
     */
    private function holidaysCoverYear(array $holidayDays): bool
    {
        $today = date('Y-m-d');
        $todayParsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $today);
        $todayTimestamp = $todayParsed === false ? time() : $todayParsed->getTimestamp();
        $quarters = [false, false, false, false];
        $offsets = [];
        foreach ($holidayDays as $day) {
            $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $day);
            if ($parsed === false || $parsed->format('Y-m-d') !== $day
                || $day < $today || $day > date('Y-m-d', time() + 366 * 86400)
                || (int) $parsed->format('N') > 5) {
                continue;
            }
            $offsets[] = (int) round(($parsed->getTimestamp() - $todayTimestamp) / 86400);
            $quarter = $day <= date('Y-m-d', time() + 91 * 86400) ? 0
                : ($day <= date('Y-m-d', time() + 183 * 86400) ? 1
                : ($day <= date('Y-m-d', time() + 275 * 86400) ? 2 : 3));
            $quarters[$quarter] = true;
        }
        sort($offsets);
        $maxGap = 0;
        for ($i = 1; $i < \count($offsets); $i++) {
            $maxGap = max($maxGap, $offsets[$i] - $offsets[$i - 1]);
        }

        return \count($offsets) >= 6 && ! \in_array(false, $quarters, true) && $maxGap <= 120;
    }
}
