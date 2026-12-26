<?php

declare(strict_types=1);

/*
 * Ruoli ditta e permessi di base (ex Auth iTER7). Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 * I codici ruolo sono stabili; le etichette italiane stanno in
 * lang/{it,en,es}/company_role_enum.php. Il cliente non è un ruolo: link semplice.
 */
return [
    'roles' => [
        'owner' => ['view_prices', 'view_margins', 'approve_hours', 'manage_users', 'manage_company'],
        'foreman' => ['view_prices', 'approve_hours', 'assign_work'],
        'worker' => ['view_assigned_work', 'record_hours', 'record_materials'],
    ],
    'guest_link_valid_days' => 30,
];
