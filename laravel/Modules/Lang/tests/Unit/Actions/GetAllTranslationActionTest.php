<?php

declare(strict_types=1);

namespace Modules\Lang\Tests\Unit\Actions;

use Modules\Lang\Actions\GetAllTranslationAction;
use Modules\Lang\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

function makeGetAllTranslationAction(): GetAllTranslationAction
{
    return new GetAllTranslationAction;
}

/*
 * Contratto: docs/contracts/get-all-translation-action.md (LANG-ALLTRANS-INV-1).
 * Si usa l'albero reale dei moduli: i file di lingua del modulo Lang ci sono sempre.
 */
describe('GetAllTranslationAction Business Logic', function () {
    test('returns array of translation files', function () {
        app()->setLocale('it');

        $keys = array_column(makeGetAllTranslationAction()->execute(), 'key');

        Assert::assertContains('lang::auth', $keys);
    })->group('LANG-ALLTRANS-INV-1');

    test('returns files with key and path', function () {
        app()->setLocale('it');

        $result = makeGetAllTranslationAction()->execute();

        Assert::assertNotEmpty($result);
        foreach ($result as $row) {
            Assert::assertMatchesRegularExpression('/^[a-z0-9_]+::[^\/]+$/', $row['key']);
            Assert::assertStringContainsString('/lang/it/', $row['path']);
            Assert::assertSame(basename($row['path'], '.php'), explode('::', $row['key'])[1]);
            Assert::assertFileExists($row['path']);
        }
    })->group('LANG-ALLTRANS-INV-1');

    test('handles session locale setting', function () {
        app()->setLocale('en');
        session()->put('locale', 'it');

        $result = makeGetAllTranslationAction()->execute();

        Assert::assertSame('it', app()->getLocale());
        Assert::assertNotEmpty($result);
        foreach ($result as $row) {
            Assert::assertStringContainsString('/lang/it/', $row['path']);
        }
    })->group('LANG-ALLTRANS-INV-1');

    test('handles invalid session locale gracefully', function () {
        app()->setLocale('en');
        session()->put('locale', 'invalid_locale');

        $result = makeGetAllTranslationAction()->execute();

        // Una locale di sessione fuori da it/en non viene applicata: resta quella corrente.
        Assert::assertSame('en', app()->getLocale());
        Assert::assertNotEmpty($result);
        foreach ($result as $row) {
            Assert::assertStringContainsString('/lang/en/', $row['path']);
        }
    })->group('LANG-ALLTRANS-INV-1');

    test('returns empty array when no translation files exist', function () {
        // Nessun modulo ha una cartella lang per questa locale.
        app()->setLocale('xx_no_translations');

        Assert::assertSame([], makeGetAllTranslationAction()->execute());
    })->group('LANG-ALLTRANS-INV-1');
});
