<?php

declare(strict_types=1);

return [
    'label' => 'Customer link purpose',
    'values' => [
        'quote_acceptance' => [
            'label' => 'Accept the quote',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'The customer accepts the quote, once only.',
        ],
        'work_status' => [
            'label' => 'See the jobs',
            'color' => 'info',
            'icon' => 'heroicon-o-eye',
            'description' => 'The customer sees job status.',
        ],
        'report_view' => [
            'label' => 'See the report',
            'color' => 'info',
            'icon' => 'heroicon-o-document-text',
            'description' => 'The customer reads the work report.',
        ],
        'report_signature' => [
            'label' => 'Sign the report',
            'color' => 'warning',
            'icon' => 'heroicon-o-pencil-square',
            'description' => 'The customer signs the work report, once only.',
        ],
        'invoice_view' => [
            'label' => 'See the invoice',
            'color' => 'primary',
            'icon' => 'heroicon-o-receipt-percent',
            'description' => 'The customer sees the invoice.',
        ],
    ],
];
