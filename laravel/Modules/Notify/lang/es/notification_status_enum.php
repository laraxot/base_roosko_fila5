<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => [
            'label' => 'Pendiente',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Aceptada, aún sin enviar',
        ],
        'processing' => [
            'label' => 'En proceso',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Envío en curso por el proveedor',
        ],
        'sent' => [
            'label' => 'Enviada',
            'color' => 'info',
            'icon' => 'heroicon-o-paper-airplane',
            'description' => 'Entregada al proveedor',
        ],
        'delivered' => [
            'label' => 'Entregada',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'El proveedor confirma la entrega',
        ],
        'failed' => [
            'label' => 'Fallida',
            'color' => 'danger',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'No se ha podido enviar',
        ],
        'opened' => [
            'label' => 'Abierta',
            'color' => 'success',
            'icon' => 'heroicon-o-envelope-open',
            'description' => 'El destinatario ha abierto el mensaje',
        ],
        'clicked' => [
            'label' => 'Con clic',
            'color' => 'success',
            'icon' => 'heroicon-o-cursor-arrow-rays',
            'description' => 'El destinatario ha pulsado un enlace',
        ],
    ],
];
