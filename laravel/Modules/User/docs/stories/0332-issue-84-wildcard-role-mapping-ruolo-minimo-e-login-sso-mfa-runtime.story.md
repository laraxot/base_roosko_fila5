---
document_type: story
updated: 2026-12-16
title: "SSO: un wildcard in role_mapping non lascia l'utente senza ruoli; login SSO e MFA provati a runtime"
status: review
date: 2026-12-16
module: User
github:
  issue: https://github.com/laraxot/module_quaeris_fila5/issues/84
related:
  - ../sso/decision-84-sso.md
  - ../adr/0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md
  - ../../tests/Feature/Socialite/SsoProviderDomainAndRolesTest.php
  - ../../tests/Feature/Socialite/SsoLoginDoesNotMarkMfaVerifiedTest.php
  - ./0301-issue-84-saml-su-richiesta-e-callback-senza-bypass-mfa.story.md
issues: [84, 121]
qmd: "bmad story SSO REQ-03 role_mapping wildcard ruolo minimo socialite.default_role login MFA runtime markSessionAsVerified"
---

# SSO: wildcard in role_mapping e login senza bypass MFA, provati eseguendo

Issue: [laraxot/module_quaeris_fila5#84](https://github.com/laraxot/module_quaeris_fila5/issues/84) (REQ-03), residuo di [#121](https://github.com/laraxot/module_quaeris_fila5/issues/121).

Fase BMAD: Implementation + QA, swarm 2026-12-16, delta sopra `530cdf3212` (`laraxot/dev`).

## Context and Problem Statement

Rimisurato eseguendo i test mirati su `dev`, non leggendo: `SsoProviderDomainAndRolesTest` era rosso in un caso.
Con `role_mapping = ['quaeris::op%']` (forma elenco) `roleNamesForEmail()` restituiva un nome non vuoto, quindi il
ruolo minimo `socialite.default_role` non scattava; il confronto esatto in `whereIn` (giusto: i nomi di ruolo non
sono pattern LIKE) non trovava nessun ruolo e l'utente ammesso dalla whitelist restava con **zero ruoli**, contro la
regola documentata «ruolo minimo invece di zero ruoli» (senza ruoli `canAccessPanel()` rifiuta).

Secondo residuo dei commenti su #84: la composizione SSO+MFA era provata solo leggendo i sorgenti
(`SsoCallbackNeverSkipsLocalMfaTest`); mancava la prova a runtime che il login dal callback non segna la sessione
come verificata.

## Decision Outcome

- `SetDefaultRolesBySocialiteUserAction`: se i nomi mappati (o legacy) non risolvono a nessun ruolo esistente del
  guard, si assegna il ruolo minimo `socialite.default_role`. Il confronto resta esatto: un wildcard non assegna
  ruoli simili, e nessun ruolo elevato arriva da una configurazione sbagliata (fail to minimum, mai fail open,
  mai zero ruoli per un utente ammesso). Corretto anche il commento stale che citava `user.default_sso_role`.
- `SsoLoginDoesNotMarkMfaVerifiedTest` (nuovo, Feature): esegue davvero `LoginUserAction` con un utente Socialite
  in memoria legato a un utente del DB di test; asserisce autenticazione avvenuta e assenza in sessione della
  chiave `EnsureMultiFactorChallengePassedMiddleware::SESSION_KEY`, che solo `XotBaseLogin` scrive dopo il codice.
  Quindi il middleware del pannello chiede il secondo fattore anche a chi arriva da SSO (ADR Xot 0049).

### Consequences

- Good, because il caso rosso su `dev` torna verde senza indebolire il confronto esatto; la catena callback -> login
  -> sessione non verificata e' provata eseguendo, non solo per grep.
- Bad, because resta non percorsa la catena completa con un IdP reale: tenant Entra ID di prova, protocollo per
  gestore (#106) e accensione di `sso_require_single_tenant` in produzione Quaeris sono decisioni/dati esterni.
  SAML resta su richiesta scritta (ADR 0020), nessun pacchetto installato.
- Neutral, because la matrice REQ-03 non cambia stato: adeguabilita' parziale finche' un gestore non prova il login.

### Confirmation

Eseguito nel worktree swarm-84 (PHP 8.4.28): `php -l` sui due file PHP toccati; Pest mirato
`SsoProviderDomainAndRolesTest`, `SsoLoginDoesNotMarkMfaVerifiedTest`, `SsoCallbackNeverSkipsLocalMfaTest`,
`LoginUserSingleTenantTest`, `Issue84SsoProviderTest`, `SsoDefaultRoleConfigTest`: **30 passed (65 assertions)**,
incluso il caso wildcard prima rosso (1 failed, 25 passed nella baseline). PHPStan livello 10 e Pint sui file
toccati: vedi commit. Non eseguito: login con IdP reale, rotta del pannello con MFA `required` del dominio di
produzione (nel tenant di test locale la modalita' e' `disabled`, quindi `MyProfilePageMfaTest` e' rosso a monte,
fuori da questo delta).


## Secondo giro 2026-12-16 sera: MFA vincolo obbligatorio, SSO condizionale

Criterio corretto dalle Norme Tecniche art. 6/8.1: il vincolo obbligatorio e' la MFA per gli
account privilegiati; SSO solo ove previsto/concordato col gestore. Integrato con #191
(sicurezza operativa: enrollment/recovery MFA privilegiati fail-closed). Verifica avversaria
su `dev` (`231ce58821`), gap chiusi in questo delta:

- **Rotte dati fuori dal pannello senza MFA**: export, archivio gestore e PDF snapshot di
  Quaeris (`Modules/Quaeris/routes/web.php`) erano `web`+`auth` (+`signed`): una sessione con
  la sola password o solo SSO scaricava dati saltando il secondo fattore. Ora stanno sotto
  `EnsureMultiFactorChallengePassedMiddleware` come i pannelli.
- **Segno di verifica prima della prova**: con MFA `required`, chi non aveva un fattore veniva
  segnato verificato dal middleware (e dal login del pannello) prima dell'enrollment. Ora il
  segno arriva solo dopo una prova: codice al login (`markSessionAsVerifiedAfterLogin`, solo
  con fattore attivo) o codice di enrollment al set-up (`XotSetUpRequiredMultiFactorAuthentication`,
  «continua» visibile solo a fattore attivo; Filament verifica il codice prima di salvare il
  segreto). Fuori dal pannello, chi deve ancora registrarsi viene rimandato al set-up e non
  riceve dati, anche con un segno pregresso in sessione.
- **Login nuovo eredita la verifica**: l'evento `Login` (password, SSO, registrazione, reset)
  e `Logout` cancellano il segno (`LoginListener`/`LogoutListener`); il login del pannello lo
  rimette dopo, a challenge superata. Provato a runtime nel test SSO con segno pregresso.
- **Recovery privilegiati**: il reset MFA da tabella utenti usava `Gate::authorize('update')`,
  che vale anche per se stessi: auto-reset senza codice da una sessione rubata. Ora abilita'
  dedicata `resetTwoFactor` (`BaseUserPolicy`): amministratore utenti, stesso ambito gestore,
  mai se stessi (nemmeno super-admin), mai un super-admin da parte di un amministratore.
  Self-service resta la disattivazione da profilo con password+codice (Filament, rate-limit);
  break-glass resta il comando console.
- **Verificato senza modifiche**: enrollment Filament verifica il codice prima di salvare
  segreto e recovery (hash, consumo singolo provato da `MfaRecoveryCodeTest`); disable da
  profilo richiede password+codice/recovery con rate-limit; default dominio `required`
  (fail-closed), Quaeris produzione `required` in `config/it/quaeris/xra.php`; tutti i pannelli
  registrati applicano MFA e middleware (il `FrontPanelProvider` Cms senza MFA non e'
  registrato); secret/recovery cifrati e `hidden` dai trait Filament, quindi `GET /v2/user`
  non li espone; callback SSO non segna mai la sessione.

Residui esterni/decisioni, non codice: IdP reale del gestore e protocollo concordato (#106),
accensione `sso_require_single_tenant` in produzione dopo conteggio multi-gestore, SAML solo
su richiesta scritta con metadati IdP, enrollment/recovery drill su account privilegiati reali
e prove VA/pen test (#191), catena callback-pannello in produzione non percorsa. Da decidere:
password grant Passport acceso di default nel modulo User condiviso
(`UserConfigData::$passport_enable_password_grant`): oggi il token utente raggiunge solo il
proprio profilo, ma per Quaeris va spento da SettingPage/config tenant dopo aver verificato
che nessun client lo usi, perche' e' un ingresso con la sola password senza secondo fattore.

Verifiche eseguite (worktree swarm-84b, PHP 8.4.28, Pest `--no-coverage`): middleware MFA
8 passed (baseline: 3 failed preesistenti, test rotto da mass-assignment), SSO+policy reset+
rotte Quaeris 9 passed, policy matrix 25 passed, blocco MFA/#191/Apply 31 passed.
Preesistenti non toccati: Socialite 5 failed (link Google/lingua), CanonicalMfa 2 +
MainPanel TechPlanner 1, tenant-scope policy 10. PHPStan livello 10 e Pint puliti sui file
toccati; `php -l` pulito.
