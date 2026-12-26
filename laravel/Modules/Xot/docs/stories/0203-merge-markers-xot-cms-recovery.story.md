---
document_type: story
updated: 2026-12-16
title: "Sync del 30/11 lascia Xot e Cms in merge non concluso: risolti 8 file con marker, PHPStan di nuovo analizzabile"
status: review
date: 2026-11-30
module: Xot
epic: quality-gates
decision-makers:
  - Marco
related:
  - ./0236-fleet-blocking-merge-conflict-markers.story.md
  - ./0231-git-conflicts-docs-markers-24.story.md
  - ./0366-git-config-files-collision-sweep.story.md
  - ../../../Activity/docs/stories/0015-php-conflict-markers.story.md
qmd: "Xot Cms merge markers PanelMixin ExportXlsByCollection head.blade foot.blade panelAssets PHPStan parse"
---

# Sync del 30/11: marker di conflitto in Xot e Cms

## Context and Problem Statement

Lo script di sync (`merge_remote_repo_2.sh`) ha lasciato `Modules/Xot` e `Modules/Cms` con `MERGE_HEAD`
presente e path `UU`. `./vendor/bin/phpstan analyse Modules` terminava con 26 `phpstan.parse` non
ignorabili e "Result is incomplete": nessun errore reale poteva emergere finché i marker restavano.

Le due viste `Cms/resources/views/components/head.blade.php` e `foot.blade.php` sono il layout della home
`/it`: oggi la pagina funziona solo perché Blade serve la vista compilata in cache. Alla prima invalidazione
avrebbe stampato i marker nell'HTML.

## Decision Drivers

- PHPStan livello max, senza baseline né `ignoreErrors`: i marker bloccano l'intera analisi.
- Regola forward-only: niente `reset`, `checkout --`, `merge --abort`; si ripara riscrivendo i file.
- Il sync può reintrodurre i marker: la scelta di ogni lato va motivata dal codice, non dall'ordine.

## Considered Options

- Prendere sempre il lato remoto (`git checkout --theirs`): vietato e perderebbe le semantiche locali.
- Prendere sempre il lato locale: lascerebbe `Module::find()` senza `use` e due metodi inutilizzati.
- **Scegliere il lato per file in base al codice che lo consuma** (scelta).

## Decision Outcome

Scelta: **un lato per file, verificato sul consumatore**.

| File | Lato tenuto | Motivo verificato |
|---|---|---|
| `Cms/.../components/head.blade.php`, `foot.blade.php` | con `@if ($panelAssets)` e `$stylesheet` | `Head.php` e `Foot.php` passano `panelAssets` e `stylesheet` alla vista |
| `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php` | stesso lato | le regex del test descrivono quella struttura |
| `Xot/app/Mixins/PanelMixin.php` | lato vuoto | l'altro usava `Module::find()` senza import della facade e scartava `$module` |
| `Xot/app/Actions/Export/ExportXlsByCollection.php` | `executeWithSpreadsheet` | gli import `Storage` ed `ExcelWriter` servono solo a lui; `convertToSupportCollection` non ha chiamanti |
| `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php` | lato con più asserzioni | è un superset dell'altro |
| `Xot/.gitignore`, `Cms/.gitignore` | unione senza duplicati | nessuna regola persa |
| `Xot/docs/adr/translation-key-protocol.md` (`UD`) | versione locale in stage; **poi rimossa** nel commit di merge `d216d80a2` da un altro agente | il remoto l'aveva rinominata in `0037-translation-key-protocol.md`: la rimozione è corretta. Perse solo 6 righe d'esempio (widget Trade, `signal.empty.value`), recuperabili da `d216d80a2^1` |

I lock di Codex sui file (del 23/11, 7 giorni) sono stati ripresi come stantii: stesso task, file ancora in conflitto.

### Consequences

- Buono: PHPStan torna ad analizzare tutti i file; head/foot sono coerenti con i componenti.
- Cattivo: il merge **non è committato** (`MERGE_HEAD` resta) finché non c'è il via per il commit con riferimento a una issue.
- Cattivo: la causa è lo script di sync, non toccabile: i marker possono tornare al prossimo giro.

### Confirmation

- `php -l` sui 4 file PHP: verde.
- `phpstan analyse` sui 4 file indicati dall'utente: `[OK] No errors`.
- Pest `Cms/tests/Unit/Views/FilamentLayoutDirectivesTest.php`: 2 passed, 9 assertions.
- Pest `Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php`: **1 failed**, riga 59. Non dipende dal merge:
  `resources/views/admin/index/acts/test.blade.php` è identico a `app/Resources/views/...` ed è già in HEAD e in
  `MERGE_HEAD` dal commit `a25504523` del 2026-11-05. Il test congela il residuo legacy e quindi va in rosso.
  Aperto: decidere se rimuovere la copia canonica o aggiornare l'elenco atteso.
- Non verificato: `phpstan analyse Modules` completo dopo la risoluzione (richiede tutta la sessione pesante).

## Seconda ondata: altri 10 repo in merge (stesso giorno)

Dopo la prima ondata altri 10 repo (Activity, AI, Gdpr, Job, Lang, Media, Seo, Tenant, UI, User) risultavano con
`MERGE_HEAD` e file `UU`: quasi sempre solo `.gitignore`. Criterio dal second brain
(`bashscripts/ai/wiki/rules/git-conflicts-merge.md`): scelta motivata da una regola scritta, mai estetica.

| Caso | Scelta | Prova |
|---|---|---|
| `.gitignore` in 10 repo | lato remoto (stage 3) | per ogni repo `regole solo-ours = 0`: il remoto è un soprainsieme; stage 3 senza marker; dopo la riscrittura 0 regole locali perse. Si tiene lo stage 3 intero, non l'unione riga per riga, per non alterare l'ordine delle negazioni (`!.env.example`, `!tests/`) |
| `Lang/docs/adr/0005-lang-owns-localization-data.md` | stub `superseded` (stage 3) | il canone `0005-lang-owns-localization-data.md` esiste in `MERGE_HEAD`; regola «un lato ha il frontmatter, vince» e BMAD «collegare o marcare superseded» |
| Contenuto del lato locale non coperto altrove | portato in `Lang/docs/adr/0002-translation-key-shape.md`, sezione Conferma | la frase «quattro segmenti dopo `::`… placeholder coincidono» e la regola «chiamanti e cataloghi nello stesso cambiamento» erano assenti da `0002` e `0005` |
| `Lang/docs/adr/README.md` | **non mio**: lock di Codex («Resolve git collisions», 11:03) | risolto da Codex alle 11:04 |

Esito:

- 9 merge commit locali (con `Refs laraxot/base_trade_fila5#5`) e Lang chiuso da Codex; nessun `MERGE_HEAD` residuo.
- Audit marker su tutti i repo: 0 file `.php`, `.blade.php`, `.json` con marker; nessun path `UU`.
- Verificato sul `HEAD` di Lang, Cms e Xot che le risoluzioni siano sopravvissute (regola ripresa, `$panelAssets`, `PanelMixin`).
- **Nessun push**: la guardia di bashscripts vieta commit e push con un merge fallito, e il push lo fa il sync. Da fare con lo script del progetto.
- Causa non rimossa: lo script di sync resta la fonte dei marker. Un'altra esecuzione può riprodurli.
