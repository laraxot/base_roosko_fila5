# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
status: proposed            # proposed | accepted | rejected | deprecated | superseded by NNNN
date: YYYY-MM-DD
decision-makers: []
qmd: "0000 template adr MADR harness NNNN-slug"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md · formato MADR breve (harness).
     Il basename DEVE iniziare con NNNN- (es. 0001-...). Eccezioni: README.md, index.md, 0000-template.md.
     Le intestazioni sono quelle italiane che il test Xot `PackagesHaveContractsAndAdrTest` controlla
     (`## Contesto`, `## Decisione`, `## Alternative scartate`, `## Conseguenze`): non tradurle in inglese.
     Scrivi un ADR solo se la decisione è difficile da invertire, sorprendente e frutto di un trade-off reale. -->

# ADR — <decisione in una riga>

## Contesto

Quale fatto verificato rende necessaria la decisione? Chiudi con la domanda a cui risponde.

## Driver della decisione

- <vincolo, rischio o obiettivo>

## Alternative scartate

- <opzione e motivo per cui è seria>
- <opzione e motivo per cui è seria>

## Decisione

Scelta: **<opzione>**, perché <driver principale>.

## Conseguenze

- Positiva: <effetto>
- Negativa/debito: <effetto>

## Conferma

Indica test, static check o controllo ripetibile che dimostra il rispetto della decisione.


---

## Fonte: `docs/adr/0001-cambio-lingua-con-url-localizzato.md`

---
title: "ADR — Cambio lingua con URL localizzato"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
module: Lang
decision-makers: [Lang module owner]
qmd: "0001 cambio lingua url localizzato"
---

# ADR: cambio lingua con URL localizzato

## Contesto

Il front office deve permettere a ospiti e utenti autenticati di cambiare
lingua senza perdere la pagina corrente. Il modulo riceve le lingue da
Laravel Localization e deve evitare URL costruiti con codici non supportati o
un cambio limitato a una preferenza di sessione.

## Driver della decisione

- Conservare la pagina equivalente nel nuovo locale.
- Usare una sola fonte per l'elenco dei locali supportati.
- Rendere il widget pubblico e non confonderlo con un editor amministrativo.

## Alternative scartate

- Salvare soltanto il locale in sessione e lasciare l'URL invariato: non
  rende esplicita la lingua nella navigazione.
- Hardcodare `it`, `en`, `de` e `es`: diverge dalla configurazione effettiva.
- Accettare qualsiasi codice passato al metodo Livewire: permette URL per
  locali non supportati.

## Decisione

`LanguageSwitcherWidget` legge `getSupportedLocales()`, costruisce gli URL con
`getLocalizedURL()` e reindirizza solo se il codice è tra quelli supportati.
Il widget è montato esplicitamente nel tema, è visibile senza autenticazione e
non è auto-scoperto come card Filament. Le impostazioni del locale restano nel
backoffice e nella pagina di configurazione dichiarata super-admin-only.

## Conseguenze

- Buono: il link mantiene la rotta equivalente e rende il locale verificabile
  nell'URL.
- Buono: nuove lingue configurate sono disponibili senza modificare il widget.
- Cattivo: una rotta equivalente o una configurazione incompleta può produrre
  fallback `/locale` o una pagina non disponibile.
- Cattivo: il widget dipende dal contratto di Laravel Localization.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Filament/LanguageSwitcherWidgetTest.php`
  prova: widget non auto-scoperto (`LANG-SWITCHWIDGET-INV-7`), lingue da
  `LaravelLocalization` (`-INV-1`), fallback `/<locale>` quando l'URL non è una
  stringa (`-INV-2`), redirect per una lingua supportata (`-INV-4`). Il contratto
  è [language-switcher-view-data](contracts-01.md).
- Non confermato da un test: nessun redirect per un codice non supportato
  (`-INV-5`; `tests/Unit/LangHundredPercentCoverageTest.php:646` chiama
  `changeLanguage('xx')` senza asserzione) e il fallback per
  `UnsupportedLocaleException` (`-INV-3`). Proposta: due test in
  `LanguageSwitcherWidgetTest.php` con quei gruppi.
- Regola di revisione: `app/Filament/Pages/SettingPage.php:13-30` resta il punto
  delle impostazioni supportate/default, solo super-admin.


---

## Fonte: `docs/adr/0002-translation-key-shape.md`

---
title: "Forma delle chiavi di traduzione e ownership del catalogo"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
module: Lang
decision-makers: [Lang module owner]
qmd: "forma chiavi traduzione namespace file collezione chiave tipo foglia catalogo owner"
---

# Forma delle chiavi di traduzione e ownership del catalogo

## Contesto

Le chiavi Laravel non sono identificatori liberi: il namespace identifica
l'owner, il primo segmento dopo `::` identifica il file lingua e i segmenti
successivi attraversano la struttura dell'array fino alla foglia testuale.

Una chiave come `trade::widgets.signal.none_value` è sbagliata quando viene
usata come testo perché non contiene il tipo esplicito della foglia e può
confondere il file `widgets.php` con un gruppo di traduzioni. Il risultato può
essere una chiave stampata a video, un array passato a Blade oppure una
traduzione non trovata.

La stessa forma è fissata a livello di progetto da
[Xot ADR 0037](../../../Xot/docs/adr/0037-translation-key-protocol.md)
(`decision-makers: [Xot, Lang]`): questo ADR ne è la copia locale, con
l'aggiunta della regola «leggere il catalogo owner prima di cambiare una
chiave». Se debba restare o essere marcato `superseded` da Xot 0037 è una
decisione aperta del proprietario del modulo.

Un promemoria mnemonico precedente parlava di «tipo implicito»: il file che lo
conteneva non esiste più nel repository (verificato 2026-11-26) e, se
riapparisse, non prevale né su questo ADR né sulla struttura reale dei file
lingua.

## Driver della decisione

- ogni chiave deve essere risolvibile dal file lingua owner;
- il tipo della foglia deve essere leggibile senza conoscere il chiamante;
- la stessa forma deve funzionare in Blade, PHP, Filament e CMS;
- le traduzioni devono restare nel modulo o tema che possiede il testo;
- non si devono correggere chiavi senza prima leggere il file lingua reale.

## Alternative scartate

- `trade::widgets.signal.none_value`: manca il tipo esplicito della foglia;
- `trade::signal.none_value`: non identifica il file lingua;
- testo italiano direttamente nella Blade: impedisce fallback e traduzione;
- chiavi inventate senza leggere il catalogo owner: crea traduzioni fantasma;
- namespace del tema concreto dentro una view riusabile: lega il componente a
  un solo tema.

## Decisione

Le nuove chiavi seguono questa forma:

```text
<namespace>::<contesto>.<collezione>.<chiave>.<tipo>
```

Esempio strutturale:

```php
// Modules/Trade/lang/it/widgets.php
return [
    'signal' => [
        'none_value' => [
            'text' => '—',
        ],
    ],
];
```

```blade
{{ __('trade::widgets.signal.none_value.text') }}
```

L'esempio mostra la forma, non autorizza ad aggiungere `text` a un catalogo
senza verificare la struttura effettiva. Se la foglia reale è, per esempio,
`message` o `label`, si usa quel tipo già presente nel file owner.

Il contesto dopo `::` è il nome del file (`widgets.php`), non una chiave
arbitraria dell'array. Per i temi il namespace pubblico è `pub_theme::`, così
la view resta compatibile con il tema attivo.

## Conseguenze

- Buono: una chiave può essere ricostruita dal percorso del file e dall'array.
- Buono: il tipo impedisce di rendere accidentalmente un array come stringa.
- Buono: l'owner del testo resta chiaro e i cataloghi possono essere verificati
  per locale.
- Cattivo: le chiavi legacy a due o tre segmenti richiedono migrazione
  graduale, non una sostituzione cieca.
- Cattivo: una chiave valida sintatticamente può comunque mancare in una
  lingua; serve il controllo dei cataloghi.

## Conferma

- Regola di revisione: prima di modificare una chiave, leggere il file
  `lang/<locale>/<contesto>.php` dell'owner e verificare che la foglia sia una
  stringa e che esista nei locali richiesti.
- Regola di revisione: cercare le chiavi con `::` e confrontarle con la forma
  prima del commit.
- Regola di revisione: ogni chiave nuova ha quattro segmenti dopo `::`, la
  foglia è una stringa in ogni catalogo e i placeholder coincidono tra le
  lingue.
- Regola di revisione: quando una chiave viene corretta, il codice chiamante e
  i cataloghi delle lingue supportate si aggiornano nello stesso cambiamento,
  mantenendo i placeholder. (Recuperata dal lato locale del merge del
  2026-11-30: stava solo nello stub `0005-lang-owns-localization-data.md` e
  nell'indice, che ora rimandano a questo ADR e a `0005`.)
- Nessuna conferma automatica della forma oggi. Lo script
  `bashscripts/tools/i18n/check-key-shape.py`, citato dalla versione precedente
  di questo ADR, non esiste (verificato 2026-11-26: la cartella contiene solo
  `audit-locales.py`, che controlla chiavi grezze e testi non tradotti sulle
  pagine pubbliche, non la forma). Proposta: un test Pest in
  `Modules/Lang/tests/` che percorra `lang/it/*.php` di ogni modulo e fallisca
  su una foglia non stringa dove il codice cita una chiave a tre segmenti.


---

## Fonte: `docs/adr/0003-filament-labels-are-autoconfigured-by-lang-provider.md`

---
title: "ADR — Le etichette Filament si configurano da LangServiceProvider"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
decision-makers: [Lang module owner]
module: Lang
qmd: "ADR AutoLabelAction LangServiceProvider configureUsing label Filament traduzione chiave debug_backtrace"
---

# Le etichette Filament si configurano da LangServiceProvider

## Contesto

Ogni campo, colonna, filtro, entry, sezione, step e azione Filament ha bisogno di etichetta, segnaposto e testo d'aiuto tradotti. La regola di progetto vieta stringhe hardcoded nelle UI: niente `->label('...')` (`docs/wiki/rules/translations.md:80`). Serve un meccanismo unico che ricavi il testo da un file di traduzione del modulo owner del componente.

Questo ADR e [0004](decisions-01.md) descrivono la stessa scelta da due lati: 0003 il punto di aggancio (`LangServiceProvider`), 0004 l'origine dei testi (file di lingua del modulo). Se vadano fusi è una decisione aperta del proprietario del modulo.

## Driver della decisione

- Nessuna stringa visibile nei sorgenti Filament dei moduli: le etichette vivono in `Modules/<Mod>/lang`.
- Copertura uniforme di tutti i tipi di componente senza che ogni Resource se ne occupi.
- Una chiave di traduzione prevedibile derivata dalla classe che costruisce il componente.
- Un componente senza chiave non deve far cadere il rendering della pagina.

## Alternative scartate

- **`->label()` esplicito in ogni componente**: stringhe hardcoded e traduzioni sparse, vietato dalla regola di progetto.
- **Un trait o una base da richiamare in ogni Resource**: copertura dipendente dalla disciplina di chi scrive, componenti dimenticati senza etichetta.
- **Sola traduzione dichiarativa nei file di lingua senza hook**: il componente non saprebbe quale chiave leggere.

## Decisione

Scelta: **`configureUsing` globale dei componenti Filament in `LangServiceProvider::registerFilamentLabel()`**, che chiama `AutoLabelAction` per `Field`, `Entry`, `Section` (intestazione), `BaseFilter`, `Column`, `Step` e `Action` (`app/Providers/LangServiceProvider.php:48-145`). L'Action individua la classe chiamante da `debug_backtrace()` (`app/Actions/Filament/AutoLabelAction.php:73`, in `findCallerFrame()`), ne ricava la chiave con `GetTransKeyAction` e, se la traduzione manca, la salva con `SaveTransAction` (solo in locale, `:216-218`). Senza classe chiamante riconoscibile restituisce il componente invariato invece di sollevare un'eccezione (`:132-157`).

## Conseguenze

- Buono, perché ogni componente Filament dei moduli ottiene etichette tradotte senza codice per componente.
- Buono, perché un chiamante non identificabile degrada a campo senza etichetta e non a pagina rotta.
- Cattivo, perché la chiave dipende dallo stack delle chiamate: cambiare la classe chiamante o la finestra di `array_slice` riscrive le chiavi, quindi i file di lingua su disco (docblock `AutoLabelAction.php:40-70`).
- Cattivo, perché la scrittura automatica può persistere segnaposto uguali al nome del campo: esiste `CleanPlaceholderTranslationsAction` proprio per ripulirli.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php`: etichetta presa dal file del modulo chiamante (`LANG-AUTOLABEL-INV-1`), salvataggio solo delle etichette mancanti (`-INV-2`), testo ausiliario uguale al nome non applicato (`-INV-3`). Contratto: [auto-label-action](contracts-01.md).
- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionRespectsSwitchTest.php`: il salvataggio rispetta l'interruttore.
- Non confermati da un test: il ramo «chiamante non identificabile» e le invarianti `LANG-AUTOLABEL-INV-4`, `-5` e `-6` del contratto. I test che esercitano quei rami (`tests/Unit/LangFinalGapsTest.php:321` e `:357`, `LangCoverageGapsTest.php:359`) asseriscono solo che `execute()` restituisca lo stesso componente, cosa vera in ogni ramo. Proposta: asserire l'etichetta `FIX:<chiave>` e l'assenza di `SaveTransAction::execute` nei due casi.
- Documento descrittivo: [filament-label](domain-03.md).


---

## Fonte: `docs/adr/0004-filament-labels-from-module-translation-files.md`

---
title: "ADR — Le etichette Filament vengono dai file di lingua del modulo, applicate globalmente con configureUsing"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
module: Lang
decision-makers: [Lang module owner]
tags: [adr, lang, filament, labels, translations, configure-using]
related:
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../../app/Providers/LangServiceProvider.php
  - ../contracts/auto-label-action.md
  - ../../tests/Feature/AutoLabelActionContractTest.php
qmd: "filament labels from translation files etichette"
---

# ADR: le etichette Filament vengono dai file di lingua del modulo, applicate a tutti i componenti

## Contesto

- I moduli girano in più progetti e in quattro lingue: un'etichetta scritta nel codice (`->label('Titolo')`) è una sola
  lingua e un solo progetto.
- Filament permette di configurare ogni componente alla creazione con `Component::configureUsing()`.
- Ogni classe di un modulo ha già una chiave di traduzione derivabile dal nome (Xot `GetTransKeyAction`: modulo +
  classe, es. `blog::article`), e i file di lingua sono organizzati per quella chiave (`fields`, `actions`, `sections`, `steps`).
- Misura (2026-11-24): `grep -rn -- "->label(" Modules/*/app/Filament` trovava 546 righe in 155 file: la regola sotto non
  è rispettata ovunque (rimisurato il 2026-11-26: vedi «Stato attuale»).

Domanda: dove vive il testo che l'utente vede su campi, colonne, azioni e sezioni del pannello?

Questo ADR e [0003](decisions-01.md) descrivono la stessa scelta da due lati
(0004 l'origine dei testi, 0003 il punto di aggancio): se vadano fusi è una decisione aperta del proprietario del modulo.

## Driver della decisione

- Il testo dell'interfaccia deve seguire la lingua e il modulo, non il codice PHP.
- La chiave deve derivarsi da sola (classe chiamante), senza che ogni sviluppatore la ripeta a mano.
- La regola deve valere per **tutti** i componenti Filament senza sostituire le classi di Filament.

## Alternative scartate

- `->label(__('modulo::file.fields.x.label'))` in ogni componente: funziona, ma ripete la chiave a mano e ogni rinomina
  del campo la rompe in silenzio.
- `->translateLabel()` di Filament: traduce la stringa passata, non ricava la chiave dalla classe, e lascia il testo nel codice.
- Una classe base per ogni componente: impossibile senza sostituire tutti i componenti di Filament; `configureUsing` è
  il punto di estensione previsto.

## Decisione

- `LangServiceProvider::registerFilamentLabel()` registra `configureUsing()` su `Field`, `Entry`, `Section`, `BaseFilter`,
  `Column`, `Step`, `Action`; ognuno passa da `AutoLabelAction`.
- `AutoLabelAction` ricava la chiave dalla prima classe `Modules\…` concreta nel backtrace del chiamante e legge
  `<chiave>.fields.<nome>.label` (e `placeholder`, `helper_text`, `description`, `heading`, `icon`).
- Nelle Resource, form, tabelle e azioni dei moduli **non** si scrivono `->label()`, `->placeholder()`,
  `->helperText()`: si aggiunge la chiave al file di lingua del modulo.
- Le sezioni ricevono solo `heading` (in Filament 5 la `label` di una Section si disegna sopra il riquadro: il titolo
  compariva due volte).

## Conseguenze

- Pro: un campo nuovo ha l'etichetta nelle lingue del modulo senza codice; in locale la chiave mancante viene creata
  (vedi [ADR chiavi mancanti solo in locale](decisions-01.md)).
- Contro: `debug_backtrace()` a ogni componente creato; la chiave dipende da quale classe chiama (spostare un form in
  un'altra classe cambia la chiave); un'etichetta mancante in produzione mostra il nome del campo.
- Debito: esistono due `AutoLabelAction` (Lang, registrata; Xot, con file `.to_lang` accanto) e i `->label(` nel
  codice Filament dei moduli sono da migrare ai file di lingua.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php`: etichetta presa dal file
  del modulo chiamante (`LANG-AUTOLABEL-INV-1`), salvataggio solo delle etichette mancanti (`-INV-2`), testo ausiliario
  uguale al nome non applicato (`-INV-3`). Contratto: [auto-label-action](contracts-01.md).
- Regola di revisione: nessun test vieta `->label()` nelle Resource dei moduli. Proposta: un test d'architettura in
  `Modules/Xot/tests/Arch/` (vedi `AGENTS.md`, sezione Commands) che fallisca su un nuovo `->label(` fuori da una lista
  di debito.

## Stato attuale

Il codice contraddice la regola della Decisione. Misura del 2026-11-26, da `laravel/`:
`grep -rn -- "->label(" Modules/*/app/Filament | wc -l` dà 573 righe (`grep -rln` ne dà 162 file), contro 546 righe in
155 file del 2026-11-24: il debito cresce. Nessuna migrazione è nello scope di questa revisione.


---

## Fonte: `docs/adr/0005-lang-owns-localization-data.md`

---
title: "Lang possiede i dati di localizzazione"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
module: Lang
decision-makers: [Lang module owner]
qmd: "lang owns localization data possiede dati"
---

# Lang possiede i dati di localizzazione

## Contesto

Le lingue supportate attraversano routing, contenuti CMS, notifiche e interfacce.

La forma delle chiavi segue il protocollo architetturale di Xot in
[`translation-key-protocol`](../../../Xot/docs/adr/0037-translation-key-protocol.md):
`<namespace>::<file>.<collection>.<key>.<type>`. Perciò una forma come
`trade::widgets.signal.none_value` è incompleta; il tipo finale va scelto dopo
aver letto il catalogo owner, ad esempio
`trade::widgets.signal.none_value.label` quando la foglia è un'etichetta
(vedi anche [0002](decisions-01.md)).

## Driver della decisione

- Mantenere fallback e routing coerenti.

## Alternative scartate

- Hardcodare le stringhe nelle view.
- Gestire una configurazione lingua indipendente per ogni tema.

## Decisione

Lang governa selezione e dati di traduzione; i moduli owner forniscono le chiavi e il tema non duplica traduzioni di dominio.

## Conseguenze

Le lingue restano coerenti tra superfici; una nuova chiave deve avere una sorgente owner e fallback verificabile.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Providers/LangServiceProviderTest.php`: carica i cataloghi dei moduli con il namespace
  corretto, supporta it/en/de e ricade sulla lingua di default quando manca la traduzione (test `falls back to default language when translation missing`).
- `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php`: lingua di default e lingue supportate lette dalla
  configurazione del modulo (`LANG-DEFLOC-INV-1..3`, `LANG-TRANSLOC-INV-1`, `-3`).
- Regola di revisione: «il tema non duplica traduzioni di dominio» non ha un test. Proposta: un test source-level in
  `Themes/Sixteen/tests/` che fallisca su un file `lang/` del tema con chiavi di un modulo owner.


---

## Fonte: `docs/adr/0006-language-switcher-standalone-view.md`

---
title: "Lang — vista language switcher standalone"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
module: Lang
decision-makers: [Lang module owner]
qmd: "language switcher standalone view lang vista"
---

# ADR: vista language switcher standalone

## Contesto

`lang::components.language-switcher` viene montata da un componente Blade pubblico e non è garantito che esista un oggetto Livewire associato.

## Driver della decisione

- Il selettore lingua deve funzionare sulle pagine Folio/Blade senza componente Livewire padre.
- Non introdurre JavaScript obbligatorio per cambiare lingua.
- Riusare la sorgente di localizzazione già preparata dal widget.

## Alternative scartate

- Accedere a `$this` / metodi Livewire dalla vista: fallisce quando il partial è montato fuori da un componente Livewire.
- Switcher basato su form POST o Alpine obbligatorio: aggiunge JS e stato dove bastano link GET localizzati.
- Duplicare la logica URL nella vista Blade: rompe il singolo punto di verità del widget.

## Decisione

`LanguageSwitcherWidget` prepara gli URL localizzati nei dati della lingua. La vista renderizza link HTML ordinari e non accede a `$this`.

## Conseguenze

Il selettore funziona nelle pagine pubbliche Folio/Blade e resta compatibile con la sorgente di localizzazione esistente. L’interazione non richiede JavaScript.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/LangCoverageBoostTest.php`: il componente `LanguageSwitcher` rende la vista
  `lang::components.language-switcher` fuori da Livewire, senza `$this` nell'HTML e con `href=`
  (`LANG-SWITCHVIEW-INV-1`, `-INV-2`, `LANG-SWITCHER-INV-1`; test a `:195-221`). Contratti:
  [language-switcher](contracts-01.md), [language-switcher-component](contracts-01.md).
- Non confermato da un test: la resa su una pagina Folio vera, e che gli `href` coincidano con gli URL del widget (il test
  asserisce solo la presenza di `href=`). Proposta: un test che confronti gli `href` con `LanguageSwitcherWidget::getLanguageUrl()`
  per ogni lingua. `aria-current` e l'assenza di JavaScript (`LANG-SWITCHVIEW-INV-3`, `-4`) sono solo regola di revisione.


---

## Fonte: `docs/adr/0007-missing-translations-written-only-in-local.md`

---
title: "ADR — Le chiavi di traduzione mancanti si scrivono nei file solo in ambiente locale"
type: decision
status: superseded by 0010
created: 2026-11-24
updated: 2026-12-23
module: Lang
decision-makers: [Lang module owner]
tags: [adr, lang, translations, runtime-write, testing, production]
related:
  - ../../app/Actions/SaveTransAction.php
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../contracts/save-trans-action.md
  - ../../tests/Feature/SaveTransActionDefaultTest.php
qmd: "missing translations written only local chiavi"
---

# ADR: le chiavi di traduzione mancanti si scrivono nei file solo in ambiente locale

> Superato il 2026-12-23 da [ADR 0010](decisions-01.md): in locale ogni visita
> riscriveva i file di lingua del repository (#1284). Ora la scrittura è spenta in ogni ambiente e si accende solo con
> `LANG_SAVE_MISSING_TRANSLATIONS=true`. Il testo sotto resta come storia della decisione.

## Contesto

- `AutoLabelAction` gira su ogni componente Filament creato e, se l'etichetta manca, chiede a `SaveTransAction` di
  scriverla nel file PHP di lingua del modulo: comodo in sviluppo, la chiave compare pronta da tradurre.
- Il default era «acceso, tranne sotto test». In produzione un file di lingua riscritto a runtime può restare a metà o con
  una riga appesa dopo `return [];`: un errore di sintassi in un file di lingua manda in 500 ogni pagina che lo carica.
- Sotto test la suite passa su migliaia di etichette: per due volte ha riscritto i file di lingua dell'albero di lavoro,
  lasciando in `git status` modifiche che nessuno aveva fatto (commento in `tests/Feature/SaveTransActionRespectsSwitchTest.php`).
- Il pannello di traduzione deve invece poter salvare in produzione: lì la scrittura è voluta.

Domanda: quando un'etichetta mancante può diventare una scrittura su file?

## Driver della decisione

- Una scrittura a runtime non può mai produrre un file di lingua rotto in produzione (un file con errore di sintassi
  manda in 500 ogni pagina che lo carica).
- La suite di test non deve sporcare l'albero di lavoro con file riscritti da sola.
- Il pannello di traduzione deve conservare la scrittura voluta dall'utente, anche in produzione.

## Alternative scartate

- Default «acceso tranne sotto test» (`! app()->runningUnitTests()`): era la situazione dei 500 in produzione.
- Default nella config del modulo (`config/lang.php`): la config del modulo non è caricata con il nome `lang`, quindi un
  default preso solo da lì restava acceso proprio dove doveva essere spento.
- Chiavi mancanti solo nel DB (`RecordMissingTranslationAction` via `TranslatorAdapter`): nessun file toccato, ma il
  traduttore custom non è registrato (`registerTranslator()` commentato in `LangServiceProvider::boot()`) e le
  traduzioni del progetto vivono nei file, non nel DB.
- Nessuna scrittura automatica: in sviluppo ogni etichetta nuova va aggiunta a mano a quattro lingue, e si scopre tardi.

## Decisione

- `SaveTransAction::execute()` scrive solo se `Config::get('lang.save_missing_translations', app()->isLocal())` è `true`:
  di default solo con `APP_ENV=local`; la chiave, se impostata a `true` o `false`, vince sempre.
- `SaveTransAction::persist()` scrive senza interruttore ed è il solo ingresso usato dal pannello
  (`TranslationFileResource/Pages/EditTranslationFile.php`).
- `AutoLabelAction` chiede di salvare solo le etichette (`label`), mai placeholder, testi d'aiuto o descrizioni: il loro
  «valore di comodo» era il nome del campo, finito a schermo in produzione. I residui si tolgono con
  `php artisan lang:clean-placeholders` (`CleanPlaceholderTranslationsAction`).

## Conseguenze

- Pro: produzione, staging e test non riscrivono mai i sorgenti; in locale chi sviluppa vede comparire le chiavi.
- Contro: in locale i file di lingua cambiano da soli: il diff va riletto prima del commit (le chiavi salvate hanno come
  valore il nome del campo, da tradurre).
- Debito: `config/lang.php` dichiara ancora `'save_missing_translations' => true` (riga 211) con un commento che cita il vecchio
  default (`! app()->runningUnitTests()`); non ha effetto (`XotBaseServiceProvider::registerConfig()` monta il file come `lang.lang`),
  ma inganna chi lo legge.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php Modules/Lang/tests/Feature/SaveTransActionRespectsSwitchTest.php`:
  nessuna scrittura in produzione, staging e test senza configurazione (`LANG-SAVETRANS-INV-1`); scrittura in locale (`-INV-2`);
  la configurazione vince (`-INV-3`); `persist()` scrive anche a interruttore spento (`-INV-4`). Contratto: [save-trans-action](contracts-01.md).
- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php --group=LANG-AUTOLABEL-INV-2`: solo le
  etichette mancanti vengono proposte al salvataggio.
- Non confermato: il debito di `config/lang.php:211` non ha un test. Proposta: togliere la chiave dal file (decisione del proprietario,
  perché `config/lang.php` è fuori da `docs/`).


---

## Fonte: `docs/adr/0008-voci-di-traduzione-non-si-cancellano.md`

---
updated: 2026-12-16
title: "ADR — Le voci dei file di traduzione non si cancellano: AutoLabel le crea, si migliorano"
type: decision
status: accepted
date: 2026-12-09
module: Lang
decision-makers: [utente, Lang]
qmd: "ADR Lang 0008 voci traduzione non si cancellano AutoLabel crea chiavi segnaposto placeholder email mario@example.com valore vuoto CleanPlaceholderTranslationsAction distruttiva ripristino"
related:
  - ./0004-filament-labels-from-module-translation-files.md
  - ./0007-missing-translations-written-only-in-local.md
  - ../stories/0066-autolabel-non-scrive-segnaposto-a-ogni-visita.story.md
---

# ADR — Le voci dei file di traduzione non si cancellano

## Context and Problem Statement

2026-12-09 un agente ha lanciato `CleanPlaceholderTranslationsAction` su `Progressioni/lang` e `Ptv/lang`: 9582 voci
tolte da 249 file (es. `'placeholder' => 'email'`) e cancellati file `it/.php`. L'utente: "non possiamo perdere pezzi
e contenuti dai file di traduzioni, anche perche' vengono ricreati da AutoLabel, ed e' una cosa che voglio che faccia
AutoLabel". Ripristinato tutto (unione HEAD + stato corrente, 0 errori di sintassi). Che cosa si fa di una voce
"segnaposto" (valore uguale al nome)?

## Decision Drivers

* AutoLabel che crea le chiavi e' voluto: mostra cosa va tradotto (ADR 0007).
* Nessuna perdita di contenuto nei file di traduzione.
* Un segnaposto si rende utile, non si elimina.

## Considered Options

* Cancellare i segnaposto (pulizia automatica).
* Tenere sempre le voci; se un testo non deve comparire, valore `''`; meglio ancora un valore utile.

## Decision Outcome

Chosen option: "Tenere sempre le voci; se un testo non deve comparire, valore `''`; meglio ancora un valore utile", because AutoLabel le ricrea comunque e la chiave e' l'elenco di cio' che va tradotto: toglierla perde contenuto e lavoro.

* Mai `unset`/cancellazione di chiavi o file nei `lang/` (anche se "doppie" o uguali al nome), mai lanciare
  `CleanPlaceholderTranslationsAction` / il suo comando finche' cancella (story 0032).
* Migliorare: `'placeholder' => 'email'` → `'mario@example.com'`; aiuto inutile → `''`; etichetta → testo vero.
* Un valore sbagliato che finisce a schermo (es. `navigation.group = "compila scheda po.navigation"`) si corregge con
  il valore vero, non si toglie (guardia Progressioni `.navigation`).

### Consequences

* Good, because i file di traduzione crescono solo, e ogni chiave e' un posto da migliorare.
* Bad, because i file restano lunghi e con valori grezzi finche' qualcuno non li migliora.

### Confirmation

Ripristino 2026-12-09: `git diff --shortstat` di `Progressioni/lang` e `Ptv/lang` rispetto a HEAD = solo righe
aggiunte; `'placeholder' => 'email'` presente in `ptv::worker_section`; guardia Progressioni Lang 10 passed.


---

## Fonte: `docs/adr/0009-cambio-lingua-con-url-localizzato.md`

---
title: "ADR — Cambio lingua con URL localizzato (copia superseded)"
type: stub
status: "superseded by ADR-0001"
created: 2026-11-23
updated: 2026-11-24
module: Lang
qmd: "cambio lingua url localizzato"
---

Superseded da [0001-cambio-lingua-con-url-localizzato.md](decisions-01.md).


# ADR: cambio lingua con URL localizzato

## Contesto

Il front office deve permettere a ospiti e utenti autenticati di cambiare
lingua senza perdere la pagina corrente. Il modulo riceve le lingue da
Laravel Localization e deve evitare URL costruiti con codici non supportati o
un cambio limitato a una preferenza di sessione.

## Driver

- Conservare la pagina equivalente nel nuovo locale.
- Usare una sola fonte per l'elenco dei locali supportati.
- Rendere il widget pubblico e non confonderlo con un editor amministrativo.

## Alternative scartate

- Salvare soltanto il locale in sessione e lasciare l'URL invariato: non
  rende esplicita la lingua nella navigazione.
- Hardcodare `it`, `en`, `de` e `es`: diverge dalla configurazione effettiva.
- Accettare qualsiasi codice passato al metodo Livewire: permette URL per
  locali non supportati.

## Decisione

`LanguageSwitcherWidget` legge `getSupportedLocales()`, costruisce gli URL con
`getLocalizedURL()` e reindirizza solo se il codice è tra quelli supportati.
Il widget è montato esplicitamente nel tema, è visibile senza autenticazione e
non è auto-scoperto come card Filament. Le impostazioni del locale restano nel
backoffice e nella pagina di configurazione dichiarata super-admin-only.

## Conseguenze

- Buono: il link mantiene la rotta equivalente e rende il locale verificabile
  nell'URL.
- Buono: nuove lingue configurate sono disponibili senza modificare il widget.
- Cattivo: una rotta equivalente o una configurazione incompleta può produrre
  fallback `/locale` o una pagina non disponibile.
- Cattivo: il widget dipende dal contratto di Laravel Localization.

## Conferma

- `app/Filament/Widgets/LanguageSwitcherWidget.php:64-120,149-154` deve
  mantenere fonte, validazione e URL localizzato.
- `tests/Unit/Filament/LanguageSwitcherWidgetTest.php` deve verificare
  discovery, locali e redirect; i test `LangHundredPercentCoverageTest.php`
  coprono cambio e fallback.
- `app/Filament/Pages/SettingPage.php:13-30` deve restare il punto delle
  impostazioni supportate/default.

## Verifica

- `Modules/Lang/tests/Unit/Filament/LanguageSwitcherWidgetTest.php`: il widget non è auto-scoperto come card, le
  lingue vengono da LaravelLocalization (non hardcoded), `changeLanguage()` reindirizza con 303 all'URL localizzato,
  `getLanguageUrl()` usa LaravelLocalization con fallback `/{locale}`.
- `Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php`: copre cambio lingua, URL e dati di vista del widget.
- `Modules/Lang/app/Filament/Pages/SettingPage.php` espone le impostazioni di lingua; resta solo revisione che sia
  riservata ai super-admin.


---

## Fonte: `docs/adr/0010-chiavi-mancanti-mai-scritte-da-una-visita.md`

---
title: "ADR — Una visita non scrive mai i file di lingua: chiavi mancanti spente anche in locale"
type: decision
status: accepted
date: 2026-12-23
created: 2026-12-23
updated: 2026-12-23
module: Lang
decision-makers: [Lang module owner]
supersedes: 0007-missing-translations-written-only-in-local.md
tags: [adr, lang, translations, runtime-write, repository]
related:
  - ../../app/Actions/SaveTransAction.php
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../../../../config/lang.php
  - ../contracts/save-trans-action.md
  - ../../tests/Feature/SaveTransActionDefaultTest.php
  - ../../tests/Unit/NoAutoWrittenUserMenuKeysTest.php
qmd: "0010 chiavi mancanti mai scritte visita locale save_missing_translations LANG_SAVE_MISSING_TRANSLATIONS"
---

# ADR: una visita non scrive mai i file di lingua

Supera [ADR 0007](decisions-01.md) («solo in ambiente locale»).

## Contesto

- Con l'ADR 0007 `SaveTransAction::execute()` scriveva le chiavi mancanti quando `APP_ENV=local`, cioè su ogni macchina
  di sviluppo.
- `AutoLabelAction` ricava la chiave dalla classe che chiama: le voci del menu utente (`profile`, `billing`, `register`,
  `logout`) sono cercate nel namespace della pagina aperta. Ogni pagina nuova visitata in locale aggiungeva quindi
  `actions.<voce>.label => '<voce>'` (spesso con `icon` e `tooltip` uguali) al file di lingua della pagina, riscriveva il
  file con `var_export` e ne toglieva i commenti.
- Misurato il 2026-12-23 su `dev`: **171 file** di lingua con queste voci (418 voci), tutte con il valore uguale al nome.
  Sono inerti: `AutoLabelAction` non applica un testo uguale al nome del componente, quindi l'etichetta resta quella di
  Filament. Servivano solo a sporcare i diff (#1284, «chiavi di traduzione spazzatura»).

Domanda: chi decide che un'etichetta mancante diventi una riga in un file del repository?

## Driver della decisione

- I file di lingua sono sorgenti: cambiano solo per una scelta di chi li modifica o del traduttore dal pannello.
- Chi sviluppa deve poter raccogliere le chiavi di una pagina nuova, se lo chiede.
- Nessun file di lingua rotto in produzione (motivo dell'ADR 0007, che resta).

## Alternative scartate

- Lasciare il default locale e correggere solo la chiave del menu utente in `AutoLabelAction`: le voci del menu
  sparirebbero, ma ogni altro componente senza etichetta continuerebbe a riscrivere i file a ogni visita. E cambiare il
  criterio del chiamante cambia le chiavi di tutte le etichette già tradotte (vedi `findCallerFrame()`).
- Scrivere le chiavi mancanti fuori dal repository (in `storage/`): i file non verrebbero letti da `trans()`, e chi
  sviluppa dovrebbe comunque copiarle a mano.

## Decisione

- `SaveTransAction::execute()` scrive solo se `Config::get('lang.save_missing_translations', false)` è `true`, in ogni
  ambiente.
- L'interruttore sta in `laravel/config/lang.php` e legge `LANG_SAVE_MISSING_TRANSLATIONS` (assente = spento). La chiave
  morta `save_missing_translations` di `Modules/Lang/config/lang.php` (montata come `lang.lang`, mai letta) è tolta.
- `persist()`, il salvataggio dal pannello di traduzione, resta senza interruttore.
- Le 418 voci già scritte sono state tolte con un controllo semantico: per ogni file, l'array caricato dopo la modifica è
  uguale a quello di prima meno le sole voci con valore uguale al nome, e `php -l` passa. Le voci tradotte davvero (per
  esempio `'logout' => ['label' => 'Esci']`) restano: sono lette e non è provato che non servano.

## Conseguenze

- Pro: aprire pagine in locale non modifica più il repository; `git status` dopo una sessione di prova resta pulito.
- Contro: un'etichetta mancante non compare più da sola nel file; chi vuole raccoglierle accende
  `LANG_SAVE_MISSING_TRANSLATIONS=true`, apre le pagine e rilegge il diff.
- Resta aperto: la chiave delle voci del menu utente continua a dipendere dalla pagina (`AutoLabelAction`). Con la
  scrittura spenta non produce file, ma una voce tradotta in un solo namespace vale solo su quella pagina.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php --group=LANG-SAVETRANS-INV-2`:
  in `local` senza configurazione non si scrive, neanche passando da `AutoLabelAction`.
- `cd laravel && vendor/bin/pest Modules/Lang/tests/Unit/NoAutoWrittenUserMenuKeysTest.php`: nessun file di lingua del
  repository contiene voci del menu utente scritte in automatico (`LANG-SAVETRANS-INV-11`), e la configurazione
  distribuita ha l'interruttore spento.
- Non eseguiti il 2026-12-23: il `vendor` della macchina era incompleto (niente `vendor/bin/pest`, niente `autoload.php`).


---

## Fonte: `docs/adr/README.md`

---
title: "ADR — Lang"
type: index
status: active
owner: Lang
module: Lang
tags: [adr, decisioni, lang, translations]
created: 2026-11-18
updated: 2026-12-08
qmd: "Lang ADR architecture decision record MADR formato localizzazione etichette traduzioni stato copertura"
---

# ADR — Lang

Il **perché** di come Lang porta i testi nel pannello Filament: le etichette nascono dai file di lingua del modulo che
usa il componente (non da `->label()` nel codice), e le chiavi mancanti non diventano mai scritture su file per una
visita (si accende a mano con `LANG_SAVE_MISSING_TRANSLATIONS`), perché un file di lingua riscritto a runtime può mandare
in 500 la produzione e sporca il repository a ogni pagina aperta in locale.

Leggili prima di: scrivere etichette in una Resource, toccare `AutoLabelAction`, `SaveTransAction` o
`LangServiceProvider::registerFilamentLabel()`, cambiare la configurazione `lang.save_missing_translations`, o
modificare il selettore di lingua.

Un ADR del modulo Lang registra una scelta difficile da invertire, sorprendente o frutto di un trade-off reale su localizzazione, traduzioni e cambio lingua; una decisione nuova ne supera una vecchia (`status: superseded` con link alla nuova), non ne riscrive la storia. Non si scrive un ADR per un dettaglio locale o un'ipotesi non verificata. Ogni affermazione ha un file di prova. Template: [0000-template](decisions-01.md); standard: [Xot ADR](../../../Xot/docs/adr/README.md).

## Regola delle chiavi

Le chiavi nuove seguono la forma canonica:

```text
<namespace>::<file>.<collection>.<key>.<type>
```

Il segmento `<file>` è il nome del file PHP in `lang/<locale>`; `<type>` è
sempre esplicito (`label`, `title`, `description`, `message`, ecc.). Perciò
`trade::widgets.signal.none_value` è incompleta: non dichiara il tipo della
foglia e può risolvere un gruppo invece di una stringa. Un esempio completo è
`trade::widgets.signal.empty.value`.

Quando una chiave viene corretta, codice chiamante e cataloghi delle lingue
supportate devono essere aggiornati nello stesso cambiamento, mantenendo i
placeholder. Il riferimento operativo condiviso è
[Xot — protocollo delle chiavi di traduzione](../../../Xot/docs/adr/0037-translation-key-protocol.md).

## Formato MADR

Frontmatter (`title`, `type: decision`, `status`, `created`, `updated`, `module`, `decision-makers`, `qmd`) e sezioni nell'ordine: `## Contesto`, `## Driver della decisione`, `## Alternative scartate`, `## Decisione`, `## Conseguenze`, `## Conferma`. La Conferma è un test esistente, un comando eseguibile da `laravel/` o una regola di revisione; se non c'è, lo dice («Nessuna conferma automatica oggi; proposta: …»). Se il codice contraddice l'ADR si aggiunge `## Stato attuale` (caso di 0004). Nome file `NNNN-kebab-case.md`, senza date. Regole: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md), controllate da `laravel/Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`.

Questo README è l'indice di riferimento della cartella: ogni ADR vi compare come `[titolo](file.md)`.

## ADR presenti

Indice machine-readable con stato: [index.md](decisions-01.md).

| ADR | Decisione | Conferma |
|---|---|---|
| [0001-cambio-lingua-con-url-localizzato](decisions-01.md) | cambio lingua con URL localizzato | test (`LanguageSwitcherWidgetTest`), con due invarianti non provate |
| [0002-translation-key-shape](decisions-01.md) | forma esplicita della chiave e ownership del catalogo | solo regola di revisione |
| [0003-filament-labels-are-autoconfigured-by-lang-provider](decisions-01.md) | le etichette Filament si configurano da `LangServiceProvider` | test (`AutoLabelActionContractTest`), rami limite non asseriti |
| [0004-filament-labels-from-module-translation-files](decisions-01.md) | etichette Filament dai file di lingua del modulo via `configureUsing` | test + regola di revisione; ha `## Stato attuale` |
| [0005-lang-owns-localization-data](decisions-01.md) | Lang possiede i dati di localizzazione | test (`LangServiceProviderTest`, `LangConfigDataTest`) + regola di revisione |
| [0006-language-switcher-standalone-view](decisions-01.md) | vista language switcher standalone con URL precomputati | test (`LangCoverageBoostTest`), resa Folio non provata |
| [0007-missing-translations-written-only-in-local](decisions-01.md) | `superseded by 0010` | — |
| [0010-chiavi-mancanti-mai-scritte-da-una-visita](decisions-01.md) | una visita non scrive i file di lingua, neanche in locale (#1284) | test (`SaveTransActionDefaultTest`, `NoAutoWrittenUserMenuKeysTest`), non eseguiti il 2026-12-23 |
| [0009-cambio-lingua-con-url-localizzato](decisions-01.md) | `superseded by 0001-cambio-lingua-con-url-localizzato.md` | — |

Copie con path senza numero, tenute per non rompere i link storici (verificato il 2026-12-08: tutte con `status: accepted`):

- [cambio-lingua-con-url-localizzato](decisions-01.md) — canonico: 0001.
- [filament-labels-from-module-translation-files](decisions-01.md) — canonico: 0004.
- [lang-owns-localization-data](decisions-01.md) — canonico: 0005.
- [language-switcher-standalone-view](decisions-01.md) — canonico: 0006.
- [missing-translations-written-only-in-local](decisions-01.md) — canonico: 0007.

Policy trasversale su dati sacri e test isolati: [0013-dati-sacri-migrazioni-e-test](../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md).

## Stato di copertura

Misura del 2026-11-26, su 7 ADR vivi e 2 stub.

- 6 ADR su 7 hanno almeno un test come Conferma; 1 (`0002`) ha solo regole di revisione. Nessuno dei sette è provato per intero: i limiti sono scritti nella sezione Conferma di ciascuno.
- Lo script citato prima da `0002` (`bashscripts/tools/i18n/check-key-shape.py`) non esisteva: tolto (`audit-locales.py` è l'unico strumento in `bashscripts/tools/i18n`).
- Pest non è stato eseguito in questa revisione: i comandi nelle Conferme sono quelli giusti per i test indicati, ma non ho il verde.

## Decisioni aperte

- `0002` ripete in forma locale Xot ADR [0037](../../../Xot/docs/adr/0037-translation-key-protocol.md) (stessa forma di chiave, `decision-makers: [Xot, Lang]`): tenerlo o marcarlo `superseded`?
- `0003` e `0004` descrivono la stessa scelta (le etichette Filament si configurano con `configureUsing` dai file di lingua del modulo): fonderli?

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Lang** (repository Git `module_lang_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — Le voci dei file di traduzione non si cancellano: AutoLabel le crea, si migliorano](decisions-01.md) — accepted
- [ADR — Cambio lingua con URL localizzato (copia superseded)](domain-24.md#documenti-condensati-a67bf47cb7) — superseded by ADR-0001
- ADR — Cambio lingua con URL localizzato — superseded
- ADR — Le etichette Filament vengono dai file di lingua del modulo, applicate globalmente con configureUsing — superseded
- Lang possiede i dati di localizzazione — superseded
- Lang — vista language switcher standalone — superseded
- ADR — Le chiavi di traduzione mancanti si scrivono nei file solo in ambiente locale — superseded


---

## Fonte: `docs/adr/cambio-lingua-con-url-localizzato.md`

---
title: "ADR — Cambio lingua con URL localizzato"
type: stub
status: superseded
created: 2026-11-23
updated: 2026-11-24
module: Lang
superseded_by: ./0001-cambio-lingua-con-url-localizzato.md
---

Superseded da [0001-cambio-lingua-con-url-localizzato.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: cambio lingua con URL localizzato

## Contesto

Il front office deve permettere a ospiti e utenti autenticati di cambiare
lingua senza perdere la pagina corrente. Il modulo riceve le lingue da
Laravel Localization e deve evitare URL costruiti con codici non supportati o
un cambio limitato a una preferenza di sessione.

## Driver

- Conservare la pagina equivalente nel nuovo locale.
- Usare una sola fonte per l'elenco dei locali supportati.
- Rendere il widget pubblico e non confonderlo con un editor amministrativo.

## Alternative scartate

- Salvare soltanto il locale in sessione e lasciare l'URL invariato: non
  rende esplicita la lingua nella navigazione.
- Hardcodare `it`, `en`, `de` e `es`: diverge dalla configurazione effettiva.
- Accettare qualsiasi codice passato al metodo Livewire: permette URL per
  locali non supportati.

## Decisione

`LanguageSwitcherWidget` legge `getSupportedLocales()`, costruisce gli URL con
`getLocalizedURL()` e reindirizza solo se il codice è tra quelli supportati.
Il widget è montato esplicitamente nel tema, è visibile senza autenticazione e
non è auto-scoperto come card Filament. Le impostazioni del locale restano nel
backoffice e nella pagina di configurazione dichiarata super-admin-only.

## Conseguenze

- Buono: il link mantiene la rotta equivalente e rende il locale verificabile
  nell'URL.
- Buono: nuove lingue configurate sono disponibili senza modificare il widget.
- Cattivo: una rotta equivalente o una configurazione incompleta può produrre
  fallback `/locale` o una pagina non disponibile.
- Cattivo: il widget dipende dal contratto di Laravel Localization.

## Conferma

- `app/Filament/Widgets/LanguageSwitcherWidget.php:64-120,149-154` deve
  mantenere fonte, validazione e URL localizzato.
- `tests/Unit/Filament/LanguageSwitcherWidgetTest.php` deve verificare
  discovery, locali e redirect; i test `LangHundredPercentCoverageTest.php`
  coprono cambio e fallback.
- `app/Filament/Pages/SettingPage.php:13-30` deve restare il punto delle
  impostazioni supportate/default.

## Verifica

- `Modules/Lang/tests/Unit/Filament/LanguageSwitcherWidgetTest.php`: il widget non è auto-scoperto come card, le
  lingue vengono da LaravelLocalization (non hardcoded), `changeLanguage()` reindirizza con 303 all'URL localizzato,
  `getLanguageUrl()` usa LaravelLocalization con fallback `/{locale}`.
- `Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php`: copre cambio lingua, URL e dati di vista del widget.
- `Modules/Lang/app/Filament/Pages/SettingPage.php` espone le impostazioni di lingua; resta solo revisione che sia
  riservata ai super-admin.


---

## Fonte: `docs/adr/filament-labels-from-module-translation-files.md`

---
title: "ADR — Le etichette Filament vengono dai file di lingua del modulo, applicate globalmente con configureUsing"
type: stub
status: superseded
module: Lang
tags: [adr, lang, filament, labels, translations, configure-using]
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../../app/Providers/LangServiceProvider.php
  - ../contracts/auto-label-action.md
  - ../../tests/Feature/AutoLabelActionContractTest.php
superseded_by: ./0004-filament-labels-from-module-translation-files.md
---

Superseded da [0004-filament-labels-from-module-translation-files.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: le etichette Filament vengono dai file di lingua del modulo, applicate a tutti i componenti

## Contesto

- I moduli girano in più progetti e in quattro lingue: un'etichetta scritta nel codice (`->label('Titolo')`) è una sola
  lingua e un solo progetto.
- Filament permette di configurare ogni componente alla creazione con `Component::configureUsing()`.
- Ogni classe di un modulo ha già una chiave di traduzione derivabile dal nome (Xot `GetTransKeyAction`: modulo +
  classe, es. `blog::article`), e i file di lingua sono organizzati per quella chiave (`fields`, `actions`, `sections`, `steps`).
- Misura (2026-11-24): `grep -rn -- "->label(" Modules/*/app/Filament` trova 546 righe in 155 file: la regola sotto non
  è rispettata ovunque.

Domanda: dove vive il testo che l'utente vede su campi, colonne, azioni e sezioni del pannello?

## Decisione

- `LangServiceProvider::registerFilamentLabel()` registra `configureUsing()` su `Field`, `Entry`, `Section`, `BaseFilter`,
  `Column`, `Step`, `Action`; ognuno passa da `AutoLabelAction`.
- `AutoLabelAction` ricava la chiave dalla prima classe `Modules\…` concreta nel backtrace del chiamante e legge
  `<chiave>.fields.<nome>.label` (e `placeholder`, `helper_text`, `description`, `heading`, `icon`).
- Nelle Resource, form, tabelle e azioni dei moduli **non** si scrivono `->label()`, `->placeholder()`,
  `->helperText()`: si aggiunge la chiave al file di lingua del modulo.
- Le sezioni ricevono solo `heading` (in Filament 5 la `label` di una Section si disegna sopra il riquadro: il titolo
  compariva due volte).

## Alternative scartate

- `->label(__('modulo::file.fields.x.label'))` in ogni componente: funziona, ma ripete la chiave a mano e ogni rinomina
  del campo la rompe in silenzio.
- `->translateLabel()` di Filament: traduce la stringa passata, non ricava la chiave dalla classe, e lascia il testo nel codice.
- Una classe base per ogni componente: impossibile senza sostituire tutti i componenti di Filament; `configureUsing` è
  il punto di estensione previsto.

## Conseguenze

- Pro: un campo nuovo ha l'etichetta nelle lingue del modulo senza codice; in locale la chiave mancante viene creata
  (vedi [ADR chiavi mancanti solo in locale](decisions-01.md)).
- Contro: `debug_backtrace()` a ogni componente creato; la chiave dipende da quale classe chiama (spostare un form in
  un'altra classe cambia la chiave); un'etichetta mancante in produzione mostra il nome del campo.
- Debito: esistono due `AutoLabelAction` (Lang, registrata; Xot, con file `.to_lang` accanto) e 546 `->label(` nel
  codice Filament dei moduli da migrare ai file di lingua.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php`: etichetta presa dal file
  del modulo chiamante, salvataggio solo delle etichette mancanti, testo ausiliario uguale al nome non applicato.
- Solo revisione: nessun test vieta `->label()` nelle Resource dei moduli (misura nel Contesto).


---

## Fonte: `docs/adr/index.md`

---
title: "Lang ADR index"
module: Lang
qmd: "lang adr decisions authoring"
---

# Lang ADR index

This is the machine-readable inventory of architecture decisions owned by the **Lang** module.

An ADR records a difficult-to-reverse or surprising choice with a real trade-off. It states context, decision drivers, considered options, consequences, and a repeatable confirmation. A new decision supersedes an old one; it does not silently rewrite history.

## Decisions

- [0001-cambio-lingua-con-url-localizzato](decisions-01.md)
- [0002-translation-key-shape](decisions-01.md)
- [0003-filament-labels-are-autoconfigured-by-lang-provider](decisions-01.md)
- [0004-filament-labels-from-module-translation-files](decisions-01.md)
- [0005-lang-owns-localization-data](decisions-01.md)
- [0006-language-switcher-standalone-view](decisions-01.md)
- [0007-missing-translations-written-only-in-local](decisions-01.md)
- [0008-voci-di-traduzione-non-si-cancellano](decisions-01.md)
- [0010-chiavi-mancanti-mai-scritte-da-una-visita](decisions-01.md)

Stub superseded (puntano al canonico numerato): [lang-owns-localization-data](decisions-01.md),
[language-switcher-standalone-view](decisions-01.md).

## Authoring

Use the shared template and rules in [Xot ADR standards](../../../Xot/docs/adr/README.md). Do not create an ADR for a local implementation detail or an unverified hypothesis.


---

## Fonte: `docs/adr/lang-owns-localization-data.md`

---
updated: 2026-12-16
title: "Lang possiede i dati di localizzazione"
type: stub
status: superseded
module: Lang
superseded_by: ./0005-lang-owns-localization-data.md
---

Superseded da [0005-lang-owns-localization-data.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# Lang possiede i dati di localizzazione

## Contesto

Le lingue supportate attraversano routing, contenuti CMS, notifiche e interfacce.

## Decisione

Lang governa selezione e dati di traduzione; i moduli owner forniscono le chiavi e il tema non duplica traduzioni di dominio.

La forma delle chiavi segue il protocollo architetturale di Xot in
[`translation-key-protocol`](../../../Xot/docs/adr/0037-translation-key-protocol.md):
`<namespace>::<file>.<collection>.<key>.<type>`. Perciò una forma come
`trade::widgets.signal.none_value` è incompleta; il tipo finale va scelto dopo
aver letto il catalogo owner, ad esempio
`trade::widgets.signal.none_value.label` quando la foglia è un'etichetta.

## Driver della decisione

- Mantenere fallback e routing coerenti.

## Alternative scartate

- Hardcodare le stringhe nelle view.
- Gestire una configurazione lingua indipendente per ogni tema.

## Conseguenze

Le lingue restano coerenti tra superfici; una nuova chiave deve avere una sorgente owner e fallback verificabile.

## Conferma

Verificare risoluzione locale, fallback e cataloghi del modulo Lang.

## Verifica

- `Modules/Lang/tests/Unit/Providers/LangServiceProviderTest.php`: carica i cataloghi dei moduli con il namespace
  corretto, supporta it/en/de e ricade sulla lingua di default quando manca la traduzione.
- `Modules/Lang/tests/Unit/Datas/LangConfigDataTest.php`: lingua di default e lingue supportate lette dalla
  configurazione del modulo.
- Nessun test vieta traduzioni duplicate nel tema: la parte «il tema non duplica traduzioni di dominio» è solo
  revisione (da coprire con un test source-level).


---

## Fonte: `docs/adr/language-switcher-standalone-view.md`

---
title: "Lang — vista language switcher standalone"
type: stub
status: superseded
created: 2026-11-23
updated: 2026-11-24
superseded_by: ./0006-language-switcher-standalone-view.md
---

Superseded da [0006-language-switcher-standalone-view.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: vista language switcher standalone

## Contesto

`lang::components.language-switcher` viene montata da un componente Blade pubblico e non è garantito che esista un oggetto Livewire associato.

## Decisione

`LanguageSwitcherWidget` prepara gli URL localizzati nei dati della lingua. La vista renderizza link HTML ordinari e non accede a `$this`.

## Alternative scartate

Non documentate al momento della decisione: da ricostruire.

## Conseguenze

Il selettore funziona nelle pagine pubbliche Folio/Blade e resta compatibile con la sorgente di localizzazione esistente. L’interazione non richiede JavaScript.

## Verifica

- `rg -c '\$this' laravel/Modules/Lang/resources/views/components/language-switcher.blade.php` non trova nulla
  (controllato il 2026-11-24): la vista non accede a `$this`.
- `Modules/Lang/tests/Unit/Filament/LanguageSwitcherWidgetTest.php` verifica `getAvailableLocales()` (un URL per locale)
  e `getLanguageUrl()` con fallback.
- `Modules/Lang/tests/Unit/LangHundredPercentCoverageTest.php` copre gli URL e i dati di vista del widget
  (test «covers changeLanguage urls and view data»).
- Contratto della vista: [language-switcher-component](contracts-01.md).


---

## Fonte: `docs/adr/missing-translations-written-only-in-local.md`

---
title: "ADR — Le chiavi di traduzione mancanti si scrivono nei file solo in ambiente locale"
type: stub
status: superseded
module: Lang
tags: [adr, lang, translations, runtime-write, testing, production]
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Actions/SaveTransAction.php
  - ../../app/Actions/Filament/AutoLabelAction.php
  - ../contracts/save-trans-action.md
  - ../../tests/Feature/SaveTransActionDefaultTest.php
superseded_by: ./0007-missing-translations-written-only-in-local.md
---

Superseded da [0007-missing-translations-written-only-in-local.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: le chiavi di traduzione mancanti si scrivono nei file solo in ambiente locale

## Contesto

- `AutoLabelAction` gira su ogni componente Filament creato e, se l'etichetta manca, chiede a `SaveTransAction` di
  scriverla nel file PHP di lingua del modulo: comodo in sviluppo, la chiave compare pronta da tradurre.
- Il default era «acceso, tranne sotto test». In produzione un file di lingua riscritto a runtime può restare a metà o con
  una riga appesa dopo `return [];`: un errore di sintassi in un file di lingua manda in 500 ogni pagina che lo carica.
- Sotto test la suite passa su migliaia di etichette: per due volte ha riscritto i file di lingua dell'albero di lavoro,
  lasciando in `git status` modifiche che nessuno aveva fatto (commento in `tests/Feature/SaveTransActionRespectsSwitchTest.php`).
- Il pannello di traduzione deve invece poter salvare in produzione: lì la scrittura è voluta.

Domanda: quando un'etichetta mancante può diventare una scrittura su file?

## Decisione

- `SaveTransAction::execute()` scrive solo se `Config::get('lang.save_missing_translations', app()->isLocal())` è `true`:
  di default solo con `APP_ENV=local`; la chiave, se impostata a `true` o `false`, vince sempre.
- `SaveTransAction::persist()` scrive senza interruttore ed è il solo ingresso usato dal pannello
  (`TranslationFileResource/Pages/EditTranslationFile.php`).
- `AutoLabelAction` chiede di salvare solo le etichette (`label`), mai placeholder, testi d'aiuto o descrizioni: il loro
  «valore di comodo» era il nome del campo, finito a schermo in produzione. I residui si tolgono con
  `php artisan lang:clean-placeholders` (`CleanPlaceholderTranslationsAction`).

## Alternative scartate

- Default «acceso tranne sotto test» (`! app()->runningUnitTests()`): era la situazione dei 500 in produzione.
- Default nella config del modulo (`config/lang.php`): la config del modulo non è caricata con il nome `lang`, quindi un
  default preso solo da lì restava acceso proprio dove doveva essere spento.
- Chiavi mancanti solo nel DB (`RecordMissingTranslationAction` via `TranslatorAdapter`): nessun file toccato, ma il
  traduttore custom non è registrato (`registerTranslator()` commentato in `LangServiceProvider::boot()`) e le
  traduzioni del progetto vivono nei file, non nel DB.
- Nessuna scrittura automatica: in sviluppo ogni etichetta nuova va aggiunta a mano a quattro lingue, e si scopre tardi.

## Conseguenze

- Pro: produzione, staging e test non riscrivono mai i sorgenti; in locale chi sviluppa vede comparire le chiavi.
- Contro: in locale i file di lingua cambiano da soli: il diff va riletto prima del commit (le chiavi salvate hanno come
  valore il nome del campo, da tradurre).
- Debito: `config/lang.php` dichiara ancora `'save_missing_translations' => true` con un commento che cita il vecchio
  default (`! app()->runningUnitTests()`); non ha effetto, ma inganna chi lo legge.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Lang/tests/Feature/SaveTransActionDefaultTest.php Modules/Lang/tests/Feature/SaveTransActionRespectsSwitchTest.php`:
  nessuna scrittura in produzione, staging e test senza configurazione; scrittura in locale; la configurazione vince;
  `persist()` scrive anche a interruttore spento (group `LANG-SAVETRANS-INV-1` … `-5`).
- `vendor/bin/pest Modules/Lang/tests/Feature/AutoLabelActionContractTest.php --group=LANG-AUTOLABEL-INV-2`: solo le
  etichette mancanti vengono proposte al salvataggio.
