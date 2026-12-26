<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Media',
        'label' => 'S3 test',
    ],
    'fields' => [
        'debug_output' => [
            'description' => 'Debug output of the S3 test',
            'label' => 'Debug output',
            'placeholder' => 'Test results will be shown here',
            'helper_text' => 'Debug information for the S3 connection',
            'tooltip' => '',
        ],
        'attachment' => [
            'label' => 'Attachment',
            'placeholder' => 'Select a file to upload',
            'helper_text' => 'File used for the upload test',
            'description' => 'Test file to check uploads to S3',
            'tooltip' => '',
        ],
    ],
    'actions' => [
        'sendEmail' => [
            'label' => 'Send email',
        ],
        'clearResults' => [
            'label' => 'Clear results',
        ],
        'debugConfig' => [
            'label' => 'Configuration debug',
        ],
        'testFileOperations' => [
            'label' => 'File operations test',
        ],
        'testCredentials' => [
            'label' => 'Credentials test',
        ],
        'testS3Connection' => [
            'label' => 'S3 connection test',
        ],
        'testPermissions' => [
            'label' => 'Permissions test',
        ],
        'testBucketPolicy' => [
            'label' => 'Bucket policy test',
        ],
        'testCloudFront' => [
            'label' => 'CloudFront test',
        ],
        'test01' => [
            'label' => 'Test 01',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
    ],
    'label' => 'S3 test',
    'plural_label' => 'S3 tests',
    'title' => 'S3 test',
];
