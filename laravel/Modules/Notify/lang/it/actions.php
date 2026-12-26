<?php

declare(strict_types=1);

return [
    'send_notification_bulk' => [
        'label' => 'Invia notifiche',
        'form' => [
            'template_slug' => [
                'label' => 'Template',
                'placeholder' => 'Seleziona un template',
                'helper_text' => 'Seleziona il template di notifica da utilizzare',
            ],
            'channels' => [
                'label' => 'Canali',
                'helper_text' => 'Seleziona uno o più canali di invio',
                'options' => [
                    'mail' => 'Email',
                    'sms' => 'SMS',
                    'whatsapp' => 'WhatsApp',
                ],
            ],
        ],
        'errors' => [
            'unsupported_channel' => 'Canale :channel non supportato',
            'email_not_available' => 'Email non disponibile per questo record',
            'phone_not_available' => 'Numero di telefono non disponibile per questo record',
            'whatsapp_not_available' => 'Numero WhatsApp non disponibile per questo record',
            'channel_not_sent' => 'Canale non inviato (dati non disponibili]',
        ],
        'notifications' => [
            'warning' => [
                'title' => 'Dati non validi',
                'invalid_data' => 'Template e almeno un canale devono essere selezionati',
            ],
            'error' => [
                'title' => 'Alcune notifiche non sono state inviate',
                'item' => ':record (:channel): :error',
                'more_errors' => '... e altri :count errori',
            ],
            'result' => [
                'title' => '{0} Nessuna notifica messa in coda|{1} 1 notifica messa in coda per l\'invio|[2,*] :count notifiche messe in coda per l\'invio',
                'reached' => 'Destinatari raggiunti: :reached su :selected selezionati.',
                'skipped' => '{1} :channel: 1 saltato perché senza recapito.|[2,*] :channel: :count saltati perché senza recapito.',
                'errors' => 'Errori: :count.',
                'queue' => 'Partono dalla coda in pochi secondi; un invio che fallisce si trova in Job › Jobs Falliti.',
            ],
        ],
    ],
    'label' => 'Actions',
    'plural_label' => 'Actions (Plurale)',
    'navigation' => [
        'name' => 'Actions',
        'plural' => 'Actions',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Actions',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Actions',
        ],
        'edit' => [
            'label' => 'Modifica Actions',
        ],
        'delete' => [
            'label' => 'Elimina Actions',
        ],
    ],
];
