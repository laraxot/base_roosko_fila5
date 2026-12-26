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
            'label' => 'Da approvare',
            'color' => 'warning',
            'icon' => 'heroicon-o-hand-raised',
            'description' => 'Proposta in attesa di approvazione',
        ],
        'approved' => [
            'label' => 'Approvata',
            'color' => 'success',
            'icon' => 'heroicon-o-check',
            'description' => 'Proposta approvata',
        ],
        'rejected' => [
            'label' => 'Rifiutata',
            'color' => 'gray',
            'icon' => 'heroicon-o-x-mark',
            'description' => 'Proposta rifiutata',
        ],
        'executed' => [
            'label' => 'Eseguita',
            'color' => 'success',
            'icon' => 'heroicon-o-check-badge',
            'description' => 'Proposta eseguita dal modulo proprietario',
        ],
        'failed' => [
            'label' => 'Errore',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Esecuzione non riuscita',
        ],
    ],
];
