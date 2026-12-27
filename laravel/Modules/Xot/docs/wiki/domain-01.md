# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-index.md`

---
title: "Xot module documentation index"
type: index
status: active
updated: 2026-11-19
tags: [xot, foundation, module, documentation]
qmd: "Xot foundation module documentation index"
---

# Xot — indice canonico

- [README](domain-01.md) — identità e aree della documentazione;
- [contracts/xotbase-classes.md](contracts-01.md) — **cosa garantiscono le classi `XotBase*` a chi le
  estende**: il contratto che rende prevedibile ogni modifica a questo modulo;
- [architecture/](architecture/) — architettura fondazionale;
- [bmad/](bmad/) — decisioni e storie;
- [wiki/](wiki/) — regole operative;
- [standards/](standards/) — standard condivisi;
- [ADR](decisions-02.md) — decisioni del modulo;
- glossario — termini del modulo e dove stanno nel codice;
- qualità del codice — gate PHPStan, Pint, Pest.

Le directory storiche restano consultabili ma non diventano automaticamente
fonte canonica.

## Story isolamento test (2026-10-13)
- [DCP-45 isolamento del DB nei test con pest-scratch-db.sh](stories/2026-10-13-dcp-45-isolamento-db-test-pest-scratch.story.md)


---

## Fonte: `docs/CHANGELOG.md`

---
title: "Changelog - Modulo Xot"
qmd: "xot changelog md"
type: note
tags: [documentation]
---

# Changelog - Modulo Xot

Tutte le modifiche significative al modulo Xot saranno documentate in questo file.

## [2025-06-04] - Sessione Fix Critica

### Fixed
- **HasXotTable.php**: Risolti if duplicati (3x) e array malformati da merge conflict
  - Dettagli: [bugfix-hasxottable-duplicate-if.md](./bugfix-hasxottable-duplicate-if.md)

- **XotBaseChartWidget.php**: Rimossi metodi duplicati e chiusure classe multiple
  - Causa: Conflitto Git risolto automaticamente con residui

- **Script git conflicts v6.sh**: Corretti 3 bug critici (P0+P1)
  - Cleanup file temporanei (P0)
  - Ottimizzazione stat command (P1)
  - Cattura exit code robusta (P1)
  - Versione: 6.0 → 6.1

### Added
- Documentazione [syntax-errors-mass-fix.md](./syntax-errors-mass-fix.md)
- Pattern identificato: "Triplice Mostro del Merge"
- Analisi critica script bash con dialettica interna

### Documentation
- Aggiornato [git-conflict-resolution-guide.md](../../../bashscripts/docs/git-conflict-resolution-guide.md) v1.0 → v2.0
  - +1400 righe analisi filosofica e tecnica
  - Storia evolutiva script (4 generazioni)
  - 7 bug identificati con priorità
  - Processo decisionale consapevole

---

## Convenzioni Changelog

- Date in formato `[YYYY-MM-DD]`
- Categorie: Added, Changed, Deprecated, Removed, Fixed, Security
- Link relativi ai documenti di dettaglio
- Focus su COSA è cambiato e PERCHÉ


---

## Fonte: `docs/README.md`

---
title: "Xot — documentazione"
qmd: "xot readme indice documentazione XotBase asset symlink bmad wiki"
type: index
status: active
module: Xot
created: 2026-10-08
updated: 2026-12-22
tags: [documentation, index, xot]
issues:
  - "https://github.com/laraxot/base_quaeris_fila5/issues/174"
discussions:
  - "https://github.com/laraxot/base_quaeris_fila5/discussions/175"
---

# Xot — documentazione

Xot è il modulo fondazionale Laraxot: tutti gli altri moduli estendono le sue classi
`XotBase*` (resource, pagine, tabelle, policy, service provider), leggono la
configurazione da `XotData` e risolvono gli asset con `AssetAction`. È la sede
canonica delle decisioni architetturali, delle regole e delle storie BMAD del
modulo, e l'**indice canonico** della cartella `docs/` (`00-index.md` rimanda qui).

## Da dove partire

- [Contratto delle classi XotBase](contracts-01.md) — cosa Xot garantisce a chi lo estende.
- [Glossario](domain-04.md) — termini del modulo e dove stanno nel codice.
- [Architettura](architecture/) — XotBase, struttura dei moduli, regole Laraxot.
- [Standard](standards/) — naming, namespace, coding standard.
- [Indice](domain-01.md) — mappa di questa cartella.
- [Harness per agenti](domain-01.md) — perché ogni modulo e tema ha `docs/adr/` e `docs/contracts/`, guard, lezioni.
- [ADR di Xot](decisions-02.md) · [Contratti di Xot](contracts-01.md) · [Regola ADR e contratti](domain-04.md).

## Asset, symlink e temi

- [Asset pubblici via symlink](domain-05.md) — `public_html/assets/<modulo>`
  e `public_html/themes/<Tema>` sono symlink relativi; `AssetAction` restituisce solo l'URL, non copia.
- [Workflow asset dei temi](domain-05.md) — `npm run build` scrive direttamente nella
  `public/` del tema; non esiste più `npm run copy`.
- [Comandi `xot:module-link` / `xot:theme-link`](domain-07.md#xot-asset-links-5aa6fc089a) — creano o
  riparano i symlink.
- [Regola symlink dei temi](domain-12.md).

## Filament

- [Hub del pannello principale `/admin`](domain-04.md): una scheda per pannello di modulo, nomi da `<modulo>::module.*`.
- [XotBasePage, form e vista generica](domain-04.md).

## Qualità, test, PHPStan

- [PHPStan](../../../../docs/wiki/concepts/phpstan-toolchain-integrity.md) — perimetro dei controlli e [checkpoint condiviso](../../../../docs/stories/phpstan-toolchain-verification.story.md).
- [Esecuzione dei test](../../../../docs/rules/eseguire-i-test-rule.md) — verificare prima che tutte le connessioni usino database `*_test` isolati con dati sintetici.
- [Analisi qualità](quality-analysis/).
- [Standard di qualità del codice](domain-01.md).
- [Migrazioni e protezione dei dati nei test](decisions-01.md).

## BMAD, ECC e storie

- [Indice BMAD](product-stories-01.md) — audit, piano di miglioramento, epiche, storie in `stories/` (ADR 0059).
- [Indice ECC](domain-04.md) — gate di verifica.
- [Storie operative](stories/) — tra cui [audit qualità](product-stories-01.md).
- [Decision log](domain-01.md).

## Wiki (second brain)

- [Istruzioni per la wiki](domain-05.md) e [concetti](wiki/concepts/).

## Fuori dal modulo

- [Indice generale del progetto](../../../../docs/index.md)

Le directory storiche o duplicate (`consolidated/`, `parcheggio/`, `-integration/`, …) vengono
classificate progressivamente; non sono fonte canonica e non vengono cancellate automaticamente.


---

## Fonte: `docs/actions-and-contracts.md`

---
title: "Actions, Data objects e Behavioral Contract"
type: rule
status: active
module: Xot
qmd: "format number locale kilograms percentage FormatNumberAction queueable action spatie execute contract behavioral @contract Get Resolve Datas MetatagData getFilamentColors filament_primary GetViewByModelClassAction DiffAssocRecursiveAction cast actions no services"
updated: 2026-11-25
---

# Actions, Data objects e Behavioral Contract

## Regola

La logica di business nuova sta in **Spatie Queueable Actions** (`Modules/<M>/app/Actions/**`, `use Spatie\QueueableAction\QueueableAction`, metodo `execute()`), non in
`app/Services`, non in classi `*Service`, non nei controller, non in Blade/Livewire ([ADR 0001](decisions-01.md); i job di framework non si
duplicano: [ADR 0002](decisions-01.md)). Un'Action = un'operazione = un file: contratto, test e docblock `@contract` hanno un solo bersaglio.
Non si crea un'Action che fa solo da proxy a una relazione Eloquent gia' presente sul modello.

Guardie: `tests/Unit/Architecture/NoServicesTest.php`, `NoJobsTest.php` e la regola `services` di `tests/Arch/ArchitectureTest.php`.

## Nomi

Le Action di lettura/derivazione si chiamano `Get*` (`GetViewByModelClassAction`, `GetTransKeyAction`, `GetModelByModelTypeAction`), **mai `Resolve*`**
([ADR 0016](decisions-01.md)). Quelle di conversione sicura stanno in `Actions/Cast`: `SafeStringCastAction`, `SafeNullableStringCastAction`,
`SafeIntCastAction`, `SafeFloatCastAction`, `SafeBooleanCastAction`, `SafeArrayCastAction`, `SafeArrayByModelCastAction`, `SafeObjectCastAction`,
`SafeEloquentCastAction`, `SafeAttributeCastAction`: sostituiscono i cast nudi da `mixed` (vedi [code-quality-2.md](code-quality-2.md)).
In Xot restano solo Action trasversali al framework: l'Action di dominio sta nel modulo del dominio.

**Numeri per le persone:** `Actions/Number/FormatNumberAction` e' l'unico percorso per formattare numeri in testi, messaggi e viste, sempre nella lingua
corrente (`app()->getLocale()`; `Number::format()` senza `locale` usa `en`). Regola dei decimali: al massimo N cifre, zeri finali tolti
(`60000.000` → «60.000», `12.5` → «12,5»). `kilograms()` per i pesi (`KG_MAX_DECIMALS` = 3, il grammo; `0` per totali e limiti dei riepiloghi),
`percentage()` per le percentuali (un decimale, simbolo secondo la lingua: «17,6%» / «17.6%»). Nelle colonne e nelle voci Filament la stessa regola e'
`->numeric(maxDecimalPlaces: FormatNumberAction::KG_MAX_DECIMALS)`, mai `->numeric(3)` (tre decimali fissi: «60.000,000») ne' `number_format()` con
separatori scritti a mano.

## Data object

Gli oggetti dati estendono `Spatie\LaravelData\Data`, si chiamano `*Data` e vivono in **`app/Datas`** (plurale, come `Actions`, `Models`, `Enums`); vietate le cartelle
`Data`, `DTO`, `DTOs`, `Dto`, `DataObjects`, `DataTransferObjects`. Esempio: `Modules\Xot\Datas\MetatagData` (titolo, sitename, descrizioni, keywords, ... della pagina).
Guardia: `tests/Unit/Architecture/DatasFolderConventionTest.php`.

## Behavioral Contract

Le Action che trattano dati personali o chiamano servizi esterni hanno un **contratto comportamentale** in `docs/contracts/<nome-action-kebab>.md` del proprio modulo o tema.

- Frontmatter con `action: <FQCN>` (es. `Modules\Geo\Actions\Osm\X`).
- Sezioni H2 **in quest'ordine**: `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`.
- Il docblock dell'Action contiene `@contract docs/contracts/<file>.md` (e, per il lettore, `@see` alla stessa pagina).
- Modulo o tema hanno `docs/contracts/README.md` (formato) e `docs/adr/README.md` (perche' delle scelte).
- Un contratto citato da un docblock o letto da un test resta un file al suo percorso: non si fonde ne' si sposta.

Guardie: `tests/Unit/Docs/ActionContractsAreCompleteTest.php` (sezioni, `action:`, riferimento nel docblock; `actionContractRequired()` e' il punto di estensione per il
progetto ospite), `tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` (README in `contracts/` e `adr/` di ogni pacchetto). Governance:
[ADR 0012](decisions-01.md), formato del riferimento: [ADR 0011](decisions-01.md).

## Risoluzione delle view per modello

`GetViewByModelClassAction::execute(string $model_class, string $suffix)` restituisce `{modulo}::{modello_snake}{suffisso}` (es. `progressioni::scheda.index.pdf`).
Se il modulo del modello non ha la view, la cerca nei moduli delle classi antenate con lo stesso nome di modello (una foglia eredita le view della piattaforma finche'
non le personalizza); se non ne trova nessuna lancia un'eccezione che elenca tutte le view provate. Il docblock cita `docs/contracts/get-view-by-model-class-action.md`: il contratto esiste nell'archivio
[`archive/docs-legacy/contracts/get-view-by-model-class-action.md`](../archive/docs-legacy/contracts/get-view-by-model-class-action.md)
(gli stub per-Action sono archiviati per il tetto di 100 file `.md` in `docs/`, issue #151).

Perche' ripiega sulle classi antenate: il modello di una foglia estende la Base della piattaforma (`Progressioni\Models\Scheda` => `Ptv\Models\BaseScheda`): quando mancava
la view nel modulo della foglia (`progressioni::scheda.index.pdf`) l'export andava in `Exception: view [...] not Exists`, costringendo ogni modulo a copiare il template.
Il resolver prova la view nel modulo del modello e poi in quelli degli antenati **con lo stesso nome di modello** (`ptv::scheda.index.pdf`): chi ha una view propria la usa
ancora (passo 1), gli altri ereditano finche' non personalizzano. Vale per tutti i chiamanti, cioe' `ExportPdfAction` (header di ogni lista) e `PdfByModelAction`. Scartata la
copia del template nella foglia: sarebbe l'ennesima copia dello stesso file.

## `MetatagData` e i colori dei pannelli Filament

`MetatagData::getFilamentColors()` e' la palette dei pannelli: parte da `PaDesignColorsAction::filamentPalette()` (verde PA come `primary`, blu istituzionale come `info`,
`danger`/`gray`/`success`/`warning` standard; i due hex stanno in `PaDesignColorEnum`). Un progetto con un proprio marchio cambia solo il colore primario con la chiave
`filament_primary` di `config/local/<tenant>/metatag.php`, senza toccare la palette PA: un nome di palette Tailwind (`'red'`, consigliato: tonalita' calibrate per il contrasto dei
pulsanti), un esadecimale `'#dc2626'` oppure la palette completa `[50 => ..., 950 => ...]` (tutti gli 11 shade); un valore che non e' nessuno dei tre viene ignorato e resta la palette PA.
La palette completa serve quando il colore del marchio deve essere proprio lo shade 600 dei pulsanti: un esadecimale genera una scala a luminosita' fissa
(lo shade 600 non e' il colore dato) e, se il bianco non raggiunge il contrasto AA sul 600, Filament ripiega su un pulsante chiaro con testo scuro.
Esempio: `config/local/roosko/metatag.php`, teal con `#0f766e` sul 600. Lo stesso marchio colora il banner dei cookie (Gdpr `GetCookieBannerColorsAction`). La usano `ApplyMetatagToPanelAction`, il
`FrontPanelProvider` di Cms e le opzioni di `MetatagPage`. Esempio in questo progetto: `config/local/laravelpizza/metatag.php` ha `'filament_primary' => 'red'` (il rosso del
marchio, come il sito).

## `DiffAssocRecursiveAction`: due classi con lo stesso nome

- `Modules\Xot\Actions\Utilities\DiffAssocRecursiveAction` e' la differenza ricorsiva chiave per chiave: le voci di `$array1` assenti o diverse (confronto stretto `!==`) in
  `$array2`, scendendo nei sotto-array.
- `Modules\Xot\Actions\Arr\DiffAssocRecursiveAction` fa un'altra cosa, nonostante il nome: confronta **righe**. `fixType()` richiede che ogni voce di primo livello sia un array (altrimenti
  lancia) e converte i valori numerici in numeri; `execute()` restituisce, con le chiavi di `$arr_1`, le righe di `$arr_1` che non compaiono come riga in `$arr_2` (`in_array` con
  confronto lasco, indipendente dalle chiavi di `$arr_2`), quindi `'1'` e `1` sono uguali. E' un calcolo puro, senza effetti collaterali: per la regola di questa pagina non ha
  bisogno di `@contract`. In `app/` non ha chiamanti (solo test: `tests/Unit/Actions/Arr/DiffAssocRecursiveActionTest.php`). Il modulo Sigma (assente da questo progetto)
  ha un contratto con lo stesso nome, ma descrive la classe di Sigma: non va usato come documentazione di questa.

## Decisioni collegate

- [adr/0001-actions-over-services.md](decisions-01.md), [adr/0002-queueable-actions-over-framework-jobs.md](decisions-01.md)
- [adr/0016-action-names-get-not-resolve.md](decisions-01.md)
- [adr/0011-contract-docblock-reference.md](decisions-01.md), [adr/0012-behavioral-contract-governance.md](decisions-01.md)


---

## Fonte: `docs/code-quality.md`

---
title: "Qualità del codice Xot"
type: note
tags: [code-quality, phpstan, pest, pint]
created: 2026-09-26
updated: 2026-12-22
qmd: "qualità codice Xot PHPStan max senza baseline Pint Pest strict_types"
issues: []
discussions: []
status: active
related:
  - ../../../../docs/wiki/concepts/ai-semantics-code-quality.md
  - glossary.md
---

# Qualità del codice

Il canone trasversale è [Semantica AI e qualità del codice](../../../../docs/wiki/concepts/ai-semantics-code-quality.md). Questa pagina dice solo i gate di questo repo.

- Ogni file PHP di produzione dichiara `declare(strict_types=1);`.
- PHPStan gira a livello **max** su `Modules/`, senza baseline. Gli errori si correggono.
- Ogni `@phpstan-ignore` ha una motivazione in linea (`reportIgnoresWithoutComments`).
- Pint decide lo stile.
- Pest è il gate di comportamento. Le guardie di naming stanno in `tests/Unit/Actions/NoResolveActionNamingTest.php` e `tests/Unit/Architecture/AiSemanticGuardsTest.php`.
- La logica applicativa sta in una Queueable Action, non in un Service. Vedi [ADR 0001](decisions-01.md).

Comandi, da `laravel/`:

```bash
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Xot
./vendor/bin/pint --test
./vendor/bin/pest Modules/Xot/tests/Unit/Actions/NoResolveActionNamingTest.php
```


---

## Fonte: `docs/concepts/agent-harness-guide.md`

---
title: "Harness per agenti AI — perché, come si usa, come si mantiene"
type: concept
module: Xot
tags: [harness, agenti, adr, contracts, guard, bmad, second-brain, ecc]
created: 2026-11-24
updated: 2026-11-24
qmd: "harness engineering agenti perche come usare adr contracts invarianti guard lessons bmad second brain ecc laravelday gallea openai fowler anthropic"
related:
  - ../adr/agent-harness.md
  - ../rules/action-behavioral-contract.md
  - ../../../../../.harness/memory/lessons.md
---

# Harness per agenti AI

**Agente = modello + harness.** Il modello è lo stesso per tutti; l'harness è tutto quello che gli sta intorno e decide se
il risultato è *plausibile* (compila, i test che si è scritto da solo passano, il riassunto convince) o *corretto*
(rispetta invarianti scritte, con evidenza prodotta dal sistema). Se un'invariante non è scritta, la domanda «è corretto?»
non ha risposta: quel buco è il pezzo di harness che manca.

Fonti: workshop [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop) (R. Gallea);
[OpenAI — Harness engineering](https://openai.com/index/harness-engineering/);
[B. Böckeler — Harness engineering](https://martinfowler.com/articles/harness-engineering.html);
[Anthropic — Effective harnesses for long-running agents](https://www.anthropic.com/engineering/effective-harnesses-for-long-running-agents).

## Perché

1. **Un agente copia il codice più vicino, difetti compresi.** Nel workshop l'agente deve aggiungere i rimborsi parziali e
   copia `RefundService`: autorizzazione nel posto sbagliato, niente transazione, migrazione distruttiva, «fatto» senza test.
   Qui i vicini pericolosi sono i Services legacy di AI/Geo/Job, i pattern Filament non XotBase, le migrazioni vecchie.
2. **Quello che l'agente non vede nel contesto non esiste** (OpenAI). Una regola in una chat, in una memoria privata o in
   una wiki di 4.000 file non letta, per lui non c'è.
3. **Le guide da sole non verificano, i sensori da soli ripetono gli errori** (Böckeler): servono *guide* (ADR, contratti,
   AGENTS.md: prima di agire) e *sensori* (test, arch, PHPStan, guard: dopo o durante), e i sensori computazionali battono
   quelli inferenziali (un LLM che giudica).
4. **Ogni pezzo deve rispondere a «quale fallimento impedisce?»** e avere una condizione di rimozione, altrimenti
   l'harness diventa burocrazia ([lessons](../../../../../.harness/memory/lessons.md)).
5. **Il lavoro dell'umano è governare l'harness**, non correggere a mano l'output: quando un errore si ripete, la
   correzione giusta è una regola eseguibile, non un altro prompt.

## I pezzi, nella nostra struttura

| Livello | Domanda | Pezzo qui |
|---|---|---|
| L1 Task delimitato | cosa devo fare, cosa non devo toccare, come provo che è fatto? | story BMAD nel `docs/stories/` del modulo/tema owner (criteri, file, comandi di verifica) |
| L2 Ambiente leggibile | dove sta cosa, perché ha questa forma, cosa promette? | `AGENTS.md` (mappa) → `docs/adr/` + `docs/contracts/` del pacchetto → wiki via QMD |
| L3 Azioni controllate | cosa non devo poter fare mai? | `.harness/bin/guard` (segreti, migrazioni distruttive, DB azzerato, git all'indietro) |
| L4 Esecuzione durevole | dove riprendo dopo un riavvio? | story BMAD (stato, claim, write-back), lock `bashscripts/lock`, second brain |
| L5 Evidenza | come provo che è corretto? | Pest per group di invariante, `arch()`, PHPStan max, test-sensore dei docs |
| L6 Apprendimento | come non ripeto l'errore? | `.harness/memory/lessons.md` → regola del guard / test / ADR; `trace.jsonl` |

## Come si usa (ogni task)

1. **Prima di toccare un pacchetto**: leggi `docs/adr/README.md` e `docs/contracts/README.md` del modulo o tema owner.
   Sono corti per costruzione e indicizzano tutto.
2. **Prima di chiamare, modificare o imitare un'Action con effetti collaterali**: leggi il suo contratto (`@contract` nel
   docblock). «Non fa» ti dice cosa non aggiungere; le invarianti ti dicono cosa non rompere.
3. **Se devi scegliere tra due forme di codice**: cerca l'ADR. Se non c'è e la scelta è difficile da invertire,
   sorprendente o un vero trade-off, scrivilo (stesso commit del codice).
4. **Se cambi un comportamento**: aggiorna il contratto nello stesso commit; se l'invariante ha un group, lancia
   `vendor/bin/pest Modules/<M>/tests --group=<ID>`; se è `—`, valuta di scrivere il test e dichiarare il group.
5. **Prima di dire «fatto»**: `cd laravel && composer harness:check` (sensori ADR/contratti/guard), i test del pacchetto, PHPStan sul pacchetto; scrivi esito ed exit code
   nella story BMAD (evidenza [D], non affermazione [A]).
6. **Se il guard ti blocca**: leggi il messaggio, fa' quello che dice invece; se pensi che serva davvero, fermati con
   `[ATTESA-UMANO]: <domanda>`. Non aggirarlo con un comando composto.
7. **Se scopri un fallimento nuovo e ricorrente**: aggiungi una lezione e il pezzo che la impedisce (regola del guard con
   `// lesson: L-NNN` e un caso in `GuardTest`, oppure un test, oppure un ADR).

## Conflitti: dove il codice esistente non è il modello

Regola generale (dal workshop): **il codice nuovo segue la convenzione dichiarata anche se il legacy è in produzione.**
Divergenze misurate il 2026-11-24:

| ID | Dove | Divergenza | Per il codice nuovo |
|---|---|---|---|
| C1 | `Modules/AI/app/Services`, `Modules/Geo/app/Services`, `Modules/Job/app/Services` | logica in Services | Action QueueableAction ([ADR](decisions-01.md)); debito in `tests/Arch/debt.php` |
| C2 | 113 file di codice in 14 moduli, soprattutto User (28), Notify (21), Xot (17) (`ModuleCodeIsProjectAgnosticTest`) | il codice di un modulo condiviso nomina il progetto ospite | niente nomi di progetto: config, tenant, `XotData` |
| C3 | docs dei moduli (4.094 occorrenze contro un tetto di 1.261, `ModuleDocsAreProjectAgnosticTest`) | i docs nominano il progetto ospite | descrivi il ruolo, non l'installazione |
| C4 | contratti con invarianti a group `—` | promessa scritta ma non provata | chi tocca l'Action scrive il test del group |

## BMAD, ECC, second brain: chi fa cosa

- **BMAD** è il ciclo del lavoro: scopo → criteri verificabili → implementazione → verifica → write-back nella story.
  Le decisioni nate in una story che sono difficili da invertire diventano ADR del pacchetto; le promesse di un'Action
  diventano contratto. La story *rimanda* ad ADR e contratti, non li ricopia.
- **ECC** (Everything Claude Code) fornisce skill e hook generici: se ne usa una sola pertinente (es. `verification-loop`),
  mai quelle in conflitto con le regole del progetto (`laravel-patterns` prescrive Services: vietato qui).
- **Second brain** (wiki + QMD): la conoscenza trasversale e riusabile; ADR e contratti hanno `qmd:` nella frontmatter
  così una ricerca li trova. La wiki *rimanda* al canon nel pacchetto owner, non lo duplica.

## Come si mantiene (anti-decadimento)

- Un contratto che non corrisponde più al codice è peggio di nessun contratto: si aggiorna nello stesso commit.
- Un ADR superato non si cancella: `status: superseded` + `superseded_by:` e un ADR nuovo.
- Ogni lezione ha una condizione di rimozione; ogni tanto si rilegge `trace.jsonl`: una regola che non scatta mai da mesi
  si discute.
- Gli indici README li controlla il test: un file non elencato fa fallire la suite.


---

## Fonte: `docs/database-restore-command.md`

---
title: "database:restore — ripristinare una connessione da un archivio di backup"
type: guide
status: active
created: 2026-12-15
updated: 2026-12-15
module: Xot
issues:
  - https://github.com/laraxot/module_quaeris_fila5/issues/169
  - https://github.com/laraxot/module_quaeris_fila5/issues/73
related:
  - ../../../../docs/audit/runbook-dr.md
  - ../app/Console/Commands/DatabaseRestoreCommand.php
  - ../app/Actions/Backup/InspectBackupArchiveAction.php
  - ../app/Actions/Backup/VerifyBackupDumpAction.php
qmd: "database:restore ripristino backup zip db-dumps gzip CRC32 trailer produzione conferma --force --dry-run mysql defaults-extra-file"
---

# `database:restore`

Ripristina **una** connessione MySQL da un archivio prodotto da `backup:run`
(`spatie/laravel-backup`). La procedura completa di disaster recovery, con gli altri scenari,
resta in [`docs/audit/runbook-dr.md`](../../../../docs/audit/runbook-dr.md): questa pagina
descrive solo il comando.

## Uso

```bash
# Che cosa contiene l'archivio, senza scrivere niente:
php artisan database:restore ./archivio.zip --connection=mysql --dry-run

# Ripristino (una connessione per volta):
php artisan database:restore ./archivio.zip --connection=mysql
```

| Opzione | A che serve |
|---|---|
| `--connection=` | la connessione da ripristinare; di difetto quella di default |
| `--dump=` | la voce dello zip, quando il nome della connessione non basta a sceglierne una sola |
| `--password=` | la password dell'archivio; di difetto `BACKUP_ARCHIVE_PASSWORD` |
| `--dry-run` | verifica e dice che cosa farebbe, senza scrivere |
| `--force` | obbligatoria in produzione, **insieme** alla conferma scritta |

## Che cosa verifica, e che cosa no

Prima di scrivere:

1. `InspectBackupArchiveAction` apre lo zip in sola lettura, elenca le voci sotto `db-dumps/`,
   apre ogni dump con la password e ne riconosce la firma (gzip o SQL in chiaro). Un archivio
   senza dump, con un dump vuoto o che non si decifra non arriva al passo successivo.
2. `VerifyBackupDumpAction` rilegge il dump **estratto** per intero. Per un gzip confronta i byte
   decompressi e il CRC32 con i due numeri che gzip scrive negli ultimi otto byte del file.

Il secondo passo esiste perché il flusso `compress.zlib://`, da solo, **non segnala un file
troncato**: restituisce quello che riesce a decomprimere e finisce senza errore (misurato:
70.977 byte su 130.000 attesi, `fread` mai falsa). Chi si fidasse della sola lettura
ripristinerebbe mezzo database credendo di averlo ripristinato tutto.

Un dump **in chiaro** non porta con sé niente da confrontare: di quello si verifica solo che
abbia byte, e il comando non pretende di più.

Non verificato, e va saputo: che il contenuto del dump sia *coerente* (uno schema vecchio resta
uno schema vecchio), e che l'archivio sia quello giusto. Lo dice `backup:list`, non questo
comando.

## Perché in produzione serve una conferma scritta

In produzione il comando pretende `--force` **e** il nome del database digitato alla richiesta di
conferma. Senza terminale — cron, CI, uno script — la domanda non riceve risposta e il comando
esce senza aver scritto: un ripristino non deve mai partire da solo.

## Credenziali

Il comando non mette mai utente e password nella riga di comando: li scrive in un file di opzioni
MySQL dentro una cartella temporanea creata a `0700`, che cancella alla fine. Su `ps` la riga di
comando la legge chiunque; è il debito noto del percorso legacy `database:backup`, e qui non si
ripete.

## Dopo il ripristino

Il comando stampa quanto è durato. Quel numero va registrato, con l'esito, in
[`docs/audit/dr-test-log.md`](../../../../docs/audit/dr-test-log.md): è l'evidenza che REQ-35
chiede, e l'unico modo di sapere se l'RTO di 12 ore lavorative è sostenibile invece di dichiararlo.

## Prove

- `tests/Unit/Backup/InspectBackupArchiveActionTest.php`
- `tests/Unit/Backup/VerifyBackupDumpActionTest.php`


---

## Fonte: `docs/decision-log.md`

---
created: 2026-10-07
updated: 2026-12-16
qmd: "xot decision log md"
type: decision-log
title: "Decision Log — Xot"
links: {github_issue: #XXX, discussion: #XXX}
---
# Decision Log — Xot

## Decisions

### 2026-12-16: `composer update -W` installa laravel/framework 13.48.0
- **Choose**: tenere il `conflict` su `13.47.0` e accettare la 13.48.0 portata da `composer update -W` (75 update, 0 rimozioni).
- **Because**: in 13.48.0 `RouteCacheCommand::buildRouteCacheFile(RouteCollection $routes)` torna alla firma che mcamara 2.4.2 ridefinisce. `package:discover` e `filament:upgrade` sono partiti. La 13.47.0 resta esclusa.
- **Verifica**: confronto delle due firme nel vendor dopo l'update; `InstalledVendorSatisfiesXotConstraintsTest`.

### 2026-12-15: `laravel/framework` 13.47.0 escluso con `conflict`
- **Choose**: `"conflict": {"laravel/framework": "13.47.0"}` in `Modules/Xot/composer.json`, con il merge-plugin che lo porta nella root.
- **Over**: abbassare il vincolo in `require`; `composer update --with` una sola volta; una patch in vendor a `mcamara/laravel-localization`; aspettare la correzione a monte.
- **Because**: la 13.47.0 (laravel/framework#62857) allarga il tipo di `RouteCacheCommand::buildRouteCacheFile()`. Il comando di mcamara 2.4.2 (modulo Lang) lo ridefinisce col tipo vecchio, quindi ogni `php artisan` muore in errore fatale, compresi Pest e PHPStan. Il `conflict` esclude solo quella versione, sopravvive a `composer update -W` e lascia passare la prossima release. La 13.46.0 non ha advisory noti.
- **Togliere quando**: una release di Laravel contiene laravel/framework#62967, oppure mcamara pubblica la firma nuova.
- **Verifica**: il dry-run mostra `v13.47.0 => v13.46.0`; la guardia `InstalledVendorSatisfiesXotConstraintsTest` controlla anche `conflict`. Story: [0240](product-stories-04.md).

### 2026-11-24: Vietato `require` di `Modules/Xot/routes/empty.php`
- **Choose**: stub locale minimo in `routes/web.php` / `routes/api.php` quando non ci sono rotte; ADR `docs/adr/no-shared-empty-route-file.md`.
- **Over**: file condiviso `empty.php` in Xot, oppure omettere i file routes.
- **Because**: `empty.php` non esisteva; il require era coupling a zero comportamento e residuo di merge conflict (UI/Lang/Cms). `XotBaseRouteServiceProvider` già fa `Route::group` sul file del modulo.
- **Verifica**: `rg "Xot/routes/empty" laravel/Modules` vuoto; test `NoSharedEmptyRouteFileTest`.

### 2026-10-08: Riallineamento dell'intero modulo all'ultimo commit buono `cadb1578e`
- **Choose**: Confronto a tre vie dell'intero modulo (app, config, routes, resources, lang, database, tests) con `cadb1578e` (06/10 18:00, commit irraggiungibile: la linea buona di Xot e' stata sostituita dal re-import senza genitori `2dc9faf42` del 07/10 13:11). Tra il 06/10 18:00 e il re-import non ci sono altri commit su Xot.
- **Over**: Lo stato del monorepo al 06/10 (`51570adf3`), usato stamattina per i primi 8 file: coincide con `cadb1578e` su tutti i 1771 file in comune, ma non traccia 94 file (immagini, `.old`, `.bak`, alcuni `.php`).
- **Because**: Ogni contenuto sovrascritto o eliminato e' stato verificato come gia' esistente prima del 06/10 18:00, contando anche i 1092 commit irraggiungibili (313 + 221 su 534).
  - 313 toccati solo dal re-import: contenuto da `cadb1578e`. Tra questi `XotBaseRouteServiceProvider`, che nella copia vecchia aveva `mapWebRoutes()`/`mapApiRoutes()` disattivati ("using Folio + Volt"): nessun modulo caricava piu' `routes/web.php` e `routes/api.php` (in locale `Route [<nome progetto>.dashboard-v3.pdf-snapshots.start] not defined`, rotte `socialite.*` mancanti nei test User).
  - 8 tolti dal re-import e ripristinati: `tests/pest.php` (minuscolo, non caricato da Pest) e `tests/graphify-out/*` (oggi ignorati dal `.gitignore`).
  - 221 aggiunti solo dal re-import: eliminati. 218 nella cartella annidata `lang/lang`; `app/Actions/ContextCompressor.php`, che dichiarava la stessa classe `ContextCompressorAction` di `ContextCompressorAction.php`; i probe `app/Phpstan/TraitProbes.php` e `tests/Fixtures/Traits/HasCustomModelLabelProbes.php`.
  - Lavoro di Marco dell'08/10 `bea6f0b31` (story `2026-10-08-services-to-actions-xot-{artisan,route,small}`, `phpstan-xot-app-regressions`, `phpstan-xot-tests-without-assertions`): mantenuto. Restano eliminati 54 file (`Services/Artisan`, `Services/Translators`, `Services/Trend`, 11 action Artisan sostituite da `HandleArtisanActRequestAction` + `ArtisanActEnum`), restano i 9 file nuovi, 45 file uniti a tre vie senza conflitti.
  - `HasRecursiveRelationshipsContract` e `AssetAction`: tenuta la versione del commit di stamattina (tipi solo nel `@return` per la compatibilita' con Cms).
- **Effetto su altri moduli**: l'API buona di `XotBaseViewRecord` non ha `getInfolistSchema()`; tre pagine di Geo ancora alla copia del 28/09 lo ridefinivano con `#[\Override]` e l'app non partiva. Riportate alla linea buona di Geo (vedi decision-log Geo).
- **Verifica**: `php -l` pulito, nessun marcatore di conflitto; `php artisan about` si avvia; `route:list` torna a registrare le rotte dei moduli; PHPStan su `Modules` senza errori in Xot e nessun errore nuovo negli altri moduli. Pest prima/dopo a 10 blocchi, confronto JUnit: 0 peggiorati, 11 test nuovi passano. La maggior parte dei test Xot fallisce in entrambi gli stati per il bootstrap del modulo dalla root.

### 2026-10-08: Ripristino file regrediti e contratto HasRecursiveRelationships compatibile con Cms
- **Choose**: Ripristinare dallo stato del monorepo al 06/10 `TypedHasRecursiveRelationships`, `BaseTreeModel`, `XotBaseTreeModel`, `HasRecursiveRelationshipsContract`, `Actions/File/AssetAction` (tornano `isUpToDate()`/`copyAtomically()`; **superato il 2026-11-17**: `AssetAction` non copia più, vedi [public-html-symlink-assets](domain-05.md)), le tabelle `LogsTable` ed `ExtrasTable`, `resources/svg/files/xlsx.svg`. Nel contratto, tipi di ritorno solo nel `@return` (non nativi) sui 12 metodi che il trait vendor `HasRecursiveRelationships` dichiara senza tipo.
- **Over**: Contratto del 06/10 così com'era (con tipi nativi), oppure contratto del sotto-repo senza la riscrittura del 06/10.
- **Because**: Il commit `2dc9faf42` (07/10 13:11, senza genitori, 9633 file) aveva riportato i modelli ad albero alla versione di marzo 2026. La riscrittura del 06/10 (trait Typed, contratto tipizzato) esisteva solo nel monorepo e in commit locali di Xot oggi irraggiungibili (06/10 15:14-18:00). Nel frattempo Cms (`9d61081b`, 06/10 18:48) è passato al trait vendor: con i tipi nativi nel contratto il caricamento di `Cms\Models\Menu` era un errore fatale. Scelta dell'utente: tenere entrambi i lavori; PHPStan legge il `@return`, il trait Typed resta covariante.
- **Verifica**: `php -l`; i cinque modelli ad albero (Cms, Xot, Limesurvey) si caricano; PHPStan su `Modules` senza errori in Xot; test prima/dopo identici.
## Open Questions



---

## Fonte: `docs/digests/aliases-removed.md`

---
created: 2026-11-30
updated: 2026-12-16
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 17 stub alias/superseded (consolidamento docs, lato `dev`):

- `bashscripts/docs/source/docs/filament-version.md`
- `stories/0230-auditcoverage-guard-hardening-24.story.md`
- `stories/0238-gettable-methods-cleanup-independent-verification-29.story.md`
- `stories/0231-git-conflicts-docs-markers-24.story.md`
- `stories/0229-phpstan-analyse-modules-24.story.md`
- `stories/0232-phpstan-merge-parse-recovery-25.story.md`
- `stories/0233-phpstan-modules-24.story.md`
- `bmad/stories/phpstan-zero-errors-modules.story.md`
- `bmad/stories/st-xx-relationx-analysis-2.md`
- `bmad/stories/story-512-test-environment-and-tracker-2.md`
- `brainstorm-testcase-hierarchy-xotbase.md`
- `consolidated/phpstan/phpstan-fixes-gennaio-1.md`
- `consolidated/phpstan/phpstan-fixes-gennaio-batch.md`
- `qa-verification.md`
- `refactor-panelmixin.md`
- `stories/story-xxx-phpstan-zero-error-compliance-bmad-2.md`
- `wiki/architecture-2.md`

Rimossi 9 stub alias/superseded (ADR alias, lato `laraxot/dev`):

- `adr/00010-no-ticket-logic-in-page-slug-middleware.md`
- `adr/00011-contract-docblock-reference.md`
- `adr/0006-no-standalone-livewire-widgets.md`
- `adr/0014-mixed-last-resort.md`
- `adr/0019-architecture-rules-phparkitect.md`
- `adr/0028-mixed-is-last-resort.md`
- `adr/0031-one-model-one-migration.md`
- `adr/0033-pest-over-phpunit.md`
- `adr/0035-queueable-actions-over-jobs.md`


---

## Fonte: `docs/digests/archive-parcheggio.md`

---
updated: 2026-12-16
title: "Digest parcheggio"
type: digest
status: active
qmd: "digest ceiling 100 archive-parcheggio"
---

# Digest parcheggio

Sorgenti fuse da `parcheggio/` (2 file):

- `parcheggio/panelcrud-store-job-storico.md` — StoreJob di PanelCrud, implementazione storica
- `parcheggio/README.md` — File parcheggiati


---

## Fonte: `docs/digests/docs-consolidation.md`

---
title: "Xot documentation consolidation digest — December 2026"
type: digest
status: accepted
created: 2026-12-10
updated: 2026-12-10
module: Xot
qmd: "Xot docs ceiling 100 consolidation completed stories indexes"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/151"
---

# Consolidation record

This digest records completed or superseded Xot story templates, audits, and
redundant nested indexes removed to satisfy the recursive 100-file ceiling.
Contracts and accepted ADRs, including ADR 0045, remain untouched.

The active XotBase, PHPStan, Composer/toolchain, harness, and release stories
remain at their original paths. Removed completed material is recoverable from
Git history; this digest is the current navigation record.
