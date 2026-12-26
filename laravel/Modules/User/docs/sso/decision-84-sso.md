# SSO — decisione #84 (REQ-03): cosa c'e', cosa manca, cosa va deciso col gestore

Issue: module_quaeris_fila5#84. Owner: modulo User. Stato: **decision-needed** (aggiornato D49, 2026-12-17: punti 1 e 5 sotto chiusi in codice).

## Verificato in codice (2026-12-11)

Presente e funzionante staticamente:

- Socialite con provider Microsoft/Auth0, rotte `socialite.oauth.redirect`, provider
  `active => false` di default (`Modules/User/config/social-providers.php`).
- Tabella `sso_providers` con `type`, `entity_id`, `metadata_url`, `domain_whitelist`,
  `role_mapping`; segreto cifrato a riposo (cast `encrypted`).
- `domain_whitelist` **consumata**: `SsoProvider::isAllowedDomain()` (lista di domini o
  forma KeyValue dominio=>valore, confronto esatto case-insensitive) chiamata da
  `SetDefaultRolesBySocialiteUserAction` nel callback.
- `role_mapping` **consumata**: `SsoProvider::mapRoles()` + lettura in
  `SetDefaultRolesBySocialiteUserAction` per chiave dominio/`*`/`default` o come elenco
  di ruoli; confronto esatto, mai pattern simili. Se dominio ammesso ma non mappato,
  l'utente riceve il ruolo minimo configurato (`user.default_sso_role`), mai i ruoli di
  altri domini (#121).
- Test esistenti: `tests/Feature/Socialite/SsoProviderDomainAndRolesTest.php`,
  `tests/Feature/Actions/Socialite/SetDefaultRolesBySocialiteUserActionTest.php`;
  nuovi unit puri in `tests/Unit/Models/Issue84SsoProviderTest.php`.
- Whitelist **per provider** (dev, 2026-12-15): `GetDomainAllowListAction` filtra per il
  provider del callback (`name` o `type`), quindi un dominio ammesso solo dal provider B
  non entra dal provider A. Due provider attivi con lo stesso `type` restano uniti in un
  elenco solo (ambiguità nota, story 180): serve un `name` univoco per gestore.
- **Vincolo singolo gestore** (2026-12-15, design del ramo `claude/quaeris-issues-random`
  commit `721587b3f9`): `LoginUserAction::violatesSingleTenant()` rifiuta chi entra via SSO
  senza **esattamente un** tenant, solo con `UserConfigData::$sso_require_single_tenant`
  acceso (default spento, toggle nella SettingPage; `super-admin` fuori). Test puri:
  `tests/Unit/Actions/LoginUserSingleTenantTest.php`. Chi lo accende: il super-admin,
  dopo aver verificato che nessun utente SSO legittimo abbia zero o piu' gestori —
  un utente nuovo registrato via SSO (zero gestori) non entra finche' non e' associato.
  Per la verifica (2026-12-17): `php artisan user:sso-single-tenant-census`, sola lettura,
  stampa quanti utenti SSO hanno zero o piu' gestori (solo id) ed esce con 1 se ce n'e'
  almeno uno. Stessa regola del login (`IsOutsideSingleTenantAction`).

## Mancante / da decidere (discussione #106)

1. **Claim di gruppo IdP** *(chiuso in codice)*: `groupClaims()` legge
   `groups`/`roles`/`role` (anche con namespace Entra/WS-Fed) e
   `role_mapping` si applica ai gruppi prima che al dominio; resta da
   concordare col gestore quali gruppi emette il suo IdP. Il censimento
   pre-accensione e' affidabile anche con duplicati contraddittori e id
   vuoti (D49): non dichiara pulito chi non lo e'.
2. **Protocollo per gestore**: OIDC c'e' in teoria (Socialite Microsoft); va provato con
   un tenant di prova prima di dichiararlo. SAML: nessun pacchetto in composer — si
   aggiunge solo se un gestore lo richiede (clausola REQ-03 condizionata).
3. **Issuer/audience**: validazione dei claim standard OIDC (iss/aud/exp) da fissare col
   provider scelto; Socialite delega parte di questo, ma va dichiarato nel contratto.
4. **Binding a un solo gestore**: il controllo esiste (sopra) ma e' spento di default.
   Resta da accenderlo per il gestore pilota e provarlo end-to-end (REQ-17).
5. **Composizione SSO + MFA**: se l'IdP del gestore impone già MFA, quella locale va
   saltata o cumulate? Decisione di policy, non di codice. Oggi (verificato 2026-12-15):
   `EnsureMultiFactorChallengePassedMiddleware` (Xot, ADR 0049) chiede il codice locale
   anche a chi arriva da SSO — nessuna esenzione — quindi la composizione attuale e' la
   doppia sfida. Cambiarla (#106) vuole una regola nel middleware (claim `amr` dell'IdP),
   mai un bypass nel callback. Dal 2026-12-16 provato anche a runtime:
   `SsoLoginDoesNotMarkMfaVerifiedTest` esegue `LoginUserAction` e verifica che la sessione
   non porti la chiave di verifica MFA, nemmeno se un segno pregresso era in sessione: ogni
   login nuovo lo cancella (story 0332, secondo giro 2026-12-16). Con MFA obbligatoria
   (art. 6/8.1 Norme Tecniche) il segno arriva solo dopo il codice al login o il codice di
   enrollment al set-up, e le rotte dati fuori dal pannello (export/PDF Quaeris) stanno sotto
   lo stesso middleware. Nello stesso delta: un nome in
   `role_mapping` che non e' un ruolo esistente (es. wildcard) non lascia piu' l'utente
   ammesso con zero ruoli: vale il ruolo minimo `socialite.default_role`, confronto esatto.

## Condizione di completamento

Per ciascun gestore pilota: protocollo concordato (#106), tenant di prova configurato,
login reale + assegnazione ruolo da `role_mapping` dimostrati, binding singolo gestore
verificato. In assenza, #84 resta decision-needed: la capacita' c'e', l'attivazione e'
per-gestore.
