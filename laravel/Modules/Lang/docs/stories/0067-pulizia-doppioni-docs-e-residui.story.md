---
document_type: story
updated: 2026-12-16
title: "Pulizia: doc Lang doppie in snake_case e residui AutoLabelAction.to_lang (e lezione sui file lang)"
status: done
date: 2026-12-09
module: Lang
related:
  - ../adr/0008-voci-di-traduzione-non-si-cancellano.md
  - ./0066-autolabel-non-scrive-segnaposto-a-ogni-visita.story.md
qmd: "bmad story pulizia doppioni docs snake_case filament_label automatic_translations conflict_resolution_autolabelaction to_lang to_ptv residui non toccare lang"
---

# Pulizia: doppioni docs e residui

## Context and Problem Statement

Utente 2026-12-09: "pulisci sempre quello che trovi da pulire, non aspettare la mia approvazione". Trovati lavorando
su AutoLabel: `Lang/docs/filament_label.md`, `automatic_translations.md`, `conflict_resolution_autolabelaction.md`
(doppioni snake_case, nome non conforme) e i file `Xot/app/Actions/Filament/AutoLabelAction.to_lang`/`.to_lang1`,
`Sigma/.../SchedaMutator.php.to_ptv` (debito root story 0010-2-8).

## Decision Drivers

* Pulire senza perdere contenuto: si elimina solo cio' che e' contenuto altrove.
* Nomi kebab-case per i `.md`.

## Considered Options

* Unire i doppioni a mano.
* Verificare che la versione kebab-case contenga la snake_case, poi eliminare la snake_case.

## Decision Outcome

Chosen option: "Verificare che la versione kebab-case contenga la snake_case, poi eliminare la snake_case", because le righe solo-snake erano tag/qmd generici, due link con path assoluti sbagliati e spazi: nessun contenuto perso.

* Eliminati i 3 doppioni e i 3 residui `.to_*` (originali in Lang e Ptv). Git conserva lo storico.
* **Lezione:** la stessa "pulizia" applicata ai file `lang/` (CleanPlaceholderTranslationsAction) era sbagliata e
  ripristinata: le voci di traduzione non si cancellano mai (ADR 0008).

### Consequences

* Good, because una sola doc per argomento e niente sorgenti parallele della stessa Action.
* Bad, because i link storici nei piani di consolidamento puntano ai nomi vecchi.

### Confirmation

`diff` kebab/snake: righe solo-snake 2/5/7 (metadati), solo-kebab 40/128/268; nessun riferimento attivo ai `.to_lang`
(solo ADR 0004 e story 0010-2-8, aggiornata).
