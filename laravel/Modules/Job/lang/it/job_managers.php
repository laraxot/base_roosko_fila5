<?php

declare(strict_types=1);

return [
    'table' => [
        'description' => 'Registro delle esecuzioni dei job: che job, su che coda, quando è partito, quanto è durato e com\'è finito.',
        'empty_heading' => 'Registro vuoto',
        'empty_description' => 'Nessun codice dell\'applicazione scrive oggi in questo registro, quindi resta vuoto. Cosa c\'è in coda lo mostra «Jobs», cosa è fallito «Jobs Falliti».',
    ],
    'states' => [
        'running' => 'Non finito',
        'succeeded' => 'Riuscito',
        'failed' => 'Fallito',
    ],
    'fields' => [
        'id' => ['label' => 'ID'],
        'status' => ['label' => 'Esito'],
        'name' => ['label' => 'Job'],
        'queue' => ['label' => 'Coda'],
        'started_at' => ['label' => 'Partito'],
        'duration' => ['label' => 'Durata'],
        'attempt' => ['label' => 'Tentativo'],
        'progress' => ['label' => 'Avanzamento'],
        'exception_message' => ['label' => 'Errore'],
        'created_at' => ['label' => 'Creato il'],
    ],
    'actions' => [
        'layout' => ['label' => 'Vista'],
        'view' => ['label' => 'Dettaglio'],
        'delete' => ['label' => 'Elimina'],
        'create' => ['label' => 'Nuovo'],
        'edit' => ['label' => 'Modifica'],
    ],
];
