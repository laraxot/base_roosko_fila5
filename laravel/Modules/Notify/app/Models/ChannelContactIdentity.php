<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

/**
 * Identità di contatto su un canale: numero WhatsApp (E.164) o email
 * normalizzata, agganciata via morph al soggetto di dominio
 * (cliente, referente, commessa) senza conoscere quei moduli.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: fonde
 * WhatsAppContactIdentity ed EmailContactIdentity, che in iTER7
 * erano duplicati in due moduli top-level, in un unico modello di
 * canale dentro Notify. Le FK dirette a customers/contacts/users
 * diventano subject morph + contact_id verso Notify\Contact.
 *
 * @property string $id
 * @property string $channel
 * @property string $identifier
 * @property string|null $display_name
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property string|null $contact_id
 * @property array<string, mixed>|null $meta
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ChannelContactIdentity extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $table = 'channel_contact_identities';

    /** @var list<string> */
    protected $fillable = [
        'channel',
        'identifier',
        'display_name',
        'subject_type',
        'subject_id',
        'contact_id',
        'meta',
    ];

    /** @return MorphTo<Model, $this> */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return HasMany<ChannelConversation, $this> */
    public function conversations(): HasMany
    {
        return $this->hasMany(ChannelConversation::class, 'identity_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'meta' => 'array',
        ]);
    }
}
