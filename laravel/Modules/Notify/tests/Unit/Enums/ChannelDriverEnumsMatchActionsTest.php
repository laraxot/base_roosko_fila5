<?php

declare(strict_types=1);

use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Modules\Notify\Enums\SmsDriverEnum;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Factories\TelegramActionFactory;
use Modules\Notify\Factories\WhatsAppActionFactory;
use Modules\Notify\Models\Contracts\SmsActionContract;
use Modules\Notify\Providers\NotifyServiceProvider;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\glob;

uses(TestCase::class);

/**
 * Enum dei driver = Action esistenti, in entrambe le direzioni (#424). Prima WhatsAppDriverEnum
 * offriva messagebird/infobip senza Action e TelegramDriverEnum nessun driver risolvibile; il
 * vecchio WhatsAppDriverEnumTest non girava (metodi senza prefisso `test`).
 */
/**
 * @return list<SmsDriverEnum|TelegramDriverEnum|WhatsAppDriverEnum>
 */
function notifyChannelDriverCases(string $enum): array
{
    return match ($enum) {
        SmsDriverEnum::class => SmsDriverEnum::cases(),
        TelegramDriverEnum::class => TelegramDriverEnum::cases(),
        WhatsAppDriverEnum::class => WhatsAppDriverEnum::cases(),
        default => throw new InvalidArgumentException($enum),
    };
}

dataset('channel driver enums', [
    'sms' => [SmsDriverEnum::class, SmsActionContract::class, 'SMS/Send*SMSAction.php', ['SendSmsAction', 'SendAgiletelecomSMSv1Action', 'SendAgiletelecomSMSv2Action']],
    'telegram' => [TelegramDriverEnum::class, TelegramProviderActionContract::class, 'Telegram/Send*TelegramAction.php', ['SendTelegramNowAction']],
    'whatsapp' => [WhatsAppDriverEnum::class, WhatsAppProviderActionContract::class, 'WhatsApp/Send*WhatsAppAction.php', ['SendWhatsAppNowAction']],
]);

test('every enum case maps to a provider action of the channel contract', function (string $enum, string $contract): void {
    foreach (notifyChannelDriverCases($enum) as $case) {
        Assert::assertTrue(is_subclass_of($case->actionClass(), $contract), $enum.'::'.$case->name);
    }
})->with('channel driver enums');

test('every provider action is reachable from the enum', function (string $enum, string $contract, string $glob, array $notProviders): void {
    $mapped = array_map(static fn ($case): string => class_basename($case->actionClass()), notifyChannelDriverCases($enum));

    foreach ((glob(dirname(__DIR__, 3).'/app/Actions/'.$glob) ?: []) as $file) {
        if (! \is_string($file)) {
            continue;
        }
        $name = basename($file, '.php');
        if (in_array($name, $notProviders, true)) {
            continue;
        }
        Assert::assertContains($name, $mapped, $name.' esiste ma non e\' selezionabile da '.class_basename($enum));
    }
})->with('channel driver enums');

test('telegram and whatsapp factories resolve enum drivers and reject the rest', function (): void {
    foreach ([[TelegramDriverEnum::class, new TelegramActionFactory], [WhatsAppDriverEnum::class, new WhatsAppActionFactory]] as [$enum, $factory]) {
        foreach ($enum::cases() as $case) {
            app()->instance($case->actionClass(), (new ReflectionClass($case->actionClass()))->newInstanceWithoutConstructor());
            Assert::assertInstanceOf($case->actionClass(), $factory->create($case->value));
        }
        expect(fn () => $factory->create('messagebird'))->toThrow(Exception::class, 'Unsupported');
    }
});

test('sms and whatsapp module config is readable at the root keys the actions use', function (): void {
    config(['notify.sms.from' => 'STUDIO', 'sms' => null]);
    $provider = new NotifyServiceProvider(app());
    (new ReflectionMethod($provider, 'mergeNotifyModuleConfigFromEnv'))->invoke($provider);

    Assert::assertSame('STUDIO', config('sms.from'));
    Assert::assertSame(config('notify.whatsapp.default'), config('whatsapp.default'));
});
