---
<<<<<<< .merge_file_188ui1
title: "best practices"
=======
title: "Best Practices"
>>>>>>> .merge_file_cfGhL9
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
<<<<<<< .merge_file_188ui1
qmd: "best practices"
=======
qmd: "Best Practices"
>>>>>>> .merge_file_cfGhL9
issues: []
discussions: []
---

# Best Practices – Cms

## Principi DRY/KISS
- **DRY**: Centralizza parsing pagine in `CmsService`. Usa cache per output renderizzato.
- **KISS**: Mantieni template semplici; evita logica complessa nelle view.
- **Clean Code**: Segui struttura `Model -> Repository -> Controller`.

## Componenti
- Usa `PageRepository` per query ricorrenti.
- Usa `BlockRenderer` per componenti modulari.

## Test
- Testa endpoint CMS con snapshot testing.
- Copri edge case per permessi pagina (draft vs published).

## Documentazione
<<<<<<< .merge_file_188ui1
- Aggiorna `docs/INDEX.md` con nuovi blocchi disponibili.
=======
- Aggiorna `docs/index.md` con nuovi blocchi disponibili.
>>>>>>> .merge_file_cfGhL9
- Documenta flusso approvazione contenuti.
