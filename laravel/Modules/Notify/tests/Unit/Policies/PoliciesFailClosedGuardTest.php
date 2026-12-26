<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Policies;

use PHPUnit\Framework\Assert;
use ReflectionClass;

use function Safe\glob;

/*
 * Policy vuote = Filament consente le abilita' non dichiarate
 * (laraxot/module_quaeris_fila5#104, terzo giro: chiusura sistematica
 * partita dal modulo User ed estesa a tutto il monorepo).
 *
 * Guardia sulla forma: ogni policy concreta dichiara le abilita' CRUD e di
 * massa che Filament interroga. Una policy vuota nuova fa fallire questo
 * test invece di riaprire il buco in silenzio.
 */

test('ogni policy concreta Notify dichiara le abilita che Filament interroga', function (): void {
    $abilities = [
        'viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete',
        'deleteAny', 'forceDeleteAny', 'restoreAny', 'reorder', 'replicate',
        'attach', 'detach', 'associate', 'dissociate', 'xlsExport', 'graduatoriaPdf',
    ];

    $files = glob(__DIR__.'/../../../app/Models/Policies/*Policy.php');
    Assert::assertNotEmpty($files);

    foreach ($files as $file) {
        Assert::assertIsString($file);
        $class = 'Modules\\Notify\\Models\\Policies\\'.basename($file, '.php');
        Assert::assertTrue(class_exists($class), $class.' non esiste');
        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract()) {
            continue;
        }
        foreach ($abilities as $ability) {
            Assert::assertTrue(
                $reflection->hasMethod($ability),
                $class.' non dichiara '.$ability.'(): Filament la considera consentita',
            );
        }
    }
});
