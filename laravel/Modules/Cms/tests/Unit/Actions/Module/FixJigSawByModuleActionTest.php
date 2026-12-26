<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Mockery\MockInterface;
use Modules\Cms\Actions\Module\FixJigSawByModuleAction;
use Modules\Cms\Tests\TestCase;
use Nwidart\Modules\Laravel\Module;
use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\SplFileInfo;

use function Safe\file_put_contents;
use function Safe\getmypid;
use function Safe\mkdir;
use function Safe\rmdir;
use function Safe\unlink;

uses(TestCase::class);

test('FixJigSawByModuleAction can be instantiated', function () {
    Assert::assertTrue(class_exists(FixJigSawByModuleAction::class));
});

test('FixJigSawByModuleAction publishes each docs stub into the module with the module name', function () {
    /** @var Module&MockInterface $module */
    $module = Mockery::mock(Module::class);
    $module->allows([
        'getPath' => '/tmp/test-module',
        'getName' => 'TestModule',
    ]);

    // Lo stub vive in una cartella temporanea fuori dal repository.
    $stubsDir = sys_get_temp_dir().'/cms-jigsaw-stubs-'.getmypid();
    if (! is_dir($stubsDir)) {
        mkdir($stubsDir, 0755, true);
    }
    file_put_contents($stubsDir.'/test.stub', 'This is a test stub for ModuleName');

    // L'action restituisce i percorsi scritti (lista) e scrive con File::put lo stub col nome del modulo:
    // prima il test si aspettava una chiave 'files' e non dichiarava la scrittura.
    File::shouldReceive('allFiles')
        ->with(Mockery::any())
        ->andReturn([new SplFileInfo($stubsDir.'/test.stub', '', 'test.stub')]);
    File::shouldReceive('put')
        ->once()
        ->with(Mockery::on(static fn (string $path): bool => str_ends_with(str_replace('\\', '/', $path), '/tmp/test-module/docs/test')), 'This is a test stub for TestModule');

    $result = (new FixJigSawByModuleAction)->execute($module);

    Assert::assertCount(1, $result);
    Assert::assertStringEndsWith('docs'.DIRECTORY_SEPARATOR.'test', $result[0]);

    unlink($stubsDir.'/test.stub');
    rmdir($stubsDir);
});
