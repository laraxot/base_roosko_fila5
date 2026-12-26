<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Actions\User;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Mockery\MockInterface;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Tests\XotBaseTestCase;

uses(XotBaseTestCase::class);

function scopeRecordsModel(): Model
{
    return new class extends Model
    {
        protected $connection = 'scope_records';

        protected $table = 'scoped_rows';

        public $timestamps = false;

        protected $guarded = [];
    };
}

function scopeRecordsViewer(bool $superAdmin): UserContract
{
    $tenant = scopeRecordsModel()->forceFill(['id' => 7]);
    $tenants = Mockery::mock(BelongsToMany::class);
    $tenants->shouldReceive('with')->andReturnSelf();
    $tenants->shouldReceive('get')->andReturn(new Collection([$tenant]));

    /** @var MockInterface&UserContract $viewer */
    $viewer = Mockery::mock(UserContract::class);
    $viewer->shouldReceive('hasRole')->andReturn($superAdmin);
    $viewer->shouldReceive('getAuthIdentifier')->andReturn(5);
    $viewer->shouldReceive('tenants')->andReturn($tenants);

    return $viewer;
}

/** @return list<int> */
function scopeRecordsVisibleIds(bool $superAdmin): array
{
    $ids = app(ScopeRecordsToViewerAction::class)->execute(
        scopeRecordsModel()->newQuery(),
        relatedOwner: [
            'foreign_key' => 'owner_row_id',
            'table' => 'owner_rows',
            'key' => 'id',
            'owner_column' => 'customer_id',
            'owner' => 'tenant',
        ],
        viewer: scopeRecordsViewer($superAdmin),
    )->orderBy('id')->pluck('id')->all();

    return array_values(array_filter($ids, is_int(...)));
}

beforeEach(function (): void {
    config([
        'database.connections.scope_records' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ],
    ]);
    Schema::connection('scope_records')->create('scoped_rows', static function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('owner_row_id');
    });
    scopeRecordsModel()->newQuery()->insert([
        ['id' => 1, 'owner_row_id' => 10],
        ['id' => 2, 'owner_row_id' => 20],
    ]);
});

test('senza la tabella del proprietario non mostra righe e non lancia un errore SQL', function (): void {
    expect(scopeRecordsVisibleIds(false))->toBe([]);
});

test('il super-admin vede tutto anche senza la tabella del proprietario', function (): void {
    expect(scopeRecordsVisibleIds(true))->toBe([1, 2]);
});

test('con la tabella del proprietario mostra solo le righe dei propri gestori', function (): void {
    Schema::connection('scope_records')->create('owner_rows', static function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('customer_id');
    });
    scopeRecordsModel()->getConnection()->table('owner_rows')->insert([
        ['id' => 10, 'customer_id' => 7],
        ['id' => 20, 'customer_id' => 8],
    ]);

    expect(scopeRecordsVisibleIds(false))->toBe([1]);
});
