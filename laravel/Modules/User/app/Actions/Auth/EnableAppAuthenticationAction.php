<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Illuminate\Contracts\Auth\Authenticatable;
use RuntimeException;
use Spatie\QueueableAction\QueueableAction;

/**
 * Enrollment amministrativa della 2FA (app di autenticazione) di un utente.
 *
 * Genera segreto TOTP e codici di recupero con il provider Filament e li salva
 * sul modello (segreto cifrato dal cast del trait, codici salvati come hash).
 * I valori in chiaro esistono solo nel ritorno: vanno consegnati una volta
 * all'utente, che li aggiunge al suo authenticator. Se il segreto esiste gia'
 * l'azione si rifiuta: nessuna rotazione silenziosa.
 */
final class EnableAppAuthenticationAction
{
    use QueueableAction;

    /**
     * @return array{secret: string, recovery_codes: array<string>, otpauth_uri: string}
     */
    public function execute(HasAppAuthentication&HasAppAuthenticationRecovery&Authenticatable $user): array
    {
        $provider = AppAuthentication::make();
        if ($provider->isEnabled($user)) {
            throw new RuntimeException('2FA gia\' abilitata per questo utente: resettala prima di rifare l\'enrollment.');
        }

        $secret = $provider->generateSecret();
        $user->saveAppAuthenticationSecret($secret);

        $recoveryCodes = $provider->generateRecoveryCodes();
        $provider->saveRecoveryCodes($user, $recoveryCodes);

        $brand = config('app.name');
        if (! is_string($brand) || $brand === '') {
            $brand = 'app';
        }
        $holder = $provider->getHolderName($user);

        return [
            'secret' => $secret,
            'recovery_codes' => $recoveryCodes,
            'otpauth_uri' => 'otpauth://totp/'.rawurlencode($brand.':'.$holder).'?secret='.$secret.'&issuer='.rawurlencode($brand),
        ];
    }
}
