<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Spatie\QueueableAction\QueueableAction;

/**
 * Webhook email AI in ingresso firmato (HMAC SHA-256, header
 * X-Email-AI-Signature) verso l'inbox unificata Notify.
 *
 * Endpoint: POST /api/webhooks/email-ai/inbound
 * Secret da config ospite: notify.channel_inbox.email_inbound_secret.
 */
final class ReceiveEmailInboundWebhookAction
{
    use QueueableAction;

    public function __invoke(Request $request): JsonResponse
    {
        $secret = config('notify.channel_inbox.email_inbound_secret');
        $signature = $request->header('X-Email-AI-Signature');

        $valid = app(VerifyEmailInboundWebhookSignatureAction::class)->execute(
            $request->getContent(),
            is_string($signature) ? $signature : '',
            is_string($secret) ? $secret : '',
        );

        if (! $valid) {
            return response()->json(['ok' => false, 'error' => 'Firma webhook email non valida.'], 403);
        }

        $input = $request->json()->all();
        $payload = array_filter($input, is_string(...), ARRAY_FILTER_USE_KEY);
        if ($payload === [] || $payload !== $input) {
            return response()->json(['ok' => false, 'error' => 'Payload email non valido.'], 422);
        }

        try {
            $message = app(StoreIncomingEmailMessageAction::class)->execute($payload);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['ok' => false, 'error' => $exception->getMessage()], 422);
        }

        return response()->json([
            'ok' => true,
            'stored_message_id' => $message->id,
        ]);
    }
}
