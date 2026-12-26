---
document_type: story
updated: 2026-12-16
title: "Issue #122 — Ritorno da SSO: pagina Folio nel tema attivo"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/122"
status: "in-progress"
date: 2026-12-11
---

# Story — Ritorno da SSO nel tema attivo (REQ-03)

## Contesto

REQ-03 chiede la capacità SSO concordata col gestore, dimostrabile almeno su un tenant di
prova. Misurato il 2026-12-02: partenza presente (`oauth.redirect`), ritorno assente —
nessuna pagina callback nel tema attivo (`Zero`), `ProcessCallbackAction` senza porta
d'ingresso, controller sostituito rientrato nel repo, provider `auth0` offerto in config
ma non ammesso dalla rotta.

## Decisione

- Il ritorno è una **pagina Folio+Volt** del tema attivo
  (`pages/auth/login/[provider]/callback.blade.php`), non una rotta a controller: la
  policy e la logica restano nel modulo User (`ProcessCallbackAction`), il tema fornisce
  solo l'ingresso HTTP (DCP-360; nessun `ProcessCallbackController`).
- Provider ammessi: `google|microsoft|github|auth0`, allineati in rotta, config
  socialite e whitelist della pagina (auth0 lasciato in offerta perché il driver
  `socialiteproviders/auth0` è nel `composer.json` del modulo).
- **SAML: nessuna integrazione** (nessun pacchetto nel lock). Resta adeguabilità su
  richiesta del gestore, dichiarato così in offerta — non raccontato come presente.

## Implementazione

Verifica puntuale 2026-12-11:

- La pagina esiste: `laravel/Themes/Zero/resources/views/pages/auth/login/[provider]/callback.blade.php`
  (componente Volt anonimo, `name('oauth.callback')`, whitelist provider con auth0,
  `mount()` → `ProcessCallbackAction()->execute($lang, $provider)` → redirect).
  `php -l` OK.
- `Modules/User/app/Http/Controllers/Socialite/` contiene solo
  `RedirectToProviderController.php`: nessun controller di callback.
- Rotta partenza: `Modules/User/routes/socialite.php` vincola `{provider}` a
  `google|microsoft|github|auth0`; config `Modules/User/config/socialite.php:31` elenca
  `auth0`. Provider allineati su tre punti.
- Prove esistenti (da confermare in centrale, non eseguite qui):
  `OauthCallbackFolioPageTest` (pagina Folio non controller; `route('oauth.callback')`
  risolve in it/en/de/es; redirect 302 reale; lingua consumata dall'Action),
  `OauthLocalizedLoginFlowTest`, `OauthProviderNotConfiguredTest`.
- Runbook di prova end-to-end (tenant Microsoft Entra ID) e decisione SAML:
  `Modules/User/docs/sso-callback-evidenza.md` (deliverable di questo batch).

## Verifica

- `php -l` sulla pagina callback (OK, eseguito).
- Integrazione centrale: lanciare i test Socialite del modulo User e registrare la prova
  end-to-end con un tenant Entra ID di prova secondo il runbook nel deliverable.
  Fino a quella prova l'issue non è chiudibile: REQ-03 resta «parziale, adeguabilità»,
  con base solida (partenza + ritorno + logica) ma senza dimostrazione su IdP reale.

## Aggiornamento 2026-12-16 — ritorno fail-safe, senza esporre dati

Rimisurato su `dev` (`fc1e1aee6a`): la pagina Folio nel tema attivo `Zero` c'e',
ma la baseline era rossa (1 failed, 3 passed in `OauthCallbackFolioPageTest`):
`ProcessCallbackController` era rientrato nel repo, duplicando la logica del
callback in una versione piu' debole — in particolare chiamava
`IsUserAllowedAction` **senza provider**, cioe' con l'unione delle whitelist di
tutti i provider, aggirando il vincolo per-provider di #121. Inoltre il ritorno
non era fail-safe: `RetrieveOauthUserAction` assorbiva solo
`InvalidStateException`, quindi consenso negato con stato valido, `code`
scaduto o token endpoint che rifiuta diventavano un 500; un'email assente
faceva scattare un `Assert` (altro 500); in fondo a `RetrieveOauthUserAction`
c'era un dump di esempio con email, `sub` e frammenti di token reali.

Fatto in questo giro:

- Controller legacy rimosso: una sola porta, la pagina Folio del tema attivo,
  una sola logica (`ProcessCallbackAction`, con provider: #121 rispettato).
- `RetrieveOauthUserAction`: ogni fallimento dello scambio OAuth torna `null`
  (login generico `auth.login-failed`); nei log solo provider e classe
  dell'eccezione, mai messaggio/`error_description`/`code`/token. Dump con
  dati reali rimosso dal file.
- `ProcessCallbackAction`: email assente, o `email_verified` esplicitamente
  `false` dal provider, = stesso esito generico (niente enumerazione, niente
  aggancio all'account locale per email non verificata). Claim assente non
  blocca: con Entra ID la fiducia e' nel tenant concordato (#84).
- `IsUserAllowedAction`: email assente = `false` (fail-closed), confronto
  domini stretto.
- Pagina callback del tema `Zero`: un guasto inatteso a valle torna al login
  generico invece di un 500 con dettagli; `ProviderNotConfigured` mantiene la
  sua resa (guida in debug, gentile in produzione). Nessuna sessione
  autenticata a meta'; il login SSO riuscito continua a non marcare la
  sessione MFA-verificata (#84).
- Test nuovi `OauthCallbackFailSafeTest` (6): dettaglio IdP mai riflesso,
  scambio token fallito senza leak in pagina/sessione/log, guasto a valle
  senza 500, email assente, email dichiarata non verificata, `null` + log
  pulito su fallimento provider.

Verifiche eseguite davvero su PC zorin (vendor `cp -al`, `.env` gitignored):
`php -l` pulito sui 5 file PHP/blade toccati; Pest mirato **34 passed (89
assertions)** — fail-safe nuovi, pagina callback, MFA #84
(`SsoLoginDoesNotMarkMfaVerifiedTest`), tabella provider #121 e domini/ruoli;
cartella Socialite allargata 114 passed, 5 failed **preesistenti** (stessi 5
su baseline pulita via stash: `OauthLocalizedLoginFlowTest`, pulsante Google
in pagina login e callback de/es non montate), 8 skipped, 3 risky, 1 todo;
PHPStan `[OK] No errors` sui 4 file PHP; Pint PASS sui 5 file.
Resta esterno: prova end-to-end con tenant Microsoft Entra ID reale
(credenziali/tenant fuori repo) e decisione SAML (adeguabilita' su richiesta
scritta del gestore, come da #84). Completamento stimato: **85%** (codice del
ritorno completo e provato con IdP simulato; manca la prova su IdP reale).

## Aggiornamento 2026-12-16 sera — QA avversaria e verifica proposta 100%

Verifica della proposta di chiusura al 100% (giro 5): pagina Folio nel tema
`Zero`, nessun controller, provider allineati e fail-safe confermati sul
codice. Il criterio che mancava — eseguire `OauthCallbackFolioPageTest`
(risoluzione `route('oauth.callback')` nelle lingue del tenant e 302 senza
`code`) — e' stato eseguito davvero: verde. La decisione SAML su richiesta
scritta e' nell'ADR 0020 del modulo User. La prova end-to-end con tenant
Entra reale resta fuori dal codice: la proposta la diceva tracciata su #106,
ma nel repo modulo #106 non esiste; il tracciamento reale e' #84 (aperto,
"provarlo con un tenant di prova"). Quindi: criteri di pagina/codice di
questa issue al 100%, issue nel complesso **90%** finche' la prova su IdP
reale non e' evidenza; chiudibile solo se il coordinatore accetta che quel
residuo viva su #84.

QA avversaria (open redirect / session fixation), rosso poi verde:

- `LoginUserAction` seguiva `url.intended` di sessione senza validarlo al
  consumo: un valore avvelenato (`https://evil.example`, `//evil.example`,
  `/\evil.example`, userinfo, tab) diventava open redirect dopo il login
  SSO. Ora vale solo percorso interno o stesso host http(s) senza userinfo,
  backslash o controlli; il resto torna a `/`.
- Id di sessione rigenerato esplicitamente al login SSO (fixation): test
  che lo blocca, anche se il guard gia' migrava la sessione.
- Test nuovi `OauthCallbackAdversarialTest` (7): 5 intended avvelenati
  rifiutati, intended interno ancora seguito, id sessione cambiato.
  Rosso iniziale del giro (con #193): 10 failed, 2 passed. Verde mirato
  complessivo 33 passed; PHPStan e Pint puliti sui file toccati. Cartella
  Socialite + AuthFlowRedirects: 79 passed, 7 failed identici in baseline
  pulita via stash (de/es e alert login preesistenti, 4 AuthFlow da DB di
  test locale incompleto), 8 skipped.
