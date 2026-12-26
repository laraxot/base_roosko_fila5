---
title: "Gdpr · Architettura"
type: reference
qmd: "Gdpr Architettura indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
updated: 2026-12-23
---

# Gdpr · Architettura

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [On-Demand Pattern — Module Gdpr](#on-demand-pattern-f9bad3ffd7) · `ON-DEMAND-PATTERN.md`
- [actions](#actions-b8f50ab98d) · `actions.md`
- [Architectural Rules & Guidelines](#architecture-rules-0166b43811) · `architecture-rules.md`
- [architecture](#architecture-4e03c430fc) · `architecture.md`
- [data models](#data-models-597474d653) · `data-models.md`
- [migration patterns](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [migrations](#migrations-e1c370534d) · `migrations.md`
- [models factory seeder analysis](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [nestedset migration best practices](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [Queueable Actions — Gdpr Module](#queueable-actions-c2ff2aa791) · `queueable-actions.md`
- [register action refactoring](#register-action-refactoring-1884ab1362) · `register-action-refactoring.md`

<a id="on-demand-pattern-f9bad3ffd7"></a>

## On-Demand Pattern — Module Gdpr

Fonte `ON-DEMAND-PATTERN.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "ON DEMAND PATTERN"
issues: []
discussions: []
title: "On-Demand Pattern — Module Gdpr"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../../../docs/wiki/rules/on-demand-pattern.md
  - ../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md
status: draft
~~~

</details>

# On-Demand Pattern — Module **Gdpr**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

## Principio

Questo Module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

```bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
```

### Local vs Global

- **Locali** → Usa  (module-specific)
- **Globali** → Usa  (project-wide)

## Struttura di Questo Modulo

```
./laravel/Modules/Gdpr/docs/
├── wiki/                    # Knowledge base locale
│   ├── rules/INDEX.md      # Indice rules modulo-specifiche
│   ├── skills/INDEX.md     # Indice skills modulo-specifiche
│   ├── commands/INDEX.md   # Indici commands
│   └── memories/INDEX.md   # Indice memories
└── ON-DEMAND-PATTERN.md     # Questo file
```

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c Gdpr` |
| Wiki locale | `Read ./laravel/Modules/Gdpr/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Gdpr/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Eccezioni

- **Emergency fixes**: Puoi caricare regole aggiuntive se bloccante
- **Cross-module**: Quando un task tocca più moduli, carica i rispettivi local wiki

## Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="actions-b8f50ab98d"></a>

## actions

Fonte `actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "actions"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "actions"
issues: []
discussions: []
status: draft
~~~

</details>

# GDPR Actions

## Overview

The `Gdpr` module uses Spatie Queueable Actions to handle privacy-related logic, ensuring data persistence is robust and decoupled from UI components.

## Actions

### SaveGdprConsentsAction

- **Namespace**: `Modules\Gdpr\Actions`
- **Responsibility**: Maps Livewire consent properties to `Treatment` records and persists them as `Consent` entries.
- **Queueable**: Yes.

#### Usage

```php
app(SaveGdprConsentsAction::class)->execute($user, $consents);
```

#### Parameters
- `$user`: The `User` model instance.
- `$consents`: An associative array of consent flags (e.g., `['privacy_accepted' => true, ...]`).


<a id="architecture-rules-0166b43811"></a>

## Architectural Rules & Guidelines

Fonte `architecture-rules.md`

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../Xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../Xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../Xot/docs/filament_extension_rules.md)
-   [Super Cow Methodology](../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../xot/docs/filament_extension_rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


<a id="architecture-4e03c430fc"></a>

## architecture

Fonte `architecture.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
module: theme
topic: architecture
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="data-models-597474d653"></a>

## data models

Fonte `data-models.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "data models"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "data models"
issues: []
discussions: []
module: theme
topic: data-models
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migration-patterns-737c68f22d"></a>

## migration patterns

Fonte `migration-patterns.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migration patterns"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migration patterns"
issues: []
discussions: []
module: theme
topic: migration-patterns
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="migrations-e1c370534d"></a>

## migrations

Fonte `migrations.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "migrations"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "migrations"
issues: []
discussions: []
status: draft
~~~

</details>

# Migrazioni Modulo GDPR

## Panoramica
Il modulo GDPR utilizza migrazioni per gestire la struttura del database necessaria per il tracciamento dei consensi, l'esportazione dei dati e altre funzionalità GDPR.

## Struttura Database

### Tabella Consensi
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('type');
            $table->boolean('value');
            $table->timestamp('expires_at');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'type']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_consents');
    }
};
```

### Tabella Esportazioni
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_data_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('format');
            $table->json('data_types');
            $table->string('status');
            $table->string('file_path')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_data_exports');
    }
};
```

### Tabella Richieste
```php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        Schema::create('gdpr_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('type');
            $table->string('status');
            $table->json('data');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_requests');
    }
};
```

## Seeders

### ConsentSeeder
```php
namespace Modules\Gdpr\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Gdpr\Models\Consent;
use Modules\User\Models\User;

class ConsentSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function (User $user) {
            Consent::factory()
                ->count(2)
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
```

### DataExportSeeder
```php
namespace Modules\Gdpr\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Gdpr\Models\DataExport;
use Modules\User\Models\User;

class DataExportSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function (User $user) {
            DataExport::factory()
                ->count(1)
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
```

## Factories

### ConsentFactory
```php
namespace Modules\Gdpr\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Gdpr\Models\Consent;

class ConsentFactory extends Factory
{
    protected $model = Consent::class;

    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['marketing', 'analytics']),
            'value' => $this->faker->boolean,
            'expires_at' => now()->addDays(30),
            'metadata' => [
                'ip_address' => $this->faker->ipv4,
                'user_agent' => $this->faker->userAgent,
            ],
        ];
    }

    public function expired(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'expires_at' => now()->subDays(1),
            ];
        });
    }
}
```

### DataExportFactory
```php
namespace Modules\Gdpr\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Gdpr\Models\DataExport;

class DataExportFactory extends Factory
{
    protected $model = DataExport::class;

    public function definition(): array
    {
        return [
            'format' => $this->faker->randomElement(['json', 'csv', 'pdf']),
            'data_types' => ['profile', 'consents'],
            'status' => 'pending',
            'expires_at' => now()->addDays(7),
        ];
    }

    public function completed(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
                'processed_at' => now(),
                'file_path' => 'exports/data.zip',
            ];
        });
    }
}
```

## Indici e Performance

### Indici Chiave
- `user_id, type` per ricerche frequenti di consensi
- `expires_at` per pulizia automatica
- `status` per monitoraggio esportazioni
- `type, status` per filtraggio richieste

### Ottimizzazioni
- Soft deletes per mantenere storico
- JSON per dati flessibili
- Indici composti per query comuni
- Timestamps per audit trail

## Classe anonima e merge (XotBaseMigration)

Ogni file di migrazione deve dichiarare **una sola** classe anonima: `return new class extends XotBaseMigration` seguito dalla graffa di apertura del blocco. Un merge Git mal risolto può duplicare l'intera riga `return new class...` (prima con `{` e poi di nuovo senza), generando `ParseError: unexpected token "return"` e impedendo a PHPStan di analizzare `Modules`. La correzione consiste nel lasciare un solo `return` e un solo blocco `class extends XotBaseMigration { ... }`.

Per lo stato dell'analisi statica condivisa tra agenti si veda [phpstan-analysis](../../../../docs/chat/phpstan-analysis.txt) nella cartella `docs/chat` del repository.

## Collegamenti Bidirezionali

### Collegamenti ad Altri Moduli
- [Migrazioni User](../../../../User/docs/wiki/reference/raccolta-strumenti.md#migrations-e1c370534d)
- [Migrazioni Activity](../../../../Activity/docs/wiki/reference/raccolta-architettura.md#migrations-cb9d5b8565)
- [Migrazioni Xot](../../../../Xot/docs/wiki/reference/raccolta-architettura.md#migrations-e1c370534d)

### Collegamenti Interni
- [README Principale](../../README.md)
- [Implementazione](raccolta-funzionalita-parte-b.md#implementation-9f74c1a0c7)
- [Configurazione](raccolta-strumenti.md#configuration-ab78ec9b49)
- [Testing](raccolta-verifiche-parte-a.md#testing-c7f6993de0)
## Collegamenti tra versioni di migrations.md
* [migrations.md](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#migrations-e1c370534d)
* [migrations.md](../../../../Activity/docs/wiki/reference/raccolta-architettura.md#migrations-9e8d56dc1b)


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## models factory seeder analysis

Fonte `models-factory-seeder-analysis.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "models factory seeder analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "models factory seeder analysis"
issues: []
discussions: []
module: theme
topic: models-factory-seeder-analysis
canonical: ../../../Themes/docs/shared-components/.gitkeep
status: stub
~~~

</details>

See canonical documentation: ../../../Themes/docs/shared-components/.gitkeep


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## nestedset migration best practices

Fonte `nestedset-migration-best-practices.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "nestedset migration best practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "nestedset migration best practices"
issues: []
discussions: []
status: draft
~~~

</details>

# NestedSet Migration Best Practices - GDPR Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo GDPR utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie di Trattamento

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\TreatmentCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria trattamento
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Campi GDPR specifici
            $table->string('legal_basis'); // consent, contract, legal_obligation, vital_interests, public_task, legitimate_interests
            $table->string('purpose')->nullable();
            $table->text('retention_policy')->nullable();
            $table->integer('retention_days')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Tipi di Dati Personali

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\PersonalDataType::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi tipo dato personale
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia tipi
            NestedSet::columns($table);

            // Classificazione sensibilità
            $table->string('sensitivity_level'); // low, medium, high, special
            $table->boolean('is_special_category')->default(false);

            // Regole di trattamento
            $table->json('processing_rules')->nullable();
            $table->json('storage_requirements')->nullable();
            $table->json('encryption_requirements')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Organizzativa GDPR

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\GdprOrganizationalUnit::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi unità organizzativa
            $table->string('name');
            $table->string('type'); // controller, processor, dpo, data_protection_officer
            $table->string('contact_email');

            // NestedSet per gerarchia organizzativa GDPR
            NestedSet::columns($table);

            // Responsabilità
            $table->text('responsibilities')->nullable();
            $table->json('data_categories_processed')->nullable();
            $table->json('subprocessors')->nullable();

            // Certificazioni
            $table->string('certification')->nullable();
            $table->date('certification_expiry')->nullable();

            // Contatti
            $table->string('dpo_name')->nullable();
            $table->string('dpo_email')->nullable();

            $table->timestamps();
        });
    }
};
```

## Pattern per Policy Privacy Gerarchiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\PrivacyPolicy::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi policy
            $table->string('title');
            $table->string('version');
            $table->text('summary')->nullable();

            // NestedSet per gerarchia policy
            NestedSet::columns($table);

            // Contenuto
            $table->longText('content')->nullable();
            $table->json('sections')->nullable();

            // Metadati
            $table->string('language', 5)->default('it');
            $table->date('effective_date');
            $table->boolean('is_current')->default(false);

            $table->timestamps();
        });
    }
};
```

## Integrazione con AddressItemEnum per Dati di Contatto

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Modules\Geo\Enums\AddressItemEnum;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\DataSubject::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Identificazione soggetto
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();

            // Dati di contatto usando AddressItemEnum::columns()
            AddressItemEnum::columns($table, withLegacy: false);

            // Dati GDPR specifici
            $table->string('tax_code')->nullable();
            $table->string('passport_number')->nullable();
            $table->date('birth_date')->nullable();

            // Preferenze privacy
            $table->json('privacy_preferences')->nullable();
            $table->json('consents')->nullable();
            $table->timestamp('consent_updated_at')->nullable();

            // Stato
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }
};
```

## Pattern per Data Processing Activities

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Gdpr\Models\DataProcessingActivity::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi attività
            $table->string('name');
            $table->text('description')->nullable();

            // NestedSet per gerarchia attività
            NestedSet::columns($table);

            // Dettagli trattamento
            $table->string('purpose');
            $table->string('legal_basis');
            $table->text('data_subjects')->nullable();
            $table->json('data_categories')->nullable();

            // Sicurezza
            $table->json('security_measures')->nullable();
            $table->string('risk_level')->nullable();

            // Controller/Processor
            $table->unsignedBigInteger('controller_id')->nullable();
            $table->unsignedBigInteger('processor_id')->nullable();

            $table->timestamps();

            // Foreign keys
            $table->foreign('controller_id')->references('id')->on('gdpr_organizational_units');
            $table->foreign('processor_id')->references('id')->on('gdpr_organizational_units');
        });
    }
};
```

## Integrazione con Modelli GDPR

```php
<?php

namespace Modules\Gdpr\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class TreatmentCategory extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'code',
        'description',
        'legal_basis',
        'purpose',
        'retention_policy',
        'retention_days',
        'metadata',
        'is_active',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'retention_days' => 'integer',
    ];

    // Relazioni
    public function treatments()
    {
        return $this->hasMany(DataProcessingActivity::class, 'category_id');
    }

    // Scopes specifici GDPR
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByLegalBasis($query, $basis)
    {
        return $query->where('legal_basis', $basis);
    }

    // Metodi helper
    public function getAllTreatments()
    {
        return $this->descendants()->with('treatments')
            ->get()
            ->pluck('treatments')
            ->flatten();
    }

    public function getRetentionPeriodDays(): ?int
    {
        if ($this->retention_days) {
            return $this->retention_days;
        }

        return $this->ancestors()
            ->whereNotNull('retention_days')
            ->first()
            ?->retention_days;
    }
}
```

## Best Practices Specifiche per GDPR

### 1. Nomenclatura Coerente

- `TreatmentCategory`: Categorie gerarchiche di trattamenti
- `PersonalDataType`: Tipi di dati personali con sensibilità
- `GdprOrganizationalUnit`: Struttura responsabilità GDPR
- `PrivacyPolicy`: Policy gerarchiche per area

### 2. Validazioni Compliance

```php
// Validazione base giuridica
public function setLegalBasisAttribute($value)
{
    $validBases = [
        'consent',
        'contract',
        'legal_obligation',
        'vital_interests',
        'public_task',
        'legitimate_interests'
    ];

    if (!in_array($value, $validBases)) {
        throw new \Exception('Invalid legal basis');
    }

    $this->attributes['legal_basis'] = $value;
}
```

### 3. Audit Trail Automatico

```php
// Tracciamento modifiche categorie
protected static function boot()
{
    parent::boot();

    static::updated(function ($category) {
        AuditLog::create([
            'model_type' => static::class,
            'model_id' => $category->id,
            'action' => 'updated',
            'changes' => $category->getDirty(),
            'user_id' => auth()->id(),
        ]);
    });
}
```

### 4. Indici per Performance GDPR

```php
// Indici ottimizzati per query GDPR
$table->index(['parent_id', 'is_active']);
$table->index('legal_basis');
$table->index('code');
$table->index(['sensitivity_level', 'is_special_category']);
$table->index('effective_date');
```

## Pattern per Report GDPR

```php
// Query ottimizzate per report compliance
public function getComplianceReport()
{
    return $this->with(['treatments', 'ancestors'])
        ->active()
        ->get()
        ->map(function ($category) {
            return [
                'category' => $category->name,
                'treatments_count' => $category->treatments->count(),
                'legal_basis' => $category->legal_basis,
                'retention_days' => $category->getRetentionPeriodDays(),
                'risk_level' => $category->calculateRiskLevel(),
            ];
        });
}
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [GDPR Module Architecture](/docs/architecture/gdpr-module.md)
- [AddressItemEnum Integration](/docs/address-item-enum-integration.md)


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions — Gdpr Module

Fonte `queueable-actions.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "queueable actions"
issues: []
discussions: []
title: "Queueable Actions — Gdpr Module"
type: concept
created: 2026-07-12
updated: 2026-07-12
confidence: high
tags: [queueable-action, spatie, architecture, laraxot, gdpr]
related:
  - Modules/Xot/docs/queueable-actions.md
status: draft
~~~

</details>

# Queueable Actions — Gdpr Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php

declare(strict_types=1);

namespace Modules\Gdpr\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

## Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

## Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Gdpr --no-progress
vendor/bin/pint Modules/Gdpr/app/Actions
```


<a id="register-action-refactoring-1884ab1362"></a>

## register action refactoring

Fonte `register-action-refactoring.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "register action refactoring"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "register action refactoring"
issues: []
discussions: []
status: draft
~~~

</details>

# Architectural Refactoring: Implementing Spatie Queueable Actions

This document outlines the strategy and implementation plan for refactoring various methods into Spatie Queueable Actions across the application, with an initial focus on the `Gdpr` module, particularly the `RegisterWidget`. This refactoring adheres to the Laraxot principle of preferring Queueable Actions over traditional service classes or complex methods within Livewire components or controllers.

## Objective

The primary objective is to enhance code organization, improve testability, promote single responsibility, and enable asynchronous execution (queueing) for long-running or non-critical operations. By converting specific methods into dedicated Queueable Actions, we align with modern Laravel best practices and the Laraxot methodology.

## What are Spatie Queueable Actions?

Spatie's `laravel-queueable-action` package allows defining simple PHP classes that encapsulate a single, discrete action. These actions can be executed synchronously or asynchronously (via Laravel's queue system), making them ideal for tasks that might take time or should not block the user interface.

## Strategy for Conversion

1.  **Identify Candidate Methods:** Review existing methods within Livewire components, controllers, and other service-like classes that perform specific, independent tasks. Methods involving database writes, API calls, email sending, or complex calculations are prime candidates.
2.  **Create Action Class:** For each identified method, create a new PHP class within the appropriate module's `app/Actions` directory (e.g., `Modules/{ModuleName}/app/Actions/{Category}/{ActionName}Action.php`).
3.  **Implement `execute()` Method:** Move the logic of the original method into a public `execute()` method within the new Action class.
4.  **Add `QueueableAction` Trait:** Include `use Spatie\QueueableAction\QueueableAction;` in the Action class.
5.  **Inject Dependencies:** If the Action requires dependencies (e.g., other services, repositories), inject them via the constructor.
6.  **Replace Original Call:** In the original location, replace the method call with an instantiation and execution of the new Action (e.g., `app(MyAction::class)->execute($data)`).
7.  **Consider Queueing:** Determine if the action should be queued (`->onQueue()`, `->onConnection()`) or dispatched immediately (`->dispatchSync()`). For the `RegisterWidget`, initial actions will be dispatched synchronously for immediate feedback, but the architecture allows for easy future queuing.

## Initial Focus: `Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget.php`

The following methods within `RegisterWidget.php` have been converted into dedicated Queueable Actions:

*   **`validateGDPRConsent()` -> `Modules\Gdpr\Actions\Validation\ValidateGdprConsentAction`**
*   **`validateUserData()` -> `Modules\Gdpr\Actions\Validation\ValidateUserDataAction`**
*   **`collectGdprConsents()` -> `Modules\Gdpr\Actions\Consent\CollectGdprConsentsAction`**
*   **`handleSuccessfulRegistration()` -> `Modules\Gdpr\Actions\Registration\HandleSuccessfulRegistrationAction`**
*   **`handleRegistrationError()` -> `Modules\Gdpr\Actions\Registration\HandleRegistrationErrorAction`**

*Note: `CreateUserAction` and `LogRegistrationAction` (for `logRegistrationAttempt()`) were already implemented as actions.*

## Documentation Updates

*   This `register-action-refactoring.md` document serves as the primary reference for this refactoring initiative.
*   Other module/theme `docs` might be updated if relevant actions are created within them.

## Verification

After implementation, ensure that:
*   The registration process continues to function correctly without regressions.
*   All tests pass.
*   Static analysis tools (PHPStan, PHPMD, PHP Insights) report zero errors.

## Next Steps

The `RegisterWidget.php` within the `Gdpr` module has been fully refactored to utilize Queueable Actions. Further refactoring efforts will extend to other modules and themes as identified.
