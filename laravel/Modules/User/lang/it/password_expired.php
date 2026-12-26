<?php

declare(strict_types=1);

return [
    'title' => 'Password Scaduta, Reimposta Password',
    'heading' => 'Crea una Nuova Password',
    'sub_heading' => 'La tua password è scaduta, per favore crea una nuova password',
    'fields' => [
        'current_password' => [
            'label' => 'Current Password',
            'validation_attribute' => 'current_password',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'password' => [
            'label' => 'Password',
            'validation_attribute' => 'password',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'password_confirmation' => [
            'label' => 'Confirm Password',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'form' => [
        'current_password' => [
            'label' => 'Current Password',
            'validation_attribute' => 'current_password',
        ],
        'password' => [
            'label' => 'Password',
            'validation_attribute' => 'password',
        ],
        'password_confirmation' => [
            'label' => 'Confirm Password',
        ],
    ],
    'actions' => [
        'reset_password' => [
            'label' => 'Reset Password',
        ],
        'cancel' => [
            'label' => 'Cancel',
        ],
        'resetPassword' => [
            'label' => 'resetPassword',
        ],
        'showPassword' => [
            'label' => 'showPassword',
        ],
        'hidePassword' => [
            'label' => 'hidePassword',
        ],
    ],
    'reset_password' => 'Reset Password',
    'password_reset' => 'Password Reset',
    'notifications' => [
        'wrong_password' => [
            'title' => 'Wrong Password',
            'body' => 'The current password you entered is incorrect.',
        ],
        'column_not_found' => [
            'title' => 'Column Not Found',
            'body' => 'Either the column ":column_name" or the password column ":password_column_name" was not found in the :table_name table.',
        ],
        'password_reset' => [
            'success' => 'Password Reset Successful',
        ],
        'same_password' => [
            'title' => 'Same Password',
            'body' => 'The new password must be different from the current password.',
        ],
    ],
    'exceptions' => [
        'column_not_found' => 'Either the column ":column_name" or the password column ":password_column_name" was not found in the ":table_name" table. Please publish migrations and run them, if the error still persists, publish the config file and update the table_name, column_name, and password_column_name values.',
    ],
    // Navigazione pannello (module_quaeris_fila5#15): valori veri, non il
    // segnaposto inglese con gruppo «General» che il censimento del
    // pannello intero risolveva anche per questa pagina nascosta.
    'navigation' => [
        'name' => 'Password scaduta',
        'plural' => 'Password scaduta',
        'group' => [
            'name' => 'Account',
            'description' => 'Account',
        ],
        'label' => 'Password scaduta',
        'sort' => 99,
        'icon' => 'heroicon-o-key',
    ],
    'label' => 'Password Expired',
    'plural_label' => 'Password Expired (Plurale)',
];
