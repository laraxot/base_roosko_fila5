<?php

declare(strict_types=1);

return [
    'fields' => [
        'password' => 'Passwort',
    ],
    'requirements' => [
        'min' => 'Mindestens :min Zeichen',
        'with' => ', mit :list',
        'mixed_case' => 'einem Groß- und einem Kleinbuchstaben',
        'letters' => 'einem Buchstaben',
        'numbers' => 'einer Zahl',
        'symbols' => 'einem Sonderzeichen',
        'uncompromised' => 'Es darf nicht in bekannten Datenlecks vorkommen.',
    ],
];
