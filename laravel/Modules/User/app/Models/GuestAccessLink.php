<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Modules\User\Enums\GuestAccessPurposeEnum;

/**
 * Link semplice per il cliente senza account: nel DB solo l'hash
 * SHA-256 del token, scadenza e revoca. Riferimenti per ID
 * (tenant_id, customer_id, subject morph leggero per
 * preventivo/commessa/fattura degli altri moduli). Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 *
 * @property int $id
 * @property int|null $tenant_id
 * @property int $customer_id
 * @property GuestAccessPurposeEnum $purpose
 * @property string|null $subject_type
 * @property int|null $subject_id
 * @property string $token_hash
 * @property Carbon|null $expires_at
 * @property Carbon|null $used_at
 * @property Carbon|null $revoked_at
 */
final class GuestAccessLink extends Model
{
    protected $table = 'guest_access_links';

    /** @var list<string> */
    protected $fillable = [
        'tenant_id',
        'customer_id',
        'purpose',
        'subject_type',
        'subject_id',
        'token_hash',
        'expires_at',
        'used_at',
        'revoked_at',
    ];

    /** @var list<string> */
    protected $hidden = ['token_hash'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'purpose' => GuestAccessPurposeEnum::class,
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function isUsable(): bool
    {
        if ($this->revoked_at !== null) {
            return false;
        }
        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->purpose->isSingleUse() && $this->used_at !== null) {
            return false;
        }

        return true;
    }
}
