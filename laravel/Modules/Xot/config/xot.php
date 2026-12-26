<?php

declare(strict_types=1);

return [
    /*
     * |--------------------------------------------------------------------------
     * | Base Paths
     * |--------------------------------------------------------------------------
     * |
     * | These constants define the base paths for different parts of the application.
     * | Using these constants instead of hardcoded paths helps prevent path-related errors.
     * |
     */
    'paths' => [
        // Dal progetto in cui gira, non i percorsi di un'installazione specifica (erano quelli di orisbroker)
        'base' => dirname(base_path()),
        'laravel' => base_path(),
        'modules' => base_path('Modules'),
        'docs' => dirname(base_path()).'/docs',
    ],
    /*
     * |--------------------------------------------------------------------------
     * | Module Paths
     * |--------------------------------------------------------------------------
     * |
     * | These paths are automatically generated based on the base modules path
     * | and should be used when referencing module-specific directories.
     * |
     */
    'module_paths' => [
        'xot' => base_path('Modules/Xot'),
    ],
];
