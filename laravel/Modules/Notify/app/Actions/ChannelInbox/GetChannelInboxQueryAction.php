<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Illuminate\Support\Str;
use Modules\Notify\Models\ChannelConversation;
use Modules\Notify\Models\ChannelMessage;
use Spatie\QueueableAction\QueueableAction;

/**
 * Read model inbox: conversazioni per recenza, thread singolo e
 * timeline per soggetto (cliente/commessa). È la superficie che
 * una pagina Filament o la schermata commessa consumano, così la
 * conversazione vive sul soggetto e non solo in inbox.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: da GetWhatsAppInboxQuery,
 * esteso a Email e alla timeline morph.
 */
class GetChannelInboxQueryAction
{
    use QueueableAction;

    /**
     * @return list<array{id: string, channel: string, name: string, identifier: string, status: string, is_linked: bool, messages_count: int, last_message: string, last_direction: string, last_at: string|null}>
     */
    public function conversations(?string $channel = null, int $limit = 50): array
    {
        $query = ChannelConversation::query()
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('created_at')
            ->limit(max(1, $limit));
        if ($channel !== null) {
            $query->where('channel', $channel);
        }

        return array_values(
            $query->get()
                ->map(fn (ChannelConversation $conversation): array => $this->summarize($conversation))
                ->all(),
        );
    }

    /**
     * @return list<array{id: string, direction: string, body: string, status: string, processing_status: string, at: string|null}>
     */
    public function messagesFor(string $conversationId, int $limit = 100): array
    {
        return array_values(
            ChannelMessage::query()
                ->where('conversation_id', $conversationId)
                ->orderBy('created_at')
                ->limit(max(1, $limit))
                ->get()
                ->map(fn (ChannelMessage $message): array => $this->summarizeMessage($message))
                ->all(),
        );
    }

    /**
     * Timeline cliente/commessa: messaggi agganciati al subject
     * morph, entrambi i canali, in ordine cronologico.
     *
     * @return list<array{id: string, channel: string, direction: string, body: string, status: string, processing_status: string, at: string|null}>
     */
    public function timelineForSubject(string $subjectType, string $subjectId, int $limit = 100): array
    {
        return array_values(
            ChannelMessage::query()
                ->where('subject_type', $subjectType)
                ->where('subject_id', $subjectId)
                ->orderBy('created_at')
                ->limit(max(1, $limit))
                ->get()
                ->map(fn (ChannelMessage $message): array => [
                    'channel' => $message->channel,
                    ...$this->summarizeMessage($message),
                ])
                ->all(),
        );
    }

    /** @return array{id: string, channel: string, name: string, identifier: string, status: string, is_linked: bool, messages_count: int, last_message: string, last_direction: string, last_at: string|null} */
    private function summarize(ChannelConversation $conversation): array
    {
        $last = $conversation->messages()->latest('created_at')->first();
        $name = $conversation->display_name;

        return [
            'id' => $conversation->id,
            'channel' => $conversation->channel,
            'name' => $name !== null && $name !== '' ? $name : $conversation->identifier,
            'identifier' => $conversation->identifier,
            'status' => $conversation->status->value,
            'is_linked' => $conversation->isLinked(),
            'messages_count' => (int) ($conversation->messages_count ?? 0),
            'last_message' => $last !== null ? Str::limit(trim((string) $last->body), 80) : '',
            'last_direction' => $last !== null ? $last->direction->value : '',
            'last_at' => $conversation->last_message_at?->format('d/m/Y H:i'),
        ];
    }

    /** @return array{id: string, direction: string, body: string, status: string, processing_status: string, at: string|null} */
    private function summarizeMessage(ChannelMessage $message): array
    {
        $at = $message->received_at ?? $message->sent_at ?? $message->created_at;

        return [
            'id' => $message->id,
            'direction' => $message->direction->value,
            'body' => trim((string) $message->body),
            'status' => $message->status,
            'processing_status' => $message->processing_status->value,
            'at' => $at?->format('d/m/Y H:i'),
        ];
    }
}
