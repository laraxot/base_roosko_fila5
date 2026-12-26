---
title: "AuthenticationLogQueryAction — contratto"
type: contract
module: User
owner: User
status: accepted
updated: 2026-12-16

action: "Modules\\User\\Actions\\Activity\\AuthenticationLogQueryAction"
qmd: "AuthenticationLogQueryAction query builder authentication_logs authenticatable morph class key attività"
---

# AuthenticationLogQueryAction

Costruisce la query dei log di autenticazione di un modello autenticabile. Codice: `app/Actions/Activity/AuthenticationLogQueryAction.php:24-29`. È l'unica query per-autenticabile sul registro: le due copie con lo stesso corpo sono state tolte perché una restrizione nuova non deve restare indietro su una di esse ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).


## Input

- `Model $authenticatable`: il modello di cui si cercano i log (`execute`, riga 24).

## Output

- `Builder<AuthenticationLog>` non eseguito: filtra `authenticatable_type` = `getMorphClass()` e `authenticatable_id` = `getKey()` (righe 26-28).

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| AUTH-LOG-QUERY-INV-1 | Il filtro usa solo morph class e chiave del modello passato; nessun altro vincolo. Prova nel codice: righe 26-28. L'unicità della query è guardata da `ISSUE-178-AUTHLOG-QUERY` (non esegue il builder). | — (non dimostrato) |
| AUTH-LOG-QUERY-INV-2 | Il builder non viene eseguito: la query parte solo al consumo del chiamante. Prova nel codice: riga 26 (nessun `get`/`count`). | — (non dimostrato) |

## Effetti collaterali

Nessuno. Nessuna lettura né scrittura: l'Action restituisce solo il builder.

## Errori

- Nessun errore proprio. Un modello senza `getMorphClass()` o chiave produce un errore del framework.

## Non fa

- Non applica ordinamento, paginazione o `whereNotNull` sul timestamp: li aggiunge il chiamante.
- Non decide chi può vedere il registro: quello resta `ScopeAuthenticationLogsToViewerAction`.
- Non ha copie. `GetAuthenticationLogQueryAction` e `GetAuthenticationLogQueryForAuthenticatableAction` facevano la stessa query e sono state tolte ([#178](../../../../../docs/stories/issue-178-query-registro-accessi.story.md)).
- La guardia che impedisce di riscriverle e' in
  `tests/Unit/Filament/AuthenticationLogReadersAreScopedTest.php`: pretende che la query grezza
  sul registro si costruisca in un posto solo, cosi' la prossima restrizione non ne tocca una
  lasciandone indietro due.

## Sync negli altri progetti (migrazione, #178)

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

