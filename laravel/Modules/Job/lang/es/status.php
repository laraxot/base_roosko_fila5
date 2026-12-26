<?php

declare(strict_types=1);

return [
    'values' => [
        'active' => [
            'label' => 'Activo',
            'color' => 'success',
            'icon' => 'heroicon-o-play-circle',
            'description' => 'El planificador ejecuta la tarea',
        ],
        'inactive' => [
            'label' => 'Inactivo',
            'color' => 'gray',
            'icon' => 'heroicon-o-pause-circle',
            'description' => 'La tarea existe pero no se ejecuta',
        ],
        'trashed' => [
            'label' => 'Eliminado',
            'color' => 'danger',
            'icon' => 'heroicon-o-trash',
            'description' => 'La tarea ha sido eliminada',
        ],
        1 => [
            'label' => 'Activo',
            'color' => 'success',
            'icon' => 'heroicon-o-play-circle',
            'description' => 'Valor histórico de la columna booleana: equivale a activo',
        ],
    ],
];
