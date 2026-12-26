<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Modules\Notify\Actions\SMS\SendSmsNowAction;
use Modules\Notify\Enums\SmsDriverEnum;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Clusters\Test\Concerns\HasDeliveryDiagnostics;
use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Notify\Notifications\RecordNotification;
use Modules\Notify\Notifications\SmsNotification;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova SMS del cluster Test: driver da SmsDriverEnum, testo libero oppure
 * `sms_template` di un MailTemplate, invio sincrono ed esito o errore del provider mostrato.
 * SendSmsPage e SendNetfunSmsPage reindirizzano qui.
 *
 * @property Schema $smsForm
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 * @see ../../../../../docs/contracts/send-sms-now-action.md
 */
class SendSms extends XotBasePage
{
    use HasDeliveryDiagnostics;
    use ReportsSendOutcome;
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $smsData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $requested = request()->query('driver');
        $driver = (is_string($requested) ? SmsDriverEnum::tryFrom($requested) : null) ?? SmsDriverEnum::getDefault();
        $from = config('sms.from');

        $this->smsForm->fill([
            'driver' => $driver->value,
            'from' => is_string($from) ? $from : null,
        ]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['smsForm'];
    }

    public function smsForm(Schema $schema): Schema
    {
        return $schema->components($this->getSmsFormSchema())->model($this->getUser())->statePath('smsData');
    }

    /**
     * @return array<string, Component|TextInput|Textarea|Select>
     */
    public function getSmsFormSchema(): array
    {
        $diagnostics = $this->diagnostics();

        return [
            'diagnostics' => Callout::make(__('notify::send_sms.diagnostics.title'))
                ->description(implode(' · ', [...$diagnostics['lines'], ...$diagnostics['problems']]))
                ->color($diagnostics['problems'] === [] ? 'info' : 'warning'),
            'recipient' => TextInput::make('recipient')
                ->tel()
                ->required()
                ->placeholder('+393401234567'),
            'driver' => Select::make('driver')
                ->options(SmsDriverEnum::class)
                ->required(),
            'from' => TextInput::make('from')->maxLength(11),
            'template_slug' => MailTemplateSelect::make('template_slug')
                ->required(false)
                ->live(),
            'body' => Textarea::make('body')
                ->rows(3)
                ->maxLength(1600)
                ->required(static fn (Get $get): bool => blank($get('template_slug'))),
        ];
    }

    public function sendSMS(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->smsForm->getState();
        Assert::string($recipient = $data['recipient'] ?? null);
        $driver = $data['driver'] ?? null;
        $driver = $driver instanceof SmsDriverEnum ? $driver : (is_string($driver) ? SmsDriverEnum::tryFrom($driver) : null);
        $slug = $data['template_slug'] ?? null;

        try {
            $result = app(SendSmsNowAction::class)->execute(
                $recipient,
                $driver,
                is_string($data['body'] ?? null) ? $data['body'] : '',
                is_string($data['from'] ?? null) ? $data['from'] : null,
                $this->getUser(),
                is_string($slug) && $slug !== '' ? $slug : null,
                $data,
            );
        } catch (Throwable $e) {
            $this->notifySendFailed($e, __('notify::send_sms.notifications.error.title'));

            return;
        }

        $this->notifySent(__('notify::send_sms.notifications.sent.body', [
            'recipient' => $result['recipient'],
            'driver' => $result['driver'],
            'response' => $this->describeProviderResponse($result['response']),
        ]), __('notify::send_sms.notifications.sent.title'));
    }

    /**
     * @return array{lines: list<string>, problems: list<string>}
     */
    public function diagnostics(): array
    {
        $default = config('sms.default');
        $queue = config('queue.default');

        $lines = [
            __('notify::send_sms.diagnostics.default_driver', ['driver' => is_string($default) ? $default : '?']),
            __('notify::send_sms.diagnostics.queue', ['queue' => is_string($queue) ? $queue : '?']),
        ];
        $problems = [];

        if (! is_string($default) || SmsDriverEnum::tryFrom($default) === null) {
            $problems[] = __('notify::send_sms.diagnostics.default_driver_missing', ['driver' => is_string($default) ? $default : '?']);
        }

        $pending = $this->pendingNotificationJobs([SmsNotification::class, RecordNotification::class]);
        if ($pending > 0) {
            $problems[] = __('notify::send_sms.diagnostics.pending_jobs', ['count' => $pending]);
        }

        return ['lines' => array_map(strval(...), $lines), 'problems' => array_map(strval(...), $problems)];
    }

    /** @return array<int, Action> */
    protected function getSmsFormActions(): array
    {
        return [
            Action::make('sendSMS')->label(__('notify::sms.actions.send'))->submit('sendSMS')];
    }
}
