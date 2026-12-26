---
document_type: story
updated: 2026-12-16
title: "node_modules/ e vendor/ nel .gitignore di ogni modulo e tema, con ADR e sensore"
status: review
date: 2026-11-30
module: Xot
epic: quality-gates
decision-makers:
  - Marco
related:
  - ../adr/0079-ignore-node-modules-and-vendor-in-every-package.md
  - ./0418-merge-markers-xot-cms-recovery.story.md
  - 0177-sync-open-merges-markers-reappear.story.md
qmd: "gitignore node_modules vendor modulo tema repo annidato ADR 0044 sensore PackagesIgnoreDependenciesTest sync git add -A"
---

# `node_modules/` e `vendor/` in ogni pacchetto

## Context and Problem Statement

Richiesta: «nei moduli e nei temi il file .gitmodules deve avere node_modules/ e vendor/ capisci da solo il perche' e
aggiorna anche i docs/adr». Nei pacchetti non esiste un `.gitmodules`: il file che governa la cosa è il `.gitignore` di
ogni repo. Il perché e le misure stanno nell'[ADR 0044](../adr/0079-ignore-node-modules-and-vendor-in-every-package.md).

## Decision Drivers

- Lo script di sync fa `git add -A` in ogni repo e pubblica su `laraxot/dev`.
- Un altro agente, negli stessi minuti, stava normalizzando i `.gitignore` alle sole forme ancorate: serve un sensore.
- Niente file nuovi per pacchetto (tetto ≤100 `.md` già superato): un solo ADR canonico in Xot (`adr/README.md` e
  `adr/index.md`) e una riga nel wiki `module-root-hygiene.md`. I README `adr/` degli altri 13 pacchetti non sono toccati:
  molti sono in modifica da altri agenti e il sensore ADR non richiede un rimando.

## Considered Options

- Sostituire le righe ancorate con quelle senza barra: avrebbe sovrascritto il lavoro di un altro agente.
- **Aggiungere solo le righe esatte che mancano, senza toccare le altre** (scelta).

## Decision Outcome

Scelta: aggiungere `node_modules/` e `vendor/` dove mancano (commento con rimando all'ADR), non fare `git add` dei
`.gitignore` per non mettere in stage le modifiche in corso di altri, e proteggere la regola con un sensore Pest.

### Consequences

- Buono: 15 repo su 15 coperti, anche per le sottocartelle; il sensore fallisce se qualcuno toglie le righe.
- Cattivo: le modifiche ai `.gitignore` restano **non committate**; vanno committate dal proprietario di ogni repo o dal sync.
- Cattivo: nessun push eseguito.

### Confirmation

- `git check-ignore` su 15 repo: `node_modules/x`, `vendor/x`, `resources/js/node_modules/x`, `app/vendor/x` ignorati.
- Sensore `PackagesIgnoreDependenciesTest`: Pest, 1 passed (1 assertion). Scritto dopo la correzione, quindi la prova che
  sa fallire è sul `.gitignore` di `HEAD` (prima): avrebbe segnalato 7 repo (Activity, Cms, Notify, Seo, Trade, UI, Four).
- PHPStan max sul solo test, con `tmpDir` privato: `[OK] No errors` (`phpstan.neon` non toccato).
- File tracciati sotto `vendor/` o `node_modules/`: 0 nei 15 repo (`git ls-files`).
- `PackagesHaveContractsAndAdrTest`: 3 fallimenti, **nessuno su Xot o sull'ADR 0044**: README `adr/` e `contracts/` di Trade
  (puntatore harness e due file non indicizzati) e `Themes/Four/docs/adr/four-public-header-auth-language.md` (manca
  `## Driver della decisione`). Aperti, di altri.
- `GuardTest`: fallisce perché `.harness/bin/guard` non esiste in questo checkout (mai presente nella storia del repo
  root). Aperto, non causato da questa story.

### Fuori ambito, annotato

- La cache di PHPStan (`/tmp/phpstan/resultCache.php`, `tmpDir` di `phpstan.neon`) si corrompe quando due `phpstan analyse`
  girano insieme ("Malformed entry header", "Result is incomplete"): lo si è visto con due run concorrenti. Non è un errore
  di codice; il run successivo la rigenera. Per un'analisi isolata si usa un neon esterno che include `phpstan.neon` e
  sovrascrive `tmpDir`.
