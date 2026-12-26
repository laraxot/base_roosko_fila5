<?php

declare(strict_types=1);

use Modules\Cms\Enums\AttachmentDiskEnum;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

test('AttachmentDiskEnum has all cases', function () {
    $cases = AttachmentDiskEnum::cases();

    Assert::assertCount(3, $cases);
});

// I valori sono persistiti (colonna disk degli allegati): contratto stabile, verificato in andata e ritorno.
test('AttachmentDiskEnum cases keep their persisted backing value', function (AttachmentDiskEnum $case, string $value) {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, AttachmentDiskEnum::from($value));
})->with([
    'public_html' => [AttachmentDiskEnum::public_html, 'public_html'],
    'videos' => [AttachmentDiskEnum::videos, 'videos'],
    'local' => [AttachmentDiskEnum::local, 'local'],
]);

test('AttachmentDiskEnum getLabel returns a translated label for every case', function () {
    foreach (AttachmentDiskEnum::cases() as $enum) {
        Assert::assertNotSame('', $enum->getLabel());
        Assert::assertStringStartsNotWith('fix:', $enum->getLabel());
    }
});

test('AttachmentDiskEnum getColor returns a translated color for every case', function () {
    foreach (AttachmentDiskEnum::cases() as $enum) {
        Assert::assertNotSame('', $enum->getColor());
        Assert::assertStringStartsNotWith('fix:', $enum->getColor());
    }
});

test('AttachmentDiskEnum getIcon returns a translated icon for every case', function () {
    foreach (AttachmentDiskEnum::cases() as $enum) {
        Assert::assertNotSame('', $enum->getIcon());
        Assert::assertStringStartsNotWith('fix:', $enum->getIcon());
    }
});

test('AttachmentDiskEnum getDescription returns a translated description for every case', function () {
    foreach (AttachmentDiskEnum::cases() as $enum) {
        Assert::assertNotSame('', $enum->getDescription());
        Assert::assertStringStartsNotWith('fix:', $enum->getDescription());
    }
});
