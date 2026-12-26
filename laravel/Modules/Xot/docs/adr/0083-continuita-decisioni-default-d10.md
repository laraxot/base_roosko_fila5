---
updated: 2026-12-17
title: "Continuita': default tecnici decisi da Rat-Man, evidenze esterne mai dichiarate"
document_type: decision
status: "accepted"
date: 2026-12-17
module: Xot
decision-makers: ["Rat-Man (delega di Marco del 2026-12-17: le decisioni le prende Rat-Man)"]
consulted: ["REQ-29, REQ-30, REQ-31, REQ-32, REQ-37, REQ-38", "docs/audit/runbook-dr.md", "docs/audit/metodo-calcolo-disponibilita.md"]
issues: ["laraxot/module_quaeris_fila5#73", "laraxot/module_quaeris_fila5#75", "laraxot/module_quaeris_fila5#167", "laraxot/module_quaeris_fila5#168"]
qmd: "ADR 0083 continuita decisioni default d10 quaeris issue 5 issue 73 issue 75 issue 167 issue 168"
---

# Continuita': default tecnici decisi, evidenze esterne mai dichiarate

## Context and Problem Statement

Quattro issue di gara restavano ferme su scelte tecniche che nessuno aveva
preso: retention e finestre del backup (#73), checklist e cadence dello
staging (#75), soglie del monitor e dello SLA (#167), calendario lavorativo
e budget di ripristino (#168). Marco ha delegato: «decidi te». Restano pero'
fatti che una decisione non crea: bucket UE, primo backup, restore provato,
host di staging, monitor esterno attivo, SLA firmato, contatti veri.

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "la decisione descritta di seguito", because le ragioni sono quelle dichiarate nelle sezioni di questo ADR e nel testo che segue.

I default stanno in `laravel/config/continuity.php`, configurabili da
ambiente, e li giudica `GetContinuityDecisionProblemsAction` (pura), agganciata
a `ContinuityAlertingCheck` in produzione: indebolirli sotto requisito da
`.env` fa fallire `/health` con il problema nominato.

- **Backup (#73)**: clean 01:00, run 02:00, monitor 03:00 Europe/Rome;
  retention 7 giorni tutto, 730 giornalieri, 104 settimanali, 24 mensili,
  2 annuali, nessun tetto di spazio che cancelli prima dei 24 mesi;
  eta' massima 1 giorno (RPO 24 ore); avviso spazio all'80%; obiettivo due
  copie in domini di guasto distinti; prova di restore almeno trimestrale
  in staging. `config/backup.php` legge le stesse variabili con pavimento:
  da ambiente la retention si alza, non si abbassa sotto REQ-32.
- **Staging (#75)**: checklist di promozione di nove voci (check verde, soli
  dati sintetici, niente credenziali di produzione, mail sink, migrazioni
  provate, smoke dei flussi critici, backup prima della promozione, piano di
  rollback, approvatore nominato) in `config/staging.php` e
  `config/continuity.php`; promozioni ordinarie mar-gio, hotfix solo con
  approvatore; dati sintetici rigenerati ogni 30 giorni, revisione accessi
  e prova restore ogni 90.
- **Monitor/SLA (#167)**: obiettivo 99,5% annuo; probe ogni 60 secondi su
  `/health`, fermo dal secondo campione consecutivo, almeno 2 punti di
  osservazione, storico almeno 395 giorni (default 400, pavimento in
  `config/health.php`); error budget avviso al 50%, critico all'80%; presa
  in carico alert 30 minuti, escalation a 120; report mensile entro il
  giorno 5 con gli intervalli; manutenzione ordinaria domenica
  03:30-05:30, max 2 ore, preavviso 48 ore.
- **DR (#168)**: RTO 12 ore lavorative, RPO 24 ore; presa in carico 30
  minuti, aggiornamenti ogni 120; target budget (non misure): presa in
  carico fornitore 60, applicazione 60, `mysql` 120, `user` 60,
  `limesurvey` 120, file 60, smoke inviti 30, smoke token 30 — totale 540,
  buffer 180 dentro le 720; calendario deciso lun-ven 09:00-18:00
  Europe/Rome in `quaeris.config.disaster_recovery.working_calendar`,
  sovrascrivibile da ambiente. I festivi restano da dichiarare
  (`DR_HOLIDAYS`): senza, `quaeris:dr:readiness` esce 1 nominandoli, come
  per impegno fornitore, misure e ultimo backup (10 dati mancanti senza
  nessun dato, non piu' 14: fuso, giorni e fascia ora hanno un default
  deciso).

### Consequences

- Good: nessuna issue resta ferma in attesa di una scelta tecnica; chi
  procura bucket, staging, monitor o SLA sa gia' con quali soglie deve
  configurarli, e una configurazione piu' debole si vede in `/health`.
- Bad: un default deciso puo' divergere dal contratto futuro (calendario,
  finestra di manutenzione): si corregge da ambiente, e la divergenza va
  registrata qui, non scoperta in verifica.
- Neutral: le percentuali delle issue non salgono per questa decisione:
  #73 70%, #75 65% (staging reale 0%), #167 50% (repo 100%), #168 50%.
  Salgono solo con le evidenze esterne.

### Confirmation

`Modules/Xot/tests/Unit/Health/ContinuityDecisionsTest.php`: default
coerenti, sabotaggi per area nominati, default consumati dalle config vive,
check di produzione rosso su decisione incoerente. `quaeris:dr:readiness`
senza dati elenca i 10 mancanti ed esce 1.
