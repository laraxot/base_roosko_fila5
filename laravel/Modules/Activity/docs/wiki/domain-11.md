# domain-11

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/reference/raccolta-diagnostica.md`

---
title: "Activity · Diagnostica"
type: reference
qmd: "Activity Diagnostica indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Activity · Diagnostica

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [boost skill fix summary](#boost-skill-fix-summary-7b3ff449f5) · `boost-skill-fix-summary.md`
- [Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)](#bugfix-get-table-page-mixed-return-9e62250b75) · `bugfix-get-table-page-mixed-return.md`
- [Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift](#bugfix-get-url-signature-mismatch-d0e3d60d01) · `bugfix-get-url-signature-mismatch.md`
- [Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)](#bugfix-gettablepage-mixed-return-acc6a4ce6a) · `bugfix-getTablePage-mixed-return.md`
- [Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift](#bugfix-geturl-signature-mismatch-659f2f94ad) · `bugfix-getUrl-signature-mismatch.md`
- [Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)](#bugfix-gettablepage-mixed-return-acc6a4ce6a) · `bugfix-gettablepage-mixed-return.md`
- [Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift](#bugfix-geturl-signature-mismatch-659f2f94ad) · `bugfix-geturl-signature-mismatch.md`
- [codex error fix](#codex-error-fix-f27ee691d0) · `codex-error-fix.md`
- [Conflict Resolution: Module Activity](#conflict-resolution-a4141ba3a2) · `conflict-resolution.md`
- [Fix: ActivityFactory subject_id deve usare UUID](#activity-factory-uuid-consistency-3e90ca2241) · `errori/activity-factory-uuid-consistency.md`
- [Errore: Attempt to read property 'attributeRawValues' on null durante firstOrCreate](#attributerawvalues-null-firstorcreate-034724d6c9) · `errori/attributerawvalues-null-firstorcreate.md`
- [Errore: Duplicate Entry Durante Activity Log](#duplicate-entry-accessor-save-9774726864) · `errori/duplicate-entry-accessor-save.md`
- [Errore: Modulo Activity Disabilitato](#modulo-disabilitato-24aaa2d565) · `errori/modulo-disabilitato.md`
- [Errore: No hint path defined for  activity](#no-hint-path-defined-52f4bfed30) · `errori/no-hint-path-defined.md`
- [Errore: Method ::route does not exist](#route-method-does-not-exist-9f7e4c603b) · `errori/route-method-does-not-exist.md`
- [errori migrazione activity table lezioni 1](#errori-migrazione-activity-table-lezioni-1-797a307083) · `errori-migrazione-activity-table-lezioni-1.md`
- [Lezioni Apprese: Errori Migrazione Activity Table](#errori-migrazione-activity-table-lezioni-apprese-d3184aba51) · `errori-migrazione-activity-table-lezioni-apprese.md`
- [Lezioni Apprese: Errori Migrazione Activity Table](#errori-migrazione-activity-table-lezioni-1d1f465f94) · `errori-migrazione-activity-table-lezioni.md`
- [Lezioni Apprese: Errori Migrazione Activity Table](#errori-migrazione-activity-table-lezioni-f4f1519031) · `errori_migrazione_activity_table_lezioni.md`
- [Activity Module - Errori Rilevati e Soluzioni](#errors-and-fixes-90873155ea) · `errors-and-fixes.md`
- [Activity Module - Path Assets Resolution](#module-path-assets-resolution-71a5d700b0) · `module-path-assets-resolution.md`
- [Troubleshooting: Properties Vuote in Activity Log](#properties-vuote-activity-log-d0e8b02755) · `troubleshooting/properties-vuote-activity-log.md`
- [Troubleshooting](#troubleshooting-4fdfa57f3f) · `troubleshooting.md`

<a id="boost-skill-fix-summary-7b3ff449f5"></a>

## boost skill fix summary

Fonte `boost-skill-fix-summary.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: boost_skill_fix_summary
canonical: ../../../Themes/docs/shared-components/boost-skill-fix-summary-Modules.md
title: "boost skill fix summary"
type: note
status: stub
updated: 2026-10-08
tags: [docs, activity]
qmd: "boost skill fix summary activity"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/boost-skill-fix-summary-Modules.md# Boost Skill Fix Summary - Activity Module

**Date**: 2026-03-02
**Module**: Activity (Activity Tracking & Logging)

## Issue Overview

The Activity module was unable to track activities due to missing Laravel framework dependencies.

## Root Cause

Missing Laravel framework dependencies prevented activity tracking services.

## Impact on Activity Module

The Activity module couldn't:
- Log activities
- Track user actions
- Generate activity reports
- Integrate with other modules

## Solution Applied

See `/docs/BOOST_SKILL_SOLUTION_PLAN.md` for complete solution details.

## Activity Module Status

✅ **Restored functionality**:
- Activity logging
- User action tracking
- Activity reports
- Module integration


<a id="bugfix-get-table-page-mixed-return-9e62250b75"></a>

## Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)

Fonte `bugfix-get-table-page-mixed-return.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "bugfix: `gettablepage()` returns `mixed` instead of `int` (phpstan) activity"
~~~

</details>

# Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)

## 🐛 Errore

**Data:** 2026-07-17
**Comando:** `php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules` (root, `laravel/phpstan.neon`, invariata)

**File:** `Modules/Activity/app/Filament/Pages/Concerns/CanPaginate.php` (segnalato
"in context of class `Modules\Activity\Filament\Pages\ListLogActivities`")

```
Method Modules\Activity\Filament\Pages\ListLogActivities::getTablePage()
should return int but returns mixed.
```

### Causa

`getTablePage()` chiama `$this->getPage($this->getPaginationPageName())`.
`getPage()` **non** è definito dal trait `CanPaginate` stesso: viene risolto
da `Livewire\Features\SupportPagination\HandlesPagination::getPage($pageName = 'page')`,
che non ha alcun tipo di ritorno dichiarato (nè nativo nè PHPDoc) e internamente
legge da `public $paginators = [];` (proprietà non tipizzata): quindi PHPStan
inferisce `mixed`.

Il codice originale:

```php
return is_numeric($page) ? (int) $page : 1;
```

In questa versione di PHPStan, la funzione di type-guard `is_numeric()` **non
restringe in modo affidabile un valore tipizzato come `mixed` puro** (a
differenza di union type più specifiche): il ramo vero del ternario restava
`mixed`, quindi il tipo di ritorno complessivo restava `mixed` invece di `int`.

### Fix

Cast esplicito, che PHPStan considera sempre attendibile indipendentemente dal
tipo sorgente:

```php
public function getTablePage(): int
{
    $page = $this->getPage($this->getPaginationPageName());

    return (int) ($page ?? 1);
}
```

## ✅ Verifica

```bash
cd laravel
./vendor/bin/phpstan clear-result-cache
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1   # 0 errori (solo baseline noise)
```

## Lezione generale

Quando un trait chiama un metodo definito **altrove** (mixin/altro trait/classe
padre) senza tipo di ritorno dichiarato, PHPStan lo tratta come `mixed` e alcune
funzioni di narrowing "leggere" (`is_numeric`, `is_scalar`) potrebbero non
restringere in modo sufficiente un `mixed` puro in ogni versione di PHPStan.
Preferire un cast esplicito (`(int) $x`) o guardie di tipo native più forti
(`is_int`/`is_string`/`is_float`) quando il valore sorgente proviene da un
metodo esterno non tipizzato.

## Riferimenti

- Issue: https://github.com/laraxot/module_activity_fila5/issues/15 (STORY-303: PHPStan zero-error Activity tests: riaperta/verificata per questo secondo errore)
- Regola correlata: `docs/wiki/rules/module-git-sync-after-fix.md` (root del progetto)

--- BMAD + Second Brain ---
- Scopo: documentazione tecnica del modulo.
- Utilità: riferimento sviluppatori/audit.
- Funzionalità: struttura, dipendenze, convenzioni (no date .md, git avanti).


<a id="bugfix-get-url-signature-mismatch-d0e3d60d01"></a>

## Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift

Fonte `bugfix-get-url-signature-mismatch.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "bugfix: phpstan `geturl()` signature mismatch + enum/getcolumndefinitions drift activity"
~~~

</details>

# Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift

## 🐛 Errori

**Data:** 2026-07-16/17
**Comando:** `php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules` (root, `laravel/phpstan.neon`)

### 1. `getUrl()` override incompatibile con Filament

**File:**
- `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestResource.php:20`
- `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestResourceSimple.php:20`
- `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestPage.php:26` (chiamante)

Le fixture di test dichiaravano:

```php
public static function getUrl(string $name, array $parameters = []): string
```

mentre la firma reale ereditata è
`Filament\Resources\Resource\Concerns\CanGenerateUrls::getUrl()`:

```php
public static function getUrl(?string $name = null, array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = false, ?string $configuration = null): string
```

PHPStan (identificatori `parameter.missing`, `method.childParameterType`,
`parameter.notOptional`, tutti `non-ignorable`): 5 parametri mancanti + il
parametro `$name` non contravariante (richiesto invece che opzionale).

**Fix:** allineata la firma di entrambe le fixture a quella reale di Filament,
mantenendo solo `$name` e `$parameters` effettivamente usati nel corpo.

### 2. `getResource(): string` non narrowed a `class-string<XotBaseResource>`

**File:** `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestPage.php:28`

`self::$resourceClass` è una proprietà `private static string` mutabile via
`usingResource(string $resourceClass)` (parametro nativo `string`, non
`class-string<T>`). Il solo `@return class-string<XotBaseResource>` non basta
a PHPStan per fidarsi del narrowing lungo tutta la catena di assegnazione.

**Fix:** aggiunta `Webmozart\Assert\Assert::subclassOf(...)` sia in
`usingResource()` sia in `getResource()` prima del return: stesso pattern già
in uso in `Modules\Xot\Filament\Resources\XotBaseResource::getModel()`.

### 3. (Modulo Geo, correlato) `AddressItemEnum::getColumnDefinitions()` referenziava case commentate

Non in questo modulo, ma stessa causa radice architetturale: un enum con
alcune `case` disabilitate via commento ma ancora referenziate in un metodo
che le consuma (`self::CASE_DISABILITATA->value`): errore `classConstant.notFound`,
avrebbe fatto fallire qualsiasi migrazione che chiamasse `EnumTrait::columns()`.
Documentato qui perché è un pattern di bug ricorrente nell'architettura
XotBase-Enum: se si commenta una `case`, va rimossa anche ovunque referenziata,
non lasciata "morta" in mappe consumate a runtime.

### 4. `CanPaginate::getTablePage()` restituiva `mixed` invece di `int`

**File:** `Modules/Activity/app/Filament/Pages/Concerns/CanPaginate.php:38-41`

```php
public function getTablePage(): int
{
    return $this->getPage($this->getPaginationPageName());
}
```

`$this->getPage()` (metodo di paginazione Livewire) ha un tipo di ritorno
non stretto (`mixed`/`int|string` a seconda del contesto), incompatibile con
il return type dichiarato `int` del metodo del trait.

**Fix:**

```php
public function getTablePage(): int
{
    $page = $this->getPage($this->getPaginationPageName());

    return is_numeric($page) ? (int) $page : 1;
}
```

Coerente con la regola del progetto di evitare `mixed`: narrowing esplicito
con `is_numeric()` + cast, fallback a `1` (prima pagina) se il valore non è
numerico, invece di propagare `mixed` o forzare un cast non sicuro.

## ✅ Verifica

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1   # 0 errori (solo baseline noise)
./tools/phpmd.sh Modules/Activity/tests/Fixtures/*.php text phpmd.xml   # 0 findings
./vendor/bin/phpinsights analyse Modules/Activity/tests/Fixtures --no-interaction
```

## Riferimenti

- Issue: https://github.com/laraxot/module_activity_fila5/issues/15 (STORY-303: PHPStan zero-error Activity tests)
- Issue: https://github.com/laraxot/module_activity_fila5/issues/8 (Fix PHPStan errors: PHPDoc union syntax and return types)
- Regola correlata: `docs/wiki/rules/module-git-sync-after-fix.md` (root del progetto)

--- BMAD + Second Brain ---
- Scopo: documentazione tecnica del modulo.
- Utilità: riferimento sviluppatori/audit.
- Funzionalità: struttura, dipendenze, convenzioni (no date .md, git avanti).


<a id="bugfix-gettablepage-mixed-return-acc6a4ce6a"></a>

## Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)

Fonte `bugfix-getTablePage-mixed-return.md`

# Bugfix: `getTablePage()` returns `mixed` instead of `int` (PHPStan)

## 🐛 Errore

**Data:** 2026-07-17
**Comando:** `php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules` (root, `laravel/phpstan.neon`, invariata)

**File:** `Modules/Activity/app/Filament/Pages/Concerns/CanPaginate.php` (segnalato
"in context of class `Modules\Activity\Filament\Pages\ListLogActivities`")

```
Method Modules\Activity\Filament\Pages\ListLogActivities::getTablePage()
should return int but returns mixed.
```

### Causa

`getTablePage()` chiama `$this->getPage($this->getPaginationPageName())`.
`getPage()` **non** è definito dal trait `CanPaginate` stesso: viene risolto
da `Livewire\Features\SupportPagination\HandlesPagination::getPage($pageName = 'page')`,
che non ha alcun tipo di ritorno dichiarato (nè nativo nè PHPDoc) e internamente
legge da `public $paginators = [];` (proprietà non tipizzata) — quindi PHPStan
inferisce `mixed`.

Il codice originale:

```php
return is_numeric($page) ? (int) $page : 1;
```

In questa versione di PHPStan, la funzione di type-guard `is_numeric()` **non
restringe in modo affidabile un valore tipizzato come `mixed` puro** (a
differenza di union type più specifiche): il ramo vero del ternario restava
`mixed`, quindi il tipo di ritorno complessivo restava `mixed` invece di `int`.

### Fix

Cast esplicito, che PHPStan considera sempre attendibile indipendentemente dal
tipo sorgente:

```php
public function getTablePage(): int
{
    $page = $this->getPage($this->getPaginationPageName());

    return (int) ($page ?? 1);
}
```

## ✅ Verifica

```bash
cd laravel
./vendor/bin/phpstan clear-result-cache
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1   # 0 errori (solo baseline noise)
```

## Lezione generale

Quando un trait chiama un metodo definito **altrove** (mixin/altro trait/classe
padre) senza tipo di ritorno dichiarato, PHPStan lo tratta come `mixed` e alcune
funzioni di narrowing "leggere" (`is_numeric`, `is_scalar`) potrebbero non
restringere in modo sufficiente un `mixed` puro in ogni versione di PHPStan.
Preferire un cast esplicito (`(int) $x`) o guardie di tipo native più forti
(`is_int`/`is_string`/`is_float`) quando il valore sorgente proviene da un
metodo esterno non tipizzato.

## Riferimenti

- Issue: https://github.com/laraxot/module_activity_fila5/issues/15 (STORY-303: PHPStan zero-error Activity tests — riaperta/verificata per questo secondo errore)
- Regola correlata: `docs/wiki/rules/module-git-sync-after-fix.md` (root del progetto)


<a id="bugfix-geturl-signature-mismatch-659f2f94ad"></a>

## Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift

Fonte `bugfix-getUrl-signature-mismatch.md`

# Bugfix: PHPStan `getUrl()` signature mismatch + enum/getColumnDefinitions drift

## 🐛 Errori

**Data:** 2026-07-16/17
**Comando:** `php -d memory_limit=2048M ./vendor/bin/phpstan analyse Modules` (root, `laravel/phpstan.neon`)

### 1. `getUrl()` override incompatibile con Filament

**File:**
- `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestResource.php:20`
- `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestResourceSimple.php:20`
- `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestPage.php:26` (chiamante)

Le fixture di test dichiaravano:

```php
public static function getUrl(string $name, array $parameters = []): string
```

mentre la firma reale ereditata è
`Filament\Resources\Resource\Concerns\CanGenerateUrls::getUrl()`:

```php
public static function getUrl(?string $name = null, array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = false, ?string $configuration = null): string
```

PHPStan (identificatori `parameter.missing`, `method.childParameterType`,
`parameter.notOptional`, tutti `non-ignorable`): 5 parametri mancanti + il
parametro `$name` non contravariante (richiesto invece che opzionale).

**Fix:** allineata la firma di entrambe le fixture a quella reale di Filament,
mantenendo solo `$name` e `$parameters` effettivamente usati nel corpo.

### 2. `getResource(): string` non narrowed a `class-string<XotBaseResource>`

**File:** `Modules/Activity/tests/Fixtures/ListLogActivitiesActionTestPage.php:28`

`self::$resourceClass` è una proprietà `private static string` mutabile via
`usingResource(string $resourceClass)` (parametro nativo `string`, non
`class-string<T>`). Il solo `@return class-string<XotBaseResource>` non basta
a PHPStan per fidarsi del narrowing lungo tutta la catena di assegnazione.

**Fix:** aggiunta `Webmozart\Assert\Assert::subclassOf(...)` sia in
`usingResource()` sia in `getResource()` prima del return — stesso pattern già
in uso in `Modules\Xot\Filament\Resources\XotBaseResource::getModel()`.

### 3. (Modulo Geo, correlato) `AddressItemEnum::getColumnDefinitions()` referenziava case commentate

Non in questo modulo, ma stessa causa radice architetturale: un enum con
alcune `case` disabilitate via commento ma ancora referenziate in un metodo
che le consuma (`self::CASE_DISABILITATA->value`) — errore `classConstant.notFound`,
avrebbe fatto fallire qualsiasi migrazione che chiamasse `EnumTrait::columns()`.
Documentato qui perché è un pattern di bug ricorrente nell'architettura
XotBase-Enum: se si commenta una `case`, va rimossa anche ovunque referenziata,
non lasciata "morta" in mappe consumate a runtime.

### 4. `CanPaginate::getTablePage()` restituiva `mixed` invece di `int`

**File:** `Modules/Activity/app/Filament/Pages/Concerns/CanPaginate.php:38-41`

```php
public function getTablePage(): int
{
    return $this->getPage($this->getPaginationPageName());
}
```

`$this->getPage()` (metodo di paginazione Livewire) ha un tipo di ritorno
non stretto (`mixed`/`int|string` a seconda del contesto), incompatibile con
il return type dichiarato `int` del metodo del trait.

**Fix:**

```php
public function getTablePage(): int
{
    $page = $this->getPage($this->getPaginationPageName());

    return is_numeric($page) ? (int) $page : 1;
}
```

Coerente con la regola del progetto di evitare `mixed`: narrowing esplicito
con `is_numeric()` + cast, fallback a `1` (prima pagina) se il valore non è
numerico, invece di propagare `mixed` o forzare un cast non sicuro.

## ✅ Verifica

```bash
cd laravel
./vendor/bin/phpstan analyse Modules/Activity --memory-limit=-1   # 0 errori (solo baseline noise)
./tools/phpmd.sh Modules/Activity/tests/Fixtures/*.php text phpmd.xml   # 0 findings
./vendor/bin/phpinsights analyse Modules/Activity/tests/Fixtures --no-interaction
```

## Riferimenti

- Issue: https://github.com/laraxot/module_activity_fila5/issues/15 (STORY-303: PHPStan zero-error Activity tests)
- Issue: https://github.com/laraxot/module_activity_fila5/issues/8 (Fix PHPStan errors: PHPDoc union syntax and return types)
- Regola correlata: `docs/wiki/rules/module-git-sync-after-fix.md` (root del progetto)


<a id="codex-error-fix-f27ee691d0"></a>

## codex error fix

Fonte `codex-error-fix.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: codex-error-fix
canonical: ../../../Themes/docs/shared-components/codex-error-fix.md
title: "codex error fix"
type: note
status: stub
updated: 2026-10-07
tags: [docs, activity]
qmd: "codex error fix activity"
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/codex-error-fix.md


<a id="conflict-resolution-a4141ba3a2"></a>

## Conflict Resolution: Module Activity

Fonte `conflict-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Conflict Resolution: Module Activity"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "conflict resolution   module activity activity"
~~~

</details>

# Conflict Resolution: Module Activity

## Summary
- **Files resolved**: 2
- **Strategy**: Keep HEAD/local (ours) side
- **Root cause**: Nested stash-on-merge conflicts

## Documentation Files
- docs/nestedset-migration-best-practices.md
- docs/testing-guidelines.md

## Backlinks
- [Root conflict resolution report](../../../../../../docs/conflict-resolution-report.md)


<a id="activity-factory-uuid-consistency-3e90ca2241"></a>

## Fix: ActivityFactory subject_id deve usare UUID

Fonte `errori/activity-factory-uuid-consistency.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Fix: ActivityFactory subject_id deve usare UUID"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity, errori]
qmd: "fix: activityfactory subject_id deve usare uuid activity"
~~~

</details>

# Fix: ActivityFactory subject_id deve usare UUID

## Problema

`ActivityFactory` usava `subject_id => $this->faker->numberBetween(1, 999999)` mentre `causer_id` usava `$this->faker->uuid()`. Dopo la migrazione che converte entrambe le colonne in `string(36)` per supportare User (UUID), `subject_id` deve essere coerente.

## Soluzione

Usare `uuid()` per entrambi:

```php
'subject_id' => $this->faker->uuid(),
'causer_id' => $this->faker->uuid(),
```

## Riferimenti

- [subject-id-causer-id-uuid-migration-fix.md](domain-08.md#subject-id-causer-id-uuid-migration-fix-d6a03777a1)


<a id="attributerawvalues-null-firstorcreate-034724d6c9"></a>

## Errore: Attempt to read property 'attributeRawValues' on null durante firstOrCreate

Fonte `errori/attributerawvalues-null-firstorcreate.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errore: Attempt to read property 'attributeRawValues' on null durante firstOrCreate"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity, errori]
qmd: "errore: attempt to read property 'attributerawvalues' on null durante firstorcreate activity"
~~~

</details>

# Errore: Attempt to read property "attributeRawValues" on null durante firstOrCreate

## Problema

Quando si utilizza `firstOrCreate()` su un modello che usa il trait `LogsActivity` di Spatie, si verifica l'errore:

```
ErrorException - Internal Server Error
Attempt to read property "attributeRawValues" on null
```

### Stack Trace

L'errore si verifica in:
- `vendor/spatie/laravel-activitylog/src/Traits/LogsActivity.php:352`
- Durante l'esecuzione di `firstOrCreate()` su un modello che estende `BaseScheda`

### Causa Radice

Il trait `LogsActivity` cerca di accedere alla proprietà `attributeRawValues` durante la creazione di un nuovo modello con `firstOrCreate()`. Tuttavia, durante la fase di creazione iniziale, questa proprietà è `null` perché il modello non è ancora stato completamente inizializzato.

**Sequenza del problema**:
1. `firstOrCreate()` viene chiamato con dati array
2. Il modello viene istanziato per verificare se esiste già
3. Se non esiste, viene creato un nuovo modello
4. Durante la creazione, `LogsActivity` tenta di accedere a `attributeRawValues`
5. `attributeRawValues` è `null` perché il modello non è ancora stato salvato
6. Errore: "Attempt to read property 'attributeRawValues' on null"

## Soluzione

Disabilitare temporaneamente gli eventi Eloquent (e quindi il logging di Activity Log) durante `firstOrCreate()` usando `withoutEvents()`:

```php
// ❌ ERRATO - Causa errore
$model::firstOrCreate($data);

// ✅ CORRETTO - Disabilita temporaneamente LogsActivity
$model::withoutEvents(function () use ($model, $data): void {
    $model::firstOrCreate($data);
});
```

### Implementazione in PopulateByYearAction

```php
foreach ($adds as $add) {
    if (! is_array($add)) {
        continue;
    }
    /** @var array<string, mixed> $addData */
    $addData = $add;
    $addData[$fieldName] = $year;

    // Disabilita temporaneamente LogsActivity durante firstOrCreate per evitare
    // errore "Attempt to read property 'attributeRawValues' on null"
    // Il trait LogsActivity cerca di accedere a attributeRawValues che è null
    // durante la creazione di un nuovo modello con firstOrCreate()
    $validatedModelClass::withoutEvents(function () use ($validatedModelClass, $addData): void {
        $validatedModelClass::firstOrCreate($addData);
    });
}
```

## Quando Usare withoutEvents()

### ✅ DO - Usare withoutEvents() per:

1. **Operazioni batch con firstOrCreate()**
   ```php
   Model::withoutEvents(function () use ($data): void {
       Model::firstOrCreate($data);
   });
   ```

2. **Creazioni multiple in loop**
   ```php
   foreach ($items as $item) {
       Model::withoutEvents(function () use ($item): void {
           Model::firstOrCreate($item);
       });
   }
   ```

3. **Migrazioni e seeding**
   ```php
   Model::withoutEvents(function (): void {
       Model::factory()->count(100)->create();
   });
   ```

### ❌ DON'T - NON usare withoutEvents() per:

1. **Operazioni normali di creazione/update**
   ```php
   // ❌ NON fare questo per operazioni normali
   Model::withoutEvents(function (): void {
       $model->update(['field' => 'value']);
   });
   ```

2. **Quando serve tracciare le modifiche**
   ```php
   // ❌ NON disabilitare se serve audit trail
   Model::withoutEvents(function (): void {
       $model->save(); // Perderà il log!
   });
   ```

## Pattern Alternativi

### Pattern 1: Usare first() + create() separatamente

```php
$model = Model::first($attributes);
if ($model === null) {
    Model::withoutEvents(function () use ($attributes, $values): void {
        Model::create(array_merge($attributes, $values));
    });
}
```

### Pattern 2: Usare updateOrCreate() invece di firstOrCreate()

```php
// updateOrCreate() gestisce meglio LogsActivity
Model::updateOrCreate($attributes, $values);
```

### Pattern 3: Disabilitare solo Activity Log (se disponibile)

```php
// Se il modello ha metodo disableLogging()
$model->disableLogging();
$model->firstOrCreate($data);
$model->enableLogging();
```

## Modelli Affetti

Questo problema si verifica con tutti i modelli che:
- Estendono `BaseScheda` (che usa `LogsActivity`)
- Utilizzano `firstOrCreate()` per creare nuovi record
- Hanno accessor che chiamano `update()` o `save()` (es. `getValutatoreIdAttribute()`)

**Modelli noti**:
- `Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita`
- `Modules\Progressioni\Models\Progressioni`
- `Modules\IndennitaCondizioniLavoro\Models\CondizioniLavoro`
- Altri modelli che estendono `BaseScheda`

## Caso Particolare: Accessor che Triggerano Update

Quando un accessor (es. `getValutatoreIdAttribute()`) chiama `update()` internamente, l'accesso all'attributo durante operazioni Collection (es. `whereNotIn()`) può causare lo stesso errore.

### Soluzione: Usare getAttribute() per Valori Raw

```php
// ❌ ERRATO - Triggera l'accessor che chiama update()
$rows_invalid = $rows->whereNotIn('valutatore_id', $valutatore_ids);

// ✅ CORRETTO - Usa getAttribute() per accedere al valore raw
$rows_invalid = $rows->filter(function (Model $row) use ($valutatore_ids): bool {
    $valutatoreId = $row->getAttribute('valutatore_id'); // Valore raw, non triggera accessor
    return ! in_array($valutatoreId, $valutatore_ids, true);
});
```

**Implementazione in FixValutatoreIdByAnno**:
```php
// Usa getAttribute() per accedere al valore raw invece dell'accessor
// per evitare che getValutatoreIdAttribute() triggeri update() che causa
// errore "Attempt to read property 'attributeRawValues' on null" in LogsActivity
$rows_invalid = $rows->filter(function (Model $row) use ($valutatore_ids): bool {
    // Usa getAttribute() per accedere al valore raw senza triggerare l'accessor
    $valutatoreId = $row->getAttribute('valutatore_id');
    return ! in_array($valutatoreId, $valutatore_ids, true);
});
```

## Test di Verifica

### Test Manuale

```bash
cd /var/www/html/ptvx/laravel
php artisan tinker
```

```php
use Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita;

// ❌ Questo causerà errore
try {
    IndennitaResponsabilita::firstOrCreate([
        'ente' => 90,
        'matr' => 12345,
        'anno' => 2025,
    ]);
} catch (\Exception $e) {
    echo $e->getMessage(); // "Attempt to read property 'attributeRawValues' on null"
}

// ✅ Questo funziona
IndennitaResponsabilita::withoutEvents(function (): void {
    IndennitaResponsabilita::firstOrCreate([
        'ente' => 90,
        'matr' => 12345,
        'anno' => 2025,
    ]);
});
```

## Note Importanti

1. **Performance**: `withoutEvents()` disabilita TUTTI gli eventi Eloquent, non solo Activity Log
2. **Audit Trail**: Le operazioni dentro `withoutEvents()` NON vengono tracciate
3. **Uso Consapevole**: Usare solo quando necessario per operazioni batch o migrazioni
4. **Alternativa**: Considerare `updateOrCreate()` che gestisce meglio LogsActivity

## Collegamenti

- [BaseScheda Activity Log Configuration](../../ptv/docs/models/base-scheda-activity-log.md)
- [Activity Log Troubleshooting](domain-11.md#properties-vuote-activity-log-d0e8b02755)
- [PopulateByYearAction](../../Ptv/app/Actions/PopulateByYearAction.php)

---

**Ultimo aggiornamento**: 19 Novembre 2025
**Severità**: Alta (blocca operazioni batch)
**Soluzione**: Usare `withoutEvents()` durante `firstOrCreate()`


<a id="duplicate-entry-accessor-save-9774726864"></a>

## Errore: Duplicate Entry Durante Activity Log

Fonte `errori/duplicate-entry-accessor-save.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errore: Duplicate Entry Durante Activity Log"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity, errori]
qmd: "errore: duplicate entry durante activity log activity"
~~~

</details>

# Errore: Duplicate Entry Durante Activity Log

## Problema

```
SQLSTATE[23000]: Integrity constraint violation: 1062
Duplicate entry '9075' for key 'indennita_responsabilita.PRIMARY'
```

**Quando**: Durante il salvataggio di una modifica in Filament EditRecord
**Trigger**: Spatie Activity Log cerca di serializzare le properties
**Causa**: Accessor che chiamano `$this->save()` al loro interno

## Business Logic

### Scenario Utente

Un amministratore modifica un record IndennitaResponsabilita esistente (ID 9075):
1. Apre `/indennita-responsabilitas/9075/edit`
2. Modifica un campo (es. `stabi` o `coordinamento`)
3. Clicca "Salva"
4. ❌ **ERRORE**: Duplicate entry

### Cosa Succede Sotto il Cofano

```
EditRecord::save()
 └─> $record->save()
      └─> Event: updating
           └─> LogsActivity::updated()  ← Activity Log
                └─> $activity->properties = $record->toArray()
                     └─> Accede a TUTTI gli accessor
                          └─> getProproAttribute()
                               └─> $this->save()  ← PROBLEMA!
                                    └─> INSERT invece di UPDATE
                                         └─> 💥 Duplicate Entry!
```

## Stack Trace Chiave

```
9  - Modules/Sigma/app/Models/Traits/SchedaTrait.php:617
     public function getProproAttribute(?int $value): ?int
     {
         if ($value != null) {
             return $value;
         }
         $this->propro = $this->getPropro();
         $this->save();  ← CHIAMATO DA ACCESSOR!
         return $value;
     }

14 - vendor/spatie/laravel-activitylog/src/Traits/LogsActivity.php:354
     // Activity Log cerca di serializzare il modello
     $properties = $model->toArray();  ← Accede a tutti gli accessor!

24 - vendor/filament/filament/src/Resources/Pages/EditRecord.php:272
     // Save del record che triggera Activity Log
```

## Causa Radice

### Anti-Pattern: `$this->save()` negli Accessor

**SchedaTrait** ha numerosi accessor che chiamano `$this->save()`:

```php
// ❌ ANTI-PATTERN CRITICO
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }

    $this->propro = $this->getPropro();
    $this->save();  // ← MAI fare questo in un accessor!

    return $value;
}

public function getGgAttribute(?int $_value): ?int
{
    // ... calcolo ...
    $this->gg = $value;
    $this->save();  // ← MAI fare questo in un accessor!

    return $value;
}

public function getValutatoreIdAttribute(?int $value): ?int
{
    // ... logica ...
    $this->valutatore_id = $valutatore_id;
    $this->save();  // ← MAI fare questo in un accessor!

    return $value;
}

// E MOLTI ALTRI...
```

### Perché è un Problema con Activity Log?

1. **Activity Log serializza il modello**:
   ```php
   // LogsActivity::updated()
   $properties = $model->toArray();  // Accede a TUTTI gli attributi
   ```

2. **toArray() accede agli accessor**:
   ```php
   // Laravel chiama gli accessor per ogni attributo
   $propro = $model->propro;  // Chiama getProproAttribute()
   ```

3. **Accessor chiama save()**:
   ```php
   public function getProproAttribute(?int $value): ?int
   {
       $this->save();  // ← Salva il modello DURANTE la lettura!
   }
   ```

4. **Save durante save = caos**:
   - Il modello è già in uno stato "saving"
   - `$model->exists` potrebbe non essere corretto
   - Laravel potrebbe fare INSERT invece di UPDATE
   - Se fa INSERT con stessa PK → Duplicate Entry!

## Soluzioni

### Soluzione 1: Disabilitare Activity Log per SchedaTrait (TEMPORANEA)

```php
// Modules/Ptv/app/Models/BaseScheda.php

/**
 * ⚠️ TEMPORANEAMENTE DISABILITATO
 *
 * Activity Log causa errori "Duplicate Entry" perché SchedaTrait
 * ha accessor che chiamano $this->save() al loro interno.
 *
 * Riabilitare SOLO dopo aver corretto tutti gli accessor in SchedaTrait.
 *
 * @see \Modules\Activity\docs\errori\duplicate-entry-accessor-save.md
 */
// use LogsActivity;  // ← COMMENTATO

public function getActivitylogOptions(): LogOptions
{
    // Configurazione... MA IL TRAIT È DISABILITATO!
}
```

### Soluzione 2: Rimuovere `$this->save()` dagli Accessor (CORRETTA)

#### ✅ Pattern Corretto: Accessor Senza Side Effects

```php
// ✅ CORRETTO
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }

    // Calcola il valore ma NON salvare!
    return $this->calculatePropro();
}

// Salva esplicitamente quando necessario
public function updatePropro(): void
{
    $this->propro = $this->calculatePropro();
    $this->save();
}
```

#### Pattern Lazy Loading

Se vuoi calcolare e cachare il valore al primo accesso:

```php
public function getProproAttribute(?int $value): ?int
{
    // Se esiste nel DB, usalo
    if ($value != null) {
        return $value;
    }

    // Calcola ma non salvare automaticamente
    $calculated = $this->calculatePropro();

    // Cachea in memoria per questa request
    $this->attributes['propro'] = $calculated;

    return $calculated;
}

// Salva manualmente quando vuoi persistere
$scheda->propro;  // Calcola
$scheda->save();  // Persiste
```

### Soluzione 3: Usare `$appends` Invece di Accessor con Save

```php
class BaseScheda extends BaseModel
{
    /**
     * Attributi calcolati da appendere al modello.
     * Non interferiscono con Activity Log perché non sono salvati nel DB.
     */
    protected $appends = [
        'propro_calculated',
        'gg_calculated',
    ];

    /**
     * Accessor senza side effects.
     */
    public function getProproCalculatedAttribute(): ?int
    {
        return $this->calculatePropro();
    }
}
```

### Soluzione 4: Escludere Attributi Problematici da Activity Log

```php
// Modules/Ptv/app/Models/BaseScheda.php

public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()
        ->logExcept([
            // Escludi attributi con accessor che causano problemi
            'propro',
            'gg',
            'gg_asz',
            'gg_no_asz',
            'valutatore_id',
            'perf_ind_media',
            'punt_progressione_finale',
            // ... altri attributi problematici ...
        ])
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

## Fix Immediato (Temporaneo)

Per risolvere l'errore SUBITO senza refactoring massiccio:

```php
// Modules/Ptv/app/Models/BaseScheda.php

abstract class BaseScheda extends BaseModel
{
    // COMMENTARE questo trait temporaneamente
    // use LogsActivity;

    /**
     * Activity Log disabilitato temporaneamente.
     *
     * Causa: SchedaTrait ha accessor con $this->save() che causano
     *        errori "Duplicate Entry" durante serializzazione Activity Log.
     *
     * TODO: Riabilitare dopo aver corretto SchedaTrait accessor.
     *
     * @see \Modules\Activity\docs\errori\duplicate-entry-accessor-save.md
     */
}
```

## Fix Definitivo (Refactoring)

### Fase 1: Audit Completo

```bash
cd laravel
grep -n "\$this->save()" Modules/Sigma/app/Models/Traits/SchedaTrait.php
```

**Risultato**: 15+ accessor che chiamano `$this->save()`

### Fase 2: Refactoring Sistematico

Per OGNI accessor che fa `$this->save()`:

1. **Rimuovi `$this->save()`**
2. **Crea metodo separato** per update persistente
3. **Aggiorna chiamate** per usare il nuovo metodo
4. **Test regressione**

Esempio:

```php
// PRIMA
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }
    $this->propro = $this->getPropro();
    $this->save();  // ← RIMUOVI
    return $value;
}

// DOPO
public function getProproAttribute(?int $value): ?int
{
    if ($value != null) {
        return $value;
    }

    // Calcola e cacha in memoria
    $calculated = $this->calculateProproValue();
    $this->attributes['propro'] = $calculated;

    return $calculated;
}

protected function calculateProproValue(): ?int
{
    // Logica di calcolo estratta
    return $this->getPropro();
}

public function persistPropro(): void
{
    $this->propro = $this->calculateProproValue();
    $this->save();
}
```

### Fase 3: Testing

```php
// tests/Feature/Models/SchedaTrait/AccessorWithoutSaveTest.php

test('accessor calculates value without saving', function () {
    $scheda = IndennitaResponsabilita::factory()->create(['propro' => null]);

    // Prima del fix: questo causava save
    // Dopo il fix: calcola ma non salva
    $propro = $scheda->propro;

    $scheda->refresh();
    expect($scheda->getAttributes()['propro'])->toBeNull('Accessor non deve salvare automaticamente');
});

test('persist method saves calculated value', function () {
    $scheda = IndennitaResponsabilita::factory()->create(['propro' => null]);

    // Salva esplicitamente
    $scheda->persistPropro();

    $scheda->refresh();
    expect($scheda->propro)->not->toBeNull('Persist deve salvare il valore');
});
```

## Priorità Interventi

### 🔴 URGENTE (Blocca produzione)

1. Disabilitare temporaneamente Activity Log su BaseScheda
2. Deploy immediato
3. Verificare che edit funzioni

### 🟡 ALTA (Settimana corrente)

4. Audit completo accessor in SchedaTrait
5. Identificare tutti accessor che chiamano `->save()`
6. Creare issue/task per refactoring

### 🟢 MEDIA (Sprint successivo)

7. Refactoring sistematico accessor
8. Test regressione completi
9. Riabilitare Activity Log
10. Monitoraggio produzione

## Pattern Anti-Pattern

### ❌ NON FARE MAI

```php
// Accessor con side effects
public function getSomethingAttribute($value)
{
    $this->something = $this->calculate();
    $this->save();  // ← MAI!
    return $value;
}

// Mutator con query pesanti
public function setSomethingAttribute($value)
{
    $this->heavyCalculation();  // ← EVITARE
    $this->attributes['something'] = $value;
}
```

### ✅ SEMPRE FARE

```php
// Accessor senza side effects
public function getSomethingAttribute($value)
{
    if ($value !== null) {
        return $value;
    }

    // Calcola e cacha in memoria
    $calculated = $this->calculate();
    $this->attributes['something'] = $calculated;

    return $calculated;
}

// Metodi espliciti per persistenza
public function updateSomething(): void
{
    $this->something = $this->calculate();
    $this->save();
}

// Observers per logica automatica
class SchedaObserver
{
    public function saving(BaseScheda $scheda): void
    {
        if ($scheda->propro === null) {
            $scheda->propro = $scheda->calculateProproValue();
        }
    }
}
```

## Risorse

### Documentazione Laravel
- [Eloquent Accessors](https://laravel.com/docs/eloquent-mutators#accessors-and-mutators)
- [Model Events](https://laravel.com/docs/eloquent#events)

### Documentazione Interna
- [Activity Module - README](domain-01.md)
- [BaseScheda Activity Log](../../Ptv/docs/models/base-scheda-activity-log.md)
- [SchedaTrait Refactoring Plan](../../Sigma/docs/refactoring/scheda-trait-accessors.md)
- [Activity Module - README](domain-01.md)
- [BaseScheda Activity Log](../../ptv/docs/models/base-scheda-activity-log.md)
- [SchedaTrait Refactoring Plan](../../sigma/docs/refactoring/scheda-trait-accessors.md)

### Issue Tracker
- [GitHub Issue #XXX: Refactor SchedaTrait Accessor with $this->save()](link)
- [Jira PTCL-XXX: Remove save() from SchedaTrait accessors](link)

---

**=======
**Ultimo aggiornamento**: 27 Ottobre 2025
**Severità**: CRITICA (blocca edit in produzione)
**Workaround**: Disabilitare temporaneamente LogsActivity trait
**Fix Definitivo**: Refactoring accessor in SchedaTrait
**Impatto**: Tutti i modelli che usano BaseScheda (IndennitaResponsabilita, Progressioni, etc.)


<a id="modulo-disabilitato-24aaa2d565"></a>

## Errore: Modulo Activity Disabilitato

Fonte `errori/modulo-disabilitato.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errore: Modulo Activity Disabilitato"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity, errori]
qmd: "errore: modulo activity disabilitato activity"
~~~

</details>

# Errore: Modulo Activity Disabilitato

## Descrizione del Problema

Quando il modulo Activity è disabilitato, il ServiceProvider non viene caricato e di conseguenza:
- Il view namespace `activity::` non viene registrato
- Tutte le pagine che estendono `ListLogActivities` generano l'errore "No hint path defined for [activity]"
- Le feature del modulo non sono disponibili

## Sintomi

### Errore Tipico

```
InvalidArgumentException
No hint path defined for [activity].
```

### Route Interessate

Tutte le route che utilizzano pagine Activity, esempio:
```
GET /[modulo]/admin/[resource]/{record}/activities
```

### Come Verificare

```bash
# Verificare stato modulo
cd laravel
php artisan module:list | grep Activity

# Output se disabilitato:
# [Disabled] Activity ................................... Modules/Activity [0]

# Verificare view namespace
php artisan tinker --execute="echo 'Activity: ' . (isset(app('view')->getFinder()->getHints()['activity']) ? 'OK' : 'MISSING') . PHP_EOL;"

# Output se disabilitato:
# Activity: MISSING
```

## Causa Radice

Il modulo Activity può essere disabilitato per diversi motivi:

1. **Disabilitazione manuale**
   ```bash
   php artisan module:disable Activity
   ```

2. **Configurazione module.json**
   ```json
   {
       "active": 0  // ← Modulo disabilitato
   }
   ```

3. **Deploy o migrazione**
   - Durante deploy il modulo può essere temporaneamente disabilitato
   - Rollback incompleto dopo aggiornamento

4. **Errori di caricamento**
   - Se il modulo ha errori critici, può essere disabilitato automaticamente
   - Dipendenze mancanti (`requires` in module.json)

## Soluzione

### 1. Abilitare il Modulo

```bash
cd laravel
php artisan module:enable Activity
```

**Output atteso**:
```
Enabling Activity Module, old status: Disabled ................. DONE
```

### 2. Pulire le Cache

```bash
# Pulire tutte le cache per rigenerare view hints
php artisan optimize:clear
```

**Output atteso**:
```
INFO  Clearing cached bootstrap files.

config ....................................................... DONE
cache ........................................................ DONE
compiled ..................................................... DONE
events ....................................................... DONE
routes ....................................................... DONE
views ........................................................ DONE
blade-icons .................................................. DONE
filament ..................................................... DONE
```

### 3. Verificare Abilitazione

```bash
# Verificare che il modulo sia ora abilitato
php artisan module:list | grep Activity
```

**Output atteso**:
```
[Enabled] Activity .................................... Modules/Activity [0]
```

### 4. Verificare View Namespace

```bash
php artisan tinker --execute="echo 'Activity namespace: ' . (isset(app('view')->getFinder()->getHints()['activity']) ? 'REGISTERED' : 'NOT FOUND') . PHP_EOL;"
```

**Output atteso**:
```
Activity namespace: REGISTERED
```

## Verifica Soluzione Completa

### Test 1: Modulo Abilitato

```bash
php artisan module:list | grep Activity
# Deve mostrare: [Enabled]
```

### Test 2: View Namespace Registrato

```bash
php artisan tinker
>> app('view')->getFinder()->getHints()['activity']
# Output: ["Modules/Activity/resources/views"]
```

### Test 3: Pagina Accessibile

Provare ad accedere alla URL problematica:
```
http://personale2022.prov.tv.local/indennitaresponsabilita/admin/indennita-responsabilitas/[ID]/activities
```

Dovrebbe caricare senza errori.

## Prevenzione

### 1. Verificare Dipendenze

Il modulo Activity richiede:
```json
// module.json
"requires": ["Xot", "User"]
```

Assicurarsi che questi moduli siano abilitati PRIMA di Activity:
```bash
php artisan module:list | grep -E "(Xot|User)"
```

### 2. Priorità di Caricamento

Considerare l'aumento della priorità in `module.json`:
```json
{
    "priority": 10,  // Più alto = carica prima
    "active": 1
}
```

### 3. Health Check

Aggiungere uno script di verifica nel deployment:
```bash
#!/bin/bash
# scripts/check-modules.sh

REQUIRED_MODULES=("Xot" "User" "Activity")

for module in "${REQUIRED_MODULES[@]}"; do
    STATUS=$(php artisan module:list | grep "$module" | grep -o "Enabled\|Disabled")
    if [ "$STATUS" != "Enabled" ]; then
        echo "ERROR: Module $module is not enabled!"
        php artisan module:enable "$module"
    fi
done

php artisan optimize:clear
```

### 4. Monitor nei Test

Aggiungere test che verificano lo stato dei moduli:
```php
<?php

test('required modules are enabled', function () {
    $modules = ['Xot', 'User', 'Activity'];

    foreach ($modules as $moduleName) {
        $module = Module::find($moduleName);

        expect($module)
            ->not->toBeNull()
            ->and($module->isEnabled())
            ->toBeTrue("Module {$moduleName} should be enabled");
    }
});

test('activity view namespace is registered', function () {
    $hints = app('view')->getFinder()->getHints();

    expect($hints)
        ->toHaveKey('activity')
        ->and($hints['activity'][0])
        ->toContain('Modules/Activity/resources/views');
});
```

## Casi Specifici

### Durante Deploy

```bash
# Nel workflow di deploy, aggiungere:
php artisan module:enable Activity
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### In Docker

Assicurarsi che il container abbia i permessi corretti:
```dockerfile
# Dockerfile
RUN chown -R www-data:www-data Modules
```

### Multi-Ambiente

Sincronizzare stato moduli tra ambienti:
```bash
# Esportare stato moduli da produzione
php artisan tinker
>> Module::allEnabled()->pluck('name')->toJson()

# Applicare in staging/dev
php artisan module:enable Activity
```

## Troubleshooting

### Modulo Non Si Abilita

Se `module:enable Activity` non funziona:

1. **Verificare permessi file**:
   ```bash
   ls -la Modules/Activity/module.json
   chmod 644 Modules/Activity/module.json
   ```

2. **Verificare module.json sintassi**:
   ```bash
   cat Modules/Activity/module.json | json_pp
   ```

3. **Verificare cache moduli**:
   ```bash
   rm -f bootstrap/cache/modules.php
   composer dump-autoload
   php artisan module:list
   ```

### View Namespace Non Registrato Dopo Abilitazione

1. **Pulire TUTTE le cache**:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   rm -rf bootstrap/cache/*.php
   composer dump-autoload -o
   ```

2. **Verificare parent::boot() chiamato**:
   ```php
   // ActivityServiceProvider.php
   public function boot(): void
   {
       parent::boot();  // ← DEVE essere presente
       // ...
   }
   ```

3. **Restart application**:
   ```bash
   # Se usando php-fpm
   sudo systemctl restart php8.3-fpm

   # Se usando octane
   php artisan octane:reload
   ```

## Collegamenti

### Documentazione Correlata
- [No Hint Path Defined - Guida Completa](domain-11.md#no-hint-path-defined-52f4bfed30)
- [Activity Module - README](domain-01.md)
- [Service Provider Architecture](../../xot/docs/service-provider-architecture.md)

### Issue Simili
- [Xot - Module Discovery](../../xot/docs/module-discovery.md)
- [Deployment Best Practices](../../xot/docs/deployment.md)
- [Activity Module - README](domain-01.md)
- [Service Provider Architecture](../../Xot/docs/service-provider-architecture.md)

### Issue Simili
- [Xot - Module Discovery](../../Xot/docs/module-discovery.md)
- [Deployment Best Practices](../../Xot/docs/deployment.md)

---

**=======
**Ultimo aggiornamento**: 27 Ottobre 2025
**Caso Reale**: personale2022.prov.tv.local
**Soluzione Verificata**: ✅ Testata e funzionante
**Severità**: Critica (blocca completamente feature Activity Log)


<a id="no-hint-path-defined-52f4bfed30"></a>

## Errore: No hint path defined for  activity

Fonte `errori/no-hint-path-defined.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errore: No hint path defined for [activity]"
type: note
status: draft
updated: 2026-10-23
tags: [docs, activity, errori]
qmd: "errore: no hint path defined for [activity] activity"
~~~

</details>

# Errore: No hint path defined for [activity]

## Descrizione dell'Errore

```
InvalidArgumentException - Internal Server Error
No hint path defined for [activity].
```

Questo errore si verifica quando Laravel non riesce a risolvere il namespace "activity" per le view Blade, tipicamente quando si tenta di accedere a una pagina che estende `ListLogActivities` del modulo Activity.

## Contesto dell'Errore

### Stack Trace Tipico

```
0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:111
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:89
2 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
3 - vendor/laravel/framework/src/Illuminate/Foundation/helpers.php:1101
4 - vendor/filament/filament/src/Pages/BasePage.php:55
```

### Quando Si Verifica

L'errore appare quando:
1. Si accede a una route di tipo `/modulo/admin/resource/{id}/activities`
2. La pagina prova a caricare la view con namespace `activity::`
3. Il ServiceProvider del modulo Activity non ha registrato correttamente il view namespace

### Esempio di Route Problematica

```
GET /indennitaresponsabilita/admin/indennita-responsabilitas/9075/activities
```

## Analisi Tecnica

### Causa Radice

Il problema nasce dalla classe `ListLogActivities` che definisce:

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php
protected string $view = 'activity::filament.pages.list-log-activities';
```

Quando Laravel prova a risolvere questa view:
1. Cerca un view namespace registrato chiamato "activity"
2. Se non trova il namespace, lancia l'eccezione `InvalidArgumentException`
3. Il namespace dovrebbe essere registrato da `ActivityServiceProvider`

### Meccanismo di Registrazione View Namespace

Il `XotBaseServiceProvider` (classe parent) implementa:

```php
public function registerViews(): void
{
    if ($this->name === '') {
        throw new Exception('name is empty on ['.static::class.']');
    }

    $viewPath = module_path($this->name, 'resources/views');
    $this->loadViewsFrom($viewPath, $this->nameLower);
}
```

Dove:
- `$this->name = 'Activity'` (definito nel ServiceProvider)
- `$this->nameLower = 'activity'` (calcolato nel metodo `register()`)
- Il namespace registrato diventa: `activity::`

## Causa 0: Modulo Disabilitato ⭐ **PIÙ COMUNE**

**IMPORTANTE**: Prima di investigare altre cause, verificare che il modulo sia abilitato!

```bash
php artisan module:list | grep Activity
```

**Se mostra `[Disabled]`**, il modulo è disabilitato e nessun ServiceProvider verrà caricato.

**Soluzione Completa**: [Modulo Disabilitato - Guida Completa](domain-11.md#modulo-disabilitato-24aaa2d565)

**Soluzione Rapida**:
```bash
php artisan module:enable Activity
php artisan optimize:clear
```

---

## Cause Possibili (se modulo è abilitato)

### 1. ServiceProvider Non Caricato

Il `ActivityServiceProvider` non è stato caricato o registrato correttamente.

**Verifica**:
```bash
# Verificare se il provider è registrato
php artisan package:discover

# Output atteso dovrebbe includere:
# Modules\Activity\Providers\ActivityServiceProvider
```

**Sintomi**:
- Il comando sopra non mostra il provider
- Il file `bootstrap/cache/packages.php` non include il provider

**Soluzione**:
```bash
# 1. Rigenerare discovery cache
composer dump-autoload
php artisan package:discover --ansi

# 2. Se ancora problemi, verificare composer.json del modulo
cat Modules/Activity/composer.json | grep -A 5 "extra"
```

### 2. Cache Laravel Non Aggiornata

Le cache di Laravel (config, view, route) contengono informazioni obsolete.

**Verifica**:
```bash
# Controllare esistenza cache
ls -la bootstrap/cache/
```

**Sintomi**:
- File `packages.php` o `services.php` datati
- Modifiche al ServiceProvider non hanno effetto
- Errore persiste dopo modifiche

**Soluzione**:
```bash
# Pulire TUTTE le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Opzionale: cancellare manualmente cache files
rm -f bootstrap/cache/packages.php
rm -f bootstrap/cache/services.php
rm -f bootstrap/cache/config.php
```

### 3. Proprietà $name Non Definita

Nel `ActivityServiceProvider` la proprietà `$name` è vuota o non definita.

**Verifica**:
```php
// Modules/Activity/app/Providers/ActivityServiceProvider.php
public string $name = 'Activity'; // DEVE essere definita
```

**Sintomi**:
- Eccezione "name is empty" invece di "No hint path"
- ServiceProvider caricato ma view namespace mancante

**Soluzione**:
Assicurarsi che `ActivityServiceProvider` abbia:
```php
<?php

namespace Modules\Activity\Providers;

use Modules\Xot\Providers\XotBaseServiceProvider;

class ActivityServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Activity'; // ← OBBLIGATORIO
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;

    public function boot(): void
    {
        parent::boot(); // ← OBBLIGATORIO chiamare parent
    }
}
```

### 4. View Path Non Esistente

La cartella `resources/views` non esiste o non contiene i file necessari.

**Verifica**:
```bash
# Verificare esistenza cartella e file
ls -la Modules/Activity/resources/views/filament/pages/
# Dovrebbe mostrare: list-log-activities.blade.php
```

**Sintomi**:
- Errore diverso dopo risolto hint path: "View not found"
- File blade non esistente nel percorso atteso

**Soluzione**:
```bash
# Verificare struttura completa
mkdir -p Modules/Activity/resources/views/filament/pages
# File deve esistere in:
# Modules/Activity/resources/views/filament/pages/list-log-activities.blade.php
```

### 5. Ordine di Caricamento Moduli

Il modulo Activity viene caricato dopo altri moduli che dipendono da esso.

**Verifica**:
```json
// Modules/Activity/module.json
{
    "priority": 0,  // ← Valore di priorità
    "active": 1
}
```

**Sintomi**:
- Errore intermittente
- Funziona in alcuni contesti ma non in altri
- Dipende dall'ordine di accesso alle pagine

**Soluzione**:
```json
// Modules/Activity/module.json
{
    "priority": 10,  // ← Aumentare priorità (più alto = carica prima)
    "active": 1,
    "requires": ["Xot", "User"]
}
```

### 6. Autoload PSR-4 Non Corretto

Il namespace PSR-4 nel `composer.json` non è configurato correttamente.

**Verifica**:
```json
// Modules/Activity/composer.json
{
    "autoload": {
        "psr-4": {
            "Modules\\Activity\\": "app/"  // ← Deve puntare a app/
        }
    }
}
```

**Sintomi**:
- Classi del modulo non trovate
- ServiceProvider non caricato
- Errore "Class not found"

**Soluzione**:
```bash
# Rigenerare autoload
composer dump-autoload -o

# Verificare autoload generato
cat vendor/composer/autoload_psr4.php | grep Activity
```

## Procedura di Risoluzione Step-by-Step

### Passo 1: Diagnostica Iniziale

```bash
# Verificare ServiceProvider registrato
php artisan package:discover --ansi | grep Activity

# Verificare view namespace registrato
php artisan tinker
>> app('view')->getFinder()->getHints()
# Cercare 'activity' nell'output
```

### Passo 2: Pulizia Cache

```bash
# Pulire tutte le cache Laravel
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Rigenerare autoload Composer
composer dump-autoload -o
```

### Passo 3: Verifica Configurazione

```bash
# Verificare struttura file
ls -la Modules/Activity/app/Providers/ActivityServiceProvider.php
ls -la Modules/Activity/resources/views/filament/pages/list-log-activities.blade.php

# Verificare contenuto ServiceProvider
cat Modules/Activity/app/Providers/ActivityServiceProvider.php | grep "public string \$name"
```

### Passo 4: Verifica Registrazione

```bash
# Verificare module.json
cat Modules/Activity/module.json | grep -A 3 providers

# Verificare composer.json
cat Modules/Activity/composer.json | grep -A 5 "extra"
```

### Passo 5: Test Manuale

```bash
# Testare in Tinker
php artisan tinker

# All'interno di tinker:
>> app('Modules\Activity\Providers\ActivityServiceProvider');
>> app('view')->getFinder()->getHints()['activity'] ?? 'NOT FOUND';
```

### Passo 6: Ri-registrazione Forzata

Se tutto il resto fallisce:

```bash
# 1. Rimuovere cache completamente
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/cache/*
rm -rf storage/framework/views/*

# 2. Rigenerare tutto
composer dump-autoload -o
php artisan package:discover --ansi
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Prevenzione

### Best Practice per ServiceProvider

1. **Sempre definire $name**:
```php
public string $name = 'NomeModulo'; // PascalCase
```

2. **Sempre chiamare parent::boot()**:
```php
public function boot(): void
{
    parent::boot(); // Essenziale per registrare view
    // ... altre operazioni
}
```

3. **Verificare structure view**:
```
resources/
└── views/
    └── filament/
        └── pages/
            └── nome-view.blade.php
```

### Workflow di Test

Dopo modifiche al ServiceProvider:

```bash
# 1. Pulire cache
php artisan optimize:clear

# 2. Rigenerare autoload
composer dump-autoload

# 3. Verificare registrazione
php artisan tinker
>> app('view')->getFinder()->getHints()

# 4. Testare URL specifico
curl http://localhost/modulo/admin/resource/123/activities
```

### Monitoring

Aggiungere log nel ServiceProvider per debug:

```php
public function boot(): void
{
    \Log::info("ActivityServiceProvider::boot() called", [
        'name' => $this->name,
        'nameLower' => $this->nameLower,
    ]);

    parent::boot();

    \Log::info("View namespace registered", [
        'namespace' => $this->nameLower,
        'path' => module_path($this->name, 'resources/views'),
    ]);
}
```

## Casi Particolari

### Ambiente di Produzione

In produzione, le cache sono attive e persistenti:

```bash
# NON eseguire optimize in produzione senza test
# Invece, procedura controllata:

# 1. Backup cache esistente
cp -r bootstrap/cache bootstrap/cache.backup

# 2. Pulire cache
php artisan optimize:clear

# 3. Rigenerare cache ottimizzate
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 4. Testare
curl -I https://production-url/test-route

# 5. Se problemi, ripristinare backup
# rm -r bootstrap/cache && mv bootstrap/cache.backup bootstrap/cache
```

### Multi-Tenant

Con multi-tenancy, verificare:

```php
// Verificare che view namespace sia globale, non per-tenant
// In XotBaseServiceProvider:
$this->loadViewsFrom($viewPath, $this->nameLower);
// NON: $this->loadViewsFrom($viewPath, tenant('id') . '::' . $this->nameLower);
```

### Docker/Container

In ambiente containerizzato:

```bash
# Entrare nel container
docker exec -it container-name bash

# Eseguire comandi dentro il container
php artisan optimize:clear
composer dump-autoload -o

# Riavviare container se necessario
docker-compose restart app
```

## Collegamenti

### Documentazione Correlata
- [Activity Module - README](domain-06.md)
- [XotBaseServiceProvider Architecture](../../xot/docs/service-provider-architecture.md)
- [Xot Module - README](../../../../Xot/docs/README.md)

### Altri Moduli con Activity Log
- [IndennitaResponsabilita - Activity Log Integration](../../indennitaresponsabilita/docs/activity-log-integration.md)

### Sistema Architecture
- [Service Provider Architecture](../../xot/docs/service-provider-architecture.md) - Architettura completa del sistema ServiceProvider
- [Activity Module - README](domain-01.md)
- [XotBaseServiceProvider Architecture](../../Xot/docs/service-provider-architecture.md)
- [Xot Module - README](../../../../Xot/docs/README.md)

### Altri Moduli con Activity Log
- [IndennitaResponsabilita - Activity Log Integration](../../IndennitaResponsabilita/docs/activity-log-integration.md)

### Sistema Architecture
- [Service Provider Architecture](../../Xot/docs/service-provider-architecture.md) - Architettura completa del sistema ServiceProvider
- [Laraxot Conventions](../../../docs/laraxot-conventions.md) - Convenzioni generali
- [Laraxot Conventions](../../../../docs/laraxot-conventions.md) - Convenzioni generali

---

**Ultimo aggiornamento**: 27 Ottobre 2025
**Versione Laravel**: 12.35.1
**Errore Code**: `InvalidArgumentException`
**Severità**: Alta (blocca funzionalità Activity Log)


<a id="route-method-does-not-exist-9f7e4c603b"></a>

## Errore: Method ::route does not exist

Fonte `errori/route-method-does-not-exist.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Errore: Method ::route does not exist"
qmd: "activity errori route method does not exist md"
type: note
tags: [documentation]
~~~

</details>

# Errore: Method ::route does not exist

## Descrizione dell'Errore

```
BadMethodCallException
Method Modules\IndennitaResponsabilita\Filament\Resources\IndennitaResponsabilitaResource\Pages\ListSchedaLogActivities::route does not exist.
```

Errore che si verifica durante il bootstrap dell'applicazione quando Filament tenta di registrare le pagine di una Resource.

## Contesto dell'Errore

### Stack Trace Critico

```
0 - vendor/laravel/framework/src/Illuminate/Macroable/Traits/Macroable.php:89
1 - Modules/IndennitaResponsabilita/app/Filament/Resources/IndennitaResponsabilitaResource.php:63
```

### Dove Si Verifica

```php
// IndennitaResponsabilitaResource.php linea 63
public static function getPages(): array
{
    return [
        // ...
        'log-activity' => Pages\ListSchedaLogActivities::route('/{record}/activities'),
        //                                              ↑
        //                                        METODO NON ESISTE!
    ];
}
```

## Causa Radice

### Il Problema: Due Classi XotBasePage Diverse

In Laraxot/PTVX esistono **DUE** classi `XotBasePage` con scopi DIVERSI:

1. **`Modules\Xot\Filament\Pages\XotBasePage`**
   - Estende: `Filament\Pages\Page`
   - Scopo: **Standalone Pages** (non legate a Resource)
   - Metodo `route()`: ❌ **NON DISPONIBILE**
   - Esempio uso: Dashboard, pagine custom isolate

2. **`Modules\Xot\Filament\Resources\Pages\XotBasePage`**
   - Estende: `Filament\Resources\Pages\Page`
   - Scopo: **Resource Pages** (parte di una Resource)
   - Metodo `route()`: ✅ **DISPONIBILE**
   - Esempio uso: Custom pages dentro Resources

### Gerarchia Classi

```
# STANDALONE PAGE (senza route())
Filament\Pages\Page
    ↓
Modules\Xot\Filament\Pages\XotBasePage
    ↓
Modules\[Module]\Filament\Pages\MyStandalonePage

# RESOURCE PAGE (con route())
Filament\Resources\Pages\Page
    ↓
Modules\Xot\Filament\Resources\Pages\XotBasePage
    ↓
Modules\[Module]\Filament\Resources\[Resource]\Pages\MyResourcePage
```

### Errore in ListLogActivities

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php
use Modules\Xot\Filament\Pages\XotBasePage;  // ❌ SBAGLIATO! Standalone Page

abstract class ListLogActivities extends XotBasePage  // ❌ Classe sbagliata
{
    // Usata come Resource Page ma è una Standalone Page!
}
```

**Risultato**: Quando viene chiamato `ListSchedaLogActivities::route()` in `getPages()`, il metodo non esiste perché la classe parent è standalone, non resource.

## Soluzione

### Correggere Estensione Classe

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php

// ❌ PRIMA (ERRATO)
namespace Modules\Activity\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;  // Standalone!

abstract class ListLogActivities extends XotBasePage
{
    //...
}

// ✅ DOPO (CORRETTO)
namespace Modules\Activity\Filament\Pages;

use Modules\Xot\Filament\Resources\Pages\XotBasePage;  // Resource!

abstract class ListLogActivities extends XotBasePage
{
    //...
}
```

**Modifiche**:
- Cambiare import da `Modules\Xot\Filament\Pages\XotBasePage`
- A: `Modules\Xot\Filament\Resources\Pages\XotBasePage`

## Come Riconoscere Quale Usare

### Usare `Filament\Pages\XotBasePage` (Standalone) Quando:

- ✅ Pagina non legata a Resource specifica
- ✅ Accessibile direttamente dal menu
- ✅ NON registrata in `getPages()` di una Resource
- ✅ NON ha `protected static string $resource`

**Esempi**:
- Dashboard generale
- Pagina impostazioni globali
- Pagina about/help
- Report standalone

### Usare `Filament\Resources\Pages\XotBasePage` (Resource) Quando:

- ✅ Pagina parte di una Resource
- ✅ Registrata in `getPages()` di una Resource
- ✅ Ha `protected static string $resource`
- ✅ Necessita del metodo `route()`

**Esempi**:
- ListLogActivities (parte di qualsiasi Resource)
- Custom edit pages
- Custom view pages
- Wizard multi-step

## Procedura di Correzione

### Step 1: Identificare il Tipo

```php
// La classe è usata così?
public static function getPages(): array
{
    return [
        'custom' => MyPage::route('/custom'),  // ← Serve route()!
    ];
}

// Allora DEVE estendere Resource Page!
```

### Step 2: Correggere Import

```php
// Cambiare import
use Modules\Xot\Filament\Pages\XotBasePage;  // ❌ Standalone

// Con
use Modules\Xot\Filament\Resources\Pages\XotBasePage;  // ✅ Resource
```

### Step 3: Verificare Funzionamento

```bash
# Pulire cache
php artisan optimize:clear

# Tentare accesso alla route
curl http://localhost/modulo/admin/resource/{id}/custom
```

### Step 4: Aggiornare Documentazione

Documentare il fix nella cartella docs del modulo.

## Prevenzione

### Checklist Pre-Implementazione

Quando crei una nuova Page, chiediti:

- [ ] Sarà usata in `getPages()` di una Resource? → **Resource Page**
- [ ] Avrà `protected static string $resource`? → **Resource Page**
- [ ] Necessita di `route()` metodo? → **Resource Page**
- [ ] È standalone nel menu? → **Standalone Page**

### Pattern Riconoscimento

```php
// RESOURCE PAGE → usa XotBasePage da Resources/Pages/
namespace Modules\[Module]\Filament\Resources\[Resource]\Pages;
//                        ↑↑↑↑↑↑↑↑↑ "Resources" nel path

use Modules\Xot\Filament\Resources\Pages\XotBasePage;

class MyCustomResourcePage extends XotBasePage
{
    protected static string $resource = MyResource::class;  // ← Ha $resource
}

// STANDALONE PAGE → usa XotBasePage da Pages/
namespace Modules\[Module]\Filament\Pages;
//                        ↑↑↑↑↑ NESSUN "Resources"

use Modules\Xot\Filament\Pages\XotBasePage;

class MyStandalonePage extends XotBasePage
{
    // Nessun $resource
    protected static ?string $navigationIcon = 'heroicon-o-home';
}
```

## Caso Specifico: ListLogActivities

### Analisi

```php
// ListSchedaLogActivities
namespace Modules\IndennitaResponsabilita\Filament\Resources\[Resource]\Pages;
//                                                     ↑↑↑↑↑↑↑↑↑
//                                                   "Resources" nel path!

class ListSchedaLogActivities extends ListLogActivities
{
    protected static string $resource = IndennitaResponsabilitaResource::class;
    //                     ↑↑↑↑↑↑↑↑
    //                   Ha $resource!
}
```

**Conclusione**: È chiaramente una **Resource Page**, quindi `ListLogActivities` DEVE estendere `Modules\Xot\Filament\Resources\Pages\XotBasePage`.

### Correzione Necessaria

```php
// Modules/Activity/app/Filament/Pages/ListLogActivities.php

// PRIMA:
use Modules\Xot\Filament\Pages\XotBasePage;  // ❌ Standalone

// DOPO:
use Modules\Xot\Filament\Resources\Pages\XotBasePage;  // ✅ Resource
```

## Test di Verifica

### Test 1: Verifica Metodo route()

```php
<?php

use Modules\Activity\Filament\Pages\ListLogActivities;

test('ListLogActivities has route method', function () {
    expect(method_exists(ListLogActivities::class, 'route'))
        ->toBeTrue('ListLogActivities deve avere il metodo route() static');
});
```

### Test 2: Verifica Registrazione in getPages()

```php
test('can register ListLogActivities in getPages', function () {
    $pages = IndennitaResponsabilitaResource::getPages();

    expect($pages)
        ->toHaveKey('log-activity')
        ->and($pages['log-activity'])
        ->toBeInstanceOf(\Filament\Resources\Pages\PageRegistration::class);
});
```

## Altri Casi Simili

### Cercare Altri Errori

```bash
# Cercare pagine Resource che estendono XotBasePage standalone
grep -r "extends XotBasePage" Modules/*/app/Filament/Resources/ \
    | grep "use Modules\\\\Xot\\\\Filament\\\\Pages\\\\XotBasePage"

# Se trova risultati → ERRORI da correggere!
```

### Pattern Automatico

```php
// Script di validazione
foreach (glob('Modules/*/app/Filament/Resources/*/Pages/*.php') as $file) {
    $content = file_get_contents($file);

    // Se è in Resources/*/Pages/ ma usa standalone XotBasePage
    if (str_contains($content, 'use Modules\Xot\Filament\Pages\XotBasePage')) {
        echo "❌ ERRORE: $file usa XotBasePage standalone ma è una Resource Page!\n";
    }
}
```

## Collegamenti

### Documentazione Correlata
- [Activity Module - README](domain-01.md)
- [XotBase Architecture](../../Xot/docs/xotbase-architecture-complete.md)
- [Differenza Standalone vs Resource Pages](../../Xot/docs/filament/pages-types.md)
- [Activity Module - README](domain-01.md)
- [XotBase Architecture](../../xot/docs/xotbase-architecture-complete.md)
- [Differenza Standalone vs Resource Pages](../../xot/docs/filament/pages-types.md)

### Fix Correlati
- Modulo Disabilitato
- No Hint Path Defined

---

**

**Ultimo aggiornamento**: 27 Ottobre 2025

**Versione Filament**: 4.x
**Severità**: Alta (blocca registrazione Resource Pages)
**Causa**: Confusione tra Standalone Page e Resource Page


<a id="errori-migrazione-activity-table-lezioni-1-797a307083"></a>

## errori migrazione activity table lezioni 1

Fonte `errori-migrazione-activity-table-lezioni-1.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
module: theme
topic: errori-migrazione-activity-table-lezioni-1
canonical: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-1.md


<a id="errori-migrazione-activity-table-lezioni-apprese-d3184aba51"></a>

## Lezioni Apprese: Errori Migrazione Activity Table

Fonte `errori-migrazione-activity-table-lezioni-apprese.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lezioni Apprese: Errori Migrazione Activity Table"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "lezioni apprese: errori migrazione activity table activity"
~~~

</details>

# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema <nome progetto> abbiamo modelli con tipi di ID diversi:
Nel sistema <nome progetto> abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\<nome progetto>\Models\Admin"
causer_type = "Modules\<nome progetto>\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*=======
See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-apprese.md
See canonical documentation: ../../../Themes/docs/shared-components/errori-migrazione-activity-table-lezioni-apprese.md


<a id="errori-migrazione-activity-table-lezioni-1d1f465f94"></a>

## Lezioni Apprese: Errori Migrazione Activity Table

Fonte `errori-migrazione-activity-table-lezioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lezioni Apprese: Errori Migrazione Activity Table"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "lezioni apprese: errori migrazione activity table activity"
~~~

</details>

# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**: =======
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema SaluteOra abbiamo modelli con tipi di ID diversi:=======
Nel sistema  abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\SaluteOra\Models\Admin"=======
causer_type = "Modules\<nome modulo>\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Polimorfismo UUID](../../xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../user/docs/uuid_implementation.md)
- [ Models](../../<nome modulo>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [ Models](../../<nome modulo>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*
# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema <nome progetto> abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\<nome progetto>\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../user/docs/uuid_implementation.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [<nome progetto> Models](../../<nome progetto>/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*Ultimo aggiornamento: Gennaio 2025*
*Lezione appresa: Context-aware migrations con supporto UUID*


<a id="errori-migrazione-activity-table-lezioni-f4f1519031"></a>

## Lezioni Apprese: Errori Migrazione Activity Table

Fonte `errori_migrazione_activity_table_lezioni.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Lezioni Apprese: Errori Migrazione Activity Table"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "lezioni apprese: errori migrazione activity table activity"
~~~

</details>

# Lezioni Apprese: Errori Migrazione Activity Table

## Caso Studio: Errore Critico nella Modifica Migrazione Activity

### 🚨 **ERRORE COMMESSO**
Ho creato una **NUOVA** migrazione `2025_08_22_140500_update_activity_table_causer_nullable.php` per modificare la tabella `activity_log`, violando le regole fondamentali Laraxot.

### ✅ **APPROCCIO CORRETTO APPRESO**
Per modificare una tabella esistente:
1. **MODIFICARE** direttamente la migrazione originale `2023_03_31_103351_create_activity_table.php`
2. **AGGIORNARE** il timestamp nel nome file (es. `2024_01_15_103351_create_activity_table.php`)
3. **NON creare** mai nuove migrazioni separate per modifiche

## 🧠 **PRINCIPI ARCHITETTURALI COMPRESI**

### 1. Single Source of Truth
**Principio**: Una tabella = Una migrazione
**Motivazione**:
- Tutta l'evoluzione della tabella visibile in un punto
- Nessuna frammentazione della logica
- Storia lineare e comprensibile

### 2. Evoluzione Organica vs Frammentazione
**Principio**: La migrazione "cresce" nel tempo
**Motivazione**:
- Evita esplosione di micro-migrazioni
- Mantiene coerenza temporale
- Facilita manutenzione e debugging

### 3. Idempotenza e Sicurezza
**Principio**: Migrazione eseguibile più volte senza errori
**Motivazione**:
- Controlli condizionali `hasTable()`, `hasColumn()`
- Nessun rollback pericoloso (no metodo `down()`)
- Deployment sicuro in produzione

## 🎯 **LEZIONE CRITICA: Polimorfismo con ID Misti**

### **Problema Identificato**
Nel sistema SaluteOra abbiamo modelli con tipi di ID diversi:
- **User**: UUID (string 36 caratteri)
- **Admin**: Integer auto-increment
- **Activity**: Deve supportare relazioni polimorfiche con ENTRAMBI

### **Soluzione Tecnica**
```php
// ✅ CORRETTO - supporta UUID e integer:
$table->string('causer_id')->nullable()->change();

// ❌ SBAGLIATO - non supporta UUID:
$table->unsignedBigInteger('causer_id')->nullable()->change();
```

### **Esempi Reali**
```php
// Caso 1: User con UUID
causer_id = "550e8400-e29b-41d4-a716-446655440000"
causer_type = "Modules\User\Models\User"

// Caso 2: Admin con integer
causer_id = "123" (integer convertito in string)
causer_type = "Modules\SaluteOra\Models\Admin"
```

### **Errore Concettuale Precedente**
Applicavo meccanicamente la regola "morphs = unsignedBigInteger" senza considerare che:
1. Il sistema usa UUID per alcuni modelli
2. Le colonne polimorfiche devono essere flessibili
3. Laravel default non sempre si applica a sistemi reali

## 📚 **REGOLE AGGIORNATE PER MIGRAZIONI LARAXOT**

### **Regola 1: Modifica File Esistente**
- **MAI** creare nuove migrazioni per modifiche tabelle esistenti
- **SEMPRE** modificare la migrazione originale
- **AGGIORNARE** timestamp nel nome file

### **Regola 2: Polimorfismo Context-Aware**
- **Analizzare** i tipi di ID dei modelli coinvolti
- **Usare string** per colonne polimorfiche se il sistema ha UUID
- **Non applicare** meccanicamente Laravel defaults

### **Regola 3: Controlli Condizionali**
- **SEMPRE** verificare esistenza con `hasTable()`, `hasColumn()`
- **Gestire** sia creazione che aggiornamento nella stessa migrazione
- **Garantire** idempotenza

### **Regola 4: Timestamp Semantico**
- **Timestamp** riflette l'ultima modifica significativa
- **Non** la data di creazione originale
- **Indica** quando la tabella ha raggiunto la forma attuale

## 🔧 **PATTERN CORRETTO APPRESO**

### **Prima (Sbagliato)**
```php
// File: 2025_08_22_140500_update_activity_table_causer_nullable.php
// ERRORE: Nuova migrazione per modifica esistente
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableUpdate(function (Blueprint $table): void {
            $table->unsignedBigInteger('causer_id')->nullable()->change(); // ERRORE: non supporta UUID
        });
    }
};
```

### **Dopo (Corretto)**
```php
// File: 2024_01_15_103351_create_activity_table.php (timestamp aggiornato)
return new class extends XotBaseMigration {
    public function up(): void {
        $this->tableCreate(function (Blueprint $table) {
            // ... creazione tabella
            $table->nullableMorphs('causer', 'causer'); // Già nullable
        });

        $this->tableUpdate(function (Blueprint $table) {
            if ($this->hasColumn('causer_id')) {
                $table->string('causer_id')->nullable()->change(); // CORRETTO: supporta UUID
            }
        });
    }
};
```

## 💎 **VALORE DELLA LEZIONE**

### **Comprensione Sistemica**
- Non posso applicare regole in isolamento
- Devo sempre considerare l'architettura completa
- Il contesto (UUID vs integer) determina la soluzione tecnica

### **Principi Laraxot Profondi**
- **Evoluzione vs Frammentazione**: Filosofia di crescita organica
- **Context-Aware**: Soluzioni adattate al sistema reale
- **Single Source of Truth**: Un punto di verità per ogni entità
- **Pragmatismo**: Regole che servono la business logic, non viceversa

### **Metodologia Corretta**
1. **Analizzare** il sistema esistente (tipi ID, relazioni)
2. **Comprendere** il contesto architetturale
3. **Applicare** regole Laraxot con cognizione di causa
4. **Evitare** applicazione meccanica di best practice generiche

## 🏆 **MEMORIZZAZIONE PERMANENTE**

Questa lezione è ora memorizzata permanentemente per:
- Evitare errori simili in futuro
- Comprendere meglio l'architettura Laraxot
- Applicare principi context-aware
- Rispettare la filosofia di evoluzione organica

**Grazie per avermi insegnato questa lezione fondamentale!** Ora comprendo che le regole Laraxot non sono solo convenzioni, ma riflettono una filosofia architettuale profonda che considera il sistema nella sua interezza.

## 🔗 **Collegamenti Documentazione**

### Documentazione Aggiornata
- [Regole Migrazioni Laraxot](../../Xot/docs/migration_rules.md)
- [Polimorfismo UUID](../../Xot/docs/polymorphic_uuid_support.md)
- [Principi Architetturali](../../../docs/architectural_principles.md)

### Moduli Correlati
- [User Module UUID](../../User/docs/uuid_implementation.md)
- [SaluteOra Models](../../SaluteOra/docs/model_architecture.md)
- [Activity Logging](./activity_logging_system.md)

*
*Lezione appresa: Context-aware migrations con supporto UUID*


<a id="errors-and-fixes-90873155ea"></a>

## Activity Module - Errori Rilevati e Soluzioni

Fonte `errors-and-fixes.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Errori Rilevati e Soluzioni"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity]
qmd: "activity module - errori rilevati e soluzioni activity"
~~~

</details>

# Activity Module - Errori Rilevati e Soluzioni

## Stato Test Attuale

```
Tests:    28 failed, 2 skipped, 203 passed (831 assertions)
```

### Test che passano: 203 ✅
### Test che falliscono: 28 ❌
### Test saltati: 2

## Errori di Test

### 1. QueryException: Column not found 'state' in 'users' (28 test)

**Descrizione:**
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'state' in 'field list'
(Connection: user, Host: 127.0.0.1, Port: 3306, Database: <nome progetto>_data)=======
(Connection: user, Host: 127.0.0.1, Port: 3306, Database: techplanner_data)
```

**Causa:**
- I test usano `User::factory()->create()` che cerca di inserire un record con colonna `state`
- La tabella `users` nella connessione `user` non ha la colonna `state`

**Soluzione:**
- Aggiungere la colonna `state` alla tabella users nella migrazione
- Oppure modificare la factory per non usare `state`

**File coinvolti:**
- `Modules/Activity/tests/Unit/Actions/ActivityLoggerTest.php`
- `Modules/Activity/tests/Feature/ActivityIntegrationTest.php`
- `Modules/Activity/tests/Feature/ActivityEventSourcingTest.php`
- `Modules/Activity/tests/Feature/ActivityManagementTest.php`
- `Modules/Activity/tests/Unit/Actions/LogActionsTest.php`
- `Modules/Activity/tests/Unit/Actions/LogActivityActionTest.php`
- `Modules/Activity/tests/Unit/Actions/LogModelCreatedActionTest.php`
- `Modules/Activity/tests/Feature/TempActivityTest.php`

## Errori di Configurazione Risolti

### 2. TenantServiceProvider non registrato nei test ✅

**Descrizione:**
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'state' in 'field list'
(Connection: user, Host: 127.0.0.1, Port: 3306, Database: <nome progetto>_data)=======
(Connection: user, Host: 127.0.0.1, Port: 3306, Database: techplanner_data)
```

**Causa:**
- I test usano `User::factory()->create()` che cerca di inserire un record con colonna `state`
- La tabella `users` nella connessione `user` non ha la colonna `state`

**Soluzione:**
- Aggiungere la colonna `state` alla tabella users nella migrazione
- Oppure modificare la factory per non usare `state`

**File coinvolti:**
- `Modules/Activity/tests/Unit/Actions/ActivityLoggerTest.php`
- `Modules/Activity/tests/Feature/ActivityIntegrationTest.php`
- `Modules/Activity/tests/Feature/ActivityEventSourcingTest.php`
- `Modules/Activity/tests/Feature/ActivityManagementTest.php`

## Errori di Configurazione

### 2. TenantServiceProvider non registrato nei test

**Problema risolto:**
- Il TestCase mancava di `TenantServiceProvider`
- La connessione 'activity' non veniva registrata
- I test fallivano con "Connection 'activity' not configured"

**Soluzione applicata:**
```php
// TestCase.php
protected function getPackageProviders($app): array
{
    return [
        XotServiceProvider::class,
        TenantServiceProvider::class,  // AGGIUNTO
        UserServiceProvider::class,
        ActivityServiceProvider::class,
    ];
}
```

### 3. BaseModel connection errata

**Problema risolto:**
- BaseModel aveva docblock `/** @var string|null */` invece di `/** @var string */`

**Soluzione applicata:**
```php
// BaseModel.php
/** @var string */
protected $connection = 'activity';
```

### 4. Variabili DB_*_ACTIVITY in .env.testing

**Problema risolto:**
- Le variabili `DB_DATABASE_ACTIVITY`, `DB_USERNAME_ACTIVITY`, `DB_PASSWORD_ACTIVITY` erano presenti
- Questo causava ricerca di database separato per i test

**Soluzione applicata:**
- Rimosse le variabili da `.env.testing`
- TenantServiceProvider ora usa fallback dal default

### 5. Entry 'activity' in database.php

**Problema risolto:**
- C'era una entry 'activity' manuale in `config/database.php`

**Soluzione applicata:**
- Rimosso - TenantServiceProvider crea la connessione automaticamente

## Errori di Coverage

### File con 0% Coverage

Vedi [coverage-analysis](domain-29.md#coverage-analysis-b15066dfa2) per l'elenco completo dei file che necessitano test.

## Prossimi Passi

1. **Correggere schema database**: Aggiungere colonna `state` alla tabella users
2. **Aggiungere test mancanti**: Coprire Actions, Providers, Listeners, Policies
3. **Raggiungere 100% coverage**: Aggiungere test per tutti i file con coverage 0%

## Comandi Utili

```bash
# Verificare se colonna esiste
php artisan tinker --execute="echo DB::connection('user')->getSchemaBuilder()->hasColumn('users', 'state') ? 'YES' : 'NO';"

# Eseguire migrazioni
php artisan migrate --database=user --env=testing

# Verificare tabelle
php artisan tinker --execute="echo implode(', ', DB::connection('user')->getSchemaBuilder()->getTableListing());"
```


<a id="module-path-assets-resolution-71a5d700b0"></a>

## Activity Module - Path Assets Resolution

Fonte `module-path-assets-resolution.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Activity Module - Path Assets Resolution"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "activity module - path assets resolution activity"
~~~

</details>

# Activity Module - Path Assets Resolution

**Data Creazione**: 2026-01-02
**Data Creazione**: [DATE]
**Status**: ✅ RESOLVED
**Versione**: 1.0.0

## 🚨 Problema

### Errore Originale
```
Module path not found:
name:[Activity]
generatorPath:[assets]
relativePath:[resources/assets]
error_message:[Target class [cache] does not exist.]
```

### Causa

Il sistema tentava di registrare Blade Icons per il modulo Activity, ma `module_path()` helper falliva anche se la cartella `resources/assets` esisteva.

## 🔧 Soluzione

### Fix Implementato

Il problema è stato risolto a livello di framework (Xot) con:

1. **GetModulePathByGeneratorAction**: Aggiunto fallback graceful quando `module_path()` fallisce
2. **XotBaseServiceProvider::registerBladeIcons()**: Aggiunta verifica esistenza path prima di registrare

### Filosofia Applicata

**"Non-Intrusive Logging"** - Il modulo Activity non deve bloccare il sistema se non ha assets opzionali.

**"Graceful Degradation"** - Il sistema si adatta alla struttura del modulo, non viceversa.

## 📋 Dettagli Tecnici

### Prima
- `module_path()` falliva → eccezione → crash applicazione
- Nessun fallback
- Assunzione che tutti i moduli abbiano assets

### Dopo
- `module_path()` fallisce → fallback manuale → verifica esistenza
- Se path esiste, ritorna path
- Se path non esiste, ignora silenziosamente (assets opzionali)

## ✅ Risultato

- ✅ Activity module boot senza errori
- ✅ Assets opzionali gestiti gracefully
- ✅ Sistema più robusto
- ✅ Allineato con filosofia "Non-Intrusive"

## 🔗 Collegamenti

- [Xot Module Path Generation Philosophy](../Xot/docs/module-path-generation-philosophy.md)
- [Xot Module Path Error Resolution](../Xot/docs/module-path-error-resolution.md)
- [Xot Module Path Generation Philosophy](../xot/docs/module-path-generation-philosophy.md)
- [Xot Module Path Error Resolution](../xot/docs/module-path-error-resolution.md)
- [Activity Philosophy](domain-10.md#philosophy-7b0270b522)

---

**Filosofia**: Activity è non-intrusivo - non blocca il sistema per risorse opzionali.


<a id="properties-vuote-activity-log-d0e8b02755"></a>

## Troubleshooting: Properties Vuote in Activity Log

Fonte `troubleshooting/properties-vuote-activity-log.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Troubleshooting: Properties Vuote in Activity Log"
type: note
status: draft
updated: 2026-10-08
tags: [docs, activity, troubleshooting]
qmd: "troubleshooting: properties vuote in activity log activity"
~~~

</details>

# Troubleshooting: Properties Vuote in Activity Log

## Problema

Le attività vengono create correttamente (description='updated', subject registrato), ma le **properties sono VUOTE** - non vengono salvati i dati dei campi modificati.

## Sintomo

```php
$activity = Activity::latest()->first();
echo $activity->description;  // "updated" ✅ OK
echo $activity->subject_type;  // "Modules\..." ✅ OK
print_r($activity->properties);  // [] ❌ VUOTO!
```

**Risultato**: Non puoi vedere QUALI campi sono stati modificati e quali erano i valori vecchi/nuovi.

## Causa Radice

### Configurazione Incompleta in `getActivitylogOptions()`

Il trait `LogsActivity` richiede configurazione esplicita di **QUALI campi tracciare**.

#### ❌ Configurazione ERRATA (Properties Vuote)

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        // ->logOnly(['field1', 'field2'])  ← COMMENTATO!
        ->logOnlyDirty();  // ← Da solo NON basta!
}
```

**Problema**: `->logOnlyDirty()` dice "traccia solo campi modificati", ma se non specifichi QUALI campi con `->logOnly()` o `->logAll()`, non traccia NULLA!

#### ✅ Configurazione CORRETTA (Properties Complete)

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()  // ← Traccia TUTTI i campi fillable
        ->logOnlyDirty()  // ← Solo campi modificati
        ->dontSubmitEmptyLogs();  // ← Non salvare log senza modifiche
}
```

O se vuoi tracciare solo campi specifici:

```php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['stabi', 'coordinamento', 'responsabilita', 'tot'])  // ← Campi specifici
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

## Analisi Approfondita

### Comportamento LogOptions::defaults()

Secondo [documentazione Spatie Activity Log](https://github.com/spatie/laravel-activitylog):

```php
LogOptions::defaults()
```

Equivale a:

```php
return LogOptions::make()
    ->logFillable()  // ← Traccia campi fillable MA solo se esplicitato!
    ->logOnlyDirty()  // ← Solo campi dirty
    ->dontSubmitEmptyLogs();  // ← Non salvare log vuoti
```

**MA** il problema è che `defaults()` **NON attiva automaticamente** il logging di tutti i campi!

### Cosa Serve per Tracciare Campi

Per tracciare i cambiamenti effettivi serve UNO di questi:

1. **`->logAll()`**: Traccia TUTTI gli attributi
2. **`->logFillable()`**: Traccia solo campi $fillable
3. **`->logOnly(['field1', 'field2'])`**: Traccia campi specifici

**SENZA** uno di questi, le properties saranno vuote anche con `->logOnlyDirty()`.

### Spiegazione Tecnica

```php
// Scenario attuale:
->logOnlyDirty()  // "Traccia solo campi modificati"

// MA quali campi? Nessuno specificato!
// Risultato: [] (properties vuote)

// Fix:
->logAll()  // "Traccia tutti i campi"
->logOnlyDirty()  // "Ma solo quelli modificati"

// Risultato: Properties con old/attributes complete!
```

## Soluzione Step-by-Step

### Soluzione 1: Tracciare Tutti i Campi (Raccomandato per Audit)

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logAll()  // ← AGGIUNGERE QUESTO
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

**Pro**:
- ✅ Traccia tutte le modifiche
- ✅ Audit trail completo
- ✅ Facile debug

**Contro**:
- ⚠️ Più dati salvati (ma solo campi dirty)
- ⚠️ Potrebbe includere campi sensibili

### Soluzione 2: Tracciare Solo Campi Business-Critical

```php
// Modules/Ptv/app/Models/BaseScheda.php
public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly([
            'stabi',
            'repar',
            'anno',
            'coordinamento',
            'responsabilita',
            'complessita',
            'tot',
            'ha_diritto',
            'valutatore_id',
        ])
        ->logOnlyDirty()
        ->dontSubmitEmptyLogs();
}
```

**Pro**:
- ✅ Traccia solo campi rilevanti
- ✅ Meno dati salvati
- ✅ Focus su business logic

**Contro**:
- ⚠️ Campi non listati non vengono tracciati

### Soluzione 3: Override in IndennitaResponsabilita

Se BaseScheda è condivisa da molti modelli e non vuoi modificarla:

```php
// Modules/IndennitaResponsabilita/app/Models/IndennitaResponsabilita.php
use Spatie\Activitylog\LogOptions;

class IndennitaResponsabilita extends BaseScheda
{
    /**
     * Override configurazione Activity Log.
     *
     * Specifica esplicitamente i campi da tracciare per questo modello.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'stabi',
                'repar',
                'coordinamento',
                'responsabilita',
                'complessita',
                'tot',
                'ha_diritto',
                'valutatore_id',
                'valore_economico_attribuito',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('indennita_responsabilita');
    }
}
```

## Test di Verifica

### Test Manuale

```bash
cd laravel
php artisan tinker
```

```php
use Modules\IndennitaResponsabilita\Models\IndennitaResponsabilita;
use Spatie\Activitylog\Models\Activity;

// Modifica record
$record = IndennitaResponsabilita::first();
$record->stabi = 999;
$record->coordinamento = 5;
$record->save();

// Verifica activity
$activity = Activity::latest()->first();
print_r($activity->properties->toArray());

// DEVE mostrare:
// [
//     'attributes' => ['stabi' => 999, 'coordinamento' => 5, ...],
//     'old' => ['stabi' => 510, 'coordinamento' => 3, ...]
// ]
```

### Test Automatico Pest

```php
// tests/Feature/Models/IndennitaResponsabilitaActivityLogTest.php

test('activity log saves field changes in properties', function () {
    $record = IndennitaResponsabilita::factory()->create([
        'stabi' => 100,
        'coordinamento' => 1,
    ]);

    $record->update([
        'stabi' => 200,
        'coordinamento' => 2,
    ]);

    $activity = Activity::latest()->first();

    expect($activity->properties)
        ->not->toBeEmpty('Properties non devono essere vuote!')
        ->toHaveKey('attributes')
        ->toHaveKey('old');

    expect($activity->properties['attributes'])
        ->toHaveKey('stabi')
        ->toHaveKey('coordinamento');

    expect($activity->properties['attributes']['stabi'])->toBe(200);
    expect($activity->properties['old']['stabi'])->toBe(100);
});
```

## Problemi Correlati

### Connessioni Database Multiple

**Attenzione**: Il modello usa `protected $connection = 'indennita_responsabilita'` mentre Activity Log usa connessione `'activity'`.

**Verificare** che entrambe le connessioni siano configurate correttamente:

```php
// config/database.php
'connections' => [
    'activity' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST_ACTIVITY', '127.0.0.1'),
        // ...
    ],
    'indennita_responsabilita' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST_INDENNITA', '127.0.0.1'),
        // ...
    ],
],
```

### Eventi Eloquent Silenzati

Se usi `Model::withoutEvents()` o disabiliti observers, Activity Log non funzionerà:

```php
// ❌ Questo NON crea activity
IndennitaResponsabilita::withoutEvents(function () {
    $record->update(['stabi' => 999]);
});

// ✅ Questo crea activity
$record->update(['stabi' => 999]);
```

## Best Practice

### 1. Specifica Sempre Campi da Tracciare

```php
// ✅ SEMPRE specificare logOnly() o logAll()
->logAll()  // Tutti i campi
// OPPURE
->logOnly(['field1', 'field2'])  // Campi specifici
```

### 2. Usa logOnlyDirty per Performance

```php
->logOnlyDirty()  // Traccia solo campi effettivamente modificati
```

### 3. Non Salvare Log Vuoti

```php
->dontSubmitEmptyLogs()  // Non salvare se nessun campo è cambiato
```

### 4. Escludi Campi Sensibili

```php
->logAll()
->logExcept(['password', 'remember_token', 'api_token'])
```

### 5. Usa Log Name per Categorizzazione

```php
->useLogName('indennita_responsabilita')  // Categorizza i log
```

## Collegamenti

### Documentazione Spatie
- [Spatie Activity Log - GitHub](https://github.com/spatie/laravel-activitylog)
- [Spatie Docs - Logging Options](https://spatie.be/docs/laravel-activitylog/v4/advanced-usage/logging-model-events)

### Documentazione Interna
- [Activity Module - README](domain-01.md)
- [BaseScheda Configuration](../../Ptv/docs/models/base-scheda-activity-log.md)
- [IndennitaResponsabilita Integration](../../IndennitaResponsabilita/docs/activity-log-integration.md)
- [Activity Module - README](domain-01.md)
- [BaseScheda Configuration](../../ptv/docs/models/base-scheda-activity-log.md)
- [IndennitaResponsabilita Integration](../../indennitaresponsabilita/docs/activity-log-integration.md)

---

**=======
**Ultimo aggiornamento**: 27 Ottobre 2025
**Severità**: Media (funziona ma properties vuote)
**Soluzione**: Aggiungere `->logAll()` o `->logOnly()` in getActivitylogOptions()


<a id="troubleshooting-4fdfa57f3f"></a>

## Troubleshooting

Fonte `troubleshooting.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Troubleshooting"
type: note
status: draft
updated: 2026-10-07
tags: [docs, activity]
qmd: "troubleshooting activity"
~~~

</details>

# Troubleshooting
