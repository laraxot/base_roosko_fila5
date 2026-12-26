<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'name' => ['label' => 'Nome'],
        'created_at' => ['label' => 'Creato il'],
        'total_jobs' => ['label' => 'Jobs Totali'],
        'pending_jobs' => ['label' => 'Jobs in Attesa'],
        'failed_jobs' => ['label' => 'Jobs Falliti'],
        'finished_at' => ['label' => 'Terminato il'],
        'cancelled_at' => ['label' => 'Cancellato il'],
    ],
    'actions' => [
        'create' => ['label' => 'create', 'icon' => 'create', 'tooltip' => 'create'],
    ],
];
