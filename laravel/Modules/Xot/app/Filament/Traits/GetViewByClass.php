<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Filament\Support\Components\Attributes\Unexposed;
use Modules\Xot\Actions\View\GetViewByClassAction;
use Modules\Xot\Filament\Pages\XotBasePage;
use ReflectionProperty;
use Throwable;

/**
 * Ricava la vista dal nome della classe, cosi' le sottoclassi delle basi XotBase non dichiarano `$view`.
 *
 * Ordine di risoluzione:
 *  1. una `$view` ESPLICITA che esiste: dichiarata in una classe `Modules\*` oppure impostata a runtime (`->view()`);
 *  2. il nome ricavato da {@see GetViewByClassAction} (`Modules\UI\Filament\Tables\Columns\TreeColumn` => `ui::filament.tables.columns.tree`), se esiste;
 *     altrimenti quello del genitore `Modules\*` piu' vicino che ce l'ha (`AddressColumn` eredita la vista di `GroupColumn`:
 *     una vista condivisa si scrive col nome della classe astratta, non si dichiara in ogni figlia);
 *  3. quello che farebbe Filament (`parent::getView()`): il default del vendor, o la sua eccezione se non ce n'e' uno.
 *
 * Il default del vendor (`TextColumn` ha la sua `$view`) NON conta come dichiarazione esplicita: se contasse, la
 * convenzione non scatterebbe mai per le colonne, le entry e i campi.
 *
 * Va usato da una classe che estende un `Filament\Support\Components\ViewComponent` o una pagina Filament: `parent::getView()`
 * deve esistere.
 *
 * @see GetViewByClassAction la convenzione di nome
 * @see XotBasePage::getView() la stessa regola per le pagine, con il ripiego sulla vista generica
 * @see ../../../docs/adr/0050-view-per-convenzione-mai-dichiarata.md perche' la sottoclasse non dichiara `$view`
 */
trait GetViewByClass
{
    #[Unexposed]
    public function getView(): string
    {
        if ($this->hasExplicitView() && view()->exists($this->view)) {
            return $this->view;
        }

        try {
            return app(GetViewByClassAction::class)->executeInHierarchy(static::class);
        } catch (Throwable) {
            return parent::getView();
        }
    }

    /**
     * Vero se la `$view` e' stata scelta da un progetto e non e' il default ereditato dal vendor.
     */
    private function hasExplicitView(): bool
    {
        $property = new ReflectionProperty($this, 'view');
        if (! $property->isInitialized($this)) {
            return false;
        }

        if (str_starts_with($property->getDeclaringClass()->getName(), 'Modules\\')) {
            return true;
        }

        return $this->view !== $property->getDefaultValue();
    }
}
