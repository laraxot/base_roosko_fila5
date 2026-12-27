# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Notify"
type: index
module: Notify
status: active
tags: [contracts, actions, interfaces, notify]
created: 2026-11-18
updated: 2026-12-08
qmd: "notify contracts readme azioni invarianti pest group notifiche invio"
---

# Contratti del modulo Notify

Cosa promette la superficie pubblica di Notify: le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali,
e le interfacce (`app/Contracts`). In concreto: orchestrazione da template, webhook dei provider email (esiti Mailjet, posta
in arrivo), invio mail/SMS/push/Telegram/WhatsApp verso i gateway configurati, con dati personali dei destinatari (email,
telefono) e scrittura dello stato delle notifiche. Un contratto descrive una singola operazione pubblica e il suo comportamento
osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto.
Regola e governance: `Modules/Xot/docs/adr/0012-behavioral-contract-governance.md` e
`Modules/Xot/docs/adr/0011-contract-docblock-reference.md`; standard: `Modules/Xot/docs/contracts/README.md`.

Ogni invariante ha un ID stabile; il test Pest corrispondente usa lo stesso ID come group. Le Action usano
`NOTIFY-<OPERAZIONE>-INV-<N>`; il formato breve `NOTIFY-INV-N` resta nella tabella di [index](contracts-01.md).
La classe implementatrice contiene `@contract docs/contracts/<file>.md` (e `@see`); contratto, codice e test cambiano nello stesso commit.
Con un group Pest si lancia `vendor/bin/pest Modules/Notify/tests --group=<ID>`; una cella «— (non dimostrato)» nella colonna
Group Pest del contratto è debito dichiarato.

Quando leggerli: prima di chiamare, modificare o imitare una di queste Action, e prima di aggiungere un fornitore o un canale.
Le interfacce di `app/Contracts` (SMS, Telegram, WhatsApp, push) non hanno ancora un documento qui.

## Contratto di comportamento di un'Action

Un file per Action, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>` (es. `Modules\Notify\Actions\...`), e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con il marker `@contract docs/contracts/<file>.md`, quello verificato dai test; la
riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare. Chi cambia il comportamento aggiorna il
contratto nello stesso commit.

## Contratti

54 contratti, uno per Action referenziata da un docblock `@contract`. L'inventario completo con classe e invarianti
e' in [index.md](contracts-01.md). Riepilogo per area:

- **Orchestrazione e template** (11): `SendNotificationAction`, `SendNotificationToRecipientAction`, `NotificationManager`,
  `SendRecordNotificationAction`, `SendRecordsNotificationAction`, `SendAppointmentNotificationAction` (stub),
  `RenderNotificationTemplateStringAction`, `BuildMailMessageAction`, `DetermineSeasonalContentViewPathAction`,
  `NotifyTheme\Get`, `NotifyTheme\Attachment\Pdf`.
- **Mail** (11): [`HandleMailjetEventsAction`](contracts-01.md), `ProcessInboundMailAction`, `SendMailAction`, `TryMailAction`,
  `SendMailtrapMailAction`, `GetMailLayoutAction`, `CheckMailDnsAction`, `CreateMailjetTransportAction`,
  `SendDuocircleMailAction` (WIP), `TryDuocircleMailAction` (IMAP), `SmtpMailSendAction` (tombstone).
- **SMS** (15): dispatcher `SendSmsAction`, `FormatSmsMessageAction`, due `NormalizePhoneNumberAction`,
  provider Agile Telecom (alias + v1 + v2), Gammu, Netfun (due varianti), Esendex, Nexmo, Plivo, SMSFactor, Twilio.
- **Push** (10): `SendPushToAllUsers`/`ToDevice`/`ToDevices`/`ToPlatform`/`ToTopic`, `SendPushWithTargeting`
  (stub) e `SendPushWithTemplate`, `Schedule`/`SendScheduledPushNotification`, `LogSimulatedPushDelivery`.
- **Telegram** (3): `SendOfficialTelegramAction`, `SendBotmanTelegramAction`, `SendNutgramTelegramAction`.
- **WhatsApp** (4): `Send360dialogWhatsAppAction`, `SendFacebookWhatsAppAction`, `SendTwilioWhatsAppAction`,
  `SendVonageWhatsAppAction`.
- **Note**: [modelwithstatuscontract.md](contracts-01.md) — rinvio all'interfaccia di Xot
  `Modules\Xot\Contracts\ModelWithStatusContract`; `type: note`, non un contratto di comportamento.
- **Note sui trait** (non sono contratti di Action): [generic-notification-traits](contracts-01.md),
  [has-notification-rate-limiting](contracts-01.md), [has-notification-tracking](contracts-01.md),
  [has-tenant-notifications](contracts-01.md).

## Stato di copertura

Contratti: 54 (uno per Action di `app/Actions` referenziata da un docblock `@contract`). Invarianti: 215, dimostrate da un test `->group('<ID>')`: 45 (alcune solo in parte, con «Limite noto» nella regola). Le altre 170 portano «— (non dimostrato)» nella colonna Group Pest.

Prima del 2026-11-26 la colonna si chiamava «Verifica» e citava un file di test anche quando quel test controllava solo la struttura della classe (reflection: trait, namespace, firma); quei test non provano le regole, perciò le righe sono tornate «non dimostrato» e sono segnate con † nel Backlog test.

## Backlog contract

Nessuna Action di `app/Actions` è senza contratto. Restano fuori, perché non sono Action, queste classi che inviano comunicazioni:

- `app/Channels/SmsChannel.php`, `TelegramChannel.php`, `WhatsAppChannel.php`, `NetfunChannel.php`: canali Laravel che chiamano le Action dei fornitori.
- `app/Filament/Actions/SendRecordsNotificationBulkAction.php`: azione Filament che delega a `SendRecordsNotificationAction` (contratto già presente).
- Le interfacce di `app/Contracts` (SMS, Telegram, WhatsApp, push) non hanno un documento.

## Backlog test

Invarianti senza test con group (da scrivere, o da annotare con `->group('<ID>')` quando un test esistente le prova davvero). † = il contratto citava un test solo strutturale.

- [build-mail-message-action](contracts-01.md): `NOTIFY-MAILMSG-INV-1` †, `NOTIFY-MAILMSG-INV-2` †, `NOTIFY-MAILMSG-INV-3` †, `NOTIFY-MAILMSG-INV-4`, `NOTIFY-MAILMSG-INV-5`
- [check-mail-dns-action](contracts-01.md): `NOTIFY-DNS-INV-4`
- [create-mailjet-transport-action](contracts-01.md): `NOTIFY-MAILJET-TR-INV-4` †
- [determine-seasonal-content-view-path-action](contracts-01.md): `NOTIFY-SEASON-INV-1` †, `NOTIFY-SEASON-INV-2` †, `NOTIFY-SEASON-INV-3` †, `NOTIFY-SEASON-INV-4` †, `NOTIFY-SEASON-INV-5`
- [esendex-send-action](contracts-01.md): `NOTIFY-ESENDEX-INV-1` †, `NOTIFY-ESENDEX-INV-2` †, `NOTIFY-ESENDEX-INV-3` †, `NOTIFY-ESENDEX-INV-4`
- [format-sms-message-action](contracts-01.md): `NOTIFY-FORMAT-INV-2` †, `NOTIFY-FORMAT-INV-4`
- [get-mail-layout-action](contracts-01.md): `NOTIFY-LAYOUT-INV-1` †, `NOTIFY-LAYOUT-INV-2`, `NOTIFY-LAYOUT-INV-3`
- [log-simulated-push-delivery-action](contracts-01.md): `NOTIFY-SIMPUSH-INV-2`, `NOTIFY-SIMPUSH-INV-3`
- [netfun-send-action](contracts-01.md): `NOTIFY-NETFUN-INV-1` †, `NOTIFY-NETFUN-INV-2` †, `NOTIFY-NETFUN-INV-3` †, `NOTIFY-NETFUN-INV-4`
- [normalize-phone-number-action](contracts-01.md): `NOTIFY-NORMPHONE-INV-1` †, `NOTIFY-NORMPHONE-INV-2` †, `NOTIFY-NORMPHONE-INV-3` †, `NOTIFY-NORMPHONE-INV-4`
- [notification-manager](contracts-01.md): `NOTIFY-MANAGER-INV-1` †, `NOTIFY-MANAGER-INV-2`, `NOTIFY-MANAGER-INV-3`, `NOTIFY-MANAGER-INV-4`
- [notify-theme-attachment-pdf](contracts-01.md): `NOTIFY-THEME-PDF-INV-1` †, `NOTIFY-THEME-PDF-INV-2`, `NOTIFY-THEME-PDF-INV-3`, `NOTIFY-THEME-PDF-INV-4`
- [notify-theme-get](contracts-01.md): `NOTIFY-THEME-INV-1` †, `NOTIFY-THEME-INV-2` †, `NOTIFY-THEME-INV-3` †, `NOTIFY-THEME-INV-4`, `NOTIFY-THEME-INV-5`
- [process-inbound-mail-action](contracts-01.md): `NOTIFY-INBOUND-INV-3`, `NOTIFY-INBOUND-INV-4`
- [render-notification-template-string-action](contracts-01.md): `NOTIFY-TPL-INV-6`
- [schedule-push-notification-action](contracts-01.md): `NOTIFY-PUSHSCHED-INV-1` †, `NOTIFY-PUSHSCHED-INV-2` †, `NOTIFY-PUSHSCHED-INV-3`
- [send-360dialog-whatsapp-action](contracts-01.md): `NOTIFY-WA360-INV-1` †, `NOTIFY-WA360-INV-2` †, `NOTIFY-WA360-INV-3`, `NOTIFY-WA360-INV-4` †
- [send-agiletelecom-sms-action](contracts-01.md): `NOTIFY-AGILE-INV-1` †, `NOTIFY-AGILE-INV-2` †, `NOTIFY-AGILE-INV-3`
- [send-agiletelecom-sms-v1-action](contracts-01.md): `NOTIFY-AGILEV1-INV-1` †, `NOTIFY-AGILEV1-INV-2` †, `NOTIFY-AGILEV1-INV-3` †, `NOTIFY-AGILEV1-INV-4`
- [send-agiletelecom-sms-v2-action](contracts-01.md): `NOTIFY-AGILEV2-INV-1` †, `NOTIFY-AGILEV2-INV-2` †, `NOTIFY-AGILEV2-INV-3` †, `NOTIFY-AGILEV2-INV-4`
- [send-appointment-notification-action](contracts-01.md): `NOTIFY-APPT-INV-2`, `NOTIFY-APPT-INV-3`
- [send-botman-telegram-action](contracts-01.md): `NOTIFY-TGBOT-INV-1` †, `NOTIFY-TGBOT-INV-2` †, `NOTIFY-TGBOT-INV-3`, `NOTIFY-TGBOT-INV-4`
- [send-duocircle-mail-action](contracts-01.md): `NOTIFY-DUOCIRCLE-INV-1` †, `NOTIFY-DUOCIRCLE-INV-2`
- [send-facebook-whatsapp-action](contracts-01.md): `NOTIFY-WAFB-INV-1` †, `NOTIFY-WAFB-INV-2` †, `NOTIFY-WAFB-INV-3`, `NOTIFY-WAFB-INV-4` †
- [send-gammu-sms-action](contracts-01.md): `NOTIFY-GAMMU-INV-1` †, `NOTIFY-GAMMU-INV-2` †, `NOTIFY-GAMMU-INV-3` †, `NOTIFY-GAMMU-INV-4`, `NOTIFY-GAMMU-INV-5`
- [send-mail-action](contracts-01.md): `NOTIFY-MAIL-INV-1`, `NOTIFY-MAIL-INV-2`, `NOTIFY-MAIL-INV-3`
- [send-mailtrap-mail-action](contracts-01.md): `NOTIFY-MAILTRAP-INV-1`, `NOTIFY-MAILTRAP-INV-2`, `NOTIFY-MAILTRAP-INV-3`
- [send-mail-template-now-action](contracts-01.md): `NOTIFY-MAILNOW-INV-1`…`NOTIFY-MAILNOW-INV-7`
- [send-sms-now-action](contracts-01.md): `NOTIFY-SMSNOW-INV-1`…`NOTIFY-SMSNOW-INV-4`
- [send-telegram-now-action](contracts-01.md): `SendTelegramNowAction`, invio sincrono dal cluster Test
- [send-whats-app-now-action](contracts-01.md): `SendWhatsAppNowAction`, invio sincrono dal cluster Test
- [send-slack-now-action](contracts-01.md): `SendSlackNowAction`, invio sincrono dal cluster Test
- [send-firebase-push-now-action](contracts-01.md): `SendFirebasePushNowAction`, invio sincrono dal cluster Test
- [send-netfun-sms-action](contracts-01.md): `NOTIFY-NETFUNSMS-INV-1` †, `NOTIFY-NETFUNSMS-INV-2` †, `NOTIFY-NETFUNSMS-INV-3` †, `NOTIFY-NETFUNSMS-INV-5`
- [send-nexmo-sms-action](contracts-01.md): `NOTIFY-NEXMO-INV-1` †, `NOTIFY-NEXMO-INV-2` †, `NOTIFY-NEXMO-INV-3` †, `NOTIFY-NEXMO-INV-4`
- [send-notification-action](contracts-01.md): `NOTIFY-SEND-INV-2`, `NOTIFY-SEND-INV-3`, `NOTIFY-SEND-INV-4`, `NOTIFY-SEND-INV-5`
- [send-notification-to-recipient-action](contracts-01.md): `NOTIFY-RECIPIENT-INV-4`
- [send-nutgram-telegram-action](contracts-01.md): `NOTIFY-TGNUT-INV-1` †, `NOTIFY-TGNUT-INV-2` †, `NOTIFY-TGNUT-INV-3`, `NOTIFY-TGNUT-INV-4`
- [send-official-telegram-action](contracts-01.md): `NOTIFY-TG-INV-1` †, `NOTIFY-TG-INV-2` †, `NOTIFY-TG-INV-3` †, `NOTIFY-TG-INV-4` †, `NOTIFY-TG-INV-5`, `NOTIFY-TG-INV-6` †
- [send-plivo-sms-action](contracts-01.md): `NOTIFY-PLIVO-INV-1` †, `NOTIFY-PLIVO-INV-2` †, `NOTIFY-PLIVO-INV-3` †, `NOTIFY-PLIVO-INV-4`
- [send-push-to-all-users-action](contracts-01.md): `NOTIFY-PUSHALL-INV-2`, `NOTIFY-PUSHALL-INV-3`
- [send-push-to-device-action](contracts-01.md): `NOTIFY-PUSHDEV-INV-2` †
- [send-push-to-devices-action](contracts-01.md): `NOTIFY-PUSHBATCH-INV-1` †, `NOTIFY-PUSHBATCH-INV-2` †, `NOTIFY-PUSHBATCH-INV-3`, `NOTIFY-PUSHBATCH-INV-4`
- [send-push-to-platform-action](contracts-01.md): `NOTIFY-PUSHPLAT-INV-1` †, `NOTIFY-PUSHPLAT-INV-2` †, `NOTIFY-PUSHPLAT-INV-4`
- [send-push-to-topic-action](contracts-01.md): `NOTIFY-PUSHTOPIC-INV-1` †, `NOTIFY-PUSHTOPIC-INV-2` †, `NOTIFY-PUSHTOPIC-INV-4`
- [send-push-with-targeting-action](contracts-01.md): `NOTIFY-PUSHTGT-INV-3`
- [send-push-with-template-action](contracts-01.md): `NOTIFY-PUSHTPL-INV-2` †, `NOTIFY-PUSHTPL-INV-3`, `NOTIFY-PUSHTPL-INV-4`
- [send-record-notification-action](contracts-01.md): `NOTIFY-RECORD-INV-2`, `NOTIFY-RECORD-INV-4`
- [send-records-notification-action](contracts-01.md): `NOTIFY-BULK-INV-5`
- [send-scheduled-push-notification-action](contracts-01.md): `NOTIFY-SCHEDSEND-INV-1` †, `NOTIFY-SCHEDSEND-INV-2` †, `NOTIFY-SCHEDSEND-INV-3` †, `NOTIFY-SCHEDSEND-INV-4`, `NOTIFY-SCHEDSEND-INV-5`
- [send-sms-action](contracts-01.md): `NOTIFY-SMSDISP-INV-2` †, `NOTIFY-SMSDISP-INV-3` †, `NOTIFY-SMSDISP-INV-4`
- [send-sms-factor-sms-action](contracts-01.md): `NOTIFY-SMSFACTOR-INV-1` †, `NOTIFY-SMSFACTOR-INV-2` †, `NOTIFY-SMSFACTOR-INV-3` †, `NOTIFY-SMSFACTOR-INV-4`
- [send-twilio-sms-action](contracts-01.md): `NOTIFY-TWILIO-INV-1` †, `NOTIFY-TWILIO-INV-2` †, `NOTIFY-TWILIO-INV-3` †, `NOTIFY-TWILIO-INV-4`
- [send-twilio-whatsapp-action](contracts-01.md): `NOTIFY-WATW-INV-1` †, `NOTIFY-WATW-INV-2` †, `NOTIFY-WATW-INV-3` †, `NOTIFY-WATW-INV-4`
- [send-vonage-whatsapp-action](contracts-01.md): `NOTIFY-WAVON-INV-1` †, `NOTIFY-WAVON-INV-2` †, `NOTIFY-WAVON-INV-3` †, `NOTIFY-WAVON-INV-4`
- [sms-normalize-phone-number-action](contracts-01.md): `NOTIFY-SMSNORM-INV-3` †, `NOTIFY-SMSNORM-INV-5`
- [smtp-mail-send-action](contracts-01.md): `NOTIFY-SMTP-INV-1`, `NOTIFY-SMTP-INV-2`
- [try-duocircle-mail-action](contracts-01.md): `NOTIFY-TRYDUOCIRCLE-INV-1`, `NOTIFY-TRYDUOCIRCLE-INV-2`, `NOTIFY-TRYDUOCIRCLE-INV-3`, `NOTIFY-TRYDUOCIRCLE-INV-4`
- [try-mail-action](contracts-01.md): `NOTIFY-TRYMAIL-INV-1`, `NOTIFY-TRYMAIL-INV-2`, `NOTIFY-TRYMAIL-INV-3`

## Indice e template

- index.md — tabella operativa operazione, contratto, classe, invarianti; copertura e backlog.
- [index.md](contracts-01.md) — inventario machine-readable dei file di contratto.
- [Template di contratto](contracts-01.md) — scheletro con le sei sezioni e la tabella degli invarianti, da copiare per una nuova Action.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Notify** (repository Git `module_notify_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser. Un contratto comportamentale esplicita **Input, Output, Invarianti, Effetti collaterali, Errori, Non fa**.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook ECC/Second Brain](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Sorgente: `app/<path>.php`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `NOTIFY-<AREA>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=NOTIFY-<AREA>-INV-1`);
senza test il group resta `—` (debito dichiarato).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>


---

## Fonte: `docs/contracts/build-mail-message-action.md`

---
title: "Contratto — BuildMailMessageAction"
type: contract
action: "Modules\\Notify\\Actions\\BuildMailMessageAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, message, theme]
created: 2026-11-26
updated: 2026-12-03
---

# BuildMailMessageAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/BuildMailMessageAction.php`. Costruisce il `MailMessage` Laravel
da un `NotifyTheme` (via `NotifyTheme\Get`) con from/subject/view e allegati opzionali.

## Input

- `string $name`: `post_type` del tema (`email`).
- `Model $model`: model i cui attributi sono mergiati in `view_params` (prima fonte).
- `array<string, mixed> $view_params`: parametri extra (sovrascrivono quelli del model).
- `?array<int, AttachmentData> $attachments`: allegati (`path`, `as`, `mime`).

## Output

- `Illuminate\Notifications\Messages\MailMessage` con `from`, `subject`, `view('notify::email', $viewParams)` e `attach` per ogni allegato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILMSG-INV-1 | `view_params` = `array_merge($model->toArray(), $view_params)`: i parametri espliciti vincono sugli attributi del model. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-2 | Il tema si risolve con `type='email'` via `NotifyTheme\Get`: subject/body escono con i segnaposto `##chiave##` gia' interpolati. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-3 | `subject` esplicito in `view_params` vince su `$theme->subject`. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-4 | `body_html` e `subject` passano da `decodeRichText`: entita' HTML decodificate e fix ISO-8859-1 → UTF-8 (rilevato da `Ã`/`Â` o `mb_check_encoding`). | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-5 | La view e' sempre `notify::email`; gli allegati sono attaccati in ordine con `as`/`mime` da `AttachmentData`. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-6 | Il mittente si risolve nell'ordine `view_params['from_email']`, `$theme->from_email`, `config('mail.from.address')`; il primo valore che e' una stringa non vuota vince. `MailMessage::from()` non riceve mai `null`. | `NOTIFY-MAILMSG-INV-6` |

## Effetti collaterali

- `NotifyTheme\Get` puo' scrivere `notify_themes` (creazione lazy).
- Nessun invio: l'`MailMessage` e' solo il payload per la Notification.

## Errori

- Errori di `Get` (DB) propagano; `html_entity_decode`/`mb_convert_encoding` non lanciano.
- `Exception` se nessuna delle tre fonti del mittente da' una stringa non vuota: e' un errore di
  configurazione (tema senza `from_email` e `mail.from.address` vuoto) e il messaggio nomina il
  tema. Prima di #728 questo caso arrivava a `MailMessage::from(null)` come `TypeError`.

## Non fa

- Non invia la mail: produce il messaggio per `GenericNotification`/`MailMessage`.
- Non valida gli allegati: `AttachmentData` e' assunta integra.


---

## Fonte: `docs/contracts/check-mail-dns-action.md`

---
title: "Contratto — CheckMailDnsAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\CheckMailDnsAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, dns, verifica]
created: 2026-11-26
updated: 2026-11-26
---

# CheckMailDnsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/CheckMailDnsAction.php`. Verifica read-only dei record DNS
che un provider email chiede (CNAME per SPF/DKIM/tracking + DMARC TXT). Cattura il caso
classico del target CNAME senza punto finale.

## Input

- `string $domain`: dominio da controllare.
- `array<string, string> $expectedCnames`: `label.rispetto-al-dominio => target atteso`.
- `?Closure $resolver`: `(name, 'CNAME'|'TXT') => list<string>`; `null` = DNS di sistema.

## Output

- `list<DnsResult>`: una riga per CNAME in ordine di input, poi la riga DMARC. Ogni riga ha
  `record`, `expected`, `found`, `ok`, `hint` (`missing|missing-trailing-dot|wrong-target|null`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-DNS-INV-1 | Confronto case-insensitive e senza punto finale (`normalize` su entrambi i lati). | NOTIFY-DNS-INV-1 |
| NOTIFY-DNS-INV-2 | `hint = missing-trailing-dot` quando il target atteso risulta `<target>.<zone>`: e' il bug del punto finale mancante. | NOTIFY-DNS-INV-2 |
| NOTIFY-DNS-INV-3 | La riga DMARC (`_dmarc.<domain>`, TXT con prefisso `v=dmarc1`) e' sempre l'ultima, con `expected='v=DMARC1'` e `hint='missing'` se assente. Limite noto: il test non verifica il campo `expected`. | NOTIFY-DNS-INV-3 |
| NOTIFY-DNS-INV-4 | Errori di risoluzione DNS (`NetworkException`) diventano lista vuota → `found=null`, mai eccezione. | — (non dimostrato) |

## Effetti collaterali

- Query DNS verso il resolver di sistema (o il closure iniettato). Nessuna scrittura.

## Errori

- Nessuna eccezione: i fallimenti di rete sono normalizzati a "non trovato".

## Non fa

- Non crea/modifica record DNS: e' solo verifica.
- Non testa la deliverability: controlla solo i record dichiarati in input.


---

## Fonte: `docs/contracts/create-mailjet-transport-action.md`

---
title: "Contratto — CreateMailjetTransportAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\Mailjet\\CreateMailjetTransportAction"
module: Notify
status: accepted
tags: [contract, action, notify, mailjet, transport, mailer]
created: 2026-11-26
updated: 2026-11-26
---

# CreateMailjetTransportAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Mailjet/CreateMailjetTransportAction.php`. Costruisce il
`TransportInterface` Mailjet (bridge `symfony/mailjet-mailer`) per `Mail::extend('mailjet')`.

## Input

- `string $key`: API key pubblica Mailjet (`services.mailjet.key`).
- `string $secret`: API key privata (`services.mailjet.secret`).
- `bool $sandbox = false`: modalita' sandbox Mailjet (valida senza consegnare).
- `string $scheme = 'api'`: `api` (Send API v3.1) oppure `smtp`; altro → eccezione.
- `?HttpClientInterface $client`: client HTTP iniettabile (default `HttpClient::create()`).

## Output

- `TransportInterface` pronto per il mailer `mailjet`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILJET-TR-INV-1 | `key`/`secret` vuoti o spazi → `InvalidArgumentException` prima di costruire il DSN. Limite noto: il test prova solo la chiave pubblica vuota; secret vuoto o fatto di soli spazi non sono coperti. | NOTIFY-MAILJET-TR-INV-1 |
| NOTIFY-MAILJET-TR-INV-2 | `$scheme` accetta solo `api` e `smtp`; qualunque altro valore → `InvalidArgumentException`. | NOTIFY-MAILJET-TR-INV-2 |
| NOTIFY-MAILJET-TR-INV-3 | Con `scheme=api` il DSN e' `mailjet+api` con opzione `sandbox=true|false`; con `smtp` nessuna opzione sandbox. Limite noto: provati `sandbox=true` con `api` e un DSN `smtp` con `in-v3.mailjet.com`; `sandbox=false` e l'assenza dell'opzione con `smtp` non sono asserite. | NOTIFY-MAILJET-TR-INV-3 |
| NOTIFY-MAILJET-TR-INV-4 | L'API scheme abilita gli header `X-MJ-CustomID`/`X-MJ-EventPayload` che tornano nei webhook (ADR 0001): e' il motivo per cui si preferisce `api` a `smtp`. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: costruisce un oggetto, non invia nulla.

## Errori

- `Symfony\Component\Mailer\Exception\InvalidArgumentException`: credenziali vuote o scheme non valido.

## Non fa

- Non invia email: solo prepara il transport.
- Non legge la config: le credenziali arrivano dal chiamante (`NotifyServiceProvider`).


---

## Fonte: `docs/contracts/determine-seasonal-content-view-path-action.md`

---
title: "Contratto — DetermineSeasonalContentViewPathAction"
type: contract
action: "Modules\\Notify\\Actions\\DetermineSeasonalContentViewPathAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, stagionale, view]
created: 2026-11-26
updated: 2026-11-26
---

# DetermineSeasonalContentViewPathAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/DetermineSeasonalContentViewPathAction.php`. Sceglie il nome del
contenuto stagionale e lo converte in path di vista Blade (`sixteen::emails.*`).

## Input

- `string $defaultViewName = 'base-content'`: file name di fallback (senza estensione).

## Output

- `string`: path vista `sixteen::emails.{name}` dove `{name}` e' il file stagionale
  senza `.blade.php` (es. `christmas-content`, `easter-content`, `summer-content`,
  `halloween-content`) o `$defaultViewName`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SEASON-INV-1 | Christmas: 1 dicembre → 10 gennaio → `christmas-content`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-2 | Pasqua: da Venerdi' Santo a Pasquetta (computus) → `easter-content`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-3 | Estate: 15 luglio → 31 agosto → `summer-content`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-4 | Halloween: 25 ottobre → 1 novembre → `halloween-content`. Fuori da tutti i periodi → `$defaultViewName`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-5 | L'output e' sempre `sixteen::emails.` + filename senza estensione: il namespace `sixteen` e' hardcoded. | — (non dimostrato) |

## Effetti collaterali

- Nessuno: calcolo puro su `Carbon::now()`.

## Errori

- Nessuna eccezione: `getEasterDate` e' un computus deterministico.

## Non fa

- Non verifica che la vista esista: il path e' restituito anche se il file manca.
- Non e' testabile a orologio fisso senza mockare `Carbon::now()` (nessun parametro data).
- Non copre tutte le festivita': solo i 4 periodi hardcoded.


---

## Fonte: `docs/contracts/esendex-send-action.md`

---
title: "Contratto — EsendexSendAction"
type: contract
action: "Modules\\Notify\\Actions\\EsendexSendAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, esendex, http]
created: 2026-11-26
updated: 2026-11-26
---

# EsendexSendAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/EsendexSendAction.php`. Invio SMS via API REST Esendex
(`app.messaggissima.it`) con login preventivo per `user_key`/`Session_key`.

## Input

- `SmsData $smsData`: `recipient`, `body` (`from` non e' usato nel payload: il sender
  viene da `config('esendex.sender')`).

## Output

- `array<string, mixed>`: body JSON della risposta Esendex decodificato.
- `[]` se la POST sms risponde con HTTP diverso da 201.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-ESENDEX-INV-1 | Prima dell'invio esegue sempre `login()` su `.../login?username=...&password=...`: senza `user_key`/`Session_key` non c'e' send. | — (non dimostrato) |
| NOTIFY-ESENDEX-INV-2 | Login HTTP != 200 → `login()` ritorna `null` e `execute()` lancia `Exception`. | — (non dimostrato) |
| NOTIFY-ESENDEX-INV-3 | `message_type` e' fisso `'N'`, `returnCredits=false`, `recipient` e' sempre un array con un solo numero. | — (non dimostrato) |
| NOTIFY-ESENDEX-INV-4 | HTTP != 201 sul send → ritorna `[]` (non lancia): il chiamante vede una lista vuota. | — (non dimostrato) |

## Effetti collaterali

- Due chiamate HTTPS (login + send) verso `app.messaggissima.it`.
- `CURLOPT_SSL_VERIFYPEER=false`: il certificato non e' verificato.

## Errori

- `Exception`: login fallito o risposta send non-JSON.
- `JsonException` se il body non e' JSON valido.
- `Assert` fallisce se `esendex.username`/`password` non sono stringhe.

## Non fa

- Non usa `SmsData->from`: il sender e' solo `config('esendex.sender')`.
- Non normalizza il numero: usa `recipient` così com'e'.
- Non tiene la sessione: ogni `execute()` fa un login nuovo.


---

## Fonte: `docs/contracts/format-sms-message-action.md`

---
title: "Contratto — FormatSmsMessageAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\FormatSmsMessageAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, formato, sanitizzazione]
created: 2026-11-26
updated: 2026-11-26
---

# FormatSmsMessageAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/FormatSmsMessageAction.php`. Sanitizza gli accenti e calcola
conteggio caratteri e numero di SMS per un messaggio.

## Input

- `string $message`: testo grezzo.

## Output

- `[0] string`: messaggio formattato (accents sostituiti).
- `[1] int`: conteggio caratteri con i caratteri speciali contati doppio.
- `[2] int`: numero di SMS (`1` se <=160 caratteri, altrimenti `ceil(count/153)`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-FORMAT-INV-1 | Gli accenti (`àèéìòù`, maiuscoli e `€`) sono sempre sostituiti con le varianti ASCII (`a'`, `EUR`, ...). Limite noto: asserita la sola sostituzione `à` → `a'`. | NOTIFY-FORMAT-INV-1 |
| NOTIFY-FORMAT-INV-2 | I caratteri `^ { } [ ] ~ \ |` contano doppio nel conteggio (costo GSM). | — (non dimostrato) |
| NOTIFY-FORMAT-INV-3 | Soglia SMS singolo: `<=160` → 1 SMS; oltre → concatenati da 153 con `ceil`. Limite noto: asserito 1 SMS per 13 caratteri e più di uno per 200; la soglia esatta e il calcolo con 153 non sono asserite. | NOTIFY-FORMAT-INV-3 |
| NOTIFY-FORMAT-INV-4 | È una funzione pura: nessun effetto collaterale, stesso input → stesso output. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuna eccezione prevista: `preg_split` su stringa qualunque.

## Non fa

- Non tronca il messaggio: restituisce conteggio e SMS, non il testo tagliato.
- Non invia: e' un utility di formattazione.
- Non gestisce encoding non-UTF8: lavora su stringhe PHP.


---

## Fonte: `docs/contracts/generic-notification-traits.md`

---
title: "Notify notification traits — purpose and consumers"
status: active
module: Notify
updated: 2026-11-24
qmd: "notify traits rate limiting tracking tenant GenericNotification trait.unused"
---

# Notify notification traits — purpose and consumers

Hub unico (DRY): perche' esistono i trait Notify e dove sono cablati in `app/`.
I dummy sotto `tests/Unit/Traits/` **non** soddisfano PHPStan `trait.unused`
(i test sono fuori dal neon). Aggiorna questa pagina invece di crearne gemelle.

| Trait | Scopo (business why) | Consumer in `app/` | Dettaglio |
|-------|----------------------|--------------------|-----------|
| `HasNotificationRateLimiting` | Cap tentativi di invio per chiave (`notify.rate_limiting`) | `Notifications\GenericNotification` | [has-notification-rate-limiting.md](contracts-01.md) |
| `HasNotificationTracking` | Pixel open + rewrite link HTML senza controller HTTP legacy (`notify.tracking`) | `Notifications\GenericNotification` | [has-notification-tracking.md](contracts-01.md) |
| `HasTenantNotifications` | Morph `NotificationLog` + scope `forTenant` (tenant Filament, non `Notifiable` Laravel) | `Models\Notification`, `Models\TenantNotifiable` | [has-tenant-notifications.md](contracts-01.md) |

## Rate limit + tracking (sendable)

Appartengono all'oggetto **notifica inviabile**, non ai model Eloquent:
`GenericNotification` chiama `shouldSendNotification()` / helper di tracking
intorno al render del canale.

- `Modules\Notify\Notifications\GenericNotification` — `use HasNotificationRateLimiting; use HasNotificationTracking;`

## Tenant (Eloquent host)

Appartengono al model che espone i log morph filtrati per tenant. Non combinare
con `Illuminate\Notifications\Notifiable` (collisione su `notifications()`).

- `Modules\Notify\Models\Notification`
- `Modules\Notify\Models\TenantNotifiable`

## PHPStan `trait.unused`

Ordine: censimento cross-base (pizza vs ptvx) → **wire** in `app/` → park solo
se nessun consumer nel fleet. Mai probe; ignore solo con ADR. Canone:
[37-phpstan.md](../../../../../../bashscripts/docs/prompts/37-phpstan.md).

## Related

- [has-tenant-notifications.md](contracts-01.md)
- [../no-notification-tracking-controller.md](domain-10.md#no-notification-tracking-controller-7ab09dbf7d)
- [phpstan-modules-zero-handoff.md](../../../Xot/docs/bmad/stories/phpstan-modules-zero-handoff.md)


---

## Fonte: `docs/contracts/get-mail-layout-action.md`

---
title: "Contratto — GetMailLayoutAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\GetMailLayoutAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, layout, tema]
created: 2026-11-26
updated: 2026-11-26
---

# GetMailLayoutAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/GetMailLayoutAction.php`. Risolve e legge il layout HTML
dell'email dal tema corrente (`Themes/{pub_theme}/resources/mail-layouts/`).

## Input

- `string $baseName = 'base'`: nome base del layout (`welcome`, ...).

## Output

- `string`: contenuto HTML del layout risolto; `'{{{ body }}}'` come fallback minimo se
  nemmeno `base.html` esiste.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-LAYOUT-INV-1 | Priorita' dei candidati: `{base}_{context}.html`, poi `{base}.html` (solo se `baseName != 'base'`), poi `christmas-professional.html` (solo se context `christmas`), poi `{context}.html`, poi `base.html`. | — (non dimostrato) |
| NOTIFY-LAYOUT-INV-2 | Il context viene da `GetThemeContextAction` (stagione corrente); il tema da `XotData::pub_theme` (default `theme`). | — (non dimostrato) |
| NOTIFY-LAYOUT-INV-3 | Se il file risolto non esiste il ritorno e' esattamente `'{{{ body }}}'`, mai una stringa vuota o eccezione. | — (non dimostrato) |

## Effetti collaterali

- Lettura file su filesystem (nessuna scrittura).

## Errori

- Nessuna eccezione prevista: i file mancanti degradano al fallback.

## Non fa

- Non compila placeholder: restituisce il file cosi' com'e' (con `{{{ body }}}` inclusa).
- Non usa `DetermineSeasonalContentViewPathAction`: il context e' di `GetThemeContextAction` (Xot).
- Non verifica permessi o dimensione del file.


---

## Fonte: `docs/contracts/handle-mailjet-events-action.md`

---
title: "Contratto — HandleMailjetEventsAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\Mailjet\\HandleMailjetEventsAction"
module: Notify
status: accepted
tags: [contract, action, notify, mailjet, webhook, eventi]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0001-mail-delivery-outcomes-are-events.md
  - ../adr/0004-webhooks-authenticate-with-a-token-in-the-path.md
---

# HandleMailjetEventsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Mailjet/HandleMailjetEventsAction.php`. Webhook degli esiti Mailjet
(`POST /api/notify/mailjet/events/{token}`): traduce ogni evento in `MailDeliveryEventData` e
lancia `MailDeliveryEventReceived`; non scrive nulla.

## Input

- `Request $request`: body JSON, un evento singolo oppure una lista (raggruppamento Mailjet).
- `string $token`: segmento del percorso, confrontato con `notify.notify.mailjet_webhook_token`.

## Output

- `JsonResponse`: `401 {"error":"unauthorized"}` se il token non coincide o non e' configurato;
  `200 {"handled": N}` altrimenti, con `N` = eventi validi gestiti (quelli ignoti non contano).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILJET-INV-1 | Token errato, mancante o non configurato → 401 per tutti (`hash_equals`, niente fallback). | NOTIFY-MAILJET-INV-1 |
| NOTIFY-MAILJET-INV-2 | Ogni evento con `event` in `sent,delivered,open,click,bounce,blocked,spam,unsub` e `email` non vuota produce esattamente un `MailDeliveryEventReceived` con `provider='mailjet'`. | NOTIFY-MAILJET-INV-2 |
| NOTIFY-MAILJET-INV-3 | `permanent` e' vero solo per `blocked`, `spam`, `unsub` e per `bounce` con `hard_bounce === true`; i permanenti finiscono anche in `Log::warning('notify.mailjet.permanent_failure')`. | NOTIFY-MAILJET-INV-3 |
| NOTIFY-MAILJET-INV-4 | Eventi sconosciuti, malformati o non-array → 200 lo stesso: Mailjet sospende l'URL se riceve errori. | NOTIFY-MAILJET-INV-4 |

## Effetti collaterali

- `MailDeliveryEventReceived::dispatch($event)` per evento valido (il progetto ascolta).
- `Log::warning` per gli esiti permanenti.
- Nessuna scrittura su database.

## Errori

- `401` — token assente/invalido o `mailjet_webhook_token` non configurato.
- Nessun altro errore HTTP: i payload non interpretabili sono saltati.

## Non fa

- Non scrive tabelle: il modulo e' agnostico (vedi ADR 0001).
- Non deduplica eventi ritrasmessi da Mailjet.
- Non valida la firma del fornitore: l'autenticazione e' il token nel percorso (ADR 0004).

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Mail/Mailjet/HandleMailjetEventsAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/has-notification-rate-limiting.md`

# HasNotificationRateLimiting contract

Caps notification sends via Laravel `RateLimiter` using
`notify.rate_limiting` (`enabled`, `max_attempts`, `decay_minutes`).

## Consumer

Wired on `Modules\Notify\Notifications\GenericNotification` so every generic
(and subclass) send path can call `shouldSendNotification($key)` before dispatch.

Full wiring rationale: [generic-notification-traits.md](contracts-01.md).


---

## Fonte: `docs/contracts/has-notification-tracking.md`

# HasNotificationTracking contract

Adds open-pixel and outbound-link rewrite to HTML bodies when
`notify.tracking` is enabled. Keeps tracking out of legacy HTTP controllers.

## Consumer

Wired on `Modules\Notify\Notifications\GenericNotification` so mail/HTML
channels can call `addTracking($html, $trackingId)` before render.

Full wiring rationale: [generic-notification-traits.md](contracts-01.md).

See also: [../no-notification-tracking-controller.md](domain-10.md#no-notification-tracking-controller-7ab09dbf7d).


---

## Fonte: `docs/contracts/has-tenant-notifications.md`

# HasTenantNotifications contract

`HasTenantNotifications` adds tenant-aware notification-log relationships and
the `forTenant` query scope to an Eloquent model.

Purpose: **NotificationLog** morph logs filtered by current Filament tenant —
not Laravel database notifications (`Illuminate\Notifications\Notifiable`).

## Generics

PHPStan/Larastan type `morphMany()` as `MorphMany<Related, $this>`. Declaring
`MorphMany<NotificationLog, TModel>` (even with `@use HasTenantNotifications<Notification>`)
fails with covariance mismatch against `$this`. Use `$this` directly:

```php
use HasTenantNotifications;

/** @return MorphMany<NotificationLog, $this> */
public function notifications(): MorphMany
```

Same for `Builder<$this>` on `scopeForTenant`.

## Consumers

- `Modules\Notify\Models\Notification` — record di dominio Notify (UUID, canali, status)
- `Modules\Notify\Models\TenantNotifiable` — host minimo multi-tenant (fillable `tenant_id`)

I test usano dummy (`NotifyTenantDummyModel`): non bastano per PHPStan perche'
`tests/` e' escluso dal gate. I consumer di produzione devono restare cablati.

Do not combine this trait with `Notifiable` on the same class (method name collision
on `notifications()` / `unreadNotifications()`).

Vedi anche [generic-notification-traits.md](contracts-01.md) per
rate-limit/tracking su `GenericNotification`.


---

## Fonte: `docs/contracts/index.md`

---
title: "INDEX — Notify"
type: index
status: active
module: Notify
created: 2026-11-26
updated: 2026-12-24
qmd: "notify index contracts"
---

<!-- File: docs/contracts/index.md · inventario dei contratti comportamentali di Notify. -->

# Indice dei contratti — Notify

Elenco operativo delle operazioni coperte da un contratto in `docs/contracts/`. Formato e
regole: [README.md](contracts-01.md); template: [_template.md](contracts-01.md). Le invarianti hanno
ID `NOTIFY-<AREA>-INV-N`; i gruppi Pest esistono per 45 invarianti su 215
(vedi «Stato di copertura» e «Backlog test» in [README](contracts-01.md)); il resto e' debito dichiarato.

## Orchestrazione e template

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Invio da template multi-canale | [send-notification-action](contracts-01.md) | `Actions\SendNotificationAction` | NOTIFY-SEND-INV-1..5 |
| Invio a email arbitraria | [send-notification-to-recipient-action](contracts-01.md) | `Actions\SendNotificationToRecipientAction` | NOTIFY-RECIPIENT-INV-1..4 |
| Facade orchestrazione | [notification-manager](contracts-01.md) | `Actions\NotificationManager` | NOTIFY-MANAGER-INV-1..4 |
| Notifica a un record | [send-record-notification-action](contracts-01.md) | `Actions\SendRecordNotificationAction` | NOTIFY-RECORD-INV-1..4 |
| Notifica bulk a record | [send-records-notification-action](contracts-01.md) | `Actions\SendRecordsNotificationAction` | NOTIFY-BULK-INV-1..5 |
| Notifica appuntamento (stub) | [send-appointment-notification-action](contracts-01.md) | `Actions\SendAppointmentNotificationAction` | NOTIFY-APPT-INV-1..3 |
| Substitution placeholder | [render-notification-template-string-action](contracts-01.md) | `Actions\RenderNotificationTemplateStringAction` | NOTIFY-TPL-INV-1..6 |

## Mail

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Webhook esiti Mailjet | [handle-mailjet-events-action](contracts-01.md) | `Actions\Mail\Mailjet\HandleMailjetEventsAction` | NOTIFY-MAILJET-INV-1..4 |
| Webhook posta in arrivo | [process-inbound-mail-action](contracts-01.md) | `Actions\Mail\ProcessInboundMailAction` | NOTIFY-INBOUND-INV-1..4 |
| Invio via engine | [send-mail-action](contracts-01.md) | `Actions\Mail\SendMailAction` | NOTIFY-MAIL-INV-1..3 |
| Lettura via engine | [try-mail-action](contracts-01.md) | `Actions\Mail\TryMailAction` | NOTIFY-TRYMAIL-INV-1..3 |
| Invio raw (test) | [send-mailtrap-mail-action](contracts-01.md) | `Actions\Mail\SendMailtrapMailAction` | NOTIFY-MAILTRAP-INV-1..3 |
| Layout stagionale tema | [get-mail-layout-action](contracts-01.md) | `Actions\Mail\GetMailLayoutAction` | NOTIFY-LAYOUT-INV-1..3 |
| Verifica DNS provider | [check-mail-dns-action](contracts-01.md) | `Actions\Mail\CheckMailDnsAction` | NOTIFY-DNS-INV-1..4 |
| Transport Mailjet | [create-mailjet-transport-action](contracts-01.md) | `Actions\Mail\Mailjet\CreateMailjetTransportAction` | NOTIFY-MAILJET-TR-INV-1..4 |
| Engine Duocircle send (WIP) | [send-duocircle-mail-action](contracts-01.md) | `Actions\Mail\Engines\Duocircle\SendDuocircleMailAction` | NOTIFY-DUOCIRCLE-INV-1..2 |
| Engine Duocircle try (IMAP) | [try-duocircle-mail-action](contracts-01.md) | `Actions\Mail\Engines\Duocircle\TryDuocircleMailAction` | NOTIFY-TRYDUOCIRCLE-INV-1..4 |
| SMTP tombstone | [smtp-mail-send-action](contracts-01.md) | `Actions\SmtpMailSendAction` | NOTIFY-SMTP-INV-1..2 |
| Build MailMessage da tema | [build-mail-message-action](contracts-01.md) | `Actions\BuildMailMessageAction` | NOTIFY-MAILMSG-INV-1..5 |
| View stagionale | [determine-seasonal-content-view-path-action](contracts-01.md) | `Actions\DetermineSeasonalContentViewPathAction` | NOTIFY-SEASON-INV-1..5 |
| Risoluzione tema | [notify-theme-get](contracts-01.md) | `Actions\NotifyTheme\Get` | NOTIFY-THEME-INV-1..5 |
| Allegato PDF tema | [notify-theme-attachment-pdf](contracts-01.md) | `Actions\NotifyTheme\Attachment\Pdf` | NOTIFY-THEME-PDF-INV-1..4 |

## SMS

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Dispatcher legacy engine | [send-sms-action](contracts-01.md) | `Actions\SMS\SendSmsAction` | NOTIFY-SMSDISP-INV-1..4 |
| Formattazione/conteggio | [format-sms-message-action](contracts-01.md) | `Actions\SMS\FormatSmsMessageAction` | NOTIFY-FORMAT-INV-1..4 |
| Normalizzazione (SMS) | [sms-normalize-phone-number-action](contracts-01.md) | `Actions\SMS\NormalizePhoneNumberAction` | NOTIFY-SMSNORM-INV-1..5 |
| Normalizzazione (generale) | [normalize-phone-number-action](contracts-01.md) | `Actions\NormalizePhoneNumberAction` | NOTIFY-NORMPHONE-INV-1..4 |
| Agile Telecom (alias) | [send-agiletelecom-sms-action](contracts-01.md) | `Actions\SMS\SendAgiletelecomSMSAction` | NOTIFY-AGILE-INV-1..3 |
| Agile Telecom v1 | [send-agiletelecom-sms-v1-action](contracts-01.md) | `Actions\SMS\SendAgiletelecomSMSv1Action` | NOTIFY-AGILEV1-INV-1..4 |
| Agile Telecom v2 | [send-agiletelecom-sms-v2-action](contracts-01.md) | `Actions\SMS\SendAgiletelecomSMSv2Action` | NOTIFY-AGILEV2-INV-1..4 |
| Gammu (SIM locale) | [send-gammu-sms-action](contracts-01.md) | `Actions\SMS\SendGammuSMSAction` | NOTIFY-GAMMU-INV-1..5 |
| Netfun (SMS) | [send-netfun-sms-action](contracts-01.md) | `Actions\SMS\SendNetfunSMSAction` | NOTIFY-NETFUNSMS-INV-1..5 |
| Netfun (Actions/) | [netfun-send-action](contracts-01.md) | `Actions\NetfunSendAction` | NOTIFY-NETFUN-INV-1..4 |
| Esendex | [esendex-send-action](contracts-01.md) | `Actions\EsendexSendAction` | NOTIFY-ESENDEX-INV-1..4 |
| Nexmo | [send-nexmo-sms-action](contracts-01.md) | `Actions\SMS\SendNexmoSMSAction` | NOTIFY-NEXMO-INV-1..4 |
| Plivo | [send-plivo-sms-action](contracts-01.md) | `Actions\SMS\SendPlivoSMSAction` | NOTIFY-PLIVO-INV-1..4 |
| SMSFactor | [send-sms-factor-sms-action](contracts-01.md) | `Actions\SMS\SendSmsFactorSMSAction` | NOTIFY-SMSFACTOR-INV-1..4 |
| Twilio SMS | [send-twilio-sms-action](contracts-01.md) | `Actions\SMS\SendTwilioSMSAction` | NOTIFY-TWILIO-INV-1..4 |

## Push

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Tutti i token (stub) | [send-push-to-all-users-action](contracts-01.md) | `Actions\Push\SendPushToAllUsersAction` | NOTIFY-PUSHALL-INV-1..3 |
| Singolo token | [send-push-to-device-action](contracts-01.md) | `Actions\Push\SendPushToDeviceAction` | NOTIFY-PUSHDEV-INV-1..3 |
| Batch token | [send-push-to-devices-action](contracts-01.md) | `Actions\Push\SendPushToDevicesAction` | NOTIFY-PUSHBATCH-INV-1..4 |
| Piattaforma | [send-push-to-platform-action](contracts-01.md) | `Actions\Push\SendPushToPlatformAction` | NOTIFY-PUSHPLAT-INV-1..5 |
| Topic | [send-push-to-topic-action](contracts-01.md) | `Actions\Push\SendPushToTopicAction` | NOTIFY-PUSHTOPIC-INV-1..4 |
| Targeting (stub) | [send-push-with-targeting-action](contracts-01.md) | `Actions\Push\SendPushWithTargetingAction` | NOTIFY-PUSHTGT-INV-1..3 |
| Template | [send-push-with-template-action](contracts-01.md) | `Actions\Push\SendPushWithTemplateAction` | NOTIFY-PUSHTPL-INV-1..4 |
| Scheduling | [schedule-push-notification-action](contracts-01.md) | `Actions\Push\SchedulePushNotificationAction` | NOTIFY-PUSHSCHED-INV-1..3 |
| Esecuzione schedulata | [send-scheduled-push-notification-action](contracts-01.md) | `Actions\Push\SendScheduledPushNotificationAction` | NOTIFY-SCHEDSEND-INV-1..5 |
| Consegna simulata | [log-simulated-push-delivery-action](contracts-01.md) | `Actions\Push\LogSimulatedPushDeliveryAction` | NOTIFY-SIMPUSH-INV-1..3 |

## Telegram

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Bot API ufficiale | [send-official-telegram-action](contracts-01.md) | `Actions\Telegram\SendOfficialTelegramAction` | NOTIFY-TG-INV-1..6 |
| Botman (REST) | [send-botman-telegram-action](contracts-01.md) | `Actions\Telegram\SendBotmanTelegramAction` | NOTIFY-TGBOT-INV-1..4 |
| Nutgram (REST) | [send-nutgram-telegram-action](contracts-01.md) | `Actions\Telegram\SendNutgramTelegramAction` | NOTIFY-TGNUT-INV-1..4 |

## WhatsApp

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| 360dialog | [send-360dialog-whatsapp-action](contracts-01.md) | `Actions\WhatsApp\Send360dialogWhatsAppAction` | NOTIFY-WA360-INV-1..4 |
| Facebook/Meta | [send-facebook-whatsapp-action](contracts-01.md) | `Actions\WhatsApp\SendFacebookWhatsAppAction` | NOTIFY-WAFB-INV-1..4 |
| Twilio | [send-twilio-whatsapp-action](contracts-01.md) | `Actions\WhatsApp\SendTwilioWhatsAppAction` | NOTIFY-WATW-INV-1..4 |
| Vonage | [send-vonage-whatsapp-action](contracts-01.md) | `Actions\WhatsApp\SendVonageWhatsAppAction` | NOTIFY-WAVON-INV-1..4 |

## Note

- [ModelWithStatusContract](contracts-01.md) — rinvio all'interfaccia Xot
  (`type: note`, non un contratto di comportamento).

## Altre voci

- [send-mail-template-now-action.md](contracts-01.md)
- [send-sms-now-action.md](contracts-01.md)
- [send-telegram-now-action.md](contracts-01.md)
- [send-whats-app-now-action.md](contracts-01.md)
- [send-slack-now-action.md](contracts-01.md)
- [send-firebase-push-now-action.md](contracts-01.md)


---

## Fonte: `docs/contracts/log-simulated-push-delivery-action.md`

---
title: "Contratto — LogSimulatedPushDeliveryAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\LogSimulatedPushDeliveryAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, simulazione, log]
created: 2026-11-26
updated: 2026-11-26
---

# LogSimulatedPushDeliveryAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/LogSimulatedPushDeliveryAction.php`. Traccia nel log l'invio
push simulato per `apns`/`webpush`, che non hanno transport reale.

## Input

- `string $platform`: `apns` o `webpush`.
- `string $target`: device token o nome topic (viene troncato a 12 caratteri: dato sensibile).
- `array<string, mixed> $payload`: payload che sarebbe stato consegnato.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SIMPUSH-INV-1 | Scrive sempre `Log::notice("Push {platform} simulato: transport non implementato, nessun invio reale.")` — mai un invio HTTP. Limite noto: il test prova `Log::notice` con `platform` nel contesto, non il testo del messaggio né l'assenza di richieste HTTP. | NOTIFY-SIMPUSH-INV-1 |
| NOTIFY-SIMPUSH-INV-2 | Il `target` nel log e' troncato a 12 caratteri (`Str::limit`): il token completo non finisce nei log. | — (non dimostrato) |
| NOTIFY-SIMPUSH-INV-3 | `payload` e' registrato per intero nel contesto del log. | — (non dimostrato) |

## Effetti collaterali

- Una riga `Log::notice` sul canale di default.

## Errori

- Nessuna eccezione prevista.

## Non fa

- Non consegna nulla: e' una simulazione dichiarata.
- Non valida platform/payload: accetta stringhe e array qualunque.
- Non e' il punto di ingresso per `fcm` (quello ha transport reale).


---

## Fonte: `docs/contracts/modelwithstatuscontract.md`

---
title: "Nota — ModelWithStatusContract (Xot)"
type: note
status: draft
module: Notify
created: 2026-11-26
updated: 2026-11-26
---

# ModelWithStatusContract — rinvio a Xot

Nota legacy (`type: note`, non un contratto di comportamento di Notify: non segue il
formato a sei sezioni).

L'interfaccia `Modules\Xot\Contracts\ModelWithStatusContract` (gestione degli stati dei
modelli via Spatie Model Status) vive nel modulo Xot, non in Notify:

- [Sorgente del contratto](../../../Xot/app/Contracts/ModelWithStatusContract.php)

Notify non la implementa ne' la usa direttamente: i modelli che la implementano
(notifiche, ticket, ...) la ereditano dal modulo di dominio. Se serve un contratto di
comportamento per la gestione degli stati, va scritto in Xot o nel modulo owner.


---

## Fonte: `docs/contracts/netfun-send-action.md`

---
title: "Contratto — NetfunSendAction"
type: contract
action: "Modules\\Notify\\Actions\\NetfunSendAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, netfun, http]
created: 2026-11-26
updated: 2026-11-26
---

# NetfunSendAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NetfunSendAction.php`. Invio SMS Netfun via `smsviainternet.it`
(Guzzle), con normalizzazione del destinatario a `+39...`.

## Input

- `SmsData $smsData`: `recipient`, `body`, `from` (sender).
- Costruttore richiede `services.netfun.token` stringa.

## Output

- `array{status_code: int, status_txt: string}`: HTTP status e body grezzo della risposta.
- `$this->vars` e' riempito con le stesse chiavi.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NETFUN-INV-1 | `token` mancante o non-stringa in config → `Exception` nel costruttore (l'Action non si costruisce). | — (non dimostrato) |
| NOTIFY-NETFUN-INV-2 | Il destinatario e' normalizzato: `00...` → `+39...`, senza `+` → anteposto `+39`; il payload usa `api_token`, `async=true`, `utf8_enabled=true`. | — (non dimostrato) |
| NOTIFY-NETFUN-INV-3 | Endpoint fisso `https://v2.smsviainternet.it/api/rest/v1/sms-batch.json`, POST JSON. | — (non dimostrato) |
| NOTIFY-NETFUN-INV-4 | `ClientException` Guzzle → `Exception` con messaggio concatenato a `[line][class]`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso smsviainternet.it.
- `$this->vars` mutato (status_code, status_txt).

## Errori

- `Exception`: token mancante, errore HTTP client.

## Non fa

- Non controlla il campo `error` del body JSON: a differenza di `SendNetfunSMSAction`,
  qui lo status e' solo HTTP (l'esito applicativo resta nel body).
- Non logga: nessun `Log` in questa classe.
- Non e' l'unico invio Netfun: `SMS\SendNetfunSMSAction` e' la variante con `NormalizePhoneNumberAction` e log.


---

## Fonte: `docs/contracts/normalize-phone-number-action.md`

---
title: "Contratto — NormalizePhoneNumberAction"
type: contract
action: "Modules\\Notify\\Actions\\NormalizePhoneNumberAction"
module: Notify
status: accepted
tags: [contract, action, notify, telefono, normalizzazione]
created: 2026-11-26
updated: 2026-11-26
---

# NormalizePhoneNumberAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NormalizePhoneNumberAction.php`. Normalizza un numero di telefono
in formato E.164 grezzo, con prefisso `+39` di default per i numeri locali.

## Input

- `?string $phoneNumber`: numero grezzo.

## Output

- `string`: numero normalizzato, o `''` se input `null`/vuoto o `preg_replace` fallisce.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NORMPHONE-INV-1 | `null` o `''` → sempre `''`, mai eccezione. | — (non dimostrato) |
| NOTIFY-NORMPHONE-INV-2 | Solo cifre e `+` sopravvivono: tutti gli altri caratteri sono rimossi. | — (non dimostrato) |
| NOTIFY-NORMPHONE-INV-3 | `00...` → `+...` (senza prefisso 39); `0...` → `+39...` (prefisso italiano hardcoded); qualunque altro senza `+` → anteposto `+`. | — (non dimostrato) |
| NOTIFY-NORMPHONE-INV-4 | Funzione pura: nessun effetto collaterale. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuna eccezione: input non valido → `''`.

## Non fa

- Non valida che il numero esista o sia raggiungibile: solo formato.
- Non usa `libphonenumber`: il prefisso `+39` e' hardcoded (progetto Italia).
- Non e' la variante SMS: `Actions\SMS\NormalizePhoneNumberAction` ha regole diverse
  (rimuove zeri iniziali, prefisso 39 se non internazionale).


---

## Fonte: `docs/contracts/notification-manager.md`

---
title: "Contratto — NotificationManager"
type: contract
action: "Modules\\Notify\\Actions\\NotificationManager"
module: Notify
status: accepted
tags: [contract, action, notify, orchestrazione, template]
created: 2026-11-26
updated: 2026-11-26
---

# NotificationManager

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NotificationManager.php`. Facade di convenienza sopra
`SendNotificationAction`: non risolve piu' il template da se' (una sola query, nell'Action).

## Input

- `Model $recipient`: destinatario Eloquent.
- `string $templateCode`: `code` di un `NotificationTemplate` attivo.
- `array $data`: dati per il template.
- `list<string> $channels`: canali; vuoto = quelli del template.
- `array $options`: opzioni di invio.

`sendMultiple()` accetta `array<int, Model> $recipients` oltre agli stessi parametri.

## Output

- `send()`/`execute()`: il `Notification` persistito dal canale `database` o `null`
  (template soppresso da `shouldSend` o nessun record).
- `sendMultiple()`: `list<Notification>` coi soli invii che hanno prodotto un record;
  i non-`Model` in input sono ignorati in silenzio.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MANAGER-INV-1 | La risoluzione del template avviene una volta sola, dentro `SendNotificationAction`: `NotificationManager` non esegue query sul template. | — (non dimostrato) |
| NOTIFY-MANAGER-INV-2 | `execute()` e' delega esatta di `send()` con gli stessi argomenti (entry point QueueableAction). | — (non dimostrato) |
| NOTIFY-MANAGER-INV-3 | `sendMultiple()` non si ferma su un destinatario fallito: continua con i restanti e raccoglie solo i `Notification` prodotti. | — (non dimostrato) |
| NOTIFY-MANAGER-INV-4 | I metodi di sola lettura (`getTemplate`, `getTemplatesByCategory`, `getTemplatesByChannel`) filtrano sempre `is_active = true`. | — (non dimostrato) |

## Effetti collaterali

- Quelli di `SendNotificationAction` per ogni destinatario (invii, insert `notifications`, log).

## Errori

- `NotificationTemplateNotFoundException` (da `SendNotificationAction`) se il template manca o e' inattivo.
- Le eccezioni per-canale restano dentro `SendNotificationAction` (loggate, non rilanciate).

## Non fa

- Non invia da solo: orchestra `SendNotificationAction`.
- Non aggrega statistiche: `getTemplateStats()`/`getRecipientStats()` sono stati rimossi.
- Non valida i destinatari di `sendMultiple()` oltre al check `instanceof Model`.


---

## Fonte: `docs/contracts/notify-theme-attachment-pdf.md`

---
title: "Contratto — NotifyTheme\\Attachment\\Pdf"
type: contract
action: "Modules\\Notify\\Actions\\NotifyTheme\\Attachment\\Pdf"
module: Notify
status: accepted
tags: [contract, action, notify, theme, pdf, allegato]
created: 2026-11-26
updated: 2026-11-26
---

# NotifyTheme\Attachment\Pdf

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NotifyTheme/Attachment/Pdf.php`. Genera un PDF da un `NotifyTheme`
(tipo `pdf`) e lo restituisce come `AttachmentData` pronto per `MailMessage::attach`.

## Input

- `string $post_type`: `post_type` del tema da renderizzare.
- `array<string, mixed> $view_params`: parametri del tema (e possibile override del filename:
  se esiste `$view_params[$file_name]` viene usato come nome file).

## Output

- `AttachmentData` con `path` (file su `Storage::disk('cache')`), `as` (nome file),
  `mime = 'application/pdf'`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-THEME-PDF-INV-1 | Il filename e' `Str::slug(subject).'.pdf'`, con override da `$view_params[$file_name]` se presente. | — (non dimostrato) |
| NOTIFY-THEME-PDF-INV-2 | Il tema si risolve via `NotifyTheme\Get` con `type='pdf'`: subject/body escono interpolati. | — (non dimostrato) |
| NOTIFY-THEME-PDF-INV-3 | Il PDF e' scritto su disco `cache` (`Storage::disk('cache')->path($file_name)`), portrait (`pdforientation='P'`), formato file (`out='file'`). | — (non dimostrato) |
| NOTIFY-THEME-PDF-INV-4 | Il `mime` restituito e' sempre `application/pdf`. | — (non dimostrato) |

## Effetti collaterali

- `Get` puo' creare/aggiornare la riga `notify_themes`.
- `HtmlToPdfAction` scrive il file PDF su disco (`cache`).

## Errori

- `AssertionFailedException` se il filename risolto non e' stringa.
- Errori del renderer PDF propagano da `HtmlToPdfAction`.

## Non fa

- Non allega da solo: restituisce `AttachmentData`, l'attach e' di `BuildMailMessageAction`.
- Non cancella il file generato: la cleanup del disco `cache` e' esterna.


---

## Fonte: `docs/contracts/notify-theme-get.md`

---
title: "Contratto — NotifyTheme\\Get"
type: contract
action: "Modules\\Notify\\Actions\\NotifyTheme\\Get"
module: Notify
status: accepted
tags: [contract, action, notify, theme, template]
created: 2026-11-26
updated: 2026-11-26
---

# NotifyTheme\Get

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NotifyTheme/Get.php`. Risolve il `NotifyTheme` per
`(lang, type, post_type, post_id)` creandolo se manca, lo popola dalle `trans()` del
modulo corrente e sostituisce i segnaposto `##chiave##` in subject/body.

## Input

- `string $name`: `post_type` del tema (es. nome del template).
- `string $type`: canale (`email`, `sms`, `whatsapp`, `pdf`, ...).
- `array<string, mixed> $view_params`: parametri; `post_id` (default 0) e `lang`
  (default `app()->getLocale()`) identificano il tema.

## Output

- `NotifyThemeData`: `from_email`, `from`, `subject`, `body_html`, `view_params` gia'
  interpolati.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-THEME-INV-1 | Il tema si risolve per `firstOrCreate` su `(lang, type, post_type, post_id)`: due chiamate con gli stessi parametri usano la stessa riga. | — (non dimostrato) |
| NOTIFY-THEME-INV-2 | `subject`, `theme`, `body_html` nulli vengono popolati una volta (subject/theme da config o `trans()`); i valori gia' impostati non sono sovrascritti. | — (non dimostrato) |
| NOTIFY-THEME-INV-3 | I segnaposto sono `##chiave##` (non `{{ }}`): solo le chiavi stringa di `view_params` vengono sostituite, in subject e body_html. | — (non dimostrato) |
| NOTIFY-THEME-INV-4 | `theme='empty'` produce `logo` come tag `<img>` HTML dai campi `logo.path/width/height`; gli altri temi usano `$theme->logo` grezzo. | — (non dimostrato) |
| NOTIFY-THEME-INV-5 | `view_params` persistiti solo se `view_params` del tema era vuoto: non si riscrive un tema gia' completo. | — (non dimostrato) |

## Effetti collaterali

- `INSERT`/`UPDATE` su `notify_themes` (creazione lazy + backfill di campi nulli).
- `trans()` sul modulo `main_module` di `XotData` (`{module}::{type}.{name}.subject|body_html`).

## Errori

- Nessuna eccezione esplicita: le `trans()` mancanti tornano la chiave stessa, che viene
  confrontata con `$trad_mod.'.body_html'` per decidere se usare `##body_html##`.

## Non fa

- Non invia: e' la fase di risoluzione del contenuto (usata da `BuildMailMessageAction` e `Attachment\Pdf`).
- Non valida i `view_params`: i segnaposto non trovati restano `##chiave##` nel testo.


---

## Fonte: `docs/contracts/process-inbound-mail-action.md`

---
title: "Contratto — ProcessInboundMailAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\ProcessInboundMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, inbound, webhook]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0004-webhooks-authenticate-with-a-token-in-the-path.md
---

# ProcessInboundMailAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/ProcessInboundMailAction.php`. Webhook della posta in arrivo
(`POST /api/inbound/{provider}/{token}`): salva in `inbound_emails` il messaggio e il raw `.eml`.

## Input

- `Request $request`: payload Postmark (JSON), Mailgun (form) oppure MIME grezzo
  (`Content-Type: message/rfc822` o body che inizia con `From:`).
- `string $provider`: segmento del percorso (`postmark`, `mailgun`, ...), usato come chiave di dedup.
- Token nel percorso confrontato con `notify.notify.inbound_token`.

## Output

- `401` se il token non coincide o non e' configurato.
- `422 {"error":"unparseable"}` se il payload non e' riconosciuto da nessun parser.
- `200 {"ok":true}` dopo `updateOrCreate` su `inbound_emails`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-INBOUND-INV-1 | Token assente o errato → 401, nessuna scrittura. | NOTIFY-INBOUND-INV-1 |
| NOTIFY-INBOUND-INV-2 | Dedup per `(provider, message_id)` via `updateOrCreate`: un reinvio aggiorna la stessa riga e `received_at`/`status='received'`. Limite noto: il test prova una sola riga dopo due invii, non l'aggiornamento di `received_at` e `status`. | NOTIFY-INBOUND-INV-2 |
| NOTIFY-INBOUND-INV-3 | Il raw MIME e' salvato su `Storage::disk('local')` in `inbound/{provider}/Y/m/d/{uuid}.eml` e il path finisce in `raw_path`; body vuoto → `raw_path` null. | — (non dimostrato) |
| NOTIFY-INBOUND-INV-4 | Payload non riconosciuto (non Postmark/Mailgun/MIME) → 422 e nessuna riga creata. | — (non dimostrato) |
| NOTIFY-INBOUND-INV-5 | Senza `Message-ID` non c'e' dedup: ogni invio crea una riga nuova e non tocca le email gia' salvate. | NOTIFY-INBOUND-INV-5 |

## Effetti collaterali

- `INSERT`/`UPDATE` su `inbound_emails`.
- Scrittura file su disco locale (`inbound/...`).
- `Log::warning('notify.inbound.parse_failed')` sui payload non parsabili.

## Errori

- `401` — token errato o `inbound_token` non configurato.
- `422` — payload non interpretabile.

## Non fa

- Non instrada la posta verso altri moduli: salva e basta (l'eventuale smistamento e' del progetto).
- Non pulisce gli `.eml`: la retention e' una policy esterna.
- Non invia email: e' solo il lato in ingresso.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Mail/ProcessInboundMailAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/render-notification-template-string-action.md`

---
title: "Contratto — RenderNotificationTemplateStringAction"
type: contract
action: "Modules\\Notify\\Actions\\RenderNotificationTemplateStringAction"
module: Notify
status: accepted
tags: [contract, action, notify, template, placeholder, sicurezza]
created: 2026-11-26
updated: 2026-11-26
---

# RenderNotificationTemplateStringAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/RenderNotificationTemplateStringAction.php`. Sostituzione sicura
dei segnaposto `{{ ... }}` nei template di notifica da database: niente `Blade::render`,
quindi niente esecuzione di PHP (DCP-283).

## Input

- `string $template`: testo del template.
- `array<string, mixed> $data`: valori per i segnaposto.

## Output

- `string`: template con i placeholder risolti (scalar/`Stringable` → `e()` escaped);
  tutto il resto resta testo invariato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TPL-INV-1 | Solo `{{ nome }}`, `{{ $nome }}` e percorsi con punti (`user.address.city`) sono sostituiti: niente chiamate, operatori, indici, `->`, virgolette. | NOTIFY-TPL-INV-1 |
| NOTIFY-TPL-INV-2 | Un'espressione non ammessa resta **come testo** nel risultato e logga `Log::warning`; non viene eseguita. Limite noto: i test provano che non si esegue nulla; il `Log::warning` è asserito solo per variabili mancanti o non stampabili (INV-3, INV-4). | NOTIFY-TPL-INV-2 |
| NOTIFY-TPL-INV-3 | Variabile mancante in `$data` → stringa vuota + warning; `null` → stringa vuota senza warning. Limite noto: «`null` senza warning» non è asserito. | NOTIFY-TPL-INV-3 |
| NOTIFY-TPL-INV-4 | Valori non stampabili (array, oggetto non `Stringable`) → vuoto + warning. Limite noto: coperto l'array; l'oggetto non `Stringable` no. | NOTIFY-TPL-INV-4 |
| NOTIFY-TPL-INV-5 | `{{{ }}}`, `{!! !!}`, direttive `@php/@if/@include` e triple graffe non sono toccate. Limite noto: «non toccate» è asserito per `@php`; per le altre forme il test prova solo che non si esegue codice. | NOTIFY-TPL-INV-5 |
| NOTIFY-TPL-INV-6 | I valori scalar sono escapati con `e()`: stesso escaping di `{{ }}` Blade. | — (non dimostrato) |

## Effetti collaterali

- `Log::warning` su espressione non ammessa, variabile mancante o non stampabile.

## Errori

- Nessuna eccezione: `preg_replace_callback` fallita ritorna il template originale.

## Non fa

- Non esegue Blade: e' la ragione di esistere (anti `{{ system('id') }}`).
- Non supporta `{{!! !!}}` unescaped o espressioni complesse.
- Non valida il template: un placeholder errato resta testo.


---

## Fonte: `docs/contracts/schedule-push-notification-action.md`

---
title: "Contratto — SchedulePushNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SchedulePushNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, schedulazione, cache]
created: 2026-11-26
updated: 2026-11-26
---

# SchedulePushNotificationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SchedulePushNotificationAction.php`. Programma un invio push
futuro: salva il payload in cache e accoda `SendScheduledPushNotificationAction` con delay.

## Input

- `array $tokens`: lista device token.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.
- `DateTime $scheduleTime`: istante di esecuzione.

## Output

- `string $jobId`: id univoco `push_{uniqid}` usato come chiave cache e argomento del job.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHSCHED-INV-1 | La cache `scheduled_push:{jobId}` contiene `tokens`, `notification->toArray()`, `data`, `schedule_time` (timestamp) e scade a `$scheduleTime`. | — (non dimostrato) |
| NOTIFY-PUSHSCHED-INV-2 | Il job e' `ActionJob(SendScheduledPushNotificationAction, [$jobId])` con `->delay($scheduleTime)`: stesso istante della cache. | — (non dimostrato) |
| NOTIFY-PUSHSCHED-INV-3 | `$jobId` e' univoco per chiamata (`uniqid('push_', true)`). | — (non dimostrato) |

## Effetti collaterali

- `Cache::put` con TTL = scheduleTime.
- Dispatch di un `ActionJob` in coda ritardata.

## Errori

- Errori di cache/dispatch propagano al chiamante.

## Non fa

- Non invia subito: il push parte solo quando il job esegue `SendScheduledPushNotificationAction`.
- Non valida `$scheduleTime`: un istante nel passato produce un job immediato e cache gia' scaduta.


---

## Fonte: `docs/contracts/send-360dialog-whatsapp-action.md`

---
title: "Contratto — Send360dialogWhatsAppAction"
type: contract
action: "Modules\\Notify\\Actions\\WhatsApp\\Send360dialogWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, 360dialog]
created: 2026-11-26
updated: 2026-11-26
---

# Send360dialogWhatsAppAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/Send360dialogWhatsAppAction.php`. Invio WhatsApp via
360dialog (`waba.360dialog.io/v1/messages`), header `D360-API-KEY`.

## Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `from` (non usato), `type`
  (`text`, `template`, `media`), `template`, `media`.
- Costruttore richiede `services.360dialog.api_key`.

## Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WA360-INV-1 | `api_key` mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WA360-INV-2 | Payload: `to=recipient`; `text`→`{type:'text', text:{body}}`; `template`→`{type:'template', template}`; `media`→tipo dedotto dall'estensione (`image`/`video`/`audio`/`document`) con `link`+`caption`. | — (non dimostrato) |
| NOTIFY-WA360-INV-3 | `success` = HTTP 2xx; `message_id` da `messages[0].id`. | — (non dimostrato) |
| NOTIFY-WA360-INV-4 | `ClientException` → `success=false`, `error` da `errors[0].message`, log warning. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso `waba.360dialog.io/v1/messages`.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

## Errori

- `Exception`: api_key mancante nel costruttore.
- HTTP errori → `success=false` (non rilanciati).

## Non fa

- Non usa `whatsapp.from`: il sender e' configurato lato provider.
- Non gestisce `type` ignoti: il payload resta `{to}` soltanto.


---

## Fonte: `docs/contracts/send-agiletelecom-sms-action.md`

---
title: "Contratto — SendAgiletelecomSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendAgiletelecomSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, agiletelecom]
created: 2026-11-26
updated: 2026-11-26
---

# SendAgiletelecomSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendAgiletelecomSMSAction.php`. Implementa `SmsActionContract`:
delega integralmente a `SendAgiletelecomSMSv2Action` (API JSON).

## Input

- `SmsData $data`: `recipient`, `body`, `from` opzionale.

## Output

- `array<string, mixed>`: identico a quello di `SendAgiletelecomSMSv2Action` ( oggi `[]`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-AGILE-INV-1 | L'esecuzione e' sempre quella di `SendAgiletelecomSMSv2Action`: nessuna logica propria. | — (non dimostrato) |
| NOTIFY-AGILE-INV-2 | Implementa `Modules\Notify\Models\Contracts\SmsActionContract` (firma `execute(SmsData): array`). | — (non dimostrato) |
| NOTIFY-AGILE-INV-3 | Queueable (`QueueableAction`). | — (non dimostrato) |

## Effetti collaterali

- Quelli di `SendAgiletelecomSMSv2Action` (POST HTTPS a `secure.agiletelecom.com`).

## Errori

- Quelle dell'engine v2 (Http client errors propagano).

## Non fa

- Non usa l'API v1: e' solo un alias verso v2.
- Non valida `SmsData`: lo fa il chiamante o il Data object.


---

## Fonte: `docs/contracts/send-agiletelecom-sms-v1-action.md`

---
title: "Contratto — SendAgiletelecomSMSv1Action"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendAgiletelecomSMSv1Action"
module: Notify
status: accepted
tags: [contract, action, notify, sms, agiletelecom, legacy]
created: 2026-11-26
updated: 2026-11-26
---

# SendAgiletelecomSMSv1Action

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendAgiletelecomSMSv1Action.php`. Invio SMS Agile Telecom API v1
(`securesend_v1.aspx`, form POST) — variante legacy.

## Input

- `SmsData $data`: `recipient` (normalizzato), `body`.
- Credenziali da `AgiletelecomData::make()` (`username`, `password`, `sender`).

## Output

- `array<string, mixed>`: sempre `[]` (la risposta HTTP non e' letta).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-AGILEV1-INV-1 | Endpoint fisso `https://secure.agiletelecom.com/securesend_v1.aspx`, POST `form_params`. | — (non dimostrato) |
| NOTIFY-AGILEV1-INV-2 | `smsGATEWAY` e' fisso `'H'` (qualita' alta); `smsNUMBER` e' normalizzato da `SMS\NormalizePhoneNumberAction`. | — (non dimostrato) |
| NOTIFY-AGILEV1-INV-3 | Il client Guzzle ha `timeout=2.0` e header gzip/no-cache/keep-alive. | — (non dimostrato) |
| NOTIFY-AGILEV1-INV-4 | La risposta HTTP non e' letta: il ritorno e' sempre `[]` e un 2xx con errore applicativo non viene notato. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso secure.agiletelecom.com.

## Errori

- Eccezioni Guzzle (`ClientException`) propagano; nessuna eccezione applicativa.

## Non fa

- Non legge la risposta: l'esito reale e' perso.
- Non e' il default: `SendAgiletelecomSMSAction` usa v2.


---

## Fonte: `docs/contracts/send-agiletelecom-sms-v2-action.md`

---
title: "Contratto — SendAgiletelecomSMSv2Action"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendAgiletelecomSMSv2Action"
module: Notify
status: accepted
tags: [contract, action, notify, sms, agiletelecom]
created: 2026-11-26
updated: 2026-11-26
---

# SendAgiletelecomSMSv2Action

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendAgiletelecomSMSv2Action.php`. Invio SMS Agile Telecom API
JSON (`/services/sms/send`) — variante corrente, usata da `SendAgiletelecomSMSAction`.

## Input

- `SmsData $data`: `recipient` (normalizzato), `body`.
- `AgiletelecomData::make()` per `sender` e `getAuthHeaders()`.

## Output

- `array<string, mixed>`: sempre `[]` (la risposta non e' letta ne' loggata).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-AGILEV2-INV-1 | Endpoint fisso `https://secure.agiletelecom.com/services/sms/send`, POST JSON via `Http` facade. | — (non dimostrato) |
| NOTIFY-AGILEV2-INV-2 | Payload: `messages[0].destinations=[normalized]`, `sender` da config, `body` = `SmsData->body`. | — (non dimostrato) |
| NOTIFY-AGILEV2-INV-3 | `smsNUMBER` normalizzato da `SMS\NormalizePhoneNumberAction` prima dell'invio. | — (non dimostrato) |
| NOTIFY-AGILEV2-INV-4 | Header auth e timeout vengono da `AgiletelecomData` (`getAuthHeaders()`, `timeout`). | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso secure.agiletelecom.com.

## Errori

- Eccezioni `Http` propagano; nessuna gestione dell'esito applicativo.

## Non fa

- Non legge la risposta: `credit`/`processedMessages` della API sono ignorati.
- Non e' l'unico punto di invio Agile: `SendAgiletelecomSMSAction` e' l'alias pubblico.


---

## Fonte: `docs/contracts/send-appointment-notification-action.md`

---
title: "Contratto — SendAppointmentNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\SendAppointmentNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, appointment, stub]
created: 2026-11-26
updated: 2026-11-26
---

# SendAppointmentNotificationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendAppointmentNotificationAction.php`. Action **non implementata**:
i modelli del dominio appuntamenti (`Patient`, `Appointment` del progetto ospite) non esistono
in questo modulo, quindi non invia nulla.

## Input

- `Model $appointment`: il record appuntamento (generico `Model`, nessun tipo specifico).
- `string $type`: tipo di notifica (`confermato`, `annullato`, `promemoria`, ...).
- `array<string, mixed> $additionalData`: dati aggiuntivi.

## Output

- `false` sempre: il metodo esce presto perche' i modelli paziente non sono disponibili.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-APPT-INV-1 | Nessun invio parte da questa Action: il corpo prova a risolvere `Patient::with('user')` (commentato) e ritorna `false` dopo un `Log::debug`. | NOTIFY-APPT-INV-1 |
| NOTIFY-APPT-INV-2 | `$tries = 3` e' dichiarato per la coda, ma senza invio non ha effetto osservabile. | — (non dimostrato) |
| NOTIFY-APPT-INV-3 | Un'eccezione interna non propaga: e' catturata, loggata come `error` e il metodo ritorna `false`. | — (non dimostrato) |

## Effetti collaterali

- `Log::debug('Notification service not fully implemented ...')` a ogni chiamata.
- `Log::error` se l'esecuzione lancia.

## Errori

- Nessuna eccezione esce: tutti gli errori diventano `false` + log.

## Non fa

- Non invia notifiche: e' uno stub dichiarato in attesa dei modelli del progetto ospite.
- Non scrive dati.
- Non e' il punto di invio degli appuntamenti: chi deve notificare usa le Action di `SendNotification*`.


---

## Fonte: `docs/contracts/send-botman-telegram-action.md`

---
title: "Contratto — SendBotmanTelegramAction"
type: contract
action: "Modules\\Notify\\Actions\\Telegram\\SendBotmanTelegramAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram, botman]
created: 2026-11-26
updated: 2026-11-26
---

# SendBotmanTelegramAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendBotmanTelegramAction.php`. Invio Telegram via Guzzle
diretto alla Bot API — **non** usa la libreria BotMan, nonostante il nome.

## Input

- `TelegramData $telegramData`: stessi campi di `SendOfficialTelegramAction`.
- Stessa config: `services.telegram.token`, `api_url`, `telegram.*`.

## Output

- `array`: come `SendOfficialTelegramAction` — `success`+`message_id`+`response`+`vars`
  oppure `success=false`+`error`+`error_code`+`status_code`+`vars`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TGBOT-INV-1 | Token mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TGBOT-INV-2 | Stessa mappatura endpoint/payload di Official (`sendMessage` default, media → `sendPhoto`/`sendVideo`/`sendDocument`/`sendAudio`/`sendAnimation`). | — (non dimostrato) |
| NOTIFY-TGBOT-INV-3 | `success = responseData['ok'] === true`; `ClientException` → array `success=false` + warning log. | — (non dimostrato) |
| NOTIFY-TGBOT-INV-4 | Differenza dal gemello: `json_decode` con fallback `?: []` e `??`/`isset` piu' difensivi sui campi `result.message_id`/`description`/`error_code`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso la Bot API.
- `Log::debug('Telegram BotMan inviato con successo')` / `Log::warning('Errore invio Telegram BotMan')`.
- `$this->vars` mutato.

## Errori

- `Exception`: token mancante.
- HTTP errors → `success=false` (non rilanciati).

## Non fa

- Non usa BotMan framework: e' una chiamata REST identica alle altre due Action Telegram.
- Non ha logica di retry o code.


---

## Fonte: `docs/contracts/send-duocircle-mail-action.md`

---
title: "Contratto — SendDuocircleMailAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\Engines\\Duocircle\\SendDuocircleMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, duocircle, stub]
created: 2026-11-26
updated: 2026-11-26
---

# SendDuocircleMailAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Engines/Duocircle/SendDuocircleMailAction.php`. Engine mail
Duocircle **non implementato** (WIP): usato dal dispatcher `SendMailAction` con driver `duocircle`.

## Input

- `array<string, mixed> $vars`: le chiavi stringa diventano proprieta' pubbliche
  (`from`, `to`, `body`, `vars` unite a `$this->vars`).

## Output

- Nessuno: il metodo non ritorna mai un valore utile.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-DUOCIRCLE-INV-1 | L'esecuzione finisce sempre con `RuntimeException('WIP ...')`: nessuna email parte da questo engine. | — (non dimostrato) |
| NOTIFY-DUOCIRCLE-INV-2 | Le proprieta' pubbliche vengono popolate da `$vars` prima del throw (stessa convenzione degli altri engine). | — (non dimostrato) |

## Effetti collaterali

- Nessuno: nessuna chiamata di rete, nessuna scrittura.

## Errori

- `RuntimeException` sempre: e' il comportamento attuale del WIP.

## Non fa

- Non invia email: e' un segnaposto in attesa dell'implementazione Duocircle.
- Non usa la configurazione SMTP: nessun transport viene costruito.


---

## Fonte: `docs/contracts/send-facebook-whatsapp-action.md`

---
title: "Contratto — SendFacebookWhatsAppAction"
type: contract
action: "Modules\\Notify\\Actions\\WhatsApp\\SendFacebookWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, facebook, meta]
created: 2026-11-26
updated: 2026-11-26
---

# SendFacebookWhatsAppAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendFacebookWhatsAppAction.php`. Invio WhatsApp via Meta
Cloud API (`graph.facebook.com/v17.0/{phone_number_id}/messages`), Bearer token.

## Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `type` (`text`, `template`, `media`).
- Costruttore richiede `services.facebook.access_token` e `phone_number_id`.

## Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WAFB-INV-1 | `access_token` o `phone_number_id` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WAFB-INV-2 | Payload fisso `messaging_product='whatsapp'`, `recipient_type='individual'`, `to=recipient`; `text`→`preview_url=false`+`body`; `template`→`template`; `media`→sempre `type='image'` con `image.link` (non deduce video/audio/doc). | — (non dimostrato) |
| NOTIFY-WAFB-INV-3 | `success` = HTTP 2xx; `message_id` da `messages[0].id`. | — (non dimostrato) |
| NOTIFY-WAFB-INV-4 | `ClientException` → `success=false`, `error` da `error.message`, log warning. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso graph.facebook.com.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

## Errori

- `Exception`: credenziali mancanti nel costruttore.
- HTTP errori → `success=false`.

## Non fa

- Non deduce il tipo media: tutto `media` va come `image`.
- Non usa `whatsapp.from`: il numero mittente e' `phone_number_id` della configurazione.


---

## Fonte: `docs/contracts/send-firebase-push-now-action.md`

---
title: "Contratto — SendFirebasePushNowAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendFirebasePushNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendFirebasePushNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendFirebasePushNowAction.php`. Usata dalla pagina `SendPushNotification` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

## Input

- `string $token`: token FCM del dispositivo.
- `string $title`, `string $body`, `?string $imageUrl`.
- `array<string, mixed> $data`: payload `data` (valori convertiti in stringa, chiavi vuote scartate).
- `bool $highPriority`.

## Output

- `array{token: string, response: array<array-key, mixed>}`: risposta di Firebase (`name` del messaggio).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHNOW-INV-1 | Invio sincrono con `Kreait\Firebase\Contract\Messaging::send()` (FCM v1), non con la catena FCM legacy. | NOTIFY-PUSHNOW-INV-1 |
| NOTIFY-PUSHNOW-INV-2 | Token, titolo o testo vuoti → `InvalidArgumentException`. | NOTIFY-PUSHNOW-INV-2 |
| NOTIFY-PUSHNOW-INV-3 | Errori di Firebase (token non valido, progetto non configurato) risalgono al chiamante. | NOTIFY-PUSHNOW-INV-3 |

## Effetti collaterali

- Una richiesta a Firebase Cloud Messaging.

## Errori

- `InvalidArgumentException` (INV-2); eccezioni Kreait (`MessagingException`, `FirebaseException`).

## Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.


---

## Fonte: `docs/contracts/send-gammu-sms-action.md`

---
title: "Contratto — SendGammuSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendGammuSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, gammu, process]
created: 2026-11-26
updated: 2026-11-26
---

# SendGammuSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendGammuSMSAction.php`. Invio SMS via Gammu CLI
(`gammu-smsd-inject`-style: `sendsms TEXT`) eseguito come `Process` locale.

## Input

- `SmsData $smsData`: `recipient`, `body`.
- Costruttore richiede `GammuData::make()` con `path` e `config` configurati
  (`sms.php`), piu' `sms.from`, `sms.timeout`. Non legge `sms.debug`: la proprieta'
  `$debug` e' stata rimossa nella #800 perche' nessun ramo la consultava.

## Output

- `array{status_code: int|null, status_txt: string}`: exit code del processo e output.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-GAMMU-INV-1 | `path` o `config` Gammu mancanti → `Exception` nel costruttore (l'Action non si costruisce). | — (non dimostrato) |
| NOTIFY-GAMMU-INV-2 | Il numero e' normalizzato a `+39...`/`+...` (stessa regola di NetfunSendAction: `00`→`+39`, senza `+`→`+39`). | — (non dimostrato) |
| NOTIFY-GAMMU-INV-3 | Il body e' scritto in un file temporaneo (`tempnam(sys_get_temp_dir(),'sms_')`) passato come `-text`: mai sulla riga di comando. | — (non dimostrato) |
| NOTIFY-GAMMU-INV-4 | Il file temporaneo e' sempre cancellato (`unlink`) sia in successo sia in errore. | — (non dimostrato) |
| NOTIFY-GAMMU-INV-5 | `Process::isSuccessful()` falso → `Exception('Gammu error: ...')` con stderr. | — (non dimostrato) |

## Effetti collaterali

- File temporaneo in `sys_get_temp_dir()` (cancellato dopo).
- Processo OS `gammu` con `-c <config> sendsms TEXT <numero> -text <file>`.
- Invio SMS reale tramite il modem Gammu configurato.

## Errori

- `Exception`: config mancante, processo fallito, eccezione interna (con file temp ripulito).

## Non fa

- Non usa HTTP: e' l'unico provider "locale" (SIM/modem).
- Non valida il contenuto oltre a scriverlo nel file.


---

## Fonte: `docs/contracts/send-mail-action.md`

---
title: "Contratto — SendMailAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\SendMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, engine]
created: 2026-11-26
updated: 2026-11-26
---

# SendMailAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailAction.php`. Dispatcher verso l'engine email
`Engines\{Driver}\Send{Driver}MailAction` (default `duocircle`, WIP).

## Input

- `string $to`: destinatario.
- `?string $body`: corpo.
- `array<string, mixed> $vars`: variabili; le chiavi stringa diventano anche proprieta' pubbliche
  dell'Action (e sono unite a `$this->vars`).
- `?string $from`, `string $driver`: mittente e driver (`duocircle`, ...).

## Output

- `void`: l'esito e' quello dell'engine delegato.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAIL-INV-1 | Il nome della classe engine e' derivato da `$driver` (`Str::studly`) nel namespace `Modules\Notify\Actions\Mail\Engines\<Driver>\Send<Driver>MailAction`. | — (non dimostrato) |
| NOTIFY-MAIL-INV-2 | Driver senza engine o engine senza `execute()` → `Assert::classExists` fallisce oppure `RuntimeException`. | — (non dimostrato) |
| NOTIFY-MAIL-INV-3 | Le chiavi stringa di `$vars` sovrascrivono le proprieta' pubbliche omonime prima del dispatch. | — (non dimostrato) |

## Effetti collaterali

- Quelli dell'engine risolto (oggi `SendDuocircleMailAction` lancia sempre `RuntimeException`).

## Errori

- `RuntimeException`/`AssertionFailedException`: engine mancante, privo di `execute()`, o il WIP
  dell'engine Duocircle.

## Non fa

- Non compone il messaggio: solo instrada al driver.
- Non ha fallback: senza engine l'invio fallisce.
- Non e' il percorso principale: `SendNotificationAction` (canale `mail`) usa la Notification facade.


---

## Fonte: `docs/contracts/send-mail-template-now-action.md`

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


---

## Fonte: `docs/contracts/send-mailtrap-mail-action.md`

---
title: "Contratto — SendMailtrapMailAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\SendMailtrapMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, raw, test]
created: 2026-11-26
updated: 2026-11-26
---

# SendMailtrapMailAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailtrapMailAction.php`. Invio email **raw** (`Mail::raw`)
tramite il mailer/driver configurato (es. Mailtrap in sandbox).

## Input

- `string $to`: destinatario; deve essere non vuoto.
- `string $body`: corpo testuale (verificato `Assert::string`, non vuoto).
- `array<string, mixed> $vars`: chiavi stringa → proprieta' pubbliche (include `$from` se passato).
- `?string $from`: mittente (assegnato alla proprieta', non applicato al `Message`).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILTRAP-INV-1 | Ogni invio ha subject fisso `'Test Email'`: non e' un template, e' un test/manuale. | — (non dimostrato) |
| NOTIFY-MAILTRAP-INV-2 | `$to` vuoto dentro la closure `Mail::raw` lancia `InvalidArgumentException` prima del send. | — (non dimostrato) |
| NOTIFY-MAILTRAP-INV-3 | `$body` deve essere stringa non vuota: `Assert::string` fallisce altrimenti. | — (non dimostrato) |

## Effetti collaterali

- `Mail::raw` → invio reale sul driver `mail.default` configurato (in test: Mailtrap/sandbox).

## Errori

- `InvalidArgumentException`: destinatario vuoto.
- `AssertionFailedException`: `$body` non stringa.
- Eccezioni del transport SMTP propagano.

## Non fa

- Non usa template ne' HTML: solo testo raw.
- Non imposta `From`: il mittente resta quello del mailer configurato.
- Non e' per produzione: e' lo strumento di verifica (cluster Filament `Test`).


---

## Fonte: `docs/contracts/send-netfun-sms-action.md`

---
title: "Contratto — SendNetfunSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendNetfunSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, netfun]
created: 2026-11-26
updated: 2026-11-26
---

# SendNetfunSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendNetfunSMSAction.php`. Invio SMS Netfun via
`smsviainternet.it` con `NormalizePhoneNumberAction`, log dei fallimenti e
detezione dell'esito nel campo `error` del body JSON.

## Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `sms.drivers.netfun.token` (stringa), `api_url` opzionale,
  `sms.from`, `sms.timeout`. Non legge `sms.debug`: la proprieta' `$debug` e' stata
  rimossa nella #800 perche' nessun ramo la consultava.

## Output

- `array{status_code: int, status_txt: string}`: HTTP status e body grezzo.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NETFUNSMS-INV-1 | `token` mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-NETFUNSMS-INV-2 | `recipient` passa sempre da `SMS\NormalizePhoneNumberAction` (prefisso 39 se non internazionale). | — (non dimostrato) |
| NOTIFY-NETFUNSMS-INV-3 | Body JSON: `api_token`, `sender`, `text_template` (body senza HTML, UTF-8), `async=true`, `utf8_enabled=true`, `destinations[0].number`. | — (non dimostrato) |
| NOTIFY-NETFUNSMS-INV-4 | Netfun risponde HTTP 200 anche su errore applicativo: l'esito e' `error` assente/`0`/`'0'`/`false` nel body; se diverso → `Log::channel('daily')->error` con request redacted (`api_token` → `***redacted***`). Limite noto: provata la classificazione dell'esito (`error` 0 → ok; `error` diverso, HTTP 500, corpo non JSON → fallimento); il log con `api_token` oscurato e `error` assente non sono asserite. | NOTIFY-NETFUNSMS-INV-4 |
| NOTIFY-NETFUNSMS-INV-5 | `ClientException` Guzzle → `Exception` con suffisso `[line][class]`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso l'endpoint Netfun.
- `Log::channel('daily')->error` sulle risposte non riuscite.
- `$this->vars` mutato.

## Errori

- `Exception`: token mancante, errore HTTP client.

## Non fa

- Non implementa `SmsData->reference`/`placeholders`: la API batch e' usata per un solo destinatario.
- Non e' `NetfunSendAction` (quello e' la variante in `Actions/` senza log e con normalizzazione `+39` interna).


---

## Fonte: `docs/contracts/send-nexmo-sms-action.md`

---
title: "Contratto — SendNexmoSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendNexmoSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, nexmo]
created: 2026-11-26
updated: 2026-11-26
---

# SendNexmoSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendNexmoSMSAction.php`. Invio SMS Nexmo (`/sms/json`,
Vonage API) con chiavi `NexmoData`.

## Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `NexmoData` con `key` e `secret` configurati.

## Output

- `array{status_code: int, status_txt: string}`: HTTP status e body grezzo.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NEXMO-INV-1 | `key` o `secret` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-NEXMO-INV-2 | `to`: `00`→`+39...`, senza `+`→`+39...` (prefisso italiano hardcoded). | — (non dimostrato) |
| NOTIFY-NEXMO-INV-3 | POST form a `{baseUrl}/sms/json` con `api_key`, `api_secret`, `to`, `from` (o `sms.from` default), `text`, `type='unicode'`. | — (non dimostrato) |
| NOTIFY-NEXMO-INV-4 | Timeout da `NexmoData::getTimeout()`; `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso l'API Nexmo.
- `$this->vars` mutato.

## Errori

- `Exception`: credenziali mancanti, errore HTTP client.

## Non fa

- Non usa `NormalizePhoneNumberAction`: la regola `+39` e' duplicata nel metodo.
- Non interpreta il body JSON di risposta (Nexmo risponde 200 anche con errori applicativi).


---

## Fonte: `docs/contracts/send-notification-action.md`

---
title: "Contratto — SendNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\SendNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, template, canali]
created: 2026-11-26
updated: 2026-11-26
---

# SendNotificationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendNotificationAction.php`. Unico orchestratore di invio da template su piu'
canali (`mail`, `database`, `sms`); `NotificationManager` e i consumer lo delegano a lui.

## Input

- `Model $recipient`: destinatario Eloquent; deve esporre i metodi di routing del canale
  (`routeNotificationForMail`, `routeNotificationForSms`) per `mail`/`sms`.
- `string $templateCode`: `code` di un `NotificationTemplate` attivo.
- `array $data`: dati per compilare il template.
- `array $channels`: canali da usare; se vuoto si usano quelli del template.
- `array $options`: opzioni passate alla `GenericNotification` (per `mail` si fondono con `text_view`).

## Output

- Il primo `Notification` (modello) persistito dal canale `database`, oppure `null` se il template
  non va inviato o nessun canale ha prodotto un record.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SEND-INV-1 | Il template si risolve per `code` + `is_active = true`; se assente o inattivo parte `NotificationTemplateNotFoundException` e non si invia nulla. Limite noto: provato il template assente (`NotificationManagerTest`, classe e messaggio); il caso `is_active = false` non è coperto. | NOTIFY-SEND-INV-1 |
| NOTIFY-SEND-INV-2 | Se `NotificationTemplate::shouldSend($data)` e' falso l'Action ritorna `null` senza toccare nessun canale. Limite noto: `SendNotificationActionTest` («returns false when template should not send») si aspetta `false` ma l'Action ritorna `null`: il test è obsoleto e non prova la regola. | — (non dimostrato) |
| NOTIFY-SEND-INV-3 | Un canale che fallisce non interrompe gli altri: l'eccezione e' loggata (`Log::error`) e il ciclo continua. | — (non dimostrato) |
| NOTIFY-SEND-INV-4 | Canale sconosciuto: `sendViaChannel` lancia `Exception("Canale X non supportato")`, catturata e loggata come INV-3. | — (non dimostrato) |
| NOTIFY-SEND-INV-5 | Il canale `database` scrive sempre una riga `notifications` con `channels = ['database']`, `status = SENT`, `sent_at = now()` e `data` con subject, body, `template_code`, `template_id`, `payload`, `options`. Limite noto: `SendNotificationActionTest` («dispatches database notification») si aspetta `true` e `GenericNotification`, ma il canale `database` ritorna il modello salvato: il test è obsoleto e non prova la regola. | — (non dimostrato) |

## Effetti collaterali

- Canale `mail`: `GenericNotification` via `Notification` facade (o `$recipient->notify()` se esiste).
- Canale `sms`: idem con messaggio testuale (max 320 caratteri, troncato a 317 + `...`).
- Canale `database`: `INSERT` su `notifications`.
- `Log::error` per ogni canale fallito.

## Errori

- `NotificationTemplateNotFoundException`: template mancante o inattivo (prima di ogni invio).
- Eccezioni per canale (destinatario senza routing, email/telefono vuoto, canale non supportato):
  catturate e loggate, non rilanciate.

## Non fa

- Non risolve il destinatario: il chiamante passa il model.
- Non supporta `whatsapp`, `telegram`, `push`: solo `mail`, `database`, `sms`.
- Non e' idempotente: una seconda chiamata invia di nuovo.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/SendNotificationAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/send-notification-to-recipient-action.md`

---
title: "Contratto — SendNotificationToRecipientAction"
type: contract
action: "Modules\\Notify\\Actions\\SendNotificationToRecipientAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail]
created: 2026-11-26
updated: 2026-11-26
---

# SendNotificationToRecipientAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendNotificationToRecipientAction.php`. Inoltra una `Notification` Laravel a un indirizzo email
nudo (destinatario anonimo), per i moduli che non hanno un modello destinatario.

## Input

- `string $recipient`: indirizzo email del destinatario (non un modello Eloquent).
- `Illuminate\Notifications\Notification $notification`: la notifica da inoltrare.
- `?string $locale`: accettato ma non usato (vedi INV-4).

## Output

- `true` dopo l'inoltro al dispatcher Laravel. Non dice se la mail sia stata consegnata: la consegna dipende dal canale
  della notifica e dalla coda.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-RECIPIENT-INV-1 | L'indirizzo è validato con `Assert::email` prima di ogni invio: un indirizzo non valido lancia `InvalidArgumentException` e non parte nessuna notifica. | NOTIFY-RECIPIENT-INV-1 |
| NOTIFY-RECIPIENT-INV-2 | La notifica va a un destinatario anonimo con rotta `mail` uguale a `$recipient` (`Notification::route('mail', $recipient)->notify($notification)`). | NOTIFY-RECIPIENT-INV-2 |
| NOTIFY-RECIPIENT-INV-3 | Se l'inoltro non solleva eccezioni, l'Action ritorna sempre `true`. | NOTIFY-RECIPIENT-INV-3 |
| NOTIFY-RECIPIENT-INV-4 | `$locale` non ha effetto: l'Action non imposta nessuna lingua (commento nel codice: «AnonymousNotifiable non supporta ->locale()»); la lingua dipende dalla `Notification`. Limite noto: il parametro è nella firma ma è morto. | — (non dimostrato) |

## Effetti collaterali

- Inoltra la `Notification` tramite la facade `Notification` sul canale `mail`: dispatch immediato, oppure in coda se la
  notifica implementa `ShouldQueue`.
- Tratta un dato personale (l'indirizzo email) ma non lo salva: nessuna riga in `notifications`.

## Errori

- `InvalidArgumentException` (da `Webmozart\Assert`) con messaggio «Recipient must be valid email address» per un
  indirizzo non valido.
- Le eccezioni del dispatcher o del mailer risalgono al chiamante: l'Action non le cattura.

## Non fa

- Non risolve modelli destinatario né altri canali oltre a `mail`.
- Non persiste un `Notification` Eloquent, non fa retry propri e non verifica la consegna.
- Non applica il locale richiesto.


---

## Fonte: `docs/contracts/send-nutgram-telegram-action.md`

---
title: "Contratto — SendNutgramTelegramAction"
type: contract
action: "Modules\\Notify\\Actions\\Telegram\\SendNutgramTelegramAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram, nutgram]
created: 2026-11-26
updated: 2026-11-26
---

# SendNutgramTelegramAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendNutgramTelegramAction.php`. Invio Telegram via Guzzle
diretto alla Bot API — **non** usa la libreria Nutgram, nonostante il nome.

## Input

- `TelegramData $telegramData`: stessi campi di `SendOfficialTelegramAction`.
- Stessa config: `services.telegram.token`, `api_url`, `telegram.*`.

## Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `error_code`+`status_code`+`vars`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TGNUT-INV-1 | Token mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TGNUT-INV-2 | Stessa mappatura endpoint/payload di Official e Botman. | — (non dimostrato) |
| NOTIFY-TGNUT-INV-3 | `json_decode` senza fallback `?: []`: se la risposta non e' JSON, `responseData` resta `mixed`/non-array e `['ok']` non c'e' — `success` sara' `false` di fatto. | — (non dimostrato) |
| NOTIFY-TGNUT-INV-4 | `ClientException` → `success=false` con `description`/`error_code` default grezzi (meno cast difensivi di Botman). | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso la Bot API.
- `Log::debug('Telegram Nutgram inviato con successo')` / `Log::warning('Errore invio Telegram Nutgram')`.
- `$this->vars` mutato.

## Errori

- `Exception`: token mancante.
- HTTP errors → `success=false`.

## Non fa

- Non usa Nutgram framework: e' una chiamata REST identica alle altre due Action Telegram.
- Non valida il JSON di risposta oltre a `json_decode`.


---

## Fonte: `docs/contracts/send-official-telegram-action.md`

---
title: "Contratto — SendOfficialTelegramAction"
type: contract
action: "Modules\\Notify\\Actions\\Telegram\\SendOfficialTelegramAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram]
created: 2026-11-26
updated: 2026-11-26
---

# SendOfficialTelegramAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendOfficialTelegramAction.php`. Invio messaggi Telegram
Bot API ufficiale (`api.telegram.org`), implementa `TelegramProviderActionContract`.

## Input

- `TelegramData $telegramData`: `chatId`, `type` (`text` default, `photo`, `video`,
  `document`, `audio`, `animation`), `text`, `media`, `parseMode`, `replyToMessageId`,
  `replyMarkup`, `disableNotification`, `disableWebPagePreview`.
- Costruttore richiede `services.telegram.token` e opzionali `api_url`, `telegram.parse_mode`,
  `telegram.timeout`. Non legge `telegram.debug`: la proprieta' `$debug` e' stata
  rimossa nella #800 perche' nessun ramo la consultava.

## Output

- `array`: `success`+`message_id`+`response`+`vars` su 2xx; `success=false`+`error`+
  `error_code`+`status_code`+`vars` su `ClientException`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TG-INV-1 | Token mancante in config → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TG-INV-2 | L'endpoint e' `/bot{token}/send{Method}`: `sendMessage` per default e per type ignoti, `sendPhoto`/`sendVideo`/`sendDocument`/`sendAudio`/`sendAnimation` per i media. | — (non dimostrato) |
| NOTIFY-TG-INV-3 | Per `text`: `text`, `parse_mode` (data o config), `disable_web_page_preview`. Per media: `$payload[type] = media[0]`, `caption=text`, `parse_mode`. | — (non dimostrato) |
| NOTIFY-TG-INV-4 | `reply_markup` e' sempre `json_encode` della structure; `reply_to_message_id` solo se non nullo. | — (non dimostrato) |
| NOTIFY-TG-INV-5 | `success` e' `responseData['ok'] === true`, non il solo HTTP 2xx. | — (non dimostrato) |
| NOTIFY-TG-INV-6 | `ClientException` non propaga: ritorna `success=false` con `error`/`error_code`/`status_code` e logga `Log::warning`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso `api.telegram.org` (o `api_url` configurato).
- `Log::debug` su successo, `Log::warning` su errore HTTP.
- `$this->vars` mutato (status_code, status_txt, response_data o error_*).

## Errori

- `Exception`: token mancante nel costruttore.
- Errori HTTP tradotti in array `success=false` (non rilanciati).

## Non fa

- Non usa SDK: Guzzle diretto.
- Non gestisce webhook in ingresso (quello e' `Console\Commands\TelegramWebhook`).
- Non e' diverso da Botman/Nutgram nel protocollo: le tre classi chiamano la stessa Bot API.


---

## Fonte: `docs/contracts/send-plivo-sms-action.md`

---
title: "Contratto — SendPlivoSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendPlivoSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, plivo]
created: 2026-11-26
updated: 2026-11-26
---

# SendPlivoSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendPlivoSMSAction.php`. Invio SMS Plivo con Basic Auth
(`auth_id`/`auth_token`).

## Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `PlivoData` con `auth_id` e `auth_token`.

## Output

- `array{status_code: int, status_txt: string}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PLIVO-INV-1 | `auth_id` o `auth_token` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-PLIVO-INV-2 | `to`: `00`→`+39`, senza `+`→`+39`; `from` = `SmsData->from` o `sms.from` default. | — (non dimostrato) |
| NOTIFY-PLIVO-INV-3 | POST JSON a `{baseUrl}/v1/Account/{auth_id}/Message/` con `src`, `dst`, `text`; auth Basic. | — (non dimostrato) |
| NOTIFY-PLIVO-INV-4 | `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso api.plivo.com.
- `$this->vars` mutato.

## Errori

- `Exception`: credenziali mancanti, errore HTTP.

## Non fa

- Non usa `NormalizePhoneNumberAction`: regola `+39` duplicata.
- Non interpreta la risposta applicativa.


---

## Fonte: `docs/contracts/send-push-to-all-users-action.md`

---
title: "Contratto — SendPushToAllUsersAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushToAllUsersAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, broadcast]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushToAllUsersAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToAllUsersAction.php`. Prova a inviare a tutti i
token attivi registrati — ma `getAllActiveTokens()` e' uno stub che ritorna `[]`.

## Input

- `PushNotificationData $notification`: titolo, body, icon, ecc.
- `array<string, mixed> $data`: dati aggiuntivi del payload.

## Output

- `array{success: bool, message: string}` se non ci sono token: sempre
  `{success:false, message:'No active tokens found'}` oggi.
- Altrimenti la mappa per piattaforma di `SendPushToDevicesAction::execute()`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHALL-INV-1 | `getAllActiveTokens()` ritorna sempre `[]`: l'azione non puo' mai inviare, solo riportare "nessun token". | NOTIFY-PUSHALL-INV-1 |
| NOTIFY-PUSHALL-INV-2 | Con token (futuro), delega integralmente a `SendPushToDevicesAction`. | — (non dimostrato) |
| NOTIFY-PUSHALL-INV-3 | Nessun token attivo → `success=false` con messaggio esplicito, mai eccezione. | — (non dimostrato) |

## Effetti collaterali

- Nessuno oggi: lo stub non legge DB ne' invia.

## Errori

- Nessuna eccezione: il ramo "nessun token" e' un ritorno normale.

## Non fa

- Non registra token: non esiste uno store collegato.
- Non e' un broadcast reale: e' un wrapper pronto per quando `getAllActiveTokens()` sara' implementato.


---

## Fonte: `docs/contracts/send-push-to-device-action.md`

---
title: "Contratto — SendPushToDeviceAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushToDeviceAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, token]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushToDeviceAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToDeviceAction.php`. Invia a un singolo token su
**tutte** le piattaforme (`fcm`, `apns`, `webpush`) — non deduce la piattaforma.

## Input

- `string $token`: device token.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

## Output

- `array<string, array>`: chiave = piattaforma; valore = esito di
  `SendPushToPlatformAction` o `{success:false, error}` su eccezione.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHDEV-INV-1 | Prova sempre tutte e 3 le piattaforme (`fcm`, `apns`, `webpush`): non c'e' rilevamento del token. | NOTIFY-PUSHDEV-INV-1 |
| NOTIFY-PUSHDEV-INV-2 | Eccezione su una piattaforma → `{success:false, error}` in quella chiave + `Log::error`; le altre proseguono. | — (non dimostrato) |
| NOTIFY-PUSHDEV-INV-3 | `apns`/`webpush` ritornano sempre `success:true` simulato (nessun transport reale). Limite noto: asserito `success: true` per apns e webpush, non la natura simulata. | NOTIFY-PUSHDEV-INV-3 |

## Effetti collaterali

- FCM: POST HTTP reale. APNs/WebPush: `Log::notice` simulato.
- `Log::error` per piattaforma fallita.

## Errori

- Eccezioni per-piattaforma catturate: non escono mai dall'Action.

## Non fa

- Non deduce la piattaforma dal token (lo fa `SendPushToDevicesAction`).
- Non restituisce un singolo esito: e' una mappa per piattaforma.


---

## Fonte: `docs/contracts/send-push-to-devices-action.md`

---
title: "Contratto — SendPushToDevicesAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushToDevicesAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, batch]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushToDevicesAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToDevicesAction.php`. Invia a piu' token raggruppati
per piattaforma (rilevata dal formato del token) e li processa uno a uno.

## Input

- `array $tokens`: lista di device token.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

## Output

- `array<string, array>`: chiave = piattaforma; valore = `{success, sent, failed, total,
  results}` o `{success:false, error, sent:0, failed:N}` su eccezione batch.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHBATCH-INV-1 | Piattaforma dedotta da `detectPlatform`: 64 char hex → `apns`; >100 char con `:` → `fcm`; altrimenti `webpush`. | — (non dimostrato) |
| NOTIFY-PUSHBATCH-INV-2 | I token sono inviati **uno a uno** via `SendPushToPlatformAction` (non c'e' multicast HTTP): `sent`/`failed` contano i risultati. | — (non dimostrato) |
| NOTIFY-PUSHBATCH-INV-3 | `success` di piattaforma = `failed === 0`; un token fallito non ferma gli altri. | — (non dimostrato) |
| NOTIFY-PUSHBATCH-INV-4 | Eccezione a livello batch → `{success:false, sent:0, failed:count(tokens)}` + `Log::error`. | — (non dimostrato) |

## Effetti collaterali

- Chiamate HTTP FCM per ogni token `fcm`; log simulato per `apns`/`webpush`.
- `Log::error` su fallimenti.

## Errori

- Eccezioni per-token catturate in `results[]`; eccezione batch catturata in piattaforma.

## Non fa

- Non usa multicast FCM: e' N richieste HTTP.
- Non valida i token: un token malformato va a `webpush` di default.


---

## Fonte: `docs/contracts/send-push-to-platform-action.md`

---
title: "Contratto — SendPushToPlatformAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushToPlatformAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, fcm, apns, webpush]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushToPlatformAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToPlatformAction.php`. Invio push su una piattaforma
(`fcm`, `apns`, `webpush`) per un singolo token.

## Input

- `string $platform`: `fcm` | `apns` | `webpush`.
- `string $token`: device token o topic.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

## Output

- `array`: FCM → `{success, message_id, response}`; APNs/WebPush → `{success, message, platform}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHPLAT-INV-1 | Piattaforma sconosciuta → `Exception("Unsupported platform")`. | — (non dimostrato) |
| NOTIFY-PUSHPLAT-INV-2 | FCM: POST a `NotifyConfigData->fcm_url` con `Authorization: key={notify.fcm.server_key}`; `to`, `notification{title,body,icon,sound,badge}`, `data`, `priority`, `ttl` (default `high`/3600). | — (non dimostrato) |
| NOTIFY-PUSHPLAT-INV-3 | FCM risponde 200 con `failure > 0` → `Exception` (il legacy API conferma l'invio anche se rifiutato): `success` e' vero solo se `failure` assente/0. | NOTIFY-PUSHPLAT-INV-3 |
| NOTIFY-PUSHPLAT-INV-4 | `PromiseInterface` in risposta → `->wait()`: mai un promise nudo. | — (non dimostrato) |
| NOTIFY-PUSHPLAT-INV-5 | `apns`/`webpush` non hanno transport: delegano a `LogSimulatedPushDeliveryAction` e ritornano `success:true` con messaggio "simulated". Limite noto: il test prova `success: true`, non il messaggio «simulated». | NOTIFY-PUSHPLAT-INV-5 |

## Effetti collaterali

- FCM: POST HTTP reale. APNs/WebPush: `Log::notice` simulato.

## Errori

- `Exception`: piattaforma sconosciuta, risposta FCM non-`Response`, HTTP non 2xx, `failure > 0`.

## Non fa

- Non aggrega: un solo token, una piattaforma.
- Non invia davvero ad APNs/WebPush: e' simulazione cosciente.


---

## Fonte: `docs/contracts/send-push-to-topic-action.md`

---
title: "Contratto — SendPushToTopicAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushToTopicAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, topic]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushToTopicAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToTopicAction.php`. Invia a un topic su tutte le
piattaforme; solo FCM ha topic reale, APNs/WebPush sono simulati.

## Input

- `string $topic`: nome del topic FCM.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

## Output

- `array<string, array>`: chiave = piattaforma; FCM → `{success, message_id, topic}`;
  APNs/WebPush → `{success, message, topic, platform}` simulati.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHTOPIC-INV-1 | Prova sempre `fcm`, `apns`, `webpush`: eccezione su una → `{success:false, error}` + log, le altre proseguono. | — (non dimostrato) |
| NOTIFY-PUSHTOPIC-INV-2 | FCM usa `to: "/topics/{topic}"` sullo stesso endpoint/key di `SendPushToPlatformAction`. | — (non dimostrato) |
| NOTIFY-PUSHTOPIC-INV-3 | APNs/WebPush non hanno pub/sub: la consegna e' simulata via `LogSimulatedPushDeliveryAction` (nessuna tabella sottoscrizioni esiste). | NOTIFY-PUSHTOPIC-INV-3 |
| NOTIFY-PUSHTOPIC-INV-4 | Piattaforma sconosciuta nel match → `Exception` (mai raggiunta: lista fissa). | — (non dimostrato) |

## Effetti collaterali

- FCM: POST HTTP reale. APNs/WebPush: `Log::notice` simulato.
- `Log::error` su fallimento per piattaforma.

## Errori

- Eccezioni per-piattaforma catturate in `results[platform]`; HTTP FCM errato → eccezione gestita.

## Non fa

- Non gestisce sottoscrizioni: FCM topic e' solo un alias server-side.
- Non valida il nome del topic.


---

## Fonte: `docs/contracts/send-push-with-targeting-action.md`

---
title: "Contratto — SendPushWithTargetingAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushWithTargetingAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, targeting, stub]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushWithTargetingAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushWithTargetingAction.php`. Invio push ai token che
soddisfano `PushCriteriaData` — la risoluzione e' un **stub**: ritorna sempre `[]`.

## Input

- `PushCriteriaData $criteria`: criteri di targeting (`platform` ecc.).
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

## Output

- `array{success:false, message:'No tokens found matching criteria'}` sempre oggi.
- Altrimenti la mappa di `SendPushToDevicesAction` (se i criteri risolvessero token).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHTGT-INV-1 | `getTokensByCriteria()` ritorna sempre `[]`: nessun token viene mai risolto, nessun invio parte. | NOTIFY-PUSHTGT-INV-1 |
| NOTIFY-PUSHTGT-INV-2 | `platform` non in `fcm|apns|webpush` → `Log::warning` "piattaforma non supportata"; altrimenti `Log::notice` "nessuno store collegato". | NOTIFY-PUSHTGT-INV-2 |
| NOTIFY-PUSHTGT-INV-3 | Se un giorno risolvesse token, delega a `SendPushToDevicesAction` (raggruppamento per piattaforma). | — (non dimostrato) |

## Effetti collaterali

- Solo log (`warning`/`notice`): nessuna scrittura, nessun invio.

## Errori

- Nessuna eccezione: il ramo "nessun token" e' un ritorno normale.

## Non fa

- Non esiste uno store device-token collegato: e' un placeholder dichiarato.
- Non distingue i due motivi di insuccesso per il chiamante (solo per il log).


---

## Fonte: `docs/contracts/send-push-with-template-action.md`

---
title: "Contratto — SendPushWithTemplateAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendPushWithTemplateAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, template]
created: 2026-11-26
updated: 2026-11-26
---

# SendPushWithTemplateAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushWithTemplateAction.php`. Invia push da template
predefiniti (`ticket_created`, `ticket_updated`, `ticket_resolved`) con sostituzione
`{{variabile}}` in title/body.

## Input

- `string $templateId`: id del template (tre hardcoded).
- `array $tokens`: lista device token.
- `array<string, mixed> $variables`: valori per `{{key}}` in title/body.

## Output

- Mappa per piattaforma di `SendPushToDevicesAction`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHTPL-INV-1 | Template sconosciuto → `Exception("Template {id} not found")`, nessun invio. Limite noto: il test controlla `Exception`, non il messaggio. | NOTIFY-PUSHTPL-INV-1 |
| NOTIFY-PUSHTPL-INV-2 | Solo 3 template esistono (`ticket_created`, `ticket_updated`, `ticket_resolved`): sono hardcoded nel metodo, non in DB. | — (non dimostrato) |
| NOTIFY-PUSHTPL-INV-3 | Le variabili sostituiscono `{{key}}` (con doppie graffe) solo in `title` e `body`, non in `data`/`icon`. | — (non dimostrato) |
| NOTIFY-PUSHTPL-INV-4 | `data.type` del payload e' il nome del template (`ticket_created` ecc.). | — (non dimostrato) |

## Effetti collaterali

- Quelli di `SendPushToDevicesAction` (HTTP FCM, log simulato APNs/WebPush).

## Errori

- `Exception`: template sconosciuto.

## Non fa

- Non legge template dal DB: e' una tabella interna fissa.
- Non valida `$variables`: un placeholder non sostituito resta `{{key}}` nel testo.


---

## Fonte: `docs/contracts/send-record-notification-action.md`

---
title: "Contratto — SendRecordNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\SendRecordNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, record, canali]
created: 2026-11-26
updated: 2026-12-20
---

# SendRecordNotificationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendRecordNotificationAction.php`. Invia `RecordNotification`
a un singolo record su piu' canali, risolvendo il destinatario da `ChannelEnum`.

## Input

- `Model $record`: il record da notificare (es. cliente); deve esporre i campi che
  `ChannelEnum::getRecipient()` legge.
- `string $mailTemplateSlug`: slug del mail template usato da `RecordNotification`.
- `array<int, ChannelEnum|string> $channels`: canali; valori che non sono `ChannelEnum` sono saltati.
- `array<string, mixed> $data = []`: segnaposti extra del template (Mustache), fusi con gli
  attributi del record via `RecordNotification::mergeData()`; es. `privacy_disclaimer`
  dell'invito Quaeris (module_quaeris_fila5#192). Vuoto = comportamento invariato.
- `array<string, string> $mailHeaders = []`: header aggiuntivi del solo messaggio mail, via
  `RecordNotification::withMailHeaders()` → `SpatieEmail::headers()`. Ammessi solo nomi `X-...` e valori
  di una riga (≤ 255 caratteri); il resto e' scartato (`RecordNotification::sanitizeMailHeaders()`).
  Uso: `X-MJ-CustomID` degli inviti CAWI, che Mailjet restituisce nel webhook
  (quaeris-tv/base_quaeris_fila5#607). Vuoto = comportamento invariato.

## Output

- `list<ChannelEnum>`: i canali messi davvero in coda (con destinatario). Un canale scelto ma assente dalla lista
  e' stato saltato perche' il record non ha quel recapito (story 0058).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-RECORD-INV-1 | La chiave di routing e' `$channelEnum->value` (es. `mail`, `sms`), mai la FQCN del canale custom: `via()` e `SmsChannel::send()` cercano il destinatario sotto quel nome. Limite noto: il test prova solo il canale `mail`. | NOTIFY-RECORD-INV-1 |
| NOTIFY-RECORD-INV-2 | Destinatario assente o vuoto per un canale: quel canale e' saltato, gli altri proseguono. | — (non dimostrato) |
| NOTIFY-RECORD-INV-3 | Elementi di `$channels` che non sono `ChannelEnum` sono ignorati (nessun dispatch). | NOTIFY-RECORD-INV-3 |
| NOTIFY-RECORD-INV-5 | Gli header `$mailHeaders` arrivano sulla notifica solo se `X-...` e di una riga: CR/LF, header standard e valori vuoti sono scartati. | test «gli header mail X-...» in `SendRecordNotificationActionTest` |
| NOTIFY-RECORD-INV-4 | Una sola istanza di `RecordNotification` per record, riusata su tutti i canali validi. | — (non dimostrato) |

## Effetti collaterali

- `Notification::route($canale, $to)->notify($notification)` per ogni canale con destinatario.
- Invii reali verso mail/SMS/etc. secondo i driver configurati.

## Errori

- Nessuna eccezione prevista per input non validi: canali e destinatari non validi sono saltati.
- Errori dei provider propagano dalla facade `Notification` (dipende dal canale).

## Non fa

- Non itera su piu' record: e' il compito di `SendRecordsNotificationAction`.
- Non risolve il mail template: lo fa `RecordNotification` a partire dallo slug.
- Non sa se il provider accetta l'invio: `RecordNotification` e' in coda (`ShouldQueue`), l'esito reale e' nel worker
  (job falliti in Job › Jobs Falliti).


---

## Fonte: `docs/contracts/send-records-notification-action.md`

---
title: "Contratto — SendRecordsNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\SendRecordsNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, bulk, record]
created: 2026-11-26
updated: 2026-12-14
---

# SendRecordsNotificationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendRecordsNotificationAction.php`. Versione bulk di
`SendRecordNotificationAction`: compone l'Action singola per ogni record della collection.

## Input

- `Collection<int, Model> $records`: record da notificare (es. clienti selezionati).
- `string $templateSlug`: slug del mail template.
- `array<int, string> $channels`: canali (`mail`, `sms`, `whatsapp`, ...).

## Output

- `SendNotificationBulkResultData` con `successCount` (canali messi davvero in coda), `errorCount`, `errors`
  (`{record, channel, error}`), `totalProcessed = count($records) * count($channels)`, `skippedByChannel`
  (record saltati per canale perche' senza recapito, es. `['mail' => 7]`), `recordsReached` (record con almeno un canale
  in coda). I canali stringa sono convertiti in `ChannelEnum` (quelli sconosciuti scartati) prima dell'invio (story 0058).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-BULK-INV-1 | Ogni record passa da `SendRecordNotificationAction`: nessun invio duplicato o bypass della logica per-canale. | NOTIFY-BULK-INV-1 |
| NOTIFY-BULK-INV-2 | Un record che lancia non ferma il batch: i suoi canali contano tutti come falliti e si prosegue col successivo. | NOTIFY-BULK-INV-2 |
| NOTIFY-BULK-INV-3 | `successCount` cresce dei canali che l'Action singola ha messo in coda; i canali scelti ma non in coda crescono `skippedByChannel`; `errorCount` cresce di `count($channels)` per record fallito. | NOTIFY-BULK-INV-3 |
| NOTIFY-BULK-INV-4 | Il nome del record nei messaggi di errore viene da `name`, poi `company_name`, poi `title`, poi la chiave primaria. Limite noto: i test coprono `name` e la chiave primaria, non `company_name` e `title`. | NOTIFY-BULK-INV-4 |
| NOTIFY-BULK-INV-5 | E' possibile accodarla con `->onQueue(...)`: usa `QueueableAction`. | — (non dimostrato) |

## Effetti collaterali

- Un round di `Notification::route()->notify()` per record e canale con destinatario.
- Invii reali verso i provider configurati.

## Errori

- Eccezione di `SendRecordNotificationAction::execute()` su un record: conteggiata per tutti i
  canali del record, registrata in `errors`, non rilanciata.

## Non fa

- Non mostra nulla: la notifica Filament con i numeri la manda `SendRecordsNotificationBulkAction::resultNotification()`.
- Non deduplica record: la collection e' iterata cosi' com'e'.
- Non e' atomica: i record precedenti a un fallimento restano inviati.


---

## Fonte: `docs/contracts/send-scheduled-push-notification-action.md`

---
title: "Contratto — SendScheduledPushNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\Push\\SendScheduledPushNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, schedulazione]
created: 2026-11-26
updated: 2026-11-26
---

# SendScheduledPushNotificationAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendScheduledPushNotificationAction.php`. Esegue l'invio di un
push schedulato: legge `scheduled_push:{jobId}` dalla cache e delega a
`SendPushToDevicesAction`. Coppia di `SchedulePushNotificationAction`.

## Input

- `string $jobId`: chiave della entry cache scritta dallo scheduler.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SCHEDSEND-INV-1 | Cache mancante → `Log::warning('Scheduled push notification not found')` e ritorno normale, nessun invio. | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-2 | Payload malformato (non array, `tokens`/`notification`/`data` non array) → `Assert` fallisce → `Log::error` + `Cache::forget` + rilancio. | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-3 | La cache `scheduled_push:{jobId}` e' **sempre** cancellata dopo l'esecuzione, sia in successo sia in errore (una sola esecuzione). | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-4 | `tokens` e' filtrato a sole stringhe prima dell'invio; `notification` e' ricostruita via `PushNotificationData::from`. | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-5 | `failed()` (hook QueueableAction su fallimento definitivo) logga `Log::error` senza toccare la cache (gia' pulita). | — (non dimostrato) |

## Effetti collaterali

- `Cache::get`/`Cache::forget` su `scheduled_push:{jobId}`.
- Invio push reale via `SendPushToDevicesAction`.
- `Log::debug`/`warning`/`error`.

## Errori

- Eccezione su payload o invio → loggata, cache pulita, eccezione rilanciata
  (il job puo' ritentare secondo la configurazione coda).

## Non fa

- Non schedula: e' solo l'esecutore.
- Non ritenta su cache mancante: un job senza payload e' solo un warning.


---

## Fonte: `docs/contracts/send-slack-now-action.md`

---
title: "Contratto — SendSlackNowAction"
type: contract
action: "Modules\\Notify\\Actions\\Slack\\SendSlackNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, slack, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendSlackNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Slack/SendSlackNowAction.php`. Usata dalla pagina `SendSlack` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

## Input

- `string $text`: testo.
- `?string $webhookUrl`: Incoming Webhook; se vuoto si usa il bot token.
- `?string $channel`: canale per il bot token; vuoto = `services.slack.notifications.channel`.

## Output

- `array{transport: 'webhook'|'chat.postMessage', channel: string|null, response: array<string, mixed>|string}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SLACKNOW-INV-1 | Webhook se presente, altrimenti `chat.postMessage` con `Bearer` = `services.slack.notifications.bot_user_oauth_token`. | NOTIFY-SLACKNOW-INV-1 |
| NOTIFY-SLACKNOW-INV-2 | HTTP non 2xx o `ok: false` → `RuntimeException` con lo stato o l'errore Slack. | NOTIFY-SLACKNOW-INV-2 |
| NOTIFY-SLACKNOW-INV-3 | Testo vuoto, oppure ne' webhook ne' token+canale → `InvalidArgumentException` che lo dice. | NOTIFY-SLACKNOW-INV-3 |

## Effetti collaterali

- Una POST HTTP a Slack (timeout 15 s).

## Errori

- `InvalidArgumentException` (INV-3), `RuntimeException` (INV-2).

## Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.


---

## Fonte: `docs/contracts/send-sms-action.md`

---
title: "Contratto — SendSmsAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendSmsAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, dispatcher, engine]
created: 2026-11-26
updated: 2026-11-26
---

# SendSmsAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendSmsAction.php`. Dispatcher legacy (ex `SmsService`) verso
`Actions\SMS\SmsEngines\{Driver}Engine` via reflection: `make()` → `setLocalVars()` →
`send()` → `getVars()`.

## Input

- `array<string, mixed> $vars`: variabili; `to`, `from`, `body` (stringhe) diventano le
  proprieta' pubbliche omonime e sono mergeate in `$this->vars`.
- `string $driver = 'netfun'`: nome del motore.

## Output

- `array<string, mixed>`: `$this->vars` dopo l'invio (incluse le chiavi stringa del
  `getVars()` dell'engine).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSDISP-INV-1 | Il nome engine e' `\\Modules\\Notify\\Actions\\SMS\\SmsEngines\\{Studly}Engine`: namespace senza engine popolati → `RuntimeException` su `class_exists`. Limite noto: il test prova la `RuntimeException` senza engine, non il nome dell'engine costruito. | NOTIFY-SMSDISP-INV-1 |
| NOTIFY-SMSDISP-INV-2 | L'engine deve avere `make()` statico e i metodi `setLocalVars`, `send`, `getVars`: altrimenti `RuntimeException`. | — (non dimostrato) |
| NOTIFY-SMSDISP-INV-3 | La chiamata e' per reflection (`ReflectionClass::getMethod()->invoke`), non per interfaccia: il docblock dichiara che il comportamento e' preservato as-is dal Service. | — (non dimostrato) |
| NOTIFY-SMSDISP-INV-4 | Solo chiavi stringa del risultato `getVars()` entrano in `$this->vars`. | — (non dimostrato) |

## Effetti collaterali

- Quelli dell'engine risolto (oggi nessuno: il namespace `SmsEngines` e' vuoto e l'azione
  lancia sempre `RuntimeException`).

## Errori

- `RuntimeException`: engine mancante, `make()` assente, metodi mancanti, `ReflectionException`.

## Non fa

- Non implementa motori: e' solo il dispatcher.
- Non usa `SmsActionContract`: i provider concreti (`Send*SMSAction`) implementano
  `SmsData`-based contract, non questo flusso a variabili.


---

## Fonte: `docs/contracts/send-sms-factor-sms-action.md`

---
title: "Contratto — SendSmsFactorSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendSmsFactorSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, smsfactor]
created: 2026-11-26
updated: 2026-11-26
---

# SendSmsFactorSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendSmsFactorSMSAction.php`. Invio SMS SMSFactor con token
auth (`SmsFactorData::getAuthHeaders()`).

## Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `SmsFactorData` con `token` configurato.

## Output

- `array{status_code: int, status_txt: string}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSFACTOR-INV-1 | `token` mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-SMSFACTOR-INV-2 | `to`: `00`→`+39`, senza `+`→`+39`; `sender` = `SmsData->from` o `sms.from`. | — (non dimostrato) |
| NOTIFY-SMSFACTOR-INV-3 | POST JSON a `{baseUrl}/messages` con `text`, `sender`, `recipients[0].phone`, `type='sms'`; header da `getAuthHeaders()`. | — (non dimostrato) |
| NOTIFY-SMSFACTOR-INV-4 | `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso l'API SMSFactor.
- `$this->vars` mutato.

## Errori

- `Exception`: token mancante, errore HTTP.

## Non fa

- Non usa `NormalizePhoneNumberAction`: regola `+39` duplicata.
- Non interpreta la risposta.


---

## Fonte: `docs/contracts/send-sms-now-action.md`

---
title: "Contratto — SendSmsNowAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendSmsNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendSmsNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendSmsNowAction.php`. Usata dalla pagina `SendSms` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

## Input

- `string $recipient`: numero destinatario.
- `?SmsDriverEnum $driver`: driver; `null` = `SmsDriverEnum::getDefault()` (`config('sms.default')`).
- `string $body`: testo libero (ignorato se c'e' un template).
- `?string $from`: mittente; con template vuoto = `SpatieEmail::buildSmsFrom()`.
- `?Model $record`, `?string $templateSlug`, `array<string, mixed> $data`: template `sms_template`
  di un MailTemplate e dati per i placeholder.

## Output

- `array{driver: string, recipient: string, body: string, response: array<string, mixed>}`:
  `response` e' il ritorno di `SmsActionContract::execute()` del provider.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSNOW-INV-1 | Invio sincrono tramite `SmsActionFactory::create($driver->value)`: nessun job in coda; driver `null` = `SmsDriverEnum::getDefault()`. | NOTIFY-SMSNOW-INV-1 |
| NOTIFY-SMSNOW-INV-2 | Destinatario o testo vuoti → `InvalidArgumentException`. | NOTIFY-SMSNOW-INV-2 |
| NOTIFY-SMSNOW-INV-3 | Con template il testo e' `SpatieEmail::buildSms()`; template senza `sms_template` → `InvalidArgumentException` che nomina lo slug. | NOTIFY-SMSNOW-INV-3 |
| NOTIFY-SMSNOW-INV-4 | Errori del provider risalgono al chiamante. | — (sorgente: nessun catch) |

## Effetti collaterali

- Invio reale tramite il provider; quelli di `SpatieEmail` per i template (`firstOrCreate`, `counter`).

## Errori

- `InvalidArgumentException` (INV-2, INV-3); eccezioni del provider e di `SmsActionFactory` (driver fuori enum).

## Non fa

- Non normalizza il numero e non ritenta: e' pensata per le prove.


---

## Fonte: `docs/contracts/send-telegram-now-action.md`

---
title: "Contratto — SendTelegramNowAction"
type: contract
action: "Modules\\Notify\\Actions\\Telegram\\SendTelegramNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendTelegramNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendTelegramNowAction.php`. Usata dalla pagina `SendTelegram` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

## Input

- `string $chatId`, `string $text`: chat e testo.
- `?TelegramDriverEnum $driver`: `null` = `TelegramDriverEnum::getDefault()` (`notify.telegram.default`).
- `?string $parseMode`, `bool $disableWebPagePreview`, `bool $disableNotification`.

## Output

- `array{driver: string, chat_id: string, response: array<string, mixed>}`: `response` e' il ritorno del provider.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TELEGRAMNOW-INV-1 | Invio sincrono con l'Action di `TelegramDriverEnum::actionClass()`: nessun job. | NOTIFY-TELEGRAMNOW-INV-1 |
| NOTIFY-TELEGRAMNOW-INV-2 | Chat ID o testo vuoti → `InvalidArgumentException` prima del provider. | NOTIFY-TELEGRAMNOW-INV-2 |
| NOTIFY-TELEGRAMNOW-INV-3 | Driver `null` → default da `notify.telegram.default` (mai `telegram.default` dell'SDK). | NOTIFY-TELEGRAMNOW-INV-3 |

## Effetti collaterali

- Chiamata HTTP all'API Telegram del driver scelto.

## Errori

- `InvalidArgumentException` (INV-2); eccezioni del provider (token, chat inesistente) risalgono.

## Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.


---

## Fonte: `docs/contracts/send-twilio-sms-action.md`

---
title: "Contratto — SendTwilioSMSAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\SendTwilioSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, twilio]
created: 2026-11-26
updated: 2026-11-26
---

# SendTwilioSMSAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendTwilioSMSAction.php`. Invio SMS Twilio (`Messages.json`,
REST 2010-04-01) con Basic Auth `account_sid`/`auth_token`.

## Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `TwilioData` con `account_sid` e `auth_token`.

## Output

- `array{status_code: int, status_txt: string}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TWILIO-INV-1 | `account_sid` o `auth_token` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TWILIO-INV-2 | `to`: `00`→`+39` (via `mb_substr`), senza `+`→`+39`; `From` = `SmsData->from` o `sms.from`. | — (non dimostrato) |
| NOTIFY-TWILIO-INV-3 | POST form a `{baseUrl}/2010-04-01/Accounts/{sid}/Messages.json` con `To`, `From`, `Body`. | — (non dimostrato) |
| NOTIFY-TWILIO-INV-4 | `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso api.twilio.com.
- `$this->vars` mutato.

## Errori

- `Exception`: credenziali mancanti, errore HTTP.

## Non fa

- Non usa `NormalizePhoneNumberAction`: regola `+39` duplicata.
- Non interpreta la risposta (il `sid` del messaggio resta nel body).


---

## Fonte: `docs/contracts/send-twilio-whatsapp-action.md`

---
title: "Contratto — SendTwilioWhatsAppAction"
type: contract
action: "Modules\\Notify\\Actions\\WhatsApp\\SendTwilioWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, twilio]
created: 2026-11-26
updated: 2026-11-26
---

# SendTwilioWhatsAppAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendTwilioWhatsAppAction.php`. Invio WhatsApp via Twilio
(`Messages.json`) con prefisso `whatsapp:` su `To`/`From` e Basic Auth.

## Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `from` opzionale, `media`.
- Costruttore richiede `services.twilio.account_sid` e `auth_token`; `whatsapp.from` opzionale.

## Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WATW-INV-1 | `account_sid` o `auth_token` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WATW-INV-2 | `To`/`From` sono sempre `'whatsapp:'.$numero`: il prefisso e' aggiunto qui, non nel Data. | — (non dimostrato) |
| NOTIFY-WATW-INV-3 | Payload form: `To`, `From`, `Body`, `MediaUrl` (solo `media[0]` se presente). | — (non dimostrato) |
| NOTIFY-WATW-INV-4 | `message_id` = `responseData['sid']`; `ClientException` → `success=false` con `error` da `message`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso api.twilio.com.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

## Errori

- `Exception`: credenziali mancanti.
- HTTP errori → `success=false`.

## Non fa

- Non supporta template WhatsApp: solo `Body`/`MediaUrl`.
- Non normalizza il numero: si affida al formato `whatsapp:+...` del chiamante.


---

## Fonte: `docs/contracts/send-vonage-whatsapp-action.md`

---
title: "Contratto — SendVonageWhatsAppAction"
type: contract
action: "Modules\\Notify\\Actions\\WhatsApp\\SendVonageWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, vonage]
created: 2026-11-26
updated: 2026-11-26
---

# SendVonageWhatsAppAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendVonageWhatsAppAction.php`. Invio WhatsApp via Vonage
Messages API (`api.nexmo.com/v1/messages`) con Basic Auth `api_key`/`api_secret`.

## Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `from` opzionale, `type`
  (`text`, `media`, `template`), `template`, `media`.
- Costruttore richiede `services.vonage.api_key` e `api_secret`.

## Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WAVON-INV-1 | `api_key` o `api_secret` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WAVON-INV-2 | `from`/`to` sono oggetti `{type:'whatsapp', number}`; default `text` con `content:{type:'text', text:body}`. | — (non dimostrato) |
| NOTIFY-WAVON-INV-3 | `media` → `content:{type:<image|video|audio|file>, <type>:{url, caption}}` con tipo dedotto dall'estensione; `template` → `content:{type:'template', template}`. | — (non dimostrato) |
| NOTIFY-WAVON-INV-4 | `message_id` = `message_uuid`; `ClientException` → `success=false` con `error` da `title`. | — (non dimostrato) |

## Effetti collaterali

- POST HTTPS verso api.nexmo.com.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

## Errori

- `Exception`: credenziali mancanti.
- HTTP errori → `success=false`.

## Non fa

- Non antepone `whatsapp:` ai numeri: il `type` e' nel payload JSON.
- Non valida la `template`: la passa cosi' com'e' al provider.


---

## Fonte: `docs/contracts/send-whats-app-now-action.md`

---
title: "Contratto — SendWhatsAppNowAction"
type: contract
action: "Modules\\Notify\\Actions\\WhatsApp\\SendWhatsAppNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, test-cluster]
created: 2026-12-11
updated: 2026-12-11
---

# SendWhatsAppNowAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendWhatsAppNowAction.php`. Usata dalla pagina `SendWhatsApp` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

## Input

- `string $recipient`, `string $body`: destinatario e testo.
- `?WhatsAppDriverEnum $driver`: `null` = `WhatsAppDriverEnum::getDefault()` (`notify.whatsapp.default`).
- `?string $from`: mittente.

## Output

- `array{driver: string, recipient: string, response: array<string, mixed>}`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WHATSAPPNOW-INV-1 | Invio sincrono con l'Action di `WhatsAppDriverEnum::actionClass()`: nessun job. | NOTIFY-WHATSAPPNOW-INV-1 |
| NOTIFY-WHATSAPPNOW-INV-2 | Destinatario o testo vuoti → `InvalidArgumentException`. | NOTIFY-WHATSAPPNOW-INV-2 |
| NOTIFY-WHATSAPPNOW-INV-3 | Driver `null` → default da `notify.whatsapp.default`. | NOTIFY-WHATSAPPNOW-INV-3 |

## Effetti collaterali

- Chiamata HTTP all'API del provider WhatsApp scelto.

## Errori

- `InvalidArgumentException` (INV-2); eccezioni del provider risalgono.

## Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.


---

## Fonte: `docs/contracts/sms-normalize-phone-number-action.md`

---
title: "Contratto — SMS\\NormalizePhoneNumberAction"
type: contract
action: "Modules\\Notify\\Actions\\SMS\\NormalizePhoneNumberAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, telefono, normalizzazione]
created: 2026-11-26
updated: 2026-11-26
---

# SMS\NormalizePhoneNumberAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/NormalizePhoneNumberAction.php`. Normalizza un numero per gli
SMS provider: riconosce il formato internazionale e applica il prefisso `39` altrimenti.

## Input

- `string $phoneNumber`: numero grezzo (string, non nullable).

## Output

- `string`: `+<cifre>` internazionale.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSNORM-INV-1 | Inizio con `+` o `00` → internazionale: le parentesre e i non-digits sono rimossi, i `+`/`00` iniziali non contano come zeri. Limite noto: coperti `+39…` e `+1…`; parentesi e prefisso `00` non sono asserite. | NOTIFY-SMSNORM-INV-1 |
| NOTIFY-SMSNORM-INV-2 | Numero senza prefisso internazionale → `39` anteposto se non c'e' gia', poi `+`. | NOTIFY-SMSNORM-INV-2 |
| NOTIFY-SMSNORM-INV-3 | `ltrim(..., '0')` dopo la pulizia: gli zeri iniziali sono sempre tolti. | — (non dimostrato) |
| NOTIFY-SMSNORM-INV-4 | Numero senza cifre dopo la pulizia → `Assert::notEmpty` fallisce (eccezione). | NOTIFY-SMSNORM-INV-4 |
| NOTIFY-SMSNORM-INV-5 | Funzione pura: nessun effetto collaterale. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `AssertionFailedException`: numero senza cifre residue.
- `preg_replace`/`preg_match` falliti → `Assert::string`.

## Non fa

- Non valida il numero: solo format.
- Non e' la variante generica: `Actions\NormalizePhoneNumberAction` (prefix `+39` su `0...`)
  ha regole diverse — usare quella per contesti non-SMS.


---

## Fonte: `docs/contracts/smtp-mail-send-action.md`

---
title: "Contratto — SmtpMailSendAction"
type: contract
action: "Modules\\Notify\\Actions\\SmtpMailSendAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, smtp, rimosso]
created: 2026-11-26
updated: 2026-11-26
---

# SmtpMailSendAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SmtpMailSendAction.php`. Action **disabilitata**: il corpo e'
rimpiazzato da un `RuntimeException` dopo la rimozione di un debug `dddx`.

## Input

- `string $_to`, `string $_subject`, `string $_body`: parametri mantenuti per firma,
  non usati.

## Output

- Nessuno: lancia sempre.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMTP-INV-1 | `execute()` lancia sempre `RuntimeException('Removed debug dddx')`: nessun invio SMTP parte da qui. | — (non dimostrato) |
| NOTIFY-SMTP-INV-2 | Il codice SMTP originale (transport `SmtpData`, `Mailer`, `Email`) e' commentato, non cancellato: e' il riferimento per un eventuale ripristino. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- `RuntimeException` sempre.

## Non fa

- Non invia email: e' un tombstone, non un'invio SMTP.
- Non sostituisce `SendMailAction`/`SendMailtrapMailAction`: chi deve inviare usa quelli.


---

## Fonte: `docs/contracts/try-duocircle-mail-action.md`

---
title: "Contratto — TryDuocircleMailAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\Engines\\Duocircle\\TryDuocircleMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, duocircle, imap]
created: 2026-11-26
updated: 2026-11-26
---

# TryDuocircleMailAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Engines/Duocircle/TryDuocircleMailAction.php`. Engine di lettura
IMAP Duocircle via Webklex PHPIMAP: scarica i messaggi e li sposta in `INBOX.read`.

## Input

- `array<string, mixed> $vars`: chiavi stringa → proprieta' pubbliche (stessa convenzione
  di `SendMailAction`/`SendDuocircleMailAction`).

## Output

- `list<{subject: string, attachments: int, body: string, moved: bool}>`: una riga per
  messaggio, in ordine di scansione delle cartelle IMAP.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TRYDUOCIRCLE-INV-1 | Ogni messaggio viene spostato in `INBOX.read` (`moved=true`): la lettura consuma la casella, non e' una preview. | — (non dimostrato) |
| NOTIFY-TRYDUOCIRCLE-INV-2 | `webklex/php-imap` assente → `Exception('Webklex PHPIMAP is not installed')`. | — (non dimostrato) |
| NOTIFY-TRYDUOCIRCLE-INV-3 | Ogni oggetto Webklex che non ha il tipo atteso (client, folders, query, message) → `UnexpectedValueException`, mai un `mixed` silenzioso. | — (non dimostrato) |
| NOTIFY-TRYDUOCIRCLE-INV-4 | La scansione copre **tutte** le cartelle dell'account `default`, non solo `INBOX`. | — (non dimostrato) |

## Effetti collaterali

- Connessione IMAP e `MOVE` dei messaggi verso `INBOX.read` sul server di posta.

## Errori

- `Exception`: libreria IMAP mancante.
- `UnexpectedValueException`: risposte Webklex non conforme alle attese.

## Non fa

- Non invia email.
- Non filtra per mittente/data: restituisce tutto.
- Non conserva il raw MIME: solo subject, numero allegati, body HTML e flag `moved`.


---

## Fonte: `docs/contracts/try-mail-action.md`

---
title: "Contratto — TryMailAction"
type: contract
action: "Modules\\Notify\\Actions\\Mail\\TryMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, engine, imap]
created: 2026-11-26
updated: 2026-11-26
---

# TryMailAction

Contratto di comportamento (regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/TryMailAction.php`. Gemello di `SendMailAction` per gli engine
`Engines\{Driver}\Try{Driver}MailAction` (lettura IMAP dei messaggi).

## Input

- `string $to = ''`: filtri/variabili per l'engine.
- `?string $body`, `array<string, mixed> $vars`, `?string $from`, `string $driver = 'duocircle'`.
- Le chiavi stringa di `$vars` diventano proprieta' pubbliche dell'Action.

## Output

- `void` a livello di dispatcher: l'array dei messaggi letto e' prodotto dall'engine
  (`TryDuocircleMailAction::execute` ritorna `list<{subject, attachments, body, moved}>`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TRYMAIL-INV-1 | Stessa derivazione del nome engine di `SendMailAction`, con prefisso `Try`. | — (non dimostrato) |
| NOTIFY-TRYMAIL-INV-2 | Engine mancante o senza `execute()` → `Assert::classExists` / `RuntimeException`. | — (non dimostrato) |
| NOTIFY-TRYMAIL-INV-3 | `TryDuocircleMailAction` muove ogni messaggio in `INBOX.read`: e' una lettura con side effect, non una sola consultazione. | — (non dimostrato) |

## Effetti collaterali

- Connessione IMAP via Webklex PHPIMAP e spostamento messaggi in `INBOX.read` (engine Duocircle).

## Errori

- `RuntimeException` se l'engine non esiste o non ha `execute()`.
- `Exception` se `webklex/php-imap` non e' installato; `UnexpectedValueException` se le API
  Webklex non rispondono coi tipi attesi.

## Non fa

- Non invia email: e' il lato di lettura/verifica.
- Non filtra i messaggi: ritorna tutto cio' che trova nelle cartelle.
