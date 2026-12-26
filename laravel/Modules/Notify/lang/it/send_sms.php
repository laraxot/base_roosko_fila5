<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Invio SMS',
        'plural' => 'Invio SMS',
    ],
    'navigation' => [
        'name' => 'Invio SMS',
        'plural' => 'Invio SMS',
        'group' => [
            'name' => 'Notifiche',
            'description' => 'Gestione dell\'invio di notifiche SMS',
        ],
        'label' => 'Invio SMS',
        'icon' => 'heroicon-o-device-phone-mobile',
        'sort' => 15,
    ],
    'fields' => [
        'driver' => [
            'description' => 'Driver SMS',
            'helper_text' => 'Seleziona il provider per l\'invio SMS',
            'placeholder' => 'Seleziona un driver',
            'label' => 'Driver',
            'tooltip' => '',
        ],
        'message' => [
            'description' => 'Contenuto del messaggio',
            'helper_text' => 'Testo del messaggio da inviare',
            'placeholder' => 'Scrivi il messaggio',
            'label' => 'Messaggio',
            'tooltip' => '',
        ],
        'phone' => [
            'description' => 'Numero di telefono',
            'helper_text' => 'Numero del destinatario',
            'placeholder' => 'Inserisci il numero',
            'label' => 'Numero telefono',
            'tooltip' => '',
        ],
        'gateway' => [
            'description' => 'Gateway SMS',
            'helper_text' => 'Gateway utilizzato per l\'invio',
            'placeholder' => 'Gateway SMS',
            'label' => 'Gateway',
            'tooltip' => '',
        ],
        'to' => [
            'description' => 'to',
            'helper_text' => 'to',
            'placeholder' => 'to',
            'label' => 'to',
            'tooltip' => '',
        ],
        'template_slug' => [
            'description' => 'template_slug',
            'helper_text' => 'Usa lo sms_template del MailTemplate; altrimenti scrivi il testo qui sotto.',
            'placeholder' => 'template_slug',
            'label' => 'Template (facoltativo)',
            'tooltip' => '',
        ],
        'recipient' => [
            'label' => 'Destinatario',
            'helper_text' => 'Formato internazionale, es. +393401234567.',
        ],
        'from' => [
            'label' => 'Mittente',
            'helper_text' => 'Max 11 caratteri. Vuoto = mittente del template o di config/sms.php.',
        ],
        'body' => [
            'label' => 'Testo',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia SMS',
            'tooltip' => 'Invia un messaggio SMS al destinatario',
            'success_message' => 'SMS inviato con successo',
            'error_message' => 'Errore nell\'invio dell\'SMS',
            'icon' => 'send',
        ],
        'test' => [
            'label' => 'Test connessione',
            'tooltip' => 'Verifica la connessione con il provider',
            'success_message' => 'Connessione verificata con successo',
            'error_message' => 'Errore nella verifica della connessione',
        ],
        'save' => [
            'label' => 'save',
            'icon' => 'save',
            'tooltip' => 'save',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
        'sendSMS' => [
            'label' => 'sendSMS',
        ],
    ],
    'messages' => [
        'success' => 'SMS inviato con successo',
        'error' => 'Si è verificato un errore durante l\'invio dell\'SMS',
        'confirmation' => 'Sei sicuro di voler inviare questo SMS?',
    ],
    'label' => 'Send Sms',
    'plural_label' => 'Send Sms (Plurale)',
    'sections' => [
        'page' => [
            'title' => 'Test Invio SMS',
            'description' => 'Utilizza questo form per testare l\'invio di messaggi SMS tramite diversi provider.',
        ],
    ],
    'diagnostics' => [
        'title' => 'Configurazione SMS',
        'default_driver' => 'Driver predefinito: :driver',
        'queue' => 'Coda: :queue',
        'default_driver_missing' => 'ATTENZIONE: il driver predefinito ":driver" non è in SmsDriverEnum.',
        'pending_jobs' => 'ATTENZIONE: :count notifiche ferme in coda (nessun queue worker attivo?). Questa pagina invia senza coda.',
    ],
    'notifications' => [
        'sent' => [
            'title' => 'SMS accettato dal provider',
            'body' => 'Destinatario: :recipient · driver: :driver · risposta: :response',
        ],
        'error' => [
            'title' => 'Invio SMS non riuscito',
        ],
    ],
];
