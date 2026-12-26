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
            'label' => 'Guardado',
            'color' => 'success',
            'icon' => 'heroicon-o-cloud-arrow-up',
            'description' => 'Documento sincronizado',
        ],
        'pending_sync' => [
            'label' => 'Por sincronizar',
            'color' => 'warning',
            'icon' => 'heroicon-o-clock',
            'description' => 'En cola de sincronización',
        ],
        'sync_failed' => [
            'label' => 'Sincronización fallida',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Sincronización por reintentar',
        ],
    ],
];
