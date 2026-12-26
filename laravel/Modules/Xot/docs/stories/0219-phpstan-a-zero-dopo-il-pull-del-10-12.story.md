---
document_type: story
updated: 2026-12-16
title: "PHPStan da 21 errori a 0 dopo il pull del 10/12, con correzioni valide su ogni host e ogni versione di Safe"
status: done
date: 2026-12-10
module: Xot
related:
  - ../adr/0050-view-per-convenzione-mai-dichiarata.md
  - ../adr/0053-const-solo-come-ultima-spiaggia.md
  - ../adr/0015-mixed-solo-come-ultima-spiaggia.md
  - ../../../Notify/docs/stories/0114-first-del-10-12-unito-senza-i-file-resuscitati.story.md
qmd: "phpstan 21 errori pull 2026-12-10 view-string orfano columnSpan Safe class_parents glob is_string Arr::wrap TValue host app ReturnsToListRow trait.unused constantTypeCoverage enum geolocation"
---

# PHPStan da 21 errori a 0 dopo il pull del 10/12

## Context and Problem Statement

Dopo il pull del 10/12 (root `404f18d8ab`, moduli a `laraxot/dev`) PHPStan sull'intero progetto trova 21 errori; il 3/12
erano 0. Vengono tutti dal lavoro del 9/12 (ADR 0050 e 0053, rimozione di `$view`, guardie nuove), scritto e verificato
in ambienti con classi e versioni diverse da questo. Come si torna a 0 senza ignorare errori e senza rompere l'ambiente
in cui quel codice era pulito?

## Decision Drivers

- Mai `@phpstan-ignore`, baseline, `@var` inline o cast per far tacere un errore (regola PHPStan del progetto).
- La correzione deve valere anche dove l'errore non c'era: host con le classi `App\` tipizzate, altre versioni di Safe.
- Le regole scritte prevalgono sulla correzione minima (ADR 0053 per le costanti, ADR 0050 per le viste).
- Codice di un altro progetto (Ptv) non si cancella.

## Considered Options

- Correggere ogni causa nel punto in cui nasce, con forme indipendenti dall'host.
- Tipizzare le costanti nuove e ripristinare le forme precedenti al 9/12.
- Lasciare gli errori a chi ha scritto il codice.

## Decision Outcome

Chosen option: "correggere ogni causa nel punto in cui nasce", because ogni errore aveva una causa precisa e una forma
corretta in tutti gli ambienti.

| Errori | Causa | Correzione |
|---|---|---|
| 6 | La rimozione meccanica di `protected string $view` (ADR 0050) ha lasciato `/** @var view-string */` sopra `$columnSpan` in `Job JobStatusWidget` e `UI RowWidget`. | Tolto il docblock orfano. |
| 5 | `typeCoverage.constantTypeCoverage` 398/403: tre `private const` array nuovi in `Geo RecordGeolocationReportAction` (gli altri due punti segnalati, AI e Quaeris, esistevano gia'). | ADR 0053, gradino 2: sono insiemi finiti di stati, quindi tre backed enum `Geolocation{Outcome,Stage,Permission}Enum` con `EnumTrait` ed etichette in sei lingue. Output dell'azione identico. |
| 5 | `Safe\class_parents()` e `Safe\glob()` sono tipizzate `array` senza tipo dei valori in Safe 3.4.0. | Guardia `is_string()`, la stessa di `XotBasePage::getView()` (3 in `GetViewByClassAction`, 2 in `ViewIsResolvedByClassGuardTest`). |
| 2 | `Arr::wrap()` sul ritorno di una classe `App\` che qui non esiste: il template `TValue` non si risolve. | `Tests\Support\HostAppValue::toArray(mixed)`: un metodo con parametro `mixed` non viene specializzato sul chiamante, quindi va bene sia dove la classe manca sia dove e' tipizzata. |
| 2 | `Safe\file_get_contents` mancante in `Cms BreadcrumbTest`. | `use function Safe\file_get_contents`. |
| 1 | `trait.unused`: `ReturnsToListRow` serve alle pagine di Ptv, assente in questo progetto. | Fixture `EditReturnToRowProbe` che usa il trait, con un test di `mountReturnUrl()`: ora PHPStan lo analizza e il comportamento e' verificato. |
| (+2) | Non tra i 21: comparsi nel test nuovo (dataset con `array` senza tipo dei valori). | Il dataset passa stringhe, gli array si costruiscono nell'helper. |

### Consequences

- Good, because PHPStan torna a 0 su tutto il progetto e le correzioni non dipendono dall'host ne' dalla versione di Safe.
- Good, because `ReturnsToListRow` ha un test (6 casi: accesso diretto, `return_to` interno ed esterno, pagina
  precedente dell'elenco, record senza chiave, `#[Locked]` su `returnUrl`).
- Bad, because il rapporto delle costanti tipizzate e' 398/400 (99,5 %): due costanti non tipizzate (AI
  `WebsiteSignalCatalog::SLOW_SECONDS`, Quaeris `MakeSpatiePdfAction::CHART_JS`) aspettano la loro classificazione ADR 0053.
- Neutral, because `GeolocationReportController` resta un controller: e' codice del 9/12, fuori da questa story.

### Confirmation

- `./vendor/bin/phpstan analyse` (tutto il progetto, livello di `phpstan.neon`): `[OK] No errors`.
- Pest: `ReturnsToListRowTest` 6/6, `GeolocationReportEnumsTest` 7/7, `BreadcrumbTest` 3/3, `FeatureFlagsTest` saltato
  (host senza `App\Support\FeatureFlags`). `ViewIsResolvedByClassGuardTest`, `AppMiddlewareTest` e Geo
  `GeolocationReportTest` non partono qui: `TestDatabaseGuard` rifiuta il database di test locale (manca
  `database/test_data.sqlite`), blocco preesistente.
- `RecordGeolocationReportAction`: confronto tra la versione precedente e quella nuova su 11.664 combinazioni di input,
  0 differenze; le attese di `GeolocationReportTest` (INV-2, INV-3) verificate a mano con le stesse chiamate.
- Pint verde sui file toccati. PHPMD e PHPInsights: nessun avviso nuovo, tranne lo `StaticAccess` di `Enum::tryFrom()`
  (inevitabile per un enum) e la firma ereditata di `getUrl()` nel fixture (`{@inheritDoc}`).
