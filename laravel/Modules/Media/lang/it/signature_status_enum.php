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
        'captured' => [
            'label' => 'Firmato',
            'color' => 'success',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'Firma raccolta',
        ],
        'revoked' => [
            'label' => 'Annullato',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
            'description' => 'Firma annullata',
        ],
    ],
];
