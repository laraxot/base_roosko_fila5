# Il controllo di configurazione del backup si registra una volta sola

Riferimento: laraxot/module_quaeris_fila5#73.

## Context and Problem Statement

Il 17/12 `dev` non si avviava: Spatie Health lancia `DuplicateCheckNamesFound` su `BackupConfiguration`.
`GetHealthChecksAction` lo registrava in `execute()` (45e45eb4dd) e di nuovo in `continuityChecks()`
(22bb81d1dc): un merge ha unito due soluzioni alla stessa mancanza. L'errore capita nel boot, quindi ferma
pagine, comandi e code.

## Decision Drivers

- Il commento nel file dice gia' che il controllo del backup sta in `continuityChecks()`.
- Deve restare registrato dove il backup e' configurato.

## Considered Options

1. Togliere la registrazione in `execute()`.
2. Togliere quella in `continuityChecks()`.
3. Dare due nomi diversi.

## Decision Outcome

Opzione 1: resta quella oraria, insieme agli altri controlli di sola configurazione.

## Consequences

- Il controllo gira ogni ora e non a ogni giro.

## Confirmation

PHPStan, che avvia l'applicazione, passa dopo la modifica e falliva prima. Pest non eseguito.
