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
