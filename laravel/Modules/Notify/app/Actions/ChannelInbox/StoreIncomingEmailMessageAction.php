<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Carbon\CarbonImmutable;
use InvalidArgumentException;
use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageDirectionEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Events\ChannelMessageReceived;
use Modules\Notify\Models\ChannelConversation;
use Modules\Notify\Models\ChannelMessage;
use Spatie\QueueableAction\QueueableAction;

/**
 * Salva una email in ingresso (webhook firmato o polling IMAP
 * dell'ospite) nella stessa inbox dei messaggi WhatsApp,
 * idempotente su provider_message_id.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: Email è un canale
 * dentro Notify. Payload atteso normalizzato: external_message_id
 * (o message_id/uid), from_email, from_name, to_email, subject,
 * body (o text_body), received_at, direction opzionale.
 * Il polling IMAP resta responsabilità dell'ospite/job: qui c'è
 * solo lo store, come il client IMAP iTER7 alimentava lo store.
 */
class StoreIncomingEmailMessageAction
{
    use QueueableAction;

    public function __construct(private readonly NormalizeChannelIdentifierAction $normalizer) {}

    /** @param array<string, mixed> $payload */
    public function execute(array $payload): ChannelMessage
    {
        $externalId = $this->stringValue(
            $payload['external_message_id'] ?? $payload['message_id'] ?? $payload['uid'] ?? null,
        );
        $direction = ($payload['direction'] ?? 'inbound') === 'outbound'
            ? ChannelMessageDirectionEnum::Outbound
            : ChannelMessageDirectionEnum::Inbound;

        $from = $this->normalizer->normalizeEmail($this->stringValue($payload['from_email'] ?? null));
        $to = $this->normalizer->normalizeEmail($this->stringValue($payload['to_email'] ?? null));
        $identifier = $direction === ChannelMessageDirectionEnum::Inbound ? $from : $to;
        if ($identifier === null) {
            throw new InvalidArgumentException('Email mittente/destinatario non valida.');
        }

        if ($externalId !== '') {
            $existing = ChannelMessage::query()
                ->where('provider_message_id', $externalId)
                ->first();
            if ($existing instanceof ChannelMessage) {
                return $existing;
            }
        }

        $displayName = $this->stringValue($payload['from_name'] ?? null);
        $conversation = ChannelConversation::query()->firstOrCreate(
            ['channel' => 'email', 'identifier' => $identifier],
            [
                'display_name' => $displayName !== '' ? $displayName : null,
                'status' => ChannelConversationStatusEnum::Open,
            ],
        );

        $receivedAt = $this->timestamp($payload['received_at'] ?? null);
        $message = ChannelMessage::query()->create([
            'conversation_id' => $conversation->id,
            'channel' => 'email',
            'provider' => $this->stringValue($payload['provider'] ?? null) ?: 'webhook',
            'provider_message_id' => $externalId !== '' ? $externalId : null,
            'direction' => $direction,
            'message_type' => 'email',
            'from_identifier' => $from,
            'to_identifier' => $to,
            'subject_line' => $this->stringValue($payload['subject'] ?? null) ?: null,
            'body' => $this->stringValue($payload['body'] ?? $payload['text_body'] ?? null) ?: null,
            'status' => $direction === ChannelMessageDirectionEnum::Inbound ? 'received' : 'sent',
            'processing_status' => $direction === ChannelMessageDirectionEnum::Inbound
                ? ChannelMessageProcessingStatusEnum::Pending
                : ChannelMessageProcessingStatusEnum::Processed,
            'payload' => $payload,
            'subject_type' => $conversation->subject_type,
            'subject_id' => $conversation->subject_id,
            'received_at' => $direction === ChannelMessageDirectionEnum::Inbound ? $receivedAt : null,
            'sent_at' => $direction === ChannelMessageDirectionEnum::Outbound ? $receivedAt : null,
        ]);

        $conversation->forceFill(['last_message_at' => $receivedAt ?? now()])->save();

        if ($direction === ChannelMessageDirectionEnum::Inbound) {
            event(new ChannelMessageReceived($message));
            app(ProcessChannelMessageAction::class)->onQueue()->execute($message->id);
        }

        return $message;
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
