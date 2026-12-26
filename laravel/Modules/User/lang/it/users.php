<?php

declare(strict_types=1);

// Etichette della tabella utenti (UsersTable / BaseUsersTable).

return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'email' => [
            'label' => 'E-mail',
        ],
        'first_name' => [
            'label' => 'Nome',
        ],
        'last_name' => [
            'label' => 'Cognome',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
        'email_verified_at' => [
            'label' => 'E-mail verificata il',
        ],
        'is_otp' => [
            'label' => 'Password temporanea',
        ],
        'lang' => [
            'label' => 'Lingua',
        ],
        'current_team_id' => [
            'label' => 'Team attuale',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'state' => [
            'label' => 'Stato',
        ],
        'password_expires_at' => [
            'label' => 'Password scade il',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'create',
            'icon' => 'create',
            'tooltip' => 'create',
        ],
        'delete' => [
            'label' => 'delete',
            'icon' => 'delete',
            'tooltip' => 'delete',
        ],
        'change_password' => [
            'label' => 'Cambia password',
            'tooltip' => 'Imposta una nuova password',
        ],
        'deactivate' => [
            'label' => 'Disattiva',
            'tooltip' => 'deactivate',
            'icon' => 'deactivate',
        ],
        'edit' => [
            'label' => 'edit',
            'tooltip' => 'edit',
            'icon' => 'edit',
        ],
        'view' => [
            'label' => 'view',
            'tooltip' => 'view',
            'icon' => 'view',
        ],
        'verify_email' => [
            'label' => 'Verifica e-mail',
            'tooltip' => 'verify_email',
            'icon' => 'verify_email',
        ],
        'export' => [
            'label' => 'Esporta',
            'icon' => 'export',
            'tooltip' => 'export',
        ],
        'layout' => [
            'label' => 'layout',
            'icon' => 'layout',
            'tooltip' => 'layout',
        ],
        'changePassword' => [
            'label' => 'changePassword',
            'icon' => 'changePassword',
            'tooltip' => 'changePassword',
        ],
    ],
];
