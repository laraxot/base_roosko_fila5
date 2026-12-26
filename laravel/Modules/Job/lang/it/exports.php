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
            'label' => 'Righe esportate / totali',
        ],
        'failed_rows' => [
            'label' => 'Righe non esportate',
        ],
        'duration' => [
            'label' => 'Durata',
        ],
    ],
    'status' => [
        'completed' => 'Conclusa',
        'completed_with_failures' => 'Conclusa con righe non esportate',
        'not_completed' => 'Non conclusa (in corso o interrotta)',
    ],
    'user' => [
        'missing' => 'Utente non più presente',
        'none' => 'Non registrato',
    ],
    'actions' => [
        'download_csv' => [
            'label' => 'Scarica CSV',
            'tooltip' => 'Scarica il file esportato in CSV',
        ],
        'download_xlsx' => [
            'label' => 'Scarica XLSX',
            'tooltip' => 'Scarica il file esportato in Excel (XLSX)',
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
