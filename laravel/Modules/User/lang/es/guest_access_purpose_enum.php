<?php

declare(strict_types=1);

return [
    'label' => 'Finalidad del enlace del cliente',
    'values' => [
        'quote_acceptance' => [
            'label' => 'Acepta el presupuesto',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'El cliente acepta el presupuesto, una sola vez.',
        ],
        'work_status' => [
            'label' => 'Ver los trabajos',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
            'description' => 'El cliente ve el estado de los trabajos.',
        ],
        'report_view' => [
            'label' => 'Ver el parte',
            'color' => 'info',
            'icon' => 'heroicon-o-document-text',
            'description' => 'El cliente lee el parte de trabajo.',
        ],
        'report_signature' => [
            'label' => 'Firma el parte',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'El cliente firma el parte, una sola vez.',
        ],
        'invoice_view' => [
            'label' => 'Ver la factura',
            'color' => 'primary',
            'icon' => 'heroicon-o-receipt-percent',
            'description' => 'El cliente ve la factura.',
        ],
    ],
];
