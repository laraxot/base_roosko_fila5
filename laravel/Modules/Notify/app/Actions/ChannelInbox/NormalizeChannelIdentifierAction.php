<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_replace;

/**
 * Normalizza l'identificatore di canale: telefono in E.164 per
 * WhatsApp, email minuscola per Email. È la chiave di match
 * cliente/commessa dell'inbox.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. La logica telefono è
 * quella di PhoneNumberNormalizer iTER7 (un cellulare italiano
 * 393... non va scambiato per numero già prefissato +39), più
 * corretta di NormalizePhoneNumberAction esistente, che resta per
 * gli invii SMS/WhatsApp in uscita.
 */
class NormalizeChannelIdentifierAction
{
    use QueueableAction;

    public function execute(string $channel, ?string $value, string $defaultCountryPrefix = '+39'): ?string
    {
        return match ($channel) {
            'whatsapp' => $this->normalizePhone($value, $defaultCountryPrefix),
            'email', 'mail' => $this->normalizeEmail($value),
            default => null,
        };
    }

    public function normalizePhone(?string $value, string $defaultCountryPrefix = '+39'): ?string
    {
        $raw = trim((string) $value);
        if ($raw === '') {
            return null;
        }

        $hasPlus = str_starts_with($raw, '+');
        $digits = preg_replace('/\D+/', '', $raw);
        if ($digits === '') {
            return null;
        }

        if ($hasPlus) {
            return '+'.$digits;
        }

        $defaultDigits = preg_replace('/\D+/', '', $defaultCountryPrefix);
        $defaultDigits = $defaultDigits !== '' ? $defaultDigits : '39';

        if (str_starts_with($digits, '00')) {
            return '+'.substr($digits, 2);
        }

        // Già prefissato solo se dopo il prefisso resta un numero
        // nazionale completo: 393 123 4567 è un cellulare italiano,
        // non +39 seguito da 3...
        if (str_starts_with($digits, $defaultDigits) && strlen($digits) - strlen($defaultDigits) >= 9) {
            return '+'.$digits;
        }

        return '+'.$defaultDigits.$digits;
    }

    public function normalizeEmail(?string $value): ?string
    {
        $email = mb_strtolower(trim((string) $value));
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return null;
        }

        return $email;
    }
}
