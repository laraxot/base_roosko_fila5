<?php

declare(strict_types=1);

return [
    'label' => 'Scopo del link cliente',
    'values' => [
        'quote_acceptance' => [
            'label' => 'Accetta il preventivo',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Il cliente accetta il preventivo, una volta sola.',
        ],
        'work_status' => [
            'label' => 'Vedi i lavori',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
            'description' => 'Il cliente vede lo stato dei lavori.',
        ],
        'report_view' => [
            'label' => 'Vedi il rapportino',
            'color' => 'info',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Il cliente legge il rapportino.',
        ],
        'report_signature' => [
            'label' => 'Firma il rapportino',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'Il cliente firma il rapportino, una volta sola.',
        ],
        'invoice_view' => [
            'label' => 'Vedi la fattura',
            'color' => 'primary',
            'icon' => 'heroicon-o-receipt-percent',
            'description' => 'Il cliente vede la fattura.',
        ],
    ],
];
