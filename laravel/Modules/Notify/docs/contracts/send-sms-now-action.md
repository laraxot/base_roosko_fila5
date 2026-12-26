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
