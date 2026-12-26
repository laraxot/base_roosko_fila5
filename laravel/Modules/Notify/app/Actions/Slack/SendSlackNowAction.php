<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Slack;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invia subito un messaggio Slack: Incoming Webhook se c'e' un URL, altrimenti `chat.postMessage`
 * con il bot token di `services.slack.notifications`. Errori HTTP o `ok: false` risalgono.
 *
 * @contract docs/contracts/send-slack-now-action.md
 */
class SendSlackNowAction
{
    use QueueableAction;

    /**
     * @return array{transport: string, channel: string|null, response: array<string, mixed>|string}
     *
     * @throws InvalidArgumentException testo vuoto, ne' webhook ne' token/canale configurati
     * @throws RuntimeException Slack rifiuta il messaggio
     */
    public function execute(string $text, ?string $webhookUrl = null, ?string $channel = null): array
    {
        if (trim($text) === '') {
            throw new InvalidArgumentException('Testo mancante.');
        }

        if ($webhookUrl !== null && trim($webhookUrl) !== '') {
            $response = Http::timeout(15)->post($webhookUrl, ['text' => $text]);
            if (! $response->successful()) {
                throw new RuntimeException(sprintf('Slack webhook HTTP %d: %s', $response->status(), $response->body()));
            }

            return ['transport' => 'webhook', 'channel' => null, 'response' => $response->body()];
        }

        $token = config('services.slack.notifications.bot_user_oauth_token');
        $channel = ($channel !== null && $channel !== '') ? $channel : config('services.slack.notifications.channel');
        if (! is_string($token) || $token === '' || ! is_string($channel) || $channel === '') {
            throw new InvalidArgumentException(
                'Slack non configurato: serve un Webhook URL oppure services.slack.notifications.bot_user_oauth_token e channel.',
            );
        }

        $response = Http::timeout(15)->withToken($token)->post('https://slack.com/api/chat.postMessage', [
            'channel' => $channel,
            'text' => $text,
        ]);
        $json = $response->json();
        if (! $response->successful() || ! is_array($json) || ($json['ok'] ?? false) !== true) {
            $error = is_array($json) && is_string($json['error'] ?? null) ? $json['error'] : $response->body();

            throw new RuntimeException('Slack chat.postMessage: '.$error);
        }

        /** @var array<string, mixed> $json */
        return ['transport' => 'chat.postMessage', 'channel' => $channel, 'response' => $json];
    }
}
