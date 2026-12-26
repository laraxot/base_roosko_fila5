---
title: "Issue #121 — sso_providers letto nel flusso di accesso: precedenza tabella, semantica provider e migrazioni duplicate"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/121
status: in-progress
date: 2026-12-11
owner: User
updated: 2026-12-16
---

# Story — Un solo punto che legge `sso_providers` (REQ-03)

## Contesto

REQ-03: SSO con domini e mappa gruppi→ruoli configurabili per gestore. Stato verificato il
2026-12-11 nel modulo User:

- `GetDomainAllowListAction` unisce `config('socialite.domain_allowlist')` e le
  `domain_whitelist` dei provider attivi in tabella (lookup per `name` **o** `type`).
  `IsUserAllowedAction` ammette tutti quando la lista risultante è vuota.
- `SetDefaultRolesBySocialiteUserAction` prova prima la configurazione legacy
  `services.<provider>.email_domains.*` (chiave assente nel progetto: sempre vuota), poi la
  tabella (`role_mapping` per dominio email, chiavi `*`/`default`, oppure elenco semplice),
  infine il ruolo minimo documentato `user` (`user.default_sso_role`, chiave assente →
  default nel codice). Confronto esatto sui nomi ruolo, mai `LIKE`.
- `SsoProvider::mapRoles()` (gruppi SAML/OIDC → ruoli) esiste ma **non ha chiamanti**:
  i claim `groups`/`roles` dell'IdP non vengono ancora consumati.
- Esistono **due** migrazioni `create_sso_providers_table`
  (`2025_10_15_153835` e `2026_12_03_000001`) e due Resource Filament duplicate per lo
  stesso modello (`SsoProviderResource` in `Resources/` e in
  `Clusters/Socialite/Resources/`).

## Decisione

Proposta da approvare (nessun comportamento modificato in questa ondata):

1. **Tabella prima, config dopo**: invertire le due prove in
   `SetDefaultRolesBySocialiteUserAction`; la chiave `email_domains` resta fallback legacy
   finché non si decide di rimuoverla (richiede SiteReliability: verificare che nessun
   ambiente la popoli davvero).
2. **Lookup per `name` soltanto**: `type` (`oauth|oidc|saml`) è una categoria, non
   un'identità; agganciare un provider per categoria può legare l'utente al provider
   sbagliato. Il provider con cui l'utente è arrivato deve essere risolto per nome.
3. **Claim**: cablare `mapRoles()` leggendo i gruppi dal claim standard del provider
   (`groups` OIDC / `roles` SAML) prima della mappa per dominio; semantica per tipo da
   confermare con un IdP reale (runtime non verificabile in repo).
4. **Model:** se la `domain_whitelist` è presente e il dominio non è ammesso, nessun ruolo
   (nemmeno il minimo): il rifiuto deve avvenire in `IsUserAllowedAction`, e il fallback
   `user` non deve scavallare una whitelist esplicita.

Risoluzione duplicati (passo git, centrale): tenere
`2025_10_15_153835_create_sso_providers_table.php`, rimuovere la
`2026_12_03_000001` solo dopo aver verificato quale delle due è effettivamente migrata
negli ambienti; eliminare una delle due `SsoProviderResource` dopo verifica di quale
albero è registrato nel pannello.

## Implementazione

- Nessuna modifica applicativa in questa ondata (precedenza e claim sono decisioni).
- Test aggiunti:
  `laravel/Modules/User/tests/Feature/Actions/Socialite/Issue121SsoProviderTableTest.php`
  — allowlist = config ∪ whitelist di tabella del provider; dominio fuori whitelist
  respinto; dominio dentro ammesso; ruolo da `role_mapping` per dominio email; ruolo
  minimo `user` quando la mappa non copre il gruppo.
- Il cambio di precedenza esatto da applicare in centrale è riportato in
  «Verifica», passo 2.

## Verifica (integrazione centrale)

1. Eseguire il test nuovo e quello esistente con DB di test usa-e-getta (da `laravel/`):
   `vendor/bin/pest --test-directory=Modules/User/tests Modules/User/tests/Feature/Actions/Socialite/`
2. Applicare l'inversione di precedenza (tabella prima della config legacy) in
   `SetDefaultRolesBySocialiteUserAction::execute()` e restringere il lookup al solo
   `name`; rigirare i test al passo 1.
3. Verificare in git quale migrazione `sso_providers` è migrata negli ambienti reali;
   rimuovere l'altra e una delle due `SsoProviderResource` duplicate.
4. Prova runtime con un IdP di prova (OAuth/OIDC): gruppo mappato → ruolo atteso;
   gruppo non mappato → ruolo minimo; dominio fuori whitelist → login rifiutato.
   Senza questa prova l'issue resta parziale.
