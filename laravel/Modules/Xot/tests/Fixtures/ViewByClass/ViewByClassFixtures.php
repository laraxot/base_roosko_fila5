<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Fixtures\ViewByClass;

use Modules\Xot\Filament\Tables\Columns\XotBaseTextColumn;
use Modules\Xot\Filament\Traits\GetViewByClass;

/**
 * Colonne di prova per {@see GetViewByClass}.
 *
 * Caricate con `require_once` da `Unit/Filament/ResolvesViewByClassTest.php`: l'autoload di `tests/` e' una classmap e
 * composer non si lancia nei test (`ComposerNeverRunsInTestsTest`).
 */

/**
 * Dichiara una vista che esiste: deve vincere sul nome ricavato.
 *
 * @see GetViewByClass
 */
final class ExplicitViewColumn extends XotBaseTextColumn
{
    protected string $view = 'xot::filament.widgets.base';
}

/**
 * Dichiara una vista che non esiste: deve cedere il posto al nome ricavato.
 *
 * @see GetViewByClass
 */
final class MissingViewColumn extends XotBaseTextColumn
{
    protected string $view = 'xot::filament.widgets.questa-vista-non-esiste';
}

/**
 * Non dichiara niente: ha solo il default del vendor.
 *
 * @see GetViewByClass
 */
final class InheritedViewColumn extends XotBaseTextColumn
{
    // ...
}
