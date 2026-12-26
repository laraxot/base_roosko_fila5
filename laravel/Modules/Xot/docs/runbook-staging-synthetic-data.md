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
