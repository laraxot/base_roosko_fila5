<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_replace;

uses(TestCase::class);

/*
 * Drift tra permessi controllati e catalogo dichiarato (#104, REQ-18/20).
 *
 * Estrae staticamente i nomi letterali passati a `hasPermissionToOrCreate()` nel codice
 * `app/` di tutti i moduli e li confronta con i nomi dichiarati in `PermissionSeeder`.
 * Le chiamate su piu' righe sono gestite da `\s*` dopo la parentesi.
 *
 * Guardie in piu', perche' il confronto da solo si lascia aggirare:
 * - ogni chiamata deve avere un nome **letterale**: un nome costruito (`$prefix.'.view'`)
 *   non verrebbe mai estratto e il catalogo smetterebbe di essere un contratto;
 * - nessun codice, fuori dall'elenco qui sotto, crea permessi: una seconda via di creazione
 *   (`UserPermissionBasePolicy`, tolta il 2026-12-15) rende inutile l'interruttore
 *   `permission.auto_create_missing` (ADR User 0008);
 * - lo stesso vale per i seeder: il catalogo lo dichiarano solo `PermissionSeeder` e la
 *   matrice Quaeris (`RoleMatrixSeeder`). `UserSeeder`/`UserMassSeeder` creavano cataloghi
 *   duplicati con concessioni (system-admin, data-analyst, ...) fuori da ogni matrice, e
 *   `PermissionsSeeder` (plurale) ricreava `*_doctors` + `moderator`: tolti il 2026-12-16;
 * - i controlli con `hasPermissionTo()` semplice fuori dalle policy generate devono stare
 *   nel catalogo: un nome assente li' non nega, lancia `PermissionDoesNotExist` (500 per chi
 *   non e' super-admin) e non e' assegnabile dall'editor dei ruoli. Le policy generate dei
 *   moduli condivisi restano debito misurato (668 nomi non seminati il 2026-12-16, quasi
 *   tutti `Models/Policies/`): seminarli in blocco dichiarerebbe un catalogo mai deciso.
 *
 * Undicesimo giro (#104): le evasioni rimaste erano di forma. Un nome in
 * doppi apici non veniva estratto ne' contato; un `hasPermissionTo()`
 * semplice con nome costruito fuori dalle policy sfuggiva del tutto
 * (solo i letterali erano confrontati col catalogo); la creazione via
 * `forceCreate`/`new Permission`/`permissions()->create`/`DB::table(
 * 'permissions')->insert` non era nella regex; un seeder annidato in
 * sottocartella sfuggiva alla scansione a un livello. Ora: doppi apici
 * estratti come i singoli, ogni chiamata semplice fuori policy e'
 * letterale/costante o dichiarata dinamica con motivo, le forme di
 * creazione alternative sono nella regex, i seeder si scansionano a
 * ogni profondita'.
 */
/** @return list<string> */
function issue104AppPhpFiles(): array
{
    $paths = [];

    foreach (new DirectoryIterator(base_path('Modules')) as $module) {
        $appDir = $module->getPathname().'/app';
        if ($module->isDot() || ! $module->isDir() || ! is_dir($appDir)) {
            continue;
        }

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($appDir)) as $file) {
            /** @var SplFileInfo $file */
            if ($file->isFile() && $file->getExtension() === 'php') {
                $paths[] = $file->getPathname();
            }
        }
    }

    return $paths;
}

/** @return array<string, string> costanti stringa di classe dichiarate nel file */
function issue104ClassStringConstants(string $content): array
{
    $constants = [];
    if (preg_match_all("/const\\s+(?:string\\s+)?([A-Z_][A-Z0-9_]*)\\s*=\\s*(?:'([^']+)'|\"([^\"]+)\")/", $content, $matches, PREG_SET_ORDER) > 0) {
        foreach ($matches as $match) {
            $constants[$match[1]] = ($match[2] ?? '') !== '' ? $match[2] : ($match[3] ?? '');
        }
    }

    return $constants;
}

/**
 * Nomi letterali passati a un metodo di controllo, apici singoli E doppi
 * (dodicesimo giro #104: il doppio apice contava come letterale nella
 * guardia di forma ma non veniva estratto per il confronto col catalogo).
 *
 * @return list<string>
 */
function issue104LiteralPermissionNames(string $code, string $method): array
{
    $names = [];
    // Nome concatenato ('vero'.'.view') non e' un letterale: estratto
    // come 'vero' passava il confronto col catalogo (tredicesimo #104).
    if (preg_match_all('/->'.$method.'\\(\\s*(?:\'([^\']+)\'|"([^"]+)")(?!\\s*\\.)/', $code, $matches, PREG_SET_ORDER) > 0) {
        // Safe\preg_match_all non porta la forma di $matches: gruppo 1 = apici singoli,
        // gruppo 2 = apici doppi (assente o vuoto quando ha trovato l'altro).
        foreach ($matches ?? [] as $match) {
            $single = is_array($match) && isset($match[1]) && is_string($match[1]) ? $match[1] : '';
            $double = is_array($match) && isset($match[2]) && is_string($match[2]) ? $match[2] : '';
            $names[] = $single !== '' ? $single : $double;
        }
    }

    return $names;
}

/** @return list<string> */
function issue104CheckedPermissions(): array
{
    /** @var array<string, true> $names */
    $names = [];

    foreach (issue104AppPhpFiles() as $path) {
        $content = file_get_contents($path);
        foreach (issue104LiteralPermissionNames($content, 'hasPermissionToOrCreate') as $name) {
            $names[$name] = true;
        }
        // Nome in costante della stessa classe (`self::EXPORT_DATA_PERMISSION` in
        // CustomerPolicy, #164): deterministico come un letterale, ma va risolto o il
        // catalogo non lo vede e il permesso resta non assegnabile.
        if (preg_match_all('/->hasPermissionToOrCreate\\(\\s*self::([A-Z_][A-Z0-9_]*)/', $content, $constCalls) > 0) {
            $constants = issue104ClassStringConstants($content);
            foreach ($constCalls[1] as $constName) {
                if (isset($constants[$constName])) {
                    $names[$constants[$constName]] = true;
                }
            }
        }
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

/** @return list<string> */
function issue104SeededPermissions(): array
{
    $seeder = file_get_contents(module_path('User', 'database/seeders/PermissionSeeder.php'));

    preg_match_all("/^\\s+'([A-Za-z0-9_. -]+)'\\s*=>/m", $seeder, $matches);

    $sorted = $matches[1];
    sort($sorted);

    return $sorted;
}

/** Codice senza commenti: un nome citato in un docblock non e' un controllo. */
function issue104CodeWithoutComments(string $path): string
{
    $code = '';
    foreach (token_get_all(file_get_contents($path)) as $token) {
        if (\is_array($token) && \in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
            continue;
        }
        $code .= \is_array($token) ? $token[1] : $token;
    }

    return $code;
}

/** @return list<string> nomi letterali di `hasPermissionTo()` fuori da `Models/Policies/` */
function issue104PlainCheckedPermissions(): array
{
    /** @var array<string, true> $names */
    $names = [];

    foreach (issue104AppPhpFiles() as $path) {
        if (str_contains($path, '/Models/Policies/')) {
            continue;
        }
        foreach (issue104LiteralPermissionNames(issue104CodeWithoutComments($path), 'hasPermissionTo') as $name) {
            $names[$name] = true;
        }
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

/**
 * Ogni forma che scrive una riga in `permissions`, non solo le quattro
 * statiche storiche: `forceCreate`, costruzione diretta, relazione
 * `permissions()->create`, insert grezzo sulla tabella.
 */
function issue104PermissionCreationPattern(): string
{
    // Dodicesimo giro: anche Permission::query()->create/insert, tabella
    // con backtick o schema (public.permissions) e insert raw SQL.
    // \x27 e \x22 sono gli apici, per non annidarli nella stringa.
    // Tredicesimo giro: builder incatenato (where(...)->firstOrCreate),
    // istanza senza parentesi (new Permission; ->save()), alias tabella
    // (permissions as p), INSERT IGNORE / REPLACE, DB::unprepared.
    return '/(?:Permission|getPermissionModel\(\)|GetPermissionModelAction::class\)->execute\(\))'
        .'::(?:findOrCreate|firstOrCreate|updateOrCreate|forceCreate|create|insertOrIgnore|upsert|insert|firstOrNew)\('
        .'|Permission::query\(\)\s*->\s*(?:create|forceCreate|insert|insertOrIgnore|upsert|firstOrCreate|updateOrCreate|firstOrNew)\('
        .'|Permission::[^;]*?->\s*(?:firstOrCreate|updateOrCreate|firstOrNew)\('
        .'|new\s+Permission\b'
        .'|->permissions\(\)\s*->\s*(?:create|firstOrCreate|updateOrCreate|forceCreate|insert|upsert|save|saveMany)\('
        .'|DB::(?:table\(\s*[\x27\x22][`\w.]*permissions(?:\s+(?:as\s+)?\w+)?[`\x27\x22]|connection\([^)]*\)\s*->\s*table\(\s*[\x27\x22][`\w.]*permissions(?:\s+(?:as\s+)?\w+)?[`\x27\x22])'
        .'|DB::(?:insert|statement|unprepared)\(\s*[\x27\x22]\s*(?:insert\s+(?:ignore\s+)?into|replace\s+into)\s+[`\w.]*permissions\b/i';
}

/** @return list<string> percorsi relativi a `Modules/` dei seeder di ogni modulo */
function issue104SeederPhpFiles(): array
{
    $paths = [];

    foreach (new DirectoryIterator(base_path('Modules')) as $module) {
        $seederDir = $module->getPathname().'/database/seeders';
        if ($module->isDot() || ! $module->isDir() || ! is_dir($seederDir)) {
            continue;
        }
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($seederDir)) as $file) {
            /** @var SplFileInfo $file */
            if ($file->isFile() && $file->getExtension() === 'php') {
                $paths[] = $module->getFilename().'/database/seeders/'
                    .str_replace($seederDir.'/', '', $file->getPathname());
            }
        }
    }

    sort($paths);

    return $paths;
}

it('extracts a non-empty controlled and seeded permission set', function (): void {
    // Senza questi assert il confronto passerebbe in silenzio con scansioni vuote.
    expect(issue104CheckedPermissions())->not->toBeEmpty()
        ->and(issue104SeededPermissions())->not->toBeEmpty();
});

it('declares every controlled permission in the seeder catalog', function (): void {
    $missing = array_values(array_diff(issue104CheckedPermissions(), issue104SeededPermissions()));

    expect($missing)->toBeEmpty(
        'Permissions checked in code but not declared in PermissionSeeder (Fase 1, #104): '.implode(', ', $missing)
    );
});

it('uses only literal permission names, so the catalog scan cannot be bypassed', function (): void {
    $calls = 0;
    $literals = 0;

    foreach (issue104AppPhpFiles() as $path) {
        $content = file_get_contents($path);
        // Si salta la definizione del metodo: `hasPermissionToOrCreate(string $permission`.
        $calls += preg_match_all('/->hasPermissionToOrCreate\(/', $content);
        $literals += count(issue104LiteralPermissionNames($content, 'hasPermissionToOrCreate'));
        if (preg_match_all('/->hasPermissionToOrCreate\\(\\s*self::([A-Z_][A-Z0-9_]*)/', $content, $constCalls) > 0) {
            $constants = issue104ClassStringConstants($content);
            foreach ($constCalls[1] as $constName) {
                $literals += isset($constants[$constName]) ? 1 : 0;
            }
        }
    }

    expect($calls)->toBeGreaterThan(0)
        ->and($literals)->toBe($calls, 'hasPermissionToOrCreate() con un nome non letterale ne in costante risolvibile: il drift test non lo vede');
});

it('creates permissions only from the allowed places', function (): void {
    // Solo il trait, e solo con auto_create_missing acceso: le pagine ruolo creavano
    // permessi da chiavi form inventate e azzeravano quelli del ruolo a ogni salvataggio
    // (RoleForm non ha campi permesso), tolte nel secondo giro #104.
    $allowed = [
        'User/app/Models/Traits/HasSpatiePermission.php',
    ];
    $found = [];

    foreach (issue104AppPhpFiles() as $path) {
        if (preg_match(issue104PermissionCreationPattern(), issue104CodeWithoutComments($path)) === 1) {
            $found[] = str_replace(base_path('Modules').'/', '', $path);
        }
    }

    sort($found);

    expect($found)->not->toBeEmpty()
        ->and(array_values(array_diff($found, $allowed)))->toBeEmpty(
            'Permessi creati fuori dall\'elenco ammesso (#104, ADR User 0008): '.implode(', ', array_diff($found, $allowed))
        );
});

it('declares every plain hasPermissionTo check outside generated policies', function (): void {
    $checked = issue104PlainCheckedPermissions();
    $missing = array_values(array_diff($checked, issue104SeededPermissions()));

    expect($checked)->not->toBeEmpty()
        ->and($missing)->toBeEmpty(
            'hasPermissionTo() semplice fuori dalle policy generate, nome assente dal catalogo (#104): '.implode(', ', $missing)
        );
});

it('creates permissions from seeders only in the declared catalogs', function (): void {
    $allowed = [
        'Quaeris/database/seeders/RoleMatrixSeeder.php',
        'User/database/seeders/PermissionSeeder.php',
    ];
    $found = [];

    foreach (issue104SeederPhpFiles() as $relative) {
        $content = issue104CodeWithoutComments(base_path('Modules').'/'.$relative);
        if (preg_match(issue104PermissionCreationPattern(), $content) === 1) {
            $found[] = $relative;
        }
    }

    sort($found);

    expect($found)->not->toBeEmpty()
        ->and(array_values(array_diff($found, $allowed)))->toBeEmpty(
            'Seeder che crea permessi fuori dal catalogo dichiarato (#104): '.implode(', ', array_diff($found, $allowed))
        );
});

it('uses only literal or declared-dynamic plain hasPermissionTo names outside generated policies', function (): void {
    // Nome costruito a runtime: ammesso solo dove il perimetro e' gia'
    // governato altrove, dichiarato qui col motivo. Ogni altra chiamata
    // semplice fuori policy deve essere letterale o costante risolvibile,
    // o il catalogo non la vede (undicesimo giro #104).
    $declaredDynamic = [
        // Matrice ruolo-permesso Quaeris: nome da policy+abilita', nomi
        // seminati da RoleMatrixSeeder e guardati dalla matrice (#120).
        'Quaeris/app/Actions/Authorization/GetRoleMatrixVerdictByAbilityAction.php',
        // Il trait stesso: riceve il nome dal chiamante letterale.
        'User/app/Models/Traits/HasSpatiePermission.php',
        // Wrapper di pagina: riceve il nome dal chiamante; nessun
        // chiamante in app/ oggi, una sottoclasse nuova resta visibile
        // qui se il wrapper cambia.
        'Xot/app/Filament/Pages/XotBasePage.php',
    ];
    foreach ($declaredDynamic as $declared) {
        expect(is_file(base_path('Modules').'/'.$declared))->toBeTrue($declared.' dichiarato dinamico ma non esiste piu');
    }

    $offenders = [];
    foreach (issue104AppPhpFiles() as $path) {
        if (str_contains($path, '/Models/Policies/') || str_contains($path, '/Contracts/')) {
            continue;
        }
        $relative = str_replace(base_path('Modules').'/', '', $path);
        if (in_array($relative, $declaredDynamic, true)) {
            continue;
        }
        $code = issue104CodeWithoutComments($path);
        $calls = preg_match_all('/->hasPermissionTo\(/', $code);
        if ($calls === 0) {
            continue;
        }
        // Concatenato ('vero'.'.view') non e' un letterale (quattordicesimo
        // giro #104): contarlo qui lasciava passare un nome che
        // l'estrazione per il catalogo non vedeva.
        $literals = count(issue104LiteralPermissionNames($code, 'hasPermissionTo'));
        if (preg_match_all('/->hasPermissionTo\(\s*self::([A-Z_][A-Z0-9_]*)/', $code, $constCalls) > 0) {
            $constants = issue104ClassStringConstants($code);
            foreach ($constCalls[1] as $constName) {
                $literals += isset($constants[$constName]) ? 1 : 0;
            }
        }
        if ($literals !== $calls) {
            $offenders[] = $relative.' ('.$literals.'/'.$calls.' letterali)';
        }
    }

    expect($offenders)->toBe([], 'hasPermissionTo() semplice con nome non letterale ne dichiarato: '.implode(', ', $offenders));
});

it('recognizes every permission creation form, not only the historic statics', function (): void {
    foreach ([
        'Permission::forceCreate($row)',
        'new Permission($row)',
        '$role->permissions()->create($row)',
        'DB::table(\'permissions\')->insert($row)',
        "DB::connection('x')->table(\"permissions\")",
    ] as $form) {
        expect(preg_match(issue104PermissionCreationPattern(), $form))->toBe(1, $form);
    }
    expect(preg_match(issue104PermissionCreationPattern(), 'Permission::query()->whereName($name)'))->toBe(0);
});

it('extracts double-quoted permission names and recognizes raw creation forms', function (): void {
    // Dodicesimo giro (#104): il nome in doppi apici contava come
    // letterale nella guardia di forma ma NON veniva estratto per il
    // confronto col catalogo: hasPermissionTo("inventato") passava.
    expect(issue104LiteralPermissionNames('$u->hasPermissionTo("inventato.view"); $u->hasPermissionTo(\'vero.view\');', 'hasPermissionTo'))
        ->toBe(['inventato.view', 'vero.view'])
        ->and(issue104LiteralPermissionNames('$u->hasPermissionToOrCreate("inventato.create");', 'hasPermissionToOrCreate'))
        ->toBe(['inventato.create']);

    foreach ([
        'Permission::query()->create($row)',
        'Permission::query()->insert($row)',
        "DB::table('`permissions`')->insert(\$row)",
        'DB::table("public.permissions")->insert($row)',
        "DB::insert('insert into permissions (name) values (?)', [\$name])",
        "DB::statement('INSERT INTO `permissions` (name) VALUES (?)')",
    ] as $form) {
        expect(preg_match(issue104PermissionCreationPattern(), $form))->toBe(1, $form);
    }
});

it('recognizes chained firstOrNew, bare new, table alias and insert-ignore creation forms', function (): void {
    // Tredicesimo giro (#104): la creazione via builder incatenato
    // (Permission::where(...)->firstOrCreate), istanza senza parentesi
    // (new Permission; ->save()), alias tabella e INSERT IGNORE/REPLACE
    // sfuggivano alla regex; un nome concatenato ('a'.'.view') veniva
    // estratto come letterale 'a' e passava il confronto col catalogo.
    foreach ([
        'Permission::whereName($name)->firstOrCreate($row)',
        'Permission::where("name", $name)->updateOrCreate($row)',
        'Permission::whereName($name)->firstOrNew($row)->save()',
        '$permission = new Permission; $permission->save();',
        "DB::table('permissions as p')->insert(\$row)",
        "DB::statement('insert ignore into permissions (name) values (?)')",
        "DB::unprepared('replace into permissions (name) values (?)')",
        '$role->permissions()->insert($row)',
    ] as $form) {
        expect(preg_match(issue104PermissionCreationPattern(), $form))->toBe(1, $form);
    }

    expect(issue104LiteralPermissionNames("\$u->hasPermissionTo('vero'.'.view');", 'hasPermissionTo'))->toBe([])
        ->and(issue104LiteralPermissionNames("\$u->hasPermissionTo('vero.view');", 'hasPermissionTo'))->toBe(['vero.view']);
});

/** @return list<string> percorsi delle viste Blade di ogni modulo */
function issue104BladeFiles(): array
{
    $paths = [];

    foreach (new DirectoryIterator(base_path('Modules')) as $module) {
        $viewDir = $module->getPathname().'/resources/views';
        if ($module->isDot() || ! $module->isDir() || ! is_dir($viewDir)) {
            continue;
        }

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewDir)) as $file) {
            /** @var SplFileInfo $file */
            if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
                $paths[] = $file->getPathname();
            }
        }
    }

    return $paths;
}

/**
 * Nomi letterali controllati via Gate/spatie fuori da `hasPermissionTo()`
 * in un frammento di codice: `can()/cannot()/cant('nome')` a un
 * argomento (con un modello come secondo argomento e' un'abilita' di
 * policy, non un permesso), `Gate::allows()/denies()/check('nome')`
 * idem, `Gate::any()/none([...])`, direttive Blade
 * `@can/@cannot/@canany`, `checkPermissionTo()`,
 * `hasDirectPermission()`, `canAny()/hasAnyPermission()/
 * hasAllPermissions()/hasAnyDirectPermission()/
 * hasAllDirectPermissions()` con lista letterale o variadica.
 * Quattordicesimo giro (#104): la vista auth-button controllava
 * `can('access-admin')`, permesso mai seminato, e nessuna guardia
 * scansionava le Blade ne' `can()`. Quindicesimo: le altre forme
 * dello stesso controllo (facade, direttiva, variadico) sfuggivano
 * ancora.
 *
 * @return list<string>
 */
function issue104GateCheckedPermissionsInCode(string $code): array
{
    /** @var array<string, true> $names */
    $names = [];
    $add = static function (string $name) use (&$names): void {
        $names[$name] = true;
    };
    $addLiteralsIn = static function (string $fragment) use ($add): void {
        if (preg_match_all('/\'([^\']+)\'|"([^"]+)"/', $fragment, $items, PREG_SET_ORDER) > 0) {
            foreach ($items as $item) {
                $add(($item[1] ?? '') !== '' ? $item[1] : ($item[2] ?? ''));
            }
        }
    };

    foreach (['checkPermissionTo', 'hasDirectPermission'] as $method) {
        foreach (issue104LiteralPermissionNames($code, $method) as $name) {
            $add($name);
        }
    }

    // can/cannot/cant e Gate::allows/denies/check a un argomento, o
    // con secondo argomento array di argomenti: con un modello e'
    // abilita' di policy. Anche la direttiva Blade @can/@cannot.
    if (preg_match_all('/(?:->(?:can|cannot|cant)|Gate::(?:allows|denies|check)|@(?:can|cannot))\(\s*(?:\'([^\']+)\'|"([^"]+)")(?!\s*\.)\s*(?:\)|,\s*\[)/', $code, $matches, PREG_SET_ORDER) > 0) {
        foreach ($matches as $match) {
            $add(($match[1] ?? '') !== '' ? $match[1] : ($match[2] ?? ''));
        }
    }

    // Liste letterali: canAny e varianti spatie, Gate::any/none,
    // @canany. La lista seguita da un modello e' abilita' di policy
    // (`canAny(['view'], $record)`), quindi vale solo se dopo la
    // lista la chiamata chiude o passa un array di argomenti.
    if (preg_match_all('/(?:->(?:canAny|cannotAny|hasAnyPermission|hasAllPermissions|hasAnyDirectPermission|hasAllDirectPermissions)|Gate::(?:any|none)|@canany)\(\s*\[([^\]]*)\]\s*(?:\)|,\s*\[|,\s*null\s*\))/', $code, $lists, PREG_SET_ORDER) > 0) {
        foreach ($lists as $list) {
            $addLiteralsIn($list[1]);
        }
    }

    // Forme variadiche spatie: hasAnyPermission('a', 'b') o a
    // stringa singola. Un nome concatenato non e' letterale: il
    // frammento con concatenazione si salta, come nelle altre
    // estrazioni.
    if (preg_match_all('/->(?:hasAnyPermission|hasAllPermissions|hasAnyDirectPermission|hasAllDirectPermissions)\(([^)]*)\)/', $code, $calls, PREG_SET_ORDER) > 0) {
        foreach ($calls as $call) {
            if (str_contains($call[1], '.') && preg_match('/[\'"]\s*\.\s*[\'"]/', $call[1]) === 1) {
                continue;
            }
            $addLiteralsIn($call[1]);
        }
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

/**
 * Abilita' definite con `Gate::define('nome', ...)` in app/: sono
 * abilita' di gate (`viewPulse`, `benchmark`), non permessi spatie,
 * quindi non stanno nel catalogo seminato e non devono risultare
 * mancanti (quindicesimo giro #104).
 *
 * @return list<string>
 */
function issue104DefinedGateAbilities(): array
{
    /** @var array<string, true> $names */
    $names = [];

    foreach (issue104AppPhpFiles() as $path) {
        $code = issue104CodeWithoutComments($path);
        if (preg_match_all('/Gate::define\(\s*(?:\'([^\']+)\'|"([^"]+)")/', $code, $matches, PREG_SET_ORDER) > 0) {
            foreach ($matches as $match) {
                $names[($match[1] ?? '') !== '' ? $match[1] : ($match[2] ?? '')] = true;
            }
        }
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

/**
 * In app/ e nelle viste Blade, fuori dalle policy generate e dalle
 * abilita' `Gate::define()`.
 *
 * @return list<string>
 */
function issue104GateCheckedPermissions(): array
{
    /** @var array<string, true> $names */
    $names = [];

    foreach (issue104AppPhpFiles() as $path) {
        if (str_contains($path, '/Models/Policies/')) {
            continue;
        }
        foreach (issue104GateCheckedPermissionsInCode(issue104CodeWithoutComments($path)) as $name) {
            $names[$name] = true;
        }
    }

    foreach (issue104BladeFiles() as $path) {
        $blade = file_get_contents($path);
        $blade = preg_replace('/\{\{--.*?--\}\}/s', '', $blade) ?? $blade;
        foreach (issue104GateCheckedPermissionsInCode($blade) as $name) {
            $names[$name] = true;
        }
    }

    foreach (issue104DefinedGateAbilities() as $defined) {
        unset($names[$defined]);
    }

    $sorted = array_keys($names);
    sort($sorted);

    return $sorted;
}

it('declares every gate-checked permission in app and blade views in the seeder catalog', function (): void {
    $checked = issue104GateCheckedPermissions();
    $missing = array_values(array_diff($checked, issue104SeededPermissions()));

    expect($missing)->toBeEmpty(
        'can()/checkPermissionTo()/canAny() con nome assente dal catalogo, viste Blade incluse (#104): '.implode(', ', $missing)
    );
});

it('extracts gate facade, blade directive and spatie variadic permission checks', function (): void {
    // Quindicesimo giro (#104): la guardia del quattordicesimo vedeva
    // `->can('nome')` in app/ e Blade, ma non le altre forme dello
    // stesso controllo: `Gate::allows('inventato')` (facade, un solo
    // argomento: con un modello e' abilita' di policy), `@can('nome')`
    // in Blade (direttiva, non `->can(`), `cannot()/cant()`,
    // `hasAnyPermission('a', 'b')` variadico o a stringa singola (la
    // lista letterale era l'unica forma estratta) e
    // `hasDirectPermission('nome')`. Un nome inventato in una di
    // queste forme restava fuori dal catalogo in silenzio, come
    // `access-admin` prima del quattordicesimo giro.
    $code = <<<'PHP'
        Gate::allows('gate.allows');
        Gate::denies("gate.denies");
        Gate::check('gate.check');
        Gate::any(['gate.any-a', 'gate.any-b']);
        Gate::none(['gate.none']);
        Gate::allows('view', $record);
        $user->cannot('user.cannot');
        $user->cant('user.cant');
        $user->cannot('update', $record);
        $user->hasAnyPermission('spatie.any-a', 'spatie.any-b');
        $user->hasAnyPermission('spatie.single');
        $user->hasAllPermissions(['spatie.all']);
        $user->hasDirectPermission('spatie.direct');
        $user->hasAnyDirectPermission('spatie.direct-any');
        $user->hasAllDirectPermissions('spatie.direct-all-a', 'spatie.direct-all-b');
        @can('blade.can')
        @cannot('blade.cannot')
        @canany(['blade.any-a', 'blade.any-b'])
        @can('view', $record)
        PHP;

    expect(issue104GateCheckedPermissionsInCode($code))->toBe([
        'blade.any-a',
        'blade.any-b',
        'blade.can',
        'blade.cannot',
        'gate.allows',
        'gate.any-a',
        'gate.any-b',
        'gate.check',
        'gate.denies',
        'gate.none',
        'spatie.all',
        'spatie.any-a',
        'spatie.any-b',
        'spatie.direct',
        'spatie.direct-all-a',
        'spatie.direct-all-b',
        'spatie.direct-any',
        'spatie.single',
        'user.cannot',
        'user.cant',
    ]);
});
