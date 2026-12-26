<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Lang;
use Modules\Xot\Filament\Pages\Test as TestPage;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Titolo e voce di menu delle pagine XotBasePage: dalla traduzione se esiste, altrimenti il
 * ripiego di Filament. I segnaposto scritti in automatico non devono finire a schermo.
 */

beforeEach(function (): void {
    app()->setLocale('it');
    $this->key = TestPage::getKeyTransFunc('getTitle');
});

it('uses the translated title when it exists', function (): void {
    Lang::addLines([str_replace('xot::', '', $this->key) => 'Pagina di prova'], 'it', 'xot');

    Assert::assertSame('Pagina di prova', (new TestPage)->getTitle());
});

it('falls back to the Filament title for automatic placeholders', function (string $placeholder): void {
    Lang::addLines([str_replace('xot::', '', $this->key) => $placeholder], 'it', 'xot');

    $title = (new TestPage)->getTitle();

    Assert::assertIsString($title);
    Assert::assertSame('Test', $title);
})->with(['test.title', 'xot::test.title', 'Navigation Label']);
