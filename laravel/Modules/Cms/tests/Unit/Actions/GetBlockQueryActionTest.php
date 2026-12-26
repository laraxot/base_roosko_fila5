<?php

declare(strict_types=1);

use Modules\Cms\Actions\GetBlockQueryAction;
use Modules\Cms\Models\Page;
use Modules\Cms\Tests\TestCase;
use PHPUnit\Framework\Assert;

// Senza questo binding le closure di `test()`/`it()` restano legate a
// PHPUnit\Framework\TestCase, cioe' a un caso di test SENZA applicazione
// Laravel: `app()`, `config()` e le facade non si risolvono. Era la causa di
// 94 fallimenti «Target class [config] does not exist» nel modulo
// (base_quaeris_fila5#228).
uses(TestCase::class);

test('GetBlockQueryAction can be instantiated', function () {
    Assert::assertSame(GetBlockQueryAction::class, (new GetBlockQueryAction)::class);

});

test('GetBlockQueryAction returns empty array when model is null', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([]);

    Assert::assertSame([], $result);
});

test('GetBlockQueryAction returns empty array when model class does not exist', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute(['model' => 'NonExistentModelClass']);

    Assert::assertSame([], $result);
});

test('GetBlockQueryAction returns empty array when model class is invalid', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute(['model' => '']);

    Assert::assertSame([], $result);
});

test('GetBlockQueryAction executes query with model', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
        'limit' => 10,
        'orderBy' => 'created_at',
        'direction' => 'desc',
    ]);
    /* @var array<string, mixed> $result */
    Assert::assertArrayHasKey('items', $result);
    Assert::assertIsArray($result['items']);
});

test('GetBlockQueryAction applies scopes', function () {
    $action = new GetBlockQueryAction;

    // Test with singular scope
    $result = $action->execute([
        'model' => Page::class,
        'scope' => 'published',
    ]);

    Assert::assertArrayHasKey('items', $result);
});

test('GetBlockQueryAction applies scopes array', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
        'scopes' => [],
    ]);

    Assert::assertArrayHasKey('items', $result);
});

test('GetBlockQueryAction applies orderBy and direction', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
        'orderBy' => 'updated_at',
        'direction' => 'asc',
    ]);

    Assert::assertArrayHasKey('items', $result);
});

test('GetBlockQueryAction applies limit', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
        'limit' => 5,
    ]);
    /* @var array<string, mixed> $result */
    Assert::assertArrayHasKey('items', $result);
});

test('GetBlockQueryAction uses default wrap_in value', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
    ]);

    Assert::assertArrayHasKey('items', $result);
});

test('GetBlockQueryAction uses custom wrap_in value', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
        'wrap_in' => 'pages',
    ]);

    Assert::assertArrayHasKey('pages', $result);
});

test('GetBlockQueryAction handles non-string wrap_in', function () {
    $action = new GetBlockQueryAction;

    $result = $action->execute([
        'model' => Page::class,
        'wrap_in' => 123,
    ]);

    Assert::assertArrayHasKey('items', $result);
});
