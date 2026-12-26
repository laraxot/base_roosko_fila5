<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Notify\Actions\SMS\SendAgiletelecomSMSAction;
use Modules\Notify\Actions\SMS\SendGammuSMSAction;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;
use Modules\Notify\Actions\SMS\SendNexmoSMSAction;
use Modules\Notify\Actions\SMS\SendPlivoSMSAction;
use Modules\Notify\Actions\SMS\SendSmsFactorSMSAction;
use Modules\Notify\Actions\SMS\SendTwilioSMSAction;
use Modules\Notify\Models\Contracts\SmsActionContract;
use Modules\Xot\Traits\EnumTrait;

/**
 * Driver SMS supportati: unica fonte per la Select del cluster Test e per `SmsActionFactory`.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum SmsDriverEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case SMSFACTOR = 'smsfactor';
    case NETFUN = 'netfun';
    case TWILIO = 'twilio';
    case NEXMO = 'nexmo';
    case PLIVO = 'plivo';
    case GAMMU = 'gammu';
    case AGILETELECOM = 'agiletelecom';

    /**
     * Action che invia con questo driver.
     *
     * @return class-string<SmsActionContract>
     */
    public function actionClass(): string
    {
        return match ($this) {
            self::SMSFACTOR => SendSmsFactorSMSAction::class,
            self::NETFUN => SendNetfunSMSAction::class,
            self::TWILIO => SendTwilioSMSAction::class,
            self::NEXMO => SendNexmoSMSAction::class,
            self::PLIVO => SendPlivoSMSAction::class,
            self::GAMMU => SendGammuSMSAction::class,
            self::AGILETELECOM => SendAgiletelecomSMSAction::class,
        };
    }

    /**
     * Restituisce il driver predefinito dal file di configurazione
     */
    public static function getDefault(): self
    {
        $default = config('sms.default', self::SMSFACTOR->value);

        return (is_string($default) ? self::tryFrom($default) : null) ?? self::SMSFACTOR;
    }
}
