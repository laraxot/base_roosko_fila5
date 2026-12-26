<?php

declare(strict_types=1);

return [
    'fields' => [
        'background_color' => [
            'tooltip' => '',
            'label' => 'Colore di sfondo',
        ],
        'background' => [
            'tooltip' => '',
            'label' => 'Immagine di sfondo',
        ],
        'overlay_color' => [
            'tooltip' => '',
            'label' => 'Colore di sovrapposizione',
        ],
        'overlay_opacity' => [
            'tooltip' => '',
            'label' => 'Opacità della sovrapposizione (%)',
        ],
        'class' => [
            'tooltip' => '',
            'label' => 'Classe CSS',
        ],
        'style' => [
            'tooltip' => '',
            'label' => 'Stile in linea',
        ],
        'view' => [
            'tooltip' => '',
            'label' => 'Modello',
        ],
    ],
    'label' => 'Intestazione',
    'plural_label' => 'Intestazione',
    'navigation' => [
        'name' => 'Intestazione',
        'plural' => 'Intestazione',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Intestazione',
        'sort' => 1,
        'icon' => 'heroicon-o-rectangle-stack',
    ],
    'actions' => [
        'updateAction' => [
            'label' => 'Salva modifiche',
            'tooltip' => '',
        ],
    ],
    'messages' => [
        'saved' => 'Impostazioni salvate',
        'error' => 'Errore durante il salvataggio',
    ],
    'title' => 'Intestazione del sito',
];
