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
            'label' => 'Foto',
            'color' => 'info',
            'icon' => 'heroicon-o-photo',
            'description' => 'Foto di cantiere',
        ],
        'sketch' => [
            'label' => 'Schizzo',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil',
            'description' => 'Schizzo di sopralluogo',
        ],
        'document' => [
            'label' => 'Documento',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Documento allegato',
        ],
        'signature' => [
            'label' => 'Firma',
            'color' => 'success',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'Firma leggera',
        ],
        'receipt' => [
            'label' => 'Scontrino',
            'color' => 'warning',
            'icon' => 'heroicon-o-receipt-percent',
            'description' => 'Scontrino o ricevuta',
        ],
        'report' => [
            'label' => 'Rapportino',
            'color' => 'info',
            'icon' => 'heroicon-o-clipboard-document-check',
            'description' => 'Rapportino di fine lavoro',
        ],
        'other' => [
            'label' => 'Altro',
            'color' => 'gray',
            'icon' => 'heroicon-o-paper-clip',
            'description' => 'Altro allegato',
        ],
    ],
];
