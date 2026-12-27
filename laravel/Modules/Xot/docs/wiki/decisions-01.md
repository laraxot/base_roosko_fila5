# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0000-template.md`

---
# MADR 4.0.0 (https://adr.github.io/madr/) — metadati opzionali secondo MADR; `qmd` obbligatorio nel progetto.
status: "proposed" # "proposed | rejected | accepted | deprecated | superseded by ADR-NNNN"
date: YYYY-MM-DD # data dell'ultimo aggiornamento della decisione
decision-makers: # chi decide
consulted: # chi viene consultato (dialogo a due vie)
informed: # chi viene solo informato (una via)
qmd: "ADR template MADR 4.0.0 NNNN-slug context considered options decision outcome confirmation"
---

<!-- File: docs/adr/NNNN-titolo-con-trattini.md (4 cifre, prossimo numero libero del pacchetto owner).
     Formato: MADR 4.0.0 — ADR Xot 0049. Intestazioni e formule fisse in inglese
     (Chosen option / Good, because / Bad, because), testo libero in italiano.
     Obbligatorie: titolo, Context and Problem Statement, Considered Options, Decision Outcome.
     Nel progetto sono attese anche Decision Drivers, Consequences e Confirmation (gate Pest).
     Un ADR = una decisione. Si scrive solo se la decisione è difficile da invertire,
     sorprendente o frutto di un trade-off reale. Elenchi con `*` (MADR ADR-0011).
     Gate: Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php -->

# {titolo breve: il problema risolto e la soluzione scelta}

## Context and Problem Statement

{2-3 frasi o una breve storia; chiudi con la domanda a cui la decisione risponde. Rendi esplicito il perimetro (moduli, classi, componenti) e linka issue/story.}

<!-- This is an optional element. Feel free to remove. -->
## Decision Drivers

* {driver 1: qualità desiderata, vincolo, forza in gioco}
* {driver 2}
* … <!-- numbers of drivers can vary -->

## Considered Options

* {titolo opzione 1}
* {titolo opzione 2}
* {titolo opzione 3}
* … <!-- numbers of options can vary -->

## Decision Outcome

Chosen option: "{titolo opzione 1}", because {giustificazione: unica che soddisfa il driver k.o. | risolve la forza X | migliore nel confronto sotto}.

<!-- This is an optional element. Feel free to remove. -->
### Consequences

* Good, because {conseguenza positiva}
* Bad, because {conseguenza negativa}
* … <!-- numbers of consequences can vary -->

<!-- This is an optional element. Feel free to remove. -->
### Confirmation

{Come si verifica il rispetto della decisione: test Pest/arch (fitness function), PHPStan, voce di review. Indicare il file del test.}

<!-- This is an optional element. Feel free to remove. -->
## Pros and Cons of the Options

### {titolo opzione 1}

{esempio | descrizione | link}

* Good, because {argomento a}
* Neutral, because {argomento b}
* Bad, because {argomento c}
* …

### {titolo altra opzione}

{esempio | descrizione | link}

* Good, because {argomento a}
* Neutral, because {argomento b}
* Bad, because {argomento c}
* …

<!-- This is an optional element. Feel free to remove. -->
## More Information

{Evidenze aggiuntive, accordo del team, quando/come rivedere la decisione, link ad altri ADR (es. "supersedes ADR-NNNN"), story BMAD e issue.}


---

## Fonte: `docs/adr/0001-actions-over-services.md`

---
title: "ADR — La logica applicativa si scrive come Spatie QueueableAction, non come Service"
type: decision
status: accepted
created: 2025-09-22
updated: 2026-12-02
module: Xot
tags: [adr, actions, queueable-action, services, harness]
decision-makers: [team back office]
issues: []
qmd: "0001 adr actions over services operazioni business queueable action spatie no services rule legacy AI Geo Job get not resolve"
related:
  - ./0016-action-names-get-not-resolve.md
  - ../rules/action-behavioral-contract.md
  - ./0020-architecture-tests-pest-arch.md
---

# ADR: Actions, non Services

## Contesto

Ogni modulo Laraxot ha `app/Actions/` (800 classi nel checkout del 2026-11-24) e la regola di progetto
`no-services-rule` vieta classi `*Service` per la logica applicativa. Restano però Services legacy in produzione:
`Modules/AI/app/Services` (5 classi, tra cui `AIService`), `Modules/Geo/app/Services` (8, tra cui `GeoService` e
`GoogleMapsService`), `Modules/Job/app/Services/ScheduleService.php`. Un agente che aggiunge un'operazione accanto a
quelle esistenti copia la forma del file più vicino: se il vicino è un Service, nasce un Service nuovo.
Che forma ha un'operazione applicativa nuova, sapendo che i Services legacy restano finché qualcuno non li migra?

## Driver della decisione

- Coerenza con la regola di progetto `no-services-rule` e con la forma dominante del codebase (800 classi in
  `app/Actions/`): l'operazione nuova deve essere la forma che l'agente o lo sviluppatore copia più facilmente.
- Un'operazione = un file = un contratto = un group di test: discoverability e verifica mirata.
- I Services legacy restano in produzione: servono confini chiari (non estendere con metodi pubblici nuovi, non
  migrare fuori scope) per non trasformare il debito in modello.
- La stessa operazione deve poter girare sincrona, in coda, da Filament, da console e da Volt senza duplicazione.

## Decisione

- Ogni operazione applicativa nuova è una classe in `Modules/<Modulo>/app/Actions/<Area>/<Verbo><Oggetto>Action.php`
  con `use Spatie\QueueableAction\QueueableAction;` e un solo metodo pubblico `execute(...)`; si invoca con
  `app(XAction::class)->execute(...)` o `->onQueue()->execute(...)`.
- L'Action vive nel modulo del suo dominio, mai in Xot per comodità (`AI/Ollama` → `Modules/AI`).
- Un'Action che scrive dati, chiama servizi esterni o ha effetti collaterali ha il contratto in `docs/contracts/` e
  `@contract` nel docblock ([regola](domain-04.md)).
- I Services legacy elencati sopra **non sono un modello**: si correggono se rotti, non si estendono con metodi pubblici
  nuovi; la loro migrazione ad Actions è una story del modulo owner.

Naming lettura/derivazione: prefisso **`Get*`**, mai **`Resolve*`** — vedi [0016](decisions-01.md).

## Alternative scartate

- **Estendere i Services esistenti** (`GeoService::nuovoMetodo()`): veloce, ma un file con dieci operazioni non ha un
  contratto per operazione né un test mirato, e perpetua la forma che vogliamo eliminare.
- **Job Laravel per ogni operazione**: duplicano le Action (stessa logica, classe diversa); `QueueableAction` dà la coda
  senza seconda classe.
- **Logica nei controller / componenti Livewire**: niente controller nel front office (Folio + Volt), e la logica nelle
  viste non si riusa da Filament, console e code.

## Conseguenze

- Buono: un'operazione = un file = un contratto = un group di test; un agente sa dove cercare e cosa imitare.
- Buono: la stessa Action gira sincrona, in coda, da Filament, da console.
- Cattivo: per un periodo convivono due stili in AI, Geo e Job; chi legge `app/` deve sapere che i Services sono debito.
- Cattivo: molte classi piccole; serve la disciplina del nome (`<Verbo><Oggetto>Action`) per ritrovarle.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Arch/ArchitectureTest.php`: le classi in `Services` sono elencate
  come debito in `Modules/Xot/tests/Arch/debt.php`; una classe `Services` nuova fuori elenco fa fallire la suite.
- In revisione: un metodo pubblico nuovo in un Service legacy si respinge con un rimando a questo ADR.


---

## Fonte: `docs/adr/0002-queueable-actions-over-framework-jobs.md`

---
title: "Le operazioni applicative usano Queueable Actions, non Job duplicati"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
decision-makers: [team Laraxot]
issues: []
qmd: "0002 queueable actions over framework jobs"
---

# Le unità di business usano Spatie Queueable Actions

## Contesto

Nel progetto esistono code Laravel, notifiche accodabili e il modulo Job, ma
la logica di business nuova deve avere un unico ingresso riusabile sia in modo
sincrono sia asincrono. Duplicare la stessa regola in un `Job` e in un
servizio/action crea due punti di manutenzione e rende meno chiara la policy.

## Driver della decisione

- una classe per caso d'uso;
- un metodo pubblico tipizzato `execute()`;
- possibilità di dispatch asincrono senza duplicare il caso d'uso;
- test Pest e contract nel modulo owner;
- separazione fra business logic e infrastruttura di coda.

## Alternative scartate

- creare un `Job` Laravel per ogni caso d'uso e duplicare la logica in un altro entrypoint;
- mettere la logica in `app/Services`;
- usare controller o listener come coordinatori di dominio non riusabili.

## Decisione

Le operazioni di business nuove sono classi in `app/Actions/` che usano
`Spatie\QueueableAction\QueueableAction` e espongono `execute()`.
`ShouldQueue`, notifiche e job infrastrutturali restano leciti quando il loro
contratto è realmente quello di Laravel, ma non devono diventare un secondo
contenitore della stessa logica di dominio.

## Conseguenze

- Buono: lo stesso caso d'uso può essere eseguito o accodato mantenendo un solo contratto.
- Buono: autorizzazione, transazione, audit e test sono visibili nell'Action owner.
- Cattivo: il legacy può ancora contenere Job o Service; non va migrato senza inventario dei caller.

## Conferma

- `Modules/Xot/tests/Unit/Architecture/NoJobsTest.php` fallisce se compare una cartella `Jobs` o un namespace `Jobs` nel codice di produzione di `Modules/*/app`, `Themes/*/app`, `Themes/*/src` e `app`; `Modules/Xot/tests/Unit/Architecture/NoServicesTest.php` fa lo stesso per `Services` (vedi [0001](decisions-01.md));
- nessun test verifica che una Action usi davvero `QueueableAction`: resta una voce di review (proposta: regola Pest arch nel modulo Xot);
- una nuova logica in `app/Services` o un Job che duplica un'Action si respinge in review;
- riferimento operativo: [0001 Actions over Services](decisions-01.md).

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Arch/ArchitectureTest.php`: copre solo la regola sui `Services`
  (vedi [actions-over-services](decisions-01.md)); nessun test automatico vieta un Job che duplica
  un'Action, quindi per i Job la verifica è la revisione.
- Per la revisione, l'elenco dei Job esistenti da confrontare con le Action:
  `rg -l 'implements ShouldQueue' laravel/Modules --glob '*/app/**'`.


---

## Fonte: `docs/adr/0003-pest-as-test-runner.md`

---
title: "Pest e' il formato e il runner dei test applicativi"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-23
decision-makers: [team Laraxot]
issues: []
qmd: "0003 pest as test runner formato"
---

# Pest è il formato e il runner dei test applicativi

## Contesto

Il progetto Laravel è composto da moduli e temi con suite che devono essere
eseguibili dal runner Pest del root. Le classi PHPUnit autonome e i bootstrap
impliciti dei moduli rendono difficile sapere quale `TestCase` e quale
applicazione stiano realmente usando i test.

## Driver della decisione

- sintassi leggibile per comportamento e dataset;
- un runner standard (`vendor/bin/pest`);
- binding esplicito del `TestCase` in ogni file;
- compatibilità con PHPStan e con lo scratch database;
- test collocati nel modulo o tema owner.

## Alternative scartate

- introdurre nuove classi `PHPUnit\Framework\TestCase` come formato principale;
- affidarsi a un `Pest.php` di modulo caricato implicitamente dal runner root;
- collocare nuovi test in `laravel/tests/` indipendentemente dall'owner.

## Decisione

I nuovi test sono file Pest con `test()` o `it()` e, quando serve,
`uses(TestCase::class)` nello stesso file. PHPUnit resta una dipendenza
tecnica interna di Pest e le sue assertion pubbliche possono essere usate
come supporto, ma non si introducono suite PHPUnit autonome.

## Conseguenze

- Buono: il comando e il contesto di esecuzione sono espliciti.
- Buono: i test restano vicino al codice del modulo/tema.
- Cattivo: i test storici non conformi richiedono migrazione separata e non vanno riscritti alla cieca.

## Conferma

- ogni nuovo file di test deve legare esplicitamente il `TestCase` se usa l'applicazione;
- la suite viene lanciata con `vendor/bin/pest` nel contesto `laravel/`;
- riferimenti: [Pest TestCase binding](decisions-01.md) e
  [architecture tests](decisions-01.md).

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php` fallisce se il
  `Pest.php` di un modulo o tema torna a legare un TestCase globale.
- Per il resto la verifica è la revisione: un file di test nuovo scritto come classe PHPUnit autonoma si respinge con
  un rimando a questo ADR.


---

## Fonte: `docs/adr/0004-one-model-one-migration.md`

---
title: "Ogni modello persistente ha una migrazione owner"
type: decision
status: accepted
superseded-partially-by: ./0075-niente-migrazioni-add-update-fix-solo-create-owner.md
created: 2026-11-23
updated: 2026-12-16
decision-makers: [team Laraxot]
issues: []
qmd: "0004 one model migration ogni modello indici ensureIndexes owner myisam 1000 byte bump timestamp"
---

# Ogni modello persistente ha una migrazione owner

## Contesto

In una struttura modulare la tabella deve avere un proprietario riconoscibile.
Più migrazioni `create` o migrazioni sparse in moduli diversi fanno divergere
schema, modello e connessione; il problema emerge spesso solo su un database
nuovo o nello scratch test.

## Driver della decisione

- ownership esplicita del modello e della tabella;
- una sola fonte per la creazione dello schema;
- migrazioni additive e ri-eseguibili secondo le regole del progetto;
- risoluzione automatica del modello tramite `XotBaseMigration` quando possibile;
- audit statico semplice e ripetibile.

## Alternative scartate

- una migrazione `create` per ogni modulo che usa il modello;
- una migrazione monolitica per più modelli non appartenenti allo stesso aggregate;
- correggere lo schema direttamente nel database senza una migrazione owner.

## Decisione

Per ogni modello Eloquent persistente nuovo si crea una migrazione owner nel
modulo che possiede il modello: una sola migrazione di creazione per quel modello. Le modifiche
successive non creano file `add_/update_/fix_`: spostano la create a un timestamp nuovo (ADR 0075).
Il nome segue `YYYY_MM_DD_HHMMSS_create_<modello_plurale>_table.php` per la
creazione canonical (il timestamp serve al ledger Laravel, non al nome ADR), la
cartella canonica è `database/migrations/` minuscola e la migrazione usa
`XotBaseMigration` quando il contratto del modulo lo richiede.

## Evoluzione dello schema e indici (2026-12-16)

La frase «successive migrazioni additive» della decisione sopra va letta in modo stretto: l'evoluzione
dello schema di un modello sta **dentro** la sua migrazione `create_*`, nel blocco `tableUpdate()` con
guardie `hasColumn()`, e il file si rinomina con un timestamp nuovo perche' Laravel lo riesegua. Niente
`add_*`, `update_*`, `fix_*`: registrano nel ledger `migrations` nomi da cui `XotBaseMigration` non
ricava il modello.

Gli indici seguono la stessa regola. Si dichiarano nella migrazione owner con
`$this->ensureIndexes([$this->getTable() => [...]])`: la tabella viene dal modello, l'indice gia'
presente (anche con altro nome sulle stesse colonne) viene saltato, niente `down()`. Una migrazione che
aggiunge indici a piu' modelli insieme e' vietata: e' la «migrazione monolitica per piu' modelli» delle
alternative scartate.

Caso sorgente: `Modules/User/database/migrations/2026_11_04_220000_add_query_supporting_indexes.php`
toccava `authentication_logs`, `socialite_users` e `role_has_permission`. In produzione e' fallita a
meta' (indici di `authentication_logs` creati, poi errore 1071), lasciando lo schema in uno stato non
descritto da nessun file. Gli indici ora stanno in `2026_12_16_130000_create_authentication_logs_table.php`,
`2026_11_12_120002_create_socialite_users_table.php` e
`2026_12_16_130001_create_role_has_permission_table.php`; story:
[user-indici-nelle-migrazioni-owner](../../../User/docs/wiki/reference/raccolta-storie-e-requisiti.md#0329-user-indici-nelle-migrazioni-owner-story-1157245cbe).

Limite pratico: le tabelle legacy sulla connection `user` sono MyISAM utf8mb4, chiave massima 1000 byte.
Due `varchar(191)` in un indice composto valgono 1528 byte e MySQL rifiuta l'indice (errore 1071).
Prima di un indice composto su stringhe controllare engine e lunghezze; cambiare engine e' una decisione
dell'utente, non della migrazione.

## Conseguenze

- Buono: ownership, connessione e schema sono rintracciabili.
- Buono: i test possono verificare una sola migrazione owner per tabella.
- Cattivo: il legacy può contenere doppioni o modelli senza tabella; si corregge con audit e migrazioni forward-only, mai con cancellazioni distruttive automatiche.

## Conferma

- `Modules/Fixcity/tests/Unit/MigrationConventionsTest.php` verifica soltanto che `ticket_subscribers` abbia una sola migrazione owner con la forma attesa; la regola generale «un modello, una migrazione» non ha oggi un test (proposta: un test di architettura nel modulo Xot che confronta modelli e migrazioni);
- prima di una migrazione si controllano modello, tabella, connessione e caller;
- riferimenti: migration filename rule (riferimento non presente in questo checkout),
  [one migration per model](../../../../../docs/ai-agents/rules/one-migration-per-model.md)
  e [XotBaseMigration](../../app/Database/Migrations/XotBaseMigration.php).

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/XotMigrationUuidModelClassCoverageTest.php` copre la
  risoluzione del modello da parte di `XotBaseMigration` (`Modules/Xot/app/Database/Migrations/XotBaseMigration.php`).
- Non esiste un test generale che verifichi nome e unicità delle migrazioni di creazione per modello: la verifica è la
  revisione con `rg --files laravel/Modules -g '*create_<tabella>_table.php'`.
- `cd laravel && vendor/bin/pest Modules/User/tests/Unit/Database/IndexesLiveInOwnerMigrationTest.php` copre il
  caso degli indici nel modulo User: una sola `create_*` per i tre modelli e ogni `ensureIndexes()` sulla propria
  tabella.


---

## Fonte: `docs/adr/0005-owner-local-documentation.md`

---
title: "Le decisioni vivono nella documentazione dell'owner"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
decision-makers: [team Laraxot]
issues: []
qmd: "0005 owner local decisioni vivono nella"
---

# Le decisioni vivono nella documentazione dell'owner

## Contesto

Moduli e temi sono pacchetti autonomi e possono essere sincronizzati
indipendentemente. Un ADR o un manuale scritto in una cartella globale perde il
rapporto con il codice che deve rispettarlo e può essere sovrascritto da un
mirror.

## Driver della decisione

- ownership chiara;
- documentazione recuperabile insieme al pacchetto;
- aggiornamento coordinato con codice, test e contratti;
- niente duplicazione fra root, moduli e temi.

## Alternative scartate

- conservare le decisioni soltanto in `bmad-output/`;
- mettere un unico manuale globale al posto dei manuali owner;
- copiare lo stesso ADR in ogni modulo senza adattarlo al codice reale.

## Decisione

Ogni modulo e tema mantiene `docs/adr/`, `docs/contracts/`, `docs/stories/`
e i manuali operativi pertinenti. Un ADR descrive una decisione del proprio
owner; le regole condivise vengono referenziate da Xot e applicate localmente
solo quando sono dimostrate dal codice e dai test.

## Conseguenze

- Buono: una modifica al pacchetto porta con sé il perché e il contratto.
- Buono: i link owner riducono la documentazione generica e obsoleta.
- Cattivo: una decisione trasversale richiede aggiornare più owner, senza duplicarne il testo integralmente.

## Conferma

- `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` verifica cartelle, README e ADR sostanziali per ogni modulo e tema;
- i nuovi documenti usano nomi senza date o timestamp;
- il lavoro BMAD resta nella story del modulo/tema owner.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` fallisce se un modulo
  o tema non ha `docs/adr/` e `docs/contracts/` con README, se un ADR ha una data nel nome (i numeri `NNNN-` sono ammessi, ADR 0040), se manca una sezione, o
  se un README non elenca un file della propria cartella; verifica anche che ogni pacchetto abbia almeno un ADR
  sostanziale (`Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`).
- Il fatto che una decisione stia nel pacchetto giusto, e non in una cartella globale, lo controlla la revisione.


---

## Fonte: `docs/adr/0006-xot-base-extension-points.md`

---
title: "I moduli estendono i punti base Xot del framework"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
decision-makers: [team Laraxot]
issues: []
qmd: "0006 xot base extension points moduli"
---

# I moduli estendono i punti base Xot del framework

## Contesto

Xot centralizza i punti di estensione condivisi: modelli, migrazioni, provider,
risorse e pagine Filament. Se un verticale estende direttamente le classi del
framework, perde le convenzioni comuni e crea varianti che gli altri moduli non
possono correggere in modo uniforme.

## Driver della decisione

- comportamento comune aggiornabile in un solo modulo;
- confini chiari fra infrastruttura Xot e dominio verticale;
- compatibilita' con Filament, Folio e il bootstrap modulare;
- controlli architetturali verificabili senza test applicativi fragili.

## Alternative scartate

- estendere direttamente `Model`, `Migration`, `ServiceProvider` o le classi
  Filament in ogni modulo;
- copiare le basi Xot in ciascun verticale;
- usare trait locali come sostituto di una gerarchia condivisa.

## Decisione

Il codice nuovo dei moduli usa le basi Xot aderenti al proprio ruolo, ad esempio
`XotBaseModel`, `XotBaseMigration`, `XotBaseServiceProvider`,
`XotBaseResource` e le basi di pagina/widget. Un'eccezione e' lecita solo quando
il contratto del framework richiede una classe concreta diversa e deve essere
motivata nel documento dell'owner.

## Conseguenze

- Buono: una convenzione infrastrutturale e' applicata in modo uniforme.
- Buono: gli audit possono individuare una violazione con un controllo statico.
- Cattivo: le basi Xot diventano una dipendenza architetturale forte e devono
  mantenere compatibilita' con tutti i moduli.

## Conferma

- `Modules/Xot/tests/Arch/ArchitectureTest.php` (da `laravel/`: `vendor/bin/pest --testsuite=Arch`) impone, per le otto famiglie Filament elencate in `XOTBASE_FAMILIES` (righe 29-38: Resource, tre Pages, RelationManager, tre Widget), l'estensione tramite la base `XotBase*`; il debito dichiarato sta in `Modules/*/tests/Arch/debt.php`; le altre famiglie (per esempio `Page`, `Action`, migrazioni) non hanno una regola;
- la code review controlla la classe base prima del comportamento della classe;
- Xot architecture (riferimento non presente in questo checkout) documenta la gerarchia verificata.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Arch/ArchitectureTest.php` fallisce se una classe fuori da
  `ARCH_DEBT` (`Modules/Xot/tests/Arch/debt.php`) estende direttamente una delle otto famiglie Filament elencate in
  `XOTBASE_FAMILIES` invece della base Xot corrispondente.
- Le basi non Filament (`XotBaseModel`, `XotBaseMigration`, `XotBaseServiceProvider`) non hanno una regola
  architetturale: la verifica è la revisione della classe base prima del comportamento della classe.


---

## Fonte: `docs/adr/0007-module-local-pest-testcase-binding.md`

---
title: "Il TestCase Pest si lega nel file di test che lo usa"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
decision-makers: [team Laraxot]
issues: []
qmd: "0007 local pest testcase binding lega"
---

# Il TestCase Pest si lega nel file di test che lo usa

## Contesto

Il runner root non carica automaticamente il `Pest.php` del modulo, mentre il
runner locale puo' caricarlo. Un binding globale per cartella quindi produce
test che funzionano in un contesto e falliscono o ricevono un doppio binding
nell'altro.

## Driver della decisione

- stesso risultato con runner root e runner di modulo;
- bootstrap applicativo esplicito e leggibile;
- isolamento fra moduli e temi;
- diagnosi PHPStan piu' affidabile sui metodi del TestCase.

## Alternative scartate

- `uses(TestCase::class)->in(...)` nel `Pest.php` del modulo;
- binding di tutti i moduli da `laravel/tests/Pest.php`;
- test che dipendono implicitamente da un bootstrap non visibile nel file.

## Decisione

Ogni file Pest che usa l'applicazione o helper del proprio `TestCase` dichiara
nel file `uses(Modules\\<M>\\Tests\\TestCase::class)`. Il `Pest.php` del modulo
contiene solo helper ed estensioni condivise; non registra un `TestCase` per
cartella.

## Conseguenze

- Buono: il contesto di ogni test e' locale e riproducibile.
- Buono: i test possono essere eseguiti dal root senza dipendenze implicite.
- Cattivo: molti file devono dichiarare una riga aggiuntiva; e' un costo
  intenzionale in cambio della prevedibilita'.

## Conferma

- [`0034-pest-testcase-binding-per-file.md`](decisions-01.md) (superseded da questo ADR) conserva le misure del 2026-11-19 come evidenza storica;
- `Modules/Xot/tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php` (riga 22: «keeps the TestCase binding out of every module and theme Pest.php») impedisce il ritorno al binding
  globale;
- un test applicativo senza `uses(...)` viene corretto prima del merge.

## Verifica

`cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php` fallisce se un
`Pest.php` di modulo o tema torna a legare un TestCase (`Modules/Xot/tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php`).


---

## Fonte: `docs/adr/0008-filament-widgets-over-standalone-livewire.md`

---
title: "ADR 0008 — No standalone Livewire, usa Filament widget"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
qmd: "0008 filament widgets over standalone livewire"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/ADR-0008"
---

# ADR 0008: No standalone Livewire, usa Filament widget

## Contesto

Il progetto usa Filament 5 come pannello amministrativo e come sistema di componenti UI. Livewire è una dipendenza di Filament, ma l'uso di componenti Livewire standalone (senza passare per Filament) introduce complessità:

- Due sistemi di componenti paralleli da mantenere
- Duplicazione della logica di validazione e autorizzazione
- Difficoltà nel testare componenti Livewire isolati (richiedono LivewireTestCase)
- Incoerenza nello stile e nei pattern del codice

## Decisione

**Non si usano componenti Livewire standalone.** Tutti i componenti UI interattivi devono essere implementati come:

1. **Filament Widget** — per componenti riutilizzabili (dashboard, statistiche, form)
2. **Filament Resource** — per CRUD e tabelle
3. **Filament Page** — per pagine standalone
4. **Blade + Alpine.js** — per logica frontend semplice senza backend PHP

## Driver della decisione

- I widget devono appartenere al pannello che li espone.
- Il modulo Xot deve riusare i punti di estensione Filament invece di creare superfici Livewire parallele.

## Alternative scartate

- Creare componenti Livewire standalone per ogni interazione: duplica stato,
  lifecycle e autorizzazione già forniti da Filament.
- Usare Blade e JavaScript ad hoc come superficie primaria: rompe l'integrazione
  con gli schemi Filament e rende più difficile il test.
- Duplicazione dello stesso widget in più moduli.

## Conseguenze

### Positive
- Un solo sistema di componenti da mantenere
- Coerenza stilistica e funzionale
- Testing semplificato tramite FilamentTestCase
- Supporto per temi, plugin e configurazioni centralizzate

### Negative
- Per componenti molto specifici, Filament può sembrare sovra-strutturato
- La curva di apprendimento di Filament è più ripida rispetto a Livewire puro

## Esempio di codice

### Errato (Livewire standalone)
```php
// app/Livewire/Stats.php
class Stats extends Component
{
    public function render()
    {
        return view('livewire.stats');
    }
}
```

### Corretto (Filament Widget)
```php
// Modules/Fixcity/app/Filament/Widgets/StatsWidget.php
class StatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    public function mount(): void
    {
        $this->data = $this->loadStats();
    }
}
```

## Quando NON si applica

- Componenti legacy già esistenti: si possono mantenere finché non vengono refactorizzati
- Librerie esterne che dipendono da Livewire: si integrano tramite wrapper Filament

## Cross-link

- Wiki: no-standalone-livewire-classes (riferimento non presente in questo checkout)
- [Filament 5 Docs](https://filamentphp.com/docs/5.x)
- [Laravel Livewire Docs](https://livewire.laravel.com/docs) (per riferimento)

## Conferma

Conferma parziale: `Modules/Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php` (da `laravel/`: `vendor/bin/pest Modules/Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php`) fallisce se ricompare una cartella `Modules/*/app/Http/Livewire`. Non prova che i widget siano Filament né che non esistano componenti Livewire altrove: per questo resta una voce di review (una classe `Livewire\Component` nuova in un modulo si respinge con un rimando a questo ADR). Il test c'è ma non è eseguito in questa passata.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php`: guardia che asserisce
  l'assenza di `Modules/*/app/Http/Livewire` (`Modules/Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php`). Finché
  il debito legacy sopra non è ritirato, quell'assenza non è vera nel checkout: la guardia e il debito vanno
  riconciliati dalla story di migrazione, non ignorati.
- `cd laravel && vendor/bin/pest Modules/User/tests/Unit/Filament/Widgets/Auth/AuthSchemaDelegationContractTest.php`:
  esempio di Widget Filament con schema delegato al posto di un componente Livewire autonomo
  (`Modules/User/tests/Unit/Filament/Widgets/Auth/AuthSchemaDelegationContractTest.php`).


---

## Fonte: `docs/adr/0009-laravel-bootstrap-provider-registry.md`

---
title: "ADR 0009 — Bootstrap Laravel 13 minimale e discovery dei moduli"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
qmd: "0009 laravel bootstrap provider registry minimale"
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/ADR-0009"
---

# ADR 0009: Bootstrap Laravel 13 minimale e discovery dei moduli

## Contesto

Laravel 13 introduce il service provider auto-discovery: non è più necessario elencare manualmente tutti i provider del framework in `bootstrap/providers.php`. I provider dei moduli nwidart vengono scoperti automaticamente tramite composer.json (`extra.laravel.providers`) e lo script `post-autoload-dump` che esegue `package:discover`.

Il file `bootstrap/providers.php` precedente elencava manualmente tutti i provider Illuminate (Auth, Cache, Session, ecc.) più i provider dei moduli. Questo è ridondante e fonte di errori.

## Decisione

**`bootstrap/providers.php` contiene solo `AppServiceProvider::class`.** I provider dei moduli sono scoperti automaticamente da Laravel 13. L'application provider registra esplicitamente `App\Providers\Filament\AdminPanelProvider`, che appartiene all'app e non a un package Composer. `VoltServiceProvider` resta disponibile nel codice ma non è registrato perché non monta servizi.

I provider dei moduli sono registrati nei rispettivi `composer.json` tramite la chiave `extra.laravel.providers` e scoperti dal comando `package:discover`.

## Driver della decisione

- Il bootstrap dei provider deve avere un registro unico leggibile da Laravel.
- Un provider non deve essere registrato sia nel bootstrap sia dall'application provider.

## Alternative scartate

- Elencare manualmente tutti i provider Laravel nel bootstrap: è responsabilità
  del framework e crea una copia divergente del template ufficiale.
- Elencare ogni provider di modulo nel root: introduce coupling e impedisce al
  progetto di caricare i moduli tramite discovery.
- Registrare direttamente i provider dev: fallisce con `composer install --no-dev`.
- Registrare `AdminPanelProvider` direttamente nel registro bootstrap insieme ai package provider.

## Conseguenze

### Positive
- Meno manutenzione: non serve aggiornare il file quando Laravel aggiunge nuovi provider
- Allineamento con il comportamento standard di Laravel 13
- Riduzione della superficie di errore

### Negative
- I provider dei moduli devono essere correttamente registrati nel composer.json
- Il deploy deve eseguire `composer install` (o `composer dump-autoload`) per far funzionare la discovery
- Il provider Filament applicativo deve restare registrato da `AppServiceProvider::register()`.

## Stato attuale

Misurato il 2026-11-26 leggendo i file (Pest e Artisan non eseguiti). Vale per il checkout FixCity; Xot è condiviso con altri progetti ospiti, dove `bootstrap/providers.php` e `app/Providers` possono essere diversi.

- Vero: `laravel/bootstrap/providers.php` contiene solo `AppServiceProvider::class` (righe 5-7); `Modules/Xot/tests/Unit/Bootstrap/FolioProviderNotRegisteredTest.php` impone che non contenga `FolioServiceProvider`.
- Non vero: `App\Providers\AppServiceProvider::register()` non registra `App\Providers\Filament\AdminPanelProvider`; registra solo `CacheServiceProvider` (riga 44) e `LaravelModulesServiceProvider` (riga 48), dopo `registerRuntimeNamespaces()` (riga 38). Un `rg` su `app/`, `bootstrap/`, `config/`, `routes/` e `composer.json` non trova nessun riferimento a `App\Providers\Filament\AdminPanelProvider` (la classe esiste, `app/Providers/Filament/AdminPanelProvider.php`, e estende `XotBaseMainPanelProvider`); il pannello arriva da `Modules\Xot\Providers\Filament\AdminPanelProvider`, dichiarato in `Modules/Xot/composer.json` (righe 146-147, `extra.laravel.providers`). Come l'`AdminPanelProvider` dell'app venga caricato, se lo è, non è stato accertato.
- Da sapere: `laravel/config/app.php` elenca `VoltServiceProvider` e `FolioServiceProvider` del vendor (righe 216-217) nell'array `providers`: il registro bootstrap non è l'unico posto in cui si registrano provider.

## Verifica

```bash
# Verifica che i provider siano scoperti
php artisan package:discover --ansi
php artisan about --only=providers
php artisan --version
```

Quando cambia il registro dei provider o un `RouteServiceProvider`, la cache
delle rotte deve essere rigenerata: in sviluppo `php artisan route:clear`, in
deploy `route:trans:cache`. Una cache vecchia può lasciare fuori le rotte API
del modulo e trasformare una richiesta PNG in una pagina HTML 404, causando
anche l'errore MIME del browser.

## Cross-link

- [Laravel 13.x bootstrap/providers.php](https://github.com/laravel/laravel/blob/13.x/bootstrap/providers.php)
- [Laravel Package Discovery](https://laravel.com/docs/13.x/packages#package-discovery)
- [nwidart/laravel-modules](https://github.com/nWidart/laravel-modules)

## Conferma

La decisione è confermata dal registro provider corrente e dai test di bootstrap del modulo Xot.


---

## Fonte: `docs/adr/0010-no-ticket-logic-in-page-slug-middleware.md`

---
title: "ADR 0010 — Ticket logic rimossa da PageSlugMiddleware"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
issues:
  - "https://github.com/laraxot/module_fixcity_fila5/issues/ADR-0010"
qmd: "0010 no ticket logic page slug"
---

# ADR 0010: Ticket logic rimossa da PageSlugMiddleware

## Contesto

Il middleware `PageSlugMiddleware` nel modulo `Cms` conteneva logica per gestire i reindirizzamenti dei ticket (es. `/ticket/{code}` → `/segnalazione/{code}`). Questo creava un accoppiamento indebito:

- `Cms` dipendeva da `Fixcity` (model `Ticket`, enum status)
- Il middleware diventava un "god object" che gestiva più domini
- Cambiamenti al dominio Ticket richiedevano modifiche al middleware CMS

## Decisione

**Il middleware `PageSlugMiddleware` del modulo `Cms` NON deve contenere logica specifica del dominio Ticket.**

La risoluzione delle pagine Folio si affida a:
1. Blocchi CMS JSON in `config/local/fixcity/database/content/pages/`
2. Route namespaziate con `name()` in inglese
3. Middleware dedicati per logiche di dominio specifiche

Il reindirizzamento `/ticket/{code}` → `/segnalazione/{code}` è gestito da `RedirectTicketTrackCodeMiddleware` nel modulo `Fixcity`.

## Driver della decisione

- il middleware CMS resta responsabile della sola risoluzione delle pagine;
- la logica di dominio dei ticket appartiene al suo modulo owner;
- la dipendenza Cms verso Fixcity va eliminata, non spostata.

## Alternative scartate

- Mantenere la logica ticket in Cms: viola la separazione dei domini
- Aggiungere un service provider CMS per i ticket: crea circular dependency
- Usare eventi per notificare i reindirizzamenti: over-engineering per un caso semplice

## Conseguenze

### Positive
- Separazione chiara: `Cms` = gestione pagine, `Fixcity` = logica ticket
- `PageSlugMiddleware` torna a essere un middleware generico per pagine Folio
- Cambiamenti al dominio Ticket non richiedono toccare Cms

### Negative
- Bisogna ricordarsi di aggiungere `RedirectTicketTrackCodeMiddleware` all'allowlist `cms.config.page_middleware_allowlist` (lo fa `FixcityServiceProvider`)
- Due middleware per gestire un flusso simile (ma domini diversi)

## Conferma

Nessun test dedicato prova l'assenza della logica ticket nel middleware; la conferma è un comando, eseguibile da `laravel/`, che deve restare senza output:

```bash
rg -n -i 'ticket|fixcity' Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php
rg -n 'Modules.Fixcity' Modules/Cms/app --glob '*.php'
```

Il 2026-11-26 entrambi i comandi non danno nessuna corrispondenza (codice di uscita 1): il middleware CMS non nomina né i ticket né Fixcity e nessun file di `Modules/Cms/app` usa il namespace `Modules\Fixcity`. Il reindirizzamento vive in `Modules/Fixcity/app/Http/Middleware/RedirectTicketTrackCodeMiddleware.php`, che `FixcityServiceProvider` aggiunge a `cms.config.page_middleware_allowlist` (righe 58-61 di `Modules/Fixcity/app/Providers/FixcityServiceProvider.php`). Proposta: trasformare i due comandi in un test di architettura nel modulo Cms.

Il file `00010-no-ticket-logic-in-page-slug-middleware.md` è superseded da questo.

## Cross-link

- `laravel/Modules/Cms/app/Http/Middleware/PageSlugMiddleware.php` — middleware pulito
- `laravel/Modules/Fixcity/app/Http/Middleware/RedirectTicketTrackCodeMiddleware.php` — middleware dedicato ticket
- Wiki: folio-page-shell-no-props-extends (riferimento non presente in questo checkout)

---

## Fonte: `docs/adr/0011-contract-docblock-reference.md`

---
title: "ADR 0011 — @contract docblock reference su Actions"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-24
issues:
  - "https://github.com/laraxot/module_xot_fila5/issues/ADR-0011"
qmd: "0011 contract docblock reference actions"
---

# ADR 0011: @contract docblock reference su Actions

## Contesto

Le `Actions` in `Modules/*/app/Actions/` sono classi che contengono logica applicativa da invocare (execute). Molte Action scrivono dati o chiamano servizi esterni, ma mancava una convenzione documentale per riferirsi al contratto comportamentale.

## Decisione

**Ogni Action che scrive dati o chiama servizi esterni deve includere un docblock `@contract` che fa riferimento al file del contratto comportamentale.**

Il docblock segue questo pattern:
```php
/**
 * @see docs/contracts/{nome-action}.md
 * @contract docs/contracts/{nome-action}.md
 */
class SaveTicketAction
```

Se l'Action non scrive dati né chiama servizi esterni, non è necessaria la reference `@contract`.

## Driver della decisione

- il contratto deve essere trovabile dal codice senza duplicare la specifica nel docblock;
- un controllo statico deve poter verificare esistenza e collegamento del file;
- `@see` serve agli IDE, `@contract` è il marker per harness e agenti (vedi [standard di authoring](contracts-01.md)).

## Alternative scartate

- Aggiungere `@contract` a tutte le Action: over-engineering per Action che sono solo wrapper
- Creare un contratto formale per ogni Action: introduce boilerplate inutile
- Documentare inline solo: non riutilizzabile e perdibile nei refactoring

## Conseguenze

### Positive
- Documentazione automatica: `@contract` punta a file markdown viventi
- Caccia all'ignorato: action senza `@contract` viene segnalata dai test
- Coerenza con il pattern `Actions over Services` di questo progetto

### Negative
- Richiede la creazione o la verifica di file `docs/contracts/{NomeAction}.md`
- Alcune Action esistenti dovranno essere aggiornate con la nuova convenzione

## Conferma

`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php` cerca `@contract docs/contracts/<file>.md` nel docblock di ogni Action che ha un contratto. Stato misurato il 2026-11-24: in `Modules/Xot/app/Actions` nessuna delle 238 Action contiene il marker `@contract` (`rg -c "@contract" app/Actions` vuoto): il test non fallisce perché Xot non ha contratti di Action, quindi la regola è oggi non applicata in Xot ed è debito dichiarato (vedi «Backlog contract» in contracts/index.md).

Il file `00011-contract-docblock-reference.md` è superseded da questo.

## Cross-link

- `laravel/Modules/*/app/Actions/*.php` — tutte le Action del progetto
- `docs/contracts/` — directory dei contratti comportamentali
- `docs/wiki/rules/0017-actions-over-services.md` — filosofia Actions vs Services
- `laravel/Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php` — test di conformità
- `laravel/Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php` — test completamento contratti

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`: ogni contratto ha le
  sei sezioni, la sua `action` esiste e il docblock dell'Action contiene `@contract docs/contracts/<file>.md`; le Action
  dell'elenco `REQUIRED` hanno il contratto (`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`).
- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`
  (`Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`).
- Solo revisione: che una nuova Action con effetti collaterali fuori dall'elenco `REQUIRED` abbia il contratto.


---

## Fonte: `docs/adr/0012-behavioral-contract-governance.md`

---
title: "Governance dei Behavioral Contract con invarianti verificabili"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
decision-makers: [team back office]
issues: []
module: Xot
qmd: "0012 behavioral contract governance invarianti verificabili"
---

# Governance dei Behavioral Contract con invarianti verificabili

## Contesto

Xot possiede già la regola per i contratti delle Action e il test documentale che ne
controlla formato e collegamento. Manca però una procedura owner unica per elencare i
contratti, assegnare identificativi stabili alle invarianti e trovare il test Pest che
le dimostra. Come rendiamo il contratto operativo per agenti, review e harness senza
duplicare gli ADR sulle Action o il template ADR esistente?

## Driver della decisione

- Una promessa comportamentale deve avere un owner, un documento e una prova
  rintracciabile.
- Gli identificativi delle invarianti devono restare stabili quando cambia il testo o
  l'implementazione interna.
- Un agente deve poter passare dal codice al contratto e dal contratto al gruppo Pest
  senza ricostruire il contesto dal sorgente.
- La verifica deve continuare a funzionare con controlli source-level, anche quando
  il bootstrap Laravel è indisponibile.
- La convenzione deve convivere con il legacy: documentare il comportamento corrente
  non autorizza a estenderne i difetti.

## Alternative scartate

- **Solo prosa nei README e nei docblock**: non offre un identificativo né una prova
  ripetibile per ogni invariante.
- **Un catalogo centrale nel root del progetto**: rompe l'ownership dei moduli e si
  perderebbe nel mirror dei package repository.
- **Un test aggregato senza gruppi**: rende costoso isolare una promessa fallita e
  non consente al harness di chiedere la prova minima.
- **Copiare integralmente il workshop Laravel Day**: introduce un secondo workflow e
  non rispetta le convenzioni Xot già attive (`@contract`, Pest e test owner-locali).

## Decisione

Scelta: **contratto owner-local, indice operativo e invarianti con ID collegati a
gruppi Pest omonimi**, perché conserva l'ownership del modulo e rende la catena
`Action -> @contract -> invariant ID -> Pest group` interrogabile e verificabile.

- Ogni Action che persiste, chiama servizi esterni o produce effetti collaterali ha
  un file in `docs/contracts/`, con `type: contract`, `action: <FQCN>` e le sei
  sezioni canoniche nell'ordine definito dal template.
- Ogni invariante usa un ID stabile nel formato `<SCOPE>-INV-<N>` (per esempio
  `XOT-ACTION-INV-1`). Lo stesso ID compare nella tabella del contratto e nel test
  Pest con `->group('<ID>')`.
- Il docblock dell'Action contiene sia il riferimento editoriale
  `@see docs/contracts/<file>.md` sia il marker machine-readable
  `@contract docs/contracts/<file>.md`; entrambi puntano al contratto owner-local.
- `docs/contracts/index.md` è il registro operativo: elenca contratto, owner,
  invarianti e comando Pest. `README.md` resta l'indice storico richiesto dai test
  di package e non viene sostituito.
- Un contratto aggiornato e il test che ne prova le invarianti cambiano insieme. Un
  comportamento legacy si documenta con i suoi limiti espliciti e non diventa
  modello per nuovo codice.

## Conseguenze

- Buono, perché review e agenti hanno un percorso breve e verificabile dalla promessa
  alla prova.
- Buono, perché i gruppi Pest permettono una verifica mirata (`--group=<ID>`) senza
  perdere la suite completa.
- Buono, perché il formato resta compatibile con `ActionContractsAreCompleteTest` e
  con l'ownership già descritta in `docs/contracts/contract-authoring-standard.md` e in `docs/rules/action-behavioral-contract.md`.
- Cattivo, perché ogni nuova invariante richiede disciplina nel mantenere unico il
  suo ID e aggiornare l'indice.
- Cattivo, perché l'indice può diventare obsoleto se una modifica aggiorna il codice
  senza aggiornare la documentazione owner.

## Stato attuale

Misurato il 2026-11-26 leggendo i file; Pest non eseguito.

- Il registro dei contratti non è `docs/contracts/index.md`: quel file ha `status: superseded` e `superseded_by: index.md` (frontmatter, righe 5-6) e rimanda a `index.md`, che elenca soltanto i titoli. Il registro con scopo, numero di invarianti e invarianti dimostrate per contratto è oggi `docs/contracts/README.md`; non riporta l'owner né un comando Pest per ogni contratto (il comando è `vendor/bin/pest --group=<ID>`, uguale per tutti).
- La regola «ogni ID compare in almeno un test con lo stesso `->group('<ID>')`» è rispettata da 8 invarianti su 598 (`rg -oN "[A-Z][A-Z0-9-]*-INV-[0-9]+" Modules/Xot/tests` elenca gli ID presenti nei test: otto distinti; la tabella di ogni contratto ha la colonna `Group Pest`). Le altre 590 sono dichiarate «— (non dimostrato)» e il backlog dei test sta in `docs/contracts/README.md`.
- Questa decisione vale per tutti i tenant: Xot è condiviso e i contratti descrivono il comportamento delle Action del modulo, non di un progetto ospite.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`
  verifica formato e marker `@contract` dei contratti comportamentali.
- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`
  verifica la presenza dei README owner e delle sezioni ADR obbligatorie.
- La review controlla che ogni ID nell'indice compaia nel contratto e in almeno un
  test Pest con lo stesso `->group('<ID>')`; il comando del gruppo riportato
  nell'indice deve essere eseguibile dalla directory `laravel/`.
- Una modifica al comportamento senza aggiornamento coordinato di contratto, indice
  e prova è una violazione di questo ADR.

## Verifica

```bash
cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php \
  Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
```

- `Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`: formato dei contratti, marker `@contract`, formato
  degli ID delle invarianti e group dichiarato esistente nei test del pacchetto.
- `Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`: README, sezioni ADR e indice dei file.
- Solo revisione: che ogni ID dell'indice compaia in un test con lo stesso `->group('<ID>')` e che il comando del group
  sia eseguibile da `laravel/`.


---

## Fonte: `docs/adr/0013-dati-sacri-migrazioni-e-test.md`

---
title: "I dati sono sacri: mai migrate:fresh/reset/rollback/force, mai RefreshDatabase, test solo con .env.testing"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
decision-makers: [team back office]
issues: [250]
qmd: "0013 dati sacri migrazioni test sono"
---

# I dati sono sacri: migrazioni e test girano solo in avanti

## Contesto

La base contiene dati reali e multi-tenant: ogni modulo ha il proprio database e i test condividono gli stessi spazi. `migrate:fresh`, `migrate:reset`, `migrate:rollback` e `git push --force` distruggono o riscrivono lo stato che nessun rollback ripristina. `RefreshDatabase` nei test resetta tabelle condivise, rompe l'isolamento multi-tenant e crea race condition tra test paralleli. Eseguire i test senza `.env.testing` punta i test al database di sviluppo.

## Driver della decisione

- Irreversibilità: un `fresh` su un database condiviso non si annulla.
- Isolamento multi-tenant: la base ha piú connessioni (`DB_*`, `DB_DATABASE_LIMESURVEY`, suffisso `_test` obbligatorio).
- Riproducibilità: i test devono girare sempre sullo stesso ambiente dichiarato, mai su dati reali.

## Alternative scartate

- `migrate:fresh`/`reset`/`rollback` o `push --force` per "sistemare" lo stato: rifiutati sempre, su qualunque ambiente.
- `RefreshDatabase` trait nei test Pest: vietato, usa `DatabaseTransactions` o cleanup esplicito.
- Test senza `.env.testing` o con SQLite/`:memory:`: vietati, la base è progettata per MySQL multi-database.

## Decisione

Scelta: **regola permanente**, perché i dati sono sacri e l'isolamento multi-tenant non si negozia. In pratica:

- Vietati `php artisan migrate:fresh`, `migrate:reset`, `migrate:rollback`, `migrate --force` e `git push --force` (e equivalenti): si studia la storia con `git log`/`show`/`blame` e si riscrive in avanti.
- Vietato `use Illuminate\Foundation\Testing\RefreshDatabase` in ogni test: si usa `DatabaseTransactions` o cleanup manuale.
- Prima di eseguire test si copiare `.env.testing` su `.env` (o si lancia con la configurazione di test): database MySQL con suffisso `_test`, mai SQLite.

## Conseguenze

- Buono, perché nessun agente o sviluppatore può cancellare dati reali per errore o disattenzione.
- Buono, perché i test non perdono isolamento ne' toccano i database di sviluppo.
- Cattivo, perché una migrazione sbagliata va corretta con una migrazione successiva (forward-only), non con un reset: a volte costa piú lavoro.

## Conferma

- In revisione: un comando `migrate:fresh|reset|rollback`, `--force` o `RefreshDatabase` in codice o script si respinge con un rimando a questo ADR.
- `Modules/Xot/tests/Unit/Harness/GuardTest.php` (righe 35-53) prova che il guard dell'harness (`.harness/bin/guard`) blocca `dropColumn` in una migrazione (regola `migration.destructive`) e `RefreshDatabase` in un test (regola `db.fresh`); il guard protegge gli agenti, non la CI né chi lancia i comandi a mano;
- nessun test di architettura vieta `RefreshDatabase` o i comandi distruttivi di migrazione nel codice versionato: resta la revisione (proposta: regola Pest arch nel modulo Xot).

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Harness/GuardTest.php`: il guard PreToolUse
  (`.harness/bin/guard`) blocca `migrate:fresh`, `migrate:refresh`, `db:wipe`, la scrittura del trait di reset del
  database nei test e i comandi git che riavvolgono la storia (`reset --hard`, `checkout`, `restore`, push forzato);
  ogni regola ha un caso che scatta e uno vicino che passa (`Modules/Xot/tests/Unit/Harness/GuardTest.php`).
- `Modules/Xot/tests/Support/TestDatabaseGuard.php` ferma i test prima del primo caso se una connessione non punta a un
  database `_test` locale; `Modules/Xot/tests/CreatesApplication.php` lancia un'eccezione se `.env.testing` manca.
- Solo revisione: `migrate:reset`, `migrate:rollback` e `migrate --force` non sono coperti dal guard.


---

## Fonte: `docs/adr/0014-merge-misto-ultima-spiaggia.md`

---
title: "La risoluzione mista dei conflitti Git è l'ultima spiaggia, non la strategia"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
module: Xot
decision-makers: [project-owner]
qmd: "merge misto unione take both ultima spiaggia conflitti git risoluzione intent-first"
---

# La risoluzione "mista" dei conflitti Git è l'ultima spiaggia, non la strategia

> Decisione valida per tutti i tenant che usano Xot: riguarda i merge fra `dev` e `laraxot/dev` di ogni modulo e tema.

## Contesto

I merge tra `dev` e `laraxot/dev` (e i merge-file automatici che li precedono) lasciano nel codice marker `<<<<<<<`, `=======`, `>>>>>>>` e varianti `.merge_file_*`. Esistono due modi di liberarli:

1. **Meccanico / misto**: pick del lato non vuoto, unione delle chiavi, "take both", superset, timestamp più recente. Deterministico, veloce, ripetibile.
2. **Intent-first**: leggere cosa il codice *doveva fare*, controllare import, usi e chiamanti, scegliere (o fondere) la variante che preserva il comportamento corretto.

La domanda decisionale: quando è lecito usare la strategia meccanica?

## Driver della decisione

- Un conflitto non è un problema di testo ma di *significato*: le due varianti spesso implementano la stessa funzione in modo diverso, e la fusione cieca produce duplicati, import morti o regressioni silenziose (es. `verify.resent` stringa vs array: un array renderizza "Array" nella vista).
- Il repo ha PHPStan level 10 e Pest come gate: una risoluzione sbagliata non fallisce subito, ma emerge come errore di tipo o test rosso a distanza.
- La strategia deterministica resta utile, ma solo come regressione/ripiego, non come regola operativa.
- I marker sono stati trovati committati in massa (centinaia di file `.php`, `.blade.php`, `.md`): la velocità conta, ma non a scapito di correttezza.

## Alternative considerate

- **A. Semantica intent-first sempre**: ogni blocco si risolve capendo scopo, usi e tipi. Costoso su centinaia di file, ma corretto.
- **B. Mista ovunque**: regole deterministiche su tutto. Veloce, ma genera unioni semantiche rotte (chiavi duplicate, entrambi i rami di un if/else, docblock con tag contraddittori).
- **C. Ibrida a scala mobile** (scelta): intent-first per codice eseguibile (`.php`, `.blade.php`, `.js`, `.ts`); meccanico solo per documentazione pura dove il rischio è nullo o bassissimo.

## Decisione

Scelta: **C**, perché il codice è il punto dove un merge sbagliato costa di più, mentre le `.md` sono il caso in cui la regola deterministica è quasi sempre innocua — a condizione che il file non sia a sua volta un contratto operativo.

Regole operative:

1. **Codice eseguibile** (`.php`, `.blade.php`, `.js`, `.ts`, `.vue`, `.json` di configurazione): si risolve SEMPRE intent-first. Obbligatorio verificare: import usati davvero, firme chiamate altrove, tipo di ritorno atteso dai chiamanti, convenzioni del modulo (XotBase, QueueableAction, belongsToManyX, `@see` docs). Unione/"take both" è ammessa solo quando i due lati aggiungono frammenti complementari e non sovrapposti (es. due docblock tag diversi).
2. **Documentazione e markdown**: la strategia deterministica (lato non vuoto → superset → metadata più recente → HEAD come spareggio) è ammessa, MA resta ultima spiaggia: se il file è un indice, un contratto o una pagina referenziata da `@see`, si preferisce la variante più completa e coerente col contenuto reale.
3. **Mai** risolvere un conflitto nel codice con "unisci entrambi" quando i due lati sono varianti della stessa riga/logica (scelta binaria): lì si decide quale comportamento è quello giusto.
4. Ogni risoluzione deve lasciare `php -l` pulito sui PHP e nessun marker residuo; PHPStan e Pest sono la conferma.

## Conseguenze

- Buono: niente più "Array" a video, niente import morti, niente logica duplicata; le decisioni di merge diventano tracciabili e revisionabili.
- Cattivo: la risoluzione intent-first richiede più tempo e più contesto per file; su migliaia di `.md` residui resta il compromesso della regola deterministica.

## Conferma

- Il gate di CI «Cerca <<<<<<< e >>>>>>> nei file tracciati» (`.github/workflows/ci.yml:37-42`) fallisce se un file tracciato contiene un marker; in locale, da `laravel/`: `rg -l '^(<<<<<<<|>>>>>>>) ' Modules Themes --glob '!**/vendor/**'` deve restare vuoto. Misurato il 2026-11-26: un solo file, `Themes/Sixteen/docs/stories/front-office-full-review.story.md` (è una `.md`, non codice eseguibile).
- `php -l` pulito su ogni `.php` toccato da una risoluzione; `vendor/bin/phpstan analyse Modules/<Modulo>` e Pest del modulo verdi.
- Le `.md` risolte in modo deterministico non devono contenere istruzioni operative contraddittorie: controllo manuale in review sulle pagine linkate da `@see`.
- Nessuna conferma automatica per la regola 1 (scelta intent-first del codice): è una regola di review; proposta: un controllo CI che segnali i commit di risoluzione senza `php -l` verde.


---

## Fonte: `docs/adr/0015-mixed-solo-come-ultima-spiaggia.md`

---
title: "mixed solo come ultima spiaggia: tipi veri, narrowing al confine, motivazione scritta"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
decision-makers: [team back office]
issues: []
qmd: "0015 mixed ultima spiaggia phpstan level max tipi narrowing confine firma ereditata safe cast action data shape generics union"
---

# `mixed` solo come ultima spiaggia

## Contesto

PHPStan gira a `level: max` su `Modules/` (`laravel/phpstan.neon`), senza baseline e senza `ignoreErrors`: gli errori si correggono, non si nascondono. `mixed` è la via più corta per far tacere un errore (`missingType.*`, `argument.type`, `return.type`), ma sposta il problema invece di risolverlo:

- il tipo sparisce dalla firma e il codice smette di dire che cosa deve fare;
- a `level: max` ogni uso successivo del valore genera nuovi errori (`cast.*`, `method.nonObject`, `offsetAccess.nonOffsetAccessible`) che si "risolvono" con cast nudi o `@var`, cioè con altro `mixed` travestito;
- chi chiama la funzione eredita l'ignoranza. Xot è la base di tutti i moduli: un `mixed` in un metodo di base si moltiplica per ogni modulo che lo estende.

Lo scopo del lavoro PHPStan non è far sparire il messaggio: è far tornare ogni pezzo di codice a fare ciò per cui esiste. Un `mixed` quasi sempre indica che manca la forma del dato (una shape, una classe Data, un'union).

La regola esisteva già, ma in due righe sparse e senza il perché: code-quality (riferimento non presente in questo checkout) («NEVER use `mixed` types unless absolutely necessary») e phpstan-zero (riferimento non presente in questo checkout) («`mixed` solo con motivazione esplicita»). Non diceva quando `mixed` è lecito e non aveva una verifica.

Misura del 2026-11-24 su `Modules/*/app` (non è uno stato corrente: si rimisura con il comando in *Conferma*): circa 300 occorrenze di `mixed` nei tipi nativi (Xot 127, Geo 31, User 30, AI 24, UI 18, Cms 15, Lang 13, Notify 11) e 89 nei docblock. Quante siano confini legittimi e quante scorciatoie non è ancora classificato: è il debito da misurare.

## Driver della decisione

- **Il tipo è documentazione eseguibile.** Una firma tipizzata dice cosa entra e cosa esce; `mixed` non dice niente e PHPStan non può più aiutare.
- **Propagazione.** Un `mixed` in uscita da una Action o da un metodo di base infetta tutti i chiamanti.
- **Esistono confini davvero non tipizzabili.** Una firma ereditata o un dato esterno non validato: un divieto assoluto spingerebbe a mascherare `mixed` con cast e `@var`, che è peggio di `mixed` dichiarato.
- **Coerenza con il gate.** Se `phpstan.neon` rifiuta baseline e `ignoreErrors`, `mixed` usato per tacere un errore è la stessa scorciatoia con un altro nome.

## Alternative scartate

- **Divieto assoluto di `mixed`.** Impossibile dove la firma è imposta dal genitore: un parametro di un override non si può restringere (contravarianza), per esempio `mixed $value` nei cast Eloquent o `ArrayAccess::offsetGet(mixed $offset)`. Spingerebbe a nascondere il tipo con `(string) $x` o `@var`.
- **Tollerare `mixed` dove "costa troppo tipizzare".** Ricrea il debito che il baseline rifiutato avrebbe nascosto: il costo si ripresenta a ogni chiamante, non sparisce.
- **Nascondere con cast nudi, `@var` inline o `@phpstan-ignore`.** Stesso effetto di `mixed` senza dichiararlo: il tipo inferito diventa una bugia e il prossimo lettore si fida.
- **Convertire ogni payload dinamico in una classe Data.** Sovra-ingegneria quando il valore resta confinato in un adapter o in un confine esterno: lì basta il narrowing immediato (vedi *Decisione*), la classe Data serve quando il payload attraversa più punti.
- **Un guard automatico subito (Pest `arch()` con allowlist).** Giusto come passo successivo, ma richiede prima di classificare i casi esistenti, altrimenti l'allowlist è un baseline mascherato. Resta come debito dichiarato nelle *Conseguenze*.

## Decisione

`mixed` è l'ultimo gradino, non il primo. Si sale solo se il gradino precedente non esprime il dato:

1. array shape (`array{id: int, name: string}`), `list<T>`, `array<K, V>`;
2. generics (`@template T`, `Collection<int, Model>`);
3. classe Spatie Data (mai DTO), Enum o Value Object, per ciò che una Action riceve o restituisce;
4. union precisa (`int|string|null`) o interfaccia/Contract;
5. `object`, `iterable`, `callable`, `Closure(...)`;
6. `mixed`, solo se il dato è davvero non tipizzabile.

`mixed` è ammesso in due soli casi:

- **Firma ereditata.** Un parametro di un override il cui genitore (PHP o vendor) dichiara `mixed`: la contravarianza non permette di restringerlo. Con `#[Override]` la ragione è ovvia. I *ritorni* ereditati come `mixed`, invece, si restringono sempre (la covarianza lo permette): `jsonSerialize(): array`, non `: mixed`.
- **Confine con dati non validati.** `json_decode`, `unserialize`, `config()`, input di request, payload di evento, job o API, risposta HTTP esterna. Il `mixed` vive in una sola riga e si restringe subito sotto, con gli strumenti del progetto:
  - `Webmozart\Assert\Assert` quando esprime un invariante reale;
  - le `Safe*CastAction` di `Modules\Xot\Actions\Cast\` al posto dei cast nudi (`SafeStringCastAction`, `SafeArrayCastAction`, `SafeIntCastAction`, ...);
  - `Data::from()` per i payload strutturati;
  - le funzioni `Safe\` (`thecodingmachine/safe`) per ciò che ritorna `false` in errore.

Regole che valgono sempre:

- **Non si propaga.** Il tipo che esce da una funzione è già ristretto: mai `mixed` nel ritorno di una Action o di un metodo pubblico di una classe base.
- **Motivazione scritta.** Una riga di commento sul punto quando il confine non è ovvio (`// mixed: payload del webhook, ristretto subito sotto`), oppure la motivazione nella story BMAD del modulo owner quando i casi sono molti.
- **Mai per far tacere un errore.** Né `@phpstan-ignore`, né baseline, né `ignoreErrors`, né cast nudo, né `@var` inline che sovrascrive il tipo inferito.
- **Un `mixed` esistente si sostituisce quando la sorgente diventa conoscibile.** Se la produzione del valore viene tipizzata, il `mixed` a valle non ha più ragione di restare e si toglie nella stessa modifica.
- **Prima lo scopo.** Prima di scrivere `mixed` si legge che cosa il codice doveva fare e chi lo chiama: se manca la forma del dato, si crea la shape o la classe Data.

## Conseguenze

- Buono, perché le firme tornano leggibili e gli errori PHPStan restano segnali veri invece di essere mascherati.
- Buono, perché Xot non infetta i moduli: la base espone tipi ristretti.
- Buono, perché la review ha un criterio («rientra nei due casi?») invece di un gusto.
- Cattivo, perché tipizzare una shape o creare una classe Data costa più che scrivere `mixed`, a volte per un solo punto d'uso.
- Debito che resta: i circa 300 `mixed` esistenti non sono classificati e non c'è un guard automatico. Passo successivo: classificarli per modulo (firma ereditata, confine, scorciatoia), correggere le scorciatoie partendo da Xot (moltiplicatore), poi un test `arch()` con ambito esplicito secondo [architecture-tests-pest-arch](decisions-01.md).
- Cosa misurare: il conteggio per modulo deve scendere e nessun diff nuovo aggiunge `mixed` fuori dai due casi ammessi.

## Conferma

- Gate: `cd laravel && ./vendor/bin/phpstan analyse Modules` a `level: max`, senza baseline. Non basta da solo, ma un `mixed` usato male torna come `cast.*` o `argument.type`.
- Misura per modulo (da `laravel/`, le virgolette sono obbligatorie in zsh):

  ```bash
  grep -rnE '(: *\??mixed\b|\(mixed \$|, *mixed \$)' Modules/*/app --include='*.php' | awk -F/ '{print $2}' | sort | uniq -c | sort -rn
  ```

- In review: `git diff -U0 | grep -E '^\+.*\bmixed\b'`. Ogni riga aggiunta rientra in uno dei due casi ammessi, altrimenti si respinge con un rimando a questo ADR.
- Onestà: oggi non esiste un test automatico dedicato; la presenza di questo ADR non prova l'implementazione.

## Addendum 2026-12-09: classificazione e convenzione `@see`

Richiesta dell'utente: «const e mixed le usiamo come ultima spiaggia, cerca ovunque dove sono stati utilizzati e cerca di
sostituirli con qualcosa di piu' adeguato, ricorda di utilizzare anche `/** @see ... */`». Story Trade
[0052](../../../Trade/docs/bmad/stories/0052-const-e-mixed-ultima-spiaggia.story.md), issue
[module_trade_fila5#233](https://github.com/laraxot/module_trade_fila5/issues/233). La stessa scala per `const` e' nell'ADR
[0053](decisions-02.md).

**Misura** (`app`, grep della sezione *Conferma*, 2026-12-09): circa 2.900 righe con `mixed` su 14 moduli, di cui
firme native `: mixed` / `mixed $x`: Xot 128, Trade 61, User 33, AI 25, UI 18, Lang 15, Cms 15, Notify 11, Tenant 8,
Media 8, Seo 5, Job 3, Activity 3, Gdpr 1. Il resto sono docblock `array<..., mixed>`. Il «circa 300» di sopra contava solo
le firme native di allora.

**Classificazione sul modulo Trade** (le tre famiglie del Contesto, ora con numeri):

| Famiglia | Che cos'e' | Che cosa si fa |
| --- | --- | --- |
| Firma ereditata | override di `CastsAttributes`, `ValidationRule`, `$state` di una colonna Filament, parametro di closure su collection senza generics | resta `mixed`, con `@see` al metodo del vendor o all'interfaccia che lo impone |
| Confine non validato | payload JSON di un exchange, risposta HTTP, input della console | resta `mixed` nella firma del parser unico (`JsonValue::text/number/integer`), ristretto subito; con `@see` alla documentazione dell'API |
| Scorciatoia | `number(mixed): float` copiato in sei classi, sei metodi del wizard che prendono `mixed $provider`, `execute(): mixed` al posto di un generico, `execute(mixed $position)` | si sostituisce: parser unico, `@template T`, argomento tipizzato o shape/Data |

**Convenzione `@see`** (vale anche per le `const`, ADR 0053): ogni `mixed` che resta in una firma ha, nel docblock del
metodo o della proprieta', una riga `@see <riferimento>` che dice dove sta il motivo: la classe e il metodo del vendor,
l'interfaccia, la pagina dell'API esterna, questo ADR. Esempio:

```php
/**
 * @param  mixed  $state  Il valore grezzo della colonna.
 *
 * @see \Filament\Tables\Columns\Column::formatStateUsing() il contratto passa lo stato come mixed
 */
```

Un `mixed` senza `@see` e senza uno dei casi ammessi si respinge in review. Il `@see` non sostituisce il tipo: se la
sorgente diventa conoscibile, il `mixed` si toglie nella stessa modifica (regola gia' sopra).

**Piano**: Trade nell'ondata 1 della story 0052 (scorciatoie, poi `@see` sui confini), poi Xot (128 firme native, il
moltiplicatore), poi gli altri moduli uno alla volta con la propria story e la propria chiusura. Il test `arch()` con soglia
per modulo arriva alla fine, quando il conteggio e' stato classificato, non prima.

## Riferimenti

- mixed-is-last-resort (ex ADR 0028, rimosso il 2026-11-30: lo storico e' in git, `git log --diff-filter=D -- docs/adr/0028-mixed-is-last-resort.md`): la stessa decisione scritta in parallelo senza numero, ora *superseded* da questo ADR. Da quel testo si è recuperato che il `mixed` esistente va tolto quando la sorgente diventa conoscibile e che un payload dinamico confinato in un adapter non richiede una classe Data. Non si è recuperato il narrowing con `assert()` nativo, vietato dalle regole del progetto (ammesso solo `Webmozart\Assert\Assert`).
- code-quality e phpstan-zero: le regole sintetiche che rimandano qui.
- [architecture-tests-pest-arch](decisions-01.md): come si verificano le regole di architettura, con ambito esplicito e debito dichiarato.
- [0012-behavioral-contract-governance](decisions-01.md): i contratti comportamentali che fissano i tipi pubblici.


---

## Fonte: `docs/adr/0016-action-names-get-not-resolve.md`

---
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers: [Xot]
title: "ADR — I nomi delle Queueable Action non iniziano con Resolve"
type: decision
module: Xot
qmd: "ADR 0016 action naming Get not Resolve QueueableAction convention"
related:
  - ../bmad/stories/action-names-resolve-to-get.story.md
  - ../../../Geo/docs/adr/0008-get-by-vs-resolve-naming.md
  - ../../Progressioni/docs/adr/0011-action-names-get-not-resolve.md
  - ../../Ptv/docs/adr/0003-get-not-resolve-naming.md
  - ../../Ptv/docs/bmad/stories/5.249-rename-resolvescategori-ecocoloader-to-get.story.md
  - ../../Sigma/docs/adr/0001-action-names-get-not-resolve.md
  - ../../../../../bashscripts/ai/wiki/memories/action-names-get-not-resolve.md
---

<!-- Fact-gate: edit ADR esistente; related cross-link Progressioni/Sigma/memoria;
     user: Action Get non Resolve + docs/adr. -->

# I nomi delle Queueable Action non iniziano con `Resolve`

## Contesto

Nel codebase esistevano decine di `Resolve*Action`. Il verbo **Resolve** e'
ambiguo (routing CMS, DI, path) e non allinea la convenzione gia' dominante
delle Action di lettura (`Get*Action`, `Count*Action`, `List*Action`).

## Driver della decisione

- Convenzione unica e ricercabile: lettura/derivazione → **`Get*`**
- Evitare falsi positivi di naming e drift tra moduli
- Allineamento a Spatie Queueable Action + Laraxot (`actions-over-services`)

## Alternative scartate

- Tenere `Resolve*` per "calcolo/derivazione" e `Get*` per "fetch" — troppa
  soggettivita', viola la regola utente
- Prefissi `Fetch*` / `Lookup*` — meno presenti nel repo

## Decisione

1. **Vietato** creare nuove classi `*Action` il cui nome inizia con `Resolve`.
2. Le Action di lettura/derivazione usano **`Get*`** (es.
   `GetCategoriaEcoByProproAction`, `GetLastEsperienzaAtAction`).
3. **Stessa regola sui Concern/trait Filament** di lettura: mai `Resolve*` /
   `Resolves*` (es. `GetCategoriaEcoColumn`, non `ResolvesCategoriaEcoColumn`)
   — Ptv 0003 (riferimento non presente in questo checkout).
4. Altri verbi restano ammessi quando descrivono l'effetto: `Update*`,
   `Refresh*`, `Count*`, `List*`, `Send*`, `Build*`, …
5. I file contratto kebab-case seguono il nome classe:
   `get-categoria-eco-by-propro-action.md` (non `resolve-…`).

## Conseguenze

- Positivo: naming prevedibile; grep `Resolve*Action` deve restare vuoto in
  `Modules/*/app/Actions`.
- Negativo: rename ampia (26 classi Modules, 2026-11-25); riferimenti docs
  storici possono citare ancora il vecchio nome in audit/wiki — aggiornare
  al tocco.

## Conferma

```bash
find laravel/Modules -path '*/app/Actions/*' -name 'Resolve*Action.php'
# atteso: vuoto
rg -n 'class Resolve\w+Action' laravel/Modules --glob '*Action.php'
# atteso: vuoto
test ! -f laravel/Modules/Ptv/app/Filament/Resources/SchedaResource/Pages/Concerns/ResolvesCategoriaEcoColumn.php
# atteso: assente (SSoT = GetCategoriaEcoColumn)
find laravel/Modules -path '*/app/*' \( -name 'Resolve*Action.php' -o -name 'Resolves[A-Z]*.php' \)
# atteso: vuoto (anche fuori da app/Actions e per trait/concern; test: NoResolveActionNamingTest)
```

## Ripristino 2026-12-11 (issue #320)

La conferma sopra non teneva: il 2026-12-11 `dev` aveva di nuovo **25 file** `Resolve*`/`Resolves*` sotto
`app/` dei moduli, 8 dei quali con il gemello `Get*` duplicato e chiamanti su entrambi.

**Causa.** Il commit `fcacb90d63` (2026-11-30) ha *copiato* le classi in `Get*` invece di spostarle. Il test
guardia era rosso ma non visibile (Pest non gira in questo ambiente, la CI non blocca) e controllava solo
`app/Actions`, mai trait e concern. L'ADR Geo 0008 ammetteva inoltre `Resolve*` «per le risoluzioni da
contesto», contro il punto 1 di questo ADR.

**Regola operativa.** Un rename si fa con `git mv` e un'unica mappa nome vecchio → nome nuovo applicata a
codice, test, contratti e docs; mai copiando. Prima di togliere un gemello si confronta il codice dopo la
normalizzazione del nome. Per i lookup per chiave scalare vale `Get{Entita}By{Chiave}Action` (prototipo
`GetCoordinatesByAddressAction`, applicato a `GetComuneByCapAction`).

**Cosa e' cambiato.** 18 file spostati, 8 gemelli tolti, 4 trait/concern rinominati, 12 test e 10 contratti
allineati, 201 file riscritti; il test guardia ora copre `Resolve*Action.php` ovunque sotto `app/` e `Resolves*`.
Dettaglio e verifiche: story [0199](domain-03.md).
Restano fuori `Cms\Datas\ResolvePageData` (un DTO) e i metodi `resolve*()`: questo ADR parla di classi Action e di
concern.


---

## Fonte: `docs/adr/0018-agent-harness.md`

---
updated: 2026-12-16
status: accepted
date: 2026-11-19
decision-makers: utente (marco76tv), agente Claude
title: "ADR — Harness minimo per gli agenti: ambiente leggibile, memoria verificabile, guard sulle azioni vietate"
type: decision
module: Xot
tags: [adr, harness, agenti, guard, hook, memoria, bmad]
qmd: "harness agenti AGENTS.md mappa topology commands environment pitfalls conflicts facts lessons guard pretooluse task contract behavioral contract"
related:
  - ./0034-pest-testcase-binding-per-file.md
  - ./0020-architecture-tests-pest-arch.md
  - ../../tests/Unit/Harness/GuardTest.php
---

# Harness minimo per gli agenti, sul modello del workshop laravelday

## Contesto

Su questo repo lavorano più agenti (Claude, Codex, Cursor) e una sync che committa ogni minuto. Le regole esistono
(CLAUDE.md, `docs/wiki/rules`, memorie) ma sono prosa: un agente le legge, o no, e niente impedisce di violarle.
Nello stesso giorno abbiamo visto un merge di sync committato con 2.424 file con marker, test che non partivano da
mesi con PHPStan verde, un test che cancellava `lang/en`. Il workshop laravelday-harness (`/var/www/laravelday-harness-workshop/.harness`)
propone un harness minimo: ambiente leggibile, fatti verificabili, contract, lezioni che diventano controlli.
Quanto di quell'harness adottiamo, e in che forma, senza duplicare BMAD, la wiki e il second brain che ci sono già?

## Driver della decisione

- Le regole devono essere **verificabili da una macchina**, non solo scritte.
- Un hook deve funzionare anche quando l'app è rotta (oggi PHPStan e Laravel non partivano): PHP puro, niente bootstrap.
- Niente doppioni: la story BMAD nel modulo owner resta il luogo del lavoro; `docs/contracts/` e `docs/adr/` esistono già in ogni modulo.
- `.claude` è un symlink a `bashscripts/ai/.agents`, condiviso da altri progetti: un hook lì non deve rompere un progetto senza `.harness/`.
- Le regole del progetto battono quelle del workshop dove divergono (migrazioni: qui si evolve lo schema con `tableUpdate()`).

## Alternative scartate

- **A — Adottare l'harness del workshop così com'è** (`.harness/` con tasks, rules, stop hook con receipt, trace).
  Scartata: il Task Contract con scope e stop hook bloccante su ogni "fatto" pesa su sessioni che spesso sono
  campagne su 19 pacchetti; lo stop che riesegue PHPStan e Pest costerebbe minuti a ogni chiusura.
- **B — Solo documentazione** (riscrivere CLAUDE.md come mappa). Scartata: è quello che c'era, e non ha impedito
  nessuno dei fallimenti di oggi.
- **C — Harness minimo adattato** (scelta): i pezzi che trasformano una regola in un controllo, mappati su quello che
  il progetto ha già.

## Decisione

Scelta: **C**, perché ogni pezzo risponde a un fallimento osservato (lezioni L-001…L-006) e riusa le strutture esistenti.

| Workshop | Qui |
|---|---|
| `AGENTS.md` come mappa (Topology, Commands, Environment, Pitfalls, Conflicts); `CLAUDE.md` = `@AGENTS.md` | Stesso: una fonte per Claude e Codex. Le regole lunghe restano nella wiki, linkate. |
| `.harness/memory/facts.md` + `verify E1` | `.harness/memory/facts.md`, comandi di sola lettura da `laravel/`; `php .harness/bin/verify-facts` li riesegue. |
| `lessons.md` (ogni lezione → un pezzo, con condizione di rimozione) | Stesso. |
| `decisions.md` → ADR se difficile da invertire, sorprendente, trade-off reale | Stesso; l'ADR va nel `docs/adr/` del modulo owner. |
| `progress.md` sovrascritto a fine sessione | Stesso; il dettaglio resta nella story BMAD. |
| Task Contract (`.harness/tasks/T-NNN.md`: scope, must_not_change, evidence, approval_required) | La **story BMAD** del modulo owner: per un task rischioso il suo frontmatter aggiunge `scope`, `must_not_change`, `evidence`, `approval_required`. Nessun file in più. |
| Behavioral Contract con invarianti = group Pest, `@contract` nel docblock | `docs/contracts/` del modulo; la classe lo cita con `@see` (regola dell'utente); un invariante con ID ha un test con `->group('<ID>')`. |
| Guard pre-tool (`.harness/rules/guard.php`) + trace | `.harness/bin/guard` (hook PreToolUse): `secrets.env`, `migration.destructive`, `db.fresh`, `git.rewind`; blocchi in `.harness/runs/trace.jsonl`. |
| `[ATTESA-UMANO]: <domanda>` per fermarsi su una decisione umana | Stesso, in `AGENTS.md` → Commands. |
| Stop hook con receipt | Non adottato (vedi A): il gate resta "PHPStan + Pest + verify-facts prima di dire fatto". |

## Conseguenze

- Buono, perché le regole più costose da violare (dati, segreti, storia git) ora sono bloccate prima che succeda, e il blocco lascia traccia.
- Buono, perché i fatti invecchiano in modo visibile: `verify-facts` esce con 1 quando uno non regge più.
- Buono, perché una sola mappa (`AGENTS.md`) serve tutti gli agenti invece di un diario di sessioni.
- Cattivo, perché il guard è euristico sui comandi shell: un comando composto in modi strani può passare. È una rete, non un muro.
- Cattivo, perché l'hook è registrato nel `settings.json` condiviso: un progetto che aggiunge un suo `.harness/bin/guard` lo attiva per sé.

## Conferma

- `vendor/bin/pest Modules/Xot/tests/Unit/Harness/GuardTest.php`: ogni regola ha un caso che scatta e uno vicino che passa.
- `php .harness/bin/verify-facts` esce con 0.
- `AGENTS.md` ha le 5 sezioni nell'ordine Topology, Commands, Environment, Pitfalls, Conflicts e `CLAUDE.md` lo importa.
- Ogni voce di `.harness/memory/lessons.md` nomina un pezzo di harness che esiste.

## Verifica

```bash
cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Harness \
  Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php \
  Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php
```

- `Modules/Xot/tests/Unit/Harness/GuardTest.php`: ogni regola del guard ha un caso che scatta e uno vicino che passa;
  gira senza bootstrap Laravel. `Modules/Xot/tests/Unit/Harness/NoConflictMarkersInCodeTest.php` sta nella stessa
  cartella.
- Gli altri documenti citano uno script `composer harness:check` come scorciatoia di questo comando; al 2026-11-24 non
  risulta definito in `laravel/composer.json`, quindi qui si usa il comando esplicito.
- Stato di `.harness/memory/lessons.md`: assente in questo checkout (`.harness/` contiene solo `bin/guard` e `runs/`),
  quindi la revisione sulle lezioni non è eseguibile finché il file non viene creato o ripristinato.

## Lezioni del 2026-12-23: più agenti sulla stessa richiesta

In `base_predict_fila5` la stessa richiesta è arrivata a tre agenti (due sessioni Claude e Codex) mentre girava il sync:
conflitti riaperti, due `composer update` possibili insieme, `docs/` rivendicate da due sessioni.

- Prima di scrivere: elencare le sessioni attive e i processi (`merge_remote_repo_2`, `composer`, `pest`, `phpstan`, `gc`).
- Un solo scrittore per area (`docs/`, `vendor/` e lock, ogni repo git). Chi non è lo scrittore legge soltanto.
- Indice git condiviso: niente commit, stash, reset o `merge --abort` mentre un altro risolve conflitti nello stesso repo.
- Il resoconto di un altro agente va verificato, e un fatto verificato prima va ricontrollato: cambia in pochi minuti.
- `docs-ceiling-100.py --apply` tronca i file in eccesso: ha già cancellato pagine protette (story bashscripts 0036).

## Più agenti sullo stesso working tree

Il 2026-12-23 la stessa richiesta è arrivata a tre agenti insieme (due sessioni Claude Code e Codex) sul medesimo tree.

- Prima di un'operazione che scrive (`docs/`, `composer.lock`, `vendor/`, risoluzione di conflitti) cercare processi con
  cwd nel progetto: `composer`, `pest`, `phpstan`, `merge_remote_repo`, script temporanei in `/tmp`.
- Un solo writer per area, dichiarato in una story; gli altri fanno verifica in sola lettura.
- Una risoluzione di conflitti "tutto da un lato" va ricontrollata: può scartare definizioni presenti solo nell'altro
  lato (successo con un helper di test, emerso solo da PHPStan).
- Una deroga a un controllo di sicurezza la decide l'utente, non l'agente e non un altro agente.


---

## Fonte: `docs/adr/0020-architecture-tests-pest-arch.md`

---
qmd: "adr pest arch architecture testing preset php security strict types xotbase services debito ignoring falsi verdi nwidart"
title: "ADR — Le regole di architettura si verificano con Pest arch(), con ambito esplicito e debito dichiarato"
type: decision
module: Xot
tags: [adr, architettura, pest, arch, ci, qualita]
created: 2026-11-18
updated: 2026-11-18
status: accepted
issues:
  - "progetto ospite #732"
  - "progetto ospite #733"
supersedes: 0019-architecture-rules-phparkitect.md
related:
  - ../../tests/Arch/ArchitectureTest.php
  - ../../tests/Arch/scope.php
---

# ADR: le regole di architettura si verificano con Pest arch()

## Contesto

Le regole di architettura (niente `Services`, mai estendere Filament direttamente ma `XotBase*`, moduli condivisi
agnostici, `declare(strict_types=1)`, niente funzioni di debug) erano scritte nella wiki e verificate da walker Pest fatti a
mano, ognuno col suo codice. Il plugin `pestphp/pest-plugin-arch` (5.0) e' gia' installato ma non era usato.
Documentazione: pestphp.com/docs/arch-testing.

Prima di affidargli le regole l'ho provato sul nostro layout (nwidart: un prefisso PSR-4 per modulo, temi registrati a
runtime). Pest arch e' affidabile solo se si evitano **cinque trappole**, tutte misurate il 2026-11-18 con una classe sonda
che viola la regola:

1. `expect('Modules')` non controlla nulla: Pest risolve i namespace dai prefissi PSR-4 e `Modules\` non lo e'.
   `expect('Modules')->not->toHaveSuffix('Service')` passava con 22 Service presenti.
2. I temi (`Themes\Sixteen`, `Themes\TwentyOne`) non sono nel merge-plugin di Composer: li registra a runtime
   `RegisterRuntimePsr4NamespacesAction`, che richiede l'applicazione. Senza applicazione ogni regola sui temi era vuota.
3. `expect([A, B])->not->toUse(X)` passa se **uno solo** dei target non usa X (`Blueprint::expectToUse` + l'opposto):
   un array nasconde le violazioni degli altri. Una sonda in Geo che usava il modulo del progetto ospite passava.
4. `->not->toUse('Themes')` non vede nulla per la stessa ragione del punto 1: la dipendenza va scritta coi prefissi veri.
5. `ignoring()` confronta per prefisso di stringa (`str_starts_with`): ignorare `...\Render\Block` nasconde anche
   `...\Render\Blocks`, ignorare `AIService` nasconde `AIServicePromptBuilder`.

PHPArkitect (ADR `0019-architecture-rules-phparkitect.md`) non ha le trappole 1, 2 e 5 e ha una baseline; il proprietario del
progetto ha scelto Pest, gia' installato e nella stessa suite, senza dipendenze nuove.

## Decisione

- Le regole stanno in `tests/Arch/` di ogni pacchetto: `Modules/Xot/tests/Arch/ArchitectureTest.php` per quelle comuni,
  `tests/Arch/` del modulo del progetto ospite per quelle che lo nominano (i moduli condivisi restano agnostici).
  Suite `Arch` in `laravel/phpunit.xml` (`Modules/*/tests/Arch`, `Themes/*/tests/Arch`): `vendor/bin/pest --testsuite=Arch`,
  ~25 secondi, nessuna applicazione e nessun database.
- `tests/Arch/scope.php` chiude le trappole:
  - l'ambito si costruisce dai `composer.json` dei pacchetti (`production_namespaces()`), mai `Modules`;
  - registra i prefissi dei temi letti dai loro `composer.json` (`register_theme_namespaces()`);
  - un test verifica che ogni namespace dell'ambito sia un prefisso PSR-4 visibile a Pest.
- Le regole con `not->toUse()` sono una per modulo (ciclo), con dipendenze scritte come prefissi veri.
- Regole attive: preset `php` e `security` di Pest (factory, seeder e test esclusi), `toUseStrictTypes`, niente classi in
  `*\Services`, moduli che non dipendono dai temi, otto famiglie Filament estese solo tramite la base Xot
  (`XOTBASE_FAMILIES`), e, nel modulo del progetto ospite, i moduli condivisi che non dipendono da lui.
- Pest non ha baseline: il debito di oggi e' `ARCH_DEBT`, classe per classe, e puo' solo scendere. Due test lo tengono
  onesto: ogni voce esiste ancora, e nessuna voce nasconde per prefisso una classe che non e' in lista (trappola 5).
- Ogni regola e' stata provata con una violazione iniettata (sonda) prima di essere considerata attiva.

## Driver della decisione

- Pest e' gia' il runner applicativo standard e non introduce un secondo
  strumento per le regole architetturali;
- le regole devono fallire in modo ripetibile sui namespace PSR-4 reali dei
  moduli nwidart;
- il debito legacy deve essere esplicito e non trasformarsi in falsi verdi.

## Alternative scartate

- **PHPArkitect**: niente trappole 1, 2 e 5, baseline nativa; scartato per non aggiungere una dipendenza quando Pest e' gia'
  installato e il proprietario lo preferisce. L'ADR resta come `superseded`.
- **Walker scritti a mano**: restano per cio' che non riguarda classi (documenti, nomi dei file `.md`, cartelle, symlink);
  per le classi ogni guardia reimplementava la lettura dei file.
- **Usare i preset `laravel` e `strict`**: `strict` impone `final` su tutte le classi (incompatibile con le basi `XotBase*`
  estese dai moduli); `laravel` impone metodi standard ai controller e conflitterebbe con le Action. Si prendono `php` e
  `security`.
- **`ListRecords → XotBaseListRecords`**: `ManageRecords` estende `ListRecords`, quindi ogni pagina corretta
  `XotBaseManageRecords` violerebbe la regola, e Pest non ha un «oppure». La famiglia e' fuori elenco.

## Conseguenze

- Debito misurato e visibile in `ARCH_DEBT` (2026-11-18): 12 classi con funzioni di debug, 33 con funzioni del preset
  `security` (quasi tutte `md5`/`uniqid`/`sha1` per chiavi non crittografiche), 3 senza `strict_types`, 22 classi in
  `Services` (#733), 3 estensioni dirette di Filament.
- Corretti subito: `Modules\UI\View\Components\Render\Block` mostrava ai visitatori il contenuto del blocco con `print_r`
  quando la vista mancava (ora solo vista e tipo); `Modules\AI\Services\AIService` usava `md5` per le chiavi di cache (ora
  `xxh128`; la cache AI si rigenera una volta).
- Una deprecazione di `mustache/mustache` (vendor, via `spatie/laravel-database-mail-templates`) compare nel preset `php`:
  non e' codice nostro e non fa fallire la suite.
- La suite `Arch` va nella matrice bloccante della CI. Al 2026-11-18 la CI del progetto ospite non partiva per il limite di spesa
  di GitHub Actions dell'account: finche' non riparte, si lancia a mano prima del push.
- Chi aggiunge una regola la prova con una sonda che la viola; chi aggiunge una voce di debito lo spiega nella PR.

## Conferma

- `vendor/bin/pest --testsuite=Arch` esegue la suite senza database;
- `tests/Arch/scope.php` verifica che ogni namespace controllato sia realmente
  visibile nell'autoload;
- i test di documentazione verificano che questa decisione resti collegata al
  modulo owner.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Arch/ArchitectureTest.php`: fallisce se una classe fuori da
  `ARCH_DEBT` (`Modules/Xot/tests/Arch/debt.php`) viola una regola; l'ambito sta in `Modules/Xot/tests/Arch/scope.php`.
- In revisione: una voce nuova in `debt.php` senza motivo nella PR si respinge.


---

## Fonte: `docs/adr/0021-auth-register-livewire-tenant-url-defaults.md`

---
title: "La registrazione pubblica non eredita il tenant URL di Filament"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-11-26
module: Xot
decision-makers: [team back office]
qmd: "auth register livewire tenant url defaults SetDefaultTenantForUrlsMiddleware referer livewire/update snapshot"
---

# La registrazione pubblica non eredita il tenant URL di Filament

> Comportamento del middleware `SetDefaultTenantForUrlsMiddleware`, valido per tutti i tenant che usano Xot.

## Contesto

La pagina pubblica `/{locale}/auth/register` è resa da Folio (tema Sixteen) e dal widget Filament di registrazione GDPR, il cui runtime tecnico è Livewire; non è un pannello Filament con tenant selezionato. Il middleware globale `SetDefaultTenantForUrlsMiddleware` imposta `URL::defaults(['tenant' => Filament::getTenant()])` per le rotte del pannello. Se quel default sopravvive nella richiesta GET iniziale e di nuovo nell'update Livewire, i due cicli vedono contesti di richiesta diversi e Livewire rifiuta lo snapshot inviato con `CorruptComponentPayloadException`. Come si evita senza toccare il comportamento di Filament e delle API tenant-aware?

## Driver della decisione

- mantenere stabile il contesto tecnico Livewire fra la GET iniziale e il POST di update;
- non modificare il comportamento di Filament o delle API tenant-aware;
- limitare il bypass al solo percorso pubblico dimostrato dai test.

## Alternative scartate

- rimuovere globalmente `URL::defaults(['tenant' => ...])`: romperebbe il pannello;
- risolvere il problema nel widget di registrazione duplicando la logica del middleware;
- disabilitare Livewire o la protezione dello snapshot.

## Decisione

La pagina pubblica `/{locale}/auth/register` e una richiesta `/livewire/update` il cui `Referer` è quella pagina non devono ereditare il default URL del tenant Filament. Il middleware globale azzera solo quel default (`URL::defaults(['tenant' => null])`) per questo flusso; ogni altra richiesta web o API mantiene il comportamento Filament esistente.

Il riconoscimento è ristretto: il path deve corrispondere a `#^/[a-z]{2}(?:-[A-Z]{2})?/auth/register/?$#`, direttamente o come path del `Referer` di `/livewire/update` (`app/Http/Middleware/SetDefaultTenantForUrlsMiddleware.php`: azzeramento a riga 37, `isFrontOfficeRegistrationRequest()` a riga 59, regex a riga 80).

## Conseguenze

- Buono: il ciclo pubblico di registrazione non eredita un tenant del pannello.
- Buono: le altre richieste conservano il comportamento storico.
- Cattivo: il riconoscimento del referer è ristretto e va aggiornato (e ritestato) quando cambiano le rotte auth o il prefisso locale.
- Cattivo: l'eccezione vive in un middleware globale di Xot, quindi vale per tutti i tenant anche se solo FixCity ha quella pagina.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Http/Middleware/SetDefaultTenantForUrlsMiddlewareTest.php`: il primo test (righe 14-23) verifica la richiesta iniziale a `/it/auth/register`, il secondo (righe 25-37) l'update `/livewire/update` con `Referer` della registrazione; entrambi si aspettano `tenant` a `null` nei default URL dopo un valore residuo.
- Il test non copre il caso opposto (una richiesta di pannello che conserva il tenant): è una regola di review. Proposta: un terzo test che chiami il middleware su una rotta non di registrazione.
- PHPStan del modulo (`cd laravel && vendor/bin/phpstan analyse Modules/Xot`) come gate sulle firme del middleware.


---

## Fonte: `docs/adr/0022-bashscripts-e-claude-fuori-dal-versionamento.md`

---
title: "ADR — bashscripts e .claude non si versionano nel root"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-24
module: Xot
decision-makers: [utente]
issues: [252]
tags: [adr, git, gitignore, bashscripts, claude, symlink, sync]
qmd: "bashscripts claude gitignore symlink git rm cached repo annidato bashscripts_fila5 gitmodules.ini sync indice working tree typechange"
related:
  - ./0018-agent-harness.md
  - ../../tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php
---

# `bashscripts` e `.claude` non si versionano nel repo root

## Contesto

`bashscripts/` è un repository a sé: ha il suo `.git` e il remote `git@github.com:laraxot/bashscripts_fila5.git`, che
`gitmodules.ini` (nel root) dichiara come percorso `bashscripts`. `.claude` è un symlink a `bashscripts/ai/.agents`.

Misurato il 24/11:

- L'indice del root conteneva **una sola voce** `bashscripts`, di tipo symlink (modo `120000`) verso
  `../base_ptvx_fila5/bashscripts/`, cioè verso la cartella di un **altro progetto**. Sul disco `bashscripts` è invece una
  cartella vera col proprio `.git`: indice e working tree non coincidevano, e ogni commit di sync (`.`) ritoccava la voce
  (l'ultimo, 35 minuti prima della misura).
- `.gitignore` aveva solo `bashscripts/`. Per git un symlink è un file e un pattern con la barra finale vale solo per le
  cartelle, quindi la regola non copriva proprio la voce tracciata. La convenzione del repo (vedi `.github/workflows/guard.yml`)
  è di scrivere **due righe per nome**: `nome/` e `nome`.
- `.claude` non aveva nessun file nell'indice ed era già coperto dalla regola `.claude`.
- Una riga del `.gitignore` (`laravel/bootstrap/cache/*bashscripts/`) era la fusione di due pattern senza a capo e non
  ignorava nulla: la cache di bootstrap è già coperta dal suo `.gitignore` con `*`.

## Driver della decisione

- Un solo proprietario per file: `bashscripts` ha già il suo repo; tracciarlo anche nel root crea due storie per lo stesso
  contenuto e fa ricadere i marker di conflitto di una sull'altra.
- Il root non deve puntare fuori dal progetto: un symlink verso `../base_ptvx_fila5/` rompe su qualunque macchina dove
  quel progetto non è accanto a questo.
- Indice e working tree devono coincidere: la differenza di tipo (symlink contro cartella) è rumore permanente nei commit
  automatici.

## Alternative scartate

- **Tenere il symlink tracciato**: lascia la dipendenza da un altro progetto e la differenza di tipo, e la sync continua
  a ricommitarlo.
- **Sottomodulo git** (voce gitlink): `gitmodules.ini` non è un `.gitmodules` e il modello di sync di questo progetto
  usa cloni indipendenti che seguono `dev`, non un commit fissato.
- **Tracciare i file di `bashscripts` nel root**: duplica il repo `bashscripts_fila5` e porta nel root i marker che
  l'altro repo, condiviso tra più progetti, riceve dal remoto.

## Decisione

Scelta: **il root non versiona né `bashscripts` né `.claude`**.

- `.gitignore` ha `bashscripts/` e `bashscripts` (cartella e symlink) e `.claude`.
- La voce `bashscripts` è tolta dall'indice con `git rm --cached bashscripts`: il disco non cambia, il repo annidato resta
  com'è.
- `.claude` resta un symlink locale a `bashscripts/ai/.agents`, fuori dal versionamento.

## Conseguenze

- Buono: un solo repo per `bashscripts`, nessun typechange nei commit automatici, nessun rimando a un altro progetto.
- Buono: la CI non cambia, perché `.github/workflows` non cita `bashscripts`.
- Cattivo: un clone nuovo del root non contiene `bashscripts` né `.claude`. Va clonato `bashscripts_fila5` in
  `bashscripts/` e ricreato il symlink `.claude` (`ln -s bashscripts/ai/.agents .claude`). Gli hook `pre-commit` e i
  comandi citati nelle docs funzionano solo dove `bashscripts` è presente.
- Cattivo: su una macchina dove `bashscripts` è ancora il symlink tracciato, il primo `git pull` della decisione lo
  toglie; se quella macchina lo usa va ricreato a mano.

## Conferma

```bash
git ls-files -s bashscripts | wc -l                 # 0
git ls-files .claude | wc -l                        # 0
git check-ignore -v bashscripts .claude             # entrambi coperti
git ls-files -c -i --exclude-standard | grep -E '^(bashscripts|\.claude)(/|$)'   # vuoto
```

- `Modules/Tenant/tests/Unit/TenantConfigTrackedTest.php` applica lo stesso criterio ai file di configurazione per tenant:
  nessun file tracciato è coperto da una regola ignore.

## Verifica

```bash
git ls-files -s bashscripts | wc -l                 # 0
git ls-files .claude | wc -l                        # 0
git check-ignore -v bashscripts .claude             # entrambi coperti
git ls-files -c -i --exclude-standard | grep -E '^(bashscripts|\.claude)(/|$)'   # vuoto
```

- `Modules/Tenant/tests/Unit/TenantConfigTrackedTest.php` applica lo stesso criterio ai file di configurazione per tenant:
  nessun file tracciato è coperto da una regola ignore.


---

## Fonte: `docs/adr/0029-no-shared-empty-route-file.md`

---
title: "Nessun file di route vuoto condiviso in Modules/Xot/routes/empty.php"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
module: Xot
decision-makers: [team back office]
supersedes: "0036-route-entrypoints-canonical-empty.md"
issues: []
qmd: "routes empty.php require base_path XotBaseRouteServiceProvider stub module"
---

# ADR: no shared `Modules/Xot/routes/empty.php`

> Decisione valida per tutti i tenant che usano Xot: riguarda i file `routes/web.php` e `routes/api.php` di ogni modulo.

## Contesto

`XotBaseRouteServiceProvider` carica sempre `routes/web.php` e `routes/api.php` del modulo (`Route::…->group($module_dir.'/../../routes/…')`). Alcuni moduli senza rotte tradizionali (UI, Lang, Cms api) avevano:

```php
require base_path('Modules/Xot/routes/empty.php');
```

spesso lasciato da un merge (`<<<<<<<` / `>>>>>>> laraxot/dev`). Secondo il testo originale di questo ADR il file `empty.php` **non esisteva** in Xot: il `require` era coupling falso e, se risolto verso quel lato, fatale a boot. Oggi il file esiste (vedi «Stato attuale»); la decisione non dipende da questo.

Domanda: come deve presentarsi un modulo che non registra rotte?

## Driver della decisione

- Nessuna dipendenza cross-modulo per zero comportamento: un modulo non deve richiedere un file di Xot per «non fare niente».
- Il boot non deve poter fallire per un path fantasma lasciato da un merge.
- Il provider comune assume che i due file esistano (`mapWebRoutes` / `mapApiRoutes`): vanno mantenuti.
- Una sola forma per tutti i moduli (KISS), senza eccezioni per-modulo.

## Alternative scartate

### File `empty.php` condiviso in Xot
- Pro: un solo stub.
- Contro: dipendenza cross-modulo per zero comportamento; path `base_path('Modules/Xot/…')` fragile fuori dal layout atteso; falsa sensazione di contratto.
- Perché no: KISS — un file locale vuoto basta.

### Omettere `routes/web.php` / `api.php`
- Pro: meno file.
- Contro: `XotBaseRouteServiceProvider::mapWebRoutes` / `mapApiRoutes` falliscono se il path manca.
- Perché no: il provider assume i file.

### Disabilitare map* per moduli Folio-only
- Pro: niente stub.
- Contro: eccezioni per-modulo, regressioni già viste quando map* erano commentati (rotte User/socialite mancanti).
- Perché no: stub locale è più economico e uniforme.

## Decisione

1. **Vietato** `require` / `include` di un file rotte condiviso “vuoto” sotto Xot (o altro modulo).
2. Se il modulo non registra rotte: lasciare `routes/web.php` / `routes/api.php` **presenti e minimi** (`declare(strict_types=1);` + commento opzionale). `Route::group` su un file PHP senza `Route::` è già “vuoto”.
3. Non creare `Modules/Xot/routes/empty.php` per “sistemare” i require: sarebbe nascondere il sintomo.

## Conseguenze

- Buono: niente fatale su require fantasma; niente coupling Xot per il nulla; marker di conflitto rimossi nei route file toccati.
- Cattivo: ogni modulo tiene due stub anche se “vuoti” (già vero per Activity/Tenant/Rating).
- Cattivo: la decisione è scritta ma due test la contraddicono (vedi «Stato attuale»).

## Stato attuale

Misurato il 2026-11-26 leggendo il sorgente (Pest non eseguito in questa passata):

- `Modules/Xot/routes/empty.php` **esiste** (aggiunto il 2026-11-24, `return [];` a riga 10); il suo docblock (riga 8) rimanda ancora all'ADR 0036, superseded da questo.
- `Modules/Xot/tests/Unit/Routing/CanonicalEmptyRouteEntrypointsTest.php:22-25` **impone ancora** il `require base_path('Modules/Xot/routes/empty.php');` che questo ADR vieta, in 9 file (righe 10-18: `Job/routes/web.php`, `Lang`, `Media`, `Rating`, `UI` per `api.php` e `web.php`), e alle righe 28-29 che `empty.php` contenga `return [];`. Nessuno dei 9 file contiene oggi quel `require` (grep sulle stringhe esatte), quindi il test fallisce già sul primo file, `Job/routes/web.php`.
- `Modules/Xot/tests/Unit/Architecture/NoSharedEmptyRouteFileTest.php:16-23` impone il contrario (nessun `Modules/*/routes/*.php` contiene `Xot/routes/empty`) ed è il test di questo ADR (riga 6). **I due test si contraddicono.** Inoltre confronta una sottostringa, quindi trova anche il commento «Never require Modules/Xot/routes/empty.php» già scritto in `Modules/Fixcity/routes/web.php:8`, `Modules/Media/routes/web.php:8` e `Modules/Media/routes/api.php:8`: fallisce proprio sui moduli già riallineati.
- `Modules/Fixcity/routes/web.php` è **già riallineato** alla decisione: `declare(strict_types=1);` più un commento, nessun `require` (righe 3-9).

La decisione resta valida. Da fare, a cura di chi possiede i test di guardia di Xot (non toccati in questa passata): rimuovere o riscrivere `CanonicalEmptyRouteEntrypointsTest` (appartiene alla 0036, superseded) e far cercare a `NoSharedEmptyRouteFileTest` un `require`/`include` reale (regex sul codice) invece della sottostringa nei commenti.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Architecture/NoSharedEmptyRouteFileTest.php`: oggi rosso per i commenti sopra, non per un `require` reale.
- `cd laravel && rg -n "^\s*(require|include)(_once)?\b.*Xot/routes/empty" Modules/*/routes`: deve restare vuoto (cerca solo codice, non i commenti; misurato il 2026-11-26: nessun risultato).
- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Routing/CanonicalEmptyRouteEntrypointsTest.php`: **non** è una conferma di questo ADR; è la prova opposta, da eliminare (vedi «Stato attuale»).

## Collegamenti

- Loader: `app/Providers/XotBaseRouteServiceProvider.php`
- Story BMAD citata dalla versione precedente (`0107-no-shared-empty-route-file.story.md`): non presente in `docs/bmad/stories/` il 2026-11-26.
- Sostituisce: [0036](decisions-01.md)


---

## Fonte: `docs/adr/0034-pest-testcase-binding-per-file.md`

---
qmd: "adr pest testcase binding uses per file Pest.php modulo uses()->in TestCaseAlreadyInUse test-directory redundantLocalUse"
title: "ADR — Il TestCase di modulo si lega in ogni file di test, mai con uses()->in() nel Pest.php del modulo"
type: decision
module: Xot
tags: [adr, pest, test, testcase, phpstan]
created: 2026-11-19
updated: 2026-12-09
status: "superseded by ADR-0007"
related:
  - ../../tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php
  - ../../../Rating/docs/testing-and-coverage.md
superseded_by: 0007-module-local-pest-testcase-binding.md
---

> Superseded da [0007-module-local-pest-testcase-binding.md](decisions-01.md): stessa decisione (TestCase Pest legato per file); questo file resta come evidenza storica con le misure del 2026-11-19. Nessuna decisione nuova: il canonico prevale, questo file non va esteso.

# ADR: il TestCase si lega per file

## Contesto

I test di un modulo si lanciano in due modi, e i due leggono configurazioni diverse:

| Come | Quale `Pest.php` gira |
|---|---|
| `vendor/bin/pest Modules/<M>/tests/...` (runner di root, CI, `pest-scratch-db.sh`) | solo `laravel/tests/Pest.php` |
| `vendor/bin/pest --test-directory=Modules/<M>/tests ...` | quello del modulo |

Con un `uses(TestCase::class)->in('Feature', 'Unit')` nel `Pest.php` del modulo:
- col runner di root il binding **non avviene**: i test che usano metodi del TestCase
  (`$this->createTestUser()`, `mockService()`, ...) falliscono senza applicazione
  ("Target class [config] does not exist"), e nessuno se ne accorge finché non li si esegue;
- con `--test-directory` il binding si somma a quello dei file che lo dichiarano già:
  `TestCaseAlreadyInUse`, la suite non parte (Cms, Notify, Xot nella baseline del 2026-10-26);
- il plugin PHPStan di Pest legge il `Pest.php` del modulo e segnala come ridondanti
  (`pest.config.redundantLocalUse`) proprio i binding per file che servono.

Misurato il 2026-11-19: Cms, Tenant e Rating avevano quel binding; 53 file lo usavano senza legare
nulla. Tolto il binding dal `Pest.php` e aggiunto ai file, 110 test che non partivano passano.

## Decisione

- Ogni file di test che usa l'applicazione o i metodi del TestCase del modulo dichiara
  `uses(\Modules\<M>\Tests\TestCase::class);` (eventualmente con `->group(...)`).
- Il `Pest.php` di un modulo o tema contiene solo helper ed espansioni; mai `uses(...)->in(...)` né
  `pest()->extend(...)->in(...)`. Se gli helper servono al runner di root, li include
  `laravel/tests/Pest.php` con `require_once` (come Geo e Gdpr).
- Segnale in PHPStan: `Call to an undefined method PHPUnit\Framework\TestCase::<helper>()` in un test
  vuol dire che il file non lega il proprio TestCase.

## Driver della decisione

- runner root e runner locale devono produrre lo stesso bootstrap;
- il contesto applicativo deve essere visibile nel file che lo richiede;
- il controllo statico deve risolvere il TestCase corretto senza configurazione
  globale implicita.

## Alternative scartate

- **Binding solo nel `Pest.php` del modulo**: non gira col runner di root, che è quello usato da CI e
  dagli agenti.
- **Binding nel `laravel/tests/Pest.php` per cartella** (`uses(...)->in('../Modules/Cms/tests')`):
  un file di root che conosce ogni modulo, e torna il doppio binding con `--test-directory`.

## Guardia

## Conferma

`Modules/Xot/tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php` controlla che i bootstrap dei
moduli non registrino un TestCase globale. I test applicativi modificati sono
verificati con il runner Pest dal contesto `laravel/`.

## Conseguenze

Il binding per file rende i test eseguibili nello stesso modo dal runner root e dal runner locale del modulo.

`Modules/Xot/tests/Unit/ModulePestBootstrapDoesNotBindTestCaseTest.php` fallisce se un `Pest.php` di
modulo o tema torna a legare un TestCase.


---

## Fonte: `docs/adr/0036-route-entrypoints-canonical-empty.md`

---
title: "Xot — entrypoint route no-op canonico"
type: decision
status: superseded
module: Xot
created: 2026-11-23
updated: 2026-11-24
issue: "#92"
qmd: "route entrypoints canonical empty entrypoint noop"
superseded_by: "0029-no-shared-empty-route-file.md"
---

# ADR: entrypoint route no-op canonico

> **Superseded** da [0029-no-shared-empty-route-file.md](decisions-01.md): non creare `Modules/Xot/routes/empty.php`; stub locale minimo per modulo.

## Contesto

Alcuni moduli includono `Modules/Xot/routes/empty.php` quando non espongono route proprie. Senza questo file il bootstrap dell'applicazione fallisce prima dei test e delle richieste HTTP.

I moduli caricati da `XotBaseRouteServiceProvider` devono mantenere i propri file `routes/api.php` e `routes/web.php`, anche quando non espongono route. Molti di questi file contenevano lo stesso boilerplate o nessuna dichiarazione attiva, duplicando testo senza aggiungere comportamento.

## Driver della decisione

- preservare i percorsi attesi dal provider comune;
- eliminare il boilerplate duplicato senza cambiare prefissi, middleware o nomi;
- non accorpare route di domini diversi in un modulo che non ne è owner;
- tenere separati i contratti attivi di ogni modulo.

## Decisione

Il file esiste in `Modules/Xot/routes/empty.php`, contiene solo il return di un array vuoto e viene riusato dagli entrypoint dei moduli privi di route.

I soli entrypoint privi di dichiarazioni attive e duplicati tra moduli delegano a `Modules/Xot/routes/empty.php`. Il provider continua a caricare il percorso route del modulo; l'entrypoint canonico restituisce un array vuoto e non registra route. Le route attive, i file speciali e `Modules/User` restano esclusi da questa consolidazione.

## Alternative scartate

- Duplicare un file vuoto in ogni modulo: crea più fonti di verità.
- Eliminare i `require` o gli entrypoint: il provider comune li carica per percorso e amplia il cambiamento.
- Spostare route attive nel modulo Xot: violerebbe l'ownership.
- Modificare `XotBaseRouteServiceProvider`: scope più ampio e rischio sui moduli attivi.

## Conseguenze

- Il caricamento delle route è deterministico anche per i moduli senza endpoint; il file non registra route e non produce effetti collaterali.
- Gli entrypoint vuoti restano presenti e rispettano il contratto del provider comune.
- Il comportamento delle route attive non cambia: la consolidazione riguarda solo file senza dichiarazioni attive.
- Il test di routing va aggiornato quando nasce un nuovo entrypoint vuoto o cambia l'ownership di una route.

## Conferma

- `Modules/Xot/tests/Unit/Routing/CanonicalEmptyRouteEntrypointsTest.php` verifica che ogni entrypoint consolidato deleghi al file canonico e che il file canonico non registri route.
- `php artisan --version` deve completare il boot senza errore di file mancante.


---

## Fonte: `docs/adr/0037-translation-key-protocol.md`

---
title: "ADR — Protocollo delle chiavi di traduzione"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-23
decision-makers: [Xot, Lang]
issues: []
qmd: "translation key protocol protocollo chiavi traduzione"
---

# ADR: protocollo delle chiavi di traduzione

## Contesto

Le chiavi di traduzione sono un contratto fra codice, cataloghi Laravel e
strumenti che generano o verificano i testi. Una forma abbreviata può sembrare
valida, ma può risolvere un array invece di una stringa, stampare la chiave
grezza o impedire al catalogo owner di essere trovato. Per esempio,
`trade::widgets.signal.none_value` non contiene il tipo della stringa foglia.

La decisione risponde alla domanda: quale struttura deve avere una nuova chiave
per essere deterministica, traducibile e verificabile?

## Driver della decisione

- Il namespace identifica il modulo o il tema proprietario.
- Il primo segmento dopo `::` identifica sempre il file lingua Laravel.
- La struttura deve distinguere collezione, chiave e tipo della stringa.
- Il catalogo deve restare coerente fra `it`, `en`, `de` ed `es`.
- Le chiavi devono essere compatibili con il flusso di generazione e controllo di Lang.

## Alternative scartate

- Chiavi brevi come `trade::widgets.signal.none_value`: manca il tipo finale e
  la forma non distingue in modo esplicito una foglia da un gruppo.
- Frasi italiane usate direttamente come chiavi: non hanno owner, struttura o
  garanzia di copertura linguistica.
- Un namespace tecnico diverso dal modulo/tema owner: nasconde la proprietà
  del testo e duplica i cataloghi.
- Correggere ogni chiave aggiungendo segmenti senza leggere il file lingua:
  il nome corretto dipende dalla struttura effettiva del catalogo.

## Decisione

Una chiave nuova deve seguire questa forma canonica:

```text
<namespace>::<file>.<collection>.<key>.<type>
```

Esempio:

```blade
{{ __('trade::widgets.signal.none_value.label') }}
```

Questo esempio è valido solo se esiste una struttura equivalente a:

```php
// Modules/Trade/lang/it/widgets.php
return [
    'signal' => [
        'none_value' => [
            'label' => '...',
        ],
    ],
];
```

La regola operativa è quindi:

1. individuare il namespace owner (`<modulo>` minuscolo o `pub_theme` per il
   tema attivo);
2. leggere il file lingua e usare il suo nome come `<file>`;
3. scegliere una collezione semantica coerente con i cataloghi fratelli;
4. scegliere la chiave dell'elemento;
5. terminare con un tipo esplicito (`label`, `title`, `description`,
   `placeholder`, `tooltip`, `helper_text`, `message`, `aria_label`, `alt` o
   quello già adottato dal catalogo);
6. aggiungere la stessa foglia a tutte le lingue supportate, conservando i
   placeholder.

Il protocollo vale per Blade, PHP, configurazione e componenti Filament. Le
viste di un tema usano `pub_theme::` quando il testo appartiene al tema attivo;
una vista di modulo non deve spostare nel tema una traduzione di dominio.

## Conseguenze

- Le chiavi sono più lunghe, ma il loro owner e il tipo restituito sono
  leggibili senza indovinare.
- Una chiave malformata viene corretta alla sorgente del catalogo, non aggirata
  con fallback o testo hardcoded.
- Le correzioni devono verificare sia il codice chiamante sia il file lingua;
  il solo conteggio dei segmenti non dimostra che la foglia esista.
- I cataloghi legacy possono contenere forme più brevi: non si rinominano in
  modo massivo senza una migrazione coordinata e una verifica dei riferimenti.

## Conferma

- Durante la review, ogni chiave nuova viene scomposta nei cinque elementi:
  namespace, file, collezione, chiave e tipo.
- Si verifica che la foglia risolva una stringa e non un array.
- Si controllano i cataloghi delle lingue supportate e le occorrenze con:

  ```bash
  rg "__\\(|trans\\(" Modules Themes
  ```

- Le modifiche al codice aggiungono un `@see` al documento owner; le modifiche
  a un'Action con effetti collaterali mantengono anche il relativo `@contract`.

## Verifica

Solo revisione: non è stato individuato un test automatico che controlli la forma delle chiavi di traduzione
(controllato il 2026-11-24: nessun file PHP di moduli o temi cita questo ADR). Il controllo ripetibile è la scomposizione in cinque elementi
descritta in Conferma e la ricerca delle occorrenze con `rg "__\\(|trans\\(" laravel/Modules laravel/Themes`; il
debito è dichiarato: una regola eseguibile sulla struttura delle chiavi va scritta da chi possiede i cataloghi (Lang).


---

## Fonte: `docs/adr/0039-bmad-stories-use-madr.md`

---
title: "Le story BMAD usano MADR (stesso spirito del template ADR dell'harness)"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-12-09
module: Xot
decision-makers: [Xot]
qmd: "ADR 0039 BMAD stories MADR template 0000-template.story migrate on touch"
note: "Regola 2 (intestazioni italiane per gli ADR) superata da 0049: gli ADR nuovi usano MADR 4.0.0 inglese. La clausola sul nome file (solo kebab, senza prefisso numerico) è superata da 0040; le regole sul corpo MADR restano."
superseded_by_filename: ./0040-bmad-stories-numbered-filenames.md
related:
  - ../stories/0000-template.story.md
  - ../bmad/stories/bmad-stories-madr-format.story.md
  - ./0000-template.md
  - ./0040-bmad-stories-numbered-filenames.md
  - ./0049-adopt-madr-4.md
  - ../../../../../bashscripts/ai/wiki/memories/bmad-stories-madr-format.md
---

# Le story BMAD usano MADR (stesso spirito del template ADR dell'harness)

> Regola valida per tutti i tenant che usano Xot: vale per le story di ogni modulo e tema.

## Contesto

Le story BMAD dei vari moduli usavano forme ad hoc (Fact-gate / Fix / Verifica, prosa libera in italiano, prefissi numerici di epic). Agenti e persone non potevano scorrere una story come scorrono un ADR. Come rendiamo ogni story nuova o modificata leggibile nello stesso formato di decisione, senza inventare un secondo albero di documenti?

## Driver della decisione

- Stesso spirito del template ADR dell'harness (Contesto → Driver → Opzioni → Esito → Conseguenze → Conferma).
- Le story restano nelle cartelle esistenti `docs/bmad/stories/` (o `docs/stories/`): nessuna cartella nuova.
- Il corpo deve coincidere con il MADR dell'harness (la politica sul nome file è stata separata in 0040).
- Il debito legacy si migra quando si tocca il file (boy-scout), non con una riscrittura di massa.
- Fact-gate / Fix / Pest si mappano senza perdita su MADR più estensioni BMAD.

## Alternative considerate

- Lasciare a ogni autore la propria forma libera.
- Inventare uno schema solo-BMAD scollegato da MADR.
- Imporre un prefisso numerico su ogni story — **decisione sul corpo rinviata; il nome file è deciso in [0040](decisions-01.md)**.
- **Adottare l'ordine di sezioni MADR inglese per le story, con le estensioni BMAD dopo Confirmation, e come fonte unica il template Xot `0000-template.story.md`** (scelta).

## Decisione

Scelta: **adottare l'ordine di sezioni MADR inglese per tutte le story BMAD nuove o modificate**, perché riusa il modello mentale dell'harness che gli agenti già conoscono per gli ADR e vive nell'albero `docs/bmad/` di Xot.

Regole:

1. Ogni story **nuova** o **modificata** sotto `Modules/*/docs/stories/` o `Modules/*/docs/stories/` (e gli equivalenti dei temi) segue [0000-template.story.md](domain-09.md#0000-template-story-db2282d44a).
2. Sezioni obbligatorie del corpo (intestazioni inglesi, per stabilità del grep): Context and Problem Statement, Decision Drivers, Considered Options, Decision Outcome, Consequences, Confirmation; poi le estensioni BMAD Acceptance Criteria ed Esito. Le intestazioni inglesi valgono per le **story**; ~~gli **ADR** usano le intestazioni italiane~~ — **superata da [0049](decisions-01.md)**: anche gli ADR nuovi usano le intestazioni MADR 4.0.0 inglesi; gli italiani legacy si migrano al tocco.
3. **Legacy:** si migra al template quando il file viene toccato; nessuna riscrittura obbligatoria della flotta.
4. **Nome file (superata):** la regola kebab-only / senza prefisso numerico che stava qui è **superata da [0040](decisions-01.md)** — le nuove story usano `NNN-slug.story.md`; le legacy a quattro cifre e `0000-template.story.md` restano compatibili.
5. Le regole sul nome degli ADR (`NNNN-slug.md`) non cambiano: vedi [0000-template.md](decisions-01.md) e la memoria `adr-numbered-madr-template`.

## Conseguenze

- Buono: story e ADR condividono una grammatica di lettura; Fact-gate corrisponde a Contesto + Driver, Fix a Esito della decisione, Pest a Conferma/Esito.
- Buono: la fonte unica è un solo template sotto Xot BMAD; i moduli lo linkano, non lo copiano.
- Cattivo: modificare una story legacy costa prima un passaggio di formato.
- Cattivo: le intestazioni inglesi stonano accanto alla prosa italiana; si mantiene italiano per UI e lang, inglese per le intestazioni MADR delle story.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`: il test «ogni BMAD story ha le sezioni MADR obbligatorie» (riga 110) controlla le sei intestazioni inglesi in ogni `*.story.md` di `Modules/*/docs/bmad/stories`, `Modules/*/docs/stories` e degli stessi percorsi nei temi (esclusi `0000-template.story.md`, `README.md`, `INDEX.md`, `index.md`).
- Non controllati dal test: Acceptance Criteria ed Esito, e il legame fra la chiave di `docs/sprint-status.yaml` e una story in formato MADR. Sono regole di review.
- In review: respingere una story che inventa un template parallelo fuori da `0000-template.story.md`.


---

## Fonte: `docs/adr/0040-bmad-stories-numbered-filenames.md`

---
title: "Le story BMAD usano nomi numerati (NNN-slug.story.md)"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-12-01
module: Xot
decision-makers: [Xot]
qmd: "ADR 0040 BMAD story basename NNN-slug.story.md per-module sequence template exception supersedes 0039 filename"
related:
  - ./0039-bmad-stories-use-madr.md
  - ../stories/0000-template.story.md
  - ../bmad/stories/0044-bmad-stories-numbered-filenames.story.md
  - ./0000-template.md
  - ../../../../../bashscripts/ai/wiki/memories/bmad-stories-madr-format.md
  - ../../../../../bashscripts/ai/wiki/memories/adr-numbered-madr-template.md
---

# Le story BMAD usano nomi numerati (NNN-slug.story.md)

> **2026-12-13:** cartelle, numero di cifre e divieto di rinomina superati da [0055](decisions-02.md): ogni story, in ogni cartella di story, comincia con `NNNN-`.
>
> **2026-12-16:** le cartelle di story sono superate da [0059](decisions-02.md): solo `docs/stories/`, `docs/bmad/stories/` non si usa più.

> Regola valida per tutti i tenant che usano Xot: la sequenza numerica è per cartella di modulo o tema, non globale.

## Contesto

L'ADR [0039](decisions-01.md) ha fissato il **corpo** delle story BMAD su MADR, ma ha lasciato i basename come kebab libero `slug.story.md`. Gli ID delle story mescolavano prefissi di epic (`5.255-…`), date e slug non ordinabili, quindi gli agenti non potevano citarle né ordinarle in modo stabile. Come rendiamo il basename di una story scorrevole e citabile quanto un ADR, senza inventare un secondo albero di documenti?

## Driver della decisione

- Stesso spirito dell'ADR dell'harness: un prefisso numerico stabile precede il titolo.
- ID numerico stabile per la sequenza del modulo (o tema) proprietario, non un contatore globale del monorepo.
- Restano le regole sul corpo MADR di 0039; cambia solo la **clausola sul nome file** di 0039.
- Il debito legacy si migra al tocco o con un passaggio di rinomina, non con una riscrittura silenziosa della storia nel mezzo di una modifica.
- L'eccezione del template deve restare individuabile come `0000-template.story.md`.

## Alternative considerate

- Mantenere il solo kebab `slug.story.md` (regola sul nome di 0039).
- Numeri di story globali su tutto il monorepo.
- Riusare i prefissi epic/punto (`5.255-…`) come unico schema.
- **Richiedere `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/` per le nuove story, con eccezione `0000-template.story.md` e compatibilità per le legacy a quattro cifre** (scelta).

## Decisione

Scelta: **ogni nuova story BMAD DEVE essere `NNN-titolo-con-trattini.story.md` e rispettare `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/`**, perché dà un ID citabile stabile e limita la sequenza alla cartella del modulo o tema proprietario. Le story già migrate a quattro cifre restano valide come legacy.

Regole:

1. Le story BMAD **nuove** di modulo o tema vivono in `Modules/*/docs/bmad/stories/` o `Themes/*/docs/bmad/stories/`; quelle cross-module vivono in `docs/bmad/stories/`. `docs/stories/` resta legacy e non ospita nuove story BMAD.
2. Nelle cartelle canoniche si usa il prossimo `NNN` libero per owner (3 cifre con zeri), poi slug kebab e suffisso `.story.md`. Il gate accetta anche `^\d{4}-...` per le story legacy già migrate.
3. **Eccezione:** `0000-template.story.md` (e le copie di modulo con quel solo nome). Nessun altro `0000-*.story.md` per i lavori.
4. **Legacy:** le story già rinominate a quattro cifre restano valide; non si rinumerano in massa e il lavoro nuovo non inventa mai `slug.story.md` solo kebab.
5. Il corpo resta MADR come in [0039](decisions-01.md) e in [0000-template.story.md](domain-09.md#0000-template-story-db2282d44a).
6. Questo ADR **supera la clausola sul nome file** di 0039 (kebab-only / senza `NNNN`). 0039 resta accettato per l'ordine delle sezioni MADR.

## Conseguenze

- Buono: ogni story nuova ha un prefisso numerico breve e citabile (`Modulo/NNN-slug`).
- Buono: le sequenze per modulo evitano conflitti di numero fra moduli.
- Cattivo: gli agenti devono cercare il prossimo `NNN` libero nella cartella proprietaria prima di creare una story, e due agenti in parallelo possono scegliere lo stesso numero.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`: il test controlla le directory canoniche `docs/bmad/stories` di moduli, temi e root; accetta i nomi nuovi a tre cifre, le legacy a quattro cifre e `0000-template.story.md`.
- Il test non controlla l'unicità del numero dentro la cartella: nessuna conferma automatica oggi; proposta: un test che segnali due story con lo stesso prefisso nella stessa cartella.
- In review: respingere una story nuova con un nome kebab libero.

## Chiarimento 2026-12-01

La story Quaeris MFA usa correttamente `001-` perché la sequenza canonica di
`docs/bmad/stories/` parte da `001` quando non esistono numeri precedenti in
quella cartella. I nomi legacy a quattro cifre restano validi; non si spostano
o rinumerano in massa. Le sezioni `### Consequences` e `### Confirmation` sono
sotto `## Decision Outcome`, come richiede il template MADR.


---

## Fonte: `docs/adr/0041-no-docs-archive-folders.md`

---
title: "Nessuna cartella di archivio nei docs: il ripristino passa da Git"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-11-26
module: Xot
decision-makers: [Xot]
qmd: "ADR 0041 no docs archivio archive _archive backup historical ripristino da storia git"
related:
  - ./0005-owner-local-documentation.md
  - ./0040-bmad-stories-numbered-filenames.md
  - ../../../../../bashscripts/ai/wiki/memories/docs-second-brain.md
---

# Nessuna cartella di archivio nei docs: il ripristino passa da Git

> Regola valida per tutti i tenant che usano Xot: vale per `docs/` di ogni modulo e tema.

## Contesto

Agenti e persone continuano a creare `docs/archivio/`, `docs/archive/`, `docs/_archive/` (e simili) come discariche «sicure» di `.md` superati. Quegli alberi gonfiano il tetto dei docs, duplicano la storia di Git e diventano una seconda fonte di verità che nessuno cura. Come vietiamo le cartelle di backup dei documenti senza perdere la recuperabilità?

## Driver della decisione

- Ordine dell'utente: niente `archivio` né discariche in stile archivio; il ripristino si fa con Git.
- KISS / DRY: un solo albero `docs/` vivo per modulo o tema.
- Tetto di ≤100 `.md` per `docs/` (campagna ADR / story 0174).
- Far rispettare il divieto con `.gitignore`, perché le cartelle non rientrino nell'indice senza che nessuno se ne accorga.

## Alternative scartate

- Tenere le cartelle di archivio con dei rimandi (stub) — scartata: seconda fonte di verità.
- Mettere in quarantena fuori da `docs/` — scartata: resta una discarica.
- **Vietare le cartelle con nome da archivio sotto `docs/`; la storia è Git** — scelta.

## Decisione

Scelta: **non creare né tenere cartelle di archivio della documentazione sotto `Modules/*/docs` e `Themes/*/docs`**.

Nomi di cartella vietati (a qualsiasi profondità sotto `docs/`):

- `archivio`, `archive`, `_archive`, `archived`
- `historical`, `backup`, `backups`

Ammesso altrove:

- la storia di Git: si legge una versione passata con `git show <revisione>:<percorso>`;
- sintesi e digest per argomento che sono documenti **vivi** e curati (non chiamati come alberi di archivio);
- gli stub ADR `superseded` che puntano a un canonico numerato (non sono una cartella di archivio).

Applicazione:

1. Eliminare gli alberi vietati esistenti (il contenuto è recuperabile dalla storia di Git).
2. Il `.gitignore` di ogni modulo o tema ignora quei percorsi sotto `docs/`.
3. Regola Cursor e memoria del second brain `no-docs-archive-folders`.

## Conseguenze

- Buono: i docs restano aggiornati, il tetto è controllabile e il ripristino passa da Git.
- Cattivo: gli agenti devono smettere di «parcheggiare» gli `.md` in archivio (attenuato dal `.gitignore` e da questo ADR).
- Cattivo: `.gitignore` nasconde il contenuto ma non impedisce la cartella sul disco, quindi il divieto non si vede finché qualcuno non lancia il controllo (vedi «Stato attuale»).

## Stato attuale

Misurato il 2026-11-26:

- Il comando di Conferma sotto restituisce **15 cartelle** sotto `laravel/Modules`: `Cms` (`sections/archive`, `migrations/archive`, `wiki/_archive`, `themes/archive`), `Fixcity` (`bmad/_archive`), `Geo` (`amministrazione/backup`, `wiki/_archive`, `docs/wiki/_archive`), `Job` (`_integration/archive`, `wiki/_integration/archive`), `Media` (`_integration/archive`, `wiki/_archive`, `wiki/_integration/archive`), `User` (`fixes/archive`) e `Xot` (`docs/consolidated/archive`). Quasi tutte contengono file tracciati (per esempio `Fixcity/docs/bmad/_archive`: 7 su 7; `Cms/docs/sections/archive`: 6 su 6).
- In Xot, `docs/consolidated/archive` ha 10 file e nessuno tracciato: li nasconde il `.gitignore` (`docs/**/archive/`, riga 54), ma la cartella esiste sul disco.
- `Modules/Xot/.gitignore` contiene le voci richieste (righe 224-231 e 242-243: `archivio`, `_archive`, `*backup*`, `historical`).
- `.cursor/rules/no-docs-archive.mdc`, citato dalla versione precedente come regola Cursor, **non esiste**: `.cursor` è un link a `bashscripts/ai/.agents`, e `.cursor/rules/` (80 file) non contiene nessun file `.mdc` né un file con «archiv» nel nome.
- Il puntatore di root `docs/adr/0006-no-docs-archive-folders.md` (citato in `index.md` e `INDEX.md` di questa cartella) non esiste.

La decisione resta valida; lo stato reale è debito: le cartelle fuori da Xot appartengono a moduli altrui e non si toccano da qui, e per quelle tracciate serve prima la mappa dei link che le citano.

## Aggiornamento 2026-11-30: perimetro esteso ai root di modulo e tema

Ordine dell'utente: «cartelle di archivio tipo "archive" vanno eliminate». Il divieto vale **anche fuori da `docs/`**: il consolidamento docs (#63, tetto ≤100 `.md`) aveva creato `<modulo>/archive/docs-legacy/` e `<tema>/archive/docs-legacy/`, che il test non vedeva perche' controllava solo i percorsi sotto `docs/`.

Fatto il 2026-11-30:

- Eliminate **19 cartelle di primo livello** (`Modules/{Blog,Cms,Comment,Fixcity,Geo,Lang,Notify,User,Xot}/archive`, `Themes/{Barthelemy,Civic,Sixteen,TwentyOne}/archive` e le sei sotto `docs/`), 26 contando le annidate: circa 220 MB (152 MB solo `Themes/Sixteen/archive`, di cui 1556 JSON di `graphify-out`, output rigenerabile).
- Ripristino: la storia di ciascun repo annidato (`git show <revisione>:<percorso>`). `Themes/Barthelemy` non ha repo proprio: la storia e' nella radice.
- Verificato prima di cancellare: i `.md` presenti solo su disco (ignorati) esistono tutti nella storia git, **tranne 52 file di `Notify/archive`** (stories, manuali, phpstan). Salvati fuori dal progetto in `~/notify-archive-orphans-not-in-git.tar.gz` (2,6 MB); si possono eliminare quando si vuole.
- `NoDocsArchiveFoldersTest` controlla ora anche `Modules/<M>/<nome>` e `Themes/<T>/<nome>` per i nomi vietati.

Debito lasciato (misurato dopo la cancellazione):

- **2496 link `.md` morti in 142 documenti vivi** verso le cartelle eliminate (User 1512, Xot 482, TwentyOne 147, Civic 68, Fixcity 58, Geo 58, Cms 46, UI 25). Riparabili in modo meccanico (togliere il link e tenere il testo), da fare con la mappa dei link e senza toccare file in modifica altrui.
- **670 `@see`/`@contract` nel codice** puntano a documenti che non esistono dove dichiarato; **540** esistevano solo nell'archivio (Lang, Cms, Notify le piu' colpite). Erano gia' rotti dal consolidamento #63; ora il testo e' solo nella storia git. Da decidere: ripristinare i documenti referenziati in `docs/` (spingendo oltre il tetto ≤100) o riscrivere i riferimenti.
- Resta un'unica cartella vietata: `Geo/docs/amministrazione/backup/` (guida «Backup il progetto»). E' documentazione di una funzione, non un archivio, ma il nome `backup` e' nell'elenco: serve rinominarla (4 documenti la citano) o restringere l'elenco.

## Conferma

- Da `laravel/`: `find Modules Themes -type d \( -name archivio -o -name archive -o -name _archive -o -name archived -o -name historical -o -name backup -o -name backups \) -path '*/docs/*'` deve restare vuoto (oggi: 15 risultati, vedi «Stato attuale»; al 2026-11-30 resta solo `Geo/docs/amministrazione/backup`).
- Il `.gitignore` del modulo contiene il blocco di ignore: `grep -n "ADR Xot 0041" Modules/Xot/.gitignore` trova la riga 227 (presente il 2026-11-26).
- `Modules/Xot/tests/Unit/Docs/NoDocsArchiveFoldersTest.php` esegue il controllo (sotto `docs/` e, dal 2026-11-30, anche nei root di modulo e tema) e verifica le voci del `.gitignore` di Xot. Oggi e' rosso per la sola `Geo/docs/amministrazione/backup`.


---

## Fonte: `docs/adr/0042-laravel-day-harness-adoption-boundary.md`

---
title: "ADR — adozione incrementale dell'harness Laravel Day"
type: decision
status: accepted
module: Xot
created: 2026-11-26
updated: 2026-11-26
decision-makers: [utente, agenti del repository]
issues: []
qmd: "laravelday harness task contract receipt checkpoint guard FixCity"
---

# Adozione incrementale dell'harness Laravel Day

## Contesto

Il workshop `laravelday-harness-workshop` separa policy, hook, memoria, task
contract, prove e receipt. Il suo guard è una policy fail-closed: una regola
ritorna un deny con un ID tracciabile e la prima regola che nega vince. Il
repository FixCity possiede invece già un guard minimale, indipendente dal
bootstrap Laravel, con exit 2 per i divieti e fail-open quando il payload non è
leggibile. Copiare il workshop intero introdurrebbe un secondo orchestratore e
farebbe sembrare equivalenti due garanzie con semantica diversa.

## Driver della decisione

- Bloccare azioni distruttive prima dell'esecuzione.
- Funzionare anche con bootstrap Laravel rotto.
- Lasciare prove ripetibili.
- Distinguere un blocco preventivo da una verifica post-edit e da una prova di
  consegna.
- Non duplicare BMAD, Second Brain o `docs/contracts/`.

## Decisione

Adottiamo i pattern del workshop per fasi, mantenendo esplicito il confine:

1. `AGENTS.md`, `.harness/memory/*`, guard e fatti verificabili restano la fonte
   locale già adottata.
2. `docs/contracts/` conserva la promessa comportamentale e le invarianti; la story
   BMAD del modulo owner fornisce il perimetro del lavoro.
3. Il guard locale resta fail-open solo per errori propri o payload illeggibili;
   i divieti riconosciuti restano fail-closed con motivo e trace. Il passaggio a
   un guard fail-closed completo richiede prima fixture per gli errori del guard,
   per non trasformare un crash in un blocco infinito.
4. Un eventuale `post-edit` può eseguire controlli mirati sui file appena scritti
   e restituire contesto all'agente; non sostituisce lo stop finale e non decide
   da solo che il lavoro è fatto.
5. Un Change Receipt deve riportare almeno scope/diff, verifiche, esiti e
   verdetto; il workshop lo persiste per run. FixCity non lo rende ancora
   obbligatorio perché il suo ambiente di lavoro è condiviso e spesso contiene
   bootstrap o modifiche concorrenti non attribuibili a una singola run.
6. Checkpoint e replay sono adottati come pattern di recovery e diagnosi: un
   checkpoint deve permettere di riprendere da uno stato noto, mentre il replay
   deve usare fixture isolate e confrontare l'evento atteso, la regola e il
   contesto prodotto. Non sono autorizzazione a fare rollback distruttivi.
7. `.harness/memory/facts.md` conserva fatti verificabili con il comando di
   riverifica; `lessons.md` registra un fallimento osservato solo se produce un
   controllo concreto e definisce quando rimuoverlo. Le decisioni architetturali
   restano in ADR e il lavoro resta nelle story owner-locali.
8. Ogni estensione dell'harness deve avere un ADR Xot, un controllo source-level
   e una procedura di recovery. L'harness non può modificare `.env`, migrazioni
   protette, storia Git o dati reali.

## Alternative scartate

- Copiare il workshop integralmente: duplicazione di hook, stato e lifecycle,
  oltre alla diversa semantica fail-open/fail-closed.
- Limitarsi alla prosa: non previene le violazioni già osservate.
- Rendere ogni story un task contract separato: aumenta il coordinamento senza
  migliorare le modifiche ordinarie.

## Conseguenze

- Le convenzioni di tutti i moduli e temi possono puntare a uno standard Xot unico,
  mantenendo i contratti nei rispettivi owner.
- Un receipt completo resta un miglioramento successivo, non una falsa prova di
  qualità se PHPStan o i test non partono; la sua assenza è quindi una lacuna
  dichiarata, non un esito verde implicito.
- Post-edit, checkpoint e replay potranno ridurre il costo dei fallimenti, ma
  richiedono stato per run e fixture compatibili con il worktree condiviso.
- Il guard rimane una rete euristica: i controlli devono essere piccoli,
  source-level e coperti da fixture/test prima di irrigidire la policy.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Harness/GuardTest.php`
- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/PackagesHaveContractsAndAdrTest.php`
- `php .harness/bin/verify-facts`
- audit dei link relativi in `docs/adr/` e `docs/contracts/` di moduli e temi.

## Evidenza primaria

Il confronto è stato fatto con il repository [laravelday-harness-workshop](https://github.com/robertogallea/laravelday-harness-workshop), in particolare con
`.harness/rules/guard.php`, `.harness/bin/post-edit`, `.harness/bin/receipt`,
`.harness/bin/stop`, `.harness/bin/replay`, `.harness/memory/facts.md` e
`.harness/memory/lessons.md`.


---

## Fonte: `docs/adr/0043-design-for-reuse-owner-actions.md`

---
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
module: Xot
title: "Design for reuse — Action/Data nell'owner, mai one-off locali"
type: decision
qmd: "ADR Xot 0043 design for reuse Queueable Action owner module DRY KISS GetAnno RatingData GetEffective"
related:
  - ./0001-actions-over-services.md
  - ./0016-action-names-get-not-resolve.md
  - ./0076-export-filter-state-merge-parity.md
  - ../../../Ptv/docs/adr/0006-get-anno-from-anno-valutatore-filters.md
  - ../../../Rating/docs/adr/0005-xls-fields-grouped-by-type.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../../../../../.cursor/rules/design-for-reuse.mdc
  - ../../../../../bashscripts/ai/wiki/memories/design-for-reuse.md
---

# Design for reuse — Action/Data nell'owner

## Context and Problem Statement

Ogni fix “locale” (helper inline, `Arr::get` ripetuto, `groupBy` in una Resource)
diventa debito al secondo call site. Come obbligare agenti e umani a progettare
**sempre** pezzi riusabili con ownership chiara?

## Decision Drivers

- DRY + KISS + Actions over Services (ADR 0001)
- Naming `Get*` mai `Resolve*` (ADR 0016)
- Owner = modulo del meccanismo (filtro Ptv, catalogo Rating, export framework Xot)
- Standing order utente: ottica riuso su tutto

## Considered Options

- Documentare solo in chat — rifiutato
- Copiare helper in ogni modulo — rifiutato
- **Regola + ADR + promozione immediata al secondo uso** — scelta

## Decision Outcome

Chosen: **ogni pezzo di logica riutilizzabile nasce (o viene promosso) come
Queueable Action / metodo Data nell’owner**, con ADR del owner e consumer thin.

| Bisogno | Owner | Artefatto |
|---|---|---|
| Anno da `AnnoValutatoreFilter` | Ptv | `GetAnnoFromAnnoValutatoreFiltersAction` |
| Catalogo XLS rating (tipo / multi-tipo) | Rating | `RatingData::getXlsFields` / `getXlsFieldsForYear` / `getXlsFieldsGroupedByType` |
| Filtri effettivi export (applied + deferred + query) | Xot | `GetEffectiveTableFiltersAction` |
| Merge singolo filtro Livewire | Xot | `MergeListTableFilterStateAction` |

Vietato:

- Nuovi `Resolve*Action`
- Duplicare path filtro / groupBy catalogo in Resource o Action di consumer
- Alias `@deprecated` oltre una sprint senza piano di rimozione

### Consequences

- Good: un fix serve IR + Progressioni + Performance + Ptv.
- Bad: richiede identificare l’owner prima del codice (mitigato da TRIGGER_MAP / questa ADR).

### Confirmation

- Pest source-guard consumer (es. IR `GetXlsFieldsCompilaParityTest`)
- Nessun `Resolve*Action.php` sotto `Modules/*/app/Actions`
- Story 0177 + rule Cursor `design-for-reuse.mdc`

## Checklist agente (prima di ogni edit)

1. Quale **modulo possiede** il meccanismo (non il caso IR/Ptv)?
2. Esiste gia' Action/Data/ADR owner? → **estendi**, non duplicare.
3. Secondo call site prevedibile? → nasce subito come Queueable Action / metodo Data.
4. Consumer = thin (Resource/Page chiamano l'owner, zero `Arr::get` filtro / `groupBy` catalogo inline).
5. Aggiorna **ADR owner** + related bidirezionali + memoria second brain + story BMAD nel modulo.
6. Guardia Pest nel modulo owner che scopre i consumatori (Finder), non un test per modulo.


---

## Fonte: `docs/adr/0044-getxlsfields-mixed-contract.md`

---
title: "getXlsFields — catalogo colonne Excel del Resource"
document_type: decision
updated: 2026-12-16
status: accepted
date: 2026-11-25
decision-makers:
  - architecture
  - product
module: Xot
qmd: "ADR Xot 0044 getXlsFields mixed contract path label CollectionExport ExportXlsAction Resource"
related:
  - ./0076-export-filter-state-merge-parity.md
  - ./0043-design-for-reuse-owner-actions.md
  - ../../../Rating/docs/adr/0005-xls-fields-grouped-by-type.md
  - ../../../IndennitaResponsabilita/docs/adr/0001-xls-export-includes-compila-evaluations.md
  - ../../../../../docs/wiki/memories/xls-export-is-getxlsfields.md
  - ../../../../../bashscripts/ai/wiki/memories/design-for-reuse.md
---

# getXlsFields — catalogo colonne Excel del Resource

## Context and Problem Statement

Ogni lista Filament con header `export_xls` / `export_xlsx` chiede al Resource
**quali colonne** mettere nel foglio. Non è la tabella UI (`getTableColumns`): è un
catalogo export con path `data_get` e policy di intestazione. Come deve essere fatto
`getXlsFields` perché sync Maatwebsite e job Filament restino allineati, e perché
l’Excel mostri ciò che Compila mostra (valutazioni/tot/importi) senza inventare campi?

## Decision Drivers

- Un contratto per entrambi i canali Xot (`ExportXlsAction`, `XotBaseExporter`).
- Colonne dinamiche (rating per anno/type) non possono vivere in `$columns` statici.
- Label host = traduzione Lang; label Compila/rating = titolo esplicito (mai path tecnico).
- Mai `[]` (Xot/5.162): dump attributi o 0 colonne.
- Mai `array_values($fields)`: distrugge le label esplicite.
- Host thin: anagrafica locale + helper owner (Ptv GetAnno, RatingData).

## Considered Options

- Solo lista di path string → rifiutato (rating senza title Compila).
- Solo `path => label` associativo → rifiutato (rompe TransArray sui campi host).
- **Formato misto `array<int|string, string>`** — scelta.

## Decision Outcome

Scelta: **`public static function getXlsFields(array $filters): array<int|string, string>`**,
perché serve sia path tradotti sia intestazioni esplicite sullo stesso array.

### Il senso (perché esiste)

`getTableColumns()` governa la **griglia Filament** (UI, sort, filter inline).
`getXlsFields()` governa il **foglio Excel** della stessa lista: quali attributi/
accessor/relazioni esportare e con quale intestazione. Non è un dump del model
e non è la tabella: è il **contratto di export** del Resource.

Senza di esso `ExportXlsAction` lancia (metodo obbligatorio) e `export_xlsx`
produce 0 colonne. Con `[]` il canale sync dumpa tutti gli attributi Eloquent
(Xot/5.162) — vietato. Quindi: lista esplicita, sempre.

I filtri entrano come `$filters` (non come query builder): servono a scegliere
**quale catalogo dinamico** (rating dell'anno, criteri Performance) appendere
all'anagrafica fissa. Le **righe** le decide la query filtrata della lista;
le **colonne** le decide solo `getXlsFields`.


### Semantica delle entry

| Entry | Path cella (`data_get`) | Intestazione Excel |
|-------|-------------------------|-------------------|
| Chiave **intera** `0 => 'matr'` | valore `'matr'` | `TransArrayAction` su `{$page}.fields` |
| Chiave **stringa** `'ratings_by_id.52.xls_export_value' => 'Totale Punti'` | chiave | valore (bypassa Lang) |

Pipeline (canali parity-safe):

```
ListRecords (header export_xls / export_xlsx)
  → GetEffectiveTableFiltersAction (applied|deferred + Merge + query anni)
  → Resource::getXlsFields($filters)          ← QUESTO metodo (catalogo)
  → [A] CollectionExport (export_xls, sync)  |  [B] XotBaseExporter::resolveColumns (export_xlsx, job)
       path  = chiave stringa ? chiave : valore
       label = chiave stringa ? valore : TransArray(page.fields)
       cella = data_get($record, path)  (+ CollectionExport::castCell)
```

Regole:

1. **Resource = owner del catalogo host** (anagrafica + glue); pezzi di dominio
   nell’owner (anno → Ptv `GetAnno*`, rating → `RatingData::getXlsFieldsForYear`).
2. Senza filtri necessari (es. anno): restituire **solo anagrafica**, mai `[]`.
3. Path rating export: `ratings_by_id.{id}.xls_export_value` (+ `.pivot.note` se Select).
4. Eager: `ratings`, `ratings.children`, `ratingMorphs` (`XlsFieldsExporter::modifyQuery`).
5. Canali lazy/table che fanno `array_values` o saltano GetEffective **non** sono
   parity-safe (label esplicite perse / anno assente).

### Compila ≠ path Excel (stesso dominio, stringhe diverse)

| Contesto | Path | Label |
|----------|------|-------|
| Form Compila | `ratings.{id}.pivot.value` / `.note` | `RatingData::formFieldLabel` |
| Cella Excel | `ratings_by_id.{id}.xls_export_value` | stessa `formFieldLabel` (chiave stringa) |

Non è `getTableColumns()`: la tabella lista può omettere tot/importi; l’Excel del
catalogo rating li include perché sono criteri readonly nel pivot, non attributi host.

### Consequences

- Buono, perché un metodo spiega tutto l’Excel; Compila e export condividono
  **identità di dominio e label**, non la stessa stringa path.
- Cattivo, perché il formato misto confonde chi si aspetta solo `list<string>`.
- Neutro, perché i Resource flat (ICL, Progressioni base) usano solo chiavi intere.

### Confirmation

- Stub: `Modules/Xot/tests/Unit/Exports/ResourceWithXlsFieldsStub.php`
- Pest: `XotBaseExporterTest`, IR `GetXlsFieldsCompilaParityTest`
- PHPStan: Resource che espongono `getXlsFields`
- Memoria: `bashscripts/ai/wiki/memories/pdf-xls-export.md#export-xls-ratings-titles-filament-native`

## Inventario consumer (2026-11-25)

| Modulo / Resource | Pattern colonne | Dinamico |
|---|---|---|
| IR `IndennitaResponsabilitaResource` (+ STI figli) | list anagrafica + `RatingData::getXlsFieldsForYear` (assoc path→label) | anno/type da filtri |
| ICL `CondizioniLavoroResource` | solo list path host (`tot`, gg, …) | no |
| Progressioni `ProgressioniResource` | solo list path host (gg_*, perf) | criteri commentati |
| Ptv `BaseSchedaResource` | solo list path host | criteri commentati |
| Performance `Individuale*` | list host + nomi criterio come path + SaveTrans label | anno `stabi_repar_anno` |
| Performance `Organizzativa` / `IndividualeAdm` | solo list path host | no |

Dogfood riuso (ADR 0043): anno → Ptv `GetAnno*`; rating → `RatingData`; filtri export → Xot `GetEffective*`.
Performance ancora usa `Arr::get` + query criterio inline: candidato promozione a Data/Action owner Performance (non in questa ADR).

## Anti-pattern

- Inventare `totale_punti` / `importo_mese_*` come attributi host quando vivono sul pivot rating.
- `array_keys($fields)` per validare i path (rompe le entry a chiave intera): usare `is_string($k) ? $k : $v`.
- Filtrare rating con `classToAlias(FQCN)` sulla lista base STI.
- Leggere solo `tableFilters` ignorando deferred / anni query.


---

## Fonte: `docs/adr/0045-docs-ceiling-100-md-enforced.md`

---
title: "Al massimo 100 file .md in docs/ e in .github/ di ogni modulo e tema, con un test che lo fa rispettare"
type: decision
status: accepted
created: 2026-11-30
updated: 2026-11-30
module: Xot
decision-makers: [utente]
qmd: "ADR 0045 docs ceiling 100 md ricorsivo modulo tema test ratchet merge unrelated histories ricrescita contratti indici orfani"
related:
  - ./0041-no-docs-archive-folders.md
  - ../../tests/Unit/Docs/DocsCeilingTest.php
---

# Al massimo 100 file `.md` in `docs/` e in `.github/` di ogni pacchetto

## Contesto

L'ordine dell'utente è: ogni cartella `docs/` di modulo e tema contiene al massimo 100 file `.md`, sottocartelle comprese.
Il tetto fu raggiunto il 2026-11-25 (story 0174) e in cinque giorni 13 moduli su 14 lo hanno superato, con Notify a 2775 file.
Nessun test lo faceva rispettare: esisteva solo lo script `bashscripts/tools/docs/docs-ceiling-guard.sh`, che non gira in nessun CI.

Misurato il 2026-11-30 prima di questa decisione (`find docs -name '*.md' | wc -l`): Activity 122, AI 127, Cms 118, Gdpr 311,
Job 119, Lang 183, Media 117, Notify 2775, Tenant 115, Trade 126, UI 155, User 422, Xot 130 (Seo 37, Four 20).

**Perché ricrescono.** Lo script di sync (`merge_remote_repo_2.sh`) unisce `laraxot/dev` con `--allow-unrelated-histories`.
Provato in due repository di prova: un file cancellato in locale e presente sul remote **torna** dopo il merge, perché senza
antenato comune non c'è nessuna cancellazione da propagare. Finché le storie restano non correlate, qualunque taglio dei docs
viene annullato dal sync successivo.

## Driver della decisione

- Ordine esplicito dell'utente, valido per `docs/` ricorsivamente.
- Un limite che nessun test controlla si perde in pochi giorni: è già successo.
- I contratti delle Action (`docs/contracts/`, uno per Action, citati dai docblock `@contract`) e gli ADR sono la memoria
  verificabile del pacchetto: non si cancellano per fare numero.
- Niente cancellazioni senza prova di non perdere informazione; la storia git resta il rollback.

## Alternative scartate

- Solo lo script `docs-ceiling-guard.sh`: non è un test e nessuno lo lancia.
- Esentare i contratti dal conteggio: contraddice l'ordine («comprese le sottocartelle»).
- Tagliare in automatico fino a 100 anche togliendo contratti e story attive: rompe i `@contract` nei docblock e perde lavoro aperto.
- Un test che fallisce per sempre su Notify e User: nasconde i nuovi superamenti dietro un rosso già noto.

## Decisione

1. `DocsCeilingTest` (`Modules/Xot/tests/Unit/Docs/DocsCeilingTest.php`) conta i `.md` ricorsivamente in `docs/` e in `.github/`
   di ogni modulo e tema con repo proprio e fallisce oltre 100.
2. **Ratchet per il debito dichiarato:** i pacchetti che non sono ancora rientrati stanno in un elenco con il loro valore
   attuale (Notify 116, User 117 al 2026-11-30). Per loro il test impone di non salire e di scendere fino a 100, e l'elenco
   si accorcia, mai si allunga.
3. Il taglio si fa con `bashscripts/tools/docs/docs-ceiling-100.py` (mai oltre ciò che la storia git può ripristinare) più la
   rimozione degli **indici orfani**: un `README`, `INDEX`, `index` o `00-index` di sottocartella il cui intero sottoalbero non
   contiene altri `.md` indicizza il nulla (84 in Notify, 4 in User). In `.github/` di Notify (86 file, contro 1–7 degli altri) sono
   state tolte le 60 bozze `ISSUE_CONTENT/` e `DISCUSSION_CONTENT/` (mai pubblicate: `issues: []`, ferme al 2026-09-26,
   citate solo da manifest generati): ora 26. Non sono cartelle che GitHub legge.
4. Non si cancellano: `docs/contracts/` e `docs/manuals/`, gli ADR non superseded, le story `in-progress` o `review`, e le
   pagine citate da docblock `@see`/`@contract` o da `CLAUDE.md`.
5. **Rimedio durevole (da fare, non fatto qui):** unire le storie con un commit il cui albero è quello locale e il cui
   genitore è `laraxot/dev` (la tecnica già usata per Job il 2026-11-04). Senza, ogni sync riporta i file tagliati.

## Conseguenze

- Buono: il tetto diventa un controllo automatico e una nuova ricrescita si vede subito.
- Buono: gli indici orfani non occupano più slot; 15 ADR superseded, 2 stub per modulo, non perdono decisioni (esiste il canone).
- Cattivo: Notify e User restano sopra il tetto. Notify (116): 59 contratti, 7 ADR, 13 story, 5 digest e indici con contenuto.
  User (117): 84 contratti citati da docblock, 8 ADR, 6 manuali, 9 story attive. Per scendere serve unire contratti per dominio
  (e aggiornare i docblock) oppure chiudere story: decisioni editoriali, non meccaniche.
- Cattivo: molti moduli stanno a 99 o 100: la prima pagina nuova supera il tetto e obbliga a unire o rimuovere.
- Cattivo: finché non si uniscono le storie, il sync può riportare i file tagliati e il test tornerà rosso.

## Conferma

### Rientro del 2026-12-23

22 cartelle erano di nuovo oltre 100 (Notify 1273, Lang 993, Activity 845): quasi tutti file risorti col sync. Rientrate con
`bashscripts/tools/docs/docs-baseline-cap.py`, che parte dalla baseline curata del 2026-11-25 invece di riassumere di nuovo.
Notify e User sono a 100: l'elenco del debito e' stato tolto da `DocsCeilingTest`. In User 35 contratti sono fusi per dominio in
quattro file a testo integrale (`type: contract-group`). Story: `docs/stories/0155-git-sotto-10mb-e-docs-sotto-100-md.story.md`.

### Consolidation record — 2026-12-10

Notify, User, and Xot were brought to the ceiling by consolidating only
duplicate, superseded, or completed stories and redundant nested indexes/manual
entrypoints. The module digests record the consolidation and the surviving
active stories. `docs/contracts/` and accepted ADRs were excluded from the
candidate set; no behavioral contract was changed.

- `DocsCeilingTest` (source-level, nessuna app). Riprodotto in rosso il 2026-11-30 con 13 moduli sopra il tetto.
- Misura dopo il taglio: `find laravel/Modules/<Mod>/docs -name '*.md' | wc -l` dà ≤100 per 12 moduli su 14 e per `Themes/Four`;
  Notify 116 e User 117 sono nell'elenco del ratchet.
- Verifica indipendente del tetto: `bash bashscripts/tools/docs/docs-ceiling-guard.sh` (esce con 1 se qualcuno supera 100).
- Non coperto: link relativi rotti dentro i docs (già migliaia prima di questa decisione: `docs-cap-qa.py`).

### Consolidamento del 2026-12-23: cosa abbiamo imparato

In un altro progetto del workspace (`base_predict_fila5`) 17.695 `.md` in 24 pacchetti sono scesi a 2.283, tutti a 100 o meno.

- **Confrontare sempre con un backup fatto prima.** Il confronto riga per riga (senza link né livello dei titoli) ha
  trovato 303 righe distinte mancanti su 1.683.227 e un file perso per oltre metà; `docs-cap-qa.py` ha contato i `@see`
  rotti passare da 18 a 21. Il conteggio dei file, da solo, non prova che il testo sia rimasto.
- **La storia git non basta come rollback:** i repo dei pacchetti sono shallow e il sync può riscriverli (commit unico).
  Il backup è un archivio fuori dal repo.
- **`docs-ceiling-100.py` riassume (20 righe per file):** non usarlo quando il testo va conservato. Preferire la fusione
  integrale per argomento.
- **Il sync non deve girare durante il taglio:** committa, pusha e può far risorgere i file.


---

## Fonte: `docs/adr/0046-contracts-suffix-contract-not-interface.md`

---
created: 2026-12-03
updated: 2026-12-16
status: "accepted"
date: 2026-12-10
decision-makers: [Xot, utente]
title: "ADR — Le interfacce di contratto finiscono in Contract, mai in Interface"
type: decision
module: Xot
qmd: "ADR 0046 contract naming suffix Contract not Interface app/Contracts interfaccia patto dominio PSR bylaw Psr naming conventions PSR-1 PSR-4 PSR-12 Illuminate Contracts TelegramProviderActionContract WhatsAppProviderActionContract MenuFilterContract duplicati merge first resuscitati guardia statica NoInterfaceSuffixTest"
related:
  - ./0016-action-names-get-not-resolve.md
  - ./0011-contract-docblock-reference.md
  - ./0050-view-per-convenzione-mai-dichiarata.md
  - ../../../Notify/docs/adr/0005-contracts-use-contract-suffix-not-interface.md
  - ../../../Notify/docs/stories/0019-merge-laraxot-dev-contract-not-interface.story.md
  - ../../../Notify/docs/bmad/stories/0114-contract-suffix-not-interface-fix.story.md
  - ../../../../../bashscripts/ai/wiki/rules/naming-conventions.md
---

# Le interfacce di contratto finiscono in `Contract`, mai in `Interface`

## Context and Problem Statement

La regola esiste nel wiki (`bashscripts/ai/wiki/rules/naming-conventions.md`, sezione «naming e path dei contratti»)
e in questo ADR dal 2/12/2026, ma e' tornata a essere violata due volte in due settimane, sempre per la stessa strada:

- **25/11**: il merge «chiude merge tenendo il lato locale» ha reintrodotto in Notify `TelegramProviderActionInterface`,
  `WhatsAppProviderActionInterface` e `NotificationDispatcherInterface` accanto ai gemelli `*Contract`, con la stessa firma.
- **2/12**: corretto (story Notify 0019 e 0110: consumatori migrati, tre file eliminati).
- **10/12**: il `first` di `laraxot/dev` (storia senza antenati comuni con quella locale, story Notify 0112 e 0113) ha
  riportato in HEAD i tre file, le sette Action, le due Factory e i sette test che li importano. Misura: i tre file sono
  identici ai gemelli `*Contract` a parte il nome (diff vuoto).

Due interfacce gemelle non sono intercambiabili in PHP: una classe che implementa l'una non soddisfa un type-hint
sull'altra, quindi factory, Action e test si spaccano a seconda di quale nome hanno importato. Fuori da Notify il
censimento statico del 10/12 ha trovato un'altra `*Interface` (`Themes\Sixteen\Contracts\MenuFilterInterface`) e una
cartella vietata (`Modules/Seo/app/Interfaces/`, con un `.bak` di `MetatagDataInterface` gia' migrata a `Contract`).

Perche' `Contract` e non `Interface`, che cosa dice davvero PSR, e come si impedisce che l'errore ritorni?

## Decision Drivers

* Il nome descrive il **patto di dominio** (chi implementa promette `execute(TelegramData): array`), non la parola chiave
  del linguaggio: `interface` e' gia' scritto nel codice.
* Un solo nome per un solo patto: niente duplicati che sembrano alias e non lo sono.
* Coerenza con `app/Contracts/`, con `@contract` nei docblock ([0011](decisions-01.md)) e con il
  codebase (`UserContract`, `ModelContract`, `SchedaContract`, 68 interfacce `*Contract` censite il 2026-12-10).
* Una regola senza guardia che giri sempre viene annullata dal primo merge che sceglie il lato sbagliato; e le guardie che
  avviano l'app tacciono appena un modulo ha un ParseError (e' successo il 10/12 con i marker di conflitto di Notify).

## Considered Options

* Suffisso `Interface` ovunque (stile PHP-FIG / Symfony).
* Nessun suffisso, solo namespace `Contracts` (stile `Illuminate\Contracts\...`).
* Suffisso `Contract` nel namespace `Contracts` (`Modules\<Modulo>\Contracts\<Nome>Contract`).
* Tenere entrambi i nomi, `*Interface` come alias del `*Contract`.

## Decision Outcome

Chosen option: "suffisso `Contract` nel namespace `Contracts`", because e' l'unica che soddisfa insieme il nome di dominio,
la coerenza con il codice esistente e la verificabilita' meccanica (il suffisso si controlla con una regex, il solo namespace no).

* Interfaccia-contratto: `Modules\<Modulo>\Contracts\<Nome>Contract`, file `app/Contracts/<Nome>Contract.php`.
* Mai `*Interface`, mai `app/Interfaces/`.
* Eccezione: interfacce di **capacita'** (predicato) senza suffisso, sempre in `app/Contracts/` (`HasTableFunctions`, `CanComment`).
* Trovato un `*Interface`: si rinomina in avanti in `*Contract` (PSR-4: file e classe cambiano insieme), si aggiornano
  `use`, `implements`, type-hint, `::class` e stringhe nei test, si elimina il file vecchio (lo storico e' git). Se il
  `*Contract` esiste gia' con la stessa firma, il `*Interface` e' un duplicato: si migrano i consumatori e si elimina.
* Le interfacce di libreria (`Psr\Log\LoggerInterface`, Spatie, Intervention, Symfony) restano come sono: non sono nostre.

### Che cosa dice PSR (verificato il 2026-12-10)

* Il bylaw PHP-FIG «PSR Naming Conventions» dice «Interfaces MUST be suffixed by Interface», ma e' intitolato «Naming
  conventions for code released by PHP FIG»: vale per i pacchetti `Psr\...` (`Psr\Log\LoggerInterface`). Non e' una regola
  per il codice applicativo, e non e' una regola di PSR-1, PSR-4 o PSR-12.
* PSR-1 (nomi di classe in StudlyCaps), PSR-12 (formattazione) e PSR-4 (autoload) **non impongono alcun suffisso**: `Contract`
  non viola PSR, ma non discende nemmeno da PSR. La scelta e' di progetto, ereditata da Laravel (`Illuminate\Contracts`).
* PSR-4 ha invece un effetto pratico sul rename: nome di classe e nome di file devono coincidere (su Linux, anche nelle
  maiuscole). Rinominare l'interfaccia vuol dire rinominare il file, non solo la riga `interface`.
* Fonte: <https://www.php-fig.org/bylaws/psr-naming-conventions/>.

### Consequences

* Good, because un patto = un nome = un file; factory (`TelegramActionFactory`, `WhatsAppActionFactory`) e Action concordano.
* Good, because la guardia statica rende la regola verificabile su tutti i moduli e temi anche a boot rotto.
* Good, because il debito dichiarato in origine (Pdnd `AnprRequestInterface`, Activity `ActivityRecorderInterface`, Job
  `TaskInterface`) e' gia' stato migrato: al 2026-12-10 nessun `*Interface` resta in `Modules/*/app` e `Themes/*/app`.
* Bad, because `Contract` non e' una regola PSR: chi arriva da Symfony/PHP-FIG si aspetta `Interface`, quindi la regola va
  scritta e verificata, non data per ovvia.
* Bad, because restano 20 interfacce senza suffisso e non di capacita' (19 in `app/`, 1 in `tests/`): 12 della famiglia
  Jetstream/Fortify di User (`CreatesNewUsers`, `AddsTeamMembers`, `TwoFactorAuthenticationProvider`, ...) che rispecchiano
  i nomi dei contratti del pacchetto, piu' `Commentable`, `SupportsCommentNotifications`, `CommentTransformer` (Comment),
  `PathGenerator` (Media), `SentimentAnalyzer` (AI), `CoordinatePickerArrayShapes` (Geo), `MobilePushNotification` (Notify,
  rename gia' pendente nella #987) e `TenantContextSetter` (test di Tenant). Non e' lo stesso errore (non finiscono in
  `Interface`) e non si rinominano a tappeto: decide il modulo owner, caso per caso.
* Neutral, because `CanReceivePushNotifications` e le altre interfacce di capacita' restano fuori dalla regola del suffisso.

### Confirmation

```bash
# guardia statica globale: nessun avvio dell'app, nessun database
cd laravel && ./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/NoInterfaceSuffixTest.php
# atteso vuoto, ovunque
rg -n '^\s*(public\s+)?interface\s+\w+Interface\b' laravel/Modules laravel/Themes --glob '*.php' --glob '!**/vendor/**'
# guardia di Notify (allowlist #987 per le interfacce di capacita' ancora da rinominare)
./vendor/bin/pest Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php
```

La guardia statica e' stata verificata anche in negativo: applicata ai quattro file com'erano in HEAD il 10/12
(`TelegramProviderActionInterface`, `WhatsAppProviderActionInterface`, `NotificationDispatcherInterface`,
`MenuFilterInterface`) li rileva tutti e quattro, e rileva una cartella `Interfaces/`; non scatta su `*Contract`,
sulle interfacce di capacita', su una classe `InterfaceHelper` o su un commento.

## Pros and Cons of the Options

### Suffisso `Interface` ovunque

* Good, because e' la convenzione dei pacchetti PHP-FIG e Symfony, nota a chiunque.
* Bad, because contraddice tutto il codebase Laraxot e la wiki, e descrive il costrutto del linguaggio invece del patto.

### Nessun suffisso, solo namespace `Contracts`

* Good, because e' lo stile di `Illuminate\Contracts`.
* Bad, because non si controlla con una regex: `Foo` in `Contracts/` e `Foo` in `Models/` sono indistinguibili, e le 20
  interfacce senza suffisso di oggi mostrano che scivola in disordine.

### Suffisso `Contract` nel namespace `Contracts`

* Good, because dice nel nome che cos'e' (un patto) e si verifica meccanicamente.
* Bad, because non e' PSR e va documentato (questo ADR).

### Tenere entrambi i nomi

* Bad, because sono due tipi PHP distinti, non un alias: rompe i type-hint e le factory (e' lo stato che il merge ha creato).

## More Information

* Il `first` di `laraxot/dev` ricrea alberi vecchi: ogni regola di nome deve avere una guardia **statica** e senza allowlist,
  che fallisce con il nome del file anche quando l'app non parte (stessa lezione dell'ADR [0050](decisions-02.md)).
* Story: [0194](domain-03.md) (fuori da Notify, guardia),
  Notify [0019](../../../Notify/docs/wiki/reference/raccolta-storie-e-requisiti.md#0019-merge-laraxot-dev-contract-not-interface-story-e117e59dc7),
  [0114](../../../Notify/docs/bmad/stories/0114-contract-suffix-not-interface-fix.story.md) (Notify) e ADR Notify
  [0005](../../../Notify/docs/adr/0005-contracts-use-contract-suffix-not-interface.md).
* Da rivedere se un pacchetto PHP-FIG (`Psr\...`) viene esteso da codice nostro: li' il suffisso `Interface` e' quello del pacchetto.


---

## Fonte: `docs/adr/0047-mfa-mode-per-domain.md`

---
created: 2026-12-03
updated: 2026-12-16
status: accepted
date: 2026-12-02
decision-makers:
  - architecture
module: Xot
title: "Autenticazione a due fattori dei pannelli scelta per dominio (xra.php)"
type: decision
qmd: "ADR Xot 0047 MFA multi factor authentication due fattori dominio xra.php disabled optional required XotBasePanelProvider ApplyMultiFactorAuthenticationToPanelAction"
related:
  - 0080-mfa-challenge-on-every-panel-entry.md
---

# Autenticazione a due fattori dei pannelli scelta per dominio

## Contesto

`XotBasePanelProvider` e' la base di tutti i pannelli Filament di tutti i progetti Laraxot. Dal 2026-12-01 registrava
l'MFA (app TOTP) come obbligatoria per tutti: in PTVX ogni utente finiva su `/<modulo>/admin/multi-factor-authentication/set-up`
prima di poter lavorare, mentre per altri progetti la stessa scelta e' un requisito di sicurezza.

## Driver della decisione

- La politica di accesso e' del dominio, non del codice condiviso.
- Chi non configura nulla non deve perdere sicurezza (default invariato).
- Un solo punto di applicazione per tutti i pannelli; valori tipizzati, errore chiaro se sbagliati.

## Alternative scartate

- **Togliere la riga dal pannello base**: spegne l'MFA anche dove e' richiesta.
- **Override di `panel()` in ogni PanelProvider PTVX**: duplicazione, ogni nuovo pannello la dimentica.
- **Booleano `mfa_required`**: non distingue "spenta" da "facoltativa".

## Decisione

- Chiave `multi_factor_authentication` in `config/local/<dominio>/xra.php`: `disabled` | `optional` | `required`.
- Letta da `XotData::$multi_factor_authentication` come `MultiFactorAuthenticationModeEnum`, default `Required`.
- `ApplyMultiFactorAuthenticationToPanelAction` la applica al pannello: `Disabled` non registra provider
  (nessuna rotta di set-up, nessuna challenge al login), `Optional` registra il provider senza obbligo, `Required` lo impone.
- PTVX: `disabled` (accesso interno di dipendenti PA, nessuna app TOTP prevista).
- Trade (dominio `local/trade`, sviluppo/screenshot): `optional` in
  `laravel/config/local/trade/xra.php` — il reindirizzo forzato al set-up rompeva le catture
  dei manuali (#82/#83/#90). Con ordini reali o accesso fuori dalla rete di casa si passa a `required`.
- TechPlanner (dominio `local/techplanner`): `optional` in
  `laravel/config/local/techplanner/xra.php` — l'app di autenticazione resta disponibile,
  ma l'utente la attiva dal profilo senza essere forzato al set-up.

## Conseguenze

- Ogni dominio sceglie con una riga di config; nessun progetto cambia comportamento senza volerlo.
- `BaseUser` resta pronto (`HasAppAuthentication*`): riattivare e' solo config.
- `optional` si attiva dalla pagina profilo, che `XotBasePanelProvider` registra (`->profile(EditProfile::class)`).
- Nel dominio TechPlanner la pagina `/admin/multi-factor-authentication/set-up` non e' il
  primo ingresso obbligatorio: il percorso previsto e' il profilo, dove l'utente sceglie
  di configurare l'app e i codici di recupero.
- Nel pannello principale (`XotBaseMainPanelProvider`) il profilo non e' quello di Filament (`->profile(null)`): la gestione
  e' `MyProfilePage` (`/admin/my-profile-page`). La voce «Il mio profilo» del menu utente puntava a `#` (commento «Temporaneamente
  disabilitato per debug tenancy», presente fin dal primo commit del repo), quindi con `optional` la pagina esisteva ma nessuno ci arrivava. Ora l'URL e' una closure
  risolta al render (al boot del provider le rotte non esistono): test
  `TechPlanner/tests/Unit/Filament/AdminPanelProfileLinkTest.php`, gruppo `TECHPLANNER-MFA-PROFILE-LINK-INV-1`.
- Con `optional` e `required` la tabella `users` deve avere `app_authentication_secret` e
  `app_authentication_recovery_codes` (migrazione User `2026_12_03_200000_...`, module_user_fila5#125): senza, la
  configurazione dell'app fallisce e con `required` si resta fuori da tutti i pannelli.
- `XotData::$multi_factor_authentication` porta `#[WithCast(EnumCast::class)]`: `make()` gira anche durante la
  registrazione dei provider, prima dei cast globali di laravel-data, e senza cast la chiave in `xra.php` mandava in 500
  tutto il sito («Cannot assign string to property», visto il 2026-12-04 su base_trade_fila5; test
  `Xot/tests/Unit/Datas/XotDataMultiFactorModeTest.php`).
- Con `optional` chi ha attivato l'MFA deve comunque inserire il codice da qualunque ingresso: ADR 0049.
- Sul profilo lo stato dell'app di autenticazione e' PER UTENTE (segreto salvato o no), non del dominio: «Non attiva»
  vuol dire «non l'hai ancora attivata», e la attiva solo l'utente (QR, codice dal telefono, password attuale). Il server
  non puo' farlo al suo posto: il segreto deve nascere sul suo telefono (story User 0177). Le etichette di Filament in
  italiano («Configurazione», «Disabilitato») non lo dicevano: gli override stanno in
  `laravel/lang/vendor/filament-panels/it/auth/multi-factor/app/` come file parziali (solo le chiavi cambiate). Quella
  cartella e' ignorata da git (`.gitignore`): i due file si aggiungono con `git add -f`, e una modifica a mano li' non si
  versiona (era successo alla story 0179 del progetto Trade).

## Conferma

- In revisione: un `->multiFactorAuthentication(...)` scritto direttamente in un PanelProvider si respinge con rimando a questo ADR.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Actions/Panel/ApplyMultiFactorAuthenticationToPanelActionTest.php`
  (`Modules/Xot/app/Actions/Panel/ApplyMultiFactorAuthenticationToPanelAction.php`, `Modules/Xot/app/Enums/MultiFactorAuthenticationModeEnum.php`).
- `php artisan route:list --path=multi-factor` in PTVX: nessuna rotta.


---

## Fonte: `docs/adr/0048-console-commands-are-autoregistered.md`

---
updated: 2026-12-16
status: accepted
date: 2026-12-04
decision-makers:
  - architecture
module: Xot
title: "I comandi console si autoregistrano: nessun provider li elenca"
type: decision
qmd: "ADR Xot 0048 console commands autoregistration XotBaseServiceProvider registerCommands GetComponentsAction _components.json cache module_dir this->commands comando non registrato"
related: []
---

# I comandi console si autoregistrano: nessun provider li elenca

## Contesto

`XotBaseServiceProvider::boot()` chiama `registerCommands()`, che scopre i comandi in
`$module_dir/../Console/Commands` con `GetComponentsAction` e li tiene in cache in
`app/Console/Commands/_components.json`, **versionata**. La cache non si ricontrolla: un comando aggiunto senza
rigenerarla non esiste, senza alcun errore.

Il 2026-12-04, in base_trade_fila5:

- `TradeServiceProvider` sovrascriveva `registerCommands()` con 31 comandi scritti a mano, `NotificationServiceProvider`
  ne registrava altri 3;
- `AIServiceProvider` ne elencava 6 e non dichiarava `$module_dir`: valeva la cartella di Xot, quindi leggeva la cache
  di Xot e non i propri comandi;
- `XotServiceProvider` sovrascriveva `registerCommands()` con 7 comandi e lo richiamava anche in `register()`;
- la cache di Xot aveva 10 comandi su 22, quella di AI era `[]` con 7 file; `ai:prospect-audit` e 6 comandi di Xot non
  erano raggiungibili da Artisan.

Gli elenchi a mano erano il rattoppo di una cache vecchia, e intanto la nascondevano.

## Driver della decisione

- Un solo posto che decide quali comandi esistono: la cartella.
- Un comando mancante deve far fallire un test, non sparire in silenzio.
- Xot e' condiviso fra progetti: niente cambi di comportamento a runtime non necessari.

## Opzioni considerate

- **Tenere gli elenchi a mano** — scartata: duplicano la scoperta, e restano indietro quanto la cache.
- **Togliere la cache e scandire a ogni avvio** — scartata per ora: cambia l'avvio di tutti i progetti.
- **Considerare vecchia la cache vuota in `GetComponentsAction`** — scartata: copre solo il caso `[]`.
- **Autoregistrazione, cache versionata aggiornata, due test di guardia** — scelta.

## Decisione

1. Nessun provider di modulo chiama `$this->commands()` o sovrascrive `registerCommands()`.
2. Ogni provider che estende `XotBaseServiceProvider` dichiara `protected string $module_dir = __DIR__;`.
3. Chi aggiunge, rinomina o toglie un comando rigenera la cache del modulo (cancellare
   `app/Console/Commands/_components.json`, poi `php artisan list`) e la committa.

## Conseguenze

- Nessun comando perso (421 prima, tutti presenti); 7 recuperati: `ai:prospect-audit`, `database:backup`,
  `db:search-text`, `filament:optimize-memory`, `xot:add-strict-types`, `xot:analyze-components`,
  `xot:import-mdb-to-mysql`. Nessuno e' schedulato per questo. `filament:optimize-memory` era commentato nel vecchio
  elenco perche' non si lanciava (ridefiniva l'opzione globale `--verbose`): corretto. Esegue `config:cache`.
- Resta aperto: `AIServiceProvider` non dichiara `$module_ns`, quindi `RouteServiceProvider` di AI non si carica.
  Dichiararlo oggi caricherebbe `routes/api.php`, che punta a `Modules\AI\App\Http\Controllers\Api\AIController`,
  classe che non esiste: prima va deciso se quelle rotte servono.

## Conferma

- `Xot/tests/Unit/Providers/CommandAutoregistrationTest.php`: nessun elenco a mano, ogni provider dichiara la cartella.
- `Xot/tests/Unit/Deploy/ConsoleComponentsCacheTest.php`: ogni comando concreto dei moduli attivi e' in Artisan.


---

## Fonte: `docs/adr/0049-adopt-madr-4.md`

---
title: "Tutti gli ADR e le story BMAD seguono MADR 4.0.0"
document_type: decision
updated: 2026-12-16
status: "accepted"
date: 2026-12-09
decision-makers: [Xot]
consulted: [adr.github.io/madr 4.0.0]
informed: [tutti i moduli e temi Laraxot]
qmd: "ADR 0049 MADR 4.0.0 adozione ADR story formato intestazioni inglesi Chosen option Good because status superseded by ADR-NNNN template 0000 gate AdrsAreMadrFormatTest"
related:
  - ./0000-template.md
  - ./0039-bmad-stories-use-madr.md
  - ./0040-bmad-stories-numbered-filenames.md
  - ../stories/0000-template.story.md
  - ../../tests/Unit/Docs/AdrsAreMadrFormatTest.php
---

# Tutti gli ADR e le story BMAD seguono MADR 4.0.0

## Context and Problem Statement

Al 2026-12-09 i 108 ADR numerati di moduli e temi usano tre forme: 89 con intestazioni italiane (Contesto/Decisione, imposte dalla regola 2 di [0039](decisions-01.md)), 13 MADR inglese, 6 fuori da ogni formato. Il template Xot `0000-template.md`, citato da 38 file, era stato cancellato dal sync `17d66330da`, e nessun test controllava il corpo degli ADR. Quale formato rende gli ADR leggibili, cercabili e verificabili come le story, e come lo facciamo rispettare?

## Decision Drivers

* Uno standard esterno, documentato e versionato, invece di un formato locale che deriva a ogni agente.
* Stessa grammatica per ADR e story BMAD (ADR 0039 l'ha già data alle story).
* Intestazioni stabili per `grep`, QMD e gate Pest.
* Nessuna riscrittura di massa: dati e storia restano, si migra al tocco.

## Considered Options

* MADR 4.0.0 con intestazioni e formule fisse inglesi, testo libero italiano
* MADR tradotto in italiano (stato attuale degli ADR, regola 2 di 0039)
* Nygard classico (Status/Context/Decision/Consequences)
* Forma libera per pacchetto

## Decision Outcome

Chosen option: "MADR 4.0.0 con intestazioni e formule fisse inglesi, testo libero italiano", because è l'unica opzione che usa lo standard alla lettera (strumenti e agenti lo riconoscono), allinea ADR e story sulle stesse intestazioni e permette un gate meccanico.

Regole:

1. Ogni ADR **nuovo** nasce da [0000-template.md](decisions-01.md) (MADR 4.0.0 completo). Obbligatorie per MADR: titolo, `## Context and Problem Statement`, `## Considered Options`, `## Decision Outcome` con la riga `Chosen option: "…", because …`. Nel progetto sono attese anche `## Decision Drivers`, `### Consequences` (`Good, because` / `Bad, because` / `Neutral, because`) e `### Confirmation` con il test che fa da fitness function. Facoltative: `## Pros and Cons of the Options`, `## More Information`.
2. Frontmatter MADR: `status` tra virgolette (`"proposed"`, `"accepted"`, `"rejected"`, `"deprecated"`, `"superseded by ADR-NNNN"` — solo l'identificativo, senza link), `date` = ultimo aggiornamento, `decision-makers`, `consulted`, `informed`; più `qmd` (obbligo del progetto).
3. Nome file `NNNN-titolo-con-trattini.md`, invariato (Xot 0040 e memoria `adr-numbered-madr-template`). La cartella resta `docs/adr/` del pacchetto owner, non `docs/decisions/` di MADR: rinominare 20+ cartelle e 38 link non porta valore.
4. Titolo senza numero; un ADR = una decisione; elenchi con `*`.
5. Supersede: il vecchio ADR passa a `status: "superseded by ADR-NNNN"`, il nuovo lo cita in `## More Information`. Superamento parziale: il vecchio resta `accepted` e annota la regola superata.
6. La regola 2 di 0039 (intestazioni italiane per gli ADR) è **superata da questo ADR**. Gli ADR italiani legacy restano validi e si migrano quando vengono modificati (boy-scout).
7. Le story BMAD continuano a seguire 0039/0040 e il template [0000-template.story.md](domain-09.md#0000-template-story-db2282d44a), ora allineato a MADR 4.0.0 (formula `Chosen option`, `Pros and Cons`, `More Information`, ruoli RACI) più le estensioni BMAD Acceptance Criteria ed Esito.

### Consequences

* Good, because ADR e story hanno una sola grammatica e lo standard pubblico fa da documentazione.
* Good, because il gate rende misurabile il debito invece di affidarlo alla review.
* Bad, because per un periodo convivono ADR inglesi e italiani (89 legacy).
* Neutral, because `docs/adr/` diverge da `docs/decisions/` di MADR; è una scelta di path, non di formato.

### Confirmation

* `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/AdrsAreMadrFormatTest.php`:
  * ogni ADR numerato ha le tre sezioni obbligatorie MADR (o, se legacy, gli equivalenti italiani `## Contesto` + `## Decisione`/`## Esito`); nessun ADR fuori formato è ammesso (i 6 trovati il 2026-12-09 sono stati convertiti in MADR 4.0.0, story 0187);
  * ogni ADR con `date`/`created` dal 2026-12-09 in poi usa le intestazioni inglesi MADR e la riga `Chosen option:`;
  * `status` del frontmatter è un valore MADR.
* `BmadStoriesAreMadrFormatTest.php` resta il gate delle story.

## Pros and Cons of the Options

### MADR 4.0.0 con intestazioni inglesi

* Good, because coincide con lo standard e con le story.
* Bad, because intestazioni inglesi accanto a prosa italiana.

### MADR tradotto in italiano

* Good, because tutto in una lingua.
* Bad, because non è più MADR alla lettera e diverge dalle story.

### Nygard classico

* Good, because minimo.
* Bad, because senza opzioni considerate né conferma: perde il trade-off.

### Forma libera

* Bad, because è la causa dei 6 ADR non verificabili.

## More Information

* Fonte: <https://adr.github.io/madr/> (MADR 4.0.0, 2024-09-17). Differenze 3.x → 4.x: `Validation` → `### Confirmation` sotto Decision Outcome, `deciders` → `decision-makers`, status tra virgolette senza link, template minimal/bare.
* Supera parzialmente ADR-0039 (regola 2). Story: [0187-adopt-madr-4](domain-04.md).
