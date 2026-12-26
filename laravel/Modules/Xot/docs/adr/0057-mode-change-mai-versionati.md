---
title: "I mode change dei file (`100755 => 100644`) non si versionano mai, in nessun progetto"
created: 2026-12-15
updated: 2026-12-16
status: "accepted"
date: 2026-12-15
decision-makers: [team back office]
consulted: [ADR Xot 0049]
informed: [tutti i moduli e i temi Laraxot, tutti i progetti sotto _bases]
qmd: "0057 mode change mai versionati core.fileMode false 100755 100644 chmod executable bit git config locale batte globale git init clone filemode true passaparola jarvis hook vietati CI guard.yml mode-change"
related:
  - ../../../../../docs/rules/no-mode-changes-rule.md
  - ./0049-adopt-madr-4.md
---

# I mode change dei file (`100755 => 100644`) non si versionano mai, in nessun progetto

## Context and Problem Statement

Un commit puo' contenere due cose diverse su un file: il contenuto e il modo (il bit di esecuzione, `100755` contro
`100644`). Quando un client committa i file di un albero i cui permessi sono cambiati (umask diversa, copia, checkout,
un tool che fa `chmod`), git registra un «mode change» per ogni file, senza che una riga di codice sia cambiata. E'
rumore: gonfia i diff, sporca la storia e, quando arriva da un altro albero, riscrive i modi di migliaia di file.

Misurato il 2026-12-15 sotto `/mnt/nas07/var/www/_bases`:

- **Il globale non basta.** `~/.gitconfig` ha `core.fileMode=false`, ma il config **locale** di un repo vince sul
  globale, e `git init` e `git clone` scrivono `filemode = true` in `.git/config` dopo aver sondato il filesystem (ext4:
  i permessi sono reali). Su 281 repository (radice, moduli, temi, `bashscripts`, progetti fratelli) 278 avevano il
  locale a `false` e **3 a `true`**: `base_passaparola_fila5`, `jarvis`, `tataele/plugins/kling-chatgpt-plugin`.
- **Il danno e' gia' in storia.** In `base_passaparola_fila5`, negli ultimi 400 commit, tre commit hanno versionato
  `100755 => 100644` su **14.417**, **3.693** e **870** file (due di Claude il 2026-11-17, uno `.` il 2026-11-21). In
  `laravel/Modules/Job` due commit `.` (2026-11-26 e 2026-11-30, 1 e 6 file). La radice di questo progetto e gli altri
  moduli: nessuno in storia (ultimi 400 commit).
- **Il rischio e' strutturale, in entrambi i versi.** Con `filemode=true` un `git add -A` committerebbe oggi i modi
  diversi dall'indice: la radice **1675 file** (tutti `100644 => 100755`: indice a 644, file su disco eseguibili;
  379 sotto `laravel/Modules`, 298 `laravel/config`, 212 `docs/worklog`), `bashscripts` 994, `Themes/Zero` 86,
  `Modules/User` 28, `Xot` 9, `UI` 4. Non e' un errore di nessuno: indice e disco non concordano.
- **Gli hook non sono una strada.** `bashscripts/git/install-conflict-marker-hooks.sh` e' dichiarato «DEPRECATO: niente
  hook git nei progetti di Marco» perche' «creano solo rogne»: i controlli del progetto sono GitHub Actions.

Come si fa a non versionare mai un mode change, anche quando un clone nuovo nasce con `filemode = true`?

## Decision Drivers

* **Regola dell'utente, senza eccezioni**: «non versionare i mode change mai in nessun progetto».
* **Il locale batte il globale**: una regola che vive solo in `~/.gitconfig` e' falsa per ogni clone fresco.
* **Niente hook git**: decisione gia' presa e documentata nel progetto.
* **Un controllo che vale anche dove la config non arriva**: un'altra macchina, un clone, una PR.
* **Nessuna riscrittura della storia**: forward-only, i commit gia' fatti restano.

## Considered Options

* `core.fileMode=false` in ogni repo (locale) piu' un controllo in CI
* Hook `pre-commit` che rifiuta i mode change
* Forzare `core.fileMode=false` con `GIT_CONFIG_COUNT` nell'ambiente della macchina
* Normalizzare i modi nell'albero (`chmod` di massa)
* Solo `~/.gitconfig` globale (lo stato di prima)

## Decision Outcome

Chosen option: "`core.fileMode=false` in ogni repo (locale) piu' un controllo in CI", because e' l'unica che rispetta
insieme «nessun hook», «il locale batte il globale» e «vale anche fuori da questa macchina»: la config impedisce che il
mode change nasca, la CI lo ferma se nasce comunque.

La decisione, in tre punti:

1. **Config**. In ogni repository, radice, moduli, temi, `bashscripts` e progetti fratelli, `git config --local
   core.fileMode` vale `false`. `git_config_setup` (`bashscripts/lib/custom.sh`) la imposta gia' nei flussi di sync; per
   un clone fuori dai sync si imposta a mano, subito dopo il clone.
2. **CI**. Il job `mode-change` di `.github/workflows/guard.yml` fallisce se la differenza tra la base e `HEAD` contiene
   un file **modificato** il cui modo e' cambiato. File nuovi e cancellati non contano.
3. **Nessun hook**, e nessun `git update-index --chmod` o `git add --chmod` per *cambiare* un modo. L'unico uso lecito
   e' riportare un file al modo che ha nella base, per far sparire un mode change entrato per errore.

### Consequences

* Good, because un clone fresco, un agente o uno script di sync non possono piu' produrre rumore di permessi: la riga
  `filemode = true` non e' piu' un rischio dove la config e' a posto.
* Good, because la regola e' verificabile con un comando e con un job, non e' un impegno a parole.
* Good, because non tocca la storia: i commit di `base_passaparola_fila5` e `Job` restano, nessun `reset`.
* Bad, because con `core.fileMode=false` i file **nuovi** entrano a `100644`: uno script nuovo non e' eseguibile nel
  repo. Si lancia con `bash script.sh`, oppure l'eseguibilita' si da' al deploy (`chmod +x` nel passo di rilascio),
  non nel commit. Gli `100755` gia' nell'indice restano tali.
* Bad, because un mode change voluto (`deploy.sh` `100644 => 100755`, fatto il 2026-12-03 e il 2026-12-11) ora e'
  rifiutato dalla CI. E' la regola scelta, non un effetto collaterale; se un domani servisse un'eccezione, e' un ADR
  nuovo che supera questo.
* Neutral, because la CI di questo progetto oggi non produce segnale (fatturazione GitHub, non codice): finche' non
  riparte, la barriera reale e' la config.

### Confirmation

Un comando di censimento, da lanciare dalla cartella che contiene i progetti:

```bash
/usr/bin/find . -maxdepth 6 \( -name vendor -o -name node_modules -o -name storage -o -name agent-worktrees \) -prune \
  -o -name .git \( -type d -o -type f \) -print | sed 's#/\.git$##' \
  | while IFS= read -r r; do git -C "$r" config --local --get core.fileMode || echo unset; done | sort | uniq -c
```

Esito atteso: una sola riga, `false`. Il 2026-12-15, dopo la correzione dei tre repo, 281 su 281.

La logica del job e' stata provata su un repo sintetico: segnala `100755 => 100644 run.sh` e tace su file nuovo `100755`,
file cancellato e modifica di solo contenuto. Il job **non e' stato eseguito su GitHub** (CI ferma per fatturazione).

## Pros and Cons of the Options

### `core.fileMode=false` in ogni repo (locale) piu' un controllo in CI

* Good, because agisce alla fonte e ha una seconda barriera indipendente dalla macchina.
* Good, because rispetta il «niente hook».
* Bad, because un clone nuovo parte con `filemode = true` finche' qualcuno non lo corregge (mitigato da
  `git_config_setup` e dalla CI).

### Hook `pre-commit` che rifiuta i mode change

* Good, because blocca prima che il commit esista.
* Bad, because il progetto ha deciso di non avere hook git, e un hook vive in `.git/hooks`: non e' versionato e non
  arriva su un clone.

### Forzare `core.fileMode=false` con `GIT_CONFIG_COUNT` nell'ambiente

* Good, because batte anche il config locale (scope «command line») e copre i clone nuovi di questa macchina.
* Bad, because modifica i dotfile dell'utente (`~/.profile`, `~/.zshrc`, `environment.d`) e non copre le altre macchine.
* Neutral, because resta l'opzione da prendere se la riga `filemode = true` ricomparisse anche con `git_config_setup`.

### Normalizzare i modi nell'albero (`chmod` di massa)

* Bad, because cambia davvero i permessi dei file e sposta il problema invece di toglierlo.

### Solo `~/.gitconfig` globale

* Bad, because era lo stato prima di questa decisione, ed e' proprio quello che ha lasciato passare i 19.000 mode change
  di `base_passaparola_fila5`: il locale lo scavalca.

## More Information

Regola operativa: [docs/rules/no-mode-changes-rule.md](../../../../../docs/rules/no-mode-changes-rule.md). Story:
[0360](../digests/stories-aperte.md). Wiki: `bashscripts/ai/wiki/rules/git-workflow.md`
(sezione «Mode change: mai versionati»).

Da rivedere se: (a) la riga `filemode = true` ricompare dopo i flussi di sync, e allora si valuta `GIT_CONFIG_COUNT`;
(b) serve un file eseguibile nel repo, e allora serve un ADR che superi questo.
