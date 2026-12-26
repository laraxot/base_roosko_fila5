<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueueableAction\QueueableAction;

/**
 * Riceve webhook firmati da YCloud per WhatsApp.
 *
 * Endpoint: POST /api/webhooks/whatsapp/ycloud
 */
final class ReceiveYCloudWhatsAppWebhookAction
{
    use QueueableAction;

    public function __invoke(Request $request): JsonResponse
    {
        $secret = config('notify.whatsapp.drivers.ycloud.webhook_secret');

        $signatureValid = app(VerifyYCloudWhatsAppWebhookSignatureAction::class)->execute(
            $request->getContent(),
            $request->header('YCloud-Signature'),
            is_string($secret) ? $secret : '',
        );

        return $this->receive($request, $signatureValid, 'ycloud');
    }

    private function receive(Request $request, bool $signatureValid, string $provider): JsonResponse
    {
        if (! $signatureValid) {
            return response()->json(['ok' => false, 'error' => 'Firma webhook non valida.'], 403);
        }

        $input = $request->json()->all();
        $payload = array_filter($input, is_string(...), ARRAY_FILTER_USE_KEY);
        if ($payload === [] || $payload !== $input) {
            return response()->json(['ok' => false, 'error' => 'Payload webhook non valido.'], 422);
        }

        $messages = app(StoreIncomingWhatsAppMessageAction::class)->execute($payload, $provider);

        return response()->json([
            'ok' => true,
            'provider' => $provider,
            'stored_messages' => count($messages),
        ]);
    }
}
