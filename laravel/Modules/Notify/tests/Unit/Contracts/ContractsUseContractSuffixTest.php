<?php

declare(strict_types=1);

use Modules\Notify\Contracts\TelegramProviderActionContract;
use Modules\Notify\Contracts\WhatsAppProviderActionContract;
use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Un patto tra parti del modulo si chiama `<Nome>Contract` e vive in `app/Contracts/`: mai `<Nome>Interface`.
 * Due interfacce con la stessa firma e nomi diversi non sono intercambiabili (un type-hint sull'una rifiuta
 * l'implementazione dell'altra): e' quello che il merge del 2026-11-25 aveva reintrodotto.
 *
 * @see Modules/Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
 * @see Modules/Notify/docs/wiki/reference/raccolta-storie-e-requisiti.md#0019-merge-laraxot-dev-contract-not-interface-story-e117e59dc7
 */

/**
 * Interfacce ancora senza suffisso `Contract` in app/Contracts/, da rinominare nella #987.
 *
 * Non sono una deroga alla regola: sono l'elenco chiuso di cio' che esisteva quando il controllo
 * e' stato allargato. Il rename e' un passo a parte perche' tocca gli implementatori e i
 * type-hint (app/Datas/PushNotificationDebugData.php le usa entrambe). Ogni interfaccia nuova
 * senza suffisso fa fallire il test.
 *
 * @var list<string>
 */
const NOTIFY_CONTRACTS_RENAME_PENDING = [
    'CanReceivePushNotifications.php',
    'MobilePushNotification.php',
];

/**
 * @return list<string> file che dichiarano un'interfaccia con suffisso Interface
 */
function notifyInterfaceSuffixedDeclarations(): array
{
    $offenders = [];
    $finder = Finder::create()->files()->name('*.php')->in(dirname(__DIR__, 3).'/app');

    foreach ($finder as $file) {
        if (preg_match('/^\s*interface\s+\w+Interface\b/m', file_get_contents($file->getPathname())) === 1) {
            $offenders[] = $file->getRelativePathname();
        }
    }

    sort($offenders);

    return $offenders;
}

/**
 * La regola vera non e' «niente suffisso Interface», e' «ogni patto si chiama <Nome>Contract»:
 * la vecchia regex cercava solo `interface \w+Interface` e lasciava passare le interfacce senza
 * nessun suffisso, come le due di NOTIFY_CONTRACTS_RENAME_PENDING.
 *
 * @return list<string> file di app/Contracts/ che dichiarano un'interfaccia non `*Contract`
 */
function notifyContractsWithoutContractSuffix(): array
{
    $offenders = [];
    $finder = Finder::create()->files()->name('*.php')->in(dirname(__DIR__, 3).'/app/Contracts');

    foreach ($finder as $file) {
        if (\in_array($file->getRelativePathname(), NOTIFY_CONTRACTS_RENAME_PENDING, true)) {
            continue;
        }

        if (preg_match('/^\s*interface\s+(?!\w+Contract\b)\w+/m', file_get_contents($file->getPathname())) === 1) {
            $offenders[] = $file->getRelativePathname();
        }
    }

    sort($offenders);

    return $offenders;
}
test('Notify contracts use the Contract suffix, never Interface', function (): void {
    expect(notifyInterfaceSuffixedDeclarations())->toBe([]);
})->group('NOTIFY-CONTRACT-NAMING-INV-1');

test('every interface in app/Contracts ends with Contract', function (): void {
    expect(notifyContractsWithoutContractSuffix())->toBe([]);
})->group('NOTIFY-CONTRACT-NAMING-INV-1');

test('the pending-rename allowlist stays an exact list of real offenders', function (): void {
    $contracts = dirname(__DIR__, 3).'/app/Contracts/';

    foreach (NOTIFY_CONTRACTS_RENAME_PENDING as $pending) {
        // Se il rename della #987 e' stato fatto, la voce va tolta da qui, non lasciata a marcire.
        expect(is_file($contracts.$pending))->toBeTrue();
        expect(preg_match('/^\s*interface\s+(?!\w+Contract\b)\w+/m', file_get_contents($contracts.$pending)))->toBe(1);
    }
})->group('NOTIFY-CONTRACT-NAMING-INV-1');
test('provider contracts exist only with the Contract suffix', function (): void {
    $contracts = dirname(__DIR__, 3).'/app/Contracts/';

    expect(interface_exists(TelegramProviderActionContract::class))->toBeTrue()
        ->and(interface_exists(WhatsAppProviderActionContract::class))->toBeTrue()
        ->and(is_file($contracts.'TelegramProviderActionInterface.php'))->toBeFalse()
        ->and(is_file($contracts.'WhatsAppProviderActionInterface.php'))->toBeFalse()
        ->and(is_file($contracts.'NotificationDispatcherInterface.php'))->toBeFalse();
})->group('NOTIFY-CONTRACT-NAMING-INV-1');
