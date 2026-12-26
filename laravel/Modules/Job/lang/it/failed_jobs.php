<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'connection' => ['label' => 'Connessione'],
        'queue' => ['label' => 'Coda'],
        'failed_at' => ['label' => 'Fallito'],
        'uuid' => ['label' => 'UUID'],
        'payload' => ['label' => 'Payload'],
        'exception' => ['label' => 'Eccezione'],
        'job' => ['label' => 'Job → per chi'],
        'error' => ['label' => 'Errore e cosa fare'],
        'exception_class' => ['label' => 'Tipo'],
    ],
    'actions' => [
        'retry' => [
            'label' => 'Riprova',
            'tooltip' => 'Rimetti in coda questo job',
            'confirm' => 'Il job torna in coda e viene rieseguito. Ha senso solo se la causa è stata corretta.',
            'done' => 'Job rimesso in coda',
        ],
        'retry_all' => [
            'label' => 'Riprova tutti',
            'confirm' => 'Tutti i job falliti tornano in coda. Ha senso solo se le cause sono state corrette.',
            'done' => 'Tutti i job falliti sono stati rimessi in coda',
        ],
        'delete_all' => [
            'label' => 'Elimina tutti',
            'confirm' => 'I job falliti vengono cancellati e non si possono più riprovare.',
            'done' => 'Job falliti eliminati',
        ],
        'view' => ['label' => 'Dettaglio'],
        'edit' => ['label' => 'Modifica'],
        'delete' => ['label' => 'Elimina'],
    ],
    'hints' => [
        'data_truncated' => 'Il valore non entra nella colonna: tipo o lunghezza della colonna non adatti (es. ID UUID in una colonna numerica). Correggi lo schema, poi riprova.',
        'duplicate_entry' => 'Esiste già un record con la stessa chiave unica: il job è stato eseguito due volte o il dato è duplicato.',
        'unknown_column' => 'Colonna inesistente: manca una migrazione o il codice usa un nome vecchio.',
        'missing_table' => 'Tabella inesistente: manca una migrazione o la connessione punta al database sbagliato.',
        'connection_refused' => 'Database o servizio non raggiungibile al momento dell\'esecuzione: se ora risponde, riprova.',
        'model_not_found' => 'Il record su cui lavorava il job non esiste più (cancellato prima dell\'esecuzione): riprovare non serve, elimina il job.',
        'timeout' => 'Il job ha superato il tempo o i tentativi: va reso più leggero o va alzato il timeout del worker.',
    ],
];
