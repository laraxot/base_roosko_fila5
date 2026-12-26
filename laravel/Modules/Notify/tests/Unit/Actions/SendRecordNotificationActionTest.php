<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Modules\Notify\Actions\SendRecordNotificationAction;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Notifications\RecordNotification;
use Modules\Notify\Tests\TestCase;
use Modules\Xot\Actions\Cast\SafeEloquentCastAction;

uses(TestCase::class);
/**
 * @param  array<string, mixed>  $attributes
 */
function makeDummyRecordForNotify(array $attributes = []): Model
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

test('send record notification routes valid mail channel', function () {
    app()->instance(SafeEloquentCastAction::class, new class
    {
        public function getStringAttribute(Model $record, string $attribute, string $default = ''): string
        {
            $value = $record->getAttribute($attribute);

            return is_string($value) ? $value : $default;
        }
    });

    Notification::fake();

    $record = makeDummyRecordForNotify(['email' => 'record@example.test']);

    app(SendRecordNotificationAction::class)->execute(
        record: $record,
        mailTemplateSlug: 'template-slug',
        channels: [ChannelEnum::Mail],
    );

    Notification::assertSentOnDemand(
        RecordNotification::class,
        static function (RecordNotification $notification, array $channels, AnonymousNotifiable $notifiable): bool {
            return ($notifiable->routes['mail'] ?? null) === 'record@example.test';
        }
    );
})->group('NOTIFY-RECORD-INV-1');

test('send record notification ignores non enum channels', function () {
    Notification::fake();

    $record = makeDummyRecordForNotify();

    app(SendRecordNotificationAction::class)->execute(
        record: $record,
        mailTemplateSlug: 'template-slug',
        channels: ['mail'],
    );

    Notification::assertNothingSent();
})->group('NOTIFY-RECORD-INV-3');

test('la notifica in coda porta il locale attivo al momento dell invio', function () {
    // module_quaeris_fila5#40: RecordNotification e' ShouldQueue; senza locale il worker la
    // rendeva nella lingua di default e gli inviti de/en uscivano in italiano.
    app()->instance(SafeEloquentCastAction::class, new class
    {
        public function getStringAttribute(Model $record, string $attribute, string $default = ''): string
        {
            $value = $record->getAttribute($attribute);

            return is_string($value) ? $value : $default;
        }
    });

    Notification::fake();
    $previous = app()->getLocale();
    app()->setLocale('de');

    try {
        app(SendRecordNotificationAction::class)->execute(
            record: makeDummyRecordForNotify(['email' => 'kontakt@example.test']),
            mailTemplateSlug: 'template-slug',
            channels: [ChannelEnum::Mail],
        );
    } finally {
        app()->setLocale($previous);
    }

    Notification::assertSentOnDemand(
        RecordNotification::class,
        static fn (RecordNotification $notification): bool => $notification->locale === 'de',
    );
});

test('gli header mail X-... arrivano sulla notifica in coda, quelli non ammessi no', function () {
    // quaeris-tv/base_quaeris_fila5#607: X-MJ-CustomID collega gli eventi Mailjet al lotto di inviti.
    app()->instance(SafeEloquentCastAction::class, new class
    {
        public function getStringAttribute(Model $record, string $attribute, string $default = ''): string
        {
            $value = $record->getAttribute($attribute);

            return is_string($value) ? $value : $default;
        }
    });

    Notification::fake();

    app(SendRecordNotificationAction::class)->execute(
        makeDummyRecordForNotify(['email' => 'lotto@example.test']),
        'template-slug',
        [ChannelEnum::Mail],
        [],
        [
            'X-MJ-CustomID' => 'quaeris-invite-sp-7',
            'Subject' => 'header standard: scartato',
            'X-Iniettato' => "valore\r\nBcc: altro@example.test",
            'X-Vuoto' => '   ',
        ],
    );

    Notification::assertSentOnDemand(
        RecordNotification::class,
        static fn (RecordNotification $notification): bool => $notification->getMailHeaders() === ['X-MJ-CustomID' => 'quaeris-invite-sp-7'],
    );
});

test('il filtro degli header e puro e scarta nomi e valori non ammessi', function () {
    expect(RecordNotification::sanitizeMailHeaders([
        'X-MJ-CustomID' => ' lotto-1 ',
        'X-MJ-EventPayload' => str_repeat('a', 256),
        'x-minuscolo' => 'no',
        'X-' => 'nome vuoto',
        0 => 'chiave numerica',
        'X-Numero' => 5,
    ]))->toBe(['X-MJ-CustomID' => 'lotto-1']);

    expect((new RecordNotification(makeDummyRecordForNotify(), 'slug'))->getMailHeaders())->toBe([]);
});
