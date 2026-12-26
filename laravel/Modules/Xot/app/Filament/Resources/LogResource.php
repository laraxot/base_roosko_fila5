<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Resources;

use Filament\Infolists\Components\TextEntry;
use Filament\Support\Components\Component;
use Modules\Xot\Filament\Infolists\Components\FileContentEntry;
use Modules\Xot\Filament\Resources\LogResource\Pages\ListLogs;
use Modules\Xot\Filament\Resources\LogResource\Pages\ViewLog;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Models\Log;
use Nwidart\Modules\Facades\Module;

/**
 * Elenco in sola lettura dei `.log` di `storage/logs` (primo livello).
 *
 * La pagina canonica per consultare i log e' `Activity\Filament\Pages\LogViewer`
 * (ricorsiva, coda del file, ricerca, download): dove il modulo Activity e'
 * abilitato questa risorsa resta raggiungibile da URL ma fuori dal menu, cosi'
 * non ci sono due voci per la stessa cartella. Senza Activity resta la voce
 * nel menu: Xot e' superficie condivisa (ADR Xot 0073, module_quaeris_fila5#49).
 */
class LogResource extends XotBaseResource
{
    use NavigationLabelTrait;

    protected static ?string $model = Log::class;

    public static function shouldRegisterNavigation(): bool
    {
        $activity = Module::find('Activity');

        return ! ($activity?->isEnabled() === true
            && class_exists('Modules\\Activity\\Filament\\Pages\\LogViewer'));
    }

    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name')->columnSpanFull(),
            /*
             * Infolists\Components\TextEntry::make('email')
             * ->columnSpanFull(),
             *
             * Infolists\Components\TextEntry::make('message')
             * ->formatStateUsing(static fn ($state) => new HtmlString(nl2br($state)))
             * ->columnSpanFull(),
             */
            'file-content' => FileContentEntry::make('file-content'),
            /*
             * RepeatableEntry::make('lines')
             * ->schema([
             * TextEntry::make('txt'),
             * ])
             */
        ];
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        // Sola lettura (ADR Xot 0073): nessuna pagina create/edit, l'elenco
        // rispecchia i file su disco e non si crea un log da un form.
        return [
            'index' => ListLogs::route('/'),
            'view' => ViewLog::route('/{record}'),
        ];
    }
}
