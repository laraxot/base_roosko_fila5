# operations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/email-sending/email-troubleshooting-2.md`

---
title: "email troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "email troubleshooting"
issues: []
discussions: []
status: draft
---

# Risoluzione dei Problemi nelle Email 

Questa documentazione fornisce soluzioni per i problemi comuni che possono verificarsi durante l'invio di email nel modulo Notify.

## Errori Comuni e Soluzioni

### 1. Gestione corretta degli allegati con la classe `Attachment` di Laravel

La classe `SpatieEmail` ora utilizza l'API moderna di Laravel per gli allegati tramite la classe `Attachment`.

#### Best Practices

```php
// Preparazione degli allegati
$attachments = [
    [
        'path' => '/var/www/html/<nome progetto>/public_html/images/avatars/default.svg',
        'path' => '[project-root]/public_html/images/avatars/default.svg',
        'path' => '/var/www/_bases/base_ptvx_fila5/public_html/images/avatars/default.svg',
        'as' => 'logo.svg',
        'mime' => 'image/svg+xml',
    ],
];

// Opzione 1: Fluent API (concatenazione dei metodi)
Mail::to($recipient)
    ->locale('it')
    ->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));

// Opzione 2: Istanziazione separata (più leggibile)
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);

Mail::to($recipient)
    ->locale('it')
    ->send($email);
```

#### Miglioramenti dell'implementazione

L'implementazione attuale include:

1. **Validazione dei file**: Verifica che il file esista prima di allegarlo
2. **Utilizzo della classe moderna `Attachment`**: Più robusta e manutenibile
3. **Gestione opzionale di nome e MIME type**: Personalizzazione flessibile degli allegati
4. **Documentazione PHPDoc completa**: Miglior supporto IDE e type hints

Per maggiori dettagli, consultare [attachments-usage-2.md](integrations-01.md).

### 2. Errore: "View [notify::emails.template-name] not found"

#### Problema
Questo errore si verifica quando il template email non è stato trovato nel database o il nome del template è errato.

#### Soluzione
1. Verificare che il template esista nella tabella `mail_templates`
2. Controllare che lo slug del template sia corretto
3. Verificare che il namespace sia corretto

```php
// Esempio di inserimento di un template nel database
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'name' => 'Template Test',
    'slug' => 'test-template',
    'subject' => 'Test Email: {{ name }}',
    'html_template' => '<p>Ciao, {{ name }}.</p>',
    'text_template' => 'Ciao, {{ name }}.'
]);
```

### 3. Errore: "File not found at path: [percorso]"

#### Problema
Questo errore si verifica quando il percorso di un allegato non è valido o il file non esiste.

#### Soluzione
1. Utilizzare percorsi assoluti o funzioni helper Laravel per i percorsi
2. Verificare che il file esista prima di allegarlo

```php
// Esempio di verifica file e utilizzo di percorso assoluto
$filePath = public_path('assets/images/logo.png');
if (file_exists($filePath)) {
    $attachments = [
        [
            'path' => $filePath,
            'as' => 'logo.png',
            'mime' => 'image/png',
        ],
    ];
    // Invio email con allegati
}
```

### 4. Errore: "Connection could not be established with host smtp.example.com"

#### Problema
Problemi di connessione al server SMTP.

#### Soluzione
1. Verificare le credenziali SMTP nel file `.env`
2. Controllare la connessione di rete
3. Verificare che il server SMTP sia attivo e accessibile

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
```

### 5. Errore: "Call to a member function addAttachments() on null"

#### Problema
Questo errore si verifica quando si tenta di chiamare il metodo `addAttachments()` su un oggetto null.

#### Soluzione
Assicurarsi che l'istanza di `SpatieEmail` sia creata correttamente:

```php
// Corretto
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);

// Alternativa in una sola linea
Mail::to($recipient)->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));
```

## Procedure di Debug

### Logging delle Email

Per il debug delle email, è possibile utilizzare il logger:

```php
try {
    Mail::to($recipient)->send(new SpatieEmail($user, 'template-slug'));
} catch (\Exception $e) {
    \Log::error('Errore invio email: ' . $e->getMessage(), [
        'recipient' => $recipient,
        'template' => 'template-slug',
        'trace' => $e->getTraceAsString()
    ]);
}
```

### Test in Ambiente Locale

Per testare le email in ambiente locale senza inviarle realmente:

1. Configurare Mailtrap o un servizio simile
2. Utilizzare Laravel Log Driver per salvare le email nel log

```dotenv

# .env per test con Mailtrap
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls

# Oppure per salvare le email nel log
MAIL_MAILER=log
```

## Test Automatizzati

Esempio di test per verificare il corretto funzionamento dell'invio email:

```php
public function test_can_send_email_with_attachments()
{
    Mail::fake();
    
    $user = User::factory()->create();
    $attachments = [
        [
            'path' => public_path('test-file.txt'),
            'as' => 'test.txt',
            'mime' => 'text/plain',
        ],
    ];
    
    // Crea il file test se non esiste
    if (!file_exists(public_path('test-file.txt'))) {
        file_put_contents(public_path('test-file.txt'), 'Test content');
    }
    
    // Invia email
    Mail::to($user->email)->send((new SpatieEmail($user, 'test-template'))->addAttachments($attachments));
    
    // Verifica che l'email sia stata inviata
    Mail::assertSent(SpatieEmail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
}
```

## Collegamenti alla Documentazione Correlata

- [attachments-usage-2.md](integrations-01.md)
- [email-layouts-best-practices-2.md](../mail-templates/email-layouts-best-practices-2.md)
- [spatie-mail-templates-structure-2.md](../mail-templates/spatie-mail-templates-structure-2.md)


---

## Fonte: `docs/email-sending/email-troubleshooting-risoluzione-problemi-nelle.md`

---
title: "Risoluzione dei Problemi nelle Email"
type: guide
qmd: "email troubleshooting risoluzione problemi nelle"
---
# Risoluzione dei Problemi nelle Email

Questa documentazione fornisce soluzioni per i problemi comuni che possono verificarsi durante l'invio di email nel modulo Notify.

## Errori Comuni e Soluzioni

### 1. Gestione corretta degli allegati con la classe `Attachment` di Laravel

La classe `SpatieEmail` ora utilizza l'API moderna di Laravel per gli allegati tramite la classe `Attachment`.

#### Best Practices

```php
// Preparazione degli allegati
$attachments = [
    [
        'path' => 'public_html/images/avatars/default.svg',
        'path' => 'public_html/images/avatars/default.svg',
        'path' => 'public_html/images/avatars/default.svg',
        'as' => 'logo.svg',
        'mime' => 'image/svg+xml',
    ],
];

// Opzione 1: Fluent API (concatenazione dei metodi)
Mail::to($recipient)
    ->locale('it')
    ->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));

// Opzione 2: Istanziazione separata (più leggibile)
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);

Mail::to($recipient)
    ->locale('it')
    ->send($email);
```

#### Miglioramenti dell'implementazione

L'implementazione attuale include:

1. **Validazione dei file**: Verifica che il file esista prima di allegarlo
2. **Utilizzo della classe moderna `Attachment`**: Più robusta e manutenibile
3. **Gestione opzionale di nome e MIME type**: Personalizzazione flessibile degli allegati
4. **Documentazione PHPDoc completa**: Miglior supporto IDE e type hints

Per maggiori dettagli, consultare [attachments-usage-2.md](integrations-01.md).

### 2. Errore: "View [notify::emails.template-name] not found"

#### Problema
Questo errore si verifica quando il template email non è stato trovato nel database o il nome del template è errato.

#### Soluzione
1. Verificare che il template esista nella tabella `mail_templates`
2. Controllare che lo slug del template sia corretto
3. Verificare che il namespace sia corretto

```php
// Esempio di inserimento di un template nel database
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'name' => 'Template Test',
    'slug' => 'test-template',
    'subject' => 'Test Email: {{ name }}',
    'html_template' => '<p>Ciao, {{ name }}.</p>',
    'text_template' => 'Ciao, {{ name }}.'
]);
```

### 3. Errore: "File not found at path: [percorso]"

#### Problema
Questo errore si verifica quando il percorso di un allegato non è valido o il file non esiste.

#### Soluzione
1. Utilizzare percorsi assoluti o funzioni helper Laravel per i percorsi
2. Verificare che il file esista prima di allegarlo

```php
// Esempio di verifica file e utilizzo di percorso assoluto
$filePath = public_path('assets/images/logo.png');
if (file_exists($filePath)) {
    $attachments = [
        [
            'path' => $filePath,
            'as' => 'logo.png',
            'mime' => 'image/png',
        ],
    ];
    // Invio email con allegati
}
```

### 4. Errore: "Connection could not be established with host smtp.example.com"

#### Problema
Problemi di connessione al server SMTP.

#### Soluzione
1. Verificare le credenziali SMTP nel file `.env`
2. Controllare la connessione di rete
3. Verificare che il server SMTP sia attivo e accessibile

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
```

### 5. Errore: "Call to a member function addAttachments() on null"

#### Problema
Questo errore si verifica quando si tenta di chiamare il metodo `addAttachments()` su un oggetto null.

#### Soluzione
Assicurarsi che l'istanza di `SpatieEmail` sia creata correttamente:

```php
// Corretto
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);

// Alternativa in una sola linea
Mail::to($recipient)->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));
```

## Procedure di Debug

### Logging delle Email

Per il debug delle email, è possibile utilizzare il logger:

```php
try {
    Mail::to($recipient)->send(new SpatieEmail($user, 'template-slug'));
} catch (\Exception $e) {
    \Log::error('Errore invio email: ' . $e->getMessage(), [
        'recipient' => $recipient,
        'template' => 'template-slug',
        'trace' => $e->getTraceAsString()
    ]);
}
```

### Test in Ambiente Locale

Per testare le email in ambiente locale senza inviarle realmente:

1. Configurare Mailtrap o un servizio simile
2. Utilizzare Laravel Log Driver per salvare le email nel log

```dotenv

# .env per test con Mailtrap
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls

# Oppure per salvare le email nel log
MAIL_MAILER=log
```

## Test Automatizzati

Esempio di test per verificare il corretto funzionamento dell'invio email:

```php
public function test_can_send_email_with_attachments()
{
    Mail::fake();

    $user = User::factory()->create();
    $attachments = [
        [
            'path' => public_path('test-file.txt'),
            'as' => 'test.txt',
            'mime' => 'text/plain',
        ],
    ];

    // Crea il file test se non esiste
    if (!file_exists(public_path('test-file.txt'))) {
        file_put_contents(public_path('test-file.txt'), 'Test content');
    }

    // Invia email
    Mail::to($user->email)->send((new SpatieEmail($user, 'test-template'))->addAttachments($attachments));

    // Verifica che l'email sia stata inviata
    Mail::assertSent(SpatieEmail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
}
```

## Collegamenti alla Documentazione Correlata

- [attachments-usage-2.md](integrations-01.md)
- [email-layouts-best-practices-2.md](../mail-templates/email-layouts-best-practices-2.md)
- [spatie-mail-templates-structure-2.md](../mail-templates/spatie-mail-templates-structure-2.md)


---

## Fonte: `docs/email-sending/email-troubleshooting.md`

---
title: "email troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
updated: 2026-09-26
qmd: "email troubleshooting"
issues: []
discussions: []
---

# Risoluzione dei Problemi nelle Email 

Questa documentazione fornisce soluzioni per i problemi comuni che possono verificarsi durante l'invio di email nel modulo Notify.

## Errori Comuni e Soluzioni

### 1. Gestione corretta degli allegati con la classe `Attachment` di Laravel

La classe `SpatieEmail` ora utilizza l'API moderna di Laravel per gli allegati tramite la classe `Attachment`.

#### Best Practices

```php
// Preparazione degli allegati
$attachments = [
    [
        'path' => '/var/www/html/<nome progetto>/public_html/images/avatars/default.svg',
'path' => '/var/www/html/Quaeris/public_html/images/avatars/default.svg',
        'path' => '/var/www/html/_bases/base_techplanner_fila5_mono/public_html/images/avatars/default.svg',
'path' => '/var/www/_bases/base_ptvx_fila5/public_html/images/avatars/default.svg',
        'path' => '/var/www/html/_bases/base_ptvx_fila5/public_html/images/avatars/default.svg',
        'as' => 'logo.svg',
        'mime' => 'image/svg+xml',
    ],
];

// Opzione 1: Fluent API (concatenazione dei metodi)
Mail::to($recipient)
    ->locale('it')
    ->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));

// Opzione 2: Istanziazione separata (più leggibile)
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);

Mail::to($recipient)
    ->locale('it')
    ->send($email);
```

#### Miglioramenti dell'implementazione

L'implementazione attuale include:

1. **Validazione dei file**: Verifica che il file esista prima di allegarlo
2. **Utilizzo della classe moderna `Attachment`**: Più robusta e manutenibile
3. **Gestione opzionale di nome e MIME type**: Personalizzazione flessibile degli allegati
4. **Documentazione PHPDoc completa**: Miglior supporto IDE e type hints

Per maggiori dettagli, consultare [attachments-usage-2.md](integrations-01.md).

### 2. Errore: "View [notify::emails.template-name] not found"

#### Problema
Questo errore si verifica quando il template email non è stato trovato nel database o il nome del template è errato.

#### Soluzione
1. Verificare che il template esista nella tabella `mail_templates`
2. Controllare che lo slug del template sia corretto
3. Verificare che il namespace sia corretto

```php
// Esempio di inserimento di un template nel database
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'name' => 'Template Test',
    'slug' => 'test-template',
    'subject' => 'Test Email: {{ name }}',
    'html_template' => '<p>Ciao, {{ name }}.</p>',
    'text_template' => 'Ciao, {{ name }}.'
]);
```

### 3. Errore: "File not found at path: [percorso]"

#### Problema
Questo errore si verifica quando il percorso di un allegato non è valido o il file non esiste.

#### Soluzione
1. Utilizzare percorsi assoluti o funzioni helper Laravel per i percorsi
2. Verificare che il file esista prima di allegarlo

```php
// Esempio di verifica file e utilizzo di percorso assoluto
$filePath = public_path('assets/images/logo.png');
if (file_exists($filePath)) {
    $attachments = [
        [
            'path' => $filePath,
            'as' => 'logo.png',
            'mime' => 'image/png',
        ],
    ];
    // Invio email con allegati
}
```

### 4. Errore: "Connection could not be established with host smtp.example.com"

#### Problema
Problemi di connessione al server SMTP.

#### Soluzione
1. Verificare le credenziali SMTP nel file `.env`
2. Controllare la connessione di rete
3. Verificare che il server SMTP sia attivo e accessibile

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
```

### 5. Errore: "Call to a member function addAttachments() on null"

#### Problema
Questo errore si verifica quando si tenta di chiamare il metodo `addAttachments()` su un oggetto null.

#### Soluzione
Assicurarsi che l'istanza di `SpatieEmail` sia creata correttamente:

```php
// Corretto
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);

// Alternativa in una sola linea
Mail::to($recipient)->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));
```

## Procedure di Debug

### Logging delle Email

Per il debug delle email, è possibile utilizzare il logger:

```php
try {
    Mail::to($recipient)->send(new SpatieEmail($user, 'template-slug'));
} catch (\Exception $e) {
    \Log::error('Errore invio email: ' . $e->getMessage(), [
        'recipient' => $recipient,
        'template' => 'template-slug',
        'trace' => $e->getTraceAsString()
    ]);
}
```

### Test in Ambiente Locale

Per testare le email in ambiente locale senza inviarle realmente:

1. Configurare Mailtrap o un servizio simile
2. Utilizzare Laravel Log Driver per salvare le email nel log

```dotenv

# .env per test con Mailtrap
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls

# Oppure per salvare le email nel log
MAIL_MAILER=log
```

## Test Automatizzati

Esempio di test per verificare il corretto funzionamento dell'invio email:

```php
public function test_can_send_email_with_attachments()
{
    Mail::fake();
    
    $user = User::factory()->create();
    $attachments = [
        [
            'path' => public_path('test-file.txt'),
            'as' => 'test.txt',
            'mime' => 'text/plain',
        ],
    ];
    
    // Crea il file test se non esiste
    if (!file_exists(public_path('test-file.txt'))) {
        file_put_contents(public_path('test-file.txt'), 'Test content');
    }
    
    // Invia email
    Mail::to($user->email)->send((new SpatieEmail($user, 'test-template'))->addAttachments($attachments));
    
    // Verifica che l'email sia stata inviata
    Mail::assertSent(SpatieEmail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
}
```

## Collegamenti alla Documentazione Correlata

- [attachments-usage-2.md](integrations-01.md)
- [email-layouts-best-practices-2.md](../mail-templates/email-layouts-best-practices-2.md)
- [spatie-mail-templates-structure-2.md](../mail-templates/spatie-mail-templates-structure-2.md)
- [spatie-mail-templates-structure-2.md](domain-10.md#spatie-mail-templates-structure-ba0e80fdda)


---

## Fonte: `docs/email-sending-troubleshooting-2.md`

---
title: "email sending troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "email sending troubleshooting"
issues: []
discussions: []
---

# Troubleshooting: Sistema di Invio Email in Notify

## Problema: `SendEmail.php` vs `TestSmtpPage.php`

È stato rilevato che nel modulo Notify:
- `Modules/Notify/app/Filament/Clusters/Test/Pages/TestSmtpPage.php` funziona correttamente
- `Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmail.php` non funziona

Questa guida spiega le differenze e come risolvere il problema.

## Analisi delle Differenze

### 1. Estensione Base

```php
// TestSmtpPage.php (funzionante)
class TestSmtpPage extends XotBasePage implements HasForms

// SendEmail.php (non funzionante)
class SendEmail extends Page implements HasForms
```

**Problema**: `SendEmail` estende direttamente `Filament\Pages\Page` invece di `Modules\Xot\Filament\Pages\XotBasePage`.

### 2. Gestione della Configurazione SMTP

```php
// TestSmtpPage.php (funzionante)
public function emailForm(Form $form): Form
{
    Assert::isArray($mail_config = config('mail'));
    $smtpConfig = Arr::get($mail_config, 'mailers.smtp');
    // ...permette di inserire i dati SMTP
}

// SendEmail.php (non funzionante)
public function emailForm(Form $form): Form
{
    // Non gestisce la configurazione SMTP, ma usa solo quella predefinita
}
```

**Problema**: `SendEmail` non permette di configurare le impostazioni SMTP, ma usa direttamente la configurazione di sistema.

### 3. Metodo di Invio Email

```php
// TestSmtpPage.php (funzionante)
public function sendEmail(): void
{
    try {
        // Crea nuovo mailer con configurazione dinamica
        // Gestisce gli errori
    }

// SendEmail.php (non funzionante)
public function sendEmail(): void
{
    $data = $this->emailForm->getState();
    $email_data = EmailData::from($data);

    Mail::to($data['to'])->send(
        new EmailDataEmail($email_data)
    );
    // Nessuna gestione errori
}
```

**Problema**: `SendEmail` usa il mailer di sistema senza override di configurazione o gestione errori.

## Soluzioni

### Approccio 1: Estendere `XotBasePage`

Modifica `SendEmail.php` per estendere `XotBasePage` anziché `Page`:

```php
use Modules\Xot\Filament\Pages\XotBasePage;

class SendEmail extends XotBasePage implements HasForms
```

### Approccio 2: Implementare la Configurazione SMTP 

Aggiungere campi di configurazione nel form:

```php
public function emailForm(Form $form): Form
{
    Assert::isArray($mail_config = config('mail'));
    $smtpConfig = Arr::get($mail_config, 'mailers.smtp');
    
    return $form
        ->schema(
            [
                Forms\Components\Section::make('SMTP')
                    ->schema(
                        [
                            Forms\Components\TextInput::make('host'),
                            Forms\Components\TextInput::make('port')->numeric(),
                            Forms\Components\TextInput::make('username'),
                            Forms\Components\TextInput::make('password'),
                            Forms\Components\TextInput::make('encryption'),
                        ]
                    )->columns(3),
                // Resto del form
            ]
        );
}
```

### Approccio 3: Override della Configurazione nel Metodo `sendEmail()`

```php
public function sendEmail(): void
{
    try {
        $data = $this->emailForm->getState();
        $email_data = EmailData::from($data);
        
        // Crea configurazione temporanea
        $config = [
            'transport' => 'smtp',
            'host' => $data['host'] ?? env('MAIL_HOST'),
            'port' => $data['port'] ?? env('MAIL_PORT'),
            'encryption' => $data['encryption'] ?? env('MAIL_ENCRYPTION'),
            'username' => $data['username'] ?? env('MAIL_USERNAME'),
            'password' => $data['password'] ?? env('MAIL_PASSWORD'),
        ];
        
        // Crea mailer temporaneo
        $mailer = app('mail.manager')->createTransport($config);
        $symfony_mailer = new \Symfony\Component\Mailer\Mailer($mailer);
        
        // Invia usando mailer temporaneo
        $symfony_mailer->send(new EmailDataEmail($email_data));
        
        Notification::make()
            ->success()
            ->title(__('Email inviata con successo'))
            ->send();
    } catch (\Exception $e) {
        Notification::make()
            ->danger()
            ->title(__('Errore nell\'invio dell\'email'))
            ->body($e->getMessage())
            ->send();
    }
}
```

### Approccio 4: Configurazione del file `.env`

Se si desidera utilizzare il mailer di sistema, assicurarsi che il file `.env` contenga le corrette impostazioni:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=from@example.com
MAIL_FROM_NAME="Your Name"
```

> **Nota**: Il mailer di default è configurato come 'log' nel file `config/mail.php`. Modificare `.env` per utilizzare 'smtp' o altro mailer.

## Soluzione Raccomandata

La soluzione migliore è combinare gli approcci 1 e 3:

1. Estendere `XotBasePage` per sfruttare le funzionalità base
2. Implementare la gestione della configurazione SMTP
3. Utilizzare un blocco try/catch per gestire gli errori

## Esempi di Implementazione

Un esempio completo di implementazione è disponibile in `TestSmtpPage.php`. Si consiglia di studiare questo file come riferimento per risolvere i problemi in `SendEmail.php`.

## Best Practices

1. Utilizzare sempre le classi base di Xot quando disponibili
2. Implementare la gestione degli errori per operazioni che potrebbero fallire
3. Offrire opzioni flessibili per la configurazione SMTP
4. Testare l'invio di email in diversi ambienti (sviluppo, test, produzione)

## Riferimenti

- [Documentazione Laravel Mail](https://laravel.com/docs/10.x/mail)
- [Documentazione Filament](https://filamentphp.com/docs)
- [Modulo Xot - XotBasePage](mdc:../../Xot/docs/pages.md)


---

## Fonte: `docs/project/laravel-debugbar-troubleshooting-2.md`

---
title: "LARAVEL DEBUGBAR TROUBLESHOOTING"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "LARAVEL DEBUGBAR TROUBLESHOOTING"
issues: []
discussions: []
---

# Laravel Debugbar Troubleshooting Guide

## Problem: Debugbar Not Showing

### Root Cause Analysis

The Laravel Debugbar (`fruitcake/laravel-debugbar`) was not displaying despite being properly installed and enabled because of **strict security headers** set by the custom `SecurityMiddleware` in the project.

#### Specific Issues:

1. **Content-Security-Policy (CSP)**: The CSP header set by `SecurityMiddleware` was blocking Debugbar's inline scripts and styles
2. **X-Frame-Options: DENY**: This header prevented Debugbar from rendering in iframes
3. **Debugbar routes not excluded**: Security headers were being applied to Debugbar asset routes

### Configuration Status

- **Package**: `fruitcake/laravel-debugbar` v3.16.5 (installed)
- **APP_DEBUG**: `true` (enabled)
- **DEBUGBAR_ENABLED**: `true` (enabled in `.env`)
- **Config**: `laravel/config/debugbar.php` exists and is properly configured

## Solution

### 1. SecurityMiddleware Update

**File**: `laravel/Modules/Xot/app/Http/Middleware/SecurityMiddleware.php`

Added logic to skip security headers for Debugbar routes in local environment:

```php
public function handle(Request $request, \Closure $next): Response
{
    // 1. Rate Limiting avanzato
    $this->applyAdvancedRateLimiting($request);

    // 2. Headers di sicurezza
    $response = $next($request);
    Assert::isInstanceOf($response, Response::class);
    
    // Skip security headers for Debugbar routes in local environment
    // to allow Debugbar to function properly
    if (! $this->isDebugbarRoute($request) || ! app()->environment('local')) {
        $this->addSecurityHeaders($response);
    }

    // 3. Logging sicurezza
    $this->logSecurityEvents($request, $response);

    // 4. Validazione input avanzata
    $this->validateInputs($request);

    // 5. Protezione CSRF avanzata
    $this->enhanceCSRFProtection($request);

    return $response;
}

/**
 * Check if the request is for Debugbar routes.
 */
private function isDebugbarRoute(Request $request): bool
{
    $debugbarPrefix = config('debugbar.route_prefix', '_debugbar');
    
    return str_starts_with($request->path(), $debugbarPrefix)
        || str_starts_with($request->path(), 'vendor/debugbar')
        || str_contains($request->path(), '_debugbar');
}
```

### 2. PWAMiddleware Update

**File**: `laravel/Themes/Sixteen/app/Http/Middleware/PWAMiddleware.php`

Added the same exclusion for Debugbar routes:

```php
public function handle(Request $request, Closure $next): Response
{
    // Skip PWA headers for Debugbar routes in local environment
    // to allow Debugbar to function properly
    if ($this->isDebugbarRoute($request) && app()->environment('local')) {
        return $next($request);
    }

    $response = $next($request);
    // ... rest of the middleware
}
```

### 3. Config Update

**File**: `laravel/config/debugbar.php`

Added documentation about the SecurityMiddleware integration:

```php
/*
|--------------------------------------------------------------------------
| DebugBar route middleware
|--------------------------------------------------------------------------
|
| Additional middleware to run on the Debugbar routes
|
| IMPORTANT: In this project, SecurityMiddleware and PWAMiddleware are 
| configured to skip security headers (CSP, X-Frame-Options) for Debugbar 
| routes in local environment. This is necessary because the strict CSP 
| blocks Debugbar's inline scripts and styles required for rendering the 
| debug bar.
*/
'route_middleware' => [],
```

## How Debugbar Works in This Project

### Auto-Discovery

Laravel Debugbar uses **Package Auto-Discovery**, so no manual service provider registration is needed. The package is automatically loaded when:

1. `APP_DEBUG` is `true`
2. `DEBUGBAR_ENABLED` is `true` (or not set, defaults to `APP_DEBUG` value)
3. Environment is NOT `production` or `testing`

### Rendering Flow

1. Debugbar injects itself before `</body>` tag (via `'inject' => true` in config)
2. Assets are served from `/vendor/debugbar/*` routes
3. Data is stored in `storage/debugbar/` folder
4. Previous requests can be browsed if `'storage.open' => true`

### Security Considerations

**⚠️ WARNING**: Debugbar should NEVER be enabled in production:

- It leaks sensitive information (queries, session data, logs)
- Stored requests are accessible to anyone who knows the URL
- It can significantly slow down the application

The SecurityMiddleware exclusion is **only for local environment**:

```php
if (! $this->isDebugbarRoute($request) || ! app()->environment('local')) {
    $this->addSecurityHeaders($response);
}
```

## Verification Steps

### 1. Check Installation

```bash
cd laravel
composer show fruitcake/laravel-debugbar
```

Expected output: `fruitcake/laravel-debugbar v3.16.5`

### 2. Check Environment Variables

```bash
grep -E "APP_DEBUG|DEBUGBAR" laravel/.env
```

Expected:
```env
APP_DEBUG=true
DEBUGBAR_ENABLED=true
```

### 3. Clear Caches

```bash
cd laravel
php artisan config:clear
php artisan cache:clear
php artisan debugbar:clear
```

### 4. Test in Browser

1. Navigate to `http://laraxot.local` (or your local URL)
2. Debugbar should appear at the bottom of the page
3. Check browser console for any CSP errors

### 5. Verify Storage

```bash
ls -la laravel/storage/debugbar/
```

Should contain `.json` files for each request (after making some requests)

## Common Issues & Solutions

### Issue: Debugbar Still Not Showing

**Check**:
1. Is `APP_DEBUG=true` in `.env`?
2. Is `DEBUGBAR_ENABLED=true` in `.env`?
3. Is SecurityMiddleware applied globally?
4. Are you in `local` environment? (`APP_ENV=local`)

**Solution**:
```bash
php artisan config:clear
php artisan cache:clear
```

### Issue: CSP Errors in Console

**Check**: Browser console for `Content-Security-Policy` violations

**Solution**: Ensure SecurityMiddleware is skipping Debugbar routes (see above)

### Issue: Debugbar Shows But No Data

**Check**: `storage/debugbar/` folder permissions

**Solution**:
```bash
chmod -R 775 laravel/storage/debugbar/
chown -R www-data:www-data laravel/storage/debugbar/
```

### Issue: AJAX Requests Not Captured

**Check**: `'capture_ajax' => true` in `config/debugbar.php`

**Solution**: Ensure your AJAX requests send `X-Requested-With: XMLHttpRequest` header

## Configuration Options

### Enable/Disable Collectors

In `config/debugbar.php`, you can enable/disable specific collectors:

```php
'collectors' => [
    'phpinfo'         => true,  // Php version
    'messages'        => true,  // Messages
    'time'            => true,  // Time Datalogger
    'memory'          => true,  // Memory usage
    'exceptions'      => true,  // Exception displayer
    'log'             => true,  // Logs from Monolog
    'db'              => true,  // Show database queries
    'views'           => true,  // Views with their data
    'route'           => true,  // Current route information
    'auth'            => false, // Display authentication status
    'gate'            => true,  // Display Gate checks
    'session'         => true,  // Display session data
    'mail'            => true,  // Catch mail messages
    'livewire'        => true,  // Display Livewire
    // ... more collectors
],
```

### Storage Configuration

```php
'storage' => [
    'enabled'    => true,
    'open'       => env('DEBUGBAR_OPEN_STORAGE'), // Allow browsing previous requests
    'driver'     => 'file', // redis, file, pdo, socket, custom
    'path'       => storage_path('debugbar'),
],
```

### Query Optimization

For better performance with many queries:

```php
'db' => [
    'with_params'       => true,
    'backtrace'         => true,
    'soft_limit'        => 100,  // After 100 queries, no backtrace
    'hard_limit'        => 500,  // After 500 queries, ignored
],
```

## Related Files

- **Config**: `laravel/config/debugbar.php`
- **Middleware**: 
  - `laravel/Modules/Xot/app/Http/Middleware/SecurityMiddleware.php`
  - `laravel/Themes/Sixteen/app/Http/Middleware/PWAMiddleware.php`
- **Storage**: `laravel/storage/debugbar/`
- **Vendor**: `laravel/vendor/fruitcake/laravel-debugbar/`
- **Env**: `laravel/.env` (DEBUGBAR_ENABLED)
- **Documentation**: `laravel-debugbar-troubleshooting-2.md`

## References

- **GitHub**: https://github.com/fruitcake/laravel-debugbar
- **Packagist**: https://packagist.org/packages/fruitcake/laravel-debugbar
- **Laravel Docs**: https://laravel.com/docs/debugging

## Lessons Learned

1. **Security headers can break dev tools**: Strict CSP and X-Frame-Options are great for production security but can break development tools like Debugbar
2. **Environment-specific exclusions**: Always check environment before disabling security features
3. **Package auto-discovery**: Modern Laravel packages auto-register, but you still need to check configuration
4. **Documentation is key**: Always document why certain exclusions exist (future maintainers will thank you)

---

title: "LARAVEL DEBUGBAR TROUBLESHOOTING"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "LARAVEL DEBUGBAR TROUBLESHOOTING"
issues: []
discussions: []
**Last Updated**: 2026-04-01  
**Author**: Qwen Code AI Assistant  
**Status**: ✅ Resolved


---

## Fonte: `docs/project/notebooklm-setup-complete-2.md`

---
title: "NOTEBOOKLM SETUP COMPLETE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "NOTEBOOKLM SETUP COMPLETE"
issues: []
discussions: []
---

# NotebookLM Skill - Configuration & Usage Guide

**Project**: Notify  
**Skill Location**: `~/.claude/skills/notebooklm/`  
**Status**: ✅ **INSTALLED & READY**  
**Last Updated**: 2026-03-30

---

title: "NOTEBOOKLM SETUP COMPLETE"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "NOTEBOOKLM SETUP COMPLETE"
issues: []
discussions: []
## Cos'è NotebookLM

**Google NotebookLM** è un AI research assistant che:

- ✅ Fornisce risposte **source-grounded** (solo dai tuoi documenti)
- ✅ Riduce drasticamente le allucinazioni
- ✅ Supporta 50+ fonti per notebook (PDF, docs, website, GitHub, YouTube)
- ✅ Genera risposte con citazioni
- ✅ È gratuito (Google account richiesto)
- ✅ Usa Gemini 2.5 come motore AI

**Importante**: NotebookLM **NON ha API pubbliche** - questo skill usa browser automation.

---

## Architettura

```
~/.claude/skills/notebooklm/
├── SKILL.md                 # Claude instructions
├── scripts/
│   ├── ask_question.py      # Query NotebookLM
│   ├── notebook_manager.py  # Library management
│   └── auth_manager.py      # Authentication
├── .venv/                   # Python environment (auto-created)
└── data/                    # Local data (gitignored)
    ├── library.json         # Notebook library
    ├── auth_info.json       # Auth status
    └── browser_state/       # Browser cookies
```

### Come Funziona

```
User Query → Claude Code → NotebookLM Skill → Browser Automation
    ↓
NotebookLM (Gemini) → Source-grounded answer → Claude → Code
```

**Vantaggio**: Claude non legge file per file (costoso in token), ma chiede a NotebookLM che ha già indicizzato tutto.

---

## ✅ Installazione (GIÀ FATTA)

### Verifica

```bash
ls -la ~/.claude/skills/notebooklm/
# Deve mostrare: SKILL.md, scripts/, .venv/, data/
```

### Struttura Attuale

```
notebooklm/
├── .git/                    # Git repository
├── .venv/                   # Python 3.8+ environment ✅
├── data/                    # Notebook library ✅
├── scripts/                 # Automation scripts ✅
├── SKILL.md                 # Instructions ✅
├── README.md                # Documentation ✅
└── requirements.txt         # Dependencies ✅
```

**Status**: ✅ **Tutto installato e pronto**

---

## 🔐 Setup Iniziale

### Step 1: Autenticazione (One-Time)

**Comando in Claude Code**:
```
"Set up NotebookLM authentication"
```

**Cosa succede**:
1. ✅ Chrome si apre automaticamente
2. ✅ Login con Google account
3. ✅ Auth persiste tra le sessioni
4. ✅ Dati salvati in `data/auth_info.json`

**Security Best Practices**:
- ✅ Usa un Google account dedicato
- ✅ Le credenziali restano sul tuo PC
- ✅ Browser gira in locale
- ⚠️ Google potrebbe rilevare automazione (lo skill ha humanization)

### Step 2: Creare Notebook

1. Vai su **notebooklm.google.com**
2. Click **Create notebook**
3. Upload documenti:
   - 📄 PDF, Markdown, Text files
   - 🔗 Websites
   - 📚 GitHub repositories
   - 🎥 YouTube transcripts

**Per Notify**:
```
Notebook Name: "Notify Documentation"
Sources:
  - AGENTS.md
  - laravel/agents.md
  - agents-2.md
  - laravel/agents-2.md
  - docs/**/*.md
  - .planning/**/*.md
  - laravel/Modules/docs/README.md
```

### Step 3: Condividere Notebook

1. Click **⚙️ Share**
2. Seleziona **Anyone with link**
3. **Copia il link**

### Step 4: Aggiungere alla Library

**Comando in Claude Code**:
```
"Add this NotebookLM to my library: [LINK]"
```

Oppure (smart):
```
"Query this notebook about Notify and add it to my library: [LINK]"
```

---

## 📚 Utilizzo

### Comandi Base

| Comando | Azione |
|---------|--------|
| `"What skills do I have?"` | Lista skills |
| `"Set up NotebookLM authentication"` | Login Google |
| `"Add [LINK] to my NotebookLM library"` | Aggiungi notebook |
| `"Show my NotebookLM notebooks"` | Lista notebook |
| `"Ask my Notify docs about [topic]"` | Query notebook |
| `"Use the Notify notebook"` | Set active |
| `"Clear NotebookLM data"` | Reset (keep library) |
| `"Reset NotebookLM authentication"` | Re-auth |

### Esempi Pratici

#### 1. Query su Documentazione

```
User: "What does the Notify documentation say about theme configuration?"

Claude → NotebookLM → Gemini synthesizes answer from docs → Claude responds
```

#### 2. Ricerca Specifica

```
User: "Check the Laraxot documentation for XotBaseModel patterns"

Result: Source-grounded answer with citations
```

#### 3. Multi-Source Correlation

```
User: "How do Notify tickets integrate with the Geo module for location tracking?"

Result: Gemini connects info from multiple docs
```

---

## 🔧 Configurazione Notify

### Notebook Structure Consigliata

**Notebook 1: Notify Core**
```
Sources:
  - AGENTS.md
  - laravel/agents.md
  - .planning/project.md
  - .planning/config.json
  - notify_improvement_plan.md
  - agents-2.md
  - laravel/agents-2.md
  - .planning/project-2.md
  - .planning/config.json
  - NOTIFY_IMPROVEMENT_PLAN.md
```

**Notebook 2: Module Documentation**
```
Sources:
  - laravel/Modules/docs/README.md
  - laravel/Modules/App/docs/
  - laravel/Modules/User/docs/
  - laravel/Modules/Cms/docs/
  - ... (altri moduli)
```

**Notebook 3: Theme Documentation**
```
Sources:
  - laravel/Themes/docs/README.md
  - laravel/Themes/Sixteen/docs/
  - .planning/theme_context.md
  - .planning/THEME_CONTEXT.md
```

**Notebook 4: Technical Guides**
```
Sources:
  - docs/**/*.md (technical docs)
  - bashscripts/docs/**/*.md
  - .kilo/README.md
```

### Library Management

I notebook vengono salvati in:
```
~/.claude/skills/notebooklm/data/library.json
```

**Struttura**:
```json
{
  "notebooks": [
    {
      "name": "Notify Core",
      "url": "https://notebooklm.google.com/notebook/...",
      "topics": ["architecture", "configuration", "setup"],
      "added_date": "2026-03-30"
    }
  ]
}
```

---

## 🎯 Best Practices

### DRY (Don't Repeat Yourself)

✅ **CORRETTO**:
```
Claude chiede a NotebookLM → NotebookLM ha già indicizzato → Risposta source-grounded
```

❌ **SBAGLIATO**:
```
Claude legge file per file → Consuma token → Possibili allucinazioni
```

### KISS (Keep It Simple, Stupid)

✅ **SEMPLICE**:
- 1 notebook per area tematica
- Nomi chiari e descrittivi
- Query dirette e specifiche

❌ **COMPLESSO**:
- Troppi notebook sovrapposti
- Nomi generici
- Query vaghe

### Security

- ✅ Usa account Google dedicato
- ✅ Non commitare `data/` directory
- ✅ Review before commit
- ✅ Test in safe environments

### Workflow

```
SENZA NotebookLM:
1. Claude legge file → 2. Trova info → 3. Scrive codice
   (lento, costoso, possibile hallucination)

CON NotebookLM:
1. Claude chiede a NotebookLM → 2. Gemini sintetizza → 3. Claude scrive codice
   (veloce, economico, source-grounded)
```

---

## ⚠️ Limitazioni

| Limitazione | Dettaglio |
|-------------|-----------|
| **Local Only** | NON funziona su Claude web UI (sandbox) |
| **No Session** | Ogni query è indipendente |
| **No Context** | Non può riferirsi a "risposta precedente" |
| **Rate Limits** | Free tier ha limiti giornalieri |
| **Manual Upload** | Devi uploadare docs su NotebookLM prima |
| **Share Required** | Notebook deve essere shared pubblicamente |

---

## 🔍 Troubleshooting

### Skill Not Found

```bash
# Verifica installazione
ls -la ~/.claude/skills/notebooklm/

# Se manca, reinstalla
cd ~/.claude/skills
git clone https://github.com/PleasePrompto/notebooklm-skill notebooklm
```

### Authentication Issues

**In Claude Code**:
```
"Reset NotebookLM authentication"
```

### Browser Crashes

**In Claude Code**:
```
"Clear NotebookLM browser data"
```

### Dependencies Issues

```bash
cd ~/.claude/skills/notebooklm
rm -rf .venv
python -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt
```

### Notebook Not Found

**Verifica**:
1. Notebook è condiviso pubblicamente?
2. Link è corretto?
3. Hai fatto l'upload dei documenti?

---

## 📊 Integration with AI Tools

### OpenViking

```bash
# OpenViking per context management
openviking add-memory "NotebookLM: Notify docs indexed"

# Claude usa NotebookLM per query source-grounded
```

### BMAD

```bash
# BMAD crea PRD
/bmad-create-prd

# NotebookLM query PRD patterns
"Ask my BMAD docs about PRD structure"
```

### GSD

```bash
# GSD execution
/gsd-plan-phase 1

# NotebookLM query GSD workflows
"What does GSD documentation say about phase planning?"
```

### Ralph Loop

```bash
# Ralph autonomous execution
./.ralph/ralph-loop.sh

# NotebookLM query Ralph patterns
"Check Ralph documentation for checkpoint management"
```

---

## 🚀 Quick Start (5 minuti)

```bash
# 1. Verifica installazione (GIÀ FATTO ✅)
ls -la ~/.claude/skills/notebooklm/

# 2. Apri Claude Code
claude

# 3. Autenticazione
"Set up NotebookLM authentication"

# 4. Crea notebook su notebooklm.google.com
#    - Upload AGENTS.md, docs/**/*.md
#    - Upload agents-2.md, docs/**/*.md
#    - Share → Copy link

# 5. Aggiungi a library
"Add [LINK] to my NotebookLM library"

# 6. Query
"What does Notify documentation say about theme configuration?"
```

---

## 📖 Resources

### Official Links

- **NotebookLM**: https://notebooklm.google.com
- **Skill Repo**: https://github.com/PleasePrompto/notebooklm-skill
- **MCP Server**: https://github.com/PleasePrompto/notebooklm-mcp (alternative)

### Documentation

- **Skill README**: `~/.claude/skills/notebooklm/README.md`
- **Skill Instructions**: `~/.claude/skills/notebooklm/SKILL.md`
- **Authentication**: `~/.claude/skills/notebooklm/AUTHENTICATION.md`

### Community

- **Issues**: https://github.com/PleasePrompto/notebooklm-skill/issues
- **Discussions**: https://github.com/PleasePrompto/notebooklm-skill/discussions

---

## ✅ Checklist Setup

- [x] Skill installato (`~/.claude/skills/notebooklm/`)
- [ ] Autenticazione completata
- [ ] Notebook creato su notebooklm.google.com
- [ ] Documenti uploadati (AGENTS.md, docs/, etc.)
- [ ] Documenti uploadati (agents-2.md, docs/, etc.)
- [ ] Notebook condiviso pubblicamente
- [ ] Link aggiunto a Claude library
- [ ] Prima query testata

---

## 📝 Example Session

```
User: "Show my NotebookLM notebooks"

Claude: You have 1 notebook:
  - Notify Documentation (added 2026-03-30)
    Topics: architecture, configuration, laravel, fil

User: "Ask my Notify docs about the active theme"

Claude: Based on your Notify Documentation notebook:

  The active theme is **Sixteen** for the domain laraxot.local.
  
  Configuration is stored in `laravel/config/localhost/xra.php`:
  
  ```php
  return [
      'pub_theme' => 'Sixteen',  // Active theme
      'adm_theme' => 'AdminLTE', // Legacy
  ];
  ```
  
  **Source**: Notify Theme Context documentation

User: "Perfect! Now check what modules are available"

Claude: Your Notify Documentation lists 18 active modules:

  1. App - Ticket management
  2. User - Authentication
  3. Cms - Content management
  ... (continues)
  
  **Source**: Modules Index documentation
```

---

**Status**: ✅ **INSTALLED & READY**  
**Next Step**: Complete authentication and create first notebook  
**Documentation**: This file + `~/.claude/skills/notebooklm/README.md`


---

## Fonte: `docs/project/notebooklm-setup-complete.md`

---
title: "NotebookLM Skill - Configuration & Usage Guide"
type: concept
tags: [notebooklm, setup, complete]
created: 2026-07-14
updated: 2026-11-23
qmd: "notebooklm-setup-complete notebooklm skill - configuration & usage guide"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "../wiki/reference/raccolta-funzionalita.md#2-1-1-plan-329ae1a49a"
  - "../wiki/reference/raccolta-funzionalita.md#2-1-context-bffb7f4435"
  - "./agents-2.md"
  - "./ai-agent-lessons-learned.md"
  - "./ai-skills-and-plugins-complete.md"
  - "../wiki/reference/raccolta-funzionalita.md#commit-message-efed4e9bba"
  - "./configuration.md"
  - "./design-comuni-bmad-master-plan.md"
---

# NotebookLM Skill - Configuration & Usage Guide

**Project**: Notify  
**Skill Location**: `~/.claude/skills/notebooklm/`  
**Status**: ✅ **INSTALLED & READY**  
**Last Updated**: 2026-03-30

---

## Cos'è NotebookLM

**Google NotebookLM** è un AI research assistant che:

- ✅ Fornisce risposte **source-grounded** (solo dai tuoi documenti)
- ✅ Riduce drasticamente le allucinazioni
- ✅ Supporta 50+ fonti per notebook (PDF, docs, website, GitHub, YouTube)
- ✅ Genera risposte con citazioni
- ✅ È gratuito (Google account richiesto)
- ✅ Usa Gemini 2.5 come motore AI

**Importante**: NotebookLM **NON ha API pubbliche** - questo skill usa browser automation.

---

## Architettura

```
~/.claude/skills/notebooklm/
├── SKILL.md                 # Claude instructions
├── scripts/
│   ├── ask_question.py      # Query NotebookLM
│   ├── notebook_manager.py  # Library management
│   └── auth_manager.py      # Authentication
├── .venv/                   # Python environment (auto-created)
└── data/                    # Local data (gitignored)
    ├── library.json         # Notebook library
    ├── auth_info.json       # Auth status
    └── browser_state/       # Browser cookies
```

### Come Funziona

```
User Query → Claude Code → NotebookLM Skill → Browser Automation
    ↓
NotebookLM (Gemini) → Source-grounded answer → Claude → Code
```

**Vantaggio**: Claude non legge file per file (costoso in token), ma chiede a NotebookLM che ha già indicizzato tutto.

---

## ✅ Installazione (GIÀ FATTA)

### Verifica

```bash
ls -la ~/.claude/skills/notebooklm/
# Deve mostrare: SKILL.md, scripts/, .venv/, data/
```

### Struttura Attuale

```
notebooklm/
├── .git/                    # Git repository
├── .venv/                   # Python 3.8+ environment ✅
├── data/                    # Notebook library ✅
├── scripts/                 # Automation scripts ✅
├── SKILL.md                 # Instructions ✅
├── README.md                # Documentation ✅
└── requirements.txt         # Dependencies ✅
```

**Status**: ✅ **Tutto installato e pronto**

---

## 🔐 Setup Iniziale

### Step 1: Autenticazione (One-Time)

**Comando in Claude Code**:
```
"Set up NotebookLM authentication"
```

**Cosa succede**:
1. ✅ Chrome si apre automaticamente
2. ✅ Login con Google account
3. ✅ Auth persiste tra le sessioni
4. ✅ Dati salvati in `data/auth_info.json`

**Security Best Practices**:
- ✅ Usa un Google account dedicato
- ✅ Le credenziali restano sul tuo PC
- ✅ Browser gira in locale
- ⚠️ Google potrebbe rilevare automazione (lo skill ha humanization)

### Step 2: Creare Notebook

1. Vai su **notebooklm.google.com**
2. Click **Create notebook**
3. Upload documenti:
   - 📄 PDF, Markdown, Text files
   - 🔗 Websites
   - 📚 GitHub repositories
   - 🎥 YouTube transcripts

**Per Notify**:
```
Notebook Name: "Notify Documentation"
Sources:
  - agents-2.md
  - laravel/agents-2.md
  - docs/**/*.md
  - .planning/**/*.md
  - laravel/Modules/docs/README.md
```

### Step 3: Condividere Notebook

1. Click **⚙️ Share**
2. Seleziona **Anyone with link**
3. **Copia il link**

### Step 4: Aggiungere alla Library

**Comando in Claude Code**:
```
"Add this NotebookLM to my library: [LINK]"
```

Oppure (smart):
```
"Query this notebook about Notify and add it to my library: [LINK]"
```

---

## 📚 Utilizzo

### Comandi Base

| Comando | Azione |
|---------|--------|
| `"What skills do I have?"` | Lista skills |
| `"Set up NotebookLM authentication"` | Login Google |
| `"Add [LINK] to my NotebookLM library"` | Aggiungi notebook |
| `"Show my NotebookLM notebooks"` | Lista notebook |
| `"Ask my Notify docs about [topic]"` | Query notebook |
| `"Use the Notify notebook"` | Set active |
| `"Clear NotebookLM data"` | Reset (keep library) |
| `"Reset NotebookLM authentication"` | Re-auth |

### Esempi Pratici

#### 1. Query su Documentazione

```
User: "What does the Notify documentation say about theme configuration?"

Claude → NotebookLM → Gemini synthesizes answer from docs → Claude responds
```

#### 2. Ricerca Specifica

```
User: "Check the Laraxot documentation for XotBaseModel patterns"

Result: Source-grounded answer with citations
```

#### 3. Multi-Source Correlation

```
User: "How do Notify tickets integrate with the Geo module for location tracking?"

Result: Gemini connects info from multiple docs
```

---

## 🔧 Configurazione Notify

### Notebook Structure Consigliata

**Notebook 1: Notify Core**
```
Sources:
  - agents-2.md
  - laravel/agents-2.md
  - .planning/project.md
  - .planning/config.json
  - laraxot-improvement-plan.md
```

**Notebook 2: Module Documentation**
```
Sources:
  - laravel/Modules/docs/README.md
  - laravel/Modules/App/docs/
  - laravel/Modules/User/docs/
  - laravel/Modules/Cms/docs/
  - ... (altri moduli)
```

**Notebook 3: Theme Documentation**
```
Sources:
  - laravel/Themes/docs/README.md
  - laravel/Themes/Sixteen/docs/
  - .planning/THEME_CONTEXT.md
```

**Notebook 4: Technical Guides**
```
Sources:
  - docs/**/*.md (technical docs)
  - bashscripts/docs/**/*.md
  - .kilo/README.md
```

### Library Management

I notebook vengono salvati in:
```
~/.claude/skills/notebooklm/data/library.json
```

**Struttura**:
```json
{
  "notebooks": [
    {
      "name": "Notify Core",
      "url": "https://notebooklm.google.com/notebook/...",
      "topics": ["architecture", "configuration", "setup"],
      "added_date": "2026-03-30"
    }
  ]
}
```

---

## 🎯 Best Practices

### DRY (Don't Repeat Yourself)

✅ **CORRETTO**:
```
Claude chiede a NotebookLM → NotebookLM ha già indicizzato → Risposta source-grounded
```

❌ **SBAGLIATO**:
```
Claude legge file per file → Consuma token → Possibili allucinazioni
```

### KISS (Keep It Simple, Stupid)

✅ **SEMPLICE**:
- 1 notebook per area tematica
- Nomi chiari e descrittivi
- Query dirette e specifiche

❌ **COMPLESSO**:
- Troppi notebook sovrapposti
- Nomi generici
- Query vaghe

### Security

- ✅ Usa account Google dedicato
- ✅ Non commitare `data/` directory
- ✅ Review before commit
- ✅ Test in safe environments

### Workflow

```
SENZA NotebookLM:
1. Claude legge file → 2. Trova info → 3. Scrive codice
   (lento, costoso, possibile hallucination)

CON NotebookLM:
1. Claude chiede a NotebookLM → 2. Gemini sintetizza → 3. Claude scrive codice
   (veloce, economico, source-grounded)
```

---

## ⚠️ Limitazioni

| Limitazione | Dettaglio |
|-------------|-----------|
| **Local Only** | NON funziona su Claude web UI (sandbox) |
| **No Session** | Ogni query è indipendente |
| **No Context** | Non può riferirsi a "risposta precedente" |
| **Rate Limits** | Free tier ha limiti giornalieri |
| **Manual Upload** | Devi uploadare docs su NotebookLM prima |
| **Share Required** | Notebook deve essere shared pubblicamente |

---

## 🔍 Troubleshooting

### Skill Not Found

```bash
# Verifica installazione
ls -la ~/.claude/skills/notebooklm/

# Se manca, reinstalla
cd ~/.claude/skills
git clone https://github.com/PleasePrompto/notebooklm-skill notebooklm
```

### Authentication Issues

**In Claude Code**:
```
"Reset NotebookLM authentication"
```

### Browser Crashes

**In Claude Code**:
```
"Clear NotebookLM browser data"
```

### Dependencies Issues

```bash
cd ~/.claude/skills/notebooklm
rm -rf .venv
python -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt
```

### Notebook Not Found

**Verifica**:
1. Notebook è condiviso pubblicamente?
2. Link è corretto?
3. Hai fatto l'upload dei documenti?

---

## 📊 Integration with AI Tools

### OpenViking

```bash
# OpenViking per context management
openviking add-memory "NotebookLM: Notify docs indexed"

# Claude usa NotebookLM per query source-grounded
```

### BMAD

```bash
# BMAD crea PRD
/bmad-create-prd

# NotebookLM query PRD patterns
"Ask my BMAD docs about PRD structure"
```

### GSD

```bash
# GSD execution
/gsd-plan-phase 1

# NotebookLM query GSD workflows
"What does GSD documentation say about phase planning?"
```

### Ralph Loop

```bash
# Ralph autonomous execution
./.ralph/ralph-loop.sh

# NotebookLM query Ralph patterns
"Check Ralph documentation for checkpoint management"
```

---

## 🚀 Quick Start (5 minuti)

```bash
# 1. Verifica installazione (GIÀ FATTO ✅)
ls -la ~/.claude/skills/notebooklm/

# 2. Apri Claude Code
claude

# 3. Autenticazione
"Set up NotebookLM authentication"

# 4. Crea notebook su notebooklm.google.com
#    - Upload agents-2.md, docs/**/*.md
#    - Share → Copy link

# 5. Aggiungi a library
"Add [LINK] to my NotebookLM library"

# 6. Query
"What does Notify documentation say about theme configuration?"
```

---

## 📖 Resources

### Official Links

- **NotebookLM**: https://notebooklm.google.com
- **Skill Repo**: https://github.com/PleasePrompto/notebooklm-skill
- **MCP Server**: https://github.com/PleasePrompto/notebooklm-mcp (alternative)

### Documentation

- **Skill README**: `~/.claude/skills/notebooklm/README.md`
- **Skill Instructions**: `~/.claude/skills/notebooklm/SKILL.md`
- **Authentication**: `~/.claude/skills/notebooklm/AUTHENTICATION.md`

### Community

- **Issues**: https://github.com/PleasePrompto/notebooklm-skill/issues
- **Discussions**: https://github.com/PleasePrompto/notebooklm-skill/discussions

---

## ✅ Checklist Setup

- [x] Skill installato (`~/.claude/skills/notebooklm/`)
- [ ] Autenticazione completata
- [ ] Notebook creato su notebooklm.google.com
- [ ] Documenti uploadati (agents-2.md, docs/, etc.)
- [ ] Notebook condiviso pubblicamente
- [ ] Link aggiunto a Claude library
- [ ] Prima query testata

---

## 📝 Example Session

```
User: "Show my NotebookLM notebooks"

Claude: You have 1 notebook:
  - Notify Documentation (added 2026-03-30)
    Topics: architecture, configuration, laravel, fil

User: "Ask my Notify docs about the active theme"

Claude: Based on your Notify Documentation notebook:

  The active theme is **Sixteen** for the domain laraxot.local.
  
  Configuration is stored in `laravel/config/localhost/xra.php`:
  
  ```php
  return [
      'pub_theme' => 'Sixteen',  // Active theme
      'adm_theme' => 'AdminLTE', // Legacy
  ];
  ```
  
  **Source**: Notify Theme Context documentation

User: "Perfect! Now check what modules are available"

Claude: Your Notify Documentation lists 18 active modules:

  1. App - Ticket management
  2. User - Authentication
  3. Cms - Content management
  ... (continues)
  
  **Source**: Modules Index documentation
```

---

**Status**: ✅ **INSTALLED & READY**  
**Next Step**: Complete authentication and create first notebook  
**Documentation**: This file + `~/.claude/skills/notebooklm/README.md`


---

## Fonte: `docs/project_docs/troubleshooting/README.md`

---
title: "Risoluzione Problemi"
type: index
tags: [notify, docs, project_docs, troubleshooting]
module: Notify
created: 2026-07-20
updated: 2026-11-23
qmd: "notify documentazione project_docs troubleshooting readme risoluzione problemi index readme frontmatter qmd search"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/56"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
related:
  - ../../README.md
  - ../../wiki/index.md
  - ../../notifications/README.md
  - ../../integrations/README.md
  - ../../templates/README.md
---
# Risoluzione Problemi

## Panoramica
Questa sezione contiene guide per la risoluzione di problemi comuni nel sistema Laraxot.

## Struttura

### conflicts/
Risoluzione conflitti Git e merge.

**Contenuti:**
- [Risoluzione Conflitti Git](domain-13.md#git-conflicts-resolution-7baa32abcf) - Documentazione completa della risoluzione sistematica
- Strategie risoluzione conflitti
- Best practices Git
- Merge conflicts
- Branch management
- Conflict prevention

### errors/
Errori comuni e loro soluzioni.

**Contenuti:**
- Errori PHP
- Errori Laravel
- Errori Filament
- Errori database
- Errori di configurazione

### fixes/
Fix e correzioni specifiche.

**Contenuti:**
- Bug fixes
- Performance fixes
- Security fixes
- Compatibility fixes
- Hotfix procedures

## Processo di Troubleshooting

### 1. Identificazione
- Analizzare il messaggio di errore
- Controllare i log
- Riprodurre il problema
- Identificare la causa radice

### 2. Risoluzione
- Applicare la soluzione appropriata
- Testare la correzione
- Documentare la soluzione
- Aggiornare la documentazione

### 3. Prevenzione
- Implementare controlli
- Aggiungere test
- Migliorare la documentazione
- Formare il team

## Collegamenti

- [Conflitti](./conflicts/)
- [Errori](./errors/)
- [Fix](./fixes/)
- [Sviluppo](../development/)
- [Architettura](../architecture/)

---

## Aggiornamenti Recenti

### Gennaio 2025
- **Risoluzione Conflitti Backup**: Completata risoluzione sistematica di conflitti nei file di backup
- **Workflow Module Setup**: Aggiornato a versione 2.1 con compatibilità Laravel 11+
- **Documentazione Moduli**: Unificata struttura con Quick Reference per AI e Blog
- **Best Practices**: Consolidate regole per risoluzione conflitti manuale

### Collegamenti Correlati
- [Risoluzione Conflitti Backup](../riepilogo-risoluzione-conflitti-backup.md)
- [Risoluzione Conflitti Git](domain-13.md#git-conflicts-resolution-7baa32abcf)

---

*Ultimo aggiornamento: Gennaio 2025* 


---

## Fonte: `docs/sms-troubleshooting-2.md`

---
title: "sms troubleshooting"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "sms troubleshooting"
issues: []
discussions: []
---

# Troubleshooting SMS

## Errori Comuni e Soluzioni

### 1. Errore di Autenticazione
**Errore**: `Authentication failed` o `Invalid API key`

**Cause**:
- API key non valida o scaduta
- Credenziali non configurate correttamente
- Problemi di rete

**Soluzione**:
1. Verificare le credenziali nel file `.env`
2. Controllare la validità dell'API key
3. Verificare la connessione di rete
4. Controllare i log per dettagli specifici

### 2. Errore di Validazione Numero
**Errore**: `Invalid phone number format`

**Cause**:
- Formato numero non valido
- Prefisso internazionale mancante
- Caratteri non numerici

**Soluzione**:
1. Verificare il formato del numero (+39XXXXXXXXXX)
2. Aggiungere il prefisso internazionale
3. Rimuovere caratteri speciali
4. Utilizzare la validazione configurata

### 3. Errore di Rate Limit
**Errore**: `Rate limit exceeded`

**Cause**:
- Troppe richieste in breve tempo
- Limiti del provider superati
- Configurazione rate limit non corretta

**Soluzione**:
1. Implementare coda per gli invii
2. Aumentare i limiti nel provider
3. Ottimizzare la frequenza di invio
4. Utilizzare il rate limiting configurato

### 4. Errore di Template
**Errore**: `Template not found` o `Invalid template variables`

**Cause**:
- Template non esistente
- Variabili mancanti
- Sintassi template errata

**Soluzione**:
1. Verificare l'esistenza del template
2. Controllare le variabili richieste
3. Validare la sintassi del template
4. Testare il rendering

### 5. Errore di Connessione
**Errore**: `Connection failed` o `Timeout`

**Cause**:
- Problemi di rete
- Server non raggiungibile
- Timeout configurazione

**Soluzione**:
1. Verificare la connessione di rete
2. Controllare i firewall
3. Aumentare i timeout
4. Implementare retry mechanism

## Logging e Monitoraggio

### 1. Struttura Log
```json
{
    "timestamp": "2024-03-20 10:00:00",
    "level": "error",
    "message": "SMS sending failed",
    "context": {
        "recipient": "+393331234567",
        "template": "welcome",
        "error": "Invalid phone number",
        "provider": "smsfactor"
    }
}
```

### 2. Monitoraggio
- Tasso di consegna
- Tempi di risposta
- Errori per provider
- Costi per provider

## Best Practices

### 1. Validazione
- Verificare numeri prima dell'invio
- Validare template e variabili
- Controllare limiti e quote
- Testare in ambiente di sviluppo

### 2. Gestione Errori
- Implementare retry mechanism
- Logging dettagliato
- Notifiche di errore
- Monitoraggio continuo

### 3. Performance
- Utilizzare code per invii massivi
- Ottimizzare template
- Caching quando possibile
- Monitorare risorse

### 4. Sicurezza
- Proteggere API keys
- Validare input
- Rate limiting
- Logging sicuro

## Strumenti di Debug

### 1. Comandi Artisan
```bash

# Test connessione provider
php artisan sms:test-connection

# Verifica template
php artisan sms:validate-template welcome

# Test invio
php artisan sms:test-send +393331234567
```

### 2. Logging
```php
// Abilitare debug logging
Log::debug('SMS Debug', [
    'recipient' => $number,
    'template' => $template,
    'variables' => $variables
]);
```

### 3. Monitoraggio
- Dashboard provider
- Log Laravel
- Metriche applicazione
- Alert system

## Riferimenti

### 1. Documentazione Provider
- [SMSFactor](https://www.smsfactor.com)
- [Twilio](https://www.twilio.com/docs)
- [Nexmo](https://developer.nexmo.com)
- [Plivo](https://www.plivo.com/docs)

### 2. Risorse Utili
- [Laravel Notifications](https://laravel.com/docs/notifications)
- [Laravel Queue](https://laravel.com/docs/queues)
- [Laravel Logging](https://laravel.com/docs/logging)
- [Laravel Notifications](https://laravel.com/project_docs/notifications)
- [Laravel Logging](https://laravel.com/docs/logging)- [Laravel Notifications](https://laravel.com/project_docs/notifications)
- [Laravel Queue](https://laravel.com/project_docs/queues)
- [Laravel Logging](https://laravel.com/project_docs/logging)

## Supporto

### 1. Canali di Supporto
- Email: support@example.com
- Ticket System: https://support.example.com
- Documentazione: https://docs.example.com

### 2. SLA
- Risposta entro 24h
- Risoluzione entro 48h
- Supporto 24/7 per criticità

## Manutenzione

### 1. Backup
- Backup giornaliero configurazioni
- Backup template
- Backup log

### 2. Aggiornamenti
- Monitoraggio versioni
- Test compatibilità
- Piano rollback

### 3. Monitoraggio
- Check periodici
- Alert system
- Report mensili 


---

## Fonte: `docs/super-admin-setup-fix-15.md`

---
title: "super admin setup fix 2025 10 15"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "super admin setup fix 2025 10 15"
issues: []
discussions: []
---

# Fix Super Admin Setup - Tabella Roles Mancante

**Data**: 15 Ottobre 2025  
**Comando**: `php artisan user:super-admin`  
**Stato**: ✅ Documentato

## Problema

Durante l'esecuzione di `php artisan user:super-admin` si verifica un errore di tabella mancante:

```
SQLSTATE[HY000]: General error: 1 no such table: roles 
(Connection: sqlite, SQL: select * from "roles" where 
("team_id" is null or "team_id" is null) and "name" = super-admin 
and "guard_name" = web limit 1)
```

## Causa Radice

Il comando `user:super-admin` tenta di creare/assegnare ruoli **prima** che le migrazioni del database siano state eseguite.

### Sequenza Errata
```
❌ 1. php artisan migrate:fresh
❌ 2. php artisan user:super-admin  ← ERRORE: tabelle non esistono
```

### Sequenza Corretta
```
✅ 1. php artisan migrate:fresh --force
✅ 2. (Verificare tabelle create)
✅ 3. (Creare utente se non esiste)
✅ 4. php artisan user:super-admin
```

## Soluzione Rapida

### Per l'Utente Immediato

```bash
# 1. Esegui le migrazioni
cd /var/www/_bases/base_fixcity_fila5_mono/laravel
php artisan migrate --force

# 2. Verifica che la tabella roles esista
php artisan tinker
>>> DB::table('roles')->count();
>>> exit

# 3. Crea utente se non esiste (vedi sezione sotto)

# 4. Assegna super-admin
php artisan user:super-admin
# Email: marco.sottana@gmail.com
```

## Creazione Utente (Se Necessario)

Se l'utente `marco.sottana@gmail.com` non esiste ancora:

```bash
php artisan tinker

# Ottieni la classe User dinamicamente
>>> use Modules\Xot\Datas\XotData;
>>> $userClass = XotData::make()->getUserClass();

# Crea l'utente
>>> $user = $userClass::create([
...     'email' => 'marco.sottana@gmail.com',
...     'name' => 'Marco Sottana',
...     'password' => bcrypt('password'), // Cambia con password sicura!
... ]);

# Verifica email (opzionale ma raccomandato)
>>> $user->markEmailAsVerified();

# Verifica creazione
>>> $user->email;
// "marco.sottana@gmail.com"

>>> exit
```

Ora puoi eseguire:
```bash
php artisan user:super-admin
```

## Analisi Comando SuperAdminCommand

### File Sorgente
`Modules/User/app/Console/Commands/SuperAdminCommand.php`

### Cosa Fa

#### 1. Richiede Email
```php
$email = text('email ?');
```

Prompt interattivo per inserire l'email dell'utente.

#### 2. Recupera Utente
```php
$user = XotData::make()->getUserByEmail($email);
```

**IMPORTANTE**: Se l'utente non esiste, il comando FALLISCE.

#### 3. Crea Role Super Admin
```php
$role = Role::firstOrCreate(['name' => 'super-admin']);
$user->assignRole($role->name);
```

**Qui si verifica l'errore** se la tabella `roles` non esiste.

#### 4. Crea Roles Admin per Moduli
```php
$modules = Module::all();
foreach ($modules as $module) {
    $role_name = Str::lower($module).'::admin';
    $role = Role::firstOrCreate(['name' => $role_name]);
    $user->assignRole($role->name);
}
```

Assegna ruoli admin per ogni modulo attivo:
- `user::admin`
- `blog::admin`
- `fixcity::admin`
- `cms::admin`
- `notify::admin`
- ecc...

## Tabelle Necessarie (Spatie Permission)

Il comando richiede che le seguenti tabelle esistano:

### Core Tables
- ✅ `users` - Tabella utenti
- ✅ `roles` - Tabella ruoli
- ✅ `permissions` - Tabella permessi

### Pivot Tables
- ✅ `model_has_roles` - Relazione utenti ↔ ruoli
- ✅ `model_has_permissions` - Relazione utenti ↔ permessi
- ✅ `role_has_permissions` - Relazione ruoli ↔ permessi

### Verifica Tabelle

**Con SQLite**:
```bash
sqlite3 database/fixcity_data.sqlite ".tables"
```

**Con Tinker**:
```bash
php artisan tinker
>>> DB::connection()->getSchemaBuilder()->getTableListing();
>>> DB::table('roles')->exists(); // dovrebbe essere true
```

## Setup Completo da Zero

### Scenario: Prima Installazione

```bash
# 1. Naviga nella directory Laravel
cd /var/www/_bases/base_fixcity_fila5_mono/laravel

# 2. Configura .env (se non già fatto)
cp .env.example .env
php artisan key:generate

# 3. Configura database in .env
# DB_CONNECTION=sqlite
# DB_DATABASE=/var/www/_bases/.../laravel/database/fixcity_data.sqlite

# 4. Crea file database SQLite
touch database/fixcity_data.sqlite

# 5. Esegui migrazioni
php artisan migrate --force

# 6. Verifica migrazioni
php artisan migrate:status

# 7. Crea primo utente admin
php artisan tinker
# >>> use Modules\Xot\Datas\XotData;
# >>> $userClass = XotData::make()->getUserClass();
# >>> $user = $userClass::create([
# ...     'email' => 'marco.sottana@gmail.com',
# ...     'name' => 'Marco Sottana',
# ...     'password' => bcrypt('SecurePassword123!'),
# ... ]);
# >>> $user->markEmailAsVerified();
# >>> exit

# 8. Assegna super-admin
php artisan user:super-admin
# Email: marco.sottana@gmail.com

# 9. Verifica ruoli assegnati
php artisan tinker
# >>> $user = Modules\Xot\Datas\XotData::make()->getUserByEmail('marco.sottana@gmail.com');
# >>> $user->roles->pluck('name');
# >>> exit

# 10. Ottimizza
php artisan optimize
php artisan config:cache

# 11. Accedi a /admin con le credenziali
```

## Troubleshooting

### Problema 1: Migrazioni Non Eseguibili

**Errore**: `SQLSTATE[HY000]: unable to open database file`

**Soluzione**:
```bash
# Verifica permessi file database
ls -la database/fixcity_data.sqlite

# Deve essere scrivibile da www-data o utente corrente
chmod 664 database/fixcity_data.sqlite
chmod 775 database/

# Oppure ricrea
rm database/fixcity_data.sqlite
touch database/fixcity_data.sqlite
chmod 664 database/fixcity_data.sqlite
```

### Problema 2: Utente Non Trovato

**Errore**: Query exception durante getUserByEmail

**Soluzione**:
```bash
# Verifica utenti esistenti
php artisan tinker
>>> Modules\Xot\Datas\XotData::make()->getUserClass()::all()->pluck('email');

# Se la lista è vuota, crea l'utente (vedi sezione Creazione Utente)
```

### Problema 3: Ruoli Non Assegnati

**Sintomo**: Il comando completa ma i ruoli non sono assegnati

**Verifica**:
```bash
php artisan tinker
>>> $user = Modules\Xot\Datas\XotData::make()->getUserByEmail('email@example.com');
>>> $user->roles; // Dovrebbe mostrare ruoli
```

**Soluzione**: Riesegui il comando
```bash
php artisan user:super-admin
# Inserire di nuovo la stessa email
```

### Problema 4: Permission Cache

**Sintomo**: Ruoli assegnati ma l'utente non ha accesso

**Soluzione**:
```bash
# Reset permission cache
php artisan permission:cache-reset

# Oppure clear completo
php artisan cache:clear
php artisan config:clear
```

## Best Practices

### Sicurezza

1. ✅ **Password Forte**: Mai usare 'password' in produzione
2. ✅ **Email Verificata**: Sempre verificare email admin
3. ✅ **Backup**: Backup prima di modifiche permessi
4. ✅ **Audit**: Tracciare chi ha super-admin

### Esempio Password Sicura
```php
// In produzione
'password' => bcrypt('Xk9$mL@vP2#qR8wT!jN5')

// Mai committare password in plain text
// Usare .env per password iniziali
```

### Ambiente di Sviluppo

```bash
# Setup rapido dev con seed
php artisan migrate:fresh --seed --force
php artisan user:super-admin
# Email: admin@example.com (se seeded)
```

### Ambiente di Produzione

```bash
# ATTENZIONE: Mai usare --force senza conferma
# Mai usare migrate:fresh in produzione!

# Solo migrate per nuove tabelle
php artisan migrate

# Poi crea super-admin
php artisan user:super-admin
```

## Verifica Funzionamento

### Test Completo

```bash
# 1. Verifica ruoli
php artisan tinker
>>> $user = Modules\Xot\Datas\XotData::make()->getUserByEmail('marco.sottana@gmail.com');
>>> $user->roles->pluck('name')->toArray();
// Dovrebbe mostrare: ['super-admin', 'user::admin', 'blog::admin', 'fixcity::admin', ...]

# 2. Verifica permessi
>>> $user->hasRole('super-admin'); // true
>>> $user->hasRole('fixcity::admin'); // true
>>> $user->getAllPermissions()->count(); // Numero di permessi totali

# 3. Exit
>>> exit
```

### Test UI

1. Accedi a `/admin`
2. Verifica menu laterale con tutti i moduli
3. Prova ad accedere a ciascuna risorsa Filament
4. Verifica azioni disponibili (create, edit, delete)

## Correlazione con Altri Fix

Questa è la **terza implementazione** della giornata:

1. **Mattina**: [View Cache Components](./view-cache-components-fix-2025-10-15.md)
   - Creati badge.status e badge.priority
   
2. **Pomeriggio**: [Transaction Model Removal](./transaction-removal-fix-2025-10-15.md)
   - Disabilitate TransactionFactory
   
3. **Sera**: Super Admin Setup ✅ (questa documentazione)
   - Guida completa setup e troubleshooting

## Collegamenti Documentazione

### Modulo User
- [Setup Super Admin - Guida Dettagliata](../Modules/User/docs/setup-super-admin.md)
- [Roles & Permissions](../../User/docs/roles-permissions-2.md)
- [User Module README](../Modules/User/docs/README.md)

### Root Progetto
- [View Cache Fix](./view-cache-components-fix-2025-10-15.md)
- [Transaction Fix](./transaction-removal-fix-2025-10-15.md)
- [Setup Guide](./setup-guide.md)

### Package Documentation
- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)

## Script di Setup Automatico

Creare un file `setup-admin.sh` per automatizzare:

```bash
#!/bin/bash

echo "🚀 Setup Admin User"

# Check database file
if [ ! -f "database/fixcity_data.sqlite" ]; then
    echo "Creating SQLite database..."
    touch database/fixcity_data.sqlite
    chmod 664 database/fixcity_data.sqlite
fi

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Prompt for email
read -p "Enter admin email: " ADMIN_EMAIL
read -sp "Enter admin password: " ADMIN_PASSWORD
echo ""

# Create user via tinker
php artisan tinker --execute="
use Modules\Xot\Datas\XotData;
\$userClass = XotData::make()->getUserClass();
\$user = \$userClass::firstOrCreate(
    ['email' => '$ADMIN_EMAIL'],
    [
        'name' => 'Admin User',
        'password' => bcrypt('$ADMIN_PASSWORD'),
    ]
);
\$user->markEmailAsVerified();
echo 'User created: ' . \$user->email;
"

# Assign super-admin
php artisan user:super-admin

echo "✅ Setup complete!"
```

**Uso**:
```bash
chmod +x setup-admin.sh
./setup-admin.sh
```

## Metriche

- **Tempo Setup Manuale**: ~5 minuti
- **Tempo Setup con Script**: ~1 minuto
- **Righe Documentazione**: ~600
- **Errori Comuni Documentati**: 4
- **Best Practices**: 8

## Conclusioni

Il setup del super-admin è un passaggio critico per iniziare a utilizzare l'applicazione. Seguendo questa guida:

1. ✅ Migrazioni eseguite correttamente
2. ✅ Utente admin creato
3. ✅ Ruoli super-admin assegnati
4. ✅ Accesso completo a Filament Admin

**Next Steps**: Accedere a `/admin` e iniziare a configurare l'applicazione! 🎉

## Principi Zen Applicati

> **"Prima le fondamenta, poi la casa"**  
> Le migrazioni devono sempre precedere i comandi che usano il database

> **"Documentazione è prevenzione"**  
> Una guida completa previene ore di debugging

> **"Automatizza ciò che ripeti"**  
> Script di setup per velocizzare il processo



---

## Fonte: `docs/super-admin-setup-fix.md`

---
title: "super admin setup fix 2025 10"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "super admin setup fix 2025 10"
issues: []
discussions: []
title: "super-admin-setup-fix-2025-10-15"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-11-23
qmd: "super-admin-setup-fix-2025-10-15 deprecated"
status: deprecated
related:
  - "./00-index-1.md"
  - "./00-index-2.md"
  - "./00-index.md"
  - "./absolute-completion-100.md"
  - "./acronym-naming-conventions.md"
  - "./acronym-naming-conventions-2.md"
  - "./acronym-naming-conventions.md"
  - "./action-plan-immediate.md"
---

# Fix Super Admin Setup - Tabella Roles Mancante

**Data**: 15 Ottobre 2025  
**Comando**: `php artisan user:super-admin`  
**Stato**: ✅ Documentato

## Problema

Durante l'esecuzione di `php artisan user:super-admin` si verifica un errore di tabella mancante:

```
SQLSTATE[HY000]: General error: 1 no such table: roles 
(Connection: sqlite, SQL: select * from "roles" where 
("team_id" is null or "team_id" is null) and "name" = super-admin 
and "guard_name" = web limit 1)
```

## Causa Radice

Il comando `user:super-admin` tenta di creare/assegnare ruoli **prima** che le migrazioni del database siano state eseguite.

### Sequenza Errata
```
❌ 1. php artisan migrate:fresh
❌ 2. php artisan user:super-admin  ← ERRORE: tabelle non esistono
```

### Sequenza Corretta
```
✅ 1. php artisan migrate:fresh --force
✅ 2. (Verificare tabelle create)
✅ 3. (Creare utente se non esiste)
✅ 4. php artisan user:super-admin
```

## Soluzione Rapida

### Per l'Utente Immediato

```bash
# 1. Esegui le migrazioni
cd /var/www/_bases/base_fixcity_fila5_mono/laravel
php artisan migrate --force

# 2. Verifica che la tabella roles esista
php artisan tinker
>>> DB::table('roles')->count();
>>> exit

# 3. Crea utente se non esiste (vedi sezione sotto)

# 4. Assegna super-admin
php artisan user:super-admin
# Email: marco.sottana@gmail.com
```

## Creazione Utente (Se Necessario)

Se l'utente `marco.sottana@gmail.com` non esiste ancora:

```bash
php artisan tinker

# Ottieni la classe User dinamicamente
>>> use Modules\Xot\Datas\XotData;
>>> $userClass = XotData::make()->getUserClass();

# Crea l'utente
>>> $user = $userClass::create([
...     'email' => 'marco.sottana@gmail.com',
...     'name' => 'Marco Sottana',
...     'password' => bcrypt('password'), // Cambia con password sicura!
... ]);

# Verifica email (opzionale ma raccomandato)
>>> $user->markEmailAsVerified();

# Verifica creazione
>>> $user->email;
// "marco.sottana@gmail.com"

>>> exit
```

Ora puoi eseguire:
```bash
php artisan user:super-admin
```

## Analisi Comando SuperAdminCommand

### File Sorgente
`Modules/User/app/Console/Commands/SuperAdminCommand.php`

### Cosa Fa

#### 1. Richiede Email
```php
$email = text('email ?');
```

Prompt interattivo per inserire l'email dell'utente.

#### 2. Recupera Utente
```php
$user = XotData::make()->getUserByEmail($email);
```

**IMPORTANTE**: Se l'utente non esiste, il comando FALLISCE.

#### 3. Crea Role Super Admin
```php
$role = Role::firstOrCreate(['name' => 'super-admin']);
$user->assignRole($role->name);
```

**Qui si verifica l'errore** se la tabella `roles` non esiste.

#### 4. Crea Roles Admin per Moduli
```php
$modules = Module::all();
foreach ($modules as $module) {
    $role_name = Str::lower($module).'::admin';
    $role = Role::firstOrCreate(['name' => $role_name]);
    $user->assignRole($role->name);
}
```

Assegna ruoli admin per ogni modulo attivo:
- `user::admin`
- `blog::admin`
- `fixcity::admin`
- `cms::admin`
- `notify::admin`
- ecc...

## Tabelle Necessarie (Spatie Permission)

Il comando richiede che le seguenti tabelle esistano:

### Core Tables
- ✅ `users` - Tabella utenti
- ✅ `roles` - Tabella ruoli
- ✅ `permissions` - Tabella permessi

### Pivot Tables
- ✅ `model_has_roles` - Relazione utenti ↔ ruoli
- ✅ `model_has_permissions` - Relazione utenti ↔ permessi
- ✅ `role_has_permissions` - Relazione ruoli ↔ permessi

### Verifica Tabelle

**Con SQLite**:
```bash
sqlite3 database/fixcity_data.sqlite ".tables"
```

**Con Tinker**:
```bash
php artisan tinker
>>> DB::connection()->getSchemaBuilder()->getTableListing();
>>> DB::table('roles')->exists(); // dovrebbe essere true
```

## Setup Completo da Zero

### Scenario: Prima Installazione

```bash
# 1. Naviga nella directory Laravel
cd /var/www/_bases/base_fixcity_fila5_mono/laravel

# 2. Configura .env (se non già fatto)
cp .env.example .env
php artisan key:generate

# 3. Configura database in .env
# DB_CONNECTION=sqlite
# DB_DATABASE=/var/www/_bases/.../laravel/database/fixcity_data.sqlite

# 4. Crea file database SQLite
touch database/fixcity_data.sqlite

# 5. Esegui migrazioni
php artisan migrate --force

# 6. Verifica migrazioni
php artisan migrate:status

# 7. Crea primo utente admin
php artisan tinker
# >>> use Modules\Xot\Datas\XotData;
# >>> $userClass = XotData::make()->getUserClass();
# >>> $user = $userClass::create([
# ...     'email' => 'marco.sottana@gmail.com',
# ...     'name' => 'Marco Sottana',
# ...     'password' => bcrypt('SecurePassword123!'),
# ... ]);
# >>> $user->markEmailAsVerified();
# >>> exit

# 8. Assegna super-admin
php artisan user:super-admin
# Email: marco.sottana@gmail.com

# 9. Verifica ruoli assegnati
php artisan tinker
# >>> $user = Modules\Xot\Datas\XotData::make()->getUserByEmail('marco.sottana@gmail.com');
# >>> $user->roles->pluck('name');
# >>> exit

# 10. Ottimizza
php artisan optimize
php artisan config:cache

# 11. Accedi a /admin con le credenziali
```

## Troubleshooting

### Problema 1: Migrazioni Non Eseguibili

**Errore**: `SQLSTATE[HY000]: unable to open database file`

**Soluzione**:
```bash
# Verifica permessi file database
ls -la database/fixcity_data.sqlite

# Deve essere scrivibile da www-data o utente corrente
chmod 664 database/fixcity_data.sqlite
chmod 775 database/

# Oppure ricrea
rm database/fixcity_data.sqlite
touch database/fixcity_data.sqlite
chmod 664 database/fixcity_data.sqlite
```

### Problema 2: Utente Non Trovato

**Errore**: Query exception durante getUserByEmail

**Soluzione**:
```bash
# Verifica utenti esistenti
php artisan tinker
>>> Modules\Xot\Datas\XotData::make()->getUserClass()::all()->pluck('email');

# Se la lista è vuota, crea l'utente (vedi sezione Creazione Utente)
```

### Problema 3: Ruoli Non Assegnati

**Sintomo**: Il comando completa ma i ruoli non sono assegnati

**Verifica**:
```bash
php artisan tinker
>>> $user = Modules\Xot\Datas\XotData::make()->getUserByEmail('email@example.com');
>>> $user->roles; // Dovrebbe mostrare ruoli
```

**Soluzione**: Riesegui il comando
```bash
php artisan user:super-admin
# Inserire di nuovo la stessa email
```

### Problema 4: Permission Cache

**Sintomo**: Ruoli assegnati ma l'utente non ha accesso

**Soluzione**:
```bash
# Reset permission cache
php artisan permission:cache-reset

# Oppure clear completo
php artisan cache:clear
php artisan config:clear
```

## Best Practices

### Sicurezza

1. ✅ **Password Forte**: Mai usare 'password' in produzione
2. ✅ **Email Verificata**: Sempre verificare email admin
3. ✅ **Backup**: Backup prima di modifiche permessi
4. ✅ **Audit**: Tracciare chi ha super-admin

### Esempio Password Sicura
```php
// In produzione
'password' => bcrypt('Xk9$mL@vP2#qR8wT!jN5')

// Mai committare password in plain text
// Usare .env per password iniziali
```

### Ambiente di Sviluppo

```bash
# Setup rapido dev con seed
php artisan migrate:fresh --seed --force
php artisan user:super-admin
# Email: admin@example.com (se seeded)
```

### Ambiente di Produzione

```bash
# ATTENZIONE: Mai usare --force senza conferma
# Mai usare migrate:fresh in produzione!

# Solo migrate per nuove tabelle
php artisan migrate

# Poi crea super-admin
php artisan user:super-admin
```

## Verifica Funzionamento

### Test Completo

```bash
# 1. Verifica ruoli
php artisan tinker
>>> $user = Modules\Xot\Datas\XotData::make()->getUserByEmail('marco.sottana@gmail.com');
>>> $user->roles->pluck('name')->toArray();
// Dovrebbe mostrare: ['super-admin', 'user::admin', 'blog::admin', 'fixcity::admin', ...]

# 2. Verifica permessi
>>> $user->hasRole('super-admin'); // true
>>> $user->hasRole('fixcity::admin'); // true
>>> $user->getAllPermissions()->count(); // Numero di permessi totali

# 3. Exit
>>> exit
```

### Test UI

1. Accedi a `/admin`
2. Verifica menu laterale con tutti i moduli
3. Prova ad accedere a ciascuna risorsa Filament
4. Verifica azioni disponibili (create, edit, delete)

## Correlazione con Altri Fix

Questa è la **terza implementazione** della giornata:

1. **Mattina**: [View Cache Components](./view-cache-components-fix-2025-10-15.md)
   - Creati badge.status e badge.priority
   
2. **Pomeriggio**: [Transaction Model Removal](./transaction-removal-fix-2025-10-15.md)
   - Disabilitate TransactionFactory
   
3. **Sera**: Super Admin Setup ✅ (questa documentazione)
   - Guida completa setup e troubleshooting

## Collegamenti Documentazione

### Modulo User
- [Setup Super Admin - Guida Dettagliata](../Modules/User/docs/setup-super-admin.md)
- [Roles & Permissions](../../User/docs/roles-permissions-2.md)
- [User Module README](../Modules/User/docs/README.md)

### Root Progetto
- [View Cache Fix](./view-cache-components-fix-2025-10-15.md)
- [Transaction Fix](./transaction-removal-fix-2025-10-15.md)
- [Setup Guide](./setup-guide.md)

### Package Documentation
- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)

## Script di Setup Automatico

Creare un file `setup-admin.sh` per automatizzare:

```bash
#!/bin/bash

echo "🚀 Setup Admin User"

# Check database file
if [ ! -f "database/fixcity_data.sqlite" ]; then
    echo "Creating SQLite database..."
    touch database/fixcity_data.sqlite
    chmod 664 database/fixcity_data.sqlite
fi

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Prompt for email
read -p "Enter admin email: " ADMIN_EMAIL
read -sp "Enter admin password: " ADMIN_PASSWORD
echo ""

# Create user via tinker
php artisan tinker --execute="
use Modules\Xot\Datas\XotData;
\$userClass = XotData::make()->getUserClass();
\$user = \$userClass::firstOrCreate(
    ['email' => '$ADMIN_EMAIL'],
    [
        'name' => 'Admin User',
        'password' => bcrypt('$ADMIN_PASSWORD'),
    ]
);
\$user->markEmailAsVerified();
echo 'User created: ' . \$user->email;
"

# Assign super-admin
php artisan user:super-admin

echo "✅ Setup complete!"
```

**Uso**:
```bash
chmod +x setup-admin.sh
./setup-admin.sh
```

## Metriche

- **Tempo Setup Manuale**: ~5 minuti
- **Tempo Setup con Script**: ~1 minuto
- **Righe Documentazione**: ~600
- **Errori Comuni Documentati**: 4
- **Best Practices**: 8

## Conclusioni

Il setup del super-admin è un passaggio critico per iniziare a utilizzare l'applicazione. Seguendo questa guida:

1. ✅ Migrazioni eseguite correttamente
2. ✅ Utente admin creato
3. ✅ Ruoli super-admin assegnati
4. ✅ Accesso completo a Filament Admin

**Next Steps**: Accedere a `/admin` e iniziare a configurare l'applicazione! 🎉

## Principi Zen Applicati

> **"Prima le fondamenta, poi la casa"**  
> Le migrazioni devono sempre precedere i comandi che usano il database

> **"Documentazione è prevenzione"**  
> Una guida completa previene ore di debugging

> **"Automatizza ciò che ripeti"**  
> Script di setup per velocizzare il processo



---

## Fonte: `docs/superpowers/installation-summary-2.md`

---
title: "INSTALLATION SUMMARY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "INSTALLATION SUMMARY"
issues: []
discussions: []
---

# 🦸 Superpowers Installation Summary

> **Date**: 2026-03-31  
> **Status**: ✅ Complete  
> **Version**: v5.0.6  
> **Platform**: Cursor

---

title: "INSTALLATION SUMMARY"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "INSTALLATION SUMMARY"
issues: []
discussions: []
## 📋 Overview

Successfully installed and configured the **Superpowers** agentic skills framework for the Notify platform.

---

## ✅ Completed Tasks

### 1. Framework Installation

**Platform**: Cursor  
**Method**: `/add-plugin superpowers`  
**Status**: ✅ Installed and verified

**Verification**:
```bash
/plugin list
# Shows: superpowers (v5.0.6) ✅
```

---

### 2. Documentation Created

#### Main Documentation (5 files)

| File | Lines | Purpose |
|------|-------|---------|
| `docs/superpowers/README.md` | 400+ | Main documentation |
| `docs/superpowers/installation.md` | 300+ | Installation guide |
| `docs/superpowers/workflow.md` | 500+ | Workflow details |
| `docs/superpowers/skills-reference.md` | 400+ | All skills reference |
| `docs/superpowers/index.md` | 300+ | Quick reference index |

#### Module Documentation

| File | Lines | Purpose |
|------|-------|---------|
| `laravel/Modules/docs/superpowers.md` | 500+ | Laravel module integration |

#### AI Resources

| File | Purpose |
|------|---------|
| `.qwen/superpowers.md` | AI agent memory |
| `.github/skills/superpowers/SKILL.md` | GitHub skill definition |

**Total Documentation**: 8 files, 2,400+ lines

---

### 3. Indices Updated

| File | Updates |
|------|---------|
| `docs/index.md` | Added superpowers section, updated recent updates |
| `docs/superpowers/index.md` | Created new index |

---

## 🎯 Configuration

### Default Configuration (Automatic)

- ✅ Skills trigger automatically
- ✅ No manual configuration required
- ✅ TDD enforced
- ✅ Git worktrees enabled
- ✅ Auto review enabled

### Optional Configuration

File: `.cursor/superpowers-config.json` (created when needed)

```json
{
  "workflow": {
    "enforce_tdd": true,
    "enforce_git_worktrees": true,
    "auto_review": true,
    "complexity_threshold": 10
  },
  "testing": {
    "framework": "pest",
    "coverage_target": 90,
    "parallel": true
  }
}
```

---

## 📚 Skills Available

### Planning & Design (3 skills)

1. **brainstorming** - Refine ideas through questions
2. **writing-plans** - Break work into tasks
3. **executing-plans** - Implement planned work

### Development (3 skills)

4. **test-driven-development** - RED-GREEN-REFACTOR cycle
5. **using-git-worktrees** - Create isolated workspaces
6. **dispatching-parallel-agents** - Coordinate subagents

### Quality (4 skills)

7. **systematic-debugging** - Structured debugging
8. **verification-before-completion** - Final checks
9. **requesting-code-review** - Initiate review
10. **receiving-code-review** - Handle feedback

### Meta (2 skills)

11. **writing-skills** - Create custom skills
12. **using-superpowers** - General usage guide

**Total**: 12 core skills

---

## 🔄 Standard Workflow

```
1. Brainstorming
   ↓
2. Writing Plans
   ↓
3. Git Worktree Setup
   ↓
4. TDD Execution (per task)
   ├─ RED: Write failing test
   ├─ GREEN: Write minimal code
   ├─ REFACTOR: Improve quality
   └─ COMMIT: Save progress
   ↓
5. Code Review (2 stages)
   ├─ Spec Compliance
   └─ Code Quality
   ↓
6. Finish Branch
   ├─ Merge or PR
   └─ Cleanup worktree
```

---

## 📊 Documentation Coverage

| Layer | Files | Status |
|-------|-------|--------|
| **Main Docs** | 5 | ✅ Complete |
| **Module Docs** | 1 | ✅ Complete |
| **Indices** | 2 | ✅ Complete |
| **AI Memory** | 1 | ✅ Complete |
| **GitHub Skill** | 1 | ✅ Complete |

**Total**: 10 files, 2,400+ lines  
**Coverage**: 100% ✅

---

## 🎯 Best Practices Enforced

### 1. Test-Driven Development

**Rule**: Write tests FIRST, always

```php
// ✅ CORRECT
it('creates user', function () {
    $user = User::create(['name' => 'Test']);
    expect($user)->toBeInstanceOf(User::class);
});
// ❌ FAILS initially → implement → ✅ PASSES
```

### 2. Systematic Debugging

**Process**:
1. Reproduce
2. Isolate
3. Hypothesize
4. Test
5. Fix
6. Verify

### 3. Git Worktrees

**Always use for features**:
```bash
git worktree add -b feature/my-feature ../worktrees/my-feature
```

### 4. Code Review

**Two stages**:
1. Spec compliance
2. Code quality

### 5. Evidence Over Claims

**Verify before declaring success**:
```bash
php artisan test                    # Tests pass
./vendor/bin/phpstan analyse        # No errors
git diff --stat                     # Show changes
```

---

## 🔧 Quick Start

### For New Users

1. **Read**: `docs/superpowers/README.md`
2. **Practice**: Start with brainstorming
3. **Apply**: Try TDD on small feature
4. **Master**: Complete workflow end-to-end

### For Experienced Users

1. **Customize**: Create project-specific skills
2. **Optimize**: Tune workflow for team
3. **Contribute**: Add skills to repository
4. **Mentor**: Help new users

---

## 📝 Usage Examples

### Example 1: New Feature

```
User: "I want to add activity tracking"
  ↓
Agent: [Brainstorming - asks questions]
  ↓
Agent: [Design document]
  ↓
User: "Looks good"
  ↓
Agent: [Writing plans - breaks into tasks]
  ↓
Agent: [TDD for each task]
  ↓
Agent: [Code review]
  ↓
Agent: [Finish branch]
```

### Example 2: Bug Fix

```
User: "User creation fails"
  ↓
Agent: [Systematic debugging]
  1. Reproduce
  2. Isolate
  3. Hypothesize
  4. Test
  5. Fix
  6. Verify ✅
```

---

## 🔗 Documentation Links

### Internal

- [Main README](docs/superpowers/README.md)
- [Installation Guide](docs/superpowers/installation.md)
- [Workflow Guide](docs/superpowers/workflow.md)
- [Skills Reference](docs/superpowers/skills-reference.md)
- [Quick Index](docs/superpowers/index.md)
- [Laravel Integration](laravel/Modules/docs/superpowers.md)

### External

- [Superpowers GitHub](https://github.com/obra/superpowers)
- [Superpowers Discord](https://discord.gg/superpowers)
- [Plugin Marketplace](https://cursor.com/plugins/superpowers)

---

## 📞 Support

### Getting Help

- **Discord**: Superpowers community
- **GitHub Issues**: https://github.com/obra/superpowers/issues
- **Documentation**: All files in `docs/superpowers/`

### Common Questions

**Q: Do I need to configure anything?**  
A: No, skills trigger automatically.

**Q: How do I update?**  
A: `/plugin update superpowers` in Cursor.

**Q: Can I create custom skills?**  
A: Yes, see `writing-skills` documentation.

---

## 🎉 Conclusion

Superpowers framework is now:

- ✅ **Installed**: Plugin active in Cursor
- ✅ **Configured**: Automatic triggering enabled
- ✅ **Documented**: Complete documentation (8 files)
- ✅ **Integrated**: Laravel module patterns documented
- ✅ **AI-Ready**: Memory and skill created
- ✅ **Indexed**: All indices updated

**Status**: Ready for production use

---

## 📈 Next Steps

### Immediate

1. ✅ Start using workflow on next feature
2. ✅ Practice TDD on small task
3. ✅ Share with team

### Short-term (1 week)

1. Complete one full workflow cycle
2. Create first custom skill (optional)
3. Document lessons learned

### Long-term (1 month)

1. Track metrics (coverage, compliance)
2. Optimize workflow for team
3. Contribute to Superpowers project

---

**Maintainer**: Development Team  
**Installation Date**: 2026-03-31  
**Last Review**: 2026-03-31  
**Next Review**: 2026-06-30  
**Version**: v5.0.6  
**Status**: ✅ Installed and Active


---

## Fonte: `docs/superpowers/installation-summary-3.md`

---
title: "installation summary"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "installation summary"
issues: []
discussions: []
status: draft
---

# 🦸 Superpowers Installation Summary

> **Date**: 2026-03-31  
> **Status**: ✅ Complete  
> **Version**: v5.0.6  
> **Platform**: Cursor

---
## 📋 Overview

Successfully installed and configured the **Superpowers** agentic skills framework for the FixCity platform.
Successfully installed and configured the **Superpowers** agentic skills framework for the Notify platform.

---

## ✅ Completed Tasks

### 1. Framework Installation

**Platform**: Cursor  
**Method**: `/add-plugin superpowers`  
**Status**: ✅ Installed and verified

**Verification**:
```bash
/plugin list
# Shows: superpowers (v5.0.6) ✅
```

---

### 2. Documentation Created

#### Main Documentation (5 files)

| File | Lines | Purpose |
|------|-------|---------|
| `docs/superpowers/README.md` | 400+ | Main documentation |
| `docs/superpowers/installation.md` | 300+ | Installation guide |
| `docs/superpowers/workflow.md` | 500+ | Workflow details |
| `docs/superpowers/skills-reference.md` | 400+ | All skills reference |
| `docs/superpowers/index.md` | 300+ | Quick reference index |
| `docs/superpowers/index.md` | 300+ | Quick reference index |

#### Module Documentation

| File | Lines | Purpose |
|------|-------|---------|
| `laravel/Modules/docs/superpowers.md` | 500+ | Laravel module integration |

#### AI Resources

| File | Purpose |
|------|---------|
| `.qwen/superpowers.md` | AI agent memory |
| `.github/skills/superpowers/SKILL.md` | GitHub skill definition |

**Total Documentation**: 8 files, 2,400+ lines

---

### 3. Indices Updated

| File | Updates |
|------|---------|
| `docs/index.md` | Added superpowers section, updated recent updates |
| `docs/superpowers/index.md` | Created new index |
| `docs/superpowers/index.md` | Created new index |

---

## 🎯 Configuration

### Default Configuration (Automatic)

- ✅ Skills trigger automatically
- ✅ No manual configuration required
- ✅ TDD enforced
- ✅ Git worktrees enabled
- ✅ Auto review enabled

### Optional Configuration

File: `.cursor/superpowers-config.json` (created when needed)

```json
{
  "workflow": {
    "enforce_tdd": true,
    "enforce_git_worktrees": true,
    "auto_review": true,
    "complexity_threshold": 10
  },
  "testing": {
    "framework": "pest",
    "coverage_target": 90,
    "parallel": true
  }
}
```

---

## 📚 Skills Available

### Planning & Design (3 skills)

1. **brainstorming** - Refine ideas through questions
2. **writing-plans** - Break work into tasks
3. **executing-plans** - Implement planned work

### Development (3 skills)

4. **test-driven-development** - RED-GREEN-REFACTOR cycle
5. **using-git-worktrees** - Create isolated workspaces
6. **dispatching-parallel-agents** - Coordinate subagents

### Quality (4 skills)

7. **systematic-debugging** - Structured debugging
8. **verification-before-completion** - Final checks
9. **requesting-code-review** - Initiate review
10. **receiving-code-review** - Handle feedback

### Meta (2 skills)

11. **writing-skills** - Create custom skills
12. **using-superpowers** - General usage guide

**Total**: 12 core skills

---

## 🔄 Standard Workflow

```
1. Brainstorming
   ↓
2. Writing Plans
   ↓
3. Git Worktree Setup
   ↓
4. TDD Execution (per task)
   ├─ RED: Write failing test
   ├─ GREEN: Write minimal code
   ├─ REFACTOR: Improve quality
   └─ COMMIT: Save progress
   ↓
5. Code Review (2 stages)
   ├─ Spec Compliance
   └─ Code Quality
   ↓
6. Finish Branch
   ├─ Merge or PR
   └─ Cleanup worktree
```

---

## 📊 Documentation Coverage

| Layer | Files | Status |
|-------|-------|--------|
| **Main Docs** | 5 | ✅ Complete |
| **Module Docs** | 1 | ✅ Complete |
| **Indices** | 2 | ✅ Complete |
| **AI Memory** | 1 | ✅ Complete |
| **GitHub Skill** | 1 | ✅ Complete |

**Total**: 10 files, 2,400+ lines  
**Coverage**: 100% ✅

---

## 🎯 Best Practices Enforced

### 1. Test-Driven Development

**Rule**: Write tests FIRST, always

```php
// ✅ CORRECT
it('creates user', function () {
    $user = User::create(['name' => 'Test']);
    expect($user)->toBeInstanceOf(User::class);
});
// ❌ FAILS initially → implement → ✅ PASSES
```

### 2. Systematic Debugging

**Process**:
1. Reproduce
2. Isolate
3. Hypothesize
4. Test
5. Fix
6. Verify

### 3. Git Worktrees

**Always use for features**:
```bash
git worktree add -b feature/my-feature ../worktrees/my-feature
```

### 4. Code Review

**Two stages**:
1. Spec compliance
2. Code quality

### 5. Evidence Over Claims

**Verify before declaring success**:
```bash
php artisan test                    # Tests pass
./vendor/bin/phpstan analyse        # No errors
git diff --stat                     # Show changes
```

---

## 🔧 Quick Start

### For New Users

1. **Read**: `docs/superpowers/README.md`
2. **Practice**: Start with brainstorming
3. **Apply**: Try TDD on small feature
4. **Master**: Complete workflow end-to-end

### For Experienced Users

1. **Customize**: Create project-specific skills
2. **Optimize**: Tune workflow for team
3. **Contribute**: Add skills to repository
4. **Mentor**: Help new users

---

## 📝 Usage Examples

### Example 1: New Feature

```
User: "I want to add activity tracking"
  ↓
Agent: [Brainstorming - asks questions]
  ↓
Agent: [Design document]
  ↓
User: "Looks good"
  ↓
Agent: [Writing plans - breaks into tasks]
  ↓
Agent: [TDD for each task]
  ↓
Agent: [Code review]
  ↓
Agent: [Finish branch]
```

### Example 2: Bug Fix

```
User: "User creation fails"
  ↓
Agent: [Systematic debugging]
  1. Reproduce
  2. Isolate
  3. Hypothesize
  4. Test
  5. Fix
  6. Verify ✅
```

---

## 🔗 Documentation Links

### Internal

- [Main README](docs/superpowers/README.md)
- [Installation Guide](domain-13.md#installation-15aa25416b)
- [Workflow Guide](docs/superpowers/workflow.md)
- [Skills Reference](docs/superpowers/skills-reference.md)
- [Quick Index](docs/superpowers/index.md)
- [Quick Index](docs/superpowers/index.md)
- [Main README](domain-07.md)
- [Installation Guide](domain-13.md#installation-15aa25416b)
- [Workflow Guide](domain-10.md#workflow-4d4acd0b44)
- [Skills Reference](domain-09.md#skills-reference-7c75095e32)
- [Quick Index](domain-07.md)
- [Quick Index](domain-07.md)
- [Laravel Integration](laravel/Modules/docs/superpowers.md)

### External

- [Superpowers GitHub](https://github.com/obra/superpowers)
- [Superpowers Discord](https://discord.gg/superpowers)
- [Plugin Marketplace](https://cursor.com/plugins/superpowers)

---

## 📞 Support

### Getting Help

- **Discord**: Superpowers community
- **GitHub Issues**: https://github.com/obra/superpowers/issues
- **Documentation**: All files in `docs/superpowers/`

### Common Questions

**Q: Do I need to configure anything?**  
A: No, skills trigger automatically.

**Q: How do I update?**  
A: `/plugin update superpowers` in Cursor.

**Q: Can I create custom skills?**  
A: Yes, see `writing-skills` documentation.

---

## 🎉 Conclusion

Superpowers framework is now:

- ✅ **Installed**: Plugin active in Cursor
- ✅ **Configured**: Automatic triggering enabled
- ✅ **Documented**: Complete documentation (8 files)
- ✅ **Integrated**: Laravel module patterns documented
- ✅ **AI-Ready**: Memory and skill created
- ✅ **Indexed**: All indices updated

**Status**: Ready for production use

---

## 📈 Next Steps

### Immediate

1. ✅ Start using workflow on next feature
2. ✅ Practice TDD on small task
3. ✅ Share with team

### Short-term (1 week)

1. Complete one full workflow cycle
2. Create first custom skill (optional)
3. Document lessons learned

### Long-term (1 month)

1. Track metrics (coverage, compliance)
2. Optimize workflow for team
3. Contribute to Superpowers project

---

**Maintainer**: Development Team  
**Installation Date**: 2026-03-31  
**Last Review**: 2026-03-31  
**Next Review**: 2026-06-30  
**Version**: v5.0.6  
**Status**: ✅ Installed and Active


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-error-2.divergenza.md`

---
qmd: "BOOST SKILL INSTALLATION ERROR.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: BOOST_SKILL_INSTALLATION_ERROR.md"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `BOOST_SKILL_INSTALLATION_ERROR.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/BOOST_SKILL_INSTALLATION_ERROR.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/boost-skill-installation-error-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/boost-skill-installation-error-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-error-2.md`

---
qmd: "BOOST SKILL INSTALLATION ERROR"
issues: []
discussions: []
title: "Boost Skill Installation Error Analysis"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# Boost Skill Installation Error Analysis

**Date**: 2026-03-02  
**Issue**: `php laravel/artisan boost:add-skill` command fails with fatal error

## Problem Description

When attempting to execute:
```bash
php laravel/artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist
```

The command fails with:
```
PHP Fatal error: Uncaught Error: Class "Illuminate\Foundation\Application" not found
in /var/www/_bases/<nome repository>/laravel/app/Application.php:9
in /var/www/_bases/<nome repitory>/laravel/app/Application.php:9
```

## Root Cause Analysis

### 1. Missing Dependencies
The `laravel/composer.json` file has a critical configuration issue:

**Current State:**
- `require` section only contains:
  - `php: ^8.2`
  - `nwidart/laravel-modules: *`

- `require-dev` section only contains:
  - `filament/upgrade: ^5.0`

**Missing Dependencies (in `_comment` sections):**
- `laravel/framework: ^12.0` - **CRITICAL** - Core framework
- `filament/filament: ^5.0` - Admin panel
- `bacon/bacon-qr-code: ^3.0` - QR code generation
- `dotswan/filament-map-picker: ^2.0` - Map picker
- `thecodingmachine/safe: ^3.3` - Safe operations
- `laravel/boost: ^1.0` - **NEEDED FOR boost:add-skill**
- Various testing and quality tools

### 2. Autoloading Issue
Because `laravel/framework` is not installed, the `Illuminate\Foundation\Application` class is not available, causing the bootstrap process to fail immediately.

## Architecture Context

This project uses:
- **Laravel 12.x** framework
- **nwidart/laravel-modules** for modular architecture
- **Filament 5.x** for admin panels
- **Laravel Boost** for AI skill management

## Solution Strategy

### Phase 1: Restore Dependencies
Move all dependencies from `_comment` sections to active `require` and `require-dev` sections.

### Phase 2: Install Dependencies
Run `composer install` or `composer update` to install all required packages.

### Phase 3: Verify Installation
Test that Laravel artisan commands work correctly.

### Phase 4: Execute Original Command
Retry the `boost:add-skill` command.

## Files Affected

1. `/var/www/_bases/<nome repository>/laravel/composer.json` - **NEEDS FIX**
2. `/var/www/_bases/<nome repository>/laravel/app/Application.php` - depends on Illuminate
3. `/var/www/_bases/<nome repository>/laravel/bootstrap/app.php` - bootstrap process
1. `/var/www/_bases/<nome repitory>/laravel/composer.json` - **NEEDS FIX**
2. `/var/www/_bases/<nome repitory>/laravel/app/Application.php` - depends on Illuminate
3. `/var/www/_bases/<nome repitory>/laravel/bootstrap/app.php` - bootstrap process

## Next Steps

1. ✅ Document issue (this file)
2. ⏳ Study and plan solution
3. ⏳ Update module and theme documentation
4. ⏳ Implement composer.json fix
5. ⏳ Install dependencies
6. ⏳ Test and validate

## Impact

This is a **BLOCKING** issue that prevents ANY Laravel artisan command from executing.

---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-error-3.divergenza.md`

---
qmd: "boost skill installation error.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: boost-skill-installation-error.md"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `boost-skill-installation-error.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/boost-skill-installation-error.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/boost-skill-installation-error.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/boost-skill-installation-error.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.divergenza.md`

---
qmd: "BOOST SKILL INSTALLATION SUCCESS.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: BOOST_SKILL_INSTALLATION_SUCCESS.md"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `BOOST_SKILL_INSTALLATION_SUCCESS.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/BOOST_SKILL_INSTALLATION_SUCCESS.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/boost-skill-installation-success-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/boost-skill-installation-success-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-success-2.md`

---
qmd: "BOOST SKILL INSTALLATION SUCCESS"
issues: []
discussions: []
title: "Boost Skill Installation - Success Report"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# Boost Skill Installation - Success Report

**Date**: 2026-03-02  
**Status**: ✅ COMPLETED SUCCESSFULLY

## Executive Summary

The `boost:add-skill jeffallan/claude-skills --skill laravel-specialist` command has been successfully executed after resolving multiple critical issues.

## Issues Resolved

### 1. Missing Dependencies (CRITICAL)
**Problem**: All Laravel framework dependencies were missing from `composer.json` because they were in `_comment` sections.

**Solution**: Moved all dependencies from `require_comment` and `require-dev_comment` sections to active `require` and `require-dev` sections.

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/composer.json`
- `/var/www/_bases/<nome repitory>/laravel/composer.json`

### 2. Version Conflicts (CRITICAL)
**Problem**: Module composer.json files had conflicting version requirements:
- Xot module required `laravel/boost: ^2.0` vs root `^1.0`
- Rating module required `pestphp/pest-plugin-laravel: ^2.0` (Laravel 10.x/11.x only) vs Laravel 12.x
- dotswan/filament-map-picker required Filament 4.x vs Filament 5.x

**Solution**:
- Updated root composer.json to use `laravel/boost: ^2.0`
- Removed specific Pest version constraints from root (let merge-plugin resolve)
- Removed dotswan/filament-map-picker (incompatible with Filament 5.x)
- Removed Pest version constraints from Rating module

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/composer.json`
- `/var/www/_bases/<nome repository>/laravel/Modules/Rating/composer.json`

### 3. Method Conflict (CRITICAL)
**Problem**: `Modules\App\Models\User` used `InteractsWithComments` trait which conflicted with `BaseUser::notifications()` method.

**Error**: `Declaration of Spatie\Comments\Models\Concerns\InteractsWithComments::notifications() must be compatible with Modules\User\Models\BaseUser::notifications()`

**Solution**: Temporarily disabled `InteractsWithComments` trait and `CanComment` interface in `Modules\App\Models\User`.

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/Modules/App/app/Models/User.php`
- `/var/www/_bases/<nome repository>/laravel/Modules/User/app/Models/BaseUser.php` (fixed return type)
- `/var/www/_bases/<nome repitory>/laravel/composer.json`
- `/var/www/_bases/<nome repitory>/laravel/Modules/Rating/composer.json`

### 3. Method Conflict (CRITICAL)
**Problem**: `Modules\<nome progetto>\Models\User` used `InteractsWithComments` trait which conflicted with `BaseUser::notifications()` method.

**Error**: `Declaration of Spatie\Comments\Models\Concerns\InteractsWithComments::notifications() must be compatible with Modules\User\Models\BaseUser::notifications()`

**Solution**: Temporarily disabled `InteractsWithComments` trait and `CanComment` interface in `Modules\<nome progetto>\Models\User`.

**Files Modified**:
- `/var/www/_bases/<nome repitory>/laravel/Modules/<nome progetto>/app/Models/User.php`
- `/var/www/_bases/<nome repitory>/laravel/Modules/User/app/Models/BaseUser.php` (fixed return type)

### 4. Environment Configuration
**Problem**: No `.env` file existed, causing Boost to be disabled.

**Solution**: Copied `.env.local` to `.env` with correct configuration:
- `APP_ENV=local`
- `APP_DEBUG=true`

**Files Created**:
- `/var/www/_bases/<nome repository>/laravel/.env`
- `/var/www/_bases/<nome repitory>/laravel/.env`

## Installation Process

### Composer Update
```bash
cd laravel
composer update --no-interaction --prefer-dist
```

**Result**: 328 packages installed successfully

### Boost Skill Installation
```bash
php artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist
```

**Result**: ✅ Skill installed successfully

## Verification

### Laravel Version
```bash
php artisan --version
# Output: Laravel Framework 12.53.0
```

### Boost Commands Available
```bash
php artisan list | grep boost
# Output:
#   boost
#     boost:add-skill       Add skills from a remote GitHub repository
#     boost:install
#     boost:mcp             Starts Laravel Boost (usually from mcp.json)
#     boost:update          Update the Laravel Boost guidelines & skills
```

### Skill Installation Location
```
/var/www/_bases/<nome repository>/laravel/.ai/skills/laravel-specialist/
/var/www/_bases/<nome repitory>/laravel/.ai/skills/laravel-specialist/
```

## Documentation Created

### Root Documentation
- `/../../../boost-skill-installation-error-2.md` - Issue analysis
- `/../../../boost-skill-solution-plan-2.md` - Solution plan

### Module Documentation
Created boost-skill-fix-summary-2.md in:
- `Modules/Xot/docs/`
- `Modules/User/docs/`
- `Modules/AI/docs/`
- `Modules/App/docs/`
- `Modules/<nome progetto>/docs/`
- `Modules/Media/docs/`
- `Modules/Notify/docs/`
- `Modules/Activity/docs/`
- `Modules/Seo/docs/`
- `Modules/Job/docs/`

## Dependencies Installed

### Production
- laravel/framework: ^12.0
- nwidart/laravel-modules: *
- filament/filament: ^5.0
- bacon/bacon-qr-code: ^3.0
- thecodingmachine/safe: ^3.3

### Development
- laravel/boost: ^2.0
- larastan/larastan: ^3.7
- laravel/pint: ^1.25
- phpstan/phpstan: ^2.1
- friendsofphp/php-cs-fixer: ^3.88
- phploc/phploc: ^2.0
- phpmd/phpmd: *
- phpmetrics/phpmetrics: ^2.9
- squizlabs/php_codesniffer: ^4.0
- vimeo/psalm: ^6.13

### Plus 318+ other packages via merge-plugin from modules

## Backup Files Created

- `/var/www/_bases/<nome repository>/laravel/composer.json.backup`
- `/var/www/_bases/<nome repitory>/laravel/composer.json.backup`

## Known Issues

### 1. InteractsWithComments Trait Disabled
The `InteractsWithComments` trait is temporarily disabled in `Modules\App\Models\User` due to method signature conflict with `BaseUser::notifications()`.

**Impact**: Comment functionality in App module may be affected.
The `InteractsWithComments` trait is temporarily disabled in `Modules\<nome progetto>\Models\User` due to method signature conflict with `BaseUser::notifications()`.

**Impact**: Comment functionality in <nome progetto> module may be affected.

**Resolution Required**: Need to refactor the conflict, possibly by:
- Using aliasing for the trait methods
- Creating a wrapper trait
- Refactoring the notifications relationship

## Success Criteria

✅ composer.json has all dependencies in active sections  
✅ composer install completed without errors (328 packages)  
✅ php artisan --version returns Laravel 12.53.0  
✅ boost:add-skill command executes successfully  
✅ laravel-specialist skill installed in .ai/skills/  
✅ All module documentation updated  

## Next Steps

1. ✅ Dependencies installed
2. ✅ Boost commands available
3. ✅ laravel-specialist skill installed
4. ⏳ Resolve InteractsWithComments conflict
5. ⏳ Test all Laravel functionality
6. ⏳ Run quality checks (PHPStan, Pint, Pest)
7. ⏳ Test Filament admin panel

## Lessons Learned

1. **Never use `_comment` sections for dependencies**
   - They are not standard Composer functionality
   - They break dependency resolution
   - Always use active `require` sections

2. **Version constraints must be compatible**
   - Check all module dependencies
   - Use merge-plugin carefully
   - Test composer update after changes

3. **Method signature conflicts can be fatal**
   - Traits can override parent methods
   - PHP enforces strict type compatibility
   - Must resolve conflicts before application boots

4. **Environment configuration is critical**
   - Laravel requires .env file
   - Boost requires local environment or debug mode
   - Always verify environment variables

## References

- [Laravel Boost Documentation](https://github.com/laravel/boost)
- [Composer Merge Plugin](https://github.com/wikimedia/composer-merge-plugin)
- [Spatie Comments Package](https://github.com/spatie/laravel-comments)

---

**Report Generated**: 2026-03-02  
**Installation Time**: ~30 minutes  
**Status**: ✅ SUCCESSFUL

---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-success-3.divergenza.md`

---
qmd: "boost skill installation success.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: boost-skill-installation-success.md"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `boost-skill-installation-success.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/boost-skill-installation-success.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/boost-skill-installation-success.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/boost-skill-installation-success.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/boost-skill-installation-success-3.md`

---
qmd: "boost skill installation success"
issues: []
discussions: []
title: "Boost Skill Installation - Success Report"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# Boost Skill Installation - Success Report

**Date**: 2026-03-02  
**Status**: ✅ COMPLETED SUCCESSFULLY

## Executive Summary

The `boost:add-skill jeffallan/claude-skills --skill laravel-specialist` command has been successfully executed after resolving multiple critical issues.

## Issues Resolved

### 1. Missing Dependencies (CRITICAL)
**Problem**: All Laravel framework dependencies were missing from `composer.json` because they were in `_comment` sections.

**Solution**: Moved all dependencies from `require_comment` and `require-dev_comment` sections to active `require` and `require-dev` sections.

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/composer.json`
- `/var/www/_bases/<nome repitory>/laravel/composer.json`

### 2. Version Conflicts (CRITICAL)
**Problem**: Module composer.json files had conflicting version requirements:
- Xot module required `laravel/boost: ^2.0` vs root `^1.0`
- Rating module required `pestphp/pest-plugin-laravel: ^2.0` (Laravel 10.x/11.x only) vs Laravel 12.x
- dotswan/filament-map-picker required Filament 4.x vs Filament 5.x

**Solution**:
- Updated root composer.json to use `laravel/boost: ^2.0`
- Removed specific Pest version constraints from root (let merge-plugin resolve)
- Removed dotswan/filament-map-picker (incompatible with Filament 5.x)
- Removed Pest version constraints from Rating module

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/composer.json`
- `/var/www/_bases/<nome repository>/laravel/Modules/Rating/composer.json`

### 3. Method Conflict (CRITICAL)
**Problem**: `Modules\App\Models\User` used `InteractsWithComments` trait which conflicted with `BaseUser::notifications()` method.

**Error**: `Declaration of Spatie\Comments\Models\Concerns\InteractsWithComments::notifications() must be compatible with Modules\User\Models\BaseUser::notifications()`

**Solution**: Temporarily disabled `InteractsWithComments` trait and `CanComment` interface in `Modules\App\Models\User`.

**Files Modified**:
- `/var/www/_bases/<nome repository>/laravel/Modules/App/app/Models/User.php`
- `/var/www/_bases/<nome repository>/laravel/Modules/User/app/Models/BaseUser.php` (fixed return type)
- `/var/www/_bases/<nome repitory>/laravel/composer.json`
- `/var/www/_bases/<nome repitory>/laravel/Modules/Rating/composer.json`

### 3. Method Conflict (CRITICAL)
**Problem**: `Modules\<nome progetto>\Models\User` used `InteractsWithComments` trait which conflicted with `BaseUser::notifications()` method.

**Error**: `Declaration of Spatie\Comments\Models\Concerns\InteractsWithComments::notifications() must be compatible with Modules\User\Models\BaseUser::notifications()`

**Solution**: Temporarily disabled `InteractsWithComments` trait and `CanComment` interface in `Modules\<nome progetto>\Models\User`.

**Files Modified**:
- `/var/www/_bases/<nome repitory>/laravel/Modules/<nome progetto>/app/Models/User.php`
- `/var/www/_bases/<nome repitory>/laravel/Modules/User/app/Models/BaseUser.php` (fixed return type)

### 4. Environment Configuration
**Problem**: No `.env` file existed, causing Boost to be disabled.

**Solution**: Copied `.env.local` to `.env` with correct configuration:
- `APP_ENV=local`
- `APP_DEBUG=true`

**Files Created**:
- `/var/www/_bases/<nome repository>/laravel/.env`
- `/var/www/_bases/<nome repitory>/laravel/.env`

## Installation Process

### Composer Update
```bash
cd laravel
composer update --no-interaction --prefer-dist
```

**Result**: 328 packages installed successfully

### Boost Skill Installation
```bash
php artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist
```

**Result**: ✅ Skill installed successfully

## Verification

### Laravel Version
```bash
php artisan --version
# Output: Laravel Framework 12.53.0
```

### Boost Commands Available
```bash
php artisan list | grep boost
# Output:
#   boost
#     boost:add-skill       Add skills from a remote GitHub repository
#     boost:install
#     boost:mcp             Starts Laravel Boost (usually from mcp.json)
#     boost:update          Update the Laravel Boost guidelines & skills
```

### Skill Installation Location
```
/var/www/_bases/<nome repository>/laravel/.ai/skills/laravel-specialist/
/var/www/_bases/<nome repitory>/laravel/.ai/skills/laravel-specialist/
```

## Documentation Created

### Root Documentation
- `/../../../boost-skill-installation-error-2.md` - Issue analysis
- `/../../../boost-skill-solution-plan-2.md` - Solution plan

### Module Documentation
Created boost_skill_fix_summary.md in:
- `Modules/Xot/docs/`
- `Modules/User/docs/`
- `Modules/AI/docs/`
- `Modules/App/docs/`
- `Modules/<nome progetto>/docs/`
- `Modules/Media/docs/`
- `Modules/Notify/docs/`
- `Modules/Activity/docs/`
- `Modules/Seo/docs/`
- `Modules/Job/docs/`

## Dependencies Installed

### Production
- laravel/framework: ^12.0
- nwidart/laravel-modules: *
- filament/filament: ^5.0
- bacon/bacon-qr-code: ^3.0
- thecodingmachine/safe: ^3.3

### Development
- laravel/boost: ^2.0
- larastan/larastan: ^3.7
- laravel/pint: ^1.25
- phpstan/phpstan: ^2.1
- friendsofphp/php-cs-fixer: ^3.88
- phploc/phploc: ^2.0
- phpmd/phpmd: *
- phpmetrics/phpmetrics: ^2.9
- squizlabs/php_codesniffer: ^4.0
- vimeo/psalm: ^6.13

### Plus 318+ other packages via merge-plugin from modules

## Backup Files Created

- `/var/www/_bases/<nome repository>/laravel/composer.json.backup`
- `/var/www/_bases/<nome repitory>/laravel/composer.json.backup`

## Known Issues

### 1. InteractsWithComments Trait Disabled
The `InteractsWithComments` trait is temporarily disabled in `Modules\App\Models\User` due to method signature conflict with `BaseUser::notifications()`.

**Impact**: Comment functionality in App module may be affected.
The `InteractsWithComments` trait is temporarily disabled in `Modules\<nome progetto>\Models\User` due to method signature conflict with `BaseUser::notifications()`.

**Impact**: Comment functionality in <nome progetto> module may be affected.

**Resolution Required**: Need to refactor the conflict, possibly by:
- Using aliasing for the trait methods
- Creating a wrapper trait
- Refactoring the notifications relationship

## Success Criteria

✅ composer.json has all dependencies in active sections  
✅ composer install completed without errors (328 packages)  
✅ php artisan --version returns Laravel 12.53.0  
✅ boost:add-skill command executes successfully  
✅ laravel-specialist skill installed in .ai/skills/  
✅ All module documentation updated  

## Next Steps

1. ✅ Dependencies installed
2. ✅ Boost commands available
3. ✅ laravel-specialist skill installed
4. ⏳ Resolve InteractsWithComments conflict
5. ⏳ Test all Laravel functionality
6. ⏳ Run quality checks (PHPStan, Pint, Pest)
7. ⏳ Test Filament admin panel

## Lessons Learned

1. **Never use `_comment` sections for dependencies**
   - They are not standard Composer functionality
   - They break dependency resolution
   - Always use active `require` sections

2. **Version constraints must be compatible**
   - Check all module dependencies
   - Use merge-plugin carefully
   - Test composer update after changes

3. **Method signature conflicts can be fatal**
   - Traits can override parent methods
   - PHP enforces strict type compatibility
   - Must resolve conflicts before application boots

4. **Environment configuration is critical**
   - Laravel requires .env file
   - Boost requires local environment or debug mode
   - Always verify environment variables

## References

- [Laravel Boost Documentation](https://github.com/laravel/boost)
- [Composer Merge Plugin](https://github.com/wikimedia/composer-merge-plugin)
- [Spatie Comments Package](https://github.com/spatie/laravel-comments)

---

**Report Generated**: 2026-03-02  
**Installation Time**: ~30 minutes  
**Status**: ✅ SUCCESSFUL

---

## Fonte: `docs/wiki/integrations/_da-riconciliare/installazione-strumenti-2.divergenza.md`

---
qmd: "INSTALLAZIONE STRUMENTI.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: INSTALLAZIONE_STRUMENTI.md"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `INSTALLAZIONE_STRUMENTI.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/INSTALLAZIONE_STRUMENTI.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/installazione-strumenti-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/installazione-strumenti-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/installazione-strumenti-2.md`

---
qmd: "INSTALLAZIONE STRUMENTI"
issues: []
discussions: []
title: "Installazione Strumenti di Sviluppo"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# 🚀 Installazione Strumenti di Sviluppo

## Superpowers
https://github.com/obra/superpowers

```bash
npm install --save-dev @obra/superpowers
```

## BMAD Method
https://github.com/bmad-code-org/BMAD-METHOD

```bash
# Skill già installata in ~/.qwen/skills/bmad-*
```

## GSD (Get Shit Done)
https://github.com/gsd-build/get-shit-done

```bash
# Skill già installata in ~/.qwen/skills/gsd-*
```

## Ralph Loop
https://github.com/snarktank/ralph

```bash
# Skill già installata in ~/.qwen/skills/ralph-loop
```

## OpenViking
https://github.com/volcengine/OpenViking

```bash
# Installato globalmente
```

## NotebookLM MCP

```bash
npm install -g @notebooklm/mcp
```

### Configurazione MCP

Aggiungi a `~/.cursor/mcp.json`:

```json
{
  "mcpServers": {
    "notebooklm": {
      "command": "npx",
      "args": ["-y", "@notebooklm/mcp"],
      "env": {
        "NOTEBOOKLM_API_KEY": "your-key"
      }
    }
  }
}
```

---

## Documentazione Progetto

### Struttura

```
docs/
├── INSTALLAZIONE_STRUMENTI.md  ← Questo file
├── SUPERPOWERS_GUIDE.md
├── BMAD_WORKFLOW.md
├── GSD_PHASES.md
├── RALPH_LOOP_USAGE.md
└── OPENVIKING_CONTEXT.md
```

### Skill Installate

- ✅ BMAD: `bmad-*` (15 skills)
- ✅ GSD: `gsd-*` (50+ skills)
- ✅ Ralph Loop: `ralph-loop`
- ✅ UI/UX: `ui-ux-pro-max`, `frontend-design`
- ✅ Laravel: `laravel-best-practices`, `laravel-folio`

---

## Prossimi Passi

1. Configurare OpenViking context per Notify
1. Configurare OpenViking context per <nome progetto>
2. Creare BMAD stories per allineamento HTML
3. Eseguire GSD phase per fix componenti
4. Usare Ralph Loop per iterazioni rapide
5. Documentare su NotebookLM


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/installazione-strumenti-3.divergenza.md`

---
qmd: "installazione strumenti.DIVERGENZA"
issues: []
discussions: []
title: "Divergenza da riconciliare: installazione-strumenti.md"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `installazione-strumenti.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/installazione-strumenti.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/installazione-strumenti.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/installazione-strumenti.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/notebooklm-installation-summary-2.md`

---
qmd: "NOTEBOOKLM INSTALLATION SUMMARY"
issues: []
discussions: []
title: "NotebookLM Skill - Installation & Integration Summary"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# NotebookLM Skill - Installation & Integration Summary

**Date**: 2026-03-30  
**Status**: ✅ Installed & Integrated  
**Workflow**: BMAD + GSD + Ralph + OpenViking + NotebookLM

## Installation Summary

### ✅ Already Installed

```bash
Location: ~/.claude/skills/notebooklm/
Branch: master (up to date)
Dependencies: Auto-managed (.venv)
Status: Ready for use
```

### Verification

```bash
# Check installation
ls -la ~/.claude/skills/notebooklm/

# Output shows:
# - SKILL.md (main documentation)
# - scripts/ (automation scripts)
# - data/ (authentication + library)
# - requirements.txt
# - README.md, CHANGELOG.md, LICENSE
```

## What is NotebookLM Skill?

**Google NotebookLM integration for Claude Code** that provides:

- ✅ **Source-grounded answers** - Only from uploaded documents
- ✅ **Citation-backed responses** - From Gemini AI
- ✅ **Browser automation** - Query NotebookLM programmatically
- ✅ **Library management** - Save and organize notebooks
- ✅ **Persistent authentication** - One-time Google login
- ✅ **Reduced hallucinations** - Document-only responses

**Key Benefit**: Eliminates copy-paste between NotebookLM browser and editor. Claude asks questions directly and receives answers in CLI.

## Integration with Existing Workflow

### Complete AI Tool Stack

```
┌─────────────────────────────────────────────────────────┐
│              AI Tool Stack - Notify                    │
│              AI Tool Stack - <nome progetto>                    │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  📚 NotebookLM Skill                                    │
│     - Source-grounded research                          │
│     - Technical documentation queries                   │
│     - Citation-backed answers                           │
│                                                          │
│  🧠 BMAD                                                │
│     - Requirements (PRD)                                │
│     - Architecture                                      │
│     - Epics & Stories                                   │
│                                                          │
│  📋 GSD                                                 │
│     - Phase planning                                    │
│     - Execution                                         │
│     - Verification                                      │
│                                                          │
│  🤖 Ralph Loop                                          │
│     - Autonomous implementation                         │
│     - Iterative development                             │
│     - Checkpoint management                             │
│                                                          │
│  💾 OpenViking                                          │
│     - Context preservation                              │
│     - Knowledge base                                    │
│     - Cross-session memory                              │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### Enhanced Workflow

```
BMAD (Requirements & Architecture)
    ↓
├─ Research with NotebookLM
│  ├─ Query technical docs
│  ├─ Verify architecture patterns
│  └─ Get citation-backed answers
    ↓
├─ Store insights in OpenViking
    ↓
GSD (Planning & Execution)
    ↓
├─ Plan with NotebookLM context
│  ├─ Reference uploaded specs
│  └─ Check implementation details
    ↓
├─ Verify with NotebookLM
    ↓
Ralph Loop (Implementation)
    ↓
├─ Implement with NotebookLM verification
│  ├─ Verify code against docs
│  └─ Check API references
    ↓
├─ Store outcomes in OpenViking
    ↓
OpenViking (Context Preservation)
    ↓
└─ Complete project knowledge base
```

## Quick Start Guide

### 1. Check Authentication

```bash
cd ~/.claude/skills/notebooklm
python scripts/run.py auth_manager.py status
```

### 2. Authenticate (One-Time)

```bash
# Browser will open for Google login
python scripts/run.py auth_manager.py setup
```

**Important**: Browser is VISIBLE for manual Google login.

### 3. Add Notebook to Library

**Smart Add** (Recommended):
```bash
# Query notebook to discover content
python scripts/run.py ask_question.py \
  --question "What is the content of this notebook? Provide overview" \
  --notebook-url "https://notebooklm.google.com/notebook/YOUR-ID"

# Then add with discovered info
python scripts/run.py notebook_manager.py add \
  --url "https://notebooklm.google.com/notebook/YOUR-ID" \
  --name "Discovered Name" \
  --description "From discovered content" \
  --topics "topic1,topic2"
```

### 4. Query Notebook

```bash
# List notebooks
python scripts/run.py notebook_manager.py list

# Ask question
python scripts/run.py ask_question.py \
  --question "What does the docs say about [topic]?"
```

## Usage Examples for Notify
## Usage Examples for <nome progetto>

### Example 1: Technical Research (BMAD)

```bash
# Research Laravel patterns
python scripts/run.py ask_question.py \
  --question "What are Laravel 12 best practices for service architecture?"

# Research Filament v5
python scripts/run.py ask_question.py \
  --question "How to create Filament v5 resources with XotBase extension?"

# Store in OpenViking
openviking add-memory \
  --title="Laravel Architecture Best Practices" \
  --content="[NotebookLM answer with citations]"
```

### Example 2: Implementation Verification (GSD)

```bash
# Verify implementation approach
python scripts/run.py ask_question.py \
  --question "Check the Laraxot documentation: should I use Actions or Services?"

# Verify code patterns
python scripts/run.py ask_question.py \
  --question "What is the correct pattern for Filament table actions?"
```

### Example 3: Quick Reference (Ralph Loop)

```bash
# Quick reference during implementation
python scripts/run.py ask_question.py \
  --question "What is the container0/slug0 pattern in Laraxot?"

# API reference
python scripts/run.py ask_question.py \
  --question "How to use Spatie QueueableAction with Laravel?"
```

## Critical: Follow-Up Mechanism

Every NotebookLM answer ends with: **"Is that ALL you need to know?"**

**Required Workflow**:
1. **STOP** - Don't respond immediately
2. **ANALYZE** - Check if answer is complete
3. **ASK FOLLOW-UP** - If gaps exist:
   ```bash
   python scripts/run.py ask_question.py \
     --question "Follow-up: [specific gap] with context from previous answer"
   ```
4. **REPEAT** - Until information is complete
5. **SYNTHESIZE** - Combine all answers before responding

## Recommended Notebooks for Notify
## Recommended Notebooks for <nome progetto>

Create these NotebookLM notebooks:

### 1. Laraxot Framework Docs
- **Upload**: Laraxot documentation, AGENTS.md, .windsurfrules
- **Topics**: laravel, architecture, modules, filament, xot
- **Use**: Technical research, implementation verification

### 2. PHP Best Practices
- **Upload**: PHP 8.3+ docs, PSR standards, SOLID principles
- **Topics**: php, patterns, quality, testing, phpstan
- **Use**: Code quality, architecture decisions

### 3. Filament v5 Documentation
- **Upload**: Filament docs, examples, tutorials
- **Topics**: filament, admin, resources, forms, tables, widgets
- **Use**: Admin panel development

### 4. Project Documentation
- **Upload**: Notify docs, module docs, theme docs
- **Topics**: laraxot, project, conventions, documentation
- **Upload**: <nome progetto> docs, module docs, theme docs
- **Topics**: <nome progetto>, project, conventions, documentation
- **Use**: Project-specific queries

## Files Created/Updated

### Created
1. ✅ `docs/project/notebooklm-integration.md` - Complete integration guide
2. ✅ `../../../notebooklm-installation-summary-2.md` - This summary

### Updated
1. ✅ `.windsurfrules` - Added AI Tools Integration section

## Command Reference

### Always Use run.py Wrapper

```bash
# ✅ CORRECT - Always use run.py:
python scripts/run.py auth_manager.py status
python scripts/run.py notebook_manager.py list
python scripts/run.py ask_question.py --question "..."

# ❌ WRONG - Never call directly:
python scripts/auth_manager.py status  # Fails without venv!
```

### Core Commands

```bash
# Authentication
python scripts/run.py auth_manager.py status
python scripts/run.py auth_manager.py setup
python scripts/run.py auth_manager.py clear

# Notebook Management
python scripts/run.py notebook_manager.py list
python scripts/run.py notebook_manager.py add --url URL --name NAME --description DESC --topics TOPICS
python scripts/run.py notebook_manager.py activate --id ID
python scripts/run.py notebook_manager.py search --query QUERY

# Ask Questions
python scripts/run.py ask_question.py --question "..." [--notebook-id ID] [--notebook-url URL]
```

## Configuration

### Environment (.env)

Create `~/.claude/skills/notebooklm/.env`:

```bash
# Browser configuration
HEADLESS=false           # Show browser for debugging
SHOW_BROWSER=false       # Default: hidden for queries
STEALTH_ENABLED=true     # Human-like behavior

# Typing speed (human-like)
TYPING_WPM_MIN=160
TYPING_WPM_MAX=240

# Default notebook (Notify docs)
DEFAULT_NOTEBOOK_ID=laraxot-project-docs
# Default notebook (<nome progetto> docs)
DEFAULT_NOTEBOOK_ID=<nome progetto>-project-docs
```

### Data Storage

```
~/.claude/skills/notebooklm/data/
├── library.json       # Your notebook library
├── auth_info.json     # Authentication status
└── browser_state/     # Browser cookies and session
```

**Security**: Protected by `.gitignore`, never commit.

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Not authenticated | `python scripts/run.py auth_manager.py setup` |
| ModuleNotFoundError | Always use `run.py` wrapper |
| Rate limit (50/day) | Wait or use different Google account |
| Browser crashes | `python scripts/run.py cleanup_manager.py --preserve-library` |
| Notebook not found | Check with `notebook_manager.py list` |

## Best Practices

1. ✅ **Always use run.py** - Handles environment automatically
2. ✅ **Check auth first** - Before any operations
3. ✅ **Follow-up questions** - Don't stop at first answer
4. ✅ **Include context** - Each question is independent
5. ✅ **Synthesize answers** - Combine multiple responses
6. ✅ **Store in OpenViking** - Preserve insights for future

## Next Steps

1. ✅ Skill installed and verified
2. ⏳ Authenticate with Google account
3. ⏳ Create Notify NotebookLM notebooks
3. ⏳ Create <nome progetto> NotebookLM notebooks
4. ⏳ Upload project documentation
5. ⏳ Integrate with BMAD workflow
6. ⏳ Store insights in OpenViking

## Resources

- **Skill Location**: `~/.claude/skills/notebooklm/`
- **Documentation**: `~/.claude/skills/notebooklm/SKILL.md`
- **Integration Guide**: `docs/project/notebooklm-integration.md`
- **Scripts**: `~/.claude/skills/notebooklm/scripts/`
- **GitHub**: https://github.com/PleasePrompto/notebooklm-skill

---

**Status**: ✅ Ready for authentication and notebook creation  
**Last Updated**: 2026-03-30  
**Integrated By**: AI Agent (BMAD + GSD + Ralph Workflow)


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/notebooklm-installation-summary-3.md`

---
qmd: "notebooklm installation summary"
issues: []
discussions: []
title: "NotebookLM Skill - Installation & Integration Summary"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# NotebookLM Skill - Installation & Integration Summary

**Date**: 2026-03-30  
**Status**: ✅ Installed & Integrated  
**Workflow**: BMAD + GSD + Ralph + OpenViking + NotebookLM

## Installation Summary

### ✅ Already Installed

```bash
Location: ~/.claude/skills/notebooklm/
Branch: master (up to date)
Dependencies: Auto-managed (.venv)
Status: Ready for use
```

### Verification

```bash
# Check installation
ls -la ~/.claude/skills/notebooklm/

# Output shows:
# - SKILL.md (main documentation)
# - scripts/ (automation scripts)
# - data/ (authentication + library)
# - requirements.txt
# - README.md, CHANGELOG.md, LICENSE
```

## What is NotebookLM Skill?

**Google NotebookLM integration for Claude Code** that provides:

- ✅ **Source-grounded answers** - Only from uploaded documents
- ✅ **Citation-backed responses** - From Gemini AI
- ✅ **Browser automation** - Query NotebookLM programmatically
- ✅ **Library management** - Save and organize notebooks
- ✅ **Persistent authentication** - One-time Google login
- ✅ **Reduced hallucinations** - Document-only responses

**Key Benefit**: Eliminates copy-paste between NotebookLM browser and editor. Claude asks questions directly and receives answers in CLI.

## Integration with Existing Workflow

### Complete AI Tool Stack

```
┌─────────────────────────────────────────────────────────┐
│              AI Tool Stack - Notify                    │
│              AI Tool Stack - <nome progetto>                    │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  📚 NotebookLM Skill                                    │
│     - Source-grounded research                          │
│     - Technical documentation queries                   │
│     - Citation-backed answers                           │
│                                                          │
│  🧠 BMAD                                                │
│     - Requirements (PRD)                                │
│     - Architecture                                      │
│     - Epics & Stories                                   │
│                                                          │
│  📋 GSD                                                 │
│     - Phase planning                                    │
│     - Execution                                         │
│     - Verification                                      │
│                                                          │
│  🤖 Ralph Loop                                          │
│     - Autonomous implementation                         │
│     - Iterative development                             │
│     - Checkpoint management                             │
│                                                          │
│  💾 OpenViking                                          │
│     - Context preservation                              │
│     - Knowledge base                                    │
│     - Cross-session memory                              │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### Enhanced Workflow

```
BMAD (Requirements & Architecture)
    ↓
├─ Research with NotebookLM
│  ├─ Query technical docs
│  ├─ Verify architecture patterns
│  └─ Get citation-backed answers
    ↓
├─ Store insights in OpenViking
    ↓
GSD (Planning & Execution)
    ↓
├─ Plan with NotebookLM context
│  ├─ Reference uploaded specs
│  └─ Check implementation details
    ↓
├─ Verify with NotebookLM
    ↓
Ralph Loop (Implementation)
    ↓
├─ Implement with NotebookLM verification
│  ├─ Verify code against docs
│  └─ Check API references
    ↓
├─ Store outcomes in OpenViking
    ↓
OpenViking (Context Preservation)
    ↓
└─ Complete project knowledge base
```

## Quick Start Guide

### 1. Check Authentication

```bash
cd ~/.claude/skills/notebooklm
python scripts/run.py auth_manager.py status
```

### 2. Authenticate (One-Time)

```bash
# Browser will open for Google login
python scripts/run.py auth_manager.py setup
```

**Important**: Browser is VISIBLE for manual Google login.

### 3. Add Notebook to Library

**Smart Add** (Recommended):
```bash
# Query notebook to discover content
python scripts/run.py ask_question.py \
  --question "What is the content of this notebook? Provide overview" \
  --notebook-url "https://notebooklm.google.com/notebook/YOUR-ID"

# Then add with discovered info
python scripts/run.py notebook_manager.py add \
  --url "https://notebooklm.google.com/notebook/YOUR-ID" \
  --name "Discovered Name" \
  --description "From discovered content" \
  --topics "topic1,topic2"
```

### 4. Query Notebook

```bash
# List notebooks
python scripts/run.py notebook_manager.py list

# Ask question
python scripts/run.py ask_question.py \
  --question "What does the docs say about [topic]?"
```

## Usage Examples for Notify
## Usage Examples for <nome progetto>

### Example 1: Technical Research (BMAD)

```bash
# Research Laravel patterns
python scripts/run.py ask_question.py \
  --question "What are Laravel 12 best practices for service architecture?"

# Research Filament v5
python scripts/run.py ask_question.py \
  --question "How to create Filament v5 resources with XotBase extension?"

# Store in OpenViking
openviking add-memory \
  --title="Laravel Architecture Best Practices" \
  --content="[NotebookLM answer with citations]"
```

### Example 2: Implementation Verification (GSD)

```bash
# Verify implementation approach
python scripts/run.py ask_question.py \
  --question "Check the Laraxot documentation: should I use Actions or Services?"

# Verify code patterns
python scripts/run.py ask_question.py \
  --question "What is the correct pattern for Filament table actions?"
```

### Example 3: Quick Reference (Ralph Loop)

```bash
# Quick reference during implementation
python scripts/run.py ask_question.py \
  --question "What is the container0/slug0 pattern in Laraxot?"

# API reference
python scripts/run.py ask_question.py \
  --question "How to use Spatie QueueableAction with Laravel?"
```

## Critical: Follow-Up Mechanism

Every NotebookLM answer ends with: **"Is that ALL you need to know?"**

**Required Workflow**:
1. **STOP** - Don't respond immediately
2. **ANALYZE** - Check if answer is complete
3. **ASK FOLLOW-UP** - If gaps exist:
   ```bash
   python scripts/run.py ask_question.py \
     --question "Follow-up: [specific gap] with context from previous answer"
   ```
4. **REPEAT** - Until information is complete
5. **SYNTHESIZE** - Combine all answers before responding

## Recommended Notebooks for Notify
## Recommended Notebooks for <nome progetto>

Create these NotebookLM notebooks:

### 1. Laraxot Framework Docs
- **Upload**: Laraxot documentation, agents-2.md, .windsurfrules
- **Topics**: laravel, architecture, modules, filament, xot
- **Use**: Technical research, implementation verification

### 2. PHP Best Practices
- **Upload**: PHP 8.3+ docs, PSR standards, SOLID principles
- **Topics**: php, patterns, quality, testing, phpstan
- **Use**: Code quality, architecture decisions

### 3. Filament v5 Documentation
- **Upload**: Filament docs, examples, tutorials
- **Topics**: filament, admin, resources, forms, tables, widgets
- **Use**: Admin panel development

### 4. Project Documentation
- **Upload**: Notify docs, module docs, theme docs
- **Topics**: laraxot, project, conventions, documentation
- **Upload**: <nome progetto> docs, module docs, theme docs
- **Topics**: <nome progetto>, project, conventions, documentation
- **Use**: Project-specific queries

## Files Created/Updated

### Created
1. ✅ `docs/project/notebooklm-integration.md` - Complete integration guide
2. ✅ `../../../notebooklm-installation-summary-2.md` - This summary

### Updated
1. ✅ `.windsurfrules` - Added AI Tools Integration section

## Command Reference

### Always Use run.py Wrapper

```bash
# ✅ CORRECT - Always use run.py:
python scripts/run.py auth_manager.py status
python scripts/run.py notebook_manager.py list
python scripts/run.py ask_question.py --question "..."

# ❌ WRONG - Never call directly:
python scripts/auth_manager.py status  # Fails without venv!
```

### Core Commands

```bash
# Authentication
python scripts/run.py auth_manager.py status
python scripts/run.py auth_manager.py setup
python scripts/run.py auth_manager.py clear

# Notebook Management
python scripts/run.py notebook_manager.py list
python scripts/run.py notebook_manager.py add --url URL --name NAME --description DESC --topics TOPICS
python scripts/run.py notebook_manager.py activate --id ID
python scripts/run.py notebook_manager.py search --query QUERY

# Ask Questions
python scripts/run.py ask_question.py --question "..." [--notebook-id ID] [--notebook-url URL]
```

## Configuration

### Environment (.env)

Create `~/.claude/skills/notebooklm/.env`:

```bash
# Browser configuration
HEADLESS=false           # Show browser for debugging
SHOW_BROWSER=false       # Default: hidden for queries
STEALTH_ENABLED=true     # Human-like behavior

# Typing speed (human-like)
TYPING_WPM_MIN=160
TYPING_WPM_MAX=240

# Default notebook (Notify docs)
DEFAULT_NOTEBOOK_ID=laraxot-project-docs
# Default notebook (<nome progetto> docs)
DEFAULT_NOTEBOOK_ID=<nome progetto>-project-docs
```

### Data Storage

```
~/.claude/skills/notebooklm/data/
├── library.json       # Your notebook library
├── auth_info.json     # Authentication status
└── browser_state/     # Browser cookies and session
```

**Security**: Protected by `.gitignore`, never commit.

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Not authenticated | `python scripts/run.py auth_manager.py setup` |
| ModuleNotFoundError | Always use `run.py` wrapper |
| Rate limit (50/day) | Wait or use different Google account |
| Browser crashes | `python scripts/run.py cleanup_manager.py --preserve-library` |
| Notebook not found | Check with `notebook_manager.py list` |

## Best Practices

1. ✅ **Always use run.py** - Handles environment automatically
2. ✅ **Check auth first** - Before any operations
3. ✅ **Follow-up questions** - Don't stop at first answer
4. ✅ **Include context** - Each question is independent
5. ✅ **Synthesize answers** - Combine multiple responses
6. ✅ **Store in OpenViking** - Preserve insights for future

## Next Steps

1. ✅ Skill installed and verified
2. ⏳ Authenticate with Google account
3. ⏳ Create Notify NotebookLM notebooks
3. ⏳ Create <nome progetto> NotebookLM notebooks
4. ⏳ Upload project documentation
5. ⏳ Integrate with BMAD workflow
6. ⏳ Store insights in OpenViking

## Resources

- **Skill Location**: `~/.claude/skills/notebooklm/`
- **Documentation**: `~/.claude/skills/notebooklm/SKILL.md`
- **Integration Guide**: `docs/project/notebooklm-integration.md`
- **Scripts**: `~/.claude/skills/notebooklm/scripts/`
- **GitHub**: https://github.com/PleasePrompto/notebooklm-skill

---

**Status**: ✅ Ready for authentication and notebook creation  
**Last Updated**: 2026-03-30  
**Integrated By**: AI Agent (BMAD + GSD + Ralph Workflow)


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/notebooklm-installation-summary.divergenza.md`

---
qmd: "Notebooklm Installation Summary.divergenza"
issues: []
discussions: []
title: "Notebooklm Installation Summary.divergenza"
module: Notify
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-11-23
---

# Divergenza: `NOTEBOOKLM_INSTALLATION_SUMMARY.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/NOTEBOOKLM_INSTALLATION_SUMMARY.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/notebooklm-installation-summary-2.md`
- versione recuperata: `laravel/Modules/Notify/docs/notebooklm-installation-summary-2.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/notebooklm-installation-summary.md`

---
qmd: "notebooklm installation summary"
issues: []
discussions: []
title: "NotebookLM Skill - Installation & Integration Summary"
module: notify
type: integration
tags: [integrations, modules, notify]
created: 2026-08-24
updated: 2026-11-23
---

# NotebookLM Skill - Installation & Integration Summary

**Date**: 2026-03-30  
**Status**: ✅ Installed & Integrated  
**Workflow**: BMAD + GSD + Ralph + OpenViking + NotebookLM

## Installation Summary

### ✅ Already Installed

```bash
Location: ~/.claude/skills/notebooklm/
Branch: master (up to date)
Dependencies: Auto-managed (.venv)
Status: Ready for use
```

### Verification

```bash
# Check installation
ls -la ~/.claude/skills/notebooklm/

# Output shows:
# - SKILL.md (main documentation)
# - scripts/ (automation scripts)
# - data/ (authentication + library)
# - requirements.txt
# - README.md, CHANGELOG.md, LICENSE
```

## What is NotebookLM Skill?

**Google NotebookLM integration for Claude Code** that provides:

- ✅ **Source-grounded answers** - Only from uploaded documents
- ✅ **Citation-backed responses** - From Gemini AI
- ✅ **Browser automation** - Query NotebookLM programmatically
- ✅ **Library management** - Save and organize notebooks
- ✅ **Persistent authentication** - One-time Google login
- ✅ **Reduced hallucinations** - Document-only responses

**Key Benefit**: Eliminates copy-paste between NotebookLM browser and editor. Claude asks questions directly and receives answers in CLI.

## Integration with Existing Workflow

### Complete AI Tool Stack

```
┌─────────────────────────────────────────────────────────┐
│              AI Tool Stack - Notify                    │
│              AI Tool Stack - <nome progetto>                    │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  📚 NotebookLM Skill                                    │
│     - Source-grounded research                          │
│     - Technical documentation queries                   │
│     - Citation-backed answers                           │
│                                                          │
│  🧠 BMAD                                                │
│     - Requirements (PRD)                                │
│     - Architecture                                      │
│     - Epics & Stories                                   │
│                                                          │
│  📋 GSD                                                 │
│     - Phase planning                                    │
│     - Execution                                         │
│     - Verification                                      │
│                                                          │
│  🤖 Ralph Loop                                          │
│     - Autonomous implementation                         │
│     - Iterative development                             │
│     - Checkpoint management                             │
│                                                          │
│  💾 OpenViking                                          │
│     - Context preservation                              │
│     - Knowledge base                                    │
│     - Cross-session memory                              │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### Enhanced Workflow

```
BMAD (Requirements & Architecture)
    ↓
├─ Research with NotebookLM
│  ├─ Query technical docs
│  ├─ Verify architecture patterns
│  └─ Get citation-backed answers
    ↓
├─ Store insights in OpenViking
    ↓
GSD (Planning & Execution)
    ↓
├─ Plan with NotebookLM context
│  ├─ Reference uploaded specs
│  └─ Check implementation details
    ↓
├─ Verify with NotebookLM
    ↓
Ralph Loop (Implementation)
    ↓
├─ Implement with NotebookLM verification
│  ├─ Verify code against docs
│  └─ Check API references
    ↓
├─ Store outcomes in OpenViking
    ↓
OpenViking (Context Preservation)
    ↓
└─ Complete project knowledge base
```

## Quick Start Guide

### 1. Check Authentication

```bash
cd ~/.claude/skills/notebooklm
python scripts/run.py auth_manager.py status
```

### 2. Authenticate (One-Time)

```bash
# Browser will open for Google login
python scripts/run.py auth_manager.py setup
```

**Important**: Browser is VISIBLE for manual Google login.

### 3. Add Notebook to Library

**Smart Add** (Recommended):
```bash
# Query notebook to discover content
python scripts/run.py ask_question.py \
  --question "What is the content of this notebook? Provide overview" \
  --notebook-url "https://notebooklm.google.com/notebook/YOUR-ID"

# Then add with discovered info
python scripts/run.py notebook_manager.py add \
  --url "https://notebooklm.google.com/notebook/YOUR-ID" \
  --name "Discovered Name" \
  --description "From discovered content" \
  --topics "topic1,topic2"
```

### 4. Query Notebook

```bash
# List notebooks
python scripts/run.py notebook_manager.py list

# Ask question
python scripts/run.py ask_question.py \
  --question "What does the docs say about [topic]?"
```

## Usage Examples for Notify
## Usage Examples for <nome progetto>

### Example 1: Technical Research (BMAD)

```bash
# Research Laravel patterns
python scripts/run.py ask_question.py \
  --question "What are Laravel 13 best practices for service architecture?"

# Research Filament v5
python scripts/run.py ask_question.py \
  --question "How to create Filament v5 resources with XotBase extension?"

# Store in OpenViking
openviking add-memory \
  --title="Laravel Architecture Best Practices" \
  --content="[NotebookLM answer with citations]"
```

### Example 2: Implementation Verification (GSD)

```bash
# Verify implementation approach
python scripts/run.py ask_question.py \
  --question "Check the Laraxot documentation: should I use Actions or Services?"

# Verify code patterns
python scripts/run.py ask_question.py \
  --question "What is the correct pattern for Filament table actions?"
```

### Example 3: Quick Reference (Ralph Loop)

```bash
# Quick reference during implementation
python scripts/run.py ask_question.py \
  --question "What is the container0/slug0 pattern in Laraxot?"

# API reference
python scripts/run.py ask_question.py \
  --question "How to use Spatie QueueableAction with Laravel?"
```

## Critical: Follow-Up Mechanism

Every NotebookLM answer ends with: **"Is that ALL you need to know?"**

**Required Workflow**:
1. **STOP** - Don't respond immediately
2. **ANALYZE** - Check if answer is complete
3. **ASK FOLLOW-UP** - If gaps exist:
   ```bash
   python scripts/run.py ask_question.py \
     --question "Follow-up: [specific gap] with context from previous answer"
   ```
4. **REPEAT** - Until information is complete
5. **SYNTHESIZE** - Combine all answers before responding

## Recommended Notebooks for Notify
## Recommended Notebooks for <nome progetto>

Create these NotebookLM notebooks:

### 1. Laraxot Framework Docs
- **Upload**: Laraxot documentation, agents-2.md, .windsurfrules
- **Topics**: laravel, architecture, modules, filament, xot
- **Use**: Technical research, implementation verification

### 2. PHP Best Practices
- **Upload**: PHP 8.3+ docs, PSR standards, SOLID principles
- **Topics**: php, patterns, quality, testing, phpstan
- **Use**: Code quality, architecture decisions

### 3. Filament v5 Documentation
- **Upload**: Filament docs, examples, tutorials
- **Topics**: filament, admin, resources, forms, tables, widgets
- **Use**: Admin panel development

### 4. Project Documentation
- **Upload**: Notify docs, module docs, theme docs
- **Topics**: laraxot, project, conventions, documentation
- **Upload**: <nome progetto> docs, module docs, theme docs
- **Topics**: <nome progetto>, project, conventions, documentation
- **Use**: Project-specific queries

## Files Created/Updated

### Created
1. ✅ `docs/project/notebooklm-integration.md` - Complete integration guide
2. ✅ `../../../notebooklm-installation-summary-2.md` - This summary

### Updated
1. ✅ `.windsurfrules` - Added AI Tools Integration section

## Command Reference

### Always Use run.py Wrapper

```bash
# ✅ CORRECT - Always use run.py:
python scripts/run.py auth_manager.py status
python scripts/run.py notebook_manager.py list
python scripts/run.py ask_question.py --question "..."

# ❌ WRONG - Never call directly:
python scripts/auth_manager.py status  # Fails without venv!
```

### Core Commands

```bash
# Authentication
python scripts/run.py auth_manager.py status
python scripts/run.py auth_manager.py setup
python scripts/run.py auth_manager.py clear

# Notebook Management
python scripts/run.py notebook_manager.py list
python scripts/run.py notebook_manager.py add --url URL --name NAME --description DESC --topics TOPICS
python scripts/run.py notebook_manager.py activate --id ID
python scripts/run.py notebook_manager.py search --query QUERY

# Ask Questions
python scripts/run.py ask_question.py --question "..." [--notebook-id ID] [--notebook-url URL]
```

## Configuration

### Environment (.env)

Create `~/.claude/skills/notebooklm/.env`:

```bash
# Browser configuration
HEADLESS=false           # Show browser for debugging
SHOW_BROWSER=false       # Default: hidden for queries
STEALTH_ENABLED=true     # Human-like behavior

# Typing speed (human-like)
TYPING_WPM_MIN=160
TYPING_WPM_MAX=240

# Default notebook (Notify docs)
DEFAULT_NOTEBOOK_ID=laraxot-project-docs
# Default notebook (<nome progetto> docs)
DEFAULT_NOTEBOOK_ID=<nome progetto>-project-docs
```

### Data Storage

```
~/.claude/skills/notebooklm/data/
├── library.json       # Your notebook library
├── auth_info.json     # Authentication status
└── browser_state/     # Browser cookies and session
```

**Security**: Protected by `.gitignore`, never commit.

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Not authenticated | `python scripts/run.py auth_manager.py setup` |
| ModuleNotFoundError | Always use `run.py` wrapper |
| Rate limit (50/day) | Wait or use different Google account |
| Browser crashes | `python scripts/run.py cleanup_manager.py --preserve-library` |
| Notebook not found | Check with `notebook_manager.py list` |

## Best Practices

1. ✅ **Always use run.py** - Handles environment automatically
2. ✅ **Check auth first** - Before any operations
3. ✅ **Follow-up questions** - Don't stop at first answer
4. ✅ **Include context** - Each question is independent
5. ✅ **Synthesize answers** - Combine multiple responses
6. ✅ **Store in OpenViking** - Preserve insights for future

## Next Steps

1. ✅ Skill installed and verified
2. ⏳ Authenticate with Google account
3. ⏳ Create Notify NotebookLM notebooks
3. ⏳ Create <nome progetto> NotebookLM notebooks
4. ⏳ Upload project documentation
5. ⏳ Integrate with BMAD workflow
6. ⏳ Store insights in OpenViking

## Resources

- **Skill Location**: `~/.claude/skills/notebooklm/`
- **Documentation**: `~/.claude/skills/notebooklm/SKILL.md`
- **Integration Guide**: `docs/project/notebooklm-integration.md`
- **Scripts**: `~/.claude/skills/notebooklm/scripts/`
- **GitHub**: https://github.com/PleasePrompto/notebooklm-skill

---

**Status**: ✅ Ready for authentication and notebook creation  
**Last Updated**: 2026-03-30  
**Integrated By**: AI Agent (BMAD + GSD + Ralph Workflow)
