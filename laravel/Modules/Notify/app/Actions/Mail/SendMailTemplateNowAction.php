<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Mail;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Notifications\RecordNotification;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invia subito (senza coda) un template spatie/laravel-database-mail-templates con il mailer scelto.
 *
 * Costruisce il messaggio con `RecordNotification::toMail()`, lo stesso codice del percorso di
 * produzione, ma lo spedisce in modo sincrono: un errore di trasporto arriva al chiamante invece
 * di restare in un job che nessun worker elabora.
 *
 * @contract docs/contracts/send-mail-template-now-action.md
 */
class SendMailTemplateNowAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $data  dati extra per i placeholder del template
     * @param  array{host?: mixed, port?: mixed, username?: mixed, password?: mixed, encryption?: mixed}  $smtp  solo per MailerEnum::CUSTOM_SMTP
     * @return array{mailer: string, recipient: string, from: string|null, message_id: string|null}
     *
     * @throws InvalidArgumentException destinatario vuoto, mailer non gestito o non configurato
     */
    public function execute(
        Model $record,
        string $slug,
        string $recipient,
        ?MailerEnum $mailer = null,
        array $data = [],
        array $smtp = [],
        ?string $from = null,
    ): array {
        if (trim($recipient) === '') {
            throw new InvalidArgumentException('Destinatario mancante.');
        }

        $mailer ??= MailerEnum::fromDefault() ?? throw new InvalidArgumentException(sprintf(
            'Il mailer di default [%s] non e\' tra quelli gestiti da %s.',
            is_string($default = config('mail.default')) ? $default : '?',
            MailerEnum::class,
        ));

        $missing = $mailer->missingConfiguration();
        if ($missing !== []) {
            throw new InvalidArgumentException(sprintf(
                'Mailer [%s] non configurato: manca nel .env %s.',
                $mailer->value,
                implode(', ', $missing),
            ));
        }

        if ($mailer === MailerEnum::CUSTOM_SMTP) {
            $this->registerCustomSmtp($smtp);
        }

        $notifiable = (new AnonymousNotifiable)->route('mail', $recipient);
        $mailable = (new RecordNotification($record, $slug))->mergeData($data)->toMail($notifiable);
        if ($from !== null && trim($from) !== '') {
            $mailable->from($from);
        }

        $sent = Mail::mailer($mailer->value)->send($mailable);

        return [
            'mailer' => $mailer->value,
            'recipient' => $recipient,
            'from' => $from,
            'message_id' => $sent?->getMessageId(),
        ];
    }

    /**
     * Mailer SMTP effimero con i parametri digitati (la password non viene mai salvata).
     *
     * @param  array{host?: mixed, port?: mixed, username?: mixed, password?: mixed, encryption?: mixed}  $smtp
     */
    private function registerCustomSmtp(array $smtp): void
    {
        $host = $smtp['host'] ?? null;
        if (! is_string($host) || trim($host) === '') {
            throw new InvalidArgumentException('SMTP personalizzato: host mancante.');
        }

        $port = $smtp['port'] ?? null;
        $encryption = $smtp['encryption'] ?? null;

        config(['mail.mailers.'.MailerEnum::CUSTOM_SMTP->value => [
            'transport' => 'smtp',
            'host' => $host,
            'port' => is_numeric($port) ? (int) $port : 587,
            'username' => is_string($smtp['username'] ?? null) ? $smtp['username'] : null,
            'password' => is_string($smtp['password'] ?? null) ? $smtp['password'] : null,
            // Laravel 12: `smtps` = TLS implicito (465); `smtp` negozia STARTTLS da se'.
            'scheme' => in_array($encryption, ['ssl', 'smtps'], true) ? 'smtps' : 'smtp',
            'timeout' => 15,
        ]]);

        Mail::purge(MailerEnum::CUSTOM_SMTP->value);
    }
}
