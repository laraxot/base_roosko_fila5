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
        'options' => ['label' => 'Opzioni'],
        'created_at' => ['label' => 'Avviato'],
        'cancelled_at' => ['label' => 'Annullato'],
        'finished_at' => ['label' => 'Finito'],
    ],
];
