---
document_type: story
updated: 2026-12-17
title: "Issue 104: vie di creazione dei permessi chiuse, catalogo deterministico"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: in-progress
date: 2026-12-16
module: User
completion: 93%
---

# #104 — Minimo privilegio: catalogo permessi deterministico (2026-12-16)

Base: `laraxot/dev` 75ec814080, worktree swarm-104. Criteri gara art.6/8.1:
minimo privilegio e segregazione totale anche admin/API/export (segregazione
cross-gestore resta #72/#163; qui nessuna concessione nuova, quindi nessun
allargamento di accesso).

## Analyst — stato misurato su dev

- Autocreazione gia' spenta di default: `HasSpatiePermission` nega e logga,
  creazione solo con `permission.auto_create_missing=true` (ADR User 0008).
- Catalogo dichiarato in `PermissionSeeder`, guardia drift verde sui nomi
  `hasPermissionToOrCreate` letterali.
- Buchi trovati misurando, non noti all'issue:
  1. `PermissionsSeeder` (plurale, non chiamato dall'orchestratore) ricreava
     `*_doctors` e il ruolo `moderator` con concessioni.
  2. `UserSeeder` creava un secondo catalogo (30 permessi tipo `manage users`,
     `impersonate users`) e ruoli `system-admin`/`moderator`/`user` con
     concessioni, fuori da ogni matrice.
  3. `UserMassSeeder` creava 14 permessi e ruoli `system-architect`,
     `data-analyst` (con `view-financial-data`), `billing-manager`,
     `integration-specialist` con concessioni.
  4. Controlli `hasPermissionTo()` semplici fuori dalle policy generate non
     erano nel catalogo: `create team` (HasTeams), `log.viewAny`
     (AuthorizeLogAccessAction), `log.view` (Xot LogPolicy). Senza riga nel
     catalogo: `PermissionDoesNotExist` per i non super-admin e permesso non
     assegnabile dall'editor dei ruoli.
  5. `customer.export-data` (#164) controllato via costante
     `CustomerPolicy::EXPORT_DATA_PERMISSION`: la guardia letterale era rossa
     su dev (174/175) e il nome non era nel catalogo, quindi non assegnabile.
  6. Debito misurato e non toccato: 674 nomi distinti con `hasPermissionTo()`
     semplice in `Modules/*/app`, 668 assenti dal seeder, quasi tutti policy
     generate dei moduli condivisi (Limesurvey 357, Xot 73, Geo 77, ...).
     Seminarli in blocco dichiarerebbe un catalogo mai deciso: resta decisione.

## Dev — implementato

- Cancellato `PermissionsSeeder.php`.
- `UserSeeder`: rimossa `seedSystemRolesAndPermissions()` (restano i team).
- `UserMassSeeder`: rimossa `createAdvancedRolesAndPermissions()` (resta la
  massa dati). Nessuno dei due e' chiamato da `UserDatabaseSeeder`.
- `PermissionSeeder`: dichiarati `create team`, `log.view`, `log.viewAny`,
  `customer.export-data`. Seminarli non concede niente a nessuno.
- Guardia `Issue104PermissionCatalogDriftTest` estesa (6 casi):
  - risolve `self::COSTANTE` nella stessa classe come nome deterministico;
  - `hasPermissionTo()` semplice fuori da `Models/Policies/` deve stare nel
    catalogo (commenti rimossi via tokenizer: un docblock non e' un controllo);
  - i seeder creano permessi solo da `PermissionSeeder` e `RoleMatrixSeeder`
    (matrice Quaeris #120).

## QA — verifiche eseguite davvero

- Pest drift: **6 passed** (11 assertions). Rosso provato: seeder temporaneo
  creatore di permessi fa fallire la guardia (poi rimosso).
- Pest collegati: RolesSeederTest 2 passed; SeedersWithoutConsoleTest 1 rosso
  **preesistente su dev** (il commento in `RolesSeeder.php` contiene la parola
  `moderator`, file non toccato qui, corsia #120).
- `php -l` sui 4 file toccati: OK. Pint: PASS 4 file. PHPStan (config repo,
  nessun `--level`): nessun errore sui 4 file.
- Non eseguiti: Pest pannello/DB, lancio seeder in produzione, matrice in
  produzione. Vendor via `cp -al`, `.env.testing` locale gitignored, scaffold
  `laravel/tests/Pest.php` locale rimosso prima del commit.

## PM — completamento 70% (7/10)

Fatti: catalogo dichiarato; guardia drift (letterali+costanti+plain+seeder);
autocreazione spenta fail-closed; comando matrice sola lettura; `*_doctors`
rimossi ovunque; cataloghi duplicati con concessioni rimossi; controlli
plain/costante assegnabili.

Residui, con proprietario:
1. **Decisione ruoli capitolato** (responsabile offerta): gestore=
   `quaeris::admin`, rilevatore=`quaeris::operator` da confermare; lettore
   (solo viewAny/view/dashboard/xlsExport) da aggiungere a `role-matrix.php`;
   supervisore da definire (tocca benchmarking #80). Collegata a #120 (70%).
2. **Produzione** (chi ha accesso): `db:seed --class=PermissionSeeder`, poi
   `user:permission-matrix --csv` per allegato offerta e censimento bypass
   (`super-admin`, `{modulo}::admin` nominativi e ristretti).
3. **Catalogo policy generate**: decidere i 668 nomi o sostituire a ondate
   `hasPermissionToOrCreate` (207 occorrenze grep inclusi test) ora che il
   trait e' fail-closed e il catalogo esiste.

— Rat-Man 🐀

## Secondo giro swarm 2026-12-16 (104b) — QA avversaria escalation

Base `laraxot/dev` 6703d4ca93, worktree swarm-104b. Buchi trovati attaccando le
vie di concessione rimaste, tutti provati rossi prima del fix:

1. **`PermissionPolicy` concedeva create/update/delete a ogni autenticato**
   (a differenza di `RolePolicy`, gia' chiusa): creare/rinominare/cancellare voci
   del catalogo fuori matrice, concedendo o togliendo accessi. Ora mutazioni
   negate; super-admin e `user::admin` passano da `XotBasePolicy::before()`.
2. **`EditRole::afterSave()` azzerava i permessi del ruolo a ogni salvataggio**
   (il `RoleForm` non ha campi permesso, sincronizzava l'insieme vuoto) e le
   chiavi form con `_` diventavano permessi creati con `firstOrCreate` fuori
   catalogo. Tolti creazione/sync da `EditRole`/`CreateRole`: i ruoli nascono
   senza permessi, le concessioni stanno in matrice/relazioni. Guardia drift
   stretta: in `app/` crea permessi solo `HasSpatiePermission` (con
   `auto_create_missing` acceso).
3. **`TeamPermissionPolicy` vuota**: metodi mancanti = Filament consente.
   Assegnazioni permessi di team ora negate fuori da super-admin/`user::admin`.
   Restano altre 11 policy vuote in User (profilo, tenant-user, oauth-client,
   ...): pannelli di modulo riservati a `{modulo}::admin`/super-admin, ma la
   chiusura sistematica e' decisione/matrice, non questo giro.

Verifica: Pest mirati 22 passati (79 asserzioni) + PoliciesTest/UserPolicyBehavior
21 passati; rosso provato su PermissionPolicy, TeamPermissionPolicy e guardia
drift. `php -l`, Pint e PHPStan puliti sui 10 file PHP toccati. Non rieseguiti i
test DB su MySQL condiviso (`PermissionTest`: duplicati da DB di test condiviso
tra swarm, non toccato da questo diff).

Completamento **78%**: vie di creazione/concessione fuori matrice chiuse anche
in UI/policy. Residui invariati: decisione ruoli capitolato (#120, matrice
15/16), produzione (seed + matrice CSV + censimento bypass), catalogo delle
~668 policy generate da decidere.


## Terzo giro (2026-12-16, worktree swarm-120c, base `laraxot/dev` ff7f3022b6)

Chiusura sistematica delle policy vuote e della via di auto-assegnazione
ruoli, rossi provati prima del fix (`EmptyPoliciesFailClosedTest` 4 test,
guardie Job/Notify 2 test):

1. **11 policy vuote User chiuse** (`Authentication`, `Device`,
   `Notification`, `OauthClient`, `PasswordReset`, `Profile`,
   `ProfileTeam`, `SocialiteUser`, `TeamInvitation`, `TeamUser`,
   `TenantUser`): CRUD negati espliciti, passano solo super-admin e
   `user::admin` via `before()`. `RolePolicy`/`TeamPolicy` completate con
   `restore`/`forceDelete` negati. Guardia sulla forma: ogni policy
   concreta User dichiara le abilita' che Filament interroga.
2. **Stesso buco chiuso in Job e Notify**: 8 policy vuote Job, 10 Notify,
   `JobBasePolicy` con deny di massa/export, `restore`/`forceDelete` sulle
   policy Job non vuote. Ora nessuna policy concreta del monorepo manca di
   un metodo CRUD (misurato per riflessione su `Modules/*/app/Models/Policies`).
3. **Auto-assegnazione ruoli dal form utente**: il `CheckboxList roles` di
   `UserForm` non aveva guardia; un `quaeris::admin` che modifica se stesso
   (`update` su se stesso e' concesso, pannello admin aperto agli admin di
   modulo) poteva assegnarsi `super-admin`, aggirando
   `Role::mayAssignSuperAdmin` gia' applicata ad `AttachRoleAction`.
   Ora sezione ruoli visibile solo a chi amministra gli utenti
   (`Role::mayManageRoles`: `admin`/`user::admin`/super-admin), opzioni
   filtrate con `Role::restrictAssignableBy` e id rivalidati sul server.
4. Verificati senza buchi nuovi: wildcard permessi spenti
   (`enable_wildcard_permission=false`), assegnazioni ruolo in codice
   gia' guardate (toggle super-admin, Socialite, creazione utente gestore
   con whitelist), cache permessi Spatie con flush sulle vie di
   assegnazione del package.

Verifica: Pest mirati User 48 passati + 1 rosso preesistente non toccato
(`UserActionsAuthorizationTest` pretende `throw new AuthorizationException()`
nel sorgente, che ha `throw new AuthorizationException;`); guardie
Job/Notify verdi; Pint e PHPStan puliti sui file toccati.

Completamento **88%** (da 78%). Residui: produzione (seed catalogo,
matrice CSV, censimento bypass e permessi reali), decisione ruoli
capitolato con #120, e le abilita' di massa/export mancanti nelle policy
generate di 9 moduli (946 metodi mancanti misurati: Limesurvey 594, Geo
121, Cms 66, Gdpr 44, Lang/Media 33, Chart/Setting 22, Tenant 11) — li'
`deleteAny` e simili restano consentite da Filament a chi ha `viewAny`;
chiuderle richiede la decisione sul catalogo generato, non un altro deny
meccanico. Issue non chiudibile finche' produzione e catalogo generato
non sono decisi/verificati.


## Quarto giro (2026-12-17, worktree swarm-120d, base `laraxot/dev` 77b1bfbf3f)

Chiusi i due residui codice dichiarati nel terzo giro, rossi provati prima
del fix (`PoliciesFailClosedGuardTest`, 3 test):

1. **Abilita' di massa/export delle policy generate**: misurate su dev
   86 policy concrete in nove moduli (Chart, Cms, Gdpr, Geo, Lang,
   Limesurvey, Media, Setting, Tenant) senza i 13 metodi che Filament
   interroga (946 di massa/relazioni + 172 di export): chi aveva `viewAny`
   poteva eliminare in blocco, collegare relazioni ed esportare senza
   guardia. Le nove policy base ora usano
   `DeniesUndeclaredFilamentAbilities` e negano `xlsExport`/`graduatoriaPdf`
   come `XotBasePolicy`/`QuaerisBasePolicy`/`JobBasePolicy`. Nessun accesso
   nuovo: il bypass `before()` esistente (super-admin ovunque, admin del
   modulo dove gia' dichiarato) resta; dove l'admin del modulo non aveva
   bypass dichiarato (Chart, Limesurvey, Setting) le abilita' mai dichiarate
   ora sono negate anche a lui — minimo privilegio, non una concessione da
   decidere. Guardia sulla forma estesa a **ogni policy concreta del
   monorepo**, cosi' una policy nuova incompleta fa fallire il test.
2. **Escalation indiretta via `negate-super-admin`**:
   `Role::restrictAssignableBy()` escludeva solo `super-admin`, ma chi
   amministra gli utenti (`admin`/`user::admin`) poteva assegnarsi
   `negate-super-admin` dal form utente o da AttachRole e invertirlo in
   `super-admin` con `toggleSuperAdmin()`, aggirando `mayAssignSuperAdmin()`.
   Ora entrambi i ruoli sono fuori dalle opzioni e dalla rivalidazione
   server per chi non e' super-admin (`Role::NEGATE_SUPER_ADMIN`).

Verifica: Pest Authorization Quaeris + Policies User + drift #104 + Job
93 passati, 0 rossi; Pint e PHPStan puliti sui file toccati. Nessuna leva
di produzione accesa, nessun seed eseguito.

Completamento **93%** (da 88%). Residui: produzione (seed catalogo,
matrice CSV, censimento bypass e permessi reali), decisione ruoli
capitolato con #120, e decisione sul catalogo dei permessi controllati
dalle policy generate (nomi `hasPermissionTo` fuori catalogo: negano
fail-closed, seminarli in blocco resta una decisione). Issue non
chiudibile finche' produzione e catalogo generato non sono
decisi/verificati.
