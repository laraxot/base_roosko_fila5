<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Modules\Notify\Models\ChannelContactIdentity;
use Modules\Notify\Models\ChannelConversation;
use Modules\Notify\Models\ChannelMessage;
use Modules\Notify\Models\Contact;
use Spatie\QueueableAction\QueueableAction;

/**
 * Match telefono/email → contatto/cliente: cerca in Notify\Contact
 * (value normalizzato, contact_type whatsapp/phone/email) e
 * aggancia identità e conversazione al subject morph del contatto
 * (cliente/commessa), così la conversazione vive sulla timeline
 * del soggetto e non solo in una inbox separata.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: in iTER7 il match
 * leggeva direttamente Customers/WorkOrders/Interventions; qui
 * Notify conosce solo i propri Contact e il subject morph, il
 * contesto di dominio (commesse aperte ecc.) lo aggiunge il
 * modulo proprietario ascoltando gli eventi o arricchendo il
 * contesto del classificatore.
 */
class ResolveChannelConversationContextAction
{
    use QueueableAction;

    public function __construct(private readonly NormalizeChannelIdentifierAction $normalizer) {}

    /** @return array<string, mixed> */
    public function execute(ChannelConversation $conversation): array
    {
        $identifier = $this->normalizer->execute($conversation->channel, $conversation->identifier);
        if ($identifier === null) {
            return ['ok' => false, 'reason' => 'identifier_missing'];
        }

        $identity = $this->findOrCreateIdentity($conversation, $identifier);
        if ($identity instanceof ChannelContactIdentity) {
            $conversation->forceFill([
                'identity_id' => $identity->id,
                'subject_type' => $identity->subject_type ?? $conversation->subject_type,
                'subject_id' => $identity->subject_id ?? $conversation->subject_id,
                'contact_id' => $identity->contact_id ?? $conversation->contact_id,
            ])->save();
        }

        $history = $conversation->messages()
            ->orderByDesc('created_at')
            ->limit(20)
            ->get()
            ->reverse()
            ->map(static fn (ChannelMessage $message): array => [
                'from' => $message->direction->value === 'inbound' ? 'cliente' : 'noi',
                'text' => mb_substr(trim((string) $message->body), 0, 500),
                'at' => $message->created_at?->toIso8601String(),
            ])
            ->values()
            ->all();

        $approvedUpToAt = null;
        if ($conversation->approved_up_to_message_id !== null) {
            $checkpoint = ChannelMessage::query()->find($conversation->approved_up_to_message_id);
            $approvedUpToAt = $checkpoint?->created_at?->toIso8601String();
        }

        return [
            'ok' => true,
            'today' => now()->toDateString(),
            'channel' => $conversation->channel,
            'identifier' => $identifier,
            'identity_id' => $identity?->id,
            'subject_type' => $conversation->subject_type,
            'subject_id' => $conversation->subject_id,
            'contact_id' => $conversation->contact_id,
            'is_linked' => $conversation->isLinked(),
            'approved_up_to_at' => $approvedUpToAt,
            'conversation_history' => $history,
        ];
    }

    private function findOrCreateIdentity(
        ChannelConversation $conversation,
        string $identifier,
    ): ?ChannelContactIdentity {
        $existing = ChannelContactIdentity::query()
            ->where('channel', $conversation->channel)
            ->where('identifier', $identifier)
            ->first();
        if ($existing instanceof ChannelContactIdentity) {
            return $existing;
        }

        $contact = $this->findContact($conversation->channel, $identifier);
        if (! $contact instanceof Contact) {
            return null;
        }

        return ChannelContactIdentity::query()->create([
            'channel' => $conversation->channel,
            'identifier' => $identifier,
            'display_name' => $conversation->display_name,
            'subject_type' => $contact->model_type,
            'subject_id' => $contact->model_id !== null ? (string) $contact->model_id : null,
            'contact_id' => (string) $contact->id,
            'meta' => ['source' => 'auto_resolved'],
        ]);
    }

    private function findContact(string $channel, string $identifier): ?Contact
    {
        $types = $channel === 'whatsapp'
            ? ['whatsapp', 'phone', 'mobile', 'telephone']
            : ['email', 'mail'];

        $candidates = Contact::query()
            ->whereIn('contact_type', $types)
            ->whereNotNull('value')
            ->get();

        foreach ($candidates as $contact) {
            $value = is_string($contact->value) ? $contact->value : null;
            if ($this->normalizer->execute($channel, $value) === $identifier) {
                return $contact;
            }
        }

        return null;
    }
}
