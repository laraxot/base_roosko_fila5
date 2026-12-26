<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;

use function Safe\file_get_contents;
use function Safe\glob;

/*
 * ADR User 0009 / story 0312: indici query nelle create_* owner, mai add_* multi-modello.
 */

/**
 * Ultima create owner che matcha il glob.
 *
 * @param  list<string>  $matches
 */
function latestOwnerMigration(array $matches): string
{
    if ($matches === []) {
        throw new RuntimeException('expected at least one owner create_* migration');
    }

    return $matches[count($matches) - 1];
}

it('non esiste piu add_query_supporting_indexes', function (): void {
    $dir = dirname(__DIR__, 3).'/database/migrations';
    expect(glob($dir.'/2026_11_04_220000_add_query_supporting_indexes.php'))->toBe([]);
});

it('owner AuthenticationLog chiama ensureIndexes solo su se stesso', function (): void {
    $dir = dirname(__DIR__, 3).'/database/migrations';
    $matches = array_values(array_filter(glob($dir.'/*_create_authentication_logs_table.php'), is_string(...)));
    $code = file_get_contents(latestOwnerMigration($matches));
    expect($code)->toContain('ensureIndexes')
        ->and($code)->toContain('AuthenticationLog')
        ->and($code)->not->toContain('SocialiteUser')
        ->and($code)->not->toContain('RoleHasPermission');
});

it('owner SocialiteUser chiama ensureIndexes', function (): void {
    $dir = dirname(__DIR__, 3).'/database/migrations';
    $matches = array_values(array_filter(glob($dir.'/*_create_socialite_users_table.php'), is_string(...)));
    $code = file_get_contents(latestOwnerMigration($matches));
    expect($code)->toContain('ensureIndexes')
        ->and($code)->toContain('SocialiteUser');
});

it('owner RoleHasPermission chiama ensureIndexes', function (): void {
    $dir = dirname(__DIR__, 3).'/database/migrations';
    // Tabella modello RoleHasPermission = role_has_permission (singolare); il plurale legacy e' adottato a runtime.
    $matches = array_values(array_filter(glob($dir.'/*_create_role_has_permission_table.php'), is_string(...)));
    $code = file_get_contents(latestOwnerMigration($matches));
    expect($code)->toContain('ensureIndexes')
        ->and($code)->toContain('RoleHasPermission');
});

it('nessuna migrazione User add_* tocca due modelli owner insieme', function (): void {
    $dir = dirname(__DIR__, 3).'/database/migrations';
    $offenders = [];
    $finder = Finder::create()->files()->name('add_*.php')->in($dir)->notPath('_legacy');
    foreach ($finder as $file) {
        $code = file_get_contents($file->getPathname());
        $hits = 0;
        foreach (['AuthenticationLog', 'SocialiteUser', 'RoleHasPermission'] as $m) {
            if (str_contains($code, $m)) {
                $hits++;
            }
        }
        if ($hits >= 2) {
            $offenders[] = $file->getFilename();
        }
    }
    expect($offenders)->toBe([]);
});
