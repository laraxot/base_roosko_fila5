---
document_type: story
updated: 2026-12-16
title: "Il controllo di un permesso non crea piu' il permesso: catalogo dichiarato, assenza negata e registrata"
status: review
date: 2026-12-15
module: User
epic: docs/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../permessi-catalogo-dichiarato.md
  - ../../database/seeders/PermissionSeeder.php
  - ../../tests/Unit/Issue104PermissionCatalogDriftTest.php
issues: [104]
qmd: "bmad story MADR minimo privilegio hasPermissionToOrCreate findOrCreate catalogo permessi PermissionDoesNotExist fail-closed matrice ruolo permesso"
---

# Il controllo di un permesso non crea piu' il permesso: catalogo dichiarato, assenza negata e registrata

Issue: [laraxot/module_quaeris_fila5#104](https://github.com/laraxot/module_quaeris_fila5/issues/104) (minimo privilegio, REQ-18).

Fase BMAD: Implementation (la decisione sui ruoli del capitolato resta aperta, vedi sotto).

## Context and Problem Statement

`HasSpatiePermission::hasPermissionToOrCreate()` chiamava `Permission::findOrCreate()` prima di verificare: la tabella
`permissions` si popolava con qualunque stringa una policy controllasse, in produzione, al primo controllo. Il catalogo era un
effetto collaterale e non un contratto. Dal 2026-12-11 il catalogo e' pero' **dichiarato**: `PermissionSeeder` contiene tutti i
nomi letterali controllati dalle policy e `Issue104PermissionCatalogDriftTest` fallisce se ne manca uno. Restava la creazione
automatica, che nasconde un refuso (`contact.viewAny` al posto di `contact.view-any` crea una riga nuova che nessuno ha).
Non e' un buco di accesso: un permesso appena creato non e' assegnato a nessuno.

Domanda: come si smette di creare permessi al controllo senza reintrodurre i 500 `PermissionDoesNotExist` che la creazione
aveva eliminato (commit `4362e42d5c`)?

## Decision Drivers

- `hasPermissionTo()` lancia `PermissionDoesNotExist` se la riga manca: sostituire in blocco i 170 punti di chiamata
  trasformerebbe ogni permesso non ancora seminato in un 500 (nota dell'utente nell'issue, 2026-12-01).
- Il modulo User e' condiviso con altri progetti che possono non avere seminato il catalogo.
- Negare un permesso che nessuno possiede ha lo stesso esito della vecchia creazione: nessun accesso concesso o tolto.
- La matrice ruolo → permesso del capitolato (gestore, rilevatore, supervisore, lettore) e' una decisione dell'utente: qui non
  si inventa.

## Considered Options

- Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` nei 170 punti.
- Lasciare il metodo e non creare piu' il permesso: nega, non esplode, scrive un avviso; la creazione resta come interruttore.
- Non fare niente fino all'approvazione della matrice.

## Decision Outcome

Chosen option: "lasciare il metodo e non creare piu' il permesso, con interruttore per il comportamento storico", because
chiude il difetto dell'issue (nessuna riga nata al controllo, assenza visibile) senza i 500 e senza toccare le 170 chiamate.

Fatto:

- `HasSpatiePermission::hasPermissionToOrCreate()`: se `config('permission.auto_create_missing')` e' `false` (**default**)
  non chiama `findOrCreate()`; se il permesso manca cattura `PermissionDoesNotExist`, scrive **un** `Log::warning` per
  guard+permesso e processo (nome del permesso e guard, nessun dato personale) e restituisce `false`.
- `config/permission.php`: chiave `auto_create_missing` = `env('PERMISSION_AUTO_CREATE_MISSING', false)`. Acceso (`true`) =
  comportamento storico, per un progetto condiviso che non ha seminato il catalogo.
- `HasSpatiePermissionAutoCreateTest`: i casi di creazione ora accendono la chiave; nuovi casi sul default (non crea, nega,
  una sola riga di log, il permesso dichiarato e assegnato concede ancora).

### Consequences

- Good, because la tabella `permissions` smette di crescere per refusi e il catalogo coincide con quello dichiarato nel seeder.
- Good, because un permesso non dichiarato si vede nel log invece di sparire in silenzio.
- Bad, because un permesso nuovo, non ancora seminato, non compare piu' nell'editor dei ruoli finche' non si esegue il
  seeder (o si accende l'interruttore): l'accesso resta negato, e' un costo operativo, non di sicurezza.
- Bad, because il default cambia anche per gli altri progetti che condividono il modulo: possono ripristinare con
  `PERMISSION_AUTO_CREATE_MISSING=true`.
- Neutral, because il nome del metodo (`...OrCreate`) resta per non toccare 170 chiamate e `UserContract`.

### Confirmation

- Test scritti, **non eseguiti** (regola del giro: nessun Pest sul database di sviluppo): `HasSpatiePermissionAutoCreateTest`.
- `php -l`, Pint e PHPStan sui file toccati (comandi nel report della corsia r3-c).

## Cosa resta aperto, e chi decide

- Matrice ruolo → permesso del capitolato e ruoli (gestore, rilevatore, supervisore, lettore): **decide l'utente**.
  I ruoli seminati `admin/survey_manager/respondent` non coincidono con quelli del flusso reale `quaeris::admin/quaeris::operator`.
- Sostituire i 170 punti con `hasPermissionTo` e cancellare `PermissionsSeeder`/`RolesSeeder` (plurali): dopo la matrice,
  decisione dell'utente.
- Righe gia' presenti in produzione nate dall'autocreazione: pulirle e' una decisione dell'utente
  (`php artisan user:permission-matrix --csv` in produzione mostra i permessi senza ruolo).

## Acceptance Criteria

- [x] Con la chiave spenta il controllo di un permesso assente non scrive in `permissions` (test scritto).
- [x] Con la chiave spenta il controllo non lancia e nega (test scritto).
- [x] Il permesso assente e' nel log, una volta (test scritto).
- [ ] Matrice dei ruoli del capitolato approvata dall'utente.

## Esito

Pest non lanciato: i test sono scritti, da eseguire su un database di sviluppo dedicato.
