---
title: "Richiesta formale: ambiente staging dedicato"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
requirements:
  - REQ-37
  - REQ-38
---

# Richiesta formale: Ambiente Staging Dedicato

Da inviare al provider di hosting / responsabile infrastruttura.

## Oggetto

Provisioning ambiente staging dedicato per piattaforma Quaeris (REQ-37, REQ-38 capitolato Viveracqua).

## Richiesta

Si richiede la creazione di un ambiente staging **separato** dalla produzione con:

1. **Host database separato** (non stesso server): `db-staging` vs `db-prod`
2. **Tre database dedicati** con nomi `*_staging`:
   - `quaeris_data_staging` (dati applicativi: customer, survey, contatti, risposte)
   - `quaeris_users_staging` (utenti, ruoli, permessi, tenant)
   - `quaeris_survey_staging` (LimeSurvey: sondaggi, domande, risposte)
3. **Account database con privilegi minimi**:
   - `GRANT ALL ON quaeris_*_staging.* TO 'quaeris_staging'@'%';`
   - **NESSUN** privilegio su database produzione
4. **File ambiente**: `.env.staging` (non tracciato in git) con:
   - `APP_ENV=staging`
   - `DB_HOST=db-staging`
   - `DB_DATABASE=quaeris_data_staging`
   - `DB_DATABASE_USERS=quaeris_users_staging`
   - `DB_DATABASE_SURVEY=quaeris_survey_staging`
   - `DB_USERNAME=quaeris_staging`
   - `DB_PASSWORD=<generata>`

## Motivazione

- REQ-37: "ambiente di staging/test logicamente separato dalla produzione per configurazione, integrazione e collaudo"
- REQ-38: "niente dati personali reali in sviluppo e test, salvo autorizzazione del gestore"
- Incidente 2026-10-20: test ha ricreato `quaeris_data_test` su server condiviso
- CI attuale usa MySQL effimero nel job — non è staging persistente per integrazione end-to-end

## Verifiche post-provisioning

1. Connessione da rete staging: `php artisan migrate --env=staging` OK
2. Seeder sintetico: `php artisan db:seed --env=staging` → dati @example.com, no PII reali
3. Test no-real-email: `vendor/bin/pest Modules/Quaeris/tests/Feature/Gara/TestDataHasNoRealEmailsTest.php` passa
4. Accesso negato a DB produzione dall'account staging

## Contatto

Responsabile piattaforma Quaeris — canale operativo dedicato.
