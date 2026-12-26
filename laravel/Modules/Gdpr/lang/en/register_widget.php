<?php

declare(strict_types=1);

return [
    'sections' => [
        'gdpr::register' => [
            'sections' => [
                'user_info' => [
                    'label' => 'gdpr::register.sections.user_info',
                    'heading' => 'gdpr::register.sections.user_info',
                ],
                'required_consents' => [
                    'label' => 'gdpr::register.sections.required_consents',
                    'heading' => 'gdpr::register.sections.required_consents',
                ],
                'optional_consents' => [
                    'label' => 'gdpr::register.sections.optional_consents',
                    'heading' => 'gdpr::register.sections.optional_consents',
                ],
            ],
        ],
    ],
    'fields' => [
        'first_name' => [
            'tooltip' => '',
            'label' => 'First name',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'tooltip' => '',
            'label' => 'Last name',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'email' => [
            'tooltip' => '',
            'label' => 'Email',
            'placeholder' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'password' => [
            'tooltip' => '',
        ],
        'password_confirmation' => [
            'tooltip' => '',
        ],
        'privacy_policy_accepted' => [
            'tooltip' => '',
        ],
        'terms_accepted' => [
            'tooltip' => '',
        ],
        'data_processing_accepted' => [
            'tooltip' => '',
        ],
        'marketing_consent' => [
            'tooltip' => '',
        ],
        'profiling_consent' => [
            'tooltip' => '',
        ],
        'analytics_consent' => [
            'tooltip' => '',
        ],
        'third_party_consent' => [
            'tooltip' => '',
            'helper_text' => 'third_party_consent',
            'description' => '',
            'label' => 'third_party_consent',
            'placeholder' => 'third_party_consent',
        ],
        'already_registered' => [
            'label' => '',
            'tooltip' => '',
        ],
    ],
    'navigation' => [
        'label' => 'Missing Navigation Label',
        'plural_label' => 'Missing Navigation Plural Label',
        'group' => 'Missing Group',
        'icon' => 'heroicon-o-puzzle-piece',
        'sort' => 100,
    ],
    'label' => 'Missing Label',
    'plural_label' => 'Missing Plural label',
    'actions' => [
        'hidePassword' => [
            'tooltip' => 'Hide password',
            'icon' => 'hidePassword',
            'label' => 'Hide password',
        ],
        'showPassword' => [
            'tooltip' => 'Show password',
            'icon' => 'showPassword',
            'label' => 'Show password',
        ],
    ],
];
