<?php

declare(strict_types=1);

/* Chiavi lette dal LangServiceProvider per il ChannelRecipientFilter; le etichette visibili stanno in channel_recipient_filter.php. */
return [
    'fields' => [
        'has_email' => ['label' => 'Con email'],
        'has_sms' => ['label' => 'Con numero per SMS'],
        'has_whatsapp' => ['label' => 'Con WhatsApp'],
        'value' => ['label' => 'Valore'],
    ],
];
