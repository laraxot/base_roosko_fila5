<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Datas\PasswordData;

/**
 * Scadenza della credenziale: `password_expires_at = now() + PasswordData::$expires_in` giorni
 * alla creazione con password e a ogni cambio password.
 *
 * Montato su `BaseUser` (module_quaeris_fila5#119): prima nessun modello lo usava, quindi la
 * durata configurata (60 giorni di difetto) non si applicava a nessuno.
 */
trait HasPasswordExpiry
{
    public static function bootHasPasswordExpiry(): void
    {
        static::creating(static function (Model $model): void {
            if (filled($model->getAttribute('password')) && static::passwordExpiryApplies($model)) {
                $model->setAttribute('password_expires_at', now()->addDays(PasswordData::make()->expires_in));
            }
        });

        static::updating(static function (Model $model): void {
            if ($model->isDirty('password') && filled($model->getAttribute('password')) && static::passwordExpiryApplies($model)) {
                $model->setAttribute('password_expires_at', now()->addDays(PasswordData::make()->expires_in));
            }
        });
    }

    /**
     * Due casi in cui la scadenza non si ricalcola:
     * - chi salva ha gia' scritto `password_expires_at`: vince il valore esplicito (il cambio
     *   password da pannello e da comando lo calcolano da se');
     * - la password e' un OTP (`is_otp`): e' temporanea e va sostituita, non e' una credenziale
     *   nuova che vale 60 giorni.
     */
    protected static function passwordExpiryApplies(Model $model): bool
    {
        if ($model->isDirty('password_expires_at')) {
            return false;
        }

        return ! (bool) $model->getAttribute('is_otp');
    }
}
