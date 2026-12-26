<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => ['label' => 'In attesa di firma', 'color' => 'warning', 'icon' => 'heroicon-o-pencil-square', 'description' => 'Documento mandato, firma non ancora arrivata.'],
        'signed' => ['label' => 'Firmato', 'color' => 'success', 'icon' => 'heroicon-o-check-badge', 'description' => 'Nome, data e hash registrati. Firma leggera, non qualificata.'],
        'declined' => ['label' => 'Firma rifiutata', 'color' => 'danger', 'icon' => 'heroicon-o-x-circle', 'description' => 'Il cliente ha rifiutato di firmare.'],
        'expired' => ['label' => 'Collegamento scaduto', 'color' => 'gray', 'icon' => 'heroicon-o-clock', 'description' => 'Tempo per firmare finito: rimandare il collegamento.'],
        'revoked' => ['label' => 'Revocata', 'color' => 'danger', 'icon' => 'heroicon-o-no-symbol', 'description' => 'Firma annullata dalla ditta con motivo registrato.'],
    ],
];
