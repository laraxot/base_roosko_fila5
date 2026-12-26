<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Widgets;

use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Widgets\XotBaseSchemaWidget;

/**
 * RedirectWidget - Widget per gestire redirect verso URL specifici.
 *
 * Questo widget è progettato per creare elementi UI (bottoni, link)
 * che reindirizzano l'utente verso URL specifici.
 *
 * Utilizzo tipico in configurazioni JSON:
 * {
 *     "type": "widget",
 *     "data": {
 *         "view": "pub_theme::components.blocks.widget.simple",
 *         "to": "/admin",
 *         "widget": "Modules\\UI\\Filament\\Widgets\\RedirectWidget"
 *     }
 * }
 *
 * La vista non si imposta nel costruttore: la ricava la convenzione di XotBaseWidget (ADR Xot 0050), che dopo il
 * nome senza suffisso prova anche `redirect-widget` e arriva a `ui::filament.widgets.redirect-widget`.
 *
 * @see Modules/UI/resources/views/filament/widgets/redirect-widget.blade.php la vista che la convenzione risolve
 * @see Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md perche' la vista non si dichiara
 */
final class RedirectWidget extends XotBaseSchemaWidget
{
    public ?string $url = null;

    /**
     * Testo del link/button (opzionale).
     */
    public string $label = '';

    /**
     * Icona da mostrare (opzionale).
     */
    public string $icon = '';

    /**
     * Destinazione del redirect.
     *
     * @SuppressWarnings("PHPMD.ShortVariable")
     */
    public ?string $to = null;

    /**
     * Classe CSS per styling (opzionale).
     */
    public string $class = '';

    /**
     * Determina se aprire in una nuova tab.
     */
    public bool $external = false;

    /**
     * Implementazione richiesta da XotBaseWidget.
     * Per questo widget non abbiamo form, quindi restituiamo array vuoto.
     *
     * @return array<string, Component>
     */
    public function getFormSchema(): array
    {
        return [];
    }

    /**
     * Determina se il widget può essere visualizzato.
     * Per il redirect widget, sempre visibile se ha una destinazione.
     */
    public static function canView(): bool
    {
        return true;
    }

    /**
     * Dati da passare alla vista.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'to' => $this->to ?? $this->url,
            'label' => $this->label ?: 'Vai',
            'icon' => $this->icon,
            'class' => $this->class,
            'external' => $this->external,
        ];
    }
}
