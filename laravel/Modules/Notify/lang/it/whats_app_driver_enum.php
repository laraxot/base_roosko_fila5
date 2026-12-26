<?php

declare(strict_types=1);
/*
 * Chiavi lette da Modules\Xot\Traits\EnumTrait tramite TransTrait::transClass():
 * la chiave e' `<modulo>::<snake(NomeClasse)>.values.<valore>.<attributo>`.
 * Il suffisso `Enum` NON viene rimosso dal nome del file: vedi
 * TransTrait::getKeyTransClass(). Senza queste voci getLabel()/getColor()/getIcon()
 * restituiscono la stringa 'fix:<chiave>', che finisce a video.
 */

return [
    'values' => [
        'twilio' => [
            'label' => 'Twilio',
            'color' => 'danger',
            'icon' => 'heroicon-o-phone',
            'description' => 'Gateway Twilio',
        ],
        'messagebird' => [
            'label' => 'MessageBird',
            'color' => 'info',
            'icon' => 'heroicon-o-paper-airplane',
            'description' => 'Gateway MessageBird',
        ],
        'vonage' => [
            'label' => 'Vonage',
            'color' => 'warning',
            'icon' => 'heroicon-o-signal',
            'description' => 'Gateway Vonage',
        ],
        'infobip' => [
            'label' => 'Infobip',
            'color' => 'success',
            'icon' => 'heroicon-o-globe-alt',
            'description' => 'Gateway Infobip',
        ],
        'facebook' => [
            'label' => 'Meta (Facebook) Cloud API',
            'color' => 'info',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'WhatsApp Meta Cloud API diretta',
        ],
        '360dialog' => [
            'label' => '360dialog',
            'color' => 'success',
            'icon' => 'heroicon-o-arrows-right-left',
            'description' => 'BSP WhatsApp 360dialog',
        ],
        'ycloud' => [
            'label' => 'YCloud',
            'color' => 'primary',
            'icon' => 'heroicon-o-cloud',
            'description' => 'BSP WhatsApp YCloud',
        ],
    ],
];
