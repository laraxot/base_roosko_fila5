<?php

declare(strict_types=1);

return [
    'name' => 'Activity',
    'description' => 'Modulo per il tracciamento delle attività degli utenti',
    // 'icon' => 'heroicon-o-clock',
    'icon' => 'activity-icon',
    'navigation' => [
        'enabled' => true,
        'sort' => 20,
    ],
    'routes' => [
        'enabled' => true,
        'middleware' => ['web', 'auth'],
    ],
    'log_viewer' => [
        // Mascheramento PII/segreti in pagina Log e download (#49).
        // Fail-closed: solo un falso esplicito disattiva, un refuso no.
        // La variabile d'ambiente si legge in `config/activity.php`, che prevale su questo file.
        'mask_pii' => true,
        // Decisione D12 (#49): i log contengono contatti di tutti i gestori,
        // quindi di default li legge solo il super-admin nominativo. La delega
        // al permesso `log.viewAny` richiede il modo esplicito
        // `super_admin_or_permission` (env ACTIVITY_LOG_ACCESS in
        // `config/activity.php`); un valore ignoto resta sul default stretto.
        'access' => 'super_admin_only',
    ],
    'providers' => [
        'Modules\\Activity\\Providers\\ActivityServiceProvider',
    ],
];
