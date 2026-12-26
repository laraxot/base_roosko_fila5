<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Filament\Resources\Resource;
use Livewire\Attributes\Locked;

/**
 * Avviso in testa a una pagina elenco deprecata: "deprecato, utilizzare <risorsa>" con il pulsante per andarci.
 * I dati restano consultabili (storico), ma il lavoro si fa sulla risorsa indicata.
 *
 * Uso: `DeprecatedResourceWidget::make(['replacementResource' => RatingResource::class])` in `getHeaderWidgets()`.
 * La risorsa e' `#[Locked]`: il client non puo' cambiare la destinazione del pulsante.
 *
 * @see Modules/Xot/docs/widgets/deprecated-resource-widget.md
 */
class DeprecatedResourceWidget extends XotBaseWidget
{
    /** @var string classe della Resource che sostituisce quella deprecata */
    #[Locked]
    public string $replacementResource = '';

    protected static ?int $sort = -100;

    public function getReplacementUrl(): ?string
    {
        return self::urlFor($this->replacementResource);
    }

    public function getReplacementLabel(): string
    {
        return self::labelFor($this->replacementResource);
    }

    /** Elenco della Resource; null (niente pulsante) se la stringa non e' una Resource. */
    public static function urlFor(string $resource): ?string
    {
        return is_subclass_of($resource, Resource::class) ? $resource::getUrl('index') : null;
    }

    public static function labelFor(string $resource): string
    {
        return is_subclass_of($resource, Resource::class) ? $resource::getPluralModelLabel() : '';
    }
}
