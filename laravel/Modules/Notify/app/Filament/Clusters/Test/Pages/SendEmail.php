<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;
use Modules\Notify\Actions\Mail\SendMailTemplateNowAction;
use Modules\Notify\Enums\MailerEnum;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Clusters\Test\Concerns\HasDeliveryDiagnostics;
use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Notify\Notifications\RecordNotification;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova email del cluster Test.
 *
 * Template spatie/laravel-database-mail-templates, mailer da MailerEnum (Mailtrap compreso, piu'
 * un SMTP personalizzato al posto della vecchia TestSmtpPage), invio sincrono ed esito o errore
 * mostrato all'utente. SendSpatieEmailPage, SendEmailPage, SendAwsEmailPage e TestSmtpPage
 * reindirizzano qui.
 *
 * @property Schema $emailForm
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 * @see ../../../../../docs/contracts/send-mail-template-now-action.md
 */
class SendEmail extends XotBasePage
{
    use HasDeliveryDiagnostics;
    use ReportsSendOutcome;
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $emailData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $email = $this->getUser()->getAttribute('email');
        $requested = request()->query('mailer');
        $mailer = (is_string($requested) ? MailerEnum::tryFrom($requested) : null) ?? MailerEnum::fromDefault();
        $smtp = $this->smtpFormState();

        $this->emailForm->fill([
            'recipient' => is_string($email) ? $email : null,
            'mailer' => $mailer?->value,
            'smtp' => [
                'host' => $smtp['host'] ?? null,
                'port' => $smtp['port'] ?? null,
                'username' => $smtp['username'] ?? null,
                'encryption' => $smtp['encryption'] ?? $smtp['scheme'] ?? null,
            ],
        ]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['emailForm'];
    }

    public function emailForm(Schema $schema): Schema
    {
        return $schema->components($this->getEmailFormSchema())->model($this->getUser())->statePath('emailData');
    }

    /**
     * @return array<string, Component|TextInput|Select|RichEditor>
     */
    public function getEmailFormSchema(): array
    {
        $diagnostics = $this->diagnostics();

        return [
            'diagnostics' => Callout::make(__('notify::send_email.diagnostics.title'))
                ->description(implode(' · ', [...$diagnostics['lines'], ...$diagnostics['problems']]))
                ->color($diagnostics['problems'] === [] ? 'info' : 'warning'),
            'recipient' => TextInput::make('recipient')->email()->required(),
            'mailer' => Select::make('mailer')
                ->options(MailerEnum::selectOptions())
                ->required()
                ->live(),
            'smtp' => Section::make(__('notify::send_email.sections.custom_smtp.label'))
                ->statePath('smtp')
                ->visible(static fn (Get $get): bool => $get('mailer') === MailerEnum::CUSTOM_SMTP->value)
                ->schema([
                    TextInput::make('host')->required(),
                    TextInput::make('port')->numeric()->default(587),
                    TextInput::make('username'),
                    // Mai precompilata: la password si digita per il test (base_quaeris_fila5#284).
                    TextInput::make('password')->password()->revealable(),
                    Select::make('encryption')->options(['tls' => 'STARTTLS (587)', 'ssl' => 'SSL/TLS (465)']),
                ])
                ->columns(3),
            'from_address' => TextInput::make('from_address')
                ->email()
                ->placeholder(is_string($from = config('mail.from.address')) ? $from : null),
            'mail_template_slug' => MailTemplateSelect::make('mail_template_slug'),
            'body_html' => RichEditor::make('body_html'),
        ];
    }

    public function sendEmail(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->emailForm->getState();
        Assert::string($recipient = $data['recipient'] ?? null);
        Assert::string($slug = $data['mail_template_slug'] ?? null);
        $mailer = is_string($data['mailer'] ?? null) ? MailerEnum::tryFrom($data['mailer']) : null;
        $smtpState = is_array($data['smtp'] ?? null) ? $data['smtp'] : [];
        $smtp = [
            'host' => $smtpState['host'] ?? null,
            'port' => $smtpState['port'] ?? null,
            'username' => $smtpState['username'] ?? null,
            'password' => $smtpState['password'] ?? null,
            'encryption' => $smtpState['encryption'] ?? null,
        ];
        /** @var array<string, mixed> $templateData */
        $templateData = array_filter(Arr::except($data, ['smtp', 'mailer']), is_string(...), ARRAY_FILTER_USE_KEY);
        $from = is_string($data['from_address'] ?? null) ? $data['from_address'] : null;

        try {
            $result = app(SendMailTemplateNowAction::class)->execute(
                $this->getUser(),
                $slug,
                $recipient,
                $mailer,
                $templateData,
                $smtp,
                $from,
            );
        } catch (Throwable $e) {
            $this->notifySendFailed($e, __('notify::send_email.notifications.error.title'));

            return;
        }

        $this->notifySent(__('notify::send_email.notifications.sent.body', [
            'recipient' => $result['recipient'],
            'mailer' => $result['mailer'],
            'message_id' => $result['message_id'] ?? '-',
        ]), __('notify::send_email.notifications.sent.title'));
    }

    /**
     * Stato della configurazione email, mostrato sopra il form.
     *
     * @return array{lines: list<string>, problems: list<string>}
     */
    public function diagnostics(): array
    {
        $default = config('mail.default');
        $default = is_string($default) ? $default : '?';
        $from = config('mail.from.address');
        $queue = config('queue.default');

        $lines = [
            __('notify::send_email.diagnostics.default_mailer', ['mailer' => $default]),
            __('notify::send_email.diagnostics.from', ['from' => is_string($from) ? $from : '-']),
            __('notify::send_email.diagnostics.queue', ['queue' => is_string($queue) ? $queue : '?']),
        ];
        $problems = [];

        $defaultMailer = MailerEnum::tryFrom($default);
        if ($defaultMailer === null || ! is_array(config('mail.mailers.'.$default))) {
            $problems[] = __('notify::send_email.diagnostics.default_mailer_missing', ['mailer' => $default]);
        } elseif (! $defaultMailer->isConfigured()) {
            $problems[] = __('notify::send_email.diagnostics.default_mailer_incomplete', [
                'mailer' => $default,
                'keys' => implode(', ', $defaultMailer->missingConfiguration()),
            ]);
        }

        if ($this->configCacheIsStale()) {
            $problems[] = __('notify::send_email.diagnostics.config_cache_stale');
        }

        $pending = $this->pendingNotificationJobs([RecordNotification::class]);
        if ($pending > 0) {
            $problems[] = __('notify::send_email.diagnostics.pending_jobs', ['count' => $pending]);
        }

        return ['lines' => array_map(strval(...), $lines), 'problems' => array_map(strval(...), $problems)];
    }

    /** @return array<string, Action> */
    protected function getEmailFormActions(): array
    {
        return [
            'submit' => Action::make('emailFormActions')->submit('emailFormActions')];
    }

    /**
     * Configurazione SMTP con cui si precompila il form, senza i segreti.
     *
     * Lo stato Livewire viaggia al browser a ogni update: `fill()` scrive ogni chiave che riceve
     * e `mail.mailers.smtp` contiene la password (finita cosi' in uno screenshot pubblico, #284).
     * Verificato da `TestSmtpPagePasswordNotPrefilledTest`.
     *
     * @return array<string, mixed>
     */
    protected function smtpFormState(): array
    {
        $smtpConfig = config('mail.mailers.smtp');
        if (! is_array($smtpConfig)) {
            return [];
        }

        $typedConfig = [];
        foreach (Arr::except($smtpConfig, ['password', 'pass', 'secret']) as $key => $value) {
            if (is_string($key)) {
                $typedConfig[$key] = $value;
            }
        }

        return $typedConfig;
    }
}
