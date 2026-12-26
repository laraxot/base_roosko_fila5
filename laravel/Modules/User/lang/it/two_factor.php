<?php

declare(strict_types=1);

return [
    'label' => 'Autenticazione a due fattori (2FA)',
    'plural_label' => 'Autenticazione a due fattori (2FA)',
    'fields' => [
        'status' => [
            'label' => '2FA',
            'placeholder' => '—',
            'helper_text' => 'Stato dell\'app di autenticazione dell\'utente',
            'description' => 'Abilitata quando l\'utente ha configurato l\'app di autenticazione dal profilo',
        ],
    ],
    'status' => [
        'enabled' => 'Abilitata',
        'disabled' => 'Disabilitata',
    ],
    'filters' => [
        'enabled' => '2FA abilitata',
        'disabled' => '2FA disabilitata',
    ],
    'actions' => [
        'reset' => [
            'label' => 'Reset 2FA',
            'tooltip' => 'Azzera app di autenticazione e codici di recupero dell\'utente',
            'modal_heading' => 'Resettare la 2FA?',
            'modal_description' => 'Segreto dell\'app di autenticazione e codici di recupero verranno azzerati. Al prossimo accesso l\'utente dovrà configurare di nuovo la 2FA. Usare solo dopo aver verificato l\'identità dell\'utente, ad esempio se ha perso il telefono.',
            'submit_label' => 'Sì, resetta la 2FA',
            'success' => '2FA resettata: l\'utente dovrà configurarla di nuovo al prossimo accesso.',
        ],
    ],
];
