---
title: "ADR — Il cluster Test ha una pagina per canale, invia in modo sincrono e sceglie mailer/driver da enum"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify cluster test sincrono MailerEnum SmsDriverEnum send email send sms mailtrap redirect pagine legacy"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/423"
  - "https://github.com/laraxot/base_techplanner_fila5/issues/424"
  - "https://github.com/laraxot/base_techplanner_fila5/issues/425"
---

# Il cluster Test: una pagina per canale, invio sincrono, mailer e driver da enum

## Context and Problem Statement

Il cluster `Test` di Notify serve a **provare e migliorare** i canali di consegna. Aveva sei
pagine email/SMS sovrapposte (`SendEmail`, `SendEmailPage`, `SendAwsEmailPage`,
`SendSpatieEmailPage`, `TestSmtpPage`, `SendSmsPage`, `SendNetfunSmsPage`), ognuna con un
proprio form e una propria lista di provider scritta a mano. Le pagine passavano da
notifiche `ShouldQueue`: senza queue worker l'invio restava in `jobs` e la pagina mostrava
comunque «successo» (#423). Il mailer `mailtrap` scelto in `.env` non esisteva in
`config/mail.php`. Come deve essere fatta una pagina di prova perche' dica la verita'?

## Decision Drivers

- Una prova deve mostrare l'esito reale (accettato dal server, o l'errore del trasporto).
- Una sola lista di mailer / driver SMS, tipizzata, condivisa da UI e codice di consegna.
- I contenuti passano da spatie/laravel-database-mail-templates (decisione di progetto).
- Gli URL esistenti (segnalibri, documentazione) non devono rompersi; nessun file cancellato.

## Considered Options

- Status quo: pagine separate, invio in coda, liste provider nei form.
- Avviare un worker e lasciare le pagine in coda: l'esito arriverebbe solo nei log.
- **Una pagina per canale (`SendEmail`, `SendSms`) con Action sincrone, `MailerEnum` e
  `SmsDriverEnum` come unica fonte, vecchie pagine ridotte a redirect.**

## La regola

**Un canale = una pagina `Send{Canale}` nel menu** (`SendEmail`, `SendSms`, `SendTelegram`,
`SendWhatsApp`, `SendSlack`, `SendPushNotification`). La pagina:

1. invia tramite un'Action sincrona (`Send*NowAction`), mai `->notify()` / `Notification::route()`;
2. sceglie provider/driver da un enum che e' anche la mappa delle Action (`actionClass()`);
3. mostra l'esito vero: risposta del provider o `Classe: messaggio` (trait `ReportsSendOutcome`);
4. ha un'icona di navigazione reale e diversa dagli altri canali.

Ogni altra classe nel cluster e' un redirect (`RedirectsToCanonicalPage`) alla pagina del suo canale.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Scelta: **pagina per canale + Action sincrone + enum**, perche' e' l'unica opzione in cui
la pagina riporta l'esito del provider e in cui aggiungere un mailer/driver e' un solo case.

- `MailerEnum` (`smtp`, `mailtrap`, `mailjet`, `mailgun`, `ses`, `postmark`, `resend`, `sendmail`,
  `log`, `custom-smtp`): `missingConfiguration()` elenca le variabili `.env` mancanti con il nome
  ufficiale del provider, mai i valori (ADR [0007](0007-mailer-env-names-from-official-docs.md));
  la select le segnala con «non configurato». `custom-smtp` sostituisce `TestSmtpPage`.
- `SmsDriverEnum` con tutti i driver e `actionClass()`: `SmsActionFactory` non ha piu' una
  mappa propria.
- `SendMailTemplateNowAction` / `SendSmsNowAction`: costruiscono il messaggio come la
  produzione (`RecordNotification::toMail()`, `SpatieEmail::buildSms()`) e lo inviano
  senza coda; le pagine mostrano `Classe: messaggio` in una notifica persistente.
- Le pagine legacy usano il trait `RedirectsToCanonicalPage`: fuori menu, slug invariato,
  redirect con il parametro preselezionato (`?mailer=ses`, `?mailer=custom-smtp`, `?driver=netfun`).
- Callout di diagnostica: mailer/driver di default, coda, job fermi, `.env` piu' recente
  della config in cache.
- Telegram e WhatsApp: `TelegramDriverEnum` (official, nutgram, botman) e `WhatsAppDriverEnum`
  (twilio, vonage, facebook, 360dialog) corrispondono alle Action esistenti; le factory
  risolvono da `actionClass()` e il default sta in `notify.<canale>.default`.
- Slack: `SendSlackNowAction` (Incoming Webhook o `chat.postMessage` con il bot token).
- Push: `SendFirebasePushNowAction` (FCM v1 via kreait), non la catena FCM legacy.
- `notify.sms.*` / `notify.whatsapp.*` sono esposti anche come `sms.*` / `whatsapp.*`
  (`MergesNotifyConfigFromEnv::mirrorChannelConfigToRoot`), le chiavi che le Action leggono.

### Consequences

- Buono, perche' l'utente vede subito se il messaggio e' partito e perche' no.
- Buono, perche' un nuovo provider si aggiunge in un case (config + label) e compare ovunque.
- Cattivo, perche' le pagine non provano il percorso *in coda*: quello dipende dal worker.
- Cattivo, perche' le classi legacy restano come stub (scelta: non cancellare file).

### Perche' la regola e' un test

Le copie (`SendTelegram`/`SendTelegramPage`, `SlackNotification`/`SlackNotificationPage`,
`SendPushNotification`/`...Page`, `SendFirebasePushNotificationPage`) sono sopravvissute perche'
nulla le vietava: una pagina vuota, una che diceva "inviata" senza inviare, enum con driver
senza Action e un test enum che non girava. Una regola solo scritta si dimentica: il test
`TestClusterCanonicalPagesTest` fallisce se una pagina nuova non e' ne' canonica ne' redirect.

### Confirmation

- `tests/Unit/Enums/MailerEnumTest.php` (ogni case esiste in `config/mail.php`, `mailtrap`
  usa `mailtrap-sdk`), `tests/Unit/Enums/SmsDriverEnumTest.php` (ogni driver → `SmsActionContract`).
- `tests/Feature/Actions/Mail/SendMailTemplateNowActionTest.php`,
  `tests/Feature/Actions/SMS/SendSmsNowActionTest.php` (sincrono, errori che risalgono).
- `tests/Unit/Architecture/TestClusterCanonicalPagesTest.php`: ogni pagina e' canonica o
  redirect fuori menu; le canoniche non accodano, mostrano l'errore, hanno icone reali e distinte.
- `tests/Unit/Enums/ChannelDriverEnumsMatchActionsTest.php`: enum ↔ Action in entrambe le
  direzioni per SMS, Telegram, WhatsApp; config `sms.*` letta dal modulo.
- `TestClusterAuthorizationTest.php` (solo super-admin).
