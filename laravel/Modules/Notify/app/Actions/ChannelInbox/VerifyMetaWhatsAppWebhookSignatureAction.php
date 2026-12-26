<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

/**
 * Verifica la firma X-Hub-Signature-256 del webhook Meta Cloud.
 * Fail-closed: senza app secret configurato nell'ospite la firma
 * non è mai valida.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Nessun segreto in repo:
 * il secret arriva da config dell'ospite (notify-env).
 */
class VerifyMetaWhatsAppWebhookSignatureAction
{
    public function execute(string $rawBody, ?string $signatureHeader, string $appSecret): bool
    {
        if ($appSecret === '') {
            return false;
        }

        $signature = trim((string) $signatureHeader);
        if ($signature === '' || ! str_starts_with($signature, 'sha256=')) {
            return false;
        }

        $expected = 'sha256='.hash_hmac('sha256', $rawBody, $appSecret);

        return hash_equals($expected, $signature);
    }
}
