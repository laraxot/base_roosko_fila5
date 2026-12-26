---
document_type: story
updated: 2026-12-16
title: "Comandi console autoregistrati: via gli elenchi a mano dai provider"
status: done
date: 2026-12-04
module: Xot
epic: architecture/providers
qmd: "story Xot 0186 console commands autoregistration provider _components.json module_dir AI Trade"
related:
  - ../adr/0048-console-commands-are-autoregistered.md
---

# Comandi console autoregistrati

## Context and Problem Statement

Segnalazione di Marco (2026-12-04): `TradeServiceProvider` registrava a mano i comandi che `XotBaseServiceProvider`
registra gia'. Lo stesso errore stava in Trade (due provider), AI e Xot; la causa era la cache `_components.json`
vecchia o vuota e, in AI, `$module_dir` non dichiarato.

## Decision Drivers

- Nessun comando deve sparire; nessun elenco duplicato.

## Considered Options

Vedi ADR Xot 0048.

## Decision Outcome

Via gli elenchi da `TradeServiceProvider`, `NotificationServiceProvider`, `AIServiceProvider` e `XotServiceProvider`;
`$module_dir` dichiarato in AI; cache di Xot (22), AI (7) e Trade (34) rigenerate.

## Consequences

- 421 comandi prima, tutti presenti; 7 in piu' (elenco nell'ADR 0048).
- Aperto: le rotte API di AI puntano a un controller inesistente (ADR 0048, Conseguenze).

## Confirmation

- `CommandAutoregistrationTest` e `ConsoleComponentsCacheTest`: 3 verdi.
- `php artisan list` confrontato prima e dopo: 0 comandi spariti, 7 nuovi.
