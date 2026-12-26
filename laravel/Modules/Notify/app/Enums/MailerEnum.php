<?php

declare(strict_types=1);

namespace Modules\Notify\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Mailer selezionabili per l'invio email (chiavi di `config('mail.mailers')`).
 *
 * `CUSTOM_SMTP` non esiste in config: e' un mailer SMTP costruito a runtime con i parametri
 * digitati nel cluster Test (ex TestSmtpPage), per provare un server prima di metterlo in `.env`.
 *
 * @see ../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
enum MailerEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case SMTP = 'smtp';
    case MAILTRAP = 'mailtrap';
    case MAILJET = 'mailjet';
    case MAILGUN = 'mailgun';
    case SES = 'ses';
    case POSTMARK = 'postmark';
    case RESEND = 'resend';
    case SENDMAIL = 'sendmail';
    case LOG = 'log';
    case CUSTOM_SMTP = 'custom-smtp';

    /**
     * Variabili `.env` che il mailer richiede, con il **nome ufficiale** del provider, e le chiavi di
     * config che le leggono: basta che una di quelle chiavi abbia un valore.
     *
     * I nomi vengono dalla documentazione ufficiale (Laravel 12 "Mail", Resend, Mailtrap, Mailgun,
     * Postmark, AWS, Mailjet), mai dedotti dalla config: `RESEND_API_KEY`, non `RESEND_KEY` (#426).
     * `ConfigReadsOfficialMailerEnvTest` verifica che ogni nome sia letto da un file di config.
     *
     * @return array<string, list<string>>
     *
     * @see ../../docs/adr/0007-mailer-env-names-from-official-docs.md
     * @see ../../docs/manuals/configurazione-provider-email.md
     */
    public function requirements(): array
    {
        return match ($this) {
            self::SMTP => ['MAIL_HOST' => ['mail.mailers.smtp.host']],
            self::MAILTRAP => ['MAILTRAP_API_KEY' => ['services.mailtrap-sdk.apiKey']],
            self::MAILJET => [
                'MJ_APIKEY_PUBLIC' => ['services.mailjet.key'],
                'MJ_APIKEY_PRIVATE' => ['services.mailjet.secret'],
            ],
            self::MAILGUN => [
                'MAILGUN_DOMAIN' => ['services.mailgun.domain'],
                'MAILGUN_SECRET' => ['services.mailgun.secret'],
            ],
            self::SES => [
                'AWS_ACCESS_KEY_ID' => ['services.ses.key'],
                'AWS_SECRET_ACCESS_KEY' => ['services.ses.secret'],
            ],
            self::POSTMARK => ['POSTMARK_API_KEY' => ['services.postmark.key', 'services.postmark.token']],
            self::RESEND => ['RESEND_API_KEY' => ['services.resend.key']],
            self::SENDMAIL, self::LOG, self::CUSTOM_SMTP => [],
        };
    }

    /**
     * Cosa manca, con i nomi da scrivere nel `.env` (mai i valori). Se il mailer non esiste in
     * `config/mail.php` riporta `mail.mailers.<nome>`.
     *
     * @return list<string>
     */
    public function missingConfiguration(): array
    {
        if ($this === self::CUSTOM_SMTP) {
            return [];
        }

        $missing = is_array(config('mail.mailers.'.$this->value)) ? [] : ['mail.mailers.'.$this->value];

        foreach ($this->requirements() as $envName => $configKeys) {
            if (array_filter($configKeys, static fn (string $key): bool => filled(config($key))) === []) {
                $missing[] = $envName;
            }
        }

        return $missing;
    }

    public function isConfigured(): bool
    {
        return $this->missingConfiguration() === [];
    }

    /**
     * Il mailer di `config('mail.default')`, se e' uno di quelli gestiti.
     */
    public static function fromDefault(): ?self
    {
        $default = config('mail.default');

        return is_string($default) ? self::tryFrom($default) : null;
    }

    /**
     * Opzioni per una Select: etichetta tradotta, con l'avviso se il mailer non e' configurato.
     *
     * @return array<string, string>
     */
    public static function selectOptions(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->isConfigured()
                ? $case->getLabel()
                : $case->getLabel().' — '.__('notify::mailer_enum.not_configured');
        }

        return $options;
    }
}
