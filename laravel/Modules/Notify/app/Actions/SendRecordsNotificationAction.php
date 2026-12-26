<?php

declare(strict_types=1);

namespace Modules\Notify\Actions;

use Exception;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\Notify\Datas\SendNotificationBulkResultData;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Xot\Actions\Cast\SafeEloquentCastAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Action per inviare notifiche in bulk a più record utilizzando SendRecordNotificationAction.
 *
 * Questa action compone SendRecordNotificationAction per ogni record, seguendo il pattern DRY:
 * - Un'Action per un singolo record: SendRecordNotificationAction
 * - Un'Action per più record: SendRecordsNotificationBulkAction (questa)
 *
 * Pattern simile a SendMailByRecordsAction che compone SendMailByRecordAction.
 *
 * @example
 * ```php
 * // Utilizzo sincrono
 * $action = app(SendRecordsNotificationBulkAction::class);
 * $action->execute($records, 'template-slug', ['mail', 'sms', 'whatsapp']);
 *
 * // Utilizzo asincrono
 * $action->onQueue('notifications')->execute($records, 'template-slug', ['mail']);
 * ```
 *
 * @see docs/contracts/send-records-notification-action.md
 *
 * @contract docs/contracts/send-records-notification-action.md
 */
class SendRecordsNotificationAction
{
    use QueueableAction;

    /**
     * Process notifications for selected records.
     *
     * @param  EloquentCollection<int, Model>  $records  Selected records (e.g., Clients).
     * @param  array<int, ChannelEnum|string>  $channels  I canali selezionati (enum dal form Filament, o 'mail', 'sms', 'whatsapp')
     * @return SendNotificationBulkResultData messi in coda, saltati per canale (senza destinatario), errori
     */
    public function execute(
        EloquentCollection $records,
        string $templateSlug,
        array $channels,
    ): SendNotificationBulkResultData {
        $channels = array_values(array_filter(array_map(
            static fn (ChannelEnum|string $channel): ?ChannelEnum => $channel instanceof ChannelEnum ? $channel : ChannelEnum::tryFrom($channel),
            $channels,
        )));
        $successCount = 0;
        $errorCount = 0;
        $recordsReached = 0;
        /** @var array<string, int> $skippedByChannel */
        $skippedByChannel = [];
        /** @var Collection<int, array{record: string, channel: string, error: string}> $errors */
        $errors = collect();
        /** @var SendRecordNotificationAction $singleRecordAction */
        $singleRecordAction = app(SendRecordNotificationAction::class);

        foreach ($records as $record) {
            try {
                // Ritorna i canali messi in coda: gli altri canali scelti erano senza destinatario per questo record
                $queued = $singleRecordAction->execute($record, $templateSlug, $channels);
                $queuedValues = array_map(static fn (ChannelEnum $channel): string => $channel->value, $queued);
                $successCount += \count($queued);
                if ($queued !== []) {
                    $recordsReached++;
                }
                foreach ($channels as $channel) {
                    if (! \in_array($channel->value, $queuedValues, true)) {
                        $skippedByChannel[$channel->value] = ($skippedByChannel[$channel->value] ?? 0) + 1;
                    }
                }
            } catch (Exception $e) {
                // If exception is thrown, count all channels as failed for this record
                $errorCount += \count($channels);
                $recordName = $this->getRecordName($record);
                foreach ($channels as $channelItem) {
                    $errors->push([
                        'record' => $recordName,
                        'channel' => $channelItem->value,
                        'error' => $e->getMessage()]);
                }
                /*
                logger()->error('Errore invio notifica bulk', [
                    'record' => $record::class,
                    'record_id' => $record->getKey(),
                    'channels' => array_map(fn (ChannelEnum $ce) => $ce->value, $channels),
                    'template_slug' => $templateSlug,
                    'error' => $e->getMessage()]);
                */
            }
        }

        return new SendNotificationBulkResultData(
            successCount: $successCount,
            errorCount: $errorCount,
            errors: $errors,
            totalProcessed: $records->count() * \count($channels),
            skippedByChannel: $skippedByChannel,
            recordsReached: $recordsReached,
        );
    }

    /**
     * Ottiene il nome identificativo del record per i messaggi di errore.
     */
    private function getRecordName(Model $record): string
    {
        $safeCast = app(SafeEloquentCastAction::class);
        $attributes = ['name', 'company_name', 'title'];

        foreach ($attributes as $attribute) {
            $value = $safeCast->getStringAttribute($record, $attribute, '');
            if ($value !== '') {
                return $value;
            }
        }

        $key = $record->getKey();

        return is_scalar($key) ? (string) $key : '';
    }
}
