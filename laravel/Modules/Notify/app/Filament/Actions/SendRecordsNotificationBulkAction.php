<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Actions;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Actions\SendRecordsNotificationAction;
use Modules\Notify\Datas\SendNotificationBulkResultData;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Filament\Forms\Components\ChannelCheckboxList;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Xot\Filament\Tables\Actions\XotBaseBulkAction;

/**
 * Invia un template ai record selezionati sui canali scelti; alla fine mostra quante notifiche sono partite
 * e quanti record sono stati saltati per canale perche' senza recapito.
 */
class SendRecordsNotificationBulkAction extends XotBaseBulkAction
{
    /**
     * Set up the bulk action.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('notify::actions.send_notification_bulk.label'))
            ->icon('heroicon-o-envelope')
            ->color('primary')
            ->action(function (EloquentCollection $records, array $data): void {
                /** @var EloquentCollection<int, Model> $records */
                /** @var array<string, mixed> $data */
                $mailTemplateSlugRaw = $data['mail_template_slug'] ?? '';
                $mailTemplateSlug = is_scalar($mailTemplateSlugRaw) ? (string) $mailTemplateSlugRaw : '';
                /** @var array<int, string> $channels */
                $channels = (array) $data['channels'];
                $result = app(SendRecordsNotificationAction::class)->execute($records, $mailTemplateSlug, $channels);
                static::resultNotification($result, $records->count())->send();
            })
            ->schema([
                'mail_template_slug' => MailTemplateSelect::make('mail_template_slug'),
                'channels' => ChannelCheckboxList::make('channels')])
            ->deselectRecordsAfterCompletion();
    }

    /**
     * Cosa e' successo, in numeri: messe in coda, destinatari raggiunti, saltati per canale perche' senza recapito,
     * errori. Verde se tutto e' partito, giallo se qualcuno e' stato saltato o e' fallito, rosso se non e' partito nulla.
     */
    public static function resultNotification(SendNotificationBulkResultData $result, int $selected): Notification
    {
        $prefix = 'notify::actions.send_notification_bulk.notifications.';
        $lines = [__($prefix.'result.reached', ['reached' => $result->recordsReached, 'selected' => $selected])];
        foreach ($result->skippedByChannel as $channel => $count) {
            $lines[] = trans_choice($prefix.'result.skipped', $count, [
                'count' => $count,
                'channel' => ChannelEnum::tryFrom($channel)?->getLabel() ?? $channel,
            ]);
        }
        if ($result->errorCount > 0) {
            $first = $result->errors->first();
            $lines[] = __($prefix.'result.errors', ['count' => $result->errorCount]);
            if ($first !== null) {
                $lines[] = __($prefix.'error.item', $first);
            }
        }
        if ($result->successCount > 0) {
            $lines[] = __($prefix.'result.queue');
        }

        $notification = Notification::make()
            ->title(trans_choice($prefix.'result.title', $result->successCount, ['count' => $result->successCount]))
            ->body(implode('<br>', array_map(static fn (string $line): string => e($line), $lines)))
            ->persistent();

        return match (true) {
            $result->successCount === 0 => $notification->danger(),
            $result->errorCount > 0 || $result->skippedByChannel !== [] => $notification->warning(),
            default => $notification->success(),
        };
    }
}
