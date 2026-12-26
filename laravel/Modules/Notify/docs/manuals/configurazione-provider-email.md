---
title: "Manuale — Configurare i provider email (Resend, Mailtrap, Mailgun, Postmark, Amazon SES, Mailjet, SMTP)"
type: user-manual
module: Notify
status: active
created: 2026-12-11
updated: 2026-12-11
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/426"
related:
  - ../adr/0007-mailer-env-names-from-official-docs.md
  - ../adr/0006-test-cluster-sends-synchronously-from-enums.md
  - ../email/mailjet.md
---

# Configurare i provider email

Questa guida spiega come collegare l'applicazione a un servizio di invio email e come verificare che funzioni.

## Regola d'oro: il nome della variabile si copia dalla documentazione ufficiale

Il nome di una variabile `.env` si copia dalla **documentazione ufficiale del provider**. Non va dedotto da un file di config né scritto a memoria.

Un esempio vero (#426): il nome ufficiale per Resend è `RESEND_API_KEY`. Il vecchio `config/services.php` leggeva `RESEND_KEY`. La diagnostica ha segnalato come mancante una chiave che nel `.env` c'era già, con il nome giusto.

| Provider | Variabili `.env` ufficiali | Fonte ufficiale | Letta da |
|---|---|---|---|
| Resend | `RESEND_API_KEY` | [Resend – Laravel](https://resend.com/docs/send-with-laravel), [Laravel 12 Mail](https://laravel.com/docs/12.x/mail#resend-driver) | `config/services.php` → `services.resend.key` |
| Mailtrap | `MAILTRAP_API_KEY`, `MAILTRAP_HOST`, `MAILTRAP_SANDBOX_ID` (solo sandbox) | [railsware/mailtrap-php – Laravel bridge](https://github.com/railsware/mailtrap-php/blob/main/src/Bridge/Laravel/README.md) | config del bridge → `services.mailtrap-sdk.*` |
| Mailgun | `MAILGUN_DOMAIN`, `MAILGUN_SECRET`, `MAILGUN_ENDPOINT` | [Laravel 12 Mail](https://laravel.com/docs/12.x/mail#mailgun-driver), [Mailgun – Authentication](https://documentation.mailgun.com/docs/mailgun/api-reference/authentication) | `config/services.php` → `services.mailgun.*` |
| Postmark | `POSTMARK_API_KEY`, `POSTMARK_MESSAGE_STREAM_ID` (opzionale) | [Laravel 12 Mail](https://laravel.com/docs/12.x/mail#postmark-driver), [Postmark – API tokens](https://postmarkapp.com/support/article/1008-what-are-the-account-and-server-api-tokens) | `config/services.php` → `services.postmark.key` |
| Amazon SES | `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_SESSION_TOKEN` (opzionale) | [Laravel 12 Mail](https://laravel.com/docs/12.x/mail#ses-driver) | `config/services.php` → `services.ses.*` |
| Mailjet | `MJ_APIKEY_PUBLIC`, `MJ_APIKEY_PRIVATE` | [mailjet/mailjet-apiv3-php](https://github.com/mailjet/mailjet-apiv3-php) | `config/services.php` → `services.mailjet.*` |
| SMTP | `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME` | [Laravel 12 Mail](https://laravel.com/docs/12.x/mail#configuration) | `config/mail.php` → `mail.mailers.smtp.*` |

Nomi legacy ancora accettati come ripiego: `RESEND_KEY`, `POSTMARK_TOKEN` e `MAILJET_APIKEY_PUBLIC`/`MAILJET_APIKEY_PRIVATE`. Nei `.env` nuovi usa solo i nomi ufficiali.

L'elenco qui sopra coincide con `MailerEnum::requirements()`. Il test `ConfigReadsOfficialMailerEnvTest` fallisce se un nome cambia in un punto solo.

## Procedura comune

1. Nel pannello del provider crea la chiave API. Se il provider lo permette, scegli un permesso di solo invio.
2. Verifica il dominio del mittente con i record DNS (SPF/DKIM) che ti dà il provider. Il dominio di `MAIL_FROM_ADDRESS` deve essere quello verificato.
3. Scrivi nel `.env` le variabili della tabella e imposta `MAIL_MAILER=<nome del mailer>` (`resend`, `mailtrap`, `mailgun`, `postmark`, `ses`, `mailjet`, `smtp`).
4. **In produzione la config è in cache**: dopo aver modificato il `.env` esegui `php artisan config:cache`, altrimenti l'applicazione continua a usare i valori vecchi. Non usare `config:clear` da solo: lascia l'app senza cache fino al prossimo deploy.
5. Fai la prova da **Notify → Test → Send Email** (`/notify/admin/test/send-email`):
   - scegli il mailer e un template, poi invia;
   - la pagina invia in modo sincrono e mostra il Message-ID oppure l'errore vero del provider;
   - nella select, i mailer a cui manca qualcosa hanno l'etichetta «— non configurato»;
   - il riquadro «Configurazione email» elenca le variabili `.env` mancanti, con il loro nome ufficiale.

## Resend

![Resend: guida ufficiale Laravel con RESEND_API_KEY](assets/provider-email/resend-laravel.png)

1. Su [resend.com/api-keys](https://resend.com/api-keys) clicca **Create API Key**:
   - assegna un nome (massimo 50 caratteri);
   - scegli il permesso **Sending access** (consigliato) e, se vuoi, limita la chiave a un dominio.
2. La chiave inizia con `re_` e **si vede una volta sola**: copiala subito.
3. Su [resend.com/domains](https://resend.com/domains) usa **Add Domain**:
   - scegli la regione e copia i record DNS dalla scheda **Records** (TXT e MX o CNAME), esattamente come sono;
   - con Cloudflare disattiva il proxy, cioè la nuvola arancione, sui CNAME;
   - la verifica di solito arriva entro 15 minuti, ma può richiedere fino a 72 ore;
   - dopo la verifica aggiungi un record DMARC.
4. Configura il `.env`:

```dotenv
MAIL_MAILER=resend
RESEND_API_KEY=re_xxxxxxxxx
MAIL_FROM_ADDRESS=noreply@tuodominio.it
MAIL_FROM_NAME="${APP_NAME}"
```

![Resend: gestione delle API key](assets/provider-email/resend-api-keys.png)
![Resend: domini verificati](assets/provider-email/resend-domains.png)

**Errori tipici**
- `403 domain mismatch`: il `from` non appartiene a un dominio verificato. Se hai verificato solo un sottodominio, il mittente deve essere su quel sottodominio.
- «manca nel .env RESEND_API_KEY» con la chiave già nel `.env`: la config in cache è vecchia (passo 4 della procedura comune).

## Mailtrap

![Mailtrap: README ufficiale del bridge Laravel](assets/provider-email/mailtrap-laravel.png)

Mailtrap offre due prodotti, e l'host scelto decide quale usi:

| Uso | `MAILTRAP_HOST` | Note |
|---|---|---|
| Invio reale (transazionale) | `send.api.mailtrap.io` (predefinito) | dominio verificato in *Sending Domains* |
| Invio reale (bulk) | `bulk.api.mailtrap.io` | |
| Prove: le email restano nella inbox Mailtrap | `sandbox.api.mailtrap.io` | serve anche `MAILTRAP_SANDBOX_ID` |

```dotenv
MAIL_MAILER=mailtrap
MAILTRAP_HOST=send.api.mailtrap.io
MAILTRAP_API_KEY=xxxxxxxxxxxxxxxx
```

Attenzione: gli esempi ufficiali scrivono `MAIL_MAILER="mailtrap-sdk"`. In questo progetto quello è il nome del *transport*, mentre il *mailer* in `config/mail.php` si chiama `mailtrap`. Quindi si usa `MAIL_MAILER=mailtrap`.

## Mailgun

![Mailgun: autenticazione e API key](assets/provider-email/mailgun-docs.png)

1. In Mailgun apri **Account Settings → API Keys**:
   - la *Private API key* vale per tutti i domini;
   - una *Domain Sending Key* può solo inviare per un dominio ed è quella consigliata.
2. Verifica il dominio di invio in Mailgun e copiane il nome esatto in `MAILGUN_DOMAIN`, ad esempio `mg.tuodominio.it`.
3. Se l'account è nella regione europea, imposta l'endpoint EU:

```dotenv
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=mg.tuodominio.it
MAILGUN_SECRET=xxxxxxxxxxxxxxxx
MAILGUN_ENDPOINT=api.eu.mailgun.net
```

Serve il pacchetto `symfony/mailgun-mailer`, già installato.

## Postmark

![Postmark: Account e Server API token](assets/provider-email/postmark-tokens.png)

1. Su Postmark apri **Servers → il tuo server → API Tokens**. Usa il **Server API token**, non l'Account API token.
2. Verifica il dominio o la *Sender Signature* del mittente.

```dotenv
MAIL_MAILER=postmark
POSTMARK_API_KEY=xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
# opzionale: POSTMARK_MESSAGE_STREAM_ID=outbound
```

## Amazon SES

![Laravel 12: prerequisiti dei driver mail](assets/provider-email/laravel-mail.png)

```dotenv
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=AKIA...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=eu-west-1
```

Requisiti:
- l'utente IAM deve avere il permesso `ses:SendRawEmail`;
- dominio o indirizzo verificati in SES, nella stessa regione;
- se l'account è in *sandbox*, SES consegna solo a destinatari verificati.

## Mailjet

![Mailjet: SDK ufficiale con MJ_APIKEY_PUBLIC e MJ_APIKEY_PRIVATE](assets/provider-email/mailjet-sdk.png)

Le chiavi sono in [app.mailjet.com/account/apikeys](https://app.mailjet.com/account/apikeys):

```dotenv
MAIL_MAILER=mailjet
MJ_APIKEY_PUBLIC=...
MJ_APIKEY_PRIVATE=...
```

Webhook, sandbox e schema `api|smtp` sono spiegati in [docs/email/mailjet.md](../wiki/reference/raccolta-funzionalita.md#mailjet-5fa4c65a6d).

## SMTP e prove al volo

- `MAIL_MAILER=smtp`, con `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` e `MAIL_SCHEME` (`smtp` o `smtps`).
- Per provare un server prima di scriverlo nel `.env`, in **Send Email** scegli il mailer **SMTP personalizzato** e inserisci i parametri. La password non viene salvata.

## Sugli screenshot

Gli screenshot vengono dalle pagine **pubbliche e ufficiali** di ciascun provider e sono stati acquisiti il 2026-12-11 con Chrome headless. Mostrano i nomi ufficiali delle variabili, che sono la fonte di questa guida.

Non ci sono screenshot delle dashboard: richiedono il login all'account del provider. Non c'è nemmeno la pagina **Send Email**: il pannello Notify richiede l'autenticazione a due fattori, che non va aggirata. Per aggiungerli, salvali in `assets/provider-email/` con un nome che dica cosa mostrano, ad esempio `send-email-page.png`, e collegali qui.
