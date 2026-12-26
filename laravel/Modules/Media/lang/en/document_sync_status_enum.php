<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * la chiave e' `<modulo>::<snake(NomeClasse)>.values.<valore>.<attributo>`.
 * Il suffisso `Enum` NON viene rimosso dal nome del file: vedi
 * TransTrait::getKeyTransClass(). Senza queste voci getLabel()/getColor()/getIcon()
 * restituiscono la stringa 'fix:<chiave>', che finisce a video.
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore.
 */

return [
    'values' => [
        'synced' => [
            'label' => 'Synced',
            'color' => 'success',
            'icon' => 'heroicon-o-cloud-arrow-up',
            'description' => 'Document synced',
        ],
        'pending_sync' => [
            'label' => 'Pending sync',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'Waiting to sync',
        ],
        'sync_failed' => [
            'label' => 'Sync failed',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Sync to retry',
        ],
    ],
];
