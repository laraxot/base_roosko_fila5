---
title: "Registro accessi: letture residue sulla dashboard e scheda utente, prune provato, lettura globale tracciata"
type: story
module: User
issue: "laraxot/module_quaeris_fila5#165"
req: "REQ-27"
status: implemented-pending-review
updated: 2026-12-16
---

# Story — #165, giro 2026-12-16

## Analyst / PM

Stato misurato sulla issue: prune schedulato (`routes/console.php`, 04:00
`model:prune`, 04:15 `activitylog:clean --force`), retention unica
`LOG_RETENTION_DAYS` default 365, scope per gestore su risorsa, elenco
recente, grafico e statistiche utente, append-only in policy. Restano due
decisioni non tecniche: retention concordata con Viveracqua e dichiarazione
in offerta su cosa vede l'amministratore di sistema. Questo giro chiude le
letture residue trovate auditando **tutti** i lettori di `AuthenticationLog`,
non solo i quattro nominati, e implementa l'opzione B dell'ultimo commento
in issue (traccia delle letture globali), reversibile se l'offerta sceglie A.

Criteri di accettazione:

1. Chi vede cosa: ogni lettura del registro (elenchi, conteggi, grafici,
   scheda singolo utente) è ristretta al gestore del visualizzatore;
   super-admin globale; anonimo niente. Aggregati senza dimensione gestore
   (Pulse) solo super-admin.
2. Retention/prune: cancellazione solo oltre la retention dichiarata,
   provata da test; nessuna modifica a schedule o valore (decisione esterna).
3. Audit: la lettura globale del super-admin lascia una riga in
   `activity_log` senza contenuti del registro.
4. Nessun indebolimento: policy append-only intatta, permessi invariati.

## Architect (Laraxot / Filament 5, second brain)

- La restrizione vive in un solo posto, `ScopeAuthenticationLogsToViewerAction`.
  Statistics/history la ereditano dal trait condiviso `GetLoginLogQuery`
  (query nasce ristretta, fail-closed senza utente), non da filtri copiati
  nei widget: la stessa query in quattro copie era già il difetto della
  story 200.
- Pulse non ha dimensione gestore: per i non super-admin gli intervalli
  1h/6h/24h/7d si calcolano dal registro filtrato (nuova granularità
  `hour` in `GetLoginHistoryAction`), non si nasconde il widget.
- RelationManager scheda utente: `canViewForRecord` = gate esistente
  (`viewAny`) **e** (super-admin | proprietario | log dentro lo scope);
  azioni edit/delete rimosse (append-only anche nell'interfaccia).
- Audit in `LogAuthenticationLogAccessAction`, chiamato da mount di
  lista/dettaglio risorsa; solo super-admin, causer + contesto, niente PII.

## Dev — file

- `Actions/Login/Concerns/GetLoginLogQuery.php`, `GetLoginStatsAction.php`,
  `GetLoginHistoryAction.php` (viewer + granularità hour)
- `Filament/Widgets/Pulse/LoginWidget.php` (Pulse solo super-admin)
- `Filament/Resources/UserResource/RelationManagers/AuthenticationLogsRelationManager.php`
- `Actions/Activity/LogAuthenticationLogAccessAction.php` (nuova) +
  mount in `ListAuthenticationLogs` / `ViewAuthenticationLog`
- Test: guardia lettori estesa, `GetLoginHistoryActionTest` con viewer
  super-admin, nuovo `Issue165AuthenticationLogStatsPruneAuditTest`

## QA avversaria

- Gestore A apre scheda utente B: tab nascosta (scope vuoto per B).
- Anonimo/console: statistics total 0, history vuota — fail-closed, nessun
  chiamante console esiste (solo widget dashboard/Pulse).
- Prune: riga 400 giorni cancellata, riga 10 giorni resta, retention 365.
- Audit: super-admin +1 riga, non super-admin e anonimo +0; proprietà solo
  `context`/`scope`.
- Residui noti: retention da concordare (esterna), dichiarazione in offerta,
  prova in produzione (volume registro, giro prune osservato), censimento
  super-admin (#72). Tab collega senza log ancora nascosta finché non esiste
  un log visibile: scelta dichiarata nel codice.

## Secondo giro (2026-12-16 sera, swarm 165b): retention fail-closed

QA avversaria sulla retention, non sulle letture (gia' chiuse e provate nel
giro precedente). Il buco: `max(1, (int) env('LOG_RETENTION_DAYS', 365))`
trasformava un valore invalido — `0`, negativo, non numerico, vuoto — in
**1 giorno**, la retention piu' distruttiva possibile: un refuso in `.env`
avrebbe fatto cancellare quasi tutto il registro degli accessi e
dell'attivita' al primo giro schedulato (04:00/04:15), in silenzio e senza
annullamento. Stesso difetto in `Modules/User/config/retention.php`
(`max(1, ...)`), e `AuthenticationLog::prunable()` senza difesa: con config
a runtime `<= 0` (cache vecchia, override) la soglia cadeva oggi o nel
futuro e il prune selezionava tutto.

Correzioni, in tre strati:

1. `laravel/config/activitylog.php` e `config/localhost/activitylog.php`:
   `filter_var(..., FILTER_VALIDATE_INT, min_range 1)`; invalido ricade sui
   365 giorni dichiarati, l'unico valore concordato finora. Un valore valido
   (es. 30) resta rispettato: la decisione del titolare non si tocca.
2. `Modules/User/config/retention.php`: valore non positivo a monte ricade
   su 365 invece di diventare 1.
3. `AuthenticationLog::prunable()`: retention `< 1` a runtime seleziona
   zero righe (`1 = 0`). Tenere le righe un giro in piu' e' reversibile,
   cancellarle no.

Prove: nuovo caso in `Issue165AuthenticationLogStatsPruneAuditTest`
(retention 0 e -30: prune seleziona 0 righe, la riga di 400 giorni resta),
guardia `LogRetentionKnobTest` aggiornata alla forma fail-closed, parsing
env verificato su `0/-5/abc/30/365.0/vuoto`. Pest mirati verdi (registro,
visibilita' per gestore, knob, schedule, lettori, scope). PII: nessuna
nuova scrittura di log in questo giro; la traccia di lettura globale resta
senza contenuti del registro (contesto e scope soltanto).

## Conteggio onesto: 90% (da 85%)

Il codice e le prove in repo sono completi: visibilita' per gestore su ogni
lettore, append-only, prune schedulato e provato, retention fail-closed,
lettura globale tracciata, censimento super-admin disponibile come comando
(`quaeris:censimento-bypass`, #72). Residui, tutti esterni a questo repo:

- retention da concordare con Viveracqua (il default 365 resta finche' non
  decidono; cambiarlo e' una riga di `.env`, ora senza rischio di refuso
  distruttivo);
- dichiarazione in offerta su cosa vede l'amministratore di sistema
  (opzione B implementata e reversibile se l'offerta sceglie A);
- prova in produzione: volume reale del registro, un giro di prune
  osservato, censimento super-admin eseguito sull'ambiente vero.
