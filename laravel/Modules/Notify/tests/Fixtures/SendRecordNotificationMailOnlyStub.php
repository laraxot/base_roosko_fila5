<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Enums\ChannelEnum;

/**
 * Un record con email ma senza cellulare: mette in coda solo la posta (se il record ha `email`).
 */
final class SendRecordNotificationMailOnlyStub
{
    /**
     * @param  array<int, ChannelEnum>  $channels
     * @return list<ChannelEnum>
     */
    public function execute(Model $record, string $templateSlug, array $channels): array
    {
        if (! is_string($record->getAttribute('email')) || $record->getAttribute('email') === '') {
            return [];
        }

        return array_values(array_filter($channels, static fn (ChannelEnum $channel): bool => $channel === ChannelEnum::Mail));
    }
}
