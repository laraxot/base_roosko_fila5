<?php

declare(strict_types=1);

/*
 * Firma leggera dentro Media (migrata da iTER7 Signatures).
 * Firma semplice su telefono, dichiarata per quello che è.
 */
return [
    'resource' => [
        'name' => 'Firma',
        'plural' => 'Firme',
    ],
    'navigation' => [
        'name' => 'Firme',
        'group' => 'Media',
        'label' => 'Firme',
        'icon' => 'heroicon-o-pencil-square',
    ],
    'fields' => [
        'signer_name' => ['label' => 'Nome di chi firma'],
        'signer_email' => ['label' => 'Email di chi firma'],
        'signer_phone' => ['label' => 'Telefono di chi firma'],
        'signer_role' => ['label' => 'Ruolo'],
        'notes' => ['label' => 'Note'],
        'signed_at' => ['label' => 'Firmato il'],
        'status' => ['label' => 'Stato'],
    ],
    'actions' => [
        'capture' => 'Fai firmare',
        'save' => 'Salva firma',
    ],
    'messages' => [
        'light_signature' => 'Firma semplice su telefono: prova di accettazione con data e nome.',
    ],
];
