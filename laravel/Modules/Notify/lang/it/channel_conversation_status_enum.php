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
        'open' => [
            'label' => 'Aperta',
            'color' => 'info',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Conversazione aperta',
        ],
        'needs_review' => [
            'label' => 'Da controllare',
            'color' => 'warning',
            'icon' => 'heroicon-o-eye',
            'description' => 'Proposta da approvare o messaggio da controllare',
        ],
        'processed' => [
            'label' => 'Gestita',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Conversazione gestita',
        ],
        'closed' => [
            'label' => 'Chiusa',
            'color' => 'gray',
            'icon' => 'heroicon-o-archive-box',
            'description' => 'Conversazione chiusa',
        ],
    ],
];
