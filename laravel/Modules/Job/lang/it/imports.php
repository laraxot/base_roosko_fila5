<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'N.',
        ],
        'created_at' => [
            'label' => 'Avviata',
        ],
        'file_name' => [
            'label' => 'File → dati',
        ],
        'user' => [
            'label' => 'Avviata da',
        ],
        'status' => [
            'label' => 'Esito',
        ],
        'rows' => [
            'label' => 'Righe importate / totali',
        ],
        'failed_rows' => [
            'label' => 'Righe scartate',
        ],
        'duration' => [
            'label' => 'Durata',
        ],
    ],
    'status' => [
        'completed' => 'Conclusa',
        'completed_with_failures' => 'Conclusa con righe scartate',
        'not_completed' => 'Non conclusa (in corso o interrotta)',
    ],
    'user' => [
        'missing' => 'Utente non più presente',
        'none' => 'Non registrato',
    ],
    'actions' => [
        'download_failed_rows' => [
            'label' => 'Scarica righe scartate',
            'tooltip' => 'Scarica in CSV le righe scartate, con il motivo',
        ],
        'view' => [
            'label' => 'Dettaglio',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
        'layout' => [
            'label' => 'Vista',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
    ],
];
