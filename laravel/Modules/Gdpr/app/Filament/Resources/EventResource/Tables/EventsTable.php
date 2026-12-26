<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\EventResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

class EventsTable extends XotBaseResourceTable
{
    /**
     * @return array<int|string, Column>
     *
     * @see Modules/Gdpr/docs/manuals/manuale-utente.md
     */
    public function getTableColumns(): array
    {
        /*
         * @return array<int|string, \Filament\Tables\Columns\Column>
         */
        return [
            'id' => IDColumn::make('id')->searchable()->sortable(),
            'treatment_id' => TextColumn::make('treatment_id')
                ->label(__('gdpr::events.fields.treatment_id.label'))
                ->searchable(),
            'consent.id' => TextColumn::make('consent.id')
                ->label(__('gdpr::events.fields.consent_id.label'))
                ->searchable(),
            'subject_id' => TextColumn::make('subject_id')
                ->label(__('gdpr::events.fields.subject_id.label'))
                ->searchable(),
            'action' => TextColumn::make('action')
                ->label(__('gdpr::events.fields.action.label'))
                ->searchable(),
            // `sortable()` e `toggleable()` arrivano da `Pages/ListEvents`, dove erano codice morto
            // (#297).
            //
            // Quella pagina aveva anche una colonna `ip`, e NON e' stata portata qui: la
            // minimizzazione dei dati documentata sopra e' una scelta, non una dimenticanza, e
            // l'indirizzo IP resta nel record e fuori dalla lista. Un travaso meccanico l'avrebbe
            // riesposto senza che nessuno lo decidesse.
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
