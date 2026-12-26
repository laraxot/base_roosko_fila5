<?php

declare(strict_types=1);

return [
    'sections' => [
        'empty' => [
            'label' => '',
            'heading' => 'empty',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'placeholder' => 'Nome del ristorante o della sede',
            'helper_text' => 'Come compare nel pannello e nel sito.',
            'description' => 'name',
        ],
        'slug' => [
            'label' => 'Codice',
            'placeholder' => 'slug',
            'helper_text' => 'Si genera da solo dal nome: è la parte dell\'indirizzo che identifica il tenant.',
            'description' => 'slug',
        ],
        'domain' => [
            'label' => 'Dominio',
            'placeholder' => 'domain',
            'helper_text' => 'Il sottodominio del tenant.',
            'description' => 'domain',
        ],
        'email_address' => [
            'label' => 'E-mail',
            'placeholder' => 'email_address',
            'helper_text' => 'Email di contatto del tenant.',
            'description' => 'email_address',
        ],
        'phone' => [
            'label' => 'Telefono',
            'placeholder' => 'phone',
            'helper_text' => 'Telefono fisso.',
            'description' => 'phone',
        ],
        'mobile' => [
            'label' => 'Cellulare',
            'placeholder' => 'mobile',
            'helper_text' => 'Cellulare.',
            'description' => 'mobile',
        ],
        'address' => [
            'label' => 'Indirizzo',
            'placeholder' => 'address',
            'helper_text' => 'Indirizzo della sede.',
            'description' => 'address',
        ],
        'primary_color' => [
            'label' => 'Colore principale',
            'placeholder' => 'primary_color',
            'helper_text' => 'Colore principale del tema.',
            'description' => 'primary_color',
        ],
        'secondary_color' => [
            'label' => 'Colore secondario',
            'placeholder' => 'secondary_color',
            'helper_text' => 'Colore secondario del tema.',
            'description' => 'secondary_color',
        ],
    ],
];
