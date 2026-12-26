---
document_type: story
title: "La disponibilita' si dichiara in percentuale, la penale si paga in giorni"
status: review
module: Xot
epic: gara-viveracqua-conformita
story_id: "551"
slug: i-giorni-di-fermo-sono-l-unita-della-penale
github_issue:
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/167'
  - 'https://github.com/laraxot/module_quaeris_fila5/issues/171'
created: 2026-12-16
updated: 2026-12-16
repository: laraxot/module_quaeris_fila5
related:
  - ../../../app/Actions/Health/GetAvailabilityByDowntimeIntervalsAction.php
  - ../../../tests/Unit/Health/GetAvailabilityByDowntimeIntervalsActionTest.php
  - ../../../../../../docs/audit/metodo-calcolo-disponibilita.md
  - ../../../../../../docs/audit/maintenance-log.md
qmd: "art 12 penale 30 euro giorno naturale consecutivo non fruibilita counted_downtime_days disponibilita 99,5% REQ-29 controdeduzioni 5 giorni evidenze 20 giorni issue 167"
---

# La disponibilita' si dichiara in percentuale, la penale si paga in giorni

## Context and Problem Statement

Il metodo di calcolo del 99,5% era scritto e provato
(`docs/audit/metodo-calcolo-disponibilita.md`, `GetAvailabilityByDowntimeIntervalsAction`), e
restituiva percentuale, secondi di fermo contato, secondi esclusi. Manca il resto della frase del
contratto.

L'**art. 12 delle Norme Tecniche** (`docs/contracts/viveracqua/norme-tecniche.md:282-294`) prevede
«30 € per ogni giorno naturale e consecutivo» di non fruibilita' della piattaforma, applicabile dopo
contestazione scritta con **5 giorni** per le controdeduzioni. L'**art. 11** (`:272-280`) da' **20
giorni naturali e consecutivi** per rendere disponibili le evidenze del rispetto degli SLA.

La percentuale e il giorno sono **due conti diversi sugli stessi intervalli, e uno non si ricava
dall'altro**: due fermi da un'ora in due giorni diversi valgono due giorni di penale esattamente come
due fermi da dodici ore, e la stessa percentuale annua puo' corrispondere a un giorno o a trenta.
Finche' il calcolatore restituiva solo secondi, in contraddittorio il numero di giorni si sarebbe
contato a mano, sotto i cinque giorni di scadenza.

## Decision Drivers

- Le due unita' hanno due fonti contrattuali diverse (art. 6 e art. 12): si calcolano entrambe, dagli
  stessi intervalli, nello stesso punto.
- «Giorno naturale e consecutivo» e' un **giorno di calendario**, non un blocco di 24 ore.
- La lettura piu' stretta resta quella gia' scelta: il fermo che si conta e' quello al netto delle
  sole finestre davvero escludibili.
- Niente dato inventato: il calcolo e' puro, i numeri entrano dal report del monitor esterno, che non
  esiste ancora.

## Decision

`GetAvailabilityByDowntimeIntervalsAction` restituisce anche `counted_downtime_days`:

- giorni di **calendario** distinti toccati dal fermo contato, nel fuso del periodo dichiarato
  (quello di `$periodStart`): un fermo dalle 23:30 alle 00:30 tocca **due** giorni;
- la fine dell'intervallo e' esclusa: un fermo che finisce alle 00:00:00 in punto non tocca il
  giorno dopo;
- il passo e' `P1D` e non 86.400 secondi, perche' nel giorno del cambio dell'ora un giorno di
  calendario dura 23 o 25 ore.

Per ottenerli il fermo contato si ricava **togliendo** le finestre escluse dagli intervalli
(`subtract()`) invece di sottrarre due totali (`overlapSeconds()`, rimosso): dagli intervalli che
restano escono sia i secondi sia i giorni, e i due numeri non possono divergere. Una finestra esclusa
in mezzo a un fermo lo spezza in due tronconi, e se i tronconi stanno in due giorni i giorni sono
due.

Nei documenti:

- `docs/audit/metodo-calcolo-disponibilita.md` guadagna la sezione «Le due unita' di misura», la
  tabella dei termini (20 giorni dell'art. 11, 5 giorni dell'art. 12) e i tre obblighi che ne
  discendono: intervalli nel report del monitor, comunicazione registrata **prima** della finestra,
  evidenze gia' esistenti prima della contestazione;
- `docs/audit/maintenance-log.md` dichiara a quale parametro del calcolo corrisponde ogni colonna, e
  guadagna la colonna «Escludibile dal 99,5%», che e' il verdetto da scrivere quando la manutenzione
  finisce e non dopo.

## Consequences

- Dagli stessi intervalli escono ora il verdetto del REQ-29 (percentuale) e l'esposizione dell'art. 12
  (giorni). Il metodo non cambia: cambia che cosa si conserva e con che tempi lo si sa tirare fuori.
- `excluded_downtime_seconds` ora si ricava per differenza dai nuovi intervalli: i valori dei test
  gia' esistenti restano identici (verificato: 19 asserzioni su 19, comprese le sette precedenti).
- **Residuo di codice, fuori da questo perimetro**: il calcolatore non ha ancora un punto di
  ingresso. Misurato il 2026-12-16,
  `grep -rn GetAvailabilityByDowntimeIntervalsAction laravel --include=*.php` trova solo la classe e
  il suo test. Serve un comando in `Modules/Xot/app/Console/Commands/` che prenda il report del
  monitor e il registro delle manutenzioni e stampi percentuale, giorni e i due totali: senza, i
  cinque giorni delle controdeduzioni si spendono a scrivere il codice. Annotato anche nel documento
  di metodo.

## Verifiche

- `./vendor/bin/phpstan analyse Modules/Xot/app/Actions/Health Modules/Xot/tests/Unit/Health` →
  `[OK] No errors`.
- Calcolo eseguito davvero, su 19 scenari (i 7 gia' nel test piu' i 12 nuovi), compresi il fermo a
  cavallo della mezzanotte, quello che finisce alle 00:00 in punto, il fermo spezzato da una finestra
  esclusa e il fermo che attraversa il passaggio all'ora legale del 28 marzo 2027 (3 giorni, 25 ore).
  Tutti attesi, nessuno divergente.
- `./vendor/bin/pint --dirty` sui file toccati.
- **Pest non e' eseguibile in questo ambiente** (story 225): i test aggiunti non sono stati visti
  passare da un runner.
