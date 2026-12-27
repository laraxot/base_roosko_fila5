# decisions-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/adr/0001-auth-submission-throttle-before-validation.md`

---
title: "ADR — Registrazione e recupero password si frenano per IP ed email prima di validare"
type: decision
module: User
decision-makers: [User module owner]
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Actions/Auth/ConsumeAuthSubmissionSlotAction.php
  - ../../app/Enums/AuthThrottleScope.php
  - ../contracts/consume-auth-submission-slot-action.md
qmd: "auth submission throttle before validation registrazione"
---

# ADR: registrazione e recupero password si frenano per IP ed email prima di validare

## Contesto

- Registrazione e recupero password sono aperti agli anonimi: la prima crea utenti, la seconda manda email (SEC-012).
- Il freno del login (`LoginWidget`) conta solo i tentativi errati: qui non basta, perché anche un invio valido costa
  (insert, query `unique` sull'email, invio di posta).
- Un IP condiviso (un ufficio) non deve bloccarsi subito; chi bersaglia la casella di altri cambia IP.
- Domanda: cosa si conta, quando, e con quali chiavi senza tenere dati personali in cache?

## Driver della decisione

- Sicurezza: i moduli sono pubblici e anonimi, quindi il costo di un invio (insert, query `unique`, posta) va pagato
  anche quando la richiesta e' abusiva (SEC-012).
- Equita': un IP condiviso non deve esaurire il limite per tutti; il limite per email protegge la casella bersaglio
  anche da chi cambia IP.
- Privacy: IP ed email non devono restare in chiaro nello store di cache.

## Alternative scartate

- Middleware `throttle` sulla rotta: i widget Livewire/Filament non hanno una rotta propria per modulo, e il limite per
  email non si esprime per IP.
- Contare solo gli invii falliti: il bot che registra indirizzi validi non verrebbe mai fermato.
- Chiavi in chiaro: IP ed email resterebbero nello store di cache, fuori da ogni registro dei trattamenti.

## Decisione

- `ConsumeAuthSubmissionSlotAction::execute(scope, email, ip)` è chiamata **prima** di `form->getState()` in
  `RegisterWidget` e `ForgotPasswordWidget`: ogni invio conta, valido o no.
- Due finestre di `AuthThrottleScope::DECAY_SECONDS` (600 s): per IP (`MAX_PER_IP` = 10) e per email (`maxPerEmail()`:
  5 registrazione, 3 recupero).
- Chiavi `auth-submit:<scope>:<ip|email>:<sha256>`: in cache solo hash.

## Conseguenze

- Pro: il bot non raggiunge né il database né la posta.
- Contro: un utente vero che sbaglia molte volte aspetta fino a 10 minuti; il messaggio dice quanti secondi.

## Conferma

- Test Pest: `cd laravel && vendor/bin/pest --group=USER-AUTH-THROTTLE-INV-1` (e `-INV-2`, `-INV-3`, `-INV-4`) esegue
  `Modules/User/tests/Unit/Actions/Auth/ConsumeAuthSubmissionSlotActionTest.php` (store cache `array`, senza database); i gruppi sono gli
  invarianti di [consume-auth-submission-slot-action](contracts-01.md).
- Che la chiamata preceda `getState()` nei widget non ha una conferma automatica oggi. Stato letto nel sorgente: `RegisterWidget.php:78`
  precede `getState()` (riga 86), `ForgotPasswordWidget.php:51` precede la riga 59. Proposta: un test Pest che legga i due sorgenti e
  verifichi l'ordine, o una voce di review per ogni nuovo widget pubblico di autenticazione.


---

## Fonte: `docs/adr/0002-authentication-log-never-breaks-login.md`

---
title: "ADR — Il registro degli accessi sta sulla connessione user e non rompe mai il login"
type: decision
module: User
decision-makers: [User module owner]
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Actions/Auth/RecordAuthenticationLogAction.php
  - ../../app/Models/BaseModel.php
  - ../contracts/registro-accessi.md
qmd: "authentication log never breaks login registro"
---

# ADR: il registro degli accessi sta sulla connessione `user` e non rompe mai il login

## Contesto

- `authentication_logs` appartiene agli utenti: i modelli del modulo estendono `Modules/User/app/Models/BaseModel.php`,
  che dichiara `protected $connection = 'user'`, e nelle installazioni con database separato la tabella vive accanto a `users`.
- I listener `LoginListener` e `FailedLoginListener` scrivono il log a ogni tentativo. Un deploy con la connessione
  `user` non configurata o senza la tabella trasformava ogni login in un errore 500.
- Domanda: il registro è più importante dell'accesso?

## Driver della decisione

- Disponibilità: l'audit e' un accessorio del login, non il servizio; un difetto di audit non deve diventare un 500.
- Coerenza dei dati: `authentication_logs` vive sulla connessione `user`, dove sta `users`.
- Semplicità per chi configura: il controllo deve funzionare anche con installazioni parziali (connessione o tabella
  mancanti) senza richiedere interventi sul tenant.

## Alternative scartate

- Lasciare propagare l'eccezione: l'audit fermerebbe l'autenticazione, cioè il servizio.
- Scrivere sulla connessione di default: il log finirebbe lontano dalla tabella `users` a cui si riferisce.

## Decisione

- `RecordAuthenticationLogAction` controlla prima `IsUserDatabaseConfiguredAction` e `Schema::hasTable()` sulla
  connessione del modello; se manca qualcosa scrive un `Log::warning` e ritorna, senza eccezione.
- Il parametro è `UserContract&HasAuthentications`, mai la classe concreta `BaseUser`: i listener controllano le stesse
  interfacce.

## Conseguenze

- Pro: login sempre disponibile; il problema di configurazione resta visibile nei log.
- Contro: con la tabella mancante gli accessi non sono registrati; serve un monitoraggio dei warning.

## Conferma

- Test Pest source-level: `Modules/User/tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php` (5 test che leggono il sorgente
  dell'Action; groups `USER-AUTHLOG-INV-1` e `USER-AUTHLOG-INV-3`): `cd laravel && vendor/bin/pest --group=USER-AUTHLOG-INV-1`.
- Il comportamento a runtime (tabella mancante, solo `Log::warning`, nessuna eccezione) non ha un test oggi: gli invarianti 2 e 4 del
  [contratto](contracts-01.md) non sono dimostrati. Nessuna conferma automatica oggi; proposta: un test
  che esegua l'Action con una connessione senza `authentication_logs` e asserisca assenza di eccezione e presenza del warning.


---

## Fonte: `docs/adr/0004-deleted-accounts-are-filtered-by-auth-provider.md`

---
title: "ADR — Gli account cancellati si escludono nel provider di autenticazione"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
decision-makers: [User module owner]
module: User
qmd: "ADR account cancellato deleted_at provider autenticazione SoftDeletes scope globale SEC-05 UserServiceProvider"
---

# Gli account cancellati si escludono nel provider di autenticazione

## Contesto

La cancellazione dell'account da parte del titolare valorizza soltanto `users.deleted_at` (docblock di `app/Actions/Auth/BuildActiveUserProviderAction.php:16-19`). `BaseUser` non usa `SoftDeletes` e non ha uno scope globale, perché la purga differita e il back office devono continuare a vedere quegli utenti. Come si impedisce a un account cancellato di autenticarsi, in ogni tenant, su login web, API, sessioni già aperte e token?

## Driver della decisione

- Un solo punto attraversato da tutti i percorsi di autenticazione (credenziali, id di sessione, remember token, token Passport).
- Il back office e la purga differita devono poter leggere gli utenti con `deleted_at` valorizzato.
- Nessuna modifica ai file `config/<tenant>/auth.php` di ogni tenant.
- I token già emessi non devono tornare validi se `deleted_at` viene azzerato (ripristino da back office).

## Alternative scartate

- **`SoftDeletes` / scope globale su `BaseUser`**: nasconderebbe gli utenti anche a purga differita e back office (motivo dichiarato nel docblock, righe 17-19).
- **Controllo nei singoli controller o middleware**: ogni percorso (web, Filament, Volt, API, reset password, Passport) andrebbe protetto a parte; basta dimenticarne uno.
- **Solo revoca dei token alla cancellazione**: non copre sessioni web e cookie "ricordami" già emessi; è prevista comunque, in aggiunta, da `RevokeUserAccessAction`.

## Decisione

Scelta: **filtro `deleted_at IS NULL` in un `EloquentUserProvider` dedicato**, perché il provider è l'unico punto attraversato da `retrieveByCredentials`, `retrieveById` e `retrieveByToken`. `UserServiceProvider::registerActiveUserProvider()` sostituisce il driver `eloquent` in `register()` (non in `boot()`, per evitare guard già in cache con il provider di serie) e chiama `forgetGuards()` (`app/Providers/UserServiceProvider.php:157-175`). Il filtro vale solo per modelli `UserContract` con la colonna `deleted_at`. Alla cancellazione si revocano anche token Passport, refresh token e remember token con `RevokeUserAccessAction`.

## Conseguenze

- Buono, perché un solo punto copre tutti i percorsi e ogni tenant, senza toccare le config tenant.
- Buono, perché la lettura degli utenti cancellati resta possibile fuori dall'autenticazione.
- Cattivo, perché la garanzia dipende dalla registrazione del driver: chi definisce un provider custom o un altro driver aggira il filtro.
- Cattivo, perché il docblock cita `Modules\Gdpr\Actions\Account\DeleteAccountAction`, classe non presente nel repository (il modulo Gdpr non esiste in `laravel/Modules/`): chi cancella l'account oggi non è dimostrato da questo repo.

## Conferma

- Test Pest: `cd laravel && vendor/bin/pest --group=USER-PROVIDER-INV-1` (e `-INV-2`, `-INV-3`, `-INV-4`; revoca: `--group=USER-REVOKE-INV-1`, `-INV-2`, `-INV-3`)
  esegue `Modules/User/tests/Feature/Auth/DeletedAccountAccessTest.php`. Copre provider, ricerca per id/credenziali/remember token, login web e API,
  grant password Passport e revoca dei token; i test che creano utenti richiedono un database di test migrato.
- Contract: [build-active-user-provider-action](contracts-01.md), [revoke-user-access-action](contracts-01.md).
- Non dimostrato oggi: il comportamento con un provider custom o un driver diverso da `eloquent` (aggira il filtro); resta revisione del codice.

## Stato attuale

Verificato il 2026-11-26. La quarta conseguenza («il modulo Gdpr non esiste») non è più vera: `laravel/Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php`
esiste, valorizza `deleted_at` (riga 80) e chiama `RevokeUserAccessAction` (riga 85) nella sua transazione.

Resta un secondo percorso di cancellazione nel modulo User, che non rispetta questa decisione: `Modules/User/app/Actions/User/DeleteUserAction.php` esegue
`$user->delete()` (riga 43, cancellazione fisica, nessuna revoca di token), chiamata da `Http/Livewire/Profile/DeleteAccount.php:49` e
`Filament/Widgets/Profile/DeleteAccountWidget.php:52`. Vedi [delete-user-action](contracts-01.md). Decisione aperta, da prendere con un
umano: unificare i due percorsi o dichiarare quale è quello del front office.


---

## Fonte: `docs/adr/0005-digital-identity-upsert-by-fiscal-code.md`

---
title: "ADR — L'utente SPID/CIE si riconosce dal codice fiscale, poi dall'email verificata"
type: decision
module: User
decision-makers: [User module owner]
status: accepted
created: 2026-11-24
updated: 2026-11-26
related:
  - ../../app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php
  - ../../app/Actions/Auth/HasVerifiedIdentityAction.php
  - ../contracts/upsert-user-from-digital-identity-action.md
qmd: "digital identity upsert by fiscal code"
---

# ADR: l'utente SPID/CIE si riconosce dal codice fiscale, poi dall'email verificata

## Contesto

- Le PA che chiedono identificazione informatica usano SPID e CIE (CAD art. 64 c. 2-quater e 3-bis, citati nella story
  `dcp-144`). Il modulo convive con la registrazione email + password: la stessa persona può avere già un account.
- La colonna `users.email` è unica. Un IdP SPID non sempre restituisce l'email, e CIE spesso non la verifica.
- Il codice fiscale arriva in formati diversi: SPID `TINIT-RSSMRA80A01H501U`, CIE senza prefisso.
- Domanda: con quale chiave si ritrova l'utente al secondo accesso, senza duplicati e senza consegnare l'account di altri?

## Driver della decisione

- Identita': il codice fiscale e' l'unico identificativo stabile e verificato che SPID e CIE condividono.
- Unicita': `users.email` e' unica e non nulla; gli IdP non sempre restituiscono un'email verificata.
- Sicurezza: un account non va consegnato a chi presenta un'email non verificata.

## Alternative scartate

- Riconoscere per email (anche non verificata): chiunque presenti un'email altrui all'IdP prenderebbe quell'account.
- Account separato per ogni metodo di accesso: la stessa persona avrebbe due profili e la regola di unicità dell'email
  farebbe fallire l'insert quando l'email coincide.
- Lasciare `email` null per chi non la fornisce: la colonna è unica e non nulla nella migrazione owner `create_users_table`.

## Decisione

`Modules/User/app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php`:
- chiave primaria di riconoscimento = codice fiscale normalizzato (`normalizeFiscalCode()`: maiuscolo, senza `TINIT-`,
  `^[A-Z0-9]{11,16}$`, altrimenti eccezione);
- se il CF non c'è, si collega un account esistente **solo** tramite email che l'IdP dichiara verificata;
- senza email verificata il nuovo utente riceve `<metodo>.<cf>@noemail.local` con `email_verified_at` null;
- metodi ammessi solo `HasVerifiedIdentityAction::TRUSTED_IDENTITY_METHODS` (`spid`, `cie`).

## Conseguenze

- Pro: un CF = un utente; chi passa da password a SPID ritrova il proprio account.
- Contro: l'indirizzo `@noemail.local` non riceve posta: le notifiche email a questi utenti non partono finché non
  aggiungono un indirizzo vero.
- Un agente non deve "semplificare" cercando prima per email: invertirebbe la garanzia.

## Conferma

- Test Pest: `cd laravel && vendor/bin/pest Modules/User/tests/Feature/Auth/DigitalIdentityUserUpsertTest.php` (6 test); per invariante
  `--group=USER-SPID-UPSERT-INV-1` … `-INV-5` ([contratto](contracts-02.md)).
- INV-1 e INV-2 non scrivono sul database; INV-3, INV-4 e INV-5 scrivono su `users` e richiedono un database di test migrato con le colonne
  `fiscal_code`, `auth_method`, `identity_provider`.
- Non dimostrato oggi: che un'email non verificata non colleghi mai un account (INV-6) e il caso del codice fiscale già diverso (vedi Stato attuale).

## Stato attuale

Verificato il 2026-11-26. Il codice rispetta la decisione con un'eccezione sulla garanzia «senza consegnare l'account di altri»: quando l'utente è
trovato per email verificata (`UpsertUserFromDigitalIdentityAction.php:49-51`) e ha già un `fiscal_code` diverso, `forceFill` (riga 77) lo sovrascrive con
il nuovo codice fiscale. Un secondo cittadino che l'IdP dichiara con la stessa email verificata prende così l'account del primo. Nessun test copre il caso.
Decisione aperta, da prendere con un umano: rifiutare il collegamento quando `fiscal_code` è già valorizzato e diverso. Non è stato corretto il codice in
questo passaggio (solo documentazione).


---

## Fonte: `docs/adr/0006-frontoffice-login-page-ownership.md`

---
title: "ADR — la pagina login del front office segue il tema"
type: decision
module: User
decision-makers: [User module owner]
status: accepted
created: 2026-11-21
updated: 2026-11-26
issues: []
qmd: "frontoffice login page ownership pagina front"
---

# La pagina login del front office segue il tema

## Contesto

Il modulo User deve fornire autenticazione riusabile, mentre il front office deve mantenere il contratto visuale del tema attivo.
Un fallback Folio del modulo con una form Volt duplicava la logica, nascondeva Google OAuth e poteva ombreggiare la pagina
del tema e dell'applicazione ospitante. La domanda è quale sia il proprietario della resa e quale sia il fallback sicuro.

## Driver della decisione

- Una sola implementazione deve governare schema, throttling, sessione, OAuth e redirect.
- Il tema attivo deve poter possedere markup, accessibilità e stile senza dipendere da un tema specifico.
- Un fallback deve restare disponibile senza riattivare pagine Folio concorrenti.

## Alternative scartate

- Mantenere una seconda form Volt nel modulo: duplicava autenticazione, stile e link OAuth.
- Forzare sempre il markup di un singolo tema nel modulo: impediva ai temi alternativi di possedere il proprio design.
- Rimuovere il fallback: i progetti senza una pagina login del tema avrebbero perso una pagina funzionante.

## Decisione

La logica di autenticazione resta nel `Modules\\User\\Filament\\Widgets\\Auth\\LoginWidget`.
La pagina front office usa `pub_theme::components.pages.auth-login` quando il tema la espone; il fallback del modulo monta lo stesso
widget senza ricreare una form o un metodo `authenticate` Volt.

## Conseguenze

- La grafica Design Comuni e il pulsante Google seguono il componente del tema.
- Il widget User resta la singola fonte per schema, throttling, sessione e redirect.
- Il fallback generico resta volutamente minimale; i temi possono sostituirlo senza modificare il modulo.

## Conferma

- `Modules/User/tests/Feature/Socialite/OauthLocalizedLoginFlowTest.php` verifica il link Google localizzato nella pagina di login (file esistente).
- `Modules/User/app/Filament/Widgets/Auth/LoginWidget.php`: unico proprietario di schema, throttling, sessione e redirect (conferma per revisione).
- Controllo ripetibile: `rg 'wire:submit="authenticate"' laravel/Modules/User/resources` non deve trovare nulla. Oggi trova `pages/auth/login.blade.php:50`:
  la conferma fallisce (vedi Stato attuale).
- Nessuna conferma automatica oggi della proprietà della pagina; proposta: un test che fallisca se un file sotto `Modules/User/resources/views/pages` contiene `wire:submit="authenticate"`.

## Stato delle viste Folio del modulo

`Modules/User/resources/views/pages/` resta assente intenzionalmente: Folio monta automaticamente quella directory
quando esiste, quindi ripopolarla con vecchi scaffold riattiverebbe pagine concorrenti e potrebbe ombreggiare il tema.
I template storici sono conservati in `resources/views/pages_old/` come riferimento e futuri stub per popolare template
vergini; non sono sorgenti runtime e non devono essere usati come prova che una rotta sia attiva.

Quando uno stub diventerà una pagina reale, la sua proprietà runtime dovrà essere decisa esplicitamente (tema o modulo),
documentata in un ADR/storia del proprietario e verificata con il mount Folio effettivo.

## Stato attuale

Verificato il 2026-11-26. Il codice contraddice la sezione «Stato delle viste Folio del modulo»:

- `Modules/User/resources/views/pages/` esiste ed è popolata (`auth/`, `profile/`, `dashboard/`, `index.blade.php`, …).
- `pages/auth/login.blade.php:50` contiene una form Volt `wire:submit="authenticate"`, cioè la seconda form che la Decisione vieta.
- `tests/Unit/NoCmsPhantomFolioImportsTest.php:13` descrive `resources/views/pages` come «tracciata e popolata»: il test non protegge più l'assenza della cartella.

Nessun ADR successivo sostituisce questa decisione: lo stato `accepted` resta per la parte di proprietà del widget; la parte «cartella assente» è superata dal codice.
Decisione aperta, da prendere con un umano: riallineare il codice (togliere la form Volt) oppure scrivere un nuovo ADR che dichiari il fallback del modulo.


---

## Fonte: `docs/adr/0007-user-owns-identity-and-roles.md`

---
title: "ADR — User possiede identità, ruoli e team"
type: decision
created: 2026-11-25
status: accepted
module: User
decision-makers: [User module owner]
updated: 2026-11-26
qmd: "user owns identity and roles possiede"
---

# User possiede identità, ruoli e team

## Contesto

Autenticazione, ruoli globali e membership di team sono usati da tutti i moduli ma devono avere un solo owner.

## Driver della decisione

- Evitare controlli identità e permessi duplicati nei temi e nei domini.

## Alternative scartate

- Implementare ruoli direttamente in ogni modulo.
- Confondere appartenenza a un team con privilegio super-admin.

## Decisione

User possiede identità, autenticazione, ruoli, permessi e team; i moduli chiamanti usano policy e contratti User.

## Conseguenze

Le autorizzazioni restano centralizzate e verificabili; ogni dominio deve dichiarare policy e perimetro della risorsa.

## Conferma

- Esistono: `Modules/User/app/Contracts/UserContract.php`, `Modules/User/app/Models/Policies/BaseUserPolicy.php`, `Modules/User/app/Models/Role.php`, `Modules/User/app/Models/TeamUser.php`.
- Uso da parte degli altri moduli: `cd laravel && rg -l 'BaseUserPolicy|UserContract' Modules/*/app`.
- Test esistenti: `Modules/User/tests/Feature/UserAuthenticationTest.php` e `Modules/User/tests/Feature/TeamManagementTest.php`.
- Nessuna conferma automatica oggi che impedisca a un altro modulo di definire ruoli propri o di equiparare un team al super-admin: resta revisione del codice.
  Proposta: un test architetturale Pest che vieti `Spatie\Permission\Models\Role` fuori da `Modules/User`.


---

## Fonte: `docs/adr/0008-catalogo-permessi-dichiarato-non-autocreato.md`

---
title: "ADR — Il controllo di un permesso non crea il permesso"
type: decision
created: 2026-12-15
status: "accepted"
date: 2026-12-15
module: User
decision-makers: [User module owner]
updated: 2026-12-15
qmd: "hasPermissionToOrCreate findOrCreate catalogo permessi dichiarato PermissionDoesNotExist fail-closed auto_create_missing"
---

# Il controllo di un permesso non crea il permesso

## Context and Problem Statement

`HasSpatiePermission::hasPermissionToOrCreate()` chiamava `Permission::findOrCreate()` prima di verificare. La tabella
`permissions` si popolava con qualunque stringa una policy controllasse, in produzione, al primo controllo: un refuso creava una
riga nuova e il controllo falliva in silenzio (laraxot/module_quaeris_fila5#104, REQ-18). Il fix del 2026-11 (`4362e42d5c`) era nato
per evitare il 500 `PermissionDoesNotExist` quando il catalogo non era seminato. Dal 2026-12-11 il catalogo e' dichiarato: `PermissionSeeder`
contiene tutti i nomi letterali controllati e `Issue104PermissionCatalogDriftTest` fallisce se ne manca uno.

## Decision Drivers

- Il catalogo dei permessi e' un contratto dichiarato, non un effetto collaterale.
- Nessun 500 per un permesso non seminato: i controlli sono su policy, in ogni richiesta.
- Negare un permesso che nessuno possiede ha lo stesso esito della vecchia creazione: nessun accesso concesso o tolto.
- Il modulo e' condiviso con altri progetti che possono non avere seminato il catalogo.

## Considered Options

- Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` nei 170 punti di chiamata: ogni permesso non seminato diventa un 500.
- Lasciare la creazione: il catalogo continua a crescere per refusi.
- Spegnere la creazione senza interruttore: un progetto che non ha seminato non ha un modo di tornare indietro.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Il metodo resta (nome compreso, per non toccare `UserContract` e le 170 chiamate) ma non crea piu' il permesso di default: chiama
`hasPermissionTo()`, cattura `PermissionDoesNotExist`, scrive un solo `Log::warning` per guard e permesso e nega. La creazione
storica e' dietro `config('permission.auto_create_missing')` (`PERMISSION_AUTO_CREATE_MISSING`), `false` di default.

### Consequences

- La tabella `permissions` smette di crescere per refusi; un permesso non dichiarato si vede nel log.
- Un permesso nuovo, non ancora seminato, non compare nell'editor dei ruoli finche' non si esegue il seeder: l'accesso resta
  negato, e' un costo operativo, non di sicurezza.
- Un progetto che condivide il modulo e non ha seminato il catalogo ripristina il comportamento con
  `PERMISSION_AUTO_CREATE_MISSING=true`.

### Confirmation

`Modules/User/tests/Feature/HasSpatiePermissionAutoCreateTest.php`: di default non crea, non lancia, nega, una riga di log;
con la chiave accesa crea come prima. `Issue104PermissionCatalogDriftTest` tiene il catalogo allineato alle policy.
Test scritti, non eseguiti in questo giro (nessun Pest).


---

## Fonte: `docs/adr/0009-query-indexes-in-owner-create-migration.md`

---
updated: 2026-12-16
title: "Indici di supporto query nella migrazione owner del modello"
type: decision
status: "accepted"
date: 2026-12-16
module: User
decision-makers:
  - Marco
related:
  - ../../../Xot/docs/adr/0004-one-model-one-migration.md
  - ../stories/0312-fold-query-indexes-into-owner-migrations.story.md
qmd: "ADR User 0009 ensureIndexes create owner migration mai add_query_supporting_indexes multi modello dati sacri"
---

# Indici di supporto query nella migrazione owner del modello

## Context and Problem Statement

`2026_11_04_220000_add_query_supporting_indexes.php` aggiungeva indici su tre tabelle
(`authentication_logs`, `socialite_users`, `role_has_permission`) in un solo file `add_*`
senza modello unico nel filename. Viola one-model-one-migration (Xot ADR 0004) e le
convenzioni di naming. Dove vivono gli indici?

## Decision Drivers

- Un modello = una migrazione owner (`create_*_table`); evoluzione = edit + bump timestamp.
- Dati sacri: solo additivo; `ensureIndexes` e' idempotente; mai drop/truncate/fresh.
- Ownership chiara: la connessione viene dal `$model_class` del modello owner.

## Considered Options

1. Tenere `add_*` multi-tabella (eccezione documentata).
2. Piegarli negli owner `create_*` con `ensureIndexes` + bump timestamp; eliminare `add_*`.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

Chosen option: "2".

| Modello | Owner |
|---|---|
| AuthenticationLog | `2026_12_16_130000_create_authentication_logs_table.php` |
| SocialiteUser | `2026_11_12_120002_create_socialite_users_table.php` |
| RoleHasPermission | `2026_12_16_130001_create_role_has_permissions_table.php` |

File `add_query_supporting_indexes` rimosso (non e' un esempio da replicare).

### Consequences

- Good: ledger e ownership allineati a Xot 0004; nuovi indici non nascono in `add_*` cross-model.
- Neutral: entry ledger orfane per file eliminati vanno rimosse solo dalla tabella `migrations`
  (metadati), mai con operazioni distruttive sulle tabelle di dominio.

### Confirmation

- `php artisan migrate` additivo verde; indici presenti; Pest gate naming/owner.


---

## Fonte: `docs/adr/0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md`

---
title: "ADR — SAML: adeguabilita' su richiesta, con socialiteproviders/saml2, non installato finche' un gestore non lo chiede"
type: decision
created: 2026-12-15
status: "accepted"
date: 2026-12-15
module: User
decision-makers: [User module owner]
updated: 2026-12-15
qmd: "SAML SSO REQ-03 socialiteproviders/saml2 lightsaml fail-closed adeguabilita broker auth0 metadata IdP secondo fattore callback"
---

# SAML: adeguabilita' su richiesta, con `socialiteproviders/saml2`, non installato finche' un gestore non lo chiede

## Context and Problem Statement

REQ-03 del capitolato: «Ove tecnicamente previsto dai sistemi del singolo gestore, dovra' essere supportata l'integrazione con sistemi
di Single Sign-On (SSO), secondo modalita' tecniche concordate con il gestore» (laraxot/module_quaeris_fila5#84, #122). La clausola e'
condizionata: serve la capacita', non un SAML attivo. Stato misurato il 2026-12-15 su `origin/dev`:

- OAuth/OIDC c'e': Socialite con `google|microsoft|github|auth0` (`routes/socialite.php`), tutti `active => false`; il ritorno e' la
  pagina Folio del tema (#122); `domain_whitelist` e `role_mapping` sono letti (`GetDomainAllowListAction`,
  `SetDefaultRolesBySocialiteUserAction`); il vincolo «un solo gestore» c'e' ed e' spento di default (`sso_require_single_tenant`).
- SAML non c'e': nessun pacchetto in `composer.json` (ne' in `composer.lock`).
- `composer.lock` ha `socialiteproviders/manager` 4.10.0, `laravel/socialite` 5.33.0, `laravel/framework` 13.46.0, piattaforma PHP `^8.3`;
  la macchina di sviluppo ha PHP 8.4.28. **Il PHP di produzione non e' noto da qui.**
- `decision-84-sso.md` e `risposte-discussioni.md` dicono gia' «piano in offerta, codice quando un gestore lo chiede», ma non dicono
  **con cosa**, **a quali condizioni** e **come si spegne**. Senza questo, la prima richiesta di un gestore diventa una scelta fatta di fretta
  su codice che gestisce firme XML.

Quale pacchetto, quando, con quale comportamento a prova di errore?

## Decision Drivers

- Clausola condizionata: installare codice che nessuno usa aumenta la superficie d'attacco (la validazione di firme XML e' storicamente
  il punto debole dei collegamenti SAML) senza dare niente.
- Riusare il percorso gia' collaudato dagli altri provider: callback Folio, `ProcessCallbackAction`, allowlist dei domini, mappa dei ruoli,
  vincolo singolo gestore, secondo fattore locale. Un SAML con rotte e middleware propri duplicherebbe tutto questo.
- Compatibilita' dichiarata con Laravel 13 e PHP della piattaforma, e manutenzione viva.
- Fail-closed: senza configurazione completa il provider non si offre e non parte.
- Non si inventano fatti esterni: nessun IdP, nessun certificato, nessun gestore che l'abbia chiesto.

## Considered Options

Verificato il 2026-12-15 su Packagist e GitHub (sola lettura):

- **`socialiteproviders/saml2`**: 4.13.0 del 2026-12-12, MIT, repo non archiviato, ultimo push 2026-12-12. Si innesta su Socialite (stesso
  `SocialiteProviders\Manager` gia' nel lock). Richiede PHP `^8.4` dalla 4.12; la 4.10.0 richiede `^8.0`. Dipende da `litesaml/lightsaml`,
  `guzzlehttp/psr7`, `symfony/psr-http-message-bridge` `^7.0 || ^8.0` (nel lock c'e' la 8.2.1). Configura l'IdP da URL dei metadati o da
  certificato; ha `InvalidSignatureException`. Il callback e' GET (HTTP-Redirect) di default, POST se la rotta e' POST.
- **`24slides/laravel-saml2`** (oggi `scaler-tech/laravel-saml2`): 2.5.2 del 2026-02-15, vincolo `illuminate/support` fino a `^12.0`: **nessun
  vincolo per Laravel 13**. Porta rotte, middleware e tenancy propri. Scartato per la prima ragione e per la duplicazione.
- **`aacotroneo/laravel-saml2`**: ultima release 2019, ultimo push 2022. Scartato.
- **Broker davanti all'IdP del gestore** (Auth0, gia' presente come driver, o Keycloak): l'IdP SAML del gestore e' federato dal broker, che ci
  parla in OIDC. Nessun pacchetto nuovo. Costo e contratto del broker non sono una decisione del repo.
- **Installarlo subito, spento**: scartata, vedi i driver.

## Decision Outcome

Chosen option: "`socialiteproviders/saml2`, installato solo su richiesta scritta di un gestore", because e' l'unico candidato verificato
compatibile con lo stack (Socialite + Laravel 13), mantenuto, e che riusa il percorso di callback esistente senza rotte parallele.

Condizioni per installarlo (tutte): (1) un gestore lo chiede per iscritto, con l'URL dei metadati del suo IdP; (2) si legge il PHP di
produzione: `^8.4` consente `^4.13`, `^8.3` consente `~4.10.0`; (3) c'e' un IdP di prova per eseguire la prova di rifiuto; (4) se l'IdP del
gestore e' federabile da un broker che l'offerente gia' usa, si propone prima quello, perche' non aggiunge codice.

Comportamento a prova di errore, da rispettare quando lo si installa:

- `saml2` entra in `config/social-providers.php` con `'active' => false` e in `routes/socialite.php` e nelle pagine di ritorno dei temi insieme
  (il test `OauthProviderSetAlignmentTest` tiene i due elenchi uguali).
- «Configurato» per SAML non e' `client_id`/`client_secret`/`redirect`: sono i metadati dell'IdP. Oggi `GetMissingProviderSettingsAction`
  pretende quei tre valori per qualunque provider, quindi `ValidateProviderAction` lancerebbe `ProviderNotConfigured` per `saml2`: **fail-closed
  per costruzione**, e va adeguata (metadati al posto dei tre valori, solo per `saml2`) nello stesso rilascio dell'installazione, non prima.
- Si usano **i metadati dell'IdP da URL** (consigliato dal pacchetto, perche' la rotazione del certificato non interrompe il servizio),
  con `entityid` esplicito se i metadati hanno piu' descrittori. Mai un certificato incollato nel codice.
- Un'asserzione con firma non valida **non crea ne' accede nessun utente**: l'eccezione e' registrata e l'utente torna al login. La prova di
  questo comportamento si scrive ed esegue con l'IdP di prova **prima** di accendere il provider: non e' stata eseguita, il pacchetto non e'
  installato.
- Dopo l'asserzione l'utente attraversa lo stesso `ProcessCallbackAction` degli altri provider: allowlist dei domini, mappa dei ruoli,
  `registration`, `sso_require_single_tenant` e **secondo fattore locale** valgono senza eccezioni. Il callback non segna mai la sessione come
  gia' verificata (guardia: `SsoCallbackNeverSkipsLocalMfaTest`).
- Se l'IdP usa il binding POST, serve una rotta POST dedicata fuori dal CSRF del gruppo `web`, **solo** per il percorso di ritorno SAML; non si
  allenta il CSRF altrove.

Fino ad allora SAML e' dichiarato in offerta come **adeguabilita'**, non come funzione attiva, e il codice non lo contiene.

### Consequences

- Good, because la superficie di attacco resta quella di oggi finche' nessuno chiede SAML, e la prima richiesta ha una risposta gia' decisa.
- Good, because il gestore con un IdP federabile non aspetta un rilascio.
- Bad, because la prima richiesta SAML richiede un rilascio (installazione, lock, prova con un IdP) e il PHP di produzione deve essere noto.
- Neutral, because il versionamento dei pacchetti qui sopra e' una fotografia del 2026-12-15 e va riletto al momento dell'installazione.

### Confirmation

Guardie esistenti: `OauthProviderSetAlignmentTest` (i provider ammessi sono esattamente `auth0|github|google|microsoft`, quindi `saml2` non
si offre senza passare da qui) e, nuova, `SsoCallbackNeverSkipsLocalMfaTest` (il callback non salta il secondo fattore). Test scritti, non
eseguiti (nessun Pest); la logica e' stata riprodotta fuori da Pest.
Non verificato: il pacchetto non e' stato installato ne' eseguito; il PHP di produzione; il comportamento a firma non valida; qualunque IdP.
Dato esterno mancante: la richiesta scritta di un gestore e i suoi metadati.


---

## Fonte: `docs/adr/README.md`

---
title: "ADR — modulo User"
type: index
module: User
tags: [adr, decisioni, user, autenticazione]
created: 2026-11-18
updated: 2026-12-08
owner: User
qmd: "User ADR architecture decision record MADR formato decisioni identità ruoli conferma copertura"
---

# ADR del modulo User

Il **perché** delle scelte di autenticazione e identità: come si riconosce un utente che entra con SPID/CIE, dove si blocca un account cancellato, come si frenano i moduli aperti agli anonimi, perché l'audit degli accessi non può rompere il login, chi possiede la pagina di login del front office e chi possiede identità, ruoli e team. Una decisione per file, con le alternative scartate.

Leggili prima di toccare `app/Actions/Auth/*`, i widget di login/registrazione o il provider utenti, e prima di «semplificare» un controllo che sembra ridondante. Cosa promettono le singole Action: [contratti](contracts-01.md).

## Metodo

Un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Non è un diario né una spiegazione retroattiva. Una modifica sostanziale crea un nuovo ADR e segna il vecchio `superseded` (con `superseded_by`).
Il nome del file è `NNNN-argomento-in-kebab-case.md`, senza date (la data sta nella frontmatter): lo impone `Modules/Xot/tests/Unit/Docs/AdrFilenamesAreNumberedTest.php`. Intestazioni in italiano, imposte da `PackagesHaveContractsAndAdrTest.php`.
Regola canonica: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md); standard condivisi: [Xot ADR](../../../Xot/docs/adr/README.md); il formato e' descritto nella sezione «Formato» qui sotto (il modulo non ha un `0000-template.md` locale).

## Formato

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
issues: []
---
```

Frontmatter completo: `title`, `type: decision`, `status` (`proposed`, `accepted`, `superseded`, `deprecated`), `superseded_by` se superato, `created`, `updated`, `module`, `decision-makers`, `issues`. Sezioni `##` in italiano, in quest'ordine (il test dei pacchetti le richiede tutte per ogni file `type: decision`):

1. `Contesto`: fatti, vincoli e la domanda.
2. `Driver della decisione`: vincoli, rischi e obiettivi che pesano sulla scelta.
3. `Alternative scartate`: ogni alternativa seria con il motivo.
4. `Decisione`: cosa si fa e dove sta nel codice.
5. `Conseguenze`: pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.
6. `Conferma`: come si controlla che il codice rispetti la decisione (test con percorso che esiste, comando eseguibile da `laravel/`, o regola di revisione). Se non c'è un controllo automatico lo dice: «Nessuna conferma automatica oggi; proposta: …». La presenza dell'ADR non prova l'implementazione.

Se il codice di oggi contraddice l'ADR si aggiunge `## Stato attuale` con ciò che il codice fa davvero (file e riga); la storia non si riscrive. Una eventuale sezione `## Verifica` elenca solo comandi e test che esistono davvero (i path `Modules/...php` citati devono esistere).

## Decisioni

| ADR | Stato | Decisione in una riga | Conferma |
|---|---|---|---|
| [0001](decisions-01.md) | accepted | Registrazione e recupero password contano ogni invio per IP ed email, prima di validare; chiavi hashate. | test con group `USER-AUTH-THROTTLE-INV-1..4`; l'ordine nei widget è solo revisione |
| [0002](decisions-01.md) | accepted | Il registro degli accessi sta sulla connessione `user`; tabella o connessione assenti sono un warning, mai un 500. | test source-level, group `USER-AUTHLOG-INV-1`, `-3`; il runtime non è provato |
| [0003](decisions-01.md) | superseded da 0004 | L'account cancellato si blocca nel provider utenti, non con `SoftDeletes` (duplicato di 0004). | rinvio a 0004 |
| [0004](decisions-01.md) | accepted | Filtro `deleted_at IS NULL` in un `EloquentUserProvider` dedicato; revoca di token e remember token alla cancellazione. | test con group `USER-PROVIDER-INV-1..4`, `USER-REVOKE-INV-1..3` (database di test) |
| [0005](decisions-01.md) | accepted | L'utente SPID/CIE si riconosce dal codice fiscale; l'email solo se verificata; segnaposto `@noemail.local`. | test con group `USER-SPID-UPSERT-INV-1..5` |
| [0006](decisions-01.md) | accepted (contraddetto dal codice) | La logica di login resta nel `LoginWidget`; la resa della pagina segue il tema; il fallback del modulo monta lo stesso widget. | `rg 'wire:submit="authenticate"'` oggi trova 1 occorrenza: fallisce |
| [0007](decisions-01.md) | accepted | User possiede identità, autenticazione, ruoli, permessi e team; gli altri moduli usano policy e contratti User. | revisione; nessun controllo automatico |

Copie con path senza numero (verificato il 2026-12-08: tutte con `status: accepted` nel file; il canonico resta il numerato):

- [auth-submission-throttle-before-validation](decisions-01.md) — 0001.
- [authentication-log-never-breaks-login](decisions-01.md) — 0002.
- [deleted-account-blocked-in-user-provider](decisions-01.md) — è il file di 0003, superata da 0004.
- [digital-identity-upsert-by-fiscal-code](decisions-01.md) — 0005.
- [frontoffice-login-page-ownership](decisions-01.md) — 0006.
- [user-owns-identity-and-roles](decisions-01.md) — 0007.

## Stato di copertura (misurato il 2026-11-26)

- 7 ADR: 6 `accepted`, 1 `superseded` (0003). Tutti hanno le sei sezioni nell'ordine e `created`/`updated`; l'audit dei documenti non riporta gap su `docs/adr`.
- Conferma con un test Pest esistente: 0001, 0002 (source-level), 0004, 0005. Nessuna conferma automatica: 0007; 0006 ha una conferma che oggi **fallisce**.
- ADR con `## Stato attuale` (il codice dice altro o la decisione è duplicata): 0003, 0004, 0005, 0006.

## Decisioni aperte (servono un umano)

- **0003 e 0004** sono la stessa decisione: scelto 0004 come canonico il 2026-11-26 (reversibile); 0003 è `superseded`.
- **0004**: due percorsi di cancellazione dell'account (`Modules/Gdpr` con `deleted_at` e revoca dei token; `DeleteUserAction` con cancellazione fisica, senza revoca): unificare.
- **0005**: l'account trovato per email verificata con un `fiscal_code` diverso viene sovrascritto (`UpsertUserFromDigitalIdentityAction.php:77`): rifiutare il collegamento?
- **0006**: `Modules/User/resources/views/pages/auth/login.blade.php:50` contiene la form Volt che la decisione vieta: togliere la form o scrivere un nuovo ADR sul fallback.
- Senza ADR e da decidere: login OAuth aperto a ogni account del provider di serie (`config/socialite.php:11,14`, allowlist vuota, registrazione abilitata) e aggancio per sola uguaglianza di email in `ProcessCallbackAction.php:54-57`. Entrambe sono scelte sorprendenti con un trade-off reale.

## Decisioni precedenti (formato libero, non ancora ADR)

I file stale `.deprecated.md.old` sono stati eliminati nella bonifica docs del 2026-11-26 (la storia resta in git). Restano in `docs/wiki/decisions/`:

- [contracts-and-lang-backup-archival](decisions-01.md)
- [contracts-and-lang-backup-archival.deprecated](domain-13.md#contracts-and-lang-backup-archival-deprecated-40b63ede45)
- [contracts-and-lang-backup-archival-30](decisions-01.md)
- [archiviazione orfani (ponytail audit)](decisions-01.md)

## Riferimenti

- Standard ADR condiviso: [Xot ADR](../../../Xot/docs/adr/README.md).
- Policy trasversale su dati sacri e test isolati: [0013-dati-sacri-migrazioni-e-test](../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md).
- Stato di ciascun ADR: [index.md](decisions-01.md).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/User** (repository Git `module_user_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](contracts-01.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — Il controllo di un permesso non crea il permesso](decisions-01.md) — accepted
- [Indici di supporto query nella migrazione owner del modello](decisions-01.md) — accepted
- [ADR — SAML: adeguabilita' su richiesta, con socialiteproviders/saml2, non installato finche' un gestore non lo chiede](decisions-01.md) — accepted
- [ADR — Registrazione e recupero password si frenano per IP ed email prima di validare](decisions-01.md) — superseded
- [ADR — Il registro degli accessi sta sulla connessione user e non rompe mai il login](decisions-01.md) — superseded
- [ADR — L'account cancellato si blocca nel provider utenti, non con SoftDeletes](decisions-01.md) — superseded
- [ADR — L'utente SPID/CIE si riconosce dal codice fiscale, poi dall'email verificata](decisions-01.md) — superseded
- [ADR — la pagina login del front office segue il tema](decisions-01.md) — superseded
- [ADR — User possiede identità, ruoli e team](decisions-01.md) — superseded


---

## Fonte: `docs/adr/auth-submission-throttle-before-validation.md`

---
title: "ADR — Registrazione e recupero password si frenano per IP ed email prima di validare"
type: stub
status: superseded
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Actions/Auth/ConsumeAuthSubmissionSlotAction.php
  - ../../app/Enums/AuthThrottleScope.php
  - ../contracts/consume-auth-submission-slot-action.md
superseded_by: ./0001-auth-submission-throttle-before-validation.md
---

Superseded da [0001-auth-submission-throttle-before-validation.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: registrazione e recupero password si frenano per IP ed email prima di validare

## Contesto

- Registrazione e recupero password sono aperti agli anonimi: la prima crea utenti, la seconda manda email (SEC-012).
- Il freno del login (`LoginWidget`) conta solo i tentativi errati: qui non basta, perché anche un invio valido costa
  (insert, query `unique` sull'email, invio di posta).
- Un IP condiviso (un ufficio) non deve bloccarsi subito; chi bersaglia la casella di altri cambia IP.
- Domanda: cosa si conta, quando, e con quali chiavi senza tenere dati personali in cache?

## Decisione

- `ConsumeAuthSubmissionSlotAction::execute(scope, email, ip)` è chiamata **prima** di `form->getState()` in
  `RegisterWidget` e `ForgotPasswordWidget`: ogni invio conta, valido o no.
- Due finestre di `AuthThrottleScope::DECAY_SECONDS` (600 s): per IP (`MAX_PER_IP` = 10) e per email (`maxPerEmail()`:
  5 registrazione, 3 recupero).
- Chiavi `auth-submit:<scope>:<ip|email>:<sha256>`: in cache solo hash.

## Alternative scartate

- Middleware `throttle` sulla rotta: i widget Livewire/Filament non hanno una rotta propria per modulo, e il limite per
  email non si esprime per IP.
- Contare solo gli invii falliti: il bot che registra indirizzi validi non verrebbe mai fermato.
- Chiavi in chiaro: IP ed email resterebbero nello store di cache, fuori da ogni registro dei trattamenti.

## Conseguenze

- Pro: il bot non raggiunge né il database né la posta.
- Contro: un utente vero che sbaglia molte volte aspetta fino a 10 minuti; il messaggio dice quanti secondi.

## Verifica

`Modules/User/tests/Unit/Actions/Auth/ConsumeAuthSubmissionSlotActionTest.php` (groups `USER-AUTH-THROTTLE-INV-1..4`).
Che la chiamata preceda la validazione nei widget: solo revisione di `RegisterWidget::submit()` e `ForgotPasswordWidget`.


---

## Fonte: `docs/adr/authentication-log-never-breaks-login.md`

---
title: "ADR — Il registro degli accessi sta sulla connessione user e non rompe mai il login"
type: stub
status: superseded
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Actions/Auth/RecordAuthenticationLogAction.php
  - ../../app/Models/BaseModel.php
  - ../contracts/record-authentication-log-action.md
superseded_by: ./0002-authentication-log-never-breaks-login.md
---

Superseded da [0002-authentication-log-never-breaks-login.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: il registro degli accessi sta sulla connessione `user` e non rompe mai il login

## Contesto

- `authentication_logs` appartiene agli utenti: i modelli del modulo estendono `Modules/User/app/Models/BaseModel.php`,
  che dichiara `protected $connection = 'user'`, e nelle installazioni con database separato la tabella vive accanto a `users`.
- I listener `LoginListener` e `FailedLoginListener` scrivono il log a ogni tentativo. Un deploy con la connessione
  `user` non configurata o senza la tabella trasformava ogni login in un errore 500.
- Domanda: il registro è più importante dell'accesso?

## Decisione

- `RecordAuthenticationLogAction` controlla prima `IsUserDatabaseConfiguredAction` e `Schema::hasTable()` sulla
  connessione del modello; se manca qualcosa scrive un `Log::warning` e ritorna, senza eccezione.
- Il parametro è `UserContract&HasAuthentications`, mai la classe concreta `BaseUser`: i listener controllano le stesse
  interfacce.

## Alternative scartate

- Lasciare propagare l'eccezione: l'audit fermerebbe l'autenticazione, cioè il servizio.
- Scrivere sulla connessione di default: il log finirebbe lontano dalla tabella `users` a cui si riferisce.

## Conseguenze

- Pro: login sempre disponibile; il problema di configurazione resta visibile nei log.
- Contro: con la tabella mancante gli accessi non sono registrati; serve un monitoraggio dei warning.

## Verifica

`Modules/User/tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php` (source-level, 5 test verdi; groups
`USER-AUTHLOG-INV-1`, `USER-AUTHLOG-INV-3`).


---

## Fonte: `docs/adr/deleted-account-blocked-in-user-provider.md`

---
title: "ADR — L'account cancellato si blocca nel provider utenti, non con SoftDeletes"
type: stub
status: superseded
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Actions/Auth/BuildActiveUserProviderAction.php
  - ../../app/Actions/Auth/RevokeUserAccessAction.php
  - ../stories/account-deletion-and-email-verification.story.md
superseded_by: ./0004-deleted-accounts-are-filtered-by-auth-provider.md
---

Superseded da [0004-deleted-accounts-are-filtered-by-auth-provider.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: l'account cancellato si blocca nel provider utenti, non con SoftDeletes

## Contesto

- La cancellazione dell'account chiesta dall'interessato (`Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php`)
  valorizza solo `users.deleted_at`: la purga è differita e il back office deve ancora vedere quegli utenti.
- `BaseUser` non usa `SoftDeletes` né uno scope globale. Un account cancellato però non deve più entrare: login web,
  Filament, Volt, `POST /api/user/login`, sessioni già aperte, cookie "ricordami", token Passport (SEC-05).
- Domanda: dove mettere un solo filtro che copra tutte le strade d'ingresso senza nascondere l'utente al back office?

## Decisione

- Il filtro sta nel provider: `BuildActiveUserProviderAction` costruisce un `EloquentUserProvider` con `withQuery()` che
  aggiunge `whereNull(deleted_at)`; `UserServiceProvider` lo registra al posto del driver `eloquent`, quindi vale per ogni
  tenant senza toccare i file `auth.php` del tenant.
- Il filtro si applica solo ai modelli `UserContract` che hanno la colonna (`ModelHasColumnAction`): un altro modello
  autenticabile o una tabella legacy senza `deleted_at` non si rompe.
- In più `RevokeUserAccessAction` revoca token e refresh token Passport e ruota il remember token, così il registro dei
  token resta vero anche se `deleted_at` venisse azzerato.

## Alternative scartate

- `SoftDeletes` su `BaseUser`: nasconderebbe l'utente a back office, purga differita e relazioni di tutti i moduli.
- Scope globale: stesso effetto, più difficile da escludere caso per caso.
- Controllo in ogni punto di login: almeno sei punti d'ingresso, basta dimenticarne uno.

## Conseguenze

- Pro: un solo punto, che copre anche sessioni e token già emessi alla richiesta successiva.
- Contro: chi interroga `User::query()` direttamente vede anche gli account cancellati: è voluto, ma va ricordato
  quando si contano gli utenti attivi.

## Verifica

`Modules/User/tests/Feature/Auth/DeletedAccountAccessTest.php`: i due test sul provider (`the users provider ...`) girano
verdi; quelli che creano utenti richiedono un database di test migrato (colonna `state` di `users`).


---

## Fonte: `docs/adr/digital-identity-upsert-by-fiscal-code.md`

---
title: "ADR — L'utente SPID/CIE si riconosce dal codice fiscale, poi dall'email verificata"
type: stub
status: superseded
created: 2026-11-24
updated: 2026-11-24
related:
  - ../../app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php
  - ../../app/Actions/Auth/HasVerifiedIdentityAction.php
  - ../stories/dcp-144-accesso-del-cittadino-con-spid-cie-o-decisione-motivata.story.md
  - ../contracts/upsert-user-from-digital-identity-action.md
superseded_by: ./0005-digital-identity-upsert-by-fiscal-code.md
---

Superseded da [0005-digital-identity-upsert-by-fiscal-code.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# ADR: l'utente SPID/CIE si riconosce dal codice fiscale, poi dall'email verificata

## Contesto

- Le PA che chiedono identificazione informatica usano SPID e CIE (CAD art. 64 c. 2-quater e 3-bis, citati nella story
  `dcp-144`). Il modulo convive con la registrazione email + password: la stessa persona può avere già un account.
- La colonna `users.email` è unica. Un IdP SPID non sempre restituisce l'email, e CIE spesso non la verifica.
- Il codice fiscale arriva in formati diversi: SPID `TINIT-RSSMRA80A01H501U`, CIE senza prefisso.
- Domanda: con quale chiave si ritrova l'utente al secondo accesso, senza duplicati e senza consegnare l'account di altri?

## Decisione

`Modules/User/app/Actions/Auth/UpsertUserFromDigitalIdentityAction.php`:
- chiave primaria di riconoscimento = codice fiscale normalizzato (`normalizeFiscalCode()`: maiuscolo, senza `TINIT-`,
  `^[A-Z0-9]{11,16}$`, altrimenti eccezione);
- se il CF non c'è, si collega un account esistente **solo** tramite email che l'IdP dichiara verificata;
- senza email verificata il nuovo utente riceve `<metodo>.<cf>@noemail.local` con `email_verified_at` null;
- metodi ammessi solo `HasVerifiedIdentityAction::TRUSTED_IDENTITY_METHODS` (`spid`, `cie`).

## Alternative scartate

- Riconoscere per email (anche non verificata): chiunque presenti un'email altrui all'IdP prenderebbe quell'account.
- Account separato per ogni metodo di accesso: la stessa persona avrebbe due profili e la regola di unicità dell'email
  farebbe fallire l'insert quando l'email coincide.
- Lasciare `email` null per chi non la fornisce: la colonna è unica e non nulla nella migrazione owner `create_users_table`.

## Conseguenze

- Pro: un CF = un utente; chi passa da password a SPID ritrova il proprio account.
- Contro: l'indirizzo `@noemail.local` non riceve posta: le notifiche email a questi utenti non partono finché non
  aggiungono un indirizzo vero.
- Un agente non deve "semplificare" cercando prima per email: invertirebbe la garanzia.

## Verifica

`Modules/User/tests/Feature/Auth/DigitalIdentityUserUpsertTest.php` (6 casi). I casi di validazione girano verdi
(`--group=USER-SPID-UPSERT-INV-1`, `--group=USER-SPID-UPSERT-INV-2`); i 4 casi che scrivono su `users` richiedono un
database di test migrato con le colonne `fiscal_code`, `auth_method`, `identity_provider`.


---

## Fonte: `docs/adr/frontoffice-login-page-ownership.md`

---
title: "ADR — la pagina login del front office segue il tema"
type: stub
status: superseded
created: 2026-11-21
updated: 2026-11-21
issues: []
superseded_by: ./0006-frontoffice-login-page-ownership.md
---

Superseded da [0006-frontoffice-login-page-ownership.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# La pagina login del front office segue il tema

## Contesto

Il modulo User deve fornire autenticazione riusabile, mentre il front office deve mantenere il contratto visuale del tema attivo.
Un fallback Folio del modulo con una form Volt duplicava la logica, nascondeva Google OAuth e poteva ombreggiare la pagina
Sixteen/Design Comuni. La domanda è quale sia il proprietario della resa e quale sia il fallback sicuro.

## Driver della decisione

- Una sola implementazione deve governare schema, throttling, sessione, OAuth e redirect.
- Il tema attivo deve poter possedere markup, accessibilità e stile senza dipendere da Sixteen.
- Un fallback deve restare disponibile senza riattivare pagine Folio concorrenti.

## Decisione

La logica di autenticazione resta nel `Modules\\User\\Filament\\Widgets\\Auth\\LoginWidget`.
La pagina front office usa `pub_theme::components.pages.auth-login` quando il tema la espone; il fallback del modulo monta lo stesso
widget senza ricreare una form o un metodo `authenticate` Volt.

## Alternative scartate

- Mantenere una seconda form Volt nel modulo: duplicava autenticazione, stile e link OAuth.
- Forzare sempre il markup Sixteen nel modulo: impediva ai temi alternativi di possedere il proprio design.
- Rimuovere il fallback: i progetti senza una pagina login del tema avrebbero perso una pagina funzionante.

## Conseguenze

- La grafica Design Comuni e il pulsante Google seguono il componente del tema.
- Il widget User resta la singola fonte per schema, throttling, sessione e redirect.
- Il fallback generico resta volutamente minimale; i temi possono sostituirlo senza modificare il modulo.

## Stato delle viste Folio del modulo

`Modules/User/resources/views/pages/` resta assente intenzionalmente: Folio monta automaticamente quella directory
quando esiste, quindi ripopolarla con vecchi scaffold riattiverebbe pagine concorrenti e potrebbe ombreggiare il tema.
I template storici sono conservati in `resources/views/pages_old/` come riferimento e futuri stub per popolare template
vergini; non sono sorgenti runtime e non devono essere usati come prova che una rotta sia attiva.

Quando uno stub diventerà una pagina reale, la sua proprietà runtime dovrà essere decisa esplicitamente (tema o modulo),
documentata in un ADR/storia del proprietario e verificata con il mount Folio effettivo.

## Conferma

- `Modules/User/tests/Feature/Socialite/OauthLocalizedLoginFlowTest.php` verifica il link Google localizzato.
- La pagina non deve contenere una form Volt con `wire:submit="authenticate"`; il metodo pubblico appartiene al widget.

## Verifica

- `Modules/User/tests/Feature/Socialite/OauthLocalizedLoginFlowTest.php`: link Google localizzato nella pagina di login.
- `Modules/User/app/Filament/Widgets/Auth/LoginWidget.php`: unico proprietario di schema, throttling, sessione e redirect.
- `Modules/User/tests/Unit/NoCmsPhantomFolioImportsTest.php`: pretende `resources/views/pages` assente e `pages_old`
  presente. Al 2026-11-24 la cartella `resources/views/pages` esiste nel modulo (con `auth/login.blade.php`, che contiene
  `wire:submit="authenticate"`): lo stato del codice contraddice la sezione «Stato delle viste Folio del modulo» e la
  seconda voce di Conferma. Decisione aperta, da riallineare nel codice o con un nuovo ADR.
- Controllo manuale: `rg 'wire:submit="authenticate"' laravel/Modules/User/resources` non deve trovare nulla.


---

## Fonte: `docs/adr/index.md`

---
title: "Indice degli ADR — User"
type: index
module: User
status: active
updated: 2026-11-27
---

# Indice degli ADR — User

| ADR | Stato | Perché | Conferma |
|---|---|---|---|
| [0001-auth-submission-throttle-before-validation](decisions-01.md) | accepted | Registrazione e recupero password contano ogni invio per IP ed email, prima di validare; chiavi hashate. | Sì: `--group=USER-AUTH-THROTTLE-INV-1..4`; l'ordine nei widget è solo revisione |
| [0002-authentication-log-never-breaks-login](decisions-01.md) | accepted | Il registro degli accessi sta sulla connessione `user`; tabella o connessione assenti sono un warning, mai un 500. | Parziale: test source-level, group `USER-AUTHLOG-INV-1`, `-3`; il runtime non è provato |
| [0003-deleted-account-blocked-in-user-provider](decisions-01.md) | superseded da 0004 | Stessa decisione di 0004 (duplicato storico). | Rinvia a 0004 |
| [0004-deleted-accounts-are-filtered-by-auth-provider](decisions-01.md) | accepted | Filtro `deleted_at IS NULL` in un `EloquentUserProvider` dedicato; revoca di token e remember token alla cancellazione. | Sì: `--group=USER-PROVIDER-INV-1..4`, `USER-REVOKE-INV-1..3` (database di test) |
| [0005-digital-identity-upsert-by-fiscal-code](decisions-01.md) | accepted | L'utente SPID/CIE si riconosce dal codice fiscale; l'email solo se verificata; segnaposto `@noemail.local`. | Sì: `--group=USER-SPID-UPSERT-INV-1..5` |
| [0006-frontoffice-login-page-ownership](decisions-01.md) | accepted (contraddetto dal codice) | La logica di login resta nel `LoginWidget`; la resa della pagina segue il tema; il fallback del modulo monta lo stesso widget. | `rg 'wire:submit="authenticate"'` oggi trova 1 occorrenza: fallisce |
| [0007-user-owns-identity-and-roles](decisions-01.md) | accepted | User possiede identità, autenticazione, ruoli, permessi e team; gli altri moduli usano policy e contratti User. | Revisione; nessun controllo automatico |
| [0008-catalogo-permessi-dichiarato-non-autocreato](decisions-01.md) | accepted | Il controllo di un permesso non lo crea: nega, scrive un avviso; la creazione storica e' dietro `permission.auto_create_missing`. | Test scritti (`HasSpatiePermissionAutoCreateTest`), non eseguiti |
| [0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve](decisions-01.md) | accepted | SAML solo su richiesta scritta di un gestore, con `socialiteproviders/saml2`; fino ad allora non installato, fail-closed per costruzione; il callback non salta il secondo fattore. | Parziale: `SsoCallbackNeverSkipsLocalMfaTest`, `OauthProviderSetAlignmentTest` (scritti, non eseguiti); pacchetto mai installato |

Formato e regole: [README](decisions-01.md).


---

## Fonte: `docs/adr/user-owns-identity-and-roles.md`

---
title: "ADR — User possiede identità, ruoli e team"
type: stub
status: superseded
module: User
updated: 2026-11-24
superseded_by: ./0007-user-owns-identity-and-roles.md
---

Superseded da [0007-user-owns-identity-and-roles.md](decisions-01.md): questa copia senza numero resta solo per i vecchi collegamenti (Xot ADR README, «Duplicati e superseded»).

# User possiede identità, ruoli e team

## Contesto

Autenticazione, ruoli globali e membership di team sono usati da tutti i moduli ma devono avere un solo owner.

## Driver della decisione

- Evitare controlli identità e permessi duplicati nei temi e nei domini.

## Decisione

User possiede identità, autenticazione, ruoli, permessi e team; i moduli chiamanti usano policy e contratti User.

## Alternative scartate

- Implementare ruoli direttamente in ogni modulo.
- Confondere appartenenza a un team con privilegio super-admin.

## Conseguenze

Le autorizzazioni restano centralizzate e verificabili; ogni dominio deve dichiarare policy e perimetro della risorsa.

## Conferma

Verificare UserContract, BaseUserPolicy, Role, team membership e test di autenticazione.

## Verifica

- Contratto e policy base nel modulo owner: `Modules/User/app/Contracts/UserContract.php`,
  `Modules/User/app/Models/Policies/BaseUserPolicy.php`, `Modules/User/app/Models/Role.php`,
  `Modules/User/app/Models/TeamUser.php`.
- Uso da parte degli altri moduli: `rg -l 'BaseUserPolicy|UserContract' laravel/Modules/*/app` (ad esempio le policy di Cms).
- Test: `Modules/User/tests/Feature/UserAuthenticationTest.php` e `Modules/User/tests/Feature/TeamManagementTest.php`.
- Non esiste un test che impedisca a un altro modulo di definire ruoli propri o di equiparare un team al super-admin:
  resta revisione del codice.


---

## Fonte: `docs/wiki/decisions/contracts-and-lang-backup-archival-30.md`

---
title: "Archiviazione Contracts orfani e backup lang (ponytail audit)"
type: decision
tags: [user, ponytail, contracts, lang, archive, audit]
created: 2026-06-30
updated: 2026-06-30
qmd: "User module Contracts ModelContract PassportHasApiTokensContract lang backup archive ponytail audit"
related:
  - ../../00-INDEX.md
---

# Archiviazione Contracts orfani e backup lang (ponytail audit)

## Contesto

L'audit ponytail (`docs/audit/ponytail-audit.md`) segnalava in `Modules/User/`:
1. `app/Contracts/`: 7 file contratto senza implementatori nel repo.
2. `lang/`: 281 file `*.backup_*` ridondanti (backup di traduzioni già storicizzate in git).

Regola d'oro applicata: nessun contratto è stato rimosso senza prima tracciare TUTTI i
chiamanti/implementatori con `rg` sull'intero repository (non solo `Modules/User`).

## Cosa è stato verificato (contratti)

| Contratto | Implementatori/usi reali | Esito |
|---|---|---|
| `HasAuthentications` | `BaseUser implements HasAuthentications` | **Mantenuto** |
| `HasShieldPermissions` | usato dinamicamente in `Modules/User/app/Support/Utils.php` via `class_implements($resourceClass)` | **Mantenuto** |
| `TeamContract` | `BaseTeam implements TeamContract`, ~100 riferimenti repo-wide | **Mantenuto** |
| `TenantContract` | `BaseTenant implements TenantContract` | **Mantenuto** |
| `UserContract` | alias tipizzato verso `Modules\Xot\Contracts\UserContract` (SSoT), ~900 riferimenti | **Mantenuto** |
| `ModelContract` | interfaccia vuota, dichiarata "deprecata" nel proprio docblock; zero `implements` e zero riferimenti a `Modules\User\Contracts\ModelContract` nel repo (i due `implements ModelContract` trovati nei test Xot usano la versione `Modules\Xot\Contracts\ModelContract`, non quella di User) | **Archiviato** → `ModelContract.php.bak` |
| `PassportHasApiTokensContract` | duplicato quasi identico di `Modules\Xot\Contracts\PassportHasApiTokensContract` (la versione canonica, citata nella documentazione storica di risoluzione PHPStan livello 10). Zero `implements` e zero import della versione `Modules\User\Contracts\PassportHasApiTokensContract` nel repo | **Archiviato** → `PassportHasApiTokensContract.php.bak` |

In più è stato trovato un file orfano non conteggiato tra i 7 contratti perché privo di
estensione `.php` (quindi mai autoloaded): `app/Contracts/UserContract.php.to_xot`
(117 righe, bozza di migrazione verso Xot mai completata, zero riferimenti nel codice).
Archiviato anch'esso → `UserContract.php.to_xot.bak`.

Tutti gli archivi sono stati fatti con `git mv` (rename tracciato, reversibile via
`git restore --staged` / `git mv` inverso), **mai** `git rm`.

## Cosa è stato verificato e corretto (backup lang)

I 281 file `lang/**/*.backup_*` erano già stati rimossi da git in un commit precedente
(`4901f3525`) e fisicamente spostati in `Modules/User/lang/archive.bak/` (cartella
ignorata da git tramite la regola `*.bak` presente in tutti i `.gitignore` di modulo).

**Difetto riscontrato durante questa sessione**: lo spostamento in `archive.bak/`
aveva appiattito la struttura per-locale (`lang/{locale}/{file}.backup_{timestamp}`)
in un'unica cartella piatta, causando collisioni di nome tra locale diverse con lo
stesso nome file e timestamp (es. `filament-shield.php.backup_20260216_092227`
esisteva in 4 locale diverse) → solo 194 dei 281 file erano sopravvissuti in
`archive.bak/`, gli altri 87 erano stati sovrascritti silenziosamente. Per recuperarli
senza perdite sono stati ripristinati dalla history git
(`git show 4901f3525~1:<path>`) in una struttura per-locale temporanea, confermando
tutti e 281 i file recuperabili.

**Stato finale (convergenza con lavoro parallelo su questo stesso modulo)**: nel
frattempo un altro agente ha applicato la convenzione canonica del progetto —
niente cartelle `archive.bak/`/`Legacy`/`Old` sotto `lang/` (anti-pattern, vedi
`docs/wiki/concepts/no-legacy-folders-code.md`) — spostando i 281 backup **in-place**
come `lang/{locale}/nome.php.bak` (stesso path del file attivo, solo suffisso `.bak`).
Questa è la struttura finale attualmente sul disco; vedi dettagli e comando di verifica
in
[`wiki/concepts/lang-backup-in-place.md`](domain-09.md#lang-backup-in-place-cf17d0580e).
Nessuna perdita di dati: tutti e 281 i file sono presenti come `*.php.bak` per locale.

Verificato con `rg` che nessun file PHP del repo referenzia path `*.backup_*` o
cartelle `archive.bak`.

## Esito quality gate

- **PHPStan** (`Modules/User`, livello da `phpstan.neon`): nessun errore.
- **PHPMD** (`Modules/User`, ruleset modulo): zero violazioni nella directory
  `app/Contracts/` (sia prima che dopo, dato che i file rinominati `.bak` non sono più
  scansionati in quanto privi di estensione `.php`). Il modulo intero ha violazioni
  pre-esistenti non correlate a questo intervento (debito tecnico fuori scope).
- **PHPInsights**: bloccato da un problema ambientale pre-esistente
  ("composer.lock not found" durante il check di sicurezza, nonostante il file esista),
  aggravato da spazio disco quasi esaurito sulla VM (partizione root al 100%,
  pochi MB liberi e fluttuanti). Non eseguibile in modo affidabile in questa sessione.
- **Pest** (`Modules/User/tests`): 1013/1015 test falliti per causa ambientale
  pre-esistente e non correlata: manca il file
  `database/predict_user_test.sqlite` (esistono solo `database.sqlite`,
  `database_test.sqlite`, `predict_user.sqlite`). Nessun fallimento menziona
  `ModelContract`, `PassportHasApiTokensContract` o `UserContract.php.to_xot`.

## Blocchi ambientali (non correlati al codice)

1. Spazio disco quasi esaurito sulla partizione root (`/`, 460G al 100%, pochi MB
   liberi, fluttuanti) — ha causato fallimenti intermittenti di comandi con output
   ampio durante questa sessione.
2. Manca `database/predict_user_test.sqlite` per i test Pest del modulo User.
3. PHPInsights non trova `composer.lock` nonostante sia presente in `laravel/`.

Questi tre punti sono pre-esistenti all'intervento e vanno segnalati/risolti a livello
di infrastruttura, non di codice del modulo User.


---

## Fonte: `docs/wiki/decisions/contracts-and-lang-backup-archival-archiviazione-orfani-ponytail-audit.md`

---
title: "Archiviazione Contracts orfani e backup lang (ponytail audit)"
type: decision
tags: [user, ponytail, contracts, lang, archive, audit]
created: 2026-06-30
updated: 2026-06-30
qmd: "User module Contracts ModelContract PassportHasApiTokensContract lang backup archive ponytail audit"
related:
  - ../../00-index.md
---

# Archiviazione Contracts orfani e backup lang (ponytail audit)

## Contesto

L'audit ponytail (`docs/audit/ponytail-audit.md`) segnalava in `Modules/User/`:
1. `app/Contracts/`: 7 file contratto senza implementatori nel repo.
2. `lang/`: 281 file `*.backup_*` ridondanti (backup di traduzioni già storicizzate in git).

Regola d'oro applicata: nessun contratto è stato rimosso senza prima tracciare TUTTI i
chiamanti/implementatori con `rg` sull'intero repository (non solo `Modules/User`).

## Cosa è stato verificato (contratti)

| Contratto | Implementatori/usi reali | Esito |
|---|---|---|
| `HasAuthentications` | `BaseUser implements HasAuthentications` | **Mantenuto** |
| `HasShieldPermissions` | usato dinamicamente in `Modules/User/app/Support/Utils.php` via `class_implements($resourceClass)` | **Mantenuto** |
| `TeamContract` | `BaseTeam implements TeamContract`, ~100 riferimenti repo-wide | **Mantenuto** |
| `TenantContract` | `BaseTenant implements TenantContract` | **Mantenuto** |
| `UserContract` | alias tipizzato verso `Modules\Xot\Contracts\UserContract` (SSoT), ~900 riferimenti | **Mantenuto** |
| `ModelContract` | interfaccia vuota, dichiarata "deprecata" nel proprio docblock; zero `implements` e zero riferimenti a `Modules\User\Contracts\ModelContract` nel repo (i due `implements ModelContract` trovati nei test Xot usano la versione `Modules\Xot\Contracts\ModelContract`, non quella di User) | **Archiviato** → `ModelContract.php.bak` |
| `PassportHasApiTokensContract` | duplicato quasi identico di `Modules\Xot\Contracts\PassportHasApiTokensContract` (la versione canonica, citata nella documentazione storica di risoluzione PHPStan livello 10). Zero `implements` e zero import della versione `Modules\User\Contracts\PassportHasApiTokensContract` nel repo | **Archiviato** → `PassportHasApiTokensContract.php.bak` |

In più è stato trovato un file orfano non conteggiato tra i 7 contratti perché privo di
estensione `.php` (quindi mai autoloaded): `app/Contracts/UserContract.php.to_xot`
(117 righe, bozza di migrazione verso Xot mai completata, zero riferimenti nel codice).
Archiviato anch'esso → `UserContract.php.to_xot.bak`.

Tutti gli archivi sono stati fatti con `git mv` (rename tracciato, reversibile via
`git restore --staged` / `git mv` inverso), **mai** `git rm`.

## Cosa è stato verificato e corretto (backup lang)

I 281 file `lang/**/*.backup_*` erano già stati rimossi da git in un commit precedente
(`4901f3525`) e fisicamente spostati in `Modules/User/lang/archive.bak/` (cartella
ignorata da git tramite la regola `*.bak` presente in tutti i `.gitignore` di modulo).

**Difetto riscontrato durante questa sessione**: lo spostamento in `archive.bak/`
aveva appiattito la struttura per-locale (`lang/{locale}/{file}.backup_{timestamp}`)
in un'unica cartella piatta, causando collisioni di nome tra locale diverse con lo
stesso nome file e timestamp (es. `filament-shield.php.backup_20260216_092227`
esisteva in 4 locale diverse) → solo 194 dei 281 file erano sopravvissuti in
`archive.bak/`, gli altri 87 erano stati sovrascritti silenziosamente. Per recuperarli
senza perdite sono stati ripristinati dalla history git
(`git show 4901f3525~1:<path>`) in una struttura per-locale temporanea, confermando
tutti e 281 i file recuperabili.

**Stato finale (convergenza con lavoro parallelo su questo stesso modulo)**: nel
frattempo un altro agente ha applicato la convenzione canonica del progetto —
niente cartelle `archive.bak/`/`Legacy`/`Old` sotto `lang/` (anti-pattern, vedi
`docs/wiki/concepts/no-legacy-folders-code.md`) — spostando i 281 backup **in-place**
come `lang/{locale}/nome.php.bak` (stesso path del file attivo, solo suffisso `.bak`).
Questa è la struttura finale attualmente sul disco; vedi dettagli e comando di verifica
in
[`wiki/concepts/lang-backup-in-place.md`](domain-09.md#lang-backup-in-place-cf17d0580e).
Nessuna perdita di dati: tutti e 281 i file sono presenti come `*.php.bak` per locale.

Verificato con `rg` che nessun file PHP del repo referenzia path `*.backup_*` o
cartelle `archive.bak`.

## Esito quality gate

- **PHPStan** (`Modules/User`, livello da `phpstan.neon`): nessun errore.
- **PHPMD** (`Modules/User`, ruleset modulo): zero violazioni nella directory
  `app/Contracts/` (sia prima che dopo, dato che i file rinominati `.bak` non sono più
  scansionati in quanto privi di estensione `.php`). Il modulo intero ha violazioni
  pre-esistenti non correlate a questo intervento (debito tecnico fuori scope).
- **PHPInsights**: bloccato da un problema ambientale pre-esistente
  ("composer.lock not found" durante il check di sicurezza, nonostante il file esista),
  aggravato da spazio disco quasi esaurito sulla VM (partizione root al 100%,
  pochi MB liberi e fluttuanti). Non eseguibile in modo affidabile in questa sessione.
- **Pest** (`Modules/User/tests`): 1013/1015 test falliti per causa ambientale
  pre-esistente e non correlata: manca il file
  `database/predict_user_test.sqlite` (esistono solo `database.sqlite`,
  `database_test.sqlite`, `predict_user.sqlite`). Nessun fallimento menziona
  `ModelContract`, `PassportHasApiTokensContract` o `UserContract.php.to_xot`.

## Blocchi ambientali (non correlati al codice)

1. Spazio disco quasi esaurito sulla partizione root (`/`, 460G al 100%, pochi MB
   liberi, fluttuanti) — ha causato fallimenti intermittenti di comandi con output
   ampio durante questa sessione.
2. Manca `database/predict_user_test.sqlite` per i test Pest del modulo User.
3. PHPInsights non trova `composer.lock` nonostante sia presente in `laravel/`.

Questi tre punti sono pre-esistenti all'intervento e vanno segnalati/risolti a livello
di infrastruttura, non di codice del modulo User.


---

## Fonte: `docs/wiki/decisions/contracts-and-lang-backup-archival.md`

---
title: "contracts-and-lang-backup-archival-2026-06-30"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-07-14
qmd: "contracts-and-lang-backup-archival-2026-06-30 deprecated"
status: deprecated
related:
---

> Questo file è stato rinominato in [contracts-and-lang-backup-archival.md](decisions-01.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.


---

<!-- Contenuto unito da contracts-and-lang-backup-archival-.md (rimozione date dai nomi file, issue #64) -->

<!-- recovery from broken basename `contracts-and-lang-backup-archival-.md` after docs-guardian mass rename -->

Stub: il contenuto utile resta nei path datati ripristinati da HEAD. Questo file evita nomi `*-.md`.



---

<!-- Contenuto unito da contracts-and-lang-backup-archival-30.md (rimozione date dai nomi file, issue #64) -->

# Archiviazione Contracts orfani e backup lang (ponytail audit)

## Contesto

L'audit ponytail (`docs/audit/ponytail-audit.md`) segnalava in `Modules/User/`:
1. `app/Contracts/`: 7 file contratto senza implementatori nel repo.
2. `lang/`: 281 file `*.backup_*` ridondanti (backup di traduzioni già storicizzate in git).

Regola d'oro applicata: nessun contratto è stato rimosso senza prima tracciare TUTTI i
chiamanti/implementatori con `rg` sull'intero repository (non solo `Modules/User`).

## Cosa è stato verificato (contratti)

| Contratto | Implementatori/usi reali | Esito |
|---|---|---|
| `HasAuthentications` | `BaseUser implements HasAuthentications` | **Mantenuto** |
| `HasShieldPermissions` | usato dinamicamente in `Modules/User/app/Support/Utils.php` via `class_implements($resourceClass)` | **Mantenuto** |
| `TeamContract` | `BaseTeam implements TeamContract`, ~100 riferimenti repo-wide | **Mantenuto** |
| `TenantContract` | `BaseTenant implements TenantContract` | **Mantenuto** |
| `UserContract` | alias tipizzato verso `Modules\Xot\Contracts\UserContract` (SSoT), ~900 riferimenti | **Mantenuto** |
| `ModelContract` | interfaccia vuota, dichiarata "deprecata" nel proprio docblock; zero `implements` e zero riferimenti a `Modules\User\Contracts\ModelContract` nel repo (i due `implements ModelContract` trovati nei test Xot usano la versione `Modules\Xot\Contracts\ModelContract`, non quella di User) | **Archiviato** → `ModelContract.php.bak` |
| `PassportHasApiTokensContract` | duplicato quasi identico di `Modules\Xot\Contracts\PassportHasApiTokensContract` (la versione canonica, citata nella documentazione storica di risoluzione PHPStan livello 10). Zero `implements` e zero import della versione `Modules\User\Contracts\PassportHasApiTokensContract` nel repo | **Archiviato** → `PassportHasApiTokensContract.php.bak` |

In più è stato trovato un file orfano non conteggiato tra i 7 contratti perché privo di
estensione `.php` (quindi mai autoloaded): `app/Contracts/UserContract.php.to_xot`
(117 righe, bozza di migrazione verso Xot mai completata, zero riferimenti nel codice).
Archiviato anch'esso → `UserContract.php.to_xot.bak`.

Tutti gli archivi sono stati fatti con `git mv` (rename tracciato, reversibile via
`git restore --staged` / `git mv` inverso), **mai** `git rm`.

## Cosa è stato verificato e corretto (backup lang)

I 281 file `lang/**/*.backup_*` erano già stati rimossi da git in un commit precedente
(`4901f3525`) e fisicamente spostati in `Modules/User/lang/archive.bak/` (cartella
ignorata da git tramite la regola `*.bak` presente in tutti i `.gitignore` di modulo).

**Difetto riscontrato durante questa sessione**: lo spostamento in `archive.bak/`
aveva appiattito la struttura per-locale (`lang/{locale}/{file}.backup_{timestamp}`)
in un'unica cartella piatta, causando collisioni di nome tra locale diverse con lo
stesso nome file e timestamp (es. `filament-shield.php.backup_20260216_092227`
esisteva in 4 locale diverse) → solo 194 dei 281 file erano sopravvissuti in
`archive.bak/`, gli altri 87 erano stati sovrascritti silenziosamente. Per recuperarli
senza perdite sono stati ripristinati dalla history git
(`git show 4901f3525~1:<path>`) in una struttura per-locale temporanea, confermando
tutti e 281 i file recuperabili.

**Stato finale (convergenza con lavoro parallelo su questo stesso modulo)**: nel
frattempo un altro agente ha applicato la convenzione canonica del progetto —
niente cartelle `archive.bak/`/`Legacy`/`Old` sotto `lang/` (anti-pattern, vedi
`docs/wiki/concepts/no-legacy-folders-code.md`) — spostando i 281 backup **in-place**
come `lang/{locale}/nome.php.bak` (stesso path del file attivo, solo suffisso `.bak`).
Questa è la struttura finale attualmente sul disco; vedi dettagli e comando di verifica
in
[`wiki/concepts/lang-backup-in-place.md`](domain-09.md#lang-backup-in-place-cf17d0580e).
Nessuna perdita di dati: tutti e 281 i file sono presenti come `*.php.bak` per locale.

Verificato con `rg` che nessun file PHP del repo referenzia path `*.backup_*` o
cartelle `archive.bak`.

## Esito quality gate

- **PHPStan** (`Modules/User`, livello da `phpstan.neon`): nessun errore.
- **PHPMD** (`Modules/User`, ruleset modulo): zero violazioni nella directory
  `app/Contracts/` (sia prima che dopo, dato che i file rinominati `.bak` non sono più
  scansionati in quanto privi di estensione `.php`). Il modulo intero ha violazioni
  pre-esistenti non correlate a questo intervento (debito tecnico fuori scope).
- **PHPInsights**: bloccato da un problema ambientale pre-esistente
  ("composer.lock not found" durante il check di sicurezza, nonostante il file esista),
  aggravato da spazio disco quasi esaurito sulla VM (partizione root al 100%,
  pochi MB liberi e fluttuanti). Non eseguibile in modo affidabile in questa sessione.
- **Pest** (`Modules/User/tests`): 1013/1015 test falliti per causa ambientale
  pre-esistente e non correlata: manca il file
  `database/predict_user_test.sqlite` (esistono solo `database.sqlite`,
  `database_test.sqlite`, `predict_user.sqlite`). Nessun fallimento menziona
  `ModelContract`, `PassportHasApiTokensContract` o `UserContract.php.to_xot`.

## Blocchi ambientali (non correlati al codice)

1. Spazio disco quasi esaurito sulla partizione root (`/`, 460G al 100%, pochi MB
   liberi, fluttuanti) — ha causato fallimenti intermittenti di comandi con output
   ampio durante questa sessione.
2. Manca `database/predict_user_test.sqlite` per i test Pest del modulo User.
3. PHPInsights non trova `composer.lock` nonostante sia presente in `laravel/`.

Questi tre punti sono pre-esistenti all'intervento e vanno segnalati/risolti a livello
di infrastruttura, non di codice del modulo User.
