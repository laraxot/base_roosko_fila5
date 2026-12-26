<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'name' => ['label' => 'Batch'],
        'status' => ['label' => 'Stato'],
        'progress' => ['label' => 'Avanzamento'],
        'total_jobs' => ['label' => 'Job totali'],
        'pending_jobs' => ['label' => 'In attesa'],
        'failed_jobs' => ['label' => 'Falliti'],
        'duration' => ['label' => 'Durata'],
        'created_at' => ['label' => 'Avviato'],
    ],
    'status' => [
        'finished' => 'Completato',
        'finished_with_failures' => 'Completato con errori',
        'running' => 'In corso',
        'cancelled' => 'Annullato',
    ],
    'kinds' => [
        'import' => 'Importazione #:id',
        'export' => 'Esportazione #:id',
        'unnamed' => 'Batch senza nome',
    ],
    'actions' => [
        'prune_batches' => [
            'label' => 'Pulisci batch vecchi',
            'confirm' => 'Elimina i batch completati più vecchi di 24 ore (queue:prune-batches).',
            'done' => 'Batch vecchi eliminati',
        ],
        'view' => ['label' => 'Dettaglio'],
        'edit' => ['label' => 'Modifica'],
        'delete' => ['label' => 'Elimina'],
    ],
];
