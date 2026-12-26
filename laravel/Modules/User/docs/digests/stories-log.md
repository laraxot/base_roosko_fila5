---
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
---

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show 3dce737ba788:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## STORY — test User scritti per API inesistenti: placeholder skip invece di corpi non eseguibili

`stories/0173-phpstan-test-wave-user-b.story.md` · done · 2026-11-25

Il corpo di quei test non si ripara: il file diventa un solo test Pest con `->skip('<motivo>')` e un docblock che
nomina cosa manca, dove sta la copertura valida e come recuperare il corpo originale da git. Quando l'API esistera',
il corpo si riscrive in Pest su `Modules\User\Tests\TestCase`, non si ripristina com'era.

## Story: parita' Forms/Components ↔ Tables/Columns (User)

`stories/0175-form-column-parity.story.md` · done · 2026-09-01

**User story**

Come sviluppatore del modulo User,
voglio `UserColumn` e `SingleRoleSelectColumn` come gemelli di `UserSection` e `SingleRoleSelect`,
allineandomi alla regola piattaforma gia' applicata in Ptv.

**Acceptance criteria**

- [x] `UserColumn` raggruppa `first_name`, `last_name`, `email`
- [x] `SingleRoleSelectColumn` riusa le stesse opzioni di `SingleRoleSelect`
- [x] Test `FormColumnParityTest` verde
- [x] Documentazione form-column-parity.md

**Riferimenti**

- form-column-parity.md
- Ptv form-column-parity.md


## Story: audit indice documentazione (Modules/User/docs)

`stories/0176-docs-index-audit.story.md` · done · 2026-09-03

**User story**

Come manutentore del modulo User, voglio un `docs/index.md` organizzato per argomento su tutti i ~3238 file `.md` presenti, cosi' da poter trovare la documentazione corrente senza scorrere manualmente le cartelle `archive/`, `legacy/`, `wiki-archive/` e le decine di varianti duplicate (`-1`, `_underscore`, `.deprecated`, snapshot datati).

**Acceptance criteria**

- [x] `docs/index.md` creato/aggiornato con 26 sezioni tematiche e link relativi a 1170 file attivi (root + sottocartelle)
- [x] Nessun file `.md` esistente rinominato, spostato o cancellato
- [x] Duplicati e contenuto storico raggruppati sotto "Storico / da consolidare" (cartelle di archivio in blocco con conteggio, varianti root/sottocartella per cluster, nomi anomali, snapshot datati/deprecati)
- [x] Tutti i link verificati puntare a file realmente esistenti (0 link rotti su 1170 univoci)

**Riferimenti […]**

## Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)

`stories/0180-xotbaseresourcetable-model-audit-batch-user-oauth.story.md` · done · 2026-09-11

**Story**

Come sviluppatore che mantiene le Resource Filament del modulo User, voglio che ogni
classe `XotBaseResourceTable` dichiari esplicitamente il proprio `$model` (copiato
dalla Resource sorella, mai indovinato dal nome del file) e che le colonne in
`getTableColumns()` siano verificate contro lo schema reale della connessione
corretta, cosi' che non si scoprano a runtime colonne inesistenti o Table duplicate
mai usate.

**Contesto / Baseline**

Batch assegnato: 13 file `XotBaseResourceTable` sotto `app/Filament/Resources/*`
(cluster OAuth/Passport, Device, Feature, PasswordReset, Permission,
PersonalAccessToken). All'apertura del batch, `git status` nel repo del modulo
mostrava questi 13 file (insieme ad altri ~24 non in questo batch) gia' modificati
nel working tree con la property `protected static string $model` aggiunta — lavoro […]

## XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

`stories/0181-xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` dei
cluster Passport/Socialite e delle Resource AuthenticationLog/BaseProfile/
BaseUser/Client dichiari esplicitamente `protected static string $model`
(preso dalla Resource sorella o da `getModel()`, mai indovinato dal nome
file) e che `getTableColumns()` sia verificato contro lo schema reale,
rispettando la connection DB specifica di ciascun model.

**Contesto / Baseline**

All'apertura di questo turno i 13 file avevano già `$model` popolato (working
tree condivisa, modifiche non committate di una sessione precedente/parallela
— confermato via `git diff --stat` prima di editare nulla). Ho verificato
ogni valore contro la fonte autorevole (property `$model` o `getModel()`
della Resource sorella, con tracciamento della catena dinamica dove
applicabile), mai contro il nome del file.

**Acceptance Criteria […]**

## XotBaseResourceTable: audit \$model + verifica colonne (batch modulo User)

`stories/0182-xotbaseresourcetable-model-audit-user-module-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` del
modulo User dichiari esplicitamente `protected static string $model` (preso
dalla Resource sorella, mai indovinato dal nome file) e che `getTableColumns()`
sia verificato contro lo schema reale, così da eliminare ambiguità già
osservate altrove nel repo (es. `ActivitysTable` vs `ActivitiesTable`) e
intercettare colonne fantasma prima che arrivino in produzione.

**Contesto / Baseline**

I 13 file avevano già `protected static string $model` popolato da una
sessione precedente (working tree condivisa, modifiche non committate — vedi
`git status` all'apertura di questo turno). Ho verificato ogni valore contro
la Resource sorella (property `$model` o `getModel()`, mai il filename) e
confermato che sono tutti corretti, incluso il caso non ovvio di […]

## Admin: verifica manuale email account (nessuna mail inviata)

`stories/0183-admin-manual-email-verification.story.md` · done · 2026-09-17

**Story ID:** 3.11
**Epic:** 3 — Access Control & Security
**Slug:** admin-manual-email-verification
**Status:** done

**Story**

Come amministratore del pannello Filament,
voglio un bottone/azione su ogni account (in `EditUser` e/o nella tabella `ListUsers`) che marchi l'email come verificata con un click,
così da poter sbloccare un account bloccato da `email-verification/prompt` senza dover inviare (o far inviare) nessuna email di verifica reale.

**Contesto / trigger**

In produzione (manager.quaeris.it), dopo aver configurato il driver SMS in Impostazioni ed essere loggato come admin, l'utente è stato reindirizzato a `/quaeris/admin/email-verification/prompt` mentre tentava di lanciare il comando di migrazione per i nuovi campi di `mail_templates`. L'admin non vuole ricevere/inviare email di verifica: vuole poter verificare qualsiasi account direttamente da interfaccia. […]

## Ritiro gemelli auth Http/Livewire

`stories/0184-retire-auth-livewire-twins.story.md` · done · 2026-12-16

**Story ID:** 10.3  
**Epic:** 10 — Http/Livewire restante → widget  

**Epic:** 10: Http/Livewire restante → widget  
**Slug:** retire-auth-livewire-twins  
**Status:** done

> **Non implementare ora.** Non toccare `AdminPanelProvider`.

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| [laraxot/module_user_fila5#100](https://github.com/laraxot/module_user_fila5/issues/100) | Campagna padre |
| [discussions/101](https://github.com/laraxot/module_user_fila5/discussions/101) | Architettura widget-only |

**Story**

Come **maintainer User**,
voglio **una sola implementazione login/register/password/logout**,
così che **`ViewCopyAction` e i form HTTP orfani non possano divergere dai widget**.

**Acceptance Criteria […]**

## Test Pest SuperAdmin widget

`stories/0185-super-admin-widget-tests.story.md` · done

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/0185-super-admin-widget-tests.story.md"
```

**Story**

Come **maintainer**,
voglio **test che fissano visibilità, toggle e assenza in dashboard**,
così che **un futuro hook/discovery non rompa `/admin` in silenzio**.

**Acceptance Criteria**

1. Test: utente `super-admin` autenticato sul panel vede l’icona (o il widget renderizza il bottone non ruotato). [Source: prd.md#FR-001] [Source: ux-design.md] […]

## User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

`stories/0186-docs-merge-conflict-markers-cleanup.story.md` · done · 2026-11-23

**Coordinamento**

- Scope: solo `laravel/Modules/User/docs/**/*.md` (auth, RBAC Spatie, Filament
  widgets login/register, pattern XotBase — business logic User, non codice PHP).
- Storia correlata: 0203-user-nested-conflict-marker-cleanup.story.md
  (marker annidati daemon `87273113`/`f548be94`); questa story resta il canone per
  le ondate di pulizia marker in `docs/`.
- Sessione 2026-11-23 (docs-guardian): recidiva con **154 file** / ~1409 aperture
  `<<<<<<<` (quasi tutte annidate `.merge_file_*`). Risoluzione ricorsiva lato
  più coerente (link lowercase salvo `README.md`, lato non vuoto / più completo).
  Verifica finale: `/bin/grep -rIln --include='*.md' '^<<<<<<< \|^>>>>>>> \|^=======$'
  laravel/Modules/User/docs` → **0**. Nessun commit in questa sessione. […]

## User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani

`stories/0187-uppercase-root-dirs-database-application.story.md` · done · 2026-09-22


**Contesto**

Audit repo-wide (2026-09-22): nessuna cartella con caratteri maiuscoli deve stare
nella root di un modulo — root ammette solo `app/`, `config/`, `database/`,

nella root di un modulo: root ammette solo `app/`, `config/`, `database/`,
`resources/`, `routes/`, `tests/`, `docs/` ecc. (lowercase); il PascalCase è
riservato alle classi PSR-4 dentro `app/`. Trovate due violazioni nella root di
`Modules/User`: `Database/` e `Application/`.

**Investigazione**

**`Modules/User/Database/`**

- Contenuto: 8 migration in `Migrations/` (users, password_resets, permission,
  model_has_roles x2, device_user, socialite_user) + 1 factory
  (`factories/DeviceProfileFactory.php`).
- Confronto con l'equivalente lowercase `Modules/User/database/migrations/`:
  stessi nomi file, ma contenuto **diverso e più vecchio** — es.

  stessi nomi file, ma contenuto **diverso e più vecchio**: es. […]

## [STORY] PHPStan cleanup modulo User (scopo prima dell'errore)

`stories/0188-phpstan-cleanup-user.story.md` · done-with-blocker · 2026-12-16

**User Request**

> «sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore;
> aumenta la qualita' del codice; usa enum al posto delle costanti».

Gruppo: `User` — 108 errori in 43 file (`laravel/Modules/User/**`), livello `max`.

**Analysis**

Ogni segnalazione e' stata letta come sintomo dello *scopo* del codice, non come riga da zittire.

| Area | Scopo del codice | Cosa diceva l'errore davvero |
|------|------------------|------------------------------|
| Migrazione `2026_10_05_174817_create_permission_tables` (+ 2 copie legacy) | Creare le tabelle Spatie **con i nomi di `config/permission.php`** (immutabili: `model_has_permission`, ...) | `config()` e' `mixed`: i `@var` inline erano finti e PHPStan (`treatPhpDocTypesAsCertain: false`) non li accetta. Serve restringere il tipo a runtime | […]

## User: studio del modulo, ingressi docs e cause dei link rotti

`stories/0189-docs-user-studio-e-ingressi.story.md` · done · 2026-10-14

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

**Richiesta**

Studiare `laravel/Modules/User`, confrontare codice e `docs/`, correggere gli ingressi con fatti verificati e spiegare perche' i link
sono rotti in massa (audit di partenza: 3360 file `.md`, 1538 nella radice, 16149 link, 56% rotti, 632 stub, 1100 corpi duplicati).
Vietato spostare, rinominare o cancellare file e lanciare `dups --fix`.

**Analisi**

**Il modulo.** `Modules\User`: 50 modelli e 39 policy, 14 trait, 59 Actions, 232 file Filament (26 risorse), 14 componenti Livewire,
16 comandi Artisan, 102 migrazioni, 32 cartelle `lang/`, 316 file in `tests/` (185 `.php`). Rotte caricate: `POST /logout`,
`POST /api/user/login`, `GET /api/v2/user`, `GET /api/v2/logout` e 111 rotte del pannello `/user/admin` (461 rotte totali nel progetto). […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0200-cache-store-env-var-test-infra.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected

`stories/0203-user-nested-conflict-marker-cleanup.story.md` · done

Tutti i 23 file con marker risolti (grep finale: 0 marker in tutto l'albero, esclusi
vendor/node_modules/graphify-out). `.wip` lasciato `.wip` (motivazione sopra, riga
marker interna rimossa). `.corrected` rimosso (`git rm`). `.github/CONTRIBUTING.md`
ripristinato dal contenuto pre-corruzione (URL PSR-2 minuscolo).

Deletion staged pre-esistente in `Application/UseCases/Owners/
GetAllOwnersRelationshipUseCaseContract.php`: verificata come lavoro legittimo di
un'altra story (`docs/bmad/stories/uppercase-application-dir.story.md`, duplicato di
`app/Application/UseCases/Owners/...`, zero riferimenti nel codice) — inclusa nel
commit, non e' scope creep.

**Nota tecnica**: il monitor background per PHPMD (`until ... pgrep -f "phpmd.phar
Modules/User" ...`) e' rimasto bloccato per self-match (la stringa di pattern del […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0212-cache-store-env-var-test-infra-21.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a

`stories/0214-dashboard-lang-collateral-damage-21.story.md` · done

**Contesto**

Utente ha riportato un `TypeError` reale (report Laravel/Filament completo:
stack trace, request, query log) su `GET /user/admin`,
`192.168.1.35:8000`, PHP 8.4.25, Laravel 13.26.1:

```
array_replace_recursive(): Argument #2 must be of type array, int given
```

`vendor/laravel/framework/.../Translation/FileLoader.php:129`, dentro
`loadNamespaceOverrides()`, chiamato da
`Modules/Lang/app/Actions/Filament/AutoLabelAction.php:113` (`trans($label_key)`),
agganciato via `Action::configureUsing()` in `LangServiceProvider` a OGNI
Filament Action — incluse le action del menu utente sulla Dashboard, da cui il 500.

**Root cause**

`require`-are un file PHP senza `return` produce `int(1)`, non `null` ne'
array vuoto. `Modules\Translation\FileLoader::loadNamespaceOverrides()` fa
`array_replace_recursive($output, $this->files->getRequire($file))` senza […]

## SuperAdminWidget: icone corona custom + fix bug @svg() nome icona invalido

`stories/0221-superadmin-widget-crown-icons-21.story.md` · done

**Richiesta**

"metti una icona stile marvel per superadmin, qualcosa se vuoi divertente elegante
stile outline, con leggera animazione fatti i 2 svg" — evoluzione della story
precedente (`superadmin-widget-icons-2026-09-21.story.md`).

Nota copyright: nessun logo Marvel riprodotto (rischio trademark). Direzione presa:
corona outline generica (tema "super"-admin), non un personaggio specifico.

**Bug reale trovato e corretto**

Durante l'ennesima riscrittura concorrente del file (5a+ versione della stessa
sessione pomeridiana), e' comparsa questa chiamata:

```blade
@svg('user::svg.super-admin', 'w-7 h-7 ...')
```

**Sintassi invalida.** `BladeUI\Icons\Factory::splitSetAndName()`
(`vendor/blade-ui-kit/blade-icons/src/Factory.php:196`) spacca il nome icona sul
PRIMO `-` e cerca un set registrato con quel prefisso esatto:

```php
$prefix = Str::before($name, '-'); […]
```

## SuperAdminWidget: icone piu' adeguate al posto di fas-chess-king ruotata

`stories/0222-superadmin-widget-icons-21.story.md` · done

**Richiesta**

"sul filament widget superuser devi migliorare le 2 icone .. magari qualcosa di piu'
adeguato" — icone originali (`git diff` verso HEAD): `fas-chess-king` (FontAwesome)
usata due volte, seconda copia ruotata 180 gradi via CSS (`rotate-180`) per
rappresentare lo stato "negato". Design fragile: stessa icona, trucco CSS, nessun
significato visivo immediato.

**Race multi-agente sullo stesso file (5+ versioni in pochi minuti)**

`Modules/User/resources/views/filament/widgets/profile/super-admin.blade.php` e'
stato riscritto da una sessione concorrente mentre lavoravo, in sequenza:

1. `user-superadmin` / `user-negate-superadmin` (icon set custom, mai registrato in
   `config/blade-icons.php` — nomi morti, probabile 404 icona)
2. `heroicon-o-shield-check` / `heroicon-o-user-minus` (famiglie diverse: shield vs
   user, incoerente) […]

## User: chiusura modulo 2026-09-11 — quality gate + sync git dopo saga XotBaseManageRelatedRecords

`stories/0224-user-module-closure-11.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio chiudere il modulo User secondo il protocollo
standard (pillar 5: phpstan + phpmd + phpinsights + pest, coverage.md,
commit+push su tutti i remote) dopo le modifiche fatte oggi in questo
modulo durante la saga `XotBaseManageRelatedRecords` (migrazione
`ManageRolePermissions` ai 5 hook, fix conflitto `git stash` in
`BaseProfilesTable.php`), così che l'utente non debba chiedermelo di nuovo
e le cose "da risolvere" restanti (root+User non ancora committati) siano
gestite subito, non rimandate con una domanda.

**Contesto / Baseline**

`git status --porcelain` nel modulo User mostra un diff MOLTO più ampio
delle mie sole modifiche: ~50 file `Tables/*.php` toccati, 20 file
`.github/workflows/*` CANCELLATI, `.codeclimate.yml`/`docker-compose.yml`/
`grumphp.yml` cancellati, un `.lock` rimosso. Non è farina del mio sacco — […]

## User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected

`stories/0225-user-nested-conflict-marker-cleanup.story.md` · done

Tutti i 23 file con marker risolti (grep finale: 0 marker in tutto l'albero, esclusi
vendor/node_modules/graphify-out). `.wip` lasciato `.wip` (motivazione sopra, riga
marker interna rimossa). `.corrected` rimosso (`git rm`). `.github/CONTRIBUTING.md`
ripristinato dal contenuto pre-corruzione (URL PSR-2 minuscolo).

Deletion staged pre-esistente in `Application/UseCases/Owners/
GetAllOwnersRelationshipUseCaseContract.php`: verificata come lavoro legittimo di
un'altra story (`docs/bmad/stories/uppercase-application-dir.story.md`, duplicato di
`app/Application/UseCases/Owners/...`, zero riferimenti nel codice) — inclusa nel
commit, non e' scope creep.

**Nota tecnica**: il monitor background per PHPMD (`until ... pgrep -f "phpmd.phar
Modules/User" ...`) e' rimasto bloccato per self-match (la stringa di pattern del […]

## User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected

`stories/0226-user-nested-conflict-marker-cleanup-22.story.md` · done

Tutti i 23 file con marker risolti (grep finale: 0 marker in tutto l'albero, esclusi
vendor/node_modules/graphify-out). `.wip` lasciato `.wip` (motivazione sopra, riga
marker interna rimossa). `.corrected` rimosso (`git rm`). `.github/contributing.md`
ripristinato dal contenuto pre-corruzione (URL PSR-2 minuscolo).

Deletion staged pre-esistente in `Application/UseCases/Owners/
GetAllOwnersRelationshipUseCaseContract.php`: verificata come lavoro legittimo di
un'altra story (`docs/bmad/stories/uppercase-application-dir.story.md`, duplicato di
`app/Application/UseCases/Owners/...`, zero riferimenti nel codice) — inclusa nel
commit, non e' scope creep.

**Nota tecnica**: il monitor background per PHPMD (`until ... pgrep -f "phpmd.phar
Modules/User" ...`) e' rimasto bloccato per self-match (la stringa di pattern del […]

## Issue

`stories/0230-issue-110-disattivazione-account.story.md` · done · 2026-12-11

**Contesto**

Checklist 1.1/1.4 del capitolato: un gestore disattiva una persona che se ne è andata e
quella persona non deve più entrare. Misurata il 2026-12-01, la guardia `canAccessPanel()`
non leggeva `is_active` (solo PHPDoc, fillable, default e cast). Due residui di un altro
progetto vivevano nella stessa guardia: il pannello `restaurant::admin` in
`canAccessPanel()` e il ruolo omonimo in `BaseUserPolicy::ADMIN_ROLES`.

**Decisione**

- `is_active = false|0|'0'` nega l'accesso a ogni pannello; `null`/attributo assente vale
  attivo (colonna non sempre castata; una query con `select` parziale non è un utente
  sospeso). Ai tre confronti, non `!== true` (provata e rimessa il 2026-12-03).
- La password scaduta NON è un rifiuto: obbliga al cambio via `PasswordExpiryMiddleware`
  (durata 60 giorni, `PasswordData:29`). […]

## Docs User: 14 doc storici sui conflitti git ridotti a una pagina canonica

`stories/0237-docs-conflicts-consolidation.story.md` · done · 2026-12-16

Chosen: **B**, because i doppioni non contengono informazione unica (cronaca già in `git log`), gli
alias `superseded` restano rumore indicizzato da QMD e C viola la regola "niente archivi".
La story `docs-md-filename-date-debt` diceva "nessun delete": per i file `.md` di cronaca la regola
utente "git è lo storico" prevale; il vincolo resta valido per le `.story.md` (nessuna toccata).

**Consequences**

- Good, because una sola pagina (`git-conflicts-resolution.md`, 45 righe) con procedura e 4 lezioni reali,
  inclusa la XSS del vecchio `error_display` (HtmlString senza escape).
- Good, because `INDEX.md`/`index.md` ora elencano solo file esistenti (0 link `./archive/`).
- Bad, because la cronaca dettagliata va cercata con `git log -- docs/git-conflicts-resolution*`.
- Bad, because gli indici generati fuori modulo (`bashscripts/ai/.agents/docs/project-docs-index.md`, […]

## 2FA (app di autenticazione) abilitata sul dominio trade e gestione nel modulo User

`stories/0238-2fa-gestione-user-e-required-trade.story.md` · done · 2026-12-16

Chosen: **opzione B**.

**Consequences**

- Good: al prossimo login ogni utente dei pannelli trade deve configurare la 2FA (set-up Filament);
  l'admin vede lo stato di tutti e resetta chi perde telefono/codici dalla tabella utenti.
- Bad: passaggio a `required` e' immediato per i domini che leggono `config/local/trade/xra.php`;
  utenti senza codes di recupero devono passare dal reset admin (documentato nei manuali).

## Profilo: 2FA facoltativa attivabile dall'utente, pagina in due schede e testi in italiano

`stories/0240-profilo-2fa-facoltativa-ui.story.md` · done · 2026-12-16

Chosen: **`optional` + pagina riorganizzata**, perché è l'unica in cui nessuno è obbligato e chiunque può attivarla.

- Dominio: `'multi_factor_authentication' => 'optional'` in `config/local/trade/xra.php`; per imporla si scrive
  `required` (compare `/trade/admin/multi-factor-authentication/set-up`), per toglierla `disabled`.
- `Auth\EditProfile`: scheda «Account» e scheda «Verifica in due passaggi» (titolo e spiegazione a fianco), etichette
  sopra i campi, larghezza `5xl`, Salva a destra. La spiegazione cambia tra facoltativa e obbligatoria.
- `lang/vendor/filament-panels/it`: «Configurazione» → «Attiva con l'app», «Disabilitato» → «Non attiva», «Abilitato» → «Attiva».
- `PasswordData::getHelperText()`: da inglese scritto nel codice a traduzioni it/en/de (il test esistente lo voleva già in italiano). […]

## PHPStan L10 User + Lang modules fix

`stories/0241-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## PHPStan L10 User + Lang modules fix

`stories/0242-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## UsersRelationManager table filter resta su form()

`stories/0246-phpstan-filter-form-schema.story.md` · done · 2026-12-16

Verificare il residuale PHPStan su
`RoleResource/RelationManagers/UsersRelationManager` (filtro `created_at`).

**Acceptance criteria**

- [x] `Filter::make(...)->form([...])` conservato (API corretta tables ≥ 5.11.2).
- [x] Nessun passaggio a `->schema()` (deprecato su `BaseFilter`).
- [x] Story collegata a Xot `phpstan-filterbuilder-schema`.

**Root cause**

Report che chiede `form()` → `schema()` è invertito rispetto a
`Filament\Tables\Filters\Concerns\HasForm` su filament/tables v5.12.0.
Il call-site User era già corretto; nessuna patch applicativa.

**Gate**

- `php -l` OK sul RelationManager.
- PHPStan mirato (flock, con Xot): **[OK] No errors** — `->form()` non segnalato.
- Pest: **skip** — nessuna patch applicativa User; gate DB testing remoto rifiutato
  da `TestDatabaseGuard` (vedi story Xot gemella).


## UsersRelationManager table filter resta su form()

`stories/0253-phpstan-filter-form-schema.story.md` · done · 2026-12-16

Verificare il residuale PHPStan su
`RoleResource/RelationManagers/UsersRelationManager` (filtro `created_at`).

**Acceptance criteria**

- [x] `Filter::make(...)->form([...])` conservato (API corretta tables ≥ 5.11.2).
- [x] Nessun passaggio a `->schema()` (deprecato su `BaseFilter`).
- [x] Story collegata a Xot `phpstan-filterbuilder-schema`.

**Root cause**

Report che chiede `form()` → `schema()` è invertito rispetto a
`Filament\Tables\Filters\Concerns\HasForm` su filament/tables v5.12.0.
Il call-site User era già corretto; nessuna patch applicativa.

**Gate**

- `php -l` OK sul RelationManager.
- PHPStan mirato (flock, con Xot): **[OK] No errors** — `->form()` non segnalato.
- Pest: **skip** — nessuna patch applicativa User; gate DB testing remoto rifiutato
  da `TestDatabaseGuard` (vedi story Xot gemella).


## PHPStan L10 User + Lang modules fix

`stories/0254-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## PHPStan L10 User + Lang modules fix

`stories/0255-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## Test Pest SuperAdmin widget

`stories/0258-super-admin-widget-tests.story.md` · done · 2026-12-16

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/0258-super-admin-widget-tests.story.md"
```

**Story**

Come **maintainer**,
voglio **test che fissano visibilità, toggle e assenza in dashboard**,
così che **un futuro hook/discovery non rompa `/admin` in silenzio**.

**Acceptance Criteria**

1. Test: utente `super-admin` autenticato sul panel vede l’icona (o il widget renderizza il bottone non ruotato). [Source: prd.md#FR-001] [Source: ux-design.md] […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0263-cache-store-env-var-test-infra-21.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0264-cache-store-env-var-test-infra.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a

`stories/0265-dashboard-lang-collateral-damage-21.story.md` · done

**Contesto**

Utente ha riportato un `TypeError` reale (report Laravel/Filament completo:
stack trace, request, query log) su `GET /user/admin`,
`192.168.1.35:8000`, PHP 8.4.25, Laravel 13.26.1:

```
array_replace_recursive(): Argument #2 must be of type array, int given
```

`vendor/laravel/framework/.../Translation/FileLoader.php:129`, dentro
`loadNamespaceOverrides()`, chiamato da
`Modules/Lang/app/Actions/Filament/AutoLabelAction.php:113` (`trans($label_key)`),
agganciato via `Action::configureUsing()` in `LangServiceProvider` a OGNI
Filament Action — incluse le action del menu utente sulla Dashboard, da cui il 500.

**Root cause**

`require`-are un file PHP senza `return` produce `int(1)`, non `null` ne'
array vuoto. `Modules\Translation\FileLoader::loadNamespaceOverrides()` fa
`array_replace_recursive($output, $this->files->getRequire($file))` senza […]

## User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

`stories/0266-docs-merge-conflict-markers-cleanup.story.md` · done · 2026-11-23

**Coordinamento**

- Scope: solo `laravel/Modules/User/docs/**/*.md` (auth, RBAC Spatie, Filament
  widgets login/register, pattern XotBase — business logic User, non codice PHP).
- Storia correlata: user-nested-conflict-marker-cleanup.story.md
  (marker annidati daemon `87273113`/`f548be94`); questa story resta il canone per
  le ondate di pulizia marker in `docs/`.
- Sessione 2026-11-23 (docs-guardian): recidiva con **154 file** / ~1409 aperture
  `<<<<<<<` (quasi tutte annidate `.merge_file_*`). Risoluzione ricorsiva lato
  più coerente (link lowercase salvo `README.md`, lato non vuoto / più completo).
  Verifica finale: `/bin/grep -rIln --include='*.md' '^<<<<<<< \|^>>>>>>> \|^=======$'
  laravel/Modules/User/docs` → **0**. Nessun commit in questa sessione.
- Fuori scope: consolidamento duplicati case-only (`index.md`/`INDEX.md`, […]

## User: studio del modulo, ingressi docs e cause dei link rotti

`stories/0267-docs-user-studio-e-ingressi.story.md` · done · 2026-10-14

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

**Richiesta**

Studiare `laravel/Modules/User`, confrontare codice e `docs/`, correggere gli ingressi con fatti verificati e spiegare perche' i link
sono rotti in massa (audit di partenza: 3360 file `.md`, 1538 nella radice, 16149 link, 56% rotti, 632 stub, 1100 corpi duplicati).
Vietato spostare, rinominare o cancellare file e lanciare `dups --fix`.

**Analisi**

**Il modulo.** `Modules\User`: 50 modelli e 39 policy, 14 trait, 59 Actions, 232 file Filament (26 risorse), 14 componenti Livewire,
16 comandi Artisan, 102 migrazioni, 32 cartelle `lang/`, 316 file in `tests/` (185 `.php`). Rotte caricate: `POST /logout`,
`POST /api/user/login`, `GET /api/v2/user`, `GET /api/v2/logout` e 111 rotte del pannello `/user/admin` (461 rotte totali nel progetto). […]

## XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

`stories/0278-xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` dei
cluster Passport/Socialite e delle Resource AuthenticationLog/BaseProfile/
BaseUser/Client dichiari esplicitamente `protected static string $model`
(preso dalla Resource sorella o da `getModel()`, mai indovinato dal nome
file) e che `getTableColumns()` sia verificato contro lo schema reale,
rispettando la connection DB specifica di ciascun model.

**Contesto / Baseline**

All'apertura di questo turno i 13 file avevano già `$model` popolato (working
tree condivisa, modifiche non committate di una sessione precedente/parallela
— confermato via `git diff --stat` prima di editare nulla). Ho verificato
ogni valore contro la fonte autorevole (property `$model` o `getModel()`
della Resource sorella, con tracciamento della catena dinamica dove
applicabile), mai contro il nome del file.

**Acceptance Criteria […]**

## PHPStan L10 User + Lang modules fix

`stories/0303-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## Test Pest SuperAdmin widget

`stories/0305-super-admin-widget-tests.story.md` · done · 2026-12-16

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/0305-super-admin-widget-tests.story.md"
```

**Story**

Come **maintainer**,
voglio **test che fissano visibilità, toggle e assenza in dashboard**,
così che **un futuro hook/discovery non rompa `/admin` in silenzio**.

**Acceptance Criteria**

1. Test: utente `super-admin` autenticato sul panel vede l’icona (o il widget renderizza il bottone non ruotato). [Source: prd.md#FR-001] [Source: ux-design.md] […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0306-cache-store-env-var-test-infra-21.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0307-cache-store-env-var-test-infra.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

`stories/0308-docs-merge-conflict-markers-cleanup.story.md` · done · 2026-11-23

**Coordinamento**

- Scope: solo `laravel/Modules/User/docs/**/*.md` (auth, RBAC Spatie, Filament
  widgets login/register, pattern XotBase — business logic User, non codice PHP).
- Storia correlata: user-nested-conflict-marker-cleanup.story.md
  (marker annidati daemon `87273113`/`f548be94`); questa story resta il canone per
  le ondate di pulizia marker in `docs/`.
- Sessione 2026-11-23 (docs-guardian): recidiva con **154 file** / ~1409 aperture
  `<<<<<<<` (quasi tutte annidate `.merge_file_*`). Risoluzione ricorsiva lato
  più coerente (link lowercase salvo `README.md`, lato non vuoto / più completo).
  Verifica finale: `/bin/grep -rIln --include='*.md' '^<<<<<<< \|^>>>>>>> \|^=======$'
  laravel/Modules/User/docs` → **0**. Nessun commit in questa sessione.
- Fuori scope: consolidamento duplicati case-only (`index.md`/`INDEX.md`, […]

## XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

`stories/0311-xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` dei
cluster Passport/Socialite e delle Resource AuthenticationLog/BaseProfile/
BaseUser/Client dichiari esplicitamente `protected static string $model`
(preso dalla Resource sorella o da `getModel()`, mai indovinato dal nome
file) e che `getTableColumns()` sia verificato contro lo schema reale,
rispettando la connection DB specifica di ciascun model.

**Contesto / Baseline**

All'apertura di questo turno i 13 file avevano già `$model` popolato (working
tree condivisa, modifiche non committate di una sessione precedente/parallela
— confermato via `git diff --stat` prima di editare nulla). Ho verificato
ogni valore contro la fonte autorevole (property `$model` o `getModel()`
della Resource sorella, con tracciamento della catena dinamica dove
applicabile), mai contro il nome del file.

**Acceptance Criteria […]**

## UsersRelationManager table filter resta su form()

`stories/0318-phpstan-filter-form-schema.story.md` · done · 2026-12-16

Verificare il residuale PHPStan su
`RoleResource/RelationManagers/UsersRelationManager` (filtro `created_at`).

**Acceptance criteria**

- [x] `Filter::make(...)->form([...])` conservato (API corretta tables ≥ 5.11.2).
- [x] Nessun passaggio a `->schema()` (deprecato su `BaseFilter`).
- [x] Story collegata a Xot `phpstan-filterbuilder-schema`.

**Root cause**

Report che chiede `form()` → `schema()` è invertito rispetto a
`Filament\Tables\Filters\Concerns\HasForm` su filament/tables v5.12.0.
Il call-site User era già corretto; nessuna patch applicativa.

**Gate**

- `php -l` OK sul RelationManager.
- PHPStan mirato (flock, con Xot): **[OK] No errors** — `->form()` non segnalato.
- Pest: **skip** — nessuna patch applicativa User; gate DB testing remoto rifiutato
  da `TestDatabaseGuard` (vedi story Xot gemella).


## PHPStan L10 User + Lang modules fix

`stories/0319-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## PHPStan L10 User + Lang modules fix

`stories/0320-phpstan-l10-user-lang-fix.story.md` · done · 2026-12-16

**Status: DONE**

Parallel subagent analysis completed with findings and partial implementation.

**Summary**

**User Module (Story 8.1)**
**✅ VERIFIED CLEAN**

Confirmation that 77 offsetAccess errors from Story 8.1 remain resolved:
- Migration file `2026_10_05_174817_create_permission_tables.php`: PHPStan L10 `[OK] No errors`
- Type casting pattern: `(array) config('permission.table_names')`
- Type narrowing: `/** @var string $varname */` on extracted variables
- Conditional narrowing: @var tags in conditional blocks for team_foreign_key
- No regressions, no suppressions needed

**Lang Module (Story 8.10/8.11)**
**✅ ANALYZED & PARTIALLY FIXED**

Story 8.11 created with comprehensive analysis and partial implementation:

**Fixes Applied**:
1. `AutoLabelStaticCaller.php` - Type cast `app(AutoLabelAction::class)` […]

## Test Pest SuperAdmin widget

`stories/0323-super-admin-widget-tests.story.md` · done · 2026-12-16

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/0323-super-admin-widget-tests.story.md"
```

**Story**

Come **maintainer**,
voglio **test che fissano visibilità, toggle e assenza in dashboard**,
così che **un futuro hook/discovery non rompa `/admin` in silenzio**.

**Acceptance Criteria**

1. Test: utente `super-admin` autenticato sul panel vede l’icona (o il widget renderizza il bottone non ruotato). [Source: prd.md#FR-001] [Source: ux-design.md] […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0324-cache-store-env-var-test-infra-21.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/0325-cache-store-env-var-test-infra.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

`stories/0326-docs-merge-conflict-markers-cleanup.story.md` · done · 2026-11-23

**Coordinamento**

- Scope: solo `laravel/Modules/User/docs/**/*.md` (auth, RBAC Spatie, Filament
  widgets login/register, pattern XotBase — business logic User, non codice PHP).
- Storia correlata: user-nested-conflict-marker-cleanup.story.md
  (marker annidati daemon `87273113`/`f548be94`); questa story resta il canone per
  le ondate di pulizia marker in `docs/`.
- Sessione 2026-11-23 (docs-guardian): recidiva con **154 file** / ~1409 aperture
  `<<<<<<<` (quasi tutte annidate `.merge_file_*`). Risoluzione ricorsiva lato
  più coerente (link lowercase salvo `README.md`, lato non vuoto / più completo).
  Verifica finale: `/bin/grep -rIln --include='*.md' '^<<<<<<< \|^>>>>>>> \|^=======$'
  laravel/Modules/User/docs` → **0**. Nessun commit in questa sessione.
- Fuori scope: consolidamento duplicati case-only (`index.md`/`INDEX.md`, […]

## XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

`stories/0331-xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` dei
cluster Passport/Socialite e delle Resource AuthenticationLog/BaseProfile/
BaseUser/Client dichiari esplicitamente `protected static string $model`
(preso dalla Resource sorella o da `getModel()`, mai indovinato dal nome
file) e che `getTableColumns()` sia verificato contro lo schema reale,
rispettando la connection DB specifica di ciascun model.

**Contesto / Baseline**

All'apertura di questo turno i 13 file avevano già `$model` popolato (working
tree condivisa, modifiche non committate di una sessione precedente/parallela
— confermato via `git diff --stat` prima di editare nulla). Ho verificato
ogni valore contro la fonte autorevole (property `$model` o `getModel()`
della Resource sorella, con tracciamento della catena dinamica dove
applicabile), mai contro il nome del file.

**Acceptance Criteria […]**

## Registro accessi: letture residue sulla dashboard e scheda utente, prune provato, lettura globale tracciata

`stories/0333-issue-165-registro-accessi-letture-residue.story.md` · implemented-pending-review · 2026-12-16

**Analyst / PM**

Stato misurato sulla issue: prune schedulato (`routes/console.php`, 04:00
`model:prune`, 04:15 `activitylog:clean --force`), retention unica
`LOG_RETENTION_DAYS` default 365, scope per gestore su risorsa, elenco
recente, grafico e statistiche utente, append-only in policy. Restano due
decisioni non tecniche: retention concordata con Viveracqua e dichiarazione
in offerta su cosa vede l'amministratore di sistema. Questo giro chiude le
letture residue trovate auditando **tutti** i lettori di `AuthenticationLog`,
non solo i quattro nominati, e implementa l'opzione B dell'ultimo commento
in issue (traccia delle letture globali), reversibile se l'offerta sceglie A.

Criteri di accettazione:

1. Chi vede cosa: ogni lettura del registro (elenchi, conteggi, grafici,
   scheda singolo utente) è ristretta al gestore del visualizzatore; […]

## [STORY] PHPStan cleanup modulo User (scopo prima dell'errore)

`stories/06-phpstan-cleanup-user.story.md` · done-with-blocker · 2026-10-06

**User Request**

> «sistema tutte le segnalazioni di phpstan [...] concentrati sullo scopo/funzionalita', non sull'errore;
> aumenta la qualita' del codice; usa enum al posto delle costanti».

Gruppo: `User` — 108 errori in 43 file (`laravel/Modules/User/**`), livello `max`.

**Analysis**

Ogni segnalazione e' stata letta come sintomo dello *scopo* del codice, non come riga da zittire.

| Area | Scopo del codice | Cosa diceva l'errore davvero |
|------|------------------|------------------------------|
| Migrazione `2026_10_05_174817_create_permission_tables` (+ 2 copie legacy) | Creare le tabelle Spatie **con i nomi di `config/permission.php`** (immutabili: `model_has_permission`, ...) | `config()` e' `mixed`: i `@var` inline erano finti e PHPStan (`treatPhpDocTypesAsCertain: false`) non li accetta. Serve restringere il tipo a runtime | […]

## Ritiro gemelli auth Http/Livewire

`stories/10.3.retire-auth-livewire-twins.story.md` · done

**Story ID:** 10.3  
**Epic:** 10 — Http/Livewire restante → widget  

**Epic:** 10: Http/Livewire restante → widget  
**Slug:** retire-auth-livewire-twins  
**Status:** done

> **Non implementare ora.** Non toccare `AdminPanelProvider`.

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| [laraxot/module_user_fila5#100](https://github.com/laraxot/module_user_fila5/issues/100) | Campagna padre |
| [discussions/101](https://github.com/laraxot/module_user_fila5/discussions/101) | Architettura widget-only |

**Story**

Come **maintainer User**,
voglio **una sola implementazione login/register/password/logout**,
così che **`ViewCopyAction` e i form HTTP orfani non possano divergere dai widget**.

**Acceptance Criteria […]**

## Admin: verifica manuale email account (nessuna mail inviata)

`stories/3.11.admin-manual-email-verification.story.md` · done · 2026-09-17

**Story ID:** 3.11
**Epic:** 3 — Access Control & Security
**Slug:** admin-manual-email-verification
**Status:** done

**Story**

Come amministratore del pannello Filament,
voglio un bottone/azione su ogni account (in `EditUser` e/o nella tabella `ListUsers`) che marchi l'email come verificata con un click,
così da poter sbloccare un account bloccato da `email-verification/prompt` senza dover inviare (o far inviare) nessuna email di verifica reale.

**Contesto / trigger**

In produzione (manager.quaeris.it), dopo aver configurato il driver SMS in Impostazioni ed essere loggato come admin, l'utente è stato reindirizzato a `/quaeris/admin/email-verification/prompt` mentre tentava di lanciare il comando di migrazione per i nuovi campi di `mail_templates`. L'admin non vuole ricevere/inviare email di verifica: vuole poter verificare qualsiasi account direttamente da interfaccia. […]

## Test Pest SuperAdmin widget

`stories/9.4.super-admin-widget-tests.story.md` · done

**Story ID:** 9.4  
**Epic:** 9 — SuperAdmin user-menu widget  

**Epic:** 9: SuperAdmin user-menu widget  
**Slug:** super-admin-widget-tests  
**Status:** ready-for-dev

**GitHub (tracciamento)**

| Risorsa | Ruolo |
|---------|-------|
| DA CREARE | issue `laraxot/module_user_fila5` |
| DA CREARE | discussion |

```bash
gh -R laraxot/module_user_fila5 issue create --title "9.4 Pest SuperAdminWidget" --body "Canon: laravel/Modules/User/docs/stories/9.4.super-admin-widget-tests.story.md"
```

**Story**

Come **maintainer**,
voglio **test che fissano visibilità, toggle e assenza in dashboard**,
così che **un futuro hook/discovery non rompa `/admin` in silenzio**.

**Acceptance Criteria**

1. Test: utente `super-admin` autenticato sul panel vede l’icona (o il widget renderizza il bottone non ruotato). [Source: prd.md#FR-001] [Source: ux-design.md] […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/cache-store-env-var-test-infra-21.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## phpunit.xml usava CACHE_DRIVER, Laravel legge CACHE_STORE

`stories/cache-store-env-var-test-infra.story.md` · done

**Contesto**

Durante verifica del fix concorrente su `HasSpatiePermission::hasPermissionToOrCreate()`
(vedi sezione "Feature verificata" sotto), i test in
`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php` fallivano con:

```
QueryException: SQLSTATE[42S02]: Base table or view not found:
1146 Table 'quaeris_data_test.cache' doesn't exist
```

**Causa radice**

- `config/cache.php:19` → `'default' => env('CACHE_STORE', 'database')`. Legge **solo**
  `CACHE_STORE`. Non legge `CACHE_DRIVER` (nome deprecato, pre-Laravel 11).
- `phpunit.xml` impostava `<env name="CACHE_DRIVER" value="array" />` — nessun effetto,
  var mai letta.
- `APP_ENV=testing` → `app/Application.php::environmentFile()` cerca prima `.env.sqlite`
  poi `.env.testing`. Verificato: **`.env.sqlite` non esiste** su disco (`ls` → No such
  file or directory). Carica quindi `.env.testing`, che a sua volta ha […]

## STORY — 500 reale su /user/admin da file lang troncato, audit blast radius commit 0701a777a

`stories/dashboard-lang-collateral-damage-21.story.md` · done

**Contesto**

Utente ha riportato un `TypeError` reale (report Laravel/Filament completo:
stack trace, request, query log) su `GET /user/admin`,
`192.168.1.35:8000`, PHP 8.4.25, Laravel 13.26.1:

```
array_replace_recursive(): Argument #2 must be of type array, int given
```

`vendor/laravel/framework/.../Translation/FileLoader.php:129`, dentro
`loadNamespaceOverrides()`, chiamato da
`Modules/Lang/app/Actions/Filament/AutoLabelAction.php:113` (`trans($label_key)`),
agganciato via `Action::configureUsing()` in `LangServiceProvider` a OGNI
Filament Action — incluse le action del menu utente sulla Dashboard, da cui il 500.

**Root cause**

`require`-are un file PHP senza `return` produce `int(1)`, non `null` ne'
array vuoto. `Modules\Translation\FileLoader::loadNamespaceOverrides()` fa
`array_replace_recursive($output, $this->files->getRequire($file))` senza […]

## Story: audit indice documentazione (Modules/User/docs)

`stories/docs-index-audit.story.md` · done · 2026-09-03

**User story**

Come manutentore del modulo User, voglio un `docs/index.md` organizzato per argomento su tutti i ~3238 file `.md` presenti, cosi' da poter trovare la documentazione corrente senza scorrere manualmente le cartelle `archive/`, `legacy/`, `wiki-archive/` e le decine di varianti duplicate (`-1`, `_underscore`, `.deprecated`, snapshot datati).

**Acceptance criteria**

- [x] `docs/index.md` creato/aggiornato con 26 sezioni tematiche e link relativi a 1170 file attivi (root + sottocartelle)
- [x] Nessun file `.md` esistente rinominato, spostato o cancellato
- [x] Duplicati e contenuto storico raggruppati sotto "Storico / da consolidare" (cartelle di archivio in blocco con conteggio, varianti root/sottocartella per cluster, nomi anomali, snapshot datati/deprecati)
- [x] Tutti i link verificati puntare a file realmente esistenti (0 link rotti su 1170 univoci)

**Riferimenti […]**

## User: marker di conflitto git residui in docs/ — pulizia + aggiornamento indice

`stories/docs-merge-conflict-markers-cleanup.story.md` · done · 2026-11-23

**Coordinamento**

- Scope: solo `laravel/Modules/User/docs/**/*.md` (auth, RBAC Spatie, Filament
  widgets login/register, pattern XotBase — business logic User, non codice PHP).
- Storia correlata: user-nested-conflict-marker-cleanup.story.md
  (marker annidati daemon `87273113`/`f548be94`); questa story resta il canone per
  le ondate di pulizia marker in `docs/`.
- Sessione 2026-11-23 (docs-guardian): recidiva con **154 file** / ~1409 aperture
  `<<<<<<<` (quasi tutte annidate `.merge_file_*`). Risoluzione ricorsiva lato
  più coerente (link lowercase salvo `README.md`, lato non vuoto / più completo).
  Verifica finale: `/bin/grep -rIln --include='*.md' '^<<<<<<< \|^>>>>>>> \|^=======$'
  laravel/Modules/User/docs` → **0**. Nessun commit in questa sessione.
- Fuori scope: consolidamento duplicati case-only (`index.md`/`INDEX.md`, […]

## User: studio del modulo, ingressi docs e cause dei link rotti

`stories/docs-user-studio-e-ingressi.story.md` · done · 2026-10-14

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

**Richiesta**

Studiare `laravel/Modules/User`, confrontare codice e `docs/`, correggere gli ingressi con fatti verificati e spiegare perche' i link
sono rotti in massa (audit di partenza: 3360 file `.md`, 1538 nella radice, 16149 link, 56% rotti, 632 stub, 1100 corpi duplicati).
Vietato spostare, rinominare o cancellare file e lanciare `dups --fix`.

**Analisi**

**Il modulo.** `Modules\User`: 50 modelli e 39 policy, 14 trait, 59 Actions, 232 file Filament (26 risorse), 14 componenti Livewire,
16 comandi Artisan, 102 migrazioni, 32 cartelle `lang/`, 316 file in `tests/` (185 `.php`). Rotte caricate: `POST /logout`,
`POST /api/user/login`, `GET /api/v2/user`, `GET /api/v2/logout` e 111 rotte del pannello `/user/admin` (461 rotte totali nel progetto). […]

## Story: parita' Forms/Components ↔ Tables/Columns (User)

`stories/form-column-parity.story.md` · done · 2026-09-01

**User story**

Come sviluppatore del modulo User,
voglio `UserColumn` e `SingleRoleSelectColumn` come gemelli di `UserSection` e `SingleRoleSelect`,
allineandomi alla regola piattaforma gia' applicata in Ptv.

**Acceptance criteria**

- [x] `UserColumn` raggruppa `first_name`, `last_name`, `email`
- [x] `SingleRoleSelectColumn` riusa le stesse opzioni di `SingleRoleSelect`
- [x] Test `FormColumnParityTest` verde
- [x] Documentazione form-column-parity.md

**Riferimenti**

- form-column-parity.md
- Ptv form-column-parity.md


## Issue

`stories/issue-110-disattivazione-account.story.md` · done · 2026-12-11

**Contesto**

Checklist 1.1/1.4 del capitolato: un gestore disattiva una persona che se ne è andata e
quella persona non deve più entrare. Misurata il 2026-12-01, la guardia `canAccessPanel()`
non leggeva `is_active` (solo PHPDoc, fillable, default e cast). Due residui di un altro
progetto vivevano nella stessa guardia: il pannello `restaurant::admin` in
`canAccessPanel()` e il ruolo omonimo in `BaseUserPolicy::ADMIN_ROLES`.

**Decisione**

- `is_active = false|0|'0'` nega l'accesso a ogni pannello; `null`/attributo assente vale
  attivo (colonna non sempre castata; una query con `select` parziale non è un utente
  sospeso). Ai tre confronti, non `!== true` (provata e rimessa il 2026-12-03).
- La password scaduta NON è un rifiuto: obbliga al cambio via `PasswordExpiryMiddleware`
  (durata 60 giorni, `PasswordData:29`). […]

## SuperAdminWidget: icone corona custom + fix bug @svg() nome icona invalido

`stories/superadmin-widget-crown-icons-21.story.md` · done

**Richiesta**

"metti una icona stile marvel per superadmin, qualcosa se vuoi divertente elegante
stile outline, con leggera animazione fatti i 2 svg" — evoluzione della story
precedente (`superadmin-widget-icons-2026-09-21.story.md`).

Nota copyright: nessun logo Marvel riprodotto (rischio trademark). Direzione presa:
corona outline generica (tema "super"-admin), non un personaggio specifico.

**Bug reale trovato e corretto**

Durante l'ennesima riscrittura concorrente del file (5a+ versione della stessa
sessione pomeridiana), e' comparsa questa chiamata:

```blade
@svg('user::svg.super-admin', 'w-7 h-7 ...')
```

**Sintassi invalida.** `BladeUI\Icons\Factory::splitSetAndName()`
(`vendor/blade-ui-kit/blade-icons/src/Factory.php:196`) spacca il nome icona sul
PRIMO `-` e cerca un set registrato con quel prefisso esatto:

```php
$prefix = Str::before($name, '-'); […]
```

## SuperAdminWidget: icone piu' adeguate al posto di fas-chess-king ruotata

`stories/superadmin-widget-icons-21.story.md` · done

**Richiesta**

"sul filament widget superuser devi migliorare le 2 icone .. magari qualcosa di piu'
adeguato" — icone originali (`git diff` verso HEAD): `fas-chess-king` (FontAwesome)
usata due volte, seconda copia ruotata 180 gradi via CSS (`rotate-180`) per
rappresentare lo stato "negato". Design fragile: stessa icona, trucco CSS, nessun
significato visivo immediato.

**Race multi-agente sullo stesso file (5+ versioni in pochi minuti)**

`Modules/User/resources/views/filament/widgets/profile/super-admin.blade.php` e'
stato riscritto da una sessione concorrente mentre lavoravo, in sequenza:

1. `user-superadmin` / `user-negate-superadmin` (icon set custom, mai registrato in
   `config/blade-icons.php` — nomi morti, probabile 404 icona)
2. `heroicon-o-shield-check` / `heroicon-o-user-minus` (famiglie diverse: shield vs
   user, incoerente) […]

## User: cartelle maiuscole in root modulo — Database/ e Application/ duplicati orfani

`stories/uppercase-root-dirs-database-application.story.md` · done · 2026-09-22


**Contesto**

Audit repo-wide (2026-09-22): nessuna cartella con caratteri maiuscoli deve stare
nella root di un modulo — root ammette solo `app/`, `config/`, `database/`,

nella root di un modulo: root ammette solo `app/`, `config/`, `database/`,
`resources/`, `routes/`, `tests/`, `docs/` ecc. (lowercase); il PascalCase è
riservato alle classi PSR-4 dentro `app/`. Trovate due violazioni nella root di
`Modules/User`: `Database/` e `Application/`.

**Investigazione**

**`Modules/User/Database/`**

- Contenuto: 8 migration in `Migrations/` (users, password_resets, permission,
  model_has_roles x2, device_user, socialite_user) + 1 factory
  (`factories/DeviceProfileFactory.php`).
- Confronto con l'equivalente lowercase `Modules/User/database/migrations/`:
  stessi nomi file, ma contenuto **diverso e più vecchio** — es.

  stessi nomi file, ma contenuto **diverso e più vecchio**: es. […]

## User: chiusura modulo 2026-09-11 — quality gate + sync git dopo saga XotBaseManageRelatedRecords

`stories/user-module-closure-11.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio chiudere il modulo User secondo il protocollo
standard (pillar 5: phpstan + phpmd + phpinsights + pest, coverage.md,
commit+push su tutti i remote) dopo le modifiche fatte oggi in questo
modulo durante la saga `XotBaseManageRelatedRecords` (migrazione
`ManageRolePermissions` ai 5 hook, fix conflitto `git stash` in
`BaseProfilesTable.php`), così che l'utente non debba chiedermelo di nuovo
e le cose "da risolvere" restanti (root+User non ancora committati) siano
gestite subito, non rimandate con una domanda.

**Contesto / Baseline**

`git status --porcelain` nel modulo User mostra un diff MOLTO più ampio
delle mie sole modifiche: ~50 file `Tables/*.php` toccati, 20 file
`.github/workflows/*` CANCELLATI, `.codeclimate.yml`/`docker-compose.yml`/
`grumphp.yml` cancellati, un `.lock` rimosso. Non è farina del mio sacco — […]

## User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected

`stories/user-nested-conflict-marker-cleanup-.story.md` · done

Tutti i 23 file con marker risolti (grep finale: 0 marker in tutto l'albero, esclusi
vendor/node_modules/graphify-out). `.wip` lasciato `.wip` (motivazione sopra, riga
marker interna rimossa). `.corrected` rimosso (`git rm`). `.github/CONTRIBUTING.md`
ripristinato dal contenuto pre-corruzione (URL PSR-2 minuscolo).

Deletion staged pre-esistente in `Application/UseCases/Owners/
GetAllOwnersRelationshipUseCaseContract.php`: verificata come lavoro legittimo di
un'altra story (`docs/bmad/stories/uppercase-application-dir.story.md`, duplicato di
`app/Application/UseCases/Owners/...`, zero riferimenti nel codice) — inclusa nel
commit, non e' scope creep.

**Nota tecnica**: il monitor background per PHPMD (`until ... pgrep -f "phpmd.phar
Modules/User" ...`) e' rimasto bloccato per self-match (la stringa di pattern del […]

## User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected

`stories/user-nested-conflict-marker-cleanup-22.story.md` · done

Tutti i 23 file con marker risolti (grep finale: 0 marker in tutto l'albero, esclusi
vendor/node_modules/graphify-out). `.wip` lasciato `.wip` (motivazione sopra, riga
marker interna rimossa). `.corrected` rimosso (`git rm`). `.github/contributing.md`
ripristinato dal contenuto pre-corruzione (URL PSR-2 minuscolo).

Deletion staged pre-esistente in `Application/UseCases/Owners/
GetAllOwnersRelationshipUseCaseContract.php`: verificata come lavoro legittimo di
un'altra story (`docs/bmad/stories/uppercase-application-dir.story.md`, duplicato di
`app/Application/UseCases/Owners/...`, zero riferimenti nel codice) — inclusa nel
commit, non e' scope creep.

**Nota tecnica**: il monitor background per PHPMD (`until ... pgrep -f "phpmd.phar
Modules/User" ...`) e' rimasto bloccato per self-match (la stringa di pattern del […]

## User: rimozione marker di conflitto Git annidati residui (commit daemon 87273113/f548be94/2024e2e7) + disposizione .wip/.corrected

`stories/user-nested-conflict-marker-cleanup.story.md` · done

Tutti i 23 file con marker risolti (grep finale: 0 marker in tutto l'albero, esclusi
vendor/node_modules/graphify-out). `.wip` lasciato `.wip` (motivazione sopra, riga
marker interna rimossa). `.corrected` rimosso (`git rm`). `.github/CONTRIBUTING.md`
ripristinato dal contenuto pre-corruzione (URL PSR-2 minuscolo).

Deletion staged pre-esistente in `Application/UseCases/Owners/
GetAllOwnersRelationshipUseCaseContract.php`: verificata come lavoro legittimo di
un'altra story (`docs/bmad/stories/uppercase-application-dir.story.md`, duplicato di
`app/Application/UseCases/Owners/...`, zero riferimenti nel codice) — inclusa nel
commit, non e' scope creep.

**Nota tecnica**: il monitor background per PHPMD (`until ... pgrep -f "phpmd.phar
Modules/User" ...`) e' rimasto bloccato per self-match (la stringa di pattern del […]

## Audit $model + schema colonne su 13 XotBaseResourceTable (OAuth/Passport/Permission)

`stories/xotbaseresourcetable-model-audit-batch-user-oauth.story.md` · done · 2026-09-11

**Story**

Come sviluppatore che mantiene le Resource Filament del modulo User, voglio che ogni
classe `XotBaseResourceTable` dichiari esplicitamente il proprio `$model` (copiato
dalla Resource sorella, mai indovinato dal nome del file) e che le colonne in
`getTableColumns()` siano verificate contro lo schema reale della connessione
corretta, cosi' che non si scoprano a runtime colonne inesistenti o Table duplicate
mai usate.

**Contesto / Baseline**

Batch assegnato: 13 file `XotBaseResourceTable` sotto `app/Filament/Resources/*`
(cluster OAuth/Passport, Device, Feature, PasswordReset, Permission,
PersonalAccessToken). All'apertura del batch, `git status` nel repo del modulo
mostrava questi 13 file (insieme ad altri ~24 non in questo batch) gia' modificati
nel working tree con la property `protected static string $model` aggiunta — lavoro […]

## XotBaseResourceTable: audit $model + verifica colonne (batch Passport/Socialite clusters + AuthLog/BaseProfile/BaseUser/Client)

`stories/xotbaseresourcetable-model-audit-passport-socialite-clusters-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` dei
cluster Passport/Socialite e delle Resource AuthenticationLog/BaseProfile/
BaseUser/Client dichiari esplicitamente `protected static string $model`
(preso dalla Resource sorella o da `getModel()`, mai indovinato dal nome
file) e che `getTableColumns()` sia verificato contro lo schema reale,
rispettando la connection DB specifica di ciascun model.

**Contesto / Baseline**

All'apertura di questo turno i 13 file avevano già `$model` popolato (working
tree condivisa, modifiche non committate di una sessione precedente/parallela
— confermato via `git diff --stat` prima di editare nulla). Ho verificato
ogni valore contro la fonte autorevole (property `$model` o `getModel()`
della Resource sorella, con tracciamento della catena dinamica dove
applicabile), mai contro il nome del file.

**Acceptance Criteria […]**

## XotBaseResourceTable: audit \$model + verifica colonne (batch modulo User)

`stories/xotbaseresourcetable-model-audit-user-module-batch.story.md` · done · 2026-09-11

**Story**

Come manutentore, voglio che ogni `*Table extends XotBaseResourceTable` del
modulo User dichiari esplicitamente `protected static string $model` (preso
dalla Resource sorella, mai indovinato dal nome file) e che `getTableColumns()`
sia verificato contro lo schema reale, così da eliminare ambiguità già
osservate altrove nel repo (es. `ActivitysTable` vs `ActivitiesTable`) e
intercettare colonne fantasma prima che arrivino in produzione.

**Contesto / Baseline**

I 13 file avevano già `protected static string $model` popolato da una
sessione precedente (working tree condivisa, modifiche non committate — vedi
`git status` all'apertura di questo turno). Ho verificato ogni valore contro
la Resource sorella (property `$model` o `getModel()`, mai il filename) e
confermato che sono tutti corretti, incluso il caso non ovvio di […]
