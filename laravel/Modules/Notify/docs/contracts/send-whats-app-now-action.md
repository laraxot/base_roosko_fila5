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
