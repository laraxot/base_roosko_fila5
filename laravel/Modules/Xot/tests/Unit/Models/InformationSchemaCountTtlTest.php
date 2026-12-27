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

/** Scrive un conteggio memorizzato adesso (SushiToJson imposta da se' `updated_at` al salvataggio). */
function storeCount(Model $model, int $rows): void
{
    $record = InformationSchemaTable::query()->firstOrCreate([
        'table_schema' => $model->getConnection()->getDatabaseName(),
        'model_class' => $model::class,
        'table_name' => $model->getTable(),
    ]);
    $record->update(['table_rows' => $rows]);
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
