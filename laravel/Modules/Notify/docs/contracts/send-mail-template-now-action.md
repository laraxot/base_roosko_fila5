---
title: "Contratto — SendMailTemplateNowAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\SendMailTemplateNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, spatie, mail-template, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendMailTemplateNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailTemplateNowAction.php`. Usata dalla pagina unica di prova email
del cluster Test (`SendEmail`). ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

## Input

- `Model $record`: modello i cui attributi riempiono i placeholder Mustache del template.
- `string $slug`: slug del `MailTemplate` (spatie/laravel-database-mail-templates).
- `string $recipient`: destinatario.
- `?MailerEnum $mailer`: mailer; `null` = `MailerEnum::fromDefault()` (`config('mail.default')`).
- `array<string, mixed> $data`: dati extra uniti ai placeholder.
- `array{host?, port?, username?, password?, encryption?} $smtp`: solo per `MailerEnum::CUSTOM_SMTP`.
- `?string $from`: mittente al posto di `config('mail.from')` (vuoto = config).

## Output

- `array{mailer: string, recipient: string, from: string|null, message_id: string|null}`: esito dell'invio accettato
  dal trasporto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILNOW-INV-1 | L'invio e' sincrono: nessun job in coda, anche se `RecordNotification` e' `ShouldQueue`. | NOTIFY-MAILNOW-INV-1 |
| NOTIFY-MAILNOW-INV-2 | Mailer non configurato → `InvalidArgumentException` con i **nomi ufficiali delle variabili `.env`** mancanti (`MailerEnum::missingConfiguration()`, es. `RESEND_API_KEY`), mai i valori (ADR 0007); default fuori da `MailerEnum` → `InvalidArgumentException`. | NOTIFY-MAILNOW-INV-2 |
| NOTIFY-MAILNOW-INV-3 | Destinatario vuoto → `InvalidArgumentException`. | NOTIFY-MAILNOW-INV-3 |
| NOTIFY-MAILNOW-INV-4 | Un errore del trasporto (SMTP 535, SES, ...) risale al chiamante, non viene inghiottito. | NOTIFY-MAILNOW-INV-4 |
| NOTIFY-MAILNOW-INV-5 | Il messaggio e' costruito da `RecordNotification::toMail()` (stesso codice del percorso di produzione). | — (sorgente: `execute()`) |
| NOTIFY-MAILNOW-INV-6 | `CUSTOM_SMTP`: host obbligatorio; il mailer `custom-smtp` e' registrato a runtime (`ssl` → `smtps`) e la password non e' salvata altrove. | NOTIFY-MAILNOW-INV-6 |
| NOTIFY-MAILNOW-INV-7 | `$from` non vuoto sostituisce il mittente di config. | NOTIFY-MAILNOW-INV-7 |

## Effetti collaterali

- Invio reale tramite il mailer scelto.
- Quelli di `SpatieEmail`: `MailTemplate::firstOrCreate()` per uno slug nuovo, `counter + 1`,
  aggiornamento della colonna `params`.

## Errori

- `InvalidArgumentException` (INV-2, INV-3); eccezioni del trasporto Symfony Mailer (INV-4).

## Non fa

- Non accoda e non ritenta: e' pensata per le prove, dove l'errore va mostrato subito.
- Non sostituisce `SendRecordNotificationAction`, che resta il percorso (in coda) di produzione.
