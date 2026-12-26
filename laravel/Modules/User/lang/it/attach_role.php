<?php

declare(strict_types=1);

// Finestra "Assegna un ruolo" (Utenti → modifica → Organizzazione → icona catena): AttachRoleAction.
return [
    'fields' => [
        'recordId' => [
            'tooltip' => '',
            'label' => 'Ruolo',
        ],
        'team_id' => [
            'tooltip' => '',
            'label' => 'Team',
            'helper_text' => 'Facoltativo: lascia vuoto se il ruolo vale per tutto il sito.',
            'placeholder' => 'team_id',
            'description' => 'team_id',
        ],
    ],
    'actions' => [
        'submit' => [
            'icon' => 'submit',
            'label' => 'Collega',
        ],
        'attachAnother' => [
            'icon' => 'attachAnother',
            'label' => 'Collega e aggiungine un altro',
        ],
        'cancel' => [
            'icon' => 'cancel',
            'label' => 'Annulla',
        ],
    ],
    'navigation' => [
        'name' => 'Assegna un ruolo',
        'plural' => 'Assegna un ruolo',
        'group' => [
            'name' => 'Generale',
            'description' => 'Impostazioni generali',
        ],
        'label' => 'Assegna un ruolo',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'label' => 'Assegna un ruolo',
    'plural_label' => 'Assegna un ruolo',
    'heading' => 'Assegna un ruolo',
];
