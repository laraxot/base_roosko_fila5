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
            'description' => 'Foto de obra',
        ],
        'sketch' => [
            'label' => 'Boceto',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil',
            'description' => 'Boceto de inspección',
        ],
        'document' => [
            'label' => 'Documento',
            'color' => 'gray',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Documento adjunto',
        ],
        'signature' => [
            'label' => 'Firma',
            'color' => 'success',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'Firma ligera',
        ],
        'receipt' => [
            'label' => 'Recibo',
            'color' => 'warning',
            'icon' => 'heroicon-o-receipt-percent',
            'description' => 'Recibo',
        ],
        'report' => [
            'label' => 'Parte de trabajo',
            'color' => 'info',
            'icon' => 'heroicon-o-clipboard-document-check',
            'description' => 'Parte de fin de trabajo',
        ],
        'other' => [
            'label' => 'Otro',
            'color' => 'gray',
            'icon' => 'heroicon-o-paper-clip',
            'description' => 'Otro adjunto',
        ],
    ],
];
