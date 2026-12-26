---
title: "Gdpr · Funzionalita parte a"
type: reference
qmd: "Gdpr Funzionalita parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Funzionalita parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [bottlenecks](#bottlenecks-162feaeb51) · `bottlenecks.md`
- [Case Sensitivity Rules - Gdpr Module](#case-sensitivity-rules-c94f3d8346) · `case-sensitivity-rules.md`
- [case variant collisions](#case-variant-collisions-c048a665e8) · `case-variant-collisions.md`
- [changelog](#changelog-3bd14d0781) · `changelog.md`
- [cloudflare](#cloudflare-bb58ee4203) · `cloudflare.md`
- [comparison](#comparison-846b2b3894) · `comparison.md`
- [conflicts](#conflicts-28e786b733) · `conflicts.md`
- [conflitti merge risolti](#conflitti-merge-risolti-5ceb89afd9) · `conflitti-merge-risolti.md`
- [consents](#consents-fcaf393171) · `consent/consents.md`
- [cookie consent](#cookie-consent-747fab50d2) · `consent/cookie-consent.md`
- [consent packages research](#consent-packages-research-db14e31a0d) · `consent-packages-research.md`
- [consent packages research](#consent-packages-research-f6e76c9e4a) · `consent_packages_research.md`
- [consents](#consents-4dfe1a24ec) · `consents.md`
- [Gdpr — contributing](#contributing-0b82d9a8fc) · `contributing.md`
- [Banner dei cookie del modulo Gdpr](#cookie-banner-e6a6a958e3) · `cookie-banner.md`
- [cookie consent](#cookie-consent-e96b9ffa08) · `cookie-consent.md`
- [cookie consent](#cookie-consent-75aaf34779) · `cookie_consent.md`
- [Integrazione della cookiebar (superato)](#cookiebar-integration-4d0e8b480c) · `cookiebar-integration.md`
- [core functionality](#core-functionality-8818d7d702) · `core-functionality.md`
- [custom 404 page](#custom-404-page-1ac71ebd26) · `custom-404-page.md`
- [custom 404 page](#custom-404-page-a87230b72f) · `custom_404_page.md`
- [customization](#customization-131c6a14a1) · `customization.md`
- [Customizing Your Site](#customizing-your-site-4eb0abbdbe) · `customizing-your-site.md`
- [Customizing Your Site](#customizing-your-site-89c1819554) · `customizing_your_site.md`
- [Cyclomatic Complexity Report - Module: Gdpr](#cyclomatic-complexity-report-021c74e22e) · `cyclomatic-complexity-report.md`
- [dependencies](#dependencies-1bdc56ae5b) · `dependencies.md`
- [dependency intelligence](#dependency-intelligence-535a24e29f) · `dependency-intelligence.md`
- [development](#development-a8a79d0841) · `development.md`
- [Digest raw](#archive-raw-bb1010fc52) · `digests/archive-raw.md`
- [Digest root-md-files](#archive-root-md-files-0f89cbf4ec) · `digests/archive-root-md-files.md`
- [docs health](#docs-health-886fe905e7) · `docs-health.md`
- [DRY & KISS Analysis - Modulo Gdpr](#dry-kiss-analysis-c81ace1738) · `dry-kiss-analysis-.md`
- [🐄✨ DRY & KISS Analysis - Modulo Gdpr](#dry-kiss-analysis-conflict-3d3f1baab1) · `dry-kiss-analysis-conflict.md`
- [dry kiss analysis](#dry-kiss-analysis-91afb28b93) · `dry-kiss-analysis.md`
- [File Duplicati da Eliminare - Modulo Gdpr](#duplicate-files-to-remove-75a97e5f14) · `duplicate-files-to-remove.md`
- [Analisi Metodi Duplicati - Modulo Gdpr](#duplicate-methods-analysis-2ce5b65c3c) · `duplicate-methods-analysis.md`
- [duplicate methods](#duplicate-methods-c6d1b33d8d) · `duplicate_methods.md`

<a id="bottlenecks-162feaeb51"></a>

## bottlenecks

Fonte `bottlenecks.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "bottlenecks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bottlenecks"
issues: []
discussions: []
module: theme
topic: bottlenecks
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="case-sensitivity-rules-c94f3d8346"></a>

## Case Sensitivity Rules - Gdpr Module

Fonte `case-sensitivity-rules.md`

# Case Sensitivity Rules - Gdpr Module

## Problema / Problem

**NON possono esistere file con lo stesso nome che differiscono solo per maiuscole/minuscole nella stessa directory.**

Riferimento completo: [Xot Module Case Sensitivity Rules](../../Xot/docs/case-sensitivity-rules.md)
Riferimento completo: [Xot Module Case Sensitivity Rules](../../xot/docs/case-sensitivity-rules.md)

## File Rimossi da Gdpr Module

I seguenti file sono stati eliminati perché violavano le regole:

```
✗ Removed: tests/Feature/conflictresolutiontest.php
✓ Kept:    tests/Feature/ConflictResolutionTest.php
```

## Convenzioni

### Test Files
- **Formato**: PascalCase
- **Esempio**: `ConflictResolutionTest.php`
- ❌ **Errato**: `conflictresolutiontest.php`

## Verifica / Check

Per verificare che non ci siano duplicati case-insensitive nel modulo:

```bash
cd Modules/Gdpr
# See Xot/docs/case-sensitivity-rules.md for the verification script
```

## Update Log

- **2025-11-04**: Removed `conflictresolutiontest.php` duplicate
- **[DATE]**: Removed `conflictresolutiontest.php` duplicate


<a id="case-variant-collisions-c048a665e8"></a>

## case variant collisions

Fonte `case-variant-collisions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "case variant collisions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "case variant collisions"
issues: []
discussions: []
status: draft
~~~

</details>

# Collisioni di nome per sola differenza di maiuscole

**Misurato**: 2026-08-31
**Regola violata**: `no-case-variations`, `case_sensitive_naming_critical`
**Quadro generale**: [Modules/Xot/docs/stato-qualita-progetto-2026-08-31.md](../../Xot/docs/stato-qualita-progetto-2026-08-31.md)

## Il problema

In questo modulo esistono percorsi che differiscono solo per maiuscole. Su Linux
convivono. Su filesystem case-insensitive, cioe' macOS di default e Windows, i due
percorsi sono lo stesso percorso: al clone uno dei due file sovrascrive l'altro, in
modo non deterministico. Il repository risulta corrotto senza che nulla segnali
l'errore.

Riproduzione:

```bash
cd laravel && find Modules/Gdpr -name '*.php' -not -path '*/vendor/*' \
  | awk '{print tolower($0)}' | sort | uniq -d
```

## Coppie a contenuto divergente (1)

Attenzione: qui i due file **non** sono uguali. Sotto lo stesso nome logico
convivono due verita' diverse, e non si sa quale sia quella viva. Vanno letti e
riconciliati a mano, mai cancellati a colpo d'occhio.

```
Modules/Gdpr/tests/Feature/conflictresolutiontest.php
Modules/Gdpr/tests/Feature/ConflictResolutionTest.php
```

## Come si chiude

1. Per ogni coppia divergente, confrontare il contenuto e decidere quale versione
   sopravvive; portare in quella le parti utili dell'altra.
2. Rinominare in avanti verso la forma PSR-4 (`Fixtures/`, `Unit/`, `Feature/`,
   `DataObjects/`, `Config/`, `Providers/`).
3. Rimuovere la variante superflua.
4. Verificare che il conteggio del comando qui sopra sia sceso a zero.

Serve un test che impedisca la ricomparsa del difetto: senza, il conteggio torna a
crescere. Vedi il punto 4 del quadro generale.


<a id="changelog-3bd14d0781"></a>

## changelog

Fonte `changelog.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "changelog"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "changelog"
issues: []
discussions: []
module: theme
topic: CHANGELOG
canonical: ../../../Themes/docs/shared-components/CHANGELOG.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/CHANGELOG.md


<a id="cloudflare-bb58ee4203"></a>

## cloudflare

Fonte `cloudflare.md`

https://coderflex.com/blog/mastering-filament-turnstile-enhancing-web-security-with-cloudflare-integration
https://github.com/coderflexx/filament-turnstile
https://coderflex.com/blog/mastering-filament-turnstile-enhancing-web-security-with-cloudflare-integration
https://github.com/coderflexx/filament-turnstile


<a id="comparison-846b2b3894"></a>

## comparison

Fonte `comparison.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "comparison"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "comparison"
issues: []
discussions: []
module: theme
topic: comparison
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="conflicts-28e786b733"></a>

## conflicts

Fonte `conflicts.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflicts"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflicts"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti - Gdpr

## File modificati

## Decisioni adottate


<a id="conflitti-merge-risolti-5ceb89afd9"></a>

## conflitti merge risolti

Fonte `conflitti-merge-risolti.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "conflitti merge risolti"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "conflitti merge risolti"
issues: []
discussions: []
status: draft
~~~

</details>

# Risoluzione Conflitti di Merge in Modulo GDPR

## Problema

Durante lo sviluppo del modulo GDPR, sono stati identificati diversi file con conflitti di merge non risolti. Questi conflitti erano indicati dalla presenza di marcatori  nel codice sorgente. I conflitti non risolti impedivano la corretta esecuzione del codice e causavano errori durante l'analisi statica con PHPStan.

I file principali con conflitti erano:
- `Modules/Gdpr/app/Models/Treatment.php`
- `Modules/Gdpr/app/Models/Profile.php`

## Analisi

L'analisi dei file ha rivelato molteplici conflitti di merge non risolti, principalmente riguardanti:

1. Annotazioni PHPDoc dei modelli
2. Definizione delle proprietà
3. Documentazione delle relazioni

### Tipologie di Conflitti Riscontrati

#### 1. Conflitti nelle Annotazioni PHPDoc

In `Treatment.php`, c'erano conflitti nelle annotazioni PHPDoc delle proprietà:

```php
 * @property string $id
 * @property int                             $active
 * @property int                             $required
 * @property string $name
 * @property string $description
 * @property string|null                     $documentVersion
 * @property string|null                     $documentUrl
 * @property int                             $weight
```

#### 2. Conflitti nelle Definizioni di Proprietà

In `Profile.php`, c'erano conflitti nelle definizioni delle proprietà e dei metodi:

```php
 * @property int                                                                                                           $id
 * @property string|null                                                                                                   $type
 * @property string|null                                                                                                   $first_name
 * @property string|null                                                                                                   $last_name
 * @property string|null                                                                                                   $full_name
 * @property string|null                                                                                                   $email
```

## Soluzione Implementata

Per risolvere i conflitti, è stato necessario:

1. Analizzare attentamente entrambe le versioni del codice
2. Mantenere la versione più completa e aggiornata delle dichiarazioni
3. Preservare le annotazioni PHPDoc più dettagliate
4. Rimuovere tutti i marcatori di conflitto

La soluzione ha privilegiato:
- Mantenere la documentazione più completa e aggiornata
- Eliminare duplicazioni di proprietà
- Mantenere la coerenza con il resto del codice
- Garantire la compatibilità con PHPStan a livello massimo

### Esempi di Correzioni Implementate

#### 1. Correzione delle Annotazioni PHPDoc in Treatment.php

```php
 * @property string $id
 * @property int                             $active
 * @property int                             $required
 * @property string $name
 * @property string $description
 * @property string|null                     $documentVersion
 * @property string|null                     $documentUrl
 * @property int                             $weight
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null                     $updated_by
 * @property string|null                     $created_by
 * @property \Illuminate\Support\Carbon|null $deleted_at
```

#### 2. Correzione delle Definizioni di Proprietà in Profile.php

```php
 * @property int                                                                                                           $id
 * @property string|null                                                                                                   $type
 * @property string|null                                                                                                   $first_name
 * @property string|null                                                                                                   $last_name
 * @property string|null                                                                                                   $full_name
 * @property string|null                                                                                                   $email
```

## Test e Verifica

Per verificare la correttezza della soluzione, sono stati creati test Pest che verificano:

1. L'assenza di marcatori di conflitto nei file corretti
2. L'istanziazione corretta delle classi
3. L'accesso alle proprietà delle classi


<a id="consents-fcaf393171"></a>

## consents

Fonte `consent/consents.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consents"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consents"
issues: []
discussions: []
status: superseded
superseded_by: ../consents.md
~~~

</details>

https://packagist.org/packages/dialect/laravel-gdpr-compliance

https://github.com/papertank/origami-consent

https://github.com/foothing/laravel-gdpr-consent

https://github.com/maize-tech/laravel-legal-consent


<a id="cookie-consent-747fab50d2"></a>

## cookie consent

Fonte `consent/cookie-consent.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cookie consent"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cookie consent"
issues: []
discussions: []
status: superseded
superseded_by: ../cookie-consent.md
~~~

</details>

> Nota 2026-10-14 (docs-audit): Superato da cookie-banner.md (DCP-153, 2026-10-14): non descrive il banner che gira. Il contenuto e' conservato come cronologia. Contenuto non riscritto, verificare prima di usarlo.

https://github.com/whitecube/laravel-cookie-consent

https://devpeel.com/how-to-add-gdpr-cookie-consent-in-laravel/#google_vignette

https://codebrisk.com/blog/make-your-laravel-app-compliant-with-the-eu-gdpr-cookie-law

https://github.com/statikbe/laravel-cookie-consent

https://github.com/scify/laravel-cookies-consent


<a id="consent-packages-research-db14e31a0d"></a>

## consent packages research

Fonte `consent-packages-research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consent packages research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research"
issues: []
discussions: []
module: theme
topic: consent-packages-research
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="consent-packages-research-f6e76c9e4a"></a>

## consent packages research

Fonte `consent_packages_research.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "consent packages research"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "consent packages research"
issues: []
discussions: []
module: theme
topic: consent_packages_research
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="consents-4dfe1a24ec"></a>

## consents

Fonte `consents.md`

https://packagist.org/packages/dialect/laravel-gdpr-compliance

https://github.com/papertank/origami-consent

https://github.com/foothing/laravel-gdpr-consent

https://github.com/maize-tech/laravel-legal-consent


<a id="contributing-0b82d9a8fc"></a>

## Gdpr — contributing

Fonte `contributing.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "contributing"
issues: []
discussions: []
tags: [gdpr, module]
created: 2026-10-06
title: "Gdpr — contributing"
type: guide
module: Gdpr
updated: 2026-09-24
status: draft
~~~

</details>

# Contributing to Gdpr

Migrato da `CONTRIBUTING.md` in root (2026-09-24).

## Development

```bash
cd laravel
composer dev
./vendor/bin/pest Modules/Gdpr/tests
./vendor/bin/phpstan analyse Modules/Gdpr --memory-limit=-1
```

## Before Submitting

- [ ] Tests pass
- [ ] PHPStan L10 passes
- [ ] Code style (Pint) applied
- [ ] Documentation updated

See [architecture](raccolta-architettura.md#architecture-4e03c430fc) for design decisions and [testing](raccolta-verifiche-parte-a.md#testing-c7f6993de0) for test patterns.


<a id="cookie-banner-e6a6a958e3"></a>

## Banner dei cookie del modulo Gdpr

Fonte `cookie-banner.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Banner dei cookie del modulo Gdpr"
type: reference
status: active
updated: 2026-10-14
tags: [gdpr, cookie, banner, garante, statikbe, multilingua, accessibilita]
qmd: "banner cookie cookiebar gdpr statikbe laravel-cookie-consent inventario cookie policy garante linee guida 2021 consenso InjectCookieBanner GetCookieInventoryAction gdpr.config.cookie.extra __cookie_consent"
related:
  - ./stories/dcp-153-cookiebar-integrata-nel-modulo-gdpr.story.md
  - ./stories/dcp-136-cookie-inventario-informazione-e-guardia-sui-cookie-impostati.story.md
~~~

</details>

# Banner dei cookie del modulo Gdpr

Questo e' il documento di riferimento. Sostituisce `cookiebar-integration.md`, `cookie-consent.md` e le loro copie, che descrivono un componente diverso da quello che gira (vedi la story DCP-153).

## Che cosa fa
Una barra in fondo alla pagina, non bloccante, e una finestra delle preferenze, in italiano, inglese, tedesco e spagnolo. Segue il contratto di markup della cookiebar di Bootstrap Italia (regione con `aria-label`, due controlli) senza usare Bootstrap: stile incorporato, nessuna dipendenza.

**Due modi, scelti dall'inventario e non da un flag.** Oggi il sito imposta solo cookie tecnici (`fixcity_session`, `XSRF-TOKEN`, `__cookie_consent` e, solo se si spunta «Ricordami» al login, `remember_web_*` per 400 giorni; inventario in `GetCookieInventoryAction`, misurato con `Set-Cookie` il 2026-10-26): la barra informa e ha un solo comando, «Ho capito». Appena un modulo dichiara un cookie non tecnico, la stessa barra passa a «Accetta tutti», «Rifiuta tutti» (stesso peso), «Personalizza» e la X di chiusura, che equivale a rifiutare.

## Come e' fatto
| Pezzo | Dove |
|---|---|
| Inventario dei cookie | `app/Actions/Cookie/GetCookieInventoryAction.php`, restituisce `CookieInventoryData` (`app/Datas/`) |
| Vista del banner | `resources/views/cookie-consent/index.blade.php` (markup, stile e uno script di una sessantina di righe) |
| Iniezione | `app/Http/Middleware/InjectCookieBanner.php`, sottoclasse del middleware di `statikbe/laravel-cookie-consent`; registrato nel gruppo `web` dal kernel in `GdprServiceProvider` |
| Testi | `lang/cookie-consent/{it,en,de,es}/texts.php` (46 chiavi identiche nelle quattro lingue) |
| Pagina cookie policy | blocco `cookie-policy` del tema Sixteen e pagina JSON `cookie-policy.index.json` |
| Flag per tenant | `config/<tenant>/gdpr.php`, chiave `cookie_banner_on` (valutata a ogni richiesta) |

Dal pacchetto restano il middleware, la chiave del cookie (`cookie-consent.cookie_key`, `__cookie_consent`) e i suoi valori: `true` analitici e marketing, `2` solo analitici, `3` solo marketing, `false` nessuno. Lo **script del pacchetto non si usa**: all'apertura rende inerte tutta la pagina e mostra uno sfondo, cioe' blocca la navigazione.

## Dichiarare un cookie non tecnico
In `Modules/Gdpr/config/config.php`, chiave `cookie.extra` (letta come `gdpr.config.cookie.extra`):
```php
'extra' => [
    ['name' => '_pk_id', 'category' => 'analytics', 'purpose' => 'Misura le visite', 'duration' => '13 mesi'],
],
```
`category` e' `analytics` o `marketing`. Da quel momento il banner chiede il consenso e la cookie policy mostra il cookie. Lo script non attivato dal consenso non deve partire: ascoltare l'evento `cookie-consent:changed` (`detail: { value, analytics, marketing }`) e leggere il cookie al caricamento della pagina.

## Regole del Garante rispettate (linee guida 10.6.2021 n. 231, registro fonti 02)
- Par. 7.1: al primo accesso nessun cookie non tecnico; X in alto a destra, che lascia le impostazioni di default; comandi di uguali dimensioni, enfasi e colori; link nel footer per rivedere le scelte («Gestisci cookie», `data-cookie-preferences`); con soli cookie tecnici basta l'informazione.
- Par. 6.1: lo scorrimento non vale come consenso; nessun cookie wall.
- Par. 6.2: la scelta, anche di rifiuto, e' registrata (cookie di 180 giorni) e non richiesta di nuovo prima di 6 mesi.
- Par. 8: informativa, e banner accessibile con tecnologie assistive (L. 4/2004): verificato con axe nelle quattro lingue.

La pagina di Bootstrap Italia rimanda al provvedimento dell'8 maggio 2014. Il registro fonti del progetto usa le linee guida 2021 come testo vigente e il controllo del 2026-10-13 non ha trovato testi successivi che le sostituiscano.

## Trappole incontrate (2026-10-14)
1. **Il namespace delle traduzioni e' conteso.** Il pacchetto registra `cookie-consent` dopo il modulo e per le traduzioni vince l'ultimo: il modulo lo registra a boot concluso (`app->booted`).
2. **`laravel/lang/vendor/cookie-consent/`** (copie pubblicate dei testi del pacchetto, ignorate da git) si applica *sopra* le traduzioni del modulo, chiave per chiave. Su una macchina che le ha, va cancellata. Il test `resolves the module texts through the translator` lo rileva.
3. **La configurazione del modulo si carica sotto `gdpr.config.*`**, non `gdpr.*`: `config('gdpr.cookie...')` e' sempre `null`.
4. **Il flag del tenant non si valuta all'avvio** del provider: il tenant dipende dalla richiesta.
5. **Un `pushMiddlewareToGroup` sul router puo' andare perso** (il kernel risincronizza i gruppi): si aggiunge sul kernel.
6. Un chiave di traduzione mancante non da errore: la vista mostra la chiave. `PublicPagesStructureTest` cerca le chiavi grezze nel testo visibile di 12 pagine in 4 lingue.

## Verifica
- Browser: `Themes/Sixteen/tests/browser/cookie-banner.spec.mjs` (17 test: 4 lingue, cookie, tastiera, axe, modo consenso).
- Pest (modulo Fixcity, che avvia l'applicazione): `tests/Unit/Cookie/*`, `tests/Feature/Pages/CookieBannerPagesTest.php`, `tests/Feature/Pages/PublicPagesStructureTest.php`.
- Guardia: ogni cookie impostato a un ospite deve essere nell'inventario (`sets no cookie that the inventory does not declare`).


<a id="cookie-consent-e96b9ffa08"></a>

## cookie consent

Fonte `cookie-consent.md`

https://github.com/whitecube/laravel-cookie-consent

https://devpeel.com/how-to-add-gdpr-cookie-consent-in-laravel/#google_vignette

https://codebrisk.com/blog/make-your-laravel-app-compliant-with-the-eu-gdpr-cookie-law

https://github.com/statikbe/laravel-cookie-consent

https://github.com/scify/laravel-cookies-consent


<a id="cookie-consent-75aaf34779"></a>

## cookie consent

Fonte `cookie_consent.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "cookie consent"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "cookie consent"
issues: []
discussions: []
status: stale
~~~

</details>

> Nota 2026-10-14 (docs-audit): Superato da cookie-banner.md (DCP-153, 2026-10-14): non descrive il banner che gira. Il contenuto e' conservato come cronologia. Contenuto non riscritto, verificare prima di usarlo.

# Cookie Consent

---
module: theme
topic: cookie_consent
canonical: ../../../Themes/docs/shared-components/cookie-consent.md
---

See canonical documentation: ../../../Themes/docs/shared-components/cookie-consent.md


<a id="cookiebar-integration-4d0e8b480c"></a>

## Integrazione della cookiebar (superato)

Fonte `cookiebar-integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Integrazione della cookiebar (superato)"
type: note
status: stale
stale_reason: "Superato da cookie-banner.md (DCP-153, 2026-10-14): non descrive il banner che gira. Il contenuto resta come cronologia."
superseded_by: cookie-banner.md
updated: 2026-10-14
tags: [gdpr, cookie, stale]
qmd: "cookiebar superato cookie-banner dcp-153"
~~~

</details>

# Cookiebar multilingua: Bootstrap Italia + Gdpr

## Scopo

La Cookiebar è il punto di informazione e scelta iniziale per i visitatori
anonimi. Mantiene il contratto UX di Bootstrap Italia (`.cookiebar`, azioni
chiare, link alle preferenze), ma non importa Bootstrap: il rendering usa
TailwindCSS, Alpine.js e DaisyUI. Lit e Flowbite restano parte dello stack
disponibile, senza introdurre codice inutile in questo componente.

La Cookiebar non sostituisce il modulo Gdpr: il modulo resta proprietario delle
informative, dei trattamenti, dei consensi autenticati, delle revoche e
dell'audit. La preferenza del visitatore anonimo è invece un cookie tecnico
gestito dal package consent.

## Runtime scelto

Il runtime unico è `statikbe/laravel-cookie-consent`, già richiesto da
`Modules/Gdpr/composer.json` e bloccato nel lockfile. `GdprServiceProvider`
registra `CookieConsentMiddleware` quando `GdprData::$cookie_banner_on` è
abilitato; il middleware inietta la view prima di `</body>` nelle risposte HTML.
La posizione visiva è fissa in fondo alla viewport, quindi non dipende dal
layout specifico e non viene duplicata nelle singole pagine.

La view pubblicata è sovrascritta qui:

```text
resources/views/vendor/cookie-consent/index.blade.php
```

e delega all'implementazione canonica del tema:

```text
Themes/Sixteen/resources/views/components/feedback/cookiebar.blade.php
```

I layout Sixteen non devono includere manualmente la Cookiebar: il middleware
è l'unico punto globale di injection.

## Contratto di consenso

La configurazione canonica è `config/cookie-consent.php`:

| Elemento | Valore |
|---|---|
| Chiave cookie | `__cookie_consent` |
| Solo necessari | `false` |
| Analytics | `2` |
| Marketing | `3` |
| Analytics + marketing | `true` |
| Durata | `365` giorni |

Il componente legge questi valori tramite `config()` e salva la scelta con
Alpine. Non introduce una seconda chiave in `localStorage` e non usa
`gdpr_cookie_consent`.

Le azioni sono:

- `Preferenze`: apre la policy/preference page localizzata del progetto;
- `Solo necessari`: salva il valore tecnico di diniego delle categorie opzionali;
- `Accetto`: salva il consenso alle categorie configurate come entrambe.

Prima della scelta il banner non abilita analytics, marketing o terze parti.
Il semplice rendering della Cookiebar non è consenso.

## Multilingua

Tutte le stringhe della Cookiebar passano da `__()` e quindi dal catalogo di
traduzioni Laravel. Il link usa `LaravelLocalization::localizeURL()` per
conservare la lingua attiva. La pagina tecnica `/{locale}/cookie-policy` espone
l'inventario minimo dei cookie tecnici e di preferenza e rimanda all'informativa
privacy. Il contenuto deve restare coerente con la lingua attiva e descrivere
almeno cookie, finalità, durata, categorie, base giuridica e modalità di revoca.

Non inserire testi hardcoded in una sola lingua e non usare URL assoluti verso
una sola versione linguistica.

## Scelta tra i package

`spatie/laravel-cookie-consent` è stato studiato ma non viene installato:
fornisce un flusso più semplice e non copre il contratto a categorie e il
diniego esplicito richiesto da questa integrazione. Aggiungerlo accanto a
Statikbe creerebbe due runtime, cookie e comportamenti concorrenti.

## Accessibilità e vincoli

- un solo landmark `region` con etichetta accessibile;
- azioni native `button` e link tastierabili;
- target touch minimo tramite classi DaisyUI/Tailwind;
- `x-cloak`, `x-show` e transizione Alpine senza Bootstrap JS;
- nessun `data-bs-*`, Bootstrap CSS o Bootstrap JS;
- la classe semantica `cookiebar` resta per compatibilità e test di contratto.

## Verifica

Da `laravel/`:

```bash
php artisan view:cache
php artisan config:clear
php artisan route:list
```

Verificare inoltre in browser, per ogni lingua pubblica, primo accesso senza
`__cookie_consent`, azioni da tastiera, persistenza, ritorno alla policy e
assenza di script/richieste opzionali prima del consenso.

Questa integrazione è una misura tecnica: non sostituisce la verifica del
titolare, dei responsabili, delle finalità effettive, dei trasferimenti e
dell'inventario reale prima della messa in produzione.

## Riferimenti

- [Bootstrap Italia Cookiebar](https://italia.github.io/bootstrap-italia/docs/componenti/cookiebar/)
- [Spatie Laravel Cookie Consent](https://github.com/spatie/laravel-cookie-consent)
- [Statikbe Laravel Cookie Consent](https://github.com/statikbe/laravel-cookie-consent)
- `Modules/Gdpr/docs/cookie-consent.md`


<a id="core-functionality-8818d7d702"></a>

## core functionality

Fonte `core-functionality.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "core functionality"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "core functionality"
issues: []
discussions: []
module: theme
topic: core-functionality
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="custom-404-page-1ac71ebd26"></a>

## custom 404 page

Fonte `custom-404-page.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom 404 page"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page"
issues: []
discussions: []
module: theme
topic: custom-404-page
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="custom-404-page-a87230b72f"></a>

## custom 404 page

Fonte `custom_404_page.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "custom 404 page"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "custom 404 page"
issues: []
discussions: []
module: theme
topic: custom_404_page
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="customization-131c6a14a1"></a>

## customization

Fonte `customization.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "customization"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customization"
issues: []
discussions: []
module: theme
topic: customization
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="customizing-your-site-4eb0abbdbe"></a>

## Customizing Your Site

Fonte `customizing-your-site.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site"
issues: []
discussions: []
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading

## h2 Heading

### h3 Heading

#### h4 Heading

##### h5 Heading

###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>

## Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](laravel/modules/gdpr/docs/customizing-your-site.md)
* [customizing-your-site.md](laravel/modules/xot/docs/customizing-your-site.md)
* [customizing-your-site.md](laravel/modules/ui/docs/customizing-your-site.md)
* [customizing-your-site.md](laravel/modules/tenant/docs/it/customizing-your-site.md)
* [customizing-your-site.md](laravel/modules/cms/docs/customizing-your-site.md)


<a id="customizing-your-site-89c1819554"></a>

## Customizing Your Site

Fonte `customizing_your_site.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "customizing your site"
issues: []
discussions: []
title: Customizing Your Site
description: Customizing your Jigsaw docs site
extends: _layouts.documentation
section: content
status: draft
~~~

</details>

# Customizing Your Site {#customizing}

## Styles

This starter template comes pre-loaded with [Tailwind CSS](https://tailwindcss.com), a utility CSS framework that allows you to customize and build complex designs without touching a line of CSS. There are also a few base Sass files in the `/source/_assets/sass` folder, set up with the expectation that you can add any custom CSS into `_documentation.scss`.

> You can re-work the architecture of the Sass includes any way you’d like; just make sure to keep the `@tailwind` references in your final files.

```scss
// source/_assets/sass/main.scss

@tailwind preflight;
@tailwind components;

// Code syntax highlighting,
// powered by https://highlightjs.org
@import '~highlight.js/styles/a11y-light.css';

@import 'base';
@import 'navigation';
@import 'documentation';

@tailwind utilities;
```

---

## Typography Styles {#customizing-typography}

Here’s a quick preview of what some of the basic type styles will look like in this starter template:

<div markdown="1" class="example pt-6">

# h1 Heading

## h2 Heading

### h3 Heading

#### h4 Heading

##### h5 Heading

###### h6 Heading

The quick brown fox jumps over the lazy dog

<s>The quick brown fox jumps over the lazy dog</s>

<u>The quick brown fox jumps over the lazy dog</u>

_The quick brown fox jumps over the lazy dog_

**The quick brown fox jumps over the lazy dog**

`The quick brown fox jumps over the lazy dog`

<small>The quick brown fox jumps over the lazy dog</small>

> The quick brown fox jumps over the lazy dog

[The quick brown fox jumps over the lazy dog](#)

```php
class Foo extends bar
{
    public function fooBar()
    {
        //
    }
}
```

</div>

## Collegamenti tra versioni di customizing-your-site.md
* [customizing-your-site.md](raccolta-funzionalita-parte-a.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-a.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-a.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-a.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](raccolta-funzionalita-parte-a.md#customizing-your-site-4eb0abbdbe)


<a id="cyclomatic-complexity-report-021c74e22e"></a>

## Cyclomatic Complexity Report - Module: Gdpr

Fonte `cyclomatic-complexity-report.md`

# Cyclomatic Complexity Report - Module: Gdpr

**Generated:** 2025-10-01 19:44:11
**Analyzer:** Super Mucca 🐮

---

## 📊 Summary Statistics

| Metric | Value |
|--------|-------|
| Total PHP Files | 98 |
| Total Lines of Code | 4886 |
| Total Classes/Traits/Interfaces | 67 |
| Total Methods | 143 |
| High Complexity Methods (>10) | 0 |

---

## 🎯 Cyclomatic Complexity Overview

### What is Cyclomatic Complexity?

La complessità ciclomatica è una metrica del software che misura la complessità di un programma.
Viene calcolata contando il numero di percorsi di esecuzione indipendenti attraverso il codice sorgente.

### Interpretation Guidelines

| Complexity | Risk Level | Recommendation |
|------------|------------|----------------|
| 1-10 | ✅ Low | Simple method, low risk |
| 11-20 | ⚠️ Moderate | Consider refactoring |
| 21-50 | 🔴 High | Should refactor |
| >50 | 💀 Very High | Must refactor immediately |

---

## ✅ Excellent!

No methods with high complexity found. All methods have complexity ≤ 10.

---

## 📈 Complexity Distribution

| Risk Level | Count | Percentage |
|------------|-------|------------|
| ✅ Low (1-10) | 122 | 100.0% |
| ⚠️ Moderate (11-20) | 0 | 0.0% |
| 🔴 High (21-50) | 0 | 0.0% |
| 💀 Very High (>50) | 0 | 0.0% |

---

## 📐 Statistical Analysis

| Metric | Value |
|--------|-------|
| Average Complexity | 1.11 |
| Median Complexity | 1 |
| Maximum Complexity | 5 |

---

## 💡 Recommendations

✅ **Great job!** This module has excellent code quality with no high-complexity methods.

Continue following best practices:
- Keep methods focused on a single responsibility
- Extract complex logic into separate methods
- Use early returns to reduce nesting

---

## 📚 References

- [Cyclomatic Complexity - Wikipedia](https://en.wikipedia.org/wiki/Cyclomatic_complexity)
- [Refactoring Guru - Code Smells](https://refactoring.guru/refactoring/smells)
- [Martin Fowler - Refactoring](https://refactoring.com/)

---

*Report generated by Super Mucca Analyzer 🐮*


<a id="dependencies-1bdc56ae5b"></a>

## dependencies

Fonte `dependencies.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dependencies"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dependencies"
issues: []
discussions: []
status: draft
~~~

</details>

# Dependencies (Module Gdpr)

Canonical dependency map:

- [../../../../docs/dependencies.md](../../../../docs/dependencies.md)

Module/theme specific notes:

- (add notes here when a dependency is directly used by this module/theme)

Installed packages index:

- [../../../../docs/packages/index.md](../../../../docs/packages/index.md)


<a id="dependency-intelligence-535a24e29f"></a>

## dependency intelligence

Fonte `dependency-intelligence.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dependency intelligence"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dependency intelligence"
issues: []
discussions: []
status: draft
~~~

</details>

# Dependency Intelligence - Module Gdpr

Aggiornato da `composer show` il 2026-03-02.

## Runtime dependencies (`require`)

| Package | Constraint | Installed | Area |
|---|---|---|---|
| `statikbe/laravel-cookie-consent` | `^1.0` | `1.11.4` | `application-support` |

## Dev dependencies (`require-dev`)

| Package | Constraint | Installed | Area |
|---|---|---|---|
| _(none)_ | - | - | - |

## Declared but missing from installed set

- Nessun pacchetto mancante nel lock corrente.

## Workspace critical runtime versions

- `laravel/framework`: `v12.52.0`
- `laravel/folio`: `v1.1.12`
- `livewire/livewire`: `v4.1.4`
- `livewire/volt`: `v1.10.2`
- `filament/filament`: `v5.2.1`
- `nwidart/laravel-modules`: `v12.0.4`
- `calebporzio/sushi`: `v2.5.3`
- `mcamara/laravel-localization`: `v2.3.0`
- `spatie/laravel-data`: `4.19.1`
- `spatie/laravel-queueable-action`: `2.16.2`

## Chaos monkey focus points

- Verificare breaking changes su dipendenze `admin-ui` (Filament/Livewire) prima di toccare pagine o widget.
- Verificare coerenza tra package lock e vincoli modulo dopo merge di `Modules/*/composer.json`.
- Se un modulo ha `require` vuoto, i rischi runtime arrivano soprattutto da dipendenze transitivamente fornite da Xot/app root.

## Deep Study References

- [Composer packages study](../../../../docs/architecture/composer-packages-study.md)
- [Composer packages full inventory](../../../../docs/architecture/composer-packages-full-inventory.md)


<a id="development-a8a79d0841"></a>

## development

Fonte `development.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "development"
type: note
status: draft
updated: 2026-10-18
tags: [docs, gdpr]
qmd: "development gdpr"
~~~

</details>




<a id="archive-raw-bb1010fc52"></a>

## Digest raw

Fonte `digests/archive-raw.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest raw"
type: digest
status: active
qmd: "digest ceiling 100 archive-raw"
~~~

</details>

# Digest raw

Sorgenti fuse da `raw/` (17 file):

- `raw/README.md` — README
- `raw/index.md` — Raw Sources — Gdpr
- `raw/root-import/google-analytics.md` — google-analytics
- `raw/root-import/consents.md` — consents
- `raw/root-import/cloudflare-1.md` — cloudflare-1
- `raw/root-import/changelog.md` — Changelog
- `raw/root-import/cookie-consent.md` — cookie-consent
- `raw/root-import/consents-1.md` — consents-1
- `raw/root-import/repo.md` — repo
- `raw/root-import/repo-1.md` — repo-1
- `raw/root-import/filament-1.md` — filament-1
- `raw/root-import/google-analytics-1.md` — google-analytics-1
- `raw/root-import/filament.md` — filament
- `raw/root-import/cookie-consent-1.md` — cookie-consent-1
- `raw/root-import/cloudflare.md` — cloudflare
- `raw/root-import/links.md` — links
- `raw/root-import/links-1.md` — links-1


<a id="archive-root-md-files-0f89cbf4ec"></a>

## Digest root-md-files

Fonte `digests/archive-root-md-files.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Digest root-md-files"
type: digest
status: active
qmd: "digest ceiling 100 archive-root-md-files"
~~~

</details>

# Digest root-md-files

Sorgenti fuse da `root-md-files/` (3 file):

- `root-md-files/google-analytics.md` — google-analytics
- `root-md-files/repo.md` — repo
- `root-md-files/filament.md` — filament


<a id="docs-health-886fe905e7"></a>

## docs health

Fonte `docs-health.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "docs health"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "docs health"
issues: []
discussions: []
status: draft
~~~

</details>

# Docs Health - Gdpr

## Snapshot

- Scope directory: laravel/Modules/Gdpr/docs
- Markdown files (top-level in this docs folder): 135
- Has canonical index 00-index.md: yes
- Has README.md: yes

## Confidence Checklist

- [ ] 00-index links only canonical docs (no obsolete duplicates)
- [ ] README and 00-index are coherent and do not diverge
- [ ] New docs use stable names (no dates in filename)
- [ ] Deprecated docs are explicitly marked and linked to canonical replacements
- [ ] Every technical decision has one canonical reference doc

## Canonical Rules

1. Read order: 00-index.md -> README.md -> focused docs.
2. New documentation must be added to 00-index.md in the same change.
3. If multiple variants exist, keep one canonical file and mark others as deprecated.
4. Prefer short, task-oriented docs over fragmented partial notes.

## Next Maintenance Action

- Run duplicate-name audit and collapse non-canonical variants.
- Update this file when major cleanup is executed.

---
Generated during docs confidence hardening batch (2026-03-07).


<a id="dry-kiss-analysis-c81ace1738"></a>

## DRY & KISS Analysis - Modulo Gdpr

Fonte `dry-kiss-analysis-.md`

# DRY & KISS Analysis - Modulo Gdpr

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 94%
**KISS Score:** ✅ 90%

## ✅ Stato Attuale

### BaseModel
```php
abstract class BaseModel extends \Modules\Xot\Models\XotBaseModel
{
    protected $connection = 'user';  // Condivide DB con User

    protected function casts(): array {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',
        ]);
    }
}
```

**Righe:** 13
**DRY Level:** ✅ 94%
**Nota:** Usa connection 'user' (condiviso)

## 🎯 Raccomandazioni
- ✅ Connection 'user': Corretto (dati GDPR con utenti)
- ⏸️ verified_at: Valutare se necessario
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS_2025-10-15.md)
[DRY/KISS Global](../../../docs/dry_kiss_analysis_2025-10-15.md)


<a id="dry-kiss-analysis-conflict-3d3f1baab1"></a>

## 🐄✨ DRY & KISS Analysis - Modulo Gdpr

Fonte `dry-kiss-analysis-conflict.md`

# 🐄✨ DRY & KISS Analysis - Modulo Gdpr

**Data Analisi:** 2025-12-02
**Data Analisi:** [DATE]
**Status:** ✅ REFACTORING COMPLETATO (Parziale)

---

## 📊 Struttura Modulo

| Categoria | Quantità | Note |
|-----------|----------|------|
| **Models** | 13 | Base models refactorati |
| **Resources** | 4 | - |
| **Docs** | 78+ | In aggiornamento |

---

## 🎯 VALUTAZIONE COMPLESSIVA

| Principio | Score | Stato |
|-----------|-------|-------|
| **DRY** | 9/10 | 🟢 Ottimo (dopo refactoring) |
| **KISS** | 9/10 | 🟢 Ottimo |
| **SOLID** | 8/10 | 🟢 Buono |
| **Laraxot** | 10/10 | 🟢 Compliant |

---

## ✅ AZIONI COMPLETATE (2025-12-02)
## ✅ AZIONI COMPLETATE ([DATE])

### 1. Refactoring Base Models
I seguenti file sono stati refactorati per estendere le classi base di `Modules\Xot` e rimuovere codice duplicato (~150 LOC rimosse):

*   `Modules/Gdpr/app/Models/BaseMorphPivot.php`:
    *   Estende `Modules\Xot\Models\XotBaseMorphPivot`
    *   Rimosso duplicati (traits, properties)
    *   Impostato `$connection = 'gdpr'`

*   `Modules/Gdpr/app/Models/BasePivot.php`:
    *   Estende `Modules\Xot\Models\XotBasePivot`
    *   Rimosso duplicati
    *   Impostato `$connection = 'gdpr'`

*   `Modules/Gdpr/app/Models/BaseModel.php`:
    *   Impostato `$connection = 'gdpr'` (era 'user')

---

## ⚠️ PROSSIMI PASSI

1.  **Verifica Risorse**: Controllare che le Resources estendano `XotBaseResource` e non abbiano `getTableColumns`.
2.  **Verifica Pagine**: Controllare che le Pages estendano `XotBasePage` e non abbiano proprietà di navigazione.
3.  **Docs Cleanup**: Consolidare la documentazione esistente.

---

## 📋 CHECKLIST

- [x] BaseMorphPivot refactoring
- [x] BasePivot refactoring
- [x] BaseModel connection fix
- [ ] Resources audit
- [ ] Pages audit


<a id="dry-kiss-analysis-91afb28b93"></a>

## dry kiss analysis

Fonte `dry-kiss-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "dry kiss analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "dry kiss analysis"
issues: []
discussions: []
status: draft
~~~

</details>

# DRY & KISS Analysis - Modulo Gdpr

**Data:** 15 Ottobre 2025
**DRY Score:** ✅ 94%
**KISS Score:** ✅ 90%

## ✅ Stato Attuale

### BaseModel
```php
abstract class BaseModel extends \Modules\Xot\Models\XotBaseModel
{
    protected $connection = 'user';  // Condivide DB con User

    protected function casts(): array {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',
        ]);
    }
}
```

**Righe:** 13
**DRY Level:** ✅ 94%
**Nota:** Usa connection 'user' (condiviso)

## 🎯 Raccomandazioni
- ✅ Connection 'user': Corretto (dati GDPR con utenti)
- ⏸️ verified_at: Valutare se necessario
- 🔄 ServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS_2025-10-15.md)


<a id="duplicate-files-to-remove-75a97e5f14"></a>

## File Duplicati da Eliminare - Modulo Gdpr

Fonte `duplicate-files-to-remove.md`

# File Duplicati da Eliminare - Modulo Gdpr

## 🗑️ File da Eliminare (Case Sensitivity)

```bash
# Elimina file lowercase (duplicati)
rm Modules/Gdpr/tests/Feature/conflictresolutiontest.php
```

## ✅ File da Mantenere

```bash
# Mantieni file UpperCamelCase (corretto PSR-4)
Modules/Gdpr/tests/Feature/ConflictResolutionTest.php
```

## 📜 Regola

**File PHP con classi DEVONO usare UpperCamelCase (PascalCase) identico al nome della classe (PSR-4).**

Vedi documentazione completa: [Xot/docs/file-naming-case-sensitivity.md](../../Xot/docs/file-naming-case-sensitivity.md)
Vedi documentazione completa: [Xot/docs/file-naming-case-sensitivity.md](../../xot/docs/file-naming-case-sensitivity.md)

## ⚠️ Problema

Su Linux (production): due file diversi
Su Windows/macOS (dev): stesso file → **conflitti Git**

## 🔧 Comando Cleanup

### Manuale
```bash
cd laravel
rm Modules/Gdpr/tests/Feature/conflictresolutiontest.php
git add -A
git commit -m "fix: remove lowercase duplicate test file (PSR-4 compliance)"
```

### Automatico (Tutti i Moduli)
```bash
# Script automatico (include anche altri moduli)
bashscripts/fix/cleanup-case-duplicates.sh
```

---

**Riferimenti**:
- [Xot File Naming Rules](../../Xot/docs/file-naming-case-sensitivity.md)
- [Bashscripts Location Policy](../../Xot/docs/bashscripts-location-policy.md)
- [Xot File Naming Rules](../../xot/docs/file-naming-case-sensitivity.md)
- [Bashscripts Location Policy](../../xot/docs/bashscripts-location-policy.md)


<a id="duplicate-methods-analysis-2ce5b65c3c"></a>

## Analisi Metodi Duplicati - Modulo Gdpr

Fonte `duplicate-methods-analysis.md`

# Analisi Metodi Duplicati - Modulo Gdpr

**Data Generazione**: 2025-10-15 06:41:17
**Totale Gruppi di Duplicati**:

## Sommario Esecutivo

Questo documento identifica i metodi duplicati nel modulo **Gdpr** che potrebbero beneficiare di refactoring.

### Statistiche

| Tipo Refactoring | Conteggio |
|------------------|----------:|
| **Trait** | 0 |
| **Base Class** | 0 |
| **Interface** | 1 |
| **Altro** | 0 |

## Dettaglio Metodi Duplicati

### 1. Metodo: `casts`

**Tipo Refactoring**: `Interface` | **Complessità**: 🟢 Low | **Confidenza**: ❌ 33%

**Trovato in  file105 file**:

- `BaseModel::casts` - [Modules/Activity/app/Models/BaseModel.php:56](Modules/Activity/app/Models/BaseModel.php) (Modulo: Activity)
- `Article::casts` - [Modules/Blog/app/Models/Article.php:273](Modules/Blog/app/Models/Article.php) (Modulo: Blog)
- `Banner::casts` - [Modules/Blog/app/Models/Banner.php:196](Modules/Blog/app/Models/Banner.php) (Modulo: Blog)
- `BaseModel::casts` - [Modules/Blog/app/Models/BaseModel.php:65](Modules/Blog/app/Models/BaseModel.php) (Modulo: Blog)
- `BaseMorphPivot::casts` - [Modules/Blog/app/Models/BaseMorphPivot.php:57](Modules/Blog/app/Models/BaseMorphPivot.php) (Modulo: Blog)
- `BasePivot::casts` - [Modules/Blog/app/Models/BasePivot.php:51](Modules/Blog/app/Models/BasePivot.php) (Modulo: Blog)
- `BaseTreeModel::casts` - [Modules/Blog/app/Models/BaseTreeModel.php:55](Modules/Blog/app/Models/BaseTreeModel.php) (Modulo: Blog)
- `Category::casts` - [Modules/Blog/app/Models/Category.php:200](Modules/Blog/app/Models/Category.php) (Modulo: Blog)
- `Menu::casts` - [Modules/Blog/app/Models/Menu.php:148](Modules/Blog/app/Models/Menu.php) (Modulo: Blog)
- `Taggable::casts` - [Modules/Blog/app/Models/Taggable.php:135](Modules/Blog/app/Models/Taggable.php) (Modulo: Blog)
- `Attachment::casts` - [Modules/Cms/app/Models/Attachment.php:144](Modules/Cms/app/Models/Attachment.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Cms/app/Models/BaseModel.php:60](Modules/Cms/app/Models/BaseModel.php) (Modulo: Cms)
- `BaseModelLang::casts` - [Modules/Cms/app/Models/BaseModelLang.php:58](Modules/Cms/app/Models/BaseModelLang.php) (Modulo: Cms)
- `BaseMorphPivot::casts` - [Modules/Cms/app/Models/BaseMorphPivot.php:56](Modules/Cms/app/Models/BaseMorphPivot.php) (Modulo: Cms)
- `BasePivot::casts` - [Modules/Cms/app/Models/BasePivot.php:52](Modules/Cms/app/Models/BasePivot.php) (Modulo: Cms)
- `BaseTreeModel::casts` - [Modules/Cms/app/Models/BaseTreeModel.php:163](Modules/Cms/app/Models/BaseTreeModel.php) (Modulo: Cms)
- `Menu::casts` - [Modules/Cms/app/Models/Menu.php:190](Modules/Cms/app/Models/Menu.php) (Modulo: Cms)
- `Page::casts` - [Modules/Cms/app/Models/Page.php:123](Modules/Cms/app/Models/Page.php) (Modulo: Cms)
- `PageContent::casts` - [Modules/Cms/app/Models/PageContent.php:104](Modules/Cms/app/Models/PageContent.php) (Modulo: Cms)
- `Section::casts` - [Modules/Cms/app/Models/Section.php:84](Modules/Cms/app/Models/Section.php) (Modulo: Cms)
- `BaseModel::casts` - [Modules/Comment/app/Models/BaseModel.php:44](Modules/Comment/app/Models/BaseModel.php) (Modulo: Comment)
- `BaseMorphPivot::casts` - [Modules/Comment/app/Models/BaseMorphPivot.php:54](Modules/Comment/app/Models/BaseMorphPivot.php) (Modulo: Comment)
- `BasePivot::casts` - [Modules/Comment/app/Models/BasePivot.php:41](Modules/Comment/app/Models/BasePivot.php) (Modulo: Comment)
- `Activity::casts` - [Modules/Fixcity/app/Models/Activity.php:50](Modules/Fixcity/app/Models/Activity.php) (Modulo: Fixcity)
- `BaseModel::casts` - [Modules/Fixcity/app/Models/BaseModel.php:47](Modules/Fixcity/app/Models/BaseModel.php) (Modulo: Fixcity)
- `BasePivot::casts` - [Modules/Fixcity/app/Models/BasePivot.php:49](Modules/Fixcity/app/Models/BasePivot.php) (Modulo: Fixcity)
- `Category::casts` - [Modules/Fixcity/app/Models/Category.php:117](Modules/Fixcity/app/Models/Category.php) (Modulo: Fixcity)
- `Faq::casts` - [Modules/Fixcity/app/Models/Faq.php:63](Modules/Fixcity/app/Models/Faq.php) (Modulo: Fixcity)
- `FaqCategory::casts` - [Modules/Fixcity/app/Models/FaqCategory.php:67](Modules/Fixcity/app/Models/FaqCategory.php) (Modulo: Fixcity)
- `PushSubscription::casts` - [Modules/Fixcity/app/Models/PushSubscription.php:58](Modules/Fixcity/app/Models/PushSubscription.php) (Modulo: Fixcity)
- `Ticket::casts` - [Modules/Fixcity/app/Models/Ticket.php:188](Modules/Fixcity/app/Models/Ticket.php) (Modulo: Fixcity)
- `TicketCategory::casts` - [Modules/Fixcity/app/Models/TicketCategory.php:51](Modules/Fixcity/app/Models/TicketCategory.php) (Modulo: Fixcity)
- `BaseModel::casts` - [Modules/Gdpr/app/Models/BaseModel.php:58](Modules/Gdpr/app/Models/BaseModel.php)
- `BaseMorphPivot::casts` - [Modules/Gdpr/app/Models/BaseMorphPivot.php:67](Modules/Gdpr/app/Models/BaseMorphPivot.php)
- `BasePivot::casts` - [Modules/Gdpr/app/Models/BasePivot.php:47](Modules/Gdpr/app/Models/BasePivot.php)
- `Address::casts` - [Modules/Geo/app/Models/Address.php:190](Modules/Geo/app/Models/Address.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Geo/app/Models/BaseModel.php:59](Modules/Geo/app/Models/BaseModel.php) (Modulo: Geo)
- `BaseMorphPivot::casts` - [Modules/Geo/app/Models/BaseMorphPivot.php:59](Modules/Geo/app/Models/BaseMorphPivot.php) (Modulo: Geo)
- `BasePivot::casts` - [Modules/Geo/app/Models/BasePivot.php:45](Modules/Geo/app/Models/BasePivot.php) (Modulo: Geo)
- `Comune::casts` - [Modules/Geo/app/Models/Comune.php:131](Modules/Geo/app/Models/Comune.php) (Modulo: Geo)
- `Locality::casts` - [Modules/Geo/app/Models/Locality.php:53](Modules/Geo/app/Models/Locality.php) (Modulo: Geo)
- `Location::casts` - [Modules/Geo/app/Models/Location.php:89](Modules/Geo/app/Models/Location.php) (Modulo: Geo)
- `Place::casts` - [Modules/Geo/app/Models/Place.php:117](Modules/Geo/app/Models/Place.php) (Modulo: Geo)
- `BaseModel::casts` - [Modules/Job/app/Models/BaseModel.php:74](Modules/Job/app/Models/BaseModel.php) (Modulo: Job)
- `BaseMorphPivot::casts` - [Modules/Job/app/Models/BaseMorphPivot.php:56](Modules/Job/app/Models/BaseMorphPivot.php) (Modulo: Job)
- `Export::casts` - [Modules/Job/app/Models/Export.php:77](Modules/Job/app/Models/Export.php) (Modulo: Job)
- `FailedImportRow::casts` - [Modules/Job/app/Models/FailedImportRow.php:81](Modules/Job/app/Models/FailedImportRow.php) (Modulo: Job)
- `FailedJob::casts` - [Modules/Job/app/Models/FailedJob.php:81](Modules/Job/app/Models/FailedJob.php) (Modulo: Job)
- `Import::casts` - [Modules/Job/app/Models/Import.php:120](Modules/Job/app/Models/Import.php) (Modulo: Job)
- `Job::casts` - [Modules/Job/app/Models/Job.php:134](Modules/Job/app/Models/Job.php) (Modulo: Job)
- `JobBatch::casts` - [Modules/Job/app/Models/JobBatch.php:182](Modules/Job/app/Models/JobBatch.php) (Modulo: Job)
- `JobManager::casts` - [Modules/Job/app/Models/JobManager.php:163](Modules/Job/app/Models/JobManager.php) (Modulo: Job)
- `Result::casts` - [Modules/Job/app/Models/Result.php:111](Modules/Job/app/Models/Result.php) (Modulo: Job)
- `Schedule::casts` - [Modules/Job/app/Models/Schedule.php:209](Modules/Job/app/Models/Schedule.php) (Modulo: Job)
- `ScheduleHistory::casts` - [Modules/Job/app/Models/ScheduleHistory.php:129](Modules/Job/app/Models/ScheduleHistory.php) (Modulo: Job)
- `Task::casts` - [Modules/Job/app/Models/Task.php:355](Modules/Job/app/Models/Task.php) (Modulo: Job)
- `TaskComment::casts` - [Modules/Job/app/Models/TaskComment.php:57](Modules/Job/app/Models/TaskComment.php) (Modulo: Job)
- `BaseModel::casts` - [Modules/Lang/app/Models/BaseModel.php:63](Modules/Lang/app/Models/BaseModel.php) (Modulo: Lang)
- `BaseModelLang::casts` - [Modules/Lang/app/Models/BaseModelLang.php:71](Modules/Lang/app/Models/BaseModelLang.php) (Modulo: Lang)
- `BaseMorphPivot::casts` - [Modules/Lang/app/Models/BaseMorphPivot.php:55](Modules/Lang/app/Models/BaseMorphPivot.php) (Modulo: Lang)
- `Post::casts` - [Modules/Lang/app/Models/Post.php:292](Modules/Lang/app/Models/Post.php) (Modulo: Lang)
- `TranslationFile::casts` - [Modules/Lang/app/Models/TranslationFile.php:90](Modules/Lang/app/Models/TranslationFile.php) (Modulo: Lang)
- `BaseModel::casts` - [Modules/Media/app/Models/BaseModel.php:61](Modules/Media/app/Models/BaseModel.php) (Modulo: Media)
- `Media::casts` - [Modules/Media/app/Models/Media.php:340](Modules/Media/app/Models/Media.php) (Modulo: Media)
- `BaseModel::casts` - [Modules/Notify/app/Models/BaseModel.php:60](Modules/Notify/app/Models/BaseModel.php) (Modulo: Notify)
- `BaseMorphPivot::casts` - [Modules/Notify/app/Models/BaseMorphPivot.php:56](Modules/Notify/app/Models/BaseMorphPivot.php) (Modulo: Notify)
- `BasePivot::casts` - [Modules/Notify/app/Models/BasePivot.php:52](Modules/Notify/app/Models/BasePivot.php) (Modulo: Notify)
- `Contact::casts` - [Modules/Notify/app/Models/Contact.php:179](Modules/Notify/app/Models/Contact.php) (Modulo: Notify)
- `MailTemplate::casts` - [Modules/Notify/app/Models/MailTemplate.php:100](Modules/Notify/app/Models/MailTemplate.php) (Modulo: Notify)
- `MailTemplateLog::casts` - [Modules/Notify/app/Models/MailTemplateLog.php:68](Modules/Notify/app/Models/MailTemplateLog.php) (Modulo: Notify)
- `MailTemplateVersion::casts` - [Modules/Notify/app/Models/MailTemplateVersion.php:132](Modules/Notify/app/Models/MailTemplateVersion.php) (Modulo: Notify)
- `Notification::casts` - [Modules/Notify/app/Models/Notification.php:114](Modules/Notify/app/Models/Notification.php) (Modulo: Notify)
- `NotificationLog::casts` - [Modules/Notify/app/Models/NotificationLog.php:83](Modules/Notify/app/Models/NotificationLog.php) (Modulo: Notify)
- `NotificationTemplate::casts` - [Modules/Notify/app/Models/NotificationTemplate.php:120](Modules/Notify/app/Models/NotificationTemplate.php) (Modulo: Notify)
- `NotificationTemplateVersion::casts` - [Modules/Notify/app/Models/NotificationTemplateVersion.php:67](Modules/Notify/app/Models/NotificationTemplateVersion.php) (Modulo: Notify)
- `NotifyTheme::casts` - [Modules/Notify/app/Models/NotifyTheme.php:186](Modules/Notify/app/Models/NotifyTheme.php) (Modulo: Notify)
- `BaseModel::casts` - [Modules/Rating/app/Models/BaseModel.php:55](Modules/Rating/app/Models/BaseModel.php) (Modulo: Rating)
- `BaseMorphPivot::casts` - [Modules/Rating/app/Models/BaseMorphPivot.php:59](Modules/Rating/app/Models/BaseMorphPivot.php) (Modulo: Rating)
- `Rating::casts` - [Modules/Rating/app/Models/Rating.php:132](Modules/Rating/app/Models/Rating.php) (Modulo: Rating)
- `BaseModel::casts` - [Modules/Tenant/app/Models/BaseModel.php:61](Modules/Tenant/app/Models/BaseModel.php) (Modulo: Tenant)
- `Tenant::casts` - [Modules/Tenant/app/Models/Tenant.php:93](Modules/Tenant/app/Models/Tenant.php) (Modulo: Tenant)
- `TestSushiModel::casts` - [Modules/Tenant/app/Models/TestSushiModel.php:127](Modules/Tenant/app/Models/TestSushiModel.php) (Modulo: Tenant)
- `name::casts` - [Modules/User/app/Models/Authentication.php:74](Modules/User/app/Models/Authentication.php) (Modulo: User)
- `AuthenticationLog::casts` - [Modules/User/app/Models/AuthenticationLog.php:62](Modules/User/app/Models/AuthenticationLog.php) (Modulo: User)
- `BaseModel::casts` - [Modules/User/app/Models/BaseModel.php:58](Modules/User/app/Models/BaseModel.php) (Modulo: User)
- `BaseMorphPivot::casts` - [Modules/User/app/Models/BaseMorphPivot.php:65](Modules/User/app/Models/BaseMorphPivot.php) (Modulo: User)
- `BasePivot::casts` - [Modules/User/app/Models/BasePivot.php:49](Modules/User/app/Models/BasePivot.php) (Modulo: User)
- `BaseProfile::casts` - [Modules/User/app/Models/BaseProfile.php:169](Modules/User/app/Models/BaseProfile.php) (Modulo: User)
- `BaseUser::casts` - [Modules/User/app/Models/BaseUser.php:85](Modules/User/app/Models/BaseUser.php) (Modulo: User)
- `BaseUuidModel::casts` - [Modules/User/app/Models/BaseUuidModel.php:59](Modules/User/app/Models/BaseUuidModel.php) (Modulo: User)
- `Device::casts` - [Modules/User/app/Models/Device.php:60](Modules/User/app/Models/Device.php) (Modulo: User)
- `DeviceUser::casts` - [Modules/User/app/Models/DeviceUser.php:100](Modules/User/app/Models/DeviceUser.php) (Modulo: User)
- `ModelHasRole::casts` - [Modules/User/app/Models/ModelHasRole.php:75](Modules/User/app/Models/ModelHasRole.php) (Modulo: User)
- `Notification::casts` - [Modules/User/app/Models/Notification.php:80](Modules/User/app/Models/Notification.php) (Modulo: User)
- `OauthAccessToken::casts` - [Modules/User/app/Models/OauthAccessToken.php:57](Modules/User/app/Models/OauthAccessToken.php) (Modulo: User)
- `OauthClient::casts` - [Modules/User/app/Models/OauthClient.php:62](Modules/User/app/Models/OauthClient.php) (Modulo: User)
- `PermissionRole::casts` - [Modules/User/app/Models/PermissionRole.php:53](Modules/User/app/Models/PermissionRole.php) (Modulo: User)
- `SocialProvider::casts` - [Modules/User/app/Models/SocialProvider.php:105](Modules/User/app/Models/SocialProvider.php) (Modulo: User)
- `Team::casts` - [Modules/User/app/Models/Team.php:34](Modules/User/app/Models/Team.php) (Modulo: User)
- `Tenant::casts` - [Modules/User/app/Models/Tenant.php:45](Modules/User/app/Models/Tenant.php) (Modulo: User)
- `BaseExtra::casts` - [Modules/Xot/app/Models/BaseExtra.php:80](Modules/Xot/app/Models/BaseExtra.php) (Modulo: Xot)
- `BaseModel::casts` - [Modules/Xot/app/Models/BaseModel.php:55](Modules/Xot/app/Models/BaseModel.php) (Modulo: Xot)
- `BaseMorphPivot::casts` - [Modules/Xot/app/Models/BaseMorphPivot.php:99](Modules/Xot/app/Models/BaseMorphPivot.php) (Modulo: Xot)
- `Log::casts` - [Modules/Xot/app/Models/Log.php:91](Modules/Xot/app/Models/Log.php) (Modulo: Xot)
- `Module::casts` - [Modules/Xot/app/Models/Module.php:81](Modules/Xot/app/Models/Module.php) (Modulo: Xot)

**Signature**:
```php
protected function casts(): array
```

#### 📊 Analisi Refactoring

##### ✅ Vantaggi

- Riduzione duplicazione codice (105 occorrenze)
- Manutenibilità migliorata
- Consistenza tra moduli
- Contratto chiaro tra moduli
- Flessibilità implementativa

##### ⚠️ Rischi e Considerazioni

- Rischio basso, monitorare test
- Confidenza non ottimale - verificare manualmente
- Verificare compatibilità PHPStan Level Max

##### 💡 Raccomandazione

**Analisi manuale richiesta** - Le differenze tra le implementazioni potrebbero essere significative.

---

---

## Legenda

### Tipo di Refactoring

- **Trait**: Metodi con implementazione identica o molto simile
- **Base Class**: Metodi con logica comune ma implementazioni variabili
- **Interface**: Metodi con stessa signature ma implementazioni diverse
- **Pattern**: Metodi che seguono pattern simili ma richiedono analisi più approfondita

### Complessità di Refactoring

- **Low**: Refactoring semplice, basso rischio
- **Medium**: Refactoring moderato, richiede test accurati
- **High**: Refactoring complesso, richiede analisi approfondita

### Percentuale di Confidenza

Indica quanto è probabile che il refactoring sia vantaggioso:
- **90-100%**: Altamente raccomandato
- **70-89%**: Raccomandato
- **50-69%**: Valutare caso per caso
- **< 50%**: Richiede analisi dettagliata


<a id="duplicate-methods-c6d1b33d8d"></a>

## duplicate methods

Fonte `duplicate_methods.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods"
issues: []
discussions: []
status: superseded
superseded_by: analysis/duplicate-methods.md
~~~

</details>

# Metodi duplicati — Gdpr

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **101**
- Metodi duplicati trovati: **25**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `getFormSchema` | 14 | candidato a trait/helper |
| `getTableColumns` | 12 | candidato a trait/helper |
| `up` | 8 | candidato a trait/helper |
| `execute` | 7 | candidato a trait/helper |
| `getInfolistSchema` | 6 | candidato a trait/helper |
| `getPages` | 6 | candidato a trait/helper |
| `create` | 4 | candidato a trait/helper |
| `definition` | 4 | candidato a trait/helper |
| `delete` | 4 | candidato a trait/helper |
| `forceDelete` | 4 | candidato a trait/helper |
| `restore` | 4 | candidato a trait/helper |
| `update` | 4 | candidato a trait/helper |
| `view` | 4 | candidato a trait/helper |
| `viewAny` | 4 | candidato a trait/helper |
| `booted` | 3 | candidato a trait/helper |
| `getRelations` | 3 | candidato a trait/helper |
| `canView` | 2 | possibile duplicazione |
| `getOptionalConsentTypes` | 2 | possibile duplicazione |
| `getRequiredConsentTypes` | 2 | possibile duplicazione |
| `getView` | 2 | possibile duplicazione |

... altri 5 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.
