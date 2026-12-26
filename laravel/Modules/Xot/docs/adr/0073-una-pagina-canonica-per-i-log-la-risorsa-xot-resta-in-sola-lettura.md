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
