<?php

declare(strict_types=1);

return [
    'sections' => [
        'summary' => 'Riepilogo',
        'technical' => 'Dettagli tecnici',
    ],
    'fields' => [
        'id' => ['label' => 'N.'],
        'file_name' => ['label' => 'File esportato'],
        'subject' => ['label' => 'Dati esportati'],
        'user' => ['label' => 'Avviata da'],
        'status' => ['label' => 'Esito'],
        'rows' => ['label' => 'Righe esportate / totali'],
        'failed_rows' => ['label' => 'Righe non esportate'],
        'created_at' => ['label' => 'Avviata il'],
        'completed_at' => ['label' => 'Conclusa il'],
        'duration' => ['label' => 'Durata'],
        'exporter' => ['label' => 'Esportatore (classe)'],
        'file_disk' => ['label' => 'Disco'],
        'processed_rows' => ['label' => 'Righe elaborate'],
        'user_id' => ['label' => 'ID utente'],
    ],
];
