<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Policies;

use FilesystemIterator;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use Mockery\MockInterface;
use Nwidart\Modules\Facades\Module;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;
use Modules\Xot\Contracts\UserContract;
use PHPUnit\Framework\Assert;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionMethod;
use SplFileInfo;

use function in_array;
use function is_string;
use function Safe\class_parents;
use function Safe\file_get_contents;
use function Safe\preg_match;
use function Safe\realpath;

uses(TestCase::class)->group('no-user-db');

/*
 * Quarto giro (laraxot/module_quaeris_fila5#104, #120): le abilita' di
 * massa/export mancanti nelle policy generate di nove moduli (misurate:
 * 86 policy, 946 metodi di massa + 172 di export) e la via indiretta a
 * super-admin tramite `negate-super-admin`.
 *
 * Filament considera consentita un'abilita' che la policy non dichiara:
 * chi aveva `viewAny` su una risorsa Chart/Cms/Gdpr/Geo/Lang/Limesurvey/
 * Media/Setting/Tenant poteva usare eliminazione massiva, collegamento
 * relazioni ed export senza nessuna guardia, perche' le loro policy base
 * non dichiaravano quei metodi (a differenza di Xot/Quaeris/Job/User).
 *
 * E `Role::restrictAssignableBy()` escludeva solo `super-admin`: chi
 * amministra gli utenti (`admin`/`user::admin`) poteva assegnarsi
 * `negate-super-admin` dal form o da AttachRole e poi invertire il ruolo
 * con `toggleSuperAdmin()`, diventando super-admin aggirando
 * `mayAssignSuperAdmin()`.
 *
 * Niente database: riflessione sulle classi vere, query costruita senza
 * eseguirla, doppi utente.
 *
 * Quinto giro (#104, #163): la guardia sopra guarda le policy che esistono.
 * Una risorsa il cui modello non ha nessuna policy sfuggiva: Filament
 * (get_authorization_response, strict spento) consente ogni abilita' a chi
 * apre il pannello, operatore compreso. Misurate sei risorse senza policy:
 * le tre AI, Attachment (Cms), NotificationLog (Notify, query gia'
 * ristretta ma edit/delete/export aperti) e SsoProvider (User, con
 * client_secret e role_mapping). E detachAny/dissociateAny, interrogate da
 * InteractsWithRelationshipTable, non erano nella lista delle abilita'.
 */

/*
 * Sesto giro (#104): le scansioni erano a un solo livello
 * (`Resources/*Resource.php`, `Policies/*Policy.php`). Una risorsa
 * annidata sotto un'altra (`SurveyPdfResource/Resources/QuestionCharts/
 * QuestionChartResource`, risorsa figlia vera su dev) sfuggiva alla
 * guardia: se il suo modello non avesse avuto policy, Filament avrebbe
 * consentito tutto in silenzio. Ora la scansione e' ricorsiva sotto
 * `app/Filament` e `app/Models/Policies` di ogni modulo (le fixture di
 * test stanno fuori da `app/` e restano fuori), e la risorsa annidata
 * nota deve risultare nella scansione, o la dichiarazione e' marcia.
 */

/**
 * File `*{$suffix}.php` sotto le cartelle date, a ogni profondita'.
 *
 * @param  list<string>  $roots
 * @return list<string>
 */
function failClosedGuardFiles(array $roots, string $suffix): array
{
    $files = [];
    foreach ($roots as $root) {
        if (! is_dir($root)) {
            continue;
        }
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        );
        foreach ($iterator as $file) {
            if ($file instanceof SplFileInfo && $file->isFile() && str_ends_with($file->getFilename(), $suffix.'.php')) {
                $files[] = $file->getPathname();
            }
        }
    }
    sort($files);

    return $files;
}

/**
 * Radici `app/<$sub>` di ogni modulo ABILITATO.
 *
 * Un modulo presente su disco ma spento in modules_statuses.json (es. AI in un progetto che non lo usa)
 * non e' caricato dall'autoload ne' registrato nel pannello: le sue classi non esistono a runtime e
 * Filament non ne espone le risorse, quindi non c'e' niente da guardare.
 *
 * @return list<string>
 */
function failClosedGuardRoots(string $sub): array
{
    $roots = [];
    foreach (Module::allEnabled() as $module) {
        $roots[] = $module->getPath().'/app/'.$sub;
    }
    sort($roots);

    return $roots;
}

/**
 * Le policy del campione stanno in moduli diversi senza una base comune: l'abilita' si chiama per nome.
 *
 * @param  class-string  $policyClass
 */
function failClosedGuardAbility(string $policyClass, string $ability, object|string ...$arguments): mixed
{
    return (new ReflectionMethod($policyClass, $ability))->invoke(new $policyClass, ...$arguments);
}

test('ogni policy concreta del monorepo dichiara le abilita che Filament interroga', function (): void {
    $abilities = [
        'viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete',
        'deleteAny', 'forceDeleteAny', 'restoreAny', 'reorder', 'replicate',
        'attach', 'detach', 'detachAny', 'associate', 'dissociate', 'dissociateAny', 'xlsExport', 'graduatoriaPdf',
    ];

    $files = failClosedGuardFiles(failClosedGuardRoots('Models/Policies'), 'Policy');
    Assert::assertNotEmpty($files);

    $checked = 0;
    foreach ($files as $file) {
        $source = file_get_contents($file);
        Assert::assertSame(1, preg_match('/^namespace ([^;]+);/m', $source, $matches), $file.' senza namespace');
        $class = ($matches[1] ?? '').'\\'.basename($file, '.php');
        Assert::assertTrue(class_exists($class), $class.' non esiste ('.$file.')');
        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract()) {
            continue;
        }
        $checked++;
        foreach ($abilities as $ability) {
            Assert::assertTrue(
                $reflection->hasMethod($ability),
                $class.' non dichiara '.$ability.'(): Filament la considera consentita',
            );
        }
    }
    Assert::assertGreaterThan(100, $checked, 'la scansione deve coprire il monorepo, non un modulo');
});

test('le policy generate negano massa ed export a chi non e super-admin ne admin del modulo', function (): void {
    /** @var MockInterface&UserContract $user */
    $user = Mockery::mock(UserContract::class);
    $user->shouldReceive('hasRole')->andReturnFalse();
    $record = new class extends Model {};

    $samples = [
        'Modules\\Chart\\Models\\Policies\\ChartPolicy',
        'Modules\\Cms\\Models\\Policies\\PagePolicy',
        'Modules\\Gdpr\\Models\\Policies\\ConsentPolicy',
        'Modules\\Geo\\Models\\Policies\\ComunePolicy',
        'Modules\\Lang\\Models\\Policies\\TranslationPolicy',
        'Modules\\Limesurvey\\Models\\Policies\\ExtraPolicy',
        'Modules\\Media\\Models\\Policies\\MediaPolicy',
        'Modules\\Setting\\Models\\Policies\\SettingPolicy',
        'Modules\\Tenant\\Models\\Policies\\DomainPolicy',
    ];

    // Il campione copre piu' progetti: si verificano le policy dei moduli installati qui.
    $checked = 0;
    foreach ($samples as $policyClass) {
        if (! class_exists($policyClass)) {
            continue;
        }
        $checked++;
        foreach (['deleteAny', 'forceDeleteAny', 'restoreAny', 'attach', 'xlsExport', 'graduatoriaPdf'] as $ability) {
            Assert::assertFalse(failClosedGuardAbility($policyClass, $ability, $user), $policyClass.' '.$ability);
        }
        Assert::assertFalse(failClosedGuardAbility($policyClass, 'detach', $user, $record), $policyClass.' detach');
    }
    Assert::assertGreaterThan(0, $checked);
});

test('negate-super-admin non e assegnabile da chi non e super-admin', function (): void {
    $actor = static function (string ...$roles): UserContract {
        /** @var MockInterface&UserContract $user */
        $user = Mockery::mock(UserContract::class);
        $user->shouldReceive('hasRole')->andReturnUsing(
            static fn (string|array $role): bool => array_filter(is_array($role) ? $role : [$role], static fn (mixed $name): bool => in_array($name, $roles, true)) !== []
        );

        return $user;
    };

    foreach ([null, $actor(), $actor('admin'), $actor('user::admin'), $actor('quaeris::admin')] as $nonSuper) {
        $bindings = Role::restrictAssignableBy(Role::query(), $nonSuper)->getBindings();
        Assert::assertContains('super-admin', $bindings, 'super-admin deve restare fuori dalle opzioni');
        Assert::assertContains(
            'negate-super-admin',
            $bindings,
            'negate-super-admin si inverte in super-admin con toggleSuperAdmin(): assegnarlo equivale ad assegnare super-admin',
        );
    }

    $superBindings = Role::restrictAssignableBy(Role::query(), $actor('super-admin'))->getBindings();
    Assert::assertNotContains('negate-super-admin', $superBindings, 'il super-admin assegna anche il ruolo di negazione');
});

afterEach(function (): void {
    Mockery::close();
});

test('ogni risorsa Filament ha una policy: senza, Filament consente tutto a chi apre il pannello', function (): void {
    // Modello risolto a runtime (XotData/Passport) o risorsa senza modello:
    // la policy si verifica sul modello concreto del progetto, non qui.
    // Ogni voce deve esistere ancora, o la dichiarazione e' marcia.
    $dynamicModel = [
        'Modules\\Job\\Filament\\Resources\\JobBatchResource',
        'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthClientResource',
        'Modules\\User\\Filament\\Resources\\ClientResource',
        'Modules\\User\\Filament\\Resources\\OauthClientResource',
        'Modules\\User\\Filament\\Resources\\TeamResource',
        'Modules\\User\\Filament\\Resources\\TenantResource',
        'Modules\\User\\Filament\\Resources\\UserResource',
    ];
    foreach ($dynamicModel as $declared) {
        Assert::assertTrue(class_exists($declared), $declared.' dichiarata a modello dinamico ma non esiste piu');
    }

    $files = failClosedGuardFiles(failClosedGuardRoots('Filament'), 'Resource');
    Assert::assertNotEmpty($files);
    // La risorsa figlia annidata vera: se la scansione torna a un livello,
    // questa asserzione cade prima che una risorsa senza policy sfugga.
    // Vale dove il modulo Quaeris e' installato.
    $nested = __DIR__.'/../../../../Quaeris/app/Filament/Resources/SurveyPdfResource/Resources/QuestionCharts/QuestionChartResource.php';
    if (is_dir(__DIR__.'/../../../../Quaeris')) {
        Assert::assertContains(
            realpath($nested),
            array_map(static fn (string $file): string => realpath($file), $files),
            'la scansione deve includere le risorse annidate sotto un altra risorsa',
        );
    }

    $checked = 0;
    $missing = [];
    foreach ($files as $file) {
        Assert::assertIsString($file);
        $source = file_get_contents($file);
        Assert::assertSame(1, preg_match('/^namespace ([^;]+);/m', $source, $matches), $file.' senza namespace');
        $namespace = $matches[1] ?? '';
        Assert::assertNotSame('', $namespace, $file.' senza namespace');
        $resource = $namespace.'\\'.basename($file, '.php');
        Assert::assertTrue(class_exists($resource), $resource.' non esiste ('.$file.')');
        $reflection = new ReflectionClass($resource);
        if ($reflection->isAbstract()) {
            continue;
        }
        $model = $reflection->getProperty('model')->getValue();
        if (! is_string($model) || $model === '') {
            Assert::assertContains(
                $resource,
                $dynamicModel,
                $resource.' senza modello statico e non dichiarata a modello dinamico',
            );

            continue;
        }
        $checked++;

        // Le due forme che Laravel indovina (Gate::guessPolicyName), anche
        // sui genitori del modello: e' cosi' che Filament trova la policy.
        $candidates = [];
        /** @var list<class-string> $modelClasses */
        $modelClasses = array_merge([$model], class_parents($model));
        foreach ($modelClasses as $modelClass) {
            $parts = explode('\\', $modelClass);
            $basename = array_pop($parts);
            $candidates[] = implode('\\', $parts).'\\Policies\\'.$basename.'Policy';
            foreach ($parts as $index => $segment) {
                if ($segment === 'Models') {
                    $replaced = $parts;
                    $replaced[$index] = 'Policies';
                    $candidates[] = implode('\\', $replaced).'\\'.$basename.'Policy';
                    break;
                }
            }
        }
        $hasPolicy = array_filter($candidates, static fn (string $candidate): bool => class_exists($candidate)) !== [];
        if (! $hasPolicy) {
            $missing[] = $resource.' -> '.$model;
        }
    }

    Assert::assertGreaterThan(70, $checked, 'la scansione deve coprire le risorse del monorepo');
    Assert::assertSame([], $missing, "risorse senza policy (Filament consente tutto all'operatore del pannello):\n".implode("\n", $missing));
});

// Policy di piu' moduli: i dati sono stringhe, non classi importate, perche' un modulo opzionale
// (es. AI) puo' non essere installato nel progetto. In quel caso il caso e' saltato, in modo visibile.
test('le policy nuove negano il CRUD all operatore e lasciano passare admin del modulo e super-admin', function (string $policyClass, string $adminRole, string $modelClass): void {
    if (! class_exists($policyClass) || ! class_exists($modelClass)) {
        $this->markTestSkipped($policyClass.': modulo non installato in questo progetto');
    }

    $actor = static function (string ...$roles): UserContract {
        /** @var MockInterface&UserContract $user */
        $user = Mockery::mock(UserContract::class);
        $user->shouldReceive('hasRole')->andReturnUsing(
            static fn (string|array $role): bool => array_filter(is_array($role) ? $role : [$role], static fn (mixed $name): bool => in_array($name, $roles, true)) !== []
        );

        return $user;
    };

    $record = new $modelClass;
    $operator = $actor(str_replace('::admin', '::operator', $adminRole));

    Assert::assertNull(failClosedGuardAbility($policyClass, 'before', $operator, 'viewAny'), $policyClass.' before operatore');
    foreach (['viewAny', 'create', 'deleteAny', 'xlsExport'] as $ability) {
        Assert::assertFalse(failClosedGuardAbility($policyClass, $ability, $operator), $policyClass.' '.$ability);
    }
    foreach (['view', 'update', 'delete', 'restore', 'forceDelete'] as $ability) {
        Assert::assertFalse(failClosedGuardAbility($policyClass, $ability, $operator, $record), $policyClass.' '.$ability);
    }

    Assert::assertTrue(failClosedGuardAbility($policyClass, 'before', $actor($adminRole), 'update'), $policyClass.' admin modulo');
    Assert::assertTrue(failClosedGuardAbility($policyClass, 'before', $actor('super-admin'), 'update'), $policyClass.' super-admin');
    // L'admin di un altro modulo non passa: il bypass e' del proprio.
    Assert::assertNull(failClosedGuardAbility($policyClass, 'before', $actor('quaeris::admin'), 'update'), $policyClass.' admin altrui');
})->with([
    // policy => [policy, ruolo admin del modulo, modello]
    'AI AiActionProposal' => ['Modules\\AI\\Models\\Policies\\AiActionProposalPolicy', 'ai::admin', 'Modules\\AI\\Models\\AiActionProposal'],
    'AI AiKnowledgeEntry' => ['Modules\\AI\\Models\\Policies\\AiKnowledgeEntryPolicy', 'ai::admin', 'Modules\\AI\\Models\\AiKnowledgeEntry'],
    'AI AiProspect' => ['Modules\\AI\\Models\\Policies\\AiProspectPolicy', 'ai::admin', 'Modules\\AI\\Models\\AiProspect'],
    'Cms Attachment' => ['Modules\\Cms\\Models\\Policies\\AttachmentPolicy', 'cms::admin', 'Modules\\Cms\\Models\\Attachment'],
    'Notify NotificationLog' => ['Modules\\Notify\\Models\\Policies\\NotificationLogPolicy', 'notify::admin', 'Modules\\Notify\\Models\\NotificationLog'],
    'User SsoProvider' => ['Modules\\User\\Models\\Policies\\SsoProviderPolicy', 'user::admin', 'Modules\\User\\Models\\SsoProvider'],
]);
