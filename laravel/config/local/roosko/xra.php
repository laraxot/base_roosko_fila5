<?php

declare(strict_types=1);

return [
    'adm_home' => '01',
    'enable_ads' => '0',
    'main_module' => 'Roosko',
    'primary_lang' => 'it',
    'pub_theme' => 'TwentyOne',
    'show_trans_key' => false,
    'disable_admin_dynamic_route' => true,
    // Roosko non ha un sito pubblico: ingresso e reindirizzamenti stanno in Modules/Roosko/routes/web.php.
    'disable_frontend_dynamic_route' => true,
    'register_adm_theme' => false,
    'register_pub_theme' => true,
    // Campanella delle notifiche nel database in tutti i pannelli (XotBasePanelProvider): avvisi come RENTRI fallito
    // o soglia di stoccaggio superata arrivano qui. Tabella `notifications` della migrazione di Notify.
    'disable_database_notifications' => false,
    // Funzioni di Filament per tutti i pannelli del tenant (Modules\Xot\Datas\FilamentFeaturesData).
    'filament' => [
        'database_notifications_polling' => '30s',
        'unsaved_changes_alerts' => true,
        // La pagina operatore resta a pagina intera: la esclude il pannello Roosko (getSpaUrlExceptions()).
        'spa' => true,
        // Scorciatoia pronta per quando le risorse di dominio avranno un titolo ricercabile ($recordTitleAttribute):
        // oggi nessuna lo ha, e la ricerca globale accesa mostrerebbe un campo che non trova nulla.
        'global_search' => false,
        'global_search_key_bindings' => ['mod+k'],
        'table_filters_layout' => 'dropdown',
    ],
];
