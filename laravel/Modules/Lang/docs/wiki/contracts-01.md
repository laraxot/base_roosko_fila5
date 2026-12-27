# contracts-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/contracts/README.md`

---
title: "Contratti del modulo Lang"
type: index
tags: [contracts, actions, interfaces, lang, translations]
module: Lang
created: 2026-11-18
updated: 2026-12-08
qmd: "contratti lang metodo harness contratto comportamento action input output invarianti effetti collaterali stato copertura backlog"
---

# Contratti del modulo Lang

Cosa promette la superficie pubblica di questo pacchetto: le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali — in particolare quelle che **scrivono file di lingua** o decidono il testo di ogni componente Filament, le uniche del modulo che possono rompere la produzione (un file di lingua con errore di sintassi = 500 su ogni pagina che lo carica) o sporcare l'albero dei sorgenti — e le interfacce (`app/Contracts`). La superficie include anche il language switcher, che è un contratto di presentazione e non di Action.

Un contratto descrive una singola operazione pubblica con effetti collaterali, chiamate esterne o invarianti di dominio. Documenta il comportamento osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto. Documenta il comportamento di oggi, anche dove è discutibile: i difetti stanno in «Limiti noti», non nascosti.

Leggili prima di chiamare o modificare una di queste Action. Le invarianti con group si verificano con
`cd laravel && vendor/bin/pest Modules/Lang/tests --group=<ID>`; `—` è debito dichiarato.

## Formato del contratto

Un file per Action, nome in kebab-case della classe (`save-trans-action.md`), frontmatter `type: contract`, `action: <FQCN>`, `module`, `status`, `updated`, e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Più, dove serve, `## Limiti noti`. La tabella delle invarianti ha le colonne `| ID | Regola | Group Pest |`.

Ogni invariante ha un ID stabile nel formato `LANG-<AREA>-INV-N` (es. `LANG-SAVETRANS-INV-4`); il test Pest corrispondente usa lo stesso ID come group (`vendor/bin/pest --group=LANG-SAVETRANS-INV-4`). Dove nessun test lo prova, la colonna «Group Pest» dice «— (non dimostrato)». La classe implementatrice contiene `@see docs/contracts/<file>.md` e `@contract docs/contracts/<file>.md` (il marker verificato dai test; la riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare); contratto, codice e test cambiano nello stesso commit.

Regola: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md). Nome delle Action: `Get*`, mai `Resolve*` ([Xot ADR 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).

## Indice

Le tre Action a maggior rischio:

- [AutoLabelAction](contracts-01.md) — etichette e testi di ogni componente Filament dal file di lingua del modulo chiamante; salva solo le etichette mancanti.
- [SaveTransAction](contracts-01.md) — scrive una chiave nel file di lingua: `execute()` solo dove l'interruttore lo permette, `persist()` sempre (pannello).
- [CleanPlaceholderTranslationsAction](contracts-01.md) — toglie dai file «solo dati» i segnaposto uguali al nome del campo; cancella i file `.php` senza nome.

Tutte le Action:

| Contratto | Classe | Invarianti (con group / totali) | Chiamanti in produzione |
|---|---|---|---|
| [auto-label-action](contracts-01.md) | `Actions\Filament\AutoLabelAction` | 3 / 6 | `LangServiceProvider::registerFilamentLabel()` |
| [clean-placeholder-translations-action](contracts-01.md) | `Actions\CleanPlaceholderTranslationsAction` | 3 / 4 | comando `lang:clean-placeholders` |
| [get-all-module-translation-action](contracts-01.md) | `Actions\GetAllModuleTranslationAction` | 1 / 1 | nessuno (duplicato del successivo) |
| [get-all-translation-action](contracts-01.md) | `Actions\GetAllTranslationAction` | 1 / 1 | `Models\Traits\TranslationFileRowLoader` |
| [get-default-translatable-locale-action](contracts-01.md) | `Actions\GetDefaultTranslatableLocaleAction` | 3 / 3 | `TranslationFileResource`, `LangBaseResource`, `LocaleSwitcherRefresh` |
| [get-translatable-locales-action](contracts-01.md) | `Actions\GetTranslatableLocalesAction` | 2 / 3 | `TranslationFileResource`, `LangBaseResource`, `EditTranslationFile`, `LocaleSwitcherRefresh` |
| [get-trans-path-action](contracts-01.md) | `Actions\GetTransPathAction` | 1 / 3 | `SaveTransAction` |
| [list-locale-options-action](contracts-01.md) | `Actions\ListLocaleOptionsAction` | 2 / 3 | `SettingPage`, `LocaleSwitcherRefresh` |
| [merge-translations-action](contracts-01.md) | `Actions\MergeTranslationsAction` | 1 / 2 | nessuno |
| [publish-translation-action](contracts-01.md) | `Actions\PublishTranslationAction` | 2 / 2 | nessuno |
| [read-translation-file-action](contracts-01.md) | `Actions\ReadTranslationFileAction` | 4 / 4 | `WriteTranslationFileAction` (solo `toPhp`) |
| [record-missing-translation-action](contracts-01.md) | `Actions\Translation\RecordMissingTranslationAction` | 1 / 2 | `TranslatorAdapter` (non registrato) |
| [save-trans-action](contracts-01.md) | `Actions\SaveTransAction` | 9 / 9 | `AutoLabelAction`, `EditTranslationFile` |
| [sync-translations-action](contracts-01.md) | `Actions\SyncTranslationsAction` | 1 / 4 | nessuno |
| [trans-array-action](contracts-01.md) | `Actions\TransArrayAction` | 3 / 3 | export Xot (`CollectionExport`, `XotBaseExporter`) |
| [trans-collection-action](contracts-01.md) | `Actions\TransCollectionAction` | 2 / 2 | export Xot (`QueryExport`, `LazyCollectionExport`) |
| [write-translation-file-action](contracts-01.md) | `Actions\WriteTranslationFileAction` | 3 / 4 | nessuno |

Origine dei numeri: conteggio delle righe `| LANG-…-INV-N |` di ogni file; «con group» = la colonna Group Pest non dice «non dimostrato». Il conteggio si rifà da `laravel/Modules/Lang` con `grep -c "^| LANG-" docs/contracts/*.md` (invarianti) e `grep -rho "group('LANG-[A-Z]*-INV-[0-9]*" tests | sort -u | wc -l` (group distinti nei test).

## Language switcher

Contratti di presentazione (non Action): tre documenti sullo stesso componente (`LanguageSwitcher` e `LanguageSwitcherWidget`), tre livelli sulla stessa superficie.

| Contratto | Classe | Cosa copre | Invarianti (con group / totali) |
|---|---|---|---|
| [language-switcher](contracts-01.md) | `View\Components\LanguageSwitcher` (dati alla vista) | In inglese: ogni lingua è un'ancora normale, link dall'URL localizzato del widget, lingua corrente con `aria-current="page"`. | 1 / 2 |
| [language-switcher-component](contracts-01.md) | `View\Components\LanguageSwitcher` (markup della vista) | View Blade stateless con URL preparati dal widget. | 2 / 4 |
| [language-switcher-view-data](contracts-01.md) | `Filament\Widgets\LanguageSwitcherWidget` | Cosa restituisce `getAvailableLocales()` (codice, nomi, bandiera, URL già localizzato); la vista non dipende da Livewire. | 5 / 7 |

I vecchi ID `LANG-SWITCHER-001..003` di `language-switcher.md` non esistono più: sono `LANG-SWITCHER-INV-N`, `LANG-SWITCHVIEW-INV-N` e `LANG-SWITCHWIDGET-INV-N`.

## Stato di copertura

Misura del 2026-11-26.

- 20 contratti (17 Action, 3 di presentazione); tutte le Action di `app/Actions` hanno un contratto, tranne le due `Resolve*` (vedi sotto).
- 69 invarianti, 50 con group Pest (72 %), 19 senza. I group provati sono 50 e coincidono con gli ID dei contratti.
- «Con group» non vuol dire «provata a fondo»: i test di `AutoLabelAction` per i rami `INV-4..6`, di `GetAllTranslationAction` (`count >= 0`) e di `GetTransPathAction` (parte locale) asseriscono poco; le note stanno in «Limiti noti» di ciascun contratto.
- Pest non è stato eseguito in questa revisione (vincolo del lavoro): i group sono stati aggiunti per sostituzione puntuale e controllati con `php -l`, ma non ho il verde dei test. In particolare il test `LanguageSwitcher blade component empty branch when disabled` (`tests/Unit/LangHundredPercentCoverageTest.php:649`) si aspetta una vista che oggi il codice non può produrre (vedi `language-switcher.md`, «Limiti noti»): è verosimilmente rosso.

## Backlog contract

Superfici che scrivono, ma senza contratto proprio:

- `Casts/LangField::set()` (`app/Casts/LangField.php:41-48`): scrive su un modello con `$post->save()`.
- `Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php:137`: ingresso del pannello di traduzione, chiama `SaveTransAction::persist()` (il contratto è sull'Action, non sulla pagina).
- `Console/Commands/CleanPlaceholderTranslationsCommand` (`lang:clean-placeholders`): cancella e riscrive file di lingua; il comportamento è nel contratto dell'Action, non c'è un contratto sul comando (opzioni, codici d'uscita).
- `Adapters/TranslatorAdapter` (`app/Adapters/TranslatorAdapter.php:102`): scrive nel DB tramite `RecordMissingTranslationAction`, ma non è registrato.

Classi senza chiamanti, candidate alla rimozione (nessun test né contratto da perdere; decide il proprietario del modulo):

- `app/Actions/ResolveDefaultTranslatableLocaleAction.php` e `app/Actions/ResolveTranslatableLocalesAction.php`: nome vietato da Xot ADR 0016, sostituite da `GetDefaultTranslatableLocaleAction` e `GetTranslatableLocalesAction`. Prova: da `laravel/`, `rg "ResolveDefaultTranslatableLocale|ResolveTranslatableLocales" Modules Themes app config routes database -g '*.php' -g '*.blade.php'` trova solo i due file e il richiamo della prima verso la seconda. Restano citate in `docs/bmad/architecture.md`.
- `GetAllModuleTranslationAction`, `MergeTranslationsAction`, `PublishTranslationAction`, `SyncTranslationsAction`, `WriteTranslationFileAction`: solo test e docs, nessun chiamante in produzione (comando di prova per ciascuna nella sezione «Non fa» del suo contratto).

## Backlog test

Invarianti con contratto ma senza group Pest (19), da scrivere:

| ID | Cosa asserire |
|---|---|
| `LANG-AUTOLABEL-INV-4` | sezione senza titolo: segmento `empty` ma valore vuoto salvato, mai «empty» |
| `LANG-AUTOLABEL-INV-5` | azione con traduzione uguale al nome: etichetta di Filament invariata |
| `LANG-AUTOLABEL-INV-6` | traduzione array: etichetta `FIX:<chiave>` |
| `LANG-AUTOLABEL-INV-7` | la vista dell'azione resta quella di Filament (niente `button()`/`iconButton()` forzati) |
| `LANG-CLEAN-INV-4` | con `$dryRun` nessun file scritto né cancellato |
| `LANG-LOCOPT-INV-3` | bandiera vuota se il regionale non ha paese a due lettere |
| `LANG-MERGE-INV-2` | fusione superficiale: l'array annidato successivo sostituisce il precedente |
| `LANG-MISS-INV-1` | stessa chiave due volte: una sola riga |
| `LANG-PATH-INV-2` | generatore che lancia: percorso `base_path('Modules/<m>/lang')` |
| `LANG-PATH-INV-3` | la cartella usa `app()->getLocale()` |
| `LANG-SWITCHER-INV-2` | `canView()` falso: vista `lang::components.empty` (oggi irraggiungibile) |
| `LANG-SWITCHVIEW-INV-3` | `aria-current="page"` sulla lingua corrente |
| `LANG-SWITCHVIEW-INV-4` | `<details>`/`<summary>` nativi, nessun JavaScript obbligatorio |
| `LANG-SWITCHWIDGET-INV-3` | `UnsupportedLocaleException`: URL `/<codice>` |
| `LANG-SWITCHWIDGET-INV-5` | lingua non supportata: nessun redirect |
| `LANG-SYNC-INV-1` | un valore già presente nel target non si sovrascrive |
| `LANG-SYNC-INV-3` | il file target si riscrive sempre |
| `LANG-SYNC-INV-4` | `translations_added` conta solo le chiavi di primo livello |
| `LANG-TRANSLOC-INV-2` | valori non stringa o vuoti scartati |
| `LANG-WRITE-INV-1` | backup del file esistente in `storage/app/backups/translations/` |

Test deboli da rafforzare (hanno group ma asseriscono poco): `GetAllTranslationActionTest` (`count >= 0`), parte «locale» di `GetTransPathActionTest`, `converts array elements to strings without transKey` di `TransArrayActionTest` (solo conteggio), `LangHundredPercentCoverageTest.php:163` che mocka `File::glob` mentre le Action usano `Safe\glob` (il mock non ha effetto).

## Indici e template

- index.md / index.md — inventario machine-readable (due file identici, che differiscono solo per le maiuscole: su filesystem insensibili alle maiuscole collidono; l'unificazione è una decisione aperta).
- [_template.md](contracts-01.md) — template `type: contract` con `action: <FQCN>` e le sei sezioni.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Lang** (repository Git `module_lang_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](decisions-01.md).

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

## Fonte: `docs/contracts/auto-label-action.md`

---
title: "Contratto — AutoLabelAction"
type: contract
action: "Modules\\Lang\\Actions\\Filament\\AutoLabelAction"
module: Lang
status: accepted
tags: [contract, action, filament, translations, labels]
created: 2026-11-24
updated: 2026-12-03
qmd: "AutoLabelAction etichetta automatica Filament componente chiave traduzione chiamante stack debug_backtrace label helperText icon LANG-AUTOLABEL"
related:
  - ../adr/0004-filament-labels-from-module-translation-files.md
  - ../adr/0003-filament-labels-are-autoconfigured-by-lang-provider.md
  - ../adr/0004-filament-labels-from-module-translation-files.md
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../../app/Providers/LangServiceProvider.php
  - ../../tests/Feature/AutoLabelActionContractTest.php
---

# AutoLabelAction

Dà a ogni componente Filament (campo, colonna, filtro, entry, step, sezione, azione) l'etichetta e i testi presi dal
file di lingua del modulo che lo usa. È applicata a **tutti** i componenti da `LangServiceProvider::registerFilamentLabel()`
con `configureUsing()` (`app/Providers/LangServiceProvider.php:48-145`). Perché: [ADR 0003](decisions-01.md)
e [ADR 0004](decisions-01.md).
Sorgente: `app/Actions/Filament/AutoLabelAction.php:32-284`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php` (oppure `--group=LANG-AUTOLABEL-INV-1`).

## Input

| Parametro | Tipo | Note |
|---|---|---|
| `$component` | `Field\|Entry\|BaseFilter\|Column\|Step\|Action\|Section` | il componente appena creato |
| `$type` | `string` | `label` (default), `placeholder`, `helperText`, `description`, `heading`, `icon`, `tooltip` |

La chiave nasce dalla classe chiamante: `findCallerFrame()` scarta due frame del backtrace (`:73-74`) e prende il primo che è
un oggetto o una classe `Modules\…` concreta diversa dal componente (`:76-97`); la classe diventa chiave con Xot
`GetTransKeyAction` (es. `blog::article`, `:159`). Senza frame, la chiave è `lang::txt` (`:161`). Poi
`<chiave>.fields.<nome>.<tipo>` (`sections.<titolo>`, `steps.<etichetta>`, `actions.<nome>`), con il tipo in snake_case (`:200`).

## Output

- Lo stesso componente, modificato sul posto (anche quando non cambia niente).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-AUTOLABEL-INV-1 | Se la chiave esiste nel file di lingua del modulo chiamante, il suo valore diventa l'etichetta (o il testo del tipo chiesto). Se cade, i pannelli mostrano il nome del campo. | `LANG-AUTOLABEL-INV-1` |
| LANG-AUTOLABEL-INV-2 | Una chiave mancante si chiede di salvarla (`SaveTransAction::execute`) solo per `label` (`:216`): mai per placeholder, testo d'aiuto, descrizione; e quei testi restano vuoti. Se cade, nei campi compare il nome del campo come testo d'aiuto. | `LANG-AUTOLABEL-INV-2` |
| LANG-AUTOLABEL-INV-3 | Un testo ausiliario (placeholder, helperText, …) uguale al nome del campo non si applica (`:219-221`). | `LANG-AUTOLABEL-INV-3` |
| LANG-AUTOLABEL-INV-4 | Una sezione senza titolo usa il segmento `empty` ma salva il valore vuoto, mai la parola «empty» (`:176-184`). Se cade, la sezione mostra «empty» come intestazione. | — (non dimostrato) |
| LANG-AUTOLABEL-INV-5 | Un'etichetta uguale al nome del componente (`executed_price`, `edit`) non si applica: resta quella di Filament; vale per tutti i tipi tranne `icon` (che per le azioni resta compreso). Se cade, nei form compaiono nomi di colonna (module_trade_fila5#36). | `LANG-AUTOLABEL-INV-5` |
| LANG-AUTOLABEL-INV-6 | Una traduzione che è un array, non una stringa, produce l'etichetta `FIX:<chiave>`, visibile, invece di un errore (`:227-231`). | — (non dimostrato) |
| LANG-AUTOLABEL-INV-7 | Etichette, icone e tooltip soltanto: l'aspetto di un'azione (pulsante, icona, link, voce di menu) non cambia mai, né qui né nel `configureUsing` di `LangServiceProvider`. Lo decidono Filament per contesto (azioni di riga e «Reimposta» dei filtri come link, voci di un `ActionGroup` come menu) e il codice che crea l'azione. Se cade, ogni azione torna un pulsante pieno: «Reimposta» dei filtri in rosso pieno, «Modifica»/«Elimina» pieni su ogni riga, pulsanti dentro i menu (audit UI/UX Roosko, base_roosko_fila5#35). | `LANG-AUTOLABEL-INV-7` |

## Effetti collaterali

In ordine:

1. `debug_backtrace()` a ogni componente creato (`:73`): costo misurabile nelle pagine con molte colonne.
2. `GetTransKeyAction::execute()` per ricavare la chiave dalla classe chiamante.
3. `trans($label_key)` (lettura del file di lingua).
4. Solo per `label` con chiave mancante: `SaveTransAction::execute()` (`:216-218`), che scrive nel file di lingua solo dove
   l'interruttore lo permette (vedi [save-trans-action](contracts-01.md)).
5. Modifica del componente (`label()`, `placeholder()`, `helperText()`, `icon()`, …). L'icona si applica solo se l'SVG esiste; la vista dell'azione non si tocca (INV-7: fino al 2026-12-26 qui si chiamava `iconButton()` e il provider forzava `button()` su tutte le azioni).

## Errori

- Frame chiamante trovato ma senza `object` né `class` utilizzabile: il componente torna invariato, nessuna eccezione e nessuna
  scrittura (`:132-157`). Prima di questa versione lanciava `\Exception('No object class found')`: il vecchio testo del
  contratto era superato.
- Un `Step`, o un campo/azione senza nome stringa, fa fallire `Webmozart\Assert` (`:171`, `:191`, `:196`).
- Traduzione non stringa: etichetta `FIX:<chiave>` (INV-6), non un'eccezione.

## Non fa

- Non traduce i testi passati esplicitamente con `->label('…')`: il `configureUsing` gira alla creazione, una
  `->label()` successiva vince. Per questo nelle Resource non si scrivono etichette a mano: si aggiunge la chiave al file.
- Non crea le chiavi di placeholder, helper text o descrizione: vanno scritte a mano nel file di lingua.
- Non pulisce i segnaposto salvati in passato: lo fa [CleanPlaceholderTranslationsAction](contracts-01.md).
- Non è la classe omonima `Modules\Xot\Actions\Filament\AutoLabelAction`: quella non è registrata in `configureUsing`.

## Limiti noti

- La chiave dipende dalla posizione nello stack: spostare un form in un'altra classe, o cambiare lo scarto `2` di
  `findCallerFrame()` (`:74`), riscrive le chiavi e quindi i file di lingua su disco.
- INV-4 e INV-6 non hanno un test che le provi: i test esistenti che esercitano quei rami
  (`tests/Unit/LangFinalGapsTest.php:321`, `LangCoverageGapsTest.php:359`, `LangHundredPercentCoverageTest.php:438`) asseriscono solo
  che `execute()` restituisca lo stesso oggetto componente, cosa che vale in ogni ramo.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Filament/AutoLabelAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/clean-placeholder-translations-action.md`

---
title: "Contratto — CleanPlaceholderTranslationsAction"
type: contract
action: "Modules\\Lang\\Actions\\CleanPlaceholderTranslationsAction"
module: Lang
status: accepted
tags: [contract, action, translations, lang-files, cleanup]
created: 2026-11-24
updated: 2026-11-26
qmd: "CleanPlaceholderTranslationsAction segnaposto helper_text placeholder label uguale al nome campo file lingua pulizia LANG-CLEAN"
related:
  - auto-label-action.md
  - ../../app/Actions/CleanPlaceholderTranslationsAction.php
  - ../../app/Console/Commands/CleanPlaceholderTranslationsCommand.php
  - ../../tests/Feature/CleanPlaceholderTranslationsActionTest.php
---

# CleanPlaceholderTranslationsAction

Toglie dai file di lingua le «traduzioni segnaposto» che `AutoLabelAction` scriveva in passato: `helper_text`,
`placeholder`, `description`, `tooltip`, `label`, `heading`, `hint` (`PLACEHOLDER_TYPES`, `:32`) uguali al nome del campo che li
contiene (comparivano in produzione come «route», «postal_code» sotto i campi). Chiamante verificato:
`php artisan lang:clean-placeholders {moduli?*} {--dry-run}` (`app/Console/Commands/CleanPlaceholderTranslationsCommand.php:19`).
Sorgente: `app/Actions/CleanPlaceholderTranslationsAction.php:28-151`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/CleanPlaceholderTranslationsActionTest.php`.

## Input

- `string $directory`: cartella da visitare ricorsivamente (di solito `lang/` di un modulo).
- `bool $dryRun = false`: solo elenco, nessuna scrittura.

## Output

- `array{files: list<string>, removed: int}`: file toccati (o da toccare) e numero di voci tolte, compresi i gruppi
  rimasti vuoti (`:115-118`). Cartella inesistente = `['files' => [], 'removed' => 0]` (`:41-43`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-CLEAN-INV-1 | Si toglie solo una voce di tipo segnaposto il cui valore è uguale alla chiave del gruppo che la contiene (`:125`); le traduzioni vere restano; un gruppo rimasto vuoto si toglie. Se cade, si perdono traduzioni vere. | `LANG-CLEAN-INV-1` |
| LANG-CLEAN-INV-2 | Un file che non è «solo dati» (variabili, funzioni, `new`, `::`, `use`, include, operatori: `isPureData`, `:83-104`) non si riscrive. Se cade, un file con logica resta «congelato» al valore calcolato qui. | `LANG-CLEAN-INV-2` |
| LANG-CLEAN-INV-3 | I file chiamati solo `.php` (senza nome) si cancellano (`:52-58`). | `LANG-CLEAN-INV-3` |
| LANG-CLEAN-INV-4 | Con `$dryRun` nessun file viene scritto o cancellato (`:54-56`, `:75-77`); il risultato è lo stesso. | — (non dimostrato) |

## Effetti collaterali

In ordine, per ogni file `.php` della cartella:

1. `unlink` dei file `.php` senza nome (solo se non `$dryRun`).
2. `file_get_contents` + controllo «solo dati» (`isPureData`).
3. `include` del file che passa il controllo (`:64`).
4. Se ci sono voci da togliere e non `$dryRun`: riscrittura con `<?php declare(strict_types=1); return [...]` (`:76`, formattazione
   propria: commenti e allineamenti originali si perdono).

## Errori

- Errori di lettura, scrittura o cancellazione escono come eccezioni PHP: un file a metà non viene ripristinato.

## Non fa

- Non tocca i file con logica: restano da pulire a mano.
- Non conosce le lingue né i moduli: lavora sulla cartella che riceve (il comando sceglie i moduli).
- Non impedisce che i segnaposto tornino: lo garantisce [AutoLabelAction](contracts-01.md) (LANG-AUTOLABEL-INV-2).
- Non fa backup: usarla su un albero sotto git e controllare il diff.

## Limiti noti

- Un gruppo che era già vuoto prima della pulizia viene tolto e contato in `removed` come un segnaposto (`:115-118`).
- INV-4 non è provata: l'unico test esistente chiama `execute($dir)` senza `$dryRun`.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/CleanPlaceholderTranslationsAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/get-all-module-translation-action.md`

---
title: "Contratto — GetAllModuleTranslationAction"
type: contract
action: "Modules\\Lang\\Actions\\GetAllModuleTranslationAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetAllModuleTranslationAction elenco file lingua moduli locale sessione glob key path LANG-ALLMOD"
---

# GetAllModuleTranslationAction

Elenca i file di lingua di tutti i moduli per la lingua corrente. Sorgente: `app/Actions/GetAllModuleTranslationAction.php:20-59`.
Il corpo è identico a [get-all-translation-action](contracts-01.md) (`diff` dei due file: cambiano solo nome classe e
riga `@contract`): è un duplicato.

Test: `cd laravel && vendor/bin/pest --group=LANG-ALLMOD-INV-1`.

## Input

- Nessun argomento. Legge `session('locale')`: se è `it` o `en`, imposta la locale dell'app con `app()->setLocale()` (`:31-34`).

## Output

- `list<array{key: string, path: string}>`: `key` = `<modulo minuscolo>::<nome file senza .php>`, `path` = percorso assoluto
  (`:46-53`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-ALLMOD-INV-1 | Elenca i file `Modules/*/lang/<locale>/*.php` con chiave `<modulo minuscolo>::<file>`, usando la locale corrente dopo l'eventuale override di sessione. Se cade, l'editor mostra file di una lingua diversa da quella chiesta. | `LANG-ALLMOD-INV-1` |

## Effetti collaterali

- `app()->setLocale()` quando la sessione ha `it` o `en`: effetto globale sulla richiesta, non solo sul risultato.
- Sola lettura del filesystem (`Safe\glob`, `:37`).

## Errori

- Nessuna eccezione propria. Voci non stringa del glob vengono saltate (`:42-44`).

## Non fa

- Il percorso è fisso su `base_path('Modules/...')`: non usa il generatore dei moduli.
- Non verifica che il file sia leggibile o valido.
- Non ha chiamanti nel codice di produzione: `rg GetAllModuleTranslationAction` fuori da `tests/` e `docs/` trova solo il docblock
  di `GetAllTranslationAction`. Candidata alla rimozione (decisione del proprietario del modulo).

## Limiti noti

- Il test che porta il group (`tests/Unit/LangHundredPercentCoverageTest.php:159`) mocka `File::glob`, ma l'Action usa
  `Safe\glob`: il mock non ha effetto e l'esito dipende dall'albero reale di `Modules/*/lang/en`. Prova l'override di sessione e
  la forma `modulo::file`, non il caso «voce non stringa».


---

## Fonte: `docs/contracts/get-all-translation-action.md`

---
title: "Contratto — GetAllTranslationAction"
type: contract
action: "Modules\\Lang\\Actions\\GetAllTranslationAction"
module: Lang
status: accepted
updated: 2026-12-26
qmd: "GetAllTranslationAction elenco file traduzione moduli locale sessione TranslationFileRowLoader LANG-ALLTRANS"
---

# GetAllTranslationAction

Elenca i file di traduzione di tutti i moduli per la lingua corrente: è la sorgente delle righe del modello `TranslationFile`
(Sushi) usato dall'editor Lang. Sorgente: `app/Actions/GetAllTranslationAction.php:20-59`. Corpo identico a
[get-all-module-translation-action](contracts-01.md): duplicato.

Test: `cd laravel && vendor/bin/pest --group=LANG-ALLTRANS-INV-1`.

## Input

- Nessun argomento. Stessa lettura di sessione e stesso `setLocale` di `get-all-module-translation-action` (`:31-34`).

## Output

- `list<array{key: string, path: string}>`: `key` = `<modulo minuscolo>::<file>`, `path` = percorso assoluto.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-ALLTRANS-INV-1 | Elenca i file `Modules/*/lang/<locale>/*.php` con chiave `<modulo minuscolo>::<file>`, con la locale corrente dopo l'eventuale override di sessione `it`/`en`. Se cade, l'editor delle traduzioni elenca file della lingua sbagliata. | `LANG-ALLTRANS-INV-1` |

## Effetti collaterali

- `app()->setLocale()` con sessione `it`/`en`: effetto globale sulla richiesta.
- Sola lettura del filesystem (`Safe\glob`).

## Errori

- Nessuna eccezione propria.

## Non fa

- Non deduplica con l'Action gemella.
- Chiamante verificato: `app/Models/Traits/TranslationFileRowLoader.php:35`. `database/seeders/TranslationFileSeeder.php` la cita solo in un commento.

## Limiti noti

- Il group è sul test `tests/Unit/LangHundredPercentCoverageTest.php:159` (glob simulato) e sui test di
  `tests/Unit/Actions/GetAllTranslationActionTest.php`, che usano l'albero reale dei moduli: formato `modulo::file`, percorsi
  della locale corrente, override di sessione solo `it`/`en`, lista vuota per una locale senza file. Prima asserivano
  `count >= 0` (sempre vero, segnalato da PHPStan `staticMethod.alreadyNarrowedType`) e non provavano nulla.
- Il docblock `@see Modules/Lang/docs/translation-files.md` rimanda a un documento fuori da `docs/contracts/`: nessun conflitto, solo contesto.


---

## Fonte: `docs/contracts/get-default-translatable-locale-action.md`

---
title: "Contratto — GetDefaultTranslatableLocaleAction"
type: contract
action: "Modules\\Lang\\Actions\\GetDefaultTranslatableLocaleAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetDefaultTranslatableLocaleAction lingua di apertura editor default_locale fallback LangConfigData LANG-DEFLOC"
---

# GetDefaultTranslatableLocaleAction

Sceglie la lingua con cui si apre l'editor delle traduzioni. Sorgente: `app/Actions/GetDefaultTranslatableLocaleAction.php:18-32`.
Nome: prima `ResolveDefaultTranslatableLocaleAction`; [ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)
vieta il prefisso `Resolve`. La vecchia classe esiste ancora in `app/Actions/ResolveDefaultTranslatableLocaleAction.php` (corpo identico,
senza `@contract`): vedi Limiti noti.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php` (oppure `--group=LANG-DEFLOC-INV-1`).

## Input

- `string $fallback`: lingua di ripiego del chiamante (es. `app.locale` per le Resource, `it` per il selettore).

## Output

- `string`: il `default_locale` salvato se è tra le lingue di [GetTranslatableLocalesAction](contracts-01.md),
  altrimenti `$fallback` (`:24-30`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-DEFLOC-INV-1 | Un default salvato fuori dalle lingue scelte viene ignorato e si usa `$fallback`. Se cade, l'editor si apre in una lingua che non si può modificare. | `LANG-DEFLOC-INV-1` |
| LANG-DEFLOC-INV-2 | Senza default salvato (`null`) si usa `$fallback`: finché nessuno salva le impostazioni, le Resource rispondono come prima (`app.locale`). | `LANG-DEFLOC-INV-2` |
| LANG-DEFLOC-INV-3 | Un default salvato che è tra le lingue scelte viene restituito al posto di `$fallback`. Se cade, la scelta fatta nella pagina Impostazioni non ha effetto. | `LANG-DEFLOC-INV-3` |

## Effetti collaterali

- Nessuno: legge `LangConfigData::make()` (config del tenant) e chiama `GetTranslatableLocalesAction`.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non salva nulla e non valida `$fallback`: un `$fallback` fuori dalle lingue scelte viene restituito com'è.
- Chiamanti verificati (produzione): `app/Filament/Resources/TranslationFileResource.php:22`, `app/Filament/Resources/LangBaseResource.php:20`,
  `app/Filament/Actions/LocaleSwitcherRefresh.php:26`. `Datas/LangConfigData.php` la cita solo in un `@see`.

## Limiti noti

- `ResolveDefaultTranslatableLocaleAction` è codice morto: `rg "ResolveDefaultTranslatableLocale"` in `laravel/` (esclusi `vendor/`, `node_modules/`)
  trova solo il file stesso e un cenno in `docs/bmad/architecture.md`. Candidata alla rimozione; la rimozione spetta al proprietario del modulo.
- INV-2 è provata passando dalla Resource (`TranslationFileResource::getDefaultTranslatableLocale()`), non dall'Action chiamata direttamente.


---

## Fonte: `docs/contracts/get-trans-path-action.md`

---
title: "Contratto — GetTransPathAction"
type: contract
action: "Modules\\Lang\\Actions\\GetTransPathAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetTransPathAction percorso file traduzione chiave modulo lingua locale GetModulePathByGeneratorAction LANG-PATH"
---

# GetTransPathAction

Dalla chiave di traduzione ricava il percorso del file PHP di lingua. Sorgente: `app/Actions/GetTransPathAction.php:16-38`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/GetTransPathActionTest.php` (oppure `--group=LANG-PATH-INV-1`).

## Input

- `string $key`: forma `<modulo>::<gruppo>.<voce>...` (`:25-27`).

## Output

- `string`: `<cartella lang del modulo>/<locale corrente>/<primo segmento di gruppo>.php` (`:36`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-PATH-INV-1 | Il nome del file è il primo segmento del gruppo (`explode('.')[0]` dopo `::`), anche con chiavi a più punti. Se cade, `SaveTransAction` scrive in un file che `trans()` non legge. | `LANG-PATH-INV-1` |
| LANG-PATH-INV-2 | Se il generatore non risolve il modulo, usa `base_path('Modules/<modulo>/lang')` senza errore (`:29-33`). | — (non dimostrato) |
| LANG-PATH-INV-3 | La cartella è quella della locale corrente (`app()->getLocale()`, `:28`). | — (non dimostrato) |

## Effetti collaterali

- Nessuno: calcolo puro, nessuna creazione di cartelle né verifica di esistenza del file.

## Errori

- Nessuna eccezione propria. Qualsiasi `\Throwable` dal generatore (`GetModulePathByGeneratorAction`) viene ingoiato senza log (`:31-33`).

## Non fa

- Non crea la cartella né il file.
- Non valida la chiave: una chiave senza `::` usa l'intera chiave come namespace (`Str::before` restituisce la stringa intera) e come gruppo. Non verificato a runtime.
- Chiamante verificato (produzione): `SaveTransAction::persist()` (`app/Actions/SaveTransAction.php:68`).

## Limiti noti

- Il test che porta il group prova il nome del file (`messages.php`, `validation.php`, `file.php`) ma non la locale: `extracts language from app locale`
  asserisce solo che il percorso contenga `lang/`. Per questo la parte «locale» è INV-3, non dimostrata.


---

## Fonte: `docs/contracts/get-translatable-locales-action.md`

---
title: "Contratto — GetTranslatableLocalesAction"
type: contract
action: "Modules\\Lang\\Actions\\GetTranslatableLocalesAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "GetTranslatableLocalesAction lingue editor traduzioni lista vuota default LangConfigData supported_locales LANG-TRANSLOC"
---

# GetTranslatableLocalesAction

Restituisce le lingue con cui lavora l'editor delle traduzioni. Sorgente: `app/Actions/GetTranslatableLocalesAction.php:18-34`.
Nome: prima `ResolveTranslatableLocalesAction` ([ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md) vieta `Resolve*`);
la vecchia classe (`app/Actions/ResolveTranslatableLocalesAction.php`, corpo identico) esiste ancora: vedi Limiti noti.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php` (oppure `--group=LANG-TRANSLOC-INV-1`).

## Input

- Nessun argomento. Legge `LangConfigData::make()->supported_locales` (config del tenant, `Datas/LangConfigData.php:40`).

## Output

- `list<string>`: solo stringhe non vuote, riindicizzate (`:27-31`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-TRANSLOC-INV-1 | Mai lista vuota: se non resta nulla, torna il default della Data (`['it', 'en']`, `LangConfigData.php:40`, `:32`). Se cade, un file del tenant rovinato a mano lascia l'editor senza lingue. | `LANG-TRANSLOC-INV-1` |
| LANG-TRANSLOC-INV-2 | Valori non stringa o stringhe vuote vengono scartati. | — (non dimostrato) |
| LANG-TRANSLOC-INV-3 | Le lingue salvate valide tornano nell'ordine salvato. Se cade, la scelta nella pagina Impostazioni non ha effetto sull'editor. | `LANG-TRANSLOC-INV-3` |

## Effetti collaterali

- Nessuno: sola lettura della config del tenant.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non verifica che le lingue siano codici validi né che esistano in `laravellocalization.supportedLocales`.
- Chiamanti verificati (produzione): `app/Filament/Resources/TranslationFileResource.php:30`, `app/Filament/Resources/LangBaseResource.php:28`,
  `app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php:25`, `app/Filament/Actions/LocaleSwitcherRefresh.php:23`,
  e `GetDefaultTranslatableLocaleAction`.

## Limiti noti

- `ResolveTranslatableLocalesAction` è codice morto: `rg "ResolveTranslatableLocales"` in `laravel/` (esclusi `vendor/`, `node_modules/`) trova solo
  il file stesso e `ResolveDefaultTranslatableLocaleAction` (a sua volta senza chiamanti). Candidata alla rimozione (decisione del proprietario).
- INV-2 non ha test: `tests/Unit/Datas/LangConfigDataTest.php` prova solo la lista vuota, non i valori non stringa.


---

## Fonte: `docs/contracts/index.md`

# Lang behavioral contract index

This is the machine-readable inventory of behavioral contracts owned by the **Lang** module.

A contract describes an existing public operation or boundary. It names the owner, input, output, stable invariants, side effects and their order, errors, and non-goals. Every invariant gets a stable ID and a Pest group when a test exists; missing coverage is recorded as debt instead of being implied away.

## Contracts

- [auto-label-action](contracts-01.md)
- [clean-placeholder-translations-action](contracts-01.md)
- [get-all-module-translation-action](contracts-01.md)
- [get-all-translation-action](contracts-01.md)
- [get-trans-path-action](contracts-01.md)
- [language-switcher-component](contracts-01.md)
- [language-switcher-view-data](contracts-01.md)
- [language-switcher](contracts-01.md)
- [list-locale-options-action](contracts-01.md)
- [merge-translations-action](contracts-01.md)
- [publish-translation-action](contracts-01.md)
- [read-translation-file-action](contracts-01.md)
- [record-missing-translation-action](contracts-01.md)
- [get-default-translatable-locale-action](contracts-01.md)
- [get-translatable-locales-action](contracts-01.md)
- [save-trans-action](contracts-01.md)
- [sync-translations-action](contracts-01.md)
- [trans-array-action](contracts-01.md)
- [trans-collection-action](contracts-01.md)
- [write-translation-file-action](contracts-01.md)

## Authoring

Use [Xot contract authoring standard](../../../Xot/docs/contracts/contract-authoring-standard.md) and the shared template. Legacy behavior is documented as-is and is not a model for new code.


---

## Fonte: `docs/contracts/language-switcher-component.md`

---

title: "Contratto — LanguageSwitcher (markup della vista)"
type: contract
action: "Modules\\Lang\\View\\Components\\LanguageSwitcher"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "language-switcher vista blade markup a href details summary aria-current senza Livewire senza JavaScript lang::components.language-switcher LANG-SWITCHVIEW"
---

# LanguageSwitcher: il markup della vista

Cosa promette la vista `resources/views/components/language-switcher.blade.php` ai temi che la incorporano. I dati arrivano da
[language-switcher](contracts-01.md); la classe è la stessa (`app/View/Components/LanguageSwitcher.php`). Perché una vista autonoma senza Livewire:
[ADR 0006](decisions-01.md).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/LangCoverageBoostTest.php` (oppure `--group=LANG-SWITCHVIEW-INV-1`).

## Input

- `$current_locale` (stringa) e `$available_locales` (collezione con `code`, `name`, `native_name`, `flag`, `url`): vedi la tabella di [language-switcher](contracts-01.md).

## Output

- Un elemento `<li class="language-switcher-container">` con un `<details class="dropdown">`: il `<summary>` mostra bandiera e codice della lingua corrente (`:12-30`),
  l'elenco ha un `<a href>` per ogni lingua (`:34-39`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SWITCHVIEW-INV-1 | Ogni lingua è un `<a href="{{ $locale['url'] }}">` con l'URL ricevuto, non un pulsante né un'azione Livewire (`:36`). Se cade, il cambio lingua non funziona senza JavaScript e non è indicizzabile. | `LANG-SWITCHVIEW-INV-1` |
| LANG-SWITCHVIEW-INV-2 | La vista non usa `$this`, né `wire:` né Alpine: funziona come componente Blade anonimo fuori da Livewire (`$this` in un componente Blade senza classe rompe il render). | `LANG-SWITCHVIEW-INV-2` |
| LANG-SWITCHVIEW-INV-3 | La lingua corrente ha `aria-current="page"` (`:38`). Se cade, i lettori di schermo non annunciano quale lingua è attiva. | — (non dimostrato) |
| LANG-SWITCHVIEW-INV-4 | Il menu si apre con `<details>`/`<summary>` nativi, senza JavaScript obbligatorio (`:12-13`). | — (non dimostrato) |

## Effetti collaterali

- Nessuno: sola resa. Usa `<x-heroicon-o-chevron-down>` e `<x-heroicon-o-check>` (pacchetto delle icone Heroicons): se mancano, il render fallisce.

## Errori

- Una lingua senza chiave `flag`, `native_name` o `name` produce un errore Blade (indice non definito): la vista si fida dei dati di `getAvailableLocales()`, che li produce sempre.

## Non fa

- Non calcola gli URL e non sceglie le lingue.
- Non carica CSS né JS: le classi (`dropdown`, `menu`, `btn`) sono del tema che la incorpora; fuori da un tema con quelle classi il menu è un elenco non stilato.
- Non salva la preferenza di lingua: lo fa la rotta localizzata.

## Limiti noti

- Il test di INV-1 e INV-2 (`tests/Unit/LangCoverageBoostTest.php:195-221`) asserisce solo `href=` e l'assenza della stringa `$this` nell'HTML renderizzato: non verifica che l'URL sia quello del widget né l'assenza di `wire:`.
- La vista ha l'etichetta `aria-label` presa da `lang::widgets.language_switcher.select_language`: la chiave non è verificata da un test in questa passata.


---

## Fonte: `docs/contracts/language-switcher-view-data.md`

---

title: "Contratto — LanguageSwitcherWidget (lingue, URL, cambio lingua)"
type: contract
action: "Modules\\Lang\\Filament\\Widgets\\LanguageSwitcherWidget"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "LanguageSwitcherWidget lingue disponibili getLanguageUrl changeLanguage redirect getViewData langs LaravelLocalization UnsupportedLocaleException LANG-SWITCHWIDGET"
---

# LanguageSwitcherWidget

Il widget Livewire/Filament che offre le lingue supportate, gli URL localizzati e il cambio lingua. È la sorgente dei dati del componente
[language-switcher](contracts-01.md). Sorgente: `app/Filament/Widgets/LanguageSwitcherWidget.php`
(`canView` `:42`, `getAvailableLocales` `:73`, `changeLanguage` `:100`, `getLanguageUrl` `:116`, `getViewData` `:135`, `isValidLocale` `:156`).
Perché `LaravelLocalization` e non un elenco fisso: [ADR 0001](decisions-01.md).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Filament/LanguageSwitcherWidgetTest.php` (oppure `--group=LANG-SWITCHWIDGET-INV-1`).

## Input

- `changeLanguage(string $locale)`, `getLanguageUrl(string $locale)`; `getAvailableLocales()` e `exposeViewData()` senza argomenti.

## Output

- `getAvailableLocales()`: `Collection` di `code`, `name`, `native_name`, `flag` (`null` se la configurazione della lingua non ha la chiave `flag`, `:84`).
- `getLanguageUrl()`: `string`.
- `exposeViewData()` / `getViewData()`: `array{available_locales: Collection, lang: string, langs: Collection}`, dove `langs` mappa `codice => ['url', 'native']` (`:135-153`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SWITCHWIDGET-INV-1 | Le lingue disponibili sono quelle di `LaravelLocalization::getSupportedLocales()`, nell'ordine della configurazione: nessun elenco fisso `it/en/de`. Se cade, aggiungere una lingua alla config non la mostra nel selettore. | `LANG-SWITCHWIDGET-INV-1` |
| LANG-SWITCHWIDGET-INV-2 | `getLanguageUrl()` ripiega su `/<codice>` se `LaravelLocalization` non restituisce una stringa (`:116-124`). | `LANG-SWITCHWIDGET-INV-2` |
| LANG-SWITCHWIDGET-INV-3 | `getLanguageUrl()` ripiega su `/<codice>` se `LaravelLocalization` lancia `UnsupportedLocaleException` (`:120-122`). | — (non dimostrato) |
| LANG-SWITCHWIDGET-INV-4 | `changeLanguage()` con una lingua supportata reindirizza all'URL localizzato (`:106`). | `LANG-SWITCHWIDGET-INV-4` |
| LANG-SWITCHWIDGET-INV-5 | `changeLanguage()` con una lingua non supportata non reindirizza (`:102-104`). Se cade, un parametro manipolato porta a un URL arbitrario `/<testo>`. | — (non dimostrato) |
| LANG-SWITCHWIDGET-INV-6 | I dati per la vista hanno le chiavi `available_locales`, `lang` e `langs` (`:148-152`). | `LANG-SWITCHWIDGET-INV-6` |
| LANG-SWITCHWIDGET-INV-7 | Il widget non è auto-scoperto dai pannelli Filament (`$isDiscovered = false`, `:37`). Se cade, compare in ogni dashboard. | `LANG-SWITCHWIDGET-INV-7` |

## Effetti collaterali

- `changeLanguage()` chiama `$this->redirect()` di Livewire: nessuna scrittura di sessione né di cookie da parte del widget; la lingua cambia con la richiesta all'URL localizzato.
- Una chiamata a `LaravelLocalization::getLocalizedURL($locale, null, [], true)` per ogni lingua a ogni `getViewData()`.

## Errori

- Nessuna eccezione al chiamante: `UnsupportedLocaleException` è catturata (INV-3), una lingua non valida è ignorata (INV-5).

## Non fa

- Non cambia `app()->setLocale()`.
- Non salva la lingua preferita dell'utente.
- Non decide se mostrarsi: `canView()` restituisce sempre `true` (vedi Limiti noti).

## Limiti noti

- `canView()` (`:42-45`) non legge nessuna configurazione. `lang.language_switcher.enabled` non è letta in `app/` né in `config/` (`rg language_switcher.enabled` trova solo i test):
  il ramo «disabilitato» di `LanguageSwitcher::render()` è raggiungibile solo sostituendo il widget nei test.
- INV-5 non ha un'asserzione: `tests/Unit/LangHundredPercentCoverageTest.php` chiama `changeLanguage` con una lingua non supportata senza verificare l'assenza di redirect.
- INV-6 e INV-4 condividono il test `tests/Unit/LangHundredPercentCoverageTest.php:620-647` (gruppo doppio) e `LanguageSwitcherWidgetTest.php:67` (INV-4).


---

## Fonte: `docs/contracts/language-switcher.md`


---
title: "Contratto — LanguageSwitcher (componente Blade: dati alla vista)"
type: contract
action: "Modules\\Lang\\View\\Components\\LanguageSwitcher"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "LanguageSwitcher componente Blade render canView lang::components.language-switcher empty available_locales current_locale widget_id LANG-SWITCHER"
---

# LanguageSwitcher: cosa il componente passa alla vista

Il componente `<x-lang::language-switcher />` calcola i dati e sceglie la vista. Sorgente: `app/View/Components/LanguageSwitcher.php:43-62`.
Il contratto è su tre livelli, tutti sulla stessa classe o sulla stessa vista, senza duplicati:

1. questo file: i dati che `render()` passa alla vista (`LANG-SWITCHER-INV-N`);
2. [language-switcher-component](contracts-01.md): il markup della vista (`LANG-SWITCHVIEW-INV-N`);
3. [language-switcher-view-data](contracts-01.md): il widget da cui arrivano lingue e URL (`LANG-SWITCHWIDGET-INV-N`).

Perché è un componente Blade e non Livewire: [ADR 0006](decisions-01.md).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/LangCoverageBoostTest.php` (oppure `--group=LANG-SWITCHER-INV-1`).

## Input

- Nessun argomento: il costruttore crea un `LanguageSwitcherWidget` (`:33-36`). Legge `app()->getLocale()`.

## Output

- `Illuminate\Contracts\View\View`:
  - vista `lang::components.language-switcher` con `current_locale` (stringa), `available_locales` (collezione di `code`, `name`, `native_name`, `flag`, `url`) e `widget_id` (`language-switcher-<uniqid>`) (`:55-61`);
  - oppure `lang::components.empty` quando `LanguageSwitcherWidget::canView()` è falso (`:45-47`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SWITCHER-INV-1 | `render()` passa alla vista `lang::components.language-switcher` le lingue con l'`url` già risolto da `LanguageSwitcherWidget::getLanguageUrl()` (`:49-53`). Se cade, la vista deve conoscere il widget o generare gli URL da sé. | `LANG-SWITCHER-INV-1` (il test asserisce nome vista e chiave `available_locales`; `current_locale` e `widget_id` non sono asseriti) |
| LANG-SWITCHER-INV-2 | Con `canView()` falso, `render()` restituisce la vista vuota `lang::components.empty`. | — (non dimostrato) |

## Effetti collaterali

- `uniqid()` a ogni render: l'HTML cambia a ogni richiesta (`widget_id`), quindi non è cacheabile per intero.
- Una chiamata a `LaravelLocalization::getLocalizedURL()` per ogni lingua supportata (tramite `getLanguageUrl`).
- Nessuna scrittura.

## Errori

- `LaravelLocalization` che non riesce a produrre una stringa, o un `UnsupportedLocaleException`: l'URL ripiega su `/<codice>` (vedi [language-switcher-view-data](contracts-01.md), INV-2 e INV-3). Nessuna eccezione al chiamante.

## Non fa

- Non cambia la lingua: i link portano all'URL localizzato, la lingua cambia con la richiesta successiva.
- Non usa Livewire e non richiede JavaScript (vedi il contratto del markup).
- Chiamanti: le viste dei temi che includono `<x-lang::language-switcher />` (ricerca non esaustiva in questa passata).

## Limiti noti

- `LanguageSwitcherWidget::canView()` restituisce sempre `true` (`app/Filament/Widgets/LanguageSwitcherWidget.php:42-45`), quindi il ramo `lang::components.empty` non è raggiungibile in esecuzione normale:
  INV-2 descrive un comportamento che oggi non può accadere. La chiave `lang.language_switcher.enabled` è letta solo da `tests/Unit/LangHundredPercentCoverageTest.php:146` e `:650`,
  in nessun file di `app/` né di `config/`: un test che si aspetta la vista vuota con quella chiave a `false` non ha un'implementazione che lo soddisfi (difetto da decidere: far leggere la chiave a `canView()`, oppure togliere il ramo e i test).
- I vecchi ID `LANG-SWITCHER-001..003` di questo file sono sostituiti da `LANG-SWITCHER-INV-N` (dati), `LANG-SWITCHVIEW-INV-N` (markup) e `LANG-SWITCHWIDGET-INV-N` (widget).


---

## Fonte: `docs/contracts/list-locale-options-action.md`

---
title: "Contratto — ListLocaleOptionsAction"
type: contract
action: "Modules\\Lang\\Actions\\ListLocaleOptionsAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "ListLocaleOptionsAction etichette lingue bandiera nome nativo laravellocalization supportedLocales selettore LANG-LOCOPT"
---

# ListLocaleOptionsAction

Produce le etichette dei selettori di lingua: bandiera dal codice regionale e nome nativo. Sorgente: `app/Actions/ListLocaleOptionsAction.php:20-64`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php` (oppure `--group=LANG-LOCOPT-INV-1`).

## Input

- `?array $codes`: codici da elencare, nell'ordine dato. `null`: tutte le lingue di `laravellocalization.supportedLocales` (`:30-31`).

## Output

- `array<string, string>`: `codice => "<bandiera> <Nome nativo>"`, con il trim finale (`:41`). Il nome nativo ha la prima lettera maiuscola (`Str::ucfirst`, `:40`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-LOCOPT-INV-1 | Le chiavi seguono l'ordine di `$codes`; con `null` l'ordine di `supportedLocales`. Se cade, i selettori mostrano le lingue in un ordine diverso da quello scelto nelle impostazioni. | `LANG-LOCOPT-INV-1` |
| LANG-LOCOPT-INV-2 | Un codice assente da `supportedLocales`, o senza nome nativo, produce come etichetta il solo codice (`:40`). | `LANG-LOCOPT-INV-2` (solo il caso «assente da config») |
| LANG-LOCOPT-INV-3 | La bandiera è vuota se il regionale non ha un paese di due lettere alfabetiche (`it` senza `_IT`: `:52-55`). | — (non dimostrato) |

## Effetti collaterali

- Nessuno: sola lettura di `config('laravellocalization.supportedLocales')`.

## Errori

- Nessuna eccezione. Una config non array diventa lista vuota (`:31`).

## Non fa

- Non valida i codici passati: un codice inesistente compare con la sola etichetta-codice.
- Chiamanti verificati (produzione): `app/Filament/Pages/SettingPage.php:26` e `app/Filament/Actions/LocaleSwitcherRefresh.php:23`.

## Limiti noti

- Il test `locale options show flag and native name, in the order asked` copre il caso `['xx']` (codice assente da config) ma non quello di un codice
  presente senza `native`: per quello INV-2 è dimostrata solo a metà.


---

## Fonte: `docs/contracts/merge-translations-action.md`

---
title: "Contratto — MergeTranslationsAction"
type: contract
action: "Modules\\Lang\\Actions\\MergeTranslationsAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "MergeTranslationsAction fonde file traduzione array_merge override ultimo vince LANG-MERGE"
---

# MergeTranslationsAction

Fonde più array di traduzione in uno. Sorgente: `app/Actions/MergeTranslationsAction.php:17-37`.

Test: `cd laravel && vendor/bin/pest --group=LANG-MERGE-INV-1`.

## Input

- `array $translationFiles`: lista di array associativi, uno per file.

## Output

- `array<string, mixed>`: risultato di `array_merge` applicato in sequenza (`:30-35`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-MERGE-INV-1 | Per le chiavi stringa vince l'ultimo file della lista; le chiavi presenti solo nei file precedenti restano. Il docblock dice «LIFO»: il comportamento reale è «ultimo vince». | `LANG-MERGE-INV-1` |
| LANG-MERGE-INV-2 | La fusione è superficiale: un array annidato del file successivo sostituisce quello precedente intero, non viene fuso in profondità. | — (non dimostrato) |

## Effetti collaterali

- Nessuno.

## Errori

- Nessuno proprio. Un elemento non array fa lanciare `array_merge` (`TypeError`).

## Non fa

- Non fonde in profondità (vedi INV-2).
- Non ha chiamanti nel codice di produzione: `rg MergeTranslationsAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione (decisione del proprietario).

## Limiti noti

- `array_merge` riaccoda le chiavi numeriche invece di sovrascriverle: INV-1 vale per le sole chiavi stringa.


---

## Fonte: `docs/contracts/publish-translation-action.md`

---
title: "Contratto — PublishTranslationAction"
type: contract
action: "Modules\\Lang\\Actions\\PublishTranslationAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "PublishTranslationAction pubblica traduzione singola voce item value SaveArrayAction file lingua LANG-PUB"
---

# PublishTranslationAction

Imposta una singola voce di un file di traduzione e riscrive il file se il contenuto cambia. Sorgente: `app/Actions/PublishTranslationAction.php:17-54`.

Test: `cd laravel && vendor/bin/pest --group=LANG-PUB-INV-1`.

## Input

- `TranslationData $translationData`: fornisce `getFilename()`, `getData()`, `item` e `value` (`:34`, `:41`, `:43`).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-PUB-INV-1 | Il file viene riscritto solo se l'array dopo `Arr::set` è diverso da quello letto (`:44`). Se la voce ha già quel valore, nessuna scrittura. Se cade, ogni pubblicazione riscrive il file anche a vuoto. | `LANG-PUB-INV-1` |
| LANG-PUB-INV-2 | Quando il valore cambia, la scrittura va al percorso `getFilename()` con l'array aggiornato (`:46-51`). | `LANG-PUB-INV-2` |

## Effetti collaterali

In ordine: lettura dei dati correnti (`getData()`), `Arr::set` su una copia, confronto, poi (solo se diverso) scrittura del file di lingua con
`Modules\Xot\Actions\Arr\SaveArrayAction`. Nessun backup, nessuna pulizia della cache.

## Errori

- Le eccezioni di `SaveArrayAction` si propagano.

## Non fa

- Non valida `item` né `value`.
- Non crea backup (a differenza di [write-translation-file-action](contracts-01.md)).
- Non ha chiamanti nel codice di produzione: `rg PublishTranslationAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione (decisione del proprietario).

## Limiti noti

- Restano due blocchi di codice commentato (`:26-40`, vecchia lettura del file): non attivi.
- INV-2 è provata sul percorso e sul valore scritti, non sull'identità della classe che scrive (nel test `writes when item value changes` gira la `SaveArrayAction` reale).


---

## Fonte: `docs/contracts/read-translation-file-action.md`

---
title: "Contratto — ReadTranslationFileAction"
type: contract
action: "Modules\\Lang\\Actions\\ReadTranslationFileAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "ReadTranslationFileAction legge file traduzione require array toPhp rendering PHP LANG-READ"
---

# ReadTranslationFileAction

Legge un file di traduzione PHP e ne rende il contenuto come codice PHP. Sorgente: `app/Actions/ReadTranslationFileAction.php:16-105`.
Due responsabilità nello stesso file: lettura (`execute`, `:28-55`) e rendering (`toPhp`, `:63-70`).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/ReadTranslationFileActionTest.php` (oppure `--group=LANG-READ-INV-4`).

## Input

- `execute(string $filePath)`: percorso di un file che restituisce un array.
- `toPhp(array $translations)`: array con chiavi stringa (annidate incluse).

## Output

- `execute`: `array<string, mixed>`, il valore restituito dal file.
- `toPhp`: stringa `<?php\n\nreturn [...];\n`, indentata a 4 spazi.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-READ-INV-1 | File inesistente: `\Exception` «File di traduzione non trovato» (`:30-32`). Se cade, `require` produce un warning PHP invece di un errore leggibile. | `LANG-READ-INV-1` |
| LANG-READ-INV-2 | File non leggibile: `\Exception` «non leggibile» (`:34-36`). | `LANG-READ-INV-2` (il test salta se gira come root: i bit di permesso non si applicano) |
| LANG-READ-INV-3 | Il file deve restituire un array: altrimenti `\Exception` «non valido» (`:41-43`). | `LANG-READ-INV-3` |
| LANG-READ-INV-4 | `toPhp` produce chiavi e valori con escape, array annidati come `[...]` indentati, valori scalari via `SafeStringCastAction` (`:79-104`). Se cade, il file scritto da [write-translation-file-action](contracts-01.md) cambia significato o non si carica. | `LANG-READ-INV-4` |

## Effetti collaterali

- `execute` esegue il codice del file con `require` (`:39`). Il modello di fiducia assume file di lingua del progetto.
- Nessuna scrittura.

## Errori

- `\Exception` per file mancante, non leggibile, non array (INV-1..3).
- `Webmozart\Assert\InvalidArgumentException` per chiavi non stringa, nel file letto (`:48`) o annidate in `toPhp` (`:89`): non dimostrato da un test.

## Non fa

- Non verifica la sintassi dell'output di `toPhp`: lo fa `write-translation-file-action` prima di scrivere.
- Non scrive il file.
- Chiamante verificato (produzione) per `toPhp`: `WriteTranslationFileAction` (`app/Actions/WriteTranslationFileAction.php:39-40`). `execute` non ha chiamanti fuori dai test.

## Limiti noti

- Il test di INV-2 (`throws exception for unreadable file`) è marcato `skip` quando l'utente è root: nelle esecuzioni come root la regola non viene provata.


---

## Fonte: `docs/contracts/record-missing-translation-action.md`

---
title: "Contratto — RecordMissingTranslationAction"
type: contract
action: "Modules\\Lang\\Actions\\Translation\\RecordMissingTranslationAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "RecordMissingTranslationAction traduzione mancante database firstOrCreate translator adapter namespace group item LANG-MISS"
---

# RecordMissingTranslationAction

Registra nel database una chiave di traduzione mancante. Sorgente: `app/Actions/Translation/RecordMissingTranslationAction.php:21-56`.

Test: `cd laravel && vendor/bin/pest --group=LANG-MISS-INV-2`.

## Input

- `string $key`: `<namespace>::<gruppo>.<voce>`, oppure `<gruppo>.<voce>`, oppure `<gruppo>` (`parseKey`, `:40-55`).
- `string $locale`.

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-MISS-INV-1 | Una riga per combinazione `(lang, namespace, group, item)`: `firstOrCreate` (`:29-34`). Se cade, ogni chiamata aggiunge un duplicato. | — (non dimostrato) |
| LANG-MISS-INV-2 | Senza `::` il namespace è `*`; senza `.` l'`item` è `null`. Se cade, la riga finisce con namespace e gruppo sbagliati. | `LANG-MISS-INV-2` |

## Effetti collaterali

- Una SELECT e, se assente, una INSERT sul modello `Models/Translation`. Nessuna transazione.

## Errori

- Le eccezioni del database si propagano.

## Non fa

- Non scrive nei file di lingua. Non traduce.
- Chiamante verificato (produzione): `app/Adapters/TranslatorAdapter.php:102`. L'adattatore non è registrato: `registerTranslator()` è commentata in
  `LangServiceProvider::boot()` (`app/Providers/LangServiceProvider.php:43`), quindi oggi l'Action non gira in produzione.

## Limiti noti

- `firstOrCreate` non è atomico: due richieste concorrenti possono creare duplicati. `rg unique database/migrations/*translation*` non trova indici univoci
  nelle migrazioni di `translations` (verificato 2026-11-26).
- INV-1 non ha un test: `LangHundredPercentCoverageTest.php:279` chiama l'Action con tre chiavi diverse e conta 3 righe, ma non la richiama con la stessa chiave.


---

## Fonte: `docs/contracts/save-trans-action.md`

---
title: "Contratto — SaveTransAction"
type: contract
action: "Modules\\Lang\\Actions\\SaveTransAction"
module: Lang
status: accepted
tags: [contract, action, translations, lang-files]
created: 2026-11-24
updated: 2026-12-23
qmd: "SaveTransAction salva chiave traduzione file lingua save_missing_translations isLocal persist pannello Lang LANG-SAVETRANS"
related:
  - ../adr/0010-chiavi-mancanti-mai-scritte-da-una-visita.md
  - ../adr/0007-missing-translations-written-only-in-local.md
  - ../../../../config/lang.php
  - ../../app/Actions/SaveTransAction.php
  - ../../tests/Feature/SaveTransActionDefaultTest.php
  - ../../tests/Feature/SaveTransActionRespectsSwitchTest.php
---

# SaveTransAction

Scrive una chiave di traduzione nel file PHP di lingua del modulo. Due ingressi con regole diverse (sorgente `app/Actions/SaveTransAction.php:23-110`):

- `execute()` (`:30-48`): la chiama `AutoLabelAction` quando un'etichetta manca; scrive solo se l'interruttore lo permette.
- `persist()` (`:56-109`): la chiama il pannello di traduzione (`app/Filament/Resources/TranslationFileResource/Pages/EditTranslationFile.php:137`) quando il
  traduttore preme «Salva»; scrive sempre.

Perché l'interruttore: [ADR 0010](decisions-01.md) (supera l'[ADR 0007](decisions-01.md)).

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php Modules/Lang/tests/Feature/SaveTransActionRespectsSwitchTest.php Modules/Lang/tests/Unit/LangCoverageGapsTest.php Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php Modules/Lang/tests/Unit/NoAutoWrittenUserMenuKeysTest.php` (INV-1..6 nei due Feature, INV-11 e INV-1 sulla config distribuita in `NoAutoWrittenUserMenuKeysTest.php`, INV-7 in `LangCoverageGapsTest.php:156`, INV-8 e INV-9 in `LangHundredPercentCoverageTest.php`).

## Input

| Parametro | Tipo | Note |
|---|---|---|
| `$key` | `string` | chiave completa `modulo::file.percorso.nel.file` (es. `blog::article.fields.title.label`) |
| `$data` | `array\|int\|string\|Htmlable\|null` | valore da scrivere in quel punto |

Il file è risolto da [GetTransPathAction](contracts-01.md): `<cartella lang del modulo>/<locale corrente>/<file>.php`. L'interruttore è
`Config::get('lang.save_missing_translations', false)`, impostato da `laravel/config/lang.php` con `LANG_SAVE_MISSING_TRANSLATIONS` (assente = spento).

## Output

- `void`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SAVETRANS-INV-1 | Senza configurazione esplicita `execute()` non scrive: né in produzione, né in staging, né sotto test; `laravel/config/lang.php` distribuito ha l'interruttore spento. Se cade, un file di lingua riscritto a runtime può far cadere in 500 ogni pagina che lo carica. | `LANG-SAVETRANS-INV-1` |
| LANG-SAVETRANS-INV-2 | Senza configurazione esplicita non scrive neanche in `local`, anche quando la richiesta arriva da `AutoLabelAction` per un'azione senza etichetta (#1284). Se cade, ogni pagina aperta in locale modifica i file di lingua del repository. | `LANG-SAVETRANS-INV-2` |
| LANG-SAVETRANS-INV-3 | `lang.save_missing_translations` impostata (`true` o `false`) vince sempre sull'ambiente. | `LANG-SAVETRANS-INV-3` |
| LANG-SAVETRANS-INV-4 | `persist()` scrive anche con l'interruttore spento: il salvataggio dal pannello funziona in produzione. | `LANG-SAVETRANS-INV-4` |
| LANG-SAVETRANS-INV-5 | Aggiungere una chiave conserva tutte le altre del file (lettura, `Arr::set`, riscrittura: `:78`, `:91-93`). | `LANG-SAVETRANS-INV-5` |
| LANG-SAVETRANS-INV-6 | Una chiave senza nome file (`modulo::` o `modulo::.x`) non produce `lang/<locale>/.php`: l'errore va a `report()` e non si scrive (`:58-64`). | `LANG-SAVETRANS-INV-6` |
| LANG-SAVETRANS-INV-7 | Un file di lingua esistente ma illeggibile (`getRequire` lancia `\Exception`) non viene riscritto: l'errore va a `report()` e la chiave si perde (`:77-85`). Se cade, il file viene sostituito dalla sola chiave nuova. | `LANG-SAVETRANS-INV-7` |
| LANG-SAVETRANS-INV-8 | Una chiave senza parte dopo il nome del file con `$data` non array lancia `\Exception('Error in SaveTransAction')` e non scrive (`:91-100`). | `LANG-SAVETRANS-INV-8` |
| LANG-SAVETRANS-INV-9 | Se il file non esiste, `persist()` lo crea e vi scrive la chiave annidata (`:70-75`). | `LANG-SAVETRANS-INV-9` |
| LANG-SAVETRANS-INV-11 | Nessun file di lingua del repository contiene `actions.{billing,profile,register,logout}` con il solo nome come valore (`label`/`icon`/`tooltip`): sono le voci che la scrittura automatica produceva (`tests/Unit/NoAutoWrittenUserMenuKeysTest.php`). | `LANG-SAVETRANS-INV-11` |
| LANG-SAVETRANS-INV-10 | `execute()` aggiunge chiavi mancanti e non sostituisce un testo: con `actions.compare => 'Confronta'` nel file, `actions.compare.label` non si scrive. Se cade, la traduzione diventa un array e la pagina che la legge risponde 500 dalla visita successiva. | `LANG-SAVETRANS-INV-10` |

## Effetti collaterali

In ordine, per `persist()` (a cui `execute()` arriva dopo il controllo dell'interruttore):

1. `report()` e uscita se la chiave non ha nome file (INV-6).
2. `GetTransPathAction::execute($key)` per il percorso.
3. Se il file non esiste: `SaveArrayAction` scrive prima un array vuoto (`:70-75`), poi il file viene riletto: **due scritture** nel caso «file nuovo».
4. `File::getRequire()` del file; se fallisce `report()` e uscita (INV-7).
5. `Arr::set($cont, $piece, $data)` e `SaveArrayAction::execute()` sul file di lingua (`:105-108`), nell'albero dei sorgenti del modulo: in sviluppo il
   file compare in `git status`.

## Errori

- Chiave senza nome file: `report(InvalidArgumentException)`, nessuna eccezione al chiamante (`:60-61`).
- File illeggibile: `report($e)` e ritorno senza scrivere (`:82-84`).
- Contenuto finale non array: `\Exception('Error in SaveTransAction')` (`:99`), protegge INV-8.
- Gli errori di scrittura di `SaveArrayAction` arrivano al chiamante.

## Non fa

- Non decide quale chiave manca: lo fa [AutoLabelAction](contracts-01.md) (solo per le etichette).
- Non registra le chiavi mancanti nel DB (`RecordMissingTranslationAction`, usata solo dal `TranslatorAdapter`, oggi non registrato: `registerTranslator()` è
  commentato in `LangServiceProvider::boot()`, `app/Providers/LangServiceProvider.php:43`).
- Non fa backup, non valida la sintassi PHP e non svuota la cache delle traduzioni (a differenza di [write-translation-file-action](contracts-01.md)).
- Non scrive nei file di altre lingue: solo quella corrente (`app()->getLocale()`).

## Limiti noti

- Risolto il 2026-12-23 (#1284): la chiave morta `'save_missing_translations' => true` di `Modules/Lang/config/lang.php` (montata come `lang.lang`, mai letta) è tolta;
  l'interruttore vero è `laravel/config/lang.php`.
- `AutoLabelAction` cerca ancora le voci del menu utente nel namespace della pagina aperta: con la scrittura spenta non produce file, ma una voce tradotta
  vale solo nella pagina del suo namespace.
- Rispetto alla versione precedente di questo contratto, INV-6 è la chiave senza nome file (come nel test `->group('LANG-SAVETRANS-INV-6')`); il caso «file illeggibile»,
  che prima portava lo stesso numero, è ora INV-7.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/SaveTransAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


---

## Fonte: `docs/contracts/sync-translations-action.md`

---
title: "Contratto — SyncTranslationsAction"
type: contract
action: "Modules\\Lang\\Actions\\SyncTranslationsAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "SyncTranslationsAction sincronizza traduzioni lingua sorgente lingue target moduli merge file lang LANG-SYNC"
---

# SyncTranslationsAction

Copia nelle lingue target le chiavi mancanti della lingua sorgente, file per file, modulo per modulo. Sorgente: `app/Actions/SyncTranslationsAction.php:16-278`.

Test: `cd laravel && vendor/bin/pest --group=LANG-SYNC-INV-2`. I test che chiamano l'Action su moduli reali riscrivono `Modules/Lang/lang/en`
(vedi `docs/testing.md`).

## Input

- `string $sourceLang = 'it'`.
- `array $targetLangs = ['en', 'de']`.
- `?string $specificModule = null`: se dato, sincronizza solo quel modulo (`:34`).

## Output

- `array`: `total_modules` (tutti i moduli esaminati, anche saltati), `total_files`, `total_translations`, e `modules` con l'esito per modulo (`completed` o `skipped` con motivo) (`:36-55`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-SYNC-INV-1 | Un valore già presente nel target non viene mai sovrascritto. La sorgente riempie solo le chiavi mancanti o `null` (`mergeTranslations`, `:216-235`: `! isset($merged[$key])`). Se cade, si perdono traduzioni vere. | — (non dimostrato) |
| LANG-SYNC-INV-2 | Modulo senza `lang/` o senza cartella della lingua sorgente: esito `skipped` con motivo (`:70-87`). | `LANG-SYNC-INV-2` |
| LANG-SYNC-INV-3 | Ogni file target viene riscritto sempre, anche se il contenuto non cambia (`:122`). | — (non dimostrato) |
| LANG-SYNC-INV-4 | `translations_added` conta solo la differenza di numero di chiavi di primo livello (`:124-125`), non le chiavi annidate. | — (non dimostrato) |

## Effetti collaterali

In ordine: moduli in ordine di cartella (`File::directories`, `:145`), file sorgente in ordine di glob, poi lingue target.

1. `File::makeDirectory` della cartella della lingua target se manca (`:111-113`).
2. `require` del file sorgente e del file target (`loadTranslations`, `:164-189`).
3. Fusione in memoria (`mergeTranslations`).
4. `File::put` del file target con `<?php return [...]` (`:243-250`). Nessun backup, nessuna pulizia della cache, nessuna transazione; il valore di ritorno di `File::put` non viene controllato.

## Errori

- `loadTranslations` ingoia ogni `\Exception` e restituisce `[]` (`:186-188`). Conseguenza: un file target che non si carica viene **sovrascritto** con i soli dati sorgente. Rischio di perdita dati.
  Un `ParseError` (che estende `\Error`) non viene catturato e interrompe l'Action.

## Non fa

- Non fa backup dei file target.
- Non valida `$specificModule`: entra nel percorso `base_path("Modules/{$module}/lang")` (`:68`) senza controlli, quindi un valore con `../` uscirebbe da `Modules/`.
- Non traduce: copia la sorgente nelle lingue target come valore provvisorio.
- Non ha chiamanti nel codice di produzione: `rg SyncTranslationsAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione o a un comando artisan (decisione del proprietario).

## Limiti noti

- Difetto di sicurezza potenziale (path traversal su `$specificModule`) e di perdita dati (target illeggibile sovrascritto): documentati, non corretti in questa passata.
- `tests/Unit/Actions/LangActionsCoverageTest.php:19-35` prova solo firma e default dei parametri. I test che portano INV-2 (`LangHundredPercentCoverageTest.php:361`) asseriscono lo stato `skipped`, non l'assenza di scritture.


---

## Fonte: `docs/contracts/trans-array-action.md`

---
title: "Contratto — TransArrayAction"
type: contract
action: "Modules\\Lang\\Actions\\TransArrayAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "TransArrayAction traduce array elementi chiave base label underscore ripiego originale export intestazioni LANG-TRANSARR"
---

# TransArrayAction

Traduce gli elementi di un array con una chiave base, con ripiego sul valore originale. È la sorgente delle intestazioni tradotte negli export Xot.
Sorgente: `app/Actions/TransArrayAction.php:18-101`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/TransArrayActionTest.php` (oppure `--group=LANG-TRANSARR-INV-1`).

## Input

- `array $array`: elementi da tradurre (le chiavi restano).
- `?string $transKey`: chiave base. `null`: solo cast a stringa con `SafeStringCastAction` (`:32-44`).

## Output

- `array<int|string, string>`: stesse chiavi dell'ingresso, valori stringa (`:46-58`). Il ramo che mette `''` per un valore non stringa (`:37`, `:52`) è una guardia
  di tipo: `trans()` e `SafeStringCastAction::cast()` restituiscono sempre `string`.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-TRANSARR-INV-1 | Per ogni elemento prova, in ordine: `<transKey>.<item>.label` (`:79`), poi `<transKey>.<item con . sostituiti da _>` (`:89-90`), altrimenti l'elemento originale (`:99`). Se cade, le intestazioni degli export compaiono in forma grezza. | `LANG-TRANSARR-INV-1` |
| LANG-TRANSARR-INV-2 | Un elemento vuoto o `'0'` resta invariato, senza ricerca (`:74`). | `LANG-TRANSARR-INV-2` |
| LANG-TRANSARR-INV-3 | Le chiavi dell'array in ingresso sono conservate (`Arr::map`). | `LANG-TRANSARR-INV-3` (provato solo con `$transKey = null`) |

## Effetti collaterali

- Imposta la proprietà pubblica `$this->transKey` a ogni chiamata (`:46`): stato condiviso se l'istanza è un singleton del container.
- Lettura delle traduzioni caricate (`trans()`), nessuna scrittura.

## Errori

- Nessuna eccezione propria.

## Non fa

- Differenza rispetto a [trans-collection-action](contracts-01.md): qui la prima ricerca usa il suffisso `.label`; la versione Collection cerca la chiave diretta.
- Non scrive le chiavi mancanti: a differenza di [AutoLabelAction](contracts-01.md), un elemento senza traduzione resta com'è.
- Chiamanti verificati (produzione): `Modules/Xot/app/Exports/CollectionExport.php:83` e `:100`, `Modules/Xot/app/Exports/XotBaseExporter.php:198`.

## Limiti noti

- I test `converts array elements to strings without transKey` (conta solo gli elementi) e quello di INV-3 non provano nulla sul ramo con `$transKey`; INV-1 e INV-2 sono provate
  dal test `TransArrayAction and TransCollectionAction hit label and underscore branches` (`tests/Unit/LangHundredPercentCoverageTest.php:414`), che usa il traduttore reale con `addLines`.


---

## Fonte: `docs/contracts/trans-collection-action.md`

---
title: "Contratto — TransCollectionAction"
type: contract
action: "Modules\\Lang\\Actions\\TransCollectionAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "TransCollectionAction traduce collection elementi chiave base underscore ripiego originale export intestazioni LANG-TRANSCOL"
---

# TransCollectionAction

Versione su `Collection` di [trans-array-action](contracts-01.md). Sorgente: `app/Actions/TransCollectionAction.php:18-80`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Actions/TransCollectionActionTest.php` (oppure `--group=LANG-TRANSCOL-INV-1`).

## Input

- `Collection $collection`.
- `?string $transKey`: `null` = solo cast a stringa (`:32-34`).

## Output

- `Collection<int|string, string>`, chiavi conservate (`map`, `:38`).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-TRANSCOL-INV-1 | Prova in ordine `<transKey>.<item>` (senza `.label`, `:59`), poi la forma con `_` (`:68-69`), altrimenti l'originale (`:78`). Se cade, le intestazioni degli export compaiono in forma grezza. | `LANG-TRANSCOL-INV-1` |
| LANG-TRANSCOL-INV-2 | Un elemento vuoto o `'0'` resta invariato (`:54`). | `LANG-TRANSCOL-INV-2` (provato solo con `''`; `'0'` non ha un test) |

## Effetti collaterali

- Imposta `$this->transKey` a ogni chiamata (`:36`), come la versione array.
- Lettura delle traduzioni caricate, nessuna scrittura.

## Errori

- Nessuna eccezione propria.

## Non fa

- Non scrive le chiavi mancanti.
- Non cerca il suffisso `.label`.
- Chiamanti verificati (produzione): `Modules/Xot/app/Exports/QueryExport.php:96` e `Modules/Xot/app/Exports/LazyCollectionExport.php:93`.

## Limiti noti

- Esiste una seconda classe con lo stesso nome corto, `Modules/Xot/app/Actions/Collection/TransCollectionAction.php:18`: chi la importa sbagliata ottiene un comportamento diverso senza
  errore. Non verificato quale delle due sia attesa dai chiamanti elencati: tutti importano `Modules\Lang\Actions\TransCollectionAction` (`QueryExport.php:19`, `LazyCollectionExport.php:15`).
- Il test di INV-1/INV-2 è condiviso con la versione array: `tests/Unit/LangHundredPercentCoverageTest.php:414`.


---

## Fonte: `docs/contracts/write-translation-file-action.md`

---
title: "Contratto — WriteTranslationFileAction"
type: contract
action: "Modules\\Lang\\Actions\\WriteTranslationFileAction"
module: Lang
status: accepted
updated: 2026-11-26
qmd: "WriteTranslationFileAction scrive file traduzione backup php -l validazione sintassi cache loader flush LANG-WRITE"
---

# WriteTranslationFileAction

Scrive un intero file di traduzione con backup, validazione della sintassi e pulizia delle cache. Sorgente: `app/Actions/WriteTranslationFileAction.php:22-204`.

Test: `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/LangFinalGapsTest.php Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php` (oppure `--group=LANG-WRITE-INV-2`).

## Input

- `string $filePath`: file di destinazione.
- `array $translations`: contenuto completo del file (chiavi stringa).

## Output

- `bool`: `true` dopo scrittura e pulizia delle cache (`:59`); altrimenti eccezione.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LANG-WRITE-INV-1 | Se il file esiste, viene copiato in `storage/app/backups/translations/<data>_<nome>` prima della sostituzione (`:125-141`); file nuovo: nessun backup. Se cade, una sostituzione sbagliata non è recuperabile. | — (non dimostrato: il test asserisce solo che la cartella dei backup esista, `tests/Unit/LangFinalGapsTest.php:199`) |
| LANG-WRITE-INV-2 | Il PHP generato passa `php -l` su un file temporaneo prima della scrittura; se la sintassi è invalida lancia `\Exception("Sintassi PHP non valida: …")` (`:150-178`). Se cade, un file di lingua rotto manda in 500 ogni pagina che lo carica. | `LANG-WRITE-INV-2` (il test non asserisce che la destinazione resti intatta) |
| LANG-WRITE-INV-3 | La cartella di destinazione viene creata se manca (`:50`); un errore di scrittura (`File::put` falso o eccezione) lancia `\Exception("Impossibile scrivere il file: …")` (`:52-54`, `:90-101`). | `LANG-WRITE-INV-3` |
| LANG-WRITE-INV-4 | A scrittura riuscita il file caricato contiene i valori nuovi e il loader delle traduzioni viene svuotato (`:57`, `:196-201`). | `LANG-WRITE-INV-4` |

## Effetti collaterali

In ordine:

1. Backup del file esistente (INV-1).
2. Rendering del PHP con `ReadTranslationFileAction::toPhp()` (`:39-40`).
3. File temporaneo in `storage/framework/cache` e `exec("php -l …")` (`:153-164`): costo di un processo PHP a ogni scrittura; il file temporaneo viene cancellato.
4. `File::ensureDirectoryExists` e `File::put` sul file finale.
5. `cache()->flush()` **dell'intera cache applicativa** e `translation.loader->flush()` (`:187-202`).

## Errori

- `\Exception` per: temporaneo non scrivibile (`:158`), sintassi non valida (`:177`), scrittura finale fallita (`:53`).
- Nessun ripristino automatico dal backup quando la scrittura finale fallisce.

## Non fa

- Non scrive in modo atomico: `File::put` sul file finale, non scrittura su temporaneo seguita da rinomina.
- Non aggiorna database o cataloghi esterni.
- Non ha chiamanti nel codice di produzione: `rg WriteTranslationFileAction` fuori da `tests/` e `docs/` non trova altro che il file stesso. Candidata alla rimozione (decisione del proprietario).

## Limiti noti

- `cache()->flush()` svuota tutta la cache dell'applicazione (sessioni su driver cache, code di rate limiting, cache di altri moduli), non solo le traduzioni: se l'Action venisse collegata a un
  flusso utente, la cache andrebbe limitata alle chiavi di traduzione.
- Il test di INV-4 si chiama `WriteTranslationFileAction backs up existing files and flushes translation loader` ma verifica solo il flush e il contenuto, non il backup.
- `exec("php -l {$tempFile}")` interpola il percorso restituito da `tempnam()`: non è un input dell'utente, ma il percorso non è passato a `escapeshellarg`.
