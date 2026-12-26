<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Enums;

use Modules\UI\Enums\CornerPositionEnum;
use Modules\UI\Enums\FieldTypeEnum;
use Modules\UI\Enums\TableLayout;
use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

// --- CornerPositionEnum ---

// Valori di backing persistiti: contratto verificato in andata e ritorno (value e from()).
it('CornerPositionEnum keeps the backing value of each case', function (CornerPositionEnum $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, CornerPositionEnum::from($value));
})->with([
    'TOP_LEFT' => [CornerPositionEnum::TOP_LEFT, 'top-left'],
    'TOP_RIGHT' => [CornerPositionEnum::TOP_RIGHT, 'top-right'],
    'BOTTOM_LEFT' => [CornerPositionEnum::BOTTOM_LEFT, 'bottom-left'],
    'BOTTOM_RIGHT' => [CornerPositionEnum::BOTTOM_RIGHT, 'bottom-right'],
]);

it('CornerPositionEnum getColor returns non-empty strings via EnumTrait', function (): void {
    foreach (CornerPositionEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getColor());
    }
});

it('CornerPositionEnum getIcon returns non-empty strings via EnumTrait', function (): void {
    foreach (CornerPositionEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getIcon());
    }
});

it('CornerPositionEnum getCssClass returns correct CSS classes', function (): void {
    Assert::assertSame('top-0 left-0', CornerPositionEnum::TOP_LEFT->getCssClass());
    Assert::assertSame('top-0 right-0', CornerPositionEnum::TOP_RIGHT->getCssClass());
    Assert::assertSame('bottom-0 left-0', CornerPositionEnum::BOTTOM_LEFT->getCssClass());
    Assert::assertSame('bottom-0 right-0', CornerPositionEnum::BOTTOM_RIGHT->getCssClass());
});

it('CornerPositionEnum getLabel returns a string', function (): void {
    foreach (CornerPositionEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getLabel());
    }
});

// --- FieldTypeEnum ---

it('FieldTypeEnum keeps the backing value of each case', function (FieldTypeEnum $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, FieldTypeEnum::from($value));
})->with([
    'TEXT' => [FieldTypeEnum::TEXT, 'text'],
    'EMAIL' => [FieldTypeEnum::EMAIL, 'email'],
    'TEXTAREA' => [FieldTypeEnum::TEXTAREA, 'textarea'],
    'SELECT' => [FieldTypeEnum::SELECT, 'select'],
    'RADIO' => [FieldTypeEnum::RADIO, 'radio'],
    'CHECKBOX' => [FieldTypeEnum::CHECKBOX, 'checkbox'],
    'DATE' => [FieldTypeEnum::DATE, 'date'],
    'TIME' => [FieldTypeEnum::TIME, 'time'],
    'DATETIME' => [FieldTypeEnum::DATETIME, 'datetime'],
]);

it('FieldTypeEnum implements HasLabel, HasColor, HasIcon', function (): void {
    Assert::assertNotEmpty(FieldTypeEnum::TEXT->getLabel());
    Assert::assertNotEmpty(FieldTypeEnum::TEXT->getColor());
    Assert::assertNotEmpty(FieldTypeEnum::TEXT->getIcon());
});

it('FieldTypeEnum getLabel returns a string', function (): void {
    foreach (FieldTypeEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getLabel());
    }
});

it('FieldTypeEnum getColor returns a string', function (): void {
    foreach (FieldTypeEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getColor());
    }
});

it('FieldTypeEnum getIcon returns a string', function (): void {
    foreach (FieldTypeEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getIcon());
    }
});

it('FieldTypeEnum getDescription returns a string', function (): void {
    foreach (FieldTypeEnum::cases() as $case) {
        Assert::assertNotEmpty($case->getDescription());
    }
});

// --- TableLayout ---

it('TableLayout keeps the backing value of each case', function (TableLayout $case, string $value): void {
    Assert::assertSame($value, $case->value);
    Assert::assertSame($case, TableLayout::from($value));
})->with([
    'LIST' => [TableLayout::LIST, 'list'],
    'GRID' => [TableLayout::GRID, 'grid'],
]);

it('TableLayout getLabel returns non-empty strings via EnumTrait', function (): void {
    Assert::assertNotEmpty(TableLayout::LIST->getLabel());
    Assert::assertNotEmpty(TableLayout::GRID->getLabel());
});

it('TableLayout getColor returns resolved enum colors', function (): void {
    Assert::assertSame('primary', TableLayout::LIST->getColor());
    Assert::assertSame('secondary', TableLayout::GRID->getColor());
});

it('TableLayout getIcon returns resolved heroicon names', function (): void {
    Assert::assertSame('heroicon-o-list-bullet', TableLayout::LIST->getIcon());
    Assert::assertSame('heroicon-o-squares-2x2', TableLayout::GRID->getIcon());
});

it('TableLayout toggle switches between layouts', function (): void {
    Assert::assertSame(TableLayout::GRID, TableLayout::LIST->toggle());
    Assert::assertSame(TableLayout::LIST, TableLayout::GRID->toggle());
});
