---
title: "STORY — Cluster Test: una pagina per canale anche per Telegram, Slack, Push, WhatsApp; la regola diventa un test"
type: story
status: review
date: 2026-12-11
module: Notify
decision-makers: Marco Sottana
qmd: "notify cluster test una pagina per canale SendTelegram SendSlack SendPushNotification SendWhatsApp TelegramDriverEnum WhatsAppDriverEnum guardrail causa radice"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/425"
related:
  - ./0053-unify-test-email-pages.story.md
  - ./0055-unify-test-cluster-channels.story.md
  - ../adr/0006-test-cluster-sends-synchronously-from-enums.md
  - ../contracts/send-telegram-now-action.md
---

# Una pagina per canale in tutto il cluster Test, verificata da un test

## Context and Problem Statement

Dopo #423/#424 email e SMS erano unificate, ma Telegram, Slack e Push avevano ancora due pagine
ciascuna nel menu. L'utente ha chiesto di capire **perche' non e' stato fatto da subito** e di
correggere alla radice. Cosa impedisce che i duplicati ricompaiano?

## Analisi della causa radice (5 perche')

1. Perche' i duplicati Telegram/Slack/Push sono rimasti? Perche' l'agente ha unificato solo le pagine nominate nella richiesta.
2. Perche'? Ha letto «unifica A, B, C» come un elenco e non come la regola «un canale = una pagina».
3. Perche' nessuno lo ha segnalato? La regola non era scritta da nessuna parte (ADR) e nessun test la controllava.
4. Perche' i difetti peggiori (pagina vuota, finto «inviata», enum senza Action) non erano emersi? Il test dell'enum WhatsApp non girava (metodi senza prefisso `test`) e quello Telegram fissava proprio i valori sbagliati.
5. Perche' le pagine potevano mentire? Inviavano in coda e mostravano il successo prima di sapere l'esito.

**Correzione strutturale**: regola nell'ADR 0006 + `TestClusterCanonicalPagesTest`, che fallisce se
una pagina non e' canonica (`Send{Canale}`, sincrona, con errore mostrato, icona reale e unica) o
un redirect fuori menu; `ChannelDriverEnumsMatchActionsTest` lega enum e Action nei due sensi.

## Errori simili trovati e corretti

| Dove | Difetto | Correzione |
|---|---|---|
| SlackNotification, SlackNotificationPage | pagine vuote | `SendSlack` + `SendSlackNowAction` (webhook o bot token) |
| SendFirebasePushNotificationPage | «inviata» senza invio | redirect a `SendPushNotification` |
| SendPushNotification(Page) | errore sostituito da «Removed debug dddx»; `->submit()` senza `<form>` | `SendFirebasePushNowAction`, `->action()` |
| SendTelegramPage / SendTelegram | `getUser()` inesistente / invio in coda senza esito | `SendTelegram` + `SendTelegramNowAction` |
| TelegramDriverEnum + factory | case senza Action; default letto da `telegram.default` dell'SDK (`mybot`) | case = Action, default `notify.telegram.default` |
| WhatsAppDriverEnum + factory | messagebird/infobip senza Action, facebook/360dialog mancanti | case = Action |
| WhatsAppDriverEnumTest | non girava | riscritto in Pest |
| `config('sms.*')`, `config('whatsapp.*')` | sempre null: il modulo e' sotto `notify.` | `mirrorChannelConfigToRoot()` |
| Icone Telegram/Push | SVG inesistenti → punto interrogativo | heroicon reali e distinte per canale |
| SendWhatsAppPage | nome non canonico | `SendWhatsApp` + redirect |

## Considered Options

- Unificare solo le tre coppie indicate (ripete l'errore di metodo).
- **Regola + test architetturale + unificazione di tutti i canali.**

## Decision Outcome

Scelta: **regola + test**, perche' trasforma un'attenzione umana in un controllo automatico.

### Consequences

- Buono: un duplicato futuro rompe la CI con un messaggio che dice cosa fare.
- Cattivo: `SendPushToPlatformAction` (FCM legacy, APNS/WebPush simulati) resta usata da altri flussi: va dismessa in una story dedicata.

## Confirmation

- PHPStan 0 sui file toccati; Pest dei pacchetti toccati verdi (vedi commit).
- Render Livewire reale delle 6 pagine canoniche e dei 6 redirect; con `Http::fake(400)` ogni
  pagina mostra la notifica di errore persistente.

## Aperti

1. Alcuni test esistenti del modulo fanno chiamate HTTP reali (Telegram/Facebook in `laravel.log` con `testing.WARNING`): vanno messi sotto `Http::fake()`.
2. `SendPushToPlatformAction`: FCM legacy dismesso da Google; APNS/WebPush restituiscono successo simulato.
3. Nessun `laravel/config/notify-env.php`: le credenziali SMS/WhatsApp non arrivano da `.env`.
