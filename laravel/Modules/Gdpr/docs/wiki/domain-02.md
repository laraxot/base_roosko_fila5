# domain-02

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita-parte-a.md`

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

See [architecture](domain-01.md#architecture-4e03c430fc) for design decisions and [testing](domain-05.md#testing-c7f6993de0) for test patterns.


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
* [customizing-your-site.md](domain-02.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](domain-02.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](domain-02.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](domain-02.md#customizing-your-site-4eb0abbdbe)
* [customizing-your-site.md](domain-02.md#customizing-your-site-4eb0abbdbe)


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


---

## Fonte: `docs/wiki/reference/raccolta-funzionalita-parte-b.md`

---
title: "Gdpr · Funzionalita parte b"
type: reference
qmd: "Gdpr Funzionalita parte b indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Funzionalita parte b

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [duplicate methods report](#duplicate-methods-report-df117a1fe3) · `duplicate_methods_report.md`
- [faq](#faq-08c93eef77) · `faq.md`
- [file naming rules](#file-naming-rules-775b95674a) · `file-naming-rules.md`
- [getting started](#getting-started-f007f6cb65) · `getting-started.md`
- [getting started](#getting-started-21db5afce9) · `getting_started.md`
- [google analytics](#google-analytics-c21d128884) · `google-analytics.md`
- [google analytics](#google-analytics-e6bb37f736) · `google_analytics.md`
- [README](#readme-9d3d56c4ff) · `html2pdf/README.md`
- [GDPR Consent Implementation Guide](#implementation-9f74c1a0c7) · `implementation.md`
- [integration](#integration-12f4702b8c) · `integration.md`
- [Investigation Data Subject Requests Automation](#investigation-0eabc71487) · `investigation/investigation.md`
- [lang link 1](#lang-link-collegamento-alle-a3cb25c53c) · `lang-link-collegamento-alle.md`
- [lang link](#lang-link-321cd99265) · `lang-link.md`
- [lang link](#lang-link-26a01fd54d) · `lang_link.md`
- [laravel 13 upgrade](#laravel-13-upgrade-9bdb8658fb) · `laravel-13-upgrade.md`
- [launch plan](#launch-plan-022a725e18) · `launch-plan.md`
- [links](#links-53870392a0) · `links.md`
- [merge conflict files list](#merge-conflict-files-list-28bba57276) · `merge-conflict-files-list.md`
- [conflicts](#conflicts-eafa6de20a) · `merge-conflicts/conflicts.md`
- [conflitti merge risolti](#conflitti-merge-risolti-03b362534b) · `merge-conflicts/conflitti-merge-risolti.md`
- [merge conflicts list](#merge-conflicts-list-f2fe391da4) · `merge-conflicts-list.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-aba23186d4) · `metodi-duplicati-analisi.md`
- [metodi duplicati analisi](#metodi-duplicati-analisi-e3cac28e62) · `metodi_duplicati_analisi.md`
- [metodiuplicati analisi](#metodiuplicati-analisi-4b754ac0c5) · `metodiuplicati-analisi.md`
- [Gdpr Module Analysis](#module-analysis-987766f69c) · `module-analysis.md`
- [navigation](#navigation-5486d0e353) · `navigation.md`
- [Note di codice — Gdpr](#readme-b1b399617f) · `note-codice/README.md`
- [optimization analysis](#optimization-analysis-ef2845b0e8) · `optimization-analysis.md`
- [ottimizzazioni correzioni](#ottimizzazioni-correzioni-7ef73e62af) · `ottimizzazioni-correzioni.md`
- [packages](#packages-e143b3a947) · `packages.md`
- [prd](#prd-6e41214146) · `prd.md`
- [product launch plan](#product-launch-plan-bcc5aa03ad) · `product-launch-plan.md`
- [product requirements](#product-requirements-5109dfdff4) · `product-requirements.md`
- [product strategy](#product-strategy-cf7b020e8f) · `product-strategy.md`
- [provider fix](#provider-fix-b9964a82ea) · `provider-fix.md`
- [readme en](#readme-en-38825943c4) · `readme-en.md`
- [redundancy report](#redundancy-report-89e175d77a) · `redundancy-report.md`
- [register page animations](#register-page-animations-cfd6eaee67) · `register-page-animations.md`
- [register page color system](#register-page-color-system-4c0a58b206) · `register-page-color-system.md`
- [register page enhancements](#register-page-enhancements-2662396ce0) · `register-page-enhancements.md`
- [register page seo](#register-page-seo-86c5c91ad5) · `register-page-seo.md`

<a id="duplicate-methods-report-df117a1fe3"></a>

## duplicate methods report

Fonte `duplicate_methods_report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "duplicate methods report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "duplicate methods report"
issues: []
discussions: []
status: superseded
superseded_by: analysis/duplicate-methods-report.md
~~~

</details>

# Report: Metodi con nome duplicato nei moduli e nei temi

## Introduzione
Questo documento elenca i metodi PHP presenti nei sotto‑directory `laravel/Modules` e `laravel/Themes` che compaiono più di una volta nel codicebase.
L’analisi è stata effettuata mediante **grep** ricorsivo sui file `.php` e il conteggio delle occorrenze è mostrato per ciascun metodo.

## Metodologia
```bash
grep -rhE "function\s+[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" laravel/Modules --include="*.php" | \
  grep -oE "[a-zA-Z_][a-zA-Z0-9_]*\s*\(\)" | \
  sed 's/($//' | \
  sort | \
  uniq -c | \
  sort -rn
```

Il comando restituisce il numero di occorrenze di ogni firma di metodo (`function nome()`).
Sono stati considerati tutti i metodi pubblici, protetti e privati dichiarati all’interno dei file PHP dei moduli e dei temi.

## Risultati
Di seguito la classifica dei metodi più frequenti (solo quelli con più di una occorrenza).

| Conteggio | Nome metodo |
|---------|-------------|
| 500 | `up` |
| 467 | `definition` |
| 463 | `execute` |
| 320 | `down` |
| 257 | `getFormSchema` |
| 208 | `__construct` |
| 146 | `getHeaderActions` |
| 144 | `setUp` |
| 130 | `casts` |
| 124 | `update` |
| 117 | `getInfolistSchema` |
| 116 | `getPages` |
| 115 | `delete` |
| 113 | `create` |
| 107 | `viewAny` |
| 105 | `view` |
|  94 | `handle` |
|  87 | `toArray` |
|  86 | `mount` |
|  79 | `restore` |
|  74 | `getDefaultName` |
|  71 | `getTableFilters` |
|  69 | `make` |
|  68 | `run` |
|  64 | `fromArray` |
|  54 | `render` |
|  53 | `getEloquentQuery` |
|  34 | `configureEmailVerification` |
|  30 | `table` |
|  29 | `getForms` |
|  25 | `getModel` |
|  23 | `getLabel` |
|  22 | `getTableHeaderActions` |
|  22 | `fillForms` |
|  22 | `boot` |
|  21 | `save` |

### Osservazioni
1. **Metodi di ciclo di vita diEloquent/Doctrine** (`up`, `down`, `boot`, `__construct`) sono presenti in quasi tutti i modelli e le classi di migrazione; la loro abbondanza è prevista dal design del framework Laravel.
2. **Metodi di query e risposta** (`getFormSchema`, `getTableSchema`, `getRelations`) compaiono frequentemente nelle classi di repository e dei controller, riflettendo un modello di “*builder*” riutilizzabile.
3. Alcuni metodi come `definition`, `execute` e `handle` sono usati internamente da Laravel per definire comandi Artisan e per la gestione di eventi; la loro presenza multipla è intenzionale.
4. Metodi più specifici del dominio (es. `up`, `down` nelle migrazioni, `mount` nei componenti Livewire, `restore` nelle classi di recupero) mostrano una distribuzione regolare ma non emergono duplicati *inaspettati* al di fuori della struttura di Laravel.

## Conclusioni
- Non sono emersi **metodi con nome duplicato** che violino le convenzioni di Laravel; tutti i nomi ricorrenti sono parte integrante dell’architettura del framework.
- La presenza multipla di metodi come `up`, `definition` e `execute` è **prevista** e non indica errori di progettazione.
- Per future revisioni del codice, potrebbe essere utile:
  1. **Documentare** le classi che sovrascrivono metodi Laravel con intenti specifici, aggiungendo commenti esplicativi.
  2. **Rinominare** eventuali metodi custom che coincidentalmente condividono nomi generici di Laravel per evitare ambiguità (es.: `up` potrebbe essere stato scelto come nome custom in qualche modulo; verificare se necessario).
  3. **Implementare** un piccolo script di linting che evidenzi override non documentati di metodi del nucleo.

## Allegati
- `docs/duplicate_methods_report.md` (questo file)
- Script di ricerca (`find_duplicate_methods.sh`) disponibile in `bashscripts/` per replicare l’analisi.


<a id="faq-08c93eef77"></a>

## faq

Fonte `faq.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "faq"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "faq"
issues: []
discussions: []
module: theme
topic: faq
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="file-naming-rules-775b95674a"></a>

## file naming rules

Fonte `file-naming-rules.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "file naming rules"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "file naming rules"
issues: []
discussions: []
module: theme
topic: file-naming-rules
canonical: ../../../Themes/docs/shared-components/file-naming-rules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/file-naming-rules.md


<a id="getting-started-f007f6cb65"></a>

## getting started

Fonte `getting-started.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "getting started"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "getting started"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Module - Getting Started

This module handles GDPR compliance and data protection features.


<a id="getting-started-21db5afce9"></a>

## getting started

Fonte `getting_started.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "getting started"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "getting started"
issues: []
discussions: []
module: theme
topic: getting_started
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: superseded
superseded_by: lang_link.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="google-analytics-c21d128884"></a>

## google analytics

Fonte `google-analytics.md`

https://plausible.io/
https://plausible.io/


<a id="google-analytics-e6bb37f736"></a>

## google analytics

Fonte `google_analytics.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "google analytics"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "google analytics"
issues: []
discussions: []
status: draft
~~~

</details>

# Google Analytics

---
module: theme
topic: google_analytics
canonical: ../../../Themes/docs/shared-components/google-analytics.md
---

See canonical documentation: ../../../Themes/docs/shared-components/google-analytics.md


<a id="readme-9d3d56c4ff"></a>

## README

Fonte `html2pdf/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
status: draft
~~~

</details>

# Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](./usage.md)
*   [Guida agli Stili](./styling.md)
*   [Funzionalità Avanzate](./advanced.md)
*   [Integrazione con Laravel e Best Practices](./laravel.md)
*   [Configurazione della Sicurezza](./security.md)

---
## 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

## 🆕 **Novità Versione 5.3.x (2025)**

### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](./security.md) configurabile per proteggere da accessi non autorizzati.

### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

### 📄 **Classe html2pdf-same-page**
Previene la divisione di tabelle tra pagine multiple.

### 🎨 **CSS con Variabili di Pagina**
Utilizzo di `[[page_cu]]` nei nomi delle classi CSS.

### 🏷️ **Nuovi Tag HTML Supportati**
- `<strike>` - Testo barrato
- `<figure>` - Contenitori di figure

### 🔧 **Miglioramenti Tecnici**
- **PHP 8.4 Full Support**
- **TCPDF Updated**
- **Performance e Memory Usage migliorati**

---

## 🚀 Installazione e Configurazione

### Composer Installation
```bash
composer require spipu/html2pdf
```

### Dipendenze Richieste
```json
{
    "require": {
        "php": ">=7.2",
        "spipu/html2pdf": "^5.2",
        "tecnickcom/tcpdf": "^6.6"
    }
}
```

### Estensioni PHP Necessarie
```ini
extension=gd
extension=mbstring
```

---

## 🏗️ Architettura nel Progetto

### Struttura di Integrazione
```
Modules/Xot/
├── app/
│   ├── Actions/
│   │   ├── Pdf/
│   │   │   ├── GetPdfContentByRecordAction.php    # PDF da record
│   │   │   ├── ContentPdfAction.php               # PDF da HTML/view
│   │   │   ├── StreamDownloadPdfAction.php        # Download diretto
│   │   │   └── Engine/
│   │   │       ├── SpipuPdfByHtmlAction.php       # Engine spipu
│   │   │       └── SpatiePdfByHtmlAction.php      # Engine spatie
│   └── Datas/
│       └── PdfData.php                            # DTO PDF
```

### Engine Supportati
```php
enum PdfEngineEnum
{
    case SPIPU;    // spipu/html2pdf (default)
    case SPATIE;   // spatie/laravel-pdf (alternative)
}
```


<a id="implementation-9f74c1a0c7"></a>

## GDPR Consent Implementation Guide

Fonte `implementation.md`

# GDPR Consent Implementation Guide

## Overview
This guide outlines the implementation of GDPR consent management in the application, following the project's architectural patterns and requirements.

## Prerequisites

- Laravel 10.x
- PHP 8.2+
- MySQL 8.0+ or PostgreSQL 13+

## Installation

### 1. Install the Package

```bash
composer require maize-tech/laravel-legal-consent
```

### 2. Publish Assets

```bash
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="migrations"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="config"
php artisan vendor:publish --provider="Maize\LegalConsent\LegalConsentServiceProvider" --tag="views"
```

### 3. Run Migrations

```bash
php artisan migrate
```

## Configuration

### 1. Update `config/legal-consent.php`

```php
return [
    'models' => [
        'user' => \Modules\User\Models\User::class,
    ],
    'tables' => [
        'users' => 'users',
    ],
];
```

### 2. Update User Model

```php
use Maize\LegalConsent\CanConsent;

class User extends Authenticatable
{
    use CanConsent;
    // ...
}
```

## Usage

### 1. Middleware

Add the middleware to web routes:

```php
Route::middleware(['web', 'legal.consent'])->group(function () {
    // Protected routes
});
```

### 2. Blade Components

Use the provided Blade components:

```blade
<x-legal-consent-banner />
```

## Customization

### 1. Translations

Publish and modify language files:

```bash
php artisan vendor:publish --tag=lang --force
```

### 2. Views

Customize views in `resources/views/vendor/legal-consent/`

## Testing

Run the test suite:

```bash
composer test
```

## Documentation

For more details, refer to the [official documentation](https://github.com/maize-tech/laravel-legal-consent).
---
module: theme
topic: implementation
canonical: ../../../Themes/docs/shared-components/implementation-guide-1.md
---

See canonical documentation: ../../../Themes/docs/shared-components/implementation-guide-1.md


<a id="integration-12f4702b8c"></a>

## integration

Fonte `integration.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "integration"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "integration"
issues: []
discussions: []
module: theme
topic: integration
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="investigation-0eabc71487"></a>

## Investigation Data Subject Requests Automation

Fonte `investigation/investigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: investigation
title: "Investigation Data Subject Requests Automation"
links: {github_issue: "#XXX"}
status: draft
updated: 2026-10-08
tags: [docs, gdpr, investigation]
qmd: "investigation: data subject requests automation gdpr"
~~~

</details>

# Investigation: Data Subject Requests Automation

## Problem Statement
Analisi delle feature mancanti nel modulo Gdpr.

## Current State
- Documentazione esistente: 11 stories
- Architettura: Actions,Console,Datas,Enums,Filament,Http,Listeners,Models,Providers,View,

## Feature Missing
1. Feature A - descrizione
2. Feature B - descrizione
3. Feature C - descrizione

## Proposed Solution
- Implementare le feature A/B/C usando le regole BMAD
- Seguire: no controller, no services layer, module providers manifest

## Acceptance Criteria
- [ ] APCA contrast ≥75 body, ≥45 large-bold
- [ ] Tokens ONLY, nessun hardcoded hex
- [ ] Stati interattivi completi
- [ ] Prefers-reduced-motion fallback

## Next Steps
1. Completare decision-log
2. Implementare le feature
3. Eseguire audit ux_audit + PHPStan


<a id="lang-link-collegamento-alle-a3cb25c53c"></a>

## lang link 1

Fonte `lang-link-collegamento-alle.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link 1"
issues: []
discussions: []
status: draft
~~~

</details>

# Collegamento alle Traduzioni del Modulo Gdpr

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../../../Lang/docs).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-a.md#introduction-f90b081e51)
- [Struttura delle Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-d.md#structure-762facfb81)
- [Gestione dei File di Lingua](../../lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../../../Lang/docs).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)
* [lang-link.md](domain-02.md#lang-link-321cd99265)


<a id="lang-link-321cd99265"></a>

## lang link

Fonte `lang-link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
module: theme
topic: lang-link
canonical: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/algolia-docsearch-Modules.md


<a id="lang-link-26a01fd54d"></a>

## lang link

Fonte `lang_link.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "lang link"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "lang link"
issues: []
discussions: []
module: theme
topic: lang_link
canonical: ../../../Themes/docs/shared-components/.gitkeep-Modules
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="laravel-13-upgrade-9bdb8658fb"></a>

## laravel 13 upgrade

Fonte `laravel-13-upgrade.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
status: draft
~~~

</details>

# Upgrade Laravel 13 - Gdpr 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Gdpr** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

## 🧘 Principi Applicati
1.  **Isolamento (SOLID)**: Il modulo dichiara ora esplicitamente le proprie dipendenze, riducendo l'accoppiamento con il core.
2.  **Semplicità (KISS)**: Rimossi i wrapper obsoleti e le dipendenze ridondanti.
3.  **Memoria (Documentation)**: Questo documento funge da memoria persistente dell'evoluzione del modulo.

## 🛠️ Modifiche Eseguite
- [x] **PHP ^8.4**: Allineamento ai requisiti di Laravel 13.
- [x] **composer.json**: Aggiornato con `laravel/framework: ^13.0` e `nwidart/laravel-modules: ^13.0`.
- [x] **Namespacing**: Verificata la conformità PSR-4.
- [x] **Configurazione**: Sincronizzate le nuove opzioni di Laravel 13.

## 🚀 Quality Gates (Target)
- **PHPStan**: Level 10 (Zero tolleranza errori).
- **Complexity**: Inferiore a 10 (PHPMD).
- **Pest**: Coverage > 80% (In progress).

## 📝 Note Operative
L'aggiornamento richiede l'esecuzione di `composer go` dalla root per consolidare le dipendenze merged.

---
**Status**: Purificato e Pronto per il Futuro.


<a id="launch-plan-022a725e18"></a>

## launch plan

Fonte `launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "launch plan"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Launch Plan: Gdpr Module

## 🚀 Launch Overview
- **Launch Date:** Q2 2026
- **Launch Lead:** @CoreTeam

## 🎯 Launch Goals
- Deploy stable version of Gdpr Module.


<a id="links-53870392a0"></a>

## links

Fonte `links.md`

https://github.com/maize-tech/laravel-legal-consent
https://github.com/foothing/laravel-gdpr-consent
https://github.com/maize-tech/laravel-legal-consent
https://github.com/foothing/laravel-gdpr-consent


<a id="merge-conflict-files-list-28bba57276"></a>

## merge conflict files list

Fonte `merge-conflict-files-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflict files list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflict files list"
issues: []
discussions: []
module: theme
topic: merge-conflict-files-list
canonical: ../../../Themes/docs/shared-components/merge-conflict-files-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflict-files-list.md


<a id="conflicts-eafa6de20a"></a>

## conflicts

Fonte `merge-conflicts/conflicts.md`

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
status: superseded
superseded_by: ../conflicts.md
~~~

</details>

# Risoluzione Conflitti - Gdpr

## File modificati

## Decisioni adottate


<a id="conflitti-merge-risolti-03b362534b"></a>

## conflitti merge risolti

Fonte `merge-conflicts/conflitti-merge-risolti.md`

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
status: superseded
superseded_by: ../conflitti-merge-risolti.md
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


<a id="merge-conflicts-list-f2fe391da4"></a>

## merge conflicts list

Fonte `merge-conflicts-list.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "merge conflicts list"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "merge conflicts list"
issues: []
discussions: []
module: theme
topic: merge-conflicts-list
canonical: ../../../Themes/docs/shared-components/merge-conflicts-list.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/merge-conflicts-list.md


<a id="metodi-duplicati-analisi-aba23186d4"></a>

## metodi duplicati analisi

Fonte `metodi-duplicati-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: theme
topic: metodi-duplicati-analisi
canonical: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md
status: superseded
superseded_by: metodiuplicati-analisi.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md


<a id="metodi-duplicati-analisi-e3cac28e62"></a>

## metodi duplicati analisi

Fonte `metodi_duplicati_analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodi duplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: theme
topic: metodi_duplicati_analisi
canonical: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/METODI_DUPLICATI_ANALISI.md


<a id="metodiuplicati-analisi-4b754ac0c5"></a>

## metodiuplicati analisi

Fonte `metodiuplicati-analisi.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "metodiuplicati analisi"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "metodiuplicati analisi"
issues: []
discussions: []
module: theme
topic: metodiuplicati-analisi
canonical: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/metodi-duplicati-analisi-Modules.md


<a id="module-analysis-987766f69c"></a>

## Gdpr Module Analysis

Fonte `module-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: Gdpr Module Analysis
type: concept
tags: [gdpr, privacy, personal-data, consent]
created: 2026-09-05
updated: 2026-09-05
qmd: "gdpr module-analysis scopo religione filosofia politica zen"
module: Gdpr
related:
  - ./README.md
  - ../../User/docs/README.md
  - ../../Activity/docs/README.md
status: draft
~~~

</details>

# Gdpr Module Analysis

## Scopo
Conformità GDPR completa con gestione consensi, privacy policy, diritti utente (accesso, rettifica, cancellazione, portabilità) e data breach notification.

## Religione
- **Consent granular**: ogni finalità di trattamento richiede consenso separato
- **Proof of consent**: ogni consenso è logged con timestamp, IP, versione policy
- **Right to erasure**: cancellazione dati che rimuove PII senza violare obblighi legali
- **Data portability**: export in formato machine-readable (JSON/CSV)
- **Privacy by design**: i dati personali sono marcati e tracciati
- **Retention policies**: cancellazione automatica dopo retention period

## Filosofia
- **Il consenso non è un checkbox**: è un contratto tra titolare e interessato
- **Minimizzazione dati**: solo i dati necessari, per il tempo necessario
- **Trasparenza radicale**: l'utente sa esattamente cosa facciamo con i suoi dati
- **Diritto al oblio praticabile**: non è solo cancellare, è gestire cascata riferimenti

## Politica
- Ogni consenso ha: utente, finalità, versione policy, timestamp, IP, user agent, revocabile
- Le richieste diritti hanno workflow: ricezione → validation → elaborazione → chiusura
- I dati cancellati sono replaced con hash irreversibile per audit trail
- Le cookie policy sono separate dalla privacy policy
- Il DPO (se nominato) riceve notifica di tutte le richieste
- I data breach sono notificati al Garante entro 72 ore se a rischio

## Perché
Perché il GDPR non è un'opzione - è obbligatorio e le sanzioni sono severe. Il modulo rende la compliance sistematica, non spot-check.

## Zen
Il consenso dato, il consenso revocato, il dato cancellato - tutto tracciato, nulla dimenticato.

## Cosa manca
- Privacy Impact Assessment (PIA/DPIA) integrato
- Registro trattamenti automatico
- DPO dashboard
- Cookie banner avanzato con granularità
- International data transfers (SCCs)
- Pseudonimizzazione automatica per dati analytics

## Cosa aggiungerei
- AI-based data classification (identifica automaticamente PII)
- Consent management platform (CMP) certificata
- Automated DPA requests handling
- Real-time consent audit per auditor
- Cookie-less analytics integration
- Blockchain per immutable consent records

## Divisione o Unione
- **Mantieni separato**: GDPR è compliance, non business logic
- **Potenziale integrazione**: dovrebbe avere hooks in ogni modulo che tratta dati personali
- **Conflitto**: con Activity (audit trail), con User (gestione consensi), con Compliance (norme regolatorie)


<a id="navigation-5486d0e353"></a>

## navigation

Fonte `navigation.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "navigation"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "navigation"
issues: []
discussions: []
module: theme
topic: navigation
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="readme-b1b399617f"></a>

## Note di codice — Gdpr

Fonte `note-codice/README.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Note di codice — Gdpr"
document_type: index
category: documentation
module: Gdpr
status: active
updated_at: '2026-11-12'
~~~

</details>

# Note di codice

Appunti che stavano dentro `app/`, spostati qui il 2026-11-12
([module_quaeris_fila5#64](https://github.com/laraxot/module_quaeris_fila5/issues/64)).

## Perche' si sono spostati

In `app/` sta solo codice che gira. Questi file erano note utili — in gran
parte raccolte di link di riferimento messe accanto alla classe che
riguardavano — ma in un posto dove nessuno le cerca: chi guarda nei `docs/`
non le trovava, e chi legge `app/` le trovava senza cercarle.

Il nome di ogni file dice da quale cartella di `app/` viene, cosi' il legame
col codice non si perde: `console-commands-links.md` stava in
`../links-2.md`.

## Non sono stati cancellati

Perche' non erano spazzatura. Dentro ci sono link a documentazione e ad
articoli che qualcuno ha raccolto lavorando su quelle classi. Tre file senza
contenuto — due vuoti e un indice auto-generato di una cartella vuota — sono
stati cancellati; questi no.

## Se aggiungi una nota nuova

Va qui, non accanto alla classe. Se serve che chi legge il codice la trovi,
basta un `@see` nel docblock.

## Aggiunta del 2026-12-01

Altri file spostati qui da `app/` ([base_quaeris_fila5#286](https://github.com/laraxot/base_quaeris_fila5/issues/286)),
quando il job `guard` ha girato per la prima volta e ne ha contati 49 in sette moduli.
Quelli che erano coppie maiuscolo/minuscolo identiche sono stati ridotti a uno; i gemelli
divergenti portano il suffisso `.variante-minuscola` e **sono mutilati** — vanno letti per
intero prima di fidarsene.


<a id="optimization-analysis-ef2845b0e8"></a>

## optimization analysis

Fonte `optimization-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "optimization analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "optimization analysis"
issues: []
discussions: []
module: theme
topic: optimization-analysis
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="ottimizzazioni-correzioni-7ef73e62af"></a>

## ottimizzazioni correzioni

Fonte `ottimizzazioni-correzioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ottimizzazioni correzioni"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "ottimizzazioni correzioni"
issues: []
discussions: []
module: theme
topic: ottimizzazioni-correzioni
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="packages-e143b3a947"></a>

## packages

Fonte `packages.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "packages"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "packages"
issues: []
discussions: []
module: theme
topic: packages
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="prd-6e41214146"></a>

## prd

Fonte `prd.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "prd"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "prd"
issues: []
discussions: []
status: draft
~~~

</details>

# PRD: Gdpr Module

## 📋 Overview
- **Author:** Gemini CLI
- **Status:** Draft
- **Target Release:** 1.0.0

## ❓ Problem Statement
Specialized logic for Gdpr needs a dedicated, type-safe Module to ensure maintainability.

## 🎯 Goals & Success Metrics
- **Goal 1:** 100% PHPStan L10 compliance.
- **Goal 2:** Seamless integration with XotBase.


<a id="product-launch-plan-bcc5aa03ad"></a>

## product launch plan

Fonte `product-launch-plan.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product launch plan"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product launch plan"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr - Product Launch Plan

> Piano di lancio. Modulo.
> Launch readiness stimata: 66%.

## Obiettivo del lancio

Rilasciare **Gdpr** in modo controllato, misurabile e coerente con il suo ruolo: consensi, privacy e conformita' normativa.

## Audience interna

- owner di modulo o tema
- admin/operatori
- sviluppatori che dipendono dal componente

## Criteri di readiness

- PRD e roadmap aggiornati
- test critici verdi
- smoke test del runtime completato
- gap P0 documentati o chiusi

## Piano di rilascio

### Fase 1 - Internal readiness
- confermare scope
- verificare quality gates
- aggiornare docs e issue

### Fase 2 - Controlled rollout
- abilitare il componente nel flusso reale
- monitorare errori, regressioni e feedback

### Fase 3 - Post-launch review
- confrontare outcome e target
- spostare i gap residui nel backlog

## Metriche di lancio

| Metrica | Target |
|--------|--------|
| Regressioni P0 | 0 |
| Issue bloccanti dopo rilascio | < 5% delle issue aperte |
| Documentazione di supporto aggiornata | 100% |

## Rischi

- lancio di superfici non ancora supportate dal backend
- documentazione non aderente al codice reale
- dipendenze inter-modulo sottostimate

## Collegamenti

- [PRD](domain-02.md#prd-6e41214146)
- [User Research](domain-03.md#user-research-5e269cacf7)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)


<a id="product-requirements-5109dfdff4"></a>

## product requirements

Fonte `product-requirements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product requirements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product requirements"
issues: []
discussions: []
status: draft
~~~

</details>

# Product Requirements Document (PRD)

## Metadata

| Campo | Valore |
|-------|--------|
| **Version** | 1.0.0 |
| **Status** | Approved |
| **
| **Owner** | Legal/Compliance Team |
| **Module** | Gdpr |
| **Repository** | laraxot/module_gdpr_fila5 |

---
## 1. Panoramica del Prodotto

### Descrizione Breve
Il modulo GDPR garantisce **conformità al Regolamento Europeo 2016/679 (GDPR)** per l'ecosistema Laraxot. Gestisce consenso cookie, privacy, data export e data deletion.

### Visione
Essere conformi a GDPR out-of-the-box con:
- Cookie consent automatico
- Gestione preferenze utente
- Data portability
- Right to erasure

### Target Users
- **Legal/Compliance**: Verifica conformità
- **Utente**: Gestione propri dati
- **Admin**: Dashboard GDPR

---

## 2. Problema

### Problema Risolto
- Banner cookie non conforme
- Difficoltà nel data export
- Richieste deletion manuali
- Lack of consent tracking
- Missing audit trail

### Pain Points
- Compliance audit
- User data requests
- Cookie management
- Privacy policy updates

---

## 3. Soluzione Proposta

### Funzionalità Core

#### 3.1 Cookie Consent
- [x] GDPR-compliant banner
- [x] Granular consent categories
- [x] Consent logging
- [x] Consent updates
- [x] Banner customization

#### 3.2 Privacy Management
- [x] Privacy policy pages
- [x] Cookie policy
- [x] Data processing agreement
- [x] Version history
- [x] Acceptance tracking

#### 3.3 Data Subject Rights
- [x] Data export (JSON/CSV)
- [x] Data deletion
- [x] Data portability
- [x] Access requests
- [x] Processing history

#### 3.4 Consent Audit
- [x] Full consent history
- [x] Export for audits
- [x] Retention policies
- [x] Anonymization

### Flusso: Cookie Consent

```
1. Utente visita sito
2. Banner mostro con categorie
3. Utente sceglie categorie
4. Sistema salva consenso
5. Script categorie approvate caricati
6. Audit log creato
```

### Flusso: Data Export

```
1. Utente richiede export
2. Sistema verifica identità
3. Query tutti i dati utente
4. Genera JSON/CSV
5. Downloadlink email
6. Log richiesta
```

---

## 4. Scope

### In Scope
- [x] Cookie consent banner
- [x] Privacy management
- [x] Data export
- [x] Data deletion
- [x] Consent audit

### Out of Scope
- [ ] DPO management
- [ ] Incident reporting

---

## 5. Metriche

| KPI | Target |
|-----|--------|
| Consent Rate | >90% |
| Export Time | <24h |
| Deletion Time | <30gg |

---

## 6. Dipendenze

### Esterne
| Pacchetto | Scopo |
|-----------|-------|
| statikbe/laravel-cookie-consent | Cookie banner |

### Interne
Xot, User, Activity, Tenant

---

## 7. Appendici

### Categorie Cookie
| Categoria | Descrizione |
|-----------|--------------|
| Necessary | Essenziali per il sito |
| Analytics | Google Analytics etc |
| Marketing | Tracking, ads |
| Preferences | Preference settings |

### GDPR Rights
| Diritto | Articolo |
|----------|----------|
| Access | Art. 15 |
| Rectification | Art. 16 |
| Erasure | Art. 17 |
| Restriction | Art. 18 |
| Portability | Art. 20 |
| Objection | Art. 21 |

### Glossario
| Termine | Definizione |
|---------|-------------|
| DPO | Data Protection Officer |
| Data Subject | Persona fisica |
| Controller | Titolare del trattamento |
| Processor | Responsabile del trattamento |


<a id="product-strategy-cf7b020e8f"></a>

## product strategy

Fonte `product-strategy.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "product strategy"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "product strategy"
issues: []
discussions: []
status: draft
~~~

</details>

# Gdpr - Product Strategy

> Strategia prodotto. Modulo.
> Allineamento strategico stimato: 66%.

## Missione

Portare **Gdpr** a uno stato in cui il progetto ottiene un vantaggio netto e misurabile su questa area: consensi, privacy e conformita' normativa.

## Problema da risolvere

- chiarire il ruolo del componente nel sistema
- evitare sovrapposizioni con altri moduli o temi
- rendere il valore del componente esplicito e verificabile

## Principi strategici

- DRY: riuso prima di duplicare
- KISS: superfici semplici e veritiere
- truth over demo: nessuna feature solo apparente
- docs come interscambio tra agenti AI

## Scelte strategiche

- concentrare gli investimenti sui gap P0 e P1
- misurare il progresso con percentuali e quality gates
- collegare ogni evoluzione a issue, discussion e test

## Cosa non fare

- aggiungere feature cosmetiche prima del core
- introdurre stack o dipendenze senza ownership chiara
- lasciare zone grigie tra codice reale e documento di prodotto

## Metriche strategiche

| Area | Target |
|------|--------|
| Chiarezza di scope | 100% |
| Aderenza docs-codice | > 90% |
| Gap P0 aperti | < 10% |

## Collegamenti

- [PRD](domain-02.md#prd-6e41214146)
- [Product Roadmap](domain-05.md#product-roadmap-9f2205f37a)
- [Indice centrale](../../../../docs/project/PRODUCT_DOCS_INDEX_2026_03_12.md)

## Regola architetturale

- Action-first: niente generic `Services` per la business logic
- Standard operativo: `spatie/laravel-queueable-action`
- Convenzione: Action con metodo `execute()` e dispatch tramite container


<a id="provider-fix-b9964a82ea"></a>

## provider fix

Fonte `provider-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "provider fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "provider fix"
issues: []
discussions: []
status: draft
~~~

</details>

# GdprServiceProvider fix - 2026-03-02

## Problem

Running `php laravel/artisan boost:add-skill jeffallan/claude-skills --skill laravel-specialist` caused a PHP fatal error:

```
Cannot use function Safe\realpath as realpath because the name is already in use
in GdprServiceProvider.php on line 12
```

## Root cause

`GdprServiceProvider.php` had a duplicate `use` statement for `Safe\realpath`:

```php
// Before (broken)
use function Safe\realpath;
use function Safe\realpath;  // duplicate line
```

The PHP engine interpreted the second `use function Safe\realpath as realpath` as trying to alias `realpath` to itself, but since `realpath` is already a built-in PHP function in the global namespace, it threw a fatal error.

## Fix applied

Removed both `use function Safe\realpath` lines entirely. The `realpath()` call in the `boot()` method works correctly with the native PHP function, which is already available without any import:

```php
// After (fixed)
$cookieConsentLangPath = realpath(__DIR__.'/../../lang/cookie-consent');
```

The `thecodingmachine/safe` package wraps PHP functions to throw exceptions instead of returning `false`. For this use case, the native `realpath()` is sufficient since the result is immediately checked with `if ($cookieConsentLangPath && is_dir(...))`.

## Impact

This error blocked `composer dump-autoload` from completing successfully via its `package:discover` post-dump hook. All `php artisan` commands that needed to bootstrap Laravel were also blocked.

## Prevention

- Never duplicate `use` statements in the same file
- If using `Safe\realpath`, import it exactly once: `use function Safe\realpath;`
- Run `php artisan config:clear` periodically to catch bootstrap errors early

## Files modified

- `app/Providers/GdprServiceProvider.php` - removed duplicate `use function Safe\realpath;` lines


<a id="readme-en-38825943c4"></a>

## readme en

Fonte `readme-en.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "readme en"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "readme en"
issues: []
discussions: []
status: draft
~~~

</details>

# 🔒 Gdpr — English presentation

[![Domain-GDPR](https://img.shields.io/badge/Domain-GDPR%20Compliance-37474F.svg)](#)
[![Laravel 12](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com/)
[![Filament 5](https://img.shields.io/badge/Filament-5-ffab00.svg)](https://filamentphp.com/)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4+-777BB4.svg)](https://php.net/)
[![PHPStan Level 10](https://img.shields.io/badge/PHPStan-Level%2010-brightgreen.svg)](https://phpstan.org/)
[![PSR-12](https://img.shields.io/badge/Code-PSR--12-blue.svg)](https://www.php-fig.org/psr/psr-12/)
[![Strict Types](https://img.shields.io/badge/PHP-strict__types-1-informational.svg)](#)
[![Laraxot Modules](https://img.shields.io/badge/Architecture-Modular-purple.svg)](#)
[![FixCity Platform](https://img.shields.io/badge/Platform-FixCity-008758.svg)](#)

> **Privacy is not a checkbox.** Consent, user rights, policies — compliance that survives a PA audit.

---
## Why it exists

Mandatory for digital public services and citizen trust.

## Superpowers

- Consent and revocation management
- Privacy policy and documentation
- User/Activity integration
- Filament operator UI

## Certifications

| Certification | Status |
|---------------|--------|
| PHPStan level 10 | Project target |
| `declare(strict_types=1)` | On new PHP code |
| Filament 5 + XotBase | Enterprise admin |
| PHPUnit / Pest tests | Module suite |
| Wiki documentation | `docs/` folder |

## Join the team

Protect data **for real** — in code and process.

Frontoffice stack: **Tailwind · Alpine · Lit · DaisyUI · Flowbite · Filament v5** — see [STORY-133](../../../../docs/stories/STORY-133-frontend-stack-religion-tailwind-alpine-lit.md).

---

## Documentation

| Language | Link |
|----------|------|
| 🇮🇹 Presentation | [../README.md](../../../README.md) |
| 🇬🇧 Business card | This file |
| 📚 Technical wiki | [./](../..) |

---

**Module** `gdpr` · **Laraxot** · **FixCity Platform** · PHPStan 10 · Filament 5


<a id="redundancy-report-89e175d77a"></a>

## redundancy report

Fonte `redundancy-report.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "redundancy report"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "redundancy report"
issues: []
discussions: []
status: draft
~~~

</details>

- Inventario [ridondanze cross-modulo](domain-02.md#redundancy-report-89e175d77a)
- Concetti [ridondanze cross-cutting](../Xot/docs/wiki/concepts/ridondanze-cross-cutting-codebase.md)

# Redundancy Report — Modulo Gdpr

> Generato: 2026-05-21 | Analisi automatica deep-scan

## Problemi Trovati

### 1. 🔴 ConsentResource — Duplicato completo (Cluster vs Standalone)

L'intera struttura ConsentResource esiste in **due copie**:

| Componente | Cluster (`Clusters/Profile/Resources/`) | Standalone (`Resources/`) |
|------------|----------------------------------------|--------------------------|
| ConsentResource.php | ✅ | ✅ duplicato |
| Pages/CreateConsent.php | ✅ | ✅ duplicato |
| Pages/EditConsent.php | ✅ | ✅ duplicato |
| Pages/ListConsents.php | ✅ | ✅ duplicato |
| Schemas/ConsentForm.php | ✅ (usa Section) | ✅ (usa Select/relationship) |
| Schemas/ConsentInfolist.php | ✅ | ✅ duplicato |
| Tables/ConsentsTable.php | ✅ | ✅ duplicato |

**Nota**: `ConsentForm.php` differisce tra le due versioni:
- **Cluster**: usa `Section::make([...])` con layout semplice
- **Standalone**: usa `Select::make('treatment_id')->relationship(...)` con logica più completa

**Azione suggerita**: Mantenere la versione standalone (più completa) ed eliminare il duplicato nel Cluster, oppure unificare in un singolo ConsentForm condiviso.

### 2. 🔴 ProfileResource — Duplicato completo (Cluster vs Standalone)

| Componente | Cluster (`Clusters/Profile/Resources/`) | Standalone (`Resources/`) |
|------------|----------------------------------------|--------------------------|
| ProfileResource.php | ✅ | ✅ duplicato |
| Pages/CreateProfile.php | ✅ | ✅ duplicato |
| Pages/EditProfile.php | ✅ | ✅ duplicato |
| Pages/ListProfiles.php | ✅ | ✅ duplicato |
| Schemas/ProfileForm.php | ✅ | ✅ duplicato |
| Schemas/ProfileInfolist.php | ✅ | ✅ duplicato |
| Tables/ProfilesTable.php | ✅ | ✅ duplicato |

Inoltre, `ProfileResource` esiste anche in:
- `Modules/Blog/app/Filament/Resources/ProfileResource.php`
- `Modules/User/app/Filament/Resources/ProfileResource.php`

**Azione suggerita**: Il modello Profile è di proprietà del modulo User. La versione canonica del ProfileResource dovrebbe vivere in User. Gdpr può referenziare tramite navigation/cluster senza duplicare.

### 3. 🟡 EventServiceProvider — Conforme (usa XotBaseEventServiceProvider)

Nessuna azione richiesta.

## Impatto Quantitativo

La duplicazione Cluster vs Standalone genera circa **14 file PHP duplicati** solo per Consent e Profile. Sommando le copie cross-modulo del ProfileResource, si arriva a ~28 file ridondanti.

## Riepilogo

| Priorità | Problema | File interessati |
|----------|----------|-----------------|
| 🔴 | ConsentResource duplicato (Cluster vs Standalone) | ~7 file |
| 🔴 | ProfileResource duplicato (Cluster vs Standalone + cross-modulo) | ~7+14 file |
| 🟢 | EventServiceProvider conforme | 0 |


<a id="register-page-animations-cfd6eaee67"></a>

## register page animations

Fonte `register-page-animations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page animations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page animations"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Animations System

## Overview
Animation system for the registration page optimized for performance, accessibility, and reduced motion support.

## Animation Principles

### Core Principles
1. **Purposeful**: Every animation serves a clear purpose
2. **Subtle**: Animations are gentle and don't distract
3. **Performant**: Use GPU-accelerated properties only
4. **Accessible**: Support reduced motion preferences
5. **Short**: Duration 200-500ms for optimal perception

### GPU-Accelerated Properties
```css
/* ✅ Safe to animate (GPU-accelerated) */
transform: translate3d(x, y, z);
transform: scale(x, y);
transform: rotate(deg);
opacity: 0.5;

/* ❌ Avoid animating (triggers reflow) */
width, height, top, left, right, bottom, margin, padding
```

## Animation Durations

### Duration Scale
```css
--duration-instant: 100ms;      /* Instant feedback */
--duration-fast: 200ms;         /* Quick transitions */
--duration-base: 300ms;         /* Standard transitions */
--duration-slow: 500ms;         /* Slow transitions */
--duration-slower: 700ms;       /* Very slow transitions */
```

### Use Cases
- **Button hover**: 200ms (fast)
- **Form focus**: 200ms (fast)
- **Page load**: 500ms (slow)
- **Background elements**: 2000ms (ambient)
- **Loading states**: 1000ms (loop)

## Animation Easings

### Easing Functions
```css
/* Linear (no easing) */
easing-linear: cubic-bezier(0, 0, 1, 1);

/* Ease (natural) */
easing-ease: cubic-bezier(0.4, 0, 0.2, 1);

/* Ease In (accelerating) */
easing-ease-in: cubic-bezier(0.4, 0, 1, 1);

/* Ease Out (decelerating) */
easing-ease-out: cubic-bezier(0, 0, 0.2, 1);

/* Ease In Out (accelerating then decelerating) */
easing-ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
```

### Tailwind Easing
```css
/* Default easings */
duration-75
duration-100
duration-200
duration-300
duration-500
duration-700
duration-1000

/* Default easings */
ease-linear
ease-in
ease-out
ease-in-out
```

## Page Load Animations

### Fade In Sequence
```css
/* Staggered fade in */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fadeInUp 0.5s ease-out forwards;
}
```

### Stagger Delays
```css
/* Stagger children */
.children-stagger > *:nth-child(1) { animation-delay: 0ms; }
.children-stagger > *:nth-child(2) { animation-delay: 100ms; }
.children-stagger > *:nth-child(3) { animation-delay: 200ms; }
.children-stagger > *:nth-child(4) { animation-delay: 300ms; }
```

## Background Animations

### Floating Pizza Emojis
```css
/* Gentle float animation */
@keyframes floatPizza {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(5deg);
  }
}

.animate-float-pizza {
  animation: floatPizza 6s ease-in-out infinite;
}

/* Different durations for variety */
.animate-float-pizza-1 { animation-duration: 6s; }
.animate-float-pizza-2 { animation-duration: 8s; }
.animate-float-pizza-3 { animation-duration: 7s; }
.animate-float-pizza-4 { animation-duration: 9s; }
```

### Animated Gradient Blobs
```css
/* Pulsing blob */
@keyframes pulseBlob {
  0%, 100% {
    transform: scale(1);
    opacity: 0.3;
  }
  50% {
    transform: scale(1.2);
    opacity: 0.2;
  }
}

.animate-pulse-blob {
  animation: pulseBlob 4s ease-in-out infinite;
}

/* Moving blob */
@keyframes moveBlob {
  0% {
    transform: translate(0, 0) rotate(0deg);
  }
  33% {
    transform: translate(30px, -30px) rotate(120deg);
  }
  66% {
    transform: translate(-20px, 20px) rotate(240deg);
  }
  100% {
    transform: translate(0, 0) rotate(360deg);
  }
}

.animate-move-blob {
  animation: moveBlob 10s linear infinite;
}
```

### Geometric Shapes
```css
/* Rotating square */
@keyframes rotateSquare {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-rotate-square {
  animation: rotateSquare 20s linear infinite;
}

/* Floating triangle */
@keyframes floatTriangle {
  0%, 100% {
    transform: translateY(0) translateX(0);
  }
  25% {
    transform: translateY(-15px) translateX(10px);
  }
  75% {
    transform: translateY(10px) translateX(-10px);
  }
}

.animate-float-triangle {
  animation: floatTriangle 8s ease-in-out infinite;
}
```

## Interactive Animations

### Button Hover
```css
/* Hover scale effect */
@keyframes buttonHover {
  from {
    transform: scale(1);
  }
  to {
    transform: scale(1.02);
  }
}

.hover\:scale-102:hover {
  transform: scale(1.02);
  transition: transform 200ms ease-out;
}
```

### Input Focus
```css
/* Focus ring animation */
@keyframes focusRing {
  0% {
    box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
  }
  100% {
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
  }
}

.input-focus-ring:focus-visible {
  animation: focusRing 200ms ease-out forwards;
}
```

### Card Hover
```css
/* Card lift effect */
.card-lift {
  transition: transform 200ms ease-out, box-shadow 200ms ease-out;
}

.card-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}
```

## Form Animations

### Error Shake
```css
/* Shake animation for errors */
@keyframes shake {
  0%, 100% {
    transform: translateX(0);
  }
  10%, 30%, 50%, 70%, 90% {
    transform: translateX(-5px);
  }
  20%, 40%, 60%, 80% {
    transform: translateX(5px);
  }
}

.animate-shake {
  animation: shake 500ms ease-in-out;
}
```

### Success Checkmark
```css
/* Success checkmark animation */
@keyframes checkmark {
  0% {
    stroke-dashoffset: 100;
  }
  100% {
    stroke-dashoffset: 0;
  }
}

.animate-checkmark {
  stroke-dasharray: 100;
  animation: checkmark 500ms ease-out forwards;
}
```

### Loading Spinner
```css
/* Simple spinner */
@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
```

## Transitions

### Transition Shortcuts
```css
/* Common transitions */
.transition-all { transition: all 200ms ease-out; }
.transition-transform { transition: transform 200ms ease-out; }
.transition-opacity { transition: opacity 200ms ease-out; }
.transition-colors { transition: colors 200ms ease-out; }
.transition-shadow { transition: box-shadow 200ms ease-out; }
```

### Custom Transitions
```css
/* Smooth hover */
.smooth-hover {
  transition: transform 200ms ease-out, opacity 200ms ease-out;
}

/* Slow fade */
.slow-fade {
  transition: opacity 500ms ease-out;
}

/* Quick scale */
.quick-scale {
  transition: transform 150ms ease-out;
}
```

## Reduced Motion Support

### Media Query
```css
@media (prefers-reduced-motion: reduce) {
  /* Disable all animations */
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
}
```

### Reduced Motion Classes
```css
/* Force reduced motion */
@media (prefers-reduced-motion: reduce) {
  .no-reduced-motion {
    animation: none !important;
    transition: none !important;
  }
}

/* Enable reduced motion */
@media (prefers-reduced-motion: no-preference) {
  .with-motion {
    animation: fadeInUp 0.5s ease-out;
  }
}
```

## Animation Performance

### Performance Tips
1. **Use transform and opacity only**
2. **Avoid layout thrashing**
3. **Use will-change sparingly**
4. **Batch DOM reads and writes**
5. **Use CSS animations over JavaScript**

### Performance Monitoring
```javascript
// Measure animation performance
const start = performance.now();

// Start animation

const end = performance.now();
console.log(`Animation took ${end - start}ms`);

// Check for dropped frames
const frame = requestAnimationFrame(() => {
  console.log('Frame rendered');
});
```

### Animation Optimization
```css
/* Hint to browser about animated properties */
.animated-element {
  will-change: transform, opacity;
}

/* Remove hint after animation */
.animated-element.finished {
  will-change: auto;
}
```

## Animation Best Practices

### Dos
- ✅ Use GPU-accelerated properties (transform, opacity)
- ✅ Keep animations short (200-500ms)
- ✅ Use appropriate easing functions
- ✅ Support reduced motion preferences
- ✅ Test animations on low-end devices
- ✅ Use CSS animations instead of JavaScript
- ✅ Provide visual feedback for interactions

### Don'ts
- ❌ Don't animate layout properties (width, height, margin)
- ❌ Don't use long animations (> 500ms for UI)
- ❌ Don't animate too many elements simultaneously
- ❌ Don't use animations without purpose
- ❌ Don't ignore reduced motion preferences
- ❌ Don't cause layout thrashing
- ❌ Don't overuse animations (can be distracting)

## Animation Testing Checklist

- [ ] Animations are smooth (60fps)
- [ ] Animations serve a clear purpose
- [ ] Reduced motion is supported
- [ ] Animations are not distracting
- [ ] Animations have appropriate duration
- [ ] Animations use appropriate easing
- [ ] Animations work on low-end devices
- [ ] Animations don't cause layout shifts
- [ ] Animations are accessible to screen readers
- [ ] Animations don't cause motion sickness

## References
- [Web Animations API](https://developer.mozilla.org/en-US/docs/Web/API/Web_Animations_API)
- [CSS Animations](https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Animations)
- [Reduced Motion](https://developer.mozilla.org/en-US/docs/Web/CSS/@media/prefers-reduced-motion)
- [Animation Performance](https://web.dev/animations-guide/)


<a id="register-page-color-system-4c0a58b206"></a>

## register page color system

Fonte `register-page-color-system.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page color system"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page color system"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Color System

## Overview
Color palette for the registration page following <nome progetto> brand guidelines with WCAG AA compliance.

## Brand Colors

### Primary Colors
```css
/* Primary Red */
--color-red-500: #ef4444;
--color-red-600: #dc2626;
--color-red-700: #b91c1c;

/* Primary Orange */
--color-orange-500: #f97316;
--color-orange-600: #ea580c;
--color-orange-700: #c2410c;

/* Primary Cyan */
--color-cyan-500: #06b6d4;
--color-cyan-600: #0891b2;
--color-cyan-700: #0e7490;
```

### Background Colors
```css
/* Dark Slate Background */
--color-slate-900: #0f172a;
--color-slate-800: #1e293b;
--color-slate-700: #334155;
--color-slate-600: #475569;

/* Red Gradient Background */
bg-gradient-to-br from-slate-900 via-slate-800 to-red-900

/* Dark Mode */
dark:from-slate-950 dark:via-slate-900 dark:to-red-950
```

## Text Colors

### Hierarchy
```css
/* Primary Text */
--text-white: #ffffff;
--text-slate-100: #f1f5f9;
--text-slate-200: #e2e8f0;

/* Secondary Text */
--text-slate-300: #cbd5e1;
--text-slate-400: #94a3b8;
--text-slate-500: #64748b;

/* Muted Text */
--text-slate-600: #475569;
--text-slate-700: #334155;
```

### Accent Text Colors
```css
/* Success */
--text-green-300: #86efac;
--text-green-400: #4ade80;

/* Warning */
--text-orange-300: #fdba74;
--text-orange-400: #fb923c;

/* Error */
--text-red-300: #fca5a5;
--text-red-400: #f87171;
```

## Semantic Colors

### Status Colors
```css
/* Success State */
--color-green-500: #22c55e;
--color-green-600: #16a34a;
--color-green-500/20: rgba(34, 197, 94, 0.2);

/* Warning State */
--color-orange-500: #f97316;
--color-orange-600: #ea580c;
--color-orange-500/20: rgba(249, 115, 22, 0.2);

/* Error State */
--color-red-500: #ef4444;
--color-red-600: #dc2626;
--color-red-500/20: rgba(239, 68, 68, 0.2);
```

### Border Colors
```css
/* Default Border */
--border-slate-700: #334155;
--border-slate-600: #475569;

/* Active Border */
--border-red-500: #ef4444;
--border-red-500/30: rgba(239, 68, 68, 0.3);

/* Focus Border */
--focus-red-500: #ef4444;
--focus-red-500/50: rgba(239, 68, 68, 0.5);
```

## Color Contrast (WCAG AA)

### Background/Text Pairs
| Background | Text | Contrast Ratio | WCAG Level |
|-----------|------|---------------|------------|
| bg-slate-900 | text-white | 12.6:1 | AAA |
| bg-slate-800 | text-slate-300 | 7.2:1 | AAA |
| bg-slate-700 | text-slate-200 | 5.7:1 | AA |
| bg-slate-600 | text-slate-100 | 4.5:1 | AA |
| bg-red-500 | text-white | 3.9:1 | AA |

### Interactive States
```css
/* Button Default */
bg-red-600 → text-white (3.9:1 AA)

/* Button Hover */
bg-red-500 → text-white (4.5:1 AA)

/* Button Disabled */
bg-red-600/50 → text-white (7.8:1 AAA)

/* Button Focus */
bg-red-600 + outline-3px → text-white (3.9:1 AA + focus indicator)
```

## Gradient System

### Background Gradients
```css
/* Primary Gradient */
.bg-gradient-to-br.from-slate-900.via-slate-800.to-red-900

/* Button Gradient */
.from-red-600.to-red-700

/* Badge Gradients */
.from-red-400.to-orange-500
.from-blue-400.to-indigo-500
.from-green-400.to-teal-500
.from-purple-400.to-pink-500
```

### Text Gradients
```css
/* Brand Gradient */
.text-gradient-to-r.from-red-400.to-orange-500

/* Hero Title Gradient */
.text-transparent.bg-clip-text.bg-gradient-to-r.from-red-500.to-orange-500
```

## Opacity System

### Background Opacities
```css
--opacity-10: rgba(0, 0, 0, 0.1);
--opacity-20: rgba(0, 0, 0, 0.2);
--opacity-30: rgba(0, 0, 0, 0.3);
--opacity-40: rgba(0, 0, 0, 0.4);
--opacity-50: rgba(0, 0, 0, 0.5);
--opacity-60: rgba(0, 0, 0, 0.6);
--opacity-70: rgba(0, 0, 0, 0.7);
--opacity-80: rgba(0, 0, 0, 0.8);
--opacity-90: rgba(0, 0, 0, 0.9);
```

### Opacity Use Cases
```css
/* Background Overlays */
bg-slate-800/90  /* Form background */
bg-slate-800/60  /* Trust badges */
bg-slate-800/50  /* Benefits cards */

/* Decorative Elements */
bg-red-500/20  /* Badge background */
bg-red-500/10  /* Blob background */
bg-red-500/5   /* Subtle decoration */
```

## Dark Mode Support

### Color Mapping
```css
/* Light Mode (not used in register page) */
--bg-primary: #ffffff;
--text-primary: #1e293b;

/* Dark Mode (default for register) */
--bg-primary: #0f172a;
--text-primary: #ffffff;
```

### Dark Mode Transitions
```css
/* Smooth theme transitions */
transition: background-color 0.3s ease, color 0.3s ease;

/* Reduced motion preference */
@media (prefers-reduced-motion: reduce) {
  * {
    transition: none !important;
  }
}
```

## Color Variables (CSS Custom Properties)

### Root Variables
```css
:root {
  /* Brand Colors */
  --color-red-500: #ef4444;
  --color-orange-500: #f97316;
  --color-cyan-500: #06b6d4;

  /* Backgrounds */
  --color-slate-900: #0f172a;
  --color-slate-800: #1e293b;
  --color-slate-700: #334155;

  /* Text Colors */
  --text-white: #ffffff;
  --text-slate-300: #cbd5e1;
  --text-slate-400: #94a3b8;
  --text-slate-500: #64748b;

  /* Semantic Colors */
  --color-green-500: #22c55e;
  --color-blue-500: #3b82f6;
  --color-purple-500: #a855f7;
}
```

### Tailwind Configuration
```javascript
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      colors: {
        slate: {
          900: '#0f172a',
          800: '#1e293b',
          700: '#334155',
          600: '#475569',
        },
        red: {
          500: '#ef4444',
          600: '#dc2626',
          700: '#b91c1c',
        },
      },
    },
  },
}
```

## Color Usage Guidelines

### Dos
- ✅ Use color to establish visual hierarchy
- ✅ Use semantic colors for feedback (success, warning, error)
- ✅ Maintain WCAG AA contrast ratios (4.5:1 minimum)
- ✅ Use color to group related elements
- ✅ Use gradients for emphasis and branding
- ✅ Support dark mode consistently

### Don'ts
- ❌ Don't use color as the only indicator of meaning
- ❌ Don't use color combinations below WCAG AA
- ❌ Don't use too many colors (limit to 3-4 main colors)
- ❌ Don't use pure black (#000000) or pure white (#ffffff)
- ❌ Don't use color alone to convey information
- ❌ Don't use color combinations that vibrate

## Color Testing Checklist

- [ ] Color contrast meets WCAG AA (4.5:1 minimum)
- [ ] Colors work in both light and dark modes
- [ ] Color combinations don't vibrate
- [ ] Colors work for colorblind users
- [ ] Colors convey meaning beyond aesthetics
- [ ] Focus states are clearly visible
- [ ] Error states use appropriate colors
- [ ] Success states use appropriate colors
- [ ] Loading states use appropriate colors
- [ ] Disabled states are clearly distinguishable

## References
- [WCAG 2.1 Color Contrast](https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum)
- [WebAIM Contrast Checker](https://webaim.org/resources/contrastchecker/)
- [Tailwind Color Palette](https://tailwindcss.com/docs/customizing-colors)
- [<nome progetto> Brand Guidelines](../../../themes/meetup/docs/color-palette.md)


<a id="register-page-enhancements-2662396ce0"></a>

## register page enhancements

Fonte `register-page-enhancements.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page enhancements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page enhancements"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page Enhancements: Super Clickbait Strategy

This document outlines the enhancements made to the registration page to improve user experience, increase conversion rates, and apply "super clickbait" strategies.

## Objective

The primary goal was to make the registration process more engaging, reassuring, and visually appealing, leveraging psychological triggers to encourage sign-ups.

## Implemented Changes

### 1. `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget.php` Modifications

The `getFormSchema()` method within the `RegisterWidget` was updated to incorporate more engaging microcopy and robust password validation.

*   **Placeholders and Helper Texts:**
    *   Each `TextInput` component (`first_name`, `last_name`, `email`, `password`, `password_confirmation`) now includes `placeholder()` and `helperText()` methods.
    *   These texts are designed to be inviting, benefit-oriented, and guide the user through the input process.
    *   **Examples:**
        *   `first_name.helper_text`: "We'll use this to personalize your experience."
        *   `email.helper_text`: "We'll send you exclusive updates and offers."
        *   `password.helper_text`: "Must be at least 12 characters, including numbers and symbols for ultimate security."

*   **Password Validation:**
    *   The `->rule(PasswordData::make()->getPasswordRule())` was uncommented and activated for the `password` field, ensuring strong password requirements are enforced and communicated clearly to the user.

### 2. Translation File (`Modules/Gdpr/lang/en/register.php`) Updates

New translation keys were added and existing ones were updated to support the microcopy changes and overall "clickbait" messaging.

*   **Updated Register Section:**
    *   `register.title`: Changed to "Unlock Your Pizza Passion: Register Now! 🚀" to be more enticing.
    *   `register.subtitle`: Enhanced to highlight instant access and exclusive benefits.
    *   `register.submit`: Changed to "Claim Your Free Account Now!" for a stronger call to action.
    *   `register.submitting`: Updated to "Igniting your pizza journey..." for a more dynamic feel.

*   **New Field-Specific Translations:**
    *   `fields.first_name.placeholder`, `fields.first_name.helper_text`
    *   `fields.last_name.placeholder`, `fields.last_name.helper_text`
    *   `fields.email.placeholder`, `fields.email.helper_text`
    *   `fields.password.placeholder`, `fields.password.helper_text`
    *   `fields.password_confirmation.placeholder`, `fields.password_confirmation.helper_text`

### 3. `Themes/Meetup/resources/views/pages/auth/register.blade.php` Modifications

The main registration Blade view was enhanced to incorporate social proof.

*   **Social Proof Element:**
    *   A new `div` was added below the subtitle, containing the message: "Trusted by thousands of developers and pizza enthusiasts worldwide!" This builds trust and encourages new users by showing the existing community.

## "Clickbait" Strategies Applied

*   **Benefit-Oriented Language:** Emphasis on "Unlock Your Pizza Passion," "instant access," "exclusive meetups," and "Claim Your Free Account Now!"
*   **Urgency/Exclusivity:** Use of emojis and words like "now" and "exclusive" to create a sense of urgency and special access.
*   **Social Proof:** Highlighting the existing user base to build trust and credibility.
*   **Clear Guidance:** Engaging helper texts and placeholders reduce user friction and clearly communicate expectations.

## Future Considerations

*   A/B testing of different CTA texts and social proof messages.
*   Further visual enhancements within the Blade file (e.g., illustrations, animations).
*   Integration of early email capture in multi-step forms if the registration process becomes more complex.


<a id="register-page-seo-86c5c91ad5"></a>

## register page seo

Fonte `register-page-seo.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register page seo"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register page seo"
issues: []
discussions: []
status: draft
~~~

</details>

# Register Page SEO

## Overview
SEO optimization for the registration page focusing on semantic HTML, meta tags, performance, and user engagement.

## Meta Tags

### Essential Meta Tags
```html
<!-- Page Title -->
<title>{{ __('gdpr::register.meta.title') }} - <nome progetto></title>

<!-- Page Description -->
<meta name="description" content="{{ __('gdpr::register.meta.description') }}">

<!-- Viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">

<!-- Character Set -->
<meta charset="UTF-8">

<!-- X-UA-Compatible -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<!-- Canonical URL -->
<link rel="canonical" href="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}">

<!-- Alternate Languages -->
<link rel="alternate" hreflang="it" href="https://<nome progetto>.com/it/auth/register">
<link rel="alternate" hreflang="en" href="https://<nome progetto>.com/en/auth/register">
<link rel="alternate" hreflang="de" href="https://<nome progetto>.com/de/auth/register">
<link rel="alternate" hreflang="es" href="https://<nome progetto>.com/es/auth/register">
<link rel="alternate" hreflang="fr" href="https://<nome progetto>.com/fr/auth/register">
<link rel="alternate" hreflang="ru" href="https://<nome progetto>.com/ru/auth/register">
<link rel="alternate" hreflang="x-default" href="https://<nome progetto>.com/it/auth/register">
```

### Open Graph Tags
```html
<!-- Open Graph -->
<meta property="og:title" content="{{ __('gdpr::register.meta.title') }}">
<meta property="og:description" content="{{ __('gdpr::register.meta.description') }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}">
<meta property="og:image" content="https://<nome progetto>.com/images/og-register.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
```

### Twitter Card Tags
```html
<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ __('gdpr::register.meta.title') }}">
<meta name="twitter:description" content="{{ __('gdpr::register.meta.description') }}">
<meta name="twitter:image" content="https://<nome progetto>.com/images/og-register.jpg">
<meta name="twitter:url" content="{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}">
```

### Additional Meta Tags
```html
<!-- Robots -->
<meta name="robots" content="index, follow">

<!-- Googlebot -->
<meta name="googlebot" content="index, follow">

<!-- Language -->
<meta name="language" content="{{ app()->getLocale() }}">

<!-- Author -->
<meta name="author" content="<nome progetto>">

<!-- Keywords -->
<meta name="keywords" content="{{ __('gdpr::register.meta.keywords') }}">

<!-- Theme Color -->
<meta name="theme-color" content="#0f172a">

<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

<!-- Favicon -->
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
<link rel="icon" type="image/png" href="/favicon.ico">

<!-- MS Tile Color -->
<meta name="msapplication-TileColor" content="#0f172a">
```

## Semantic HTML

### Document Structure
```html
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr">
<head>
  <!-- Meta tags -->
</head>
<body>
  <!-- Skip navigation -->
  <a href="#main-content" class="sr-only focus:not-sr-only">
    {{ __('gdpr::register.a11y.skip_content') }}
  </a>

  <!-- Main content -->
  <main id="main-content" role="main">
    <!-- Registration page content -->
  </main>

  <!-- Footer (if needed) -->
  <footer role="contentinfo">
    <!-- Footer content -->
  </footer>
</body>
</html>
```

### Heading Hierarchy
```html
<main>
  <!-- H1: Page title (appears once) -->
  <h1>{{ __('gdpr::register.title') }}</h1>

  <!-- H2: Section headings -->
  <section aria-labelledby="form-heading">
    <h2 id="form-heading">{{ __('gdpr::register.sections.registration_form') }}</h2>
    <!-- Form content -->
  </section>

  <section aria-labelledby="benefits-heading">
    <h2 id="benefits-heading">{{ __('gdpr::register.sections.benefits') }}</h2>
    <!-- Benefits content -->
  </section>
</main>
```

### Semantic Elements
```html
<!-- Article: Self-contained content -->
<article class="benefit-card">
  <h3>{{ __('gdpr::register.benefits.community.title') }}</h3>
  <p>{{ __('gdpr::register.benefits.community.cta') }}</p>
</article>

<!-- Section: Thematic grouping -->
<section aria-labelledby="user-info-heading">
  <h2 id="user-info-heading">{{ __('gdpr::register.sections.user_info') }}</h2>
  <!-- User info fields -->
</section>

<!-- Nav: Navigation links -->
<nav aria-label="{{ __('gdpr::register.a11y.language_nav') }}">
  <!-- Language switcher -->
</nav>
```

### ARIA Landmarks
```html
<!-- Banner: Site header -->
<header role="banner">
  <!-- Header content -->
</header>

<!-- Main: Main content -->
<main role="main" id="main-content">
  <!-- Registration form -->
</main>

<!-- Contentinfo: Footer information -->
<footer role="contentinfo">
  <!-- Footer content -->
</footer>

<!-- Navigation: Navigation links -->
<nav role="navigation" aria-label="{{ __('gdpr::register.a11y.language_nav') }}">
  <!-- Language switcher -->
</nav>
```

## Structured Data

### Organization Schema
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "<nome progetto>",
  "url": "https://<nome progetto>.com",
  "logo": "https://<nome progetto>.com/logo.svg",
  "description": "{{ __('gdpr::register.meta.description') }}",
  "sameAs": [
    "https://twitter.com/<nome progetto>",
    "https://github.com/laraxot/<nome progetto>.com",
    "https://linkedin.com/company/<nome progetto>"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "customer service",
    "email": "info@<nome progetto>.com"
  }
}
</script>
```

### WebPage Schema
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ __('gdpr::register.meta.title') }}",
  "description": "{{ __('gdpr::register.meta.description') }}",
  "url": "{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}",
  "inLanguage": "{{ app()->getLocale() }}",
  "datePublished": "[DATE]",
  "dateModified": "[DATE]",
  "isPartOf": {
    "@type": "WebSite",
    "name": "<nome progetto>",
    "url": "https://<nome progetto>.com"
  }
}
</script>
```

### Breadcrumb Schema
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "{{ __('gdpr::register.breadcrumb.home') }}",
      "item": "https://<nome progetto>.com"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "{{ __('gdpr::register.breadcrumb.register') }}",
      "item": "{{ LaravelLocalization::getLocalizedURL($locale, null, [], true) }}"
    }
  ]
}
</script>
```

## Performance Optimization

### Core Web Vitals Targets
- **LCP (Largest Contentful Paint)**: < 2.5s
- **FID (First Input Delay)**: < 100ms
- **CLS (Cumulative Layout Shift)**: < 0.1

### Optimization Strategies
```html
<!-- Preload critical resources -->
<link rel="preload" href="/fonts/inter.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/css/app.css" as="style">
<link rel="preload" href="/js/app.js" as="script">

<!-- Defer non-critical resources -->
<script defer src="/js/analytics.js"></script>

<!-- Lazy load images -->
<img src="placeholder.jpg" data-src="actual.jpg" loading="lazy" alt="">

<!-- Inline critical CSS -->
<style>
  /* Critical CSS for above-the-fold content */
</style>
```

### Image Optimization
```html
<!-- Responsive images with srcset -->
<img
  srcset="
    image-320.jpg 320w,
    image-640.jpg 640w,
    image-1024.jpg 1024w,
    image-1920.jpg 1920w
  "
  sizes="(max-width: 768px) 100vw, (max-width: 1024px) 50vw, 33vw"
  src="image-1024.jpg"
  alt="{{ __('gdpr::register.image.alt') }}"
  loading="lazy"
  width="1920"
  height="1080"
>

<!-- WebP format with fallback -->
<picture>
  <source srcset="image.webp" type="image/webp">
  <source srcset="image.jpg" type="image/jpeg">
  <img src="image.jpg" alt="{{ __('gdpr::register.image.alt') }}">
</picture>
```

## URL Structure

### Clean URLs
```
✅ Good: https://<nome progetto>.com/it/auth/register
❌ Bad: https://<nome progetto>.com/it/auth/register?step=1
```

### URL Parameters
- Avoid unnecessary URL parameters
- Use canonical URLs to prevent duplicate content
- Implement proper redirects for URL changes

### HTTPS
- Always use HTTPS for security and SEO
- Implement HSTS headers
- Use SSL certificates from trusted providers

## Content Optimization

### Keyword Placement
```html
<!-- Include keywords naturally in -->
- Page title (H1)
- Meta description
- First paragraph
- Subheadings (H2, H3)
- Image alt text
- URL slug
```

### Content Length
- **Minimum**: 300 words
- **Optimal**: 500-1000 words
- **Maximum**: 2000 words (long-form content)

### Content Quality
- Unique and original content
- Accurate and up-to-date information
- Clear and concise language
- Proper grammar and spelling
- Relevant to user intent

## Internal Linking

### Link Structure
```html
<!-- Internal links to relevant pages -->
<a href="{{ LaravelLocalization::getLocalizedURL($locale, '/it/events') }}">
  {{ __('gdpr::register.link.events') }}
</a>

<a href="{{ LaravelLocalization::getLocalizedURL($locale, '/it/about') }}">
  {{ __('gdpr::register.link.about') }}
</a>

<a href="{{ LaravelLocalization::getLocalizedURL($locale, '/it/contact') }}">
  {{ __('gdpr::register.link.contact') }}
</a>
```

### Link Best Practices
- Use descriptive anchor text
- Limit links per page (100 max)
- No broken links
- Relevant to page content
- Open external links in new tab

## Mobile SEO

### Mobile-First Design
- Responsive design for all devices
- Touch-friendly interface (44x44px minimum)
- Fast loading on mobile networks
- No intrusive interstitials
- Readable text without zooming

### Mobile-Specific Meta Tags
```html
<!-- Viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Mobile-specific CSS -->
<link rel="stylesheet" href="/css/mobile.css" media="screen and (max-width: 768px)">

<!-- Accelerated Mobile Pages (AMP) - optional -->
<link rel="amphtml" href="https://<nome progetto>.com/it/auth/register/amp">
```

## SEO Testing Checklist

- [ ] Meta tags are present and correct
- [ ] Title tags are unique and descriptive
- [ ] Meta descriptions are compelling
- [ ] H1 tags are present and unique
- [ ] Heading hierarchy is correct
- [ ] Images have alt text
- [ ] URLs are clean and descriptive
- [ ] Internal links are relevant
- [ ] Page loads quickly (< 3s)
- [ ] Page is mobile-friendly
- [ ] Structured data is present
- [ ] Canonical URLs are set
- [ ] Sitemap is updated
- [ ] Robots.txt is configured
- [ ] HTTPS is implemented
- [ ] Core Web Vitals are good

## SEO Tools

### Google Tools
- [Google Search Console](https://search.google.com/search-console)
- [Google Analytics](https://analytics.google.com)
- [Google PageSpeed Insights](https://pagespeed.web.dev)
- [Google Structured Data Testing Tool](https://search.google.com/structured-data/testing-tool)

### Third-Party Tools
- [Screaming Frog SEO Spider](https://www.screamingfrog.com/seo-spider/)
- [Ahrefs](https://ahrefs.com)
- [SEMrush](https://www.semrush.com)
- [Moz](https://moz.com)

## References
- [Google SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide)
- [Schema.org](https://schema.org)
- [Open Graph Protocol](https://ogp.me)
- [Twitter Cards](https://developer.twitter.com/en/docs/twitter-for-websites/cards/overview/abouts-cards)
- [Core Web Vitals](https://web.dev/vitals/)
