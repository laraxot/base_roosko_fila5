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
l'elenco delle astratte che usano il trait. Story: [0217-view-ricavata-dalla-classe](../digests/stories-aperte.md).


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
pagine sono un debito: [story 0218](../digests/stories-aperte.md).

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

Decisione: dopo i due candidati senza suffisso (`pub_theme::` e `{modulo}::`) l'azione prova **gli stessi due con il suffisso**. Viene dopo, quindi non scavalca mai un nome senza suffisso che esiste; cambia l'esito solo per le classi che prima lanciavano. Nessuna `$view` da dichiarare e nessun file Blade da rinominare. Prova: `Modules/Xot/tests/Unit/Actions/View/GetViewByClassActionTest.php` (quattro widget reali, la precedenza, l'elenco dei candidati nell'errore); dopo il fix i widget con vista propria ignorata sono 0. Story: [0224](../digests/stories-aperte.md).

Effetto da conoscere: quei dieci widget ora mostrano la loro vista vera (prima mostravano la generica). Le dieci viste compilano; il rendering con dati reali non e' provato da un test che giri qui.
