---
document_type: story
updated: 2026-12-16
title: "SSO: pre-controllo in sola lettura prima della prova con Entra ID, test delle lingue letto dal tenant"
status: review
date: 2026-12-15
module: User
epic: gara-viveracqua-conformita
related:
  - ../sso-callback-evidenza.md
  - 0233-issue-122-sso-callback-tema-attivo.story.md
  - ../sso/decision-84-sso.md
qmd: "User sso preflight callback Folio oauth.callback Entra ID REQ-03 issue 122 supportedLocales"
---

# SSO: pre-controllo in sola lettura prima della prova con Entra ID

Issue: [laraxot/module_quaeris_fila5#122](https://github.com/laraxot/module_quaeris_fila5/issues/122).

## Context and Problem Statement

Su `dev` il ritorno dall'SSO c'e' (pagina Folio+Volt nel tema `Zero`, nessun controller, provider
allineati). Quello che l'audit del 14/12 dice mancare e' la prova end-to-end con un tenant Microsoft Entra
ID, che e' un fatto esterno: servono credenziali e un tenant che un agente non ha. Misurato il 15/12:
`folio:list` monta `oauth.callback` solo per `it` e `en` (le lingue del tenant), mentre
`OauthCallbackFolioPageTest` pretendeva anche `de` e `es`; e i provider ammessi stanno in due punti che nessun
test confronta. Cosa puo' chiudere il repo prima che qualcuno faccia la prova vera?

## Decision Drivers

- la prova con l'IdP la fa chi ha il tenant: deve poterla iniziare senza scoprire a meta' che manca una variabile
- un difetto gia' occorso (pagina di ritorno assente dal tema attivo) deve essere visibile con un comando, non con un login fallito
- nessun elenco di provider copiato una terza volta
- sola lettura: niente login, niente scritture, nessuna credenziale in output

## Considered Options

- lasciare solo il runbook in `sso-callback-evidenza.md`
- un comando `user:sso-preflight {provider}` che riusa `GetMissingProviderSettingsAction` e `GetProviderRedirectUriAction`
- spostare l'elenco dei provider in config e farlo leggere a rotta e pagine

## Decision Outcome

Chosen option: "comando `user:sso-preflight` piu' una guardia sui due elenchi", because riusa le Action gia'
esistenti, non tocca il comportamento del login e trasforma i due difetti noti in un'uscita non zero.

- Il comando legge i provider ammessi dal vincolo della rotta `oauth.redirect` (una fonte), segnala le variabili
  mancanti per nome, stampa l'URI di callback da registrare e dice se `oauth.callback` non esiste nel tema
  attivo. Stampa la riga da incollare nella tabella di `sso-callback-evidenza.md`.
- `OauthProviderSetAlignmentTest` confronta il vincolo della rotta con la whitelist di ogni pagina di ritorno
  sotto `Themes/*`.
- `OauthCallbackFolioPageTest` legge le lingue da `laravellocalization.supportedLocales`.
- SAML: invariato, adeguabilita' su richiesta del gestore (decisione dell'11/12, `sso-callback-evidenza.md`).

### Consequences

- Good, because chi opera il tenant di prova sa in un comando cosa registrare presso l'IdP e cosa manca.
- Good, because una pagina di ritorno rimossa dal tema o un provider aggiunto a meta' fanno fallire un test e il comando.
- Bad, because la prova con Entra ID resta da eseguire: REQ-03 resta «parziale, adeguabilita'» finche' la riga della tabella non e' compilata.
- Neutral, because l'elenco dei provider resta in due punti (rotta e pagine); la guardia li tiene allineati senza un refactor.

### Confirmation

- `php artisan user:sso-preflight microsoft` (eseguito il 15/12 su sviluppo locale: pagina di callback presente, tre
  variabili mancanti, uscita 1) e `... facebook` (rifiutato, elenca i quattro ammessi).
- Pest scritti e non lanciati (il database di sviluppo non si svuota): `tests/Unit/Console/SsoPreflightCommandTest.php`,
  `tests/Unit/Socialite/OauthProviderSetAlignmentTest.php`, `tests/Feature/Socialite/OauthCallbackFolioPageTest.php`.
  Le due espressioni regolari della guardia sono state eseguite a parte sui file veri.
- Dato esterno mancante: tenant Microsoft Entra ID di prova, con credenziali, posseduto da chi opera il servizio.

## Acceptance Criteria

- [x] pagina di ritorno nel tema attivo, nessun controller (verificato su `dev`)
- [x] provider allineati fra rotta e pagina, con una guardia
- [x] pre-controllo in sola lettura documentato in `sso-callback-evidenza.md`
- [ ] prova con un tenant Entra ID di prova registrata nella tabella (esterno)

## Esito

PHPStan sui tre file nuovi: `[OK] No errors`. Pint: passed. Pest non lanciato.
