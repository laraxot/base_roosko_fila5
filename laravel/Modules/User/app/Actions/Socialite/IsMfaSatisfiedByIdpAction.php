<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Models\SsoProvider;
use Spatie\QueueableAction\QueueableAction;

/**
 * Decisione D1 #84 (Marco, 2026-12-17): dopo SSO il secondo fattore locale
 * resta la regola (MFA `required` in xra.php, il login SSO non marca la
 * sessione). Esenzione per gestore solo se TUTTE vere: una sola riga
 * `sso_providers` attiva per il provider, `settings.mfa_satisfied_by_idp`
 * esplicitamente vero, claim `amr` dell'IdP contenente `mfa`. Qualunque
 * dubbio = MFA locale. Reversibile togliendo la chiave da settings.
 */
final class IsMfaSatisfiedByIdpAction
{
    use QueueableAction;

    public function execute(string $provider, SocialiteUserContract $oauthUser): bool
    {
        $rows = SsoProvider::activeForProvider($provider);
        if ($rows->count() !== 1) {
            return false;
        }
        $settings = $rows->first()?->settings;
        if (! is_array($settings)
            || ! SsoProvider::booleanConfigValue($settings['mfa_satisfied_by_idp'] ?? null, false, false)) {
            return false;
        }
        if (! method_exists($oauthUser, 'getRaw')) {
            return false;
        }
        $raw = $oauthUser->getRaw();
        if (! is_array($raw)) {
            return false;
        }
        foreach ($raw as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            $claim = mb_strtolower(SsoProvider::canonicalConfigText(
                (string) substr(strrchr('/'.trim(SsoProvider::canonicalConfigText($key), '/'), '/') ?: '', 1)
            ));
            if ($claim !== 'amr') {
                continue;
            }
            $methods = is_array($value) ? $value : [$value];
            foreach ($methods as $method) {
                if (is_string($method)
                    && mb_strtolower(SsoProvider::canonicalConfigText($method)) === 'mfa') {
                    return true;
                }
            }
        }

        return false;
    }
}
