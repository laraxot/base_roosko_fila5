<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Push Notification',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-bell-alert',
    ],
    'label' => 'Send Firebase Push Notification',
    'plural_label' => 'Send Firebase Push Notification (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'token' => [
            'label' => 'Token',
        ],
        'title' => [
            'label' => 'Titolo',
        ],
        'body' => [
            'label' => 'Testo',
        ],
        'image_url' => [
            'label' => 'URL immagine',
        ],
        'notification_type' => [
            'label' => 'Tipo di notifica',
        ],
        'high_priority' => [
            'label' => 'Priorità alta',
        ],
        'custom_data' => [
            'label' => 'Dati personalizzati',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Send Firebase Push Notification',
        ],
        'edit' => [
            'label' => 'Modifica Send Firebase Push Notification',
        ],
        'delete' => [
            'label' => 'Elimina Send Firebase Push Notification',
        ],
        'sendPushNotification' => [
            'icon' => 'sendPushNotification',
            'label' => 'Invia notifica push',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'add' => [
            'label' => 'Aggiungi',
        ],
        'reorder' => [
            'label' => 'Riordina',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'title' => 'Prova notifica push (Firebase)',
];
