<?php

declare(strict_types=1);

return [
    'table' => [
        'description' => 'I job che nessun worker ha ancora preso, nell\'ordine in cui verranno presi: in alto il prossimo. «Programmato» vuol dire che il job è stato accodato con un ritardo e non parte prima di «Eseguibile da». Quelli in esecuzione sono in «Jobs».',
        'empty_heading' => 'Nessun job in attesa',
        'empty_description' => 'Tutti i job accodati sono già stati presi da un worker, o la coda è vuota.',
    ],
    'fields' => [
        'id' => ['label' => 'ID'],
        'state' => ['label' => 'Stato'],
        'job' => ['label' => 'Job → per chi'],
        'queue' => ['label' => 'Coda'],
        'attempts' => ['label' => 'Tentativi'],
        'created_at' => ['label' => 'Messo in coda'],
        'available_at' => ['label' => 'Eseguibile da'],
        'reserved_at' => ['label' => 'Preso dal worker'],
        'name' => ['label' => 'Nome'],
        'display_name' => ['label' => 'Job'],
        'status' => ['label' => 'Stato'],
    ],
    'filters' => [
        'state' => ['label' => 'Stato'],
        'queue' => ['label' => 'Coda'],
    ],
    'actions' => [
        'layout' => ['label' => 'Vista'],
        'view' => ['label' => 'Dettaglio'],
        'delete' => ['label' => 'Elimina'],
        'create' => ['label' => 'Nuovo'],
        'edit' => ['label' => 'Modifica'],
    ],
];
