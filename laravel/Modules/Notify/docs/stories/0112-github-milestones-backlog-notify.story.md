---
document_type: story
updated: 2026-12-16
title: "Backlog GitHub di Notify: 10 milestone, ognuna con >=10 issue e >=10 discussion fondate sul codice"
status: review
date: 2026-12-02
module: Notify
epic: governance/backlog
related:
  - ./0019-merge-laraxot-dev-contract-not-interface.story.md
qmd: "notify github milestones issues discussions backlog audit mail sms telegram whatsapp push template i18n filament sicurezza test docs merge"
---

# Backlog GitHub di Notify

## Context and Problem Statement

`laraxot/module_notify_fila5` aveva 4 milestone vuote, 24 issue senza milestone e 9 discussion. L'utente chiede almeno
10 milestone, ognuna con almeno 10 issue e 10 discussion. Come farlo senza produrre rumore?

## Decision Drivers

- Ogni issue nasce da un problema verificato nel codice (path:riga), non da un elenco generico.
- Le discussion sono domande di design aperte, non duplicati delle issue.
- GitHub non collega discussion e milestone: serve una convenzione esplicita.

## Considered Options

1. Issue generate da template generici (rapido, ma rumore).
2. **Audit del modulo in parallelo per area, poi issue/discussion con evidenze** (scelta).

## Decision Outcome

Chosen: **opzione 2**. Milestone: Q1-Q4 esistenti + M5 Mail, M6 SMS, M7 Telegram/WhatsApp/Push, M8 Template e i18n,
M9 Filament admin, M10 Merge e igiene repo. Discussion legate con prefisso `[Mn]` nel titolo e link nella descrizione
della milestone. Le issue esistenti vengono assegnate alla milestone pertinente.

### Consequences

- Good, because il backlog diventa navigabile per area.
- Bad, because 200 elementi richiedono triage periodico.

### Confirmation

- `gh api repos/laraxot/module_notify_fila5/milestones` → >=10, ciascuna `open_issues+closed_issues >= 10`.
- GraphQL: >=10 discussion per prefisso `[Mn]`.

## Esito

(in corso)

## Coordinamento

- 09:56Z claude-opus-5.5 crea M5-M10 (5-10). 09:58Z un altro agente crea Q5-Q10 (11-16) con aree sovrapposte:
  Q7 Mail = M5, Q8 SMS = M6, Q5 Telegram + Q6 WhatsApp = M7, Q9 Merge = M10; Q10 Tenancy e' nuova.
- Lock: `bashscripts/lock/Notify-github-backlog.lock`. Prima di creare issue in una milestone, scrivere qui quale si prende.
- 10:07Z: opencode esegue `/tmp/opencode/notify_github_seed.py`: 108 issue create dalle 09:00Z e un terzo set di
  milestone (17-22). claude-opus-5.5 NON crea issue/discussion per non duplicare. Audit claude (5 aree, 10 milestone,
  194 problemi con path:riga + 123 domande di design) in scratchpad di sessione `audit-*.json`: disponibili per il
  confronto/dedup con quanto creato da opencode. Milestone 5-10 (claude) vuote: da chiudere se il backlog resta a opencode.
- 10:25Z claude: milestone canoniche = 1-4 + 17-22 (10). Issue di 11-15 spostate (11,12->20; 13->19; 14->18; 15->17);
  milestone 5-16 chiuse (non cancellate) con descrizione "duplicato confluito".
- 10:38Z claude: script `notify_backlog.py` crea 134 issue nuove dall'audit (path:riga), 25 commenti di evidenza su issue
  gia' esistenti (nessun duplicato), 14 doppioni interni scartati.
- 10:28-10:38Z altri agenti: ~90 discussion opencode (Ideas, senza prefisso milestone) + discussion generiche `[MS1]`
  (General). Discussion claude (109) SOSPESE per non duplicare: serve decidere come legarle alle milestone.
- Progressioni (`provtv/module_progressioni_fila5`): lock copilot-cli 10:20Z + opencode `progressioni_issues.py` attivi,
  20 milestone gia' create (P1-P10, Q1-Q4, M1-M6). claude non interviene (lock).

## Decisione discussion (2026-12-02, delegata dall'utente)

Censimento: 210 discussion. Le 100 `Ideas` di opencode (#534-#668) sono domande vere con contesto e
opzioni, gia' 10 per ognuna delle 10 milestone aperte (link alla milestone nel corpo). Le 100 `[MSn]`
(#684-#926) sono un template generico ripetuto ("Allineamento approccio", "Piano di rilascio"...).

- Rinominate le 100 `Ideas` col prefisso `[Qn]` della milestone (le discussion non si collegano alle milestone: la convenzione e' il prefisso).
- Chiuse (reason OUTDATED, reversibile, non cancellate) le 100 `[MSn]` generiche: rumore senza contenuto, coperte dalle domande tematiche.
- Nessuna nuova discussion creata da `notify_backlog.py` (guardia `ALLOW_DISC` rimossa): sarebbero doppioni.
- Le discussion precedenti (#37-#85) restano come sono.

## Esito (2026-12-02)

- Milestone aperte: 10 (Q1-Q4 = #1-#4, Q5-Q10 = #17-#22); le 12 vuote o duplicate (#5-#16) sono chiuse.
- Issue per milestone (aperte+chiuse): Q1 35, Q2 43, Q3 28, Q4 30, Q5 26, Q6 27, Q7 52, Q8 46, Q9 27, Q10 10. Tutte >= 10.
- `notify_backlog.py`: 134 issue create dagli audit, 25 commenti su issue esistenti, 0 errori (12 attese per il rate limit secondario).
- Discussion: 100 rinominate `[Qn]` (10 per milestone), 100 `[MSn]` generiche chiuse come OUTDATED, nessuna nuova creata. Totale aperte 110.
- Problemi gravi dagli audit, ora tracciati come issue: open redirect nel tracking, XSS nelle anteprime, NotificationLog senza policy e tenant, Esendex senza TLS, config `notify.*` letta come `sms.*`/`telegram.*` (Telegram non invia), un test che svuota `notification_templates`.
