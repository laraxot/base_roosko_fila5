---
title: "Issue #165 — registro accessi, QA avversaria quarto giro"
document_type: story
status: review
updated: 2026-12-17
module: User
issue: https://github.com/laraxot/module_quaeris_fila5/issues/165
---

# Issue #165 — registro accessi, QA avversaria quarto giro

REQ-27 (laraxot/module_quaeris_fila5#165). Stato di partenza 92%:
retention fail-closed, prune schedulato, letture per gestore, lettura
globale tracciata. Residui esterni invariati: retention da concordare
con Viveracqua (oggi 365 giorni dichiarati), dichiarazione in offerta
sulla visibilita' del super-admin, prova del prune in produzione,
censimento super-admin. Nessun pruning reale in questo giro. Story
gemella del cluster in Quaeris:
`0631-sollecito-e-registro-accessi-qa-avversaria-quarto-giro-19-165`.

## Buchi trovati sul codice (test negativi prima del fix, rosso -> verde)

- **Fuso di lettura**: le righe sono scritte con `now()`, naive nel fuso
  applicativo, ma `GetLoginStatsAction` assumeva UTC e convertiva i
  confini in UTC, e `GetLoginHistoryAction` calcolava fine e bucket in
  UTC: fra mezzanotte e l'una locali «oggi» risultava zero e la storia
  oraria tagliava le prime ore del giorno (il test esistente sulle
  statistiche era rosso a quell'ora). Ora
  `GetLoginLogQuery::loginMonitoringTimezone()` ricade sul fuso
  applicativo validato, i confini si confrontano nella scala naive
  della colonna, la storia converte `since` nella stessa scala e
  `BackfillLoginPulseCommand` non assume piu' `login_at` in UTC.
- **Login nel futuro lontano**: `AuthenticationLog::prunable()`
  misurava `COALESCE(login_at, created_at)`; una riga con `login_at`
  anni nel futuro e `created_at` vecchio oltre la retention non
  raggiungeva mai la soglia e restava per sempre, IP e user agent
  compresi. Ora un accesso piu' di un giorno nel futuro su una riga
  vecchia oltre la retention vale per l'eta' della riga; una riga
  recente con login nel futuro resta, perche' puo' essere sfasamento
  di orologio e la cancellazione non si annulla.
- **Id zero e morph**: `AuthenticationLogPolicy::view()` dava per
  proprio un log con `authenticatable_id` 0 a un visualizzatore con id
  0, senza permesso: le righe orfane erano di chiunque avesse id
  inutilizzabile. Stessa forma nel RelationManager della scheda utente,
  che confrontava solo l'id senza il tipo morph. Ora id
  vuoto/zero/negativo non e' nessuno, come nello scope per gestore, e
  il proprietario richiede stesso morph; il confronto e' sulla forma
  stringa, cosi' un intero letto come stringa dal driver non nega il
  proprio registro al proprietario.

## Verifiche

Pest mirati eseguiti nel worktree: feature #165 (visibilita',
statistiche/prune/audit con i 3 nuovi casi), guardie lettori e scope
User, storia accessi User (caso day con ora congelata a mezzogiorno:
prima dipendeva dall'orologio nelle prime tre ore del giorno).
php -l, Pint e PHPStan sui file toccati.

## Percentuale proposta

92% -> 93%: lato codice i criteri sono soddisfatti e i buchi avversari
sopra sono chiusi con test; il resto non e' codice (retention
concordata, dichiarazione offerta, prova produzione). Non chiudibile
da qui.
