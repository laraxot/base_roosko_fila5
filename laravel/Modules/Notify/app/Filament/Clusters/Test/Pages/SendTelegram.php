<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Modules\Notify\Actions\Telegram\SendTelegramNowAction;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Throwable;
use Webmozart\Assert\Assert;

/**
 * Pagina unica di prova Telegram: driver da TelegramDriverEnum, invio sincrono, risposta del
 * provider o errore mostrati. SendTelegramPage reindirizza qui.
 *
 * @property Schema $telegramForm
 *
 * @see ../../../../../docs/adr/0006-test-cluster-sends-synchronously-from-enums.md
 */
class SendTelegram extends XotBasePage
{
    use ReportsSendOutcome;
    use SuperAdminOnlyTrait;

    /** @var array<string, mixed>|null */
    public ?array $telegramData = [];

    protected static ?string $cluster = Test::class;

    public function mount(): void
    {
        $requested = request()->query('driver');
        $driver = (is_string($requested) ? TelegramDriverEnum::tryFrom($requested) : null) ?? TelegramDriverEnum::getDefault();

        $this->telegramForm->fill(['driver' => $driver->value]);
    }

    /** @return array<int|string, string|Schema> */
    protected function getForms(): array
    {
        return ['telegramForm'];
    }

    public function telegramForm(Schema $schema): Schema
    {
        return $schema->components($this->getTelegramFormSchema())->statePath('telegramData');
    }

    /**
     * @return array<string, TextInput|Textarea|Select|Toggle>
     */
    public function getTelegramFormSchema(): array
    {
        return [
            'chat_id' => TextInput::make('chat_id')->required(),
            'driver' => Select::make('driver')->options(TelegramDriverEnum::class)->required(),
            'text' => Textarea::make('text')->required()->rows(4)->maxLength(4096),
            'parse_mode' => Select::make('parse_mode')->options(['HTML' => 'HTML', 'Markdown' => 'Markdown', 'MarkdownV2' => 'MarkdownV2']),
            'disable_web_page_preview' => Toggle::make('disable_web_page_preview'),
            'disable_notification' => Toggle::make('disable_notification'),
        ];
    }

    public function sendTelegram(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->telegramForm->getState();
        Assert::string($chatId = $data['chat_id'] ?? null);
        Assert::string($text = $data['text'] ?? null);
        // `options(Enum::class)` fa restituire a getState() l'istanza dell'enum, non la stringa.
        $driver = $data['driver'] ?? null;
        $driver = $driver instanceof TelegramDriverEnum ? $driver : (is_string($driver) ? TelegramDriverEnum::tryFrom($driver) : null);

        try {
            $result = app(SendTelegramNowAction::class)->execute(
                $chatId,
                $text,
                $driver,
                is_string($data['parse_mode'] ?? null) ? $data['parse_mode'] : null,
                (bool) ($data['disable_web_page_preview'] ?? false),
                (bool) ($data['disable_notification'] ?? false),
            );
        } catch (Throwable $e) {
            $this->notifySendFailed($e);

            return;
        }

        $this->notifySent($result['driver'].' → '.$result['chat_id'].' · '.$this->describeProviderResponse($result['response']));
    }
}
