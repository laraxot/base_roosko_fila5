<?php

declare(strict_types=1);

return [
    'sections' => [
        'summary' => 'Riepilogo',
        'technical' => 'Dettagli tecnici',
    ],
    'fields' => [
        'id' => ['label' => 'N.'],
        'file_name' => ['label' => 'File importato'],
        'subject' => ['label' => 'Dati importati'],
        'user' => ['label' => 'Avviata da'],
        'status' => ['label' => 'Esito'],
        'rows' => ['label' => 'Righe importate / totali'],
        'failed_rows' => ['label' => 'Righe scartate'],
        'created_at' => ['label' => 'Avviata il'],
        'completed_at' => ['label' => 'Conclusa il'],
        'duration' => ['label' => 'Durata'],
        'importer' => ['label' => 'Importatore (classe)'],
        'file_path' => ['label' => 'Percorso del file caricato'],
        'processed_rows' => ['label' => 'Righe elaborate'],
        'user_id' => ['label' => 'ID utente'],
    ],
];
