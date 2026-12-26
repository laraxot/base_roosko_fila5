<?php

declare(strict_types=1);

return [
    'sections' => [
        'summary' => 'Che job è e a che punto è',
        'technical' => 'Dettagli tecnici (payload)',
    ],
    'worker_default' => 'quello del worker',
    'fields' => [
        'id' => ['label' => 'ID'],
        'job' => ['label' => 'Job'],
        'target' => ['label' => 'Per chi / record'],
        'state' => ['label' => 'Stato'],
        'queue' => ['label' => 'Coda'],
        'attempts' => ['label' => 'Tentativi fatti'],
        'max_tries' => ['label' => 'Tentativi massimi'],
        'timeout' => ['label' => 'Durata massima'],
        'created_at' => ['label' => 'Messo in coda'],
        'available_at' => ['label' => 'Eseguibile da'],
        'reserved_at' => ['label' => 'Preso dal worker'],
        'payload' => ['label' => 'Payload'],
    ],
];
