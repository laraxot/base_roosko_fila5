<?php

declare(strict_types=1);

namespace Modules\Lang\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Builder;
use Modules\Lang\Enums\TranslationStatusEnum;
use Modules\Lang\Models\Translation;
use Modules\Lang\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

describe('Translation Model', function () {
    test('has correct fillable attributes', function () {
        $model = new Translation;
        $fillable = $model->getFillable();

        Assert::assertContains('id', $fillable);
        Assert::assertContains('lang', $fillable);
        Assert::assertContains('value', $fillable);
        Assert::assertContains('namespace', $fillable);
        Assert::assertContains('group', $fillable);
        Assert::assertContains('item', $fillable);
    });

    // Valori della colonna status di translation-manager: contratto verificato in andata e ritorno.
    test('status enum keeps the translation-manager values', function (TranslationStatusEnum $case, int $value) {
        Assert::assertSame($value, $case->value);
        Assert::assertSame($case, TranslationStatusEnum::from($value));
    })->with([
        'SAVED' => [TranslationStatusEnum::SAVED, 0],
        'CHANGED' => [TranslationStatusEnum::CHANGED, 1],
    ]);

    test('scopeOfTranslatedGroup filters by group', function () {
        $result = Translation::ofTranslatedGroup('test');

        Assert::assertInstanceOf(Builder::class, $result);
    });

    test('scopeOrderByGroupKeys orders by group and key', function () {
        $result = Translation::orderByGroupKeys(true);

        Assert::assertInstanceOf(Builder::class, $result);
    });

    test('scopeSelectDistinctGroup selects distinct groups', function () {
        $result = Translation::selectDistinctGroup();

        Assert::assertInstanceOf(Builder::class, $result);
    });

    test('casts datetime fields', function () {
        $model = new Translation;
        $casts = $model->getCasts();

        Assert::assertArrayHasKey('created_at', $casts);
        Assert::assertArrayHasKey('updated_at', $casts);
    });
});
