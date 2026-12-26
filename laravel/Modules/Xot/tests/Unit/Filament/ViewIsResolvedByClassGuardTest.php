<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Filament;

use Filament\Support\Components\ViewComponent;
use Illuminate\Support\Facades\View;
use Livewire\Component;
use Modules\Xot\Actions\View\GetViewByClassAction;
use Modules\Xot\Filament\Forms\Components\XotBaseField;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Tables\Columns\XotBaseViewColumn;
use Modules\Xot\Filament\Traits\GetViewByClass;
use Modules\Xot\Filament\Widgets\XotBaseInfolistWidget;
use Modules\Xot\Filament\Widgets\XotBaseSchemaWidget;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Modules\Xot\Tests\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use ReflectionProperty;
use Throwable;

use function Safe\class_parents;
use function Safe\class_uses;
use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * Guardia dell'ADR Xot 0050: la vista si ricava dalla classe, la sottoclasse non la dichiara.
 *
 * Una `$view` e' ridondante solo se TUTTE queste cose sono vere (togliere la riga non cambia getView()):
 *   - e' uguale al nome che GetViewByClassAction ricava dalla classe;
 *   - la classe e' una foglia (nessuna classe del progetto la estende) e non e' astratta: la `$view` di una
 *     astratta e' il contratto dei figli (BaseSettingPage, ListLogActivities, RowWidget);
 *   - il padre non porta una `$view` propria valida (Notify\SettingPage estende BaseSettingPage: senza la sua
 *     riga erediterebbe `xot::filament.pages.base-setting`);
 *   - una base che applica la convenzione sta nella catena (XotBasePage, XotBaseWidget, il trait
 *     GetViewByClass...): senza quella la riga serve (Media VideoEntry estende Entry di Filament).
 * Le eccezioni che restano sono volute: la vista dichiarata esiste e la convenzione non trova nulla.
 * Le pagine delle Resource (HasConventionalView: la convenzione vince sulla `$view`) hanno un'altra regola e il loro
 * cricchetto, XotBaseSubclassesDoNotDeclareViewTest: qui non rientrano.
 *
 * @see Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md
 * @see Modules/Xot/app/Filament/Traits/GetViewByClass.php
 */

/**
 * @return list<string> percorsi dei file PHP di app/ di ogni modulo
 */
function viewGuardPhpFiles(): array
{
    $files = [];
    // Safe\glob() e Safe\class_parents() restituiscono `array` senza tipo dei valori: si filtra con is_string().
    foreach (glob(base_path('Modules/*/app'), GLOB_ONLYDIR) as $app) {
        if (! is_string($app)) {
            continue;
        }
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($app, RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if ($file instanceof \SplFileInfo && $file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }
    }
    sort($files);

    return $files;
}

/**
 * Le classi del progetto con una `$view` dichiarata come stringa letterale (le righe commentate non contano).
 *
 * @return list<array{class: class-string, file: string, view: string, line: int}>
 */
function viewGuardDeclarations(): array
{
    $pattern = '/^[ \t]*(?:(?:public|protected|private)[ \t]+)?(?:static[ \t]+)?\??string[ \t]+\$view[ \t]*=[ \t]*\'([^\']*)\'[ \t]*;/';
    $found = [];
    foreach (viewGuardPhpFiles() as $path) {
        $source = file_get_contents($path);
        $view = null;
        $line = 0;
        foreach (explode("\n", $source) as $index => $text) {
            if (preg_match($pattern, $text, $hit) === 1 && isset($hit[1])) {
                $view = $hit[1];
                $line = $index + 1;
                break;
            }
        }
        if ($view === null) {
            continue;
        }
        preg_match('/^namespace\s+([^;]+);/m', $source, $namespace);
        preg_match('/^(?:abstract\s+|final\s+|readonly\s+)*class\s+(\w+)/m', $source, $class);
        if (! isset($namespace[1], $class[1])) {
            continue;
        }
        /** @var class-string $fqcn */
        $fqcn = $namespace[1].'\\'.$class[1];
        $found[] = [
            'class' => $fqcn,
            'file' => str_replace(base_path().'/', '', $path),
            'view' => $view,
            'line' => $line,
        ];
    }

    return $found;
}

/**
 * Nomi corti delle classi che qualcuno estende (per distinguere le foglie).
 *
 * @return array<string, true>
 */
function viewGuardExtendedNames(): array
{
    $extended = [];
    foreach (viewGuardPhpFiles() as $path) {
        preg_match_all('/\bextends\s+\\\\?([\w\\\\]+)/', file_get_contents($path), $matches);
        foreach ($matches[1] as $name) {
            $extended[(string) substr((string) strrchr('\\'.$name, '\\'), 1)] = true;
        }
    }

    return $extended;
}

/**
 * @param  class-string  $class
 */
function viewGuardBaseAppliesConvention(string $class): bool
{
    $bases = [
        XotBasePage::class,
        XotBaseWidget::class,
        XotBaseSchemaWidget::class,
        XotBaseInfolistWidget::class,
        XotBaseField::class,
        XotBaseViewColumn::class,
    ];
    foreach ($bases as $base) {
        if (is_subclass_of($class, $base)) {
            return true;
        }
    }
    foreach (class_parents($class) as $parent) {
        if (is_string($parent) && in_array(GetViewByClass::class, class_uses($parent), true)) {
            return true;
        }
    }

    return false;
}

/**
 * @param  ReflectionClass<object>  $parent
 */
function viewGuardParentCarriesOwnView(ReflectionClass $parent): bool
{
    if (! $parent->hasProperty('view')) {
        return false;
    }
    $property = new ReflectionProperty($parent->getName(), 'view');
    if (! str_starts_with($property->getDeclaringClass()->getName(), 'Modules\\')) {
        return false;
    }
    $default = $property->getDefaultValue();

    return is_string($default) && $default !== '';
}

/**
 * @return array<string, string> classe => riga da togliere ("file:riga")
 */
function viewGuardRedundant(): array
{
    $extended = viewGuardExtendedNames();
    $redundant = [];
    foreach (viewGuardDeclarations() as $declaration) {
        $fqcn = $declaration['class'];
        if (! class_exists($fqcn)) {
            continue;
        }
        $class = new ReflectionClass($fqcn);
        $parent = $class->getParentClass();
        if ($class->isAbstract() || $parent === false || isset($extended[$class->getShortName()])) {
            continue;
        }
        if (! viewGuardBaseAppliesConvention($fqcn) || viewGuardParentCarriesOwnView($parent)) {
            continue;
        }
        try {
            $derived = app(GetViewByClassAction::class)->execute($fqcn);
        } catch (Throwable) {
            continue;
        }
        if ($derived === $declaration['view']) {
            $redundant[$fqcn] = $declaration['file'].':'.$declaration['line'];
        }
    }

    return $redundant;
}

/**
 * Eccezioni tollerate per ora, ognuna col motivo. Se una smette di essere ridondante il test lo dice: la riga va tolta da qui.
 *
 * @return array<class-string, string>
 */
function viewGuardKnownRedundant(): array
{
    return [];
}

test('nessuna foglia dichiara una $view uguale a quella ricavata dalla classe', function (): void {
    $redundant = viewGuardRedundant();
    $unexpected = array_diff_key($redundant, viewGuardKnownRedundant());

    expect($unexpected)->toBe(
        [],
        "La vista si ricava dalla classe (ADR Xot 0050): queste righe `\$view` danno la stessa vista che la base ricava da sola.\n"
        .'Si tolgono, dopo aver controllato che getView() su un\'istanza non cambi:'."\n  "
        .implode("\n  ", $unexpected),
    );
});

test('le eccezioni tollerate sono ancora ridondanti, se no si tolgono dall\'elenco', function (): void {
    $stale = array_diff_key(viewGuardKnownRedundant(), viewGuardRedundant());

    expect($stale)->toBe([]);
});

test('ogni $view di un componente Filament o Livewire punta a una vista che esiste', function (): void {
    $missing = [];
    foreach (viewGuardDeclarations() as $declaration) {
        $class = $declaration['class'];
        // Le classi Data del tema hanno un campo `view` che e' configurazione, non la vista di un componente.
        $isComponent = class_exists($class)
            && (is_subclass_of($class, Component::class) || is_subclass_of($class, ViewComponent::class));
        if ($isComponent && $declaration['view'] !== '' && ! View::exists($declaration['view'])) {
            $missing[] = $declaration['file'].':'.$declaration['line'].' -> '.$declaration['view'];
        }
    }

    expect($missing)->toBe([], "Una `\$view` che non esiste non e' un'eccezione, e' un errore (ADR Xot 0050, punto 4):\n  ".implode("\n  ", $missing));
});

test('solo le due basi dichiarano una $view: ogni altra classe la ricava dal nome (o dal genitore)', function (): void {
    // `Filament\Widgets\Widget::$view` e' tipizzata e non inizializzata, e `XotBasePage::$view` e' il valore «vuoto» che fa
    // scattare la convenzione: sono le uniche due dichiarazioni legittime (ADR Xot 0050, addendum). Chi estende una XotBase*
    // sposta il blade nel percorso convenzionale; se la vista e' condivisa da piu' classi si scrive col nome della
    // astratta di famiglia (`GetViewByClassAction::executeInHierarchy()`), mai con una `$view` nella foglia.
    // Le classi Data (`FooterData`, `HeadernavData`) hanno un campo `view` che e' configurazione, non la vista di un componente.
    $files = array_values(array_unique(array_filter(array_map(
        static fn (array $declaration): string => basename($declaration['file']),
        viewGuardDeclarations(),
    ), static fn (string $file): bool => ! str_ends_with($file, 'Data.php'))));
    sort($files);

    expect($files)->toBe(['XotBasePage.php', 'XotBaseWidget.php']);
});
