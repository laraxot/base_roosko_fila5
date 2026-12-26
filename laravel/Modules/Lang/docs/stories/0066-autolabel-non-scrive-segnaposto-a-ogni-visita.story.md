---
document_type: story
updated: 2026-12-16
title: "AutoLabel crea le voci (voluto); la pulizia che le cancella va resa non distruttiva"
status: backlog
date: 2026-12-09
module: Lang
related:
  - ./0031-label-uguale-al-nome-del-campo.story.md
  - ../adr/0008-voci-di-traduzione-non-si-cancellano.md
qmd: "bmad story AutoLabel crea voci voluto CleanPlaceholderTranslationsAction CleanPlaceholderTranslationsCommand distruttiva cancella chiavi ripristino 9582 voci placeholder email valore vuoto"
---

# AutoLabel crea le voci; la pulizia non deve cancellarle

## Context and Problem Statement

Prima versione di questa story (stessa mattina): proponeva che AutoLabel smettesse di scrivere i segnaposto. L'utente
l'ha respinta: AutoLabel che crea le voci "e' una cosa che voglio che faccia". Poco dopo un agente ha lanciato
`CleanPlaceholderTranslationsAction` su Progressioni e Ptv (9582 voci, 249 file, file `it/.php` cancellati),
ripristinato subito (ADR 0008). Resta il rischio: l'Action e il comando `CleanPlaceholderTranslationsCommand`
cancellano chiavi.

## Decision Drivers

* Nessuna voce di traduzione si perde (ADR 0008).
* AutoLabel continua a creare le chiavi mancanti in locale (ADR 0007).

## Considered Options

* Togliere Action e comando.
* Renderli non distruttivi: testi ausiliari (helper_text, placeholder, description, tooltip, hint) a `''`,
  etichette e titoli lasciati come sono, nessun file cancellato; report delle voci da migliorare.

## Decision Outcome

Chosen option: "Renderli non distruttivi: testi ausiliari a `''`, etichette e titoli lasciati, nessun file cancellato; report delle voci da migliorare", because tiene l'utilita' (trovare i segnaposto) senza perdere contenuto.

### Consequences

* Good, because nessuno puo' piu' svuotare i file lang per errore.
* Bad, because i segnaposto restano finche' non si scrive il testo vero.

### Confirmation

Da fare: modificare Action + comando, aggiornare `Lang/tests/Feature/CleanPlaceholderTranslationsActionTest.php`
(da eseguire dove il DB di test e' locale), poi un giro su un modulo con `git diff` = solo modifiche di valore.
Fatto oggi: ripristino completo (vedi ADR 0008).
