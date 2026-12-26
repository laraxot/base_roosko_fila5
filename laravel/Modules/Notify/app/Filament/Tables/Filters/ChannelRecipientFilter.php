<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Tables\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Xot\Filament\Tables\Filters\XotBaseTernaryFilter;

/**
 * «Raggiungibile via <canale>»: Sì = i record a cui l'invio arriva davvero, No = quelli che salterebbe.
 *
 * Usa la stessa regola dell'invio (ChannelEnum::getRecipient), non «campo non vuoto»: un'email scritta male o due
 * indirizzi nel campo contano per ciò che l'invio fa. La regola è in PHP, quindi le chiavi si calcolano sulla tabella.
 */
class ChannelRecipientFilter extends XotBaseTernaryFilter
{
    protected ChannelEnum $channel = ChannelEnum::Mail;

    public static function forChannel(string $name, ChannelEnum $channel): static
    {
        return static::make($name)->channel($channel);
    }

    public function channel(ChannelEnum $channel): static
    {
        $this->channel = $channel;
        $this->label(__('notify::channel_recipient_filter.'.$channel->value.'.label'));
        $this->trueLabel(__('notify::channel_recipient_filter.true_label'));
        $this->falseLabel(__('notify::channel_recipient_filter.false_label'));

        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->queries(
            fn (Builder $query): Builder => $query->whereKey($this->reachableKeys($query)),
            fn (Builder $query): Builder => $query->whereKeyNot($this->reachableKeys($query)),
        );
    }

    /**
     * @param  Builder<Model>  $query
     * @return array<int, mixed>
     */
    private function reachableKeys(Builder $query): array
    {
        return $query->getModel()->newQuery()->get()
            ->filter(fn (Model $record): bool => $this->channel->getRecipient($record) !== null)
            ->modelKeys();
    }
}
