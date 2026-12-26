<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Media',
        'label' => 'Diagnostica AWS',
    ],
    'label' => 'Aws Test',
    'plural_label' => 'Aws Test (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        's3_results' => [
            'label' => 'Risultati S3',
        ],
        'cloudfront_url' => [
            'label' => 'URL CloudFront',
        ],
        'cloudfront_results' => [
            'label' => 'Risultati CloudFront',
        ],
        'iam_user' => [
            'label' => 'Utente IAM',
        ],
        'iam_results' => [
            'label' => 'Risultati IAM',
        ],
        'full_results' => [
            'label' => 'Risultati della diagnostica',
        ],
        'aws_config' => [
            'label' => 'Configurazione AWS',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Aws Test',
        ],
        'edit' => [
            'label' => 'Modifica Aws Test',
        ],
        'delete' => [
            'label' => 'Elimina Aws Test',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
        'test_s3_connection' => [
            'label' => 'Prova connessione S3',
        ],
        'test_s3_permissions' => [
            'label' => 'Prova permessi S3',
        ],
        'test_file_operations' => [
            'label' => 'Prova operazioni sui file',
        ],
        'test_cloudfront_config' => [
            'label' => 'Prova configurazione CloudFront',
        ],
        'test_signed_urls' => [
            'label' => 'Prova URL firmati',
        ],
        'test_iam_credentials' => [
            'label' => 'Prova credenziali IAM',
        ],
        'test_iam_policies' => [
            'label' => 'Prova policy IAM',
        ],
        'run_full_diagnostic' => [
            'label' => 'Esegui diagnostica completa',
        ],
    ],
    'title' => 'Diagnostica AWS',
];
