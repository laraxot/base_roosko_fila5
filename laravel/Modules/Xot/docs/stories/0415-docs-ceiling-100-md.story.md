---
updated: 2026-12-16
title: "Docs moduli/temi ≤100 .md (ceiling)"
type: story
status: done
date: 2026-11-25
module: Xot
epic: docs-second-brain
decision-makers:
  - Xot
qmd: "docs ceiling 100 md modules themes consolidate synthesize swarm BMAD"
related:
  - ./0065-docs-topic-synthesis-swarm.story.md
  - ./0054-docs-100-fleet-merge-xot-story-md.story.md
  - ./0056-docs-consolidate-redundant-md.story.md
  - ../../../../../bashscripts/ai/wiki/memories/docs-consolidation-swarm.md
---

# Docs moduli/temi ≤100 .md (ceiling)

## Context and Problem Statement

Ogni cartella `docs/` di modulo/tema deve restare navigabile per umani e LLM.
Oggi 19/21 owner superano 100 file `.md` (Notify ~2400, User ~2100). Come
rientrare a ≤100 senza perdere decisioni attive, con unione e sintesi (non stub
redirect)?

## Decision Drivers

- Ordine utente: max 100 `.md` per `docs/` di modulo/tema; unire, compattare, sintetizzare
- BMAD + second brain + swarm parallelo + lock
- Conservare story `in-progress`/`review` e ADR/contracts essenziali
- History in git; niente commit da questa lane

## Considered Options

- Solo exact-dup (~288 rimozioni) — insufficiente
- Stub superseded ovunque — gonfia il conteggio
- **Ceiling script + topic synthesis fino a ≤100** — scelta

## Decision Outcome

Chosen: **tool `bashscripts/tools/docs/docs-ceiling-100.py` + esecuzione fleet**,
perché scala e rispetta il canone di sintesi (memoria `docs-consolidation-swarm`).

Fasi tool: (1) archive/raw digests + rm, (2) alias/superseded rm + indice,
(3) exact body dedupe, (4) cluster topic → wiki/topics, (5) overflow force-cap
con digest HISTORY.

### Consequences

- Good, because limite misurabile e ripetibile.
- Bad, because sintesi aggressiva può perdere nuance (mitigato: git history + skip active stories).

### Confirmation

- Conteggio per owner ≤100
- PHPStan N/A (solo md); Pest docs gate se tocca test
- Sprint `Xot/docs-ceiling-100` → done

## Acceptance Criteria

- [x] Tutti i `Modules/*/docs` e `Themes/*/docs` ≤100 `.md`
- [x] Story aperte stale digerate in overflow dove il keep-set (ADR+story) superava 100 (Xot); `0174` conservata
- [x] Tool in `bashscripts/tools/docs/docs-ceiling-100.py`
- [x] Memoria + sprint aggiornati

## Esito

Fleet apply `docs-ceiling-100.py --all --apply` + Xot surgical cap.
Tutti i 21 owner `docs/` ≤100 `.md` (Xot 99; Pdnd 70; Three 15; resto 100).
Tool: `bashscripts/tools/docs/docs-ceiling-100.py`.
Sprint: `Xot/docs-ceiling-100` → done.

## Regressione 2026-11-30 (stessa story, nessuna story nuova: Xot è a 100)

Cinque giorni dopo 13 moduli su 14 erano di nuovo sopra 100 (Notify 2775, User 422, Gdpr 311). Cause misurate:
nessun test lo faceva rispettare e il sync (`--allow-unrelated-histories`) riporta i file cancellati in locale
(riprodotto in due repo di prova). Esito: `DocsCeilingTest` + ratchet, indici orfani rimossi (84 Notify, 4 User),
`Xot/docs/bmad/readme.md` (legacy duplicato) rimosso. Il taglio grosso (dry-run di `docs-ceiling-100.py`) è stato
applicato da un altro processo alle 11:50, non da questa sessione. Resta aperto: **Notify 116, User 117**, vedi
[ADR 0045](../adr/0045-docs-ceiling-100-md-enforced.md) e il rimedio durevole (unire le storie dei repo).

### Verifica indipendente e riparazione indici ADR (2026-11-30, issue #8)

Decisioni dell'utente: eccesso **solo cancellato**, storia sul remoto (0041 resta com'è, niente `docs_archive/`);
`.git` snellito con **re-shallow locale dopo il push**; questa lane fa solo ADR/story/QA, senza toccare i `docs/`.

- Backup durevole prima del taglio: `~/backups/docs-cap-20261130/<Modulo>-docs-md.tgz` (14 archivi, conteggi uguali ai file).
  I repo dei moduli sono cloni shallow a 1 commit uguali alla punta di `laraxot/dev`: la storia vera sta sul remoto.
- QA (`docs-cap-qa.py`, 12:00): ≤100 in 12 moduli su 14; **Notify 116, User 117** ancora sopra. Riferimenti
  `@see` dei docblock: 619 rotti prima e dopo, confrontati col backup, **0 causati dal taglio** (616 già rotti, 3 non risolvibili).
- Indici ADR: 28 link morti verso stub `superseded` cancellati (Lang, Media, UI, User, Xot) ripuntati al successore
  indicato nello stub; in Media un nome sbagliato da prima del taglio (`0004-media-visibility-follows-owner.md`).
- Resta aperto (convenzione, non link): `0000-template.md` senza `status`, `index.md` con `status: active` non ammesso
  dall'audit ECC `audit-docs.py --scope adr`, Xot `0034` senza stato e `0036` superseded senza successore inline,
  `docs/adr/` della radice senza `README.md`. L'audit con `--root` su un modulo dà falsi positivi sui link a `../../../Xot/`.
- Peso `.git`: già 1 pack, 0 oggetti sciolti, 0 garbage (Notify 40,6 MiB, 46.727 oggetti): `git gc` non serve; cala solo col
  re-shallow dopo il push (story `bashscripts/docs/stories/0035-git-dirs-object-budget-10000.story.md`).
