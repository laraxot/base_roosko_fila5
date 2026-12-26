---
title: "Dipendenze vulnerabili: correggere o sostituire, mai ignorare l'avviso in modo permanente"
type: decision
status: accepted
created: 2026-12-23
updated: 2026-12-23
module: Xot
decision-makers: [utente]
qmd: "ADR composer update security advisory openspout filament patch tcpdf html2pdf policy ignore-id"
related:
  - ./0081-un-repo-git-per-pacchetto-lock-ignorati-git-sotto-10mb.md
---

# Dipendenze vulnerabili: correggere o sostituire, mai ignorare in modo permanente

## Contesto

`composer update -W` si ferma se una versione richiesta ha un avviso di sicurezza. Il 2026-12-23: `openspout` 4.x
(lettori XLSX/ODS, DoS; corretto solo in 5.x), richiesto `^4.23` da `filament/actions`; `tcpdf` 6.x (SSRF; corretto in
7.x), richiesto da `spipu/html2pdf`. L'utente ha chiesto una soluzione, non una deroga.

## Driver della decisione

- L'utente vuole la falla corretta, non taciuta.
- PDF ed export XLSX devono continuare a funzionare.
- Un avviso ignorato in modo permanente non protegge più dai casi futuri dello stesso ID.

## Alternative scartate

- `policy.advisories.ignore-id` permanente: scartata, l'avviso non bloccherebbe più nulla.
- Aggiornamento parziale di tutto tranne i due pacchetti (ripiego): funziona in prova, senza deroghe, ma lascia le falle.
- `tcpdf` 7 con alias inline: scartata, i font vanno generati a ogni installazione e i PDF non si generavano
  (`unable to read file: helvetica.json`).

## Decisione

`openspout` 5 con patch a `filament/actions` (`laravel/patches/`, via `cweagans/composer-patches`); `spipu/html2pdf`
e `tcpdf` rimossi dal lock. Dettagli e prove: story `docs/stories/aggiornamento-composer-dipendenze-sicure.story.md`
del progetto.

## Conseguenze

- Buono: `composer audit --locked` senza avvisi, nessuna deroga.
- Cattivo: la patch va ricontrollata a ogni aggiornamento di Filament e tolta quando supporta `openspout` 5.

## Cosa sapere prima di rifarlo

- `composer update --dry-run` con il merge plugin può mostrare rimozioni false (qui 94, contro 1 reale): provare in una
  copia con `vendor/` e i pacchetti `path`.
- Un aggiornamento parziale (elenco di pacchetti, senza `-W`) lascia i bloccati alla versione del lock.

## Conferma

`cd laravel && composer audit --locked` e generazione di un XLSX e di un PDF.
