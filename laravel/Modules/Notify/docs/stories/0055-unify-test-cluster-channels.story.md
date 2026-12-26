---
title: "STORY — Cluster Test: Send Email e Send Sms unici, MailerEnum con Mailtrap, SMS sincroni"
type: story
status: done
date: 2026-12-11
module: Notify
decision-makers: Marco Sottana
qmd: "notify cluster test send email send sms MailerEnum SmsDriverEnum mailtrap custom smtp netfun redirect unificazione sincrono"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/424"
related:
  - ./0053-unify-test-email-pages.story.md
  - ../adr/0006-test-cluster-sends-synchronously-from-enums.md
  - ../contracts/send-mail-template-now-action.md
  - ../contracts/send-sms-now-action.md
  - ./0050-mailtrap-sdk-bridge-study.story.md
---

# Cluster Test: una pagina Send Email, una Send Sms, scelte da enum

## Context and Problem Statement

Dopo #423 la pagina email era unica ma si chiamava ancora `SendSpatieEmailPage`, `TestSmtpPage`
restava separata, gli SMS avevano due pagine (`SendSmsPage`, `SendNetfunSmsPage`) con lo stesso
falso «inviato» dovuto alla coda, e la select mailer elencava le chiavi di config: Mailtrap
mancava perche' `config/mail.php` non aveva il mailer `mailtrap` (story 0027 completata solo a
meta'). Come rendiamo il cluster Test coerente, tipizzato e capace di provare Mailtrap?

## Decision Drivers

- Richiesta utente: «Send Email» e «Send Sms» come uniche pagine; select mailer basata su enum, con Mailtrap.
- La pagina deve dire perche' un canale non funziona (chiavi mancanti, coda, cache).
- Una sola lista di driver SMS: la factory aveva una mappa propria, l'enum un solo case.

## Brainstorming (sintesi)

| Idea | Esito |
|---|---|
| Select dalle chiavi di `config('mail.mailers')` | scartata: non tipizzata, nasconde i mailer mancanti (Mailtrap) |
| `MailerEnum` + `missingConfiguration()` | **scelta**: il mailer mancante si vede, l'errore nomina le chiavi |
| Disabilitare le opzioni non configurate | scartata: l'utente non capirebbe perche'; meglio selezionabile + errore preciso |
| Test SMTP come pagina a parte | scartata: diventa il mailer `custom-smtp` con sezione condizionale |
| Mittente modificabile | **scelta**: Mailtrap richiede un dominio verificato |
| SMS da template o testo libero | **scelta**: `sms_template` del MailTemplate, come la produzione |
| Cancellare le pagine legacy | scartata (regola: niente cancellazioni): stub con trait `RedirectsToCanonicalPage` |
| Avviso «.env piu' recente della config cache» | **scelta**: e' la causa reale per cui Mailtrap risultava non configurato |
| `config:cache` da parte dell'agente | scartata: `.env` ha `MAIL_MAILER=resend` senza `RESEND_KEY` → romperebbe tutte le email |

## Considered Options

- Rinominare soltanto le pagine.
- **Enum come unica fonte + Action sincrone + pagine canoniche `SendEmail` / `SendSms`.**

## Decision Outcome

Scelta: **enum + Action sincrone + pagine canoniche** (ADR 0006).

- `config/mail.php`: mailer `mailtrap` (transport `mailtrap-sdk` di railsware/mailtrap-php) e `mailjet`.
- `MailerEnum`, `SmsDriverEnum` (7 driver, `actionClass()`); `SmsActionFactory` usa l'enum.
- `SendMailTemplateNowAction`: `MailerEnum`, SMTP personalizzato, mittente; `SendSmsNowAction` nuova.
- `SendEmail` e `SendSms` canoniche con callout di diagnostica; `SendSpatieEmailPage`,
  `SendEmailPage`, `SendAwsEmailPage`, `TestSmtpPage`, `SendSmsPage`, `SendNetfunSmsPage` → redirect.
- Traduzioni it/en (`mailer_enum`, `send_email`, `send_sms`).

### Consequences

- Buono: Mailtrap selezionabile e verificato dal vivo (invio accettato, Message-ID
  `941d6850-f575-11f1-0000-f11143f705dc`, config letta da `.env` senza cache).
- Buono: un provider in piu' = un case.
- Cattivo: finche' la config cache e' vecchia, in produzione Mailtrap risulta «non configurato».

## Confirmation

- Pest: suite Notify; nuovi `MailerEnumTest`, `SmsDriverEnumTest`, `SendSmsNowActionTest`,
  `TestClusterCanonicalPagesTest`; aggiornati `SendMailTemplateNowActionTest`,
  `TestSmtpPagePasswordNotPrefilledTest` (ora su `SendEmail`), `NotifyEnumsCoverageTest`.
- PHPStan sui file toccati: 0 errori.

## Aperti ([ATTESA-UMANO])

1. `.env`: `MAIL_MAILER=resend` ma `RESEND_KEY` assente. Scegliere `mailtrap` (verificato) o
   `smtp`, poi `php artisan config:cache`. Fino ad allora la cache usa `smtp`.
2. Queue worker in produzione (da #423).
3. Template con slug `-2` in `mail_templates`: dato sporco da rinominare.
4. Duplicato: `tests/Unit/Filament/TestSmtpPagePasswordNotPrefilledTest.php` e
   `tests/Unit/Filament/Pages/…` sono lo stesso test (pulizia da story dedicata).

## Seguito

Estesa a tutti i canali da [test-cluster-one-page-per-channel](0054-test-cluster-one-page-per-channel.story.md) (#425).
