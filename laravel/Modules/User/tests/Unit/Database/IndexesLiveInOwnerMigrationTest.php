<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

uses(TestCase::class);

/**
 * Guardia della story user-indici-nelle-migrazioni-owner: gli indici di un modello stanno nella
 * sua unica migrazione `create_*`, mai in una migrazione trasversale che tocca piu' tabelle.
 *
 * Solo lettura di file: nessun accesso al database. Elenco file da `userMigrationFiles()`
 * (tests/Support/helpers.php).
 */
it('has exactly one create migration for each model whose indexes moved', function (string $table): void {
    $owners = array_filter(
        userMigrationFiles(),
        static fn (string $file): bool => str_ends_with($file, '_create_'.$table.'_table.php'),
    );

    expect($owners)->toHaveCount(1);
})->with([
    'authentication_logs',
    'socialite_users',
    'role_has_permission',
]);

it('has no cross-model index migration left', function (): void {
    $crossModel = array_filter(
        userMigrationFiles(),
        static fn (string $file): bool => str_contains($file, 'add_query_supporting_indexes')
            || str_contains($file, 'create_authentication_log_table')
            || str_contains($file, 'create_socialite_user_table')
            || str_contains($file, 'create_role_has_permissions_table'),
    );

    expect($crossModel)->toBe([]);
});

it('keys every ensureIndexes call on the migration own table', function (): void {
    foreach (userMigrationFiles() as $file) {
        $source = file_get_contents($file);
        if (! str_contains($source, '$this->ensureIndexes(')) {
            continue;
        }

        $calls = preg_match_all('/\$this->ensureIndexes\(\[\s*\$this->getTable\(\)\s*=>/', $source);
        $all = preg_match_all('/\$this->ensureIndexes\(/', $source);

        expect($calls)->toBe($all, basename($file).' passa a ensureIndexes una tabella che non e\' la propria');
    }
});
