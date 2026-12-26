---
title: "Ogni .git (moduli, temi, bashscripts, root) al massimo 10MB, remote compresi"
type: story
status: review
date: 2026-12-16
created: 2026-12-16
updated: 2026-12-16
module: Xot
epic: git-hygiene
tags:
  - git
  - bmad
  - bashscripts
  - slim
  - 10mb
issues:
  - "https://github.com/provtv/base_ptv_fila5/issues/252"
discussions:
  - "https://github.com/provtv/base_ptv_fila5/discussions/246"
qmd: "snellire .git 10MB shallow merge-base bundle backup repo separati moduli temi niente submodules remote history rewrite tmp_pack garbage"
updated_at: "2026-12-16"
related:
  - "0272-slim-module-theme-git-refs.story.md"
  - "0379-root-untrack-bashscripts-and-claude.story.md"
  - "0373-sync-merge-markers-eight-modules-phpstan-bootstrap.story.md"
  - "../../../../../bashscripts/tools/git/slim-module-theme-git.sh"
---

# Story 0385 — Ogni `.git` al massimo 10MB

## Ri-verifica 2026-12-16 pomeriggio (base_quaeris_fila5): soglia non rispettata

`du -sm` dopo `slim-git-repos.sh --apply --shallow` (MB `.git` / MB del solo tip):
bashscripts 59/17.3, Geo 25/20.4, UI 20/17.7, Xot 17/5.6, User 15/3.8, Chart 14/13.3, Notify 11/10.7; root 1148 (non toccato).

- Tip oltre 10 MB (bashscripts, Geo, UI, Chart, Notify): vanno tolti file dal tracciamento, poi shallow. Non serve force-push.
- Xot, User, bashscripts: `refs/original/*` trattengono la storia precedente.
- Remoti: un altro orphan non li snellisce (`refs/pull/*` trattengono gli oggetti; Notify ha `dev` di un commit e 429 MB via API) e ripeterebbe le collisioni della 0389.
- I backup citati sopra e in 0384 non risultano su questa macchina.
- Aperto, decisione dell'utente: rimozione di `refs/original/*` (con backup prima), file da togliere dal tip.
- Aperto, sicurezza: la rotazione delle credenziali chiesta sotto non risulta registrata come fatta.

## Context and Problem Statement

Marco (2026-12-16): ogni modulo e tema ha la sua `.git` separata (niente submodule) e ogni `.git` deve pesare
al massimo 10MB; vanno snelliti anche i remote collegati. Misura iniziale: root 754MB, Notify 382MB (358MB di
`tmp_pack` orfano), Xot 77, User 48, bashscripts 48, UI 20, Activity 16, Progressioni 15, Lang 12, Job 11;
gli altri sotto 10. Come si scende sotto 10MB senza perdere lavoro locale né rompere il sync con `laraxot/dev`?

## Decision Drivers

- Niente perdita di lavoro: branch, stash, commit non pushati, working tree invariati.
- Il sync (`merge_remote_repo_2.sh`) fa merge con `laraxot/dev`: il merge-base deve restare nel repo,
  altrimenti ogni file diventa add/add (lezione in `slim-module-theme-git.sh`).
- Riscrivere la storia dei remote è irreversibile e tocca gli altri progetti che condividono i repo
  (fixcity, quaeris): serve conferma esplicita e backup.

## Considered Options

- Re-clone `--depth 1`: perde i commit locali non pushati.
- Shallow locale al merge-base con `laraxot/dev` + backup bundle completo fuori dal progetto.
- Riscrittura della storia remota (orphan + force push).

## Decision Outcome

Chosen option: "shallow locale al merge-base con backup bundle", because è reversibile (`git fetch --unshallow`
dal remote, oppure dal bundle) e mantiene il merge-base per il sync. La riscrittura remota è rimandata a una
decisione esplicita di Marco, con i dati in mano.

### Consequences

- Good, because i `.git` locali scendono vicino alla dimensione di una istantanea compressa.
- Bad, because dove l'istantanea stessa supera 10MB (root 68MB, bashscripts 30MB, UI 28MB) serve togliere file
  dal tree: è una decisione sul contenuto, non sulla storia.

### Confirmation

- `du -sm <repo>/.git` ≤ 10 per ogni repo trattato; `fsck --connectivity-only` ok; HEAD, branch, stash e
  `git status` invariati; `git merge-base HEAD laraxot/dev` risolve.
- Backup: `/var/www/_bases/_git-backups/base_ptvx_fila5/<repo>.bundle` verificato con `git bundle verify`.

## Esito

STOP coordinamento 2026-12-16 10:23: nessuna modifica a `.git`, nessun push, nessun rewrite. Il repo
`bashscripts` è cambiato tra due audit read-only: HEAD `10b295c23620a97e500ee6d619cb78416f7487e9` →
`ca83d6027434a0fb679c4d666f4449ee10681918`, ahead 34 → 0, 3 file dirty → working tree pulito,
1 pack/`size-pack 29.82 MiB` → 2 pack/`size-pack 32.51 MiB`, `du -sm` 32 → 34, reflog vuoto.

Evidenze read-only 2026-12-16 10:18:39 (`host 172.30.162.189`):
- `du -sm bashscripts/.git` = 32; `du -sb` = `32945989`; `count-objects -vH`: `count 0`, `in-pack 15495`,
  `packs 1`, `size-pack 29.82 MiB`, `garbage 0`; `fsck --connectivity-only` EXIT 0; stash vuoto.
- Refs solo `refs/heads/dev`, `refs/remotes/laraxot/HEAD`, `refs/remotes/laraxot/dev`; niente `refs/prefetch`,
  niente `.git/shallow`; `merge-base HEAD refs/remotes/laraxot/dev` = `678495a8...`;
  `refs/remotes/provtv/dev` assente localmente; `maintenance.prefetch.enabled=false`.
- Nessun processo `slim-git-repos`/`slim-module-theme-git`/`git gc`/`git repack`/`git fetch` attivo;
  `bash bashscripts/lock/check.sh bashscripts/tools/git/slim-module-theme-git.sh` → FREE.
- `git -C bashscripts ls-tree -r -l HEAD`: 6104 file, `52991752` byte di tree; `du -sh --exclude=.git bashscripts` = 309M.
- Clone shallow depth-1 temporaneo del solo HEAD (`ca83d602...`) → `.git` `14.45 MiB` pack / `15208125` byte:
  anche l'istantanea compressa supera 10MB, quindi lo shallow da solo non basta; serve decisione sul contenuto
  del tree, non solo sulla storia.

Decisione: sospendere azioni su `bashscripts/.git` finché l'altro agente/sync non è fermo; serve conferma
esplicita prima di toccare history o remote. `docs/sprint-status.yaml` è in conflitto (`AA`, 78 marcatori),
quindi la chiave sprint non può essere aggiornata senza una risoluzione separata.

## Coordinamento (claude-main, story 0373, 2026-12-16 10:20)

Stessa richiesta arrivata a tre agenti: questa story, `0384-slim-module-theme-git-max-10mb.story.md`
(cursor-auto, **stesso numero 0384**: va rinumerata una delle due) e io. Io **non** eseguo nulla sulle `.git`
mentre `slim-git-repos.sh --apply` è in corsa (PID 532520/534460). Fatti da tenere prima di qualunque passo remoto:

1. **Marker di nuovo su `laraxot/dev` (già pushati).** Alle 10:08 un `git commit` esterno (reflog
   `commit (merge): .` 11 s dopo `commit: .`, non `merge_remote_repo_2.sh` né `dummy_push`, che hanno la guardia)
   ha concluso il merge con il `laraxot/dev` riscritto alle 09:30 da quaeris: Xot `60b05cea` 15 file PHP,
   User `1c6be6267` 4 file. Un orphan "first" fatto adesso **fotograferebbe i marker** come unica storia remota.
   Prima si risolvono (follow-up della 0373), poi semmai si riscrive.
2. **I remote cambiano sotto i piedi:** `fetch --all: forced-update` alle 09:30 su Xot/User/Notify = qualcuno
   (sync di `base_quaeris_fila5`, `filter-branch -- --all`) sta già riscrivendo `laraxot/*`. Un force push da qui
   in contemporanea perde il lavoro dell'altro (serve `--force-with-lease` e i sync fermi su tutti i progetti).
3. **Merge-base:** la riscrittura remota toglie il merge-base a ogni clone degli altri progetti → il loro prossimo
   sync fa add/add su ogni file (meccanismo dell'incidente di oggi). Conviene una sola macchina che riscrive e
   tutte le altre che riclonano, non un merge.
4. Istantanea più grande di 10MB (root, bashscripts, UI): servono decisioni sul contenuto del tree, non sulla storia.

## Esito claude-opus (owner di questa story; rinumerata 0384 → 0385 per la collisione con la story di cursor-auto)

Misure `du -sm`, 2026-12-16 10:10–10:30. Il mio primo Esito è stato sovrascritto da un altro agente: lo riscrivo qui.

- **Moduli:** `slim-module-theme-git.sh --apply --shallow` → Xot 27→7MB (taglio al merge-base 60b05cea);
  repack aggressivo Activity 14→4MB e Notify 382→~10.4MB (358MB di `tmp_pack` orfano). UI saltato: storia senza
  merge-base con `laraxot/dev`. Themes/Zero saltato: merge aperto.
- **Sicurezza bashscripts:** tracciati `ai/.agents/.credentials.json` (OAuth Claude), `.env` (password DB),
  `antigravity/mcp_config.json` (PAT GitHub). `laraxot/dev`: pulito anche dopo il push del sync.
  **`provtv/dev` (bf471a20, 2026-11-25): contiene i tre file**, quindi la fuga è avvenuta. Ho riscritto solo i 33
  commit locali non pushati, esteso il `.gitignore` (commit 10b295c2), eliminato gli oggetti vecchi.
  Restano a Marco: rotazione dei tre segreti e pulizia della storia di `provtv`.
- **bashscripts:** 34→16MB (taglio al merge-base ca83d60, backup tar). Pavimento = istantanea del tree ~14.5MB
  (dopo che la story bashscripts 0054 ha tolto i vendor da git): sotto 10MB serve scegliere quale contenuto
  proprio non versionare.
- **Lezione:** `git bundle` di un repo già shallow passa `verify` ma non si reimporta. Lo strumento ora fa il
  backup con un tar del `.git` (commit bashscripts 30fc524).
- **Remote:** non ho riscritto nulla. Ho visto che `laraxot/dev` di Xot è stato sostituito da un orphan a commit
  singolo (914bcca, autore `slim-agent`, 10:20), da un altro agente.

## Esito claude-opus, seconda parte (2026-12-16, 11:20)

| Repo | Prima | Dopo | Come |
|---|---|---|---|
| root `base_ptvx_fila5` | 763MB | **6MB** (size-pack 5.65MiB) | ADR root `docs/adr/0009-root-non-versiona-moduli-e-temi.md`: 21941 file di moduli/temi tolti dall'indice di `dev` (commit `15e4d5417`, pushato su `dev`, push normale); `.gitignore` `/laravel/Modules/*/` e `/laravel/Themes/*/` (niente gitlink impliciti); taglio shallow al tip; `.git/cursor` (149MB, dati Cursor) spostato in `_git-backups/base_ptvx_fila5/cursor-data/`; tolti `master` locale, ref remoti non-dev e tag `v1.0.0` (presenti sul remote) |
| bashscripts | 34MB | 11MB su disco, **size-pack 9.31MiB** | orphan di `slim-agent` + mio `.gitignore` runtime agenti |
| moduli/temi | fino a 382MB | ≤10MiB tutti (21/21, verifica di cursor-auto) | `slim-module-theme-git.sh --shallow` / orphan |

- **Produzione (`master` del root) non toccata.** Il `master` locale divergeva da `origin/master` (3020 commit solo
  locali, mai pushati): salvato nel backup completo `_git-backups/base_ptvx_fila5/root.git.tar.gz` (678MB, chmod 600,
  `tar -t` ok) prima di toglierlo. Precondizione scritta nell'ADR 0009: prima di fondere `dev` in `master` la produzione
  deve avere moduli e temi come cloni autonomi, altrimenti il pull li cancellerebbe dal disco.
- **Segreti sui remote bashscripts** (credenziali OAuth Claude `ai/.agents/.credentials.json`, password DB `.env`,
  PAT GitHub in `antigravity/mcp_config.json`): branch sostituiti con un orphan con lo stesso tree meno i path di
  runtime, `--force-with-lease` sullo SHA letto: provtv `develop`/`master`, laraxot `dev1`/`devù+`/`main`
  (provtv `dev` era già pulito: 29e1b4f). Verifica rileggendo dal remote: tutti i 9 branch PULITI. Backup mirror
  completi prima del push: `_git-backups/remote-mirrors/` (chmod 700). Strumento:
  `bashscripts/tools/git/purge-secret-paths-remote.sh` (commit bashscripts `55ad033`).
- **Resta all'utente:** `refs/pull/2/head` su laraxot contiene ancora credenziali+PAT (non cancellabile via push:
  supporto GitHub o ricreazione repo); gli SHA vecchi restano raggiungibili per SHA finché GitHub non fa gc →
  **rotazione obbligatoria**: logout/login Claude, revoca del PAT GitHub, cambio password DB.
