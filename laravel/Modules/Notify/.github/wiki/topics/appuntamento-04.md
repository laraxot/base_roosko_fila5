---
title: "Topic appuntamento-04"
type: digest
status: active
qmd: "digest ceiling 100 appuntamento-04"
---

# Topic appuntamento-04

Sintesi automatica di 4 documenti (chiave `appuntamento-04`).

## 🎨 Design Comuni: Appuntamento - Auth

_Fonte: `DISCUSSION_CONTENT/design-comuni-parity/appuntamento-04-richiedente-autenticato.md`_

# 🎨 Design Comuni: Appuntamento - Auth

## Pagina
**Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-04-richiedente-autenticato.html
**Locale:** http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente-autenticato

## Stato Attuale
Appointment step 4: authenticated user.

Priorità: **MEDIUM**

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

## 🎨 Design Comuni: Appuntamento - Richiedente

_Fonte: `DISCUSSION_CONTENT/design-comuni-parity/appuntamento-04-richiedente.md`_

# 🎨 Design Comuni: Appuntamento - Richiedente

## Pagina
**Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-04-richiedente.html
**Locale:** http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente

## Stato Attuale
Appointment step 4: applicant info.

Priorità: **MEDIUM**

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

## Converti pagina: Appuntamento - Auth (appuntamento-04-richiedente-autenticato.html)

_Fonte: `ISSUE_CONTENT/design-comuni-parity/appuntamento-04-richiedente-autenticato.md`_

# Converti pagina: Appuntamento - Auth (appuntamento-04-richiedente-autenticato.html)

## Obiettivo
Portare la pagina locale `http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente-autenticato` al **95%+ di parità visiva e strutturale** con il riferimento Bootstrap Italia.

## Riferimento
- **Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-04-richiedente-autenticato.html
- **Locale:** http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente-autenticato

## Descrizione
Appointment step 4: authenticated user.

## Attività
- [ ] Fetch reference HTML: `curl -sL https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-04-richiedente-autenticato.html > docs/visual-comparison/reference-appuntamento-04-richiedente-autenticato.html`
- [ ] Fetch local HTML: `curl -s http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente-autenticato > docs/visual-comparison/local-appuntamento-04-richiedente-autenticato.html`
- [ ] Analyze structural differences (body content, excluding scripts)
- [ ] Screenshot comparison (reference vs local at 1920x1080)
- [ ] Create/update JSON content file: `config/.../content/pages/tests.appuntamento-04-richiedente-autenticato.json`
- [ ] Create/update Blade templates in `Themes/Sixteen/resources/views/components/blocks/`
- [ ] Add missing CSS to `bootstrap-italia.css`
- [ ] Run `npm run build`
- [ ] Verify structural match (component classes, data-element attributes)
- [ ] Update comparison doc: `docs/

## Converti pagina: Appuntamento - Richiedente (appuntamento-04-richiedente.html)

_Fonte: `ISSUE_CONTENT/design-comuni-parity/appuntamento-04-richiedente.md`_

# Converti pagina: Appuntamento - Richiedente (appuntamento-04-richiedente.html)

## Obiettivo
Portare la pagina locale `http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente` al **95%+ di parità visiva e strutturale** con il riferimento Bootstrap Italia.

## Riferimento
- **Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-04-richiedente.html
- **Locale:** http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente

## Descrizione
Appointment step 4: applicant info.

## Attività
- [ ] Fetch reference HTML: `curl -sL https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-04-richiedente.html > docs/visual-comparison/reference-appuntamento-04-richiedente.html`
- [ ] Fetch local HTML: `curl -s http://127.0.0.1:8000/it/tests/appuntamento-04-richiedente > docs/visual-comparison/local-appuntamento-04-richiedente.html`
- [ ] Analyze structural differences (body content, excluding scripts)
- [ ] Screenshot comparison (reference vs local at 1920x1080)
- [ ] Create/update JSON content file: `config/.../content/pages/tests.appuntamento-04-richiedente.json`
- [ ] Create/update Blade templates in `Themes/Sixteen/resources/views/components/blocks/`
- [ ] Add missing CSS to `bootstrap-italia.css`
- [ ] Run `npm run build`
- [ ] Verify structural match (component classes, data-element attributes)
- [ ] Update comparison doc: `docs/visual-comparison/APPUNTAMENTO-04-RICHIEDENTE-COMPARISON.md`
- [ ] Update theme index: `docs/00-index.md`
