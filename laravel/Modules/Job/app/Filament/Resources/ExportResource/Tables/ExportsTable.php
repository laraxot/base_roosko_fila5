<?php

declare(strict_types=1);

namespace Modules\Job\Filament\Resources\ExportResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Facades\Filament;
use Filament\Tables\Columns\Column;
use Illuminate\Support\Facades\URL;
use Modules\Job\Filament\Resources\ImportResource\Tables\ImportsTable;
use Modules\Job\Models\Export;

/**
 * Esportazioni Filament leggibili: cosa (file e dati esportati), chi, com'è andata, scarico del file.
 * Le righe le crea `ExportAction` dove si esporta: qui solo consultazione (niente create/edit).
 */
class ExportsTable extends ImportsTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return $this->runColumns('exports');
    }

    /**
     * Scarico CSV/XLSX con la rotta Filament `filament.exports.download`, solo se il file è ancora sul disco
     * e chi guarda è chi ha esportato (senza policy sul modello Filament il controller serve solo a lui).
     *
     * @return array<int|string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        $downloads = [];
        foreach ([ExportFormat::Csv, ExportFormat::Xlsx] as $format) {
            $name = 'download_'.$format->value;
            $downloads[$name] = Action::make($name)
                ->icon('heroicon-o-arrow-down-tray')
                ->iconButton()
                ->tooltip(ImportsTable::trans('exports.actions.'.$name.'.tooltip'))
                ->visible(static fn (Export $record): bool => self::isDownloadable($record))
                ->url(static fn (Export $record): string => rtrim(request()->getBaseUrl(), '/').URL::signedRoute('filament.exports.download', [
                    'authGuard' => Filament::getAuthGuard(),
                    'export' => $record->getKey(),
                    'format' => $format->value,
                ], absolute: false), shouldOpenInNewTab: true);
        }

        return [...$downloads, ...$this->viewAndDeleteActions()];
    }

    /**
     * Stesso controllo dei downloader Filament CSV e XLSX: senza la cartella `filament_exports/{id}` sul disco
     * rispondono 404 (l'XLSX, se il file pronto manca, viene ricomposto dai pezzi CSV della stessa cartella).
     */
    public static function isDownloadable(Export $record): bool
    {
        return $record->completed_at !== null
            && filled($record->file_name)
            && ImportsTable::isOwnedByCurrentUser($record)
            && $record->getFileDisk()->exists($record->getFileDirectory());
    }
}
