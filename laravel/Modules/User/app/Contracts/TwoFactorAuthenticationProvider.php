<?php

declare(strict_types=1);

namespace Modules\User\Contracts;

/** @deprecated Impianto 2FA superato: l'unico impianto MFA e' quello nativo Filament (AppAuthentication), vedi CanonicalMfaSystemTest e quaeris-tv/base_quaeris_fila5#329. Non implementare. */
interface TwoFactorAuthenticationProvider
{
    /**
     * Generate a new secret key.
     */
    public function generateSecretKey(): string;

    /**
     * Get the two factor authentication QR code URL.
     */
    public function qrCodeUrl(string $companyName, string $companyEmail, string $secret): string;

    /**
     * Verify the given token.
     */
    public function verify(string $secret, string $code): bool;
}
