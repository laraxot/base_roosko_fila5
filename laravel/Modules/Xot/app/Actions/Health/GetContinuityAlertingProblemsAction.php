<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_match;
use function Safe\preg_replace;

/**
 * I guasti silenziosi della catena di avviso: un destinatario che non recapita, un backup sul server.
 *
 * REQ-29 e REQ-31/32 della gara Viveracqua (module_quaeris_fila5#167, #73). I valori di difetto di
 * `config/health.php` e `config/backup.php` sono `ops@example.com`, e `BACKUP_DISK_DRIVER` vale
 * `local`. In produzione sono tre guasti che non hanno sintomo: un avviso non recapitato non produce
 * niente da guardare, e un backup sul disco del server si perde insieme al server.
 *
 * Azione pura: riceve i tre valori, non legge la configurazione e non tocca niente. Chi li legge e'
 * `ContinuityAlertingCheck`. Stesso schema di `GetDisasterRecoveryVerdictByMeasurementsAction`
 * (ADR Quaeris `0254-dr-readiness-fail-closed-12-ore-lavorative`): il giudizio si prova senza applicazione
 * e senza database, l'accesso alla configurazione resta in un punto solo.
 *
 * QA avversaria quinto giro (#167): il driver `LOCAL` o con spazi (anche Unicode)
 * passava come disco remoto, un destinatario con dominio letterale IP
 * (`ops@[127.0.0.1]`) passava come recapito vero, e le voci non stringa in un elenco
 * di destinatari si scartavano in silenzio. La forma `address`/`name` che Laravel
 * accetta per i destinatari ora si legge per l'indirizzo, non per il nome.
 *
 * Sesto giro QA avversaria (#167/#73): domini locali o privati (`.local`,
 * `.lan`, `.internal`, `.home`) hanno la forma di un indirizzo valido ma non
 * recapitano fuori dal server/LAN: sono segnaposto come quelli riservati.
 */
class GetContinuityAlertingProblemsAction
{
    use QueueableAction;

    /**
     * Domini riservati agli esempi (RFC 2606 e 6761): un indirizzo qui dentro non recapita.
     *
     * Stessa regola di `Modules/Xot/tests/Unit/Docs/TestDataHasNoRealEmailsTest.php`, applicata
     * all'opposto: li' vieta i domini veri nelle fixture, qui vieta quelli finti in produzione.
     */
    /** @var list<string> */
    private const array RESERVED_DOMAINS = ['example.com', 'example.net', 'example.org'];

    /** @var list<string> */
    private const array RESERVED_TLDS = ['test', 'example', 'invalid', 'localhost', 'local', 'lan', 'internal', 'home', 'corp', 'intranet', 'onion', 'arpa', 'alt', 'localdomain', 'i2p', 'bit', 'exit', 'bazar', 'coin', 'emc', 'lib'];

    /**
     * @param  mixed  $healthAlertTo  destinatario di `health.notifications.mail.to`
     * @param  mixed  $backupAlertTo  destinatario di `backup.notifications.mail.to`
     * @param  string|null  $backupDiskDriver  driver di `filesystems.disks.backup.driver`
     * @return list<string> i problemi trovati, vuoto se la configurazione regge
     */
    public function execute(mixed $healthAlertTo, mixed $backupAlertTo, ?string $backupDiskDriver = null): array
    {
        $problemi = [
            ...$this->problemiIndirizzi($healthAlertTo, 'HEALTH_ALERT_EMAIL', 'gli avvisi dei controlli di salute (REQ-29)'),
            ...$this->problemiIndirizzi($backupAlertTo, 'BACKUP_ALERT_EMAIL', 'gli avvisi di backup fallito (REQ-31)'),
            $this->problemaDisco($backupDiskDriver),
        ];

        return array_values(array_filter($problemi, static fn (?string $p): bool => $p !== null));
    }

    /**
     * I problemi di **tutti** i destinatari configurati per una variabile.
     *
     * `mail.to` di Spatie Health e di laravel-backup accetta sia una stringa sia un elenco, quindi
     * leggerlo come sola stringa vuol dire non guardare il secondo destinatario: proprio quello
     * aggiunto perche' il primo non bastava. Un elenco con dentro un segnaposto e' un elenco che in
     * parte non recapita, e va detto per l'indirizzo che non va, non per il gruppo.
     *
     * Pubblico perche' questa classe e' l'**unico** posto in cui si decide se un destinatario di
     * avviso recapita: `BackupConfigurationCheck` giudica lo stesso `backup.notifications.mail.to`
     * e prima lo faceva con una regola propria (`/@example\.(com|org|net)$/`), che diceva «ok» su
     * `ops@qualcosa.invalid` e su `root@localhost` mentre questa classe li rifiutava. Due verdetti
     * opposti sullo stesso valore sono peggio di nessun verdetto: chi legge il check del backup si
     * fida del piu' indulgente.
     *
     * @return list<string>
     */
    public function problemiIndirizzi(mixed $valore, string $variabile, string $scopo): array
    {
        [$indirizzi, $vociNonValide] = $this->indirizzi($valore);

        if ($indirizzi === [] && $vociNonValide === 0) {
            return [\sprintf('%s non e\' impostata: %s non hanno destinatario.', $variabile, $scopo)];
        }

        $problemi = [];
        if ($vociNonValide > 0) {
            $problemi[] = \sprintf(
                '%s contiene un destinatario non valido: %s non partono per tutti i destinatari configurati.',
                $variabile,
                $scopo,
            );
        }
        foreach ($indirizzi as $indirizzo) {
            $problema = $this->problemaIndirizzo($indirizzo, $variabile, $scopo);
            if ($problema !== null) {
                $problemi[] = $problema;
            }
        }

        return $problemi;
    }

    /**
     * Gli indirizzi dentro una configurazione che puo' essere stringa, elenco di stringhe,
     * forma `address`/`name` (singola o in elenco) o altro; e quante voci non sono
     * destinatari validi.
     *
     * Una voce non valida in elenco non si scarta in silenzio (QA quinto giro): chi l'ha
     * configurata crede che anche quel destinatario riceva l'avviso. Quel che non e'
     * stringa ne' elenco torna vuoto senza voci invalide, e chi chiama lo segnala come
     * «non impostata», che e' la verita' dal punto di vista di chi aspetta l'avviso.
     *
     * @return array{0: list<string>, 1: int}
     */
    private function indirizzi(mixed $valore): array
    {
        if (\is_string($valore)) {
            return trim($valore) === '' ? [[], 0] : [[trim($valore)], 0];
        }

        if (! \is_array($valore)) {
            return [[], 0];
        }

        if (array_key_exists('address', $valore)) {
            $address = $valore['address'];
            // Cluster AN: chiavi oltre address/name (un secondo destinatario
            // a fianco) Laravel le ignora: chi le ha configurate crede che
            // ricevano l'avviso, e scartarle in silenzio e' il guasto.
            $extra = \count(array_diff(array_keys($valore), ['address', 'name']));

            return \is_string($address) && trim($address) !== ''
                ? [[trim($address)], $extra]
                : [[], $extra + 1];
        }

        $indirizzi = [];
        // D242: elenco con chiavi associative o sparse
        // (['ops' => 'ops@ente.it']): i valori si leggevano e le
        // chiavi, dichiarazione morta accanto a quella buona,
        // nessuno le nominava.
        $vociNonValide = array_is_list($valore) ? 0 : 1;
        foreach ($valore as $voce) {
            if (\is_string($voce) && trim($voce) !== '') {
                $indirizzi[] = trim($voce);
            } elseif (\is_array($voce) && \is_string($voce['address'] ?? null) && trim($voce['address']) !== '') {
                $indirizzi[] = trim($voce['address']);
                $vociNonValide += \count(array_diff(array_keys($voce), ['address', 'name']));
            } else {
                $vociNonValide++;
            }
        }

        // D244: destinatario duplicato, anche in altra grafia di
        // caso: la stessa copia due volte non e' un secondo
        // destinatario, come le liste duplicate di D200.
        $canonici = array_map(static fn (string $indirizzo): string => mb_strtolower($indirizzo), $indirizzi);
        $vociNonValide += \count($canonici) - \count(array_unique($canonici));

        return [array_values(array_unique($indirizzi)), $vociNonValide];
    }

    /**
     * Un indirizzo manca davvero quando e' vuoto, quando non e' un indirizzo, o quando e' di un dominio
     * riservato agli esempi: in tutti e tre i casi l'avviso non arriva a nessuno.
     */
    private function problemaIndirizzo(string $indirizzo, string $variabile, string $scopo): ?string
    {
        if (filter_var($indirizzo, FILTER_VALIDATE_EMAIL) === false) {
            return \sprintf('%s non e\' un indirizzo valido (%s): %s non partono.', $variabile, $indirizzo, $scopo);
        }

        $dominio = mb_strtolower(mb_substr($indirizzo, (int) mb_strrpos($indirizzo, '@') + 1));
        if (str_starts_with($dominio, '[')) {
            return \sprintf(
                '%s ha un dominio letterale IP (%s): %s non hanno un recapito fuori dal server.',
                $variabile,
                $indirizzo,
                $scopo,
            );
        }
        if ($this->dominioRiservato($dominio)) {
            return \sprintf(
                '%s e\' ancora un indirizzo segnaposto di esempio (%s): %s non arrivano a nessuno.',
                $variabile,
                $indirizzo,
                $scopo,
            );
        }

        return null;
    }

    /**
     * Vero se il dominio e' riservato agli esempi e alla prova (RFC 2606 e 6761).
     *
     * Per elenco e non per espressione regolare: la versione a regex pretendeva un punto prima del
     * TLD riservato (`[a-z0-9-]+\.(test|example|invalid|localhost)`), quindi `qualcuno@localhost`
     * le sfuggiva — ed e' proprio l'indirizzo che si trova in un `.env` copiato di fretta. Qui il
     * dominio nudo e i suoi sottodomini contano entrambi.
     */
    private function dominioRiservato(string $dominio): bool
    {
        foreach (self::RESERVED_DOMAINS as $riservato) {
            if ($dominio === $riservato || str_ends_with($dominio, '.'.$riservato)) {
                return true;
            }
        }
        // Cluster BD: example con qualunque TLD (example.it, sub.example.eu)
        // e' lo stesso segnaposto; example-srl.it resta un dominio vero.
        if (preg_match('/(^|\.)example\.[a-z]{2,}$/', $dominio) === 1) {
            return true;
        }

        $tld = mb_substr($dominio, (int) mb_strrpos($dominio, '.') + 1);

        // Cluster AN: nessun TLD di una lettera esiste; arpa/alt/localdomain
        // sono speciali o locali (RFC 3172/9476) e non recapitano fuori.
        return mb_strlen($tld) < 2
            || \in_array($tld, self::RESERVED_TLDS, true) || \in_array($dominio, self::RESERVED_TLDS, true);
    }

    /**
     * Il backup deve stare su un disco che sopravvive al server. `local` e' il difetto di sviluppo.
     */
    private function problemaDisco(?string $driver): ?string
    {
        // `LOCAL`, ` local` o con spazi Unicode e' lo stesso disco locale travestito.
        $normalizzato = $driver === null
            ? ''
            : mb_strtolower(trim(preg_replace('/^\p{Z}+|\p{Z}+$/u', '', $driver)));

        if ($normalizzato === 'local') {
            return 'Il disco `backup` e\' locale (BACKUP_DISK_DRIVER): un backup sullo stesso server non '
                .'sopravvive al guasto che deve coprire (REQ-31/32).';
        }

        if ($normalizzato === '') {
            return 'Il disco `backup` non ha un driver: `backup:run` non ha dove scrivere (REQ-31/32).';
        }
        if ($normalizzato !== 's3') {
            return 'Il disco `backup` usa un driver non verificato per il backup fuori dal server in UE (REQ-31/32).';
        }

        return null;
    }
}
