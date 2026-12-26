<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => [
            'label' => 'Pendiente',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Pendiente de procesamiento'],
        'processing' => [
            'label' => 'En procesamiento',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Procesamiento en curso'],
        'processed' => [
            'label' => 'Procesado',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Mensaje procesado'],
        'needs_review' => [
            'label' => 'Por revisar',
            'color' => 'warning',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Requiere revisión'],
        'failed' => [
            'label' => 'Error',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
            'description' => 'Procesamiento fallido']]];
