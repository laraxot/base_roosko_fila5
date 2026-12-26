---
title: "Topic lista-risorse"
type: digest
status: active
qmd: "digest ceiling 100 lista-risorse"
---

# Topic lista-risorse

Sintesi automatica di 4 documenti (chiave `lista-risorse`).

## 🎨 Design Comuni: Lista Risorse per Categoria

_Fonte: `DISCUSSION_CONTENT/design-comuni-parity/lista-risorse-categorie.md`_

# 🎨 Design Comuni: Lista Risorse per Categoria

## Pagina
**Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/lista-risorse-categorie.html
**Locale:** http://127.0.0.1:8000/it/tests/lista-risorse-categorie

## Stato Attuale
Resources grouped by category.

Priorità: **HIGH**

## Approccio
1. Analisi strutturale HTML (body esclusi script)
2. Screenshot comparison
3. Creazione template Blade + JSON content
4. CSS parity con Tailwind @apply
5. Verifica con build + screenshot

## Componenti Richiesti
Da definire dopo l'analisi strutturale.

## Progresso
- [ ] Analisi iniziale
- [ ] Template Blade
- [ ] JSON content
- [ ] CSS
- [ ] Verifica
- [ ] Documentazione

## 🎨 Design Comuni: Lista Risorse

_Fonte: `DISCUSSION_CONTENT/design-comuni-parity/lista-risorse.md`_

# 🎨 Design Comuni: Lista Risorse

## Pagina
**Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/lista-risorse.html
**Locale:** http://127.0.0.1:8000/it/tests/lista-risorse

## Stato Attuale
Resources listing page with cards and filtering.

Priorità: **HIGH**

## Approccio
1. Analisi strutturale HTML (body esclusi script)
2. Screenshot comparison
3. Creazione template Blade + JSON content
4. CSS parity con Tailwind @apply
5. Verifica con build + screenshot

## Componenti Richiesti
Da definire dopo l'analisi strutturale.

## Progresso
- [ ] Analisi iniziale
- [ ] Template Blade
- [ ] JSON content
- [ ] CSS
- [ ] Verifica
- [ ] Documentazione

## Converti pagina: Lista Risorse per Categoria (lista-risorse-categorie.html)

_Fonte: `ISSUE_CONTENT/design-comuni-parity/lista-risorse-categorie.md`_

# Converti pagina: Lista Risorse per Categoria (lista-risorse-categorie.html)

## Obiettivo
Portare la pagina locale `http://127.0.0.1:8000/it/tests/lista-risorse-categorie` al **95%+ di parità visiva e strutturale** con il riferimento Bootstrap Italia.

## Riferimento
- **Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/lista-risorse-categorie.html
- **Locale:** http://127.0.0.1:8000/it/tests/lista-risorse-categorie

## Descrizione
Resources grouped by category.

## Attività
- [ ] Fetch reference HTML: `curl -sL https://italia.github.io/design-comuni-pagine-statiche/sito/lista-risorse-categorie.html > docs/visual-comparison/reference-lista-risorse-categorie.html`
- [ ] Fetch local HTML: `curl -s http://127.0.0.1:8000/it/tests/lista-risorse-categorie > docs/visual-comparison/local-lista-risorse-categorie.html`
- [ ] Analyze structural differences (body content, excluding scripts)
- [ ] Screenshot comparison (reference vs local at 1920x1080)
- [ ] Create/update JSON content file: `config/.../content/pages/tests.lista-risorse-categorie.json`
- [ ] Create/update Blade templates in `Themes/Sixteen/resources/views/components/blocks/`
- [ ] Add missing CSS to `bootstrap-italia.css`
- [ ] Run `npm run build`
- [ ] Verify structural match (component classes, data-element attributes)
- [ ] Update comparison doc: `docs/visual-comparison/LISTA-RISORSE-CATEGORIE-COMPARISON.md`
- [ ] Update theme index: `docs/00-index.md`

## Priorità
**HIGH**

## Criteri di Accett

## Converti pagina: Lista Risorse (lista-risorse.html)

_Fonte: `ISSUE_CONTENT/design-comuni-parity/lista-risorse.md`_

# Converti pagina: Lista Risorse (lista-risorse.html)

## Obiettivo
Portare la pagina locale `http://127.0.0.1:8000/it/tests/lista-risorse` al **95%+ di parità visiva e strutturale** con il riferimento Bootstrap Italia.

## Riferimento
- **Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/lista-risorse.html
- **Locale:** http://127.0.0.1:8000/it/tests/lista-risorse

## Descrizione
Resources listing page with cards and filtering.

## Attività
- [ ] Fetch reference HTML: `curl -sL https://italia.github.io/design-comuni-pagine-statiche/sito/lista-risorse.html > docs/visual-comparison/reference-lista-risorse.html`
- [ ] Fetch local HTML: `curl -s http://127.0.0.1:8000/it/tests/lista-risorse > docs/visual-comparison/local-lista-risorse.html`
- [ ] Analyze structural differences (body content, excluding scripts)
- [ ] Screenshot comparison (reference vs local at 1920x1080)
- [ ] Create/update JSON content file: `config/.../content/pages/tests.lista-risorse.json`
- [ ] Create/update Blade templates in `Themes/Sixteen/resources/views/components/blocks/`
- [ ] Add missing CSS to `bootstrap-italia.css`
- [ ] Run `npm run build`
- [ ] Verify structural match (component classes, data-element attributes)
- [ ] Update comparison doc: `docs/visual-comparison/LISTA-RISORSE-COMPARISON.md`
- [ ] Update theme index: `docs/00-index.md`

## Priorità
**HIGH**

## Criteri di Accettazione
