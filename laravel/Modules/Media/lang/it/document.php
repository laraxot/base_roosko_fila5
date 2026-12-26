<?php

declare(strict_types=1);

/*
 * Documenti di commessa dentro Media (migrati da iTER7 Documents).
 * Italiano semplice, parole del mestiere.
 */
return [
    'resource' => [
        'name' => 'Documento',
        'plural' => 'Documenti',
    ],
    'navigation' => [
        'name' => 'Documenti',
        'group' => 'Media',
        'label' => 'Documenti',
        'icon' => 'heroicon-o-document-text',
    ],
    'fields' => [
        'kind' => ['label' => 'Tipo'],
        'title' => ['label' => 'Titolo'],
        'captured_at' => ['label' => 'Foto scattata il'],
        'sync_status' => ['label' => 'Sincronizzazione'],
        'uploaded_by' => ['label' => 'Caricato da'],
    ],
    'actions' => [
        'upload_photos' => 'Carica foto',
        'attach' => 'Allega alla commessa',
    ],
];
