# Issue #165 — registro accessi, QA avversaria terzo giro

REQ-27 (laraxot/module_quaeris_fila5#165). Stato di partenza 90%: retention
invalida non diventa un giorno, prune schedulato, letture per gestore.
Residui esterni invariati: retention da concordare con Viveracqua (oggi 365
giorni dichiarati), dichiarazione in offerta sulla visibilita' del
super-admin, prova del prune in produzione, censimento super-admin.

## Buchi trovati sul codice (test negativi prima del fix, rosso → verde)

- **Retention stringa/float/bool**: `AuthenticationLog::prunable()` leggeva
  con `config()->integer()`, che lancia su tipi non interi: da una cache
  config vecchia o da un override il prune schedulato crashava invece di
  non cancellare, e `config/retention.php` con lo stesso pattern impediva
  il boot. Ora valore grezzo validato: solo intero in [1, 36500] cancella,
  altrimenti `prunable()` seleziona zero righe e la config ricade sui 365.
  Il tetto tecnico (100 anni) vale anche per `LOG_RETENTION_DAYS`: un intero
  enorme produceva una soglia con anno negativo che il database non
  confronta, cioe' retention infinita in silenzio.
- **Data misurata**: il prune guardava `created_at`. Una riga con accesso
  vecchio ma scritta/importata oggi, o con `created_at` nullo, restava per
  sempre oltre la retention dichiarata. Ora `COALESCE(login_at, created_at)`:
  il logout senza `login_at` usa `created_at`; senza nessuna data la riga
  resta (eta' ignota, la cancellazione non si annulla).
- **Identificativo inutilizzabile**: un visualizzatore con id vuoto/zero
  finiva in `whereIn([''])` e su MySQL la stringa vuota si confronta come 0,
  leggendo le righe orfane `authenticatable_id = 0`. Stessa forma in
  `AuthenticationLogQueryAction`: chiave nulla diventava `whereNull(...)`.
  Ora id vuoto/zero/negativo/soli spazi = nessuna riga, in entrambe.
- **PII nei log applicativi**: `LogoutListener` loggava
  `$e->getMessage()` e il trace; il messaggio di una QueryException contiene
  i bindings interpolati (IP, user agent), copiandoli fuori dal registro
  ristretto per gestore e fuori dalla sua retention, vanificando il
  mascheramento #49 a valle. Ora nei log va solo la classe dell'eccezione,
  con guardia statica sui listener del registro.

IP e user agent restano colonne del registro (e' la tracciabilita' REQ-27),
leggibili solo nello scope per gestore e cancellati dalla retention: non
vengono scritti in chiaro in nessun log applicativo.

## Verifiche

Pest mirati eseguiti nel worktree: feature #165 (statistiche/prune/audit +
visibilita' per gestore), guardia lettori, knob retention, contratto scope.
php -l sui file toccati.

## Percentuale proposta

90% → 92%: lato codice i criteri sono soddisfatti e i buchi avversari sopra
sono chiusi con test; il resto non e' codice (retention concordata,
dichiarazione offerta, prova produzione). Non chiudibile da qui.
