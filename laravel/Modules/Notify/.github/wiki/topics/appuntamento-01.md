---
title: "Topic appuntamento-01"
type: digest
status: active
qmd: "digest ceiling 100 appuntamento-01"
---

# Topic appuntamento-01

Sintesi automatica di 4 documenti (chiave `appuntamento-01`).

## 🎨 Design Comuni: Appuntamento - Luogo

_Fonte: `DISCUSSION_CONTENT/design-comuni-parity/appuntamento-01-ufficio-luogo.md`_

# 🎨 Design Comuni: Appuntamento - Luogo

## Pagina
**Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-01-ufficio-luogo.html
**Locale:** http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio-luogo

## Stato Attuale
Appointment step 1b: office location.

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

## 🎨 Design Comuni: Appuntamento - Ufficio

_Fonte: `DISCUSSION_CONTENT/design-comuni-parity/appuntamento-01-ufficio.md`_

# 🎨 Design Comuni: Appuntamento - Ufficio

## Pagina
**Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-01-ufficio.html
**Locale:** http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio

## Stato Attuale
Appointment booking step 1: select office.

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

## Converti pagina: Appuntamento - Luogo (appuntamento-01-ufficio-luogo.html)

_Fonte: `ISSUE_CONTENT/design-comuni-parity/appuntamento-01-ufficio-luogo.md`_

# Converti pagina: Appuntamento - Luogo (appuntamento-01-ufficio-luogo.html)

## Obiettivo
Portare la pagina locale `http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio-luogo` al **95%+ di parità visiva e strutturale** con il riferimento Bootstrap Italia.

## Riferimento
- **Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-01-ufficio-luogo.html
- **Locale:** http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio-luogo

## Descrizione
Appointment step 1b: office location.

## Attività
- [ ] Fetch reference HTML: `curl -sL https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-01-ufficio-luogo.html > docs/visual-comparison/reference-appuntamento-01-ufficio-luogo.html`
- [ ] Fetch local HTML: `curl -s http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio-luogo > docs/visual-comparison/local-appuntamento-01-ufficio-luogo.html`
- [ ] Analyze structural differences (body content, excluding scripts)
- [ ] Screenshot comparison (reference vs local at 1920x1080)
- [ ] Create/update JSON content file: `config/.../content/pages/tests.appuntamento-01-ufficio-luogo.json`
- [ ] Create/update Blade templates in `Themes/Sixteen/resources/views/components/blocks/`
- [ ] Add missing CSS to `bootstrap-italia.css`
- [ ] Run `npm run build`
- [ ] Verify structural match (component classes, data-element attributes)
- [ ] Update comparison doc: `docs/visual-comparison/APPUNTAMENTO-01-UFFICIO-LUOGO-COMPARISON.md`
- [ ] Update theme index: `d

## Converti pagina: Appuntamento - Ufficio (appuntamento-01-ufficio.html)

_Fonte: `ISSUE_CONTENT/design-comuni-parity/appuntamento-01-ufficio.md`_

# Converti pagina: Appuntamento - Ufficio (appuntamento-01-ufficio.html)

## Obiettivo
Portare la pagina locale `http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio` al **95%+ di parità visiva e strutturale** con il riferimento Bootstrap Italia.

## Riferimento
- **Reference:** https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-01-ufficio.html
- **Locale:** http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio

## Descrizione
Appointment booking step 1: select office.

## Attività
- [ ] Fetch reference HTML: `curl -sL https://italia.github.io/design-comuni-pagine-statiche/sito/appuntamento-01-ufficio.html > docs/visual-comparison/reference-appuntamento-01-ufficio.html`
- [ ] Fetch local HTML: `curl -s http://127.0.0.1:8000/it/tests/appuntamento-01-ufficio > docs/visual-comparison/local-appuntamento-01-ufficio.html`
- [ ] Analyze structural differences (body content, excluding scripts)
- [ ] Screenshot comparison (reference vs local at 1920x1080)
- [ ] Create/update JSON content file: `config/.../content/pages/tests.appuntamento-01-ufficio.json`
- [ ] Create/update Blade templates in `Themes/Sixteen/resources/views/components/blocks/`
- [ ] Add missing CSS to `bootstrap-italia.css`
- [ ] Run `npm run build`
- [ ] Verify structural match (component classes, data-element attributes)
- [ ] Update comparison doc: `docs/visual-comparison/APPUNTAMENTO-01-UFFICIO-COMPARISON.md`
- [ ] Update theme index: `docs/00-index.md`

## Priorità
**MEDIUM**

## Criteri
