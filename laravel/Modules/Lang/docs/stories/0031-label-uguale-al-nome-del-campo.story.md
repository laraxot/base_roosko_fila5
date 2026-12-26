---
document_type: story
updated: 2026-12-16
title: "Etichette: una traduzione uguale al nome del campo non si applica"
status: done
date: 2026-12-03
module: Lang
related:
  - 0000-template.story.md
qmd: "lang AutoLabelAction etichetta uguale al nome del campo nome di colonna nei form segnaposto filament default label"
---

# Etichette: una traduzione uguale al nome del campo non si applica

## Context and Problem Statement

`AutoLabelAction` salva come etichetta mancante il nome del campo e poi la applica: nei form compaiono nomi di colonna
(`aggregate_uuid`, `state`) ([module_trade_fila5#36](https://github.com/laraxot/module_trade_fila5/issues/36)).

**Claim:** claude (campagna laraxot/base_trade_fila5#15), 2026-12-03. La story 0003 del modulo Trade la segna presa da
Claude per un lavoro in corso che nel commit `ffe477c5` e' solo formattazione: nessuna story Claude la porta avanti.
File: `AutoLabelAction`, il suo contratto e `AutoLabelActionContractTest`.

## Decision Drivers

- La regola gia' vale per i testi d'aiuto e per le azioni.
- Nessuna riscrittura di file di lingua.

## Considered Options

- Non salvare piu' il nome come etichetta mancante.
- Non applicare un'etichetta uguale al nome: resta quella di Filament.

## Decision Outcome

Chosen: **non applicarla**, because e' cio' che chiede la issue e vale anche per i segnaposto gia' salvati.

### Consequences

- Good, because i file lang gia' scritti non mostrano piu' il nome grezzo.
- Bad, because dove manca la traduzione italiana si legge l'etichetta di Filament, ricavata dal nome in inglese.

### Confirmation

Pest sul contratto e sul modulo Lang, PHPStan level max.

**Esito 2026-12-03:** caso nuovo nel contratto (INV-5) rosso prima e verde dopo; PHPStan level max 0 errori sul modulo.
Pest sul modulo: 270 passati, 7 falliti in `LangHundredPercentCoverageTest`, gli stessi 7 con l'action com'era prima:
non vengono da qui e restano da sistemare. Con i test rossi Pest non scrive il totale di copertura.

## Acceptance Criteria

- [x] #36 Un'etichetta uguale al nome del campo non viene applicata; test su AutoLabelAction.
