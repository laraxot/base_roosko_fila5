<?php

declare(strict_types=1);

return [
    'values' => [
        'pending' => [
            'label' => 'Pending',
            'color' => 'gray',
            'icon' => 'heroicon-o-clock',
            'description' => 'Pending processing'],
        'processing' => [
            'label' => 'Processing',
            'color' => 'warning',
            'icon' => 'heroicon-o-arrow-path',
            'description' => 'Processing in progress'],
        'processed' => [
            'label' => 'Processed',
            'color' => 'success',
            'icon' => 'heroicon-o-check-circle',
            'description' => 'Message processed'],
        'needs_review' => [
            'label' => 'Needs review',
            'color' => 'warning',
            'icon' => 'heroicon-o-exclamation-triangle',
            'description' => 'Needs review'],
        'failed' => [
            'label' => 'Failed',
            'color' => 'danger',
            'icon' => 'heroicon-o-x-circle',
            'description' => 'Processing failed']]];
