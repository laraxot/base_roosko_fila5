---
document_type: story
updated: 2026-12-16
title: "SSO: SAML deciso (su richiesta, pacchetto scelto, fail-closed) e callback che non salta il secondo fattore"
status: review
date: 2026-12-15
module: User
related:
  - ../adr/0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md
  - ../sso/decision-84-sso.md
  - ../../tests/Unit/Socialite/SsoCallbackNeverSkipsLocalMfaTest.php
  - ./0249-issue-122-sso-preflight-e-test-lingue.story.md
issues: [84, 122]
qmd: "bmad story MADR SSO SAML REQ-03 callback secondo fattore markSessionAsVerified socialiteproviders/saml2 adeguabilita"
---

# SSO: SAML deciso e callback che non salta il secondo fattore

Issue: [laraxot/module_quaeris_fila5#84](https://github.com/laraxot/module_quaeris_fila5/issues/84) (REQ-03), con [#122](https://github.com/laraxot/module_quaeris_fila5/issues/122).

Fase BMAD: Solutioning + Implementation, giro 4 corsia D. Delta sopra `c507c67f43` (vincolo singolo gestore), `894d273243` (pre-controllo SSO) e la pagina di ritorno Folio.

## Context and Problem Statement

Rimisurato il 2026-12-15 su `origin/dev`: del REQ-03 c'e' tutto il percorso OAuth/OIDC (rotta di partenza, pagina di ritorno nel tema,
allowlist dei domini, mappa dei ruoli, vincolo singolo gestore spento di default, pre-controllo `user:sso-preflight`). Restano tre cose che
il repo puo' chiudere senza un IdP: (1) SAML era «su richiesta» senza dire con quale pacchetto, a quali condizioni e come si spegne;
(2) la composizione SSO e secondo fattore era misurata a mano nel commento del 2026-12-15 ma nessun test impediva a un callback di
segnare la sessione come gia' verificata; (3) tre righe di contratto e matrice affermavano che `role_mapping`/`domain_whitelist`/`isAllowedDomain()`
non avevano chiamanti, falso da `SetDefaultRolesBySocialiteUserAction` (righe 134 e 140).

## Decision Drivers

- REQ-03 e' condizionato: serve la capacita', non un SAML attivo; codice che nessuno usa e' superficie d'attacco.
- Il secondo fattore locale vale da qualunque login (ADR Xot 0049): il callback non deve poterlo aggirare.
- Nessun fatto esterno inventato: nessun IdP, nessun tenant di prova, nessun gestore che abbia chiesto SAML.

## Considered Options

- Installare subito `socialiteproviders/saml2`, spento: scartata (superficie senza uso, PHP di produzione ignoto).
- Lasciare «su richiesta» senza decisione: scartata (la prima richiesta diventerebbe una scelta di fretta).
- ADR con pacchetto, condizioni e comportamento fail-closed, piu' una guardia sul callback: scelta.

## Decision Outcome

Chosen option: «ADR 0020 piu' guardia sul callback», because decide adesso cio' che si puo' decidere e lascia al gestore solo il dato che
possiede.

- ADR User 0020 (nuovo, in indice): `socialiteproviders/saml2`, installato solo su richiesta scritta con metadati dell'IdP, dopo aver letto
  il PHP di produzione (`^4.13` con PHP 8.4, `~4.10.0` con 8.3); prima si valuta un broker (Auth0 e' gia' un driver); `GetMissingProviderSettingsAction`
  oggi rende `saml2` non configurato per costruzione (pretende `client_id`/`client_secret`/`redirect`), quindi il fail-closed c'e' gia'.
- `SsoCallbackNeverSkipsLocalMfaTest` (nuovo): `Actions/Socialite`, `Http/Controllers/Socialite` e le pagine di ritorno dei temi non
  contengono `markSessionAsVerified` ne' la chiave di sessione; il pannello tiene `EnsureMultiFactorChallengePassedMiddleware` e solo
  `XotBaseLogin` segna la sessione verificata.
- Corrette le tre righe false in `docs/contracts/001-requisiti-gara.md` (due) e `002-matrice-requisiti-gara.md` (una): nessuno stato di REQ cambia.

### Consequences

- Good, because la prima richiesta SAML ha gia' una risposta e un perimetro; un bypass del secondo fattore nel callback fa fallire un test.
- Bad, because la prova vera (IdP reale, firma non valida rifiutata, callback POST) resta da fare con un IdP di prova, e il pacchetto non e' mai stato installato.
- Neutral, because la matrice non cambia stato: REQ-03 resta adeguabilita' parziale.

### Confirmation

Eseguito fuori da Pest (script PHP locale non versionato): 29 file di callback scansionati, 0 con `markSessionAsVerified`; il pannello ha il
middleware; `XotBaseLogin` lo chiama (controllo positivo). Verificato su Packagist e GitHub (sola lettura, 2026-12-15) versioni e requisiti dei tre
pacchetti SAML. PHPStan livello 10 e Pint sul test: verdi.
Non eseguito: Pest, installazione del pacchetto. Non verificato: PHP di produzione, qualunque IdP, la catena callback -> rotta del pannello ->
pagina di registrazione del fattore (misurata solo leggendo le rotte di Filament, vedi commento del 2026-12-15 su #84).
