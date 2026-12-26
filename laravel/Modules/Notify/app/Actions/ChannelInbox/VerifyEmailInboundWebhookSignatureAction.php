<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

/**
 * Verifica la firma HMAC SHA-256 del webhook email in ingresso.
 * Fail-closed.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Correzione rispetto
 * alla sorgente: lì, senza secret configurato, la verifica
 * restituiva true (fail-open); qui restituisce false. Le email
 * inbound dei provider (Postmark/Mailgun/SES) restano sulla route
 * esistente notify.inbound con InboundEmail.
 */
class VerifyEmailInboundWebhookSignatureAction
{
    public function execute(string $rawBody, ?string $signatureHeader, string $secret): bool
    {
        if ($secret === '') {
            return false;
        }

        $signature = trim((string) $signatureHeader);
        if ($signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);

        return hash_equals($expected, $signature);
    }
}
