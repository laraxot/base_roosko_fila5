<?php

declare(strict_types=1);

return [
    'label' => 'Contacts',
    'no_contacts' => 'No contacts available',
    'tooltip' => [
        'phone' => 'Click to call',
        'mobile' => 'Click to call',
        'email' => 'Click to send email',
        'pec' => 'Click to send PEC',
        'whatsapp' => 'Click to open WhatsApp',
        'fax' => 'Fax number',
    ],
    'aria_labels' => [
        'contact_list' => 'Contact list',
        'contact_link' => 'Contact link',
        'no_contacts' => 'No contacts available',
    ],
    'navigation' => [
        'label' => 'Contacts',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
        'name' => 'Contact column',
        'plural' => 'Contact column',
    ],
    'plural_label' => 'Missing Plural label',
    'fields' => [
        'id' => [
            'label' => 'Identifier',
            'tooltip' => 'Unique identifier of the record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Created on',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Last modified',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create contact column',
        ],
        'edit' => [
            'label' => 'Edit contact column',
        ],
        'delete' => [
            'label' => 'Delete contact column',
        ],
    ],
];
