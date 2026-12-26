---
updated: 2026-12-16
title: "PHPStan Modules: rendere attendibili i due entrypoint storici"
type: story
status: in-progress
module: Xot
epic: quality/phpstan
qmd: "phpstan modules gate wrapper all modules exit code cwd single canonical command no false green"
related:
  - ./0240-phpstan-modules-zero-marker-recurrence.story.md
  - ../wiki/memories/phpstan-gate-wrapper-integrity.md
  - https://github.com/provtv/base_ptv_fila5/issues/236
---

# PHPStan Modules: integrita' degli entrypoint

## Context and Problem Statement

Due script versionati in `laravel/` potevano fornire una falsa idea di qualita':
`run_phpstan_parallel.sh` saltava `Incentivi` e `Pdnd` e usava una directory
assoluta hardcoded; `check_all_modules.sh` usava un inventario statico e,
anche in presenza di fallimenti, terminava senza propagare un exit code non-zero.
Nessuno dei due era equivalente al gate richiesto
`cd laravel && ./vendor/bin/phpstan analyse Modules`.

## Decision Drivers

- Zero esclusioni aggiuntive, zero baseline e nessuna modifica a `phpstan.neon`.
- Segnalare il fallimento attraverso l'exit status reale di PHPStan.
- Evitare implementazioni duplicate e non dipendere dal CWD del chiamante.
- Preservare i nomi degli script per i chiamanti esistenti; il trasferimento
  finale in `bashscripts/` richiede inventario dei riferimenti.
- Nessun test sulla produzione o operazione su database.

## Decision Outcome

`run_phpstan_parallel.sh` rimane il solo entrypoint implementativo compatibile:
senza argomenti esegue tutto `Modules`; con un argomento esegue il modulo
richiesto. `check_all_modules.sh` delega senza reinterpretare il risultato.
L'analisi non viene spezzata in job concorrenti sullo stesso vendor/cache.

## Evidenze e verifiche

- Ispezione dei due script originali su `dev`: skip esplicito,
  percorso assoluto, inventario statico, nessun fail del gate aggregato.
- Test isolati effettuati il 16 dicembre 2026 con un binario PHPStan fittizio:
  `bash -n` su entrambi; CWD esterno; scope completo; inclusione esplicita
  di Incentivi e Pdnd; propagazione exit status 12; percorso invalido exit 2.
- **Non verificato sul progetto reale**: il clone privato fallisce per DNS in
  questa sessione, senza directory `laravel/vendor`. I test simulati
  dimostrano solo il comportamento dei wrapper, non il successo di PHPStan.

## Acceptance Criteria

- [x] Entrambi i wrapper senza directory hardcoded.
- [x] Nessun modulo escluso, input `Modules` per il gate completo.
- [x] Exit code del gate propagato; script legacy delegato.
- [x] Test bash isolati di sintassi, scope ed exit code eseguiti.
- [ ] `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules`: exit 0,
  JSON con errors=0 e file_errors=0, banner `[OK] No errors`, output completo.
- [ ] Gate Pest/Pint pertinenti verdi su un clone reale, nessuna regressione.
- [ ] `qmd update` e `graphify update` eseguiti sull'ambiente del repository.
- [ ] Verifica indipendente delle modifiche, della CI e dei chiamanti.

## Rischi e dipendenze aperte

La story Xot/0240 segnala 175 file PHP con conflitti di merge
**nel worktree di un altro ambiente**: questi dati non sono la fotografia
dell'HEAD remoto. Risolverli nell'ambiente proprietario senza perdere WIP
prima di considerare affidabile un gate locale. Non usare il JSON storico
`laravel/phpstan_errors.json` come esito corrente.

## Checkpoint per la ripresa

1. Obiettivo principale: gate PHPStan Modules realmente completo e zero.
2. Contesto e vincoli: branch `dev`, dati sacri, no ignore/baseline,
   lock/swarm BMAD, non sovrascrivere worktree concorrenti.
3. Decisioni e risultati: due wrapper consolidati; test isolati passati,
   full-tree PHPStan non eseguito in questa sessione.
4. Dati e codice chiave: `laravel/run_phpstan_parallel.sh`,
   `laravel/check_all_modules.sh`, story 0240, issue #236.
5. Prossimo passo: usare un clone coerente con vendor installato,
   verificare prima conflitti/boot, poi full-tree PHPStan, Pest/Pint,
   review indipendente, qmd/graphify e chiusura solo con evidenze.
