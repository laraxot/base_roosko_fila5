<?php

declare(strict_types=1);

/*
 * Testi comuni delle tabelle XotBase (HasXotTable). Una tabella da' la sua spiegazione di dominio nel proprio file di
 * lingua: `<modulo>::<tabella>.table.empty_state.heading` e `.description`.
 */
return [
    'empty_state' => [
        'heading' => 'Nessun elemento in «:label»',
        'description' => 'Gli elementi compaiono qui appena vengono registrati.',
        'filtered' => [
            'heading' => 'Nessun risultato con questi filtri',
            'description' => 'Cambia la ricerca o azzera i filtri per vedere tutti gli elementi.',
            'action' => 'Azzera filtri e ricerca',
        ],
    ],
];
