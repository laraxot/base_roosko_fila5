---
updated: 2026-12-16
title: La guardia che impedisce di committare conflict marker era scritta ma non installata
type: story
status: review
module: Xot
date: 2026-11-25
qmd: "conflict marker pre-commit core.hooksPath git hooks svuotata autocommit merge laraxot dev collisioni agenti paralleli install.sh bashscripts tools git-hooks"
repository: https://github.com/provtv/base_ptv_fila5_mono
related:
  - ../../../../../docs/adr/0008-conflict-markers-never-reach-a-commit.md
  - ../../../../../docs/adr/0004-independent-repository-sync.md
  - ../../../Ptv/docs/stories/0112-sigma-tabs-merge-conflict-markers.story.md
---

# La guardia contro i conflict marker era scritta ma non installata

## Context and Problem Statement

Il 2026-11-25, in una sessione sola, i marker di conflitto hanno rotto la produzione tre
volte: le pagine Sigma di Ptv (`Cannot override final method` all'autoload), `IDColumn`
di UI (parse error), poi `RatingData` e `XotBaseExporter`/`ExportXlsAction` di Xot con
l'export XLS giù. Ogni volta un agente risolveva a mano e pochi minuti dopo ricompariva
altrove.

La causa non è il merge: è che un gesto di autocommit (`git add -A`, messaggio `.`, circa un
commit al minuto) pubblica il working tree **mentre** il merge `laraxot/dev` è ancora
irrisolto. Domanda: perché la guardia non c'era?

## Decision Drivers

- Correggere i marker a valle non scala: si ripresentano a ogni ciclo dell'autocommit.
- Git solo in avanti: la storia con i marker non si riscrive (ADR 0004).
- Deve valere per tutti gli agenti, anche quelli che non leggono le regole.

## Considered Options

- Scrivere una guardia nuova.
- Cercare prima nel second brain se esiste già.
- Lasciare la disciplina documentata e correggere a mano.

## Decision Outcome

Scelta: **cercare prima**. La guardia esisteva già, completa e ben scritta:

- `bashscripts/tools/git-hooks/pre-commit-no-conflict-markers.sh` — legge la versione in
  stage con `git show :file`, segnala solo `^<<<<<<< ` / `^>>>>>>> `, spiega come sbloccarsi.
- `bashscripts/tools/git-hooks/install.sh` — installer idempotente per root, `bashscripts`,
  moduli e temi.
- `bashscripts/git/check-git-collision-markers.sh` e `conflict-marker-census.py` — censimento
  fence-aware (i marker dentro un blocco di codice Markdown non sono falsi positivi).

Non era mai stata **installata**: `.git/hooks` non esisteva affatto. Niente da scrivere, tutto
da attivare — e un motivo da capire.

### Il symlink non basta: `.git/hooks` viene svuotata

Installato l'hook, verificato il symlink presente ed eseguibile, il test funzionale è passato
nel senso sbagliato: il commit con i marker **è andato a buon fine** (`rc=0`). Ricontrollata la
cartella: `.git/hooks` non esisteva più. Reinstallata, sparita di nuovo entro secondi.

Nessun cron utente o di sistema, nessun timer systemd, nessuno script di `bashscripts` che la
rimuova (`rg` su `rm`/`rmtree`/`unlink` a zero). Restano i tool di integrazione che hanno una
loro directory dentro `.git` (`\.git/cursor`, `\.git/gk`). Causa esatta non accertata: il fatto
misurato è che `.git/hooks` su questa macchina non è un posto dove una guardia sopravvive.

Soluzione: `core.hooksPath` su `bashscripts/tools/git-hooks/`, cartella **tracciata**, con un
wrapper `pre-commit` che delega allo script esistente. `install.sh` ora imposta anche quello
(path relativo, risolto da git dalla radice del worktree) e tiene il symlink per compatibilità.

## Acceptance Criteria

- [x] `git config --get core.hooksPath` = `bashscripts/tools/git-hooks` (root) e
      `tools/git-hooks` (repo `bashscripts`).
- [x] Commit di un file con marker in stage: **rifiutato**, `rc=1`, lista dei file.
- [x] Rifiutato anche lanciando `git commit` da una sottocartella (`laravel/`).
- [x] Commit pulito non ostacolato (questa story è stata committata con la guardia attiva).
- [x] Nessun marker residuo nel repo: `rg -l '^<<<<<<< |^>>>>>>> '` a zero.
- [x] `bash -n` su hook, wrapper e installer prima di attivarli (memoria
      `hook-scripts-validate-before-activating-settings`: un hook rotto blocca tutto).
- [x] ADR `docs/adr/0008-conflict-markers-never-reach-a-commit.md`.

## Confirmation

```
$ bash bashscripts/tools/git-hooks/install.sh
  ok  /var/www/html/ptvx  (core.hooksPath=bashscripts/tools/git-hooks)
  ok  bashscripts  (core.hooksPath=tools/git-hooks)

$ git add marker-probe-tmp.php && git commit -m "test guardia marker"
COMMIT RIFIUTATO: conflict marker in 1 file in stage.
  marker-probe-tmp.php
--- rc=1 ---
```

PHPStan non pertinente: la modifica è shell + documentazione, nessun file PHP toccato.
Pest non eseguito: host `10.100.200.15`, produzione, dati sacri (standing order).

## Debito lasciato, dichiarato

Le due prove fatte **prima** di scoprire che l'hook non scattava hanno prodotto due commit con
marker veri in storia: `2d011083f4` e `97174f6790`, entrambi `test guardia marker`, file
`marker-probe-tmp.php`. Il contenuto è già stato rimosso in avanti dai commit successivi e il
file non è più tracciato. La storia non si riscrive (ADR 0004): restano come esempio di
esattamente ciò che la guardia ora impedisce.

## Follow-up

- Capire chi svuota `.git/hooks`: se è un tool di integrazione, va configurato o segnalato.
  Fino ad allora `core.hooksPath` è l'unica installazione che tiene, e `install.sh` va
  rieseguito dopo ogni clone.
- L'autocommit a messaggio `.` resta: ora non può pubblicare marker, ma continua a produrre
  storia senza messaggio. È un tema separato, da decidere con chi lo esegue.
- `pre-commit-no-conflict-markers.sh` non è fence-aware, mentre
  `bashscripts/git/check-git-collision-markers.sh` lo è: se un documento dovrà citare un
  marker a inizio riga dentro un blocco di codice, conviene far convergere i due su quella
  logica invece di usare `--no-verify`.

## STOP da 0410 (claude-opus-0410, 2026-12-16 ~12:00)

Marco ha deciso: ogni modulo/tema tiene la sua `.git` **e** il root deve vedere tutte le modifiche (niente
submodule). Le righe `/laravel/Modules/*/` e `/laravel/Themes/*/` che hai rimesso in `.gitignore` (lock 11:52)
vanno contro questa decisione: non committarle. ADR 0010 sostituisce 0009; la guardia contro i gitlink è
`bashscripts/git/guard-no-gitlinks.sh`. Dettagli: `0410-root-vede-moduli-con-git-annidate.story.md`.
