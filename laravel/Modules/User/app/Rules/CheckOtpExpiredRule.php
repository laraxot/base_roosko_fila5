<?php

declare(strict_types=1);

namespace Modules\User\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;
use Modules\User\Datas\PasswordData;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Contracts\UserContract;

/**
 * Regola di validazione per verificare se un codice OTP è scaduto.
 */
class CheckOtpExpiredRule implements ValidationRule
{
    private string $message = 'The OTP code has expired. Request a new code.';

    public function __construct(
        private UserContract $user,
    ) {
    }

    /**
     * Run the validation rule.
     *
     * @param  mixed  $_value  Value under validation; `mixed` is required by the
     *                         ValidationRule vendor contract and stays unused here.
     */
    public function validate(string $_attribute, mixed $_value, \Closure $fail): void
    {
        $expiresAt = $this->resolveExpiration();
        if (! $expiresAt instanceof \DateTimeInterface || now()->greaterThan($expiresAt)) {
            $fail($this->message);
        }
    }

    /**
     * La scadenza scritta da `SendOtpByUserAction` in `otp_expires_at`
     * (module_quaeris_fila5#119). Per gli OTP inviati prima di quella colonna resta il calcolo
     * di prima, `updated_at + otp_expiration_minutes`: approssimato, perche' qualunque update
     * dell'utente sposta `updated_at`.
     */
    private function resolveExpiration(): ?\DateTimeInterface
    {
        $otpExpiresAt = $this->user->getAttribute('otp_expires_at');
        if ($otpExpiresAt instanceof \DateTimeInterface) {
            return $otpExpiresAt;
        }

        $updatedAt = $this->user->getAttribute('updated_at');
        if (! $updatedAt instanceof Carbon) {
            return null;
        }

        return $updatedAt->copy()->addMinutes(PasswordData::make()->otp_expiration_minutes);
    }

    /**
     * Ottiene il messaggio di errore da visualizzare.
     *
     * @return string Il messaggio di errore
     */
    public function message(): string
    {
        return SafeStringCastAction::cast(__('user::otp.notifications.otp_expired.body'));
    }
}
