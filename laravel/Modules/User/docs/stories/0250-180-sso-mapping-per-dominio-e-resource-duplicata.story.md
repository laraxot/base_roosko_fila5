---
document_type: story
updated: 2026-12-16
title: "SSO: mapping dei ruoli per dominio provato in memoria e Resource duplicata ritirata"
status: review
date: 2026-12-10
module: User
epic: docs/planning-artifacts/epics/epic-module-quaeris-open-issues.md
related:
  - ../../../../Quaeris/docs/adr/0249-module-shared-surface-no-orphan-delete.md
  - ../../../../../docs/planning-artifacts/triage-issue-module-quaeris/verifica-auth.md
issues: [121]
qmd: "bmad story MADR sso role_mapping domain_whitelist SsoProviderResource ritirata laraxot module_quaeris_fila5 121"
---

# SSO: mapping dei ruoli per dominio provato in memoria e Resource duplicata ritirata

Issue: [laraxot/module_quaeris_fila5#121](https://github.com/laraxot/module_quaeris_fila5/issues/121).

## Context and Problem Statement

`sso_providers.domain_whitelist` e `role_mapping` sono letti dal codice (`GetDomainAllowListAction`,
`SetDefaultRolesBySocialiteUserAction`) dal 2026-12-02/03; i commenti del 4 dicembre lo dicono e il
codice lo conferma. Restano tre residui verificati su `dev` `2309c939e4`:

1. la `SsoProviderResource` in radice (`Filament/Resources/SsoProviderResource.php`) e' solo nascosta
   dalla navigazione: le sue quattro pagine rispondono ancora, quindi esistono due schermate per
   modificare lo stesso record;
2. la mappa per dominio confronta la chiave **cosi' com'e'** con il dominio in minuscolo, mentre la
   whitelist ignora le maiuscole: una chiave `Acqua-SPA.example` ammette l'utente ma non gli da' il
   suo ruolo, che cade in silenzio sul ruolo minimo;
3. nessun test provava "dominio fuori whitelist respinto" sulla tabella (la checklist dell'issue lo
   chiede), e il mapping stava dentro una Action che interroga il database, quindi non provabile in
   memoria.

Come si chiude l'issue senza cancellare superficie condivisa e senza cambiare chi riceve quali ruoli?

## Decision Drivers

- ADR `Quaeris/docs/adr/0249-module-shared-surface-no-orphan-delete.md`: tutto cio' che sta sotto
  `app/Filament/` e' superficie pubblica del modulo; si cancella solo con prova multi-repo **e** un
  periodo di grazia.
- Il modulo User e' condiviso dagli host in `/mnt/nas07/var/www/_bases` (11 `base_*_fila5`, `jarvis`, `tataele`).
- Il mapping e' una decisione di sicurezza (chi diventa amministratore): va provato senza database e
  non deve allargarsi.
- Nessun test si lancia in questa sessione (suite ferma dal 2026-10-20): serve almeno una prova in
  memoria della logica.

## Considered Options

- Cancellare subito la `SsoProviderResource` in radice (albero `Pages/`, `Schemas/`, `Tables/`,
  `RelationManagers/`).
- Ritirarla: `canAccess()` falso (403 sulle pagine, fuori da navigazione e ricerca globale), classi
  tenute e marcate `@deprecated`; cancellazione in una story a parte dopo la grazia.
- Lasciare tutto com'e' (solo nascosta).

## Decision Outcome

Chosen option: "ritirare la Resource duplicata", because l'ADR vieta la cancellazione senza periodo
di grazia e la sola navigazione nascosta lascia una seconda schermata raggiungibile per URL.

Prova multi-repo fatta (lettura, 2026-12-10): `rg SsoProviderResource` su `Modules`, `Themes`, `app` e
`config` degli altri 12 host (10 `base_*_fila5`, `jarvis`, `tataele`), escluso `Modules/User/app/Filament/`: nessun
riferimento (le tre migrazioni `create_sso_providers_table` citano la classe solo in un commento).
Nel monorepo non ci sono riferimenti letterali ne' costruiti (`sso-providers`, `sso_provider`,
`getResource`): le uniche occorrenze sono le pagine della Resource stessa. I test non la nominano.

In piu', il mapping per dominio passa dal modello: `SsoProvider::roleNamesForEmail()` (dominio, `*`,
`default`, oppure elenco; chiavi senza distinzione di maiuscole; una mappa per dominio non si allarga).
`SetDefaultRolesBySocialiteUserAction` lo chiama e conserva il ruolo minimo `user.default_sso_role`.

Non si tocca `services.<provider>.email_domains`: e' letto da quattro classi
(`Utils/EmailDomainAnalyzer`, `Adapters/Socialite/EmailDomainAnalyzer`, `AnalyzeSocialiteEmailDomainAction`,
ramo legacy dell'Action dei ruoli) e da tre file di test; nessun host lo definisce, quindi e' un punto di
estensione facoltativo che oggi non fa nulla. Rimuoverlo vuol dire cancellare tre classi pubbliche
duplicate: e' una decisione del proprietario del modulo User, non un effetto collaterale di questa issue.

### Consequences

- Good, because esiste una sola schermata per configurare l'SSO e il mapping e' provabile senza database.
- Good, because le maiuscole nella chiave di dominio non fanno piu' perdere il ruolo in silenzio.
- Bad, because la Resource ritirata resta nel codice fino alla story di cancellazione.
- Neutral, because `email_domains` resta un percorso morto documentato, non rimosso.

### Confirmation

- `Modules/User/tests/Unit/Filament/Resources/SsoProviderResourceRetiredTest.php`: la Resource in
  radice non ha accesso ne' navigazione; quella del cluster e' ancora nel cluster Socialite.
- `Modules/User/tests/Feature/Socialite/SsoProviderDomainAndRolesTest.php`: casi su
  `roleNamesForEmail` (in memoria) e sulla whitelist da tabella (database).
- Eseguito in questa sessione: script in memoria `roleNamesForEmail` 10/10, `php -l`, Pint, PHPStan sui
  tre file di app toccati (0 errori). **Non eseguito**: Pest (i test sono scritti, non lanciati).

## Acceptance Criteria

- [x] Una sola Resource apribile per `sso_providers` (la radice risponde 403): scritto, test non eseguito.
- [x] Utente con dominio fuori whitelist respinto da `IsUserAllowedAction` con la whitelist in tabella:
  test scritto, non eseguito.
- [x] Utente con dominio mappato riceve il ruolo atteso, anche con chiave scritta in maiuscolo:
  provato in memoria (script) e test scritto.
- [x] Utente con dominio non mappato riceve il ruolo minimo, mai i ruoli degli altri domini: provato in
  memoria e test scritto (gia' presente quello sul database).
- [ ] `services.<provider>.email_domains` riempito o rimosso: **non fatto**, decisione del proprietario
  del modulo (vedi sopra).
- [ ] Sprint key `User/180-sso-mapping-per-dominio-e-resource-duplicata`: lo aggiorna il coordinatore.

## Esito

Pest: non eseguito (suite ferma, DB di test da confermare). Script in memoria: 10 casi OK.
PHPStan: `SsoProvider.php`, `SetDefaultRolesBySocialiteUserAction.php`, `SsoProviderResource.php` senza errori.

Fatti emersi, non risolti qui (utili a #84/#106): la lista dei domini ammessi e' l'unione di config e di
**tutti** i provider attivi, non per provider; il provider e' scelto con `first()` su `name` o `type`,
quindi due provider attivi dello stesso tipo (due gestori su Microsoft) non si distinguono.
