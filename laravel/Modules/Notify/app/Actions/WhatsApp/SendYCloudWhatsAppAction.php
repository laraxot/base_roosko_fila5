<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\WhatsApp;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Modules\Notify\Datas\WhatsAppData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Driver WhatsApp YCloud (BSP Meta): invio testo e template via
 * API YCloud, stessa interfaccia degli altri driver Notify.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot: da YCloudWhatsAppClient
 * a Send{Driver}WhatsAppAction come Twilio/Vonage/Facebook/360dialog.
 * Chiavi solo da config dell'ospite (notify-env), mai in repo.
 */
final class SendYCloudWhatsAppAction implements WhatsAppProviderActionContract
{
    use QueueableAction;

    private string $apiKey;

    private string $baseUrl;

    private ?string $from;

    private int $timeout;

    public function __construct()
    {
        $apiKey = config('notify.whatsapp.drivers.ycloud.api_key');
        if (! is_string($apiKey) || $apiKey === '') {
            throw new Exception(
                'put YCloud api_key in host config [notify.whatsapp.drivers.ycloud.api_key] via notify-env',
            );
        }
        $this->apiKey = $apiKey;

        $baseUrl = config('notify.whatsapp.drivers.ycloud.base_url');
        $this->baseUrl = rtrim(
            is_string($baseUrl) && $baseUrl !== '' ? $baseUrl : 'https://api.ycloud.com/v2',
            '/',
        );

        $from = config('notify.whatsapp.drivers.ycloud.from');
        $fallbackFrom = config('notify.whatsapp.from');
        $this->from = is_string($from) && $from !== ''
            ? $from
            : (is_string($fallbackFrom) && $fallbackFrom !== '' ? $fallbackFrom : null);

        $timeout = config('notify.whatsapp.timeout', 30);
        $this->timeout = is_numeric($timeout) ? (int) $timeout : 30;
    }

    /**
     * @return array<string, mixed>
     */
    public function execute(WhatsAppData $whatsappData): array
    {
        $from = $whatsappData->from ?? $this->from;
        if ($from === null || $from === '') {
            return [
                'success' => false,
                'error' => 'Numero WhatsApp aziendale mancante (notify.whatsapp.from).',
            ];
        }

        $payload = [
            'from' => $from,
            'to' => $whatsappData->recipient,
        ];

        if ($whatsappData->type === 'template' && ! empty($whatsappData->template)) {
            $payload['type'] = 'template';
            $payload['template'] = $whatsappData->template;
        } else {
            $payload['type'] = 'text';
            $payload['text'] = [
                'body' => $whatsappData->body,
                'preview_url' => false,
            ];
        }

        $response = Http::withHeaders(['X-API-Key' => $this->apiKey])
            ->acceptJson()
            ->timeout($this->timeout)
            ->post($this->baseUrl.'/whatsapp/messages/sendDirectly', $payload);

        $decoded = $response->json();
        $data = [];
        if (is_array($decoded)) {
            foreach ($decoded as $key => $value) {
                $data[(string) $key] = $value;
            }
        }

        if (! $response->successful()) {
            Log::warning('Errore invio WhatsApp YCloud', [
                'to' => $whatsappData->recipient,
                'status' => $response->status(),
            ]);

            return [
                'success' => false,
                'error' => 'Errore YCloud WhatsApp: '.mb_substr($response->body(), 0, 500),
                'status_code' => $response->status(),
                'response' => $data,
            ];
        }

        $messageId = $data['id'] ?? $data['wamid'] ?? null;

        return [
            'success' => true,
            'message_id' => is_string($messageId) ? $messageId : null,
            'status_code' => $response->status(),
            'response' => $data,
        ];
    }
}
