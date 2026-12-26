<?php

declare(strict_types=1);

return [
    'account' => [
        'heading' => 'Account',
        'description' => 'Nome, email e password con cui entri.',
    ],
    'two_factor' => [
        'heading' => 'Verifica in due passaggi',
        'description_optional' => 'Facoltativa. Se la attivi, dopo la password inserisci un codice di 6 cifre preso da un\'app sul telefono. Salva i codici di recupero: servono se perdi il telefono.',
        'description_required' => 'Obbligatoria su questo sito. Dopo la password inserisci un codice di 6 cifre preso da un\'app sul telefono. Salva i codici di recupero: servono se perdi il telefono.',
        'description_enabled' => 'Attiva. Hai già configurato l\'app di autenticazione. Rimuovila o disattivala qui sotto se necessario. Hai perso il telefono? Usa un codice di recupero o reimposta la 2FA dal profilo admin.',
    ],
];
