---
title: "Registro accessi e dispositivi — contratti"
type: contract-group
module: User
owner: User
status: accepted
updated: 2026-12-23
qmd: "authentication log registro accessi storico login dispositivo contratto"
---

# Registro accessi e dispositivi

Contratti di comportamento delle Action di questo dominio, uno per sezione, a testo integrale.

## GetLoginHistoryAction

`Modules\User\Actions\Login\GetLoginHistoryAction`

Serie storica degli accessi, bucket per giorno o per mese, letta da `authentication_logs`. Codice: `app/Actions/Login/GetLoginHistoryAction.php:23-113`.

### Input

- `?CarbonImmutable $since`: inizio della serie; se nullo parte dal giorno del primo log (righe 46-55).
- `string $granularity`: `day` o `month` (riga 36).

### Output

- `array{labels: list<string>, data: list<int>}`: un bucket per giorno o mese fino a ora, con zeri dove non ci sono accessi (righe 90-110).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOGIN-HIST-INV-1 | Granularità diverse da `day` e `month` sono rifiutate con `InvalidArgumentException`. Prova nel codice: righe 36-40. Test esistente senza group: `tests/Feature/Actions/GetLoginHistoryActionTest.php` (riferimento alla classe). | — (non dimostrato) |
| LOGIN-HIST-INV-2 | Sono contate tutte le righe con timestamp valorizzato, anche con `login_successful` false. Prova nel codice: righe 61-71, docblock righe 17-19. Test esistente senza group: come sopra. | — (non dimostrato) |
| LOGIN-HIST-INV-3 | I bucket sono continui: ogni giorno o mese tra inizio e ora compare, anche se vuoto. Prova nel codice: righe 90-110. Test esistente senza group: come sopra. | — (non dimostrato) |
| LOGIN-HIST-INV-4 | Oltre 5000 bucket l'Action lancia `InvalidArgumentException` (il messaggio cita solo il giorno, ma il limite vale per entrambe le granularità). Prova nel codice: righe 91-96. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Sola lettura: un `min()` (se `since` manca) e un `pluck()` sul timestamp. Nessuna scrittura.

### Errori

- `InvalidArgumentException` per granularità non valida, configurazione non valida (ereditata da `GetLoginLogQuery`) e serie oltre 5000 bucket.

### Non fa

- Non aggrega in SQL: la scansione è in PHP (commento ponytail righe 59-60).
- Non filtra per esito del login.
- Non usa il fuso di `user.login-monitoring.timezone`: i bucket sono sul timestamp UTC della colonna.

## GetLoginStatsAction

`Modules\User\Actions\Login\GetLoginStatsAction`

Statistiche di accesso per il widget di monitoraggio: totale, oggi, ieri, ultimi 7 e 30 giorni, variazione e trend a 7 giorni. Codice: `app/Actions/Login/GetLoginStatsAction.php:10-126`.

### Input

- Nessuno: legge la config `user.login-monitoring` (modello, colonna, fuso) tramite `GetLoginLogQuery`.

### Output

- `array` con `total`, `today`, `yesterday`, `last_7_days`, `last_30_days`, `previous_7_days`, `change_percentage` (float), `trend` (7 interi), `labels` (7 stringhe `d/m`) (righe 98-125).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| LOGIN-STATS-INV-1 | Ogni conteggio è un numero di righe del modello configurato con colonna non nulla. Prova nel codice: righe 59, 65-68, 99. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-2 | Se entrambi i periodi valgono 0 la variazione è `0.0`; se il periodo precedente è 0 è `100.0`; altrimenti variazione arrotondata a due decimali. Prova nel codice: righe 89-96. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-3 | Le finestre sono calcolate sui giorni locali del fuso configurato e convertite in UTC per il confronto. Prova nel codice: righe 38-52. Test esistente senza group: Test: nessuno. | — (non dimostrato) |
| LOGIN-STATS-INV-4 | Nessuna cache: scelta esplicita per evitare fughe fra tenant (righe 54-58). Prova nel codice: righe 54-58. Test esistente senza group: Test: nessuno. | — (non dimostrato) |

### Effetti collaterali

Sola lettura: 13 query di conteggio (7 per il trend, più last 7, previous 7, totale, oggi, ieri, ultimi 30).

### Errori

- Nessuna gestione esplicita; eccezioni della configurazione (ereditate da `GetLoginLogQuery`) e del database si propagano.

### Non fa

- Non conta gli utenti distinti: il docblock (righe 17-19) dice "each user is counted once", ma il codice conta le righe di `authentication_logs`. Il contratto descrive il codice; la discrepanza va risolta nel docblock o nel codice.

## AuthenticationLogQueryAction

`Modules\User\Actions\Activity\AuthenticationLogQueryAction`

Costruisce la query dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Activity/AuthenticationLogQueryAction.php:24-29`. È l'unica query per-autenticabile sul registro: le due copie con lo stesso corpo sono state tolte perché una restrizione nuova non deve restare indietro su una di esse ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).


### Input

- `Model $authenticatable`: il modello di cui si cercano i log (`execute`, riga 24).

### Output

- `Builder<AuthenticationLog>` non eseguito: filtra `authenticatable_type` = `getMorphClass()` e `authenticatable_id` = `getKey()` (righe 26-28).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| AUTH-LOG-QUERY-INV-1 | Il filtro usa solo morph class e chiave del modello passato; nessun altro vincolo. Prova nel codice: righe 26-28. L'unicità della query è guardata da `ISSUE-178-AUTHLOG-QUERY` (non esegue il builder). | — (non dimostrato) |
| AUTH-LOG-QUERY-INV-2 | Il builder non viene eseguito: la query parte solo al consumo del chiamante. Prova nel codice: riga 26 (nessun `get`/`count`). | — (non dimostrato) |

### Effetti collaterali

Nessuno. Nessuna lettura né scrittura: l'Action restituisce solo il builder.

### Errori

- Nessun errore proprio. Un modello senza `getMorphClass()` o chiave produce un errore del framework.

### Non fa

- Non applica ordinamento, paginazione o `whereNotNull` sul timestamp: li aggiunge il chiamante.
- Non decide chi può vedere il registro: quello resta `ScopeAuthenticationLogsToViewerAction`.
- Non ha copie. `GetAuthenticationLogQueryAction` e `GetAuthenticationLogQueryForAuthenticatableAction` facevano la stessa query e sono state tolte ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).
- La guardia che impedisce di riscriverle e' in
  `tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php`: pretende che la query grezza
  sul registro si costruisca in un posto solo, cosi' la prossima restrizione non ne tocca una
  lasciandone indietro due.

### Sync negli altri progetti (migrazione, #178)

`User` è condiviso (`module_user_fila5`): chi sincronizza il modulo in un
altro progetto deve sapere che le due copie cancellate non esistono più.
La firma è identica (`execute(Model $authenticatable): Builder`), quindi la
migrazione di un eventuale chiamante è un rinomino, senza cambi di logica:

| Classe cancellata | Sostituta |
|---|---|
| `Modules\User\Actions\Auth\GetAuthenticationLogQueryAction` | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` |
| `Modules\User\Actions\Authentication\GetAuthenticationLogQueryForAuthenticatableAction` | `Modules\User\Actions\Activity\AuthenticationLogQueryAction` |

Riverifica 2026-12-16 (secondo giro #178) sulle dieci altre basi presenti
sulla macchina di sviluppo (`base_fixcity_fila5`, `base_laravelpizza_fila5`,
`base_passaparola_fila5`, `base_predict_fila5`, `base_ptvx_fila5`,
`base_restaurant_fila5`, `base_roosko_fila5`, `base_techplanner_fila5`,
`base_trade_fila5`, `base_workorder_fila5`): nessun chiamante delle classi
cancellate fuori da `Modules/User` (cercati `laravel/app`, `config`,
`routes`, `database` e gli altri moduli). In ciascuna restano solo le due
vecchie classi e i due listener interni al modulo
(`LogoutListener`, `OtherDeviceLogoutListener`, 5 riferimenti), e tutte
hanno già `AuthenticationLogQueryAction`.

Conseguenza per il sync: è sicuro se viaggia il modulo intero, perché i
listener aggiornati (già sulla classe rimasta) arrivano insieme alle
cancellazioni. Un sync parziale delle sole cancellazioni romperebbe i
listener: in quel caso rinominare prima i loro `use` come da tabella.
La guardia `Issue178AuthenticationLogQueryGuardTest` (in
`tests/Unit/Actions/Activity/`) fallisce se un riferimento alle classi
cancellate resta in `Modules/*/app` o nell'`app/` ospite: eseguirla dopo
ogni sync.

## GetAuthenticationLogQueryAction

`Modules\User\Actions\Auth\GetAuthenticationLogQueryAction`

Restituisce il query builder dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Auth/GetAuthenticationLogQueryAction.php:15-27`.

### Input

- `Model $authenticatable` (`execute`, riga 22).

### Output

- `Builder<AuthenticationLog>` non eseguito, filtrato su `authenticatable_type` (morph class) e `authenticatable_id` (riga 24-26).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AUTH-LOG-INV-1 | Il filtro è esattamente morph class e chiave del modello; nessun altro vincolo. Prova nel codice: righe 24-26. Test esistente senza group: Test: nessuno (nessun riferimento alla classe in `tests/`). | — (non dimostrato) |

### Effetti collaterali

Nessuno: solo costruzione del builder.

### Errori

- Nessuna eccezione propria.

### Non fa

- Stesso corpo di [authentication-log-query-action](registro-accessi.md) e di [get-authentication-log-query-for-authenticatable-action](registro-accessi.md): duplicazione da rimuovere in un intervento dedicato (non fatto qui).

## GetAuthenticationLogQueryForAuthenticatableAction

`Modules\User\Actions\Authentication\GetAuthenticationLogQueryForAuthenticatableAction`

Restituisce il query builder dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Authentication/GetAuthenticationLogQueryForAuthenticatableAction.php:12-25`.

### Input

- `Model $authenticatable` (`execute`, riga 19).

### Output

- `Builder<AuthenticationLog>` non eseguito, filtrato su morph class e chiave (righe 21-23).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AUTH-LOG-FOR-AUTH-INV-1 | Il filtro è esattamente morph class e chiave del modello. Prova nel codice: righe 21-23. Test esistente senza group: Test: nessuno (nessun riferimento alla classe in `tests/`). | — (non dimostrato) |

### Effetti collaterali

Nessuno.

### Errori

- Nessuna eccezione propria.

### Non fa

- Corpo identico a [authentication-log-query-action](registro-accessi.md) e a [get-authentication-log-query-action](registro-accessi.md): tre copie, da consolidare in un intervento dedicato (non fatto qui).

## GetCurrentDeviceAction

`Modules\User\Actions\GetCurrentDeviceAction`

Trova o crea la riga `Device` del dispositivo che sta facendo la richiesta, e ne aggiorna browser e versione. Codice: `app/Actions/GetCurrentDeviceAction.php:14-92`.

### Input

- `?string $mobileId`: identificativo del dispositivo mobile, se disponibile (`execute`, riga 26).
- Dipendenze iniettate: `Agent` (user agent) e `Device` (modello).

### Output

- `Device` (riga 42 con `mobile_id`, riga 51 senza).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| DEVICE-INV-1 | Con `$mobileId` non null il dispositivo si cerca per `mobile_id`; con stringa vuota (anche `"0"`) lancia `InvalidArgumentException`. Prova nel codice: righe 31-36. Test esistente senza group: `tests/Unit/Actions/GetCurrentDeviceActionTest.php`, `tests/Unit/Actions/User/UserMiscActionsTest.php` (riferimento alla classe). | — (non dimostrato) |
| DEVICE-INV-2 | Senza `$mobileId` il dispositivo si cerca per tutti i dati di `getDeviceInfo()`. Prova nel codice: righe 45-46. Test esistente senza group: come sopra. | — (non dimostrato) |
| DEVICE-INV-3 | Ad ogni chiamata browser, versione e robot sono riscritti sulla riga trovata. Prova nel codice: righe 40, 49, 84-90. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Due scritture per chiamata: `firstOrCreate` (eventuale INSERT) e `update` (UPDATE). Nessuna transazione, nessun evento esplicito.

### Errori

- `InvalidArgumentException` per `mobileId` vuoto.
- Il controllo `RuntimeException` su `null` (righe 37-39, 46-48) non è raggiungibile: `firstOrCreate` non restituisce `null`.

### Non fa

- Non associa il dispositivo all'utente.
- Il ramo senza `mobileId` cerca per tutti i campi: un cambio di versione del browser crea una nuova riga invece di aggiornare la vecchia (conseguenza del criterio di ricerca, da verificare in base ai dati reali).

## RecordAuthenticationLogAction

`Modules\User\Actions\Auth\RecordAuthenticationLogAction`

Regola: `Modules/Xot/docs/rules/action-behavioral-contract.md`. Perché è fatta così: [ADR 0002](../adr/0002-authentication-log-never-breaks-login.md).
Sorgente: `app/Actions/Auth/RecordAuthenticationLogAction.php`. Chiamanti: `app/Listeners/LoginListener.php:75` (accesso riuscito) e
`app/Listeners/FailedLoginListener.php:38` (accesso fallito). Scrive dati personali: IP, user agent, orario dell'accesso.

### Input

- `UserContract&HasAuthentications $user`: l'utente (identità + capacità di avere registri di accesso). Mai la classe concreta `BaseUser`.
- `array $attributes`: `ip_address`, `user_agent`, `login_at`, `login_successful` (bool), `location` (array); passati così come sono a `authentications()->create()`.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| USER-AUTHLOG-INV-1 | Se la tabella `authentication_logs` manca sulla connessione del modello (`user`) scrive un `Log::warning` e ritorna: il login non diventa mai un errore 500 per colpa dell'audit (righe 50-58). | `USER-AUTHLOG-INV-1` (source-level: il test controlla che nel sorgente compaiano `hasTable` e `Log::warning`, non esegue l'Action) |
| USER-AUTHLOG-INV-2 | Se il database utenti non è configurato (`IsUserDatabaseConfiguredAction` falso) scrive un `Log::warning` e ritorna senza toccare il database (righe 40-48). | — (non dimostrato) |
| USER-AUTHLOG-INV-3 | Il parametro è tipizzato `UserContract&HasAuthentications` e non importa `BaseUser`: i listener controllano le stesse interfacce (riga 34). | `USER-AUTHLOG-INV-3` (source-level, come INV-1) |
| USER-AUTHLOG-INV-4 | Con database e tabella presenti la riga è creata sulla relazione `authentications()` dell'utente, sulla connessione `user` (`BaseModel::$connection`, riga 61). | — (non dimostrato) |

Test: `tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php`.
(Il vecchio ID `RECORD-AUTH-INV-*` di una bozza precedente non è mai stato usato in un test: vale `USER-AUTHLOG-INV-*`, già nei test.)

### Effetti collaterali

1. `IsUserDatabaseConfiguredAction`: lettura della configurazione della connessione `user`.
2. `Schema::connection(<connessione>)->hasTable('authentication_logs')`: lettura dello schema.
3. `INSERT INTO authentication_logs` (via `$user->authentications()->create($attributes)`) con gli eventi Eloquent del modello `AuthenticationLog`.
4. In caso di salto: una riga di log applicativo con `connection`, `table`, `user_id` (e `database` se manca la tabella). Nessuna coda, nessuna email.

### Errori

- Nessuna eccezione per configurazione o tabella mancante (INV-1/INV-2): solo `Log::warning`.
- Gli altri errori del database durante l'`INSERT` (colonna mancante, vincolo) risalgono al listener.

### Non fa

- Non decide se l'accesso riesce e non lo blocca mai.
- Non calcola la posizione né legge l'IP: `location`, `ip_address`, `user_agent` arrivano dal listener.
- Non registra il metrico Pulse (lo fa `RecordLoginPulseAction`, chiamato dai listener subito dopo).
- Non ripulisce né ruota i registri vecchi: nessuna retention in questa Action.

### Limiti noti

- Limite noto: con la tabella mancante gli accessi **non sono registrati**, senza alcun segnale all'utente: serve monitorare i warning (`authentication_logs missing on user connection`).
- I due group presenti sono test source-level: dimostrano che certe righe di codice esistono, non il comportamento a runtime. INV-2 e INV-4 sono nel backlog test.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Auth/RecordAuthenticationLogAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

## RecordLoginPulseAction

`Modules\User\Actions\Login\RecordLoginPulseAction`

Registra un accesso nel contatore aggregato di Laravel Pulse. Codice: `app/Actions/Login/RecordLoginPulseAction.php:10-22`.

### Input

- `DateTimeInterface $loginAt`: momento dell'accesso (`execute`, riga 12).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PULSE-LOGIN-INV-1 | Registra il tipo `user_login` con chiave `all`, come conteggio. Prova nel codice: righe 14-19. Test esistente senza group: `tests/Unit/Actions/Auth/RecordAuthenticationLogActionTest.php` (riferimento alla classe, non dedicato). | — (non dimostrato) |
| PULSE-LOGIN-INV-2 | Scrive solo bucket aggregati (`onlyBuckets`), nessuna riga di dettaglio. Prova nel codice: riga 20. Test esistente senza group: come sopra. | — (non dimostrato) |

### Effetti collaterali

Scrittura nello storage di Pulse (bucket). Nessuna transazione, nessun evento.

### Errori

- Nessuna gestione esplicita.

### Non fa

- Non conta utenti distinti né esiti di login.
- Pulse conserva al massimo 7 giorni (vedi docblock di [get-login-history-action](registro-accessi.md)): la storia lunga viene da `authentication_logs`.
