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
            'label' => 'Salvato',
            'color' => 'success',
            'icon' => 'heroicon-o-cloud-arrow-up',
            'description' => 'Documento sincronizzato',
        ],
        'pending_sync' => [
            'label' => 'Da sincronizzare',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'In coda di sincronizzazione',
        ],
        'sync_failed' => [
            'label' => 'Sincronizzazione non riuscita',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Sincronizzazione da riprovare',
        ],
    ],
];
