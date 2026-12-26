<?php

declare(strict_types=1);

return [
    'table' => [
        'description' => 'Comandi pianificati salvati a database. Attenzione: oggi nessun codice passa queste righe allo scheduler di Laravel, quindi non vengono eseguite. I comandi che girano davvero sono nella pagina «Pianificazione».',
        'empty_heading' => 'Nessuna pianificazione a database',
        'empty_description' => 'I comandi pianificati dai moduli sono nella pagina «Pianificazione».',
    ],
    'states' => [
        'active' => 'Attiva',
        'inactive' => 'Disattivata',
        'trashed' => 'Nel cestino',
    ],
    'flags' => [
        'without_overlapping' => 'senza sovrapposizioni',
        'on_one_server' => 'un solo server',
        'run_in_background' => 'in background',
        'even_in_maintenance_mode' => 'anche in manutenzione',
    ],
    'fields' => [
        'id' => ['label' => 'ID'],
        'status' => ['label' => 'Stato'],
        'command' => ['label' => 'Comando e argomenti'],
        'expression' => [
            'label' => 'Quando (cron)',
            'next' => 'prossima corrispondenza: :date',
            'invalid' => 'espressione cron non valida',
        ],
        'environments' => [
            'label' => 'Ambienti',
            'all' => 'tutti',
        ],
        'flags' => ['label' => 'Opzioni'],
        'created_at' => ['label' => 'Creata il'],
        'updated_at' => ['label' => 'Modificata'],
    ],
    'actions' => [
        'create' => ['label' => 'Nuova pianificazione'],
        'scheduler' => ['label' => 'Pianificazione: comandi che girano davvero'],
        'layout' => ['label' => 'Vista'],
        'edit' => ['label' => 'Modifica'],
        'restore' => ['label' => 'Ripristina'],
        'delete' => ['label' => 'Elimina'],
        'forceDelete' => ['label' => 'Elimina definitivamente'],
        'view' => ['label' => 'Dettaglio'],
    ],
];
