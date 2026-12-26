<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * Verifica iniziale di Meta per il webhook WhatsApp (hub.challenge).
 *
 * Endpoint: GET /api/webhooks/whatsapp/meta
 */
final class VerifyWhatsAppWebhookAction
{
    use QueueableAction;

    public function __invoke(Request $request): Response
    {
        $mode = (string) $request->query('hub_mode', $request->query('hub.mode', ''));
        $token = (string) $request->query('hub_verify_token', $request->query('hub.verify_token', ''));
        $challenge = (string) $request->query('hub_challenge', $request->query('hub.challenge', ''));

        $expected = config('notify.whatsapp.inbound.verify_token');
        if ($mode === 'subscribe'
            && is_string($expected) && $expected !== ''
            && $token !== '' && hash_equals($expected, $token)) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403)->header('Content-Type', 'text/plain');
    }
}
