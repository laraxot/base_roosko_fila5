<?php

declare(strict_types=1);

namespace Modules\Notify\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Notification;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Notifications\RecordNotification;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/send-record-notification-action.md
 *
 * @contract docs/contracts/send-record-notification-action.md
 */
class SendRecordNotificationAction
{
    use QueueableAction;

    /**
     * Send notifications to a single record for specified channels.
     *
     * @param  Model  $record  The model (e.g., Client) to notify.
     * @param  string  $mailTemplateSlug  the slug identifier of the mail template to use for content
     * @param  array<int, ChannelEnum|string>  $channels  an array of ChannelEnum cases for delivery
     * @param  array<string, mixed>  $data  segnaposti extra del template (Mustache), fusi con gli attributi del record; es. `privacy_disclaimer` dell'invito Quaeris (#192)
     * @param  array<string, string>  $mailHeaders  header `X-...` del solo messaggio mail (es. `X-MJ-CustomID`, quaeris-tv/base_quaeris_fila5#607); i non ammessi sono scartati
     * @return list<ChannelEnum> i canali messi davvero in coda (con destinatario): chi chiama sa cosa e' partito
     */
    public function execute(
        Model $record,
        string $mailTemplateSlug,
        array $channels,
        array $data = [],
        array $mailHeaders = [],
    ): array {
        $queued = [];
        // La notifica porta con se' il locale attivo adesso. RecordNotification e' ShouldQueue:
        // senza, il worker la rende nel suo locale (quello di default dell'applicazione) e un
        // invito per un contatto `de` usciva in italiano anche se chi chiama aveva impostato
        // il locale giusto (module_quaeris_fila5#40). Il locale e' una proprieta' serializzata
        // con la notifica, e NotificationSender la manda dentro withLocale().
        $notification = (new RecordNotification($record, $mailTemplateSlug))->locale(App::getLocale())->mergeData($data)->withMailHeaders($mailHeaders);

        foreach ($channels as $channelEnum) {
            if (! $channelEnum instanceof ChannelEnum) {
                // Log warning or throw exception if an invalid channel is passed
                continue;
            }

            // Chiave di routing per Notification::route(): deve combaciare con
            // quella che il canale interroga via routeNotificationFor(). Sia
            // RecordNotification::via() sia SmsChannel::send() cercano il
            // destinatario sotto 'sms' (e 'mail' per la posta), cioè il valore
            // del case dell'enum. `getNotificationChannel()` restituisce invece
            // la FQCN del canale custom (SmsChannel::class): passata come chiave
            // di route non verrebbe mai trovata e via() tornerebbe [] — l'SMS
            // sparirebbe in silenzio. Il canale effettivo resta deciso da via().
            $laravelChannel = $channelEnum->value;

            // Determine recipient based on channel and record
            $to = $channelEnum->getRecipient($record);

            if ($to === null || $to === '') {
                // Log: Recipient not found for channel
                continue;
            }

            // Use Notification::route() for both standard and custom channels
            // This is the Laravel-recommended way to send notifications to specific addresses/numbers
            Notification::route($laravelChannel, $to)->notify($notification);
            $queued[] = $channelEnum;
        }

        return $queued;
    }
}
