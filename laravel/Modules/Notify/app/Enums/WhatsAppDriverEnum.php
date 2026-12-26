<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Notify\Actions\WhatsApp\Send360dialogWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendFacebookWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendTwilioWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendVonageWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendYCloudWhatsAppAction;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Modules\Xot\Traits\EnumTrait;

/**
 * Driver WhatsApp: un case per ogni `Actions\WhatsApp\Send{Driver}WhatsAppAction` esistente.
 *
 * Prima l'enum elencava `messagebird` e `infobip` (senza Action: scelti nella pagina, fallivano)
 * e mancavano `facebook` e `360dialog` (con Action, ma non selezionabili).
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum WhatsAppDriverEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case TWILIO = 'twilio';
    case VONAGE = 'vonage';
    case FACEBOOK = 'facebook';
    case DIALOG360 = '360dialog';
    // Migrato da iTER7: YCloud (BSP Meta) come driver del canale Notify.
    case YCLOUD = 'ycloud';

    /**
     * @return class-string<WhatsAppProviderActionContract>
     */
    public function actionClass(): string
    {
        return match ($this) {
            self::TWILIO => SendTwilioWhatsAppAction::class,
            self::VONAGE => SendVonageWhatsAppAction::class,
            self::FACEBOOK => SendFacebookWhatsAppAction::class,
            self::DIALOG360 => Send360dialogWhatsAppAction::class,
            self::YCLOUD => SendYCloudWhatsAppAction::class,
        };
    }

    public static function isSupported(string $driver): bool
    {
        return self::tryFrom($driver) !== null;
    }

    public static function getDefault(): self
    {
        $default = config('notify.whatsapp.default');

        return (is_string($default) ? self::tryFrom($default) : null) ?? self::TWILIO;
    }
}
