---
title: "ADR — I nomi .env dei provider email vengono dalla documentazione ufficiale"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify RESEND_API_KEY RESEND_KEY POSTMARK_API_KEY MJ_APIKEY_PUBLIC MAILGUN_SECRET MAILTRAP_API_KEY nomi env ufficiali provider email MailerEnum requirements"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/426"
related:
  - ./0006-test-cluster-sends-synchronously-from-enums.md
  - ../manuals/configurazione-provider-email.md
---

# I nomi `.env` dei provider email vengono dalla documentazione ufficiale

## Context and Problem Statement

L'agente ha detto all'utente che in produzione «manca `RESEND_KEY`». Era falso: il nome ufficiale è
`RESEND_API_KEY` ([Resend – Laravel](https://resend.com/docs/send-with-laravel),
[Laravel 12 Mail](https://laravel.com/docs/12.x/mail#resend-driver)), e nel `.env` c'era già.
L'errore è grave: porta a cambiare segreti e configurazione di produzione per un problema che non esiste.

Il nome era stato dedotto da `config/services.php`, rimasto allo scheletro di Laravel 11, e non
dalla documentazione del provider. Controllando gli altri provider sono emersi difetti dello stesso tipo:

- `services.php` leggeva `RESEND_KEY` e `POSTMARK_TOKEN`; non aveva `mailgun` né `mailjet`, quindi Mailjet non poteva inviare;
- il progetto aveva inventato `MAILJET_APIKEY_*`, mentre l'SDK ufficiale usa `MJ_APIKEY_PUBLIC` e `MJ_APIKEY_PRIVATE`;
- `MailerEnum` richiedeva `services.postmark.token`, mentre il transport Laravel accetta `token ?? key`: Postmark configurato risultava «non configurato»;
- la diagnostica nominava chiavi di config (`services.resend.key`), che non sono ciò che si scrive nel `.env`;
- il mailer `mailgun` mancava in `config/mail.php` e nell'enum, pur essendo pacchetto e credenziali presenti.

Come si evita che un nome sbagliato arrivi di nuovo all'utente?

## Decision Drivers

- Il nome giusto è quello che l'utente legge nel pannello del provider e nella sua documentazione.
- Una sola fonte nel codice per «cosa serve a questo mailer».
- Errore e diagnostica devono dire cosa scrivere nel `.env`, non come è fatta la config.
- Non rompere i `.env` esistenti che usano i nomi vecchi.

## Considered Options

1. Correggere solo `RESEND_KEY`.
2. **Nomi ufficiali in `MailerEnum::requirements()`, config allineata con fallback legacy, test che li lega.**
3. Accettare qualunque nome con alias multipli nell'enum.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Scelta l'opzione 2.

- `MailerEnum::requirements()`: variabile `.env` con nome ufficiale ⇒ chiavi di config che la leggono (ne basta una valorizzata).
  `missingConfiguration()` restituisce i nomi delle variabili, mai i valori.
- `config/services.php`: `env('RESEND_API_KEY', env('RESEND_KEY'))`, `env('POSTMARK_API_KEY', env('POSTMARK_TOKEN'))`,
  `env('MJ_APIKEY_PUBLIC', env('MAILJET_APIKEY_PUBLIC'))` e simili; aggiunti `mailgun` e `mailjet`.
- `config/mail.php` e `MailerEnum`: aggiunto `mailgun`.
- Messaggio di errore: `Mailer [x] non configurato: manca nel .env RESEND_API_KEY`.
- Manuale [configurazione-provider-email](../manuals/configurazione-provider-email.md): per ogni provider, il nome ufficiale con il link alla fonte e uno screenshot della pagina ufficiale.

### Regola per chi lavora sul modulo

Prima di scrivere o dire il nome di una variabile `.env`:

1. leggilo nella documentazione ufficiale del provider;
2. verifica che un file di config la legga con `env()`;
3. guarda nel `.env` (solo i nomi, mai i valori) se è già presente.

Se manca uno di questi tre passi, il nome non si comunica all'utente.

### Consequences

- Buono: la diagnostica dice esattamente cosa scrivere nel `.env`; Mailgun e Mailjet diventano usabili; i nomi vecchi continuano a funzionare.
- Cattivo: per un periodo coesistono nome ufficiale e nome legacy. Il manuale indica solo quello ufficiale.
- In produzione la config è in cache: le modifiche a `services.php` valgono dopo `php artisan config:cache`.

### Confirmation

- `tests/Unit/Config/ConfigReadsOfficialMailerEnvTest.php`:
  - ogni variabile di `requirements()` è letta da `env()` in `config/mail.php`, `config/services.php` o nella config del bridge Mailtrap;
  - i nomi ufficiali sono fissati per provider, con la fonte nel nome del dataset;
  - i fallback legacy restano.
- `tests/Unit/Enums/MailerEnumTest.php`:
  - Resend chiede `RESEND_API_KEY`;
  - Postmark è configurato con `key` oppure `token`;
  - nessun valore compare nei messaggi.
