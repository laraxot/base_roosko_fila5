---
title: "Merge aperti e marker PHP nei moduli dopo il sync del 2026-12-16"
type: story
status: superseded
date: 2026-12-16
module: Xot
epic: quality-gates
qmd: "marker conflitto php moduli merge aperto sync merge_remote_repo_2 Xot User UI Media Notify Activity Lang Job bootstrap phpstan syntax error"
updated_at: "2026-12-16"
related:
  - "laravel/Modules/Xot/docs/stories/0273-bashscripts-committed-conflict-markers-nested-resolver.story.md"
  - "bashscripts/docs/adr/committed-conflict-markers-sync-guard.md"
  - "bashscripts/ai/wiki/rules/git-conflicts-merge.md"
---

# Story 0244 — Merge aperti e marker PHP nei moduli dopo il sync

## Context and Problem Statement

Il sync `merge_remote_repo_2.sh laraxot` del 2026-12-16 (istanza avviata prima della
guardia della story 0243) ha lasciato merge aperti in Activity (184 unmerged), Notify (116),
UI (52), Media (24), Lang (14), Job (5), Themes/Zero (1) e marker PHP già committati in Xot
(71 file) e User (33). PHPStan non parte ("syntax error, unexpected token <<"): l'applicazione
non si avvia. Come si ripristina senza perdere le modifiche di nessuno dei due lati?

## Decision Drivers

- Regola vincolante 2026-12-02: ogni blocco risolto a mano capendo i due lati; vietati
  `--ours/--theirs` e resolver in scrittura.
- PHP eseguibile prima dei docs: prima ripristinare il bootstrap (Xot, User).
- Non lavorare mentre il sync gira sullo stesso repo (corsa già vista in 0243).

## Considered Options

- Annullare i merge (`git merge --abort`) e ripartire.
- Risolvere a mano, un sotto-agente per repo, gate PHPStan + Pest per modulo.

## Decision Outcome

Chosen option: "risolvere a mano per repo", because i merge portano lavoro remoto voluto
dall'utente e l'abort non sana i marker già committati in Xot/User.

### Consequences

- Good, because si integra il lavoro remoto e si chiude la causa di bootstrap.
- Bad, because lavoro lungo; Xot/User per primi.

### Confirmation

- `grep -rlE '^(<{7,}|>{7,})( |$)' --include='*.php' laravel/Modules laravel/Themes` → vuoto.
- PHPStan per modulo senza errori di bootstrap; Pest per modulo verde.

## Esito

Superata da [0373](0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md): un altro agente
(`claude-main`) ha aperto la stessa story pochi minuti dopo e la sta eseguendo (swarm per modulo,
revisione manuale). Non duplico il lavoro. Dopo la sua chiusura va rilanciata la migrazione delle story
sui 7 moduli rimandati (story 0381).
