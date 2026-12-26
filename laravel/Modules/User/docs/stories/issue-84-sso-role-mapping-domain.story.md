---
document_type: story
updated: 2026-12-15
title: "Issue #84 — SSO: SAML e uso reale di role_mapping e domain_whitelist (REQ-03)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
status: decision-needed
date: 2026-12-11
owner_module: User
classification: decision-needed
---

## Contesto

REQ-03: SSO «ove tecnicamente previsto» dai sistemi del gestore — clausola condizionata,
serve la capacita'. Lo stato in issue diceva `role_mapping`/`domain_whitelist` mai letti;
oggi (verificato 2026-12-11) **sono consumati** in `SetDefaultRolesBySocialiteUserAction`
(#121), con confronto esatto e ruolo minimo di ripiego.

## Decisione

Nessun nuovo pacchetto SAML e nessuna lettura di claim IdP inventata: nome claim gruppi,
issuer/audience e composizione con MFA sono decisioni col gestore (discussione #106).
Si fissa con test il contratto puro del modello e si documenta il perimetro aperto.

## Implementazione

- `Modules/User/tests/Unit/Models/Issue84SsoProviderTest.php` (nuovo): whitelist lista/
  KeyValue/vuota, email senza `@`, mapRoles esatta — puri, senza DB.
- `Modules/User/docs/sso/decision-84-sso.md` (nuovo): stato verificato, cinque punti
  aperti (claim gruppi, protocollo per gestore, iss/aud, binding singolo gestore, MFA),
  condizione di completamento per-gestore.

## Verifica (integrazione centrale)

1. `php -l` sul test (gia' fatto in sessione swarm).
2. `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Unit/Models/Issue84SsoProviderTest.php`
3. Suite Socialite esistente senza regressioni.
4. Runtime IdP: solo con tenant di prova di un gestore (esterno).

## Aggiornamento 2026-12-15 (riapertura post audit chiusure 2026-12-14)

Il commento di riapertura diceva: il codice dei rami `claude/quaeris-*` non era su `dev`.
Verificato: il commit `721587b3f9` (`claude/quaeris-issues-random`, «whitelist SSO per
provider e vincolo di un solo gestore a richiesta, SAML bloccato») esiste nel repo locale
ma non e' mergiato. Portato su `dev` il minimo di quel design, adattato allo stato HEAD:

- **Whitelist per provider**: gia' presente su `dev` in forma equivalente (#121:
  `GetDomainAllowListAction::execute($provider)` filtra per `name`/`type` e
  `ProcessCallbackAction` passa il provider). Non riportata la variante del ramo
  (`soleProviderWithWhitelist`): sul suo base l'elenco era l'unione di tutti i provider,
  su `dev` no. Resta l'ambiguità di due provider attivi con lo stesso `type` (unione),
  gia' nota in story 180.
- **Vincolo singolo gestore**: `LoginUserAction::violatesSingleTenant()` dietro
  `UserConfigData::$sso_require_single_tenant` (default `false`, Toggle in SettingPage,
  `super-admin` esente). Test: `LoginUserSingleTenantTest` (puro, senza DB) +
  asserzioni aggiunte in `UserConfigDataTest`.
- **SAML**: nessun pacchetto aggiunto (nessuna nuova dipendenza; clausola REQ-03
  condizionata, nessun gestore lo ha richiesto). Resta bloccato-esterno.
- **SSO + MFA**: verificato su `dev` che nessuna esenzione esiste
  (`EnsureMultiFactorChallengePassedMiddleware`, Xot ADR 0049, chiede il codice locale
  anche dopo login SSO): oggi doppia sfida. La composizione definitiva resta la
  discussione #106.

Residuo invariato: prova con tenant reale di un gestore, accensione della chiave per
quel gestore, decisione #106 (protocollo, claim gruppi, iss/aud, MFA).
