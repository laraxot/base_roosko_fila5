<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Modules\Notify\Actions\Push\SendFirebasePushNowAction;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;
use Modules\User\Models\DeviceUser;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova push (Firebase Cloud Messaging v1). Unisce SendPushNotificationPage
 * (copia identica) e SendFirebasePushNotificationPage (che mostrava "inviata" senza inviare):
 * dispositivo registrato o token digitato, invio sincrono, risposta di Firebase o errore.
 *
 * @property Schema $notificationForm
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendPushNotification extends XotBasePage
{
    use ReportsSendOutcome;
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $notificationData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $this->notificationForm->fill(['notification_type' => 'message', 'high_priority' => true]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['notificationForm'];
    }

    public function notificationForm(Schema $schema): Schema
    {
        return $schema->components($this->getPushFormSchema())->statePath('notificationData');
    }

    /**
     * @return array<string, Select|TextInput|Textarea|Toggle|KeyValue>
     */
    public function getPushFormSchema(): array
    {
        return [
            'device_token' => Select::make('device_token')
                ->options(fn (): array => $this->deviceOptions())
                ->searchable()
                ->live(),
            'token' => TextInput::make('token')
                ->required(static fn (Get $get): bool => blank($get('device_token'))),
            'title' => TextInput::make('title')->required()->maxLength(100),
            'body' => Textarea::make('body')->required()->rows(3),
            'notification_type' => Select::make('notification_type')
                ->options(['message' => 'Message', 'alert' => 'Alert', 'reminder' => 'Reminder', 'update' => 'Update'])
                ->required(),
            'image_url' => TextInput::make('image_url')->url(),
            'high_priority' => Toggle::make('high_priority'),
            'custom_data' => KeyValue::make('custom_data'),
        ];
    }

    public function sendNotification(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->notificationForm->getState();
        $token = is_string($data['token'] ?? null) && $data['token'] !== '' ? $data['token'] : ($data['device_token'] ?? '');
        Assert::string($token);
        Assert::string($title = $data['title'] ?? null);
        Assert::string($body = $data['body'] ?? null);
        $custom = is_array($data['custom_data'] ?? null) ? $data['custom_data'] : [];

        try {
            $result = app(SendFirebasePushNowAction::class)->execute(
                $token,
                $title,
                $body,
                ['type' => $data['notification_type'] ?? 'message', ...array_filter($custom, is_string(...), ARRAY_FILTER_USE_KEY)],
                is_string($data['image_url'] ?? null) ? $data['image_url'] : null,
                (bool) ($data['high_priority'] ?? true),
            );
        } catch (Throwable $e) {
            $this->notifySendFailed($e);

            return;
        }

        $this->notifySent('Firebase → …'.mb_substr($result['token'], -8).' · '.$this->describeProviderResponse($result['response']));
    }

    /**
     * Dispositivi con push attive: token → "Nome (robot) …ultimi caratteri".
     *
     * @return array<string, string>
     */
    public function deviceOptions(): array
    {
        $options = [];
        $devices = DeviceUser::query()
            ->with(['profile', 'device'])
            ->whereNotNull('push_notifications_token')
            ->where('push_notifications_token', '!=', 'unknown')
            ->where('push_notifications_enabled', 1)
            ->whereHas('device')
            ->get();

        foreach ($devices as $item) {
            $token = $item->getAttribute('push_notifications_token');
            if (! is_string($token) || $token === '') {
                continue;
            }
            $name = data_get($item->getRelationValue('profile'), 'full_name');
            $robot = data_get($item->getRelationValue('device'), 'robot');
            $options[$token] = (is_scalar($name) ? (string) $name : '?').' ('.(is_string($robot) ? $robot : '').') …'.mb_substr($token, -5);
        }

        return $options;
    }

    /** @return array<string, Action> */
    protected function getNotificationFormActions(): array
    {
        return [
            'submit' => Action::make('sendNotification')->action('sendNotification')];
    }
}
