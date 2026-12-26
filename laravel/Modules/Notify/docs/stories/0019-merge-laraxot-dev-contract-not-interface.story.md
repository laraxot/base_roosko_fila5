---
document_type: story
updated: 2026-12-16
title: "Merge laraxot/dev in Notify: Contract al posto di Interface, Get al posto di Resolve, unione semantica dei 119 file"
status: in-progress
date: 2026-12-02
module: Notify
epic: quality/git-merge
related:
  - ../../../Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md
  - ../../../Xot/docs/adr/0016-action-names-get-not-resolve.md
  - ../../../User/docs/stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md
qmd: "merge laraxot dev notify conflitti TelegramProviderActionContract WhatsAppProviderActionContract interface duplicato GetTenantConfigValueAction ResolveTenantConfigValueAction lang group invarianti"
---

# Merge laraxot/dev in Notify: Contract al posto di Interface, Get al posto di Resolve

## Context and Problem Statement

`merge_remote_repo_2.sh laraxot` (2026-12-02 09:06) ha lasciato aperto in Notify un merge
`laraxot/dev` (42ba4b5) su `dev` (256b92a) con **storie non correlate** (nessun merge-base):
119 file in conflitto, tutti con differenze reali. opencode ha iniziato e si e' fermato alle
09:17:51 (4 file toccati); l'utente alle 09:22 ha assegnato il lavoro e confermato:
`TelegramProviderActionInterface` e' sbagliato, `TelegramProviderActionContract` e' corretto.
Quale contenuto tenere, file per file, senza perdere funzionalita'?

## Decision Drivers

- ADR Xot [0046](../../../Xot/docs/adr/0046-contracts-suffix-contract-not-interface.md): suffisso `Contract`.
- ADR Xot [0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md): Action `Get*`, mai `Resolve*`.
- Il codice deve fare boot: classi referenziate devono esistere (`rg`/`ls`, non la doc).
- Standing order: array PHP una chiave per riga; `->group('<ID>-INV-n')` tracciano gli invarianti dei `docs/contracts/`.

## Considered Options

- Un lato in blocco (vietato e sbagliato: ogni lato ha errori reali, vedi sotto).
- Unione semantica per categoria di file, verificata (scelta).

## Decision Outcome

| Categoria | Decisione | Prova |
|---|---|---|
| Action Telegram/WhatsApp, Factory, test che asseriscono il `use` | `*Contract` (upstream) | ADR 0046; i `*Contract` sono identici nei due lati |
| `app/Contracts/{Telegram,WhatsApp}ProviderActionInterface.php`, `NotificationDispatcherInterface.php` | eliminati | duplicati con stessa firma del `*Contract`; 0 consumatori dopo la migrazione (`rg`) |
| `NotifyServiceProvider` + `NotifyServiceProviderTest` | `GetTenantConfigValueAction` (locale) | `ResolveTenantConfigValueAction` non esiste in Tenant (ne' locale ne' `laraxot/dev`): l'upstream rompeva il boot; ADR 0016 |
| `@see` nei docblock (Notification, TenantNotifiable, GenericNotification, trait) | link specifici (locale) | `docs/contracts/has-tenant-notifications.md` & co. esistono solo nel lato locale; l'upstream ripiega su `index.md` |
| `HasTenantNotifications` | locale | docblock piu' ricco (consumer `Notification`, colonna `tenant_id`) |
| `ProcessInboundMailAction` | upstream | aggiunge `@see docs/contracts/process-inbound-mail-action.md`, che esiste |
| Pagine Filament `Clusters/Test` | upstream | `@return array<int\|string, string\|Schema>` e `array<string, Component>`: tipi piu' precisi |
| Test con `->group('NOTIFY-*-INV-n')` | upstream | gli ID sono mappati in `docs/contracts/index.md` |
| `tests/Support/FakeTenantNotifyConfig.php` | da PHPStan | tipo piu' stretto se il gate passa |
| `lang/**` | unione: valori reali del locale, struttura una-chiave-per-riga e chiavi aggiunte dell'upstream | `lang/en/sms.php`, `it/sms.php`, `it/template.php`: locale (upstream ha placeholder "Missing Label", "(Plurale)", refuso `]`) |
| docs/.github/README | unione per contenuto, link verificati | dopo il codice |

### Consequences

- Good, because il boot torna verde e la convenzione Contract e' protetta da test.
- Bad, because chi aveva importato `*Interface` in codice esterno non versionato deve migrare (nessuno nel monorepo).

### Confirmation

`php -l`, PHPStan `Modules/Notify`, Pest `Modules/Notify/tests` (+ nuova guardia
`tests/Unit/Contracts/ContractsUseContractSuffixTest.php`).

## Acceptance Criteria

- [ ] 0 marker e 0 unmerged in Notify.
- [ ] Nessun `interface *Interface` in `Modules/Notify`.
- [ ] PHPStan `Modules/Notify` 0 errori; Pest Notify verde.
- [ ] Sprint key `Notify/merge-laraxot-dev-contract-not-interface` aggiornata in `docs/sprint-status.yaml`

## Esito

Codice, lang, test, composer: risolti. 3 `*Interface` eliminati, guardia `tests/Unit/Contracts/ContractsUseContractSuffixTest.php` 2 passed, `composer dump-autoload -o` (classmap stantia). PHPStan Notify+User+Xot: **0 errori**. Pest Action Telegram/WhatsApp/Provider: rifiutati da TestDatabaseGuard (DB remoto), non verificabili qui. phpmd: `tools/phpmd.phar` assente. **Residuo**: ~45 file docs/.github in conflitto; quasi tutti i riferimenti divergenti puntano a file inesistenti in entrambi i lati (rinomina di massa `-2`/`-3` contro nomi originali) → serve bonifica link, non scelta di lato. Merge non committato.

## Handoff docs (2026-12-02 09:43, claude → opencode)

Il sync ha committato e pushato il merge alle 09:36 (39ab9b0) con 36 file docs/.github con marker.
opencode li sta risolvendo (lock `bashscripts/lock/Notify-merge-laraxot-20261202.lock` ceduto). Criteri verificati:

- **Non toccare** `app/`, `lang/`, `tests/`, `composer.json`: gia' risolti e in HEAD (PHPStan 0 errori).
- Lato locale = rinomina di massa con suffissi `-2`/`-3` (`sync-remote-repo-coordination-2.md`); lato upstream = nomi originali.
  Quasi sempre **nessuno dei due file esiste**: la scelta di lato non serve, il link morto va tolto o ripuntato.
- `docs/digests/overflow-history.md` lato upstream contiene **JPEG binari** (`img/*.jpg.md`, byte NUL): unione per sezione
  scartando le sezioni binarie (script di riferimento usato per User/Xot: unione per titolo `### \`file\``).
- Indici (`docs/index.md`, `docs/adr/index.md`, `docs/contracts/*`): scegliere per **link esistenti** (lato upstream: 0 rotti in contracts e adr).
- Dopo: `git grep -lE '^(<<<<<<<|>>>>>>>)( |$)'` vuoto, commit con issue, `git pull --no-rebase` + push.
- (10:0x) Xot ha eliminato 21 ADR non numerati (d7fbbd38b): in `docs/llm-wiki/index.md` e `docs/ai-agents/project-docs-index.md`
  i link a `Xot/docs/adr/<nome-senza-numero>.md` vanno ripuntati al numerato (mappa nella story Xot 0181).
