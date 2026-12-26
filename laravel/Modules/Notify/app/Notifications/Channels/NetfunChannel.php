<?php

declare(strict_types=1);

namespace Modules\Notify\Notifications\Channels;

use Modules\Notify\Actions\SMS\SendNetfunSMSAction;
use Modules\Notify\Contracts\CanThemeNotificationContract;
use Modules\Notify\Notifications\ThemeNotification;

/**
 * Sends themed notifications through Netfun.
 */
class NetfunChannel
{
    /**
     * Send the given notification.
     */
    public function send(CanThemeNotificationContract $notifiable, ThemeNotification $themeNotification): void
    {
        $smsData = $themeNotification->toSms($notifiable);

        // Netfun, non SmsFactor: il canale prende il nome dal fornitore e deve usarne il token
        // (sms.drivers.netfun.token). Prima risolveva SendSmsFactorSMSAction, quindi gli SMS
        // indirizzati a Netfun partivano da SMSFactor, che richiede un token diverso.
        $action = app(SendNetfunSMSAction::class);

        /** @var array<string, mixed> $data */
        $data = $action->execute($smsData);

        $notifiable->increase('sms', $data);
    }
}
