<?php

declare(strict_types=1);

use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Builder;
use Modules\Xot\Actions\Database\BuildIndexPrefixExpressionAction;

/**
 * SQLSTATE 1071 su `socialite_users` (MyISAM, 2 x varchar(191) utf8mb4 = 1528 byte > 1000): l'indice
 * deve usare i prefissi invece di bloccare `migrate` (story Xot 0387). Connection finta, nessun DB.
 *
 * @param  list<array{name: string, type: string, collation: string|null}>  $columns
 */
function fakeConnection(string $driver, string $engine, array $columns): Connection
{
    $schema = Mockery::mock(Builder::class);
    $schema->shouldReceive('getColumns')->andReturn($columns);

    $connection = Mockery::mock(Connection::class);
    $connection->shouldReceive('getDriverName')->andReturn($driver);
    $connection->shouldReceive('getTablePrefix')->andReturn('');
    $connection->shouldReceive('selectOne')->andReturn((object) ['engine' => $engine]);
    $connection->shouldReceive('getSchemaBuilder')->andReturn($schema);

    if (! $connection instanceof Connection) {
        throw new LogicException('Mockery deve estendere Connection');
    }

    return $connection;
}

$socialiteColumns = [
    ['name' => 'user_id', 'type' => 'bigint(20) unsigned', 'collation' => null],
    ['name' => 'provider', 'type' => 'varchar(191)', 'collation' => 'utf8mb4_0900_ai_ci'],
    ['name' => 'provider_id', 'type' => 'varchar(191)', 'collation' => 'utf8mb4_0900_ai_ci'],
];

it('su MyISAM oltre 1000 byte usa i prefissi dentro il limite', function () use ($socialiteColumns): void {
    $expression = app(BuildIndexPrefixExpressionAction::class)
        ->execute(fakeConnection('mysql', 'MyISAM', $socialiteColumns), 'socialite_users', ['provider', 'provider_id']);

    expect($expression)->toBe('`provider`(125), `provider_id`(125)');
});

it('lascia intere le colonne non testuali e riduce solo le stringhe', function () use ($socialiteColumns): void {
    $columns = $socialiteColumns;
    $columns[] = ['name' => 'note', 'type' => 'varchar(255)', 'collation' => 'utf8mb4_unicode_ci'];

    $expression = app(BuildIndexPrefixExpressionAction::class)
        ->execute(fakeConnection('mariadb', 'MyISAM', $columns), 'socialite_users', ['user_id', 'provider', 'note']);

    expect($expression)->toBe('`user_id`, `provider`(124), `note`(124)');
});

it('non tocca un indice che entra nel limite', function (string $engine, string $first, string $second) use ($socialiteColumns): void {
    $expression = app(BuildIndexPrefixExpressionAction::class)
        ->execute(fakeConnection('mysql', $engine, $socialiteColumns), 'socialite_users', [$first, $second]);

    expect($expression)->toBeNull();
})->with([
    'InnoDB 1528 byte' => ['InnoDB', 'provider', 'provider_id'],
    'MyISAM una colonna' => ['MyISAM', 'user_id', 'provider'],
]);

it('fuori da MySQL/MariaDB non fa nulla', function () use ($socialiteColumns): void {
    expect(app(BuildIndexPrefixExpressionAction::class)
        ->execute(fakeConnection('sqlite', '', $socialiteColumns), 'socialite_users', ['provider', 'provider_id']))
        ->toBeNull();
});
