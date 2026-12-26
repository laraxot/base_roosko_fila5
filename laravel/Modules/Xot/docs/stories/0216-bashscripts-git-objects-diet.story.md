---
document_type: story
updated: 2026-12-16
title: "bashscripts: fuori da git runtime agenti e vendored di terze parti (7237 → 3200 file)"
status: done
date: 2026-12-09
module: Xot
epic: git-objects-slimming
decision-makers: [utente, claude-opus-5.5]
consulted: []
informed: [flotta fila5]
related:
  - ./0215-adopt-madr-4.story.md
  - ../../../../../bashscripts/ai/wiki/memories/adr-numbered-madr-template.md
qmd: "story 0188 bashscripts git oggetti troppi vendored gitignore todos shell-snapshots tasks runtime bmad gsd claude-flow skill terze parti credenziali oscurate"
---

# bashscripts: fuori da git runtime agenti e vendored di terze parti

## Context and Problem Statement

`bashscripts/.git` aveva 30.000 oggetti (23.223 blob, 6.507 tree, 89 commit) con 7.237 file tracciati, contro l'obiettivo < 10.000 oggetti per repo (memoria `git-slim-regrows-via-sync`). Il peso non era la storia (89 commit) ma il numero di file: `ai/` ne conteneva 6.822. Cosa va tolto da git, cosa si può unire e cosa non dovrebbe esserci?

## Decision Drivers

* In git solo ciò che è nostro e non si rigenera: regole, memorie, wiki, script, skill di progetto.
* Lo stato runtime degli agenti non è documentazione e può contenere dati sensibili.
* Le copie di terze parti si reinstallano con gli installer (BMAD, GSD, claude-flow, plugin Anthropic).
* Gli agenti leggono `.claude` → `bashscripts/ai/.agents`: lì i file devono restare sul disco.
* Nessuna riscrittura della storia (forward-only).

## Considered Options

* Untrack + `.gitignore` di runtime e vendored, file di `.agents` lasciati sul disco, copie morte in `wiki` cancellate
* Solo `ai/wiki/skills` (nessun impatto sugli agenti)
* Shallow/gc senza toccare l'albero

## Decision Outcome

Chosen option: "Untrack + `.gitignore` di runtime e vendored, file di `.agents` lasciati sul disco, copie morte in `wiki` cancellate", because è quanto l'utente ha scelto ("Tutto il vendored") e riduce l'albero del 56%; lo shallow da solo non regge, perché il sync fa ricrescere la storia.

Fatto (staged in `bashscripts`, non committato):

| Categoria | Percorsi | File |
|---|---|---|
| Runtime agenti | `ai/wiki/todos`, `ai/wiki/shell-snapshots`, `ai/wiki/context-mode/sessions`, `ai/{.agents,wiki}/tasks/<uuid>/`, `ai/.agents/snapshots/<hash>/` (repo git di checkpoint) | ~460 |
| Vendored in `.agents` (restano sul disco) | `skills/{bmad,bmod,gsd}*` (45), `get-shit-done`, `bmad-skills`, `command/`, `commands/{gsd,BMad,sparc,swarm,hive-mind,flow-nexus,github,…}`, `helpers/` (claude-flow) | ~2.100 |
| Copie morte in `wiki` (cancellate) | 288 skill di terze parti in `ai/wiki/skills/*/` (docx/pptx/xlsx Anthropic, impeccable, ckm, marketing…), `ai/wiki/commands/gsd`, sottocartelle di `ai/wiki/bmad-skills`, `ai/wiki/helpers` | ~1.700 |
| Unite | `ai/.agents/prompts` era un sottoinsieme esatto di `ai/wiki/prompts`: ora è un symlink | 89 |

Tenuti perché nostri: le 632 skill `.md` di primo livello in `ai/wiki/skills`, `bmad-planning-orchestrator` e `build-provenance-attestation` (personalizzate PTVX), gli 18 `.md` consolidati di `ai/wiki/bmad-skills` (richiamati da `00-TRIGGER_MAP.md`), `commands/bmad` (personalizzato), `gsd-local-patches`.

### Consequences

* Good, because l'albero passa da 7.237 a 3.200 file (2.924 blob distinti): un clone nuovo o uno shallow ha circa 3.600 oggetti, sotto il tetto di 10.000.
* Good, because l'indice QMD del wiki perde circa 1.700 file di terze parti che inquinavano le ricerche.
* Bad, because sulle altre macchine, dopo il sync, i file vendored spariscono dal disco: vanno rilanciati gli installer di BMAD (`npx bmad-method install`), GSD e claude-flow.
* Neutral, because i 30.000 oggetti già nella storia restano finché non si committa, si pusha e si rifà lo shallow del clone (memoria `git-slim-regrows-via-sync`).

### Confirmation

* `git -C bashscripts ls-files | wc -l` → 3200; `git -C bashscripts diff --cached --shortstat` → 4040 file, -603.412 righe.
* Nessun symlink rotto (`find . -maxdepth 4 -xtype l` vuoto) e nessun riferimento rotto nelle regole, eccetto uno in `bmad-workflow.md`, già corretto.

## More Information

* **Sicurezza:** in `ai/.agents/docs/agents-guide.md` (righe 723, 727, 740) e `ai/wiki/how-to/modules-ops.md:689` c'erano password DB reali in chiaro, presenti dal commit `947d0e26` (2026-11-25). Ora sono oscurate. I repository `laraxot/bashscripts_fila5` e `provtv/bashscripts_fila5` sono privati, ma le password restano nella storia: vanno ruotate.
* **Candidati non toccati (script o regole da confermare):** `fix/archive/nested-copy-2025` (40 script di risoluzione conflitti, copia annidata), `docs/superseded` (10), `ai/.agents/{windsurf,plugins,bmad-v6,skill-resources}` (192, probabilmente vendored), `trading/` e `design-comuni/` (fuori tema per bashscripts), i report una tantum alla radice di `ai/.agents` (`CLEANUP_COMPLETE.md`, `CONSOLIDATION_PLAN.md`, …).
* Duplicati residui: 280 blob condivisi da 484 path (`windsurf`, `bmad-v6`, `work-prompts` duplicati al loro interno).

## Acceptance Criteria

- [x] Runtime e vendored fuori da git, con `.gitignore`
- [x] Agenti funzionanti: i file di `.agents` sono ancora sul disco
- [x] Credenziali in chiaro oscurate
- [x] Commit + push di `bashscripts` (`e1f6bde7`, fatto dall'utente)
- [x] Shallow del clone dopo il push (0 ahead): `.git` da 71 MB / 30.500 oggetti a 15 MB / 3.332 oggetti
- [x] Sprint key `Xot/0188-bashscripts-git-objects-diet`

## Esito

Pest: non applicabile (solo tooling e docs). Shallow 2026-12-09: backup `.git` (tgz nello scratchpad di sessione), `fetch --depth=1 laraxot dev` con HEAD == `laraxot/dev`, `reflog expire` + `gc --prune=now --aggressive` + commit-graph → 15 MB, 3.332 oggetti, 1 pack, `fsck --connectivity-only` pulito. Rischio: un merge con copie a storia completa (`merge_remote_repo_2.sh`) fa ricrescere la storia; in quel caso si rifà lo shallow con 0 ahead. Sprint: Xot/0188-bashscripts-git-objects-diet → done.

### Mantenimento ≤ 20 MB (2026-12-09)

* Obiettivo dell'utente: `bashscripts/.git` ≤ 20 MB. Le cartelle ignorate possono ricomparire sul disco (in alcuni progetti servono); conta solo che non siano versionate. Nessun gate Pest: è stato rifiutato.
* Tutti i 3.949 percorsi eliminati sono coperti da `.gitignore` (`git check-ignore`). Fanno eccezione gli 89 di `ai/.agents/prompts`, oggi un symlink.
* `.gitignore` non basta da solo: un merge che porta file tracciati li reintroduce. Per questo c'è `bashscripts/tools/git/untrack-ignored.sh`: in dry-run elenca i file tracciati ma ignorati; con `--fix` esegue `git rm --cached` (i file restano sul disco) (lanciato a mano; niente git hook: l'utente non li vuole, hook rimosso). Controlla anche il peso: sopra `GIT_MAX_MB` (default 20) stampa la procedura di shallow. Primo uso: tolti 7 file di `trading/skills/vendor`.
* Rischio dello shallow (cfr. `tools/git/slim-module-theme-git.sh`): un merge con una copia che non discende dal commit di confine non trova un merge-base e i file diventano add/add. Rimedio: `git fetch --unshallow laraxot dev` prima di quel merge, poi rifare lo shallow.
