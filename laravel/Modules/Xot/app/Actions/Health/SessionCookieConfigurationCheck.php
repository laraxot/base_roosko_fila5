<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

/**
 * Controllo di salute: il cookie di sessione in produzione viaggia solo su HTTPS e non e' leggibile da JavaScript
 * (REQ-27/REQ-33, module_quaeris_fila5#76).
 *
 * `config/session.php` legge `SESSION_SECURE_COOKIE` senza difetto (`null`, cioe' cookie senza `Secure`) e
 * `.env.example` la mette a `false`, giusto in sviluppo su `http://localhost`. In produzione, se nessuno la imposta,
 * il cookie che tiene la sessione di un operatore puo' partire in chiaro su una richiesta `http://`, e niente lo dice.
 * Il difetto non si cambia nel file di configurazione: il redirect da HTTP a HTTPS non e' nel codice
 * (`XotServiceProvider`, «da fare in htaccess»), e un `Secure` obbligatorio su un sito servito ancora in HTTP
 * spegnerebbe il login. Il controllo invece lo rende visibile su `/health`.
 *
 * Falliscono solo `secure` e `http_only`, che hanno una risposta giusta sola. `SESSION_ENCRYPT` resta una scelta: con
 * il driver `database` i dati di sessione stanno sul server e il cookie porta solo l'identificativo. `same_site=none`
 * senza `secure` il browser lo rifiuta da se'.
 */
final class SessionCookieConfigurationCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! app()->isProduction()) {
            return $result->shortSummary('non produzione')->ok();
        }

        $problems = [];
        if (config('session.secure') !== true) {
            $problems[] = 'il cookie di sessione non e\' marcato Secure e puo\' partire su HTTP (SESSION_SECURE_COOKIE=true)';
        }
        if (config('session.http_only') !== true) {
            $problems[] = 'il cookie di sessione e\' leggibile da JavaScript (SESSION_HTTP_ONLY=true)';
        }

        if ($problems === []) {
            return $result->shortSummary('ok')->ok();
        }

        return $result->shortSummary(\count($problems).' problemi')->failed('Cookie di sessione non sicuro: '.implode('; ', $problems).'.');
    }
}
