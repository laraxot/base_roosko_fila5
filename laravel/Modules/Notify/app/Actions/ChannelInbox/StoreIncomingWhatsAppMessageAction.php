<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Carbon\CarbonImmutable;
use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageDirectionEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Events\ChannelMessageReceived;
use Modules\Notify\Models\ChannelConversation;
use Modules\Notify\Models\ChannelMessage;
use Spatie\QueueableAction\QueueableAction;

use function Safe\json_encode;

/**
 * Salva i messaggi WhatsApp in ingresso da webhook Meta Cloud o
 * YCloud, in modo idempotente su provider_message_id, e accoda
 * l'elaborazione (match telefono, classificazione, proposta).
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: canale dentro Notify,
 * conversazione unica per numero, timeline via subject morph.
 * Gli stati di consegna/lettura (statuses Meta) non sono ancora
 * gestiti: residuo dichiarato in docs/channel-inbox-whatsapp-email.md.
 */
class StoreIncomingWhatsAppMessageAction
{
    use QueueableAction;

    public function __construct(private readonly NormalizeChannelIdentifierAction $normalizer) {}

    /**
     * @param  array<string, mixed>  $payload
     * @return list<ChannelMessage>
     */
    public function execute(array $payload, string $provider = 'meta'): array
    {
        $stored = [];
        foreach ($this->extractMessages($payload) as $item) {
            $messageId = $this->stringValue($item['id'] ?? null);
            if ($messageId === '') {
                continue;
            }

            $existing = ChannelMessage::query()
                ->where('provider_message_id', $messageId)
                ->first();
            if ($existing instanceof ChannelMessage) {
                $stored[] = $existing;

                continue;
            }

            $from = $this->normalizer->normalizePhone($this->stringValue($item['from'] ?? null));
            if ($from === null) {
                continue;
            }

            $conversation = $this->conversationFor($from, $item);
            $receivedAt = $this->timestamp($item['timestamp'] ?? null);
            $messageType = $this->stringValue($item['type'] ?? 'text') ?: 'text';

            $message = ChannelMessage::query()->create([
                'conversation_id' => $conversation->id,
                'channel' => 'whatsapp',
                'provider' => $provider,
                'provider_message_id' => $messageId,
                'direction' => ChannelMessageDirectionEnum::Inbound,
                'message_type' => $messageType,
                'from_identifier' => $from,
                'to_identifier' => $this->normalizer->normalizePhone(
                    $this->stringValue($item['to'] ?? null) ?: $this->businessNumber(),
                ),
                'body' => $this->messageBody($item, $messageType),
                'status' => 'received',
                'processing_status' => ChannelMessageProcessingStatusEnum::Pending,
                'payload' => $item,
                'subject_type' => $conversation->subject_type,
                'subject_id' => $conversation->subject_id,
                'received_at' => $receivedAt,
            ]);

            $conversation->forceFill([
                'last_message_at' => $receivedAt ?? now(),
                'status' => ChannelConversationStatusEnum::Open,
            ])->save();

            event(new ChannelMessageReceived($message));
            app(ProcessChannelMessageAction::class)->onQueue()->execute($message->id);
            $stored[] = $message;
        }

        return $stored;
    }

    private function businessNumber(): string
    {
        $number = config('notify.whatsapp.from');

        return is_string($number) ? $number : '';
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<array<string, mixed>>
     */
    private function extractMessages(array $payload): array
    {
        $ycloud = $this->extractYCloudMessage($payload);
        if ($ycloud !== null) {
            return [$ycloud];
        }

        $messages = [];
        $entries = is_array($payload['entry'] ?? null) ? $payload['entry'] : [];
        foreach ($entries as $entry) {
            if (! is_array($entry)) {
                continue;
            }
            $changes = is_array($entry['changes'] ?? null) ? $entry['changes'] : [];
            foreach ($changes as $change) {
                if (! is_array($change)) {
                    continue;
                }
                $value = is_array($change['value'] ?? null) ? $change['value'] : [];
                $contacts = is_array($value['contacts'] ?? null) ? $value['contacts'] : [];
                $contact = is_array($contacts[0] ?? null) ? $contacts[0] : [];
                $items = is_array($value['messages'] ?? null) ? $value['messages'] : [];
                foreach ($items as $message) {
                    if (! is_array($message)) {
                        continue;
                    }
                    $item = [];
                    foreach ($message as $key => $field) {
                        $item[(string) $key] = $field;
                    }
                    $item['_contact'] = $contact;
                    $item['_metadata'] = is_array($value['metadata'] ?? null) ? $value['metadata'] : [];
                    $messages[] = $item;
                }
            }
        }

        return $messages;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>|null
     */
    private function extractYCloudMessage(array $payload): ?array
    {
        if (($payload['type'] ?? null) !== 'whatsapp.inbound_message.received') {
            return null;
        }

        $message = is_array($payload['whatsappInboundMessage'] ?? null)
            ? $payload['whatsappInboundMessage']
            : null;
        if ($message === null) {
            return null;
        }

        $profile = is_array($message['customerProfile'] ?? null) ? $message['customerProfile'] : [];

        return [
            'id' => $this->stringValue($message['wamid'] ?? null) ?: $this->stringValue($message['id'] ?? null),
            'from' => $this->stringValue($message['from'] ?? null),
            'to' => $this->stringValue($message['to'] ?? null),
            'timestamp' => $this->stringValue($message['sendTime'] ?? null),
            'type' => $this->stringValue($message['type'] ?? 'text') ?: 'text',
            'text' => is_array($message['text'] ?? null) ? $message['text'] : null,
            '_contact' => [
                'wa_id' => $this->stringValue($message['from'] ?? null),
                'profile' => ['name' => $this->stringValue($profile['name'] ?? null)],
            ],
            '_metadata' => [
                'provider' => 'ycloud',
                'event_id' => $this->stringValue($payload['id'] ?? null),
                'waba_id' => $this->stringValue($message['wabaId'] ?? null),
            ],
        ];
    }

    /** @param array<string, mixed> $item */
    private function conversationFor(string $from, array $item): ChannelConversation
    {
        $contact = is_array($item['_contact'] ?? null) ? $item['_contact'] : [];
        $profile = is_array($contact['profile'] ?? null) ? $contact['profile'] : [];
        $name = $this->stringValue($profile['name'] ?? null);

        $conversation = ChannelConversation::query()->firstOrCreate(
            ['channel' => 'whatsapp', 'identifier' => $from],
            [
                'display_name' => $name !== '' ? $name : null,
                'status' => ChannelConversationStatusEnum::Open,
                'meta' => ['wa_id' => $this->stringValue($contact['wa_id'] ?? null)],
            ],
        );

        if ($name !== '' && $conversation->display_name !== $name) {
            $conversation->forceFill(['display_name' => $name])->save();
        }

        return $conversation;
    }

    /** @param array<string, mixed> $item */
    private function messageBody(array $item, string $messageType): ?string
    {
        if ($messageType === 'text' && is_array($item['text'] ?? null)) {
            return $this->stringValue($item['text']['body'] ?? null) ?: null;
        }
        if ($messageType === 'button' && is_array($item['button'] ?? null)) {
            return $this->stringValue($item['button']['text'] ?? null) ?: null;
        }
        if ($messageType === 'interactive' && is_array($item['interactive'] ?? null)) {
            return json_encode($item['interactive'], JSON_UNESCAPED_UNICODE);
        }
        // Media (image/audio/document/...): il payload resta salvato;
        // download e aggancio a Media sono residuo dichiarato.
        foreach (['image', 'audio', 'video', 'document'] as $mediaType) {
            if ($messageType === $mediaType && is_array($item[$mediaType] ?? null)) {
                return $this->stringValue($item[$mediaType]['caption'] ?? null) ?: null;
            }
        }

        return null;
    }

    private function timestamp(mixed $value): ?CarbonImmutable
    {
        if (is_numeric($value)) {
            return CarbonImmutable::createFromTimestamp((int) $value);
        }
        if (is_string($value) && trim($value) !== '') {
            try {
                return CarbonImmutable::parse($value);
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    private function stringValue(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
