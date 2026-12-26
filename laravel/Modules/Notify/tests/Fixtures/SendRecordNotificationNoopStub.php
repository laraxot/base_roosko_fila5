<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Enums\ChannelEnum;

final class SendRecordNotificationNoopStub
{
    /**
     * Mette in coda tutti i canali ricevuti, come un record che ha ogni destinatario.
     *
     * @param  array<int, ChannelEnum>  $channels
     * @return list<ChannelEnum>
     */
    public function execute(Model $record, string $templateSlug, array $channels): array
    {
        return array_values($channels);
    }
}
