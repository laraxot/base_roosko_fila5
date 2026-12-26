<?php

declare(strict_types=1);

use Modules\Notify\Actions\Telegram\SendTelegramNowAction;
use Modules\Notify\Actions\WhatsApp\SendWhatsAppNowAction;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Filament\Clusters\Test\Pages\SendTelegram;
use Modules\Notify\Filament\Clusters\Test\Pages\SendWhatsApp;
use Modules\Notify\Tests\TestCase;

uses(TestCase::class);

/*
 * Con `->options(XxxEnum::class)` lo stato del campo e' l'istanza dell'enum, non la stringa. Letto solo come stringa,
 * il driver scelto andava perso e partiva quello predefinito, senza alcun errore.
 */

it('invia con il driver WhatsApp scelto nella select', function (): void {
    $used = null;
    $action = Mockery::mock(SendWhatsAppNowAction::class);
    $action->shouldReceive('execute')->once()->andReturnUsing(function (string $to, string $body, ?WhatsAppDriverEnum $driver) use (&$used): never {
        $used = $driver;
        throw new RuntimeException('nessun invio reale nel test');
    });
    app()->instance(SendWhatsAppNowAction::class, $action);

    $page = new class extends SendWhatsApp
    {
        public static function canAccess(): bool
        {
            return true;
        }
    };
    $page->whatsappData = [
        'recipient' => '+393331234567',
        'body' => 'prova',
        'driver' => 'ycloud',
    ];
    $page->sendWhatsApp();

    expect($used)->toBe(WhatsAppDriverEnum::YCLOUD);
});

it('invia con il driver Telegram scelto nella select', function (): void {
    $used = null;
    $action = Mockery::mock(SendTelegramNowAction::class);
    $action->shouldReceive('execute')->once()->andReturnUsing(function (string $chatId, string $text, ?TelegramDriverEnum $driver) use (&$used): never {
        $used = $driver;
        throw new RuntimeException('nessun invio reale nel test');
    });
    app()->instance(SendTelegramNowAction::class, $action);

    $page = new class extends SendTelegram
    {
        public static function canAccess(): bool
        {
            return true;
        }
    };
    $page->telegramData = [
        'chat_id' => '1',
        'text' => 'prova',
        'driver' => 'botman',
    ];
    $page->sendTelegram();

    expect($used)->toBe(TelegramDriverEnum::BOTMAN);
});
