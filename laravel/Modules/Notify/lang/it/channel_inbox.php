<?php

declare(strict_types=1);

/*
 * Inbox unificata WhatsApp/Email dentro Notify.
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot. Italiano semplice:
 * parole del mestiere, niente inglese visibile all'artigiano.
 */
return [
    'resource' => [
        'name' => 'Messaggi clienti',
        'plural' => 'Messaggi clienti',
    ],
    'navigation' => [
        'name' => 'Messaggi clienti',
        'group' => 'Comunicazioni',
        'label' => 'Messaggi clienti',
        'icon' => 'heroicon-o-chat-bubble-left-right',
    ],
    'channels' => [
        'whatsapp' => 'WhatsApp',
        'email' => 'Email',
    ],
    'fields' => [
        'identifier' => ['label' => 'Numero o email'],
        'display_name' => ['label' => 'Nome cliente'],
        'status' => ['label' => 'Stato'],
        'last_message_at' => ['label' => 'Ultimo messaggio'],
        'body' => ['label' => 'Messaggio'],
        'subject_line' => ['label' => 'Oggetto'],
        'summary' => ['label' => 'Proposta'],
        'confidence' => ['label' => 'Sicurezza proposta'],
        'is_linked' => ['label' => 'Cliente riconosciuto'],
    ],
    'actions' => [
        'approve' => 'Approva',
        'reject' => 'Rifiuta',
        'reply' => 'Rispondi',
        'mark_processed' => 'Segna come gestita',
    ],
    'messages' => [
        'proposal_pending' => 'C’è una proposta da approvare.',
        'customer_not_recognized' => 'Cliente non riconosciuto: collega il numero alla scheda cliente.',
        'webhook_signature_invalid' => 'Firma webhook non valida.',
    ],
];
