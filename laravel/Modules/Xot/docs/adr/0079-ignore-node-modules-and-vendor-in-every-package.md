---
title: "Ogni modulo e tema ignora node_modules/ e vendor/ a qualsiasi profondità"
type: decision
status: accepted
created: 2026-11-30
updated: 2026-11-30
module: Xot
decision-makers: [utente]
qmd: "ADR 0044 gitignore node_modules vendor modulo tema repo annidato sync git add -A dipendenze mai nel repo guardia test"
related:
  - ./0041-no-docs-archive-folders.md
  - ../../tests/Unit/Harness/PackagesIgnoreDependenciesTest.php
---

# Ogni modulo e tema ignora `node_modules/` e `vendor/`

## Contesto

Moduli e temi non sono sottocartelle del repo root: ognuno è un **repo git a sé** (remote `laraxot/module_<nome>_fila5`,
elencati in `gitmodules.ini`; non sono submodule e non esiste alcun `.gitmodules` in nessun pacchetto). Ogni repo ha
quindi il **proprio** `.gitignore`.

Il `.gitignore` del root ha `/node_modules` e `/vendor`, ancorati alla radice del root: non valgono per i repo annidati.

Lo script di sync (`bashscripts/git/subtrees/merge_remote_repo_2.sh`, riga 88) esegue in ogni repo
`git add -A && git commit -am . && … && git push -u laraxot HEAD:dev`. Tutto ciò che non è ignorato finisce su
`laraxot/dev`, senza che nessuno lo abbia deciso.

Le dipendenze nascono dentro i pacchetti: `Themes/Four` ha `package.json` (Vite) e `node_modules/` sul disco; ogni
pacchetto ha il suo `composer.json`, quindi un clone singolo (CI per repo, sviluppo isolato) produce un `vendor/`.

Misura del 2026-11-30 con `git check-ignore`, prima di questa decisione:

- un `node_modules/` annidato (`resources/js/node_modules/…`) **non era ignorato** in 8 repo su 15 (Activity, AI, Cms,
  Gdpr, Notify, Seo, UI, Four): lì c'erano solo forme ancorate (`/node_modules`) o nessuna;
- `Themes/Four` ignorava `/node_modules` ma non `vendor`;
- file tracciati sotto `vendor/` o `node_modules/`: **0** nei 15 repo; sul disco esiste solo `Themes/Four/node_modules`.

Gli strumenti trattano già queste cartelle come estranee: `phpstan.neon` ha `excludePaths` `./*/vendor/*` e
`./*/node_modules/*`, e `NoConflictMarkersInCodeTest` le salta. Mancava la difesa a monte, nel `.gitignore`.

## Driver della decisione

- Un commit di `vendor/` o `node_modules/` è enorme, non si toglie dalla storia (git va solo in avanti) e passa dal sync
  senza revisione.
- La regola deve valere anche per sottocartelle (un sotto-progetto Vite in `resources/js/`, una doc con il suo
  `node_modules`).
- La regola deve viaggiare con il clone: deve stare nel repo, non nella configurazione di una macchina.
- Un solo modo di scriverla, controllabile da un test.

## Alternative scartate

- Affidarsi al `.gitignore` del root: non governa i repo annidati.
- Solo forme ancorate (`/vendor/`, `/node_modules/`): coprono la radice e lasciano scoperte le sottocartelle. È la forma
  che molti repo avevano e quella a cui una normalizzazione automatica può riportare il file.
- `core.excludesFile` globale: non versionato, non segue il clone, non protegge la CI.
- Git hooks: decisione del 2026-11-25 di non usarli («creano solo rogne»).
- `.gitattributes`: non esclude file dall'indice.

## Decisione

Il `.gitignore` di **ogni modulo e di ogni tema che è un repo** contiene, come righe esatte e senza barra iniziale:

```text
node_modules/
vendor/
```

Le righe ancorate già presenti possono restare: sono ridondanti, non dannose. Il blocco porta il commento che rimanda a
questo ADR.

Eccezione documentata: `vendor/` ignora anche `resources/views/vendor/` (viste Laravel pubblicate) e `public/vendor/`.
Oggi nessun pacchetto traccia file lì. Se serve versionare le viste pubblicate, si aggiunge **dopo** la regola
`!resources/views/vendor/` (verificato con `git check-ignore`: la vista torna tracciabile, `public/vendor/` resta
ignorata, perché gli asset pubblicati si rigenerano).

## Conseguenze

- Buono: un `composer install` o `npm install` dentro un pacchetto non sporca più il repo e il sync non li pubblica.
- Buono: le sottocartelle sono coperte; la regola è uguale in tutti i pacchetti.
- Cattivo: una cartella legittima chiamata `vendor/` verrebbe ignorata senza avviso (vedi l'eccezione sopra).
- Cattivo: una regola nel `.gitignore` non toglie dall'indice ciò che è già tracciato: oggi non c'è nulla, ma un
  futuro file tracciato va rimosso con `git rm --cached`, non con un `.gitignore`.
- Cattivo: una normalizzazione automatica dei `.gitignore` può rimuovere le righe; lo intercetta il test.

## Conferma

- Test: `Modules/Xot/tests/Unit/Harness/PackagesIgnoreDependenciesTest.php` (source-level: legge i `.gitignore`, non
  avvia l'applicazione) fallisce se un modulo o tema con repo non ha le due righe esatte.
- Misura del 2026-11-30 dopo la modifica: `git check-ignore` conferma `node_modules/x`, `vendor/x`,
  `resources/js/node_modules/x` e `app/vendor/x` come ignorati in **15 repo su 15** (14 moduli e `Themes/Four`).
- Comando per un singolo pacchetto: `git -C laravel/Modules/<Mod> check-ignore -q resources/js/node_modules/a.js && echo ok`.
- Non coperto: la presenza di file già tracciati sotto queste cartelle (0 al 2026-11-30, misurato con `git ls-files`).
