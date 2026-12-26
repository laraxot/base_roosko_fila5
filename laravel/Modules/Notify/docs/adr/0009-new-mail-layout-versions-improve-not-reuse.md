---
title: "ADR — Una nuova versione di un layout email migliora, non riusa"
type: decision
status: "accepted"
date: 2026-12-11
created: 2026-12-11
updated: 2026-12-11
decision-makers: [Marco Sottana]
module: Notify
qmd: "adr notify layout email nuova versione migliorare non riusare mascotte elefante engagement ux checklist quiz calendario"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - 0008-seasonal-mail-layouts-are-email-safe.md
  - ../../../../Themes/Two/docs/stories/0015-mail-layouts-natale-2026.story.md
---

# Una nuova versione di un layout email migliora, non riusa

## Context and Problem Statement

Decisioni tecniche registrate il 2026-12-11 per le issue #427: il testo originale e' conservato sotto Decision Outcome.

Quali scelte si fissano per le issue #427?

## Decision Drivers

Non dichiarati in forma separata nel testo originale (ADR portato al template MADR il 2026-12-18 senza riscriverne il contenuto).

## Considered Options

Non dichiarate in forma separata nel testo originale: il testo sotto Decision Outcome riporta la decisione adottata.

## Decision Outcome

Chosen option: "le decisioni elencate di seguito", because ogni voce dichiara la scelta adottata e il testo originale e' conservato senza modifiche.



### Context and Problem Statement

Marco ha scelto il layout `natale-2026-1-mascotte` e ha chiesto altre due versioni migliori, più
coinvolgenti e più legate al lavoro di Sottana Service. La prima bozza riusava l'elefante del v1 e
aggiungeva solo un oggetto accanto. Marco l'ha fermata: «non devi riusare ma sempre migliorare».

### Decision

Una nuova versione di un layout email esistente si accetta solo se è un passo avanti misurabile.
Copiare la versione precedente cambiando un dettaglio non basta. Deve soddisfare tutti e quattro i
criteri:

1. **Illustrazione ridisegnata**, non ricomposta.
   - La mascotte ha una nuova posa e una nuova scena che racconta il messaggio. Esempi: gira la chiave
     nella porta dello studio, oppure controlla i regali ai raggi X.
   - Le animazioni usano `transform-box: fill-box`, così la figura si sposta senza rompersi.
2. **Almeno un elemento di UX nuovo** che toglie lavoro al cliente. Esempi:
   - timeline della chiusura;
   - link per salvare le date in Google, Outlook o Apple;
   - `mailto` con oggetto e testo già scritti.
3. **Contenuto legato al lavoro dello studio**: il cliente ricava qualcosa di utile o di divertente
   sul proprio mestiere, non solo gli auguri. Esempi: la checklist di radioprotezione prima delle ferie,
   un quiz sui raggi X.
4. **Verifiche ripetute e non peggiorate**: le regole dell'ADR 0008, contrasto almeno 4,5:1, nessuno
   scorrimento orizzontale da 320 a 640 px, GIF sotto 400 KB, test dedicati.

I fatti citati nel contenuto (date storiche, dosi, consigli operativi) si annotano nella story con la
loro fonte e restano «da confermare» finché Marco non li approva: la mail porta la sua firma.

### Consequences

- Buono: ogni versione aggiunge valore per il cliente; il generatore cresce con componenti
  riutilizzabili (timeline, link calendario, mailto), mentre illustrazioni e contenuti restano nuovi.
- Cattivo: una versione costa di più, perché servono una scena nuova e verifiche nuove.

### Confirmation

- `natale-2026-6-mascotte-chiusura` e `natale-2026-7-mascotte-raggi-x`: scene SVG ridisegnate in
  `Themes/Two/docs/mail-layouts-natale-2026/gen_scenes.py`.
- `ChristmasMailLayouts2026Test` verifica:
  - link calendario e `.ics` con le date giuste;
  - `mailto` precompilati;
  - soluzioni del quiz;
  - le tre GIF animate sotto 400 KB.

### Consequences

- Buono: ogni versione aggiunge valore per il cliente; il generatore cresce con componenti
  riutilizzabili (timeline, link calendario, mailto), mentre illustrazioni e contenuti restano nuovi.
- Cattivo: una versione costa di più, perché servono una scena nuova e verifiche nuove.

### Confirmation

- `natale-2026-6-mascotte-chiusura` e `natale-2026-7-mascotte-raggi-x`: scene SVG ridisegnate in
  `Themes/Two/docs/mail-layouts-natale-2026/gen_scenes.py`.
- `ChristmasMailLayouts2026Test` verifica:
  - link calendario e `.ics` con le date giuste;
  - `mailto` precompilati;
  - soluzioni del quiz;
  - le tre GIF animate sotto 400 KB.
