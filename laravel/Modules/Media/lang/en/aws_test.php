<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Media',
        'label' => 'AWS diagnostics',
    ],
    'label' => 'AWS test',
    'plural_label' => 'AWS tests',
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
        's3_results' => [
            'label' => 'S3 results',
        ],
        'cloudfront_url' => [
            'label' => 'CloudFront URL',
        ],
        'cloudfront_results' => [
            'label' => 'CloudFront results',
        ],
        'iam_user' => [
            'label' => 'IAM user',
        ],
        'iam_results' => [
            'label' => 'IAM results',
        ],
        'full_results' => [
            'label' => 'Diagnostics results',
        ],
        'aws_config' => [
            'label' => 'AWS configuration',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create AWS test',
        ],
        'edit' => [
            'label' => 'Edit AWS test',
        ],
        'delete' => [
            'label' => 'Delete AWS test',
        ],
        'test_s3_connection' => [
            'label' => 'Test S3 connection',
        ],
        'test_s3_permissions' => [
            'label' => 'Test S3 permissions',
        ],
        'test_file_operations' => [
            'label' => 'Test file operations',
        ],
        'test_cloudfront_config' => [
            'label' => 'Test CloudFront configuration',
        ],
        'test_signed_urls' => [
            'label' => 'Test signed URLs',
        ],
        'test_iam_credentials' => [
            'label' => 'Test IAM credentials',
        ],
        'test_iam_policies' => [
            'label' => 'Test IAM policies',
        ],
        'run_full_diagnostic' => [
            'label' => 'Run full diagnostics',
        ],
        'profile' => [
            'label' => 'Profile',
        ],
        'logout' => [
            'label' => 'Log out',
        ],
    ],
    'title' => 'AWS diagnostics',
];
