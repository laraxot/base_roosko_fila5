<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Telegram;

use InvalidArgumentException;
use Modules\Notify\Datas\TelegramData;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Factories\TelegramActionFactory;
use Spatie\QueueableAction\QueueableAction;

/**
 * Invia subito (senza coda) un messaggio Telegram con il driver scelto e ritorna la risposta del provider.
 *
 * @contract docs/contracts/send-telegram-now-action.md
 */
class SendTelegramNowAction
{
    use QueueableAction;

    public function __construct(private readonly TelegramActionFactory $factory)
    {
    }

    /**
     * @return array{driver: string, chat_id: string, response: array<string, mixed>}
     *
     * @throws InvalidArgumentException chat id o testo vuoti
     */
    public function execute(
        string $chatId,
        string $text,
        ?TelegramDriverEnum $driver = null,
        ?string $parseMode = null,
        bool $disableWebPagePreview = false,
        bool $disableNotification = false,
    ): array {
        if (trim($chatId) === '') {
            throw new InvalidArgumentException('Chat ID mancante.');
        }
        if (trim($text) === '') {
            throw new InvalidArgumentException('Testo mancante.');
        }

        $driver ??= TelegramDriverEnum::getDefault();

        return [
            'driver' => $driver->value,
            'chat_id' => $chatId,
            'response' => $this->factory->create($driver)->execute(new TelegramData(
                chatId: $chatId,
                text: $text,
                parseMode: $parseMode !== '' ? $parseMode : null,
                disableWebPagePreview: $disableWebPagePreview,
                disableNotification: $disableNotification,
            )),
        ];
    }
}
