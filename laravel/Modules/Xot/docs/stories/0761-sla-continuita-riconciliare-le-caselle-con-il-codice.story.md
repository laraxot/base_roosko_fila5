---
title: "SLA e continuita': riconciliare le caselle con il codice, e scrivere le richieste che non si implementano"
document_type: story
status: review
date: 2026-12-17
updated: 2026-12-17
module: Xot
issues:
  - laraxot/module_quaeris_fila5#167
  - laraxot/module_quaeris_fila5#168
  - laraxot/module_quaeris_fila5#169
  - laraxot/module_quaeris_fila5#170
  - laraxot/module_quaeris_fila5#171
  - laraxot/module_quaeris_fila5#172
  - laraxot/module_quaeris_fila5#190
  - laraxot/module_quaeris_fila5#62
  - laraxot/module_quaeris_fila5#73
  - laraxot/module_quaeris_fila5#75
related:
  - ../../../../docs/audit/richiesta-monitor-esterno-disponibilita.md
  - ../../../../docs/audit/canale-segnalazione-viveracqua.md
  - ../../../../docs/audit/metodo-calcolo-disponibilita.md
qmd: "sla continuita 167 168 169 170 171 172 190 62 73 75 monitor esterno disponibilita 99,5% richiesta preventivo canale segnalazione viveracqua ore lavorative scadenza incidente preflight blocked fatturazione actions"
---

# SLA e continuita': riconciliare le caselle con il codice

## Context and Problem Statement

Nove corsie notturne hanno corretto il codice; la mattina dopo il divario misurato era un
altro: **il codice e' spesso avanti rispetto al corpo delle issue**. Su questa corsia la
domanda vera era quante delle caselle aperte di SLA e continuita' fossero in realta' gia'
soddisfatte, e quante invece non siano implementabili per natura — perche' si ottengono per
iscritto da un fornitore o da una persona, non con un commit.

Il rischio da evitare era il contrario di quello di ieri: ieri sera sette chiusure proposte,
cinque sbagliate. Quindi: leggere tutte le caselle prima di dire qualunque cosa sullo stato,
e non proporre chiusure.

## Decision Drivers

* Una casella gia' vera lasciata vuota fa leggere male la percentuale, e una casella spuntata
  senza evidenza e' peggio: in gara vale come una dichiarazione.
* «Non fattibile da qui, serve il preventivo X» e' un risultato, ma solo se scritto con
  precisione: a chi si manda, che cosa deve tornare, che cosa si rifiuta.
* Un calcolatore senza punto d'ingresso e' lavoro perso nel momento in cui serve (cinque
  giorni per le controdeduzioni, art. 12).
* Il perimetro della corsia: `Xot/app/Actions/{Backup,Health}`, `Xot/app/Checks`, `docs/audit`,
  `Geo`, `Quaeris/app/Actions/Territory`. Altre quattro corsie lavorano sullo stesso albero.

## Considered Options

* Spuntare le caselle plausibili e aggiornare le percentuali dichiarate.
* Verificare ogni casella sul codice, spuntare solo quelle con evidenza riproducibile, e
  scrivere le richieste esterne come documenti pronti da inviare.
* Implementare i pezzi mancanti anche fuori perimetro, visto che il codice e' li'.

## Decision Outcome

Chosen option: "verificare, spuntare solo con evidenza, e trasformare in documenti le voci che
si ottengono per iscritto", because su questo blocco la terza categoria pesa piu' delle altre:
delle 27 caselle aperte fra #167, #168, #169, #170, #171, #172, #73, #75 e #62, **una sola**
si e' rivelata gia' vera (il titolo di #62, gia' corretto da tempo), e tutte le altre sono
evidenze esterne o lavoro fuori perimetro.

- **#167**: nessuna casella spuntata. Il residuo di codice noto — il calcolatore di
  disponibilita' senza punto d'ingresso — **era gia' stato chiuso** da un'altra corsia
  (`xot:availability:calculate`, registrato: verificato in `php artisan list`), quindi non e'
  stato rifatto. Verificata invece la premessa della tabella 1: `/health` tocca davvero il
  database, perche' il result store configurato e' `EloquentHealthResultStore`
  (`config/health.php:24-32`); con uno store su file la stessa rotta non lo toccherebbe.
  Scritto `docs/audit/richiesta-monitor-esterno-disponibilita.md`: la tabella 1 diventa una
  richiesta di preventivo pronta da inviare, con la dichiarazione da far firmare, la tabella
  «cosa si rifiuta e perche'» e le quattro date da registrare. Dentro c'e' un dettaglio
  operativo che nessuno aveva scritto: `/health` ha `throttle:60,1`, quindi un monitor troppo
  frequente da un solo IP prende **429** e lo conterebbe come fermo del servizio.
- **#168**: nessuna casella spuntata. Scritto `docs/audit/canale-segnalazione-viveracqua.md`
  con le quattro domande da concordare, il modulo da allegare all'offerta e la mappa dei
  valori concordati sulle variabili `DR_*`. Misurato un residuo di codice **fuori perimetro**:
  `GetRestoreDeadlineByWorkingCalendarAction` sa calcolare la scadenza di una segnalazione
  datata, ma l'unico chiamante di produzione le passa `null, null`
  (`DisasterRecoveryReadinessCommand.php:86`), quindi durante un guasto la scadenza si calcola
  a mano. E' lo stesso difetto di #167 un livello piu' in la'.
- **#169, #170, #73, #75, #171, #172**: nessuna casella spuntata, tutte evidenze esterne.
  `bash bin/dr-preflight.sh` le nomina una per una e misura `FAIL=0 BLOCKED=8`: il repository
  prova tutto cio' che poteva provare.
- **#190**: il corpo non ha caselle, quindi non e' stato toccato; i quattro criteri sono stati
  misurati in commento e tre su quattro hanno gia' un comando (`quaeris:customer:retention`,
  `:anonymize`, `:attestation`), spenti di difetto per decisione del DPO. Poi, su segnalazione
  del coordinamento, i riferimenti normativi sono stati **riletti sul PDF** delle Norme
  Tecniche invece che sul riassunto in `docs/contracts/`, e una mia frase e' risultata
  imprecisa abbastanza da cambiare una conclusione: i 30 giorni dell'attestazione non partono
  dalla comunicazione di fine contratto ma «dalla conclusione delle operazioni di
  cancellazione» (art. 6.1), cioe' da un evento che la piattaforma produce lei stessa e di cui
  tiene l'evidenza — ed e' esattamente quello che
  `GenerateCustomerExitAttestationAction:154-168` fa gia'. Rettifica pubblicata nel thread.
  Dalla stessa rilettura: la cancellazione dell'art. 6.1 comprende «gli ambienti di produzione
  **e test** e le relative copie», quindi #172 e #75 non sono vicini di casa dell'exit, sono
  una sua precondizione.
- **#62**: spuntata la casella del titolo, gia' corretto. Rimisurato il blocco di
  fatturazione: ultima corsa 2026-12-16T21:49Z, job con `steps: []` in due secondi e
  l'annotazione sul pagamento. Segnalata una casella che non e' spuntabile come scritta
  (PHPStan e Pint su un modulo che da solo non ha `vendor/`): e' una decisione da scrivere,
  non una voce da implementare.

### Consequences

* Good, because le due richieste esterne non sono piu' una frase in una issue ma due documenti
  che si mandano cosi' come sono, e che dicono anche che cosa **non** si accetta in risposta.
* Good, because l'unica casella spuntata lo e' con una prova ripetibile, e non sposta nessuna
  percentuale per simpatia.
* Bad, because su questo blocco il lavoro di codice possibile era gia' stato fatto da altre
  corsie: il valore di questo giro e' quasi tutto in documenti e misure, e un documento non
  rende disponibile una piattaforma.
* Neutral, because il residuo di #168 (comando per la scadenza di un incidente) resta aperto
  per chi avra' in perimetro i comandi di Quaeris: e' scritto nel documento e nel commento.

### Confirmation

PHPStan sui file del perimetro (`Modules/Geo`, `Modules/Quaeris/app/Actions/Territory`,
`Modules/Xot/app/Actions/Health`, `Modules/Xot/app/Checks`, `Modules/Xot/app/Actions/Backup`,
`AvailabilityCalculateCommand.php`): sette errori trovati e chiusi in tre test di Geo, poi
`[OK] No errors` sui file toccati. Pint sui file espliciti: `passed`. L'applicazione fa il
boot: `php artisan list` elenca i comandi citati, quindi la registrazione dei check non e'
stata rotta. **Pest non e' eseguibile in questa corsia** (story 225): nessun esito di test e'
dichiarato qui, ne' nei commenti pubblicati.
