# decisions-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0050-view-per-convenzione-mai-dichiarata.md`

---
updated: 2026-12-16
status: "accepted"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — La view di una pagina XotBase si ricava dalla classe: mai protected string $view nella sottoclasse"
type: decision
qmd: "ADR Xot 0050 view convenzione protected string view XotBasePage XotBaseResourcePage HasConventionalView XotBaseField getView GetViewByClassAction gerarchia classi base astratta convention over configuration"
related:
  - ../../../Ptv/docs/adr/0013-pagine-compilazione-dry-kiss-clean-code.md
  - ../../../Ptv/docs/bmad/stories/0103-compila1-semplificazione-dry-kiss.story.md
---

# La view si ricava dalla classe: mai `$view` nella sottoclasse

## Context and Problem Statement

`XotBasePage` (Resources e Pages) e `XotBaseField` calcolano la view dal nome della classe (`getView()`):
`{modulo}::filament.pages.{classe-kebab}` per le pagine delle Resource, il percorso del namespace
(`GetViewByClassAction`) per le altre. Molte sottoclassi dichiaravano comunque `protected string $view = '...'`:
24 con lo stesso valore che la base calcola (ridondanza pura), 33 con percorsi non convenzionali. Caso nato in
`Ptv\...\BaseCompilaRatingsScheda`: base astratta in Ptv, pagine concrete in Progressioni, quindi la convenzione
avrebbe cercato una view per ogni pagina concreta.

## Decision Drivers

* Convenzione al posto di configurazione: la view sta dove ci si aspetta, senza dichiararla.
* Un'informazione in un posto solo (il nome della classe e il file).
* Basi astratte condivise tra moduli devono poter fornire la view a tutte le sottoclassi.

## Considered Options

* Lasciare `$view` dove serve.
* Una view per ogni pagina concreta che include quella condivisa.
* **`getView()` risale la gerarchia: vince la prima classe (fuori da Xot) che ha la sua view convenzionale.**

## Decision Outcome

Chosen option: "`getView()` risale la gerarchia", because una base astratta condivisa serve tutte le pagine concrete senza file duplicati, e una pagina concreta la sostituisce solo creando il file nel suo modulo.

* Chi estende `XotBase*` non dichiara `$view`.
* **Ogni base Xot calcola la view**. Per le pagine delle Resource il calcolo e' in un solo punto, il trait
  `Xot\Filament\Traits\HasConventionalView` (usato da `Resources\Pages\XotBasePage` e `XotBaseResourcePage`):
  `{modulo}::filament.pages.{classe-kebab}` per `static::class` e i genitori, vince la prima che esiste; se nessuna
  esiste, la `$view` dichiarata (legacy) o il default di Filament. Se una base non calcola la view, la si aggiunge
  alla base, non si dichiara `$view` nelle sottoclassi (richiesta utente 2026-12-09).
* Una view non convenzionale si **sposta** nel percorso convenzionale invece di dichiararla.

### Consequences

* Good, because 24 dichiarazioni ridondanti rimosse; `ptv::filament.pages.base-compila-ratings-scheda` serve tutte le compila1.
* Bad, because 33 dichiarazioni legacy restano finche' la loro view non viene spostata (backlog nella story Ptv 0103), una alla volta con prova di rendering.

### Confirmation

Cricchetto `Modules/Xot/tests/Unit/Filament/XotBaseSubclassesDoNotDeclareViewTest.php` (XotBasePage, XotBaseResourcePage, XotBaseField): il numero di dichiarazioni puo' solo scendere (33 al 2026-12-09).

## Verifica

`Modules/Xot/tests/Unit/Filament/XotBaseSubclassesDoNotDeclareViewTest.php` verde (rosso verificato abbassando il limite); 23 pagine/campi concreti risolvono la stessa view esistente senza `$view`.

## Regola complementare: navigationIcon

Chi estende una classe XotBase non dichiara neppure la proprietà statica
navigationIcon. Le icone sono risolte dalle basi Xot e dalle traduzioni del modulo
(`navigation.icon`), così il metadato resta localizzabile e non viene duplicato nelle
classi foglia. La verifica statica deve lasciare zero dichiarazioni di
`protected static ... $navigationIcon` nelle classi applicative che estendono XotBase.

## Semantica delle classi e `@see`

Ogni classe concreta che rappresenta un'eccezione, una fixture o un punto di estensione
deve avere un docblock immediatamente prima della dichiarazione con un `@see` semantico.
Il riferimento deve spiegare quale base, contratto, test o decisione rende la classe
comprensibile; non vale un riferimento alla classe stessa e non si aggiunge documentazione
ornamentale alle classi senza un significato specifico. In questo modo il codice AI-assisted
conserva il legame tra nome, responsabilità e regola architetturale.

## Nota di unione e correzione (2026-12-09)

Un altro agente, in parallelo, aveva scritto `0050-non-ridefinire-view-in-xot-base-pagine.md` togliendo `$view`
anche da pagine che estendono **`XotBaseResourcePage`** e da pagine `XotBasePage` con view non convenzionale.
Verifica sul codice (`getView()` di ogni pagina): 3 pagine IR non trovavano piu' la view (Compila IR in errore) e 4
pagine (Compila ICL, ViewSchedule, Preview Mail/Notification) ricadevano sulla pagina vuota di Filament.
Correzione (definitiva, dopo la richiesta utente "se XotBaseResourcePage non calcola la view, devi aggiungere il calcolo"):

* `XotBaseResourcePage` ora calcola la view (trait `HasConventionalView`, lo stesso di `Resources\Pages\XotBasePage`).
* View spostate nel percorso convenzionale (`git mv`) e `$view` tolto: Compila e SendMail IR, Compila ICL
  (`indennitacondizionilavoro::filament.pages.compila-condizioni-lavoro`), Preview Mail/Notification Template
  (`notify::filament.pages.preview-{mail,notification}-template`).
* `PdfIndennitaResponsabilita` e `ViewSchedule` puntavano a view inesistenti (preesistente): senza `$view` ricadono
  sulla pagina standard di Filament invece di andare in errore.

L'ADR parallelo e' stato unito qui e rimosso per non avere due ADR 0050.

## Estensione alle altre basi XotBase (2026-12-09, story Xot 0189)

Lo stesso ordine dell'utente («se la classe non ricalcola `$view` ed estende una astratta XotBase, aggiungi il metodo
alla astratta») e' arrivato anche dal progetto Trade, che aveva scritto un ADR gemello `0050-view-ricavata-dalla-classe-non-dichiarata`:
e' stato unito qui, come sopra, per non avere due ADR 0050. La const di Trade, nata come 0049, e' ora l'ADR 0053.

**Misura (Trade, 2026-12-09).** 132 righe `$view` in `Modules/*/app`: 59 identiche al nome che la base ricava, circa 45 volute
(la vista dichiarata esiste, la convenzione non trova nulla), circa 10 verso viste inesistenti. Tredici astratte non ricavavano
la vista e le loro sottoclassi la dichiaravano perche' nessun altro lo faceva.

**Decisione.**

1. **Le basi che non la ricavavano usano il trait `Modules\Xot\Filament\Traits\GetViewByClass`** (12 astratte:
   `XotBaseDashboard`, `XotBaseViewRecord`, `XotBaseLogin`, `XotBaseColumn`, `XotBaseTextColumn`, `XotBaseIconColumn`,
   `XotBaseEntry`, `XotBaseViewField`, `XotBaseDatePicker`, `XotBaseRadio`, `XotBaseSection`, `XotBaseActionGroup`). Le pagine
   delle Resource restano su `HasConventionalView`, non ricevono il secondo trait: due trait con `getView()` sono un fatal.
2. **Due famiglie, due precedenze, volutamente non unificate.**
   - `HasConventionalView` (pagine delle Resource): vince la convenzione `{modulo}::filament.pages.{classe}` risalendo la
     gerarchia; la `$view` dichiarata e' il ripiego legacy. Serve alle basi astratte condivise tra moduli (Ptv).
   - `GetViewByClass` (e `XotBasePage` delle Pages, e i widget): vince la `$view` esplicita che esiste, poi il nome
     ricavato da `GetViewByClassAction`, poi `parent::getView()` (il comportamento di Filament, errore compreso). Qui una
     dichiarazione che esiste e' una scelta (vista condivisa, fuori convenzione) e un file omonimo capitato per caso non
     deve scavalcarla. Un default del vendor non e' una dichiarazione: e' esplicita solo una `$view` scritta in una classe
     `Modules\*` o impostata con `->view()`.
   - Unificarle cambierebbe la vista di pagine Ptv gia' in produzione: serve una story che misuri le pagine una per una.
3. **Si toglie `$view` solo dalle foglie** (nessuna classe del progetto le estende, non astratte) **e solo se `getView()` su
   un'istanza non cambia prima e dopo**. Una `$view` valida ereditata da un padre vince sulla convenzione della
   sottoclasse: `BaseSettingPage` ha 13 figli e togliere la sua riga li manderebbe tutti sulla vista generica;
   `Notify\SettingPage` dichiara `notify::filament.pages.setting` (uguale alla convenzione) ma estende `BaseSettingPage`.
   Il confronto e' sulla vista effettiva, non sulla stringa.
4. **Una `$view` dichiarata che non esiste e' un errore, non un'eccezione.** Riparate: `User\Filament\Pages\Auth\Login`
   (`filament-panels::pages.auth.login` non esiste piu', ora `filament-panels::pages.simple`) e la rotta `view` di
   `ScheduleResource` in Job (`filament-panels::resources.pages.list-records` inesistente, ora `filament-panels::pages.page`).
5. **Le eccezioni che restano portano `/** @see ... */`** che dice perche' sono eccezioni.

**Esito.** Da 122 file con `protected string $view =` a 60 (59 dichiarazioni tolte da 63 file, piu' 4 righe gia' commentate), una
prova per ciascuna con `getView()`/`resolveView()` su un'istanza: 23 + 27 + 6 identiche prima e dopo, 2 cambiate di proposito
(le viste riparate). Restano: 46 volute, le astratte (`BaseSettingPage`, `ListLogActivities`, `RowWidget`), i loro derivati,
`Media\VideoEntry` (estende `Entry` di Filament direttamente: nessuna base applica la convenzione).

**Debito.** `XotBaseField::getView()` e `XotBaseViewColumn::setUp()` ricavano sempre la vista e ignorano `$view`: una
dichiarazione li' non fa niente (e `AddressField`/`OpeningHoursField` lanciano se la vista ricavata non esiste). Va con una
story propria. In Filament 4/5 un `TextColumn` non passa da `getView()` ma da `toEmbeddedHtml()`: la `$view` di una colonna conta
solo se la classe usa `render()`.

**Conferma.** Oltre al cricchetto sopra, `Modules/Xot/tests/Unit/Filament/ViewIsResolvedByClassGuardTest.php`: nessuna foglia
con `$view` uguale alla ricavata, ogni `$view` dichiarata esiste; `ResolvesViewByClassTest.php` per la precedenza e per
l'elenco delle astratte che usano il trait. Story: [0217-view-ricavata-dalla-classe](domain-03.md).


## Addendum 2026-12-09 (Trade) — XotBasePage risale la gerarchia, zero `$view` in Trade

Richiesta utente: «chi estende XotBase<nome> non deve avere `protected string $view =`».
Trade ne aveva 12 (pagine in `resources/views/pages/`, `settings-page`, cluster provider/alpaca/overview).

**Perche' mancava il calcolo nella base.** `XotBasePage::getView()` provava solo `GetViewByClassAction`
(nome completo del namespace, es. `trade::filament.clusters.portfolios.pages.overview`): i blade fuori da
`filament/pages/` e la vista condivisa di un cluster non sono derivabili dalla foglia, quindi le sottoclassi
dichiaravano `$view` perche' nessun altro lo faceva — esattamente il caso vietato da questa ADR.

**Decisione.**

1. `XotBasePage::getView()` aggiunge, dopo `GetViewByClassAction` e prima di `GENERIC_VIEW`, la risoluzione
   gerarchica: per `[static, ...class_parents]` (solo `Modules\*` fuori da Xot) vince il primo
   `{modulo}::filament.pages.{classe-kebab}` esistente (stesso algoritmo di `HasConventionalView`,
   copiato come metodo privato `conventionalViewName()` perche' chiamare il metodo statico del trait da
   una classe che non lo usa e' deprecation PHP). Precedenza invariata: esplicita esistente > convenzione
   namespace > convenzione gerarchica > generica.
2. I blade fuori percorso si **spostano** nel percorso convenzionale (contenuto invariato), poi si cancella
   la dichiarazione. Trade: `pages/{candlesticks,data-sources,market-news,sent-messages,signals-dashboard,
   smart-money,trade-results,trade-runs}` -> `filament/pages/`; `pages/portfolios-alpaca` ->
   `filament/clusters/portfolios/pages/alpaca`; `filament/pages/settings-page` -> `filament/pages/settings`;
   `filament/clusters/portfolios/pages/provider` -> `filament/pages/portfolio-page` (risolta via gerarchia
   da Binance/Coinbase/Etoro/Kraken tramite la base astratta `PortfolioPage`).
3. **Audit cross-modulo** (stesso errore): 6 dichiarazioni identiche al nome ricavato rimossi con prova
   prima/dopo (`JobStatusWidget`, `VideoEntry`, `SendEmail`, `SendPushNotification`, `RowWidget`,
   `GroupColumn`). Restano 15 nel cricchetto (Cms 2, Notify test cluster 11, `AddressField`,
   `BaseSettingPage`): viste volute fuori convenzione — si migrano spostando i blade, una alla volta
   con prova di rendering. Cricchetto abbassato 33 -> 15.

**Verifica.** `getView()` prima/dopo su istanza per le 16 pagine Trade: stessa vista (solo percorso
convenzionale), tutte esistenti; `php -l` su tutti i file toccati; `optimize:clear`.

**Conseguenze.** In Trade `grep 'protected string $view'` = 0 nelle classi che estendono `XotBase*`:
rinominare/spostare una vista = rinominare il file blade, mai la classe. Le basi astratte di modulo
(`PortfolioPage`) servono le figlie per gerarchia senza dichiarare nulla.

## Addendum 2026-12-09 (lezione) — il calcolo mancante si aggiudica alla base, una volta sola

Conferma operativa dell'addendum Trade sopra: il punto non era "togliere righe", ma chiudere il buco
nella base. `XotBasePage::getView()` e `XotBaseWidget::resolveView()` risolvono per convenzione
(gerarchia inclusa); se una sottoclasse dichiara `$view`, o la dichiarazione e' ridondante (identica al
nome ricavato: va cancellata con prova prima/dopo) o la vista e' fuori convenzione (va spostato il
blade). Mai la terza via "dichiaro e documentato": rende la regola facoltativa e la prossima pagina
copia il difetto. Il cricchetto (`XotBaseSubclassesDoNotDeclareViewTest`, ora 15 legacy fuori Trade)
si abbassa solo quando una classe/blade viene migrato davvero.

## Addendum 2026-12-09 (sera) — stato finale, una sola risalita per le basi, errori da non ripetere

Terza ripetizione dell'ordine utente: «chi estende XotBase<nome> non deve avere `protected string $view =`, aggiorna le
docs/adr e cerca e sistema errori simili». Le «46 volute» del primo giro non reggono: erano blade fuori percorso o viste
condivise, quindi un problema di dove sta il file, non una ragione per dichiarare.

**Stato.** In `Modules/*/app` e `Themes/*` le dichiarazioni sono due, e sono le BASI, non le sottoclassi:
`XotBaseWidget::$view` (in Filament `Widget::$view` e' tipizzata e non inizializzata: senza un valore ogni widget va in errore)
e `XotBasePage::$view = ''` (il «vuoto» che fa scattare la convenzione). Guardie: `ViewIsResolvedByClassGuardTest`
(«solo le due basi dichiarano una `$view`») e il cricchetto `XotBaseSubclassesDoNotDeclareViewTest`.

**Algoritmo.** `GetViewByClassAction::executeInHierarchy()`: prima il nome convenzionale della classe, poi quello di ciascun
genitore `Modules\*` che non sia `XotBase*` (la vista di una XotBase e' il ripiego, non si eredita); vince il primo che esiste.
Lo usano `XotBasePage::getView()`, `XotBaseWidget` / `XotBaseInfolistWidget::resolveView()` e il trait `GetViewByClass`
(colonne, entry, campi, dashboard). `XotBasePage` tiene prima di `GENERIC_VIEW` anche il ripiego piatto
`{modulo}::filament.pages.{classe-kebab}` introdotto dall'addendum Trade (Trade: `portfolio-page`). Due regole di nome per le
pagine sono un debito: [story 0218](domain-03.md).

**Come si elimina una `$view` (decisione).**

1. Vista di UNA classe: `git mv` del blade nel percorso convenzionale, contenuto identico (prova: md5 uguale), via la riga.
2. Vista condivisa da piu' classi: o una astratta di famiglia col blade che porta il suo nome (`BaseSettingPage`, `GroupColumn`,
   `RowWidget`), o un blade sottile per classe che include il parziale condiviso:
   `{{-- ... --}} @include('notify::filament.pages.send-email')` (Notify cluster Test, Cms Footer/Breadcrumb).
3. Classe che estende direttamente Filament (`Media\VideoEntry` estendeva `Entry`): si cambia base in `XotBase*`. Era lo stesso
   errore visto da un'altra parte: «mai estendere Filament direttamente».

**Errori trovati (e come non ripeterli).**

- Tolta la `$view` anche alla BASE `XotBaseWidget`: login 500 per alcuni minuti (`Widget::$view must not be accessed before
  initialization`). La regola vale per chi ESTENDE una base, non per la base.
- Tolta insieme alla `$view` anche `protected static ?string $cluster` di `PortfolioPage`: le pagine uscivano dal gruppo
  Portafogli e l'URL diventava `/trade/admin/kraken`. `$cluster`, `$slug`, `$navigation*` non sono viste.
- Un blade col nome convenzionale vince sulla vista ereditata: due stub vuoti (`AI` e `Notify`,
  `resources/views/filament/pages/setting.blade.php`, solo `<x-filament::page>`) avrebbero sostituito il form di
  `BaseSettingPage` con una pagina vuota. Cancellati. Prima di togliere una `$view` si cerca un blade omonimo gia' presente.
- Nome convenzionale che collassa: `checkPrev` toglie il singolare della cartella genitore, quindi `PortfolioPage` dentro
  `Portfolios\Pages` diventa `Portfolio` e poi `` (`...pages.`). Non dare a una classe il nome del suo gruppo + il suffisso.
- Copia-incolla scoperto dalla prova: `Notify\SendTelegram` serviva la vista dell'email. Ora serve quella di Telegram.
- Le rimozioni «alla lettera» senza prova hanno rotto il pannello due volte (Notify/Cms/UI/User in 4 minuti): la guardia a
  soglia non basta, serve la foto di `getView()` prima/dopo
  (`bashscripts/tools/filament/view-snapshot.php`, 219 classi) e un `curl` al login.
- Lo stesso messaggio utente arriva a piu' agenti insieme: si divide il lavoro per file e per base prima di scrivere.

**Conseguenze.** Spostare o rinominare una vista = rinominare il file blade, mai dichiarare. Una figlia nuova di una base con
vista condivisa non scrive nulla. I test che leggevano la proprieta' con la reflection verificano `getView()` o il percorso.

### Errore trovato dopo l'addendum (2026-12-09, notte): la rimozione meccanica porta via anche le righe vicine

Togliere `protected string $view = '...'` con una sostituzione di testo ha cancellato, in `Trade\Filament\Pages\SettingsPage`, anche il
commento di blocco *e le due proprieta' pubbliche che lo precedevano* (`public array $riskData`, `public array $notifyData`):
la pagina Impostazioni non poteva piu' salvare soglie e notifiche (Livewire: `PublicPropertyNotFoundException`), e la rottura
e' stata trovata solo da `BreakerProfileThresholdsTest` nella suite intera (rossa dalle 21:12, commit di sync «.»). Ripristinate le due proprieta'.
Regola: la rimozione di una `$view` taglia **solo** quella riga (e il suo docblock se parla solo di lei); dopo la rimozione si
confrontano le **proprieta' e i metodi** della classe prima/dopo (`git diff` delle righe `-` con `public|protected|private`), non solo `getView()`.
Scansione fatta su tutti i moduli: nessun altro caso (le altre righe sparite appartengono ai file cancellati con la rimozione delle sfide).

## Addendum 2026-12-10: il nome con il suffisso `Widget`

`GetViewByClassAction::execute()` toglie dal nome della classe il suffisso della cartella (`checkPrev`: `GeoMapWidget` in `Widgets` diventa `geo-map`). Dieci widget con la vista chiamata col suffisso (`geo-map-widget.blade.php`: Employee x6, Geo, TechPlanner, UI x2) non la trovavano e cadevano in silenzio su `xot::filament.widgets.base`: senza `$view` dichiarata, la vista propria non veniva mai usata (misurato con `executeInHierarchy` su tutti i `XotBaseWidget` concreti: 46 risolti, 10 no).

Decisione: dopo i due candidati senza suffisso (`pub_theme::` e `{modulo}::`) l'azione prova **gli stessi due con il suffisso**. Viene dopo, quindi non scavalca mai un nome senza suffisso che esiste; cambia l'esito solo per le classi che prima lanciavano. Nessuna `$view` da dichiarare e nessun file Blade da rinominare. Prova: `Modules/Xot/tests/Unit/Actions/View/GetViewByClassActionTest.php` (quattro widget reali, la precedenza, l'elenco dei candidati nell'errore); dopo il fix i widget con vista propria ignorata sono 0. Story: [0224](domain-03.md).

Effetto da conoscere: quei dieci widget ora mostrano la loro vista vera (prima mostravano la generica). Le dieci viste compilano; il rendering con dati reali non e' provato da un test che giri qui.


---

## Fonte: `docs/adr/0051-relation-manager-pesi-ratings.md`

---
status: "superseded"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — Relation manager verso pesi per rating (superseded da Progressioni 0015 e Rating 0007)"
type: decision
qmd: "ADR Xot 0051 superseded relation manager pesi ratings RatingPesiRelationManager causa reale extra_attributes sovrascritti"
related:
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
  - ../../../Rating/docs/adr/0007-form-extra-attributes-si-uniscono.md
---

# Relation manager verso pesi per rating (superseded)

## Context and Problem Statement

Scritta da un altro agente il 2026-12-09 per lo stesso problema (modificando `txt` del rating 3 peso e punteggio
sparivano da compila1). Attribuiva la causa a una relazione pesi mancante e proponeva `RatingPesiRelationManager`
con i 5 campi `peso_*`.

## Decision Drivers

* Revisione incrociata: la causa va verificata sul DB, non dedotta.

## Considered Options

* Tenere questa decisione.
* Sostituirla con le ADR basate sulla causa verificata.

## Decision Outcome

Chosen option: "Sostituirla con le ADR basate sulla causa verificata", because la causa reale era il salvataggio del form che sostituiva `extra_attributes` (Rating 0007) e i pesi per gruppo di posizioni sono la ponte `peso_rating` (Progressioni 0015).

### Consequences

* Good, because una sola decisione valida, nel modulo proprietario.
* Bad, because il numero 0051 resta occupato da una decisione superata.

### Confirmation

Il `RatingPesiRelationManager` proposto usava un'API inesistente (`make()` incompatibile, errore fatale) ed e'
stato tolto dal suo autore; il relation manager reale e' `RatingResource\RelationManagers\PesiRelationManager`.


---

## Fonte: `docs/adr/0052-many-to-many-solo-via-relation-x.md`

---
status: "accepted"
date: 2026-12-09
decision-makers:
  - Xot
module: Xot
title: "ADR — Many-to-many solo con belongsToManyX e morphToManyX, mai belongsToMany/morphToMany"
type: decision
qmd: "ADR Xot 0052 belongsToManyX morphToManyX RelationX belongsToMany morphToMany morphedByMany pivot convenzione pivotClass nome relazione guessBelongsToManyRelation cross-database withTimestamps withPivot"
related:
  - ../traits/relation-x.md
  - ../../../Progressioni/docs/adr/0015-pesi-per-criterio-e-gruppo-posizioni.md
---

# Many-to-many solo con `belongsToManyX` / `morphToManyX`

## Context and Problem Statement

`RelationX` (in ogni `XotBaseModel`) offre `belongsToManyX()` e `morphToManyX()`: classe pivot per convenzione, tabella
qualificata se il pivot sta su un altro database, campi pivot = `fillable` del pivot, timestamp. Restavano chiamate
dirette a `belongsToMany()` (ICL `CondizioniLavoro`/`ServizioEsterno`, nuove relazioni pesi): ognuna rifaceva a mano
`using`/`withPivot`, con differenze (una senza timestamp, una con meno campi pivot) e senza cross-database.
Inoltre la relazione creata da `belongsToManyX` si chiamava `belongsToManyX`: Laravel deduce il nome dal backtrace
saltando solo i propri metodi.

## Decision Drivers

* Un solo modo di dichiarare una many-to-many, uguale in tutti i moduli.
* Il pivot e' la fonte di verita' su tabella e campi.

## Considered Options

* Lasciare libera la scelta.
* Solo `belongsToManyX`/`morphToManyX`, con `pivotClass` per i pivot fuori convenzione, e guardia Pest.

## Decision Outcome

Chosen option: "Solo belongsToManyX/morphToManyX, con pivotClass per i pivot fuori convenzione, e guardia Pest", because toglie le varianti a mano e porta cross-database e timestamp ovunque.

* `belongsToManyX(..., ?string $pivotClass = null)` come `morphToManyX`: pivot esplicito quando il nome non segue
  la convenzione (es. `*Pivot`), e tipo generico preciso (`BelongsToMany<…, TPivot>`).
* Nome della relazione = metodo del modello (`relationXCaller()`), non piu' `belongsToManyX`.
* Convertite: ICL `CondizioniLavoroRelationsTrait`, `ServizioEsternoRelationsTrait`; Progressioni `Peso::ratings()`,
  `Rating::pesi()`. `morphToMany`/`morphedByMany` dirette: nessuna.

### Consequences

* Good, because ogni many-to-many ha pivot, timestamp e cross-database allo stesso modo.
* Bad, because il pivot deve esistere come classe e avere `fillable` completo.

### Confirmation

`Xot/tests/Unit/Models/Traits/ManyToManyOnlyViaRelationXTest.php` (nessuna chiamata diretta in `Modules/*/app`).


---

## Fonte: `docs/adr/0053-const-solo-come-ultima-spiaggia.md`

---
status: "accepted"
date: 2026-12-09
decision-makers: [team back office]
consulted: [ADR Xot 0015, ADR Xot 0049]
informed: [tutti i moduli Laraxot]
qmd: "0053 const ultima spiaggia enum config proprietario see docblock costante duplicata DAY_MS stati stringa backed enum strategia congelata soglie pre-registrate const globali Pest"
related:
  - ./0015-mixed-solo-come-ultima-spiaggia.md
  - ../../../Trade/docs/bmad/stories/0052-const-e-mixed-ultima-spiaggia.story.md
---

# const solo come ultima spiaggia: una scala di sostituzione, e un @see su cio' che resta

## Context and Problem Statement

Il progetto ha una regola scritta per `mixed` (ADR 0015) e una sola riga, in `php-coding` e in `coding-style`, per le
costanti: «no hardcoded values (use constants or config)». Quella riga risponde a «come evito il numero magico?» con
«crea una costante», e non chiede mai che cosa quel valore sia. Il risultato, misurato il 2026-12-09 nel modulo Trade
(il piu' ricco di `const`: 263 in `app`, piu' 58 `const` globali nei test Pest; il resto del repo ne ha circa 160):

- **Lo stesso valore dichiarato in piu' posti.** `DAY_MS = 86_400_000` in 7 file, `WARMUP_DAYS = 500` in 4,
  `FLAT_VOLATILITY = 1e-12` in 4. Se uno cambia, i calcoli «identici» divergono senza errori.
- **Stati travestiti da stringhe.** `RecordDataSourceOutcomeAction::OK|WARNING|ERROR`, `ClassifyAssetAction::CASH|CRYPTO|ETF`,
  i 22 token di `ChartPalette`: sono enum che non sanno di esserlo, quindi niente `match` esaustivo, niente etichette,
  nessun errore se una stringa e' sbagliata.
- **Valori che dipendono dall'ambiente in costanti.** Circa 20 URL di API esterne: un tenant o un test non possono
  sostituirli, e lo stesso servizio compare in piu' classi.
- **`const` globali nei test** (`const USER_A = ...;` in un file Pest): vivono nello spazio globale, due file con lo
  stesso nome vanno in conflitto o si leggono tra loro.
- **Costanti che invece sono giuste.** `SmaVoteStrategyAction::WINDOWS = [50, 100, 200]` e le soglie di
  `JudgeStrategyAction` sono parametri di una strategia congelata e criteri di giudizio pre-registrati: devono restare
  codice versionato, non configurazione, altrimenti diventano regolabili e quindi ottimizzabili a posteriori. Un divieto
  generico di `const` le sposterebbe in config e romperebbe la ragione per cui esistono.

Come per `mixed`, la questione non e' la parola ma il perche': una costante e' lecita quando dice un'invariante vera, ed e'
una scorciatoia quando sta li' per non decidere a chi appartiene il valore.

## Decision Drivers

* **Un valore ha un proprietario.** Lo stato appartiene a un enum, la regolazione alla config, l'URL al servizio, il
  parametro di un'istanza all'istanza. Una `const` copia il valore senza dire di chi e'.
* **Una sola definizione.** Il costo di un valore duplicato non e' il numero di righe, e' la divergenza silenziosa.
* **Immutabilita' dove e' lo scopo.** Strategie congelate e criteri pre-registrati non si toccano a posteriori.
* **Il motivo si scrive dove si legge.** Chi trova una `const` deve sapere subito perche' e' una costante.
* **Nessun dato rotto.** Una stringa persistita in una colonna deve avere lo stesso valore dopo il passaggio a enum.

## Considered Options

* Scala di sostituzione, `const` all'ultimo gradino
* Divieto assoluto di `const`
* Tutto in `config()`
* Tutto in enum
* Lasciare le `const` e aggiungere solo un commento
* Un test `arch()` con allowlist subito

## Decision Outcome

Chosen option: "Scala di sostituzione, `const` all'ultimo gradino", because una `const` e' lecita quando dice un'invariante vera, e le invarianti vere (finestre di una strategia congelata, soglie pre-registrate) sono proprio quelle che un divieto o la config renderebbero regolabili.

`const` e' l'ultimo gradino, non il primo. Si sale solo se il gradino precedente non esprime il valore:

1. **Per istanza**: proprieta' `readonly` o argomento del costruttore. Se cambia da un'istanza all'altra non e' una costante.
2. **Insieme finito di valori o stati**: backed enum (con `EnumTrait`, etichette dal file lang), anche per i sottoinsiemi
   (`BLOCKING` e' un metodo dell'enum, non un array a parte). I valori stringa degli enum persistiti restano identici.
3. **Valore regolabile da tenant, ambiente o test** (soglie operative, URL, limiti dell'interfaccia, finestre di
   default): `config('<modulo>.<chiave>')`, il default nel file di config, la lettura tipizzata con le `Safe*CastAction`.
4. **Valore che appartiene a qualcun altro**: lo si chiede al proprietario, non lo si copia. Un metodo dell'enum
   (`ExchangeProvider::baseUrl()`), una costante della libreria (Carbon per i secondi di un giorno), un'altra classe del
   dominio.
5. **`const` tipizzata** (`public const int NOME`), solo per invarianti vere: costanti matematiche o di protocollo,
   tolleranze numeriche, parametri di una strategia congelata, criteri di giudizio pre-registrati, il nome di un numero
   interno a un solo algoritmo.

Regole che valgono sempre:

* **`@see` su ogni `const` che resta.** Una riga di docblock `/** ... @see <riferimento> */` che dice perche' resta
  costante: l'ADR, la story, il contratto del vendor, la documentazione dell'API, la pre-registrazione. Vale anche per
  ogni `mixed` che resta (vedi ADR 0015): il `@see` e' il punto dove il riferimento si trova.
* **`@see` semantico sulle classi di dominio e sulle eccezioni.** Una classe aggiunta o
  modificata durante una correzione deve collegarsi, nel docblock della classe, alla base,
  al contratto, al test o all'ADR che ne spiega il ruolo. Il riferimento deve aumentare la
  comprensione dell'agente e del manutentore; non è un'etichetta generica né un link alla
  classe stessa.
* **Una sola definizione.** Se lo stesso nome con lo stesso valore compare in due file, uno e' il proprietario e gli
  altri lo leggono; se non c'e' un proprietario naturale lo si crea (un enum, una classe di supporto).
* **Mai `const` globali**, nemmeno nei file Pest. Nei test: dataset, closure, helper o una classe di fixture.
* **Un parametro congelato non va mai in config.** Se la sua ragione di esistere e' non poter essere regolato, la `const`
  e' la scelta corretta e il `@see` rimanda alla pre-registrazione.
* **Si cambia nella stessa modifica.** Se un valore trova il suo proprietario (nasce l'enum, esiste la chiave di config),
  le `const` duplicate si tolgono subito, non «poi».

### Consequences

* Good, because gli stati diventano tipi e un valore sbagliato e' un errore, non una stringa che passa.
* Good, because un valore ripetuto ha un solo posto in cui cambiare.
* Good, because le invarianti vere restano costanti e dicono perche'.
* Bad, because un backed enum al posto di una stringa obbliga a rivedere ogni confronto e ogni colonna che lo
  salva, e una chiave di config in piu' e' un'altra cosa da documentare.
* Bad, because le circa 480 `const` del repo non sono classificate fuori da Trade; la prima ondata e' sul modulo
  Trade (story 0052), poi gli altri moduli, uno alla volta, con la loro chiusura.
* Neutral, because il conteggio per modulo deve scendere, le `const` duplicate tra file devono diventare zero tranne i
  parametri congelati con `@see`, e nessun diff nuovo aggiunge una `const` fuori dai casi dell'ultimo gradino.

### Confirmation

Misura (da `laravel/`, le virgolette sono obbligatorie in zsh):

  ```bash
  grep -rnE '^\s*(public |protected |private )?(final )?const ' Modules/*/app --include='*.php' | awk -F/ '{print $2}' | sort | uniq -c | sort -rn
  grep -rnE '^const [A-Z_]+ *=' Modules/*/tests --include='*.php' | awk -F/ '{print $2}' | sort | uniq -c | sort -rn
  ```

* In review: `git diff -U0 | grep -E '^\+.*\bconst\b'`. Ogni riga aggiunta sta all'ultimo gradino con un `@see`, altrimenti
  si respinge con un rimando a questo ADR.
* Per ogni backed enum nato da una `const`: un test che fissa i valori stringa persistiti e una ricerca che non lasci
  usi della vecchia costante.
* Onesta': oggi non esiste un test automatico dedicato; la presenza di questo ADR non prova l'implementazione.

## Pros and Cons of the Options

### Scala di sostituzione, `const` all'ultimo gradino

* Good, because ogni valore trova il suo proprietario e le invarianti vere restano costanti con il loro motivo
* Bad, because costringe a classificare ogni `const` e a toccare i confronti degli stati diventati enum

### Divieto assoluto di `const`

* Bad, because sposta in config le invarianti vere (finestre di una strategia congelata, soglie

### Tutto in `config()`

* Bad, because stesso difetto, piu' un valore che nel codice si legge senza sapere da quale chiave arriva.

### Tutto in enum

* Bad, because un enum per un numero solo e' un'astrazione senza un insieme finito dietro.

### Lasciare le `const` e aggiungere solo un commento

* Bad, because un commento non impedisce il valore duplicato ne' lo stato come

### Un test `arch()` con allowlist subito

* Bad, because come per `mixed`: senza classificare, l'allowlist e' un baseline mascherato.

## More Information

* [0015-mixed-solo-come-ultima-spiaggia](decisions-01.md): la stessa scala per `mixed`, con la
  convenzione `@see` estesa a entrambi.
* Story Trade [0052-const-e-mixed-ultima-spiaggia](../../../Trade/docs/bmad/stories/0052-const-e-mixed-ultima-spiaggia.story.md):
  la misura, la classificazione e il piano a ondate.
* Second brain: `bashscripts/ai/wiki/rules/phpstan-types.md` (confini del `mixed`) e `enums-states.md` (enum per gli stati).


---

## Fonte: `docs/adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md`

---
updated: 2026-12-22
status: "accepted"
date: 2026-12-10
decision-makers: [Xot, utente]
title: "ADR — Ogni classe porta un docblock con scopo e @see, in un solo blocco"
type: decision
module: Xot
qmd: "ADR 0054 docblock di classe scopo @see un solo blocco semantica AI property method mixin ultimo docblock PHPStan Activity Snapshot property.notFound documentazione ceiling 100 md"
related:
  - ./0011-contract-docblock-reference.md
  - ./0045-docs-ceiling-100-md-enforced.md
  - ./0050-view-per-convenzione-mai-dichiarata.md
  - ../stories/0224-composer-update-w-e-toolchain-phpstan.story.md
  - ../../tests/Unit/Architecture/ClassDocblockIsSingleTest.php
---

# Ogni classe porta un docblock con scopo e `@see`, in un solo blocco

## Context and Problem Statement

L'utente chiede che sopra ogni classe ci sia un `/** @see ... */`, perche' il codice deve poter essere letto per significato
e non solo per forma: un agente (o una persona) che apre una classe deve trovare **a cosa serve** e **dove e' spiegato**, invece
di ricostruirlo dal diff. E' anche la contropartita della regola che toglie dichiarazioni dalle sottoclassi (`$view`,
`$navigationIcon`, ADR 0050): la dichiarazione sparisce, quindi il legame con la vista o con la chiave di traduzione deve restare
visibile altrove.

Misurato il 2026-12-10 su `Modules/*/app` (3.547 classi): 1.572 senza alcun docblock, 2.716 senza `@see`, 831 con `@see`.

Lo stesso giorno la regola, applicata in fretta, ha prodotto un danno: su `Activity\Models\Activity` e `Snapshot` e' stato
aggiunto un **secondo** docblock sopra la classe. PHPStan e l'IDE leggono solo l'ultimo blocco prima della dichiarazione, quindi
le `@property` e le `@method` del primo sono sparite e sono comparsi 50 errori `property.notFound` in una volta. Lo stesso difetto
c'era, silenzioso, in `Job\Models\JobManager`. Come si ottiene il `@see` ovunque senza perdere le tag?

## Decision Drivers

- Semantica leggibile da agenti e persone: scopo in una riga, rimando al documento che lo spiega.
- Un `@see` che punta nel vuoto, o uguale su tutte le classi, e' peggio di nessun `@see`.
- Il tetto di 100 `.md` per `docs/` (ADR 0045) obbliga i bersagli a essere pochi documenti durevoli, non report generati.
- Nessuna regressione per PHPStan: le tag di classe devono restare nell'unico blocco che viene letto.
- Niente backfill di massa fatto a macchina: la regola vale per cio' che si crea o si tocca.

## Considered Options

- Backfill automatico di un `@see` su tutte le classi.
- Un solo docblock per classe, `@see` dentro, applicato a cio' che si crea o si tocca, con una guardia sul difetto noto.
- Lasciare la convenzione solo a parole.

## Decision Outcome

Chosen option: "un solo docblock per classe, `@see` dentro, su cio' che si crea o si tocca", because il backfill automatico scriverebbe rimandi senza significato su 2.716 classi e il primo tentativo di applicare la regola in fretta ha gia' staccato le tag di due modelli; la guardia rende impossibile ripeterlo.

La regola:

1. **Un solo docblock sopra la classe** (anche sopra interfacce, trait ed enum). Il `@see` si aggiunge dentro quello esistente,
   dopo le tag `@property`/`@method`/`@template`/`@mixin` e una riga vuota.
2. **Prima riga: lo scopo**, in una frase («Mappa interattiva della dashboard di Geo»), non il nome della classe ripetuto.
3. **`@see` con un motivo**: `@see Modules/Geo/docs/widgets/geo-map-widget.md architettura, dataset e custom element`. Il bersaglio
   e' un documento di `docs/` del modulo o tema, un ADR, una story, una vista Blade o un file di traduzione, e **deve esistere**
   (guardia: `tests/Unit/Docs/PhpDocReferencesExistTest.php`; elenco e correzione: `python3 bashscripts/tools/docs/check-php-docs-refs.py`).
   Senza un documento pertinente si scrive solo lo scopo: un rimando morto o fuori tema e' peggio di nessun rimando
   (story [6032](domain-09.md#6032-docblock-azioni-scopo-reale-al-posto-dei-rimandi-morti--24c040adcf)).
4. **Le classi XotBase senza `$view`/`$navigationIcon`** rimandano con `@see` alla vista che la convenzione risolve e, se serve,
   alla chiave `navigation.icon` del lang: e' il modo di tenere visibile cio' che la base ricava.
5. **Si applica a cio' che si crea o si tocca.** Il numero di classi senza `@see` si misura e si riporta nelle story, non diventa
   un test rosso: un ratchet sul totale farebbe fallire ogni passata che migliora le cose.

### Consequences

- Good, because chi apre una classe trova scopo e documento senza leggere la storia git.
- Good, because la guardia statica (`ClassDocblockIsSingleTest`) impedisce il secondo docblock che stacca le tag, senza avviare
  l'app e quindi anche quando i marker di merge la fanno cadere.
- Good, because i `@see` proteggono i documenti citati dal taglio del tetto di 100 `.md` (`docs-ceiling-100.py` salta le pagine
  citate da `@see`): sono un motivo in piu' per citare pochi documenti buoni.
- Bad, because il debito resta visibile (2.716 classi senza `@see`) e si riduce solo nel tempo, classe per classe.
- Neutral, because la guardia controlla solo il difetto che fa danni (tag staccate), non la qualita' del `@see`: quella resta alla
  revisione e a `check-php-docs-refs.py`.

### Confirmation

```bash
cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/ClassDocblockIsSingleTest.php   # 4 test, statico
python3 bashscripts/tools/docs/check-php-docs-refs.py                                                   # @see rotti: zero
cd laravel && ./vendor/bin/phpstan analyse Modules                                                       # a cache pulita
```

La prova in negativo: sul `JobManager` com'era in HEAD (due blocchi, `@property`/`@method` nel primo) la guardia scatta; dopo
l'unione dei blocchi nessuna classe del progetto la fa scattare.

## Pros and Cons of the Options

### Backfill automatico di un `@see` su tutte le classi

- Good, because il numero sale subito.
- Bad, because i rimandi sarebbero generici o inesistenti, e un secondo docblock stacca le tag (e' successo).

### Un solo docblock, `@see` dentro, su cio' che si tocca

- Good, because ogni `@see` e' scritto da chi ha capito la classe.
- Bad, because la copertura cresce lentamente.

### Solo a parole

- Bad, because una convenzione senza controllo si perde, come e' successo ai tetti di `docs/` (ADR 0045).

## More Information

- Danno e correzione: story [0196](product-stories-03.md) (Activity, Job).
- Contratti delle Action e `@contract`: [0011](decisions-01.md). Eccezioni alla `$view` con `@see`: [0050](decisions-02.md).
- Regola operativa nella wiki: `bashscripts/ai/wiki/rules/documentation.md` («ogni classe o metodo toccato porta un `@see`»).


---

## Fonte: `docs/adr/0055-story-sempre-numerate-nnnn.md`

---
title: "Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-13
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0055 story numerate NNNN-slug.story.md quattro cifre docs/stories moduli temi rinomina in massa supersede 0040"
---

# Ogni story ha un nome che comincia con quattro cifre (NNNN-slug.story.md), in tutte le cartelle

> **2026-12-16:** le cartelle di story sono superate da [0059](decisions-02.md): solo `docs/stories/`, `docs/bmad/stories/` non si usa più.
## Context and Problem Statement

L'ADR [0040](decisions-01.md) voleva nomi numerati a tre cifre solo nelle cartelle
`docs/bmad/stories`, lasciava `docs/stories` come legacy e vietava le rinumerazioni in massa. Ma AGENTS.md mette le
story proprio in `docs/stories/`, `Modules/*/docs/stories/` e `Themes/*/docs/stories/`, che nessun gate guardava:
il 2026-12-13 c'erano 588 file senza numero in 35 cartelle (es. `docs/stories/error-log-monitor.story.md`).
Marco: «tutte le stories devono partire con un numero NNNN». Come rendiamo la regola vera ovunque e verificabile?

## Decision Drivers

* Ordine esplicito di Marco: numero a quattro cifre per **tutte** le story.
* Un nome numerato si cita e si ordina come un ADR.
* La regola vale nelle cartelle dove gli agenti scrivono davvero, non solo in quelle previste da 0040.
* Nessun link rotto: rinominare insieme ai riferimenti.

## Considered Options

* Lasciare 0040 com'è (tre cifre, solo `docs/bmad/stories`, niente rinomina in massa).
* Numerare solo le story nuove.
* Rinominare tutto subito a `NNNN-` (prossimo numero libero per cartella, in ordine di creazione) e aggiornare i riferimenti, con un gate su tutte le cartelle.

## Decision Outcome

Chosen option: "Rinominare tutto subito a `NNNN-`", because è l'unica che rende vera la regola chiesta da Marco e
il gate impedisce che il debito ritorni.

Regole:

1. Ogni file `.md` in una cartella di story (`docs/stories`, `docs/bmad/stories`, `bashscripts/docs/bmad/stories`, e le
   stesse sotto ogni `Modules/*` e `Themes/*`) comincia con `NNNN-` (quattro cifre). Eccezioni: `README.md`,
   `INDEX.md`, `index.md`, `0000-template.story.md`.
2. Le story sono `NNNN-slug-in-minuscolo.story.md`; la sequenza è per cartella: il prossimo numero libero.
3. Il compagno `.dev.md` di una story ha lo stesso numero della story (`0001-x.story.md` + `0001-x.dev.md`).
4. Le story a tre cifre di 0040 diventano a quattro (`001-` → `0001-`).
5. Supera, di 0040, le regole 1 (cartelle), 2 (tre cifre) e 4 (niente rinomina in massa). Il corpo MADR resta quello di
   [0039](decisions-01.md).

### Consequences

* Good, because ogni story ha un ID ordinabile e citabile ovunque, e il gate lo garantisce.
* Good, because 432 file di riferimenti aggiornati nello stesso commit: i link restano validi.
* Bad, because i link scritti fuori dal repository (chat, issue già chiuse) al vecchio nome non funzionano più.
* Bad, because due agenti in parallelo possono scegliere lo stesso numero (il gate segnala i doppioni nella stessa cartella).

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php`: ogni `.md` delle
  cartelle di story è numerato a quattro cifre e nessun numero di story si ripete nella stessa cartella
  (salvo la coppia `.story.md`/`.dev.md`).
* Rinomina eseguita il 2026-12-13: 588 file, 35 cartelle; story `docs/stories/0017-story-numerate-nnnn.story.md`.

## More Information

* Restano da decidere con Marco 26 coppie di story identiche (copie con nomi diversi nella stessa cartella) e 24
  riferimenti ambigui a nomi presenti in più cartelle: elenco nella story.


---

## Fonte: `docs/adr/0056-eloquent-collection-sempre-con-alias.md`

---
status: "accepted"
date: 2026-12-14
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0056 use Illuminate Database Eloquent Collection as EloquentCollection alias Support Collection conflitto generics PHPStan"
---

# `Illuminate\Database\Eloquent\Collection` si importa sempre come `EloquentCollection`

## Context and Problem Statement

In Laravel due classi molto usate si chiamano `Collection`: `Illuminate\Support\Collection` (generica) e
`Illuminate\Database\Eloquent\Collection` (sottoclasse per i soli modelli: `load`, `loadMissing`, `modelKeys`, `fresh`,
`find`; e `map`/`pluck`/`keys` restituiscono di nuovo una **Support** Collection). Il 2026-12-14 119 file importavano la
versione Eloquent col nome nudo `Collection`, 31 con l'alias `EloquentCollection`. Marco: «facciamo sempre
`use Illuminate\Database\Eloquent\Collection as EloquentCollection`». Come rendiamo la regola vera e stabile?

## Decision Drivers

* Leggendo `Collection` in una firma o in un `@property` non si capisce quale delle due sia, né i metodi disponibili.
* Quando in un file servono entrambe, il nome nudo obbliga ad alias diversi caso per caso (`EloquentCollection`,
  `BaseCollection`, nomi qualificati) o a FQCN sparsi nei docblock.
* I generics PHPStan (`EloquentCollection<int, Model>` vs `Collection<int, mixed>`) devono dire il contratto vero.
* Pint (`fully_qualified_strict_types`) importa i FQCN scritti a mano con il nome nudo `Collection`: se quel nome è già
  la Eloquent, lo fa per la classe sbagliata o non può farlo.

## Considered Options

* Lasciare libero il nome (stato attuale, misto).
* Importare sempre la Eloquent come `EloquentCollection`, con conversione di tutti i file e un test architetturale.

## Decision Outcome

Chosen option: "sempre `EloquentCollection`", because rende esplicito il contratto in ogni file e lascia il nome
`Collection` alla Support Collection, che è quello che Laravel stesso intende col nome nudo.

Regole:

1. `use Illuminate\Database\Eloquent\Collection as EloquentCollection;` — mai senza alias, mai con un alias diverso.
2. Vale per codice e test di `Modules/*`, `Themes/*` e `app/`.
3. Conversione dei 119 file fatta col tokenizer PHP (identificatori e docblock, non i nomi qualificati): 533
   sostituzioni, nessun errore PHPStan nuovo (49 prima e dopo sugli stessi file, tutti preesistenti).

### Consequences

* Good, because chi legge (persona o LLM) sa subito quale Collection ha in mano.
* Good, because `Collection` resta libero per la Support Collection: Pint ora può importare i FQCN scritti a mano.
* Bad, because un diff largo (119 file in 17 moduli/temi) che tocca solo nomi.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Architecture/EloquentCollectionAliasTest.php`: nessun
  `use Illuminate\Database\Eloquent\Collection;` senza alias, né con un alias diverso da `EloquentCollection`.
* Story Xot `docs/stories/0201-eloquent-collection-alias.story.md`, issue #431.


---

## Fonte: `docs/adr/0057-mode-change-mai-versionati.md`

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
[0360](domain-03.md). Wiki: `bashscripts/ai/wiki/rules/git-workflow.md`
(sezione «Mode change: mai versionati»).

Da rivedere se: (a) la riga `filemode = true` ricompare dopo i flussi di sync, e allora si valuta `GIT_CONFIG_COUNT`;
(b) serve un file eseguibile nel repo, e allora serve un ADR che superi questo.


---

## Fonte: `docs/adr/0058-staging-isolato-per-configurazione-e-fail-closed.md`

---
title: "Lo staging si dichiara isolato per configurazione, e senza l'elenco della produzione non si apre"
status: "accepted"
date: 2026-12-15
decision-makers: [agente, su mandato dell'utente del 2026-12-15]
consulted: [docs/planning-artifacts/staging-policy.md (ramo claude/quaeris-issues-random), Xot/tests/Support/TestDatabaseGuard.php]
informed: [responsabile tecnico, hosting]
qmd: "ADR 0058 staging isolato APP_ENV=staging database suffisso _staging elenco produzione fail-closed xot:staging:check REQ-37 REQ-38 issue 75"
---

# Lo staging si dichiara isolato per configurazione, e senza l'elenco della produzione non si apre

## Context and Problem Statement

REQ-37 chiede uno staging «logicamente separato» dalla produzione; REQ-38, niente dati personali reali nei test. Oggi non c'e'
nessuno staging e, quando ci sara', il rischio concreto e' lo stesso dei test: una copia della configurazione di produzione, quindi
gli stessi database, `APP_DEBUG` acceso, e mail vere ai contatti veri. Il progetto ha gia' una guardia per i test
(`TestDatabaseGuard`: il database deve finire per `_test`, l'host essere locale), ma nessuna per lo staging. Come si impedisce, in
modo verificabile, che uno staging mal configurato tocchi la produzione?

## Decision Drivers

* il fatto da evitare e' uno solo e silenzioso: un'istanza «staging» che scrive nei database veri
* il nome del database e' l'unico separatore affidabile, come per i `*_test`
* i nomi veri dei database e degli host di produzione non stanno nel repository: li conosce chi gestisce il server
* un controllo che passa quando manca l'informazione non protegge: deve fallire

## Considered Options

* solo documentazione (la policy gia' scritta)
* una guardia di bootstrap che blocca l'avvio dell'applicazione
* un comando di verifica sulla configurazione, lanciato prima di aprire lo staging e a ogni promozione, che esce 1 su qualunque violazione

## Decision Outcome

Chosen option: "comando di verifica `xot:staging:check` su un'Action pura", because si prova senza database ne' rete, non puo' fermare
per sbaglio la produzione (fuori da `APP_ENV=staging` non fa niente) e non richiede di toccare il bootstrap di ogni richiesta.

Con `APP_ENV=staging` e' una violazione (exit 1):

1. `APP_DEBUG` acceso;
2. `STAGING_PRODUCTION_DATABASES` **vuoto**: senza l'elenco della produzione non si puo' escludere che staging la usi (fail-closed);
3. un database non sqlite il cui nome non finisce per `staging.database_suffix` (`_staging`), o che compare nell'elenco della produzione;
4. un host che compare in `STAGING_PRODUCTION_HOSTS` (facoltativo);
5. un mailer fuori da `staging.allowed_mailers` (`log`, `array`).

I valori stanno in `config/staging.php` e nelle variabili d'ambiente, mai nel repository. Nessun valore e' stato inventato: l'elenco
di produzione parte vuoto.

### Consequences

* Good, because lo staging si dichiara isolato con un comando e un exit code, ripetibile a ogni promozione.
* Good, because l'assenza dell'elenco di produzione blocca, non lascia passare.
* Bad, because vale per **ogni** connessione configurata, anche quelle che lo staging non usa: nel checkout di sviluppo molte hanno
  nomi segnaposto (`forge13`, `forge86`...) e in staging vanno ridefinite o l'esito resta rosso. E' voluto: una connessione
  dimenticata e' proprio il modo in cui si tocca la produzione.
* Bad, because e' un controllo sulla configurazione dichiarata: non vede un `GRANT` del server su altri schemi (quello e'
  `SHOW GRANTS` sul server).
* Neutral, because non crea ne' provisiona lo staging: host, database e credenziali sono decisioni di hosting.

### Confirmation

`Modules/Xot/tests/Unit/Actions/Staging/GetStagingViolationsByEnvironmentActionTest.php` (7 casi, senza database).
`php artisan xot:staging:check --env=staging` esce 1 finche' `STAGING_PRODUCTION_DATABASES` e' vuoto e con un database che non
finisce per `_staging`; senza `--env=staging` esce 0.

## More Information

Dati esterni che mancano e chi li possiede: host e DNS dello staging (responsabile tecnico / hosting), nomi dei database e degli
host di produzione da mettere nelle due variabili (chi amministra il server), account DB dello staging con `GRANT` solo sui propri
schemi (idem), pipeline di promozione (`laraxot/base_quaeris_fila5#219`).

Estensione quaeris-tv/base_quaeris_fila5#396: URL dedicato ai gestori (`STAGING_PRODUCTION_APP_HOSTS`, obbligatorio) e
`SESSION_DOMAIN` non condiviso con la produzione, in
[staging-url-gestori-e-cookie-di-sessione.md](domain-07.md#staging-url-gestori-e-cookie-di-sessione-0eaa2aa21b).


---

## Fonte: `docs/adr/0059-story-solo-in-docs-stories.md`

---
title: "Le story vivono solo in `docs/stories/`; `docs/bmad/stories/` non si usa più"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-16
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0059 story solo docs/stories niente docs/bmad/stories cartella unica migrazione rinumerazione moduli temi supersede 0040 0055 cartelle"
---

# Le story vivono solo in `docs/stories/`; `docs/bmad/stories/` non si usa più

## Context and Problem Statement

Gli ADR [0040](decisions-01.md) e [0055](decisions-02.md)
ammettevano due cartelle di story per ogni owner: `docs/bmad/stories/` (indicata come canonica
da 0040 e da CLAUDE.md) e `docs/stories/` (dove AGENTS.md e gli agenti scrivevano davvero). Il
2026-12-16 c'erano 571 story nella prima e 556 nella seconda, con le stesse sequenze `NNNN`
che ripartivano da 0001 in entrambe. Marco: «non utilizziamo più docs/bmad/stories/ ma
docs/stories/». Come rendiamo vera una cartella sola, senza perdere story né link?

## Decision Drivers

* Ordine esplicito di Marco: una sola cartella, `docs/stories/`.
* Un ID di story deve essere unico nel suo owner: con due cartelle `0012` indicava due story.
* Nessun link rotto: spostare e riscrivere i riferimenti nello stesso passaggio.
* Repo con merge aperto non si toccano (story Xot 0243/0244: committare sopra un merge aperto
  pubblica i marker).

## Considered Options

* Lasciare le due cartelle (status quo di 0055).
* Scrivere le nuove story in `docs/stories/` e lasciare le vecchie dove sono.
* Spostare tutto in `docs/stories/` per owner, rinumerando solo le collisioni, rimuovendo i
  duplicati identici e riscrivendo i riferimenti; gate che impedisce il ritorno.

## Decision Outcome

Chosen option: "spostare tutto in `docs/stories/`", because è l'unica che dà a ogni story un
ID unico per owner e rende la regola verificabile.

Regole:

1. Le story di modulo o tema vivono in `laravel/Modules/<Mod>/docs/stories/` o
   `laravel/Themes/<T>/docs/stories/`; quelle cross-module in `docs/stories/` alla root;
   quelle di bashscripts in `bashscripts/docs/stories/`. `docs/bmad/stories/` non si crea più.
2. Nome `NNNN-slug.story.md` (ADR 0055), sequenza per cartella, corpo MADR (ADR 0039).
   Template unico: `laravel/Modules/Xot/docs/stories/0000-template.story.md`.
3. Migrazione: `bashscripts/tools/docs/migrate-bmad-stories-to-docs-stories.py plan|apply`.
   Una story spostata tiene il suo numero se libero, altrimenti prende il prossimo libero (la
   coppia `.story.md`/`.dev.md` resta allineata); i file identici a un'altra story sono
   duplicati resuscitati da merge e si rimuovono. Mappa vecchio→nuovo:
   `bashscripts/lock/bmad-stories-to-docs-stories-map.json`.
4. Supera la regola 1 di 0040 (cartelle) e, di 0055, l'elenco delle cartelle di story: resta
   tutto il resto (quattro cifre, sequenza per cartella, corpo MADR).

### Consequences

* Good, because una sola cartella per owner: gli agenti non scelgono più dove scrivere.
* Good, because i riferimenti nei repo puliti vengono riscritti dallo stesso strumento.
* Bad, because 361 story cambiano numero: i link scritti fuori dal repository al vecchio nome
  non funzionano più (la mappa permette di ritrovarli).
* Bad, because nei repo con merge aperto la migrazione resta sospesa finché il merge non si
  chiude (story Xot 0244); lo strumento è idempotente e si rilancia.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/StoryFilenamesAreNumberedTest.php
  Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`.
* `find laravel/Modules/*/docs laravel/Themes/*/docs docs bashscripts/docs -path '*/bmad/stories/*'`
  vuoto dopo la chiusura della story Xot 0244.

## More Information

* Supera in parte: [0040](decisions-01.md),
  [0055](decisions-02.md).
* Story: `laravel/Modules/Xot/docs/stories/` (migrazione story in docs/stories).


---

## Fonte: `docs/adr/0073-una-pagina-canonica-per-i-log-la-risorsa-xot-resta-in-sola-lettura.md`

---
title: "Una pagina canonica per i log: la risorsa Xot resta, in sola lettura"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-15
decision-makers: [agente, su mandato dell'utente del 2026-12-15]
consulted: [Activity docs/adr/0003-log-viewer-single-path-resolver.md, Xot docs/adr/ module-shared-surface (Quaeris docs/adr/0249-module-shared-surface-no-orphan-delete.md)]
informed: [responsabile tecnico, operatori di produzione]
qmd: "ADR 0073 log viewer LogResource Xot Activity LogViewer pagina canonica sola lettura filtro level_name Sushi cancellazione log.viewAny issue 49"
---

# Una pagina canonica per i log: la risorsa Xot resta, in sola lettura

## Context and Problem Statement

La #49 (consultare i log dell'invio automatico senza SSH/FTP) e' stata implementata nel modulo Activity: `Activity\Filament\Pages\LogViewer`
(ricorsiva, legge la coda del file, ricerca, filtro per livello, download, sola lettura). Il modulo Xot ha ancora `LogResource`
(`/xot/admin/logs`), che elenca i `.log` del primo livello di `storage/logs`. Un amministratore ha quindi **due pagine per la stessa cartella**,
e quella col nome piu' ovvio e' quella che non mostra i log per survey (`storage/logs/surveys/<id>/`): e' il problema da cui nasce la #49.
La domanda 1 della issue — spostare o duplicare? — decide se il lavoro ha migliorato la situazione. Letto il codice di `LogResource` il
2026-12-15:

- `Log` e' un modello Sushi (tabella in memoria) con le sole colonne `id`, `name`, `size`. `LogsTable` offriva un filtro `level_name`, colonna che non
  esiste: applicarlo e' un errore SQL.
- `LogsTable` offriva `DeleteAction` e `DeleteBulkAction`. `Log` e `LogMutators` non hanno nessun percorso che cancelli un file (0 occorrenze
  di `unlink`, `File::delete`, `Storage::delete` in `Models/BaseModel.php` e `Models/Traits`): il pulsante agisce sulla cache Sushi e mai sul file.

## Decision Drivers

- Una sola pagina per cosa: chi apre quella sbagliata conclude che i log per survey non esistono.
- Un pulsante che sembra cancellare un log e non lo cancella e' peggio di nessun pulsante; se cancellasse davvero, sarebbe una cancellazione
  non tracciata di prove (REQ-17/18).
- Xot e' la base condivisa con altri progetti: non si cancella una superficie solo perche' questo host non la usa
  (ADR Quaeris `0249-module-shared-surface-no-orphan-delete`).
- Non e' possibile aprire la pagina in un browser da qui.

## Considered Options

- Cancellare `LogResource`: scartata, e' superficie condivisa e un altro host puo' non avere il modulo Activity.
- Lasciarla com'e': scartata, il filtro e' un errore e il pulsante inganna.
- Tenerla in sola lettura, senza il filtro morto, e dichiarare Activity come pagina canonica: scelta.

## Decision Outcome

Chosen option: "una pagina canonica, la risorsa Xot in sola lettura", because chiude i due difetti certi senza togliere niente a chi non ha Activity.

- Pagina canonica: `Activity\Filament\Pages\LogViewer`.
- `Xot\LogResource`: resta; `LogsTable` perde `DeleteAction`, `DeleteBulkAction` e il filtro `level_name`; resta la vista (`ViewAction`).
- Chi puo' leggere i log: solo il super-admin. `log.viewAny` non si assegna a ruoli di gestore: i file mescolano le richieste e i contatti
  (email, telefoni) di tutti i gestori, quindi un ruolo di gestore che lo avesse leggerebbe i dati degli altri (REQ-17). Oggi e' cosi': il permesso e' nel
  `PermissionSeeder` (catalogo dichiarato, #104) ma non e' assegnato a nessun ruolo di gestore e non e' nella matrice dei ruoli di Quaeris
  (`config/role-matrix.php`, 0 occorrenze); il default `super_admin_only` di `AuthorizeLogAccessAction` lo rende inerte finche' il modo
  `super_admin_or_permission` non viene acceso esplicitamente.
- Resta da fare, e **non e' stato fatto**: togliere la voce «logs» dal menu dei pannelli dove c'e' Activity. Serve un browser per
  verificare il nome di rotta della pagina canonica; finche' non c'e', le due voci restano e la differenza e' che quella di Xot non puo' piu' fallire
  ne' ingannare.

### Consequences

- Good, because nessun errore SQL dal filtro e nessuna cancellazione apparente; la lettura di Xot resta per gli host senza Activity.
- Bad, because la voce di menu duplicata resta finche' qualcuno non la nasconde con un browser davanti.
- Neutral, because i dati personali nei log (email, telefoni dei contatti) non sono oscurati: il rimedio e' l'accesso solo al super-admin, non la maschera.

### Confirmation

`rg 'DeleteAction|DeleteBulkAction' Modules/Xot/app/Filament/Resources/LogResource` non trova piu' nulla (su `origin/dev` ne trovava 3 con `level_name`, controllo
positivo); `level_name` resta solo nel commento che spiega la rimozione. PHPStan livello 10 e Pint sul file toccato verdi. Non eseguito: Pest, la pagina in un browser, la rotazione e la dimensione reale dei file in produzione.

## Aggiornamento 2026-12-16 (module_quaeris_fila5#49)

Il punto rimasto aperto — togliere la voce «logs» dal menu dove c'e' Activity — e' fatto senza browser:
`LogResource::shouldRegisterNavigation()` nasconde la voce quando il modulo Activity e' abilitato e
`Activity\Filament\Pages\LogViewer` esiste; senza Activity la voce resta. L'URL `/xot/admin/logs`
resta raggiungibile (superficie condivisa), ma non e' piu' la voce che un amministratore apre per sbaglio.

La sola lettura ora e' completa, non solo nella tabella: tolta la pagina `create` dalla risorsa e
`LogPolicy` nega create/update/delete/restore/forceDelete anche a chi ha i permessi `log.*`
(il bypass super-admin di `XotBasePolicy::before()` resta, come ovunque: per lui valgono l'assenza
di azioni e di pagine di scrittura). Inoltre `LogMutators::getFileContent()` non concatena piu' l'id
della rotta nel percorso senza controllo: `basename` + `realpath` dentro `storage/logs`, lettura della
sola coda (256 KiB) invece del file intero, e `Log::getRows()` restituisce elenco vuoto se
`storage/logs` non esiste ancora invece di un'eccezione.

Guardia: `Modules/Xot/tests/Unit/Filament/LogResourceReadOnlyTest.php` (pagine, menu, policy,
path traversal, coda). Restano esterni: prova nel browser, permessi reali, dimensione e rotazione
dei file in produzione, e la maschera di email/telefoni nei log (il rimedio resta l'accesso
solo super-admin deciso sopra).


## Aggiornamento terzo giro (2026-12-16, module_quaeris_fila5#49)

La maschera PII non e' piu' un residuo: dal secondo giro la pagina Activity
maschera pagina/ricerca/download (fail-closed), e dal terzo giro anche la
coda mostrata da questa risorsa esce mascherata. La primitiva sta in
`Modules\Xot\Actions\Log\MaskLogPiiAction` (Activity la estende) proprio
perche' le superfici sono due: un mascheramento solo in Activity lasciava
questa pagina come scorciatoia col grezzo per chi ha `log.view` o il ruolo
`xot::admin`. L'accesso resta limitato come deciso sopra; il mascheramento
e' pattern, non anonimizzazione, e la decisione DPO su chi accede ai log
resta esterna.

## Aggiornamento D39 (2026-12-17, module_quaeris_fila5#49)

Decisioni delegate da Marco, domande 4/6/7 della issue:

- **Rotazione/livello (domanda 4)**: decisione di prodotto = canale `daily`,
  14 giorni, livello `warning` in produzione; `.env.example` ora li dichiara
  (`LOG_STACK=daily`, `LOG_LEVEL=warning`, `LOG_DAILY_DAYS=14`, prima
  `single`/`debug`: copiato in produzione avrebbe tenuto un `laravel.log`
  unico a livello debug). Il valore vero sul server resta da leggere li':
  l'esempio non prova la produzione.
- **Asset Vite (domanda 6)**: scostamento accettato esplicitamente finche'
  la build asset di Activity non e' verificata in produzione: gli stili in
  linea della pagina Log restano, perche' senza asset costruito la pagina
  perderebbe il layout proprio dove serve (senza SSH). Via d'uscita resta
  l'asset CSS Vite dichiarato nel commento della blade.
- **Chiavi traduzione (domanda 7)**: superata. Le regole 003/008 non sono
  piu' in `docs/rules/`; le chiavi `activity::log_viewer.*` esistenti sono
  presidiate da `LogViewerTranslationsGuardTest` e non si rinominano senza
  un motivo: rinominare chiavi tradotte rompe le altre lingue in silenzio.

## Aggiornamento decisioni delegate (2026-12-18, module_quaeris_fila5#49)

- **Perimetro (domanda 2)**: la pagina mostra tutto `storage/logs`,
  sottocartelle comprese (`surveys/<id>/`, `surveys/rejected/`). Restringere
  al solo `laravel.log` toglierebbe proprio i log dell'invio automatico che
  la issue chiede di consultare senza SSH/FTP. Il contenimento e' l'accesso
  (default solo super-admin) piu' il mascheramento PII prima di ricerca,
  filtro e download, non il perimetro dei file.
- **`InvalidLogFileException`**: resta `InvalidArgumentException`, non adotta
  `ApplicationException` di Xot. Quella base richiede `status()`/`help()`/
  `error()` e risponde come errore JSON; qui l'eccezione e' interna e viene
  tradotta in 404/403 dalle superfici che la catturano. Adottarla cambierebbe
  il contratto HTTP per un guadagno nullo.

Residuo solo esterno: lettura sul server vero di livello/rotazione e asset
build, prova in browser in produzione con permessi reali (discussion
module_quaeris_fila5#204). Nessuna evidenza di produzione e' dichiarata qui.


---

## Fonte: `docs/adr/0074-corpi-vuoti-sempre-su-piu-righe.md`

---
title: "I corpi vuoti si scrivono sempre su più righe, mai `{}` in coda alla firma"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-16
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0074 corpo vuoto classe metodo costruttore {} su più righe Pint single_line_empty_body false leggibilità XotBaseDashboard"
---

# I corpi vuoti si scrivono sempre su più righe, mai `{}` in coda alla firma

## Context and Problem Statement

Nei moduli molte classi sono vuote per scelta: estendono una base Xot e ereditano tutto
(`class Dashboard extends XotBaseDashboard {}`). Lo stesso vale per i costruttori con property promotion
(`public function __construct(private Foo $foo) {}`). Il 2026-12-16 erano 655 file con un corpo `{}` sulla riga
della firma. Marco: «non fare `class Dashboard extends XotBaseDashboard {}`, per dare leggibilità».

La forma compatta non nasce da una scelta del progetto: la produce Pint. Il preset `laravel` attiva la regola
php-cs-fixer `single_line_empty_body`, che riduce `{\n}` a `{}`. Nessun `pint.json` (root e 7 moduli) la spegneva,
quindi ogni `pint` riscriveva i corpi espansi a mano. Come rendere la regola vera e stabile?

## Decision Drivers

* Leggendo il file si deve vedere subito dove la classe inizia e finisce, e che è vuota apposta; `{}` in coda a una
  firma lunga (extends + implements, o un costruttore con 5 dipendenze) si perde.
* Una sola forma per tutti i corpi: classe, interfaccia, trait, enum, metodo, costruttore.
* La regola non deve dipendere dalla memoria di chi scrive: il formatter deve produrla, un test deve verificarla.

## Considered Options

1. Correggere a mano i 655 file e lasciare il preset com'è.
2. Spegnere `single_line_empty_body` in ogni `pint.json` e lasciare che Pint espanda i corpi.
3. Mettere un commento segnaposto (`// ...`) in ogni corpo vuoto, così Pint non lo collassa.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 2 + segnaposto canonico sulle classi: `"single_line_empty_body": false` nelle `rules` di
`laravel/pint.json` e di ogni `pint.json` di modulo o tema. Con la regola spenta, `braces_position` del preset
porta la graffa di apertura a capo e Pint espande da solo i `{}` esistenti.

**Perché `// ...` e non solo le graffe su più righe?** Una classe stub senza membri è un contratto di ereditarietà:
«qui non c'è logica locale, tutto viene dalla base Xot». Il segnaposto `// ...` lo rende evidente a colpo d'occhio
(UX per chi legge il file: non sembra un corpo dimenticato o un merge incompleto). Altri commenti morti
(`//`, `// inherits`, `// empty`) non contano: confondono e non sono la forma condivisa. Metodi e costruttori
con promotion restano `{` + `}` su due righe, senza segnaposto (il corpo vuoto lì è ovvio dalla firma).

```php
class Dashboard extends XotBaseDashboard
{
    // ...
}

public function __construct(private Foo $foo)
{
}
```

L'opzione 1 si romperebbe al primo `pint`. L'opzione 3 da sola (commento senza spegnere la regola) non copre i
metodi e lascia collassare i nuovi file; la si adotta solo per le classi, sopra la regola Pint.

### Consequences

* Buono, perché la forma corretta la produce il formatter: chi lancia `pint` la ottiene senza pensarci.
* Buono, perché la stessa regola vale per i costruttori con promotion (stessa causa, stessa regola).
* Buono, perché `// ...` comunica l'intento (stub intenzionale) meglio di un corpo solo whitespace.
* Cattivo, perché la riformattazione una tantum tocca centinaia di file in 18 repo (solo spazi: nessun cambio di comportamento).
* Neutro: un nuovo `pint.json` di modulo o tema deve ripetere la riga; il gate lo segnala.

### Confirmation

Gate `laravel/Modules/Xot/tests/Unit/Architecture/EmptyBodyMultilineTest.php`: ogni `pint.json` ha
`single_line_empty_body: false`, nessun file di moduli, temi o `app/` ha un corpo `{}` sulla riga della firma, ogni
classe/interfaccia/trait/enum senza membri ha esattamente `// ...` (non altri commenti). Esclusi: `tests/`,
heredoc/nowdoc (fixture). Story `0411` (Pint) + `0412` (placeholder UX).


---

## Fonte: `docs/adr/0075-niente-migrazioni-add-update-fix-solo-create-owner.md`

---
title: "Niente migrazioni add_/update_/fix_: una sola create owner per tabella, rigirata con timestamp nuovo"
type: decision
status: "accepted"
date: 2026-12-16
created: 2026-12-16
updated: 2026-12-16
decision-makers:
  - Marco
module: Xot
supersedes-partially: ./0004-one-model-one-migration.md
related:
  - ./0013-dati-sacri-migrazioni-e-test.md
  - ../../../User/docs/adr/0009-query-indexes-in-owner-create-migration.md
qmd: "ADR 0075 migrazioni add update fix vietate una create owner per tabella timestamp nuovo git mv tableCreate no-op tableUpdate hasColumn ensureIndexes gate MigrationsOnlyCreateOwnerTest dati sacri"
---

# Niente migrazioni add_/update_/fix_: una sola create owner per tabella

## Context and Problem Statement

ADR 0004 ammetteva «successive migrazioni additive»; il wiki (`bashscripts/ai/wiki/rules/migrations.md`) le
vieta. Senza un test, nel 2026-12 si sono accumulati 22 file `add_/update_/fix_` (es.
`User/.../add_query_supporting_indexes.php`: 3 modelli in un file, nome non derivato da nessun modello), 2 file con
timestamp malformato e `down()` distruttivo (Sigma), e 33 tabelle con più `create` (copie invece di spostamenti).
`XotBaseMigration::getModelClass()` risolve il modello dal nome del file: un nome sbagliato rompe la risoluzione.

## Decision Drivers

* Uno schema per tabella leggibile in un solo file (owner = modulo del modello).
* Dati sacri: tutto idempotente, mai drop, mai `migrate:fresh`/`--force`, nessun `down()` distruttivo.

## Considered Options

1. Migrazioni separate per ogni modifica (Laravel standard).
2. Una create owner per tabella; ogni modifica la sposta (`git mv`) a un timestamp nuovo e aggiunge in
   `tableUpdate()` con guardie.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Opzione 2.

* Nome: `YYYY_MM_DD_NNNNNN_create_<tabella>_table.php`, tabella dal modello.
* Modifica: `git mv` (mai copia) a timestamp nuovo, docblock con il perché; `tableCreate()` (no-op se esiste) +
  `tableUpdate()` con `hasColumn()`/controllo tipo prima di `->change()` (mai restringere colonne con dati), indici
  con `ensureIndexes()`.
* Niente `down()` che droppa.
* `migrate --pretend` non valuta `hasTable`: mostra `create table` anche quando non verrà eseguito. Si verifica col
  run reale + `migrate:status` + conteggio righe prima/dopo.

### Consequences

* Buono: lo schema di una tabella si legge in un file; il gate impedisce di ricadere.
* Costo: le 33 tabelle con più create vanno fuse (story 0413, fase 2); intanto il gate vieta duplicati nuovi.

### Confirmation

`Modules/Xot/tests/Unit/Architecture/MigrationsOnlyCreateOwnerTest.php`: nomi solo `create_*_table` con timestamp
completo; nessuna tabella con più create oltre l'elenco del debito noto.


---

## Fonte: `docs/adr/0076-export-filter-state-merge-parity.md`

---
title: "MergeListTableFilterStateAction — parity canali export"
document_type: decision
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
qmd: "ADR Xot 0042 MergeListTableFilterStateAction export_xls export_xlsx parity getTableFilterState"
related:
  - ./0041-no-docs-archive-folders.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
---

# MergeListTableFilterStateAction — parity canali export

## Context and Problem Statement

`ExportXlsAction` (sync) mergeava `getTableFilterState('anno_valutatore')` in
`tableFilters`; `XotBaseExporter::getColumns()` (nativo/job) no. Un canale vedeva
l’anno e le colonne rating, l’altro no. Come unificare senza duplicare?

## Decision Drivers

- Un contratto `getXlsFields($filters)` per entrambi i canali.
- Helper generico (nome filtro parametro), non hardcode IR.
- KISS: una Action Queueable riusabile.

## Considered Options

- Solo documentare il merge in ExportXlsAction — rifiutato (xlsx resta rotto).
- Trait su ListRecords — rifiutato (troppo invasivo).
- **`MergeListTableFilterStateAction`** usata da ExportXlsAction + XotBaseExporter — scelta.

## Decision Outcome

Chosen: **Action Xot** `execute(array $tableFilters, ?ListRecords $livewire, string $filterName)`.

### Consequences

- Good, because export_xls e export_xlsx vedono lo stesso anno.
- Bad, because job asincrono senza Livewire resta su options serializzati (già true).
- Neutral, because `$filterName` default `anno_valutatore` ma override-abile.
- **Estensione design-for-reuse (ADR 0043):** i consumer export chiamano
  `GetEffectiveTableFiltersAction`, che **compone** Merge (applied + deferred +
  query). Merge resta il building block riusabile; GetEffective è il contratto
  pubblico per i canali export.

### Confirmation

- Pest source guard / unit MergeListTableFilterStateAction (+ GetEffective)
- PHPStan Action + ExportXlsAction + XotBaseExporter
- Consumer: `ExportXlsAction` / Lazy / `XotBaseExportAction` / `XotBaseExporter`
  → `GetEffectiveTableFiltersAction` (compose Merge)

## Estensione 2026-11-25 — deferred + anni query

Oltre al merge di `getTableFilterState`, l'Action (via GetEffective → Merge):

1. se l'anno manca nello stato applicato, legge `getTableFilterFormState` (filtri deferred);
2. se manca ancora e la query ha colonna `anno`, valorizza `anno_valutatore.anno` / `_export_anni`.

Cosi' export_xls ed export_xlsx non perdono valutazioni/totali/importi di /compila
quando l'utente ha l'anno nel form ma non ancora in `tableFilters` applicati.


## Contratto pubblico vs building block (2026-11-25)

- **Pubblico (canali export):** `GetEffectiveTableFiltersAction` — applied vs deferred, poi Merge.
- **Building block riusabile:** `MergeListTableFilterStateAction` — merge filtro + `withQueryAnni`.
Non fondere le due in un solo file: ADR 0043 (owner Actions + composizione).
Lock docs riuso: `bashscripts/lock/Xot/design-for-reuse-docs.lock`.


---

## Fonte: `docs/adr/0077-xls-multi-sheet-by-column.md`

---
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Export XLS multi-sheet — split per colonna (type scheda) riusabile"
type: decision
qmd: "ADR Xot 0045 ExportXlsSheetsByCollection sheetsByColumn WithMultipleSheets type scheda"
related:
  - ./0044-getxlsfields-mixed-contract.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../Rating/docs/adr/0004-xls-one-sheet-per-worker-type.md
  - ../../../Rating/docs/stories/0105-xls-one-sheet-per-worker-type.story.md
  - ../../../../../docs/wiki/memories/xls-one-sheet-per-worker-type.md
---

# Export XLS: un foglio per valore di colonna (schede STI)

## Contesto

Le label/criteri rating dipendono da **anno × type**. Qualsiasi modulo scheda
(IR, Performance, Progressioni, …) che esporta una lista mista ha lo stesso
problema: un foglio unico sparge cataloghi diversi. Owner del canale export = Xot.

## Driver della decisione

- Le intestazioni di colonna (`getXlsFields`, [0044](decisions-01.md)) dipendono dal type: un foglio per type le rende corrette.
- Riuso: la regola serve a ogni modulo scheda, quindi vive nell'owner del canale export ([0043](decisions-01.md)).
- Nessun costo per le liste con un solo type.

## Alternative scartate

- **Foglio unico con colonne di tutti i type**: cataloghi mescolati, colonne vuote per meta' delle righe.
- **Split implementato in ogni Resource**: stessa logica duplicata in IR, Performance, Progressioni.

## Decisione

- `ExportXlsSheetsByCollection` + `SheetsExport` + `TitledCollectionExport`
  (Maatwebsite `WithMultipleSheets`).
- `sheetsByColumn($rows, 'type', $fieldsFor)`: se ≥2 valori non vuoti → un
  foglio per valore; altrimenti `[]` e il chiamante resta su foglio unico.
- `ExportXlsAction` chiama `sheetsByColumn` su ogni lista; Resource thin:
  resta `getXlsFields($filters)` con `type.type` per foglio.
- Gap: canale nativo `export_xlsx` (`XotBaseExporter`) non ancora multi-sheet.

## Conseguenze

- Un fix in Xot serve tutti i moduli scheda (design-for-reuse).
- Liste tipizzate / un solo type: zero overhead (foglio unico).
- Debito: `export_xlsx` (`XotBaseExporter`) resta a foglio unico finche' non adotta lo stesso split.

## Conferma

- In revisione: un export misto che produce un foglio unico con piu' type si respinge con un rimando a questo ADR.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Actions/Export/ExportXlsSheetsByCollectionTest.php`: split per colonna e caso a foglio unico (`Modules/Xot/app/Actions/Export/ExportXlsSheetsByCollection.php`).


---

## Fonte: `docs/adr/0078-github-readme-per-pacchetto.md`

---
title: "Ogni modulo e tema ha .github/README.md, generato da fatti verificati"
type: decision
status: accepted
created: 2026-11-26
updated: 2026-11-26
module: Xot
decision-makers: [utente]
qmd: "ADR 0043 github README per pacchetto modulo tema .github/README.md pagina repository GitHub guardia test"
related:
  - ./0041-no-docs-archive-folders.md
  - ../../tests/Unit/Docs/PackagesHaveGithubReadmeTest.php
---

# Ogni modulo e tema ha `.github/README.md`

> Regola valida per tutti i tenant che usano Xot: vale per ogni cartella in `Modules/` e `Themes/` con `module.json`, `theme.json` o `composer.json`.

## Contesto

Ogni modulo e tema è anche un repository GitHub a sé (`laraxot/module_<m>_fila5`, `laraxot/theme_<t>_fila5`). GitHub mostra al posto del README principale il file `.github/README.md`, se esiste. Il 2026-11-26 lo avevano in 1 pacchetto su 26 (Notify), e lì era un documento di tracking di un altro progetto (Design Comuni), non la pagina del pacchetto.

Il `README.md` alla radice del pacchetto è un'altra cosa: spesso lungo e vecchio (642 righe in Activity, con badge «Laravel 12.x»). Serve una pagina breve che dica cos'è il pacchetto e porti a docs, issue, discussioni e sicurezza.

## Driver della decisione

- Ordine dell'utente: tutti i moduli e i temi hanno `.github/README.md`.
- Nessun fatto inventato: nome, descrizione, pacchetto Composer e repository vengono da `module.json`/`theme.json`/`composer.json` e dal remote git; le sezioni opzionali compaiono solo se il file esiste e solo se la funzione GitHub è attiva (Issues, Discussions, Wiki, letto dall'API).
- Il file non gonfia `docs/` (tetto di 100 `.md`): sta in `.github/`.

## Alternative scartate

- Riscrivere a mano 25 pagine — scartata: derivano e diventano false (il caso Activity).
- Un link simbolico al `README.md` di radice — scartata: i README lunghi sono il problema, e un symlink non si comporta bene sui repo annidati.
- Mettere la pagina in `docs/` — scartata: GitHub non la mostra, e conta contro il tetto.
- Un test che confronta il testo col generatore — scartata: il testo si può correggere a mano; la guardia controlla ciò che non deve mancare (esistenza, titolo, link che risolvono).

## Decisione

Scelta: **ogni modulo e tema ha `.github/README.md`**: titolo `# <Nome>`, la descrizione del pacchetto, una tabella con tipo, pacchetto Composer e repository, poi le sezioni «Dove guardare», «Segnalazioni e discussioni» e «Sviluppo» quando ci sono i fatti per scriverle.

Nessuna riga è indovinata. In particolare:

- il link a Discussioni compare solo se le Discussions sono attive sul repository (non lo sono in Blog, Barthelemy, Meetup, TwentyOne) e quello alla Wiki solo se la Wiki è attiva (non lo è in Comment);
- «Sviluppo» dice che i moduli non hanno un `vendor/` proprio perché è vero nel checkout monorepo (`laravel/CLAUDE.md`);
- se un pacchetto ha già un `.github/README.md` con altro contenuto, quel contenuto si sposta con un nome parlante e i rimandi si correggono (Notify: `design-comuni-issue-tracking.md`).

## Conseguenze

- Buono: il repository di ogni pacchetto ha una pagina iniziale corretta e breve; la guardia impedisce che un pacchetto nuovo ne resti senza.
- Buono: il testo non nomina il progetto ospite, quindi resta valido quando il modulo gira altrove.
- Cattivo: `Event`, `Barthelemy` e `Meetup` non sono repository annidati qui (sono tracciati nella radice): le loro pagine arrivano su GitHub solo con il repository della radice o dopo la creazione del repo del pacchetto. `module_event_fila5` oggi non esiste su GitHub.
- Cattivo: la pagina può invecchiare (descrizione cambiata in `module.json`); la guardia non lo rileva.
- Da decidere (umano): spingere le pagine sui repository dei pacchetti; questa decisione non lo fa.

### Confirmation

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveGithubReadmeTest.php` — due test: esistenza con titolo e link relativi che risolvono. Riprodotto in rosso su un albero di prova con un README assente, uno senza titolo e uno con un link rotto.
- Da `laravel/`: `for d in Modules/* Themes/*; do [ -f $d/module.json ] || [ -f $d/theme.json ] || [ -f $d/composer.json ] || continue; [ -s $d/.github/README.md ] || echo "manca $d"; done` non stampa nulla (misurato il 2026-11-26; senza il filtro stampa anche `Themes/docs` e `Modules/README.md`, che non sono pacchetti).


---

## Fonte: `docs/adr/0079-ignore-node-modules-and-vendor-in-every-package.md`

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


---

## Fonte: `docs/adr/0080-mfa-challenge-on-every-panel-entry.md`

---
status: "accepted"
date: 2026-12-09
decision-makers:
  - Marco Sottana
  - architecture
module: Xot
title: "MFA facoltativa si', aggirabile no: il codice si chiede a ogni ingresso nei pannelli"
type: decision
qmd: "ADR Xot 0049 MFA facoltativa optional due fattori codice app di autenticazione login del sito aggirare challenge EnsureMultiFactorChallengePassedMiddleware XotBaseLogin PanelLogin sessione"
related:
  - 0047-mfa-mode-per-domain.md
---

# MFA facoltativa si', aggirabile no: il codice si chiede a ogni ingresso nei pannelli

## Context and Problem Statement

La modalita' MFA si sceglie per dominio (ADR 0047, default `required`). Il 2026-12-09 il titolare di un progetto ha
deciso che nel suo dominio l'MFA e' **facoltativa per tutti i pannelli**: nessuno e' obbligato, ognuno la attiva o la
disattiva dal profilo, e chi l'ha attiva deve sempre inserire il codice (festionali/base_restaurant_fila5#127).

Con l'MFA facoltativa resta aperto un buco gia' visto (festionali/base_restaurant_fila5#106): Filament chiede il codice
solo nella sua pagina di login. Una sessione aperta da un altro ingresso (login del sito con `Auth::attempt()`, widget
di login, cookie «ricordami») entrava nei pannelli senza codice, e il middleware del pannello controllava solo che
l'MFA fosse *configurata*, non che il codice fosse stato chiesto.

## Decision Drivers

- La scelta facoltativa/obbligatoria resta del dominio (ADR 0047), non del codice condiviso.
- Chi ha attivato il secondo fattore deve inserirlo sempre, da qualunque ingresso arrivi.
- Un solo punto di controllo per tutti i pannelli; nessun login da modificare uno per uno.

## Considered Options

- **Cambiare il default di `XotData` in `optional`**: Xot e' condiviso, altri progetti perderebbero l'obbligo senza
  deciderlo. Il progetto mette `optional` nel suo `xra.php`.
- **Bloccare ogni login non Filament** (sito, widget, Livewire, API): tanti punti, ognuno nuovo va ricordato.
- **Override in ogni PanelProvider**: duplicazione.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

- `EnsureMultiFactorChallengePassedMiddleware` (auth middleware persistente in `XotBasePanelProvider` e
  `XotBaseMainPanelProvider`, quindi anche per le richieste Livewire):
  - utente con un provider MFA del pannello attivo e sessione **non segnata** → logout, sessione invalidata, notifica
    «accedi di nuovo e inserisci il codice», rimando al login del pannello (o del pannello predefinito se quello
    corrente non ha login);
  - utente senza MFA attiva → la sessione viene segnata e passa (se poi la attiva dal profilo non viene buttato fuori:
    ha appena dimostrato di avere l'app);
  - modalita' `disabled` (nessun provider) → niente da chiedere.
- `XotBaseLogin::authenticate()` segna la sessione (`xot.multi_factor_verified_user` = identificativo dell'utente)
  quando il login riesce, cioe' dopo il codice per chi l'ha attivo. Il pannello principale usa anch'esso `PanelLogin`.
- La segnatura vale solo per l'utente che l'ha ottenuta (confronto con `hash_equals`).

### Verifica

- `cd laravel && vendor/bin/pest --group=XOT-MFA-CHALLENGE-INV-1,XOT-MFA-OPTIONAL-INV-4`
  (test nel progetto ospite: utente senza MFA entra senza codice in ogni pannello del personale, utente con MFA
  fermato al codice se la sessione non e' passata dal login del pannello, login del pannello che segna la sessione,
  `required` che rimette l'obbligo).
- `Modules/Xot/app/Http/Middleware/EnsureMultiFactorChallengePassedMiddleware.php`,
  `Modules/Xot/app/Filament/Pages/Auth/XotBaseLogin.php`.

### Consequences

- Chi ha l'MFA attiva e accede dal sito, entrando in un pannello torna al login del pannello e inserisce il codice
  una volta per sessione.
- Il cookie «ricordami» non salta piu' il codice: a sessione scaduta chi ha l'MFA attiva lo reinserisce.
- `optional` e `required` restano una riga di `xra.php`; `required` rimette l'obbligo per tutti.
- Le pagine pubbliche del sito non sono pannelli: il controllo protegge le aree di lavoro, non il sito.

### Confirmation

- In revisione: un login dei pannelli che non estende `XotBaseLogin` si respinge con rimando a questo ADR.


---

## Fonte: `docs/adr/0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md`

---
title: "Un repo git per pacchetto, nessun lock versionato, `.git` sotto i 10 MB"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-15
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0057 repo git per modulo tema niente submodule gitignore *.lock package-lock pnpm-lock bun.lockb composer.lock lock agenti budget .git 10MB shallow filter-repo force-push laraxot/dev Notify"
related:
  - ./0079-ignore-node-modules-and-vendor-in-every-package.md
  - ../bmad/stories/0243-git-pacchetti-sotto-10mb-e-lock-ignorati.story.md
  - ../../tests/Unit/Harness/PackagesIgnoreLockFilesTest.php
---

# Un repo git per pacchetto, nessun lock versionato, `.git` sotto i 10 MB

## Context and Problem Statement

Ogni modulo (`laravel/Modules/*`) e ogni tema (`laravel/Themes/*`) ha la **propria** cartella `.git`, con remote
`laraxot/module_<nome>_fila5` o `theme_<nome>_fila5`. Lo stesso remote è clonato da tre basi (`base_quaeris_fila5`,
`base_ptvx_fila5`, `base_fixcity_fila5`). Marco, il 2026-12-15: «ogni modulo e ogni tema ha la sua cartella .git
separata e io voglio che sia così, non voglio utilizzare git submodules»; «dentro i .gitignore delle root dei moduli e
dei temi deve esserci `*.lock`»; «le cartelle .git devono diventare al max di 10MB», anche `laraxot/dev` sul remoto.

Misure del 2026-12-15 (prima di ogni intervento): 20 repo, 1.040 MB di `.git` in totale; Notify 486 MB, User 91, UI 70,
Geo 46, Xot 44. Tutti già shallow. Le cause:

1. **Storia inquinata sul remoto.** In `laraxot/module_notify_fila5` dal 2026-06-16 al 2026-07-07 1.014 commit di `dev`
   contengono un intero monorepo (`laravel/`, 375 MB) e `node_modules/` (19 MB). Quei commit sono raggiungibili da
   `laraxot/dev`: ogni fetch li riscarica. User ha `node_modules/` (esbuild 10 MB, rollup, sass) in storia.
2. **File pesanti nell'albero corrente.** Anche con `--depth=1` restano sopra i 10 MB Chart (13,5 MB: PDF di 7,4 MB,
   immagini duplicate in `docs/assets`, `docs/images`), Geo (14,3: `geo-points.js`, dump SQL, `docs/raw`), Notify (14,9:
   `.github/skills` 13 MB, `docs/graphify`, `ruvector.db`), UI (16,1: screenshot doppi in `public/img` e `resources/img`).
3. **Lock versionati.** Geo, Notify e User tracciavano `package-lock.json`; in storia ci sono 70 `<file>.php.lock` degli
   agenti (User) e `yarn.lock` dentro `node_modules/` committato.

## Decision Drivers

* Ordine di Marco: un `.git` per pacchetto, **mai** submodule, mai monorepo.
* Un pacchetto è una libreria: le versioni le fissa il lock della app root (`laravel/composer.lock`, il merge-plugin
  carica i `composer.json` dei moduli). Il lock di un pacchetto non viene mai letto e invecchia.
* Il sync fa `git add -A` in ogni repo: ciò che non è ignorato viene pubblicato.
* Il sync fa `merge --allow-unrelated-histories`: una storia senza antenato comune trasforma ogni file in conflitto
  add/add (story 0242).
* Tre basi e più agenti lavorano sugli stessi remote: riscrivere `dev` li tocca tutti.

## Considered Options

* Git submodule (`.gitmodules` nel root).
* Monorepo unico con `git subtree split` per pubblicare i pacchetti.
* Un `.git` per pacchetto, lock ignorati, budget di 10 MB tenuto in tre livelli (ignore, albero, storia).

## Decision Outcome

Chosen option: "Un `.git` per pacchetto, lock ignorati, budget di 10 MB tenuto in tre livelli", because è il modello
che Marco ha scelto e l'unico in cui ogni pacchetto resta un repo autonomo, clonabile e pubblicabile da solo.

Regole:

1. **Niente submodule.** Nessun `.gitmodules`, nessun gitlink (modo `160000`) nel root: i pacchetti sono elencati in
   `gitmodules.ini`, un elenco per gli script e non un file di git. Oggi il root traccia anche una copia dei file dei
   pacchetti come file normali (23.879 sotto `laravel/Modules` il 2026-12-15): è una scelta a parte, fuori da questo ADR.
2. **Lock ignorati.** Il `.gitignore` alla radice di ogni modulo e tema contiene `*.lock` (composer.lock, yarn.lock,
   bun.lock e i `<file>.lock` degli agenti di `bashscripts/lock/lock.sh`), `package-lock.json`, `pnpm-lock.yaml` e
   `bun.lockb`, che `*.lock` non copre. Nessun lock è tracciato: se c'è, `git rm --cached`.
3. **Budget: `.git` ≤ 10 MB per pacchetto**, misurato con `du -sm <pacchetto>/.git` dopo `gc`. Lo si tiene così:
   * *ignore*: dipendenze, build, output di tool (`node_modules/`, `vendor/`, `docs/graphify`, `.github/skills`, db
     locali) non entrano mai (ADR 0044 e `ModuleRootHygieneTest`);
   * *albero*: niente file binari grandi nel pacchetto. Il pavimento è `git clone --depth=1`: se supera 10 MB si
     tolgono dall'albero, con un commit normale, PDF, screenshot doppi, dump, dati generati; i manuali e gli asset grandi
     vanno fuori dal repo;
   * *storia*: in locale lo script `bashscripts/git/slim-git-repos.sh` (livello 1 sempre, livello 2 `--shallow` solo se
     ammissibile). Sul remoto la storia di `dev` si riscrive (`git filter-repo` o nuova radice) **solo** con il via di
     Marco per quel repo, dopo che le tre basi hanno pushato il lavoro locale, con l'archivio della storia vecchia in un
     ref `archive/*` e la procedura di riallineamento delle basi della story 0243.

### Consequences

* Good, because i lock non generano più conflitti, rumore nei diff né PR di dependabot sui pacchetti.
* Good, because un lock d'agente dimenticato non finisce più in un commit.
* Good, because il budget ha una misura e un pavimento (`--depth=1`) che dice subito se basta lavorare sulla storia.
* Bad, because un pacchetto clonato da solo non ha versioni bloccate: per riprodurre una build si usa la app root.
* Bad, because riscrivere `dev` sul remoto cambia tutti gli hash: ogni base deve riallinearsi (`fetch` + `reset --soft`),
  altrimenti il merge successivo è add/add su ogni file.

### Confirmation

* `cd laravel && vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Unit/Harness/PackagesIgnoreLockFilesTest.php`:
  ogni repo di modulo e tema ignora i quattro schemi e non traccia lock (verificato verde e rosso il 2026-12-15).
* Budget: `du -sm laravel/Modules/*/.git laravel/Themes/*/.git | awk '$1>10'` non stampa nulla (non ancora vero: la
  tabella dei numeri e il piano sono nella story 0243).

## More Information

* Story: [0243](../bmad/stories/0243-git-pacchetti-sotto-10mb-e-lock-ignorati.story.md); slim locale: story 0242.
* Procedura operativa: `bashscripts/docs/operations/module-theme-git-slim.md`.

### Misure in `base_predict_fila5`, 2026-12-23 (circa le 16:00)

Ultimo commit compresso (`git pack-objects`), cioè il minimo raggiungibile tagliando la sola storia: Sixteen 127 MB,
Two 100, Predict 17, UI 15, Notify 12, Geo 11. Per questi sei il livello *storia* non basta: serve il livello *albero*.
In Gdpr, Job, Media, Predict e Seo la visita della storia falliva con `Could not read <sha>`. I valori vanno rimisurati:
dopo le 17:00 la storia di Xot e UI risultava riscritta (segnalato da un'altra sessione, non verificato). La storia git
locale non è quindi un backup: prima di rimozioni di massa serve un archivio fuori dal repo.


---

## Fonte: `docs/adr/0082-docs-graphify-mai-nei-repo-dei-pacchetti.md`

---
title: "`docs/graphify/` non sta mai nei repo dei moduli e dei temi"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-15
decision-makers: [Marco]
consulted: []
informed: [agenti]
qmd: "ADR 0058 docs/graphify gitignore modulo tema graph.json cache manifest output generato graphify update cancellare cartella"
related:
  - ./0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md
  - ../bmad/stories/0243-git-pacchetti-sotto-10mb-e-lock-ignorati.story.md
  - ../../tests/Unit/Harness/PackagesIgnoreGraphifyTest.php
  - ../../tests/Unit/ModuleRootHygieneTest.php
---

# `docs/graphify/` non sta mai nei repo dei moduli e dei temi

## Context and Problem Statement

Graphify scrive in `docs/graphify/graphify-out/` il grafo di un pacchetto: `graph.json` (fino a 3 MB), `manifest.json`,
`.graphify_analysis.json` e una `cache/` con un json per file analizzato, più un README standard. Tutto generato e
rigenerabile con `graphify update .`, tutto riscritto a ogni run.

Il 2026-12-15 la cartella era tracciata in UI (1.303 file, 5,2 MB), Notify (731, 11 MB) e Lang (5), e ri-aggiunta nei
commit di sync della stessa mattina, anche dove il `.gitignore` aveva già la riga `docs/graphify`: un ignore non toglie
ciò che è già tracciato. `ModuleRootHygieneTest` (regola 6) la vietava, ma solo per i moduli e senza che nessuno la
lanciasse. Marco: «dentro i .gitignore di tutte le root dei moduli e dei temi devi mettere `docs/graphify/` [...] poi
cancella anche quella cartella».

## Decision Drivers

* Un output generato nel repo pesa sul `.git` a ogni rigenerazione (budget 10 MB, ADR 0057) e sporca ogni diff.
* Il sync fa `git add -A`: ciò che non è ignorato e tolto dall'indice torna nel commit successivo.
* La riga deve essere la stessa in tutti i pacchetti, così una guardia la controlla in modo esatto.

## Considered Options

* Tenere il grafo versionato nel pacchetto, per averlo subito dopo un clone.
* Ignorarlo senza cancellarlo dal disco.
* Riga `docs/graphify/` in ogni `.gitignore`, cartella tolta dall'indice e dal disco, guardia su moduli e temi.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Chosen option: "Riga `docs/graphify/` in ogni `.gitignore`, cartella tolta dall'indice e dal disco, guardia su moduli e temi", because
il grafo si rigenera in pochi secondi e il suo posto è la macchina di chi lo usa, non la storia del pacchetto.

Regole:

1. Il `.gitignore` alla radice di ogni modulo e tema contiene la riga esatta `docs/graphify/` (le altre grafie già
   presenti possono restare).
2. `docs/graphify` non è tracciata (`git rm -r --cached docs/graphify`) e non esiste su disco nel pacchetto.
3. Chi vuole il grafo lo rigenera in locale (`graphify update .`); il grafo del progetto resta in `graphify-out/` del root,
   come dice il CLAUDE.md.

### Consequences

* Good, because UI e Notify perdono rispettivamente 1.303 e 731 file tracciati, e il `.git` smette di crescere a ogni run.
* Good, because la guardia copre anche i temi, che la regola 6 di `ModuleRootHygieneTest` non vedeva.
* Bad, because dopo un clone il grafo del pacchetto non c'è finché non lo si rigenera.
* Bad, because i commit vecchi che lo contengono restano nella storia finché non la si snellisce (ADR 0057, livello storia).

### Confirmation

* `cd laravel && vendor/bin/pest --test-directory=Modules/Xot/tests Modules/Xot/tests/Unit/Harness/PackagesIgnoreGraphifyTest.php`:
  riga presente, cartella assente, niente tracciato in ogni repo di modulo e tema.
* Applicato il 2026-12-15: 20 `.gitignore` aggiornati, cartella tolta da Lang, Notify e UI (story 0243).


---

## Fonte: `docs/adr/0083-continuita-decisioni-default-d10.md`

---
updated: 2026-12-17
title: "Continuita': default tecnici decisi da Rat-Man, evidenze esterne mai dichiarate"
document_type: decision
status: "accepted"
date: 2026-12-17
module: Xot
decision-makers: ["Rat-Man (delega di Marco del 2026-12-17: le decisioni le prende Rat-Man)"]
consulted: ["REQ-29, REQ-30, REQ-31, REQ-32, REQ-37, REQ-38", "docs/audit/runbook-dr.md", "docs/audit/metodo-calcolo-disponibilita.md"]
issues: ["laraxot/module_quaeris_fila5#73", "laraxot/module_quaeris_fila5#75", "laraxot/module_quaeris_fila5#167", "laraxot/module_quaeris_fila5#168"]
qmd: "ADR 0083 continuita decisioni default d10 quaeris issue 5 issue 73 issue 75 issue 167 issue 168"
---

# Continuita': default tecnici decisi, evidenze esterne mai dichiarate

## Context and Problem Statement

Quattro issue di gara restavano ferme su scelte tecniche che nessuno aveva
preso: retention e finestre del backup (#73), checklist e cadence dello
staging (#75), soglie del monitor e dello SLA (#167), calendario lavorativo
e budget di ripristino (#168). Marco ha delegato: «decidi te». Restano pero'
fatti che una decisione non crea: bucket UE, primo backup, restore provato,
host di staging, monitor esterno attivo, SLA firmato, contatti veri.

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

I default stanno in `laravel/config/continuity.php`, configurabili da
ambiente, e li giudica `GetContinuityDecisionProblemsAction` (pura), agganciata
a `ContinuityAlertingCheck` in produzione: indebolirli sotto requisito da
`.env` fa fallire `/health` con il problema nominato.

- **Backup (#73)**: clean 01:00, run 02:00, monitor 03:00 Europe/Rome;
  retention 7 giorni tutto, 730 giornalieri, 104 settimanali, 24 mensili,
  2 annuali, nessun tetto di spazio che cancelli prima dei 24 mesi;
  eta' massima 1 giorno (RPO 24 ore); avviso spazio all'80%; obiettivo due
  copie in domini di guasto distinti; prova di restore almeno trimestrale
  in staging. `config/backup.php` legge le stesse variabili con pavimento:
  da ambiente la retention si alza, non si abbassa sotto REQ-32.
- **Staging (#75)**: checklist di promozione di nove voci (check verde, soli
  dati sintetici, niente credenziali di produzione, mail sink, migrazioni
  provate, smoke dei flussi critici, backup prima della promozione, piano di
  rollback, approvatore nominato) in `config/staging.php` e
  `config/continuity.php`; promozioni ordinarie mar-gio, hotfix solo con
  approvatore; dati sintetici rigenerati ogni 30 giorni, revisione accessi
  e prova restore ogni 90.
- **Monitor/SLA (#167)**: obiettivo 99,5% annuo; probe ogni 60 secondi su
  `/health`, fermo dal secondo campione consecutivo, almeno 2 punti di
  osservazione, storico almeno 395 giorni (default 400, pavimento in
  `config/health.php`); error budget avviso al 50%, critico all'80%; presa
  in carico alert 30 minuti, escalation a 120; report mensile entro il
  giorno 5 con gli intervalli; manutenzione ordinaria domenica
  03:30-05:30, max 2 ore, preavviso 48 ore.
- **DR (#168)**: RTO 12 ore lavorative, RPO 24 ore; presa in carico 30
  minuti, aggiornamenti ogni 120; target budget (non misure): presa in
  carico fornitore 60, applicazione 60, `mysql` 120, `user` 60,
  `limesurvey` 120, file 60, smoke inviti 30, smoke token 30 — totale 540,
  buffer 180 dentro le 720; calendario deciso lun-ven 09:00-18:00
  Europe/Rome in `quaeris.config.disaster_recovery.working_calendar`,
  sovrascrivibile da ambiente. I festivi restano da dichiarare
  (`DR_HOLIDAYS`): senza, `quaeris:dr:readiness` esce 1 nominandoli, come
  per impegno fornitore, misure e ultimo backup (10 dati mancanti senza
  nessun dato, non piu' 14: fuso, giorni e fascia ora hanno un default
  deciso).

### Consequences

- Good: nessuna issue resta ferma in attesa di una scelta tecnica; chi
  procura bucket, staging, monitor o SLA sa gia' con quali soglie deve
  configurarli, e una configurazione piu' debole si vede in `/health`.
- Bad: un default deciso puo' divergere dal contratto futuro (calendario,
  finestra di manutenzione): si corregge da ambiente, e la divergenza va
  registrata qui, non scoperta in verifica.
- Neutral: le percentuali delle issue non salgono per questa decisione:
  #73 70%, #75 65% (staging reale 0%), #167 50% (repo 100%), #168 50%.
  Salgono solo con le evidenze esterne.

### Confirmation

`Modules/Xot/tests/Unit/Health/ContinuityDecisionsTest.php`: default
coerenti, sabotaggi per area nominati, default consumati dalle config vive,
check di produzione rosso su decisione incoerente. `quaeris:dr:readiness`
senza dati elenca i 10 mancanti ed esce 1.


---

## Fonte: `docs/adr/0084-dipendenze-vulnerabili-correggere-senza-deroghe.md`

---
title: "Dipendenze vulnerabili: correggere o sostituire, mai ignorare l'avviso in modo permanente"
type: decision
status: accepted
created: 2026-12-23
updated: 2026-12-23
module: Xot
decision-makers: [utente]
qmd: "ADR composer update security advisory openspout filament patch tcpdf html2pdf policy ignore-id"
related:
  - ./0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md
---

# Dipendenze vulnerabili: correggere o sostituire, mai ignorare in modo permanente

## Contesto

`composer update -W` si ferma se una versione richiesta ha un avviso di sicurezza. Il 2026-12-23: `openspout` 4.x
(lettori XLSX/ODS, DoS; corretto solo in 5.x), richiesto `^4.23` da `filament/actions`; `tcpdf` 6.x (SSRF; corretto in
7.x), richiesto da `spipu/html2pdf`. L'utente ha chiesto una soluzione, non una deroga.

## Driver della decisione

- L'utente vuole la falla corretta, non taciuta.
- PDF ed export XLSX devono continuare a funzionare.
- Un avviso ignorato in modo permanente non protegge più dai casi futuri dello stesso ID.

## Alternative scartate

- `policy.advisories.ignore-id` permanente: scartata, l'avviso non bloccherebbe più nulla.
- Aggiornamento parziale di tutto tranne i due pacchetti (ripiego): funziona in prova, senza deroghe, ma lascia le falle.
- `tcpdf` 7 con alias inline: scartata, i font vanno generati a ogni installazione e i PDF non si generavano
  (`unable to read file: helvetica.json`).

## Decisione

`openspout` 5 con patch a `filament/actions` (`laravel/patches/`, via `cweagans/composer-patches`); `spipu/html2pdf`
e `tcpdf` rimossi dal lock. Dettagli e prove: story `docs/stories/aggiornamento-composer-dipendenze-sicure.story.md`
del progetto.

## Conseguenze

- Buono: `composer audit --locked` senza avvisi, nessuna deroga.
- Cattivo: la patch va ricontrollata a ogni aggiornamento di Filament e tolta quando supporta `openspout` 5.

## Cosa sapere prima di rifarlo

- `composer update --dry-run` con il merge plugin può mostrare rimozioni false (qui 94, contro 1 reale): provare in una
  copia con `vendor/` e i pacchetti `path`.
- Un aggiornamento parziale (elenco di pacchetti, senza `-W`) lascia i bloccati alla versione del lock.

## Conferma

`cd laravel && composer audit --locked` e generazione di un XLSX e di un PDF.


---

## Fonte: `docs/adr/README.md`

---
status: active
title: "ADR — Xot"
type: index
tags: [adr, decisioni, harness]
created: 2026-11-18
updated: 2026-12-08
qmd: "xot adr indice decisioni formato standard actions services harness pest arch testcase"
---

# ADR di Xot

Il **perche'** delle scelte di questo pacchetto: una decisione per file, con le alternative scartate.

## Metodo

Scrivere un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Un ADR deve rendere leggibili contesto, driver, alternative, decisione, conseguenze e una conferma ripetibile; non è un diario né una spiegazione retroattiva inventata.

Le decisioni vanno verificate contro codice e test correnti. Una modifica sostanziale crea un nuovo ADR e collega il precedente come superseded/deprecated. Il lavoro di scrittura si traccia nella story BMAD del modulo owner (`docs/stories/`).

## Formato (MADR breve / harness)

File: `docs/adr/NNNN-titolo-con-trattini.md` (NNNN a 4 cifre, prossimo libero); nessuna data o timestamp nel nome (la data sta nella frontmatter). Eccezioni al prefisso numerico: `README.md`, `INDEX.md`/`index.md` e, se presente, `0000-template.md`. Un numero non si riusa mai nella stessa cartella (un duplicato prende il prossimo libero) e il nome del file sta entro 100 caratteri: parole chiave extra vanno in `qmd:`. Due controlli di `AdrFilenamesAreNumberedTest`, introdotti il 2026-12-18 con la story 5100 del monorepo.

Ispirazione obbligatoria: il [template dell'harness](https://raw.githubusercontent.com/robertogallea/laravelday-harness-workshop/refs/heads/main/docs/adr/0000-template.md). La copia locale `0000-template.md` non è presente in questa cartella; le intestazioni inglesi del modello remoto si adattano a quelle italiane qui sotto.

```markdown
---
status: proposed | accepted | rejected | deprecated | superseded by NNNN
date: YYYY-MM-DD
decision-makers:
---

# <!-- problema + soluzione -->

## Contesto
Fatti e vincoli che hanno reso necessaria la scelta (misure, norme, policy, incidenti).

## Driver della decisione

## Alternative scartate

## Decisione

## Conseguenze

## Conferma
```

Ogni ADR non superseded ha queste sei sezioni, in questo ordine o equivalente; una può mancare solo con una deroga dichiarata nel file.

La governance dei contratti comportamentali, collegati agli ADR tramite invarianti con ID stabile e gruppo Pest, è la decisione [0012](decisions-01.md); il registro dei contratti è [../contracts/README.md](contracts-01.md), l'indice di lavoro ../contracts/index.md.

## Duplicati e superseded

Un file duplicato non si cancella: riceve `status: superseded by <canonico>.md` nella frontmatter e, in cima al corpo, la riga «Superseded da ...». Il canonico è la versione numerata.

Verificato il 2026-12-08: i file alias `00010`, `00011`, `0006-no-standalone-livewire-widgets`, `0014-mixed-last-resort`, `0019`, `0028`, `0031`, `0033` e `0035` non sono in cartella; le loro righe restano nell'indice e puntano al canonico.

## Indice degli ADR

Un file per decisione. Colonne: stato dalla frontmatter, scopo (il titolo dell'ADR), tipo di conferma (`test` = esiste un file di test citato, `comando` = un comando eseguibile da `laravel/`, `review` = solo regola di review). index.md elenca gli stessi file con numero e canonico/superseded; i due elenchi devono citare gli stessi file e si aggiornano nello stesso commit.

| ADR | Stato | Scopo | Conferma |
|---|---|---|---|
| [0001-actions-over-services](decisions-01.md) | accepted | Le operazioni di business nuove si scrivono come Queueable Actions ; i Services di AI, Geo, Job sono debito (Stato attuale: il codice contraddice) | test: `ArchitectureTest.php`, `NoServicesTest.php` |
| [00010-no-ticket-logic-in-page-slug-middleware](decisions-01.md) | superseded da `0010-no-ticket-logic-in-page-slug-middleware.md` | No ticket logic in PageSlugMiddleware | review |
| [00011-contract-docblock-reference](decisions-01.md) | superseded da `0011-contract-docblock-reference.md` | @contract docblock reference on Actions | test: `ActionContractsAreCompleteTest.php` |
| [0002-queueable-actions-over-framework-jobs](decisions-01.md) | accepted | Le operazioni applicative usano Queueable Actions, non Job duplicati | test: `NoJobsTest.php`, `NoServicesTest.php` |
| [0003-pest-as-test-runner](decisions-01.md) | accepted | Pest e' il formato e il runner dei test applicativi | comando |
| [0004-one-model-one-migration](decisions-01.md) | accepted | Ogni modello persistente ha una migrazione owner | test: `MigrationConventionsTest.php` |
| [0005-owner-local-documentation](decisions-01.md) | accepted | Le decisioni vivono nella documentazione dell'owner | test: `PackagesHaveContractsAndAdrTest.php` |
| [0006-no-standalone-livewire-widgets](decisions-01.md) | superseded da `0008-filament-widgets-over-standalone-livewire.md` | Nessun Livewire standalone: usare Filament Widget | test: `AuthSchemaDelegationContractTest.php`, `NoLivewireDirectoriesInModulesTest.php` |
| [0006-xot-base-extension-points](decisions-01.md) | accepted | I moduli estendono i punti base Xot del framework | test: `ArchitectureTest.php` |
| [0007-module-local-pest-testcase-binding](decisions-01.md) | accepted | Il TestCase Pest si lega nel file di test che lo usa | test: `ModulePestBootstrapDoesNotBindTestCaseTest.php` |
| [0008-filament-widgets-over-standalone-livewire](decisions-01.md) | accepted | No standalone Livewire, usa Filament widget | test: `NoLivewireDirectoriesInModulesTest.php` |
| [0009-laravel-bootstrap-provider-registry](decisions-01.md) | accepted | Bootstrap Laravel 13 minimale e discovery dei moduli (Stato attuale: applicata solo in parte) | comando |
| [0010-no-ticket-logic-in-page-slug-middleware](decisions-01.md) | accepted | Niente logica di dominio ticket in `PageSlugMiddleware` del Cms | comando |
| [0011-contract-docblock-reference](decisions-01.md) | accepted | @contract docblock reference su Actions | test: `ActionContractsAreCompleteTest.php` |
| [0012-behavioral-contract-governance](decisions-01.md) | accepted | Governance dei Behavioral Contract con invarianti verificabili | test: `ActionContractsAreCompleteTest.php`, `PackagesHaveContractsAndAdrTest.php` |
| [0013-dati-sacri-migrazioni-e-test](decisions-01.md) | accepted | I dati sono sacri: mai migrate:fresh/reset/rollback/force, mai RefreshDatabase o reset del database nei test, test solo con .env.testing | test: `GuardTest.php` |
| [0014-merge-misto-ultima-spiaggia](decisions-01.md) | accepted | La risoluzione mista dei conflitti Git è l'ultima spiaggia, non la strategia | comando |
| [0014-mixed-last-resort](decisions-01.md) | superseded da `0015-mixed-solo-come-ultima-spiaggia.md` | mixed solo come ultima spiaggia | comando |
| [0015-mixed-solo-come-ultima-spiaggia](decisions-01.md) | accepted | mixed solo come ultima spiaggia: tipi veri, narrowing al confine, motivazione scritta | comando |
| [0016-action-names-get-not-resolve](decisions-01.md) | accepted | I nomi delle Queueable Action non iniziano con Resolve | comando |
| [0018-agent-harness](decisions-01.md) | accepted | Harness minimo per gli agenti: ambiente leggibile, memoria verificabile, ADR e contratti in ogni pacchetto, test-sensore source-level, guard PreToolUse sulle azioni vietate, lezioni | test: `GuardTest.php` |
| [0019-architecture-rules-phparkitect](decisions-01.md) | superseded da `0020-architecture-tests-pest-arch.md` | Le regole architetturali sulle classi si verificano con PHPArkitect, con baseline | review |
| [0020-architecture-tests-pest-arch](decisions-01.md) | accepted | Le regole di architettura si verificano con Pest arch(), con ambito esplicito, debito dichiarato e cinque trappole chiuse | comando |
| [0021-auth-register-livewire-tenant-url-defaults](decisions-01.md) | accepted | La registrazione pubblica non eredita il default tenant (URL) del pannello Filament | test: `SetDefaultTenantForUrlsMiddlewareTest.php` |
| [0022-bashscripts-e-claude-fuori-dal-versionamento](decisions-01.md) | accepted | bashscripts e .claude non si versionano nel root | test: `TenantConfigTrackedTest.php` |
| [0028-mixed-is-last-resort](decisions-01.md) | superseded da `0015-mixed-solo-come-ultima-spiaggia.md` | mixed solo come ultima spiaggia | review |
| [0029-no-shared-empty-route-file](decisions-01.md) | accepted | Nessun file di route vuoto condiviso in Modules/Xot/routes/empty.php (Stato attuale: il codice contraddice) | test: `NoSharedEmptyRouteFileTest.php`, `CanonicalEmptyRouteEntrypointsTest.php` |
| [0031-one-model-one-migration](decisions-01.md) | superseded da `0004-one-model-one-migration.md` | Un modello persistente, una migrazione di creazione | review |
| [0033-pest-over-phpunit](decisions-01.md) | superseded da `0003-pest-as-test-runner.md` | Pest come framework di test | comando |
| [0034-pest-testcase-binding-per-file](decisions-01.md) | superseded da `0007-module-local-pest-testcase-binding.md` | Il TestCase di modulo si lega in ogni file di test, mai con uses()->in() nel Pest.php del modulo | test: `ModulePestBootstrapDoesNotBindTestCaseTest.php` |
| [0035-queueable-actions-over-jobs](decisions-01.md) | superseded da `0002-queueable-actions-over-framework-jobs.md` | Queueable Actions al posto di Job duplicati | review |
| [0036-route-entrypoints-canonical-empty](decisions-01.md) | superseded da `0029-no-shared-empty-route-file.md` | Xot — entrypoint route no-op canonico | test: `CanonicalEmptyRouteEntrypointsTest.php` |
| [0037-translation-key-protocol](decisions-01.md) | accepted | Protocollo delle chiavi di traduzione: namespace, file, collezione, chiave e tipo esplicito | comando |
| [0039-bmad-stories-use-madr](decisions-01.md) | accepted | Le story BMAD usano MADR (stesso spirito del template ADR dell'harness) | test: `BmadStoriesAreMadrFormatTest.php` |
| [0040-bmad-stories-numbered-filenames](decisions-01.md) | accepted | Le nuove story BMAD usano `NNN-slug.story.md`; la cartella è solo `docs/stories/` (0059 supera `docs/bmad/stories/`); nomi legacy a quattro cifre ammessi | test: `BmadStoriesAreMadrFormatTest.php` |
| [0041-no-docs-archive-folders](decisions-01.md) | accepted | Nessuna cartella di archivio nei docs: il ripristino passa da Git (Stato attuale: il codice contraddice) | comando |
| [0042-laravel-day-harness-adoption-boundary](decisions-01.md) | accepted | adozione incrementale dell'harness Laravel Day | test: `PackagesHaveContractsAndAdrTest.php`, `GuardTest.php` |
| [0078-github-readme-per-pacchetto](decisions-02.md) | accepted | Ogni modulo e tema ha `.github/README.md`, generato da fatti verificati | test: `PackagesHaveGithubReadmeTest.php` |
| [0079-ignore-node-modules-and-vendor-in-every-package](decisions-02.md) | accepted | Ogni modulo e tema ignora `node_modules/` e `vendor/` a qualsiasi profondità | test: `PackagesIgnoreDependenciesTest.php` |
| [0045-docs-ceiling-100-md-enforced](decisions-01.md) | accepted | Al massimo 100 `.md` in `docs/` e `.github/` di ogni pacchetto, con test e ratchet | test: `DocsCeilingTest.php` |
| [0076-export-filter-state-merge-parity](decisions-02.md) | accepted | Stato filtri della lista unito allo stesso modo in `export_xls` e `export_xlsx` | revisione |
| [0043-design-for-reuse-owner-actions](decisions-01.md) | accepted | Action/Data nel modulo owner condiviso, mai copie locali | revisione |
| [0044-getxlsfields-mixed-contract](decisions-01.md) | accepted | `getXlsFields` e' il catalogo colonne Excel: contratto misto path/label | revisione |
| [0077-xls-multi-sheet-by-column](decisions-02.md) | accepted | Export XLS con un foglio per valore di colonna (type scheda) | test: `ExportXlsSheetsByCollectionTest.php` |
| [0046-contracts-suffix-contract-not-interface](decisions-01.md) | accepted | Interfacce di contratto con suffisso `Contract`, mai `Interface`; guardia statica su tutti i moduli e temi (PSR: nessun suffisso imposto fuori da `Psr\`) | test: `Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php` + `Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php` |
| [0047-mfa-mode-per-domain](decisions-01.md) | accepted | MFA dei pannelli scelta per dominio in `xra.php` (`disabled`/`optional`/`required`) | test: `ApplyMultiFactorAuthenticationToPanelActionTest.php` |
| [0048-console-commands-are-autoregistered](decisions-01.md) | accepted | I comandi console si autoregistrano: nessun provider li elenca (2026-12-04) | test: `CommandAutoregistrationTest.php`, `ConsoleComponentsCacheTest.php` |
| [0080-mfa-challenge-on-every-panel-entry](decisions-02.md) | accepted | Chi ha l'MFA attiva inserisce il codice da qualunque ingresso nei pannelli (2026-12-09) | test: `StaffPanelsMultiFactorTest.php` (progetto ospite) |
| [0050-view-per-convenzione-mai-dichiarata](decisions-02.md) | accepted | La view di una pagina/campo XotBase si ricava dalla classe: mai `$view` nella sottoclasse (2026-12-09) | test: `XotBaseSubclassesDoNotDeclareViewTest.php` |
| [0053-const-solo-come-ultima-spiaggia](decisions-02.md) | accepted | const solo come ultima spiaggia: enum per gli stati, config per i valori regolabili, il proprietario per il resto, `@see` su cio' che resta (2026-12-09) | test: ratchet in arrivo (story Trade 0052) |
| [0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco](decisions-02.md) | accepted | Ogni classe: docblock con scopo e `@see` in UN solo blocco (un secondo docblock stacca `@property`/`@method`); guardia statica `ClassDocblockIsSingleTest` |
| [0055-story-sempre-numerate-nnnn](decisions-02.md) | accepted | Ogni story (`.md` nelle cartelle di story di root, moduli e temi) comincia con `NNNN-`; supera cartelle, cifre e divieto di rinomina di 0040; gate `StoryFilenamesAreNumberedTest` |
| [0056-eloquent-collection-sempre-con-alias](decisions-02.md) | accepted | `Illuminate\Database\Eloquent\Collection` sempre importata `as EloquentCollection`: il nome nudo nasconde se è Support o Eloquent; gate `EloquentCollectionAliasTest` |
| [0059-story-solo-in-docs-stories](decisions-02.md) | accepted | Le story vivono solo in `docs/stories/`; `docs/bmad/stories/` non si usa più | test: `StoryFilenamesAreNumberedTest.php`, `BmadStoriesAreMadrFormatTest.php` |
| [0074-corpi-vuoti-sempre-su-piu-righe](decisions-02.md) | accepted | I corpi vuoti si scrivono su più righe, mai `{}` in coda alla firma (`single_line_empty_body: false`) | test: `EmptyBodyMultilineTest.php` |
| [0075-niente-migrazioni-add-update-fix-solo-create-owner](decisions-02.md) | accepted | Niente migrazioni `add_`/`update_`/`fix_`: una sola create owner per tabella, rigirata con timestamp nuovo | test: `MigrationsOnlyCreateOwnerTest.php` |

Per tema: codice e architettura 0001, 0002, 0006, 0008, 0009, 0010, 0020, 0021, 0037; test, dati e migrazioni 0003, 0004, 0007, 0013; documentazione, contratti e harness 0005, 0011, 0012, 0018, 0022.

Regola di tipizzazione trasversale (tutti i moduli): [0015 — `mixed` solo come ultima spiaggia](decisions-01.md).

## Stato di copertura

Misurato il 2026-11-26 leggendo i file (Pest non eseguito in questa passata); il conteggio non riflette i file aggiunti o rimossi dopo quella data.

| Misura | Valore |
|---|---|
| ADR (esclusi README, index, INDEX, template) | 38 |
| di cui canonici (non superseded) | 27 |
| di cui superseded da un altro ADR (alias o duplicati, mai cancellati) | 11 |
| ADR con le sei sezioni (Contesto, Driver, Alternative, Decisione, Conseguenze, Conferma) | 38 / 38 |
| Canonici con conferma che cita un test esistente | 18 / 27 |
| Canonici con conferma solo a comando | 9 / 27 |
| Canonici con conferma solo di review | 0 / 27 |
| ADR con «Stato attuale» (il codice di oggi contraddice la decisione) | 3 (`0001`, `0029`, `0041`) |

Una conferma «test» o «comando» dice che un controllo esiste, non che passa: nessun test è stato eseguito qui.

## Anomalie da conoscere (nessun file spostato o cancellato)

- **Numeri doppi** (misura del 2026-11-26): 0006, 0014. `0006` = `0006-xot-base-extension-points` (accepted) e `0006-no-standalone-livewire-widgets` (superseded da 0008); `0014` = `0014-merge-misto-ultima-spiaggia` (accepted) e `0014-mixed-last-resort` (superseded da 0015).
- **Numeri doppi** (verificato il 2026-12-08): anche 0042, 0043, 0044 e 0045 hanno due file ciascuno.
- **Alias a cinque cifre**: `00010`, `00011` sono copie superseded di `0010` e `0011` (restano per i link storici).
- **Numeri non usati** (nessun file): 0017, 0023, 0024, 0025, 0026, 0027, 0030, 0032, 0038.
- **Superseded**: `00010` → `0010`, `00011` → `0011`, `0006/no` → `0008`, `0014/mixed` → `0015`, `0019` → `0020`, `0028` → `0015`, `0031` → `0004`, `0033` → `0003`, `0034` → `0007`, `0035` → `0002`, `0036` → `0029`. Per `0036` (entrypoint no-op condiviso con `require` di `empty.php`) vedi anche la [story](domain-04.md): `routes/web.php` e `routes/api.php` esistono in ogni modulo, anche con il solo `<?php`.
- **Non sono decisioni** ma stanno in questa cartella: `README.md`, index.md. `0000-template.md` non è presente: il modello è quello remoto dell'harness. Nessun log o piano da spostare.

## Backlog conferme

Nessun ADR canonico ha oggi una conferma solo di review.

ADR dove la conferma esiste ma è parziale (lo dice il file): `0001` (21 file in `app/Services` contraddicono `NoServicesTest`), `0004` (un solo test, su `ticket_subscribers`), `0006-xot-base-extension-points` (otto famiglie Filament su molte), `0008` (solo l'assenza di cartelle Livewire), `0013` (il guard protegge gli agenti, non la CI), `0014-merge-misto-ultima-spiaggia` (nessuna conferma automatica per la regola 1), `0021` (il caso opposto non è testato), `0029` (due test si contraddicono), `0039`/`0040` (nessun controllo su criteri di accettazione e unicità del numero), `0041` (15 cartelle vietate presenti).

## Decisioni precedenti (formato libero, da portare ad ADR quando si toccano)

- module-admin-role-policy-bypass (riferimento non presente in questo checkout)
- security-middleware-csrf-order (riferimento non presente in questo checkout)

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Xot** (repository Git `module_xot_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [Tutti gli ADR e le story BMAD seguono MADR 4.0.0](decisions-01.md) — accepted
- [ADR — Relation manager verso pesi per rating (superseded da Progressioni 0015 e Rating 0007)](domain-07.md#documenti-condensati-a67bf47cb7) — superseded
- [ADR — Many-to-many solo con belongsToManyX e morphToManyX, mai belongsToMany/morphToMany](decisions-02.md) — accepted
- [I mode change dei file (`100755 => 100644`) non si versionano mai, in nessun progetto](decisions-02.md) — accepted
- [0058-staging-isolato-per-configurazione-e-fail-closed.md](decisions-02.md) — accepted
- [Una pagina canonica per i log: la risorsa Xot resta, in sola lettura](decisions-02.md) — accepted
- [Un repo git per pacchetto, nessun lock versionato, `.git` sotto i 10 MB](decisions-02.md) — accepted
- [`docs/graphify/` non sta mai nei repo dei moduli e dei temi](decisions-02.md) — accepted
- [Continuita': default tecnici decisi da Rat-Man, evidenze esterne mai dichiarate](decisions-02.md) — accepted

- [0084 — Dipendenze vulnerabili](decisions-02.md)


---

## Fonte: `docs/adr/index.md`

---
title: "Indice ADR — Xot"
type: index
status: active
owner: Xot
created: 2026-11-23
updated: 2026-12-24
qmd: "xot adr indice decisioni canonico superseded numerazione doppia BMAD MADR 0039 0040 0041 no docs archive story filenames NNNN"
---

# Indice ADR — Xot

Inventario di tutti gli ADR del pacchetto **Xot** (esclusi `README.md`, `index.md` e `0000-template.md`). Il file `0000-template.md` non è presente in questa cartella: il modello canonico è il template dell'harness ([README](decisions-02.md)). Lo stato è quello della frontmatter di ciascun file. Formato e sezioni obbligatorie: [README](decisions-02.md); governance dei contratti: [0012](decisions-01.md).

Totale: **45** ADR, di cui **34** canonici e **11** superseded (nessun file cancellato).

| N. | Titolo | Stato | Canonico / superseded | File |
|---|---|---|---|---|
| 0001 | Le operazioni di business nuove si scrivono come Queueable Actions | accepted | canonico | [0001-actions-over-services.md](decisions-01.md) |
| 0002 | Le operazioni applicative usano Queueable Actions, non Job duplicati | accepted | canonico | [0002-queueable-actions-over-framework-jobs.md](decisions-01.md) |
| 0003 | Pest e' il formato e il runner dei test applicativi | accepted | canonico | [0003-pest-as-test-runner.md](decisions-01.md) |
| 0004 | Ogni modello persistente ha una migrazione owner | accepted | canonico | [0004-one-model-one-migration.md](decisions-01.md) |
| 0005 | Le decisioni vivono nella documentazione dell'owner | accepted | canonico | [0005-owner-local-documentation.md](decisions-01.md) |
| 0006 | Nessun Livewire standalone: usare Filament Widget | superseded | superseded → [0008-filament-widgets-over-standalone-livewire.md](decisions-01.md) | [0006-no-standalone-livewire-widgets.md](decisions-01.md) |
| 0006 | I moduli estendono i punti base Xot del framework | accepted | canonico; stesso numero 0006 di una decisione diversa (superseded da 0008): il numero resta doppio, nessuna rinumerazione | [0006-xot-base-extension-points.md](decisions-01.md) |
| 0007 | Il TestCase Pest si lega nel file di test che lo usa | accepted | canonico | [0007-module-local-pest-testcase-binding.md](decisions-01.md) |
| 0008 | No standalone Livewire, usa Filament widget | accepted | canonico | [0008-filament-widgets-over-standalone-livewire.md](decisions-01.md) |
| 0009 | Bootstrap Laravel 13 minimale e discovery dei moduli | accepted | canonico | [0009-laravel-bootstrap-provider-registry.md](decisions-01.md) |
| 00010 | No ticket logic in PageSlugMiddleware | superseded | superseded → [0010-no-ticket-logic-in-page-slug-middleware.md](decisions-01.md) | [00010-no-ticket-logic-in-page-slug-middleware.md](decisions-01.md) |
| 0010 | Ticket logic rimossa da PageSlugMiddleware | accepted | canonico; decisione di Cms/Fixcity, moduli assenti in questo checkout (deroga di verifica) | [0010-no-ticket-logic-in-page-slug-middleware.md](decisions-01.md) |
| 00011 | @contract docblock reference on Actions | superseded | superseded → [0011-contract-docblock-reference.md](decisions-01.md) | [00011-contract-docblock-reference.md](decisions-01.md) |
| 0011 | @contract docblock reference su Actions | accepted | canonico | [0011-contract-docblock-reference.md](decisions-01.md) |
| 0012 | Governance dei Behavioral Contract con invarianti verificabili | accepted | canonico | [0012-behavioral-contract-governance.md](decisions-01.md) |
| 0013 | I dati sono sacri: mai migrate:fresh/reset/rollback/force, mai RefreshDatabase, test solo con .env.testing | accepted | canonico | [0013-dati-sacri-migrazioni-e-test.md](decisions-01.md) |
| 0014 | La risoluzione "mista" dei conflitti Git e' l'ultima spiaggia, non la strategia | accepted | canonico | [0014-merge-misto-ultima-spiaggia.md](decisions-01.md) |
| 0015 | mixed solo come ultima spiaggia: tipi veri, narrowing al confine, motivazione scritta | accepted | canonico | [0015-mixed-solo-come-ultima-spiaggia.md](decisions-01.md) |
| 0014 | mixed solo come ultima spiaggia (formulazione estesa con «perché») | superseded | superseded → [0015-mixed-solo-come-ultima-spiaggia.md](decisions-01.md); stesso numero 0014 di una decisione diversa (merge-misto, canonica) | [0014-mixed-last-resort.md](decisions-01.md) |
| — | mixed nei contratti PHP e' ammesso solo come ultima spiaggia | superseded | superseded → [0015-mixed-solo-come-ultima-spiaggia.md](decisions-01.md) | [0028-mixed-is-last-resort.md](decisions-01.md) |
| — | Harness minimo per gli agenti: ambiente leggibile, memoria verificabile, guard sulle azioni vietate | accepted | canonico, senza numero | [0018-agent-harness.md](decisions-01.md) |
| — | Le regole architetturali sulle classi si verificano con PHPArkitect, con baseline | superseded | superseded → [0020-architecture-tests-pest-arch.md](decisions-01.md) | [0019-architecture-rules-phparkitect.md](decisions-01.md) |
| — | Le regole di architettura si verificano con Pest arch(), con ambito esplicito e debito dichiarato | accepted | canonico, senza numero | [0020-architecture-tests-pest-arch.md](decisions-01.md) |
| — | Auth register Livewire tenant URL defaults | accepted | canonico, senza numero | [0021-auth-register-livewire-tenant-url-defaults.md](decisions-01.md) |
| — | Un modello persistente, una migrazione di creazione | superseded | superseded → [0004-one-model-one-migration.md](decisions-01.md) | [0031-one-model-one-migration.md](decisions-01.md) |
| — | Pest come framework di test | superseded | superseded → [0003-pest-as-test-runner.md](decisions-01.md) | [0033-pest-over-phpunit.md](decisions-01.md) |
| — | Il TestCase di modulo si lega in ogni file di test, mai con uses()->in() nel Pest.php del modulo | superseded | superseded → [0007-module-local-pest-testcase-binding.md](decisions-01.md) | [0034-pest-testcase-binding-per-file.md](decisions-01.md) |
| — | Queueable Actions al posto di Job duplicati | superseded | superseded → [0002-queueable-actions-over-framework-jobs.md](decisions-01.md) | [0035-queueable-actions-over-jobs.md](decisions-01.md) |
| 0016 | I nomi delle Queueable Action non iniziano con `Resolve` (usa `Get*`) | accepted | canonico | [0016-action-names-get-not-resolve.md](decisions-01.md) |
| 0022 | `bashscripts` e `.claude` restano fuori dal versionamento del root | accepted | canonico | [0022-bashscripts-e-claude-fuori-dal-versionamento.md](decisions-01.md) |
| 0029 | No `Modules/Xot/routes/empty.php` condiviso: stub locale minimo per modulo | accepted | canonico | [0029-no-shared-empty-route-file.md](decisions-01.md) |
| — | Xot — entrypoint route no-op canonico | superseded | superseded → [0029-no-shared-empty-route-file.md](decisions-01.md) | [0036-route-entrypoints-canonical-empty.md](decisions-01.md) |
| — | Protocollo delle chiavi di traduzione | accepted | canonico, senza numero | [0037-translation-key-protocol.md](decisions-01.md) |
| 0039 | BMAD stories use MADR (same spirit as harness ADR template) | accepted | canonico; filename clause → [0040](decisions-01.md) | [0039-bmad-stories-use-madr.md](decisions-01.md) |
| 0040 | BMAD stories use numbered filenames (NNN-slug.story.md) | accepted | cartelle, cifre e rinomina → [0055](decisions-02.md) | [0040-bmad-stories-numbered-filenames.md](decisions-01.md) |
| 0041 | No docs archive folders — restore via Git only | accepted | canonico; root pointer → docs/adr/0006 (riferimento non presente in questo checkout) | [0041-no-docs-archive-folders.md](decisions-01.md) |
| 0042 | Adozione incrementale dell'harness Laravel Day | accepted | canonico | [0042-laravel-day-harness-adoption-boundary.md](decisions-01.md) |
| 0042 | MergeListTableFilterStateAction — parity canali export `export_xls` / `export_xlsx` | accepted | canonico; numero doppio (stesso numero di una decisione diversa): nessuna rinumerazione | [0076-export-filter-state-merge-parity.md](decisions-02.md) |
| 0043 | Ogni modulo e tema ha `.github/README.md`, generato da fatti verificati | accepted | canonico | [0078-github-readme-per-pacchetto.md](decisions-02.md) |
| 0043 | Design for reuse — Action/Data nell'owner, mai one-off locali | accepted | canonico; numero doppio (stesso numero di una decisione diversa): nessuna rinumerazione | [0043-design-for-reuse-owner-actions.md](decisions-01.md) |
| 0044 | Ogni modulo e tema ignora `node_modules/` e `vendor/` a qualsiasi profondità | accepted | canonico | [0079-ignore-node-modules-and-vendor-in-every-package.md](decisions-02.md) |
| 0044 | getXlsFields — catalogo colonne Excel del Resource (contratto misto path/label) | accepted | canonico; numero doppio (stesso numero di una decisione diversa): nessuna rinumerazione | [0044-getxlsfields-mixed-contract.md](decisions-01.md) |
| 0045 | Al massimo 100 `.md` in `docs/` e `.github/` di ogni pacchetto, con test e ratchet | accepted | canonico | [0045-docs-ceiling-100-md-enforced.md](decisions-01.md) |
| 0045 | Export XLS: un foglio per valore di colonna (schede STI) | accepted | canonico; numero doppio (stesso numero di una decisione diversa): nessuna rinumerazione | [0077-xls-multi-sheet-by-column.md](decisions-02.md) |
| 0046 | Le interfacce di contratto finiscono in `Contract`, mai in `Interface` | accepted | canonico | [0046-contracts-suffix-contract-not-interface.md](decisions-01.md) |
| 0047 | Autenticazione a due fattori dei pannelli scelta per dominio (`xra.php`) | accepted | canonico | [0047-mfa-mode-per-domain.md](decisions-01.md) |
| 0048 | I comandi console si autoregistrano: nessun provider li elenca | accepted | canonico | [0048-console-commands-are-autoregistered.md](decisions-01.md) |
| 0049 | MFA facoltativa si', aggirabile no: il codice si chiede a ogni ingresso nei pannelli | accepted | canonico | [0080-mfa-challenge-on-every-panel-entry.md](decisions-02.md) |
| 0050 | View per convenzione, mai `$view` nella sottoclasse XotBase | accepted | canonico | [0050-view-per-convenzione-mai-dichiarata.md](decisions-02.md) |
| 0051 | Relation Manager verso Pesi per Rating (sostituita da Progressioni 0015 e Rating 0007) | superseded | storico | [0051-relation-manager-pesi-ratings.md](decisions-02.md) |
| 0052 | Many-to-many solo con `belongsToManyX`/`morphToManyX` | accepted | canonico | [0052-many-to-many-solo-via-relation-x.md](decisions-02.md) |
| 0053 | const solo come ultima spiaggia: enum per gli stati, config per i valori regolabili, il proprietario per il resto, @see su cio' che resta | accepted | canonico | [0053-const-solo-come-ultima-spiaggia.md](decisions-02.md) |
| 0057 | I mode change (`100755 => 100644`) non si versionano mai, in nessun progetto: `core.fileMode=false` in locale in ogni repo e un job in CI, niente hook | accepted | canonico | [0057-mode-change-mai-versionati.md](decisions-02.md) |
| 0058 | Lo staging si dichiara isolato per configurazione, e senza l'elenco della produzione non si apre: `xot:staging:check` esce 1 su debug acceso, database senza suffisso `_staging` o mailer che consegna davvero | accepted | canonico | [0058-staging-isolato-per-configurazione-e-fail-closed.md](decisions-02.md) |
| D10 | Continuita': default tecnici decisi da Rat-Man (backup, staging, monitor, DR), evidenze esterne mai dichiarate | accepted | canonico | [0083-continuita-decisioni-default-d10.md](decisions-02.md) |
| 0073 | Una pagina canonica per i log (Activity `LogViewer`): la risorsa Xot `LogResource` resta, in sola lettura, senza cancellazioni ne' filtro morto; i log li legge solo il super-admin | accepted | canonico | [0073-una-pagina-canonica-per-i-log-la-risorsa-xot-resta-in-sola-lettura.md](decisions-02.md) |

## Note sui duplicati

- **Numero 0014 doppio**: `0014-merge-misto-ultima-spiaggia` (conflitti Git) e `0014-mixed-last-resort` (tipi `mixed`) sono decisioni diverse con lo stesso numero. La seconda è una formulazione parallela della decisione canonica 0015 (stessa regola sul `mixed`), quindi superseded; la prima resta canonica e conserva il numero 0014.
- **Numero 0006 doppio**: `0006-xot-base-extension-points` (estensione dei punti base Xot) e `0006-no-standalone-livewire-widgets` sono decisioni diverse. La seconda è la formulazione precedente della decisione consolidata nel canonico 0008 e per questo è superseded; la prima resta canonica e conserva il numero 0006.
- **Numerazione a cinque cifre** (`00010`, `00011`): refusi dei canonici `0010` e `0011`, marcati superseded.
- **Alias senza numero** (`one-model-one-migration`, `queueable-actions-over-jobs`, `pest-over-phpunit`, `pest-testcase-binding-per-file`): mantenuti perché esistono link ai loro nomi; il canonico è la versione numerata.
- **`architecture-rules-phparkitect`**: sostituito da `architecture-tests-pest-arch`.
- Decisioni diverse con nomi simili ma non duplicate: `0002-queueable-actions-over-framework-jobs` (cosa si scrive) vs `0001-actions-over-services` (dove vive la logica); `0003-pest-as-test-runner` vs `0007-module-local-pest-testcase-binding` (runner vs binding del TestCase).

## Decisioni precedenti (formato libero, non ancora ADR)

- module-admin-role-policy-bypass (riferimento non presente in questo checkout)
- security-middleware-csrf-order (riferimento non presente in questo checkout)

## Authoring

Usare il [README](decisions-02.md). Non creare un ADR per un dettaglio locale di implementazione o per un'ipotesi non verificata; una decisione nuova supera la vecchia, non la riscrive.

| 0055 | Ogni story comincia con NNNN- in tutte le cartelle | accepted | canonico | [0055-story-sempre-numerate-nnnn.md](decisions-02.md) |
