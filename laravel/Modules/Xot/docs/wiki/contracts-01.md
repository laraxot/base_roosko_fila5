# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/0000-template.md`

---
title: "Behavioral contract template"
type: template
status: proposed
qmd: "0000 template behavioral contract"
---

# `<operation>`

One sentence describing the public operation or boundary. Name the owner and link this file from its docblock with `@contract docs/contracts/<file>.md`.

## Owner

Class, method, interface, middleware, component, or view boundary that owns the behavior.

## Input

Types, required fields, units, ranges, authorization context, and trust-boundary validation.

## Output

Return value, response status, persisted state, and observable result.

## Invariants

Use stable IDs. Each implemented invariant must have a focused test, normally a Pest group with the same ID.

| ID | Rule | Test group |
|---|---|---|
| `MODULE-INV-1` | | `MODULE-INV-1` |

## Side effects

List database writes, transactions, external calls, events, notifications, queues, files, and their order.

## Errors

Exception or response, when it occurs, and the invariant or boundary it protects.

## Non-goals

Explicitly exclude tempting adjacent behavior, especially behavior that belongs to another module or a future task.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti — Xot"
type: index
module: Xot
status: active
tags: [contracts, actions, interfaces]
created: 2026-11-18
updated: 2026-12-08
qmd: "xot contratti indice behavioral contract action invarianti group pest copertura backlog"
---

# Contratti — Xot

Cosa promette la superficie pubblica di questo pacchetto: le classi base `XotBase*` che gli altri moduli estendono,
le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali, e le interfacce (`app/Contracts`).

Xot è la base di tutti i moduli: qui stanno i contratti delle sue Action con effetti collaterali **chiamate dagli
altri moduli** — scrittura di array su file (traduzioni, config dei tenant, model su JSON), esecuzione di comandi
Artisan dal pannello, invio di mail con PDF. Un cambiamento qui si propaga a Lang, Tenant, User, Notify e a tutto ciò
che le usa. Xot è condiviso con altri progetti: i contratti descrivono comportamenti validi per ogni tenant che lo usa,
salvo dove il testo dice il contrario.

**Quando leggerli**: prima di chiamare una di queste Action da un modulo, di cambiarne il comportamento, o di
scrivere un'Action simile (che invece di imitare il codice dovrebbe riusarle).

## Classi base

- [Contratto delle classi XotBase](contracts-01.md) — cosa garantiscono a chi le estende, cosa pretendono in
  cambio, le due trappole note (`registerConfig()` non ricorsiva, `tableUpdate()` che crea la tabella) e come si
  verifica una modifica che le tocca.

## Formato e verifica

Un contratto descrive cosa **promette** un'Action di Xot (input, output, invarianti con ID stabile, effetti collaterali, errori, cosa non fa), senza trasformare ogni metodo interno in un contratto, e distingue il **promesso** dal **dimostrato**: la colonna `Group Pest` contiene l'ID quando esiste un test con `->group('<ID>')`, altrimenti `— (non dimostrato)`.

Ogni file ha frontmatter `type: contract` e `action: "<FQCN>"` e le sei sezioni `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`. Il docblock dell'Action contiene `@see` e il marker machine-readable `@contract docs/contracts/<file>.md`, quello verificato dai test (la frase descrittiva legacy può restare). Contratto, codice e test cambiano nello stesso commit.

Ogni invariante ha un ID stabile nel formato `<OWNER>-<OPERAZIONE>-INV-<N>`; il test usa `->group('<OWNER>-<OPERAZIONE>-INV-<N>')`, così la conferma mirata è `vendor/bin/pest --group=<ID>`. Il template operativo contiene la tabella minima di mapping fra regola, group e test.

Regole e riferimenti: [standard di authoring](contracts-01.md), [regola Action Behavioral Contract](domain-04.md), [ADR 0012 — governance dei contratti](decisions-01.md), [ADR 0011 — riferimento `@contract` nel docblock](decisions-01.md).

Verifica, da `laravel/`:

```bash
vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php   # formato, action esistente, @contract nel docblock
vendor/bin/pest --group=<ID>                                                      # prova una singola invariante (solo quelle dimostrate)
rg -n "group\('<ID>'" Modules/Xot/tests                                          # il test di un'invariante
```

## Dove sono i file dei contratti

Con l'issue #151 gli stub per-Action erano stati spostati in `archive/docs-legacy/contracts/`, per il tetto di 100 file `.md` in `docs/`. Verificato il 2026-12-08: quella cartella non è più nel repository (i testi si recuperano dalla storia Git del modulo). Nelle tabelle sotto, i contratti senza file in `docs/contracts/` compaiono quindi come nome, senza link. In cartella restano i cinque contratti locali `execute-artisan-command-action`, `save-array-action`, `save-json-array-action`, `save-php-array-action` e `send-mail-by-record-action` (i loro docblock `@contract` risolvono a `docs/contracts/` e portano gli ID dimostrati dai group Pest), i due contract di framework, formato, template e standard.

## Stato di copertura

Misurato il 2026-11-26 leggendo i file (Pest non eseguito in questa passata: i test annotati esistono e asseriscono la regola, ma non sono stati lanciati).

| Misura | Valore |
|---|---|
| Contratti di Action con `type: contract` | 236 |
| Invarianti con ID (contratti di Action) | 598 |
| Invarianti dimostrate (esiste un test con `->group(<ID>)`) | 93 |
| Invarianti non dimostrate | 505 |
| Contratti con tutte le invarianti dimostrate | 10 |
| Contratti con almeno una invariante dimostrata, ma non tutte | 54 |
| Contratti con invarianti non dimostrate e un test citato che esiste (letto: prova meno o manca un test) | 96 |
| Contratti con invarianti non dimostrate e nessun test citato | 130 |
| Contract di framework (`type: framework-contract`) | 2, con 6 invarianti, 0 dimostrate |
| Action in `app/Actions` senza `@contract` | 2 (vedi Backlog contract) |

Le invarianti dimostrate sono quelle con un `->group('<ID>')` in un test: 8 già presenti prima (`XOT-ARTISAN-EXEC-INV-1`, `XOT-ARTISAN-EXEC-INV-2`, `XOT-TRANSKEY-INV-1`, `XOT-SAVE-JSON-INV-1`, `XOT-SAVE-PHP-INV-1`, `XOT-SAVE-PHP-INV-2`, `XOT-SAVE-PHP-INV-3`, `XOT-MAIL-RECORD-INV-1`) e 85 aggiunte il 2026-11-26 dopo aver letto il test contro il testo di ciascuna invariante (sezione A del Backlog test). «Dimostrata» vuol dire che esiste un test che asserisce la regola; non vuol dire che il test sia stato eseguito e sia verde.

## Indice dei contratti

Un file per Action, raggruppati per area del namespace `Modules\Xot\…`. Colonne: invarianti totali / dimostrate.

### Actions (20)

| Contratto | INV | Scopo |
|---|---|---|
| `array-action.md` | 3 / 0 | Contenitore di due helper statici su array e intervalli, più un `execute()` vuoto. |
| `config-action.md` | 1 / 0 | Singleton senza comportamento. |
| [execute-artisan-command-action.md](contracts-01.md) | 3 / 2 | Esegue `php artisan <cmd>` solo per comandi identici a una voce della lista chiusa dei consentiti. |
| `execute-composer-dump-autoload-action.md` | 3 / 0 | Esegue `composer dump-autoload` e nient'altro, per rigenerare l'autoloader senza accesso SSH. |
| `generate-pdf-action.md` | 4 / 0 | Genera un PDF da HTML con Html2Pdf, in una delle tre modalità di uscita. |
| `get-model-by-model-type-action.md` | 3 / 1 | Restituisce un modello dal suo tipo morph e, se dato, dal suo id. |
| `get-model-class-by-model-type-action.md` | 2 / 0 | Risolve il FQCN da un tipo morph leggendo `config('morph_map')`. |
| `get-model-type-by-model-action.md` | 1 / 0 | Restituisce il tipo di un modello come nome snake del basename della classe. |
| `get-trans-key-action.md` | 3 / 1 | Deriva la chiave di traduzione `modulo::file` dal FQCN di una classe Filament (`Modules\AI\Filament\Pages\Dashboard` → `ai::dashboard`). La usano `TransFuncTrait`,… |
| `get-view-action.md` | 4 / 0 | Risolve il nome della vista Blade da un file o dal chiamante, con priorità al tema pubblico. |
| `get-view-by-class-action.md` | 2 / 0 | Crea una vista Blade il cui nome deriva dal basename della classe. |
| `html-action.md` | 3 / 0 | Converte HTML in PDF con Html2Pdf, o restituisce l'HTML in modalità debug. |
| `list-main-module-candidates-action.md` | 3 / 1 | Elenca i moduli abilitati che possono essere il modulo principale, cioè quelli con un pannello Filament. |
| `list-supported-locales-action.md` | 2 / 0 | Elenca le lingue supportate con il nome nativo. |
| `module-action.md` | 3 / 0 | Oggetto con nome di modulo mutabile, singleton, che elenca i modelli di un modulo. |
| `pa-design-colors-action.md` | 2 / 0 | Espone i colori del design system PA e la palette Filament corrispondente. |
| `parse-print-page-string-action.md` | 3 / 1 | Converte una stringa di pagine come `1-4,6,7` in un elenco di numeri. |
| `theme-action.md` | 2 / 0 | Gestisce il nome del tema attivo con stato statico del processo. |
| `url-action.md` | 1 / 0 | Verifica se una stringa è un URL sintatticamente valido. |
| `xot-action.md` | 1 / 0 | Contenitore con `getTenantClass()`. |

### Actions/AI/Ollama (2)

| Contratto | INV | Scopo |
|---|---|---|
| `chat-ollama-action.md` | 4 / 0 | Invia un messaggio a un'istanza Ollama tramite `/api/chat` e restituisce testo, ragionamento, token e durate. |
| `generate-ollama-action.md` | 3 / 0 | Genera testo da un prompt tramite `/api/generate` di Ollama. |

### Actions/Arr (6)

| Contratto | INV | Scopo |
|---|---|---|
| `array-to-raw-js-action.md` | 4 / 2 | Converte un array PHP in un letterale JavaScript (oggetto) incapsulato in `RawJs`, pronto per attributi HTML tipo `x-data="..."`. |
| `ensure-keys-action.md` | 4 / 0 | Allinea ogni riga di un dataset alle chiavi attese dallo schema: le chiavi mancanti diventano `null`, quelle presenti sono conservate. |
| `range-intersect-action.md` | 5 / 3 | Calcola l'intersezione tra due intervalli interi `[a0, b0]` e `[a1, b1]` con una catena di rami. |
| [save-array-action.md](contracts-01.md) | 3 / 3 | Punto di ingresso unico per salvare un array su file PHP (default) o JSON, sovrascrivendo; usato da Lang, Tenant e Xot. |
| [save-json-array-action.md](contracts-01.md) | 2 / 1 | Scrive un array come JSON formattato (pretty-print) su file, creando la cartella se manca. |
| [save-php-array-action.md](contracts-01.md) | 3 / 3 | Salva un array come file PHP `return [...]` con `strict_types`, una chiave per riga, senza array annidati inline, rileggibile con `require`. |

### Actions/Artisan (7)

| Contratto | INV | Scopo |
|---|---|---|
| `clear-artisan-debugbar-files-action.md` | 2 / 0 | Cancella i file JSON di Debugbar in `storage/debugbar` e restituisce un messaggio di esito. Sostituisce `ArtisanService::debugbarClear()`. |
| `clear-artisan-error-log-action.md` | 2 / 0 | Cancella i file `.log` in `storage/logs` e restituisce un messaggio di esito. Sostituisce `ArtisanService::errorClear()`. |
| `clear-artisan-session-files-action.md` | 2 / 0 | Cancella i file di sessione su disco in `storage/framework/sessions`. Sostituisce `ArtisanService::sessionClear()`. |
| `handle-artisan-act-request-action.md` | 5 / 2 | Entrypoint unico del parametro legacy `act` (ex `ArtisanService::act()`). Traduce un `ArtisanActEnum` in una o più azioni artisan. |
| `run-artisan-command-action.md` | 3 / 0 | Esegue un singolo comando artisan via facade e restituisce l'output avvolto in `<pre>`, oppure il messaggio dell'eccezione. Sostituisce `ArtisanService::exe()`. |
| `show-artisan-error-log-action.md` | 4 / 0 | Prepara la vista di consultazione dei log in `storage/logs`, con il contenuto del file richiesto e l'elenco degli URL trovati nel log. Sostituisce… |
| `show-artisan-route-list-action.md` | 2 / 0 | Renderizza in HTML l'elenco delle rotte registrate, con la vista `xot::acts.artisan.show_route_list`. Sostituisce `ArtisanService::showRouteList()`. |

### Actions/Blade (1)

| Contratto | INV | Scopo |
|---|---|---|
| `register-blade-components-action.md` | 2 / 0 | Registra nel compilatore Blade i componenti trovati sotto un percorso, con namespace e prefisso. |

### Actions/Cast (10)

| Contratto | INV | Scopo |
|---|---|---|
| `safe-array-by-model-cast-action.md` | 2 / 0 | Converte gli attributi di un modello in array, con fallback attributo per attributo se la conversione fallisce. |
| `safe-array-cast-action.md` | 5 / 4 | Converte un valore `mixed` in array, con default per i casi non gestiti. |
| `safe-attribute-cast-action.md` | 4 / 1 | Legge gli attributi di un modello Eloquent con cast tipati e default. |
| `safe-boolean-cast-action.md` | 3 / 1 | Converte un valore `mixed` in `bool` con default. |
| `safe-eloquent-cast-action.md` | 3 / 2 | Versione Eloquent dei getter tipati, con fallback su un secondo attributo. |
| `safe-float-cast-action.md` | 4 / 1 | Converte un valore `mixed` in `float` con default, con helper per intervallo, precisione, percentuale e valuta. |
| `safe-int-cast-action.md` | 4 / 2 | Converte un valore `mixed` in `int` con default. |
| `safe-nullable-string-cast-action.md` | 2 / 0 | Converte un valore in `?string`: la stringa vuota diventa null. |
| `safe-object-cast-action.md` | 4 / 1 | Legge proprietà di un oggetto generico con controllo `isset` e default; chiama metodi in modo protetto. |
| `safe-string-cast-action.md` | 3 / 2 | Converte un valore `mixed` in `string` senza eccezioni. |

### Actions/Class (1)

| Contratto | INV | Scopo |
|---|---|---|
| `class-get-filename-by-classname-action.md` | 3 / 0 | Ritorna il percorso del file sorgente di una classe. |

### Actions/Classes (1)

| Contratto | INV | Scopo |
|---|---|---|
| `classes-get-filename-by-classname-action.md` | 1 / 0 | Ritorna il percorso del file sorgente di una classe. |

### Actions/Collection (1)

| Contratto | INV | Scopo |
|---|---|---|
| `trans-collection-action.md` | 3 / 2 | Traduce ogni elemento di una collezione tramite una chiave di traduzione, con fallback che sostituisce i punti con underscore. |

### Actions/Composer (1)

| Contratto | INV | Scopo |
|---|---|---|
| `register-runtime-psr4-namespaces-action.md` | 2 / 0 | Registra a runtime i namespace PSR-4 di temi e seeders che restano fuori da `composer.json`. |

### Actions/Config (4)

| Contratto | INV | Scopo |
|---|---|---|
| `get-tenant-config-array-action.md` | 3 / 2 | Legge il file di configurazione del tenant `{name}.php` e restituisce il suo array con sole chiavi stringa. |
| `get-tenant-config-path-action.md` | 1 / 1 | Restituisce il percorso del file di configurazione del tenant aggiungendo `.php` al nome e delegando a `Tenant`. |
| `get-year-options-action.md` | 2 / 1 | Restituisce le opzioni anno per un filtro o select condiviso, secondo il modulo a cui appartiene la classe chiamante. |
| `resolve-module-config-data-action.md` | 3 / 1 | Dalla classe di un modello, Resource o pagina di un modulo, risolve la sua `{Modulo}ConfigData` e ne restituisce un'istanza. |

### Actions/Debug (1)

| Contratto | INV | Scopo |
|---|---|---|
| `measure-action.md` | 3 / 0 | Esegue una closure, misura tempo e memoria, e mostra il risultato come notifica. |

### Actions/Design (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-pa-filament-palette-action.md` | 2 / 0 | Restituisce la palette Filament dei design PA delegando a `PaDesignColorsAction`. |

### Actions/Dummy (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-products-array-dummy-action.md` | 3 / 1 | Scarica prodotti di prova da `dummyjson.com` e ne tiene otto campi. |

### Actions/Export (11)

| Contratto | INV | Scopo |
|---|---|---|
| `export-pdf-by-html-action.md` | 3 / 0 | Converte HTML in PDF, lo salva su disco e restituisce un download, il contenuto o il percorso in base a `$out`. Versione in namespace Export (duplicata da… |
| `export-xls-by-collection.md` | 3 / 0 | Esporta una collezione di record o di array in un file Excel tramite `CollectionExport` (Laravel Excel): `execute()` risponde con un download, `executeWithSpreadsheet()`… |
| `export-xls-by-lazy-collection.md` | 2 / 0 | Esporta una `LazyCollection` in Excel tramite `LazyCollectionExport`. |
| `export-xls-by-query.md` | 2 / 0 | Esporta il risultato di un Eloquent Builder in Excel, con limite opzionale applicato al builder. |
| `export-xls-by-view.md` | 1 / 0 | Esporta una vista Blade in Excel tramite `ViewExport`. |
| `export-xls-stream-by-lazy-collection.md` | 5 / 0 | Esporta una `LazyCollection` come CSV in streaming, con intestazione tradotta opzionale e tre righe finali di tabulazioni. |
| `get-export-file-name-action.md` | 2 / 1 | Costruisce il nome file (senza estensione) di un export da lista: nome della pagina più i valori scalari dei filtri. |
| `pdf-by-html-action-portrait.md` | 2 / 0 | Variante di `Export\PdfByHtmlAction` con orientamento fisso verticale (`P`) e senza parametro `orientation`. |
| `pdf-by-model-action.md` | 3 / 0 | Genera un PDF da un modello Eloquent: risolve la vista `.show.pdf` della classe e delega il rendering a `Export\PdfByHtmlAction`. |
| `pdf-by-view-action.md` | 1 / 0 | Renderizza una `View` Laravel e delega la conversione a `Export\PdfByHtmlAction`. |
| `xls-by-model-class-action.md` | 4 / 0 | Esporta in Excel le righe di un modello, con filtri di uguaglianza, relazioni, colonne da includere/escludere e callback per riga. |

### Actions/Factory (3)

| Contratto | INV | Scopo |
|---|---|---|
| `get-factory-action.md` | 4 / 0 | Risolve la factory di un modello, caricandola da disco o generandola con `module:make-factory`. |
| `get-faker-action.md` | 2 / 0 | Restituisce il frammento di codice Faker da usare per una colonna. |
| `get-properties-from-methods-by-model-action.md` | 4 / 0 | Cerca nei metodi del modello le relazioni `belongsTo` e propone la chiave esterna con la factory del correlato. |

### Actions/Filament (12)

| Contratto | INV | Scopo |
|---|---|---|
| `auto-label-action.md` | 3 / 0 | Applica a un componente Filament la label letta dalle traduzioni del modulo. Marcata WIP. |
| `generate-form-by-file-action.md` | 3 / 0 | Dato il file di una Resource, conta i campi fillable del modello che corrispondono a metodi della Resource. Nome "Generate" ma non genera. Marcata WIP. |
| `generate-table-columns-by-file-action.md` | 3 / 0 | Riscrive il sorgente di una Resource Filament: sostituisce il contenuto di `columns()` e `schema()` con segnaposto `TODO` e, se il modello ha `anno`, inserisce un filtro… |
| `get-modules-navigation-items.md` | 3 / 0 | Costruisce le voci di navigazione Filament per i moduli abilitati al tenant, e una variante cache dei dati di configurazione. |
| `get-navigation-item-by-modulename.md` | 3 / 0 | Costruisce la voce di navigazione Filament di un singolo modulo. Lancia se la config manca. |
| `get-panels-navigation-items.md` | 2 / 0 | Costruisce una voce di navigazione per ogni pannello Filament registrato. |
| `get-related-resource-class-action.md` | 3 / 0 | Risolve la `XotBaseResource` del modello mostrato da una pagina di gestione dei record correlati. |
| `get-resource-class-name-by-model-class-action.md` | 3 / 0 | Restituisce la Resource Filament registrata nel pannello corrente per un modello. |
| `get-sidebar-state-script-action.md` | 2 / 0 | Restituisce lo snippet JavaScript che inizializza lo stato dei gruppi della sidebar Filament nel localStorage. |
| `panel-module-action.md` | 4 / 0 | Legge la configurazione del modulo nwidart a cui appartiene un pannello Filament, con helper statici. |
| `plain-text-from-filament-value-action.md` | 3 / 0 | Converte un valore Filament eterogeneo (Htmlable, enum `HasLabel`, scalare) in testo semplice. |
| `render-context-navigation.md` | 3 / 0 | Registra due render hook nella sidebar Filament con il nome del modulo e un link alla dashboard. |

### Actions/Filament/Actions (5)

| Contratto | INV | Scopo |
|---|---|---|
| `copy-from-last-year-button.md` | 2 / 0 | Costruisce un bottone Filament che copia i dati dell'anno precedente tramite `ModelClass\CopyFromLastYearAction`. |
| `export-button.md` | 1 / 0 | Bottone Filament per l'export XLS. È visibile, ma l'azione non è implementata. |
| `filament-actions-copy-from-last-year-action.md` | 3 / 0 | Azione Filament di copia dei dati dall'anno precedente: valida gli argomenti e delega a `ModelClass\CopyFromLastYearAction`. |
| `filament-actions-view-copy-action.md` | 1 / 0 | Azione Filament per copiare una vista. Il metodo `execute` è un segnaposto vuoto. |
| `import-button.md` | 1 / 0 | Bottone Filament per l'import XLS. È visibile, ma l'azione non è implementata. |

### Actions/Filament/Block (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-view-blocks-options-by-type-action.md` | 3 / 0 | Elenca i blocchi Blade di un tipo in tutti i moduli, restituendo vista→nome oppure vista→URL dello screenshot. Marcata WIP. |

### Actions/Filament/Filter (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-year-filter.md` | 2 / 0 | Costruisce un `SelectFilter` Filament con le opzioni di anno da un valore iniziale a uno finale, inclusi. |

### Actions/File (16)

| Contratto | INV | Scopo |
|---|---|---|
| `add-strict-types-declaration-action.md` | 5 / 0 | Aggiunge `declare(strict_types=1);` a un file PHP che non lo ha. |
| `asset-action.md` | 7 / 2 | Risolve l'URL pubblico di un asset, secondo namespace (modulo o tema) e presenza del file. Non copia nulla: gli asset sono serviti da symlink. |
| `asset-path-action.md` | 3 / 1 | Restituisce il percorso su disco di un asset: sotto la document root per gli URL pubblici, sotto `resources/` del modulo per `Modulo::file`. |
| `copy-action.md` | 4 / 0 | Copia un file nella destinazione senza sovrascriverla, creando la cartella di destinazione se manca. |
| `create-directory-for-filename-action.md` | 2 / 0 | Crea la cartella che contiene un file, se manca. |
| `create-relative-symlink-action.md` | 4 / 1 | Crea un symlink con destinazione relativa alla cartella del link, così il progetto resta valido se cambia percorso. |
| `download-zip-by-paths-disk-action.md` | 5 / 0 | Crea uno ZIP temporaneo con i file indicati presi da un disco e lo restituisce come download. |
| `ensure-gitignore-entries-action.md` | 4 / 1 | Aggiunge a un `.gitignore` le due righe necessarie per un link di asset (`<nome>/` e `<nome>`), se mancano. |
| `file-get-view-name-space-path-action.md` | 3 / 0 | Restituisce il percorso registrato per un namespace di viste, leggendo gli hint del view finder, o la cartella del tema. |
| `fix-path-action.md` | 1 / 0 | Sostituisce `/` e `\` con il separatore di directory del sistema. |
| `get-class-name-by-path-action.md` | 2 / 0 | Ricava il FQCN di una classe leggendo il file PHP con regex (namespace e prima dichiarazione `class`). |
| `get-components-action.md` | 5 / 0 | Scansiona una cartella di classi componente, ne ricava nome, classe e namespace, e li salva in `_components.json` come cache. |
| `get-module-path-action.md` | 4 / 2 | Restituisce la cartella di un modulo, con fallback su `base_path('Modules')` se nwidart non lo trova. |
| `svg-exists-action.md` | 2 / 0 | Verifica se un'icona SVG esiste nei set registrati di BladeUI Icons. |
| `view-copy-action.md` | 1 / 0 | Copia il file Blade di una vista in un'altra vista, risolvendo entrambi i nomi in percorsi. |
| `view-path-action.md` | 2 / 1 | Converte un nome di vista `ns::a.b` nel percorso del file `.blade.php` usando la cartella del namespace risolta da `File\GetViewNameSpacePathAction`. |

### Actions/Generate (1)

| Contratto | INV | Scopo |
|---|---|---|
| `generate-model-by-model-class.md` | 5 / 0 | Esegue `module:make-model` per un modello e riscrive il file generato: base class `BaseModel`, import HasXotFactory rimosso, eventuale `$table`. |

### Actions/Geo (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-distance-expression-action.md` | 1 / 0 | Costruisce l'espressione SQL per la distanza tra un punto e le righe. |

### Actions/Html (1)

| Contratto | INV | Scopo |
|---|---|---|
| `html-to-pdf-action.md` | 3 / 0 | Converte HTML in PDF con Html2Pdf, con tre modalità di output selezionate dal parametro `$out`. |

### Actions/Import (1)

| Contratto | INV | Scopo |
|---|---|---|
| `import-csv-action.md` | 4 / 0 | Importa un file CSV in una tabella con `LOAD DATA LOCAL INFILE`. |

### Actions/Mail (2)

| Contratto | INV | Scopo |
|---|---|---|
| [send-mail-by-record-action.md](contracts-01.md) | 4 / 1 | Invia via SMTP all'email del record una mail con oggetto e corpo letti dal record, allega il PDF del modello e registra l'invio nel log `sendMail`. |
| `send-mail-by-records-action.md` | 2 / 0 | Invia la mail a ciascun record di una collezione, delegando a `SendMailByRecordAction`. |

### Actions/Model (19)

| Contratto | INV | Scopo |
|---|---|---|
| `create-morph-to-one-related-model-action.md` | 2 / 0 | Crea il modello correlato di una relazione morphToOne chiamando `create()` sull'oggetto relazione. |
| `delete-table-index-by-model-class-index-name-action.md` | 2 / 0 | Elimina un indice dalla tabella di un modello, sulla connessione del modello. |
| `destroy-action.md` | 2 / 1 | Cancella il modello passato e segnala l'esito in sessione. |
| `filter-relations-action.md` | 2 / 0 | Indicizza un elenco di relazioni Eloquent per nome breve del modello correlato. |
| `generate-model-by-table-action.md` | 1 / 0 | Stub: la generazione di un modello da una tabella non è implementata. |
| `get-all-models-action.md` | 2 / 0 | Raccoglie i modelli di tutti i moduli, delegando per modulo a `GetAllModelsByModuleNameAction`. |
| `get-all-models-by-module-name-action.md` | 4 / 1 | Elenca le classi modello di un modulo leggendo `app/Models`. |
| `get-first-model-class-by-model-name-action.md` | 2 / 0 | Risolve il FQCN di un modello per nome snake, scansionando tutti i moduli. |
| `get-model-class-by-model-name-action.md` | 3 / 0 | Risolve il FQCN di un modello per nome, prima dal `morph_map` e poi, in mancanza, scansionando i moduli. |
| `get-model-fields-by-model-action.md` | 1 / 0 | Restituisce i nomi delle colonne della tabella del modello. |
| `get-schema-manager-by-model-class-action.md` | 2 / 0 | Ottiene lo schema manager Doctrine per la connessione di un modello. |
| `get-sicure-array-by-model-action.md` | 2 / 0 | Converte un modello in array tollerando valori enum non validi. |
| `get-table-indexes-by-model-class-action.md` | 2 / 0 | Elenca gli indici della tabella di un modello, via schema manager Doctrine. |
| `has-column-action.md` | 1 / 0 | Verifica se la tabella del modello ha una colonna, leggendo lo schema a ogni chiamata. |
| `model-get-trans-key-by-model-class-action.md` | 2 / 0 | Costruisce la chiave di traduzione `modulo::chiave-kebab` da un FQCN di modello. |
| `model-has-column-action.md` | 3 / 1 | Dice se la tabella di un modello ha una colonna, con cache statica per processo. |
| `model-table-exists-by-model-class-actions.md` | 3 / 0 | Dice se esiste la tabella di un modello. I modelli Sushi sono considerati sempre con tabella. |
| `store-action.md` | 4 / 0 | Crea e salva un modello, poi applica le relazioni presenti nei dati tramite le Action `Model/Store/<Tipo>Action`. |
| `update-action.md` | 4 / 0 | Aggiorna un modello (o ne crea/recupera uno dalla chiave) e applica le relazioni presenti nei dati tramite `Model/Update/RelationAction`. |

### Actions/Model/Store (12)

| Contratto | INV | Scopo |
|---|---|---|
| `store-belongs-to-action.md` | 2 / 0 | Crea il modello correlato di una `belongsTo` e lo associa al padre in memoria. |
| `store-belongs-to-many-action.md` | 2 / 0 | Collega il modello ai correlati di una `belongsToMany` con `sync()`. |
| `store-has-many-action.md` | 2 / 0 | Crea un figlio della relazione `hasMany`. |
| `store-has-many-deep-action.md` | 1 / 0 | Stub per la creazione di una `hasManyDeep`: non implementato. |
| `store-has-many-through-action.md` | 1 / 0 | Stub per la creazione di una `hasManyThrough`: non implementato. |
| `store-has-one-action.md` | 2 / 0 | Collega un correlato esistente a una `hasOne`, solo nel caso di un id singolo. |
| `store-morph-many-action.md` | 1 / 0 | Stub per la creazione di una `morphMany`: non implementato. |
| `store-morph-one-action.md` | 1 / 0 | Crea o aggiorna il figlio di una `morphOne`. |
| `store-morph-to-many-action.md` | 3 / 0 | Sincronizza la relazione `morphToMany` con una lista di id. |
| `store-morph-to-one-action.md` | 2 / 0 | Crea il modello correlato di una `morphToOne`, delegando a `CreateMorphToOneRelatedModelAction`. |
| `store-morphed-by-many-action.md` | 1 / 0 | Stub per la creazione di una `morphedByMany`: non implementato. |
| `store-pivot-action.md` | 1 / 0 | Stub per la creazione di dati pivot: non implementato. |

### Actions/Model/Update (14)

| Contratto | INV | Scopo |
|---|---|---|
| `custom-relation-action.md` | 3 / 1 | Aggiorna i campi delle righe di una relazione custom, senza associarle né scollegarle. |
| `relation-action.md` | 2 / 0 | Dispatcher: per ogni relazione trovata nei dati, chiama la Action `Model/Update/<TipoRelazione>Action`. |
| `update-belongs-to-action.md` | 4 / 0 | Aggiorna la relazione `belongsTo`: associa un correlato esistente per id, oppure aggiorna/crea il correlato con i dati del form. |
| `update-belongs-to-many-action.md` | 3 / 0 | Aggiorna una `belongsToMany`: con `to`/`from` sincronizza gli id; altrimenti aggiorna ogni correlato per chiave e ne collega gli id senza staccare gli altri. |
| `update-has-many-action.md` | 3 / 0 | Aggiorna i figli di una `hasMany` e ne gestisce il collegamento al padre. |
| `update-has-many-deep-action.md` | 1 / 0 | Stub per l'aggiornamento di una `hasManyDeep`: non implementato. |
| `update-has-many-through-action.md` | 1 / 0 | Stub per l'aggiornamento di una `hasManyThrough`: non implementato. |
| `update-has-one-action.md` | 4 / 0 | Aggiorna il correlato di una `hasOne` o ne crea uno nuovo. |
| `update-morph-many-action.md` | 3 / 1 | Aggiorna i figli di una `morphMany` e li riassocia al padre con `saveMany()`. |
| `update-morph-one-action.md` | 3 / 0 | Aggiorna o crea il figlio di una `morphOne`, impostando `lang` e scartando i valori `null`. |
| `update-morph-to-many-action.md` | 3 / 0 | Aggiorna una `morphToMany`: con lista di id fa `sync`, con dati pivot fa `syncWithoutDetaching`. |
| `update-morph-to-one-action.md` | 3 / 0 | Gestisce una `morphToOne` nel flusso di aggiornamento. |
| `update-morphed-by-many-action.md` | 1 / 0 | Stub per l'aggiornamento di una `morphedByMany`: non implementato. |
| `update-pivot-action.md` | 1 / 0 | Stub per l'aggiornamento dei dati pivot: non implementato. |

### Actions/ModelClass (10)

| Contratto | INV | Scopo |
|---|---|---|
| `count-action.md` | 2 / 1 | Restituisce il numero di record di un modello dal contatore memorizzato in `InformationSchemaTable`. |
| `fake-seeder-action.md` | 4 / 0 | Inserisce record fittizi generati dalla factory del modello, a blocchi, con limite per chiamata e rinvio in coda del resto. |
| `get-method-body-action.md` | 2 / 0 | Restituisce il sorgente di un metodo di classe leggendo le righe dal file. |
| `guess-morph-pivot-action.md` | 2 / 0 | Individua e istanzia la classe pivot morph per una relazione, con nome `{Related}Morph`. |
| `guess-pivot-action.md` | 2 / 0 | Individua e istanzia la classe pivot di una relazione many-to-many, con nome formato dai basename dei due modelli in ordine alfabetico. |
| `guess-pivot-full-class-action.md` | 3 / 0 | Cerca il FQCN di una classe pivot nel namespace del modello dichiarante, poi in quello del correlato, poi risalendo le classi genitrici. |
| `model-class-copy-from-last-year-action.md` | 3 / 0 | Copia i record dell'anno precedente in quello corrente, cambiando il campo anno. |
| `model-class-table-exists-by-model-class-actions.md` | 3 / 0 | Dice se la tabella del modello esiste nel database; per i modelli Sushi risponde sempre `true`. |
| `select-action.md` | 1 / 0 | Esegue una query SQL grezza sulla connessione del modello indicato. |
| `update-count-action.md` | 2 / 2 | Scrive nel contatore `InformationSchemaTable` il numero di record indicato per un modello. |

### Actions/Module (5)

| Contratto | INV | Scopo |
|---|---|---|
| `get-module-config-action.md` | 3 / 2 | Carica il file di configurazione `{config}.php` della cartella `config` di un modulo e restituisce il suo array con sole chiavi stringa. |
| `get-module-name-by-class-action.md` | 2 / 1 | Estrae il nome del modulo da un FQCN di modello, come il segmento tra `Modules\` e `\Models\`. |
| `get-module-name-by-model-action.md` | 1 / 0 | Dato un modello Eloquent, restituisce il nome del modulo a cui appartiene la sua classe. |
| `get-module-name-by-model-class-action.md` | 2 / 1 | Estrae il nome del modulo da un FQCN di modello, come il segmento tra `Modules\` e `\Models\`. È usata da `GetViewByModelClassAction`. |
| `get-module-path-by-generator-action.md` | 3 / 0 | Restituisce il percorso di una cartella di un modulo, risolto dalla chiave `modules.paths.generator.{generatorPath}.path` della configurazione nwidart. |

### Actions/Panel (2)

| Contratto | INV | Scopo |
|---|---|---|
| `apply-metatag-to-panel-action.md` | 2 / 0 | Applica a un pannello Filament colori, logo, nome, favicon letti da `MetatagData`; in caso di errore logga e restituisce il pannello. |
| `apply-tenancy-to-panel-action.md` | 4 / 0 | Configura la multi-tenancy di un pannello Filament con la classe tenant di `XotData`, registrazione e profilo del modulo User. |

### Actions/Pdf (7)

| Contratto | INV | Scopo |
|---|---|---|
| `content-pdf-action.md` | 4 / 0 | Genera il contenuto binario di un PDF da HTML diretto o da una vista Blade, per allegati email. |
| `download-pdf-by-view-action.md` | 2 / 0 | Genera un PDF da una vista Blade e restituisce la risposta di download, delegando a `StreamDownloadPdfAction`. |
| `get-pdf-content-by-record-action.md` | 5 / 1 | Genera il contenuto binario di un PDF da un record Eloquent, risolvendo la vista per convenzione `modulo::modello.show.pdf`. |
| `make-pdf-spatie-test-action.md` | 3 / 0 | Costruisce una risposta di download PDF di prova con `spatie/laravel-pdf` (Browsershot) da una vista di test. |
| `pdf-engine-enum.md` | 1 / 0 | Enum stub con il solo engine `SPIPU`, duplicato dell'enum `Modules\Xot\Enums\PdfEngineEnum`. Non è una Action. |
| `pdf-pdf-by-html-action.md` | 2 / 0 | Converte HTML in PDF tramite `PdfData` e restituisce download o percorso. Namespace `Pdf` (duplicato di `Export\PdfByHtmlAction`). |
| `stream-download-pdf-action.md` | 3 / 0 | Genera un PDF da HTML o da vista e restituisce una risposta di download in streaming. |

### Actions/Pdf/Engine (2)

| Contratto | INV | Scopo |
|---|---|---|
| `spatie-pdf-by-html-action.md` | 2 / 0 | Engine PDF con nome `Spatie` che in realtà usa `spipu/html2pdf`; corpo identico a `SpipuPdfByHtmlAction`. |
| `spipu-pdf-by-html-action.md` | 2 / 0 | Engine PDF basato su `spipu/html2pdf`; corpo identico a `SpatiePdfByHtmlAction`. |

### Actions/Query (3)

| Contratto | INV | Scopo |
|---|---|---|
| `create-table-index-by-model-class-columns-action.md` | 5 / 5 | Crea un indice su una tabella di modello, saltandolo se esiste già per nome. |
| `get-fieldnames-by-tablename-action.md` | 4 / 0 | Restituisce i nomi delle colonne di una tabella su una connessione indicata. |
| `start-query-log-action.md` | 2 / 0 | Registra un listener che scrive ogni query SQL su un file di log dedicato. |

### Actions/Route (12)

| Contratto | INV | Scopo |
|---|---|---|
| `build-action-url-action.md` | 3 / 2 | Costruisce l'URL di un'azione sulla route corrente, sostituendo l'ultimo segmento del nome route con l'azione richiesta. |
| `build-language-url-action.md` | 1 / 1 | Dovrebbe costruire l'URL di cambio lingua. Nel codice restituisce sempre un placeholder. |
| `build-nested-route-name-action.md` | 3 / 1 | Costruisce il nome di una route annidata: `[admin.]container0...containerN.azione`. |
| `get-current-route-action-name-action.md` | 1 / 1 | Restituisce il nome del metodo del controller della route corrente, in snake_case. |
| `get-current-route-controller-name-action.md` | 1 / 1 | Restituisce il nome del controller della route corrente, senza namespace fino a `Http\Controllers\` e senza suffisso `Controller`. |
| `get-current-route-handler-action.md` | 2 / 1 | Restituisce la stringa `Classe@metodo` della route corrente. |
| `get-current-route-module-name-action.md` | 1 / 1 | Restituisce il nome del modulo a cui appartiene il controller della route corrente. |
| `get-current-route-view-action.md` | 3 / 1 | Costruisce un nome di vista in notazione puntata dal controller della route corrente, sostituendo i segmenti con i parametri della route. |
| `get-route-method-action.md` | 2 / 1 | Restituisce i metodi HTTP per una definizione di route dinamica. |
| `get-route-parameters-action.md` | 2 / 0 | Restituisce i parametri della route corrente come array associativo. |
| `is-admin-route-action.md` | 3 / 0 | Stabilisce se la richiesta corrente è una rotta di amministrazione. |
| `register-dynamic-routes-action.md` | 5 / 0 | Registra nel router le route descritte da un array di definizioni: risorsa, azioni extra e sotto-definizioni annidate. |

### Actions/String (5)

| Contratto | INV | Scopo |
|---|---|---|
| `fix-double-encoded-utf8-action.md` | 4 / 3 | Ripara il testo UTF-8 codificato due volte (es. `SÃ¬` → `Sì`) passando per Windows-1252. |
| `get-pronounceable-password-action.md` | 3 / 2 | Genera una password pronunciabile con lettere, una cifra e un simbolo, con sorgente CSPRNG. |
| `get-str-between-starts-with-action.md` | 3 / 1 | Estrae da `$body` il blocco che inizia alla prima occorrenza di `$start` e si chiude quando il numero di `$open` eguaglia quello di `$close`. |
| `normalize-driver-name-action.md` | 2 / 2 | Riduce il nome di un driver a soli caratteri `[a-z0-9]` in minuscolo. |
| `sanitize-action.md` | 2 / 2 | Rimuove i tag HTML, decodifica le entità e applica `trim`. |

### Actions/Testing (1)

| Contratto | INV | Scopo |
|---|---|---|
| `resolve-shared-sqlite-path-action.md` | 3 / 0 | Risolve il percorso del file SQLite condiviso dalla suite di test. |

### Actions/Theme (5)

| Contratto | INV | Scopo |
|---|---|---|
| `get-theme-action.md` | 2 / 1 | Restituisce il nome del tema attivo letto da `config('theme.active')`. |
| `get-theme-context-action.md` | 5 / 0 | Restituisce il contesto tematico della data corrente (natale, pasqua, estate, halloween, default). |
| `get-theme-path-action.md` | 2 / 1 | Restituisce il percorso della cartella del tema attivo sotto `resources/themes`. |
| `is-theme-action.md` | 2 / 1 | Dice se il tema passato è quello attivo. |
| `set-theme-action.md` | 2 / 1 | Imposta il tema attivo in memoria, cambiando `config('theme.active')`. |

### Actions/Trans (2)

| Contratto | INV | Scopo |
|---|---|---|
| `get-trans-filename-action.md` | 3 / 0 | Calcola il percorso assoluto del file di traduzione PHP per il locale corrente, dato un nome nel formato `modulo::file.chiave`. |
| `trans-get-trans-key-by-model-class-action.md` | 2 / 0 | Costruisce la chiave di traduzione `modulo::modello{suffisso}` per una classe modello. |

### Actions/Translation (6)

| Contratto | INV | Scopo |
|---|---|---|
| `apertium-translate-action.md` | 1 / 0 | Provider di traduzione Apertium: implementazione stub che restituisce sempre stringa vuota. |
| `base-translate-action.md` | 1 / 0 | Classe astratta che fissa la firma comune dei provider di traduzione. Non è eseguibile direttamente. |
| `deep-l-translate-action.md` | 1 / 0 | Provider di traduzione DeepL: implementazione stub che restituisce sempre stringa vuota. |
| `google-translate-action.md` | 1 / 0 | Provider di traduzione Google: implementazione stub che restituisce sempre stringa vuota. |
| `my-memory-translate-action.md` | 1 / 0 | Provider di traduzione MyMemory: implementazione stub che restituisce sempre stringa vuota. |
| `systran-translate-action.md` | 1 / 0 | Provider di traduzione Systran: implementazione stub che restituisce sempre stringa vuota. |

### Actions/Tree (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-tree-options-by-model-class-action.md` | 3 / 0 | Produce le opzioni per un select ad albero da un modello gerarchico. |

### Actions/Trend (1)

| Contratto | INV | Scopo |
|---|---|---|
| `build-trend-collection-action.md` | 4 / 0 | Costruisce una serie temporale aggregata da una query con `Flowframe\Trend`. |

### Actions/Trend/Adapters (4)

| Contratto | INV | Scopo |
|---|---|---|
| `abstract-adapter.md` | 1 / 0 | Classe astratta per gli adapter SQL del trend: definisce `format(column, interval)`. |
| `my-sql-adapter.md` | 1 / 0 | Adapter MySQL per il raggruppamento temporale: produce `date_format(colonna, formato)`. |
| `pgsql-adapter.md` | 1 / 0 | Adapter PostgreSQL per il raggruppamento temporale: produce `to_char(colonna, formato)`. |
| `sqlite-adapter.md` | 1 / 0 | Adapter SQLite per il raggruppamento temporale: produce `strftime(formato, colonna)`. |

### Actions/Trend/Format (4)

| Contratto | INV | Scopo |
|---|---|---|
| `base-format-action.md` | 1 / 0 | Classe astratta delle Action di formato data SQL del trend. Duplica il ruolo di `AbstractAdapter`. |
| `my-sql-format-action.md` | 1 / 0 | Formato data MySQL per il trend, come `Trend\Adapters\MySqlAdapter` ma con `InvalidArgumentException`. |
| `pgsql-format-action.md` | 1 / 0 | Formato data PostgreSQL per il trend, come `Trend\Adapters\PgsqlAdapter` ma con `InvalidArgumentException`. |
| `sqlite-format-action.md` | 1 / 0 | Formato data SQLite per il trend, come `Trend\Adapters\SqliteAdapter` ma con `InvalidArgumentException`. |

### Actions/Url (1)

| Contratto | INV | Scopo |
|---|---|---|
| `is-valid-url-action.md` | 1 / 1 | Verifica sintatticamente una stringa come URL con `filter_var`. |

### Actions/Utilities (2)

| Contratto | INV | Scopo |
|---|---|---|
| `utilities-diff-assoc-recursive-action.md` | 3 / 0 | Restituisce gli elementi di primo livello di `$arr_1` che non compaiono in `$arr_2`. |
| `utilities-range-intersect-action.md` | 2 / 0 | Calcola l'intersezione tra due intervalli numerici chiusi `[a, b]` e `[c, d]` come `[max(inizi), min(fini)]`. |

### Actions/View (5)

| Contratto | INV | Scopo |
|---|---|---|
| `get-view-by-model-class-action.md` | 3 / 0 | Trova la vista di un modello nel modulo del modello o, se manca, nei moduli delle classi antenate. |
| `get-view-dir-action.md` | 2 / 0 | Converte un nome di vista `ns::a.b` nella cartella che la contiene su disco. |
| `get-view-path-action.md` | 1 / 0 | Converte un nome di vista `ns::a.b` nel percorso del file `.blade.php` su disco. |
| `get-views-siblings-and-self-action.md` | 3 / 0 | Elenca le viste `.blade.php` che stanno nella stessa cartella della vista indicata, inclusa la vista stessa. |
| `view-get-view-name-space-path-action.md` | 2 / 0 | Restituisce la cartella delle viste di un modulo (`resources/views`), o quella globale `resource_path('views')` se il modulo non è indicato. |

### Actions/Xot (1)

| Contratto | INV | Scopo |
|---|---|---|
| `get-tenant-class-action.md` | 1 / 0 | Restituisce la classe del modello Tenant. Sostituisce `Modules\Xot\Services\XotService::getTenantClass()`. |

## Contract di framework

Non sono Action: descrivono confini del framework. Hanno `type: framework-contract` e una tabella di invarianti con ID (`XOT-BOOTSTRAP-INV-N`, `XOT-XOTBASE-INV-N`): 6 invarianti, nessuna con group Pest, tre con un test o una regola Pest arch esistente da annotare (misura del 2026-11-26). Non sono nei conteggi della copertura qui sopra (che riguardano i contratti di Action). I file oggi in cartella non corrispondono a quella misura (verificato il 2026-12-08): `bootstrap-provider-registry.md` usa gli ID `BOOTSTRAP-PROVIDERS-001..003` e `xotbase-classes.md` ha `type: base-contract` senza ID di invariante.

- bootstrap-provider-registry.md — registro dei provider Laravel: promette che `bootstrap/providers.php` contenga solo `AppServiceProvider`, che i provider dei moduli si scoprano via Composer e che `AppServiceProvider` tenga la registrazione dei pannelli Filament. Il file oggi in cartella usa gli ID `BOOTSTRAP-PROVIDERS-001..003`.
- [xotbase-classes.md](contracts-01.md) — classi base XotBase

## Documenti di metodo (non sono contratti)

- [contract-authoring-standard.md](contracts-01.md) — standard di authoring dei contratti, valido per ogni modulo e tema.
- behavioral-contract-template.md (ID, group Pest e comando di conferma), 0000-template.md (inglese: owner, input, output, invarianti, effetti, errori, non-goals), [_template.md](contracts-01.md) (`type: contract` con `action: <FQCN>` e le sei sezioni italiane) — modelli; gli ID segnaposto (`<OWNER>-<OPERATION>-INV-1`, `MODULE-INV-1`) non sono invarianti reali.
- [index.md](contracts-01.md) — inventario dei contratti Xot (elenco alfabetico per titolo, classe e ID delle invarianti).
- [Story: file route in ogni modulo](domain-04.md) — `routes/web.php` e `routes/api.php` devono esistere in tutti i moduli, anche con il solo `<?php`, senza `require` (l'[ADR degli entrypoint vuoti](decisions-01.md) è superato).
- [Regola Action Behavioral Contract](domain-04.md) — quando il contratto è obbligatorio.

## Backlog contract

Action di `app/Actions` ancora senza `@contract` (il 2026-11-26, `rg -L "@contract docs/contracts/" app/Actions`):

- `app/Actions/Artisan/Handlers/ModuleCommandHandler.php` — **residuo deprecato senza chiamanti** (`@deprecated` nel docblock; l'alias `app/Services/Artisan/Handlers/ModuleCommandHandler.php` lo estende). Lancia `module:disable <nome>` / `module:enable <nome>` tramite `RunArtisanCommandAction` con un nome preso dal chiamante e non filtrato. Non merita un contratto: proposta di cancellarlo insieme all'alias (decisione umana; l'alias in `app/Services` viola anche la regola «niente Services», ADR 0001).
- `app/Actions/Arr/DiffAssocRecursiveAction.php` — pura, senza effetti collaterali, duplicata da `Utilities/DiffAssocRecursiveAction` (già in `utilities-diff-assoc-recursive-action.md`); nessun contratto proprio finché i due non si unificano (vedi `array-action.md`).

Nessuna Action che scrive dati o chiama un servizio esterno è rimasta senza contratto (lo script `audit_docs.py` non ne segnala più). Il rischio più alto che i contratti segnalano come **Limite noto**, non corretto in questa passata:

- `export-xls-by-collection.md`: `ExportTreeXlsAction` ed `ExportXlsTableAction` esportano campi di record senza un'autorizzazione esplicita nel proprio file (a differenza di `ExportXlsAction`).
- [execute-artisan-command-action.md](contracts-01.md): `migrate` è nella lista dei comandi consentiti; da confrontare con la regola sui dati sacri.

## Backlog test

Un'invariante è dimostrata solo se un test con `->group('<ID>')` asserisce ogni affermazione del suo testo. Per ogni contratto qui sotto: aprire il test citato, rafforzarlo (o restringere il testo dell'invariante a ciò che il test prova), aggiungere `->group('<ID>')`, riportare l'ID nella colonna `Group Pest` e togliere la riga da qui. Il guard `ContractInvariantsAreProvenTest` controlla che ogni group dichiarato esista nei test e che ogni `<SCOPE>-INV-<N>` abbia una riga di contratto; non controlla che il test provi davvero la regola.

### A. Il contratto cita un test esistente: letto, ancora da annotare (96 contratti, 208 invarianti)

Passata del 2026-11-26: per ciascuno dei 106 contratti che citavano un test esistente è stato letto il test e confrontato con ogni invariante. Le invarianti il cui test asserisce la regola hanno ora `->group('<ID>')` nel test e l'ID nella colonna `Group Pest` (85 invarianti in 51 file di test; i test annotati non sono stati eseguiti in questa passata). Qui restano i contratti con invarianti ancora senza prova, tra parentesi il numero di invarianti rimaste; dopo il trattino il motivo verificato: il test prova meno di quanto il contratto promette, il test non asserisce nulla, oppure manca un test. Un'invariante si annota solo se il test asserisce ogni affermazione del suo testo: per annotarne una che prova meno si rafforza il test o si restringe il testo, non si annota comunque.

Contano come test solo i file `*Test.php` / `*Tests.php`: guardie di architettura (`tests/Arch/*.php`) e basi di test (`XotBaseTestCase.php`) non sono test da annotare.

- `add-strict-types-declaration-action.md` (5): `tests/Unit/Actions/File/AddStrictTypesDeclarationActionTest.php` — INV-2: il test «does not duplicate…» (`AddStrictTypesDeclarationActionTest.php:43-52`) parte da un file senza la direttiva; INV-1 e INV-3 senza test; INV-4 asserisce la presenza, non la posizione
- `array-action.md` (3): `tests/Unit/Actions/ArrayArrActionsTest.php` — i test citati provano `Arr\RangeIntersectAction` e `Arr\DiffAssocRecursiveAction`, non i metodi di `ArrayAction`
- `array-to-raw-js-action.md` (2): `tests/Unit/Actions/Arr/ArrayToRawJsActionTest.php` — INV-1 e INV-3: nel test l'apice è solo nel valore, mai nella chiave, e manca il backslash
- `asset-action.md` (5): `tests/Unit/Actions/File/FileActionsTest.php`, `tests/Unit/Actions/File/AssetActionsTest.php` — INV-1: asserito solo `https://`; INV-3, INV-4, INV-6, INV-7 senza test
- `asset-path-action.md` (2): `tests/Unit/Actions/File/FileActionsTest.php`, `tests/Unit/Actions/File/AssetActionsTest.php` — INV-1: il frammento `#` non è asserito (solo `?v=2`)
- `build-action-url-action.md` (1): `tests/Unit/Actions/Route/BuildActionUrlActionTest.php`, `tests/Unit/XotExplicitZeroKillersTest.php` — INV-3: i parametri della route corrente non sono asseriti (le route dei test non ne hanno)
- `build-nested-route-name-action.md` (2): `tests/Unit/Actions/Route/RouteActionsTest.php` — INV-1: il test usa `n = 1`, non `n = 0`; INV-3 senza test dedicato
- `class-get-filename-by-classname-action.md` (3): `tests/Unit/Actions/Class/GetFilenameByClassnameActionTest.php` — `GetFilenameByClassnameActionTest.php:17` asserisce solo che il percorso contiene `Log.php`: passerebbe anche col ripiego (INV-2)
- `classes-get-filename-by-classname-action.md` (1): `tests/Unit/Actions/Classes/GetFilenameByClassnameActionTest.php` — come `class-get-filename-by-classname-action`: il test asserisce solo `Log.php` e non-vuoto (`GetFilenameByClassnameActionTest.php:16-17`)
- `count-action.md` (1): `tests/Unit/Actions/ModelClass/CountActionsTest.php` — INV-2: il test non verifica che il valore calcolato sia salvato
- `create-directory-for-filename-action.md` (2): `tests/Unit/Actions/File/CreateDirectoryForFilenameActionTest.php` — INV-1: il modo `0755` non è asserito; INV-2 senza test
- `create-relative-symlink-action.md` (3): `tests/Unit/Actions/File/CreateRelativeSymlinkActionTest.php` — INV-3 (link già esistente) senza test; INV-4: asserito solo il link assoluto; INV-2 senza test
- `custom-relation-action.md` (2): `tests/Unit/Actions/Model/Update/CustomRelationActionTest.php` — INV-1 (elemento non array) e INV-3 (`LogicException`) senza test
- `destroy-action.md` (1): `tests/Unit/Actions/Model/DestroyActionTest.php` — INV-2: il modello restituito è asserito solo quando `delete()` è true
- `ensure-gitignore-entries-action.md` (3): `tests/Unit/Actions/File/EnsureGitignoreEntriesActionTest.php` — INV-1: `trim` e riga esatta non asseriti; INV-3: manca il caso senza header; INV-4 senza test
- `execute-composer-dump-autoload-action.md` (3): `tests/Unit/ComposerNeverRunsInTestsTest.php` — il test prova che composer non parte davvero; nessuna asserzione su radice, timeout, `COMPOSER_HOME`, exit code
- `export-pdf-by-html-action.md` (3): `tests/Unit/Actions/Pdf/PdfActionsTest.php` — il test di `PdfActionsTest.php` prova `Pdf\PdfByHtmlAction`, non questa classe; nessun test dedicato
- `export-xls-by-collection.md` (3): `tests/Unit/Exports/CollectionExportLabelledFieldsTest.php` — i test provano `CollectionExport`, non l'Action; INV-2: la traduzione dell'intestazione implicita non è provata (`CollectionExportLabelledFieldsTest.php:55` usa una chiave inesistente)
- `export-xls-stream-by-lazy-collection.md` (5): `tests/Unit/XotExecuteCoverage50Test.php` — `XotExecuteCoverage50Test.php` (riga 853) è solo copertura: nessuna asserzione sulle regole
- `file-get-view-name-space-path-action.md` (3): `tests/Unit/Actions/File/FileActionsTest.php` — `FileActionsTest.php:24-30` sostituisce proprio questa Action con una classe anonima: non è provata
- `fix-double-encoded-utf8-action.md` (1): `tests/Unit/Actions/String/FixDoubleEncodedUtf8ActionTest.php` — INV-3 (andata e ritorno Windows-1252) non asserita
- `fix-path-action.md` (1): `tests/Unit/Actions/File/FileActionsTest.php`, `tests/Unit/Actions/File/ViewPathActionTest.php` — `FileActionsTest.php:17-19`: l'input non ha backslash e l'atteso rifà lo stesso `str_replace` del codice
- `generate-form-by-file-action.md` (3): `tests/Unit/XotCommandsActionsHundredCoverageTest.php` — INV-1: il test usa un `.txt` esistente, manca il file inesistente; INV-2 e INV-3 senza test
- `generate-table-columns-by-file-action.md` (3): `tests/Unit/XotCommandsActionsHundredCoverageTest.php`, `tests/Unit/XotExecuteCoverage50Test.php` — INV-1: come sopra, solo `.txt`; INV-2: `XotExecuteCoverage50Test.php` non verifica il contenuto riscritto
- `get-all-models-action.md` (2): `tests/Unit/Actions/GetAllModelsActionTest.php` — INV-1 e INV-2 senza test; `GetAllModelsActionTest.php:60-70` non asserisce nulla (`expectNotToPerformAssertions`)
- `get-all-models-by-module-name-action.md` (3): `tests/Unit/ModuleServiceTest.php` — INV-1: manca il caso modulo senza `app/Models`; INV-2 e INV-4 senza test
- `get-class-name-by-path-action.md` (2): `tests/Unit/Actions/File/GetClassNameByPathActionTest.php` — INV-1: «primo match» non asserito (i file di prova hanno un solo namespace e una sola classe); INV-2 senza test
- `get-components-action.md` (5): `tests/Unit/Actions/File/GetComponentsActionTest.php` — INV-2: la cache non è provata (`GetComponentsActionTest.php:36-37` darebbe 1 anche rileggendo); INV-1, INV-3 (sottocartelle), INV-4 (eccezione) senza test
- `get-current-route-handler-action.md` (1): `tests/Unit/Actions/Route/CurrentRouteActionsTest.php` — INV-2: provato il closure, non l'assenza di route
- `get-current-route-view-action.md` (2): `tests/Unit/Actions/Route/CurrentRouteActionsTest.php` — INV-2: nessun segmento omonimo di un parametro; INV-3: «usato solo se» non provato
- `get-export-file-name-action.md` (1): `tests/Unit/Exports/GetExportFileNameActionTest.php` — INV-2: il caso `tableFilters` assente non è provato (solo filtri con valore nullo)
- `get-model-by-model-type-action.md` (2): `tests/Unit/Actions/GetModelActionsTest.php` — INV-1 senza test; INV-3: `GetModelActionsTest.php:71-76` ha `Assert::fail()` dentro il try e `catch (Exception)`: passa anche senza eccezione
- `get-model-class-by-model-type-action.md` (2): `tests/Unit/Actions/GetModelActionsTest.php`, `tests/Unit/Actions/ModelTypeActionsTest.php` — INV-1: `GetModelActionsTest.php:28-33` ha lo stesso difetto del try/catch; INV-2: «valore stringa» non provato
- `get-model-type-by-model-action.md` (1): `tests/Unit/Actions/GetModelActionsTest.php`, `tests/Unit/Actions/ModelTypeActionsTest.php` — i test asseriscono solo `contains('model')` e `is_string` (`GetModelActionsTest.php:84`, `ModelTypeActionsTest.php:23`)
- `get-module-config-action.md` (1): `tests/Unit/Actions/Module/GetModuleConfigActionTest.php` — INV-3 (solo chiavi stringa) senza test
- `get-module-name-by-class-action.md` (1): `tests/Unit/Actions/Module/GetModuleNameActionsTest.php`, `tests/Unit/Actions/Module/ModuleActionsTest.php` — INV-2 è una nota sul codice, non una regola testabile
- `get-module-name-by-model-action.md` (1): `tests/Unit/Actions/Module/GetModuleNameActionsTest.php` — il mock del delegato accetta qualunque argomento: «con `$model::class`» non provato
- `get-module-name-by-model-class-action.md` (1): `tests/Unit/Actions/Module/GetModuleNameActionsTest.php` — INV-2 è una nota sul codice, non una regola testabile
- `get-module-path-action.md` (2): `tests/Unit/Actions/File/GetModulePathActionTest.php`, `tests/Unit/Actions/File/AssetActionsTest.php` — INV-2 e INV-4 senza test
- `get-module-path-by-generator-action.md` (3): `tests/Unit/Actions/Module/GetModuleConfigActionTest.php` — i test citati mockano questa Action: nessuno la esegue
- `get-modules-navigation-items.md` (3): `tests/Unit/XotExecuteCoverage50Test.php` — `XotExecuteCoverage50Test.php` (riga 665): solo `assertNotEmpty`
- `get-pdf-content-by-record-action.md` (4): `tests/Feature/Actions/Pdf/GetPdfContentByRecordActionTest.php` — INV-2 e INV-5: test saltati (`markTestSkipped`, righe 146-150, 180-184); INV-3 senza test; INV-4: i test su `generateFilename` non provano «non restituito né salvato»
- `get-products-array-dummy-action.md` (2): `tests/Unit/Actions/Dummy/GetProductsArrayDummyActionTest.php` — INV-1: `Http::fake` non distingue il metodo HTTP; INV-2 senza test
- `get-pronounceable-password-action.md` (1): `tests/Unit/Actions/String/GetPronounceablePasswordActionTest.php` — INV-3 (alternanza consonante/vocale) non asserita
- `get-properties-from-methods-by-model-action.md` (4): `tests/Unit/XotExecuteCoverage50Test.php` — solo menzione in `XotExecuteCoverage50Test.php`
- `get-route-method-action.md` (1): `tests/Unit/Actions/Route/GetRouteMethodActionTest.php` — INV-1: asserito solo l'array già completo, non l'avvolgimento di uno scalare
- `get-str-between-starts-with-action.md` (2): `tests/Unit/Actions/String/GetStrBetweenStartsWithActionTest.php` — INV-2: «prima occorrenza» non asserita (una sola occorrenza nel test)
- `get-tenant-config-array-action.md` (1): `tests/Unit/Actions/Config/GetTenantConfigActionsTest.php`, `tests/Unit/Actions/Config/GetTenantConfigArrayActionTest.php` — INV-3 (chiavi intere scartate) senza test
- `get-theme-action.md` (1): `tests/Unit/Actions/Theme/ThemeActionsTest.php` — INV-2 (default `'default'`) senza test
- `get-theme-path-action.md` (1): `tests/Unit/Actions/Theme/ThemeActionsTest.php` — INV-2 senza test
- `get-trans-key-action.md` (2): `tests/Unit/Actions/GetTransKeyActionTest.php` — INV-3: `GetTransKeyActionTest.php:10-19` copre `Action` e `RelationManager`, non `_form_schema` né `Resource`; INV-2: misura una tantum
- `get-view-by-class-action.md` (2): `tests/Unit/Actions/ViewActionsTest.php`, `tests/Unit/Actions/View/GetViewByClassActionTest.php` — nessun test asserisce il nome della vista (`View/GetViewByClassActionTest.php:26`: solo `assertIsString`; `ViewActionsTest.php` mocka `ViewFacade::make`)
- `get-year-options-action.md` (1): `tests/Unit/Actions/Config/GetModuleConfigDataActionTest.php` — INV-1 (ConfigData con `YearsConfigContract`) senza test
- `handle-artisan-act-request-action.md` (3): `tests/Unit/Actions/Artisan/HandleArtisanActRequestActionTest.php` — INV-2: i test coprono 9 act, non `clear`, `debugbar:clear`, `error*`; INV-3 e INV-5 senza test
- `has-column-action.md` (1): `tests/Unit/Actions/Model/HasColumnActionTest.php` — tutti e tre i test catturano `Exception` e asseriscono solo `assertIsBool` (`HasColumnActionTest.php:19-24`, `:33-38`, `:47-52`)
- `is-admin-route-action.md` (3): `tests/Unit/Actions/Route/RouteActionsTest.php`, `tests/Unit/XotExecuteCoverage50Test.php` — INV-1: asserito solo `true`; INV-2: solo menzione in `XotExecuteCoverage50Test.php`; INV-3 senza test
- `is-theme-action.md` (1): `tests/Unit/Actions/Theme/ThemeActionsTest.php` — INV-2 senza test
- `list-main-module-candidates-action.md` (2): `tests/Unit/Datas/XotConfigDataTest.php` — INV-1 (solo moduli abilitati) e INV-3 (ordinamento) non asseriti
- `list-supported-locales-action.md` (2): `tests/Unit/Datas/XotConfigDataTest.php` — il test asserisce solo le chiavi `it` e `en` (`XotConfigDataTest.php:83`)
- `make-pdf-spatie-test-action.md` (3): `tests/Unit/Actions/Pdf/MakePdfSpatieTestActionTest.php` — il test non asserisce formato `a4`, `showBackground`, binari; INV-1 e INV-3 senza test
- `measure-action.md` (3): `tests/Unit/Actions/Debug/MeasureActionTest.php` — INV-1: «una sola volta» non asserito; INV-2: la notifica non è verificata
- `model-class-table-exists-by-model-class-actions.md` (3): `tests/Unit/HasXotTableTest.php` — `HasXotTableTest.php` sostituisce l'Action con un mock `overload:`: non la esegue
- `model-has-column-action.md` (2): `tests/Unit/Actions/ModelHasColumnActionTest.php` — INV-2 (cache per processo) e INV-3 senza test
- `model-table-exists-by-model-class-actions.md` (3): `tests/Unit/HasXotTableTest.php` — `HasXotTableTest.php` sostituisce l'Action con un mock `overload:`: non la esegue
- `pa-design-colors-action.md` (2): `tests/Unit/MetatagDataTest.php` — `MetatagDataTest.php:29` confronta il risultato con l'output della stessa Action
- `parse-print-page-string-action.md` (2): `tests/Unit/Actions/Parse/ParsePrintPageStringActionTest.php` — INV-2 e INV-3: test `->todo()` (`ParsePrintPageStringActionTest.php:19`, `:26`)
- `pdf-engine-enum.md` (1): `tests/Unit/Actions/Pdf/PdfActionsTest.php`, `tests/Unit/XotHundredPercentCoverageTest.php` — solo menzione nei test di copertura
- `pdf-pdf-by-html-action.md` (2): `tests/Unit/Actions/Pdf/PdfActionsTest.php` — `PdfActionsTest.php:16-21`: try/catch su `Throwable` che passa sia col risultato sia con l'errore, nessuna regola asserita
- `range-intersect-action.md` (2): `tests/Unit/Actions/Arr/RangeIntersectActionTest.php` — INV-4: il ramo «b1 > b0» non è asserito; INV-5: il caso residuo non è raggiunto (`RangeIntersectActionTest.php:23-27`: i commenti «Case 6» e «Final fallback» descrivono rami che le asserzioni non eseguono)
- `register-blade-components-action.md` (2): `tests/Unit/Actions/Blade/RegisterBladeComponentsActionTest.php` — le asserzioni (`RegisterBladeComponentsActionTest.php:37`, `:55-58`) riguardano la collezione di input, non il registro Blade
- `register-dynamic-routes-action.md` (5): `tests/Unit/Actions/Route/RegisterDynamicRoutesActionTest.php` — INV-1: asserita la classe `InvalidArgumentException`, non il messaggio; INV-2, INV-3 (`[0-9]+`), INV-4 (prefisso `as`), INV-5 senza test
- `resolve-module-config-data-action.md` (2): `tests/Unit/Actions/Config/GetModuleConfigDataActionTest.php` — INV-2: manca la classe esistente che non estende `Data`; INV-3 senza test
- `safe-array-by-model-cast-action.md` (2): `tests/Unit/Actions/Cast/SafeArrayByModelCastActionTest.php`, `tests/Unit/Actions/Cast/EloquentCastActionsTest.php` — INV-1: asserisce chiavi, non l'uguaglianza con `attributesToArray()`; INV-2: il mock non ha un attributo che fallisce
- `safe-array-cast-action.md` (1): `tests/Unit/Actions/Cast/SafeArrayCastActionTest.php`, `tests/Unit/Actions/Cast/SafeCastActionsTest.php` — INV-5 (nessuna eccezione per i tipi non gestiti) non asserita su tutti i tipi
- `safe-attribute-cast-action.md` (3): `tests/Unit/Actions/Cast/SafeAttributeCastActionTest.php` — INV-1: manca il default del getter su null; INV-3 e INV-4 senza test
- `safe-boolean-cast-action.md` (2): `tests/Unit/Actions/Cast/SafeBooleanCastActionTest.php` — INV-2: `si`, `sì`, `on`, `off` non asseriti nel test citato; INV-3 documenta un bug senza test
- `safe-eloquent-cast-action.md` (1): `tests/Unit/Actions/Cast/SafeEloquentCastActionTest.php`, `tests/Unit/Actions/Cast/SafeObjectEloquentCastActionsTest.php` — INV-3 senza test
- `safe-float-cast-action.md` (3): `tests/Unit/Actions/Cast/SafeFloatCastActionTest.php` — INV-2: INF/NAN asseriti solo da stringa, non da float; INV-3 e INV-4 senza test
- `safe-int-cast-action.md` (2): `tests/Unit/Actions/Cast/SafeIntCastActionTest.php`, `tests/Unit/Actions/Cast/SafeCastActionsTest.php` — INV-3 e INV-4 documentano bug senza test
- `safe-nullable-string-cast-action.md` (2): `tests/Unit/Actions/Cast/SafeNullableStringCastActionTest.php` — INV-1: la stringa vuota non è asserita; INV-2 senza test
- `safe-object-cast-action.md` (3): `tests/Unit/Actions/Cast/SafeObjectCastActionTest.php` — INV-1: `isset` su proprietà null non asserito per `hasProperty`; INV-3: il test lancia `Exception`, non `Error`; INV-4 senza test
- `safe-string-cast-action.md` (1): `tests/Unit/Actions/Cast/SafeStringCastActionTest.php` — INV-3 (nessuna eccezione per nessun tipo) senza test
- `save-array-action.md` (1): `tests/Unit/Actions/ArrayArrActionsTest.php` — INV-1: i test asseriscono `true`, non quale strategia ha scritto il file
- `save-json-array-action.md` (3): `tests/Unit/Actions/ArrayArrActionsTest.php`, `tests/Unit/Actions/Arr/SaveArrayActionsTest.php` — INV-2: formattazione non asserita; INV-3 e INV-4 senza test
- `save-php-array-action.md` (2): `tests/Unit/Actions/ArrayArrActionsTest.php` — INV-4 e INV-5 senza test
- `set-theme-action.md` (1): `tests/Unit/Actions/Theme/ThemeActionsTest.php` — INV-2 senza test
- `start-query-log-action.md` (2): `tests/Unit/Actions/Query/QueryActionsTest.php` — `QueryActionsTest.php:15-19`: l'asserzione sta solo nel catch
- `store-has-many-action.md` (2): `tests/Unit/XotHasManyWidgetCoverageTest.php` — nessun test diretto
- `store-pivot-action.md` (1): `tests/Unit/NoDebugCallsInModuleAppCodeTest.php` — nessun test diretto
- `svg-exists-action.md` (2): `tests/Unit/Actions/File/SvgExistsActionTest.php` — INV-1: «senza interrogare il factory» non asserito; INV-2: caso `true` non asserito
- `trans-collection-action.md` (1): `tests/Unit/Actions/Collection/TransCollectionActionTest.php` — INV-3 (elemento vuoto) senza test
- `update-action.md` (4): `tests/Unit/Actions/Model/Update/CustomRelationActionTest.php` — solo test indiretti (con `UpdateAction` sostituita da uno spy)
- `update-has-many-action.md` (3): `tests/Unit/XotHasManyWidgetCoverageTest.php` — nessun test diretto
- `update-morph-many-action.md` (2): `tests/Unit/Actions/Model/Update/MorphManyActionTest.php` — INV-1: `saved === []` non distingue «`saveMany([])` chiamato»; INV-3 senza test
- `utilities-diff-assoc-recursive-action.md` (3): `tests/Unit/Actions/ArrayArrActionsTest.php` — INV-1: `ArrayArrActionsTest.php:41-48` ha `Assert::fail()` dentro il try con `catch (Exception)`: passa anche senza eccezione; INV-2: confronto lasco e strict non distinti
- `view-path-action.md` (1): `tests/Unit/Actions/File/FileActionsTest.php`, `tests/Unit/Actions/File/ViewPathActionTest.php` — INV-2 senza test

### B. Nessun test citato che esista: da scrivere (130 contratti)

Ordine: prima le aree che scrivono su filesystem o lanciano processi (`File`, `Artisan`, `Actions` radice, `Arr`), poi posta, PDF ed export, poi i servizi esterni (traduzione, Ollama), poi le restanti per numero di contratti.

- **Actions/File** (3): `copy-action`, `download-zip-by-paths-disk-action`, `view-copy-action`
- **Actions/Artisan** (6): `clear-artisan-debugbar-files-action`, `clear-artisan-error-log-action`, `clear-artisan-session-files-action`, `run-artisan-command-action`, `show-artisan-error-log-action`, `show-artisan-route-list-action`
- **Actions** (9): `config-action`, `execute-artisan-command-action`, `generate-pdf-action`, `get-view-action`, `html-action`, `module-action`, `theme-action`, `url-action`, `xot-action`
- **Actions/Arr** (1): `ensure-keys-action`
- **Actions/Mail** (2): `send-mail-by-record-action`, `send-mail-by-records-action`
- **Actions/Pdf** (3): `content-pdf-action`, `download-pdf-by-view-action`, `stream-download-pdf-action`
- **Actions/Pdf/Engine** (2): `spatie-pdf-by-html-action`, `spipu-pdf-by-html-action`
- **Actions/Export** (7): `export-xls-by-lazy-collection`, `export-xls-by-query`, `export-xls-by-view`, `pdf-by-html-action-portrait`, `pdf-by-model-action`, `pdf-by-view-action`, `xls-by-model-class-action`
- **Actions/Import** (1): `import-csv-action`
- **Actions/Translation** (6): `apertium-translate-action`, `base-translate-action`, `deep-l-translate-action`, `google-translate-action`, `my-memory-translate-action`, `systran-translate-action`
- **Actions/AI/Ollama** (2): `chat-ollama-action`, `generate-ollama-action`
- **Actions/Model** (12): `create-morph-to-one-related-model-action`, `delete-table-index-by-model-class-index-name-action`, `filter-relations-action`, `generate-model-by-table-action`, `get-first-model-class-by-model-name-action`, `get-model-class-by-model-name-action`, `get-model-fields-by-model-action`, `get-schema-manager-by-model-class-action`, `get-sicure-array-by-model-action`, `get-table-indexes-by-model-class-action`, `model-get-trans-key-by-model-class-action`, `store-action`
- **Actions/Model/Update** (11): `relation-action`, `update-belongs-to-action`, `update-belongs-to-many-action`, `update-has-many-deep-action`, `update-has-many-through-action`, `update-has-one-action`, `update-morph-one-action`, `update-morph-to-many-action`, `update-morph-to-one-action`, `update-morphed-by-many-action`, `update-pivot-action`
- **Actions/Model/Store** (10): `store-belongs-to-action`, `store-belongs-to-many-action`, `store-has-many-deep-action`, `store-has-many-through-action`, `store-has-one-action`, `store-morph-many-action`, `store-morph-one-action`, `store-morph-to-many-action`, `store-morph-to-one-action`, `store-morphed-by-many-action`
- **Actions/Filament** (9): `auto-label-action`, `get-navigation-item-by-modulename`, `get-panels-navigation-items`, `get-related-resource-class-action`, `get-resource-class-name-by-model-class-action`, `get-sidebar-state-script-action`, `panel-module-action`, `plain-text-from-filament-value-action`, `render-context-navigation`
- **Actions/ModelClass** (7): `fake-seeder-action`, `get-method-body-action`, `guess-morph-pivot-action`, `guess-pivot-action`, `guess-pivot-full-class-action`, `model-class-copy-from-last-year-action`, `select-action`
- **Actions/Filament/Actions** (5): `copy-from-last-year-button`, `export-button`, `filament-actions-copy-from-last-year-action`, `filament-actions-view-copy-action`, `import-button`
- **Actions/View** (5): `get-view-by-model-class-action`, `get-view-dir-action`, `get-view-path-action`, `get-views-siblings-and-self-action`, `view-get-view-name-space-path-action`
- **Actions/Trend/Adapters** (4): `abstract-adapter`, `my-sql-adapter`, `pgsql-adapter`, `sqlite-adapter`
- **Actions/Trend/Format** (4): `base-format-action`, `my-sql-format-action`, `pgsql-format-action`, `sqlite-format-action`
- **Actions/Factory** (2): `get-factory-action`, `get-faker-action`
- **Actions/Panel** (2): `apply-metatag-to-panel-action`, `apply-tenancy-to-panel-action`
- **Actions/Trans** (2): `get-trans-filename-action`, `trans-get-trans-key-by-model-class-action`
- **Actions/Composer** (1): `register-runtime-psr4-namespaces-action`
- **Actions/Design** (1): `get-pa-filament-palette-action`
- **Actions/Filament/Block** (1): `get-view-blocks-options-by-type-action`
- **Actions/Filament/Filter** (1): `get-year-filter`
- **Actions/Generate** (1): `generate-model-by-model-class`
- **Actions/Geo** (1): `get-distance-expression-action`
- **Actions/Html** (1): `html-to-pdf-action`
- **Actions/Query** (1): `get-fieldnames-by-tablename-action`
- **Actions/Route** (1): `get-route-parameters-action`
- **Actions/Testing** (1): `resolve-shared-sqlite-path-action`
- **Actions/Theme** (1): `get-theme-context-action`
- **Actions/Tree** (1): `get-tree-options-by-model-class-action`
- **Actions/Trend** (1): `build-trend-collection-action`
- **Actions/Utilities** (1): `utilities-range-intersect-action`
- **Actions/Xot** (1): `get-tenant-class-action`

### C. Contract di framework (2 contratti, 6 invarianti)

- `bootstrap-provider-registry.md`: `XOT-BOOTSTRAP-INV-2` e `XOT-BOOTSTRAP-INV-3` hanno un test (`tests/Unit/Bootstrap/FolioProviderNotRegisteredTest.php`, `tests/Unit/Bootstrap/ModuleProvidersDeclareTheirNamespaceTest.php`); `XOT-BOOTSTRAP-INV-1` non ne ha.
- `xotbase-classes.md`: `XOT-XOTBASE-INV-1` ha le regole Pest arch di `tests/Arch/ArchitectureTest.php` (righe 29-38 e 165), `XOT-XOTBASE-INV-2` il test dei provider; `XOT-XOTBASE-INV-3` è una voce di review senza controllo.

## Avvertenze

- Gli ID di `save-php-array-action`, `save-json-array-action`, `execute-artisan-command-action` e `send-mail-by-record-action` sono stati rinominati per coincidere con i group che i loro test portavano già (`XOT-SAVE-PHP-INV-N`, `XOT-SAVE-JSON-INV-N`, `XOT-ARTISAN-EXEC-INV-N`, `XOT-MAIL-RECORD-INV-N`); la corrispondenza vecchio→nuovo è scritta sotto la tabella di ciascun contratto. I contratti non erano ancora tracciati in Git e nessun altro documento cita gli ID precedenti.
- Gli altri contratti sono stati riportati al formato `| ID | Regola | Group Pest |` senza riscriverne il contenuto: il testo di ogni regola, i riferimenti a riga e i test citati sono quelli del contratto precedente (colonne «Prova nel codice» e «Test esistente» confluite nella cella Regola come «Codice:» e «Test citato»).
- Riferimenti a riga: «classe a riga N» e «`execute()` a riga N» sono stati ricontrollati contro il sorgente il 2026-11-26 e corretti (128 numeri in 65 contratti, scarto da 1 a 5 righe). Gli intervalli «righe N-M» dentro le tabelle non sono stati ricontrollati contratto per contratto e possono avere lo stesso scarto: fanno fede il nome del metodo e la regola, non il numero.
- Il numero di invarianti dimostrate (93) non è una misura di qualità del codice: dice solo quante promesse hanno un comando `--group` che le prova.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Xot** (repository Git `module_xot_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-02.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.


---

## Fonte: `docs/contracts/_template.md`

---
type: contract
status: proposed
action: <FQCN>
qmd: "template operazione contratto comportamentale"
---

# <operazione> — contratto comportamentale

Classe o superficie: `<FQCN>`  
Riferimento nel codice: `@contract docs/contracts/<file>.md`

## Input

- <input e validazione>

## Output

- <risultato osservabile>

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| `<MODULE>-INV-1` | <regola che deve restare vera> | <test o controllo ripetibile> |

Gli ID sono stabili: un test Pest li usa come `group` (`--group=<MODULE>-INV-1`).

## Effetti collaterali

- <scritture, eventi, chiamate esterne o nessuno>

## Errori

- `<eccezione/status>` — <condizione>

## Non fa

- <confine esplicito del contratto>



---

## Fonte: `docs/contracts/behavioral-contract-template.md`

---
title: "Template per Behavioral Contract"
type: contract-template
module: Xot
owner: Xot
status: active
updated: 2026-11-26
---

# `<scope>` — `<operazione>`

<!-- Copiare questo file per un contratto reale e rinominare in kebab-case.
     Non usare type: contract in questo template: il test documentale lo ignora. -->

```yaml
title: "Contratto — <operazione>"
type: <contract-type>
module: <Module>
action: "<FQCN>"
status: accepted
created: YYYY-MM-DD
updated: YYYY-MM-DD
```

Nel docblock dell'Action aggiungere il riferimento machine-readable:

```text
@see docs/contracts/<contract-file>.md
@contract docs/contracts/<contract-file>.md
```

Ogni riga della tabella `Invarianti` deve avere un ID stabile nel formato
`<SCOPE>-INV-<N>`. Il test Pest associato usa lo stesso valore:
`->group('<SCOPE>-INV-<N>')`.

## Input

- `<parametro>` — tipo, origine e validazione.

## Output

- Valore restituito o stato osservabile dopo l'operazione.

## Invarianti

| ID | Regola verificabile | Group Pest |
| --- | --- | --- |
| `<SCOPE>-INV-1` | `<invariante osservabile>` | `<SCOPE>-INV-1` |

## Effetti collaterali

Descrivere cosa cambia e in quale ordine: transazione, commit, eventi, notifiche,
queue, storage e servizi esterni. Indicare cosa non deve accadere se fallisce.

## Errori

- `<condizione>` — eccezione, risposta o errore osservabile.

## Non fa

- Elencare responsabilità escluse e il documento/codice che le possiede.

## Verifica

```bash
cd laravel
vendor/bin/pest --group=<SCOPE>-INV-1
```

Il contratto va registrato in `docs/contracts/index.md` e aggiornato insieme al
test quando cambia il comportamento.


---

## Fonte: `docs/contracts/bootstrap-provider-registry.md`

# Bootstrap provider registry contract

```yaml
type: framework-contract
owner: bootstrap/providers.php
input: Laravel application bootstrap
output: framework provider registry containing AppServiceProvider
```

## Invariants

- `BOOTSTRAP-PROVIDERS-001`: `bootstrap/providers.php` returns only `App\Providers\AppServiceProvider::class`, matching the Laravel 13 application skeleton.
- `BOOTSTRAP-PROVIDERS-002`: module providers are discovered through Composer and module registration; they are not duplicated in the bootstrap registry.
- `BOOTSTRAP-PROVIDERS-003`: application-specific Filament panel registration remains in `AppServiceProvider`.

## Non-goals

This registry is not a second module provider list and does not replace module service-provider discovery.


---

## Fonte: `docs/contracts/contract-authoring-standard.md`

---
title: "Standard di authoring dei contratti"
type: standard
module: Xot
owner: Xot
status: accepted
created: 2026-11-26
updated: 2026-11-26
qmd: "behavioral contract authoring standard invariants Pest harness receipt contratti azioni"
---

# Standard di authoring dei contratti

Questo documento è il riferimento comune per `docs/contracts/` di tutti i moduli e
temi. Il contratto appartiene al package che possiede l'Action o l'interfaccia; non
si crea un catalogo duplicato nel root. `docs/contracts/` descrive ciò che il codice
promette; `docs/adr/` spiega perché è stata scelta quella forma. Non si documentano
comportamenti ipotetici come se fossero già implementati.

Fonte metodologica: [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop),
in particolare l'indice dei contract e il collegamento tra invarianti e gruppi
Pest. Il progetto adotta la filosofia e i pattern di separazione fra promessa,
prova e receipt, senza copiare l'harness né il suo dominio.

## Quando serve

Scrivere un contratto quando una superficie pubblica persiste dati, modifica stato,
chiama un servizio esterno, invia notifiche, tratta dati personali o garantisce
un'invariante di dominio. Una funzione interna di sola composizione non richiede un
contratto autonomo.

Un'Action che scrive dati, chiama servizi esterni o produce effetti collaterali
ha un file `kebab-case` con:

```yaml
type: `contract`
action: `Modules\\<Module>\\Actions\\<Action>`
```

e, nell'ordine, `Input`, `Output`, `Invarianti`, `Effetti collaterali`,
`Errori`, `Non fa`.

## Formato minimo

Il file usa frontmatter con `type: contract`, `action: <FQCN>` (oppure
`interface: <FQCN>`) e contiene queste sezioni, nello stesso ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il nome è kebab-case, senza date o timestamp. Gli ID delle invarianti sono stabili,
specifici dell'owner e compaiono anche nel gruppo Pest omonimo, quando esiste una
prova automatica.

## Contratti non-Action

Middleware, componenti, interfacce e shell di tema usano un `type` distinto
(`middleware-contract`, `interface-contract`, `presentation-contract`). Devono
indicare `contract: <FQCN>` e collegarsi alla classe con `@see`, ma non devono
essere forzati nel formato delle sei sezioni delle Action.

## Collegamento al codice e alla prova

La classe implementatrice contiene `@see` verso il documento owner e il marker
machine-readable `@contract docs/contracts/<file>.md`. Il test che dimostra
l'invariante usa `->group('<ID>')`; il comando ripetibile va indicato nell'indice
locale del package. Contratto, codice e test cambiano insieme.

`@see` è il riferimento PHPDoc leggibile dagli IDE; `@contract` non è un tag
PHPDoc standard né un attributo eseguibile: è il marker per harness, review e
agenti. Il percorso è relativo alla cartella
owner (`Modules/<M>` o `Themes/<T>`), così il contratto resta portabile nel
repository del modulo. Il marker deve puntare al comportamento realmente
implementato; non sostituisce i test e non autorizza requisiti inventati.

Un contratto può dichiarare `—` per una prova ancora mancante, ma deve descrivere il
debito e il prossimo controllo. Non usare `mixed`, cast o `@phpstan-ignore` per
nascondere una violazione del contratto.

Gli effetti collaterali descrivono anche l'ordine: transazione, commit, eventi,
notifiche, queue, storage e servizi esterni.

## Indici e verifica

Il `README.md` di ogni modulo o tema è l'indice owner-specifico e deve elencare
i file presenti, senza inventare contratti per codice non esistente. La verifica
minima è:

```bash
cd laravel
vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php
vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
```

Un contratto legacy descrive il comportamento corrente e dichiara i difetti;
non è un modello per il codice nuovo. Le responsabilità di un altro modulo
restano fuori dal contratto dell'owner corrente.

## Verifica con l'harness

La prova minima è source-level e resta eseguibile anche se Laravel non fa bootstrap:
i test elencati in «Indici e verifica». L'harness condiviso (`guard`, `.harness/`)
è documentato in [agent-harness](decisions-01.md); `verify-facts` del
workshop non è adottato in questo repository (vedi
[ADR 0018](decisions-01.md)).

La story BMAD del modulo owner conserva il perimetro e le decisioni di lavoro; un
ADR registra solo scelte architetturali difficili da invertire. Il receipt completo
del workshop resta opzionale finché non esiste un test owner-local che lo renda
utile.


---

## Fonte: `docs/contracts/execute-artisan-command-action.md`

---
title: "Contratto — ExecuteArtisanCommandAction"
type: contract
action: "Modules\Xot\Actions\ExecuteArtisanCommandAction"
tags: [contract, action, artisan, process, security]
created: 2026-11-24
updated: 2026-11-24
---

# ExecuteArtisanCommandAction

Sorgente: `app/Actions/ExecuteArtisanCommandAction.php`. Chiamanti: `Xot/app/Filament/Pages/ArtisanCommandsManager.php`
(con `SuperAdminOnlyTrait` e `abort_unless(static::canAccess(), 403)` nel metodo) e
`User/app/Filament/Clusters/Passport/Pages/PassportDashboard.php`.

## Input

- `string $command`: il comando **senza** `php artisan`, comprese eventuali opzioni (`'passport:install --uuids'`).

## Output

- `array{command: string, output: list<string>, status: 'completed'|'failed', exitCode: int}`: le righe di stderr sono
  prefissate da `[ERROR] `.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-ARTISAN-EXEC-INV-1 | Esegue solo stringhe **identiche** a una voce di `$allowedCommands`; altrimenti nessun processo parte. | `XOT-ARTISAN-EXEC-INV-1` |
| XOT-ARTISAN-EXEC-INV-2 | Exit code 0 → `status = 'completed'`; diverso da 0 → `'failed'` con stderr in `output` prefissato `[ERROR]`. | `XOT-ARTISAN-EXEC-INV-2` |
| XOT-ARTISAN-EXEC-INV-3 | Il processo gira in `base_path()` con timeout di 300 secondi. | — |

## Effetti collaterali

- Avvia un processo `php artisan <command>` (`Illuminate\Support\Facades\Process`) e attende la fine, bloccando la
  richiesta. Gli effetti sono quelli del comando: l'elenco comprende `migrate` (schema del database),
  `config:cache`/`route:cache`/`view:cache`/`event:cache`, `queue:restart`, `passport:*` (chiavi e client OAuth).

## Errori

- `Webmozart\Assert\InvalidArgumentException` se `$command` è vuoto.
- `RuntimeException('Comando non consentito: <cmd>')` se non è in elenco.
- `RuntimeException("Errore durante l'esecuzione del comando …")` che avvolge qualsiasi eccezione del processo
  (timeout compreso). Un exit code diverso da 0 **non** è un'eccezione: è `status = 'failed'`.

## Non fa

- Non controlla chi chiama: l'autorizzazione (super-admin) è dei chiamanti, e va ripetuta nel metodo Livewire.
- Non accetta argomenti separati: un'opzione aggiuntiva rende il comando diverso e quindi rifiutato.
- Non trasmette l'output in tempo reale al browser né emette eventi (i dispatch `artisan-command.*` sono stati rimossi:
  vedi il commento in `tests/Unit/Actions/ExecuteArtisanCommandActionTest.php`).
- Non va estesa aggiungendo comandi distruttivi (`migrate:fresh`, `db:wipe`, `db:seed`) all'elenco.


---

## Fonte: `docs/contracts/index.md`

---
title: "Indice contract — Xot"
type: index
status: active
owner: Xot
created: 2026-11-23
updated: 2026-12-24
qmd: "xot contract indice action behavioral contract FQCN docblock"
---

# Indice contract — Xot

Inventario dei contratti del pacchetto **Xot**. Un file per Action o superficie con `type: contract` e `action: "<FQCN>"`, più i contract di framework (`type: framework-contract`) per le classi base e il bootstrap. Il docblock di ogni Action contiene `@contract docs/contracts/<file>.md`; la prova minima di un'invariante è `vendor/bin/pest --group=<ID>` da `laravel/`.

**Stato (2026-12):** per rispettare il tetto di 100 file `.md` in `docs/` (issue #151), gli stub per-Action sono stati consolidati in questo indice e archiviati in [`archive/docs-legacy/contracts/`](../../archive/docs-legacy/contracts/): i collegamenti sotto puntano lì, tranne i cinque contratti locali qui presenti — `execute-artisan-command-action`, `save-array-action`, `save-json-array-action`, `save-php-array-action`, `send-mail-by-record-action` — che restano in `docs/contracts/` perché i docblock `@contract` delle Action risolvono a quel percorso e portano gli ID `<SCOPE>-INV-<N>` dimostrati dai group Pest. In `docs/contracts/` restano anche formato, template e standard.

Formati e regole: [README](contracts-01.md), [contract-authoring-standard](contracts-01.md), [regola Action Behavioral Contract](domain-04.md), decisione [ADR 0012](decisions-01.md).

## Contract delle Action

- [_template](contracts-01.md)
- [ExecuteArtisanCommandAction — contratto](contracts-01.md)
- [SaveArrayAction — contratto](contracts-01.md)
- [SaveJsonArrayAction — contratto](contracts-01.md)
- [SavePhpArrayAction — contratto](contracts-01.md)
- [SendMailByRecordAction — contratto](contracts-01.md)

## Documenti di metodo (non sono contract)

- [contract-authoring-standard](contracts-01.md) — standard di authoring.
- [behavioral-contract-template](contracts-01.md), [0000-template](contracts-01.md), [_template](contracts-01.md) — modelli; gli ID `MODULE-INV-1` e `<SCOPE>-INV-1` sono segnaposto, **non coperto** e da non citare.
- [README](contracts-01.md) — convenzioni del pacchetto.

## Tabella di lavoro

Tabella di lavoro dei contratti `type: contract` **locali** in `docs/contracts/`.
L'inventario completo (inclusi i contratti archiviati in
[`archive/docs-legacy/contracts/`](../../archive/docs-legacy/contracts/)) è la prima parte
di questa pagina; formato e regole in [README.md](contracts-01.md).

| Operazione | Contratto | Classe | Invarianti (group Pest) |
|---|---|---|---|
| Eseguire un comando Artisan da una lista chiusa | [execute-artisan-command-action](contracts-01.md) | `Modules\Xot\Actions\ExecuteArtisanCommandAction` | `XOT-ARTISAN-EXEC-INV-1`, `XOT-ARTISAN-EXEC-INV-2` (dimostrate); `XOT-ARTISAN-EXEC-INV-3` (—) |
| Salvare un array su file in formato php o json | [save-array-action](contracts-01.md) | `Modules\Xot\Actions\Arr\SaveArrayAction` | `XOT-SAVE-ARRAY-INV-1`, `XOT-SAVE-ARRAY-INV-2`, `XOT-SAVE-ARRAY-INV-3` |
| Salvare un array come JSON su file | [save-json-array-action](contracts-01.md) | `Modules\Xot\Actions\Arr\SaveJsonArrayAction` | `XOT-SAVE-JSON-INV-1` (dimostrata); `XOT-SAVE-JSON-INV-2` (—) |
| Salvare un array come file PHP `return [...]` | [save-php-array-action](contracts-01.md) | `Modules\Xot\Actions\Arr\SavePhpArrayAction` | `XOT-SAVE-PHP-INV-1`, `XOT-SAVE-PHP-INV-2`, `XOT-SAVE-PHP-INV-3` |
| Inviare la mail di un record con PDF e log | [send-mail-by-record-action](contracts-01.md) | `Modules\Xot\Actions\Mail\SendMailByRecordAction` | `XOT-MAIL-RECORD-INV-1` (dimostrata); `XOT-MAIL-RECORD-INV-2`, `XOT-MAIL-RECORD-INV-3`, `XOT-MAIL-RECORD-INV-4` (—) |

La prova minima di un'invariante: `vendor/bin/pest --group=<ID>` da `laravel/`.


---

## Fonte: `docs/contracts/save-array-action.md`

---
title: "Contratto — SaveArrayAction"
type: contract
action: "Modules\Xot\Actions\Arr\SaveArrayAction"
tags: [contract, action, file, array, config, translations]
created: 2026-11-24
updated: 2026-11-24
---

# SaveArrayAction

Sorgente: `app/Actions/Arr/SaveArrayAction.php`. Unico punto con cui i moduli scrivono un array su file: file di
traduzione (`Lang/app/Actions/SaveTransAction.php`, `PublishTranslationAction.php`), config dei tenant
(`Tenant/app/Actions/Config/SaveTenantConfigAction.php`), righe JSON dei model "su file"
(`Tenant/app/Actions/Json/{Create,Update,Delete}JsonFileByRecordAction.php`), config di modulo
(`Xot/app/Filament/Resources/ModuleResource/Pages/EditModule.php`).

## Input

- `array<int|string, mixed> $data`: l'array completo da scrivere (non un delta).
- `string $filename`: percorso assoluto del file.
- `string $format`: `'php'` (default) o `'json'`.

## Output

- `bool`: `true` se il file è stato scritto (in pratica sempre: un errore di scrittura è un'eccezione).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-SAVE-ARRAY-INV-1 | Senza `$format` scrive PHP (`<?php … return [...]`) rileggibile con `require` allo stesso array. | `XOT-SAVE-ARRAY-INV-1` |
| XOT-SAVE-ARRAY-INV-2 | Con `'json'` scrive JSON che `json_decode(…, true)` riporta allo stesso array. | `XOT-SAVE-ARRAY-INV-2` |
| XOT-SAVE-ARRAY-INV-3 | Un formato diverso da `php`/`json` è un'eccezione, mai un file scritto in un formato a caso. | `XOT-SAVE-ARRAY-INV-3` |

## Effetti collaterali

- Delega a [SavePhpArrayAction](contracts-01.md) o [SaveJsonArrayAction](contracts-01.md): **sovrascrive**
  il file intero.

## Errori

- `InvalidArgumentException('Formato non supportato: <format>')` per un formato sconosciuto.
- Le eccezioni delle Action delegate (`Safe\Exceptions\FilesystemException`, `JsonException`).

## Non fa

- Non unisce con il contenuto esistente: chi vuole aggiornare una chiave legge, modifica e passa l'array completo.
- Non fa backup, non scrive in modo atomico, non prende lock: due scritture concorrenti sullo stesso file, vince l'ultima.
- Non valida il percorso: chi chiama decide dove si scrive (mai un percorso preso da input utente senza controllo).
- Non invalida cache di config o traduzioni (`config:cache`, cache delle traduzioni): lo fa il chiamante se serve.


---

## Fonte: `docs/contracts/save-json-array-action.md`

---
title: "Contratto — SaveJsonArrayAction"
type: contract
action: "Modules\Xot\Actions\Arr\SaveJsonArrayAction"
tags: [contract, action, file, array, json]
created: 2026-11-24
updated: 2026-11-24
---

# SaveJsonArrayAction

Sorgente: `app/Actions/Arr/SaveJsonArrayAction.php`. Si chiama di solito tramite [SaveArrayAction](contracts-01.md)
con `'json'`; la usano i model che tengono le righe su file JSON del tenant (`Tenant/app/Actions/Json/*`).

## Input

- `array<int|string, mixed> $data`.
- `string $filename`: percorso assoluto.

## Output

- `bool`: `true` a scrittura riuscita.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-SAVE-JSON-INV-1 | Il file decodificato (`json_decode(…, true)`) ritorna esattamente `$data`, anche quando è `[]`. | `XOT-SAVE-JSON-INV-1` |
| XOT-SAVE-JSON-INV-2 | La cartella del file viene creata se manca (installazione nuova di un tenant). | — |

## Effetti collaterali

- `File::ensureDirectoryExists(dirname($filename))`: può creare cartelle.
- `Safe\file_put_contents` con `JSON_PRETTY_PRINT`: sovrascrive il file intero.

## Errori

- `Safe\Exceptions\JsonException` se `$data` non è codificabile (UTF-8 non valido, risorse).
- `Safe\Exceptions\FilesystemException` se il file non è scrivibile.

## Non fa

- Non usa `JSON_UNESCAPED_UNICODE` né `JSON_UNESCAPED_SLASHES`: accenti e `/` escono come `è` e `\/`.
- Non distingue lista da oggetto per un array vuoto: `[]` si scrive come `[]`, mai `{}`.
- Non scrive in modo atomico né prende lock.


---

## Fonte: `docs/contracts/save-php-array-action.md`

---
title: "Contratto — SavePhpArrayAction"
type: contract
action: "Modules\Xot\Actions\Arr\SavePhpArrayAction"
tags: [contract, action, file, array, php, code-style]
created: 2026-11-24
updated: 2026-11-24
---

# SavePhpArrayAction

Sorgente: `app/Actions/Arr/SavePhpArrayAction.php`. Si chiama di solito tramite [SaveArrayAction](contracts-01.md).
Il docblock spiega perché non usa `var_export`/VarExporter sull'array intero: i file scritti (traduzioni, config) sono
poi letti e modificati da persone e devono rispettare lo stile del repository.

## Input

- `array<int|string, mixed> $data`.
- `string $filename`: percorso assoluto; la cartella deve esistere.

## Output

- `bool`: `true` a scrittura riuscita.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-SAVE-PHP-INV-1 | Il file rilletto con `require` ritorna esattamente `$data`. | `XOT-SAVE-PHP-INV-1` |
| XOT-SAVE-PHP-INV-2 | Il file inizia con `<?php` e `declare(strict_types=1);`. | `XOT-SAVE-PHP-INV-2` |
| XOT-SAVE-PHP-INV-3 | Una chiave per riga a ogni livello: un array annidato non è mai scritto inline. | `XOT-SAVE-PHP-INV-3` |

## Effetti collaterali

- `Safe\file_put_contents($filename, …)`: sovrascrive il file intero.

## Errori

- `Safe\Exceptions\FilesystemException` se la cartella non esiste o il file non è scrivibile.

## Non fa

- Non crea la cartella (a differenza di `SaveJsonArrayAction`).
- Non esporta oggetti in modo rileggibile: un valore oggetto passa per `var_export` e produce `\Class::__set_state(...)`;
  passare solo scalari e array.
- Non conserva commenti o formattazione del file precedente.
- Non invalida l'opcache del file scritto.


---

## Fonte: `docs/contracts/send-mail-by-record-action.md`

---
title: "Contratto — SendMailByRecordAction"
type: contract
action: "Modules\Xot\Actions\Mail\SendMailByRecordAction"
tags: [contract, action, mail, pdf, personal-data]
created: 2026-11-24
updated: 2026-11-24
---

# SendMailByRecordAction

Sorgente: `app/Actions/Mail/SendMailByRecordAction.php`. Chiamante: `app/Actions/Mail/SendMailByRecordsAction.php` (un
invio per record). Manda al record il suo PDF via SMTP e registra l'invio nei log del record.

## Input

- `Model $record`: deve avere `email` non vuota, il metodo `myLogs()` e uno tra `msg(string)` e `option(string)`.
- `string $mailClass`: deve essere una classe esistente (controllata con `Assert::classExists`).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| XOT-MAIL-RECORD-INV-1 | Senza `email` sul record nessuna mail parte e nessun log viene scritto: l'eccezione arriva prima di PDF e SMTP. | `XOT-MAIL-RECORD-INV-1` |
| XOT-MAIL-RECORD-INV-2 | Il destinatario è sempre `$record->email`, mai un indirizzo fisso o di debug. | — |
| XOT-MAIL-RECORD-INV-3 | Oggetto e testo vengono da `msg('mail_oggetto'/'mail_testo')` se esiste, altrimenti da `option(...)`. | — |
| XOT-MAIL-RECORD-INV-4 | Il log `act = 'sendMail'` si scrive solo dopo un invio SMTP riuscito. | — |

## Effetti collaterali

- Genera il PDF del record con `Export/PdfByModelAction` (`out: 'path'`, default `filename = 'my_doc.pdf'`,
  `disk = 'cache'`): scrive **sempre lo stesso file** `my_doc.pdf` sul disco `cache`. Due invii concorrenti (es. in coda
  con più worker) possono allegare il PDF di un altro record: per gli invii in parallelo è un rischio di dati personali.
- Invia una mail con il PDF allegato via `Modules\Notify\Datas\SmtpData::make()->send(EmailData)`.
- Scrive una riga di log con `$record->myLogs()->create(['act' => 'sendMail', 'handle' => authId()])`.

## Errori

- `Webmozart\Assert\InvalidArgumentException` se `$mailClass` non esiste.
- `InvalidArgumentException` se manca `email`, `myLogs()`, `msg()`/`option()`, se l'email non è stringa, se il percorso
  del PDF non è stringa o se `myLogs()` non ha `create()`.
- Le eccezioni SMTP e di generazione del PDF risalgono: in quel caso il log non viene scritto.

## Non fa

- Non usa `$mailClass` per costruire la mail (il codice relativo è commentato): l'invio passa da `SmtpData`, la classe
  è solo controllata. Non aggiungere logica che si aspetti un `Mailable`.
- Non va in coda da sola: per l'invio asincrono il chiamante usa `->onQueue()`.
- Non cancella il PDF generato e non usa un nome di file per record.
- Non controlla consensi o preferenze di contatto del destinatario.


---

## Fonte: `docs/contracts/xotbase-classes.md`

---
title: "Contratto delle classi XotBase"
type: base-contract
contract: Modules\\Xot
tags: [xot, xotbase, contratti, ereditarieta, filament, phpstan]
created: 2026-11-19
updated: 2026-11-19
---

# Contratto delle classi XotBase

Xot non e' un modulo come gli altri: e' il modulo delle classi base. Gli altri 18 moduli di questo
monorepo non lo usano, lo **estendono**. Una firma cambiata qui non resta qui.

Questo file dice cosa una classe `XotBase*` **garantisce** a chi la estende e cosa **pretende** in
cambio. Serve a rispondere a una domanda sola, che e' la domanda che rende rischiosa ogni modifica a
questo modulo: *se tocco questo metodo, cosa si rompe negli altri moduli?*

Regola che ne discende, e che vale per chiunque modifichi un file di questo elenco:

> Una correzione che tocca una classe `XotBase*` non e' verificata finche' non gira la suite di
> almeno un modulo consumatore. Il modulo stesso che passa non prova niente.

## Perche' questo file esiste

Tre quarti delle segnalazioni dell'analizzatore statico su Xot non erano difetti del codice di Xot:
erano **contratti non scritti**. Un `@property` che manca su una classe base produce una segnalazione
in ogni modulo che la estende; un tipo di ritorno assente si propaga allo stesso modo. Finche' il
contratto vive solo nella testa di chi ha scritto la classe, ogni consumatore lo indovina, e lo
indovina diverso.

## Le famiglie

### `XotBaseResource` — le Resource Filament

`Modules/Xot/app/Filament/Resources/XotBaseResource.php`

**Garantisce**

- `getModel(): class-string<Model>`. Se la Resource non dichiara `$model`, il modello si deduce dal
  nome (`ContactResource` → `Modules\<Modulo>\Models\Contact`) e si memoizza **per `static::class`**,
  non nella property. La property `$model` di Filament sta sul parent: una Resource che non la
  ridichiara scrive in uno slot condiviso con tutte le altre nella stessa condizione (457 su 571 in
  questo progetto), e la prima risolta detterebbe il modello a tutte. La mappa indicizzata evita la
  contaminazione.
- `getFormClass()`, `getTableClass()`, `getInfolistClass()` risolvono la classe della parte
  (`Schemas\{Model}Form`, `Tables\{Modelli}Table`, `Schemas\{Model}Infolist`) in tre tentativi: nome
  dal modello, nome dalla Resource, Resource registrata per il modello. Il passo 2 serve quando piu'
  Resource condividono un modello.
- `getModuleName(): string` — il nome del modulo dal namespace.
- `trans()` — non lancia mai per una chiave mancante: restituisce `fix:<chiave>`, che e' visibile
  nell'interfaccia e quindi si corregge.
- `getNavigationBadge()` non propaga mai un'eccezione: in caso di errore riporta `'--'` e segnala
  l'eccezione con `report()`. Un badge non deve poter rompere la navigazione.

**Pretende**

- `form()`, `infolist()` e `getFormSchema()` sono **`final`**. Non si sovrascrivono: lo schema si
  scrive nella classe `Schemas\{Model}Form`, che estende `XotBaseResourceForm` e implementa
  `getFormSchema(): array`, dichiarato `abstract` li'.
- `getFormSchemaOld()` **non** e' `final` ed e' un ponte di migrazione: una cinquantina di Resource lo
  sovrascrive ancora. Renderlo `final` o `abstract` fa fallire il bootstrap con
  `Cannot override final method` e blocca anche l'analizzatore statico.
- La classe tabella deve estendere `XotBaseResourceTable` e implementare
  `getTableColumns(): array<string, Column>` (`abstract`).

**Effetto di una modifica qui**: ogni Resource di ogni modulo. E' la classe base piu' estesa del
monorepo.

### `XotBaseResourceTable`, `XotBaseResourceForm` — le parti di una Resource

`XotBaseResourceTable::configure()` rifiuta di essere chiamata sulla classe base
(`LogicException`): va chiamata su una classe concreta. `getResource()` deduce la Resource
proprietaria dal namespace, tagliando su `\Tables\`; `getModelClass()` delega a
`getResource()::getModel()`.

`$tableSearch` e' dichiarata **solo** come `@property` nel docblock di classe, mai come property
vera: chi consuma `HasXotTable` in un contesto Livewire la fornisce a runtime. Dichiararla
ricreerebbe un conflitto di composizione gia' risolto.

### `XotBaseModel` — i modelli

`Modules/Xot/app/Models/XotBaseModel.php`

**Garantisce**

- connessione `xot` come default, `$perPage = 30`, `$snakeAttributes = true`;
- cast comuni (`created_at`, `updated_at`, `deleted_at`, `published_at`, `verified_at` a `datetime`;
  `id`, `uuid`, `created_by`, `updated_by`, `deleted_by` a `string`);
- `factory()` via `HasXotFactory`.

**Attenzione a `getClassName()`**: non deduce il namespace da `static`, lo deduce **dall'oggetto
chiamante** letto nel backtrace. Va invocata come `CriteriOption::getClassName()`, senza `static::`
e senza argomenti. Lancia `RuntimeException` se nel backtrace non c'e' un oggetto il cui nome
contiene `Models\` o `Filament\Resources\`. E' un contratto fragile e poco ovvio: chi lo tocca
controlli i consumatori, non i test di Xot.

### `XotBasePolicy` — le autorizzazioni

`Modules/Xot/app/Models/Policies/XotBasePolicy.php`

**Garantisce** che `before()` conceda tutto a `super-admin` e al ruolo `{modulo}::admin`, ricavato dal
namespace della policy (`Modules\Cms\...` → `cms::admin`). Senza questa regola le policy con
`hasPermissionTo` lanciavano `PermissionDoesNotExist` e i pannelli andavano in 500.

**Pretende** che l'utente implementi `UserContract`. `viewAny()` risponde `false` di default: una
policy che non dichiara nulla **nega**, non concede. Le abilita' Filament non dichiarate sono negate
da `DeniesUndeclaredFilamentAbilities`.

### `XotBaseServiceProvider` — la registrazione di un modulo

`Modules/Xot/app/Providers/XotBaseServiceProvider.php`

**Garantisce** in `boot()`: traduzioni, config, viste, migrazioni, componenti Blade, comandi, asset
pubblici. In `register()`: `RouteServiceProvider` ed `EventServiceProvider` del modulo, piu' le icone
Blade lette da `resources/svg`.

**Trappola nota, non ancora risolta.** `registerConfig()` fa:

```php
$files = File::glob($configPath.'/*.php');
```

`glob` con `*.php` **non e' ricorsivo**: una config annidata (`config/qualcosa/altro.php`) non viene
caricata e nessuno se ne accorge, perche' non c'e' errore — la chiave semplicemente non esiste. E'
gia' costato quattro copie morte di file di configurazione nel modulo Notify. Chi aggiunge una
config a un modulo la tenga **piatta**, oppure si cambi questo metodo e si verifichi su tutti i
moduli.

### `XotBaseMigration` — le migrazioni

`Modules/Xot/app/Database/Migrations/XotBaseMigration.php`

**Trappola nota, non ancora risolta.** `tableUpdate()` **non aggiorna soltanto**:

```php
public function tableUpdate(\Closure $next, ?string $table = null): void
{
    $tableName = $table ?? $this->getTable();

    if (! $this->getConn()->hasTable($tableName)) {
        $this->getConn()->create($tableName, $next);   // <- crea

        return;
    }

    $this->getConn()->table($tableName, $next);
}
```

Se la tabella manca, la **crea** con la sola closure di aggiornamento — cioe' con le colonne che quella
migrazione voleva aggiungere, non con lo schema completo. Da li' in poi la catena delle migrazioni e'
rotta: la migrazione che avrebbe dovuto creare la tabella trova la tabella gia' esistente e non fa
nulla. E' la causa di una catena di migrazioni rotta tracciata in una issue aperta. `tableCreate()`,
invece, si comporta come dice il nome: crea solo se manca, e non tocca una tabella esistente.

### `XotBaseTestCase` — la base dei test

`Modules/Xot/tests/XotBaseTestCase.php`

**Garantisce**

- applicazione avviata **senza** `DatabaseTransactions`: l'isolamento transazionale lo aggiunge il
  `TestCase` di ciascun modulo, dichiarando le proprie `$connectionsToTransact`;
- `refreshDatabase()` **svuotato di proposito**: nessun `TestCase` di modulo puo' lanciare
  `migrate:fresh`. I dati dei database di test sono dati veri;
- `withoutVite()` e `Process::fake(['composer *' => ...])` attivi in `setUp()`: nei test `composer`
  non parte mai (un `composer dump-autoload` vero riscriverebbe `vendor/composer/autoload_psr4.php` e
  i moduli successivi non troverebbero piu' il proprio `TestCase`);
- `tearDown()` chiude e ripulisce tutte le connessioni, ingoiando gli errori per non mascherare il
  fallimento vero del test;
- aiutanti tipizzati che evitano il `mixed`: `getAction()`, `mockService()`, `createUnitMock()`,
  `singleExpectation()`.

**Debito dichiarato.** La classe espone una decina di property `public mixed` (`$action`, `$model`,
`$widget`, `$record`, ...) con i rispettivi `@property` nel docblock. Esistono perche' i test Pest
scrivono `$this->qualcosa` dentro le closure, e senza quelle property l'analizzatore statico segnala
`property.notFound`. **Non e' un modello da imitare**: ogni property aggiunta qui e' un `mixed` che
tutti i moduli ereditano. Un test che ha bisogno di uno stato fra `beforeEach` e il corpo lo tenga
in una variabile locale o in una funzione del file di test, non in una nuova property della base.

## Come verificare una modifica a una classe XotBase

```bash
cd laravel

# 1. l'analizzatore, sul modulo e su un consumatore
COMPOSER_ALLOW_SUPERUSER=1 ./vendor/bin/phpstan analyse Modules/Xot Modules/Quaeris \
    --memory-limit=-1 --no-progress

# 2. la suite di Xot
./vendor/bin/pest --test-directory=Modules/Xot/tests

# 3. almeno una suite consumatrice
./vendor/bin/pest --test-directory=Modules/Quaeris/tests

# 4. lo stile
./vendor/bin/pint --quiet <i file toccati>
```

`COMPOSER_ALLOW_SUPERUSER=1` non e' facoltativo: da root composer disattiva i plugin,
`composer-merge-plugin` non unisce i `Modules/*/composer.json` e l'analisi gira su un autoload che non
conosce i namespace dei moduli.

Nel messaggio di commit va scritto **quali moduli consumatori** sono stati verificati.

## Riferimenti

- [Contratti](contracts-01.md) — indice dei contratti del modulo
- [ADR: Action invece di Service](decisions-01.md)
- [ADR: test di architettura con Pest arch](decisions-01.md)

## Bootstrap provider registry contract

```yaml
type: framework-contract
owner: bootstrap/providers.php
input: Laravel application bootstrap
output: framework provider registry containing AppServiceProvider
```

### Invariants

- `BOOTSTRAP-PROVIDERS-001`: `bootstrap/providers.php` returns only `App\Providers\AppServiceProvider::class`, matching the Laravel 13 application skeleton.
- `BOOTSTRAP-PROVIDERS-002`: module providers are discovered through Composer and module registration; they are not duplicated in the bootstrap registry.
- `BOOTSTRAP-PROVIDERS-003`: application-specific Filament panel registration remains in `AppServiceProvider`.

### Non-goals

This registry is not a second module provider list and does not replace module service-provider discovery.
