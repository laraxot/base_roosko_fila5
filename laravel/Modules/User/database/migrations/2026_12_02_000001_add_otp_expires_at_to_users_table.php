<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\User;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Scadenza dell'OTP separata dalla scadenza della password (module_quaeris_fila5#119).
 *
 * `SendOtpByUserAction` scriveva `now() + otp_expiration_minutes` in `password_expires_at`, e
 * `BaseUser::canAccessPanel()` rifiuta l'accesso quando quella data e' passata: cinque minuti
 * dopo un OTP l'utente restava fuori da tutti i pannelli. La colonna nuova tiene la scadenza
 * dell'OTP; `password_expires_at` torna a voler dire solo «scadenza della credenziale».
 *
 * Additiva e idempotente: `hasColumn` prima di aggiungere, nessuna colonna toccata.
 * `$model_class` e' dichiarato perche' XotBaseMigration ricava il modello dal nome solo per le
 * `create_*_table` (stesso motivo di `add_istat_code_to_contacts_table` in Quaeris).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = User::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('otp_expires_at')) {
                $table->timestamp('otp_expires_at')->nullable();
            }
        });
    }
};
