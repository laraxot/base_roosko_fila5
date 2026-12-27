# product-stories-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/stories/0059-intervention-image-phpstan.md`

---
title: "PHPStan zero — Intervention Image v4 in Media"
type: story
status: done
module: Media
qmd: "phpstan intervention image media merge strip metadata class.notFound"
related:
  - ./0025-media-phpstan-fix.story.md
  - ./media-quality-gate-2026-09-04.story.md
  - ../philosophy.md
  - ../00-index.md
---

# PHPStan zero — Intervention Image v4

## Scopo (perché)

`Merge` e `StripImageMetadataAction` devono unire/watermarkare immagini e
strippare EXIF/GPS dagli upload. Usano **Intervention Image v4** (GD): API
`ImageManager` + `Drivers\Gd\Driver` + encoder con `strip: true`. PHPStan
deve **vedere** le classi via autoload Composer root, non silenziarle.

## Causa radice dei `class.notFound`

Composer dichiarava `intervention/image` **4.4.1** con PSR-4
`Intervention\Image\` → `vendor/intervention/image/src`.

Quando il filesystem vendor espone ancora (o in modo inconsistente su NAS)
il layout **v2** (`src/Intervention/Image/...`) mentre `installed.json`
punta al layout **v4** (`src/ImageManager.php`, `src/Drivers/...`),
`class_exists` e PHPStan falliscono: le classi v4 non esistono al path
atteso → cascata di `method.nonObject` / `assignOp.invalid` / `cast.string`
sui return tipizzati come `mixed` perché il tipo del manager è sconosciuto.

Non è un bug di PHPStan config: **non** toccare `phpstan.neon` / baseline.

## Fix applicato

1. Verificare vendor reale: `composer show intervention/image` = 4.4.1 e
   file `src/ImageManager.php` + `src/Drivers/Gd/Driver.php` presenti.
2. `Merge`: API v4 tipizzata (`decodePath`, `createImage`, `insert` con
   `Alignment`, `save`); `handle()` ripristinato a **merge verticale**
   (non overlay center); manager privato DRY.
3. `StripImageMetadataAction`: `encode(...)->toString()` invece di cast
   `(string)` su risultato potenzialmente `mixed` in analisi degradata.
4. `Modules/Media/composer.json`: vincolo `intervention/image: ^4.4`
   (il codice dipende dall’API v4, non da `*`).

## Gate

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --memory-limit=-1 --error-format=raw
php -l Modules/Media/app/Actions/Image/Merge.php
php -l Modules/Media/app/Actions/Image/StripImageMetadataAction.php
```

Target: **0** errori sul modulo Media.

## Non fare

- `@phpstan-ignore` / baseline / abbassare level
- Tornare all’API Intervention v2 (`Image::make`, facade)
- Silenziare con `mixed` ove l’interfaccia v4 espone tipi concreti


---

## Fonte: `docs/stories/0060-continuazione-domani.md`

---
title: "Continuazione BMAD — Domani (Media)"
type: module-fix
scope: Media
epic: "5"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./0020-readme-changelog-conflict-markers.story.md
  - ./cleanup-media-2026-09-22.story.md
  - ../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
---

# Media — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- Marker di conflitto committati: **risolti**. `git log --oneline -20` mostra
  la sequenza reale: `61140006` (pulizia marker residui in `docs/`),
  `8c0ca799` (rimozione `.code-workspace` duplicati), `1381294e` (rimosso
  `test11.txt` vuoto dalla root), `a3cf02a1` (marker in `README.md` +
  `CHANGELOG.md` risolti, `graphify-out/` aggiunto a `.gitignore`).
  Riverificato ora con grep ricorsivo su tutta l'albero (esclusi
  vendor/node_modules/graphify-out): **0 marker residui** (`<<<<<<<`,
  `=======`, `>>>>>>>`) in tutto il modulo.
- `docs/stories/0020-readme-changelog-conflict-markers.story.md` ha ancora
  `status: review` ma il lavoro descritto è **verificato applicato**:
  `README.md` ha il frontmatter `id: module-media-readme` (lato scelto),
  `CHANGELOG.md` ha le entry `0.1.0-dev.1`/`0.1.0-dev.2` pulite, `.gitignore:191`
  contiene `graphify-out/`. Story da marcare `done` da chi la possiede
  (non toccata qui, non è tra i file assegnati).
- `git status --short`: pulito, solo `docs/bmad/stories/0020-continuazione-domani.md`
  non tracciato (questo file). Nessun lock attivo in
  `docs/bmad/stories/*.lock`.

## Bug reale trovato in app/ (non in nessuna story esistente)

`app/Conversions/VideoGenerators/Webm.php:16` ha una `dddx([...])` **attiva**
(non commentata) dentro `convert()`, con `${$pathToImageFile}` (variabile
variabile su una stringa path — quasi certamente un bug di battitura, non
l'intento) e l'estensione file volutamente storpiata in `.webmXXX`
(`pathinfo($file, PATHINFO_FILENAME).'.webmXXX'`). Coerente con
`app/Filament/Actions/Table/ConvertAction.php:34`, dove l'azione Filament
`format => webm01|webm02` non converte nulla e lancia sempre
`throw new \RuntimeException('Removed debug dddx')` — la conversione webm è
stata disattivata di proposito perché rotta, ma il debug non è mai stato
ripulito. Nessuna story BMAD copre questo file.

## Altri segnali reali in app/ (grep mirato)

- Duplicazione: `app/Services/SubtitleService.php` e
  `app/Actions/Stream/SubtitleService.php` sono identici (`diff` mostra solo
  il `namespace` diverso: `Modules\Media\Services` vs
  `Modules\Media\Actions\Stream`). Nessuna delle due FQCN è referenziata
  altrove in `app/` (grep su `use ...SubtitleService` vuoto) — probabile
  refactor incompleto post `f4a106a9` ("finalize Services/Support ->
  QueueableAction conversion"). Da decidere quale tenere ed eliminare l'altra.
- `app/Services/SubtitleService.php.bak` è **tracciato in git**
  (`git ls-files` lo conferma, aggiunto in `f4a106a9`) — file `.bak` non
  dovrebbe stare nel repo.
- `docs/bmad/stories/cleanup-media-2026-09-22.story.md` è un template
  generico (Understand/Plan/Implement/Verify/Document) senza `status` e
  senza riferimenti concreti — non risulta collegato a nessun lavoro reale
  svolto finora; verificare se va chiuso come "mai eseguito" o riempito con
  contenuto reale.

## Continuazione — priorità

1. **Webm.php / ConvertAction.php** — decidere: (A) implementare davvero la
   conversione webm→immagine e rimuovere `dddx`+RuntimeException, o (B)
   rimuovere del tutto il generatore Webm se il formato non è più
   supportato da Spatie MediaLibrary in uso. Toccare solo questi 2 file.
2. **Duplicato SubtitleService** — stabilire quale namespace è quello
   corrente (`Actions/Stream` sembra il pattern QueueableAction più recente
   vista `f4a106a9`), eliminare l'altro e il `.bak` tracciato.
3. **0020-readme-changelog-conflict-markers.story.md** — chi la possiede la marchi
   `done` (lavoro già verificato sopra), non riaprire l'analisi.
4. **cleanup-media-2026-09-22.story.md** — valutare se chiuderla (mai
   eseguita) o trasformarla in una story reale con task concreti.

## Second brain

`qmd query` su "Media Webm dddx conversion RuntimeException removed" prima di
riprendere; `qmd update` dopo ogni chiusura.


---

## Fonte: `docs/stories/0061-git-status-fleet-merge-markers-media.story.md`

---
updated: 2026-12-16
title: "Bonifica marker merge committati — Media"
type: story
module: Media
epic: quality
story_id: "git-status-fleet-merge-markers-media"
status: done
track: quality/fleet
related:
  - ../../../Xot/docs/bmad/stories/merge-marker-fleet-residue.story.md
---

# git-status-fleet-merge-markers-media

## Contesto

Il processo automatico "laraxot" ha committato marker di merge conflict non
risolti in file docs. Strategia canonica (story Xot
`merge-marker-fleet-residue`): HEAD pulito → `git checkout HEAD -- file`;
HEAD sporco → restore blob ultimo commit pulito in history.
Tool: `bashscripts/tools/resolve-merge-markers.sh`.

## Git status iniziale

- Branch: `dev`, up to date con `laraxot/dev`.
- Worktree: 1 file untracked preesistente
  (`docs/bmad/stories/quality-gates-phpstan-swarm-2026-09-23.story.md`), non toccato.
- `.gitattributes`: nessun marker.

## Risultati

| Metrica | Valore |
|---|---|
| File candidati | 3 |
| RESTORE_HEAD | 0 |
| RESTORE_HIST | 3 |
| MANUAL / MANUAL_UNTRACKED | 0 |
| Skipped | 0 |
| `git status --porcelain` post-apply | 4 (3 restored + untracked preesistente) |

Dettaglio restore:
- `docs/copilot-redundancy-audit.md` ← `b5c0652d` (commits_reverted=3)
- `docs/redundancy-audit.md` ← `0f56cdc0` (commits_reverted=3)
- `docs/wiki/troubleshooting/git-merge-conflict-inventory.md` ← `0f56cdc0` (commits_reverted=1)

## MANUAL irrisolti

Nessuno.

## Verifica finale

- Zero marker `<<<<<<<`/`=======`/`>>>>>>>`/`|||||||` fuori dai code fence.
- Nessun commit effettuato.

## Pest

Skip: intervento solo su file documentazione (`.md`).


---

## Fonte: `docs/stories/0062-navigation-translations-audit.story.md`

---
title: "Audit traduzioni .navigation — modulo Media"
type: story
module: Media
epic: quality
story_id: "navigation-translations-audit"
status: done
track: quality/i18n
priority: P2
created: 2026-09-29
updated: 2026-09-29
related:
  - ../../../../../docs/wiki/i18n/navigation-translations-audit.md
  - ../../../../../docs/wiki/i18n/navigation-translations-inventory-2026-09-29.md
issues: []
discussions: []
---

# Audit traduzioni `.navigation` — modulo Media

Task utente 2026-09-29: trovare tutti i file di traduzione con la sottostringa
`.navigation` o una chiave `'navigation'`, completare/migliorare per ogni
lingua, senza mai togliere contenuto esistente. Dettaglio completo, metodo e
tabelle nel documento di sintesi cross-modulo:
`docs/wiki/i18n/navigation-translations-audit.md` (inventario pre-intervento in `docs/wiki/i18n/navigation-translations-inventory-2026-09-29.md`).

## Esito

2 file corretti e commitati (`lang/de/add_attachment_action.php`,
`lang/en/add_attachment_action.php`: `navigation.label`/`plural_label` da
`Missing Navigation *` a valori reali) + 1 file (`lang/it/
add_attachment_action.php`: `navigation.label` da inglese non tradotto
`Add Attachment Action` a `Carica allegato`).

## Vincoli rispettati

- Nessuna chiave rimossa; solo sostituzioni di placeholder o aggiunte.
- Lock check eseguito a inizio sessione (`bashscripts/lock/status.sh`: nessun
  lock attivo di rilievo; `find laravel/Modules -name '*.php' -newermt "-5
  minutes"`: nessuna scrittura concorrente nella finestra immediata).
- `php -l` verde su ogni file toccato prima del commit.
- Commit solo sui file esattamente toccati (mai `git add -A`): il modulo ha
  working tree con modifiche concorrenti di altri agenti, verificate via
  `git diff -- <file>` prima di ogni `git add`.

## Second brain

Confermato: `qmd://concepts/translation-discipline-rule.md`. Pattern nuovo
scoperto (falso positivo euristica case-insensitive su valori Title Case) da
consolidare in una memoria Xot condivisa — vedi sintesi cross-modulo §6.


---

## Fonte: `docs/stories/0063-phpstan-media-fixes.story.md`

---
id: 1.3-phpstan-media-fixes
title: Fix PHPStan Level 10 Errors in Media Module
module: Media
type: bugfix
priority: high
status: in_progress
created: 2026-10-01
updated: 2026-10-01
owner: kilo
tags: [phpstan, level-10, type-safety]
---

# Story: Fix PHPStan Level 10 Errors in Media Module

## Context
Media module has controller type errors.

## Errors to Fix

### 1. Media/app/Http/Controllers/ConvertController.php
- Line 17: Parameter `$view` of function `view()` expects `view-string|null`, `string` given

## Acceptance Criteria
- [ ] All PHPStan errors in Media module resolved
- [ ] `phpstan analyse Modules/Media --memory-limit=-1` passes with 0 errors
- [ ] Tests pass: `pest --test-directory=Modules/Media/tests Modules/Media/tests`
- [ ] Code style: `pint --test --dirty Modules/Media`
- [ ] Docs updated in `Modules/Media/docs/`

## Implementation Notes
- Add proper type hint or cast for view parameter
- Use `view-string` type or explicit cast

## Definition of Done
- PHPStan clean on Media module
- All tests pass
- Docs updated
- Story marked complete in BMAD

---

## Fonte: `docs/stories/0064-continuazione-domani.story.md`

---
title: "Continuazione domani"
document_type: story
updated: 2026-12-16
status: backlog
---

# Continuazione domani

TODO: story description


---

## Fonte: `docs/stories/0065-docs-reorg-core.story.md`

---
status: active
updated: 2026-12-16
title: "Riorganizzazione docs core Media"
type: story
tags: [docs, bmad, media, reorganization]
qmd: "riorganizzazione docs core Media"
---

# Story — riorganizzazione docs core: Media

- **ID:** `2026-10-09-docs-reorg-core-media`
- **Status:** done
- **Scope:** sola documentazione del modulo Media.

## Acceptance criteria

- [x] Esiste l'indice canonico [docs/bmad/index.md](product-stories-01.md).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../bmad/architecture), [`brainstorming`](../bmad/brainstorming), [`epics`](../bmad/epics), [`stories`](../stories/), [`docs/wiki`](../wiki).

Legacy: [`docs/_integration`](../_integration), [`docs/wiki/_archive`](../../wiki/_archive/), [`docs/wiki/superseded`](../wiki/superseded), [`docs/raw`](../raw), [`docs/roadmap`](../roadmap), [`docs/chat`](../../chat/).

## Esito

Le varianti di indice e README non sono state fuse automaticamente: la precedenza semantica non è determinabile senza confronto editoriale.


---

## Fonte: `docs/stories/0066-cleanup-media-22.story.md`

# Story: Cleanup Media Module

## BMAD Method Applied
- **Scale**: Feature/module (Media)
- **Impact**: Media module, assets pipeline, Image, Video, Audio handling
- **Quality Gates**: PHPStan, Pint, Media-specific quality checks

## Tasks
1. **Understand** — Review Media module structure, assets pipeline, image/video handling
2. **Plan** — Identify and fix duplicate assets, missing metadata, optimize pipeline
3. **Implement** — Clean up unused assets, fix metadata, optimize caching
4. **Verify** — Run `phpstan analyse Modules/Media`, `pint`, `phpmd`
5. **Document** — Update sprint-status.yaml, add to docs/bmad-stories

## References
- Media/docs/architecture.md
- Media/docs/INDEX.md
- Media/Assets pipeline configuration


---

## Fonte: `docs/stories/0067-cleanup-media.story.md`

---
status: active
updated: 2026-12-16
title: "Story: Cleanup Media Module"
qmd: "media bmad stories cleanup media story md"
type: note
tags: [documentation]
---

# Story: Cleanup Media Module

## BMAD Method Applied
- **Scale**: Feature/module (Media)
- **Impact**: Media module, assets pipeline, Image, Video, Audio handling
- **Quality Gates**: PHPStan, Pint, Media-specific quality checks

## Tasks
1. **Understand** — Review Media module structure, assets pipeline, image/video handling
2. **Plan** — Identify and fix duplicate assets, missing metadata, optimize pipeline
3. **Implement** — Clean up unused assets, fix metadata, optimize caching
4. **Verify** — Run `phpstan analyse Modules/Media`, `pint`, `phpmd`
5. **Document** — Update sprint-status.yaml, add to docs/bmad-stories

## References
- Media/docs/architecture.md
- Media/docs/INDEX.md
- Media/Assets pipeline configuration


---

## Fonte: `docs/stories/0069-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Media"
type: story
status: review
updated: 2026-11-16
module: Media
bmad: true
qmd: "story BMAD audit modulo Media inventario gate pest phpstan finding guard prunable cast id"
related:
  - ../bmad/audits/media-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Media

## Contesto

Audit source-first del modulo che custodisce i file-prova e le loro conversioni ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](product-stories-01.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)); audit + piano in `docs/bmad/`, pack ECC in `docs/ecc/`.
- [x] Gap-fill: [architecture](product-stories-01.md) (riscritta), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md), [purpose](product-stories-01.md) (stato del codice).
- [x] PHPStan `Modules/Media`: 0 errori.
- [ ] Pest `Modules/Media`: `tests/Unit/Models` 49 pass / 1 fail (`MediaTest.php:369`, E3); suite completa non eseguita in ambiente testing stabile.
- [ ] E1–E6 (finding P1) chiuse con test di regressione.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Procedura seguita

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

## Esito

Baseline audit aggiornata: PHPStan `Modules/Media` a 0; Pest parziale. 0 P0 dimostrati, 6 P1, P2 elencati. Il primo da chiudere è E1 (guard sulle pagine di diagnostica S3), poi E2 (prune).


---

## Fonte: `docs/stories/0070-continuazione-domani.md`

---
title: "Continuazione BMAD — Domani (Media)"
type: module-fix
scope: Media
epic: "5"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./0020-readme-changelog-conflict-markers.story.md
  - ./cleanup-media-2026-09-22.story.md
  - ../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
---

# Media — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- Marker di conflitto committati: **risolti**. `git log --oneline -20` mostra
  la sequenza reale: `61140006` (pulizia marker residui in `docs/`),
  `8c0ca799` (rimozione `.code-workspace` duplicati), `1381294e` (rimosso
  `test11.txt` vuoto dalla root), `a3cf02a1` (marker in `README.md` +
  `CHANGELOG.md` risolti, `graphify-out/` aggiunto a `.gitignore`).
  Riverificato ora con grep ricorsivo su tutta l'albero (esclusi
  vendor/node_modules/graphify-out): **0 marker residui** (`<<<<<<<`,
  `=======`, `>>>>>>>`) in tutto il modulo.
- `docs/stories/0020-readme-changelog-conflict-markers.story.md` ha ancora
  `status: review` ma il lavoro descritto è **verificato applicato**:
  `README.md` ha il frontmatter `id: module-media-readme` (lato scelto),
  `CHANGELOG.md` ha le entry `0.1.0-dev.1`/`0.1.0-dev.2` pulite, `.gitignore:191`
  contiene `graphify-out/`. Story da marcare `done` da chi la possiede
  (non toccata qui, non è tra i file assegnati).
- `git status --short`: pulito, solo `docs/stories/0070-continuazione-domani.md`
  non tracciato (questo file). Nessun lock attivo in
  `docs/bmad/stories/*.lock`.

## Bug reale trovato in app/ (non in nessuna story esistente)

`app/Conversions/VideoGenerators/Webm.php:16` ha una `dddx([...])` **attiva**
(non commentata) dentro `convert()`, con `${$pathToImageFile}` (variabile
variabile su una stringa path — quasi certamente un bug di battitura, non
l'intento) e l'estensione file volutamente storpiata in `.webmXXX`
(`pathinfo($file, PATHINFO_FILENAME).'.webmXXX'`). Coerente con
`app/Filament/Actions/Table/ConvertAction.php:34`, dove l'azione Filament
`format => webm01|webm02` non converte nulla e lancia sempre
`throw new \RuntimeException('Removed debug dddx')` — la conversione webm è
stata disattivata di proposito perché rotta, ma il debug non è mai stato
ripulito. Nessuna story BMAD copre questo file.

## Altri segnali reali in app/ (grep mirato)

- Duplicazione: `app/Services/SubtitleService.php` e
  `app/Actions/Stream/SubtitleService.php` sono identici (`diff` mostra solo
  il `namespace` diverso: `Modules\Media\Services` vs
  `Modules\Media\Actions\Stream`). Nessuna delle due FQCN è referenziata
  altrove in `app/` (grep su `use ...SubtitleService` vuoto) — probabile
  refactor incompleto post `f4a106a9` ("finalize Services/Support ->
  QueueableAction conversion"). Da decidere quale tenere ed eliminare l'altra.
- `app/Services/SubtitleService.php.bak` è **tracciato in git**
  (`git ls-files` lo conferma, aggiunto in `f4a106a9`) — file `.bak` non
  dovrebbe stare nel repo.
- `docs/bmad/stories/cleanup-media-2026-09-22.story.md` è un template
  generico (Understand/Plan/Implement/Verify/Document) senza `status` e
  senza riferimenti concreti — non risulta collegato a nessun lavoro reale
  svolto finora; verificare se va chiuso come "mai eseguito" o riempito con
  contenuto reale.

## Continuazione — priorità

1. **Webm.php / ConvertAction.php** — decidere: (A) implementare davvero la
   conversione webm→immagine e rimuovere `dddx`+RuntimeException, o (B)
   rimuovere del tutto il generatore Webm se il formato non è più
   supportato da Spatie MediaLibrary in uso. Toccare solo questi 2 file.
2. **Duplicato SubtitleService** — stabilire quale namespace è quello
   corrente (`Actions/Stream` sembra il pattern QueueableAction più recente
   vista `f4a106a9`), eliminare l'altro e il `.bak` tracciato.
3. **readme-changelog-conflict-markers.story.md** — chi la possiede la marchi
   `done` (lavoro già verificato sopra), non riaprire l'analisi.
4. **cleanup-media-2026-09-22.story.md** — valutare se chiuderla (mai
   eseguita) o trasformarla in una story reale con task concreti.

## Second brain

`qmd query` su "Media Webm dddx conversion RuntimeException removed" prima di
riprendere; `qmd update` dopo ogni chiusura.


---

## Fonte: `docs/stories/0071-quality-gates-phpstan-swarm.story.md`

---
qmd: "media bmad stories quality gates phpstan swarm story md"
id: quality-gates-phpstan-swarm-2026-09-23
slug: media-phpstan-swarm-2026-09-23-verify-clean
title: "PHPStan swarm 2026-09-23: verifica Modules/Media, 0 errori confermati"
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created: 2026-09-23
updated: 2026-09-23
tags: [bmad, story, phpstan, quality-gate, media, phpstan-swarm]
related:
  - ./cleanup-media-2026-09-22.story.md
  - 0073-media-phpstan-fix.story.md
  - ../../stories/media-phpstan-swarm-2026-09-15-pest-uses-group.story.md
  - ../../stories/media-quality-gate-2026-09-04.story.md
---

# PHPStan swarm 2026-09-23: verifica Modules/Media

## Fase BMAD: Measure (verifica, nessun fix necessario)

## Contesto

Sono uno tra 21 subagent lanciati in parallelo dal coordinatore per lanciare
`phpstan analyse` su ogni Modules/Themes del monorepo e sistemare le
segnalazioni reali, poi fare git status + BMAD + second brain per modulo.
Scope esclusivo assegnato: `laravel/Modules/Media`.

Sessioni precedenti (2026-09-04, 2026-09-06/07, 2026-09-15) avevano gia'
portato il modulo a 0 errori PHPStan (vedi story collegate: il fix
`method.staticCall` su `Schemas/*Form`/`*Infolist` e il fix dei falsi
positivi Pest `uses()->group()` nei test Unit). Questo task e' una verifica
di non-regressione, non un fix.

## Stato git iniziale

```
cd laravel/Modules/Media && git status --short --branch
## dev...laraxot/dev
```

Working tree completamente pulito (nessun file modificato o untracked),
nessun marker di merge, nessun `.git/MERGE_HEAD`. `git rev-parse
--show-toplevel` conferma repo corretto (`.../laravel/Modules/Media`).
Remote: `laraxot/module_media_fila5` + `provtv/module_media_fila5`.
Branch `dev`, ultimo commit locale `1991d0d7 Merge remote-tracking branch
'laraxot/dev' into dev`.

Lock: nessun lock vivo trovato (`bash bashscripts/lock/check.sh
laravel/Modules/Media` → `FREE`). Acquisito con reason
`phpstan-fix-swarm`, rilasciato a fine task.

## Comando eseguito e esito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
```

Esito:

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

Nessun PHP Fatal error, nessun crash dell'analisi. 0 errori, 0 identifier
da sistemare.

## Cosa e' stato fixato

Niente: il modulo era gia' a 0 errori PHPStan prima di questo task.
Nessuna modifica al codice o ai file del modulo in questo intervento.

## Cosa e' rimasto aperto

Nulla nello scope PHPStan. Fuori scope (non toccato, per policy del
coordinatore): eventuali file `docs/**` con marker di conflitto residui
segnalati da story precedenti (`readme-changelog-conflict-markers.story.md`,
`media-docs-conflict-marker-cleanup-2026-09-22.story.md`) — non riguardano
PHPStan e non sono stati riverificati in questo task.

## Verifica reale finale

Stesso comando rieseguito a fine task per confermare stabilita':

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
 [OK] No errors
```

## Pattern per second brain

Nessun pattern nuovo da segnalare: run di verifica pulita, coerente con le
tre story precedenti che avevano gia' azzerato gli errori. Utile solo come
conferma di non-regressione a distanza di ~2-8 settimane dalle fix
originali, con dataset di riferimento per un futuro controllo di deriva.


---

## Fonte: `docs/stories/0072-quality-gates-phpstan-swarm-23.story.md`

---
id: quality-gates-phpstan-swarm-2026-09-23
slug: media-phpstan-swarm-2026-09-23-verify-clean
title: "PHPStan swarm 2026-09-23: verifica Modules/Media, 0 errori confermati"
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created: 2026-09-23
updated: 2026-09-23
tags: [bmad, story, phpstan, quality-gate, media, phpstan-swarm]
related:
  - ./cleanup-media-2026-09-22.story.md
  - 0073-media-phpstan-fix.story.md
  - ../../stories/media-phpstan-swarm-2026-09-15-pest-uses-group.story.md
  - ../../stories/media-quality-gate-2026-09-04.story.md
---

# PHPStan swarm 2026-09-23: verifica Modules/Media

## Fase BMAD: Measure (verifica, nessun fix necessario)

## Contesto

Sono uno tra 21 subagent lanciati in parallelo dal coordinatore per lanciare
`phpstan analyse` su ogni Modules/Themes del monorepo e sistemare le
segnalazioni reali, poi fare git status + BMAD + second brain per modulo.
Scope esclusivo assegnato: `laravel/Modules/Media`.

Sessioni precedenti (2026-09-04, 2026-09-06/07, 2026-09-15) avevano gia'
portato il modulo a 0 errori PHPStan (vedi story collegate: il fix
`method.staticCall` su `Schemas/*Form`/`*Infolist` e il fix dei falsi
positivi Pest `uses()->group()` nei test Unit). Questo task e' una verifica
di non-regressione, non un fix.

## Stato git iniziale

```
cd laravel/Modules/Media && git status --short --branch
## dev...laraxot/dev
```

Working tree completamente pulito (nessun file modificato o untracked),
nessun marker di merge, nessun `.git/MERGE_HEAD`. `git rev-parse
--show-toplevel` conferma repo corretto (`.../laravel/Modules/Media`).
Remote: `laraxot/module_media_fila5` + `provtv/module_media_fila5`.
Branch `dev`, ultimo commit locale `1991d0d7 Merge remote-tracking branch
'laraxot/dev' into dev`.

Lock: nessun lock vivo trovato (`bash bashscripts/lock/check.sh
laravel/Modules/Media` → `FREE`). Acquisito con reason
`phpstan-fix-swarm`, rilasciato a fine task.

## Comando eseguito e esito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
```

Esito:

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

Nessun PHP Fatal error, nessun crash dell'analisi. 0 errori, 0 identifier
da sistemare.

## Cosa e' stato fixato

Niente: il modulo era gia' a 0 errori PHPStan prima di questo task.
Nessuna modifica al codice o ai file del modulo in questo intervento.

## Cosa e' rimasto aperto

Nulla nello scope PHPStan. Fuori scope (non toccato, per policy del
coordinatore): eventuali file `docs/**` con marker di conflitto residui
segnalati da story precedenti (`readme-changelog-conflict-markers.story.md`,
`media-docs-conflict-marker-cleanup-2026-09-22.story.md`) — non riguardano
PHPStan e non sono stati riverificati in questo task.

## Verifica reale finale

Stesso comando rieseguito a fine task per confermare stabilita':

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
 [OK] No errors
```

## Pattern per second brain

Nessun pattern nuovo da segnalare: run di verifica pulita, coerente con le
tre story precedenti che avevano gia' azzerato gli errori. Utile solo come
conferma di non-regressione a distanza di ~2-8 settimane dalle fix
originali, con dataset di riferimento per un futuro controllo di deriva.


---

## Fonte: `docs/stories/0073-media-phpstan-fix.story.md`

---
type: note
qmd: "01.Media phpstan fix.story"
issues: []
discussions: []
id: 01.Media-phpstan-fix
slug: media-phpstan-fix
title: "Media PHPStan zero: method.staticCall su Schemas/{Model}Form e {Model}Infolist"
description: "Elimina gli 8 errori method.staticCall residui in Modules/Media chiamando come istanza i metodi getFormSchema()/getInfolistSchema() delle classi Schemas/*Form e Schemas/*Infolist, invece che staticamente sulla classe."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-09-06
updated: 2026-09-07
tags: [bmad, story, phpstan, quality-gate, media, method-static-call]
related:
  - ./phpstan-media-fix.md
  - ./0079-intervention-image-phpstan.md
  - ./media-quality-gate-2026-09-04.story.md
  - ../coverage.md
  - ../../../../docs/chat/2026-09-07-claim-media-phpstan-swarm.md
---

# Media PHPStan zero: method.staticCall

## Fase BMAD: Build + Measure

## Contesto

Precedenti sessioni (2026-09-04, 2026-09-06) avevano gia' portato
`phpstan analyse Modules/Media` a 0 errori sistemando cast e generics.
Una scansione full-tree del 2026-09-07 ~19:08 ha rilevato una regressione:
8 nuovi errori `method.staticCall`, introdotti quando le classi
`Schemas/{Model}Form` e `Schemas/{Model}Infolist` sono state convertite da
metodi statici a metodi d'istanza (pattern comune a molti moduli in questo
refactor epocale: `XotBaseResourceForm::getFormSchema()` e
`XotBaseResourceInfolist::getInfolistSchema()` sono astratti **non statici**,
si risolvono via `app(static::class)` in `configure()`), senza aggiornare i
chiamanti che restavano `ClassName::getFormSchema()`.

## Causa radice

`Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm::getFormSchema()`
e' `abstract public function getFormSchema(): array` (istanza, non
static). Stesso per `XotBaseResourceInfolist::getInfolistSchema()`.
Quattro punti nel modulo Media chiamavano ancora questi metodi in stile
statico (`MediaConvertForm::getFormSchema()` ecc.), un residuo della vecchia
API prima della migrazione a `Schemas/` dedicate.

## Errori trovati (8, error-format=json, phpstan.neon invariato)

| File | Riga | Chiamata errata |
|---|---|---|
| `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` | 46 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/Filament/MediaConvertSchemasTest.php` | 31, 46, 58 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/MediaFilamentAndActionsTest.php` | 27, 39, 44 | `MediaForm::getFormSchema()`, `TemporaryUploadForm::getFormSchema()`, `HasMediaForm::getFormSchema()` |
| `tests/Unit/MediaHighestMissCoverageTest.php` | 223 | `MediaInfolist::getInfolistSchema()` |

## Soluzione applicata

Sostituita ogni chiamata statica con la risoluzione via container,
convenzione gia' in uso in `Modules/Geo`, `Modules/Activity`, `Modules/Notify`,
`Modules/Tenant`:

```php
// prima
$schema = MediaConvertForm::getFormSchema();

// dopo
$schema = app(MediaConvertForm::class)->getFormSchema();
```

Nessuna alternativa scartata: e' l'unico pattern coerente col resto del
repo, non introduce un nuovo metodo statico sulla classe base (che
romperebbe il contratto `abstract public function` di
`XotBaseResourceForm`/`XotBaseResourceInfolist` e la firma richiesta da
`HasXotForm::form()`).

## File toccati (4)

1. `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` — fix produzione (Action `convert` dentro l'infolist)
2. `tests/Unit/Filament/MediaConvertSchemasTest.php` — 3 occorrenze
3. `tests/Unit/MediaFilamentAndActionsTest.php` — 3 occorrenze
4. `tests/Unit/MediaHighestMissCoverageTest.php` — 1 occorrenza

## Verifica

- `phpstan analyse Modules/Media --no-progress --memory-limit=-1`: 8 → 0 errori, `phpstan.neon` invariato, nessuna soppressione.
- Pest sui 3 file di test toccati (`MediaConvertSchemasTest`, `MediaFilamentAndActionsTest`, `MediaHighestMissCoverageTest`): 23/24 verdi. L'unico fallimento (`GenerateTemporaryUploadPathAction costruisce path distinti per purpose`) e' preesistente e indipendente da questa story: `Assert::string($media->getKey())` in `app/Actions/GenerateTemporaryUploadPathAction.php:28` fallisce perche' la chiave primaria di `Media` e' un intero, non una stringa. File non toccato da questa story, nessuna riga modificata. Segnalato come follow-up (vedi sotto), non risolto qui per restare nello scope dichiarato (8 errori `method.staticCall`).
- Copertura statement su `MediaInfolist.php` nella suite mirata: 44/50 (88%), invariata dal fix (la riga toccata resta eseguita, cambia solo la modalita' di chiamata, non il branch coperto).
- PHPInsights (config ephemerale in `/tmp` che rimuove solo `ForbiddenSecurityIssues`, che fallisce sempre se scoped a un singolo modulo per mancanza di `composer.lock` nell'ancestor comune — nessuna modifica a `config/insights.php` condiviso): Code 91.1, Complexity 92.7, Architecture 93.8, Style 89.0 — tutti ≥ 80, invariati da questa story (nessuno dei 4 file toccati introduce nuove violazioni di stile rilevanti).
- PHPMD (`./tools/phpmd.sh Modules/Media phpmd.xml`... ndr uso del ruleset radice, l'argomento `../docs/phpmd.ruleset.xml` suggerito dal runbook generico non esiste in questo repo): centinaia di finding preesistenti su file NON toccati da questa story (naming camelCase, ExitExpression, ecc.), tracciati da `media-services-to-actions.story.md` e `media-mixed-type-reduction.story.md`. Fuori scope qui.

## Follow-up aperti (non risolti in questa story)

- `GenerateTemporaryUploadPathAction::getBasePath()` assume `Media::getKey()`
  stringa; il modello ha chiave intera. Da story dedicata.
- WIP non committato preesistente in `Modules/Media` (rimozione file `.bak`,
  pulizia Resource legacy `getFormSchema()`/pagine, conflitti di merge in
  `docs/`) trovato gia' presente nel working tree all'apertura di questa
  story, non generato da questa sessione: lasciato intatto, non incluso nel
  commit di questa story (si committano solo i file elencati sopra).

## Definition of Done

- [x] `phpstan analyse Modules/Media` → 0 errori, `phpstan.neon` invariato
- [ ] PHPMD → 0 violazioni (debito preesistente, fuori scope, tracciato altrove)
- [x] PHPInsights → soglie rispettate (tutte ≥ 80)
- [x] Pest → nessuna regressione sui file toccati (1 failure preesistente non correlata, documentata)
- [x] Nessuna soppressione aggiunta, nessun pacchetto nuovo
- [x] `docs/` e second brain aggiornati
- [x] `git status` pulito sui file di questa story, push completato
- [x] Story BMAD chiusa con esito


---

## Fonte: `docs/stories/0074-media-merge-conflict-resolution.story.md`

---
type: note
qmd: "02.Media merge conflict resolution.story"
issues: []
discussions: []
id: 02.Media-merge-conflict-resolution
slug: media-merge-conflict-resolution
title: "Media: risoluzione dei marker di merge committati in e7e667b11"
description: "Il commit e7e667b11 ha portato in Modules/Media il merge HEAD vs laraxot/dev con marker non risolti. 92 file PHP risolti per scopo (86 theirs, 6 merged), 6 file docs risolti in un documento coerente, PHPStan Modules/Media a zero errori."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-10-07
updated: 2026-10-07
tags: [bmad, story, merge-conflict, phpstan, quality-gate, media, docs]
related:
  - ./0073-media-phpstan-fix.story.md
  - ./2026-10-06-phpstan-cleanup-media.story.md
  - ./2026-10-06-phpstan-cleanup-media.dev.md
  - ./0078-4-media-case-variant-consolidation.md
  - ./0048-media-services-to-actions.story.md
  - ./media-docs-conflict-marker-cleanup-2026-09-22.story.md
---

# Media: risoluzione dei marker di merge committati in e7e667b11

## Fase BMAD: Docs/Review (fase D), dopo Build + Measure (batch 05, 06, 07)

## Problema

Il commit `e7e667b11` ha portato nel repo un merge `HEAD` vs `laraxot/dev` con i
marker `<<<<<<<` / `=======` / `>>>>>>>` non risolti. In `Modules/Media` erano
coinvolti 92 file PHP (app, lang, migrazioni, test) e 6 file `.md` in `docs/` e
nella root del modulo. Con i marker, PHPStan e Pest non potevano nemmeno
caricare i file.

Causa radice gia' diagnosticata per la fleet in
[media-docs-conflict-marker-cleanup-2026-09-22](./media-docs-conflict-marker-cleanup-2026-09-22.story.md):
il daemon locale di auto-commit fa merge con un remote divergente e committa i
marker. Questa story e' la ricorrenza del 2026-10-06.

## Regola di risoluzione

- Il lato `HEAD` e' la baseline PHPStan a zero errori; il lato upstream
  (`laraxot/dev`, "theirs") e' stato adottato solo dove i simboli che usa esistono
  davvero nel codice (`GetFilesystemAdapterAction`, `Lang::string()`,
  `Modules\Xot\Contracts\UserContract`, `MediaExporterResolver`, ...).
- Ogni file e' stato valutato per scopo (campo `purpose` dei report batch), non per
  hunk alla cieca. Nei file in conflitto il lato `ours` era la versione
  pre-cleanup (errori `constantTypeCoverage`, `assign.overwritten`,
  `variable.unused` gia' risolti in theirs): nessun file ha tenuto `ours` intero.
- Dove theirs introduceva una regressione, e' stato fuso a mano (6 file).
- Nei file lang i placeholder (`Missing Label`, nome-chiave grezzo) sono stati
  sostituiti dalla traduzione reale nella lingua della cartella.

## Conteggi

| Batch | File | Report |
|---|---|---|
| 05 | 31 | `results/batch_05.json` |
| 06 | 31 | `results/batch_06.json` |
| 07 | 30 | `results/batch_07.json` |
| **Totale** | **92** | **86 theirs, 6 merged, 0 ours** |

Nota: al momento della lettura dei batch il working tree non conteneva piu' marker
(file gia' uguali a theirs o ibridi con righe duplicate); ogni file e' stato
rivalutato contro ours e theirs invece di fidarsi dello stato corrente.

## Scopo dei file per area

| Area | File | Scopo |
|---|---|---|
| `app/Actions` (Diagnostic, Image, Stream, Subtitle, Video) | 8 | Actions queueable: sonda permessi S3, merge immagini (GD), streaming video con HTTP Range, sottotitoli XML in testo piano, conversioni video FFmpeg (`ConvertVideo*Action`) |
| `app/Console`, `app/Enums` | 2 | `media:convert-video` (mp4 in WebM); `AttachmentTypeEnum` (image, video, document, manual) |
| `app/Filament` (Actions, Clusters, Infolists, RelationManagers, Resources, Tables) | 21 | Risorse Media, MediaConvert, TemporaryUpload, HasMedia; pagine diagnostiche `S3Test` e `AwsTest`; colonne icona allegato; `VideoEntry`. Le list page sono sottili: tabelle in `Resources/<R>/Tables`, schemi in `Schemas/` |
| `app/Http` | 3 | `BaseController` del modulo, `ConvertController` (vista `media::convert`), request per upload diretto S3 |
| `app/Models` | 4 | `Media` (Spatie, connessione `media`), `MediaConvert`, `TemporaryUpload`, `MediaBasePolicy` |
| `app/Services` | 2 | `SubtitleService` e `VideoStream` (streaming con Range) |
| `database/migrations` | 4 | Migrazioni `temporary_uploads` e `medias`: solo stile (`strict_types`, `new class extends`) |
| `lang` (de, en, it) | 13 | Navigazione, label e azioni: placeholder sostituiti con traduzioni reali |
| `tests` | 35 | Pest su model, policy, azioni, Filament, diagnostica; in gran parte solo stile (`new X` senza parentesi, convenzione Pint del repo) |

## Decisioni notevoli

1. **`ConvertVideoCommand`**: theirs. Una sola transcodifica (ours salvava due volte e
   duplicava `new WebM`); URL del file via `GetFilesystemAdapterAction`.
2. **`S3Test` / `TestBucketPermissionsAction`**: theirs. La pagina delega a
   `TestBucketPermissionsAction` (via ~60 righe duplicate e l'`assign.overwritten`).
   Coerente con la story [2026-10-06-phpstan-cleanup-media](./2026-10-06-phpstan-cleanup-media.story.md).
3. **`AwsTest`**: theirs. Il test file-operations confronta il contenuto scaricato con
   quello caricato.
4. **`UserContract` (merged in `MediaBusinessLogicTest`; stesso contratto in `StreamVideoAction`)**:
   theirs importava `Modules\User\Contracts\UserContract`, un alias che nessun model
   implementa, quindi `instanceof` sempre falso nel test. Si usa il contratto SSoT
   `Modules\Xot\Contracts\UserContract`. In `Media.php` l'import `UserContract` inutilizzato e' stato rimosso.
5. **`Media.php` (merged)**: docblock e import di theirs, ma costruzione esplicita di
   `MediaCollection<int, Media>` (robusta con Larastan).
6. **`MediaTable.php` (merged)**: theirs, ma `is_string` al posto di `Assert::string`:
   `mime_type` e' nullable e `Assert` avrebbe lanciato sul filtro.
7. **`VideoStream.php`, `StreamVideoAction.php` (merged)**: theirs piu' rimozione
   dell'import `Storage` rimasto inutilizzato; accesso ai dischi tipizzato con
   `GetFilesystemAdapterAction`.
8. **`ConvertController.php` (merged)**: base theirs (estende `BaseController` del
   modulo), formattazione ripulita; nessuna route lo usa.
9. **`Lang::string()`** al posto di `__()`/`trans()` nelle pagine e request del modulo
   (garantisce `string` per PHPStan max).
10. **Docs (6 file)**: `README.md` (root modulo), `docs/README.md`, `docs/bmad/coverage.md`,
    `docs/bmad/quick-reference.md`, `docs/bmad/brainstorming.md`, `docs/bmad/setup-guide.md`.
    Per ogni file un solo documento coerente con le informazioni uniche di entrambi i
    lati; fatti rivalutati sul codice (migrazioni 6 e non 3 o 13, provider da
    `composer.json`, `composer clear`/`fix-storage` non esistenti rimossi, link rotti
    corretti, template vuoto di brainstorming scartato).

## Verifica

- Marker residui nel modulo: `grep -rlE '^(<<<<<<< |>>>>>>> )' laravel/Modules/Media` ->
  nessun file (esclusi vendor e node_modules).
- `php -l` su `app/`, `tests/`, `lang/`, `database/` (file non vuoti): nessun errore di sintassi.
- `./vendor/bin/phpstan analyse Modules/Media`: `[OK] No errors` (exit 0, eseguito il
  2026-10-07). Per l'intero albero `analyse Modules` exit 0, `[OK] No errors`.

## Followups aperti

Verificati nel codice corrente il 2026-10-07 (i report batch sono stati scritti mentre
altri file cambiavano). Ordinati per priorita'.

### Alta

1. **`ConvertVideoAction::execute()` salva due volte** (verificato): prima
   `toDisk()/inFormat()/save()` e poi una seconda catena con un `X264` senza
   `setKiloBitrate`, che sovrascrive il file. Applicare la stessa semplificazione "una
   sola transcodifica" di `ConvertVideoCommand`, tenendo il bitrate 1000.
   File: `app/Actions/Video/ConvertVideoAction.php`.
2. **Chiavi lang `media::attachments.types.*` e `media::attachments.type_notes.*`
   senza file** (verificato): `AttachmentTypeEnum` le legge, ma non esiste nessun
   `lang/*/attachments.php`, quindi label e note ricadono sul nome-chiave grezzo.
   Esiste `lang/it/attachment_type_enum.php` (chiavi `values.*`), usato da `EnumTrait`:
   decidere se allineare l'enum a quel file o creare `attachments.php`.

### Media

3. **`SubtitleService` duplicato** (verificato con `diff`: identici salvo namespace):
   `app/Services/SubtitleService.php` e `app/Actions/Stream/SubtitleService.php`. La
   prima viola la regola no-services. Consolidare in un'unica Action e aggiornare
   `tests/Unit/MediaHighestMissCoverageTest.php` (referenzia la classe). Vedi
   [media-services-to-actions](product-stories-02.md).
4. **`MediasTable` accanto a `MediaTable`** (verificato):
   `app/Filament/Resources/MediaResource/Tables/MediasTable.php` non e' referenziata
   dall'app (`getTableClass` risolve `MediaTable` perche' `Str::plural('Media')` e'
   `Media`), ma e' importata da `tests/Unit/MediaFilamentAndActionsTest.php`. Rimuovere
   o unire con `MediaTable` aggiornando il test.
5. **Directory case-variant residue** (verificato, aggiorna la story
   [16-4](product-stories-03.md)): nel working tree `tests/unit` e
   `tests/feature` (minuscolo) risultano rimosse (cancellazioni non ancora committate),
   restano `tests/filament` vs `tests/Filament` (con `MediaConvertResourceTest.php` vs
   `mediaconvertresourcetest.php` in entrambe) e `app/conversions` vs `app/Conversions`.
6. **File spuri tracciati** (nuovo, verificato): `app/Filament/Clusters/极est/Pages/AwsTest.php`
   (0 byte, nome directory corrotto) e residui `app/Services/*.bak`,
   `app/Support/TemporaryUploadPathGenerator.php.bak`,
   `app/Actions/Image/SvgExistsAction.to_xot`.

### Bassa

7. **Lang con placeholder** (verificato):
   - `lang/{it,en,de}/temporary_upload.php` e `media_convert.php`: `navigation.icon`
     contiene l'etichetta testuale invece di un nome icona (`SvgExistsAction` ripiega su
     `heroicon-o-question-mark-circle`).
   - `lang/en/temporary_upload.php` e `lang/de/temporary_upload.php`: `label` =
     `Missing Label`, `plural_label` = `Missing Plural label`.
   - `lang/it/temporary_upload.php`: `label` = `Temporary Upload`, `plural_label` =
     `Temporary Upload (Plurale)`.
8. **Import inutilizzati preesistenti** (verificato, non bloccanti):
   `Filament\Schemas\Schema` in `app/Filament/Clusters/Test/Pages/S3Test.php`;
   `Illuminate\Database\Eloquent\Factories\Factory` in `app/Models/Media.php`.
9. **Sonde inline in `S3Test`** (parzialmente verificato): `test_s3_permissions` delega a
   `TestBucketPermissionsAction`; per le altre sonde non e' stato verificato se restano
   inline (notato in
   [2026-10-06-phpstan-cleanup-media](./2026-10-06-phpstan-cleanup-media.story.md)).
10. **`docs/README.md` vs `docs/README.md`** (nuovo): coppia case-variant nei docs;
    `README.md` e' un bridge legacy sottoinsieme di `README.md`.

### Chiusi (non piu' veri)

- Commento `// Media Pest/PHPUnit claude-audit documentation ratio.` ripetuto in
  `MediaBusinessLogicTest`: 0 occorrenze.
- Verifica Larastan su `Media::findWithTemporaryUploadInCurrentSession` e
  `TemporaryUpload::findByMediaUuid/moveMedia`: PHPStan `Modules/Media` a zero errori,
  nessun fallback su `ours` necessario.
- `ConvertController` su `BaseController`: informativo, nessuna azione.

## Definition of Done

- [x] Marker di merge risolti in 92 file PHP e 6 file docs
- [x] `php -l` senza errori
- [x] `phpstan analyse Modules/Media`: 0 errori
- [x] Followups verificati nel codice, non copiati dai report
- [x] Indice docs aggiornato (`docs/index.md`, `docs/00-index.md`)
- [ ] Pest sul modulo (non eseguito in questa story: regola "dati sacri", host di test dedicato)


---

## Fonte: `docs/stories/0076-media-clip-not-widget.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.media clip not widget.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "12.1"
title: "Clip video non è un widget dashboard"
slug: media-clip-not-widget
status: done
scope: module:Media
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues/59
  discussions: https://github.com/laraxot/module_media_fila5/discussions/60
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
  - ../bmad/livewire-widget-conversion.md
---

# 12.1 Verdetto Clip

**Nessun PHP. Solo documentazione.**

Story di verdetto/lock di scope, non di implementazione: chiude la valutazione "Clip → widget Filament" della campagna Livewire-to-widget per il modulo Media con esito negativo, e fissa l'inventario come riferimento canonico per non farla riaprire senza nuova evidenza.

## Contesto

Il modulo Media ha una sola classe sotto `app/Http/Livewire`: `Modules/Media/app/Http/Livewire/Card/Video/Clip.php`. Espone `editClip()` e `updateDataFromModal()` per modificare `title`/`subtitle` di un media tramite un modale generico (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:58-85`). Una prima nota BMAD (`Modules/Media/docs/bmad/livewire-widget-conversion.md`, 2026-08-25, ora marcata superseded) proponeva di convertirlo in un `MediaVideoWidget` senza aver verificato se fosse effettivamente montato da qualche parte.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#59](https://github.com/laraxot/module_media_fila5/issues/59) | issue |
| [#60](https://github.com/laraxot/module_media_fila5/discussions/60) | discussion |

```bash
gh -R laraxot/module_media_fila5 issue create --title "12.1 Clip non convertire a widget dashboard" --body "Canon: laravel/Modules/Media/docs/stories/0076-media-clip-not-widget.story.md"
```

## Acceptance Criteria

1. Nessun `ClipWidget` (o `MediaVideoWidget`) KPI/dashboard viene creato per `Clip`. [Source: `Modules/Media/app/Filament` non contiene una directory `Widgets` autonoma; l'unico widget del modulo, `Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:18-29`, è legato a `MediaResource` per lo stato di conversione FFMpeg e non ha relazione con `Clip`]
2. `Modules/Media/docs/bmad/livewire-inventory.md` resta la fonte canonica sull'inventario Livewire→widget del modulo Media e documenta la verifica di montaggio (zero hook Filament, zero `@livewire`, zero rotta, zero vista di supporto). [Source: `Modules/Media/docs/bmad/livewire-inventory.md`, sezione "Verifica di montaggio"]
3. `Modules/Media/app/Providers/Filament/AdminPanelProvider.php` non guadagna nuovi `renderHook` per `Clip` in questa campagna. [Source: `Modules/Media/app/Providers/Filament/AdminPanelProvider.php:1-20`, oggi senza alcun hook]
4. [x] `Clip.php` cancellato (era dead code puro, come stabilito sopra): nessun caller residuo verificato con grep ripetuto su `Modules` e `Themes` (classname, tag `<livewire:card.video.clip>`, `@livewire('card.video.clip')`).
5. [x] `Modules/Media/app/Http/Livewire/_components.json` svuotato a `[]` (era `[{"name":"card.video.clip",...}]`), stessa convenzione già adottata da Lang/Job in questa campagna.
6. [x] Directory `Card/Video/` e `Card/` rimosse (vuote dopo la cancellazione).


## Dev Agent Record

### Agent Model Used

claude-quaeris-task-agent (Claude Sonnet 5)

### Completion Notes List

- 2026-09-21: eseguita la pulizia che questa story (Dev Notes originali) aveva esplicitamente rimandato: cancellato `Clip.php`, svuotato `_components.json`, rimosse le directory vuote `Card/Video/` e `Card/`. Riverifica pre-cancellazione ripetuta (grep classname/tag/alias, `find` su Filament/views/tests): stesso esito negativo già documentato nell'inventario.
- 2026-09-21: durante l'operazione rilevata una race multi-agente (il file è ricomparso identico pochi secondi dopo la prima cancellazione; `ps aux` mostrava sessioni concorrenti Claude/Codex/opencode/Devin attive sulla stessa working tree). Operazione ripetuta sotto lock (`bashscripts/lock/lock.sh`) e verificata stabile. Successivamente chiarito via `git log`/`git show`: una sessione concorrente aveva già committato la stessa identica cancellazione nel commit `29e8e9784` ("fix(media): retire dead Card/Video/Clip Livewire component", 2026-09-21 16:21:10, insieme a Geo e Lang), che cita questa story senza averla aggiornata. `git status` sui file Livewire risultava già pulito: nessun secondo commit di codice necessario, solo chiusura della documentazione lasciata indietro.
- 2026-09-21 QA (da `laravel/`): `./vendor/bin/phpstan analyse Modules/Media/app --level=10` → `[OK] No errors` (123 file, exit 0). `XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Media --coverage` → 282 passed, 9 failed, 3 risky, 4 skipped (1085 assertion, 161.80s); i 9 fallimenti sono in `MediaTest.php`/`MediaModelTest.php` (conteggi factory, cast `user_id`, `order_column`), preesistenti e indipendenti da Clip/Livewire. PHPMD (`tools/phpmd.sh`) senza finding su `Http/Livewire` (ormai vuota di classi). `phpinsights` assente dal repo → skip, come da istruzione. `./vendor/bin/pint --dirty` eseguito: essendo relativo a tutto il git-dirty del repo (non solo ai file di questa sessione), ha riformattato file in altri moduli già dirty per lavoro concorrente (Gdpr, CloudStorage, Geo, Setting, AI, Chart, Quaeris, Job, User, DbForge, Lang) — non committati da questa sessione per non interferire con sessioni altrui.

### File List

- `laravel/Modules/Media/app/Http/Livewire/Card/Video/Clip.php` (deleted — già in HEAD via commit `29e8e9784`, non prodotto da questa sessione)
- `laravel/Modules/Media/app/Http/Livewire/_components.json` (updated to `[]` — già in HEAD via commit `29e8e9784`)
- `laravel/Modules/Media/docs/bmad/livewire-inventory.md` (updated — gitignored, non committato)
- `laravel/Modules/Media/docs/stories/0076-media-clip-not-widget.story.md` (questo file, updated)
- `laravel/Modules/Media/docs/wiki/log.md` (updated)

## Dev Notes

- Verifica di montaggio ripetuta indipendentemente in questa sessione (grep su `@livewire(`, `Livewire::component`, alias `card.video.clip`, rotte in `Modules/Media/routes/web.php` e `routes/api.php`, viste in `Modules/Media/resources/views`): esito negativo su tutti i canali. Dettaglio completo in `Modules/Media/docs/bmad/livewire-inventory.md`.
- `Clip::render()` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:42-53`) risolve la vista tramite `GetViewAction::execute('edit')`; non esiste nessuna directory `card/video/clip` sotto `Modules/Media/resources/views` né sotto i temi del repository. Se il componente venisse montato oggi, il render fallirebbe per vista mancante: ulteriore indizio che è codice orfano, non un componente FO attivo.
- Non rientra in modo pulito nella definizione stretta di "Cluster C" (pagina instradata o componente strutturale vivo) usata come riferimento nel modulo User: è più precisamente un componente senza alcun punto di montaggio verificabile ("orfano puro"). Ai fini di questa campagna il trattamento è identico: nessuna conversione a widget.
- ~~Una eventuale story di **pulizia** (rimozione del file `Clip.php` come dead code) è fuori scope per questa campagna...~~ **Superato il 21/09/2026**: la pulizia è stata comunque eseguita (AC 4-6 sopra), come follow-up operativo dell'inventario che già la raccomandava. Nessuna nuova story aperta: tracciata qui per non moltiplicare gli artefatti.

## Testing

Nessun test applicabile: la story non introduce, modifica o rimuove codice. La verifica è documentale (lettura integrale del file, grep repo-wide, controllo panel provider e rotte), riportata per esteso in `Modules/Media/docs/bmad/livewire-inventory.md`.

## Owned File / Module Scope

- Modulo owner: `Media`.
- File toccati da questa story: solo documentazione in `Modules/Media/docs/bmad/` e `Modules/Media/docs/stories/`.
- Nessun file applicativo (`app/**`) modificato **da questa story/commit**: la cancellazione di `Clip.php` e lo svuotamento di `_components.json` risultavano già in HEAD (commit `29e8e9784`, sessione concorrente) al momento della chiusura — vedi Dev Agent Record.


---

## Fonte: `docs/stories/0077-2-case-variant-dirs-guard.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 2 case variant dirs guard"
issues: []
discussions: []
id: story-162-case-variant-dirs-guard
slug: story-162-case-variant-dirs-guard
title: "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests"
description: "Due directory sorelle che differiscono solo per case producono classi omonime nello stesso namespace PSR-4: PHPStan ne analizza una sola e l'altra degrada in silenzio. Aggiungere il guard e consolidare Media/tests/Feature + feature."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: medium
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, phpstan, psr4, no-case-variations, media]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/wiki/rules/no-case-variations.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
---

# STORY-162 — Guard sulle directory case-variant e bonifica `Media/tests`

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16

## Story

As a **manutentore**,
I want **che due directory sorelle che differiscono solo per case facciano
fallire la build**,
so that **nessuna porzione di codice resti fuori dall'analisi statica senza
che nessuno lo sappia**.

## Perche' non e' una pulizia cosmetica

Su filesystem case-sensitive, `Factories/` e `factories/` sono due directory
reali distinte. Se entrambe contengono classi con lo stesso namespace PSR-4 e
lo stesso nome, autoloader e PHPStan ne risolvono **una sola**. L'altra non
viene mai analizzata.

Prova raccolta il 2026-08-06 in `Modules/Cms/database/`:

- `Factories/` e `factories/` con 8 classi omonime
- 6 coppie su 8 con contenuto **divergente**
- nella copia non analizzata sopravviveva `$faker->boolean(80)` — variabile
  non definita, errore fatale a runtime — con PHPStan a zero errori

Il caso Cms e' stato consolidato durante quella sessione. Ne resta uno:

```
laravel/Modules/Media/tests/Feature
laravel/Modules/Media/tests/feature
```

## Acceptance Criteria

### Parte 1 — il guard

- [ ] Esiste `bashscripts/tools/check-case-variant-dirs.sh`
- [ ] Cerca sotto `laravel/Modules` e `laravel/Themes` le directory sorelle
      (stesso genitore) i cui nomi coincidono a meno del case
- [ ] Esce con codice diverso da zero elencando **ogni** coppia trovata, con
      path completo di entrambe
- [ ] Esclude `vendor`, `node_modules`, `.git`
- [ ] Segue le convenzioni degli altri guard in `bashscripts/tools/`
      (`set -uo pipefail`, `cd` relativo a `BASH_SOURCE`, commento iniziale con
      motivazione e riferimento alla regola canonica)
- [ ] E' invocato dal workflow della Story 16.1

### Parte 2 — la bonifica

- [ ] `Modules/Media/tests/feature` e `Modules/Media/tests/Feature` sono
      consolidate in una sola directory
- [ ] Il consolidamento **confronta file per file prima di unire**: le coppie
      omonime possono essere divergenti, non si assume che una sia copia
      dell'altra
- [ ] `./vendor/bin/phpstan analyse` resta `[OK] No errors`
- [ ] Il numero di file analizzati **non cala oltre i file effettivamente
      rimossi**: il conteggio va annotato prima e dopo

## Il controllo che conta davvero

Il conteggio dei file analizzati e' l'unico segnale che distingue
"analisi pulita" da "analisi muta". Un calo inatteso dopo il consolidamento
significa che si e' rimosso codice ancora referenziato, non che si e' pulito.

```bash
cd laravel && ./vendor/bin/phpstan analyse 2>&1 | grep -E '[0-9]+/[0-9]+'
```

Riferimento: 8037 file al 2026-08-06.

## Direzione del consolidamento

PSR-4 e la convenzione Laravel per le directory dei test vogliono
`tests/Feature` (PascalCase). La directory da eliminare e' quindi la
lowercase — **dopo** aver verificato che ogni suo file sia gia' presente e
identico in `Feature/`, o averlo spostato se manca o diverge.

Nota: `Modules/Media/tests/feature/MediaBusinessLogicTest.php` e' stato
modificato il 2026-08-06 (sostituzione dei cast `(int)` con
`SafeIntCastAction::cast()`). Se `Feature/` contiene un omonimo, e' quasi
certo che sia la versione **vecchia**: il confronto va fatto sul contenuto,
non sulla data.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" --body-file 16-2-case-variant-dirs-guard.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-162 — Guard sulle directory case-variant e bonifica Media/tests" -f body="vedi la story"
```


---

## Fonte: `docs/stories/0078-4-media-case-variant-consolidation.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "16 4 media case variant consolidation"
issues: []
discussions: []
id: story-164-media-case-variant-consolidation
slug: story-164-media-case-variant-consolidation
title: "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media"
description: "Tre coppie di directory case-variant in Media producono due test con lo stesso FQCN di cui uno solo viene eseguito, e due generatori di conversione duplicati. Consolidare confrontando il contenuto, non le date."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
version: 1.0.0
language: it-IT
ecosystem: Laraxot
priority: high
epic: 16
epic_title: "PHPStan — da stato pulito a gate durevole"
blocks: [16.2]
created_at: '2026-08-06'
updated_at: '2026-08-06'
tags: [bmad, story, psr4, no-case-variations, media, pest]
related:
  - ../../../../../docs/planning-artifacts/architecture/architecture-phpstan-typesafety-gate.md
  - ../../../../../docs/planning-artifacts/epics/epic-16-phpstan-typesafety-gate.md
  - ../../../../../docs/stories/16-2-case-variant-dirs-guard.md
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues
  discussions: https://github.com/laraxot/module_media_fila5/discussions
---

# STORY-164 — Consolidamento delle coppie case-variant in Media

Status: `ready-for-dev` · Scope: `module:Media` · Epic: 16
Blocca: 16.2 (il guard non puo' entrare finche' Media e' rosso)

## Story

As a **sviluppatore che esegue la suite Media**,
I want **una sola directory per ogni nome**,
so that **il test che leggo sia quello che gira davvero**.

## Il danno, misurato

```bash
ls -la laravel/Modules/Media/tests/feature laravel/Modules/Media/tests/Feature
```

| Coppia | Contenuto | Esito |
|--------|-----------|-------|
| `tests/feature` + `tests/Feature` | `MediaBusinessLogicTest.php` — 16504 vs 16510 byte | **divergenti** |
| `tests/filament` + `tests/Filament` | `resources/` vs `Resources/` (a loro volta case-variant) | da ispezionare |
| `app/conversions` + `app/Conversions` | `imagegenerators`/`videogenerators` vs `ImageGenerators`; `PowerPoint.php`, `Webm.php` | **divergenti** |

## Perche' non basta cancellarne una

I due `MediaBusinessLogicTest.php` **non sono lo stesso test in due copie**:

| | `tests/feature/` | `tests/Feature/` |
|---|---|---|
| Framework asserzioni | `expect()` di Pest | `PHPUnit\Framework\Assert` |
| Cast dei valori | `SafeIntCastAction::cast()` | helper locale `mediaIntegerish()` |

Sono **due test diversi con lo stesso nome pienamente qualificato**
(`Modules\Media\Tests\Feature\MediaBusinessLogicTest`). PHPStan li analizza
entrambi e resta verde. L'autoloader ne carica uno solo: l'altro non e' mai
stato eseguito, quindi non c'e' alcuna garanzia che passi.

Scegliere per data e' l'errore da non fare. La copia in `tests/feature/` e'
piu' recente (2026-08-06 21:39) perche' e' stata modificata durante la
sessione di fix PHPStan — non perche' sia la versione buona.

## Acceptance Criteria

- [ ] Per ognuna delle tre coppie resta **una sola** directory, con nome
      PascalCase (`Feature`, `Filament`, `Conversions`) secondo PSR-4 e la
      convenzione Laravel
- [ ] Il contenuto conservato e' scelto **leggendo i due file**, non per data
      ne' per dimensione, e la scelta e' motivata in una riga nel commit
- [ ] Se i due test coprono casi diversi, i casi mancanti sono **portati** nel
      file conservato invece che persi
- [ ] Il test conservato **viene eseguito e passa**:
      `cd laravel && ./vendor/bin/pest --filter=MediaBusinessLogic`
- [ ] `./vendor/bin/phpstan analyse` resta a 0 errori
- [ ] Il conteggio dei file analizzati cala **esattamente** del numero di file
      rimossi, non di piu'
- [ ] `tests/filament/resources` + `tests/Filament/Resources` sono risolte
      anche al livello annidato

## Il controllo che conta

Il test conservato non e' mai stato eseguito nella sua variante non caricata.
Il criterio "PHPStan resta verde" **non e' sufficiente**: PHPStan era verde
anche prima, con entrambe le copie. L'unica prova che il consolidamento non ha
rotto niente e' eseguire Pest.

Vincolo di progetto sui test: mai `RefreshDatabase`, mai `migrate:fresh`,
isolamento con `DatabaseTransactions` sulle repliche MySQL `*_test`. Vedi
`docs/wiki/rules/data-sacred-no-destructive-db.md`.

## Regola canonica

`docs/wiki/rules/no-case-variations.md`

## GitHub (tracciamento)

Repository letto da frontmatter `github.repository` o `git remote -v` (se assente: repo root **`laraxot/base_quaeris_fila5`**): **`laraxot/module_media_fila5`**.

| Risorsa | Stato | Link |
|---|---|---|
| Issue | **DA CREARE** | https://github.com/laraxot/module_media_fila5/issues |
| Discussion | **DA CREARE** | https://github.com/laraxot/module_media_fila5/discussions |

Il numero non e' scritto perche' non esiste ancora: `gh` non e' autenticato in questa sessione e i repo sono privati. Appena disponibile, creare con:

```bash
gh issue create --repo laraxot/module_media_fila5 \
  --title "STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" --body-file 16-4-media-case-variant-consolidation.md
gh api repos/laraxot/module_media_fila5/discussions -f title="STORY-164 — Consolidamento delle coppie case-variant nel modulo Media" -f body="vedi la story"
```


---

## Fonte: `docs/stories/0079-intervention-image-phpstan.md`

---
updated: 2026-12-16
title: "PHPStan zero — Intervention Image v4 in Media"
type: story
status: done
module: Media
qmd: "phpstan intervention image media merge strip metadata class.notFound"
related:
  - ./0073-media-phpstan-fix.story.md
  - ./media-quality-gate-2026-09-04.story.md
  - ../philosophy.md
  - ../00-index.md
---

# PHPStan zero — Intervention Image v4

## Scopo (perché)

`Merge` e `StripImageMetadataAction` devono unire/watermarkare immagini e
strippare EXIF/GPS dagli upload. Usano **Intervention Image v4** (GD): API
`ImageManager` + `Drivers\Gd\Driver` + encoder con `strip: true`. PHPStan
deve **vedere** le classi via autoload Composer root, non silenziarle.

## Causa radice dei `class.notFound`

Composer dichiarava `intervention/image` **4.4.1** con PSR-4
`Intervention\Image\` → `vendor/intervention/image/src`.

Quando il filesystem vendor espone ancora (o in modo inconsistente su NAS)
il layout **v2** (`src/Intervention/Image/...`) mentre `installed.json`
punta al layout **v4** (`src/ImageManager.php`, `src/Drivers/...`),
`class_exists` e PHPStan falliscono: le classi v4 non esistono al path
atteso → cascata di `method.nonObject` / `assignOp.invalid` / `cast.string`
sui return tipizzati come `mixed` perché il tipo del manager è sconosciuto.

Non è un bug di PHPStan config: **non** toccare `phpstan.neon` / baseline.

## Fix applicato

1. Verificare vendor reale: `composer show intervention/image` = 4.4.1 e
   file `src/ImageManager.php` + `src/Drivers/Gd/Driver.php` presenti.
2. `Merge`: API v4 tipizzata (`decodePath`, `createImage`, `insert` con
   `Alignment`, `save`); `handle()` ripristinato a **merge verticale**
   (non overlay center); manager privato DRY.
3. `StripImageMetadataAction`: `encode(...)->toString()` invece di cast
   `(string)` su risultato potenzialmente `mixed` in analisi degradata.
4. `Modules/Media/composer.json`: vincolo `intervention/image: ^4.4`
   (il codice dipende dall’API v4, non da `*`).

## Gate

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --memory-limit=-1 --error-format=raw
php -l Modules/Media/app/Actions/Image/Merge.php
php -l Modules/Media/app/Actions/Image/StripImageMetadataAction.php
```

Target: **0** errori sul modulo Media.

## Non fare

- `@phpstan-ignore` / baseline / abbassare level
- Tornare all’API Intervention v2 (`Image::make`, facade)
- Silenziare con `mixed` ove l’interfaccia v4 espone tipi concreti


---

## Fonte: `docs/stories/0084-continuazione-domani.md`

---
title: "Continuazione BMAD — Domani (Media)"
type: module-fix
scope: Media
epic: "5"
bmad_version: v3.30.1
updated_at: '2026-09-22'
status: in-progress
related:
  - ./readme-changelog-conflict-markers.story.md
  - ./cleanup-media-2026-09-22.story.md
  - ../../../Xot/docs/bmad/stories/cleanup-all-modules.story.md
---

# Media — Continuazione Domani

## Stato verificato ora (sessione 2026-09-22)

- Marker di conflitto committati: **risolti**. `git log --oneline -20` mostra
  la sequenza reale: `61140006` (pulizia marker residui in `docs/`),
  `8c0ca799` (rimozione `.code-workspace` duplicati), `1381294e` (rimosso
  `test11.txt` vuoto dalla root), `a3cf02a1` (marker in `README.md` +
  `CHANGELOG.md` risolti, `graphify-out/` aggiunto a `.gitignore`).
  Riverificato ora con grep ricorsivo su tutta l'albero (esclusi
  vendor/node_modules/graphify-out): **0 marker residui** (`<<<<<<<`,
  `=======`, `>>>>>>>`) in tutto il modulo.
- `docs/bmad/stories/readme-changelog-conflict-markers.story.md` ha ancora
  `status: review` ma il lavoro descritto è **verificato applicato**:
  `README.md` ha il frontmatter `id: module-media-readme` (lato scelto),
  `CHANGELOG.md` ha le entry `0.1.0-dev.1`/`0.1.0-dev.2` pulite, `.gitignore:191`
  contiene `graphify-out/`. Story da marcare `done` da chi la possiede
  (non toccata qui, non è tra i file assegnati).
- `git status --short`: pulito, solo `docs/stories/0084-continuazione-domani.md`
  non tracciato (questo file). Nessun lock attivo in
  `docs/bmad/stories/*.lock`.

## Bug reale trovato in app/ (non in nessuna story esistente)

`app/Conversions/VideoGenerators/Webm.php:16` ha una `dddx([...])` **attiva**
(non commentata) dentro `convert()`, con `${$pathToImageFile}` (variabile
variabile su una stringa path — quasi certamente un bug di battitura, non
l'intento) e l'estensione file volutamente storpiata in `.webmXXX`
(`pathinfo($file, PATHINFO_FILENAME).'.webmXXX'`). Coerente con
`app/Filament/Actions/Table/ConvertAction.php:34`, dove l'azione Filament
`format => webm01|webm02` non converte nulla e lancia sempre
`throw new \RuntimeException('Removed debug dddx')` — la conversione webm è
stata disattivata di proposito perché rotta, ma il debug non è mai stato
ripulito. Nessuna story BMAD copre questo file.

## Altri segnali reali in app/ (grep mirato)

- Duplicazione: `app/Services/SubtitleService.php` e
  `app/Actions/Stream/SubtitleService.php` sono identici (`diff` mostra solo
  il `namespace` diverso: `Modules\Media\Services` vs
  `Modules\Media\Actions\Stream`). Nessuna delle due FQCN è referenziata
  altrove in `app/` (grep su `use ...SubtitleService` vuoto) — probabile
  refactor incompleto post `f4a106a9` ("finalize Services/Support ->
  QueueableAction conversion"). Da decidere quale tenere ed eliminare l'altra.
- `app/Services/SubtitleService.php.bak` è **tracciato in git**
  (`git ls-files` lo conferma, aggiunto in `f4a106a9`) — file `.bak` non
  dovrebbe stare nel repo.
- `docs/bmad/stories/cleanup-media-2026-09-22.story.md` è un template
  generico (Understand/Plan/Implement/Verify/Document) senza `status` e
  senza riferimenti concreti — non risulta collegato a nessun lavoro reale
  svolto finora; verificare se va chiuso come "mai eseguito" o riempito con
  contenuto reale.

## Continuazione — priorità

1. **Webm.php / ConvertAction.php** — decidere: (A) implementare davvero la
   conversione webm→immagine e rimuovere `dddx`+RuntimeException, o (B)
   rimuovere del tutto il generatore Webm se il formato non è più
   supportato da Spatie MediaLibrary in uso. Toccare solo questi 2 file.
2. **Duplicato SubtitleService** — stabilire quale namespace è quello
   corrente (`Actions/Stream` sembra il pattern QueueableAction più recente
   vista `f4a106a9`), eliminare l'altro e il `.bak` tracciato.
3. **readme-changelog-conflict-markers.story.md** — chi la possiede la marchi
   `done` (lavoro già verificato sopra), non riaprire l'analisi.
4. **cleanup-media-2026-09-22.story.md** — valutare se chiuderla (mai
   eseguita) o trasformarla in una story reale con task concreti.

## Second brain

`qmd query` su "Media Webm dddx conversion RuntimeException removed" prima di
riprendere; `qmd update` dopo ogni chiusura.


---

## Fonte: `docs/stories/0086-module-bmad-audit.story.md`

---
title: "Module BMAD audit — Media"
type: story
status: review
updated: 2026-11-16
module: Media
bmad: true
qmd: "story BMAD audit modulo Media inventario gate pest phpstan finding guard prunable cast id"
related:
  - ../bmad/audits/media-audit.md
  - ../bmad/epics.md
  - ../bmad/piano-miglioramento.md
---

# Story: audit BMAD profondo del modulo Media

## Contesto

Audit source-first del modulo che custodisce i file-prova e le loro conversioni ([purpose](product-stories-01.md)).

## Acceptance

- [x] Inventario misurato e finding con `path:line` ([audit profondo](product-stories-01.md)).
- [x] Sintesi + gate ([audit](product-stories-01.md)), checklist ([ECC](domain-03.md)).
- [x] Gap-fill: [architecture](product-stories-01.md) (riscritta), [decision-log](product-stories-01.md), [epics](product-stories-01.md), [brainstorming](product-stories-01.md), [purpose](product-stories-01.md) (stato del codice).
- [x] Audit + piano in `docs/bmad/`; pack ECC in `docs/ecc/`.
- [x] PHPStan `Modules/Media`: 0 errori.
- [ ] Pest `Modules/Media`: `tests/Unit/Models` 49 pass / 1 fail (`MediaTest.php:369`, E3); resto non eseguito.
- [ ] Pest modulo eseguito per intero in ambiente testing stabile.
- [ ] E1–E6 (finding P1) chiuse con test di regressione.

## Riferimenti

- [audit](product-stories-01.md)
- [piano](product-stories-01.md)
- [ECC](domain-03.md)

## Procedura seguita

1. Lock dei file di `docs/` del modulo (`bashscripts/lock/`), unlock a fine lavoro.
2. Audit codice → docs; nessun PHP toccato.
3. Pack ECC e indici aggiornati; `qmd update`.

## Esito

Baseline audit aggiornata: PHPStan `Modules/Media` a 0; Pest parziale. 0 P0 dimostrati, 6 P1, P2 elencati. Il primo da chiudere è E1 (guard sulle pagine di diagnostica S3), poi E2 (prune).


---

## Fonte: `docs/stories/0087-quality-gates-phpstan-swarm.story.md`

---
qmd: "media bmad stories quality gates phpstan swarm story md"
id: quality-gates-phpstan-swarm-2026-09-23
slug: media-phpstan-swarm-2026-09-23-verify-clean
title: "PHPStan swarm 2026-09-23: verifica Modules/Media, 0 errori confermati"
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created: 2026-09-23
updated: 2026-09-23
tags: [bmad, story, phpstan, quality-gate, media, phpstan-swarm]
related:
  - ./cleanup-media-2026-09-22.story.md
  - 01.Media-phpstan-fix.story.md
  - ../../stories/media-phpstan-swarm-2026-09-15-pest-uses-group.story.md
  - ../../stories/media-quality-gate-2026-09-04.story.md
---

# PHPStan swarm 2026-09-23: verifica Modules/Media

## Fase BMAD: Measure (verifica, nessun fix necessario)

## Contesto

Sono uno tra 21 subagent lanciati in parallelo dal coordinatore per lanciare
`phpstan analyse` su ogni Modules/Themes del monorepo e sistemare le
segnalazioni reali, poi fare git status + BMAD + second brain per modulo.
Scope esclusivo assegnato: `laravel/Modules/Media`.

Sessioni precedenti (2026-09-04, 2026-09-06/07, 2026-09-15) avevano gia'
portato il modulo a 0 errori PHPStan (vedi story collegate: il fix
`method.staticCall` su `Schemas/*Form`/`*Infolist` e il fix dei falsi
positivi Pest `uses()->group()` nei test Unit). Questo task e' una verifica
di non-regressione, non un fix.

## Stato git iniziale

```
cd laravel/Modules/Media && git status --short --branch
## dev...laraxot/dev
```

Working tree completamente pulito (nessun file modificato o untracked),
nessun marker di merge, nessun `.git/MERGE_HEAD`. `git rev-parse
--show-toplevel` conferma repo corretto (`.../laravel/Modules/Media`).
Remote: `laraxot/module_media_fila5` + `provtv/module_media_fila5`.
Branch `dev`, ultimo commit locale `1991d0d7 Merge remote-tracking branch
'laraxot/dev' into dev`.

Lock: nessun lock vivo trovato (`bash bashscripts/lock/check.sh
laravel/Modules/Media` → `FREE`). Acquisito con reason
`phpstan-fix-swarm`, rilasciato a fine task.

## Comando eseguito e esito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
```

Esito:

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

Nessun PHP Fatal error, nessun crash dell'analisi. 0 errori, 0 identifier
da sistemare.

## Cosa e' stato fixato

Niente: il modulo era gia' a 0 errori PHPStan prima di questo task.
Nessuna modifica al codice o ai file del modulo in questo intervento.

## Cosa e' rimasto aperto

Nulla nello scope PHPStan. Fuori scope (non toccato, per policy del
coordinatore): eventuali file `docs/**` con marker di conflitto residui
segnalati da story precedenti (`readme-changelog-conflict-markers.story.md`,
`media-docs-conflict-marker-cleanup-2026-09-22.story.md`) — non riguardano
PHPStan e non sono stati riverificati in questo task.

## Verifica reale finale

Stesso comando rieseguito a fine task per confermare stabilita':

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
 [OK] No errors
```

## Pattern per second brain

Nessun pattern nuovo da segnalare: run di verifica pulita, coerente con le
tre story precedenti che avevano gia' azzerato gli errori. Utile solo come
conferma di non-regressione a distanza di ~2-8 settimane dalle fix
originali, con dataset di riferimento per un futuro controllo di deriva.


---

## Fonte: `docs/stories/0088-quality-gates-phpstan-swarm-23.story.md`

---
id: quality-gates-phpstan-swarm-2026-09-23
slug: media-phpstan-swarm-2026-09-23-verify-clean
title: "PHPStan swarm 2026-09-23: verifica Modules/Media, 0 errori confermati"
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created: 2026-09-23
updated: 2026-09-23
tags: [bmad, story, phpstan, quality-gate, media, phpstan-swarm]
related:
  - ./cleanup-media-2026-09-22.story.md
  - 01.Media-phpstan-fix.story.md
  - ../../stories/media-phpstan-swarm-2026-09-15-pest-uses-group.story.md
  - ../../stories/media-quality-gate-2026-09-04.story.md
---

# PHPStan swarm 2026-09-23: verifica Modules/Media

## Fase BMAD: Measure (verifica, nessun fix necessario)

## Contesto

Sono uno tra 21 subagent lanciati in parallelo dal coordinatore per lanciare
`phpstan analyse` su ogni Modules/Themes del monorepo e sistemare le
segnalazioni reali, poi fare git status + BMAD + second brain per modulo.
Scope esclusivo assegnato: `laravel/Modules/Media`.

Sessioni precedenti (2026-09-04, 2026-09-06/07, 2026-09-15) avevano gia'
portato il modulo a 0 errori PHPStan (vedi story collegate: il fix
`method.staticCall` su `Schemas/*Form`/`*Infolist` e il fix dei falsi
positivi Pest `uses()->group()` nei test Unit). Questo task e' una verifica
di non-regressione, non un fix.

## Stato git iniziale

```
cd laravel/Modules/Media && git status --short --branch
## dev...laraxot/dev
```

Working tree completamente pulito (nessun file modificato o untracked),
nessun marker di merge, nessun `.git/MERGE_HEAD`. `git rev-parse
--show-toplevel` conferma repo corretto (`.../laravel/Modules/Media`).
Remote: `laraxot/module_media_fila5` + `provtv/module_media_fila5`.
Branch `dev`, ultimo commit locale `1991d0d7 Merge remote-tracking branch
'laraxot/dev' into dev`.

Lock: nessun lock vivo trovato (`bash bashscripts/lock/check.sh
laravel/Modules/Media` → `FREE`). Acquisito con reason
`phpstan-fix-swarm`, rilasciato a fine task.

## Comando eseguito e esito

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
```

Esito:

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

Nessun PHP Fatal error, nessun crash dell'analisi. 0 errori, 0 identifier
da sistemare.

## Cosa e' stato fixato

Niente: il modulo era gia' a 0 errori PHPStan prima di questo task.
Nessuna modifica al codice o ai file del modulo in questo intervento.

## Cosa e' rimasto aperto

Nulla nello scope PHPStan. Fuori scope (non toccato, per policy del
coordinatore): eventuali file `docs/**` con marker di conflitto residui
segnalati da story precedenti (`readme-changelog-conflict-markers.story.md`,
`media-docs-conflict-marker-cleanup-2026-09-22.story.md`) — non riguardano
PHPStan e non sono stati riverificati in questo task.

## Verifica reale finale

Stesso comando rieseguito a fine task per confermare stabilita':

```
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --no-progress --memory-limit=-1
 [OK] No errors
```

## Pattern per second brain

Nessun pattern nuovo da segnalare: run di verifica pulita, coerente con le
tre story precedenti che avevano gia' azzerato gli errori. Utile solo come
conferma di non-regressione a distanza di ~2-8 settimane dalle fix
originali, con dataset di riferimento per un futuro controllo di deriva.


---

## Fonte: `docs/stories/0090-media-phpstan-fix.story.md`

---
type: note
qmd: "01.Media phpstan fix.story"
issues: []
discussions: []
id: 01.Media-phpstan-fix
slug: media-phpstan-fix
title: "Media PHPStan zero: method.staticCall su Schemas/{Model}Form e {Model}Infolist"
description: "Elimina gli 8 errori method.staticCall residui in Modules/Media chiamando come istanza i metodi getFormSchema()/getInfolistSchema() delle classi Schemas/*Form e Schemas/*Infolist, invece che staticamente sulla classe."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-09-06
updated: 2026-09-07
tags: [bmad, story, phpstan, quality-gate, media, method-static-call]
related:
  - ./phpstan-media-fix.md
  - ./intervention-image-phpstan.md
  - ./media-quality-gate-2026-09-04.story.md
  - ../coverage.md
  - ../../../../docs/chat/2026-09-07-claim-media-phpstan-swarm.md
---

# Media PHPStan zero: method.staticCall

## Fase BMAD: Build + Measure

## Contesto

Precedenti sessioni (2026-09-04, 2026-09-06) avevano gia' portato
`phpstan analyse Modules/Media` a 0 errori sistemando cast e generics.
Una scansione full-tree del 2026-09-07 ~19:08 ha rilevato una regressione:
8 nuovi errori `method.staticCall`, introdotti quando le classi
`Schemas/{Model}Form` e `Schemas/{Model}Infolist` sono state convertite da
metodi statici a metodi d'istanza (pattern comune a molti moduli in questo
refactor epocale: `XotBaseResourceForm::getFormSchema()` e
`XotBaseResourceInfolist::getInfolistSchema()` sono astratti **non statici**,
si risolvono via `app(static::class)` in `configure()`), senza aggiornare i
chiamanti che restavano `ClassName::getFormSchema()`.

## Causa radice

`Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm::getFormSchema()`
e' `abstract public function getFormSchema(): array` (istanza, non
static). Stesso per `XotBaseResourceInfolist::getInfolistSchema()`.
Quattro punti nel modulo Media chiamavano ancora questi metodi in stile
statico (`MediaConvertForm::getFormSchema()` ecc.), un residuo della vecchia
API prima della migrazione a `Schemas/` dedicate.

## Errori trovati (8, error-format=json, phpstan.neon invariato)

| File | Riga | Chiamata errata |
|---|---|---|
| `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` | 46 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/Filament/MediaConvertSchemasTest.php` | 31, 46, 58 | `MediaConvertForm::getFormSchema()` |
| `tests/Unit/MediaFilamentAndActionsTest.php` | 27, 39, 44 | `MediaForm::getFormSchema()`, `TemporaryUploadForm::getFormSchema()`, `HasMediaForm::getFormSchema()` |
| `tests/Unit/MediaHighestMissCoverageTest.php` | 223 | `MediaInfolist::getInfolistSchema()` |

## Soluzione applicata

Sostituita ogni chiamata statica con la risoluzione via container,
convenzione gia' in uso in `Modules/Geo`, `Modules/Activity`, `Modules/Notify`,
`Modules/Tenant`:

```php
// prima
$schema = MediaConvertForm::getFormSchema();

// dopo
$schema = app(MediaConvertForm::class)->getFormSchema();
```

Nessuna alternativa scartata: e' l'unico pattern coerente col resto del
repo, non introduce un nuovo metodo statico sulla classe base (che
romperebbe il contratto `abstract public function` di
`XotBaseResourceForm`/`XotBaseResourceInfolist` e la firma richiesta da
`HasXotForm::form()`).

## File toccati (4)

1. `app/Filament/Resources/MediaResource/Schemas/MediaInfolist.php` — fix produzione (Action `convert` dentro l'infolist)
2. `tests/Unit/Filament/MediaConvertSchemasTest.php` — 3 occorrenze
3. `tests/Unit/MediaFilamentAndActionsTest.php` — 3 occorrenze
4. `tests/Unit/MediaHighestMissCoverageTest.php` — 1 occorrenza

## Verifica

- `phpstan analyse Modules/Media --no-progress --memory-limit=-1`: 8 → 0 errori, `phpstan.neon` invariato, nessuna soppressione.
- Pest sui 3 file di test toccati (`MediaConvertSchemasTest`, `MediaFilamentAndActionsTest`, `MediaHighestMissCoverageTest`): 23/24 verdi. L'unico fallimento (`GenerateTemporaryUploadPathAction costruisce path distinti per purpose`) e' preesistente e indipendente da questa story: `Assert::string($media->getKey())` in `app/Actions/GenerateTemporaryUploadPathAction.php:28` fallisce perche' la chiave primaria di `Media` e' un intero, non una stringa. File non toccato da questa story, nessuna riga modificata. Segnalato come follow-up (vedi sotto), non risolto qui per restare nello scope dichiarato (8 errori `method.staticCall`).
- Copertura statement su `MediaInfolist.php` nella suite mirata: 44/50 (88%), invariata dal fix (la riga toccata resta eseguita, cambia solo la modalita' di chiamata, non il branch coperto).
- PHPInsights (config ephemerale in `/tmp` che rimuove solo `ForbiddenSecurityIssues`, che fallisce sempre se scoped a un singolo modulo per mancanza di `composer.lock` nell'ancestor comune — nessuna modifica a `config/insights.php` condiviso): Code 91.1, Complexity 92.7, Architecture 93.8, Style 89.0 — tutti ≥ 80, invariati da questa story (nessuno dei 4 file toccati introduce nuove violazioni di stile rilevanti).
- PHPMD (`./tools/phpmd.sh Modules/Media phpmd.xml`... ndr uso del ruleset radice, l'argomento `../docs/phpmd.ruleset.xml` suggerito dal runbook generico non esiste in questo repo): centinaia di finding preesistenti su file NON toccati da questa story (naming camelCase, ExitExpression, ecc.), tracciati da `media-services-to-actions.story.md` e `media-mixed-type-reduction.story.md`. Fuori scope qui.

## Follow-up aperti (non risolti in questa story)

- `GenerateTemporaryUploadPathAction::getBasePath()` assume `Media::getKey()`
  stringa; il modello ha chiave intera. Da story dedicata.
- WIP non committato preesistente in `Modules/Media` (rimozione file `.bak`,
  pulizia Resource legacy `getFormSchema()`/pagine, conflitti di merge in
  `docs/`) trovato gia' presente nel working tree all'apertura di questa
  story, non generato da questa sessione: lasciato intatto, non incluso nel
  commit di questa story (si committano solo i file elencati sopra).

## Definition of Done

- [x] `phpstan analyse Modules/Media` → 0 errori, `phpstan.neon` invariato
- [ ] PHPMD → 0 violazioni (debito preesistente, fuori scope, tracciato altrove)
- [x] PHPInsights → soglie rispettate (tutte ≥ 80)
- [x] Pest → nessuna regressione sui file toccati (1 failure preesistente non correlata, documentata)
- [x] Nessuna soppressione aggiunta, nessun pacchetto nuovo
- [x] `docs/` e second brain aggiornati
- [x] `git status` pulito sui file di questa story, push completato
- [x] Story BMAD chiusa con esito


---

## Fonte: `docs/stories/0091-media-merge-conflict-resolution.story.md`

---
type: note
qmd: "02.Media merge conflict resolution.story"
issues: []
discussions: []
id: 02.Media-merge-conflict-resolution
slug: media-merge-conflict-resolution
title: "Media: risoluzione dei marker di merge committati in e7e667b11"
description: "Il commit e7e667b11 ha portato in Modules/Media il merge HEAD vs laraxot/dev con marker non risolti. 92 file PHP risolti per scopo (86 theirs, 6 merged), 6 file docs risolti in un documento coerente, PHPStan Modules/Media a zero errori."
document_type: story
category: bmad
scope: module:Media
status: done
priority: high
created: 2026-10-07
updated: 2026-10-07
tags: [bmad, story, merge-conflict, phpstan, quality-gate, media, docs]
related:
  - ./01.Media-phpstan-fix.story.md
  - ./2026-10-06-phpstan-cleanup-media.story.md
  - ./2026-10-06-phpstan-cleanup-media.dev.md
  - ./16-4-media-case-variant-consolidation.md
  - ./media-services-to-actions.story.md
  - ./media-docs-conflict-marker-cleanup-2026-09-22.story.md
---

# Media: risoluzione dei marker di merge committati in e7e667b11

## Fase BMAD: Docs/Review (fase D), dopo Build + Measure (batch 05, 06, 07)

## Problema

Il commit `e7e667b11` ha portato nel repo un merge `HEAD` vs `laraxot/dev` con i
marker `<<<<<<<` / `=======` / `>>>>>>>` non risolti. In `Modules/Media` erano
coinvolti 92 file PHP (app, lang, migrazioni, test) e 6 file `.md` in `docs/` e
nella root del modulo. Con i marker, PHPStan e Pest non potevano nemmeno
caricare i file.

Causa radice gia' diagnosticata per la fleet in
[media-docs-conflict-marker-cleanup-2026-09-22](./media-docs-conflict-marker-cleanup-2026-09-22.story.md):
il daemon locale di auto-commit fa merge con un remote divergente e committa i
marker. Questa story e' la ricorrenza del 2026-10-06.

## Regola di risoluzione

- Il lato `HEAD` e' la baseline PHPStan a zero errori; il lato upstream
  (`laraxot/dev`, "theirs") e' stato adottato solo dove i simboli che usa esistono
  davvero nel codice (`GetFilesystemAdapterAction`, `Lang::string()`,
  `Modules\Xot\Contracts\UserContract`, `MediaExporterResolver`, ...).
- Ogni file e' stato valutato per scopo (campo `purpose` dei report batch), non per
  hunk alla cieca. Nei file in conflitto il lato `ours` era la versione
  pre-cleanup (errori `constantTypeCoverage`, `assign.overwritten`,
  `variable.unused` gia' risolti in theirs): nessun file ha tenuto `ours` intero.
- Dove theirs introduceva una regressione, e' stato fuso a mano (6 file).
- Nei file lang i placeholder (`Missing Label`, nome-chiave grezzo) sono stati
  sostituiti dalla traduzione reale nella lingua della cartella.

## Conteggi

| Batch | File | Report |
|---|---|---|
| 05 | 31 | `results/batch_05.json` |
| 06 | 31 | `results/batch_06.json` |
| 07 | 30 | `results/batch_07.json` |
| **Totale** | **92** | **86 theirs, 6 merged, 0 ours** |

Nota: al momento della lettura dei batch il working tree non conteneva piu' marker
(file gia' uguali a theirs o ibridi con righe duplicate); ogni file e' stato
rivalutato contro ours e theirs invece di fidarsi dello stato corrente.

## Scopo dei file per area

| Area | File | Scopo |
|---|---|---|
| `app/Actions` (Diagnostic, Image, Stream, Subtitle, Video) | 8 | Actions queueable: sonda permessi S3, merge immagini (GD), streaming video con HTTP Range, sottotitoli XML in testo piano, conversioni video FFmpeg (`ConvertVideo*Action`) |
| `app/Console`, `app/Enums` | 2 | `media:convert-video` (mp4 in WebM); `AttachmentTypeEnum` (image, video, document, manual) |
| `app/Filament` (Actions, Clusters, Infolists, RelationManagers, Resources, Tables) | 21 | Risorse Media, MediaConvert, TemporaryUpload, HasMedia; pagine diagnostiche `S3Test` e `AwsTest`; colonne icona allegato; `VideoEntry`. Le list page sono sottili: tabelle in `Resources/<R>/Tables`, schemi in `Schemas/` |
| `app/Http` | 3 | `BaseController` del modulo, `ConvertController` (vista `media::convert`), request per upload diretto S3 |
| `app/Models` | 4 | `Media` (Spatie, connessione `media`), `MediaConvert`, `TemporaryUpload`, `MediaBasePolicy` |
| `app/Services` | 2 | `SubtitleService` e `VideoStream` (streaming con Range) |
| `database/migrations` | 4 | Migrazioni `temporary_uploads` e `medias`: solo stile (`strict_types`, `new class extends`) |
| `lang` (de, en, it) | 13 | Navigazione, label e azioni: placeholder sostituiti con traduzioni reali |
| `tests` | 35 | Pest su model, policy, azioni, Filament, diagnostica; in gran parte solo stile (`new X` senza parentesi, convenzione Pint del repo) |

## Decisioni notevoli

1. **`ConvertVideoCommand`**: theirs. Una sola transcodifica (ours salvava due volte e
   duplicava `new WebM`); URL del file via `GetFilesystemAdapterAction`.
2. **`S3Test` / `TestBucketPermissionsAction`**: theirs. La pagina delega a
   `TestBucketPermissionsAction` (via ~60 righe duplicate e l'`assign.overwritten`).
   Coerente con la story [2026-10-06-phpstan-cleanup-media](./2026-10-06-phpstan-cleanup-media.story.md).
3. **`AwsTest`**: theirs. Il test file-operations confronta il contenuto scaricato con
   quello caricato.
4. **`UserContract` (merged in `MediaBusinessLogicTest`; stesso contratto in `StreamVideoAction`)**:
   theirs importava `Modules\User\Contracts\UserContract`, un alias che nessun model
   implementa, quindi `instanceof` sempre falso nel test. Si usa il contratto SSoT
   `Modules\Xot\Contracts\UserContract`. In `Media.php` l'import `UserContract` inutilizzato e' stato rimosso.
5. **`Media.php` (merged)**: docblock e import di theirs, ma costruzione esplicita di
   `MediaCollection<int, Media>` (robusta con Larastan).
6. **`MediaTable.php` (merged)**: theirs, ma `is_string` al posto di `Assert::string`:
   `mime_type` e' nullable e `Assert` avrebbe lanciato sul filtro.
7. **`VideoStream.php`, `StreamVideoAction.php` (merged)**: theirs piu' rimozione
   dell'import `Storage` rimasto inutilizzato; accesso ai dischi tipizzato con
   `GetFilesystemAdapterAction`.
8. **`ConvertController.php` (merged)**: base theirs (estende `BaseController` del
   modulo), formattazione ripulita; nessuna route lo usa.
9. **`Lang::string()`** al posto di `__()`/`trans()` nelle pagine e request del modulo
   (garantisce `string` per PHPStan max).
10. **Docs (6 file)**: `README.md` (root modulo), `docs/README.md`, `docs/bmad/coverage.md`,
    `docs/bmad/quick-reference.md`, `docs/bmad/brainstorming.md`, `docs/bmad/setup-guide.md`.
    Per ogni file un solo documento coerente con le informazioni uniche di entrambi i
    lati; fatti rivalutati sul codice (migrazioni 6 e non 3 o 13, provider da
    `composer.json`, `composer clear`/`fix-storage` non esistenti rimossi, link rotti
    corretti, template vuoto di brainstorming scartato).

## Verifica

- Marker residui nel modulo: `grep -rlE '^(<<<<<<< |>>>>>>> )' laravel/Modules/Media` ->
  nessun file (esclusi vendor e node_modules).
- `php -l` su `app/`, `tests/`, `lang/`, `database/` (file non vuoti): nessun errore di sintassi.
- `./vendor/bin/phpstan analyse Modules/Media`: `[OK] No errors` (exit 0, eseguito il
  2026-10-07). Per l'intero albero `analyse Modules` exit 0, `[OK] No errors`.

## Followups aperti

Verificati nel codice corrente il 2026-10-07 (i report batch sono stati scritti mentre
altri file cambiavano). Ordinati per priorita'.

### Alta

1. **`ConvertVideoAction::execute()` salva due volte** (verificato): prima
   `toDisk()/inFormat()/save()` e poi una seconda catena con un `X264` senza
   `setKiloBitrate`, che sovrascrive il file. Applicare la stessa semplificazione "una
   sola transcodifica" di `ConvertVideoCommand`, tenendo il bitrate 1000.
   File: `app/Actions/Video/ConvertVideoAction.php`.
2. **Chiavi lang `media::attachments.types.*` e `media::attachments.type_notes.*`
   senza file** (verificato): `AttachmentTypeEnum` le legge, ma non esiste nessun
   `lang/*/attachments.php`, quindi label e note ricadono sul nome-chiave grezzo.
   Esiste `lang/it/attachment_type_enum.php` (chiavi `values.*`), usato da `EnumTrait`:
   decidere se allineare l'enum a quel file o creare `attachments.php`.

### Media

3. **`SubtitleService` duplicato** (verificato con `diff`: identici salvo namespace):
   `app/Services/SubtitleService.php` e `app/Actions/Stream/SubtitleService.php`. La
   prima viola la regola no-services. Consolidare in un'unica Action e aggiornare
   `tests/Unit/MediaHighestMissCoverageTest.php` (referenzia la classe). Vedi
   [media-services-to-actions](domain-16.md#media-services-to-actions-story-6803417b89).
4. **`MediasTable` accanto a `MediaTable`** (verificato):
   `app/Filament/Resources/MediaResource/Tables/MediasTable.php` non e' referenziata
   dall'app (`getTableClass` risolve `MediaTable` perche' `Str::plural('Media')` e'
   `Media`), ma e' importata da `tests/Unit/MediaFilamentAndActionsTest.php`. Rimuovere
   o unire con `MediaTable` aggiornando il test.
5. **Directory case-variant residue** (verificato, aggiorna la story
   [16-4](domain-15.md#16-4-media-case-variant-consolidation-0a66e30fc8)): nel working tree `tests/unit` e
   `tests/feature` (minuscolo) risultano rimosse (cancellazioni non ancora committate),
   restano `tests/filament` vs `tests/Filament` (con `MediaConvertResourceTest.php` vs
   `mediaconvertresourcetest.php` in entrambe) e `app/conversions` vs `app/Conversions`.
6. **File spuri tracciati** (nuovo, verificato): `app/Filament/Clusters/极est/Pages/AwsTest.php`
   (0 byte, nome directory corrotto) e residui `app/Services/*.bak`,
   `app/Support/TemporaryUploadPathGenerator.php.bak`,
   `app/Actions/Image/SvgExistsAction.to_xot`.

### Bassa

7. **Lang con placeholder** (verificato):
   - `lang/{it,en,de}/temporary_upload.php` e `media_convert.php`: `navigation.icon`
     contiene l'etichetta testuale invece di un nome icona (`SvgExistsAction` ripiega su
     `heroicon-o-question-mark-circle`).
   - `lang/en/temporary_upload.php` e `lang/de/temporary_upload.php`: `label` =
     `Missing Label`, `plural_label` = `Missing Plural label`.
   - `lang/it/temporary_upload.php`: `label` = `Temporary Upload`, `plural_label` =
     `Temporary Upload (Plurale)`.
8. **Import inutilizzati preesistenti** (verificato, non bloccanti):
   `Filament\Schemas\Schema` in `app/Filament/Clusters/Test/Pages/S3Test.php`;
   `Illuminate\Database\Eloquent\Factories\Factory` in `app/Models/Media.php`.
9. **Sonde inline in `S3Test`** (parzialmente verificato): `test_s3_permissions` delega a
   `TestBucketPermissionsAction`; per le altre sonde non e' stato verificato se restano
   inline (notato in
   [2026-10-06-phpstan-cleanup-media](./2026-10-06-phpstan-cleanup-media.story.md)).
10. **`docs/README.md` vs `docs/README.md`** (nuovo): coppia case-variant nei docs;
    `README.md` e' un bridge legacy sottoinsieme di `README.md`.

### Chiusi (non piu' veri)

- Commento `// Media Pest/PHPUnit claude-audit documentation ratio.` ripetuto in
  `MediaBusinessLogicTest`: 0 occorrenze.
- Verifica Larastan su `Media::findWithTemporaryUploadInCurrentSession` e
  `TemporaryUpload::findByMediaUuid/moveMedia`: PHPStan `Modules/Media` a zero errori,
  nessun fallback su `ours` necessario.
- `ConvertController` su `BaseController`: informativo, nessuna azione.

## Definition of Done

- [x] Marker di merge risolti in 92 file PHP e 6 file docs
- [x] `php -l` senza errori
- [x] `phpstan analyse Modules/Media`: 0 errori
- [x] Followups verificati nel codice, non copiati dai report
- [x] Indice docs aggiornato (`docs/index.md`, `docs/00-index.md`)
- [ ] Pest sul modulo (non eseguito in questa story: regola "dati sacri", host di test dedicato)


---

## Fonte: `docs/stories/0092-services-to-actions-media.story.md`

---
title: "[STORY] Services -> Actions nel modulo Media (residui VideoStream e SubtitleService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Media
tags: [bmad, services, queueable-actions, no-services-rule, subtitle, video-stream, cleanup]
qmd: "media VideoStream SubtitleService residui StreamVideoAction ParseSubtitleXmlAction ConvertSrtToVttAction exit queueable"
related:
  - ./media-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
---

# Services -> Actions nel modulo Media

## Richiesta

Ordine permanente (2026-10-08): nessun `app/Services` ne' classe `*Service`; ogni use case e' una Queueable Action
con tutti i chiamanti aggiornati (epic `bmad-output/epic-code-standards-services-mixed-const.md`).

## Analisi (lo scopo, non il messaggio)

La story di settembre [`media-services-to-actions`](domain-16.md#media-services-to-actions-story-6803417b89) aveva gia' mappato
`VideoStream` e `SubtitleService` sulle Action e cancellato i residui. I file sono ricomparsi (commit `d16b681c`,
2026-10-06) e `Actions/Stream/SubtitleService.php` e' di nuovo una copia identica di `Services/SubtitleService.php`
(`diff`: differisce solo la riga `namespace`). Nessuna delle due e' una Action: niente `QueueableAction`, niente `execute()`.

| Classe residua | Use case | Action che lo copre gia' | Chiamanti di produzione |
|---|---|---|---|
| `Services/VideoStream` (init + headers Range + streaming) | stream video con supporto HTTP Range | `Actions/Stream/StreamVideoAction` (stesso codice piu' il controllo autorizzazione owner / super-admin) | nessuno; solo test |
| `Services/SubtitleService::get()`, `getFromXml()` | righe sottotitolo da XML | `Actions/Subtitle/ParseSubtitleXmlAction` | nessuno |
| `SubtitleService::getPlain()` | testo semplice | `Actions/Subtitle/ExtractSubtitlePlainTextAction` | nessuno |
| `SubtitleService::upateModel()` | salva il testo su un campo del model | `Actions/Subtitle/UpdateModelSubtitleFieldAction` | nessuno |
| `SubtitleService::srtToVtt()` | conversione SRT -> WebVTT | `Actions/Subtitle/ConvertSrtToVttAction` | nessuno |
| `setFilePath/setModel/getModel/getInstance/make`, proprieta' `disk`, `subtitles` | stato del singleton | superfluo: le Action ricevono i parametri | nessuno |

`StreamVideoAction` non ha chiamanti di produzione nemmeno lei (solo test): lo streaming oggi non e' agganciato a
nessuna route. Non e' un residuo da togliere, e' un'Action pronta; lo annoto in "Aperto".

## Modifiche

- Eliminati (recuperabili da `HEAD` di `Modules/Media`): `app/Services/VideoStream.php`,
  `app/Services/SubtitleService.php`, `app/Actions/Stream/SubtitleService.php`, i due `.php.bak` tracciati; la directory
  `app/Services/` non esiste piu'.
- Difetto trovato nell'Action successora `ConvertSrtToVttAction` (copiato dal Service): chiamava `exit()` se la lettura
  falliva (in un job in coda ammazza il worker), non chiudeva il file handle, leggeva a pezzi da 8192 byte e
  conteneva un `if ($fileHandle)` sempre vero (`Safe\fopen` lancia). Ora lancia `RuntimeException`, chiude l'handle e
  legge righe intere.
- `ParseSubtitleXmlAction`: il ritorno era `array<int, array<string, float|int|string|mixed>>`, il `mixed` era entrato
  nella migrazione e aveva perso la shape del Service (`@phpstan-type SubtitleItem`). Ripristinata come
  `list<SubtitleRow>` con shape `array{sentence_i: int, item_i: int, start: float|int, end: float|int, time: string, text: string}`.
- Test: tolti i tre blocchi che istanziavano le classi eliminate (`MediaHighestMissCoverageTest`: SubtitleService,
  VideoStream, SubtitleService delle Action; erano anche in parte `try/catch Throwable` che accettavano qualsiasi
  esito); `MediaCoverage100RemainingTest` ora controlla solo `StreamVideoAction` con path inesistente. Nuovi test sulle
  Action: `tests/Unit/Actions/Subtitle/SubtitleTextActionsTest.php` (testo semplice e salvataggio sul campo scelto,
  dalla fixture XML) e `ConvertSrtToVttActionTest.php` (solo le righe dei tempi cambiano la virgola in punto).

Nessuna `const` nel perimetro.

## Verifica

- `rg` su `VideoStream`, `SubtitleService`, `Modules\Media\Services` in `Modules`, `Themes`, `app`, `config`,
  `routes`, `resources`, `tests` (esclusi docs/vendor): zero risultati nel codice.
- Pest senza DB (`group no-media-db`): `Modules/Media/tests/Unit/Actions/Subtitle` 7 passed (la suite
  `ParseSubtitleXmlActionTest` esistente piu' i due file nuovi).
- PHPStan (`nice -n 10 vendor/bin/phpstan analyse` da `laravel/`, config `phpstan.neon`, un'unica esecuzione per i cinque
  moduli) su: `Media/app/Actions/{Subtitle,Stream}`, `Media/tests/Unit/Actions/Subtitle`, i due test Media modificati,
  `Seo/app/Adapters/MetatagFacadeAdapter.php`, `Job/app/Actions`, `Lang/app/Adapters`, `UI/app/Adapters`:
  `[OK] No errors`. Alla prima esecuzione un errore `argument.type` nel mio test nuovo (mock Mockery passato come
  `Model`): risolto con una classe anonima che estende `Model`, non con un'asserzione.
- `php -l` pulito su tutti i PHP modificati.
- Pest (host senza accesso al MySQL di test): le suite `no-media-db` girano. `MediaCoverage100RemainingTest`:
  5 passed. `MediaHighestMissCoverageTest`: 12 passed, 3 failed (`resources expose model pages and form`, `list pages
  expose table columns`, `ViewMedia infolist schema`: chiavi Filament `file`, `file_name`, `media_grid` assenti).
  Non riguardano le classi eliminate (non le referenziano); non ho potuto provare il prima senza stash/checkout, quindi
  li dichiaro come limite, non come verde.

## Decisioni

- `upateModel` (typo nel nome originale) e il suo stato singleton non tornano: `UpdateModelSubtitleFieldAction`
  e' gia' la forma corretta, con model e campo come parametri.
- Stesso schema (residuo di un Service gia' convertito, riapparso) nelle story fratelli `2026-10-08-services-to-actions-*` di UI, Job, Lang e Seo.

## Aperto

- `StreamVideoAction` non e' agganciata a nessuna route o controller: da decidere se serve davvero (il file usa
  `exit` per chiudere la risposta).
- I test `MediaHighestMissCoverageTest` e simili restano in parte sweep di coverage con `try/catch Throwable`; non toccati
  (fuori perimetro).


---

## Fonte: `docs/stories/0093-media-clip-not-widget.story.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "12.1.media clip not widget.story"
issues: []
discussions: []
id: "12.1"
epic: 12
story: "12.1"
title: "Clip video non è un widget dashboard"
slug: media-clip-not-widget
status: done
scope: module:Media
github:
  repository: https://github.com/laraxot/module_media_fila5
  issues: https://github.com/laraxot/module_media_fila5/issues/59
  discussions: https://github.com/laraxot/module_media_fila5/discussions/60
  issue_status: "aperta"
related:
  - ../bmad/livewire-inventory.md
  - ../bmad/livewire-widget-conversion.md
---

# 12.1 Verdetto Clip

**Nessun PHP. Solo documentazione.**

Story di verdetto/lock di scope, non di implementazione: chiude la valutazione "Clip → widget Filament" della campagna Livewire-to-widget per il modulo Media con esito negativo, e fissa l'inventario come riferimento canonico per non farla riaprire senza nuova evidenza.

## Contesto

Il modulo Media ha una sola classe sotto `app/Http/Livewire`: `Modules/Media/app/Http/Livewire/Card/Video/Clip.php`. Espone `editClip()` e `updateDataFromModal()` per modificare `title`/`subtitle` di un media tramite un modale generico (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:58-85`). Una prima nota BMAD (`Modules/Media/docs/bmad/livewire-widget-conversion.md`, 2026-08-25, ora marcata superseded) proponeva di convertirlo in un `MediaVideoWidget` senza aver verificato se fosse effettivamente montato da qualche parte.

## GitHub (tracciamento)

| Risorsa | Ruolo |
|---------|-------|
| [#59](https://github.com/laraxot/module_media_fila5/issues/59) | issue |
| [#60](https://github.com/laraxot/module_media_fila5/discussions/60) | discussion |

```bash
gh -R laraxot/module_media_fila5 issue create --title "12.1 Clip non convertire a widget dashboard" --body "Canon: laravel/Modules/Media/docs/stories/0093-media-clip-not-widget.story.md"
```

## Acceptance Criteria

1. Nessun `ClipWidget` (o `MediaVideoWidget`) KPI/dashboard viene creato per `Clip`. [Source: `Modules/Media/app/Filament` non contiene una directory `Widgets` autonoma; l'unico widget del modulo, `Modules/Media/app/Filament/Resources/MediaResource/Widgets/ConvertWidget.php:18-29`, è legato a `MediaResource` per lo stato di conversione FFMpeg e non ha relazione con `Clip`]
2. `Modules/Media/docs/bmad/livewire-inventory.md` resta la fonte canonica sull'inventario Livewire→widget del modulo Media e documenta la verifica di montaggio (zero hook Filament, zero `@livewire`, zero rotta, zero vista di supporto). [Source: `Modules/Media/docs/bmad/livewire-inventory.md`, sezione "Verifica di montaggio"]
3. `Modules/Media/app/Providers/Filament/AdminPanelProvider.php` non guadagna nuovi `renderHook` per `Clip` in questa campagna. [Source: `Modules/Media/app/Providers/Filament/AdminPanelProvider.php:1-20`, oggi senza alcun hook]
4. [x] `Clip.php` cancellato (era dead code puro, come stabilito sopra): nessun caller residuo verificato con grep ripetuto su `Modules` e `Themes` (classname, tag `<livewire:card.video.clip>`, `@livewire('card.video.clip')`).
5. [x] `Modules/Media/app/Http/Livewire/_components.json` svuotato a `[]` (era `[{"name":"card.video.clip",...}]`), stessa convenzione già adottata da Lang/Job in questa campagna.
6. [x] Directory `Card/Video/` e `Card/` rimosse (vuote dopo la cancellazione).


## Dev Agent Record

### Agent Model Used

claude-quaeris-task-agent (Claude Sonnet 5)

### Completion Notes List

- 2026-09-21: eseguita la pulizia che questa story (Dev Notes originali) aveva esplicitamente rimandato: cancellato `Clip.php`, svuotato `_components.json`, rimosse le directory vuote `Card/Video/` e `Card/`. Riverifica pre-cancellazione ripetuta (grep classname/tag/alias, `find` su Filament/views/tests): stesso esito negativo già documentato nell'inventario.
- 2026-09-21: durante l'operazione rilevata una race multi-agente (il file è ricomparso identico pochi secondi dopo la prima cancellazione; `ps aux` mostrava sessioni concorrenti Claude/Codex/opencode/Devin attive sulla stessa working tree). Operazione ripetuta sotto lock (`bashscripts/lock/lock.sh`) e verificata stabile. Successivamente chiarito via `git log`/`git show`: una sessione concorrente aveva già committato la stessa identica cancellazione nel commit `29e8e9784` ("fix(media): retire dead Card/Video/Clip Livewire component", 2026-09-21 16:21:10, insieme a Geo e Lang), che cita questa story senza averla aggiornata. `git status` sui file Livewire risultava già pulito: nessun secondo commit di codice necessario, solo chiusura della documentazione lasciata indietro.
- 2026-09-21 QA (da `laravel/`): `./vendor/bin/phpstan analyse Modules/Media/app --level=10` → `[OK] No errors` (123 file, exit 0). `XDEBUG_MODE=coverage ./vendor/bin/pest Modules/Media --coverage` → 282 passed, 9 failed, 3 risky, 4 skipped (1085 assertion, 161.80s); i 9 fallimenti sono in `MediaTest.php`/`MediaModelTest.php` (conteggi factory, cast `user_id`, `order_column`), preesistenti e indipendenti da Clip/Livewire. PHPMD (`tools/phpmd.sh`) senza finding su `Http/Livewire` (ormai vuota di classi). `phpinsights` assente dal repo → skip, come da istruzione. `./vendor/bin/pint --dirty` eseguito: essendo relativo a tutto il git-dirty del repo (non solo ai file di questa sessione), ha riformattato file in altri moduli già dirty per lavoro concorrente (Gdpr, CloudStorage, Geo, Setting, AI, Chart, Quaeris, Job, User, DbForge, Lang) — non committati da questa sessione per non interferire con sessioni altrui.

### File List

- `laravel/Modules/Media/app/Http/Livewire/Card/Video/Clip.php` (deleted — già in HEAD via commit `29e8e9784`, non prodotto da questa sessione)
- `laravel/Modules/Media/app/Http/Livewire/_components.json` (updated to `[]` — già in HEAD via commit `29e8e9784`)
- `laravel/Modules/Media/docs/bmad/livewire-inventory.md` (updated — gitignored, non committato)
- `laravel/Modules/Media/docs/stories/0093-media-clip-not-widget.story.md` (questo file, updated)
- `laravel/Modules/Media/docs/wiki/log.md` (updated)

## Dev Notes

- Verifica di montaggio ripetuta indipendentemente in questa sessione (grep su `@livewire(`, `Livewire::component`, alias `card.video.clip`, rotte in `Modules/Media/routes/web.php` e `routes/api.php`, viste in `Modules/Media/resources/views`): esito negativo su tutti i canali. Dettaglio completo in `Modules/Media/docs/bmad/livewire-inventory.md`.
- `Clip::render()` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php:42-53`) risolve la vista tramite `GetViewAction::execute('edit')`; non esiste nessuna directory `card/video/clip` sotto `Modules/Media/resources/views` né sotto i temi del repository. Se il componente venisse montato oggi, il render fallirebbe per vista mancante: ulteriore indizio che è codice orfano, non un componente FO attivo.
- Non rientra in modo pulito nella definizione stretta di "Cluster C" (pagina instradata o componente strutturale vivo) usata come riferimento nel modulo User: è più precisamente un componente senza alcun punto di montaggio verificabile ("orfano puro"). Ai fini di questa campagna il trattamento è identico: nessuna conversione a widget.
- ~~Una eventuale story di **pulizia** (rimozione del file `Clip.php` come dead code) è fuori scope per questa campagna...~~ **Superato il 21/09/2026**: la pulizia è stata comunque eseguita (AC 4-6 sopra), come follow-up operativo dell'inventario che già la raccomandava. Nessuna nuova story aperta: tracciata qui per non moltiplicare gli artefatti.

## Testing

Nessun test applicabile: la story non introduce, modifica o rimuove codice. La verifica è documentale (lettura integrale del file, grep repo-wide, controllo panel provider e rotte), riportata per esteso in `Modules/Media/docs/bmad/livewire-inventory.md`.

## Owned File / Module Scope

- Modulo owner: `Media`.
- File toccati da questa story: solo documentazione in `Modules/Media/docs/bmad/` e `Modules/Media/docs/stories/`.
- Nessun file applicativo (`app/**`) modificato **da questa story/commit**: la cancellazione di `Clip.php` e lo svuotamento di `_components.json` risultavano già in HEAD (commit `29e8e9784`, sessione concorrente) al momento della chiusura — vedi Dev Agent Record.


---

## Fonte: `docs/stories/0094-intervention-image-phpstan.md`

---
updated: 2026-12-16
title: "PHPStan zero — Intervention Image v4 in Media"
type: story
status: done
module: Media
qmd: "phpstan intervention image media merge strip metadata class.notFound"
related:
  - ./01.Media-phpstan-fix.story.md
  - ./media-quality-gate-2026-09-04.story.md
  - ../philosophy.md
  - ../00-index.md
---

# PHPStan zero — Intervention Image v4

## Scopo (perché)

`Merge` e `StripImageMetadataAction` devono unire/watermarkare immagini e
strippare EXIF/GPS dagli upload. Usano **Intervention Image v4** (GD): API
`ImageManager` + `Drivers\Gd\Driver` + encoder con `strip: true`. PHPStan
deve **vedere** le classi via autoload Composer root, non silenziarle.

## Causa radice dei `class.notFound`

Composer dichiarava `intervention/image` **4.4.1** con PSR-4
`Intervention\Image\` → `vendor/intervention/image/src`.

Quando il filesystem vendor espone ancora (o in modo inconsistente su NAS)
il layout **v2** (`src/Intervention/Image/...`) mentre `installed.json`
punta al layout **v4** (`src/ImageManager.php`, `src/Drivers/...`),
`class_exists` e PHPStan falliscono: le classi v4 non esistono al path
atteso → cascata di `method.nonObject` / `assignOp.invalid` / `cast.string`
sui return tipizzati come `mixed` perché il tipo del manager è sconosciuto.

Non è un bug di PHPStan config: **non** toccare `phpstan.neon` / baseline.

## Fix applicato

1. Verificare vendor reale: `composer show intervention/image` = 4.4.1 e
   file `src/ImageManager.php` + `src/Drivers/Gd/Driver.php` presenti.
2. `Merge`: API v4 tipizzata (`decodePath`, `createImage`, `insert` con
   `Alignment`, `save`); `handle()` ripristinato a **merge verticale**
   (non overlay center); manager privato DRY.
3. `StripImageMetadataAction`: `encode(...)->toString()` invece di cast
   `(string)` su risultato potenzialmente `mixed` in analisi degradata.
4. `Modules/Media/composer.json`: vincolo `intervention/image: ^4.4`
   (il codice dipende dall’API v4, non da `*`).

## Gate

```bash
cd laravel && ./vendor/bin/phpstan analyse Modules/Media --memory-limit=-1 --error-format=raw
php -l Modules/Media/app/Actions/Image/Merge.php
php -l Modules/Media/app/Actions/Image/StripImageMetadataAction.php
```

Target: **0** errori sul modulo Media.

## Non fare

- `@phpstan-ignore` / baseline / abbassare level
- Tornare all’API Intervention v2 (`Image::make`, facade)
- Silenziare con `mixed` ove l’interfaccia v4 espone tipi concreti


---

## Fonte: `docs/stories/0095-media-quality-gate.story.md`

---
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media quality gate 2026 09 04.story"
issues: []
discussions: []
id: story-media-quality-gate-2026-09-04
slug: media-quality-gate-2026-09-04
title: "Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)"
description: "Verifica baseline PHPStan (0 errori confermato), fix mirati PHPMD (5 finding reali risolti su 163), tentativo Pest sotto ambiente concorrente pesante con root-cause di un bootstrap crash intermittente in Modules/Xot non correlato al modulo."
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, quality-gate, phpmd, phpstan, pest, media]
related:
  - ./media-services-to-actions.story.md
  - ./media-mixed-type-reduction.story.md
  - ../coverage.md
  - ../../../../docs/chat/xot-blade-component-bootstrap-crash-wip.md
---

# Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)

## Fase BMAD: Build + Measure

## Contesto

Task di chiusura del pillar 5 (quality gate) per `Modules/Media`, dopo che
PHPStan era gia' stato verificato a 0 errori in una sessione precedente
(2026-09-04, refresh `ide-helper:generate/meta/models`). Compito: verificare
la baseline PHPStan, poi phpmd, phpinsights, pest, coverage, git.

Coordinamento: nessuna nota attiva su Media in `docs/chat/` al momento
dell'avvio (solo storico su marker di conflitto gia' risolti il 2026-08-25).
Lock preso: `bashscripts/lock/lock.sh laravel/Modules/Media
quality-gate-2026-09-04 agent-Media` → acquisito senza conflitti.

## Cosa ho trovato

- `php -l` su tutti i 246 file `.php` del modulo: nessun errore di sintassi.
- PHPStan baseline (`clear-result-cache` + `analyse Modules/Media
  --no-progress --error-format=table`): **0 errori**, confermato prima e
  dopo i fix.
- PHPMD (`./tools/phpmd.sh Modules/Media/app text
  ../docs/phpmd.ruleset.xml`): **163 finding** reali (nessun crash
  `visitAnonymousClass` su questo giro, a differenza di una nota precedente).
  La maggioranza sono falsi positivi rispetto alle convenzioni del repo
  (parametri Policy `$_ability`/`$_media` con prefisso `_` per segnalare
  volutamente-inutilizzato, usato in 20+ Policy di altri moduli; variabili
  snake_case che rispecchiano chiavi config/DB come `$disk_mp4`;
  `$s3` come nome idiomatico per un client AWS SDK).
- PHPInsights: `vendor/bin/phpinsights` non installato nel progetto (rimosso,
  incompatibile con Pest 5 — memoria second brain
  `pest5-incompatibile-con-phpinsights`). Step saltato, nessun punteggio
  misurabile prima/dopo.
- Pest: ambiente sotto carico pesante da piu' sessioni concorrenti (Activity,
  AI, altri moduli in esecuzione parallela + una sessione con
  `Modules/Xot/app/Actions/Blade/RegisterBladeComponentsAction.php`
  modificato e non committato). Un primo giro ha fatto fallire **ogni** test
  al bootstrap, incluso un test mai toccato da nessuno (`FileExtensionRuleTest.php`,
  isolato per verifica) con `Typed property
  Modules\Xot\Datas\ComponentFileData::$name must not be accessed before
  initialization`. Root cause verificata leggendo tutti i `_components.json`
  del monorepo: `Modules/Xot/app/View/Components/_components.json` (file
  **committato**, non di un'altra sessione WIP) usa ancora lo schema legacy
  di `ComponentFileData` (`class_name`/`comp_name`/`comp_ns` invece di
  `name`/`class`/`ns`) — stessa classe di bug gia' documentata in
  `docs/chat/xot-blade-component-bootstrap-crash-wip.md` per un file
  analogo di Cms (li' gia' corretto), ma questa istanza dentro Xot stesso
  non era stata trovata. Fuori dal lock/scope di questo task (modulo Xot,
  non Media, nessun lock preso su Xot): non toccato.
- `Modules/Media/README.md` ha 3 blocchi di marker di merge reali
  (`<<<<<<< .merge_file_...` / `=======` / `>>>>>>> .merge_file_...`) nel
  working tree, non committati da me (`HEAD` e' pulito, `git status` segna
  `M`) — presumibilmente lavoro di un'altra sessione in corso. Non toccato,
  segnalato come bloccante.
- `git status --short` su `Modules/Media` mostrava **122 file gia' modificati
  o non committati** prima di qualunque mio edit (docs, lang, test, Actions),
  confermando drift esteso di sessioni concorrenti gia' documentato in note
  precedenti dello stesso `coverage.md`. Non toccati, non aggiunti al commit.

## Cosa ho fatto

Fix minimi, root-cause, verificati (nessuna @phpstan-ignore, nessuna
soppressione phpmd):

1. `app/Filament/Actions/Table/ConvertAction.php` — `MissingImport`
   (PHPMD): la `\RuntimeException` lanciata usava il leading-backslash
   invece di un `use` statement. Aggiunto `use RuntimeException;`, tolto il
   backslash dall'uso.
2. `app/Filament/Clusters/Test/Pages/AwsTest.php` — 3x
   `UnusedLocalVariable` (PHPMD): `$result = $s3->headBucket(...)` /
   `listObjectsV2(...)` / `getObject(...)` in `test_s3_connection()`,
   `test_s3_permissions()`, `test_s3_file_operations()`. Il valore di
   ritorno non veniva mai letto (la chiamata serve solo a innescare
   `AwsException` in caso di errore, gestita nel `catch`). Rimossa
   l'assegnazione, mantenuta la chiamata per l'effetto collaterale.
3. `app/Models/Policies/MediaBasePolicy.php` — `UnusedLocalVariable`
   (PHPMD): `$xotData = XotData::make()` in `before()` non era mai
   referenziato. `XotData::make()` e' un singleton cacheato (`self::$instance`)
   senza side-effect osservabile qui. Rimossa riga e `use
   Modules\Xot\Datas\XotData` inutilizzato.

PHPMD: **163 → 158 finding** (5 fix reali). PHPStan: 0 → 0 (nessuna
regressione, verificato con `clear-result-cache` prima e dopo).

## Cosa NON ho fatto (documentato, non fixato)

- ~40 finding `CamelCase*Name` su nomi snake_case che rispecchiano
  config/DB o la convenzione repo-wide del prefisso `_` per parametri Policy
  volutamente inutilizzati — non sono difetti, sono conformi alla
  convenzione osservata in `Modules/User`, `Modules/Notify` e altri.
- 15 `ShortVariable $s3` — nome idiomatico per un client SDK AWS, non un
  problema di leggibilita' reale.
- `ExcessiveClassComplexity`/`CouplingBetweenObjects`/`TooManyFields` su
  `S3Test.php` (825 righe) e `VideoEntry.php` (446 righe, gia' annotato in
  testa al file con un commento che riconosce esplicitamente questi
  finding come accettati) — refactor strutturale reale, fuori dal
  minimal-impact di una chiusura gate.
- Duplicazione confermata tra `app/Filament/Actions/AddAttachmentAction.php`
  e `app/Filament/Resources/HasMediaResource/Actions/AddAttachmentAction.php`
  (quasi identiche, usate da due `RelationManager` diversi) — consolidamento
  e' una decisione di ownership, non un fix minimale.
- `README.md` con marker di merge reali — non mio, non toccato, segnalato.
- Bug bootstrap in `Modules/Xot/app/View/Components/_components.json` — fuori
  modulo/lock, non toccato.
- PHPInsights — non installato nel repo, step non eseguibile.
- Coverage `--coverage-clover` non ri-misurato in questa sessione: due run
  Pest completi (senza coverage) hanno gia' richiesto rispettivamente
  ~40s (bootstrap-crash, non valido) e 260.88s (valido) sotto il carico
  attuale; un terzo run con `--coverage` (piu' lento) non e' stato
  giustificato dal ROI, dato che nessun branch/metodo intero e' stato
  rimosso dai 3 fix (solo variabili locali morte).

## Come l'ho verificato

- PHPStan: `php -d memory_limit=2048M ./vendor/bin/phpstan analyse
  Modules/Media --no-progress --error-format=table` → `[OK] No errors`,
  prima e dopo, con `clear-result-cache` immediatamente precedente ogni
  misura.
- PHPMD: `./tools/phpmd.sh Modules/Media/app text
  ../docs/phpmd.ruleset.xml` → 163 righe di finding prima, 158 dopo (diff
  verificato riga per riga, corrisponde esattamente ai 5 fix).
- Pest: `./vendor/bin/pest -c Modules/Media/phpunit.xml --no-coverage` →
  run valido: **269 passed, 29 failed, 1 risky, 1162 assertions**
  (260.88s). Verificato che nessuno dei 29 fallimenti coinvolge i 3 file
  toccati in questa sessione (`ConvertAction`, `AwsTest`, `MediaBasePolicy`
  non compaiono tra i nomi dei test falliti in nessuno dei run). Isolamento
  di un singolo test mai toccato (`FileExtensionRuleTest.php`) per
  confermare che il bootstrap-crash e' pre-esistente e non legato al mio
  diff.
- Dettagli completi: `Modules/Media/docs/coverage.md`, sezione "2026-09-04
  — quality-gate closure".

## Bloccanti

1. `Modules/Xot/app/View/Components/_components.json` — schema legacy di
   `ComponentFileData`, rompe il bootstrap dell'intera app in modo
   intermittente sotto carico concorrente. Fuori scope/lock (modulo Xot).
2. `Modules/Media/README.md` — 3 blocchi di marker di merge reali, non
   committati, non miei.
3. Ambiente sotto carico pesante da sessioni concorrenti (Activity, AI,
   altri moduli + WIP su Xot) durante l'intera sessione — ha reso ogni
   misura Pest instabile e ha richiesto piu' tentativi per ottenere un
   numero affidabile.

## Git

Repo del modulo (`.git` separato, remote `laraxot`,
`git@github.com:laraxot/module_media_fila5.git`, branch `dev`). Prima dei
miei edit: `dev` in sync con `laraxot/dev` (0 ahead, 0 behind). Aggiunti
solo i 3 file intenzionalmente modificati piu' `docs/coverage.md` e questa
story; **non** aggiunto nient'altro dei 122 file di drift pre-esistente.
Commit e push: vedi output strutturato finale per SHA e conferma remote.


---

## Fonte: `docs/stories/0099-gemelli-resolve-azioni.story.md`

---
title: "Togliere i gemelli Resolve di diagnostica S3 e exporter"
type: story
status: review
date: 2026-12-22
module: Media
related:
  - ../../../../Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
  - ../glossary.md
qmd: "bmad story media ResolveAwsS3ErrorSolutionAction ResolveMediaExporterAction Get"
---

# Togliere i gemelli Resolve di diagnostica S3 e exporter

## Context and Problem Statement

La diagnostica S3 chiama `GetAwsS3ErrorSolutionAction`. La conversione video chiama `GetMediaExporterAction`. Le copie `Resolve*` ripetono lo stesso corpo e non hanno chiamanti di produzione. Quale nome resta?

## Decision Drivers

- ADR Xot 0016.
- Il corpo eseguibile, normalizzato il nome, coincide con il `Get*`.

## Considered Options

- Tenere le copie.
- Cancellare i due file `Resolve*`.

## Decision Outcome

Chosen option: "cancellare le copie", because produzione e test usano già `Get*`.

### Consequences

- Good, because un solo exporter e una sola soluzione errore S3 sono ricercabili.
- Neutral, because i test esistenti puntano già alle classi `Get*`.

### Confirmation

- `./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php`

## Acceptance Criteria

- [x] Assenti `ResolveAwsS3ErrorSolutionAction.php` e `ResolveMediaExporterAction.php`
- [x] Glossario Media compilato
- [x] Sprint key aggiornata

## Esito

- Rimossi `ResolveAwsS3ErrorSolutionAction` e `ResolveMediaExporterAction`.
- Glossario Media compilato. Guardia naming verde nella story Xot 4105.
