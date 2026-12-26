---
title: "Sync 2026-12-16: marker di merge in 8 moduli bloccano il bootstrap di PHPStan"
type: story
module: Xot
epic: quality-gates
status: review
priority: critical
created: 2026-12-16
updated: 2026-12-16
tags: [sync, merge, marker-conflitto, phpstan, swarm]
qmd: "sync 2026-12-16 marker merge laraxot/dev otto moduli phpstan bootstrap unexpected token merge aperto commit first"
related:
  - ./sync-unrelated-histories-repair.story.md
  - ./0243-bashscripts-committed-conflict-markers-nested-resolver.story.md
  - ../../../../../bashscripts/docs/operations/sync-repair-tools.md
  - ../../../../../bashscripts/ai/wiki/rules/git-conflicts-merge.md
---

# Story 0373 — Marker di merge in 8 moduli (sync 2026-12-16)

## Context and Problem Statement

`./vendor/bin/phpstan analyse Modules` non parte: `Application bootstrap failed — syntax error,
unexpected token "<<"` (caricamento di `XotBaseMainPanelProvider`). Il sync `merge_remote_repo_2.sh`
delle 09:03 ha fuso ogni modulo con `laraxot/dev` a storie non correlate (tutti conflitti `AA`):

| Modulo | Stato git | File con marker (di cui PHP) |
|---|---|---|
| Xot | merge committato coi marker (`4dbaeac2 first`) | 96 (71) |
| User | merge committato coi marker (`0ddab9491 first`) | 46 (33) |
| UI | merge aperto (`MERGE_HEAD`) | 40 (30) |
| Notify | merge aperto | 23 (8) |
| Media | merge aperto | 22 (13) |
| Activity | merge aperto (171 file AA già senza marker, non aggiunti) | 13 (6) |
| Lang | merge aperto | 9 (5) |
| Job | merge aperto | 4 (4) |

Nulla è stato pushato. Il bot in esecuzione (PID 65564) lavora su `base_quaeris_fila5`, non qui.

## Decision Drivers

- Zero perdita di contenuto: nessun "prendi un lato" globale.
- Regola 2026-12-02 (`git-conflicts-merge.md`): lo script misura, il giudizio è manuale.
- Riuso del kit `bashscripts/tools/git/sync-repair/` (niente secondo resolver).
- Forward-only: Xot/User si correggono con commit nuovi; niente push (lo fa il sync dell'utente).

## Considered Options

- `git merge --abort` nei 6 merge aperti (rapido, ma rimanda l'integrazione di laraxot/dev).
- `--ours`/`--theirs` globale.
- Swarm per modulo: `nested_resolve.py --out` come misura/proposta, revisione hunk per hunk,
  `php -l`, chiusura del merge.

## Decision Outcome

Chosen option: "swarm per modulo con revisione manuale", because chiude i merge aperti (la doc del
kit lo richiede prima del prossimo sync, altrimenti il `commit -am .` successivo committa i marker,
come è già successo a Xot e User) senza perdere il lavoro di nessuno dei due lati.

### Consequences

- Good, because PHPStan torna analizzabile e i merge aperti non finiscono più committati dal sync.
- Bad, because i blocchi divergenti richiedono giudizio: possibile scelta subottimale, mitigata da
  `php -l`, PHPStan per modulo e Pest.

### Confirmation

- `rg -l '^(<{7}|>{7})( |$)' laravel/Modules/{Activity,Job,Lang,Media,Notify,UI,User,Xot}` → 0.
- Nessun `MERGE_HEAD` residuo negli 8 moduli.
- `phpstan analyse Modules` parte; errori residui elencati e corretti alla sorgente.
- Pest dei moduli toccati eseguito.

## Esito

**Causa radice (verificata sul codice, non solo dai sintomi).** In `merge_remote_repo_2.sh` il merge
(`commit -am . && merge laraxot/dev`) avviene PRIMA del controllo `MAX_GIT_OBJECTS`. Nei repo grandi
(Xot, User) `git_delete_history` faceva `add -A && commit -am "first"` col merge ancora aperto: commit
a due genitori coi marker, poi `reflog expire --all` (reflog Xot ridotto a 1 voce). La guardia
`_refuse_history_rewrite` era commentata nella radice `a62fb123` e `$BRANCH` non era definito (il force
push e' fallito per caso). Corretto in bashscripts `98b96143`; trappola documentata in
`bashscripts/docs/operations/sync-repair-tools.md` (`5e5f0c81`).

**Swarm (9 agenti, ordine casuale, revisione file per file).**

| Modulo | Commit | Note |
|---|---|---|
| Job | `dc7fefe4`, `61f43453` | `hints` duplicata in lang; test con atteso sbagliato corretto |
| Lang | `94253b55` | Get* (ADR 0016), viste per convenzione (ADR 0050) |
| Media | `1bd62b7c` | doppioni `Resolve*` rimossi, `VideoEntry` estende `XotBaseEntry` |
| UI | `fe4323f` | 2 viste dichiarate inesistenti sostituite dalla convenzione |
| Notify | `bde1dd6` | fix locale inviti de/en (quaeris#40), 93 file solo mode |
| Activity | `81463d6b` | 171 file solo mode 755→644 |
| User | `192d6a246` | `whereIn` al posto di `LIKE` sui ruoli SSO; pagine SSO root restano 403 |
| Xot app/Filament | `1c28b5b5` | `GetViewByClass` sulle basi; icona: lang → `$navigationIcon` → default |
| Xot resto | `7666c53e` + test PHPStan | provider MFA sempre attivo, alias `EloquentCollection` |

**Regressione funzionale trovata e corretta:** la retention dei log (REQ-27) dopo il merge non era
schedulata da nessuna parte (User la delegava a `routes/console.php`, che in PTVX non l'aveva). Aggiunta
in `laravel/routes/console.php` (04:00 `model:prune` AuthenticationLog, 04:15 `activitylog:clean --force`,
`onOneServer`); `schedule:list` lo conferma.

**Gate.**
- Marker PHP in Modules/Themes/app/config: 0. Nessun `MERGE_HEAD` negli 8 moduli.
- `phpstan analyse Modules` (cache svuotata): da bootstrap fallito a 5 errori a **0**.
- Pest: 4/4 verdi i test senza DB toccati. I test su `TestCase` non partono: `TestDatabaseGuard` rifiuta
  il DB di test remoto `10.100.200.53` (corretto) e qui non c'e' MySQL locale (`mysqld` presente,
  avvio richiede sudo interattivo). Skip documentato: da eseguire dove c'e' una replica `*_test` locale.

**Aperti (follow-up).**
- `HealthChecksScheduleTest`: `config/health.php` ha `keep_history_for_days` 5, il test chiede >=395.
- `Resolve*Action` duplicate senza chiamanti in Lang e Activity (+ contratti in docs).
- `UI/AddressField` senza vista per convenzione (preesistente).
- 5 story con marker nel tree di HEAD Xot + `StoryFilenamesAreNumberedTest.php` nell'index: dipendono
  dalla migrazione `docs/bmad/stories → docs/stories` di un altro agente, non ancora committata.
- Contraddizione di regola: `.claude/CLAUDE.md` dice `docs/bmad/stories` (e `docs/stories` legacy), la
  migrazione in corso sposta tutto in `docs/stories`. Questa story sta dove stanno oggi le altre.
- Nessun push (lo fa il sync dell'utente, ora con le guardie).
