---
updated: 2026-12-16
title: "PHPStan Modules a zero, trait doppioni e migrazione story in docs/stories"
type: story
status: done
date: 2026-12-16
module: Xot
epic: quality-gates
related:
  - ./0414-phpstan-modules-zero-safe-traits.md
  - ../adr/0059-story-solo-in-docs-stories.md
  - ../adr/0055-story-sempre-numerate-nnnn.md
qmd: "phpstan modules zero 2026-12-16 Resolves trait doppioni sync ed81c4b0e0 migrate-bmad-stories destinazioni uniche collisioni NNNN rinumerate"
---

# PHPStan Modules a zero, trait doppioni e migrazione story

## Context and Problem Statement

`phpstan analyse Modules` dava 39 errori in 6 file. Due erano trait `Resolves*` inutilizzati (`trait.unused`):
copie identiche, salvo il nome, di `GetLoginLogQuery` e `GetPassportTokenUserRelation`, reintrodotte dal sync
`ed81c4b0e0` (725 file aggiunti). Lo stesso sync aveva riportato centinaia di story in `docs/bmad/stories/`,
vietato dall'ADR 0059. Gli altri errori (test di architettura nuovi con `preg_match`/`glob` non Safe e `require`
tipizzato `mixed`) li ha chiusi in parallelo la story 0414.

## Decision Drivers

- Gate PHPStan level max senza baseline, errori corretti alla radice.
- Un solo trait owner per ogni responsabilita' (DRY), nomi `Get*`.
- ADR 0059: story solo in `docs/stories/`, rinumerando solo le collisioni.

## Considered Options

- Riusare i `Resolves*` nei consumatori: scartata, duplicherebbe i `Get*` gia' usati.
- Rimuovere i doppioni e completare la migrazione delle story con lo script esistente: scelta.

## Decision Outcome

Chosen option: "rimuovere i doppioni e completare la migrazione", because i consumatori usano gia' i `Get*` e lo
script `migrate-bmad-stories-to-docs-stories.py` esiste gia'.

- Trait `ResolvesLoginLogQuery` e `ResolvesPassportTokenUserRelation` rimossi (commit `9cb4dc98b9`).
- Script: bug di destinazioni doppie. `slug_name` toglie il trattino finale, quindi l'alias `x-.story.md` e la
  story `x.story.md` ricevevano lo stesso `NNNN`, e `git mv` falliva a meta' apply ("destination exists").
  Ora il piano tiene un insieme dei nomi assegnati, in `plan_owner` e in `plan_numbering` (bashscripts `8ecec23`).
- Migrazione: 231 spostate, 184 numerate, 270 doppioni identici rimossi, 13 template superati rimossi;
  `check-bmad-story-location.sh` OK (1541 file).
- 5 collisioni `NNNN` da agenti paralleli rinumerate, la piu' recente di ogni coppia (commit `cb6dac4d2d`).

### Consequences

- Good, because PHPStan Modules e' a 0 e c'e' una sola cartella di story.
- Bad, because restano 554 story legacy senza corpo MADR (`BmadStoriesAreMadrFormatTest`): erano gia' nel
  perimetro del gate prima della migrazione, e' debito preesistente.

### Confirmation

- `./vendor/bin/phpstan analyse Modules` → exit 0, 0 errori.
- `bash bashscripts/quality-gates/check-bmad-story-location.sh` → OK.
- Pest `StoryFilenamesAreNumberedTest` → 3 passed.
- Non eseguibili qui: i test che bootano il DB (`TestDatabaseGuard` rifiuta l'host remoto 10.100.200.53),
  per esempio `StoryNumbersAreUniqueTest` e `ActorManualsTest`.

## Lezioni

- Un `lock.sh` in KO va trattato come stop: qui il commit dei trait e' partito nonostante il KO del lock (il file
  era dell'altra sessione della story 0414; il risultato coincideva, ma l'ordine era sbagliato).
- `merge_remote_repo_2` committa il lavoro in corso modulo per modulo ("first", "."): uno script multi-repo
  lanciato durante il sync si ritrova i propri file gia' committati. Controllare la cwd del sync prima.

## Esito

Done. Debito residuo segnalato, fuori scope: 554 story non MADR; gate docs rossi su ADR non numerati o non MADR,
contratti senza gruppo Pest, `docs/chat`, `DocsCeilingTest`, `InstructionReferencesExistTest`.

## Secondo giro

- Il merge `b9514f5f0a` (sync con `laraxot/dev`) aveva committato i marker di conflitto in
  `Progressioni/.../PesiResource/RelationManagers/RatingsRelationManager.php`. PHPStan `analyse Modules` usciva
  con exit 1 per bootstrap rotto, senza nessun errore di tipo da contare: prima i marker, poi i tipi.
- Risolto tenendo la logica e passando a `Sum::make()` nativo. Il `Summarizer` di Filament riscrive da solo
  `pivot.peso` in `pivot_peso` dentro la sottoquery (filament#12501), quindi l'helper a mano non serve (commit
  `229f699dd9`). Verificato con `Summarizer::getState()`: righe pesi 66 e 67 «Totale pesi 100,00 ✓».
- `./vendor/bin/phpstan analyse Modules` → exit 0, 0 errori.
