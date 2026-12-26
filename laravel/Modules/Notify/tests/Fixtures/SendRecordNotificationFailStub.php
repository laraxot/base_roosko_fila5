<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Enums\ChannelEnum;

final class SendRecordNotificationFailStub
{
    /**
     * @param  array<int, ChannelEnum>  $channels
     * @return list<ChannelEnum>
     */
    public function execute(Model $record, string $templateSlug, array $channels): array
    {
        if ((bool) $record->getAttribute('should_fail')) {
            throw new \Exception('bulk failure');
        }

        return array_values($channels);
    }
}
