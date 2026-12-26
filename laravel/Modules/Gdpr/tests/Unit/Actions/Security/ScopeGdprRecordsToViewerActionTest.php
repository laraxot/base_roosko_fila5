<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Unit\Actions\Security;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\MockInterface;
use Modules\Gdpr\Actions\Security\ScopeGdprRecordsToViewerAction;
use Modules\Gdpr\Tests\TestCase;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * I tre esiti della restrizione delle letture Gdpr (art. 8.1 lettera c delle Norme Tecniche,
 * laraxot/module_quaeris_fila5#163, #72).
 *
 * Senza database: si verifica quale condizione l'azione mette sulla query, non cosa torna il
 * motore. La regola di chi vede chi sta in `GetUserIdsVisibleToViewerAction` e qui viene
 * sostituita nel container, cosi' il test misura la **traduzione** della lista in condizione, che
 * e' la parte che vive in questo modulo.
 */

/**
 * @param  list<string>|null  $visibleIds
 */
function gdprScopeWithVisibleIds(?array $visibleIds): ScopeGdprRecordsToViewerAction
{
    // GetUserIdsVisibleToViewerAction e' final: Mockery non puo' sostituirla.
    // Nel container va uno stub con la stessa forma, che e' cio' che
    // ScopeRecordsToViewerAction chiama.
    $ids = new class($visibleIds)
    {
        /**
         * @param  list<string>|null  $visibleIds
         */
        public function __construct(private readonly ?array $visibleIds) {}

        /**
         * @return list<string>|null
         */
        public function execute(mixed $viewer = null): ?array
        {
            return $this->visibleIds;
        }

        /**
         * @return list<string>|null
         */
        public function tenantIds(mixed $viewer = null): ?array
        {
            return $this->visibleIds;
        }
    };
    app()->instance(GetUserIdsVisibleToViewerAction::class, $ids);

    return app(ScopeGdprRecordsToViewerAction::class);
}

test('super-admin: la query non viene toccata', function (): void {
    /** @var Builder<Model>&MockInterface $query */
    $query = Mockery::mock(Builder::class);
    $query->shouldNotReceive('whereRaw');
    $query->shouldNotReceive('where');

    $scoped = gdprScopeWithVisibleIds(null)->execute($query, ['subject_id']);

    Assert::assertSame($query, $scoped);
});

test('nessun interessato visibile: nessuna riga, non una IN vuota', function (): void {
    /** @var Builder<Model>&MockInterface $query */
    $query = Mockery::mock(Builder::class);
    $query->shouldReceive('whereRaw')->once()->with('1 = 0')->andReturnSelf();
    $query->shouldNotReceive('whereIn');

    $scoped = gdprScopeWithVisibleIds([])->execute($query, ['subject_id', 'user_id']);

    Assert::assertSame($query, $scoped);
});

test('lista di interessati: un gruppo OR su tutte le colonne dichiarate, qualificate', function (): void {
    $model = Mockery::mock(Model::class);
    $model->shouldReceive('qualifyColumn')->with('subject_id')->andReturn('consents.subject_id');
    $model->shouldReceive('qualifyColumn')->with('user_id')->andReturn('consents.user_id');

    /** @var Builder<Model>&MockInterface $nested */
    $nested = Mockery::mock(Builder::class);
    $nested->shouldReceive('orWhereIn')->once()->with('consents.subject_id', ['7'])->andReturnSelf();
    $nested->shouldReceive('orWhereIn')->once()->with('consents.user_id', ['7'])->andReturnSelf();

    /** @var Builder<Model>&MockInterface $query */
    $query = Mockery::mock(Builder::class);
    $query->shouldReceive('getModel')->andReturn($model);
    $query->shouldReceive('where')->once()->andReturnUsing(
        static function (callable $callback) use ($query, $nested): Builder {
            $callback($nested);

            return $query;
        },
    );
    $query->shouldNotReceive('whereRaw');

    $scoped = gdprScopeWithVisibleIds(['7'])->execute($query, ['subject_id', 'user_id']);

    Assert::assertSame($query, $scoped);
});
