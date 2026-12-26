---
title: "STORY — Nomi .env ufficiali dei provider email e manuale di configurazione"
type: story
status: review
date: 2026-12-11
module: Notify
decision-makers: Marco Sottana
qmd: "notify RESEND_API_KEY RESEND_KEY errore nome env provider email manuale configurazione resend mailtrap mailgun postmark ses mailjet screenshot"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/426"
related:
  - ../adr/0007-mailer-env-names-from-official-docs.md
  - ../manuals/configurazione-provider-email.md
---

# Nomi `.env` ufficiali dei provider email e manuale di configurazione

## Context and Problem Statement

Nel resoconto di #425 l'agente ha scritto «`MAIL_MAILER=resend` senza `RESEND_KEY`». Il nome
ufficiale è `RESEND_API_KEY`, ed era già nel `.env`. Marco chiede di studiare le fonti ufficiali,
correggere, documentare la configurazione di ogni provider con screenshot reali e aggiornare gli ADR.

## Analisi della causa radice

1. Perché il nome era sbagliato? Era stato letto da `config/services.php` (`env('RESEND_KEY')`), non dalla documentazione Resend.
2. Perché la config aveva quel nome? È lo scheletro di Laravel 11; Laravel 12 e Resend usano `RESEND_API_KEY`.
3. Perché il controllo non è stato fatto? Nessuna regola diceva che il nome va verificato su doc ufficiale, config e `.env`, e `MailerEnum` parlava di chiavi di config invece che di variabili `.env`.
4. Perché nessuno lo ha smentito subito? L'agente non ha controllato il valore risolto. Sia la config fresca sia quella in cache (rigenerata alle 15:19, dopo il `.env` delle 15:17) contenevano `services.resend.key`, perché `config/local/techplanner/services.php` legge `RESEND_API_KEY`. Resend era configurato e la produzione funzionava.

## Stesso errore trovato altrove

| Dove | Difetto | Correzione |
|---|---|---|
| `config/services.php` | `RESEND_KEY`, `POSTMARK_TOKEN` | nomi ufficiali con fallback legacy |
| `config/services.php` | niente `mailgun` e `mailjet`: Mailjet non poteva inviare | blocchi aggiunti |
| Mailjet | `MAILJET_APIKEY_*` inventati; l'SDK ufficiale usa `MJ_APIKEY_*` | ufficiale + fallback; doc `email/mailjet.md` |
| `MailerEnum` Postmark | richiedeva `token`; Laravel accetta `token ?? key` | basta una delle due |
| `MailerEnum` / `config/mail.php` | niente `mailgun` | aggiunto |
| Diagnostica | nominava `services.resend.key` | nomina `RESEND_API_KEY` |
| Indice ADR | riga 0006 storpiata | riscritta |

## Decision Outcome

ADR [0007](../adr/0007-mailer-env-names-from-official-docs.md). Manuale
[configurazione-provider-email](../manuals/configurazione-provider-email.md).

## Confirmation

- Test Pest verdi: `ConfigReadsOfficialMailerEnvTest`, `MailerEnumTest`, `SendMailTemplateNowActionTest`, `MailjetTransportTest` e le integrazioni.
- Stato con la config fresca: smtp, mailtrap, mailgun, postmark e resend configurati; mancano `MJ_APIKEY_PUBLIC`, `MJ_APIKEY_PRIVATE` (Mailjet) e `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY` (SES).
- Screenshot: 8 pagine pubbliche ufficiali, acquisite il 2026-12-11 con Chrome headless. Ogni pagina è stata controllata nel DOM per la presenza del nome della variabile.

## Aperti

1. Screenshot di dashboard e della pagina Send Email: servono il login dell'utente e l'autenticazione a due fattori. Vanno fatti su una configurazione finta, perché il repository è pubblico.
2. La cache della config in produzione (15:19) non contiene ancora il mailer `mailgun` né i nomi `MJ_APIKEY_*`: valgono dopo il prossimo `php artisan config:cache`. Resend non ne ha bisogno (decisione di Marco).
3. Pagine help di Mailgun e Mailjet bloccate da un challenge Cloudflare in headless: al loro posto ci sono la documentazione API di Mailgun e il README dell'SDK Mailjet.
