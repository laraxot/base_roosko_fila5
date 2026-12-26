<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Actions;

use Illuminate\Notifications\Messages\MailMessage;
use Modules\Notify\Actions\BuildMailMessageAction;
use Modules\Notify\Actions\NotifyTheme\Get;
use Modules\Notify\Datas\NotifyThemeData;
use Modules\Notify\Models\NotifyTheme;
use Modules\Notify\Tests\TestCase;
use Modules\Xot\Tests\XotBasePest;
use PHPUnit\Framework\Assert;
use Spatie\QueueableAction\QueueableAction;

use function Safe\class_uses;

uses(TestCase::class);

/**
 * Sostituisce il lookup del tema con un NotifyThemeData privo di from_email e di from, cosi' il
 * test non dipende dal DB e isola il solo ramo del mittente mancante (#728).
 */
function bindNotifyThemeWithoutSender(): void
{
    app()->instance(Get::class, new class extends Get
    {
        /**
         * @param  array<string, mixed>  $view_params
         */
        public function execute(string $name, string $type, array $view_params): NotifyThemeData
        {
            return NotifyThemeData::from([
                'from_email' => null,
                'from' => null,
                'subject' => 'Oggetto',
                'body_html' => '<p>Corpo</p>',
                'view_params' => [],
            ]);
        }
    });
}
describe('BuildMailMessageAction', function () {
    // Test strutturali - non richiede container per la classe
    it('has correct class definition', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);

        Assert::assertTrue($reflection->isInstantiable());
    });

    it('uses QueueableAction trait', function () {
        $traits = class_uses(BuildMailMessageAction::class);
        Assert::assertArrayHasKey(QueueableAction::class, $traits);
    });

    it('has execute method with correct signature', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);
        $method = $reflection->getMethod('execute');

        Assert::assertTrue($method->isPublic());
        Assert::assertSame(4, $method->getNumberOfParameters());
    });

    it('has correct return type', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);
        $method = $reflection->getMethod('execute');
        $returnType = $method->getReturnType();

        XotBasePest::assertReflectionTypeName($returnType, MailMessage::class);
    });

    it('has private decodeRichText method', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);
        $method = $reflection->getMethod('decodeRichText');

        Assert::assertTrue($method->isPrivate());
    });

    it('uses strict types', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);
        $content = TestCase::notifyReflectionSource($reflection);
        Assert::assertStringContainsString('declare(strict_types=1)', $content);
    });

    it('has correct namespace', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);

        Assert::assertSame('Modules\Notify\Actions', $reflection->getNamespaceName());
    });

    it('has required imports', function () {
        $reflection = new \ReflectionClass(BuildMailMessageAction::class);
        $content = TestCase::notifyReflectionSource($reflection);

        Assert::assertStringContainsString('use Modules\Notify\Actions\NotifyTheme\Get;', $content);
        Assert::assertStringContainsString('use Modules\Notify\Datas\AttachmentData;', $content);
        Assert::assertStringContainsString('use Modules\Notify\Datas\NotifyThemeData;', $content);
    });

    it('has QueueableAction trait applied correctly', function () {
        // The trait is applied, checking trait methods presence
        $traits = class_uses(BuildMailMessageAction::class);
        Assert::assertArrayHasKey(QueueableAction::class, $traits);
    });

    // #728: un tema senza mittente non deve arrivare a MailMessage::from() con null.
    it('falls back to mail.from.address when the theme has no sender', function () {
        config()->set('mail.from.address', 'fallback@example.test');
        bindNotifyThemeWithoutSender();

        $message = app(BuildMailMessageAction::class)->execute('welcome', new NotifyTheme, []);

        Assert::assertSame(['fallback@example.test', null], $message->from);
    })->group('NOTIFY-MAILMSG-INV-6');

    it('throws a configuration error when neither the theme nor mail.from.address has a sender', function () {
        config()->set('mail.from.address', null);
        bindNotifyThemeWithoutSender();

        try {
            app(BuildMailMessageAction::class)->execute('welcome', new NotifyTheme, []);
            Assert::fail('Attesa una Exception sul mittente assente');
        } catch (\Exception $e) {
            Assert::assertStringContainsString('Mittente email assente', $e->getMessage());
        }
    })->group('NOTIFY-MAILMSG-INV-6');
});
