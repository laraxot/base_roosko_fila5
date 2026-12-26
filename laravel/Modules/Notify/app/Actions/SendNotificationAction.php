<?php

declare(strict_types=1);

namespace Modules\Notify\Actions;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Str;
use Modules\Notify\Exceptions\NotificationTemplateNotFoundException;
use Modules\Notify\Models\Notification as NotificationModel;
use Modules\Notify\Models\NotificationTemplate;
use Modules\Notify\Notifications\GenericNotification;
use Spatie\QueueableAction\QueueableAction;

/**
 * Action per l'invio di notifiche multi-canale.
 *
 * @see docs/contracts/send-notification-action.md
 *
 * @contract docs/contracts/send-notification-action.md
 */
class SendNotificationAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, string>  $channels
     * @param  array<string, mixed>  $options
     *
     * @throws Exception
     */
    public function handle(
        Model $recipient,
        string $templateCode,
        array $data = [],
        array $channels = [],
        array $options = [],
    ): ?NotificationModel {
        $template = NotificationTemplate::query()
            ->where('code', $templateCode)
            ->where('is_active', true)
            ->first();

        if (! $template instanceof NotificationTemplate) {
            throw NotificationTemplateNotFoundException::forCode($templateCode);
        }

        if (! $template->shouldSend($data)) {
            return null;
        }

        /** @var array{subject: string, body_html: string|null, body_text: string|null} $compiled */
        $compiled = $template->compile($data);
        /** @var array<int, string> $templateChannels */
        $templateChannels = $template->channels;
        $channelsToUse = $channels !== [] ? $channels : $templateChannels;
        $storedNotification = null;

        foreach ($channelsToUse as $channel) {
            try {
                $notification = $this->sendViaChannel($recipient, $template, $channel, $compiled, $data, $options);

                if ($storedNotification === null && $notification instanceof NotificationModel) {
                    $storedNotification = $notification;
                }
            } catch (Exception $e) {
                Log::error("Errore invio notifica via {$channel}: ".$e->getMessage());
            }
        }

        return $storedNotification;
    }

    /**
     * @param  array{subject: string, body_html: string|null, body_text: string|null}  $compiled
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $options
     *
     * @throws Exception
     */
    protected function sendViaChannel(
        Model $recipient,
        NotificationTemplate $template,
        string $channel,
        array $compiled,
        array $data,
        array $options,
    ): ?NotificationModel {
        return match ($channel) {
            'mail' => $this->sendMail($recipient, $compiled, $options),
            'database' => $this->sendDatabase($recipient, $template, $compiled, $data, $options),
            'sms' => $this->sendSms($recipient, $compiled, $options),
            default => throw new Exception("Canale {$channel} non supportato"),
        };
    }

    /**
     * @param  array{subject: string, body_html: string|null, body_text: string|null}  $compiled
     * @param  array<string, mixed>  $options
     *
     * @throws Exception
     */
    protected function sendMail(Model $recipient, array $compiled, array $options): null
    {
        if (! method_exists($recipient, 'routeNotificationForMail')) {
            throw new Exception('Il destinatario non supporta le notifiche email');
        }

        /** @var string|array<string, string>|null $email */
        $email = $recipient->routeNotificationForMail();
        if (! is_string($email) || $email === '') {
            throw new Exception('Email destinatario non disponibile');
        }

        $bodyHtml = $compiled['body_html'];
        $bodyText = $compiled['body_text'];
        $body = $bodyHtml ?? $bodyText ?? '';
        $subject = $compiled['subject'];
        $notificationData = array_merge($options, ['text_view' => $bodyText]);

        if (method_exists($recipient, 'notify')) {
            $recipient->notify(new GenericNotification($subject, $body, ['mail'], $notificationData));

            return null;
        }

        NotificationFacade::send($recipient, new GenericNotification($subject, $body, ['mail'], $notificationData));

        return null;
    }

    /**
     * Canale `database` con il sistema di notifiche di Laravel: la riga finisce nella tabella standard `notifications`
     * (la stessa della campanella), con l'id del destinatario cosi' com'e'. Prima si scriveva il modello a mano, con
     * colonne inesistenti (`message`, `status`, `channels`, `sent_at`) e l'id UUID trasformato in null: l'insert falliva.
     *
     * @param  array{subject: string, body_html: string|null, body_text: string|null}  $compiled
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $options
     */
    protected function sendDatabase(
        Model $recipient,
        NotificationTemplate $template,
        array $compiled,
        array $data,
        array $options,
    ): ?NotificationModel {
        $bodyHtml = $compiled['body_html'];
        $message = $compiled['body_text'] ?? ($bodyHtml !== null ? strip_tags($bodyHtml) : '');

        $notification = new GenericNotification($compiled['subject'], $message, ['database'], [
            'body_html' => $bodyHtml,
            'body_text' => $compiled['body_text'],
            'template_code' => $template->code,
            'template_id' => $template->getKey(),
            'template_type' => $template->type,
            'payload' => $data,
            'options' => $options]);

        // Laravel invia una copia della notifica: l'id va deciso qui per ritrovare la riga
        $id = (string) Str::uuid();
        $notification->id = $id;

        // Subito, non in coda: la riga in `notifications` deve esserci quando l'azione risponde (campanella)
        if (method_exists($recipient, 'notifyNow')) {
            $recipient->notifyNow($notification);
        } else {
            NotificationFacade::sendNow($recipient, $notification);
        }

        return $this->findStored($recipient, $id);
    }

    /**
     * La riga scritta dal canale `database`: Laravel usa l'id della notifica come chiave e la salva tramite la relazione
     * `notifications()` del destinatario, che puo' stare su un'altra connessione (gli utenti: `user`). Il modello
     * restituito e' legato a quella connessione. Con Notification::fake() la riga non c'e': null.
     */
    private function findStored(Model $recipient, string $id): ?NotificationModel
    {
        if (! method_exists($recipient, 'notifications')) {
            return NotificationModel::query()->find($id);
        }

        $relation = $recipient->notifications();
        if (! $relation instanceof Relation) {
            return null;
        }
        $row = $relation->getQuery()->whereKey($id)->first();
        if (! $row instanceof Model) {
            return null;
        }

        $stored = (new NotificationModel)->newFromBuilder($row->getAttributes(), $row->getConnectionName());

        return $stored instanceof NotificationModel ? $stored : null;
    }

    /**
     * @param  array{subject: string, body_html: string|null, body_text: string|null}  $compiled
     * @param  array<string, mixed>  $options
     *
     * @throws Exception
     */
    protected function sendSms(Model $recipient, array $compiled, array $options): null
    {
        if (! method_exists($recipient, 'routeNotificationForSms')) {
            throw new Exception('Il destinatario non supporta le notifiche SMS');
        }

        /** @var string|null $phone */
        $phone = $recipient->routeNotificationForSms();
        if (! is_string($phone) || $phone === '') {
            throw new Exception('Numero di telefono destinatario non disponibile');
        }

        $bodyHtml = $compiled['body_html'];
        $message = $compiled['body_text'] ?? ($bodyHtml !== null ? strip_tags($bodyHtml) : '');
        if (mb_strlen($message) > 320) {
            $message = mb_substr($message, 0, 317).'...';
        }

        $subject = $compiled['subject'];

        NotificationFacade::send($recipient, new GenericNotification($subject, $message, ['sms'], $options));

        return null;
    }
}
