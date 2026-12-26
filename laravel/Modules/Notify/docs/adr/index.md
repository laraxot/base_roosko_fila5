---
title: "Indice degli ADR — Notify"
type: index
module: Notify
status: active
updated: 2026-12-11
qmd: "Notify adr index stato decisioni"
---

# Indice degli ADR — Notify

Stato letto dalla frontmatter di ciascun file. Formato e regole: [README.md](README.md).

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-mail-delivery-outcomes-are-events](0001-mail-delivery-outcomes-are-events.md) | accepted | Gli esiti delle email sono un evento Laravel (`MailDeliveryEventReceived`): il modulo non scrive nulla. | Sì: `--group=NOTIFY-MAILJET-INV-2`, `-3` |
| [0002-notify-config-is-centralized](0002-notify-config-is-centralized.md) | accepted | `env()` solo in `laravel/config`; il config del modulo è `notify.notify.<chiave>`; impostazioni per tenant in `NotifyConfigData`. | Sì: `NotifyConfigDataTest.php` e review con `rg`; Stato attuale con 3 scarti |
| [0003-notify-owns-delivery-contract](0003-notify-owns-delivery-contract.md) | accepted | Notify possiede l'orchestrazione della consegna (template, canali, errori); le rotte web non hanno UI. | Parziale: `--group=NOTIFY-SEND-INV-1`, `NOTIFY-RECIPIENT-INV-1..3`; due test obsoleti (Stato attuale) |
| [0004-webhooks-authenticate-with-a-token-in-the-path](0004-webhooks-authenticate-with-a-token-in-the-path.md) | accepted | I webhook in ingresso si autenticano con un token segreto nel percorso (fail-closed). | Sì: `--group=NOTIFY-MAILJET-INV-1`, `-4`, `NOTIFY-INBOUND-INV-1` |
| [0005-contracts-use-contract-suffix-not-interface](0005-contracts-use-contract-suffix-not-interface.md) | accepted | I contratti Notify finiscono in `Contract`, mai in `Interface` (ADR Xot 0046): un patto = un nome = un file, niente duplicati che rompono i type-hint. | Sì: `--group=NOTIFY-CONTRACT-NAMING-INV-1` |
| [0006-test-cluster-sends-synchronously-from-enums](0006-test-cluster-sends-synchronously-from-enums.md) | accepted | Il cluster Test ha una pagina `Send{Canale}` per canale (email, SMS, Telegram, WhatsApp, Slack, push), invia senza coda e sceglie il provider da un enum che è anche la mappa delle Action; tutto il resto è redirect. | Sì: `TestClusterCanonicalPagesTest`, `ChannelDriverEnumsMatchActionsTest`, `MailerEnumTest`, test delle Action |
| [0007-mailer-env-names-from-official-docs](0007-mailer-env-names-from-official-docs.md) | accepted | I nomi `.env` dei provider email vengono dalla documentazione ufficiale (`RESEND_API_KEY`, `POSTMARK_API_KEY`, `MJ_APIKEY_*`, `MAILGUN_*`); `MailerEnum::requirements()` li elenca e la diagnostica nomina la variabile, mai la chiave di config. | Sì: `ConfigReadsOfficialMailerEnvTest`, `MailerEnumTest` |
| [0008-seasonal-mail-layouts-are-email-safe](0008-seasonal-mail-layouts-are-email-safe.md) | accepted | I layout stagionali sono email-safe: tabelle e stili inline, mascotte e icone come PNG/GIF generati da SVG versionati (niente emoji né SVG nel contenuto), unica variabile `{{{ body }}}`. | Sì: `ChristmasMailLayouts2026Test` (tema Two), `ChristmasLayoutsThroughSpatieEmailTest` |
| [0009-new-mail-layout-versions-improve-not-reuse](0009-new-mail-layout-versions-improve-not-reuse.md) | accepted | Una nuova versione di un layout email migliora, non riusa: illustrazione ridisegnata, almeno un elemento di UX nuovo, contenuto legato al lavoro dello studio, verifiche non peggiorate. | Sì: `ChristmasMailLayouts2026Test` (calendario, mailto, quiz, GIF) |

Formato e regole: [README](README.md).
