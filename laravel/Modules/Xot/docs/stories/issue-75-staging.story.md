---
title: "Ambiente di staging separato e dati sintetici"
github_issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: external-blocked
date: 2026-12-11
owner_module: Xot
requirements:
  - REQ-37
  - REQ-38
---

# Issue #75 — Staging separato e dati di test senza dati personali

## Contesto

REQ-37/38: ambiente di staging/test logicamente separato dalla produzione per configurazione,
integrazione e collaudo; niente dati personali reali in sviluppo/test salvo autorizzazione del
gestore con misure di protezione.

**Stato verificato (2026-12-11, batch B8c):**
- Separazione oggi per host e tenant (`config/<host>/`), non per ambiente: nessun deploy/compose
  di staging nel repo.
- Locale: `.env.testing` presente con database dedicati
  (`DB_DATABASE=quaeris_data_test`, `DB_DATABASE_LIMESURVEY=quaeris_limesurvey_test`,
  utente `quaeris_user_test`) — separati dai DB applicativi, ma sullo stesso server MySQL.
- CI: workflow `.github/workflows/test.yml` con MySQL usa-e-getta nel job (issue #62: la CI «non
  gira» — stato da ricontrollare in integrazione).
- Non è verificabile da questo batch se i DB `*_test` contengano dati personali reali
  (vietato l'accesso DB in batch) né se l'account test possa eliminare DB altrui.

## Decisione

**external-blocked per il provisioning; deliverable doc in questo batch.** Creare uno staging
vero (host, database, credenziali separati) è un'operazione infrastrutturale fuori dal codice:
richiede hosting decision (#73/#69) e accesso al server. Inventare nel repo un compose di
staging non verificato darebbe falsa evidenza. Il deliverable onesto è il runbook di
provisioning e generazione dati sintetici qui sotto, più la verifica locale già possibile
(credenziali test separate nei nomi DB/utente in `.env.testing`).

**Runbook staging (da eseguire a sblocco hosting):**
1. Host separato (o stesso host, vhost+DB+utente distinti): `staging.<dominio>`, database
   `quaeris_staging`, `quaeris_limesurvey_staging` — mai gli stessi della produzione.
2. Utenti DB con privilegi solo sui propri database (`GRANT ... ON quaeris_staging.*`,
   `quaeris_limesurvey_staging.*`); nessun `DROP DATABASE` su schema altrui. Rotazione delle
   credenziali già condivise in `.env.testing` storici (password riusate tra ambienti).
3. Deploy dal branch `dev` (mai dalla produzione), migrazioni + seed sintetici, smoke test
   login/MFA/export prima del via libera alla promozione.
4. **Generazione dati sintetici**: script dedicato (da scrivere a sblocco, non ora) che crea
   anagrafiche finte (nomi/codici fiscali generati), rilevazioni e risposte complete; oppure
   copia dalla produzione con anonimizzazione irreversibile (hash degli identificativi,
   rimozione email/telefoni) approvata dal gestore. Mai dump produzione → test in chiaro.
5. **Promozione**: configurazioni e nuove integrazioni si collaudano in staging; checklist in
   `docs/audit/runbook-dr.md` + questo runbook; rollback via `artisan down` con annuncio (#171).
6. **Caso eccezionale** (dati reali autorizzati): autorizzazione scritta del gestore, accesso
   limitato, cancellazione a fine collaudo, registrazione nel log manutenzioni (#171).

## Implementazione (questo batch)

- Questa story (include il runbook operativo sopra).
- Nessun codice modificato: `.env.testing` non va editato in batch (credenziali), lo staging
  non si provisiona da codice.

## Verifica

**Per integrazione centrale / a sblocco hosting:**
```bash
# 1. Utenti DB test limitati ai propri database (verifica su server, non in batch):
#    SHOW GRANTS per quaeris_user_test: solo quaeris_data_test.*, quaeris_limesurvey_test.*
# 2. Contenuto DB *_test: verificare assenza dati personali reali (conteggi su contacts/users)
# 3. CI: workflow test.yml verde (#62 dipendenza attiva)
```

## Blocco residuo esterno

**external-blocked** — serve:
1. Decisione hosting (#73/#69): dove vive lo staging, chi lo amministra.
2. Creazione host/DB/utenti separati + rotazione credenziali esposte (operazione server).
3. Verifica contenuto DB `*_test` (accesso DB vietato in batch).
4. CI funzionante (#62): senza CI verde, il «test» in staging locale non è un gate.

**Condizione di completamento:** staging raggiungibile con credenziali separate, dataset
sintetico generato da procedura scritta, promozione collaudata una volta end-to-end.

## Decisioni assunte

- Nessun compose/config di staging inventato nel repo finché l'hosting non è deciso.
- `.env.testing` locale: nomi DB/utente già separati — da completare con verifica GRANT e
  rotazione password a sblocco.
- Dati sintetici generati, mai dump produzione in chiaro su ambienti non autorizzati.
