<?php

declare(strict_types=1);

return [
    'sections' => [
        'diagnosis' => 'Cosa è successo',
        'technical' => 'Dettagli tecnici (eccezione completa e payload)',
    ],
    'no_hint' => 'Nessun suggerimento automatico: leggi il messaggio e il punto del codice.',
    'only_framework_frames' => 'Solo codice del framework nello stack: la causa è nei dati o nello schema, non nel codice dell\'app.',
    'fields' => [
        'id' => ['label' => 'ID'],
        'uuid' => ['label' => 'UUID'],
        'connection' => ['label' => 'Connessione'],
        'queue' => ['label' => 'Coda'],
        'failed_at' => ['label' => 'Fallito'],
        'exception' => ['label' => 'Eccezione completa'],
        'payload' => ['label' => 'Payload'],
        'job' => ['label' => 'Job'],
        'subject' => ['label' => 'Oggetto'],
        'target' => ['label' => 'Destinatario / record'],
        'exception_class' => ['label' => 'Tipo di errore'],
        'location' => ['label' => 'Dove'],
        'message' => ['label' => 'Messaggio'],
        'hint' => ['label' => 'Cosa fare'],
        'frames' => ['label' => 'Punti del codice dell\'app nello stack'],
    ],
];
