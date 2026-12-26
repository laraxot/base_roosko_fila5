<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'breadcrumb',
        'plural' => 'breadcrumbs',
        'group' => [
            'name' => 'Sito',
        ],
    ],
    'fields' => [
        'background_color' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Colore di sfondo',
        ],
        'background' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Immagine di sfondo',
        ],
        'overlay_color' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Colore di sovrapposizione',
        ],
        'overlay_opacity' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Opacità della sovrapposizione (%)',
        ],
        'class' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Classe CSS',
            'placeholder' => 'Classe CSS del percorso di navigazione',
        ],
        'style' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
            'label' => 'Stile in linea',
            'placeholder' => 'Stile CSS del percorso di navigazione',
        ],
        'name' => [
            'label' => 'Nome',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'guard_name' => [
            'label' => 'Guard',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'permissions' => [
            'label' => 'Permessi',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'roles' => [
            'label' => 'Ruoli',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'first_name' => [
            'label' => 'Nome',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'last_name' => [
            'label' => 'Cognome',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'view' => [
            'label' => 'Modello',
        ],
    ],
    'rating' => [
        'no_import' => 'Nessuna cifra inserita',
        'import_zero' => 'Nessuna cifra inserita',
        'import_min' => 'Hai superato la cifra di :credits: crediti',
        'no_choice' => 'Nessuna opzione scelta',
    ],
    'single_expired' => 'Scaduto',
    'expired' => 'Articolo scaduto, non si possono fare più scommesse',
    'no_vote' => 'Siamo spiacenti, ma questa votazione è chiusa da :TIME, per favore prova a fare un altra previsione',
    'your_bet' => 'La tua previsione',
    'your_amount' => 'Previsione',
    'if_win' => 'Se vinci',
    'actions' => [
        'import' => [
            'fields' => [
                'import_file' => 'Seleziona un file XLS o CSV da caricare',
            ],
        ],
        'export' => [
            'filename_prefix' => 'Aree al',
            'columns' => [
                'name' => 'Nome area',
                'parent_name' => 'Nome area livello superiore',
            ],
        ],
        'updateAction' => [
            'label' => 'Salva modifiche',
            'tooltip' => '',
        ],
    ],
    'label' => 'Breadcrumb',
    'plural_label' => 'Breadcrumb (Plurale)',
    'messages' => [
        'saved' => 'Impostazioni salvate',
        'error' => 'Errore durante il salvataggio',
    ],
    'title' => 'Percorso di navigazione',
];
