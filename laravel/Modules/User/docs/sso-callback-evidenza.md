---
document_type: note
updated: 2026-12-16
id: user-sso-callback-evidenza
title: "SSO — evidenza del ritorno e decisione SAML (REQ-03)"
issue: "https://github.com/laraxot/module_quaeris_fila5/issues/122"
status: "evidence-draft"
date: 2026-12-11
---

# Ritorno da SSO — evidenza statica e prova end-to-end da registrare

## Evidenza nel codice (verificata 2026-12-11)

- **Partenza**: `GET /{lang}/auth/login/{provider}` (`Modules/User/routes/socialite.php`),
  provider vincolati a `google|microsoft|github|auth0`, nome `oauth.redirect`;
  `RedirectToProviderController` salva la lingua d'ingresso in sessione e chiama
  `Socialite::driver($provider)->redirect()`.
- **Ritorno**: pagina Folio+Volt nel tema attivo `Zero`,
  `Themes/Zero/resources/views/pages/auth/login/[provider]/callback.blade.php`:
  `name('oauth.callback')`, whitelist `google|microsoft|github|auth0`,
  `mount()` chiama `ProcessCallbackAction->execute($lang, $provider)` e reindirizza.
  Nessun `ProcessCallbackController` (la directory Socialite contiene solo
  `RedirectToProviderController.php`); la logica (`ProcessCallbackAction`) ha così la sua
  porta d'ingresso senza duplicare logiche nel tema.
- **Provider allineati** su tre punti: rotta (`google|microsoft|github|auth0`), config
  (`Modules/User/config/socialite.php:31`, `auth0` elencato) e whitelist della pagina.
- **Prove automatizzate scritte** (da lanciare in centrale):
  `OauthCallbackFolioPageTest` (Folio non controller; `route('oauth.callback')` risolve
  nelle lingue supportate; redirect 302 reale, mai 200 vuoto; lingua consumata
  dall'Action), `OauthLocalizedLoginFlowTest`, `OauthProviderNotConfiguredTest`.

## Misure del 2026-12-15 (sviluppo locale, nessun login vero)

- `php artisan folio:list` monta `oauth.callback` una volta per lingua del tenant, da `Themes/Zero`:
  `GET /it/auth/login/{provider}/callback` e `GET /en/...`. Le lingue sono quelle di
  `laravellocalization.supportedLocales`, non un elenco fisso: il test
  `OauthCallbackFolioPageTest` ora le legge da li' (prima pretendeva anche `de` e `es`, che questo
  tenant non monta).
- I nomi Folio non stanno nella collezione delle rotte di Laravel ma in `FolioRoutes`
  (`bootstrap/cache/folio-routes.php` con `route:cache`): dopo aver aggiunto o spostato una pagina,
  `php artisan route:clear` (o `route:cache`) nel deploy, altrimenti `route('oauth.callback')`
  risponde con la lista vecchia.
- Il pre-controllo `php artisan user:sso-preflight microsoft` (sola lettura, nessuna credenziale
  stampata) dice se il provider ha `client_id`, `client_secret` e `redirect`, qual e' l'URI di
  callback da registrare presso l'IdP e se il tema attivo ha la pagina di ritorno. Su sviluppo
  locale: pagina presente (`http://localhost/it/auth/login/microsoft/callback`), impostazioni
  mancanti (`MICROSOFT_CLIENT_ID`, `MICROSOFT_CLIENT_SECRET`, `MICROSOFT_REDIRECT_URI`), uscita 1.
  Stampa anche la riga da incollare nella tabella qui sotto. Esce con 0 solo con tutto pronto.
- Guardia che i provider non divergano: `tests/Unit/Socialite/OauthProviderSetAlignmentTest.php`
  confronta il vincolo di `oauth.redirect` con la whitelist di ogni pagina di ritorno dei temi.
## Misure del 2026-12-16 (ritorno fail-safe, IdP simulato nei test)

- Baseline rimisurata su `dev`: `OauthCallbackFolioPageTest` 1 failed / 3 passed —
  `ProcessCallbackController` era rientrato nel repo (duplicato piu' debole, whitelist
  senza provider). Rimosso: resta solo la pagina Folio del tema attivo `Zero`.
- Ogni fallimento del giro OAuth (consenso negato, `code` scaduto, token endpoint che
  rifiuta, email assente o dichiarata non verificata, guasto a valle) torna al login
  localizzato con errore generico: mai 500, mai dettaglio IdP in pagina/sessione/log
  (nei log solo provider e classe dell'eccezione). Prove: `OauthCallbackFailSafeTest`.
- Rimossi dal codice un dump di esempio con email/`sub`/frammenti di token reali
  (`RetrieveOauthUserAction`).

## Prova end-to-end da eseguire e registrare (residuo esterno)

Con un tenant Microsoft Entra ID di prova (e, se possibile, Google):

1. Configurare il provider (client id/secret/redirect nel `services` del tenant di prova) e lanciare
   `php artisan user:sso-preflight microsoft`: deve uscire con 0 prima di provare il login.
2. Da `GET /it/auth/login/microsoft` completare login/consenso e verificare l'atterraggio
   sul pannello con lingua d'ingresso preservata.
3. Registrare qui sotto: data, provider, tenant, esito, eventuali issue aperte.

| Data | Provider | Ambiente | Esito | Note |
|---|---|---|---|---|
| _da compilare_ | Microsoft Entra ID (tenant di prova) | _staging/locale_ | _da compilare_ | _primo giro end-to-end_ |

Finché questa riga non è compilata, REQ-03 resta «parziale, adeguabilità»: capacità
dimostrata nel codice, non ancora su un IdP reale.

## Decisione SAML

Nessun pacchetto SAML nel lock (`grep -i saml composer.json`: vuoto; i driver presenti
sono OAuth/OIDC via Socialite). Decisione: **SAML non implementato**; resta adeguabilità
su richiesta del gestore, da scrivere così in offerta. Se richiesta, è lavoro nuovo
(pacchetto + mapping attributi), non una configurazione.
