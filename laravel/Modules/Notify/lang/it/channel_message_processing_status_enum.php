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
        'pending' => [
            'label' => 'In attesa',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'In attesa di elaborazione',
        ],
        'processing' => [
            'label' => 'In elaborazione',
            'color' => 'info',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Classificazione in corso',
        ],
        'processed' => [
            'label' => 'Gestito',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Messaggio gestito',
        ],
        'needs_review' => [
            'label' => 'Da controllare',
            'color' => 'warning',
            'icon' => 'heroicon-o-eye',
            'description' => 'Proposta da approvare',
        ],
        'failed' => [
            'label' => 'Errore',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Elaborazione non riuscita',
        ],
    ],
];
