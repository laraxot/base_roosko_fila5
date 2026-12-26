<?php

declare(strict_types=1);

use Modules\User\Database\Seeders\RolesSeeder;
use Modules\User\Database\Seeders\UserMassSeeder;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;

uses(TestCase::class)->group('no-user-db');

/*
 * DCP-377: `Seeder::$command` e' null fuori da `db:seed` (test, chiamate dal codice). I metodi di output dei seeder devono
 * tacere in quel caso, senza errori. PHPStan lo vede perche' `getConsoleCommand()` e' `?Command`; qui lo fissa il comportamento.
 */
test('the roles seeder delegates to the canonical seeder instead of keeping a second role list', function (): void {
    // #120: RoleSeeder e RolesSeeder creavano la stessa lista in due copie. Ora la lista vive solo in
    // RoleSeeder (che gia tace senza console: controlla `$this->command instanceof Command`) e
    // RolesSeeder resta come alias per i chiamanti che lo invocano per nome.
    $file = (new ReflectionClass(RolesSeeder::class))->getFileName();
    Assert::assertIsString($file);

    // Solo il codice: il docblock di RolesSeeder nomina `moderator` per spiegare perche' i ruoli generici restano in
    // RoleSeeder, e una guardia sul sorgente intero era rossa per quel commento (2e6d3e7990, story Quaeris 4506).
    $code = '';
    foreach (token_get_all(file_get_contents($file)) as $token) {
        if (\is_array($token) && \in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
            continue;
        }
        $code .= \is_array($token) ? $token[1] : $token;
    }

    expect($code)->toContain('callSilent(RoleSeeder::class)')
        ->and($code)->not->toContain('moderator');
});

test('the user mass seeder stays silent when no console is attached', function (string $method): void {
    $seeder = new UserMassSeeder;
    $output = new ReflectionMethod($seeder, $method);

    expect(fn () => $output->invoke($seeder, 'messaggio'))->not->toThrow(Throwable::class);
})->with(['info', 'error']);
