<?php

declare(strict_types=1);

/*
 * Schizzo di sopralluogo dentro Media (migrato da iTER7 Signatures).
 */
return [
    'resource' => [
        'name' => 'Schizzo',
        'plural' => 'Schizzi',
    ],
    'navigation' => [
        'name' => 'Schizzi',
        'group' => 'Media',
        'label' => 'Schizzi',
        'icon' => 'heroicon-o-pencil',
    ],
    'fields' => [
        'title' => ['label' => 'Titolo'],
        'measurements' => ['label' => 'Misure'],
    ],
    'actions' => [
        'capture' => 'Disegna schizzo',
        'save' => 'Salva schizzo',
    ],
];
