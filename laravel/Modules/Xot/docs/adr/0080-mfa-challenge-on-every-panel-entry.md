---
status: "accepted"
date: 2026-12-09
decision-makers:
  - Marco Sottana
  - architecture
module: Xot
title: "MFA facoltativa si', aggirabile no: il codice si chiede a ogni ingresso nei pannelli"
type: decision
qmd: "ADR Xot 0049 MFA facoltativa optional due fattori codice app di autenticazione login del sito aggirare challenge EnsureMultiFactorChallengePassedMiddleware XotBaseLogin PanelLogin sessione"
related:
  - 0047-mfa-mode-per-domain.md
---

# MFA facoltativa si', aggirabile no: il codice si chiede a ogni ingresso nei pannelli

## Context and Problem Statement

La modalita' MFA si sceglie per dominio (ADR 0047, default `required`). Il 2026-12-09 il titolare di un progetto ha
deciso che nel suo dominio l'MFA e' **facoltativa per tutti i pannelli**: nessuno e' obbligato, ognuno la attiva o la
disattiva dal profilo, e chi l'ha attiva deve sempre inserire il codice (festionali/base_restaurant_fila5#127).

Con l'MFA facoltativa resta aperto un buco gia' visto (festionali/base_restaurant_fila5#106): Filament chiede il codice
solo nella sua pagina di login. Una sessione aperta da un altro ingresso (login del sito con `Auth::attempt()`, widget
di login, cookie «ricordami») entrava nei pannelli senza codice, e il middleware del pannello controllava solo che
l'MFA fosse *configurata*, non che il codice fosse stato chiesto.

## Decision Drivers

- La scelta facoltativa/obbligatoria resta del dominio (ADR 0047), non del codice condiviso.
- Chi ha attivato il secondo fattore deve inserirlo sempre, da qualunque ingresso arrivi.
- Un solo punto di controllo per tutti i pannelli; nessun login da modificare uno per uno.

## Considered Options

- **Cambiare il default di `XotData` in `optional`**: Xot e' condiviso, altri progetti perderebbero l'obbligo senza
  deciderlo. Il progetto mette `optional` nel suo `xra.php`.
- **Bloccare ogni login non Filament** (sito, widget, Livewire, API): tanti punti, ognuno nuovo va ricordato.
- **Override in ogni PanelProvider**: duplicazione.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

- `EnsureMultiFactorChallengePassedMiddleware` (auth middleware persistente in `XotBasePanelProvider` e
  `XotBaseMainPanelProvider`, quindi anche per le richieste Livewire):
  - utente con un provider MFA del pannello attivo e sessione **non segnata** → logout, sessione invalidata, notifica
    «accedi di nuovo e inserisci il codice», rimando al login del pannello (o del pannello predefinito se quello
    corrente non ha login);
  - utente senza MFA attiva → la sessione viene segnata e passa (se poi la attiva dal profilo non viene buttato fuori:
    ha appena dimostrato di avere l'app);
  - modalita' `disabled` (nessun provider) → niente da chiedere.
- `XotBaseLogin::authenticate()` segna la sessione (`xot.multi_factor_verified_user` = identificativo dell'utente)
  quando il login riesce, cioe' dopo il codice per chi l'ha attivo. Il pannello principale usa anch'esso `PanelLogin`.
- La segnatura vale solo per l'utente che l'ha ottenuta (confronto con `hash_equals`).

### Verifica

- `cd laravel && vendor/bin/pest --group=XOT-MFA-CHALLENGE-INV-1,XOT-MFA-OPTIONAL-INV-4`
  (test nel progetto ospite: utente senza MFA entra senza codice in ogni pannello del personale, utente con MFA
  fermato al codice se la sessione non e' passata dal login del pannello, login del pannello che segna la sessione,
  `required` che rimette l'obbligo).
- `Modules/Xot/app/Http/Middleware/EnsureMultiFactorChallengePassedMiddleware.php`,
  `Modules/Xot/app/Filament/Pages/Auth/XotBaseLogin.php`.

### Consequences

- Chi ha l'MFA attiva e accede dal sito, entrando in un pannello torna al login del pannello e inserisce il codice
  una volta per sessione.
- Il cookie «ricordami» non salta piu' il codice: a sessione scaduta chi ha l'MFA attiva lo reinserisce.
- `optional` e `required` restano una riga di `xra.php`; `required` rimette l'obbligo per tutti.
- Le pagine pubbliche del sito non sono pannelli: il controllo protegge le aree di lavoro, non il sito.

### Confirmation

- In revisione: un login dei pannelli che non estende `XotBaseLogin` si respinge con rimando a questo ADR.
