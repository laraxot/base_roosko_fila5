# Manuale Cms (contenuti e pagine pubbliche)

## Evidenza nota
- registra Folio/Volt da Themes/<pub_theme>/resources/views/pages.
- Pattern comune verificato: modulo nwidart repo separato, pannello Filament `app/Providers/Filament/AdminPanelProvider.php`, logica Actions `execute()`, Datas spatie, niente Services, enum Laraxot con traduzioni, niente controller Http.
- Natura attesa dal nome: contenuti e pagine pubbliche. **Non e prova di funzioni esistenti.**

## Utente
- Superfici utente specifiche: da verificare su clone (route:list, pagine Folio/Volt, risorse Filament, permessi).
- Non promettere funzioni, prezzi, guadagni o esiti non provati.

## Operatore back office
- Accesso pannello da confermare: `/admin` generale noto, pannello modulo da census route.
- Prima di modifiche: lock file multi-agente, story BMAD in `docs/bmad/stories/`, second brain qmd trade-fila5 + graphify, verifica codice.
- Focus census: pagine, blocchi, SEO/i18n, preview, permessi pubblicazione.

## Sviluppatore
- Census obbligatorio: modelli, Actions, Datas, Enums+lang, Filament Resources/Pages/Widgets, route, config, migrazioni, test, docs count.
- Prototipo prima di scrivere: cerca tipo esistente in Cms o Xot; enum `HasColor/HasIcon/HasLabel + EnumTrait`, label in traduzioni.
- Gate chiusura modulo: PHPStan max senza baseline, phpmd, phpinsights, Pest modulo intero, coverage docs/coverage.md.

## Miglioramenti/sistemazione (specifiche, non landati)
- P0: census reale e rimozione affermazioni docs non provate; segreti/permessi se emergono.
- P1: pagine, blocchi, SEO/i18n, preview, permessi pubblicazione; stati vuoto/errore/loading, i18n, WCAG 2.2 AA superfici utente.
- P2: docs/wiki canonica, README/.github allineati, cap100, link QA.

## Sviluppo/Verificato provvisorio
60/30 (tetto da evidenza locale; riassegnare dopo census/boot/test). Rat-Man 🐀
