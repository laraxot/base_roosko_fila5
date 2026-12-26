<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Modules\Notify\Actions\WhatsApp\SendWhatsAppNowAction;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova WhatsApp: driver da WhatsAppDriverEnum, invio sincrono, risposta del
 * provider o errore mostrati. SendWhatsAppPage reindirizza qui.
 *
 * @property Schema $whatsappForm
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendWhatsApp extends XotBasePage
{
    use ReportsSendOutcome;
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $whatsappData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $requested = request()->query('driver');
        $driver = (is_string($requested) ? WhatsAppDriverEnum::tryFrom($requested) : null) ?? WhatsAppDriverEnum::getDefault();

        $this->whatsappForm->fill(['driver' => $driver->value]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['whatsappForm'];
    }

    public function whatsappForm(Schema $schema): Schema
    {
        return $schema->components($this->getWhatsAppFormSchema())->statePath('whatsappData');
    }

    /**
     * @return array<string, TextInput|Textarea|Select>
     */
    public function getWhatsAppFormSchema(): array
    {
        return [
            'recipient' => TextInput::make('recipient')->tel()->required()->placeholder('+393401234567'),
            'driver' => Select::make('driver')->options(WhatsAppDriverEnum::class)->required(),
            'from' => TextInput::make('from'),
            'body' => Textarea::make('body')->required()->rows(4)->maxLength(4096),
        ];
    }

    public function sendWhatsApp(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->whatsappForm->getState();
        Assert::string($recipient = $data['recipient'] ?? null);
        Assert::string($body = $data['body'] ?? null);
        // `options(Enum::class)` fa restituire a getState() l'istanza dell'enum, non la stringa.
        $driver = $data['driver'] ?? null;
        $driver = $driver instanceof WhatsAppDriverEnum ? $driver : (is_string($driver) ? WhatsAppDriverEnum::tryFrom($driver) : null);

        try {
            $result = app(SendWhatsAppNowAction::class)->execute(
                $recipient,
                $body,
                $driver,
                is_string($data['from'] ?? null) ? $data['from'] : null,
            );
        } catch (Throwable $e) {
            $this->notifySendFailed($e);

            return;
        }

        $this->notifySent($result['driver'].' → '.$result['recipient'].' · '.$this->describeProviderResponse($result['response']));
    }
}
