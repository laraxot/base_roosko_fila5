<?php

declare(strict_types=1);

use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * `getColumnType()` restituisce il type_name del driver: `int` su MySQL, `integer` su SQLite.
 * Le migrazioni `team_user` confrontavano con `['bigint', 'integer']` e prendevano un INT AUTO_INCREMENT
 * per una chiave non intera, tentando DROP PRIMARY KEY (story Xot 0387). Nessun DB: tipo sostituito.
 */
function migrationWithIdType(string $type): XotBaseMigration
{
    return new class($type) extends XotBaseMigration
    {
        public function __construct(private readonly string $fakeType) {}

        public function hasColumn(string $column): bool
        {
            return $this->fakeType !== 'not-exists';
        }

        public function getColumnType(string $column): string
        {
            return $this->fakeType;
        }
    };
}

it('riconosce come intero il type_name di ogni driver', function (string $type): void {
    expect(migrationWithIdType($type)->isIntegerColumn('id'))->toBeTrue();
})->with(['int', 'INT', 'bigint', 'integer', 'smallint', 'tinyint', 'mediumint', 'int8']);

it('non scambia per intero uuid, stringhe o colonne assenti', function (string $type): void {
    expect(migrationWithIdType($type)->isIntegerColumn('id'))->toBeFalse();
})->with(['uuid', 'char', 'varchar', 'string', 'not-exists']);
