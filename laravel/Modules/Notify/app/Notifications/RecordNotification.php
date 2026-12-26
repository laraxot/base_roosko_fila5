<?php

declare(strict_types=1);

namespace Modules\Notify\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use Modules\Notify\Channels\SmsChannel;
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Emails\SpatieEmail;

use function Safe\preg_match;

class RecordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /** @var array<string, mixed> */
    public array $data = [];

    /** @var array<int, array{path?: string, data?: mixed, as?: string|null, mime?: string|null}> */
    public array $attachments = [];

    /**
     * Header di posta aggiuntivi (es. `X-MJ-CustomID` per Mailjet), applicati solo al canale mail.
     *
     * @var array<string, string>
     */
    protected array $mailHeaders = [];

    protected Model $record;

    protected string $slug;

    public function __construct(Model $record, string $slug)
    {
        $this->record = $record;
        $this->slug = Str::slug($slug);
    }

    /**
     * Attese in secondi fra i tentativi in coda. Senza attesa il worker riprova subito: con l'invio in blocco il provider
     * (Resend: 10 richieste al secondo) respinge di nuovo e il messaggio si perde dopo 3 tentativi (14/12/2026, 6 email).
     *
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 60, 300];
    }

    /**
     * Modello per cui è stata costruita la notifica.
     *
     * `SendRecordNotificationAction` invia sempre con
     * `Notification::route($channel, $to)->notify(...)`: il notifiable in
     * `NotificationSent` è un `AnonymousNotifiable`, mai `$record`. I listener
     * (es. `UpdateContactInviteCountersListener`) leggono il modello da qui.
     */
    public function getRecord(): Model
    {
        return $this->record;
    }

    /**
     * Slug del MailTemplate con cui e' stata costruita la notifica.
     * Serve ai listener che devono verificare che la notifica in coda
     * sia quella attesa (es. guard solleciti Quaeris, #19).
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * Get the notification's delivery channels.
     *
     * Determines channels based on the notifiable's routing capabilities.
     * Uses `routeNotificationFor()` method to check if the notifiable supports each channel.
     *
     * @param  object  $notifiable  The entity to be notified
     * @return array<string|class-string>
     */
    public function via(object $notifiable): array
    {
        $channels = [];
        if (! method_exists($notifiable, 'routeNotificationFor')) {
            return $channels;
        }
        if ($notifiable->routeNotificationFor('mail')) {
            $channels[] = 'mail';
        }
        if ($notifiable->routeNotificationFor('sms')) {
            $channels[] = SmsChannel::class;
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     *
     * Delegates completely to SpatieEmail for content generation.
     * This follows the Zen Delegation pattern: RecordNotification is a bridge,
     * SpatieEmail handles all template resolution, placeholder replacement, and layout logic.
     *
     * @param  object  $notifiable  The entity to be notified
     * @return SpatieEmail Configured SpatieEmail instance ready to send
     */
    public function toMail(object $notifiable): SpatieEmail
    {
        $email = new SpatieEmail($this->record, $this->slug);
        $email = $email->mergeData($this->data);

        $email = $email->addAttachments($this->attachments);

        if ($this->mailHeaders !== []) {
            $email = $email->withMailHeaders($this->mailHeaders);
        }

        // Set recipient for envelope() method in SpatieEmail
        // Note: Laravel's Notification system handles recipient routing via Notification::route(),
        // but we set it here for SpatieEmail's envelope() method which uses $this->recipient
        if (method_exists($notifiable, 'routeNotificationFor')) {
            $to = $notifiable->routeNotificationFor('mail');
            if (is_string($to) && $to !== '') {
                $email->setRecipient($to);
            }
        }

        return $email;
    }

    /**
     * Get the SMS representation of the notification.
     */
    public function toSms(object $notifiable): ?SmsData
    {
        $email = new SpatieEmail($this->record, $this->slug);

        $email = $email->mergeData($this->data);

        // If the notifiable entity has a routeNotificationForSms method,
        // we'll use that to get the destination phone number
        // dddx($notifiable);//Illuminate\Notifications\AnonymousNotifiable
        $to = null;
        if (method_exists($notifiable, 'routeNotificationFor')) {
            $to = $notifiable->routeNotificationFor('sms');
        }
        $fallbackTo = config('sms.fallback_to');
        if (is_string($fallbackTo)) {
            $to = $fallbackTo;
        }
        if ($to === null) {
            return null;
        }

        // Build SMS content using SpatieEmail (which handles template resolution and placeholder replacement)
        $smsBody = $email->buildSms();

        // Story <nome progetto>-send-invite-migrate-to-record-notification.md, Difetto 17
        // (AC7, 2026-09-15): un survey senza sms_template configurato non lancia
        // nessuna eccezione qui — buildSms() ritorna semplicemente stringa vuota
        // (Mustache::render('', ...)). Senza questo controllo, un SMS reale con
        // corpo vuoto veniva spedito per davvero al gateway. `trim()` per non far
        // passare un corpo fatto di soli spazi.
        if (trim($smsBody) === '') {
            return null;
        }

        // Story <nome progetto>-send-invite-migrate-to-record-notification.md, Difetto 9:
        // il mittente era il letterale 'Xot'. Ora SpatieEmail lo risolve dal
        // MailTemplate (colonna sms_from), con fallback a config('sms.from').
        $smsFrom = $email->buildSmsFrom();

        // Wrap in SmsData for the SmsChannel (ensure all values are strings for type safety)
        /** @var array<string, string> $smsDataArray */
        $smsDataArray = [
            'recipient' => $to,
            'body' => $smsBody];

        if ($smsFrom !== null) {
            $smsDataArray['from'] = $smsFrom;
        }

        return SmsData::from($smsDataArray);
    }

    /**
     * Header di posta aggiuntivi da mettere sul messaggio mail (non sugli SMS).
     *
     * Ammessi solo nomi `X-...` (lettere, cifre, trattini) e valori di una riga sola,
     * non vuoti, al massimo 255 caratteri: un CR/LF nel valore aprirebbe l'header
     * injection, un nome standard (From, To, Subject...) cambierebbe il messaggio.
     * Le coppie non ammesse sono scartate (quaeris-tv/base_quaeris_fila5#607:
     * `X-MJ-CustomID` collega gli eventi del webhook Mailjet al lotto di inviti).
     *
     * @param  array<array-key, mixed>  $headers
     * @return $this
     */
    public function withMailHeaders(array $headers): self
    {
        $this->mailHeaders = array_merge($this->mailHeaders, self::sanitizeMailHeaders($headers));

        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getMailHeaders(): array
    {
        return $this->mailHeaders;
    }

    /**
     * Filtro puro degli header ammessi (vedi withMailHeaders()).
     *
     * @param  array<array-key, mixed>  $headers
     * @return array<string, string>
     */
    public static function sanitizeMailHeaders(array $headers): array
    {
        $clean = [];
        foreach ($headers as $name => $value) {
            if (! \is_string($name) || ! \is_string($value)) {
                continue;
            }
            if (preg_match('/^X-[A-Za-z0-9][A-Za-z0-9-]{0,62}$/', $name) !== 1) {
                continue;
            }
            $value = trim($value);
            if ($value === '' || \strlen($value) > 255 || preg_match('/[\x00-\x1F\x7F]/', $value) === 1) {
                continue;
            }
            $clean[$name] = $value;
        }

        return $clean;
    }

    /**
     * Merge additional data with record attributes for placeholder replacement.
     *
     * @param  array<string, mixed>  $data  Additional data to merge
     * @return $this
     */
    public function mergeData(array $data): self
    {
        $this->data = array_merge($this->data, $data);

        return $this;
    }

    /**
     * Add attachments to the notification.
     *
     * @param  array<int, array{path?: string, data?: mixed, as?: string|null, mime?: string|null}>  $attachments
     * @return $this
     */
    public function addAttachments(array $attachments): self
    {
        $this->attachments = array_merge($this->attachments, $attachments);

        return $this;
    }
}
