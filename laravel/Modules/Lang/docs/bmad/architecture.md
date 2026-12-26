---
title: "Architettura — Lang"
type: architecture
status: review
tags: [module, architecture, lang, i18n]
created: 2026-08-04
updated: 2026-12-03
module: Lang
qmd: "architettura Lang AutoLabelAction configureUsing SaveTransAction SyncTranslationsAction TranslationFile Sushi TranslatorAdapter LangBasePolicy BaseModelLang flussi autorizzazione verificata sul codice"
issues: []
discussions: []
related:
  - ./purpose.md
  - ./audits/lang-audit.md
  - ./decision-log.md
  - ../purpose.md
  - ../italian-text-refined-audit-report.md
---

# Architettura — Lang

Modulo di gestione di traduzioni e localizzazione: risolve le etichette dei
componenti Filament, legge e scrive i file di lingua, espone il cambio lingua.

Verificata sul codice il 2026-11-16 e ricontrollata il 2026-12-03 (74 PHP in
`app/`, 0 Services, 28 file di test). Scopo: [purpose.md](./purpose.md).

## Componenti reali

| Strato | Elementi |
|---|---|
| Provider | `LangServiceProvider` (`boot` → `translatableComponents()`, `registerFilamentLabel()`), `EventServiceProvider` (`$listen` vuoto), `RouteServiceProvider`; `TranslatorTraitPhpstanProbe` (solo per PHPStan) |
| Risoluzione etichette | `Actions/Filament/AutoLabelAction` applicata da `configureUsing` a `Select`, `Field`, `Entry`, `Section`, `Column`, `BaseFilter`, `Step`, `Action` |
| Lettura/scrittura file di lingua | `GetTransPathAction`, `SaveTransAction` (`execute` filtrato, `persist` diretto), `SaveArrayAction` (Xot), `SyncTranslationsAction` (sincronizza una lingua sorgente verso lingue target, contract in `docs/contracts/sync-translations-action.md`), `MergeTranslationsAction`, `PublishTranslationAction`, `CleanPlaceholderTranslationsAction`; morte: `WriteTranslationFileAction`, `ReadTranslationFileAction` |
| Pannello | `TranslationFileResource` (modello Sushi `TranslationFile`, con Pages/Schemas/Tables dedicate), `LangBaseResource` e `LangBase*Record`, `LocaleSwitcherRefresh`, `LanguageSwitcherWidget`, `View/Components/LanguageSwitcher`, `View/Components/Flag`, `Forms/Components/{NationalFlagSelect,TranslationEditor}` |
| Locale | `ResolveTranslatableLocalesAction`, `ResolveDefaultTranslatableLocaleAction`, `GetTranslatableLocalesAction`, `GetDefaultTranslatableLocaleAction`, `ListLocaleOptionsAction`, `Datas/LangConfigData` |
| Modelli | `BaseModel`, `BaseModelLang`, `BaseMorphPivot`, `TranslatableModel`, `TranslationFile` (Sushi), `Translation`, `LanguageLine`, `Post`; `Casts/LangField`, `Models/Contracts/HasTranslationsContract`, `Models/Traits/*` (`HasStrictTranslations`, `TranslationFileRowLoader`, …) |
| DB | `Translation`, `LanguageLine`, `Post` (11 migration, 3 generazioni) — non scritte in produzione dal modulo (vedi P1-1) |
| Tracker DB (non cablato) | `Adapters/TranslatorAdapter` → `Actions/Translation/RecordMissingTranslationAction` |

## Flussi

1. **Etichetta.** Componente Filament creato → `configureUsing` → `AutoLabelAction::execute($component, 'label'|'placeholder'|…)`: costruisce `<modulo>::<risorsa>.fields.<campo>.<tipo>`, `trans()`; se manca, per la sola `label` chiama `SaveTransAction::execute` (scrive solo in `local`); se la traduzione non è stringa imposta `'FIX:'.$label_key` (`app/Actions/Filament/AutoLabelAction.php:228`) per rendere visibile il buco. Quando non riesce a risalire al chiamante dallo stack restituisce il componente invariato invece di lanciare: un'etichetta mancante non deve far cadere il rendering del form (commento in `AutoLabelAction.php:133-146`).
2. **Modifica da pannello.** `EditTranslationFile::mutateFormDataBeforeSave` → `SaveTransAction::persist($key, $content)` → `GetTransPathAction` (`<lang-path>/<locale>/<file>.php`, locale da `app()->getLocale()`) → `SaveArrayAction`. Scrittura voluta anche in produzione.
3. **Cambio lingua.** `LocaleSwitcherRefresh` → `applyLocale()`: `session('locale')` + `App::setLocale`.

## Autorizzazione

`LangBasePolicy::before()` → `true` per `super-admin` e `lang::admin`
(`app/Models/Policies/LangBasePolicy.php:14-22`; bypass voluto, ADR Xot
module-admin-role-policy-bypass); `TranslationFilePolicy`, `TranslationPolicy`,
`PostPolicy` ereditano e decidono per permesso (es. `translation_file.viewAny`
in `TranslationFilePolicy`; deny-by-default). Nessun `return true` fuori da
`before()`.

## Confini e dipendenze

- **Dipende da:** Xot.
- **Usato da** (file con `use Modules\Lang\`, esclusi i test; conteggio
  2026-12-03): Cms 15, Xot 7, Notify 4. **Non da Activity**, nonostante quanto
  dichiarava la vecchia `ARCHITECTURE.md`.
- Config: `config/config.php` è letta; `config/lang.php` è caricata come
  `lang.lang.*` e non letta da nessuno ([P2](./audits/lang-audit.md#p2)).

## Pattern e decisioni di fondo

- Logica in Spatie Queueable Action (16 + `AutoLabelAction`), **nessun
  Service**, estensione di `XotBaseResource`, `strict_types` ovunque.
- `XotBaseModel`/`XotBaseResource` come base: tenere la stessa base in tutti i
  moduli è ciò che rende prevedibile il comportamento di pannello e policy.
- Filament v5 come interfaccia di amministrazione standard del progetto
  (versioni reali in [AGENTS.md](../../../../AGENTS.md)).
- Le Queueable Action sono accodabili: le operazioni pesanti (sincronizzazione
  e merge delle traduzioni su tutti i moduli) possono girare in coda invece che
  nella richiesta.

## Quality gate

Suite Pest presente in `Modules/Lang/tests/` (28 file di test, con cartella
`Arch/`). PHPStan e PHPMD si eseguono dalla radice `laravel/` come per gli
altri moduli; gli esiti stanno in [code-quality-report.md](./code-quality-report.md),
[coverage.md](./coverage.md) e
[code-redundancy-audit.md](./code-redundancy-audit.md), non qui — un documento
di architettura che riporta numeri di gate invecchia a ogni run.

## Affermazioni della versione precedente non riscontrate nel codice

La vecchia `ARCHITECTURE.md` (2026-08-04), fusa qui, dichiarava anche
`ValidateTranslationsAction`, `LangResource` e una tabella `lang_table`:
**nessuno dei tre esiste** ([audit P1-2](./audits/lang-audit.md#p1-2--documentazione-che-contraddice-il-codice)).
Verifica 2026-12-03: i primi due compaiono solo in documentazione; `lang_table`
esiste unicamente come `test_lang_table`, tabella di appoggio dei test
(`tests/Pest.php:62`, `tests/TestCase.php:200`). Le tabelle reali sono
`language_lines`, `posts`, `translations`. `SyncTranslationsAction` e
`BaseModelLang`, invece, citati dalla stessa versione, **esistono** e sono
elencati sopra. Non ripristinare le tre affermazioni false senza una verifica
sul codice.

## Decisioni collegate

[decision-log.md](./decision-log.md): D-1 (config morta), D-2 (tracker DB), D-3 (`Post`).
