---
title: "Staging separato e dati sintetici — runbook e richiesta formale"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-37
  - REQ-38
---

# Issue #75 — Staging separato e dati sintetici

## Contesto

REQ-37/38: ambiente staging/test logicamente separato dalla produzione per integrazione e
collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione.

**Stato misurato (2026-12-11):**
- Audit esistente: `docs/audit/issue-75-staging-and-synthetic-data-audit.md` (external-blocked, evidence-needed)
- CI usa MySQL effimero nel job (`.github/workflows/test.yml`), ma non gira (#62)
- Nessun host/database staging persistente separato dalla produzione
- Database `*_test` sullo stesso server, account con privilegi ampi (incidente 2026-10-20: test ha ricreato `quaeris_data_test`)
- Factory/seeder esistono ma non garantiscono assenza PII reali
- `.env.testing` assente; `.env.example` e `.env` presenti
- Nessun runbook promozione staging → produzione

## Decisione

**external-blocked.** Non si può provisionare infrastruttura dal repo. Deliverable di questo batch:
1. Runbook operativo in `Modules/Xot/docs/runbook-staging-synthetic-data.md` (creato qui)
2. Template richiesta formale al provider hosting per staging dedicato
3. Procedura dati sintetici (utilizzando factory esistenti, NO dump produzione)
4. Test Pest esistente per "no real emails in factory/seeder" (non duplicato)
5. Matrice REQ-37/38 aggiornata — proposta in SHARED-FILE PROPOSALS (docs/contracts/)

## File creati

- `Modules/Xot/docs/runbook-staging-synthetic-data.md` — runbook completo
- `Modules/Xot/docs/templates/richiesta-staging-dedicato.md` — template formale

**File esistenti (non duplicati):**
- `docs/audit/issue-75-staging-and-synthetic-data-audit.md` — audit (evidenza non dimostrata)
- `docs/audit/maintenance-log.md` — registro manutenzioni
- `Modules/Quaeris/database/factories/` — factory Customer, Contact, SurveyPdf
- `Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` — test no PII in factory

## Runbook sintetico

Vedi `Modules/Xot/docs/runbook-staging-synthetic-data.md` (contenuto sotto).

## Template richiesta formale (staging dedicato)

Vedi `Modules/Xot/docs/templates/richiesta-staging-dedicato.md`.

## Verifica

**Per integrazione centrale:**
```bash
# Nessun codice da lanciare (external-blocked).
# Quando staging è provisionato:
# 1. Verificare host/database separati
# 2. Eseguire test no-PII
# vendor/bin/pest Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php
```

## Blocco residuo esterno

**external-blocked** — serve:
1. Hosting provider: host/database staging separati con credenziali dedicate
2. Rotazione credenziali già esposte (account DB test con privilegi ampi)
3. CI funzionante (#62)
4. Runbook promozione verificabile (oggi solo `deploy.sh` che crea symlink asset)

**Condizione di completamento:** staging persistente separato, database con credenziali distinte,
dati sintetici verificati no-PII, runbook promozione documentato.

## Decisioni assunte

- NO dump produzione per staging: solo factory/seeder sintetici
- Test no-real-email esiste già (non duplicato)
- Runbook in modulo Xot (owner infra), non Quaeris
- Matrice REQ-37/38: proposta in SHARED-FILE PROPOSALS
