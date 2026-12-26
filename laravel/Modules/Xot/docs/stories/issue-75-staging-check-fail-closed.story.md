---
title: "Issue #75 — xot:staging:check fail-closed su placeholder e connessioni non verificabili (REQ-37/38)"
issue: https://github.com/laraxot/module_quaeris_fila5/issues/75
status: implemented-local
date: 2026-12-16
owner: Xot
---

# Story — Staging separato: il check non dichiara isolato cio' che non ha verificato

## BMAD

- **Analyst**: parte repo gia' presente (`.env.staging.example` solo placeholder,
  `config/staging.php`, `xot:staging:check`, checklist promozione). Buchi avversari
  chiudibili da codice: copiare l'esempio senza compilarlo usciva 0 (placeholder in
  elenco produzione/host non riconosciuti, database col suffisso giusto); config senza
  connessioni verificabili usciva 0; host di produzione con porta/punto finale non
  riconosciuto; host read/write in lista ridotti a null dal comando; suffisso vuoto
  lasciava passare ogni database.
- **PM**: nessun ambiente reale toccato, nessun host/DB provisionato, nessuna credenziale
  creata o ruotata. Confine con #172 (dati test/PII nei DB *_test): qui solo il guard di
  configurazione staging; i gap di #172 restano loro (es. in worktree fresco
  `TestDatabaseGuardTest` muore in boot per `database/test_data.sqlite` assente).
- **Architect (fail-closed)**: `GetStagingViolationsByEnvironmentAction` resta pura;
  placeholder `__...__`, APP_KEY assente/placeholder, suffisso vuoto e zero connessioni
  verificabili sono violazioni. Il comando appiattisce host stringa/lista/read/write e
  passa APP_KEY. La configurazione non puo' provare GRANT, separazione fisica o assenza
  di dati reali: dichiarato nel docblock, non simulato.
- **Dev**: nessuna modifica a `.env.staging.example`/`config/staging.php` (gia' allineati),
  nessuna nuova dipendenza.
- **QA avversaria**: test rossi prima (placeholder, nessuna connessione, host con
  porta/punto, host in lista, suffisso vuoto) poi verdi; staging corretto resta a zero
  violazioni, sqlite/memoria saltati ma con almeno una connessione verificabile.

## Residui non chiudibili da codice

Decisione/costo hosting staging, provisioning host/DB/account con GRANT separati,
rotazione credenziali gia' esposte, verifica DB *_test sulle altre macchine (#172),
CI verde (#62), una promozione collaudata end-to-end. Issue non chiudibile al 100%
senza staging reale dimostrato.
