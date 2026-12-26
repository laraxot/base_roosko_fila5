---
document_type: note
updated: 2026-12-16
title: "Catalogo dei permessi dichiarato: decisione e piano in due fasi"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/104
status: decision-needed
date: 2026-12-11
module: User
---

# #104 — Catalogo dei permessi dichiarato: decisione e piano in due fasi

## Stato misurato (2026-12-11, sul codice di `dev`)

- `Modules/User/app/Models/Traits/HasSpatiePermission.php:14` —
  `hasPermissionToOrCreate()` crea il permesso se manca, poi verifica. **Non concede
  accesso** (`hasPermissionTo()` resta falso senza ruolo): non è un buco di sicurezza.
  È un difetto di contratto: il catalogo dei permessi è un effetto collaterale delle
  query, non un elenco dichiarato. Un refuso crea un nome nuovo che nessuno ha, e il
  controllo «fallisce in silenzio».
- Chiamate a `hasPermissionToOrCreate`: **189** fuori dalla definizione del trait
  (`grep -rn --include='*.php'`, conteggio di questo batch).
- Nomi letterali distinti passati alle chiamate: **168**, in 38 file. Tutte le chiamate
  trovate usano un letterale (unico argomento non letterale: la firma del trait);
  i letterali su più righe esistono (es. `OauthAccessTokenPolicy.php:17`) e l'estrazione
  deve gestirli.
- `Modules/User/database/seeders/PermissionSeeder.php` ne dichiara **23**
  (2 `authentication-log.*` + 21 `oauth-*.*`, tutti anche tra i 168 controllati).
  **Divario: 145 nomi controllati ma non dichiarati.**
- Il comando di sola lettura esiste già:
  `php artisan user:permission-matrix [--csv] [--guard=web]`
  (`Modules/User/app/Console/Commands/PermissionMatrixCommand.php`) — produce la matrice
  ruolo → permesso dal DB e conta gli orfani e gli utenti con ruoli bypass. Va lanciato
  in produzione per l'offerta: in sviluppo le tabelle sono vuote.
- Bypass dichiarato e legittimo: `Modules/Xot/app/Models/Policies/XotBasePolicy.php`
  (`before()`) lascia passare `super-admin` e `{modulo}::admin`. In offerta va detto
  chi ha quei ruoli: minimo privilegio e ruolo che vede tutto convivono solo se il
  secondo è nominativo e ristretto.
- Residui noti non toccati qui: `PermissionsSeeder` e `RolesSeeder` (plurali) non
  chiamati da nessuno, stesso contenuto — cancellazione = decisione dell'utente;
  le righe già in produzione non sono toccate dai seeder.

## Decisione proposta (da approvare prima della Fase 1)

Il piano in due fasi è quello dell'issue: prima dichiarare, poi sostituire. La Fase 1
semina il catalogo completo derivato dalle policy; solo dopo, la sostituzione rende
visibile un nome assente ( `hasPermissionTo()` lancia `PermissionDoesNotExist` )
invece di creare la riga al volo.

### Fase 1 — catalogo dichiarato nel seeder

Aggiungere a `PermissionSeeder` i 145 nomi dell'Appendice A (168 totali controllati
meno i 23 già dichiarati), con descrizione per modulo scritta dai rispettivi owner.
Nessun cambio di comportamento: `hasPermissionToOrCreate` continua a funzionare,
ma il catalogo esiste prima dei controlli e la matrice è allegabile all'offerta.

### Fase 2 — sostituzione a ondate

Sostituire `hasPermissionToOrCreate` con `hasPermissionTo` modulo per modulo
(189 siti), partendo dai moduli il cui catalogo è in Fase 1. Ogni ondata è reversibile
e verificabile: un nome mancante diventa eccezione visibile in staging, non una riga
nuova in produzione. Il trait resta disponibile finché resta un chiamante.

### Ruoli del capitolato (REQ-20)

Il bando parla di «ruoli e competenze assegnate». Proposta minima da approvare:

| Ruolo | Vede / fa | Non vede |
|---|---|---|
| `gestore` | tutto il perimetro del proprio gestore: rilevazioni, contatti, export, dizionario | dati di altri gestori |
| `rilevatore` | risposte e stato di avanzamento delle rilevazioni assegnate | export massivi, ruoli, permessi |
| `supervisore` | dashboard ed export aggregati, configurazione questionari | dettaglio individuale di altri gestori |
| `lettore` | dashboard aggregate e benchmarking consentito | dati personali, configurazioni |

Super-admin e `{modulo}::admin` restano fuori dalla matrice nominale e vanno
dichiarati a parte (chi li ha, perché). La matrice effettiva si legge con
`user:permission-matrix` dopo la Fase 1.

## Test di drift (Fase 1)

`Modules/User/tests/Unit/Issue104PermissionCatalogDriftTest.php` confronta
staticamente i letterali controllati (tutti i moduli, solo `app/`) con i nomi
dichiarati in `PermissionSeeder.php` e fallisce elencando i mancanti.
**Oggi è rosso per costruzione** (145 nomi mancanti): è il test di accettazione
della Fase 1 e va mergiato insieme alla dichiarazione del catalogo, non prima.

## Appendice A — nomi controllati e non dichiarati (145)

Generata il 2026-12-11 con:

```bash
perl -0777 -ne 'while (/hasPermissionToOrCreate\(\s*'\''([^'\'']+)'\''/g) { print "$1\n" }' \
  $(grep -rln "hasPermissionToOrCreate" laravel/Modules/ --include="*.php") | sort -u
```

- `consent.create`
- `consent.delete`
- `consent.forceDelete`
- `consent.restore`
- `consent.update`
- `consent.view`
- `consent.viewAny`
- `contact_simple.create`
- `contact_simple.forceDelete`
- `customer.create`
- `customer.delete`
- `customer_user.create`
- `customer_user.delete`
- `customer_user.forceDelete`
- `customer_user.restore`
- `customer_user.update`
- `device-profile.create`
- `device-profile.delete`
- `device-profile.force-delete`
- `device-profile.restore`
- `device-profile.update`
- `device-profile.view`
- `device-profile.view.any`
- `device-user.create`
- `device-user.delete`
- `device-user.force-delete`
- `device-user.restore`
- `device-user.update`
- `device-user.view`
- `device-user.view.any`
- `event.create`
- `event.delete`
- `event.forceDelete`
- `event.restore`
- `event.update`
- `event.view`
- `event.viewAny`
- `existing.permission`
- `extra.create`
- `extra.delete`
- `extra.force-delete`
- `extra.forceDelete`
- `extra.restore`
- `extra.update`
- `extra.view`
- `extra.view.any`
- `feature.create`
- `feature.delete`
- `feature.force-delete`
- `feature.restore`
- `feature.update`
- `feature.view`
- `feature.view.any`
- `membership.create`
- `membership.delete`
- `membership.force-delete`
- `membership.restore`
- `membership.update`
- `membership.view`
- `membership.view.any`
- `model-has-permission.create`
- `model-has-permission.delete`
- `model-has-permission.force-delete`
- `model-has-permission.restore`
- `model-has-permission.update`
- `model-has-permission.view`
- `model-has-permission.view.any`
- `model-has-role.create`
- `model-has-role.delete`
- `model-has-role.force-delete`
- `model-has-role.restore`
- `model-has-role.update`
- `model-has-role.view`
- `model-has-role.view.any`
- `newly.created.permission`
- `oauth-device-code.create`
- `oauth-device-code.delete`
- `oauth-device-code.force-delete`
- `oauth-device-code.restore`
- `oauth-device-code.update`
- `oauth-device-code.view`
- `oauth-device-code.view.any`
- `oauth-personal-access-client.create`
- `oauth-personal-access-client.delete`
- `oauth-personal-access-client.force-delete`
- `oauth-personal-access-client.restore`
- `oauth-personal-access-client.update`
- `oauth-personal-access-client.view`
- `oauth-personal-access-client.view.any`
- `pdf_style.create`
- `pdf_style.forceDelete`
- `permission-role.create`
- `permission-role.delete`
- `permission-role.force-delete`
- `permission-role.restore`
- `permission-role.update`
- `permission-role.view`
- `permission-role.view.any`
- `permission-user.create`
- `permission-user.delete`
- `permission-user.force-delete`
- `permission-user.restore`
- `permission-user.update`
- `permission-user.view`
- `permission-user.view.any`
- `profile.create`
- `profile.delete`
- `profile.forceDelete`
- `profile.restore`
- `profile.update`
- `profile.view`
- `profile.viewAny`
- `question-chart.create`
- `role-has-permission.create`
- `role-has-permission.delete`
- `role-has-permission.force-delete`
- `role-has-permission.restore`
- `role-has-permission.update`
- `role-has-permission.view`
- `role-has-permission.view.any`
- `social-provider.create`
- `social-provider.delete`
- `social-provider.force-delete`
- `social-provider.restore`
- `social-provider.update`
- `social-provider.view`
- `social-provider.view.any`
- `survey-pdf.create`
- `survey-pdf.dashboard`
- `survey-pdf.view`
- `survey-pdf.viewAny`
- `tenant.create`
- `tenant.delete`
- `tenant.force-delete`
- `tenant.restore`
- `tenant.update`
- `tenant.view`
- `tenant.view.any`
- `treatment.create`
- `treatment.delete`
- `treatment.forceDelete`
- `treatment.restore`
- `treatment.update`
- `treatment.view`
- `treatment.viewAny`

## Condizione di completamento

1. Approvazione di questa decisione (Fasi 1–2 e ruoli) da parte dell'utente/committente.
2. Fase 1 mergiata → il test di drift diventa verde e resta verde.
3. Fase 2 a ondate → `hasPermissionToOrCreate` senza chiamanti in `app/`.
4. `user:permission-matrix` lanciato in produzione e allegato all'offerta.


## Aggiornamento 2026-12-16 (swarm #104)

Fase 1 e autocreazione spenta di default sono su `dev`. In piu': cancellato
`PermissionsSeeder` (plurale, `*_doctors`+`moderator`), rimossi i cataloghi
duplicati con concessioni di `UserSeeder` e `UserMassSeeder`, dichiarati
`create team`, `log.view`, `log.viewAny`, `customer.export-data`, guardia
drift estesa a costanti, controlli `hasPermissionTo()` fuori dalle policy
generate e seeder creatori. Dettaglio e residui (ruoli capitolato, produzione,
668 nomi delle policy generate): `docs/stories/issue-104-vie-di-creazione-permessi-chiuse.story.md`.
Completamento stimato: 70%.
