<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Models\InformationSchemaTable;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

/**
 * Il conteggio memorizzato dei badge di navigazione deve scadere: prima restava per sempre il primo
 * valore letto (spesso 0) anche dopo nuovi record.
 */
uses(TestCase::class);

/** Un modello con tabella vera nel database di test: l'utente del progetto. */
function countTtlModel(): Model
{
    $class = XotData::make()->getUserClass();
    $model = new $class;
    Assert::isInstanceOf($model, Model::class);

    return $model;
}

/** Memorizza un conteggio adesso (in cache, vedi docs/navigation-badge-counts.md). */
function storeCount(Model $model, int $rows): void
{
    InformationSchemaTable::updateModelCount($model::class, $rows);
}

test('il conteggio memorizzato resta entro la scadenza e si ricalcola dopo', function (): void {
    config(['xra.navigation_count_ttl' => 300]);
    $model = countTtlModel();
    $actual = $model->newQuery()->count();

    storeCount($model, $actual + 7);
    $this->travel(299)->seconds();
    expect(InformationSchemaTable::getModelCount($model::class))->toBe($actual + 7);

    $this->travel(2)->seconds();
    expect(InformationSchemaTable::getModelCount($model::class))->toBe($actual);
});

test('con scadenza zero il conteggio si ricalcola sempre', function (): void {
    config(['xra.navigation_count_ttl' => 0]);
    $model = countTtlModel();

    storeCount($model, 999);

    expect(InformationSchemaTable::getModelCount($model::class))->toBe($model->newQuery()->count());
});
