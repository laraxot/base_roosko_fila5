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
        'photo' => [
            'label' => 'Photo',
            'color' => 'info',
            'icon' => 'heroicon-o-photo',
            'description' => 'Site photo',
        ],
        'sketch' => [
            'label' => 'Sketch',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil',
            'description' => 'Survey sketch',
        ],
        'document' => [
            'label' => 'Document',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Attached document',
        ],
        'signature' => [
            'label' => 'Signature',
            'color' => 'success',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'Light signature',
        ],
        'receipt' => [
            'label' => 'Receipt',
            'color' => 'warning',
            'icon' => 'heroicon-o-receipt-percent',
            'description' => 'Receipt',
        ],
        'report' => [
            'label' => 'Report',
            'color' => 'info',
            'icon' => 'heroicon-o-clipboard-document-check',
            'description' => 'Job report',
        ],
        'other' => [
            'label' => 'Other',
            'color' => 'gray',
            'icon' => 'heroicon-o-paper-clip',
            'description' => 'Other attachment',
        ],
    ],
];
