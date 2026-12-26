<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Modules\Notify\Actions\Slack\SendSlackNowAction;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova Slack (prima: SlackNotification e SlackNotificationPage, entrambe vuote):
 * Incoming Webhook oppure bot token di `services.slack.notifications`, invio sincrono.
 *
 * @property Schema $slackForm
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendSlack extends XotBasePage
{
    use ReportsSendOutcome;
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $slackData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $channel = config('services.slack.notifications.channel');

        $this->slackForm->fill(['channel' => is_string($channel) ? $channel : null]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['slackForm'];
    }

    public function slackForm(Schema $schema): Schema
    {
        return $schema->components($this->getSlackFormSchema())->statePath('slackData');
    }

    /**
     * @return array<string, TextInput|Textarea>
     */
    public function getSlackFormSchema(): array
    {
        return [
            // L'URL del webhook e' un segreto: si digita, non si precompila.
            'webhook_url' => TextInput::make('webhook_url')->url()->password()->revealable(),
            'channel' => TextInput::make('channel'),
            'text' => Textarea::make('text')->required()->rows(4)->maxLength(4000),
        ];
    }

    public function sendSlack(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->slackForm->getState();
        Assert::string($text = $data['text'] ?? null);

        try {
            $result = app(SendSlackNowAction::class)->execute(
                $text,
                is_string($data['webhook_url'] ?? null) ? $data['webhook_url'] : null,
                is_string($data['channel'] ?? null) ? $data['channel'] : null,
            );
        } catch (Throwable $e) {
            $this->notifySendFailed($e);

            return;
        }

        $this->notifySent($result['transport'].' '.($result['channel'] ?? '').' · '.$this->describeProviderResponse($result['response']));
    }
}
