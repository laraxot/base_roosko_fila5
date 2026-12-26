<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Notify\Actions\Telegram\SendBotmanTelegramAction;
use Modules\Notify\Actions\Telegram\SendNutgramTelegramAction;
use Modules\Notify\Actions\Telegram\SendOfficialTelegramAction;
use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Xot\Traits\EnumTrait;

/**
 * Driver Telegram: un case per ogni `Actions\Telegram\Send{Driver}TelegramAction` esistente.
 *
 * Prima i case (`telegram`, `botapi`, `laravel-telegram`) non corrispondevano a nessuna Action e
 * `TelegramActionFactory` leggeva `telegram.default` dal config dell'SDK (`mybot`): nessun
 * driver era risolvibile. Il default sta in `notify.telegram.default`.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum TelegramDriverEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case OFFICIAL = 'official';
    case NUTGRAM = 'nutgram';
    case BOTMAN = 'botman';

    /**
     * @return class-string<TelegramProviderActionContract>
     */
    public function actionClass(): string
    {
        return match ($this) {
            self::OFFICIAL => SendOfficialTelegramAction::class,
            self::NUTGRAM => SendNutgramTelegramAction::class,
            self::BOTMAN => SendBotmanTelegramAction::class,
        };
    }

    public static function isSupported(string $driver): bool
    {
        return self::tryFrom($driver) !== null;
    }

    public static function getDefault(): self
    {
        $default = config('notify.telegram.default');

        return (is_string($default) ? self::tryFrom($default) : null) ?? self::OFFICIAL;
    }
}
