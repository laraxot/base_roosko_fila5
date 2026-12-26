<?php

declare(strict_types=1);

/*
 * Inbox unificata WhatsApp/Email dentro Notify.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Nessun segreto qui:
 * valori veri dall'ospite via notify-env / config di progetto
 * (notify.channel_inbox.*). Il classificatore AI è legato
 * dall'ospite a ChannelMessageClassifierContract; default nullo,
 * nessuna proposta automatica.
 */
return [
    // Soglia confidenza AI (0-100) per auto-archiviazione nota certa.
    'ai_confidence_threshold' => 80,

    // Auto-archiviazione solo se true, confidenza sopra soglia,
    // intent work_order_note, requires_approval false e subject
    // già agganciato. Default spento: proposta da approvare.
    'auto_archive_certain_notes' => false,

    // Utente approvatore di default delle proposte (id stringa).
    'default_approval_user_id' => null,

    // Secret HMAC del webhook email AI in ingresso. Null = webhook
    // chiuso (fail-closed), mai aperto.
    'email_inbound_secret' => null,

    // Polling IMAP: eseguito da job/comando dell'ospite che chiama
    // StoreIncomingEmailMessageAction; Notify non custodisce
    // credenziali casella.
    'email_polling' => [
        'enabled' => false,
        'limit' => 50,
    ],
];
