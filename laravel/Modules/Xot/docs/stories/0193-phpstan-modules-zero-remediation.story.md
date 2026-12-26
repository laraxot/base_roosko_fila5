---
title: "[STORY] PHPStan Modules a zero: lane Xot (modulo condiviso)"
type: story
module: Xot
bmad: true
status: review
priority: high
created: 2026-11-26
updated: 2026-11-30
tags: [phpstan, xot, qualita, swarm, test-fixture, safe]
qmd: "phpstan modules zero remediation xot lane swarm HasSchemalessAttributes BaseExtra AppMiddlewareTest PackagesHaveGithubReadmeTest Safe preg_replace alreadyNarrowedType"
---

# PHPStan Modules a zero: lane Xot

## Scopo

Portare `./vendor/bin/phpstan analyse Modules/Xot` a zero errori correggendo la sorgente (tipi
reali, import Safe, asserzioni non ridondanti), senza `@phpstan-ignore`, baseline, `ignoreErrors`
ne' modifiche a `laravel/phpstan.neon`. Xot e' la base condivisa di ogni modulo: i contratti
pubblici (trait, classi `XotBase*`, `BaseExtra`) non cambiano.

La lane e' una delle cinque dello swarm "PHPStan Modules a zero" (un solo scrittore per file).
L'inventario iniziale della lane contava 38 errori in 9 file.

## Causa alla sorgente

Quando la lane e' partita il working tree di Xot era stato riscritto (mtime 17:46:45 dei file
interessati, merge/sync in corso) e 36 dei 38 errori dell'inventario non si riproducevano piu':

- `HasSchemalessAttributes` analizzato "in context of" `BaseExtra`: `BaseExtra` ora usa
  `Modules\Xot\Traits\HasSchemalessAttributes` (prima il trait Spatie `SchemalessAttributesTrait`)
  e il trait espone il contratto con PHPDoc preciso (`@property SchemalessAttributes|null
  $extra_attributes`, `Builder<static>`, `array<string>`, `array<string, mixed>`), con
  `extraAttributesWrapper()` e `syncExtraAttributesWrapper()` definiti nel trait stesso.
- `ExportXlsByCollection`: non istanzia piu' `PhpOffice\PhpSpreadsheet\Spreadsheet` (deprecato,
  imposto da maatwebsite/excel 3.1); passa sempre da `CollectionExport`.
- `XotBaseListRecords`: `createActionLabel()` ora esiste (`?string`), l'etichetta e' passata a
  `label()`/`tooltip()` solo se non nulla.
- `HasCommonScopesProbe`: `@use HasCommonScopes<static>` ora dichiarato dove il trait e' generico.
- Test helper `collisionAuditMissing()` e `actionContractRequired()` ora definiti.

Restavano due errori reali, entrambi in test source-level:

1. `tests/Unit/Docs/PackagesHaveGithubReadmeTest.php:44`: `preg_replace` nativo puo' restituire
   `false`/`null` invece di lanciare (`theCodingMachineSafe.function`). Nel resto del test si usa
   gia' `Safe\*`; mancava l'import di `Safe\preg_replace`.
2. `tests/Unit/HostApp/AppMiddlewareTest.php:116`: `Assert::assertIsString('/home')` e' sempre
   vero (`staticMethod.alreadyNarrowedType`). In questo host `App\Providers\RouteServiceProvider`
   esiste e `HOME` e' una `const string`: il commento "per PHPStan e' mixed" era vero solo negli
   host senza la classe. La stessa scelta e' gia' in ptvx (`url(RouteServiceProvider::HOME)`).

## Cosa e' cambiato

- `PackagesHaveGithubReadmeTest.php`: aggiunto `use function Safe\preg_replace;`. Il cast
  `(string)` resta; in caso di errore PCRE ora c'e' un'eccezione invece di un `null` silenzioso
  trasformato in stringa vuota.
- `AppMiddlewareTest.php`: tolta la variabile `$home` e l'`assertIsString` ridondante, il test
  confronta `url(RouteServiceProvider::HOME)` con `getTargetUrl()` (stesso comportamento). Aggiornato
  il commento di testa (le `assertIs*` restringono solo i `mixed` reali, come `hosts()` senza
  return type, mai costanti gia' tipizzate). Pint ha applicato `new X()` con parentesi.
- Nessuna modifica a trait, `BaseExtra` o altre classi di base nella lane: nessun contratto
  pubblico toccato.

## Verifica

- `phpstan analyse` sui due file: `[OK] No errors`.
- `phpstan analyse Modules/Xot --memory-limit=-1 --no-progress`: `[OK] No errors`.
- Dipendente: `phpstan analyse Modules/User` (`User\Extra` estende `BaseExtra`): `[OK] No errors`.
- `php -l` e `pint` verdi sui due file. Prova isolata (`php -r` con autoload, senza DB) che
  `Safe\preg_replace` sul pattern del frontmatter restituisce `# Titolo\ncorpo` con e senza
  frontmatter, come il `preg_replace` nativo.
- Pest non eseguibile qui (`.env.testing` senza `DB_USERNAME`): il comportamento e' provato per
  lettura, PHPStan e `php -r`. Da lanciare in sviluppo: `HostApp/AppMiddlewareTest.php` e
  `Docs/PackagesHaveGithubReadmeTest.php`.

## Aperto

- `ExportXlsByCollection` dichiara `@contract docs/contracts/export-xls-by-collection.md`, ma il
  contratto vive in `archive/docs-legacy/contracts/export-xls-by-collection.md` (la consolidazione
  docs di Xot lo ha spostato; `docs/contracts/index.md` e `README.md` puntano gia' all'archivio).
  Nessun test fallisce (il gate valida solo i file `type: contract` presenti), ma il riferimento
  machine-readable e' sospeso. Va ripristinato dal proprietario della consolidazione docs di Xot.
- `AppMiddlewareTest` resta condiviso tra host: negli host con `app/` minimale le classi `App\`
  mancano e i test saltano. **Corretto il 2026-11-30:** la versione senza `assertIsString` NON e'
  corretta ovunque: dove la classe manca (host fixcity) `RouteServiceProvider::HOME` e' `mixed` e
  PHPStan segnala `argument.type`. Ora la costante si legge con `constant()` e si restringe con
  `assertIsString`: `mixed` in ogni host, quindi niente `alreadyNarrowedType` e niente errore.
- Il gate `BmadStoriesAreMadrFormatTest` chiede sezioni MADR e basename `NNNN-slug`: questa story
  segue l'ordine utente (nome senza numero, sezioni `Scopo`/`Causa`/...), come le altre story non
  numerate della cartella.

## Giro 2026-11-30 (host fixcity): 111 errori a 0

Fase BMAD: dev-story (correzione) piu' review. `analyse Modules` partiva da **111 errori in 12 file**
(baseline del 2026-10-27: 0). Cause, per scopo del codice e non per messaggio:

| Dove | Scopo del codice | Causa vera | Correzione |
|---|---|---|---|
| `Media/archive/docs-legacy/**/config.php` x3 (96 errori) | scheletro Jigsaw di un sito docs, non codice dell'app | il consolidamento docs (#63) lo ha spostato da `docs/` (escluso da PHPStan) ad `archive/` (non escluso) | nessuna: un'altra sessione ha gia' tolto `Media/archive` e ignorato `archive/` (commit `3b8abc24`); riverificato con la nuova analisi |
| `Geo` `AddressInput::getSpritePath`, `GeoServiceProvider::getActiveThemeAppBundleUrl` (3) | scegliere il tema attivo del tenant (`xra.pub_theme`) con ripiego Sixteen | `(string) config(...)` su `mixed`; `preg_replace` non Safe | `config()->string('xra.pub_theme', 'Sixteen')` e `Str::of()->replaceMatches()` (gia' installati, restituiscono `string`) |
| `AI` 3 test (`DraftProspectContactActionTest`, `SuppressProspectActionTest`, `AiProspectTest`) | provare che le Action **salvano** bozza e soppressione e che `signals()` usa `ai_prospect_id` | `assertInstanceOf` sul tipo gia' dichiarato dalla firma | `assertTrue($x->exists)` per la persistenza; tolta l'asserzione sul tipo di `signals()` |
| `Xot` `AppMiddlewareTest` (1) | il redirect autenticato va a `RouteServiceProvider::HOME` | in questo host la classe non esiste: costante `mixed` | `constant()` + `assertIsString` (vedi "Aperto") |
| `User` `CreateUserTest` (8) | provare che si crea un utente con dati validi e che il form espone gli input | la conversione `expect()` -> `Assert::` ha reso visibili 8 `assertSame` tra costanti uguali (il test non provava nulla) | mass-assignment del payload sul modello e campi `name/email/password` letti dallo schema `UserForm` con un helper ricorsivo |

Decisioni:

- **Cambio di comportamento voluto:** `xra.pub_theme` non stringa ora lancia `InvalidArgumentException`
  (prima `(string)` lo trasformava in `''` e produceva `/themes//...`). Coperto da
  `Geo/tests/Unit/Filament/Forms/AddressInputSpritePathTest.php` (3 test, verdi).
- Il form `UserForm` non ha il campo `type`, che il vecchio payload del test invece includeva: il
  test era rimasto indietro rispetto al form.
- `CreateUserTest.php` era in modifica parallela di un'altra sessione (indice git + disco): ho
  fuso il mio helper con il suo e non ho sovrascritto le sue correzioni successive.

Verifica (2026-11-30, dallo stato del disco):

- `phpstan analyse Modules --memory-limit=-1`: 0 errori, exit 0 (JSON `totals.file_errors = 0`).
- Pest sul database usa-e-getta (`bashscripts/tools/pest-scratch-db.sh`) sui 6 file toccati:
  19 verdi, 6 saltati (host senza le classi `App\`), 1 rosso preesistente (sotto).
- Pint `--test` sui soli file toccati: restano violazioni di stile gia' presenti nei file
  (`! class_exists`, `new X()`, fine riga), nessuna sulle righe nuove; non riformattate.

Aperto da questo giro:

- **Rosso preesistente, non mio — RISOLTO 2026-11-30 (sessione devin-cli):** `CreateUserTest` >
  `create user page follows filament conventions` asseriva `User::class` ma la pagina restituisce
  `Modules\Fixcity\Models\User`. La sessione che lo aveva lasciato aperto temeva una divergenza di
  bootstrap nel runner Pest; la misura successiva (file ormai stabile, lock via `lock.sh`) da'
  `XotData::make()->getUserClass()` coerente su entrambi i lati e il test verde: atteso corretto =
  `XotData::make()->getUserClass()`, stessa convenzione di `UserResourceTest`. La discrepanza vista
  prima era il file catturato a meta' riscrittura. Pest `CreateUserTest`: 7 verdi, 1 skip
  (breadcrumbs senza route tenant). PHPStan `analyse Modules` rieseguito dopo: 0 errori, exit 0.
- Le modifiche stanno nei repository annidati (Geo, AI, Xot, User) e nella radice: nessun push ai
  repo dei pacchetti (richiede decisione umana); la sync della radice committa il working tree.

## GitHub (tracciamento)

- Issue: https://github.com/festionali/base_restaurant_fila5/issues/79
- Discussion: https://github.com/festionali/base_restaurant_fila5/discussions/80
