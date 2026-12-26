---
title: Registro accessi non modificabile e matrice ruolo-permesso (gara Viveracqua)
type: story
status: review
module: User
epic: gara-viveracqua
story_id: "0174"
slug: gara-registro-accessi-append-only-e-matrice-permessi
requirements: [REQ-18, REQ-27, REQ-33]
github_issue: ['https://github.com/laraxot/module_quaeris_fila5/issues/76', 'https://github.com/laraxot/module_quaeris_fila5/issues/104']
related: ['../../../Quaeris/docs/stories/quaeris-admin-log-viewer-no-ssh.md']
created: 2026-12-01
updated: 2026-12-01
repository: laraxot/module_user_fila5
---

# Registro accessi non modificabile e matrice ruolo-permesso

Fase BMAD: dev-story. Owner: modulo `User`. Epic: `docs/planning-artifacts/epics/gara-viveracqua-conformita-piattaforma.md` (G.4 e G.7). Non sostituisce nessuna story: nessuna esistente copre questi due punti. La story `quaeris-admin-log-viewer-no-ssh.md` (#49) riguarda la consultazione dei log applicativi, non questa policy.

## Context and Problem Statement

Il capitolato chiede la tracciabilità degli accessi (REQ-27) e autorizzazioni a minimo privilegio (REQ-18; l'issue #104 lo chiama REQ-20 con la numerazione della mappa dell'altra sessione, il riferimento stabile è quello di `docs/contracts/001-requisiti-gara.md`). In offerta non basta dire che c'è un registro e che c'è `spatie/laravel-permission`: serve un registro che nessuno possa alterare, e una matrice ruolo → permesso da allegare.

### Fatti verificati sul codice (2026-12-01)

1. `AuthenticationLogPolicy` concedeva `update`, `delete`, `restore`, `forceDelete`, `create` a chi ha il permesso **o è super-admin**. Il registro era modificabile dall'interfaccia.
2. Per i super-admin e per chi ha `user::admin`, `XotBasePolicy::before()` risponde `true` a **qualsiasi** abilità: far ritornare `false` ai metodi non basta, va sovrascritto `before()`.
3. Il registro lo scrive il pacchetto con l'Eloquent diretto, non passa dal Gate: negare le abilità non ferma la scrittura degli accessi.
4. Throttle sul login: **c'è già**. Pannello Filament `rateLimit(5)` (`vendor/filament/filament/src/Auth/Pages/Login.php:85`), richiesta e reset password `rateLimit(2)`, `LoginWidget` del front office per email+IP e per IP. L'issue #76 diceva il contrario: era sbagliata.
5. `Modules/User/config/password.php` dice `min` 6 e tutto spento, ma **nessuno lo legge**: `PasswordData::make()` legge `config/<tenant>/password.php` tramite `GetTenantConfigArrayAction`, che non esiste nel repo, e ricade sui default del costruttore (min 8, maiuscole e minuscole, numeri, simboli, password non compromesse). Il file morto inganna chi lo legge. **Provato per esecuzione** il 2026-12-01 con `PasswordData::make()`: `min` 8, `mixedCase`, `letters`, `numbers`, `symbols`, `uncompromised` tutti veri, scadenza 60 giorni. Vale per l'ambiente dove l'ho eseguito: se in produzione esiste `config/<tenant>/password.php`, vince quello.
6. `hasPermissionToOrCreate` ha 183 chiamate in 32 file di `Modules/*/app`; `hasPermissionTo` lancia `PermissionDoesNotExist` se il permesso manca.

Come rendiamo il registro accessi non alterabile da nessuno e la matrice ruolo → permesso allegabile all'offerta, senza toccare i dati esistenti?

## Decision Drivers

- Il capitolato chiede tracciabilità degli accessi (REQ-27) e minimo privilegio (REQ-18).
- `XotBasePolicy::before()` risponde `true` a super-admin e `{modulo}::admin` su qualsiasi abilità; Filament considera consentita un'abilità se il metodo manca.
- I dati sono sacri: nessuna scrittura sui permessi esistenti, nessun `migrate`.
- La matrice vera esiste solo in produzione (le tabelle di sviluppo sono vuote).

## Considered Options

- Far ritornare `false` ai soli metodi della policy: **non basta**, `before()` risponde prima.
- Togliere solo i permessi dal seeder: non cambia chi ha già il permesso né il super-admin.
- **`before()` che nega le dieci abilità che modificano**, anche al super-admin (scelta).
- Matrice come file statico in `docs/`: invecchia da sola. **Comando di sola lettura che legge il database** (scelta).

## Decision Outcome

Scelta: **`AuthenticationLogPolicy::before()` nega le abilità che modificano il registro e `user:permission-matrix` produce la matrice dal database**, perché sono i due punti che il capitolato verifica e nessuno dei due scrive dati.

- [x] `AuthenticationLogPolicy`: `before()` nega a tutti, super-admin compreso, le abilità che modificano il registro (`create`, `update`, `delete`, `deleteAny`, `restore`, `restoreAny`, `forceDelete`, `forceDeleteAny`, `replicate`, `reorder`). Restano `viewAny` e `view`.
- [x] `Modules/User/config/password.php` allineato alla policy che gira davvero, con un commento che dice chi lo legge e chi no.
- [x] Comando `user:permission-matrix`: sola lettura, scrive la matrice ruolo → permesso, in tabella o `--csv`, con riepilogo su stderr (ruoli, permessi, permessi senza ruolo, utenti per ruolo che salta la matrice: solo conteggi, nessuna identità). Registrato in `_components.json`.
- [x] `PermissionSeeder`: via i permessi `*_doctors` e il ruolo `moderator` di un altro progetto; via i permessi `authentication-log.create|update|delete|restore|force-delete`, che ora nessuno può esercitare. Le righe già nel database non si toccano: pulirle è una decisione dell'utente.

### Consequences

- Buono: il registro è append-only per qualsiasi utente dell'interfaccia; il registro lo scrive il pacchetto direttamente, quindi la registrazione degli accessi non cambia.
- Buono: la matrice si rigenera quando serve e dice quanti utenti hanno i ruoli che saltano la matrice (conteggi, nessuna identità).
- Cattivo: la prova sul vero si fa solo in produzione, dove le tabelle hanno dati.

#### Due fatti emersi lavorando

1. **I modelli di `User` stanno sulla connessione `user`** (database `quaeris_user`), non su quella di default (`quaeris_data`): una query con `DB::table()` guarda il database sbagliato. Il comando usa la connessione del modello.
2. **Nel database di sviluppo `roles`, `permissions`, `model_has_role`, `role_has_permission` hanno 0 righe.** La matrice vera esiste solo in produzione, dove i permessi nascono al primo controllo. La prova sul vero si fa lì, in sola lettura: `php artisan user:permission-matrix --csv > matrice.csv` (il CSV contiene solo nomi di ruoli e permessi). Le tabelle hanno nomi al singolare per configurazione (`model_has_role`, `role_has_permission`).

#### Da decidere (utente)

- `PermissionsSeeder.php` e `RolesSeeder.php` (plurali) non sono chiamati da nessuno e ripetono `*_doctors` e `moderator`: `UserDatabaseSeeder` usa i singolari. Sono candidati alla cancellazione; non li ho toccati.
- Le righe `authentication-log.create|update|delete|restore|force-delete` e `*_doctors` che fossero già nel database di produzione restano: pulirle è una decisione.

#### Fuori da questa story, e perché

| Cosa | Perché no |
|---|---|
| Registrare `SecurityMiddleware` | `Xot/docs/parcheggio/README.md` chiede un giro di prova nel browser e test verdi; l'app non parte (errore fatale di `QuestionChartItemWidget`, fix su `laraxot/dev` ma bloccato da modifiche non committate di un'altra sessione) e `Cross-Origin-Embedder-Policy: require-corp` rompe font e script di altre origini. |
| Prune dei log di accesso | Il capitolato non fissa la retention: va concordata. Cancellare automaticamente non è reversibile. |
| Cookie di sessione sicuri | Dipendono dalla configurazione dell'ambiente di produzione, non dal repo. |
| Il gestore vede solo i log dei suoi utenti | È segregazione (#72): `AuthenticationLogResource` non ha scope per gestore. Oggi chi ha `authentication-log.view.any` vede tutti i log. Serve la scelta del modello di isolamento (discussione #107). |
| Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` (183 punti) | Senza un seeder già eseguito in produzione ogni controllo diventa un 500. Il seeder lo esegue l'utente. |

### Confirmation

| Cosa | Esito |
|---|---|
| `php -l`, Pint, PHPStan livello `max` | puliti su `AuthenticationLogPolicy`, `config/password.php`, `PermissionMatrixCommand`, `PermissionSeeder` (con `--debug` il file risulta analizzato) |
| Policy, script fuori dall'albero con utente finto | 28 controlli su 28: super-admin e utente senza ruoli ricevono `false` su tutte le dieci abilità che modificano; il super-admin passa ancora su `viewAny`/`view`; i cinque metodi esistono e negano |
| Config password == default di `PasswordData` | 10 chiavi su 10 identiche (esecuzione) |
| `PermissionMatrixCommand::buildMatrix()` con modelli in memoria | 8 controlli su 8, casi limite compresi (senza ruoli, senza permessi, permesso orfano) |
| `artisan user:permission-matrix --help` e run vero | registrato, uscita 0 |
| Pest | **non lanciato**: serve il via libera (regola del progetto) |

- `php -l` e PHPStan livello 10 sui file toccati, in coda (`flock`), un solo run.
- Pint sui file toccati.
- Controllo della policy con uno script fuori dall'albero, senza Pest e senza database.
- Pest non lanciato: serve il via libera dell'utente (regola del progetto sui database di test).
- Il comando della matrice si prova solo quando l'app parte, in sola lettura.

## Esito

Issue #76: spuntare i due punti fatti e correggere la lista (throttle già presente). Issue #104: spuntare il primo passo, il secondo resta aperto. Contratto `docs/contracts/001-requisiti-gara.md`: REQ-18 e REQ-27.
