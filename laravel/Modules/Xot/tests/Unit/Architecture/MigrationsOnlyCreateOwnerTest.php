<?php

declare(strict_types=1);

use function Safe\glob;
use function Safe\preg_match;

/*
 * ADR Xot 0075, story 0413: un modello = una migrazione owner `YYYY_MM_DD_NNNNNN_create_<tabella>_table.php`.
 * Niente `add_*`, `update_*`, `fix_*`: le modifiche vanno nella create owner (timestamp nuovo, tableCreate no-op,
 * aggiunte idempotenti in tableUpdate). `XotBaseMigration::getModelClass()` risolve il modello dal nome del file.
 * Caso sorgente: `User/.../2026_11_04_220000_add_query_supporting_indexes.php` (3 modelli in un file).
 */
test('every module migration is a create owner migration', function (): void {
    $laravel = dirname(__DIR__, 5);
    $files = array_values(array_filter(glob($laravel.'/Modules/*/database/migrations/*.php'), is_string(...)));

    $offenders = [];
    foreach ($files as $file) {
        if (preg_match('/^\d{4}_\d{2}_\d{2}_\d{6}_create_[a-z0-9_]+_table\.php$/', basename($file)) !== 1) {
            $offenders[] = substr($file, strlen($laravel) + 1);
        }
    }

    expect($offenders)->toBe([]);
});

/*
 * Una sola create per tabella nello stesso modulo. L'elenco e' il debito noto al 2026-12-16 (copie fatte invece di
 * `git mv` a timestamp nuovo): va solo svuotato (story Xot 0413, fase 2), mai allungato.
 */
test('no new table has more than one create migration in the same module', function (): void {
    $laravel = dirname(__DIR__, 5);
    $knownDebt = [
        'Activity/activity',
        'IndennitaCondizioniLavoro/rating_morph',
        'IndennitaResponsabilita/indennita_responsabilita',
        'Lang/posts',
        'Lang/translations',
        'Media/medias',
        'Media/temporary_uploads',
        'Notify/mail_template_versions',
        'Notify/mail_templates',
        'Notify/notification_logs',
        'Notify/notifications',
        'Notify/notify_contacts',
        'Progressioni/rating_morph',
        'Progressioni/ratings',
        'Rating/rating_morph',
        'Rating/ratings',
        'User/authentication_log',
        'User/device_user',
        'User/devices',
        'User/model_has_roles',
        'User/oauth_clients',
        'User/permissions',
        'User/profiles',
        'User/role_has_permissions',
        'User/roles',
        'User/sso_providers',
        'User/team_permissions',
        'User/team_user',
        'User/teams',
        'User/tenant_user',
        'User/tenants',
        'User/users',
        'Xot/cache',
    ];

    $seen = [];
    foreach (array_values(array_filter(glob($laravel.'/Modules/*/database/migrations/*_create_*_table.php'), is_string(...))) as $file) {
        if (preg_match('#Modules/([^/]+)/database/migrations/\d{4}_\d{2}_\d{2}_\d{6}_create_([a-z0-9_]+)_table\.php$#', $file, $m) !== 1) {
            continue;
        }
        $module = $m[1] ?? null;
        $table = $m[2] ?? null;
        if (! is_string($module) || ! is_string($table)) {
            continue;
        }
        $key = $module.'/'.$table;
        $seen[$key] = ($seen[$key] ?? 0) + 1;
    }

    $duplicates = array_keys(array_filter($seen, static fn (int $count): bool => $count > 1));

    expect(array_values(array_diff($duplicates, $knownDebt)))->toBe([]);
});
