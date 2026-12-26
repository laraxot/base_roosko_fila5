---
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
