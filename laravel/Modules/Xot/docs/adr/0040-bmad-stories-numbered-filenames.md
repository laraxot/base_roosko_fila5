---
title: "Le story BMAD usano nomi numerati (NNN-slug.story.md)"
type: decision
status: accepted
created: 2026-11-25
updated: 2026-12-01
module: Xot
decision-makers: [Xot]
qmd: "ADR 0040 BMAD story basename NNN-slug.story.md per-module sequence template exception supersedes 0039 filename"
related:
  - ./0039-bmad-stories-use-madr.md
  - ../stories/0000-template.story.md
  - ../bmad/stories/0044-bmad-stories-numbered-filenames.story.md
  - ./0000-template.md
  - ../../../../../bashscripts/ai/wiki/memories/bmad-stories-madr-format.md
  - ../../../../../bashscripts/ai/wiki/memories/adr-numbered-madr-template.md
---

# Le story BMAD usano nomi numerati (NNN-slug.story.md)

> **2026-12-13:** cartelle, numero di cifre e divieto di rinomina superati da [0055](0055-story-sempre-numerate-nnnn.md): ogni story, in ogni cartella di story, comincia con `NNNN-`.
>
> **2026-12-16:** le cartelle di story sono superate da [0059](0059-story-solo-in-docs-stories.md): solo `docs/stories/`, `docs/bmad/stories/` non si usa più.

> Regola valida per tutti i tenant che usano Xot: la sequenza numerica è per cartella di modulo o tema, non globale.

## Contesto

L'ADR [0039](0039-bmad-stories-use-madr.md) ha fissato il **corpo** delle story BMAD su MADR, ma ha lasciato i basename come kebab libero `slug.story.md`. Gli ID delle story mescolavano prefissi di epic (`5.255-…`), date e slug non ordinabili, quindi gli agenti non potevano citarle né ordinarle in modo stabile. Come rendiamo il basename di una story scorrevole e citabile quanto un ADR, senza inventare un secondo albero di documenti?

## Driver della decisione

- Stesso spirito dell'ADR dell'harness: un prefisso numerico stabile precede il titolo.
- ID numerico stabile per la sequenza del modulo (o tema) proprietario, non un contatore globale del monorepo.
- Restano le regole sul corpo MADR di 0039; cambia solo la **clausola sul nome file** di 0039.
- Il debito legacy si migra al tocco o con un passaggio di rinomina, non con una riscrittura silenziosa della storia nel mezzo di una modifica.
- L'eccezione del template deve restare individuabile come `0000-template.story.md`.

## Alternative considerate

- Mantenere il solo kebab `slug.story.md` (regola sul nome di 0039).
- Numeri di story globali su tutto il monorepo.
- Riusare i prefissi epic/punto (`5.255-…`) come unico schema.
- **Richiedere `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/` per le nuove story, con eccezione `0000-template.story.md` e compatibilità per le legacy a quattro cifre** (scelta).

## Decisione

Scelta: **ogni nuova story BMAD DEVE essere `NNN-titolo-con-trattini.story.md` e rispettare `/^\d{3}-[a-z0-9]+(?:-[a-z0-9]+)*\.story\.md$/`**, perché dà un ID citabile stabile e limita la sequenza alla cartella del modulo o tema proprietario. Le story già migrate a quattro cifre restano valide come legacy.

Regole:

1. Le story BMAD **nuove** di modulo o tema vivono in `Modules/*/docs/bmad/stories/` o `Themes/*/docs/bmad/stories/`; quelle cross-module vivono in `docs/bmad/stories/`. `docs/stories/` resta legacy e non ospita nuove story BMAD.
2. Nelle cartelle canoniche si usa il prossimo `NNN` libero per owner (3 cifre con zeri), poi slug kebab e suffisso `.story.md`. Il gate accetta anche `^\d{4}-...` per le story legacy già migrate.
3. **Eccezione:** `0000-template.story.md` (e le copie di modulo con quel solo nome). Nessun altro `0000-*.story.md` per i lavori.
4. **Legacy:** le story già rinominate a quattro cifre restano valide; non si rinumerano in massa e il lavoro nuovo non inventa mai `slug.story.md` solo kebab.
5. Il corpo resta MADR come in [0039](0039-bmad-stories-use-madr.md) e in [0000-template.story.md](../wiki/reference/raccolta-storie-e-requisiti.md#0000-template-story-db2282d44a).
6. Questo ADR **supera la clausola sul nome file** di 0039 (kebab-only / senza `NNNN`). 0039 resta accettato per l'ordine delle sezioni MADR.

## Conseguenze

- Buono: ogni story nuova ha un prefisso numerico breve e citabile (`Modulo/NNN-slug`).
- Buono: le sequenze per modulo evitano conflitti di numero fra moduli.
- Cattivo: gli agenti devono cercare il prossimo `NNN` libero nella cartella proprietaria prima di creare una story, e due agenti in parallelo possono scegliere lo stesso numero.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Xot/tests/Unit/Docs/BmadStoriesAreMadrFormatTest.php`: il test controlla le directory canoniche `docs/bmad/stories` di moduli, temi e root; accetta i nomi nuovi a tre cifre, le legacy a quattro cifre e `0000-template.story.md`.
- Il test non controlla l'unicità del numero dentro la cartella: nessuna conferma automatica oggi; proposta: un test che segnali due story con lo stesso prefisso nella stessa cartella.
- In review: respingere una story nuova con un nome kebab libero.

## Chiarimento 2026-12-01

La story Quaeris MFA usa correttamente `001-` perché la sequenza canonica di
`docs/bmad/stories/` parte da `001` quando non esistono numeri precedenti in
quella cartella. I nomi legacy a quattro cifre restano validi; non si spostano
o rinumerano in massa. Le sezioni `### Consequences` e `### Confirmation` sono
sotto `## Decision Outcome`, come richiede il template MADR.
