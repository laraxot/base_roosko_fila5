<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

use Modules\User\Models\SsoProvider;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/is-registration-enabled-action.md
 *
 * @contract docs/contracts/is-registration-enabled-action.md
 */
class IsRegistrationEnabledAction
{
    use QueueableAction;

    /**
     * Execute the action.
     */
    public function execute(): bool
    {
        // Chiave assente o valorizzata a null (es. env non impostata): vale il default, registrazione attiva.
        // Stringa falsa (`false`/`off`/`no` da config JSON o host condiviso)
        // non e' true: col cast `(bool)` la registrazione chiusa si
        // riapriva e con lei l'aggancio per email, che resta decisione
        // di Marco (#122, tredicesimo giro). Valore ignoto: chiusa.
        return SsoProvider::booleanConfigValue(config('socialite.registration'), true, false);
    }
}
