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
