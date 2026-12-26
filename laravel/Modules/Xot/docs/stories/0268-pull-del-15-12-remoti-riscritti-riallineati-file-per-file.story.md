---
document_type: story
updated: 2026-12-16
title: "Pull del 15/12: remoti riscritti da un clone vecchio, riallineati file per file"
status: review
date: 2026-12-15
module: Xot
related:
  - ./0219-phpstan-a-zero-dopo-il-pull-del-10-12.story.md
  - ../adr/0055-story-sempre-numerate-nnnn.md
  - ../adr/0056-eloquent-collection-sempre-con-alias.md
qmd: "pull sync moduli root force push clone vecchio marcatori conflitto resuscitati 15-12"
---

# Pull del 15/12: remoti riscritti da un clone vecchio, riallineati file per file

## Context and Problem Statement

Il 15/12 mattina i remoti `laraxot/dev` dei moduli sono cambiati con push forzati.
- **User e Xot**: un commit `.` appoggiato su un clone fermo al 25/08 ha sostituito i commit pushati il 10/12.
- **Notify e UI**: storia azzerata a un solo commit `first`.
- **Activity, Cms, Geo, Lang, Media**: `first` del 14/12 fuso con un commit `.` sullo stesso clone vecchio; poi un bot ha "risolto" i marcatori.

La root `origin/dev` avanzava in fast-forward (93 commit). Però dal 14/12 (`776acb9e4b`, `a052342852`) conteneva 81 file con marcatori di conflitto, poi annidati da `b6590a6bb6`.

Nei remoti dei moduli c'erano:
- 157 file con marcatori;
- migliaia di file vecchi resuscitati: Notify 3677, User 2883, Xot 742;
- 226 file di Geo riportati a versioni precedenti.

Come si allinea il progetto agli ultimi commit senza reintrodurre codice rotto o contenuti già cancellati?

## Decision Drivers

- Per ogni file vince la versione più recente; una cancellazione successiva è anch'essa una versione.
- Si rispettano le rimozioni dal tracciamento decise a monte.
- La storia della root è continua (fast-forward) e quindi affidabile. I remoti dei moduli invece sono fotografie del disco di un clone vecchio.
- Niente commit né push automatici: tutto resta in stage per la revisione.

## Considered Options

- Pull diretto (ff dove possibile, merge altrove).
- Allinearsi ciecamente al remoto, sovrascrivendo il locale.
- Classificare ogni file che differisce e decidere con regole esplicite.

## Decision Outcome

Opzione scelta: "classificare ogni file", perché le prime due reintroducevano i marcatori e i contenuti cancellati.

Regole applicate:
- un blob remoto già presente nella nostra storia è contenuto vecchio, quindi si tiene il locale;
- un blob mai visto è una novità e si prende;
- per i file seguiti dalla root vale il verdetto della root.

Controlli per percorso:
- un file aggiunto dal remoto che esisteva nella nostra storia, o che la root aveva cancellato, resta assente;
- unica eccezione `Quaeris/.github/dependabot.yml`, aggiunto da un commit vero dell'11/12.

File con marcatori:
- sono stati ricostruiti dalla versione a un solo livello delle 17:09 (`776acb9e4b`);
- poi una fusione a tre vie: base = nostra versione, ours = root prima del conflitto, theirs = lato moduli.

Scelte manuali:
- `SheetsExport` dal lato moduli: alias per excel 3.x ed `Export` per la 4.x;
- `GetViewByClassActionTest` dal lato root (niente moduli Employee/TechPlanner);
- `.gitignore` della root da `6a5372a1b1`, perché la versione del 15/12 veniva dal clone vecchio;
- `UI/docs/graphify/` tolto dal tracciamento, come chiede il nuovo `.gitignore` di UI, che cita l'ADR Xot 0058; il file dell'ADR non è ancora nel remoto.

### Consequences

- Good, because nessun marcatore negli indici, e indice di ogni modulo uguale alla decisione per ogni file. La root su disco coincide con i moduli.
- Good, because la storia git dei moduli è quella dei remoti. Su richiesta dell'utente, i 9 merge aperti (Activity, Cms, Geo, Lang, Media, Notify, UI, User, Xot) non vengono committati:
  - con `git merge --quit` e `update-ref` il ramo `dev` è passato su `laraxot/dev`, senza toccare indice e disco;
  - la storia vecchia resta nel ramo locale `backup/dev-prima-allineamento-2026-12-15`;
  - nell'indice i permessi dei file con contenuto invariato sono tornati quelli del remoto: il vecchio HEAD segnava eseguibili migliaia di `.php`/`.md`, solo in Geo 1442;
  - il commit sarà un fast-forward, con dentro solo le differenze di contenuto decise.
- Good, because sono stati integrati i 13 commit arrivati in root alle 11:30 (2 bump dependabot e i fix della sessione web "Claude", `049163acc4`…`d3aca72664`):
  - 21 file presi dalla versione nuova e messi in stage nei moduli Notify e Quaeris;
  - 75 file User/Xot risolti due volte (`1fd4193765` in root, questa story su disco), composti pezzo per pezzo:
    - dal repository: link alle story e stile Pint;
    - dal lato moduli: `as EloquentCollection` (ADR 0056), `SheetsExport implements Export` (excel 4.0.7 tipizza `download(Export $export)`, addendum della story 0184), 404 di `EnsureRegistrationEnabled` (`RegistrationSwitchTest`), confine `FIFTEEN_NINES` di `XotBaseExporterTest`, chiavi di `password_expired` e righe ADR 0055/0056.
- Good, because prima del push sono stati controllati i binari in stage:
  - 45 PNG di Geo tenuti dal lato locale erano corrotti dalla vecchia regola `eol=lf`: `file` li legge come `data`, mentre il remoto ha PNG validi. Sono stati presi dal remoto.
  - 3 PNG di Geo sono nel caso opposto (locale valido, remoto corrotto) e restano locali.
  - I 31 screenshot dei manuali User/Xot, in repository pubblici, sono identici byte per byte a quelli pushati il 10/12.
  - Issue: laraxot/base_quaeris_fila5#331.
- Good, because root e 17 moduli sono stati committati e pushati in fast-forward (root `ea2f1beaa9`, laraxot/base_quaeris_fila5#331).
- Good, because `bashscripts` è stato riallineato con lo stesso metodo, ma solo in stage, senza commit né push.
  - Il remoto era stato riscritto con `first` (Marco, 14/12 21:10), seguito da un merge di `marco76tv` con la storia ferma al 9/12. `first` contiene già 366 file con marcatori.
  - La storia vecchia è nel ramo `backup/dev-prima-allineamento-2026-12-15`.
  - Restano fuori 9.079 file, che sono di tre tipi: contenuto vecchio o percorsi che avevamo tolto, file esclusi dal `.gitignore` (fra cui `ai/.agents/projects`) e 111 skill aggiunte solo con i marcatori.
  - Dove il remoto ha i marcatori resta la versione committata, cioè la nostra (255 file). Il lato di Marco era lo stato non committato del suo disco, in parte più vecchio: per esempio `.contextignore` senza l'esclusione dei file di credenziali.
  - Sono stati presi:
    - 3.522 file nuovi (skill, regole, doc);
    - il `.gitignore` di `first` (le nostre righe più 7);
    - le aggiunte di `first` a `00-TRIGGER_MAP.md` e `naming-conventions.md`;
    - le nuove versioni di `merge_remote_repo_2.sh` e `lib/custom.sh`. Queste due portano `MAX_GIT_OBJECTS` a 30000 e commentano la guardia `_refuse_history_rewrite` in `git_deep_cleanup`.
- Bad, because le copie `NNNN-` delle story create dalla rinumerazione di Marco (ADR 0055), con un blob già visto in locale, restano fuori (262 file). I link della versione del repository puntano ai nomi senza numero, che esistono. Se si adotta la rinumerazione, vanno riprese le copie e aggiornati i link.
- Bad, because restano errori a monte:
  - `QuaerisServiceProvider` chiama `Artisan::all()` nel boot (commit `393f7b4`): i comandi `filament:*` spariscono, e falliscono `optimize` e gli script composer `filament:upgrade`;
  - Geo usa `ValidityPeriod`, `TerritorialLevel` e `TerritorialLevelMember`, che non sono in nessun remoto;
  - il test Job usa il modulo `TechPlanner`;
  - le pagine di `SsoProviderResource` usano una classe deprecata;
  - i commit Quaeris delle 11:06-11:13 portano 12 errori PHPStan (3 test nuovi e `Dashboard.php:506`), una migrazione nuova (`2026_12_15_000001_make_xls_field_json_nullable_on_survey_pdfs_table`) da lanciare, e in `package.json` vite 5→8 e concurrently 9→10.

### Confirmation

- Verifica per modulo: indice uguale alle decisioni (0 discrepanze, 0 conflitti, 0 marcatori) in tutti i 20 repository.
- Root: `dev` = `origin/dev` (`d3aca72664`, 0/0), in stage solo `bashscripts`.
- Tutti i 20 moduli: `dev` = `laraxot/dev` (0/0), nessun `MERGE_HEAD`, nessun file fuori stage o non tracciato, 0 marcatori; contenuti dell'indice identici a prima dello spostamento dei rami (confronto percorso+blob).
- App: avvio ok, 553 rotte; `php -l` pulito sui 96 file scritti.
- PHPStan: 50 errori. I 38 precedenti sono nei file a monte elencati sopra (al 10/12 erano 0); i 12 nuovi sono nei file Quaeris arrivati identici alle 11:30. Nessun errore nei 75 file ricomposti.
- Pest: `SheetsExportMaatwebsiteCompatibilityTest` 2/2. Gli altri test DB non partono in locale (SQLite di test mancante, MySQL 1045): saltati per ambiente, non eseguiti.
