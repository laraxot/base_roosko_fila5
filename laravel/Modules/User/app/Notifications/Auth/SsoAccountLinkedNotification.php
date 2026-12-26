<?php

declare(strict_types=1);

namespace Modules\User\Notifications\Auth;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Avviso all'utente quando il suo account locale viene agganciato a un
 * identita' SSO per email verificata a registrazione chiusa (decisione
 * D1 #122): chi non ha fatto lui l'accesso deve poterlo sapere subito e
 * chiedere la revoca del collegamento.
 */
class SsoAccountLinkedNotification extends Notification
{
    public function __construct(private readonly string $provider) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Collegamento SSO attivato sul tuo account')
            ->line('Il tuo account e\' stato collegato all\'accesso tramite '.$this->provider.' con la stessa email verificata.')
            ->line('Se non sei stato tu, contatta subito l\'amministratore del tuo gestore: il collegamento puo\' essere revocato.');
    }
}
