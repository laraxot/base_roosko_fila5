<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Livewire\Attributes\Locked;
use Modules\Xot\Filament\Links\RecordAnchor;

/**
 * Pagina "di lavoro su un record" (compila, assenze…): "Indietro" torna alla riga dell'elenco come l'utente
 * l'ha lasciato (pagina, filtri, `#record-N`). Uso: `$this->mountReturnUrl()` nel `mount()`, nella view
 * `:href="$this->returnUrl"`. Regole: {@see RecordAnchor::returnUrl()}, ADR Ptv 0010.
 *
 * @see Modules/Ptv/docs/adr/0010-indietro-torna-alla-riga-dell-elenco.md
 * @see Modules/Ptv/docs/adr/0013-pagine-compilazione-dry-kiss-clean-code.md
 */
trait ReturnsToListRow
{
    /** Calcolato al mount e bloccato: e' un URL di redirect, il client non lo puo' riscrivere. */
    #[Locked]
    public string $returnUrl = '';

    /** Da chiamare nel `mount()` dopo aver risolto il record. */
    protected function mountReturnUrl(): void
    {
        $index = static::getResource()::getUrl('index');
        $index = is_string($index) ? $index : '';
        $key = $this->getRecord()->getKey();
        $returnTo = request()->query(RecordAnchor::RETURN_TO_PARAMETER);

        $this->returnUrl = is_int($key) || is_string($key)
            ? RecordAnchor::returnUrl(is_string($returnTo) ? $returnTo : null, url()->previous(), $index, $key)
            : $index;
    }
}
