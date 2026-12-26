<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use InvalidArgumentException;
use Modules\Notify\Datas\WhatsAppData;
use Modules\Notify\Enums\ChannelConversationStatusEnum;
use Modules\Notify\Enums\ChannelMessageDirectionEnum;
use Modules\Notify\Enums\ChannelMessageProcessingStatusEnum;
use Modules\Notify\Factories\WhatsAppActionFactory;
use Modules\Notify\Models\ChannelConversation;
use Modules\Notify\Models\ChannelMessage;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invio testo WhatsApp dall'inbox, con registrazione del messaggio
 * in uscita sulla conversazione (bidirezionale tracciato).
 * L'invio vero passa dal driver esistente (Meta Cloud, YCloud,
 * Twilio, Vonage, 360dialog) via WhatsAppActionFactory: nessun
 * client duplicato.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Fuori dalla finestra
 * 24h Meta richiede un template approvato: usare WhatsAppData
 * type=template con il driver facebook; qui solo testo libero.
 */
class SendWhatsAppChannelTextMessageAction
{
    use QueueableAction;

    public function __construct(
        private readonly WhatsAppActionFactory $factory,
        private readonly NormalizeChannelIdentifierAction $normalizer,
    ) {}

    public function execute(string $toPhone, string $body, ?string $driver = null): ChannelMessage
    {
        $to = $this->normalizer->normalizePhone($toPhone);
        if ($to === null) {
            throw new InvalidArgumentException('Numero WhatsApp destinatario non valido.');
        }

        $text = trim($body);
        if ($text === '') {
            throw new InvalidArgumentException('Testo WhatsApp mancante.');
        }

        $response = $this->factory->create($driver)->execute(new WhatsAppData(
            recipient: $to,
            body: $text,
            type: 'text',
        ));

        $providerMessageId = $response['message_id'] ?? null;
        if (! is_string($providerMessageId) || $providerMessageId === '') {
            $nested = $response['response'] ?? null;
            $providerMessageId = is_array($nested) && is_string($nested['id'] ?? null)
                ? $nested['id']
                : null;
        }

        $conversation = ChannelConversation::query()->firstOrCreate(
            ['channel' => 'whatsapp', 'identifier' => $to],
            ['status' => ChannelConversationStatusEnum::Open],
        );

        $from = config('notify.whatsapp.from');
        $message = ChannelMessage::query()->create([
            'conversation_id' => $conversation->id,
            'channel' => 'whatsapp',
            'provider' => $driver,
            'provider_message_id' => $providerMessageId,
            'direction' => ChannelMessageDirectionEnum::Outbound,
            'message_type' => 'text',
            'from_identifier' => is_string($from) ? $from : null,
            'to_identifier' => $to,
            'body' => $text,
            'status' => ($response['success'] ?? false) === true ? 'sent' : 'failed',
            'processing_status' => ChannelMessageProcessingStatusEnum::Processed,
            'payload' => $response,
            'subject_type' => $conversation->subject_type,
            'subject_id' => $conversation->subject_id,
            'sent_at' => now(),
            'processed_at' => now(),
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        return $message;
    }
}
