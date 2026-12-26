---
title: "Notify — README BMAD e Panoramica del Modulo"
type: documentation
tags: [module, documentation, notify, docs, bmad]
module: Notify
status: draft
created: 2026-06-05
updated: 2026-12-24
qmd: "notify documentazione readme bmad modulo notify panoramica index email sms notifiche template"
issues:
  - "https://github.com/laraxot/module_notify_fila5/issues/56"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
related:
  - index.md
  - 00-index.md
  - purpose.md
  - ../index.md
  - ../architecture.md
  - ../wiki/index.md
  - ../llm-wiki/AGENTS.md
---

# Notify — README BMAD e panoramica del modulo

Questo file e' il README della cartella `docs/bmad/` del modulo **Notify**: e' sia
la porta d'ingresso del kit BMAD del modulo, sia la panoramica di cosa fa Notify
e di come si usa. La documentazione nuova va in `docs/bmad/`; le raccolte
storiche sotto `docs/` restano consultabili ma non si estendono (vedi
[index.md](./index.md)).

## Kit BMAD (canonico)

- [Indice BMAD](./index.md) — navigazione canonica e legacy
- [Indice BMAD esteso](./00-index.md) — purpose, audit, piano, story
- [Purpose del modulo](./purpose.md) — perche' Notify esiste, lo scopo in una frase
- [Architettura BMAD](./architecture/) — analisi PHPStan e stato del codice
- [PHPStan — situazione reale](./phpstan-real-situation.md)
- [PHPStan — uso](./architecture/phpstan-usage.md)
- [Coverage report](../wiki/reference/raccolta-storie-e-requisiti.md#diamond-coverage-report-adc9f17024)
- [Analisi duplicati](./readme-analisi-duplicati.md)
- [Stories](../stories/)
- [Raw / import](./raw/) — sorgenti curate, sola lettura
- [Screenshot](./screenshots/)
- [ECC](../ecc/00-index.md)
- [Wiki del modulo](../wiki/) · [LLM wiki e istruzioni agenti](../llm-wiki/AGENTS.md)

> I link a `bmad-planning.md`, `bmad-brainstorming.md`, `filament-blueprint.md`,
> `project-context.md` e `decision-log.md` sono stati rimossi il 2026-12-03:
> nessuno di quei file esiste nel repository (controprova: `ls docs/bmad/`). Il
> loro posto nel kit e' preso da `purpose.md`, `architecture/` e `stories/`.
> `docs/bmad/phpstan/` non esiste: la configurazione e lo stato di PHPStan sono
> in [phpstan-real-situation.md](./phpstan-real-situation.md) e in
> [architecture/](./architecture/).

## Panoramica

Il modulo **Notify** e' il sistema centrale per **email, notifiche, SMS e
comunicazioni** nel framework Laraxot. Supporta template dinamici, allegati
binari, multi-canale e integrazione con Spatie Laravel Mail Templates.

Documentazione generale del modulo: [docs/index.md](../index.md) ·
[architecture.md](../architecture.md) · [README del modulo](../../README.md).

## Funzionalita' principali

### 1. Sistema email con template su database

- Template email salvati su database (Spatie Mail Templates)
- Placeholder dinamici con Mustache
- Supporto HTML / Text / SMS
- Preview email nel pannello admin

### 2. Allegati email avanzati

- Allegati da **contenuto binario** (PDF generati al volo)
- Allegati da file esistenti su filesystem
- Allegati multipli
- Rilevamento automatico del MIME type

### 3. Notifiche multi-canale

- Email (SMTP, Mailgun, SES, ...)
- SMS (Netfun, Esendex, Twilio, ...)
- WhatsApp
- Telegram
- Push (Firebase)
- Notifiche su database

> **Verificato 2026-12-03** — i canali sopra sono quelli del *modulo*, non quelli
> di una singola notifica. `RecordNotification::via()` instrada solo `mail` e
> `SmsChannel` (`app/Notifications/RecordNotification.php:58-72`): per WhatsApp,
> Telegram e push esistono notifiche dedicate
> (`WhatsAppNotification`, `TelegramNotification`, `FirebaseAndroidNotification`).

### 4. Integrazione Filament

- Pannello admin per la gestione dei template
- Preview email in tempo reale
- Strumenti di test integrati

## Architettura

### Componenti chiave

Albero verificato il 2026-12-03 contro `laravel/Modules/Notify/app/`:

```
Modules/Notify/
├── app/
│   ├── Emails/
│   │   ├── SpatieEmail.php               # Email con allegati binari e da path
│   │   └── EmailDataEmail.php
│   │
│   ├── Notifications/
│   │   ├── RecordNotification.php        # Notifica generica per record Eloquent
│   │   ├── ThemeNotification.php
│   │   ├── GenericNotification.php
│   │   ├── EmailDataNotification.php
│   │   ├── SmsNotification.php
│   │   ├── WhatsAppNotification.php
│   │   ├── TelegramNotification.php
│   │   ├── FirebaseAndroidNotification.php
│   │   ├── TicketAssignedNotification.php
│   │   ├── TicketStatusChangedNotification.php
│   │   └── Channels/
│   │
│   ├── Datas/
│   │   ├── EmailData.php                 # DTO Email
│   │   ├── SmtpData.php                  # DTO configurazione SMTP
│   │   ├── SmsData.php                   # DTO SMS
│   │   ├── EmailAttachmentData.php       # DTO allegato
│   │   ├── AttachmentData.php
│   │   ├── RecordNotificationData.php
│   │   └── ...                           # 20+ DTO, incluso SMS/
│   │
│   ├── Actions/
│   │   ├── BuildMailMessageAction.php
│   │   ├── SendRecordNotificationAction.php
│   │   ├── SendNotificationAction.php
│   │   ├── SmtpMailSendAction.php
│   │   ├── NetfunSendAction.php
│   │   ├── EsendexSendAction.php
│   │   └── Mail/ · SMS/ · Push/ · Telegram/ · WhatsApp/ · NotifyTheme/
│   │
│   └── Channels/
│       ├── SmsChannel.php
│       ├── NetfunChannel.php
│       ├── TelegramChannel.php
│       └── WhatsAppChannel.php
│
└── docs/
    ├── index.md
    ├── bmad/                             # Kit BMAD — questa cartella
    ├── email-sending/
    ├── mail-templates/
    ├── wiki/ · llm-wiki/
    └── ...
```

> `SendSchedeNotification.php` era elencato qui ma **non esiste**: nessun file con
> quel nome e' presente in `laravel/Modules/`. Riferimento rimosso il 2026-12-03.
> Lo stesso albero elencava solo `SmsChannel` e `WhatsAppChannel` tra i canali:
> ne esistono quattro.

### Modelli principali

Verificati il 2026-12-03 contro `app/Models/`:

```php
Modules\Notify\Models\MailTemplate
Modules\Notify\Models\MailTemplateVersion
Modules\Notify\Models\MailTemplateLog
Modules\Notify\Models\EmailTemplate
Modules\Notify\Models\InboundEmail
Modules\Notify\Models\Notification
Modules\Notify\Models\NotificationLog
Modules\Notify\Models\NotificationType
Modules\Notify\Models\NotificationChannel
Modules\Notify\Models\NotificationTemplate
Modules\Notify\Models\NotificationTemplateVersion
Modules\Notify\Models\NotifyTheme
Modules\Notify\Models\NotifyThemeable
Modules\Notify\Models\Theme
Modules\Notify\Models\Contact
Modules\Notify\Models\TenantNotifiable
```

Base: `BaseModel`, `BasePivot`, `BaseMorphPivot`.

### Trait dei modelli

`Modules\Notify\Models\Traits\HasNotify` **non esiste**: se serve, va creato, non
documentato come presente. I trait realmente in `app/Models/Traits/`
(verificato 2026-12-03) sono:

```
HasContact
MailTemplateLogRelations
MailTemplateVersionRelations
NotificationLogRelations
NotificationTemplateMutators
NotificationTemplateVersionRelations
NotifyThemeMutators
NotifyThemeRelations
```

> La verifica precedente (2026-07-24) diceva «l'unico trait presente e'
> `HasContact.php`»: era vera a quella data, oggi i trait sono otto. Il punto su
> `HasNotify` resta valido.

## Quick start

### 1. Invio email semplice

```php
use Modules\Notify\Emails\SpatieEmail;
use Illuminate\Support\Facades\Mail;

$user = User::find(1);
$email = new SpatieEmail($user, 'welcome');

Mail::to('user@example.com')->send($email);
```

`SpatieEmail::__construct(Model $record, string $slug)` —
`app/Emails/SpatieEmail.php:48`.

### 2. Email con allegato PDF dinamico

```php
use Modules\Notify\Notifications\RecordNotification;
use Modules\Xot\Actions\Pdf\GetPdfContentByRecordAction;
use Illuminate\Support\Facades\Notification;

// Genera il PDF binario
$pdfContent = app(GetPdfContentByRecordAction::class)->execute($record);

// Prepara l'allegato
$attachments = [
    [
        'data' => $pdfContent,           // Contenuto binario PDF
        'as' => 'documento.pdf',         // Nome del file nell'email
        'mime' => 'application/pdf',     // MIME type
    ],
];

// Crea e invia la notifica
$notify = new RecordNotification($record, 'template-slug');
$notify = $notify->addAttachments($attachments);

Notification::route('mail', 'destinatario@example.com')->notify($notify);
```

### 3. Email con file esistente

```php
$attachments = [
    [
        'path' => storage_path('pdfs/contratto.pdf'),
        'as' => 'contratto.pdf',
        'mime' => 'application/pdf',
    ],
];

$email = new SpatieEmail($user, 'contract-template');
$email->addAttachments($attachments);

Mail::to($user->email)->send($email);
```

### 4. Notifica multi-canale

```php
use Modules\Notify\Notifications\RecordNotification;

$notify = new RecordNotification($record, 'multi-channel-template');

// Email + SMS
Notification::route('mail', 'user@example.com')
    ->route('sms', '+393331234567')
    ->notify($notify);
```

> **Verificato 2026-12-03** — l'esempio originale aggiungeva
> `->route('whatsapp', ...)`. Non ha effetto: `RecordNotification::via()`
> (`app/Notifications/RecordNotification.php:58-72`) restituisce `mail` e
> `SmsChannel::class`, e nient'altro, quindi la rotta WhatsApp viene ignorata.
> Per WhatsApp si usa `WhatsAppNotification` con `WhatsAppChannel`.

## Pattern e best practice

### Pattern 1: allegati binari (raccomandato)

**Quando usarlo**

- PDF generati dinamicamente
- File creati al volo
- Contenuti non salvati su filesystem

**Vantaggi**

- Nessun file temporaneo
- Prestazioni migliori
- Thread-safe
- Scalabilita'

```php
$attachments = [
    [
        'data' => $binaryContent,    // Contenuto binario
        'as' => 'filename.pdf',
        'mime' => 'application/pdf',
    ],
];
```

### Pattern 2: allegati da path

**Quando usarlo**

- File gia' presenti su filesystem
- PDF pre-generati e cachati
- Asset statici

```php
$attachments = [
    [
        'path' => storage_path('files/doc.pdf'),
        'as' => 'documento.pdf',
        'mime' => 'application/pdf',
    ],
];
```

`SpatieEmail::addAttachments()` prova prima `path` — e solo se il file esiste
davvero (`file_exists`) — poi ricade su `data`
(`app/Emails/SpatieEmail.php:246-271`). Se `mime` non c'e', viene dedotto
dall'estensione, e in ultima istanza e' `application/octet-stream`.

### Pattern 3: RecordNotification (raccomandato)

**Quando usarlo**

- Notifiche basate su record Eloquent
- Template dinamici da database
- Supporto multi-canale

```php
$notify = new RecordNotification($record, 'template-slug');
$notify = $notify->mergeData(['custom_var' => 'value']);
$notify = $notify->addAttachments($attachments);

Notification::route('mail', 'to@example.com')->notify($notify);
```

> Attenzione a una differenza fra i due `addAttachments()`:
> `RecordNotification::addAttachments()` **accumula**
> (`array_merge`, `app/Notifications/RecordNotification.php:178-182`), mentre
> `SpatieEmail::addAttachments()` **sostituisce** l'elenco precedente
> (`$this->customAttachments = $attachmentObjects`, `app/Emails/SpatieEmail.php:271`).
> Chiamarlo due volte su una `SpatieEmail` lascia solo gli allegati dell'ultima
> chiamata.

`RecordNotification::toMail()` delega tutto a `SpatieEmail` (pattern Zen
Delegation): la notifica e' un ponte, la risoluzione di template, placeholder e
layout sta nella mail.

## Testing

### Test email con allegati

```php
use Tests\TestCase;
use Modules\Notify\Emails\SpatieEmail;

class SpatieEmailTest extends TestCase
{
    /** @test */
    public function it_attaches_binary_pdf_content(): void
    {
        $pdfContent = '%PDF-1.4...'; // Mock binario

        $attachments = [
            [
                'data' => $pdfContent,
                'as' => 'test.pdf',
                'mime' => 'application/pdf',
            ],
        ];

        $email = new SpatieEmail($record, 'test-template');
        $email->addAttachments($attachments);

        $this->assertCount(1, $email->attachments());
    }
}
```

### Esecuzione

```bash
cd laravel

# Tutti i test del modulo
vendor/bin/pest --test-directory=Modules/Notify/tests Modules/Notify/tests

# Un singolo test
vendor/bin/pest --test-directory=Modules/Notify/tests Modules/Notify/tests --filter=RecordNotification
```

I due argomenti servono entrambi: `--test-directory=` dice a Pest dove fare il
bootstrap, il percorso come argomento limita la raccolta al modulo. La regola
completa e' in `docs/rules/eseguire-i-test-rule.md`.

## Troubleshooting

### L'email non arriva

**Checklist**

- [ ] Configurazione SMTP corretta (`.env`)
- [ ] Il template email esiste nel database
- [ ] Destinatario valido
- [ ] Allegati corretti (il path esiste, oppure `data` non e' vuoto)
- [ ] Log errori (`storage/logs/laravel.log`)

**Debug**

```bash
php artisan tinker
>>> Mail::raw('Test', fn($m) => $m->to('test@example.com'));
>>> Mail::failures();
```

### L'allegato non arriva

**Cause comuni**

- Array degli allegati malformato
- MIME type errato
- Contenuto binario corrotto
- Path del file inesistente — in questo caso `addAttachments()` ignora `path` in
  silenzio e, se non c'e' `data`, l'allegato scompare senza errore

**Verifica del formato**

```php
$attachments = [
    [
        'data' => $content,           // DEVE essere presente (oppure 'path')
        'as' => 'file.pdf',           // DEVE essere stringa
        'mime' => 'application/pdf',  // DEVE essere stringa
    ],
];
```

Approfondimento: [Email troubleshooting](../email-sending/email-troubleshooting.md).

## Performance

### Ottimizzazioni applicate

1. **Lazy template loading** — template caricati on-demand
2. **Queue support** — `RecordNotification` implementa `ShouldQueue`
   (`app/Notifications/RecordNotification.php:16`)
3. **Binary attachments** — nessun I/O su file per gli allegati dinamici
4. **Cache template** — template cachati in produzione

### Monitoring

```php
use Illuminate\Support\Facades\Log;

Log::channel('email')->info('Email sent', [
    'to' => $recipient,
    'template' => $slug,
    'attachments_count' => count($attachments),
]);
```

## Sicurezza

Controlli implementati:

- **Email validation** — validazione indirizzi email (Webmozart Assert)
- **MIME type validation** — validazione tipi file
- **File existence check** — controllo esistenza del path
- **Input sanitization** — sanitizzazione input utente
- **Rate limiting** — throttle sugli invii massivi

## Documentazione correlata

### Email

- [Email attachments usage](../email-sending/attachments-usage.md) — guida completa
  agli allegati (path e binary data)
- [Email troubleshooting](../email-sending/email-troubleshooting.md)
- [Spatie database mail templates](../spatie-database-mail-templates-2.md) —
  sistema template email su database
- [Email layouts best practices](../mail-templates/email-layouts-best-practices.md)
- [Indice mail templates](../mail-templates/index.md)

### Notifiche

- [Notification channels implementation](../notification-channels-implementation.md)
- [SendRecordNotificationAction (contratto)](../contracts/send-record-notification-action.md)

### SMS e WhatsApp

- [WhatsApp provider architecture](../whatsapp-provider-architecture-2.md)

### Moduli correlati

- [Xot — docs](../../../Xot/docs/) — core framework
- [Xot — PDF actions](../../../Xot/app/Actions/Pdf/) — `GetPdfContentByRecordAction::execute()`
  genera il PDF binario da un record (`Xot/app/Actions/Pdf/GetPdfContentByRecordAction.php:44`)
- [User — docs](../../../User/docs/) — integrazione utenti; vi stanno anche
  on-demand pattern, setup QMD, ottimizzazione performance e project structure

> I link a `Modules/Ptv/` (guida PDF+email e `SendMailByRecord`) sono stati
> rimossi il 2026-12-03: il modulo Ptv non esiste in questo progetto
> (controprova: `ls laravel/Modules/Ptv` → inesistente). Vivevano in
> `base_ptv_fila5`, da cui questa documentazione e' stata importata.

## Storia delle versioni della documentazione

Il changelog del modulo e' in [CHANGELOG.md](../CHANGELOG.md). Le due voci
seguenti esistono solo qui e sono conservate per non perderle:

- **v2.1.0 (2025-01-22)** — supporto allegati binari (campo `data`), conformita'
  PHPStan livello 10 dichiarata, documentazione aggiornata, fix tipizzazione
  `SpatieEmail`, fix validazione `RecordNotification`.
- **v2.0.0** — integrazione Spatie Mail Templates, supporto multi-canale,
  template su database.

Lo stato dichiarato al 2025-01-22 era «Production Ready, PHPStan level 10»; una
nota successiva (novembre 2025, fix PSR-4) parlava di versione 1.1 e del 95% di
copertura sulla business logic. Le due dichiarazioni non concordano e nessuna
delle due e' stata ri-verificata: lo stato attuale di PHPStan va letto in
[phpstan-real-situation.md](./phpstan-real-situation.md) e in
[architecture/](./architecture/), la copertura in
[diamond-coverage-report.md](../wiki/reference/raccolta-storie-e-requisiti.md#diamond-coverage-report-adc9f17024).

## Linee guida per questa documentazione

La documentazione del modulo deve essere:

- chiara e concisa;
- guidata da esempi;
- aggiornata insieme al codice;
- in Markdown (`.md`), con frontmatter YAML e nomi file senza date, secondo
  `docs/rules/convenzione-file-md-rule.md`.

## Contributors

- **Team Laraxot** — implementazione core
- **Modulo Xot** — generazione PDF
