<?php

declare(strict_types=1);

return [
    'account' => [
        'heading' => 'Account',
        'description' => 'The name, email and password you sign in with.',
    ],
    'two_factor' => [
        'heading' => 'Two-step verification',
        'description_optional' => 'Optional. Once enabled, after your password you enter a 6-digit code from an app on your phone. Save the recovery codes: you need them if you lose the phone.',
        'description_required' => 'Required on this site. After your password you enter a 6-digit code from an app on your phone. Save the recovery codes: you need them if you lose the phone.',
        'description_enabled' => 'Enabled. You already configured an authenticator app. Remove or disable it below if needed. Lost your phone? Use a recovery code or reset 2FA from the admin profile.',
    ],
];
