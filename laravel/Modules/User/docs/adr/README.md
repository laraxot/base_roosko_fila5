---
title: "ADR — modulo User"
type: index
module: User
tags: [adr, decisioni, user, autenticazione]
created: 2026-11-18
updated: 2026-12-08
owner: User
qmd: "User ADR architecture decision record MADR formato decisioni identità ruoli conferma copertura"
---

# ADR del modulo User

Il **perché** delle scelte di autenticazione e identità: come si riconosce un utente che entra con SPID/CIE, dove si blocca un account cancellato, come si frenano i moduli aperti agli anonimi, perché l'audit degli accessi non può rompere il login, chi possiede la pagina di login del front office e chi possiede identità, ruoli e team. Una decisione per file, con le alternative scartate.

Leggili prima di toccare `app/Actions/Auth/*`, i widget di login/registrazione o il provider utenti, e prima di «semplificare» un controllo che sembra ridondante. Cosa promettono le singole Action: [contratti](../contracts/README.md).

## Metodo

Un ADR solo per una scelta difficile da invertire, sorprendente o fondata su un trade-off reale. Non è un diario né una spiegazione retroattiva. Una modifica sostanziale crea un nuovo ADR e segna il vecchio `superseded` (con `superseded_by`).
Il nome del file è `NNNN-argomento-in-kebab-case.md`, senza date (la data sta nella frontmatter): lo impone `Modules/Xot/tests/Unit/Docs/AdrFilenamesAreNumberedTest.php`. Intestazioni in italiano, imposte da `PackagesHaveContractsAndAdrTest.php`.
Regola canonica: [action-behavioral-contract](../../../Xot/docs/rules/action-behavioral-contract.md); standard condivisi: [Xot ADR](../../../Xot/docs/adr/README.md); il formato e' descritto nella sezione «Formato» qui sotto (il modulo non ha un `0000-template.md` locale).

## Formato

```markdown
---
title: "ADR — <decisione in una riga>"
type: decision
status: proposed | accepted | superseded | deprecated
created: AAAA-MM-GG
updated: AAAA-MM-GG
issues: []
---
```

Frontmatter completo: `title`, `type: decision`, `status` (`proposed`, `accepted`, `superseded`, `deprecated`), `superseded_by` se superato, `created`, `updated`, `module`, `decision-makers`, `issues`. Sezioni `##` in italiano, in quest'ordine (il test dei pacchetti le richiede tutte per ogni file `type: decision`):

1. `Contesto`: fatti, vincoli e la domanda.
2. `Driver della decisione`: vincoli, rischi e obiettivi che pesano sulla scelta.
3. `Alternative scartate`: ogni alternativa seria con il motivo.
4. `Decisione`: cosa si fa e dove sta nel codice.
5. `Conseguenze`: pro, contro, debito che resta, cosa misurare. Chi cambia la decisione scrive un nuovo ADR e segna questo `superseded`.
6. `Conferma`: come si controlla che il codice rispetti la decisione (test con percorso che esiste, comando eseguibile da `laravel/`, o regola di revisione). Se non c'è un controllo automatico lo dice: «Nessuna conferma automatica oggi; proposta: …». La presenza dell'ADR non prova l'implementazione.

Se il codice di oggi contraddice l'ADR si aggiunge `## Stato attuale` con ciò che il codice fa davvero (file e riga); la storia non si riscrive. Una eventuale sezione `## Verifica` elenca solo comandi e test che esistono davvero (i path `Modules/...php` citati devono esistere).

## Decisioni

| ADR | Stato | Decisione in una riga | Conferma |
|---|---|---|---|
| [0001](0001-auth-submission-throttle-before-validation.md) | accepted | Registrazione e recupero password contano ogni invio per IP ed email, prima di validare; chiavi hashate. | test con group `USER-AUTH-THROTTLE-INV-1..4`; l'ordine nei widget è solo revisione |
| [0002](0002-authentication-log-never-breaks-login.md) | accepted | Il registro degli accessi sta sulla connessione `user`; tabella o connessione assenti sono un warning, mai un 500. | test source-level, group `USER-AUTHLOG-INV-1`, `-3`; il runtime non è provato |
| [0003](0004-deleted-accounts-are-filtered-by-auth-provider.md) | superseded da 0004 | L'account cancellato si blocca nel provider utenti, non con `SoftDeletes` (duplicato di 0004). | rinvio a 0004 |
| [0004](0004-deleted-accounts-are-filtered-by-auth-provider.md) | accepted | Filtro `deleted_at IS NULL` in un `EloquentUserProvider` dedicato; revoca di token e remember token alla cancellazione. | test con group `USER-PROVIDER-INV-1..4`, `USER-REVOKE-INV-1..3` (database di test) |
| [0005](0005-digital-identity-upsert-by-fiscal-code.md) | accepted | L'utente SPID/CIE si riconosce dal codice fiscale; l'email solo se verificata; segnaposto `@noemail.local`. | test con group `USER-SPID-UPSERT-INV-1..5` |
| [0006](0006-frontoffice-login-page-ownership.md) | accepted (contraddetto dal codice) | La logica di login resta nel `LoginWidget`; la resa della pagina segue il tema; il fallback del modulo monta lo stesso widget. | `rg 'wire:submit="authenticate"'` oggi trova 1 occorrenza: fallisce |
| [0007](0007-user-owns-identity-and-roles.md) | accepted | User possiede identità, autenticazione, ruoli, permessi e team; gli altri moduli usano policy e contratti User. | revisione; nessun controllo automatico |

Copie con path senza numero (verificato il 2026-12-08: tutte con `status: accepted` nel file; il canonico resta il numerato):

- [auth-submission-throttle-before-validation](0001-auth-submission-throttle-before-validation.md) — 0001.
- [authentication-log-never-breaks-login](0002-authentication-log-never-breaks-login.md) — 0002.
- [deleted-account-blocked-in-user-provider](0004-deleted-accounts-are-filtered-by-auth-provider.md) — è il file di 0003, superata da 0004.
- [digital-identity-upsert-by-fiscal-code](0005-digital-identity-upsert-by-fiscal-code.md) — 0005.
- [frontoffice-login-page-ownership](0006-frontoffice-login-page-ownership.md) — 0006.
- [user-owns-identity-and-roles](0007-user-owns-identity-and-roles.md) — 0007.

## Stato di copertura (misurato il 2026-11-26)

- 7 ADR: 6 `accepted`, 1 `superseded` (0003). Tutti hanno le sei sezioni nell'ordine e `created`/`updated`; l'audit dei documenti non riporta gap su `docs/adr`.
- Conferma con un test Pest esistente: 0001, 0002 (source-level), 0004, 0005. Nessuna conferma automatica: 0007; 0006 ha una conferma che oggi **fallisce**.
- ADR con `## Stato attuale` (il codice dice altro o la decisione è duplicata): 0003, 0004, 0005, 0006.

## Decisioni aperte (servono un umano)

- **0003 e 0004** sono la stessa decisione: scelto 0004 come canonico il 2026-11-26 (reversibile); 0003 è `superseded`.
- **0004**: due percorsi di cancellazione dell'account (`Modules/Gdpr` con `deleted_at` e revoca dei token; `DeleteUserAction` con cancellazione fisica, senza revoca): unificare.
- **0005**: l'account trovato per email verificata con un `fiscal_code` diverso viene sovrascritto (`UpsertUserFromDigitalIdentityAction.php:77`): rifiutare il collegamento?
- **0006**: `Modules/User/resources/views/pages/auth/login.blade.php:50` contiene la form Volt che la decisione vieta: togliere la form o scrivere un nuovo ADR sul fallback.
- Senza ADR e da decidere: login OAuth aperto a ogni account del provider di serie (`config/socialite.php:11,14`, allowlist vuota, registrazione abilitata) e aggancio per sola uguaglianza di email in `ProcessCallbackAction.php:54-57`. Entrambe sono scelte sorprendenti con un trade-off reale.

## Decisioni precedenti (formato libero, non ancora ADR)

I file stale `.deprecated.md.old` sono stati eliminati nella bonifica docs del 2026-11-26 (la storia resta in git). Restano in `docs/wiki/decisions/`:

- [contracts-and-lang-backup-archival](../wiki/decisions/contracts-and-lang-backup-archival.md)
- [contracts-and-lang-backup-archival.deprecated](../wiki/reference/raccolta-strumenti.md#contracts-and-lang-backup-archival-deprecated-40b63ede45)
- [contracts-and-lang-backup-archival-30](../wiki/decisions/contracts-and-lang-backup-archival-30.md)
- [archiviazione orfani (ponytail audit)](../wiki/decisions/contracts-and-lang-backup-archival-archiviazione-orfani-ponytail-audit.md)

## Riferimenti

- Standard ADR condiviso: [Xot ADR](../../../Xot/docs/adr/README.md).
- Policy trasversale su dati sacri e test isolati: [0013-dati-sacri-migrazioni-e-test](../../../Xot/docs/adr/0013-dati-sacri-migrazioni-e-test.md).
- Stato di ciascun ADR: [index.md](index.md).

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/User** (repository Git `module_user_fila5`, potenzialmente indipendente). Ogni decisione su codice, dominio o tema di questo package sta in questa cartella; il root registra soltanto i vincoli di composizione. Un ADR richiede una scelta reale, difficile da invertire, con alternative e conseguenze, più una **Conferma** ripetibile (oppure la dichiarazione esplicita che manca). Non creare ADR fittizi per riempire un indice e non sostituire quelli esistenti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [confine LaravelDay/harness Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/adr/0042-laravel-day-harness-adoption-boundary.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [contratti del package](../contracts/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie degli ADR.

## Altri ADR della cartella

Voci aggiunte il 2026-12-18 perché l'indice non le citava (gate `PackagesHaveContractsAndAdrTest`). Le copie `superseded` rimandano al file numerato.

- [ADR — Il controllo di un permesso non crea il permesso](0008-catalogo-permessi-dichiarato-non-autocreato.md) — accepted
- [Indici di supporto query nella migrazione owner del modello](0009-query-indexes-in-owner-create-migration.md) — accepted
- [ADR — SAML: adeguabilita' su richiesta, con socialiteproviders/saml2, non installato finche' un gestore non lo chiede](0020-saml-su-richiesta-con-socialiteproviders-saml2-spento-finche-non-serve.md) — accepted
- [ADR — Registrazione e recupero password si frenano per IP ed email prima di validare](auth-submission-throttle-before-validation.md) — superseded
- [ADR — Il registro degli accessi sta sulla connessione user e non rompe mai il login](authentication-log-never-breaks-login.md) — superseded
- [ADR — L'account cancellato si blocca nel provider utenti, non con SoftDeletes](deleted-account-blocked-in-user-provider.md) — superseded
- [ADR — L'utente SPID/CIE si riconosce dal codice fiscale, poi dall'email verificata](digital-identity-upsert-by-fiscal-code.md) — superseded
- [ADR — la pagina login del front office segue il tema](frontoffice-login-page-ownership.md) — superseded
- [ADR — User possiede identità, ruoli e team](user-owns-identity-and-roles.md) — superseded
