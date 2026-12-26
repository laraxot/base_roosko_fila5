<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\SsoProvider;
use Modules\User\Notifications\Auth\SsoAccountLinkedNotification;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Decisione D1 #122 (Marco, 2026-12-17: "decidi te"): a registrazione SSO
 * chiusa l'aggancio all'account locale esistente e' ammesso SOLO se tutte
 * le condizioni strette sono vere, fail-closed su ognuna:
 *
 * 1. `socialite.link_verified_email_when_registration_closed` non spenta
 *    (default attiva, valore ignoto = chiusa, reversibile da env);
 * 2. claim di verifica email ESPLICITAMENTE vero (`email_verified`/
 *    `xms_edov` e sinonimi gia' riconosciuti dal cancello): assente non
 *    basta, a differenza del percorso a registrazione aperta;
 * 3. esattamente una riga `sso_providers` attiva per il provider, con
 *    `domain_whitelist` configurata (allowlist del gestore), senza
 *    wildcard, che ammette il dominio dell'email;
 * 4. esattamente un account locale con quell'email normalizzata, attivo
 *    e non eliminato; ambiguo = nessun aggancio.
 *
 * Nessun account nuovo nasce qui. Audit su log (senza email in chiaro) e
 * notifica mail all'utente agganciato. Revoca: cancellare la riga
 * `socialite_users` creata; spegnere la chiave blocca nuovi agganci.
 */
final class LinkVerifiedEmailWhenRegistrationClosedAction
{
    use QueueableAction;

    public function execute(string $provider, SocialiteUserContract $oauthUser): ?SocialiteUser
    {
        if (! SsoProvider::booleanConfigValue(
            config('socialite.link_verified_email_when_registration_closed'),
            true,
            false,
        )) {
            return null;
        }
        $email = $oauthUser->getEmail();
        if (! is_string($email) || SsoProvider::emailDomain($email) === null
            || ! $this->claimDeclaresVerified($oauthUser)) {
            return null;
        }
        $rows = SsoProvider::activeForProvider($provider);
        if ($rows->count() !== 1) {
            return null;
        }
        $row = $rows->first();
        if ($row === null || ! $row->hasConfiguredWhitelist() || ! $row->isAllowedDomain($email)
            || in_array('*', SsoProvider::whitelistDomains(is_array($row->domain_whitelist) ? $row->domain_whitelist : []), true)) {
            return null;
        }

        $user = $this->singleLocalUser($email);
        if ($user === null || ! $user->canAccessSocialite()) {
            return null;
        }
        $attributes = method_exists($user, 'getAttributes') ? $user->getAttributes() : [];
        if (($attributes['deleted_at'] ?? null) !== null
            || in_array($attributes['is_active'] ?? true, [false, 0, '0'], true)) {
            return null;
        }

        $socialiteUser = app(RegisterSocialiteUserAction::class)->execute($provider, $oauthUser, $user);

        Log::warning('sso.verified_email_linked_registration_closed', [
            'provider' => SsoProvider::normalizeProviderName($provider),
            'user_id' => $user->getAuthIdentifier(),
            'email_domain' => SsoProvider::emailDomain($email),
        ]);
        try {
            if (method_exists($user, 'notify')) {
                $user->notify(new SsoAccountLinkedNotification(SsoProvider::normalizeProviderName($provider)));
            }
        } catch (\Throwable $e) {
            // L'aggancio e' gia' auditato: una mail fallita non deve
            // trasformare un login valido in un 500, ma resta nel log.
            Log::warning('sso.verified_email_linked_notification_failed', [
                'user_id' => $user->getAuthIdentifier(),
                'error' => $e->getMessage(),
            ]);
        }

        return $socialiteUser;
    }

    private function singleLocalUser(string $email): ?UserContract
    {
        $userClass = XotData::make()->getUserClass();
        $normalizedEmail = SsoProvider::normalizeEmail($email);
        $emailExpression = 'email';
        $bindings = [];
        foreach (["\t", "\n", "\r", "\u{00A0}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{2060}", "\u{FEFF}"] as $invisible) {
            $emailExpression = "REPLACE({$emailExpression}, ?, '')";
            $bindings[] = $invisible;
        }
        $matches = $userClass::query()
            ->whereRaw("LOWER(TRIM({$emailExpression})) = ?", [...$bindings, $normalizedEmail])
            ->limit(2)
            ->get();

        return $matches->count() === 1 ? $matches->first() : null;
    }

    /** Claim di verifica esplicitamente vero, nessun claim falso presente. */
    private function claimDeclaresVerified(SocialiteUserContract $oauthUser): bool
    {
        if (! method_exists($oauthUser, 'getRaw')) {
            return false;
        }
        $raw = $oauthUser->getRaw();
        if (! is_array($raw)) {
            return false;
        }
        $verified = false;
        foreach ($raw as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            $claim = mb_strtolower(SsoProvider::canonicalConfigText(
                (string) substr(strrchr('/'.trim(SsoProvider::canonicalConfigText($key), '/'), '/') ?: '', 1)
            ));
            if (! in_array($claim, ['email_verified', 'verified_email', 'xms_edov', 'emailverified', 'email-verified', 'is_email_verified'], true)) {
                continue;
            }
            if ($this->valueIsTrue($value)) {
                $verified = true;
            } else {
                // Qualunque serializzazione non-vera chiude: niente
                // aggancio su claim contraddittori o illeggibili.
                return false;
            }
        }

        return $verified;
    }

    private function valueIsTrue(mixed $value): bool
    {
        if (is_array($value)) {
            return $value !== [] && array_all($value, fn (mixed $item): bool => $this->valueIsTrue($item));
        }

        return $value === true || $value === 1 || $value === 1.0
            || (is_string($value) && in_array(
                mb_strtolower(SsoProvider::canonicalConfigText($value)),
                ['true', '1', 'yes', 'verified', 'verificata', 'verificato'],
                true,
            ));
    }
}
