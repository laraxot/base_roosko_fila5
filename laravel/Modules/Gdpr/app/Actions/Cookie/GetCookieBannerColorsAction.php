<?php

declare(strict_types=1);

namespace Modules\Gdpr\Actions\Cookie;

use Filament\Support\Colors\Color;
use Modules\Xot\Datas\MetatagData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Colori del banner dei cookie presi dal marchio del progetto, solo se il progetto ne dichiara uno
 * (`filament_primary` in `config/local/<tenant>/metatag.php`, lo stesso dei pulsanti dei pannelli).
 *
 * Senza marchio dichiarato restituisce null e il banner resta com'era: `--bs-primary` del tema
 * (Bootstrap Italia) o il blu istituzionale. Con il marchio:
 * - `primary`: sfondo e bordo dei pulsanti (shade 600 della palette, come i pulsanti Filament);
 * - `on_primary`: testo sui pulsanti, bianco se raggiunge il contrasto AA (4,5:1), altrimenti scuro;
 * - `text`: link e pulsante a contorno su fondo bianco, il primo shade dal 600 in giù con contrasto AA.
 *
 * @see ../../../docs/cookie-banner-colors.md
 */
class GetCookieBannerColorsAction
{
    use QueueableAction;

    private const string WHITE = '#ffffff';

    private const string INK = '#1a1a1a';

    /**
     * @return array{primary: string, on_primary: string, text: string}|null
     */
    public function execute(): ?array
    {
        $configured = config('metatag.filament_primary');
        if ($configured === null || $configured === '' || $configured === []) {
            return null;
        }

        $palette = MetatagData::make()->getFilamentColors()['primary'] ?? [];
        $primary = $palette[600] ?? null;
        if (! \is_string($primary) || ! self::isCssColor($primary)) {
            return null;
        }

        $text = $primary;
        foreach ([600, 700, 800, 900, 950] as $shade) {
            $candidate = $palette[$shade] ?? null;
            if (\is_string($candidate) && self::isCssColor($candidate) && Color::isTextContrastRatioAccessible($candidate, self::WHITE)) {
                $text = $candidate;

                break;
            }
        }

        return [
            'primary' => $primary,
            'on_primary' => Color::isTextContrastRatioAccessible($primary, self::WHITE) ? self::WHITE : self::INK,
            'text' => $text,
        ];
    }

    /**
     * Solo esadecimali e funzioni colore (`oklch(...)`, `rgb(...)`): il valore finisce in un blocco `<style>`.
     */
    private static function isCssColor(string $value): bool
    {
        return \Safe\preg_match('/^(#[0-9a-fA-F]{3,8}|(oklch|rgb|rgba|hsl|hsla)\([0-9a-zA-Z .,%\/-]+\))$/', $value) === 1;
    }
}
