---
title: "Prima la sorgente, poi la correzione; mixed come ultima spiaggia"
type: memory
created: 2026-12-26
updated: 2026-12-26
qmd: "source first errore sorgente scopo mixed ultima spiaggia tipi precisi phpstan correzione causa"
---

# Prima la sorgente, poi la correzione

## Regola

Davanti a un errore (PHPStan, test, runtime) non si parte dal messaggio. Si va al codice che lo produce e ci si chiede:
- a cosa serve quel codice;
- cosa doveva fare e per chi;
- perché fallisce.

La correzione ripristina lo scopo, non zittisce il sintomo.

## Tipi

`mixed` si usa solo quando il tipo non si può davvero determinare. Prima si provano tipi precisi, contratti di dominio, generics, array shape. I dati esterni (richieste, API, file) si validano prima dell'uso. Mai `mixed` né cast per far tacere l'analisi statica.

## Evidenza (dicembre 2026, PHPStan da 5.843 a 0)

- `LotOriginDiamondTest`: PHPStan segnalava un indice opzionale. La forma dichiarata dall'azione era giusta; il `|null` veniva da `first()`. La correzione è stata `sole()`, che fallisce se le righe non sono esattamente una. Il test è più stretto, senza cast.
- `Delivery::$open_fir_id`: un cast nel test copriva una colonna generata non dichiarata sul modello (garantisce una sola consegna aperta per FIR). Dichiararla ha tolto il cast.
- `UserFilamentSchemaCoverageTest`: dietro un'asserzione «sempre vera» c'era un `glob('Enums/**/*.php')` non ricorsivo, che non trovava gli enum. Il test non verificava nulla.
