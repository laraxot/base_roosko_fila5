<?php

declare(strict_types=1);

return [
    'table' => [
        'description' => 'La coda dei lavori in background (connessione database), nell\'ordine in cui un worker li prende: in alto il prossimo. Si aggiorna ogni 10 secondi. I job falliti non stanno qui ma in «Jobs Falliti».',
        'empty_heading' => 'La coda è vuota',
        'empty_description' => 'Nessun job in attesa o in esecuzione in questo momento.',
    ],
    'states' => [
        'expired_hint' => 'Preso da un worker oltre :seconds secondi fa e mai chiuso: il prossimo worker lo riprende come nuovo tentativo.',
    ],
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'state' => [
            'label' => 'Stato',
        ],
        'job' => [
            'label' => 'Job → per chi',
        ],
        'queue' => [
            'label' => 'Coda',
        ],
        'attempts' => [
            'label' => 'Tentativi',
            'max' => 'massimo :max',
        ],
        'created_at' => [
            'label' => 'Messo in coda',
        ],
        'available_at' => [
            'label' => 'Eseguibile da',
        ],
        'reserved_at' => [
            'label' => 'Preso dal worker',
        ],
        'status' => [
            'label' => 'Stato',
        ],
    ],
    'filters' => [
        'state' => [
            'label' => 'Stato',
        ],
        'queue' => [
            'label' => 'Coda',
        ],
    ],
    'actions' => [
        'layout' => [
            'label' => 'Vista',
        ],
        'view' => [
            'label' => 'Dettaglio',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
];
