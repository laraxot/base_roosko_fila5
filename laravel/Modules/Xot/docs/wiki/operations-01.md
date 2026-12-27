# operations-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/issue-167-uptime-runbook-and-provider-request.md`

---
document_type: note
updated: 2026-12-16
title: "Issue #167 — Runbook uptime e richiesta formale al fornitore"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/167
status: external-blocked
owner: Xot
related_story: docs/stories/issue-167-health-history-and-uptime-evidence.story.md
---

# Issue #167 — Runbook uptime e richiesta formale al fornitore

REQ-29: disponibilità ≥ 99,5% annua escluse le manutenzioni programmate comunicate
(43,8 ore di fermo tollerate/anno). La parte infrastrutturale non si implementa dal repo:
si ottiene per iscritto. Serve un osservatore fuori dal server che conservi la misura per
almeno 13 mesi e un metodo di calcolo dichiarato accanto al dato.

## Stato verificato

- Check registrati all'avvio (`XotServiceProvider` + `GetHealthChecksAction`), non più solo
  dal pulsante del pannello.
- Scheduling in `laravel/routes/console.php`: `health:check` ogni 5 minuti, heartbeat
  scheduler ogni minuto, battito coda (`health:queue-check-heartbeat`) ogni minuto e
  `model:prune` giornaliero sulla storia (400 giorni).
- I controlli su Redis/Horizon esistono solo se l'applicazione li usa (cache/coda/sessione
  Redis; Horizon solo con pacchetto installato e coda Redis) e Flare solo con
  `HEALTH_FLARE_PROJECT_ID`/`HEALTH_FLARE_API_TOKEN`: senza, `/health` restava a 503 per
  configurazioni che non riguardano il guasto (`GetHealthChecksAction`).
- Endpoint per monitor esterno: `GET /health` (esito dei check salvati), accanto a `/up`.
- Storico: `config/health.php:31` conserva 400 giorni di default (oltre i 13 mesi richiesti);
  test esistente `HealthChecksScheduleTest` congela il minimo di 395 giorni.
- Residui: `HEALTH_ALERT_EMAIL` default `ops@example.com` (`config/health.php:79`), ma in
  produzione il segnaposto fa fallire `ContinuityAlertingCheck`, quindi `/health` lo dice;
  nessun monitor di uptime esterno configurato (la parola `uptime` non compare nei config).

## Metodo di calcolo della disponibilità dichiarata

Definito in `docs/audit/metodo-calcolo-disponibilita.md` (radice del
monorepo): sorgente = monitor esterno su `GET /health`; le finestre escluse
si tolgono dal numeratore e non dal denominatore; si esclude l'intervallo
dichiarato, non quello effettivo; due decimali **troncati**; periodo = 12
mesi contrattuali. La tabella 1 di quel documento è la specifica del monitor
da passare al fornitore. Il metodo va scritto accanto al dato in ogni report
mensile.

## Template di richiesta formale al fornitore di hosting

> Oggetto: evidenza di disponibilità piattaforma — requisito di gara 99,5% annuo
>
> In riferimento al capitolato (REQ-29: disponibilità non inferiore al 99,5% su base annua,
> escluse le finestre di manutenzione programmata preventivamente comunicate), chiediamo:
> 1. disponibilità garantita su base annua e obiettivo contrattuale;
> 2. finestre e criteri di esclusione per la manutenzione programmata;
> 3. penali o rimedi in caso di mancato raggiungimento;
> 4. metodo di misura adottato (sorgente, intervallo di campionamento, arrotondamenti);
> 5. disponibilità a fornire report mensile/annuale della misura.
> La risposta sarà allegata all'offerta tecnica.

## Condizione di completamento (blocco esterno)

Monitor esterno attivo su `/health` con storico ≥ 13 mesi e report mensile con gli intervalli +
SLA scritto del fornitore allegato all'offerta + `HEALTH_ALERT_EMAIL` reale in produzione.
Il metodo è pubblicato (`docs/audit/metodo-calcolo-disponibilita.md`).
Fino ad allora l'issue resta aperta come external-blocked; nessun codice aggiuntivo nel repo.


---

## Fonte: `docs/runbook-staging-synthetic-data.md`

---
title: "Runbook staging separato e dati sintetici"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
requirements:
  - REQ-37
  - REQ-38
---

# Runbook Staging Separato e Dati Sintetici

Issue: module_quaeris_fila5#75. Contratto: `docs/contracts/001-requisiti-gara.md`, REQ-37, REQ-38.
Stato: **external-blocked** — infrastruttura non provisionabile dal repo.

## Obiettivo

Avere un ambiente staging:
1. Host, database, credenziali **separati** dalla produzione
2. Dati **sintetici** (no PII reali) generati da factory/seeder
3. Procedura di promozione staging → produzione documentata
4. Account DB test con privilegi **solo** sui propri database

## Infrastruttura richiesta (al provider hosting)

| Risorsa | Produzione | Staging (richiesto) |
|---|---|---|
| Host database | `db-prod` | `db-staging` (separato) |
| Database dati | `quaeris_data` | `quaeris_data_staging` |
| Database utenti | `quaeris_users` | `quaeris_users_staging` |
| Database LimeSurvey | `quaeris_survey` | `quaeris_survey_staging` |
| Account DB | ampio (incidente 2026-10-20) | **solo** privilegi sui `*_staging` |
| Credenziali | `.env` | `.env.staging` (non tracciato) |

## Dati sintetici

**Regola:** MAI dump produzione. Solo factory/seeder.

```bash
# Generazione dati staging (da eseguire DOPO provisioning staging)
php artisan migrate --force --path=laravel/Modules/Quaeris/database/migrations
php artisan db:seed --class=QuaerisDatabaseSeeder
# Le factory generano dati sintetici: nomi casuali, email @example.com, telefoni faker
```

**Factory esistenti (Modules/Quaeris/database/factories/):**
- `CustomerFactory` — nome gestore, slug, email admin
- `ContactFactory` — nome, email, mobile_phone, attribute_1..14 (sintetici)
- `SurveyPdfFactory` — titolo, pdf_view, question_filter
- `ChartFactory` — configurazioni grafici

**Test esistente (non duplicato):**
`Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` verifica email @example.com in factory/seeder.

## Promozione staging → produzione

Runbook (da verificare quando staging esiste):

1. **Pre-deploy**: test completi su staging (`vendor/bin/pest`, PHPStan L10, Pint)
2. **Configurazione**: diff `.env.staging` vs `.env` (solo host/db/cred, stesso codice)
3. **Deploy**: `deploy.sh` su produzione (crea symlink asset, non riavvia servizio)
4. **Post-deploy**: smoke test API + dashboard su produzione
5. **Rollback**: `deploy.sh rollback` se smoke test fallisce

## Sicurezza

- Rotazione immediata credenziali account DB test con privilegi ampi (incidente 2026-10-20)
- `.env.staging` non tracciato in git; distribuito via canale sicuro
- Accesso staging: solo IP allowlist / VPN, non pubblico

## Template richiesta formale

Vedi `Modules/Xot/docs/templates/richiesta-staging-dedicato.md`.


---

## Fonte: `docs/wiki/troubleshooting/git-merge-conflict-inventory.md`

---
created: 2026-04-28
---

# Git Conflict Inventory

- Date: 2026-04-28
- Owner: Modules/Xot
- Files with conflict markers: 66

## Files

- docs/ai-prompt-fundamental.md
- docs/base-model.md
- docs/chartjs-datalabels-xot-integration.md
- docs/code-quality-improvements-summary-.md
- docs/common-filament-trait-conflicts-2-1.md
- docs/comprehensive-chart-pdf-guide.md
- docs/comprehensive-code.md
- docs/comprehensive-improvement-recommendations.md
- docs/consolidated/code-quality-2-1.md
- docs/consolidated/testing-best-practices-uppercase-1.md
- docs/contracts-and-interfaces.md
- docs/documentation-rules-1-1.md
- docs/dry-kiss-model-refactoring-.md
- docs/filament-4-laraxot-e5a872.md
- docs/filament-4-laraxot-rules-conflict-e5a872.md
- docs/filament-best-practices-1-1.md
- docs/filament-charts.md
- docs/filament-class-extension-rules-violations-sumy.md
- docs/filament-class-extension-rules.md
- docs/filament-installation-and-charts.md
- docs/filament-nesting-best-practices.md
- docs/filament/infinite-loop-getstepbyname-fix-1.md
- docs/filament/infinite-loop-getstepbyname-fix-2.md
- docs/file-structure-philosophy.md
- docs/file-structure.md
- docs/final-code-quality-summary.md
- docs/fixes/relationx-sqlite-cross-database-fix.md
- docs/gap-missings.md
- docs/hasxtable-visibility.md
- docs/laraxot-architecture.md
- docs/laraxot.md
- docs/lessons-learned-1-1.md
- docs/lessons-learnedmerge-conflicts-1.md
- docs/limesurveyatabase-commands.md
- docs/limesurveyatabaseeepive.md
- docs/magic-properties-summary-.md
- docs/mcp-claude-code-configuration.md
- docs/mcp-database-tools.md
- docs/mcp-for-architecture.md
- docs/mcpatabase-tools.md
- docs/merge-conflict-resolution-1-1.md
- docs/missing-traits-and-improvements-2-1.md
- docs/missing-traits-and-improvements.md
- docs/model-inheritance-audit-2-1.md
- docs/model-inheritance-audit.md
- docs/models/dry-kiss-analysis.md
- docs/models/model-architecture.md
- docs/module-architecture-analysis.md
- docs/moduleocumentation-standard.md
- docs/package-discovery-philosophy.md
- docs/performance/large-dataset-import-guidelines.md
- docs/phpstan-analysis-.md
- docs/phpstan-batch-nov.md
- docs/phpstan-final.md
- docs/phpstan-fixes-summary-2-1.md
- docs/phpstan-january-final-summary.md
- docs/phpstan-level-10-dry-kiss-analysis-.md
- docs/phpstan-sumy.md
- docs/project-best-practices-2.md
- docs/property-exists-elimination-philosophy.md
- docs/property-exists-elimination-report.md
- docs/property-exists-elimination.md
- docs/super-mucca-optimization.md
- docs/theme-vestito.md
- docs/widget-implementation-rules-2-1.md
- docs/widget-implementation-rules.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.