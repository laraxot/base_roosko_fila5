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
