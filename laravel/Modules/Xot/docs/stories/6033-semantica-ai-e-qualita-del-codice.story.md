---
document_type: story
updated: 2026-12-22
title: "Semantica AI e qualita' del codice: densita' semantica nel Second Brain e enforcement meccanico dei nomi e dei tipi"
type: story
status: review
date: 2026-12-22
module: Xot
related:
  - ../../../../bashscripts/ai/wiki/concepts/ai-semantic-code-quality.md
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../adr/0017-actions-over-services.md
  - ../adr/0054-docblock-di-classe-scopo-e-see-in-un-solo-blocco.md
  - ./4100-pull-del-17-12-root-piu-recente-moduli-e-bashscripts-riallineati.story.md
qmd: "bmad story 6033 semantica ai qualita codice densita semantica recoverability guidance enforcement assurance strict_types naming guard pest"
---

# Semantica AI e qualita' del codice: dal Second Brain alla guardia meccanica

## Context and Problem Statement

La ricerca 2026 sulla leggibilita' agentica del codice (arXiv 2604.07502, Semantic Coding Theory, agent-ready codebase,
guidance/enforcement/assurance) concorda su tre punti: il significato deve vivere in nomi, tipi e test eseguibili;
l'agente riduce il costo di ragionamento quando puo' recuperare il dominio dal solo codice; una regola scritta solo in
guidance e' probabilistica e va portata nel layer enforcement quando e' meccanicamente verificabile.

PTVX ha gia' enforcement solido (PHPStan level max a zero, Pint, `.harness/bin/guard`, guardie architetturali in
`Modules/Xot/tests/Unit/Architecture/` e `Docs/`), ma due proprieta' semantiche misurate sul tree non sono protette da
alcun test: `declare(strict_types=1)` e' al 100% presente nei 4562 file di produzione, e solo 2 classi su 803 in
`app/Actions` portano ancora un nome generico (`Manager`/`Handler`). Inoltre la sintesi dei principi AI-semantici non
era canonica nel Second Brain. Come consolidare la conoscenza e bloccare le regressioni senza introdurre nuove
astrazioni ne' toccare codice di produzione?

## Decision Drivers

- Nessuna baseline, `ignoreErrors`, esclusioni o abbassamento di PHPStan.
- Nessuna duplicatione di regole gia' presenti (`NoServicesTest`, `ClassDocblockIsSingleTest`, `ActionContractsAreCompleteTest`, ADR 0015/0017).
- Diff minimo e verificabile: un concept canonico, una story MADR, una guardia Pest source-level.
- Debito residuo dichiarato e decrescente, mai silenzioso (stile `PACKAGE_MARKDOWN_DEBT`, `DocsCeilingTest`).

## Considered Options

- Ristrutturare i 2 nomi generici e aggiungere guardie su tutto il codebase: tocca decine di test e file di altri agenti, rischio di conflitto, basso valore semantico.
- Aggiungere una sola regola in `AGENTS.md`: resta guidance probabilistica, nessuna garanzia.
- Sintetizzare la ricerca nel Second Brain e aggiungere una guardia Pest con debito dichiarato per i 2 casi storici: enforcement deterministico, zero churn sul codice di produzione.

## Decision Outcome

Opzione scelta: "Second Brain + guardia Pest source-level". Il concept `ai-semantic-code-quality.md` fissa i tre assi
(densita', recuperabilita', scoperta/localita') e i tre layer (guidance/enforcement/assurance) mappati sulle evidenze
reali del progetto; `AiSemanticGuardsTest` protegge `strict_types=1` (INV-1) e vieta nuovi nomi generici in
`app/Actions` con debito dichiarato di 2 elementi che puo' solo calare (INV-2). Ogni invariante ha un caso positivo e
uno negativo inline, perche' la guardia non menta a se stessa.

### Consequences

- Good, because una nuova Action con nome generico o un file PHP senza `strict_types=1` fa fallire Pest in modo deterministico.
- Good, because l'agente trova in un solo concept i principi verificati e i punti esatti del layer enforcement.
- Bad, because i 2 nomi storici restano finche' non vengono rinominati con una story dedicata (nessun refactoring a freddo in questa story).
- Neutral, because nessun file di produzione cambia: solo docs e un test.

### Confirmation

- `php -l laravel/Modules/Xot/tests/Unit/Architecture/AiSemanticGuardsTest.php`
- `./vendor/bin/pint --dirty` da `laravel/`
- `./vendor/bin/pest Modules/Xot/tests/Unit/Architecture/AiSemanticGuardsTest.php`
- `./vendor/bin/phpstan analyse Modules -c /tmp/opencode/phpstan-isolated.neon --no-progress` (level max, cache fredda: 0 errori)
- `bash bashscripts/docs/llm-wiki-qmd.sh update` (reindicizzazione Second Brain)

## Acceptance Criteria

- [x] Concept canonico raggiungibile
- [x] Guardia `AiSemanticGuardsTest` verde
- [x] Sprint key presente

## Esito

- 2026-12-22 riverifica: `AiSemanticGuardsTest` 5 passed. Il `@see` del test punta ora al canone `docs/wiki/concepts/ai-semantics-code-quality.md`.
- Il file `bashscripts/ai/wiki/concepts/ai-semantic-code-quality.md` resta come puntatore, per non avere due canoni.
