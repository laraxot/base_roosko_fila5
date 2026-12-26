<?php

declare(strict_types=1);

use Modules\Notify\Filament\Clusters\Test\Concerns\RedirectsToCanonicalPage;
use Modules\Notify\Filament\Clusters\Test\Pages\SendAwsEmailPage;
use Modules\Notify\Filament\Clusters\Test\Pages\SendEmail;
use Modules\Notify\Filament\Clusters\Test\Pages\SendNetfunSmsPage;
use Modules\Notify\Filament\Clusters\Test\Pages\SendPushNotification;
use Modules\Notify\Filament\Clusters\Test\Pages\SendSlack;
use Modules\Notify\Filament\Clusters\Test\Pages\SendSms;
use Modules\Notify\Filament\Clusters\Test\Pages\SendSmsPage;
use Modules\Notify\Filament\Clusters\Test\Pages\SendTelegram;
use Modules\Notify\Filament\Clusters\Test\Pages\SendWhatsApp;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\class_uses;
use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\json_encode;

uses(TestCase::class);

/**
 * Regola del cluster Test (ADR 0006, #423 #424): UNA pagina per canale, `Send{Canale}`, che
 * invia in modo sincrono e mostra l'errore vero. Ogni altra pagina e' un redirect fuori menu.
 *
 * La regola esiste perche' senza un controllo le copie (`SendTelegram`/`SendTelegramPage`,
 * `SlackNotification`/`SlackNotificationPage`, `SendPushNotification`/`...Page`) sono rimaste
 * nel menu per mesi, divergendo: una vuota, una che mostrava "inviata" senza inviare.
 */

/** @return list<class-string> */
function notifyTestClusterPageClasses(): array
{
    $classes = [];
    foreach ((glob(dirname(__DIR__, 3).'/app/Filament/Clusters/Test/Pages/*.php') ?: []) as $file) {
        if (! \is_string($file)) {
            continue;
        }
        $class = 'Modules\\Notify\\Filament\\Clusters\\Test\\Pages\\'.basename($file, '.php');
        if (class_exists($class)) {
            $classes[] = $class;
        }
    }

    return $classes;
}

/** @return list<class-string> */
function notifyTestClusterCanonicalPages(): array
{
    return [SendEmail::class, SendSms::class, SendTelegram::class, SendWhatsApp::class, SendSlack::class, SendPushNotification::class];
}

test('every cluster page is either a canonical Send{Channel} page or a redirect stub', function (): void {
    $canonical = notifyTestClusterCanonicalPages();

    foreach (notifyTestClusterPageClasses() as $class) {
        $isStub = in_array(RedirectsToCanonicalPage::class, class_uses($class), true);
        Assert::assertTrue(
            $isStub || in_array($class, $canonical, true),
            class_basename($class).': nuova pagina nel cluster Test. Se e\' un canale nuovo aggiungila a '
            .'notifyTestClusterCanonicalPages() (Send{Canale}, invio sincrono); se duplica un canale rendila un redirect.',
        );
        if ($isStub) {
            Assert::assertFalse($class::shouldRegisterNavigation(), class_basename($class).' e\' uno stub ma e\' nel menu.');
            $parent = get_parent_class($class);
            Assert::assertContains($parent, $canonical, class_basename($class).' deve estendere la pagina canonica del suo canale.');
        }
    }
});

test('canonical pages are named Send{Channel} and stay in the menu', function (string $page): void {
    Assert::assertMatchesRegularExpression('/^Send[A-Z][A-Za-z]+$/', class_basename($page));
    Assert::assertStringEndsNotWith('Page', class_basename($page));
    Assert::assertNotContains(RedirectsToCanonicalPage::class, class_uses($page));
})->with(fn (): array => notifyTestClusterCanonicalPages());

test('canonical pages send synchronously and report the real error', function (string $page): void {
    Assert::assertTrue(class_exists($page));
    $file = (new ReflectionClass($page))->getFileName();
    Assert::assertIsString($file);
    $source = file_get_contents($file);

    foreach (['->notify(', 'Notification::route(', 'Notification::send(', '::dispatch('] as $queued) {
        Assert::assertStringNotContainsString($queued, $source, class_basename($page).' accoda l\'invio ('.$queued.'): l\'esito non arriva all\'utente.');
    }
    Assert::assertStringContainsString('notifySendFailed(', $source, class_basename($page).' non mostra l\'errore del provider.');
})->with(fn (): array => notifyTestClusterCanonicalPages());

test('canonical pages have a real, distinct navigation icon', function (): void {
    $icons = [];
    foreach (notifyTestClusterCanonicalPages() as $page) {
        $icon = $page::getNavigationIcon();
        Assert::assertIsString($icon);
        Assert::assertNotSame('heroicon-o-question-mark-circle', $icon, class_basename($page).': icona mancante o inesistente nella lang.');
        $icons[class_basename($page)] = $icon;
    }

    Assert::assertSame(array_unique($icons), $icons, 'Due canali con la stessa icona: '.json_encode($icons));
});

test('legacy slugs are kept so bookmarked URLs keep working', function (): void {
    Assert::assertSame('send-aws-email-page', SendAwsEmailPage::getSlug());
    Assert::assertSame('send-sms-page', SendSmsPage::getSlug());
    Assert::assertSame('send-netfun-sms-page', SendNetfunSmsPage::getSlug());
});
