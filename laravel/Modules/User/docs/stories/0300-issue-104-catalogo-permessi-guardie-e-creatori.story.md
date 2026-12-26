---
document_type: story
updated: 2026-12-16
title: "Catalogo permessi: survey-pdf.activate dichiarato, una sola via di creazione, nomi sempre letterali"
status: review
date: 2026-12-15
module: User
related:
  - ../adr/0008-catalogo-permessi-dichiarato-non-autocreato.md
  - ./0248-permessi-catalogo-dichiarato-non-autocreato.story.md
  - ../../database/seeders/PermissionSeeder.php
  - ../../tests/Unit/Issue104PermissionCatalogDriftTest.php
issues: [104]
qmd: "bmad story MADR hasPermissionToOrCreate catalogo permessi seeder survey-pdf.activate UserPermissionBasePolicy firstOrCreate guardia drift"
---

# Catalogo permessi: survey-pdf.activate dichiarato, una sola via di creazione, nomi sempre letterali

Issue: [laraxot/module_quaeris_fila5#104](https://github.com/laraxot/module_quaeris_fila5/issues/104) (minimo privilegio, REQ-18/20).

Fase BMAD: Implementation, giro 4 corsia D. Delta sopra l'ADR User 0008 e la story 0190, gia' su `dev`.

## Context and Problem Statement

L'ADR 0008 ha spento la creazione dei permessi nel metodo `hasPermissionToOrCreate()` e ha dichiarato il catalogo nel
`PermissionSeeder`. Rimisurato il 2026-12-15 sera su `origin/dev` (`8b8692ce2f`) restano tre buchi che rendono il catalogo
di nuovo un'ipotesi:

1. `survey-pdf.activate` e' controllato da `SurveyPdfPolicy::activateSurveys()` (#158, arrivato dopo la guardia) e **non e'
   nel seeder**: il test di drift e' rosso su `dev`, e il permesso non compare nell'editor dei ruoli, quindi nessun gestore
   non super-admin puo' attivare rilevazioni via API.
2. `UserPermissionBasePolicy::before()` fa `Permission::firstOrCreate()` senza passare dall'interruttore
   `permission.auto_create_missing`: una seconda via di creazione, incondizionata. Nessuna classe la estende (`rg` su
   `Modules/`, `Themes/`, `app/`: solo documentazione).
3. Il test di drift estrae solo i nomi **letterali**: un nome costruito (`$prefix.'.view'`) non verrebbe mai visto e la
   guardia passerebbe in silenzio.

Come si impedisce al 202esimo punto di chiamata di riaprire il problema, senza un `sed` su un bersaglio che si muove?

## Decision Drivers

- Il catalogo e' un contratto verificabile, non una convenzione.
- Un controllo in lettura non deve poter scrivere in `permissions`, da nessun percorso.
- Niente codice nuovo se basta togliere codice morto e stringere un test che esiste gia'.
- I test non si eseguono in questo giro (nessun Pest, database reale di sviluppo): la logica e' verificata fuori da Pest.

## Considered Options

- Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` nei 201 punti: scartata dall'ADR 0008 (ogni permesso non seminato
  diventa un 500 finche' il seeder non gira in produzione).
- Lasciare `UserPermissionBasePolicy` com'e': non ha chiamanti, ma e' una trappola per la prossima policy che la estende.
- Aggiungere una regola nel linter statico di #181: scartata, e' di un'altra corsia e il test di drift esiste gia'.

## Decision Outcome

Chosen option: "dichiarare, togliere, stringere", because chiude i tre buchi con una riga di seeder, un file cancellato e due
asserzioni nel test che il catalogo gia' ha.

- `PermissionSeeder`: aggiunto `survey-pdf.activate`.
- Cancellato `UserPermissionBasePolicy` (astratta, nessuna sottoclasse).
- `Issue104PermissionCatalogDriftTest`: due asserzioni nuove (ogni `->hasPermissionToOrCreate(` ha un nome letterale;
  `findOrCreate|firstOrCreate|updateOrCreate|create` su `Permission` solo in `HasSpatiePermission` e nell'editor dei ruoli) e la
  scansione dei file condivisa in una funzione sola.

### Consequences

- Good, because il permesso di #158 puo' essere assegnato dopo `db:seed --class=PermissionSeeder` (da eseguire in produzione).
- Good, because un nome costruito o una nuova via di creazione fanno fallire il test invece di passare in silenzio.
- Bad, because il seeder non assegna il permesso a nessun ruolo: l'attivazione via API resta negata finche' un amministratore
  non lo concede (voluto, fail-closed).
- Neutral, because i nomi usati con `hasPermissionTo('...')` semplice nelle policy generate di altri moduli non sono coperti
  (vedi Confirmation): non e' una regressione, e' un perimetro che questa story non allarga.

### Confirmation

Eseguito (fuori da Pest, con uno script PHP locale non versionato che riproduce le asserzioni): 167 nomi controllati,
169 voci nel seeder (due sono `name` e `guard_name` catturati dalla regex), 0 mancanti; 174 chiamate, 174 con nome letterale;
creatori di permessi: `HasSpatiePermission`, `EditRole`, `CreateRole` (commento) e nessun altro. Sul seeder di `origin/dev`
`survey-pdf.activate` e' assente (0 occorrenze): il test sarebbe stato rosso.
Non eseguito: Pest. Non misurato: il database di produzione.

Perimetro NON coperto, misurato: nelle policy generate di Limesurvey (363), Xot (84), Geo (77), Cms (42), Job, Activity,
Media, Lang, Chart, Setting, Tenant si usa `hasPermissionTo('nome')` semplice con circa 680 nomi distinti non dichiarati nel
seeder. Spatie lancia `PermissionDoesNotExist` se la riga manca: il rischio e' un 500 per un utente non admin, non un accesso
indebito. Quaeris e User non hanno chiamate semplici con nomi letterali. Decisione da prendere con i dati di produzione:
`user:permission-matrix` (orphans) e un confronto con `permissions.name`.
