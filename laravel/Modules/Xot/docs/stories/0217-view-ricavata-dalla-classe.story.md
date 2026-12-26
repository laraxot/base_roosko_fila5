---
created: 2026-12-10
document_type: story
updated: 2026-12-16
title: "La vista si ricava dalla classe: niente $view dichiarata dove la base astratta XotBase la risolve"
status: in-progress
date: 2026-12-09
module: Xot
issue: https://github.com/laraxot/module_xot_fila5/issues/157
related:
  - ../adr/0050-view-per-convenzione-mai-dichiarata.md
  - ../filament/xotbasepage-form-and-generic-view.md
qmd: "view ricavata dalla classe GetViewByClassAction getView resolveView protected string $view XotBasePage XotBaseWidget XotBaseColumn XotBaseEntry trait GetViewByClass dichiarazione ridondante"
---

# La vista si ricava dalla classe

Richiesta dell'utente (2026-12-09, alla lettera): «cerca la stringa "protected string $view =" il file che la contiene
probabilmente la classe estende gia' una classe che ricalcola $view tramite il metodo getView , se non lo fa e la classe
estende una classe astratta che inizia per XotBase aggiungi il metodo alla classe astratta XotBase... prima di fare
devi capire il perche', la logica il senso, poi devi analizzare, ragionare, pianificare, implementare, controllare,
aggiorna docs/adr fa tutto con bmad + second brain».

## Context and Problem Statement

In Xot la vista di un componente Filament si ricava dal nome della classe: `Modules\Xot\Actions\View\GetViewByClassAction`
trasforma `Modules\UI\Filament\Widgets\GroupWidget` in `ui::filament.widgets.group` (modulo in minuscolo, resto del
namespace in kebab, il suffisso uguale al singolare della cartella tolto). Le basi astratte lo usano: `XotBasePage::getView()`
(con ripiego sulla vista generica), `XotBaseWidget` e `XotBaseInfolistWidget` nel costruttore, `XotBaseField::getView()` e
`XotBaseViewColumn::setUp()`. La wiki lo vieta da tempo: «`$view` solo commentato» (`filament-widgets`), «VIETATO ridefinire
`$view` ... gia' gestito da XotBasePage» (`filament-pages`).

Eppure `grep -rE 'string \$view' Modules/*/app` trova 132 righe. Misura del 2026-12-09, classe per classe con reflection
sulla catena dei parent e confronto tra il nome dichiarato e quello che l'Action ricava (script di audit, non e' stato
corrente: si rimisura con i comandi in *Confirmation*):

| Gruppo | Classi | Che cosa vuol dire |
| --- | --- | --- |
| Dichiarazione identica al nome ricavato | 59 | ridondante: la base gia' la risolve (pagine 22, widget 20, field 4, colonne/entry/radio 9, altre 4) |
| Dichiarazione diversa, vista esistente | circa 45 | la vista sta fuori convenzione (`trade::pages.*` invece di `trade::filament.pages.*`) oppure e' condivisa da piu' pagine (`send-email` da 8 pagine Notify, `headernav` da 3 pagine Cms) |
| Dichiarazione verso vista mancante o del vendor | circa 10 | `filament-panels::...` (vista di Filament), `pub_theme::home` (dipende dal tema), `cms::components.*` |
| Astratte XotBase che NON ricavano la vista | 13 (12 col mio trait; `XotBaseResourcePage` ha `HasConventionalView` dal remoto) | `XotBaseDashboard`, `XotBaseResourcePage`, `XotBaseViewRecord`, `XotBaseLogin`, `XotBaseColumn`, `XotBaseTextColumn`, `XotBaseIconColumn`, `XotBaseEntry`, `XotBaseViewField`, `XotBaseDatePicker`, `XotBaseRadio`, `XotBaseSection`, `XotBaseActionGroup`: le loro sottoclassi dichiarano `$view` perche' nessuno la ricava |

Due difetti collaterali che l'analisi ha fatto emergere:

- `XotBaseField::getView()` e `XotBaseViewColumn::setUp()` usano **sempre** il nome ricavato e ignorano `$view`: se la vista
  ricavata non esiste lanciano «View not found», anche quando la sottoclasse ne dichiara una valida (`AddressField`,
  `OpeningHoursField`); la dichiarazione c'e' ma non serve a niente.
- `XotBaseWidget` e `XotBaseInfolistWidget` hanno lo stesso metodo privato `resolveView()` copiato.

Esiste anche una seconda classe `Modules\Xot\Actions\GetViewByClassAction` (senza `View\`), che restituisce un `View` e non
una stringa e non e' usata dalle basi: va tenuta presente, non toccata in questa story.

**La domanda**: come si fa in modo che le sottoclassi non dichiarino piu' `$view` quando la vista e' quella ricavabile,
senza cambiare la vista resa da nessuna classe?

## Decision Drivers

- **Una sola regola per ricavare la vista**, nelle basi, non copiata in 132 sottoclassi.
- **Niente regressioni visibili**: ogni classe deve rendere la stessa vista di prima; la dichiarazione si toglie solo se
  coincide con quella ricavata, e ogni eccezione resta dichiarata.
- **Le eccezioni si vedono**: una vista condivisa o fuori convenzione resta una dichiarazione esplicita, con `/** @see ... */`
  che dice perche'.
- **Il metodo sta nell'astratta XotBase**, come chiesto: non si ricopia in ogni modulo.
- **Un solo posto per la logica** (ADR 0049 e regole DRY): niente decima copia di `resolveView()`.
- **Ondate verificabili modulo per modulo**: ogni modulo e' un repo con la sua chiusura (phpstan, pest).

## Considered Options

1. **Togliere in massa tutte le 132 dichiarazioni.** Scartata: 55 puntano a una vista che la convenzione non ricava; si
   romperebbero pagine e widget.
2. **Spostare tutte le viste off-convention sul percorso ricavato (git mv).** Rimandata: e' pulita ma sposta molti
   blade (e `docs`, test, riferimenti), da fare per modulo e solo dopo il resto; non e' richiesta dalla regola.
3. **Aggiungere un ripiego «`<modulo>::pages.<classe>`» all'Action.** Scartata: una seconda convenzione nasconde le viste
   fuori posto invece di farle vedere.
4. **Un trait unico nelle astratte che non ricavano la vista, e rimozione delle sole dichiarazioni ridondanti, a ondate.**
   Scelta.

## Decision Outcome

Chosen: **opzione 4**, because applica la regola chiesta (il metodo sta nell'astratta XotBase, la sottoclasse non
dichiara) senza cambiare nessuna vista resa, e lascia visibili le eccezioni.

- Un trait `Modules\Xot\Filament\Traits\GetViewByClass` con `getView(): string`: la `$view` dichiarata se esiste, altrimenti
  il nome ricavato da `GetViewByClassAction`; se non esiste nemmeno quello l'eccezione dell'Action arriva a chi chiama.
  Lo usano dodici astratte che non ricavavano la vista (la tredicesima, `XotBaseResourcePage`, ha `HasConventionalView`: due trait con `getView()` sono un fatal) (non `XotBaseColumnGroup`: il `ColumnGroup` di Filament non e' un `ViewComponent`, non ha `getView()`; la `$view` di `DummyActionsColumn` e' una proprieta' morta). `@see` all'Action e all'ADR 0050.
- **Ondata 1 (Xot, fatta)**: trait, dodici astratte, test Pest `ResolvesViewByClassTest` (le quattro regole di precedenza e l'elenco delle astratte che usano il trait).
- **Ondata 2**: rimozione delle 59 dichiarazioni identiche, un modulo alla volta (Trade, UI, User, Notify, Job, Cms, Lang,
  Media, Activity, AI, Xot), ciascuna verificata prima (`ricavata === dichiarata`) e dopo (la vista resa e' la stessa).
- **Ondata 3**: le circa 55 eccezioni ricevono `@see`; dove la vista e' solo di una pagina e sta fuori convenzione si valuta
  lo spostamento (opzione 2) modulo per modulo.
- **Ondata 4**: test di guardia con soglia che scende (ADR 0020): nessuna dichiarazione nuova di `$view` in una classe
  la cui base la ricava, tranne l'elenco delle eccezioni con `@see`.
- **Non in questa story**: `XotBaseField::getView()` e `XotBaseViewColumn::setUp()` (restano come sono: ignorano `$view`,
  difetto noto e annotato), la seconda `GetViewByClassAction`.

### Consequences

- Good, perche' 59 righe spariscono e la regola «la vista si ricava dalla classe» vale davvero dove vale.
- Good, perche' le sottoclassi di colonne, entry, radio e date picker non devono piu' ricordarsi di dichiarare la vista.
- Bad, perche' togliere la dichiarazione sposta la responsabilita' sul nome della classe: rinominare la classe rinomina la
  vista attesa; il test di guardia lo segnala, ma serve il rename del blade.
- Bad, perche' le 55 eccezioni restano fino alle ondate 3-4: il debito e' dichiarato, non pagato.

### Confirmation

- Misura (da `laravel/`, le virgolette sono obbligatorie in zsh):
  `grep -rnE '^\s*(public |protected |private )?(static )?(string|\?string)\s+\$view\b' Modules/*/app --include='*.php' | awk -F/ '{print $2}' | sort | uniq -c | sort -rn`
  (132 il 2026-12-09, fra cui alcuni parametri di funzione, non proprieta'; il conteggio per classe e' nello script di audit
  citato nella story).
- Prima di togliere una dichiarazione: `getView()` su un'istanza della classe prima e dopo deve dare la stessa vista (si confronta
  la vista effettiva, non la stringa dichiarata) e la classe deve essere una foglia: una `$view` valida ereditata da un padre
  vince sulla convenzione, quindi non si tocca nelle astratte ne' nelle classi con derivati (`BaseSettingPage` e le sue 13
  SettingPage, `ListLogActivities`); dopo: il test della classe passa.
- Pest: `Modules/Xot/tests/Unit/Filament/ResolvesViewByClassTest.php` (sottoclassi di prova, Action simulata con un mock); Pest dei moduli toccati.
- PHPStan `level: max` sul modulo, senza `ignoreErrors`.

## Acceptance Criteria

- [x] Issue module_xot_fila5#157, story 0189 (era 0187, vedi Esito) e ADR Xot 0050 (fuso nell'ADR del remoto) scritti e indicizzati.
- [x] Ondata 1: trait e dodici astratte, con test (20 verdi con l'Action test, PHPStan max pulito).
- [ ] Ondata 2: le 59 dichiarazioni identiche tolte, modulo per modulo, nessuna vista cambiata.
- [ ] Eccezioni documentate con `@see` (ondata 3).
- [ ] Test di guardia con soglia (ondata 4).
- [ ] PHPStan max, Pint, Pest dei moduli toccati verdi; commit per modulo con `Refs laraxot/module_xot_fila5#157`.

## Esito

Ondata 0 (analisi, issue, story, ADR) e ondata 1 (trait e dodici astratte) fatte il 2026-12-09. Nota emersa dal controllo:
in Filament 4/5 un `TextColumn` senza `$view` lancia lo stesso `LogicException` anche senza il trait, perche' le colonne
si rendono con `toEmbeddedHtml()`: per colonne ed entry `$view` conta solo se la classe passa da `render()`/`getView()`.
Divisione con un altro agente (d7): io basi, trait, ADR e test di guardia; lui la rimozione meccanica delle dichiarazioni
identiche nei moduli e le nove dichiarazioni verso viste inesistenti. Un altro agente sta intervenendo sulle pagine del cluster Portfolios di
Trade con la stessa richiesta: quei file (`Modules/Trade/app/Filament/Clusters/**`) restano fuori da questa story finche' non
si coordina; il resto e' qui.

**Riconciliazione col remoto (2026-12-09, 18:12-18:40).** Il primo `git pull --no-rebase` in Xot ha trovato che un altro progetto
(Ptv) aveva gia' risolto la stessa richiesta: ADR 0050 «view per convenzione» e trait `HasConventionalView` su
`Resources\Pages\XotBasePage` e `XotBaseResourcePage`, piu' tre ADR diversi dai miei (0049 MFA, 0051, 0052) e una story 0187
(`adopt-madr-4`). Conseguenze: (1) il merge ha dato conflitti su `XotBaseLogin` e sugli indici, e per qualche minuto il pannello
ha risposto 500; (2) `XotBaseResourcePage` usava i due trait insieme (fatal da collisione di `getView()`): tolto il mio;
(3) il mio ADR 0050 e' stato fuso nel loro (sezione «Estensione alle altre basi XotBase») e la mia ADR sulle `const` e' diventata
la 0053; (4) questa story, nata 0187, e' la 0189 per non duplicare il numero (i commit dei moduli del 2026-12-09 la citano come
«story 0187»). Le due precedenze (convenzione prima per le pagine Resource, `$view` esplicita prima per le altre basi) restano
distinte, e l'ADR lo dice. Lezione: prima di numerare un ADR o una story in Xot, fare `git fetch laraxot` e guardare
`git ls-tree --name-only laraxot/dev docs/adr`: Xot e' un repo condiviso da piu' progetti fila5.

**Rimozione nei moduli (d7, 2026-12-09):** da 122 file con `protected string $view =` a 60, 63 file toccati, prova `getView()` prima/dopo.


### Esito 2026-12-09 sera — zero dichiarazioni fuori dalle basi

- `GetViewByClassAction::executeInHierarchy()` (classe, poi genitori `Modules\*` non `XotBase*`) usata da `XotBasePage`,
  `XotBaseWidget`, `XotBaseInfolistWidget` e dal trait `GetViewByClass`; test in `GetViewByClassActionTest`.
- In `Modules/*/app` restano 2 dichiarazioni, le due basi (`XotBaseWidget`, `XotBasePage`); guard test aggiornato.
  Blade spostati nel percorso convenzionale (Trade 11, Job 2, UI 2, User 5, Media 1, Xot 1; md5 identico), blade sottili
  con `@include` per le viste condivise (Notify 10, Cms 2), `VideoEntry` su `XotBaseEntry`, 2 stub vuoti cancellati.
- Regressioni trovate dalla foto di `getView()` e riparate: `$cluster` di `PortfolioPage`, `XotBaseWidget::$view` (login 500),
  stub `setting.blade.php`, `SendTelegram`. Dettaglio nell'addendum dell'ADR 0050.
- Resta: [story 0190](0218-una-sola-regola-di-nome-della-vista.story.md).
