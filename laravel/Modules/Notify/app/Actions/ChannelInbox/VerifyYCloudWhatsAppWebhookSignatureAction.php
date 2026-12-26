<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

/**
 * Verifica la firma YCloud-Signature (t=...,s=...) del webhook
 * YCloud. Fail-closed.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Correzione rispetto
 * alla sorgente: lì, senza secret configurato, la verifica
 * restituiva true (fail-open); qui restituisce false.
 */
class VerifyYCloudWhatsAppWebhookSignatureAction
{
    public function execute(string $rawBody, ?string $signatureHeader, string $secret): bool
    {
        if ($secret === '') {
            return false;
        }

        $parts = $this->parseSignatureHeader((string) $signatureHeader);
        $timestamp = $parts['t'] ?? '';
        $signature = $parts['s'] ?? '';

        if ($timestamp === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$rawBody.'.', $secret);

        return hash_equals($expected, $signature);
    }

    /** @return array<string, string> */
    private function parseSignatureHeader(string $header): array
    {
        $parsed = [];
        foreach (explode(',', $header) as $part) {
            $pair = array_pad(explode('=', trim($part), 2), 2, '');
            $key = $pair[0];
            $value = $pair[1];
            if ($key !== '' && $value !== '') {
                $parsed[$key] = $value;
            }
        }

        return $parsed;
    }
}
