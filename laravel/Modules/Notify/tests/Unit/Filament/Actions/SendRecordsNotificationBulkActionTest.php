<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Filament\Actions;

use Closure;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Actions\SendRecordsNotificationAction;
use Modules\Notify\Datas\SendNotificationBulkResultData;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Filament\Actions\SendRecordsNotificationBulkAction;
use Modules\Notify\Filament\Forms\Components\ChannelCheckboxList;
use Modules\Notify\Filament\Forms\Components\MailTemplateSelect;
use Modules\Notify\Tests\Fixtures\SendRecordsNotificationBulkActionSpy;
use Modules\Notify\Tests\TestCase;
use Modules\Xot\Tests\XotBasePest;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
/**
 * @param  array<string, mixed>  $attributes
 */
function makeDummyNotifyBulkModel(array $attributes = []): Model
{
    return new class($attributes) extends Model
    {
        protected $guarded = [];

        /**
         * @param  array<string, mixed>  $attributes
         */
        public function __construct(array $attributes = [])
        {
            parent::__construct($attributes);
        }
    };
}

test('send records notification bulk action exposes expected schema components', function (): void {
    $action = SendRecordsNotificationBulkAction::make();
    $reflection = new \ReflectionClass(SendRecordsNotificationBulkAction::class);
    $prop = $reflection->getProperty('schema');
    $prop->setAccessible(true);
    $schemaResolver = $prop->getValue($action);

    if ($schemaResolver instanceof Closure) {
        $schema = $schemaResolver();
    } elseif (is_array($schemaResolver)) {
        $schema = $schemaResolver;
    } else {
        $schema = [];
    }

    $schema = XotBasePest::assertArray($schema);
    Assert::assertArrayHasKey('mail_template_slug', $schema);
    Assert::assertArrayHasKey('channels', $schema);
    Assert::assertInstanceOf(MailTemplateSelect::class, $schema['mail_template_slug']);
    Assert::assertInstanceOf(ChannelCheckboxList::class, $schema['channels']);
    Assert::assertSame('mail_template_slug', $schema['mail_template_slug']->getName());
    Assert::assertSame('channels', $schema['channels']->getName());
});

test('send records notification bulk action delegates to send records action', function (): void {
    $spy = new SendRecordsNotificationBulkActionSpy;
    app()->instance(SendRecordsNotificationAction::class, $spy);

    $action = SendRecordsNotificationBulkAction::make();
    $reflection = new \ReflectionClass(SendRecordsNotificationBulkAction::class);
    $prop = $reflection->getProperty('action');
    $prop->setAccessible(true);
    $callback = $prop->getValue($action);
    Assert::assertInstanceOf(Closure::class, $callback);

    $records = new EloquentCollection([
        makeDummyNotifyBulkModel(['id' => 1]),
        makeDummyNotifyBulkModel(['id' => 2])]);

    $callback($records, [
        'mail_template_slug' => 'template-a',
        'channels' => ['mail', 'sms']]);

    Assert::assertNotNull($spy->received);
    Assert::assertSame(2, $spy->received['count']);
    Assert::assertSame('template-a', $spy->received['slug']);
    Assert::assertSame(['mail', 'sms'], $spy->received['channels']);
});

/* Dopo «Invia notifiche» l'utente vede quante notifiche sono partite e chi e' stato saltato (story Notify 0058). */
test('the result notification says how many were queued and who was skipped per channel', function (): void {
    $result = new SendNotificationBulkResultData(
        successCount: 30,
        errorCount: 0,
        errors: collect(),
        totalProcessed: 74,
        skippedByChannel: ['mail' => 7, 'sms' => 37],
        recordsReached: 30,
    );

    $notification = SendRecordsNotificationBulkAction::resultNotification($result, 37);

    Assert::assertSame('30 notifiche messe in coda per l\'invio', $notification->getTitle());
    Assert::assertSame('warning', $notification->getStatus());
    Assert::assertStringContainsString('Destinatari raggiunti: 30 su 37 selezionati.', (string) $notification->getBody());
    Assert::assertStringContainsString(ChannelEnum::Mail->getLabel().': 7 saltati perché senza recapito.', (string) $notification->getBody());
    Assert::assertStringContainsString(ChannelEnum::Sms->getLabel().': 37 saltati perché senza recapito.', (string) $notification->getBody());
});

test('the result notification is green when everything left and red when nothing did', function (): void {
    $all = new SendNotificationBulkResultData(successCount: 2, errorCount: 0, errors: collect(), totalProcessed: 2, recordsReached: 2);
    $none = new SendNotificationBulkResultData(
        successCount: 0,
        errorCount: 1,
        errors: collect([['record' => 'Rossi', 'channel' => 'mail', 'error' => 'boom']]),
        totalProcessed: 1,
    );

    Assert::assertSame('success', SendRecordsNotificationBulkAction::resultNotification($all, 2)->getStatus());
    $red = SendRecordsNotificationBulkAction::resultNotification($none, 1);
    Assert::assertSame('danger', $red->getStatus());
    Assert::assertSame('Nessuna notifica messa in coda', $red->getTitle());
    Assert::assertStringContainsString('Rossi (mail): boom', (string) $red->getBody());
});
