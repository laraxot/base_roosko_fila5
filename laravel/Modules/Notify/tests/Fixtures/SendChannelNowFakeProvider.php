<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Fixtures;

use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Modules\Notify\Datas\TelegramData;
use Modules\Notify\Datas\WhatsAppData;

/**
 * Registra gli invii Telegram e WhatsApp senza contattare i provider.
 */
final class SendChannelNowFakeProvider implements TelegramProviderActionContract, WhatsAppProviderActionContract
{
    /** @var list<TelegramData|WhatsAppData> */
    public array $sent = [];

    public function execute(TelegramData|WhatsAppData $data): array
    {
        $this->sent[] = $data;

        return ['ok' => true];
    }
}
