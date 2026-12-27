# integrations-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/wiki/integrations/dry-consolidated.md`

---
title: "dry — Consolidated Documentation"
module: user
type: integration
tags: [integrations, modules, user]
created: 2026-08-24
updated: 2026-08-24
---

# dry — Consolidated Documentation

Consolidated from **13** individual files.

## Table of Contents

- [---](#dry-kiss-018b09)
- [---](#dry-kiss-analysis-.deprecated)
- [---](#dry-kiss-analysis-)
- [---](#dry-kiss-analysis-3)
- [---](#dry-kiss-analysis-4)
- [---](#dry-kiss-analysis-conflict-018b09)
- [---](#dry-kiss-analysis-conflict)
- [---](#dry-kiss-analysis.deprecated)
- [---](#dry-kiss-analysis)
- [---](#dry-kiss-improvements)
- [---](#dry-kiss)
- [---](#dry-violation-fix)
- [---](#dry-violation)

---

## dry-kiss-018b09

*Consolidated from: `dry-kiss-018b09.md`*

title: "DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, 018b09]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-018b09 dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025
**Modulo:** User
**DRY Score:** ✅ 95%
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza

#### 1. **BaseModel Ottimizzato**
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';  // SOLO questa proprietà!

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',  // Domain-specific
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 98%

#### 2. **BasePivot Perfetto**
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user';  // SOLO questa!
}
```

**Righe:** 7
**DRY Level:** ✅ 99%

#### 3. **BaseMorphPivot Pulito**
```php
abstract class BaseMorphPivot extends \Modules\Xot\Models\XotBaseMorphPivot
{
    use HasXotFactory;
    use Updater;
    // Configuration minimale
}
```

**DRY Level:** ✅ 95%

### ⚠️ Aree da Ottimizzare

#### 1. ServiceProvider Complesso (200+ righe)

**UserServiceProvider ha molte responsabilità:**
- Password policies configuration
- Laravel Socialite setup
- Laravel Passport setup
- Email customization
- Gate definitions
- Observer registration

**Proposta KISS:**
```php
// Suddividere in più ServiceProvider specifici:
- UserServiceProvider (core)
- AuthenticationServiceProvider (policies, socialite, passport)
- ObserverServiceProvider (observers)
```

**Raccomandazione:** 📝 Documentare bene, valutare split solo se cresce ulteriormente

#### 2. RouteServiceProvider Boilerplate

**File completo:**
```php
class RouteServiceProvider extends XotBaseRouteServiceProvider
{
    public string $name = 'User';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    protected string $moduleNamespace = 'Modules\User\Http\Controllers';
}
```

**Proposta:** Auto-detection del nome → Eliminare il file

### 🎯 Raccomandazioni

| Area | Priorità | Azione | Benefici |
|------|----------|--------|----------|
| BaseModel | ✅ Mantenere | Nessuna | Già ottimale |
| BasePivot | ✅ Mantenere | Nessuna | Già ottimale |
| ServiceProvider | 📝 Documentare | Split se cresce | Manutenibilità |
| RouteServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |
| EventServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |

## 📈 Metriche

### Code Duplication
- **BaseModel:** 2% (solo connection e verified_at)
- **Pivot:** 1% (solo connection)
- **ServiceProvider:** 15% (boilerplate auto-rilevabile)

### Complessità
- **Models:** Bassa ✅
- **Relations:** Media (giustificata per multi-tenancy)
- **ServiceProvider:** Media-Alta (giustificata per auth completa)

## 🔗 Collegamenti

- [Base Classes Hierarchy](domain-13.md#base-classes-hierarchy-0b4eaf015d)
- [Base Classes Corrections](./fixes/base-classes-corrections-[date].md)
- [Architecture](./core/architecture.md)
- [DRY/KISS Global](../../../docs/dry_kiss_analysis_[date].md)

---

**Conclusione:** Modulo User ha architettura solida, DRY eccellente, e complessità giustificata.

---

## dry-kiss-analysis-.deprecated

*Consolidated from: `dry-kiss-analysis-.deprecated.md`*

title: "DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, analysis, 2025]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis-2025-10-15.deprecated dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025  
**Modulo:** User  
**DRY Score:** ✅ 95%  
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza

#### 1. **BaseModel Ottimizzato**
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';  // SOLO questa proprietà!
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',  // Domain-specific
        ]);
    }
}
```

**Righe:** 12  
**DRY Level:** ✅ 98%

#### 2. **BasePivot Perfetto**
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user';  // SOLO questa!
}
```

**Righe:** 7  
**DRY Level:** ✅ 99%

#### 3. **BaseMorphPivot Pulito**
```php
abstract class BaseMorphPivot extends \Modules\Xot\Models\XotBaseMorphPivot
{
    use HasXotFactory;
    use Updater;
    // Configuration minimale
}
```

**DRY Level:** ✅ 95%

### ⚠️ Aree da Ottimizzare

#### 1. ServiceProvider Complesso (200+ righe)

**UserServiceProvider ha molte responsabilità:**
- Password policies configuration
- Laravel Socialite setup
- Laravel Passport setup
- Email customization
- Gate definitions
- Observer registration

**Proposta KISS:**
```php
// Suddividere in più ServiceProvider specifici:
- UserServiceProvider (core)
- AuthenticationServiceProvider (policies, socialite, passport)
- ObserverServiceProvider (observers)
```

**Raccomandazione:** 📝 Documentare bene, valutare split solo se cresce ulteriormente

#### 2. RouteServiceProvider Boilerplate

**File completo:**
```php
class RouteServiceProvider extends XotBaseRouteServiceProvider
{
    public string $name = 'User';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    protected string $moduleNamespace = 'Modules\User\Http\Controllers';
}
```

**Proposta:** Auto-detection del nome → Eliminare il file

### 🎯 Raccomandazioni

| Area | Priorità | Azione | Benefici |
|------|----------|--------|----------|
| BaseModel | ✅ Mantenere | Nessuna | Già ottimale |
| BasePivot | ✅ Mantenere | Nessuna | Già ottimale |
| ServiceProvider | 📝 Documentare | Split se cresce | Manutenibilità |
| RouteServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |
| EventServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |

## 📈 Metriche

### Code Duplication
- **BaseModel:** 2% (solo connection e verified_at)
- **Pivot:** 1% (solo connection)
- **ServiceProvider:** 15% (boilerplate auto-rilevabile)

### Complessità
- **Models:** Bassa ✅
- **Relations:** Media (giustificata per multi-tenancy)
- **ServiceProvider:** Media-Alta (giustificata per auth completa)

## 🔗 Collegamenti

- [Base Classes Hierarchy](domain-13.md#base-classes-hierarchy-0b4eaf015d)
- [Base Classes Corrections](./fixes/base-classes-corrections-.md.md)
- [Architecture](./core/architecture.md)
- [DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)

---

**Conclusione:** Modulo User ha architettura solida, DRY eccellente, e complessità giustificata.


---

## dry-kiss-analysis-

*Consolidated from: `dry-kiss-analysis-.md`*

title: "DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis- dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025
**Modulo:** User
**DRY Score:** ✅ 95%
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza

#### 1. **BaseModel Ottimizzato**
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';  // SOLO questa proprietà!

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',  // Domain-specific
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 98%

#### 2. **BasePivot Perfetto**
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user';  // SOLO questa!
}
```

**Righe:** 7
**DRY Level:** ✅ 99%

#### 3. **BaseMorphPivot Pulito**
```php
abstract class BaseMorphPivot extends \Modules\Xot\Models\XotBaseMorphPivot
{
    use HasXotFactory;
    use Updater;
    // Configuration minimale
}
```

**DRY Level:** ✅ 95%

### ⚠️ Aree da Ottimizzare

#### 1. ServiceProvider Complesso (200+ righe)

**UserServiceProvider ha molte responsabilità:**
- Password policies configuration
- Laravel Socialite setup
- Laravel Passport setup
- Email customization
- Gate definitions
- Observer registration

**Proposta KISS:**
```php
// Suddividere in più ServiceProvider specifici:
- UserServiceProvider (core)
- AuthenticationServiceProvider (policies, socialite, passport)
- ObserverServiceProvider (observers)
```

**Raccomandazione:** 📝 Documentare bene, valutare split solo se cresce ulteriormente

#### 2. RouteServiceProvider Boilerplate

**File completo:**
```php
class RouteServiceProvider extends XotBaseRouteServiceProvider
{
    public string $name = 'User';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    protected string $moduleNamespace = 'Modules\User\Http\Controllers';
}
```

**Proposta:** Auto-detection del nome → Eliminare il file

### 🎯 Raccomandazioni

| Area | Priorità | Azione | Benefici |
|------|----------|--------|----------|
| BaseModel | ✅ Mantenere | Nessuna | Già ottimale |
| BasePivot | ✅ Mantenere | Nessuna | Già ottimale |
| ServiceProvider | 📝 Documentare | Split se cresce | Manutenibilità |
| RouteServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |
| EventServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |

## 📈 Metriche

### Code Duplication
- **BaseModel:** 2% (solo connection e verified_at)
- **Pivot:** 1% (solo connection)
- **ServiceProvider:** 15% (boilerplate auto-rilevabile)

### Complessità
- **Models:** Bassa ✅
- **Relations:** Media (giustificata per multi-tenancy)
- **ServiceProvider:** Media-Alta (giustificata per auth completa)

## 🔗 Collegamenti

- [Base Classes Hierarchy](domain-13.md#base-classes-hierarchy-0b4eaf015d)
- [Base Classes Corrections](./fixes/base-classes-corrections-.md.md)
- [Architecture](./core/architecture.md)
- [DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)
- [DRY/KISS Global](../../../docs/dry_kiss_analysis_2025-10-15.md)

---

**Conclusione:** Modulo User ha architettura solida, DRY eccellente, e complessità giustificata.
---

## dry-kiss-analysis-3

*Consolidated from: `dry-kiss-analysis.md`*

title: "DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis-3 dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025  
**Modulo:** User  
**DRY Score:** ✅ 95%  
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza

#### 1. **BaseModel Ottimizzato**
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';  // SOLO questa proprietà!
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',  // Domain-specific
        ]);
    }
}
```

**Righe:** 12  
**DRY Level:** ✅ 98%

#### 2. **BasePivot Perfetto**
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user';  // SOLO questa!
}
```

**Righe:** 7  
**DRY Level:** ✅ 99%

#### 3. **BaseMorphPivot Pulito**
```php
abstract class BaseMorphPivot extends \Modules\Xot\Models\XotBaseMorphPivot
{
    use HasXotFactory;
    use Updater;
    // Configuration minimale
}
```

**DRY Level:** ✅ 95%

### ⚠️ Aree da Ottimizzare

#### 1. ServiceProvider Complesso (200+ righe)

**UserServiceProvider ha molte responsabilità:**
- Password policies configuration
- Laravel Socialite setup
- Laravel Passport setup
- Email customization
- Gate definitions
- Observer registration

**Proposta KISS:**
```php
// Suddividere in più ServiceProvider specifici:
- UserServiceProvider (core)
- AuthenticationServiceProvider (policies, socialite, passport)
- ObserverServiceProvider (observers)
```

**Raccomandazione:** 📝 Documentare bene, valutare split solo se cresce ulteriormente

#### 2. RouteServiceProvider Boilerplate

**File completo:**
```php
class RouteServiceProvider extends XotBaseRouteServiceProvider
{
    public string $name = 'User';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    protected string $moduleNamespace = 'Modules\User\Http\Controllers';
}
```

**Proposta:** Auto-detection del nome → Eliminare il file

### 🎯 Raccomandazioni

| Area | Priorità | Azione | Benefici |
|------|----------|--------|----------|
| BaseModel | ✅ Mantenere | Nessuna | Già ottimale |
| BasePivot | ✅ Mantenere | Nessuna | Già ottimale |
| ServiceProvider | 📝 Documentare | Split se cresce | Manutenibilità |
| RouteServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |
| EventServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |

## 📈 Metriche

### Code Duplication
- **BaseModel:** 2% (solo connection e verified_at)
- **Pivot:** 1% (solo connection)
- **ServiceProvider:** 15% (boilerplate auto-rilevabile)

### Complessità
- **Models:** Bassa ✅
- **Relations:** Media (giustificata per multi-tenancy)
- **ServiceProvider:** Media-Alta (giustificata per auth completa)

## 🔗 Collegamenti

- [Base Classes Hierarchy](domain-13.md#base-classes-hierarchy-0b4eaf015d)
- [Base Classes Corrections](./fixes/base-classes-corrections-.md.md)
- [Architecture](./core/architecture.md)
- [DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)

---

**Conclusione:** Modulo User ha architettura solida, DRY eccellente, e complessità giustificata.


---

## dry-kiss-analysis-4

*Consolidated from: `dry-kiss-analysis-4.md`*

title: "dry-kiss-analysis-2025-10-15"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis-2025-10-15 deprecated"
status: deprecated
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

> Questo file è stato rinominato in [dry-kiss-analysis-4.md](dry-kiss-analysis-4.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

---

## dry-kiss-analysis-conflict-018b09

*Consolidated from: `dry-kiss-analysis-conflict-018b09.md`*

title: "DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, analysis, conflict]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis-conflict-018b09 dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025
**Modulo:** User
**DRY Score:** ✅ 95%
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza

#### 1. **BaseModel Ottimizzato**
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';  // SOLO questa proprietà!

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',  // Domain-specific
        ]);
    }
}
```

**Righe:** 12
**DRY Level:** ✅ 98%

#### 2. **BasePivot Perfetto**
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user';  // SOLO questa!
}
```

**Righe:** 7
**DRY Level:** ✅ 99%

#### 3. **BaseMorphPivot Pulito**
```php
abstract class BaseMorphPivot extends \Modules\Xot\Models\XotBaseMorphPivot
{
    use HasXotFactory;
    use Updater;
    // Configuration minimale
}
```

**DRY Level:** ✅ 95%

### ⚠️ Aree da Ottimizzare

#### 1. ServiceProvider Complesso (200+ righe)

**UserServiceProvider ha molte responsabilità:**
- Password policies configuration
- Laravel Socialite setup
- Laravel Passport setup
- Email customization
- Gate definitions
- Observer registration

**Proposta KISS:**
```php
// Suddividere in più ServiceProvider specifici:
- UserServiceProvider (core)
- AuthenticationServiceProvider (policies, socialite, passport)
- ObserverServiceProvider (observers)
```

**Raccomandazione:** 📝 Documentare bene, valutare split solo se cresce ulteriormente

#### 2. RouteServiceProvider Boilerplate

**File completo:**
```php
class RouteServiceProvider extends XotBaseRouteServiceProvider
{
    public string $name = 'User';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    protected string $moduleNamespace = 'Modules\User\Http\Controllers';
}
```

**Proposta:** Auto-detection del nome → Eliminare il file

### 🎯 Raccomandazioni

| Area | Priorità | Azione | Benefici |
|------|----------|--------|----------|
| BaseModel | ✅ Mantenere | Nessuna | Già ottimale |
| BasePivot | ✅ Mantenere | Nessuna | Già ottimale |
| ServiceProvider | 📝 Documentare | Split se cresce | Manutenibilità |
| RouteServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |
| EventServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |

## 📈 Metriche

### Code Duplication
- **BaseModel:** 2% (solo connection e verified_at)
- **Pivot:** 1% (solo connection)
- **ServiceProvider:** 15% (boilerplate auto-rilevabile)

### Complessità
- **Models:** Bassa ✅
- **Relations:** Media (giustificata per multi-tenancy)
- **ServiceProvider:** Media-Alta (giustificata per auth completa)

## 🔗 Collegamenti

- [Base Classes Hierarchy](domain-13.md#base-classes-hierarchy-0b4eaf015d)
- [Base Classes Corrections](./fixes/base-classes-corrections-.md.md)
- [Architecture](./core/architecture.md)
- [DRY/KISS Global](../../../docs/dry_kiss_analysis_2025-10-15.md)

---

**Conclusione:** Modulo User ha architettura solida, DRY eccellente, e complessità giustificata.

---

## dry-kiss-analysis-conflict

*Consolidated from: `dry-kiss-analysis-conflict.md`*

title: "🐄✨ DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, analysis, conflict]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis-conflict 🐄✨ dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# 🐄✨ DRY & KISS Analysis - Modulo User

**Data Analisi:** 2025-12-02
**Status:** 🟡 IN ATTESA DI REFACTORING

---

## 📊 Situazione Attuale

L'analisi del 2025-10-15 (vedi [dry-kiss-analysis.md](domain-05.md)) è ancora valida e i problemi evidenziati persistono.

### Punti Critici Confermati:
1.  **Numero eccessivo di Models (89)**: Necessaria suddivisione in namespace o moduli separati (OAuth, Device).
2.  **Documentazione frammentata (350+ files)**: Necessario consolidamento.

---

## 🎯 PIANO DI AZIONE AGGIORNATO

### Priorità 1: Documentation Cleanup
- [ ] Identificare e rimuovere file duplicati o obsoleti nella cartella `docs`.
- [ ] Consolidare le guide simili.

### Priorità 2: Models Refactoring
- [ ] Creare namespace `Modules\User\Models\OAuth` e spostare i modelli relativi.
- [ ] Creare namespace `Modules\User\Models\Device` e spostare i modelli relativi.
- [ ] Aggiornare i riferimenti nel codice.

### Priorità 3: Resources Optimization
- [ ] Implementare `ActionPresets` e `ColumnBuilder` nelle Resources.

---

## 📋 Note
Il modulo User è critico per l'applicazione. Ogni refactoring deve essere testato accuratamente.

---

## dry-kiss-analysis.deprecated

*Consolidated from: `dry-kiss-analysis.deprecated.md`*

title: "dry-kiss-analysis-2025-10-15.deprecated"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis-2025-10-15.deprecated deprecated"
status: deprecated
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

> Questo file è stato rinominato in [dry-kiss-analysis-.deprecated.md](dry-kiss-analysis-.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

---

## dry-kiss-analysis

*Consolidated from: `dry-kiss-analysis.md`*

title: "DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-analysis dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# DRY & KISS Analysis - Modulo User

**Data:** 15 Ottobre 2025  
**Modulo:** User  
**DRY Score:** ✅ 95%  
**KISS Score:** ✅ 92%

## 📊 Stato Attuale

### ✅ Punti di Forza

#### 1. **BaseModel Ottimizzato**
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';  // SOLO questa proprietà!
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime',  // Domain-specific
        ]);
    }
}
```

**Righe:** 12  
**DRY Level:** ✅ 98%

#### 2. **BasePivot Perfetto**
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user';  // SOLO questa!
}
```

**Righe:** 7  
**DRY Level:** ✅ 99%

#### 3. **BaseMorphPivot Pulito**
```php
abstract class BaseMorphPivot extends \Modules\Xot\Models\XotBaseMorphPivot
{
    use HasXotFactory;
    use Updater;
    // Configuration minimale
}
```

**DRY Level:** ✅ 95%

### ⚠️ Aree da Ottimizzare

#### 1. ServiceProvider Complesso (200+ righe)

**UserServiceProvider ha molte responsabilità:**
- Password policies configuration
- Laravel Socialite setup
- Laravel Passport setup
- Email customization
- Gate definitions
- Observer registration

**Proposta KISS:**
```php
// Suddividere in più ServiceProvider specifici:
- UserServiceProvider (core)
- AuthenticationServiceProvider (policies, socialite, passport)
- ObserverServiceProvider (observers)
```

**Raccomandazione:** 📝 Documentare bene, valutare split solo se cresce ulteriormente

#### 2. RouteServiceProvider Boilerplate

**File completo:**
```php
class RouteServiceProvider extends XotBaseRouteServiceProvider
{
    public string $name = 'User';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    protected string $moduleNamespace = 'Modules\User\Http\Controllers';
}
```

**Proposta:** Auto-detection del nome → Eliminare il file

### 🎯 Raccomandazioni

| Area | Priorità | Azione | Benefici |
|------|----------|--------|----------|
| BaseModel | ✅ Mantenere | Nessuna | Già ottimale |
| BasePivot | ✅ Mantenere | Nessuna | Già ottimale |
| ServiceProvider | 📝 Documentare | Split se cresce | Manutenibilità |
| RouteServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |
| EventServiceProvider | 🔄 Auto-detect | Eliminare file | DRY |

## 📈 Metriche

### Code Duplication
- **BaseModel:** 2% (solo connection e verified_at)
- **Pivot:** 1% (solo connection)
- **ServiceProvider:** 15% (boilerplate auto-rilevabile)

### Complessità
- **Models:** Bassa ✅
- **Relations:** Media (giustificata per multi-tenancy)
- **ServiceProvider:** Media-Alta (giustificata per auth completa)

## 🔗 Collegamenti

- [Base Classes Hierarchy](domain-13.md#base-classes-hierarchy-0b4eaf015d)
- [Base Classes Corrections](./fixes/base-classes-corrections-.md.md)
- [Architecture](./core/architecture.md)
- [DRY/KISS Global](../../../docs/dry_kiss_analysis_2025-10-15.md)

---

**Conclusione:** Modulo User ha architettura solida, DRY eccellente, e complessità giustificata.


---

## dry-kiss-improvements

*Consolidated from: `dry-kiss-improvements.md`*

title: "User Module - DRY + KISS Improvements"
type: concept
tags: [dry, kiss, improvements]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss-improvements user module - dry + kiss improvements"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# User Module - DRY + KISS Improvements

## Current State Analysis

### ✅ Strengths
- **XotBaseMigration**: Most migrations follow the pattern correctly
- **Documentation**: Comprehensive migration philosophy documentation
- **PHPStan Compliance**: Level 10 achieved
- **Good Practices**: Well-documented examples and patterns

### ❌ Issues Identified
- 100+ repetitive hasColumn() checks across migrations
- Some legacy migrations still use `Schema::create()`
- 10+ migrations extend `Migration` instead of `XotBaseMigration`
- Inconsistent helper method usage

## Specific Improvements Needed

### 1. Critical Migration Violations

**Files Requiring Immediate Fix**:
- `2024_03_27_000000_create_authentications_table.php`
- `2023_01_01_000008_create_tenants_table.php`
- `2014_10_12_200000_add_two_factor_columns_to_users_table.fortify`

**Pattern to Fix**:
```php
// ❌ CURRENT VIOLATION
return new class extends Migration {
    public function up(): void
    {
        Schema::create('authentications', function (Blueprint $table): void {
            // ...
        });
    }
};

// ✅ REQUIRED PATTERN
return new class extends XotBaseMigration {
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            // ...
        });

        $this->tableUpdate(function (Blueprint $table): void {
            // ...
        });
    }
};
```

### 2. Repetitive hasColumn() Patterns

**Most Common Repetitions** (100+ instances):
```php
// Repeated pattern across migrations
if (!$this->hasColumn('first_name')) {
    $table->string('first_name')->nullable();
}
if (!$this->hasColumn('last_name')) {
    $table->string('last_name')->nullable();
}
if (!$this->hasColumn('is_active')) {
    $table->boolean('is_active')->default(true);
}
if (!$this->hasColumn('lang')) {
    $table->string('lang', 3)->nullable();
}
```

### 3. User-Specific Helper Opportunities

**Common User Fields**:
- Personal names (first_name, last_name)
- Profile fields (avatar, bio)
- Authentication fields (2FA, password expiry)
- Localization (lang, timezone)
- Status fields (is_active, is_verified)

## Proposed Improvements

### 1. Create UserMigrationHelpers Trait

```php
<?php

namespace Modules\User\Database\Migrations\Traits;

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

trait UserMigrationHelpers
{
    /**
     * Safely add column with existence check
     */
    protected function safeAddColumn(Blueprint $table, string $column, callable $definition): void
    {
        if (!$this->hasColumn($column)) {
            $definition($table);
        }
    }

    /**
     * Add standard user profile fields
     */
    protected function addUserProfileColumns(Blueprint $table): void
    {
        $this->safeAddColumn($table, 'first_name', fn($t) => $t->string()->nullable());
        $this->safeAddColumn($table, 'last_name', fn($t) => $t->string()->nullable());
        $this->safeAddColumn($table, 'avatar', fn($t) => $t->string()->nullable());
        $this->safeAddColumn($table, 'bio', fn($t) => $t->text()->nullable());
    }

    /**
     * Add user authentication fields
     */
    protected function addAuthColumns(Blueprint $table): void
    {
        $this->safeAddColumn($table, 'two_factor_secret', fn($t) => $t->string()->nullable());
        $this->safeAddColumn($table, 'two_factor_recovery_codes', fn($t) => $t->text()->nullable());
        $this->safeAddColumn($table, 'two_factor_confirmed_at', fn($t) => $t->timestamp()->nullable());
        $this->safeAddColumn($table, 'password_expires_at', fn($t) => $t->timestamp()->nullable());
    }

    /**
     * Add localization fields
     */
    protected function addLocalizationColumns(Blueprint $table): void
    {
        $this->safeAddColumn($table, 'lang', fn($t) => $t->string(3)->nullable());
        $this->safeAddColumn($table, 'timezone', fn($t) => $t->string()->nullable());
    }

    /**
     * Add status fields
     */
    protected function addStatusColumns(Blueprint $table): void
    {
        $this->safeAddColumn($table, 'is_active', fn($t) => $t->boolean()->default(true));
        $this->safeAddColumn($table, 'is_verified', fn($t) => $t->boolean()->default(false));
        $this->safeAddColumn($table, 'email_verified_at', fn($t) => $t->timestamp()->nullable());
    }

    /**
     * Add UUID support with backward compatibility
     */
    protected function addUuidSupport(Blueprint $table): void
    {
        $this->safeAddColumn($table, 'uuid', fn($t) => $t->string(36)->nullable());

        // Handle existing integer IDs
        if ($this->hasColumn('id') && $this->getColumnType('id') === 'bigint') {
            $table->string('id', 36)->change();
        }
    }
}
```

### 2. Create UserBaseMigration Class

```php
<?php

namespace Modules\User\Database\Migrations;

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Database\Migrations\Traits\UserMigrationHelpers;
use Modules\Xot\Database\Migrations\XotBaseMigration;

abstract class UserBaseMigration extends XotBaseMigration
{
    use UserMigrationHelpers;

    /**
     * Standard user table structure
     */
    protected function createStandardUserTable(Blueprint $table, array $additionalColumns = []): void
    {
        $table->id();

        // Add standard user columns
        $this->addUserProfileColumns($table);
        $this->addLocalizationColumns($table);
        $this->addStatusColumns($table);

        // Add additional columns
        foreach ($additionalColumns as $column => $definition) {
            $this->safeAddColumn($table, $column, $definition);
        }

        $this->addTimestampsWithUsers($table);
    }

    /**
     * Enhanced user table with authentication
     */
    protected function createAuthUserTable(Blueprint $table, array $additionalColumns = []): void
    {
        $this->createStandardUserTable($table, array_merge([
            'email' => fn($t) => $t->string()->unique(),
            'email_verified_at' => fn($t) => $t->timestamp()->nullable(),
        ], $additionalColumns));

        $this->addAuthColumns($table);
    }
}
```

### 3. Refactored Migration Examples

**Before (Current Pattern)**:
```php
return new class extends XotBaseMigration {
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();

            if (!$this->hasColumn('first_name')) {
                $table->string('first_name')->nullable();
            }
            if (!$this->hasColumn('last_name')) {
                $table->string('last_name')->nullable();
            }
            if (!$this->hasColumn('is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!$this->hasColumn('lang')) {
                $table->string('lang', 3)->nullable();
            }

            $table->timestamps();
        });
    }
};
```

**After (Improved Pattern)**:
```php
return new class extends UserBaseMigration {
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $this->createStandardUserTable($table, [
                'name' => fn($t) => $t->string(),
                'email' => fn($t) => $t->string()->unique(),
                'email_verified_at' => fn($t) => $t->timestamp()->nullable(),
            ]);
        });

        $this->tableUpdate(function (Blueprint $table): void {
            // Additional updates if needed
            $this->updateTimestamps($table);
        });
    }
};
```

### 4. Complex Example with Multiple Feature Sets

```php
return new class extends UserBaseMigration {
    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();
            $table->string('username')->unique();

            // Basic profile
            $this->addUserProfileColumns($table);

            // Authentication
            $table->string('password');
            $this->addAuthColumns($table);

            // Localization and status
            $this->addLocalizationColumns($table);
            $this->addStatusColumns($table);

            // Additional fields
            $this->addUuidSupport($table);

            $this->addTimestampsWithUsers($table);
        });

        $this->tableUpdate(function (Blueprint $table): void {
            // Update logic
        });
    }
};
```

## Implementation Strategy

### Phase 1: Critical Fixes (Week 1)
1. Fix all `extends Migration` violations
2. Replace remaining `Schema::create()` calls
3. Create UserMigrationHelpers trait

### Phase 2: Helper Implementation (Week 2)
1. Create UserBaseMigration class
2. Refactor 5-10 complex migrations as examples
3. Test helper methods

### Phase 3: Mass Refactoring (Week 3-4)
1. Update all migrations using helpers
2. Focus on migrations with most hasColumn() repetitions
3. Ensure consistent patterns

### Phase 4: Testing & Documentation (Week 5)
1. Run comprehensive migration tests
2. Update documentation
3. Create migration templates

## Success Metrics

### Before Improvements
- 100+ hasColumn() repetitions
- 10+ extends Migration violations
- Inconsistent patterns across migrations
- Code duplication in common user fields

### After Improvements
- <10 hasColumn() repetitions total
- 0 extends Migration violations
- Consistent patterns across all migrations
- 90% reduction in code duplication

## Benefits

1. **DRY Compliance**: Massive reduction in repetitive code
2. **KISS Principle**: Simpler, more readable migrations
3. **Maintainability**: Centralized field definitions
4. **Consistency**: All migrations follow same patterns
5. **Type Safety**: Better IDE support and refactoring
6. **Laraxot Compliance**: Full adherence to project philosophy

## Migration Conversion Checklist

For each migration file:
- [ ] Extends UserBaseMigration or XotBaseMigration
- [ ] Uses $this->tableCreate()
- [ ] Uses $this->tableUpdate()
- [ ] Replaces repetitive hasColumn() with helpers
- [ ] No Schema::create() calls
- [ ] Follows consistent field naming
- [ ] Passes PHPStan level 10

## Conclusion

The User module has good documentation and mostly follows XotBaseMigration patterns but suffers from extensive code duplication in field definitions. By implementing the proposed helper traits and base class, we can achieve dramatic DRY + KISS improvements while maintaining the high quality standards already in place. The modular approach allows for easy extension and maintenance of user-related migrations.

---

## dry-kiss

*Consolidated from: `dry-kiss.md`*

title: "🐄✨ DRY & KISS Analysis - Modulo User"
type: concept
tags: [dry, kiss]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-kiss 🐄✨ dry & kiss analysis - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# 🐄✨ DRY & KISS Analysis - Modulo User

**Data Analisi:** [DATE]
**Status:** 🟡 IN ATTESA DI REFACTORING

---

## 📊 Situazione Attuale

L'analisi del [DATE] (vedi [dry-kiss-analysis.md](domain-05.md)) è ancora valida e i problemi evidenziati persistono.

### Punti Critici Confermati:
1.  **Numero eccessivo di Models (89)**: Necessaria suddivisione in namespace o moduli separati (OAuth, Device).
2.  **Documentazione frammentata (350+ files)**: Necessario consolidamento.

---

## 🎯 PIANO DI AZIONE AGGIORNATO

### Priorità 1: Documentation Cleanup
- [ ] Identificare e rimuovere file duplicati o obsoleti nella cartella `docs`.
- [ ] Consolidare le guide simili.

### Priorità 2: Models Refactoring
- [ ] Creare namespace `Modules\User\Models\OAuth` e spostare i modelli relativi.
- [ ] Creare namespace `Modules\User\Models\Device` e spostare i modelli relativi.
- [ ] Aggiornare i riferimenti nel codice.

### Priorità 3: Resources Optimization
- [ ] Implementare `ActionPresets` e `ColumnBuilder` nelle Resources.

---

## 📋 Note
Il modulo User è critico per l'applicazione. Ogni refactoring deve essere testato accuratamente.

---

## dry-violation-fix

*Consolidated from: `dry-violation-fix.md`*

title: "Correzione Violazione DRY: safeStringCast"
type: concept
tags: [dry, violation, fix]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-violation-fix correzione violazione dry: safestringcast"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Correzione Violazione DRY: safeStringCast

## Problema Identificato
La funzione `safeStringCast()` era duplicata in **15+ file** del progetto, violando gravemente il principio DRY (Don't Repeat Yourself).
## File Coinvolti
- `Modules/User/app/Filament/Widgets/PasswordExpiredWidget.php`
- `Modules/User/app/Filament/Widgets/Auth/RegisterWidget.php`
- `Modules/User/app/Filament/Widgets/Auth/ResetPasswordWidget.php`
- `Modules/User/app/Actions/User/UpdateUserAction.php`
- `Modules/TechPlanner/app/Filament/Resources/ClientResource/Pages/ListClients.php`
- `Modules/TechPlanner/app/Models/Worker.php`
- `Modules/Geo/app/Console/Commands/SushiCommand.php`
- `Modules/Geo/app/Services/GeoDataService.php`
- `Modules/Geo/app/Filament/Forms/Components/AddressesField.php`
- `Modules/Geo/database/factories/AddressFactory.php`
- `Modules/Xot/app/Actions/Collection/TransCollectionAction.php`
## Soluzione Implementata
### 1. Utilizzo dell'Action Esistente
L'Action `SafeStringCastAction` esisteva già in `Modules/Xot/app/Actions/String/SafeStringCastAction.php` ma non veniva utilizzata.
### 2. Aggiornamento dei File
Tutti i file sono stati aggiornati per utilizzare l'Action centralizzata:
```php
// ✅ CORRETTO - Dopo la correzione
use Modules\Xot\Actions\Cast\SafeStringCastAction;
$safeStringCastAction = app(SafeStringCastAction::class);
$result = $safeStringCastAction->execute($value);
// ❌ ERRATO - Prima della correzione
private function safeStringCast(mixed $value): string
{
    // Implementazione duplicata
}
```
### 3. Rimozione delle Funzioni Duplicate
Tutte le funzioni `safeStringCast()` private sono state rimosse dai file, eliminando la duplicazione.
## Regole Aggiornate
### Nuova Regola DRY
- **MAI** duplicare funzioni o logica comune
- **SEMPRE** controllare se esiste già un'Action prima di creare una nuova funzione
- **UTILIZZARE** Actions centralizzate per logica riutilizzabile
### Checklist Pre-Implementazione
1. Cercare nel modulo Xot: `Modules/Xot/app/Actions/`
2. Cercare nel modulo specifico: `Modules/{ModuleName}/app/Actions/`
3. Controllare la documentazione delle Actions
4. Se non esiste, creare Action centralizzata
## Benefici della Correzione
1. **Mantenibilità**: Un solo punto di verità per la logica di conversione
2. **Coerenza**: Comportamento uniforme in tutto il progetto
3. **Testabilità**: Testing centralizzato dell'Action
4. **Performance**: Riutilizzo dell'istanza Action tramite DI container
5. **Documentazione**: PHPDoc centralizzato e aggiornato
## Lezioni Apprese
1. **Controllo Pre-Implementazione**: Sempre verificare l'esistenza di Actions prima di creare nuove funzioni
2. **Documentazione**: Mantenere aggiornato il catalogo delle Actions disponibili
3. **Code Review**: Includere controlli DRY nelle review del codice
4. **Automazione**: Considerare tool automatici per rilevare duplicazioni
## Azioni Future
1. **Audit Completo**: Cercare altre funzioni duplicate nel progetto
2. **Documentazione**: Aggiornare il catalogo delle Actions in `Modules/Xot/docs/actions.md`
2. **Documentazione**: Aggiornare il catalogo delle Actions in `Modules/Xot/project_docs/actions.md`
3. **Tooling**: Implementare controlli automatici per violazioni DRY
4. **Training**: Formare il team sulle nuove regole DRY
## Collegamenti
- [Regola DRY Aggiornata](../.cursor/rules/dry-actions-rules.md)
- [SafeStringCastAction](../../Xot/app/Actions/String/SafeStringCastAction.php)
- [Documentazione Actions](../../xot/docs/actions.md)
- [Documentazione Actions](../../xot/project_docs/actions.md)
*Data correzione: 2025-01-06*
*Stato: ✅ Completato*

---

## dry-violation

*Consolidated from: `dry-violation.md`*

title: "Correzione Violazione DRY: safeStringCast"
type: concept
tags: [dry, violation]
created: 2026-07-14
updated: 2026-07-14
qmd: "dry-violation correzione violazione dry: safestringcast"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Correzione Violazione DRY: safeStringCast

## Problema Identificato
La funzione `safeStringCast()` era duplicata in **15+ file** del progetto, violando gravemente il principio DRY (Don't Repeat Yourself).
## File Coinvolti
- `Modules/User/app/Filament/Widgets/PasswordExpiredWidget.php`
- `Modules/User/app/Filament/Widgets/Auth/RegisterWidget.php`
- `Modules/User/app/Filament/Widgets/Auth/ResetPasswordWidget.php`
- `Modules/User/app/Actions/User/UpdateUserAction.php`
- `Modules/TechPlanner/app/Filament/Resources/ClientResource/Pages/ListClients.php`
- `Modules/TechPlanner/app/Models/Worker.php`
- `Modules/Geo/app/Console/Commands/SushiCommand.php`
- `Modules/Geo/app/Services/GeoDataService.php`
- `Modules/Geo/app/Filament/Forms/Components/AddressesField.php`
- `Modules/Geo/database/factories/AddressFactory.php`
- `Modules/Xot/app/Actions/Collection/TransCollectionAction.php`
## Soluzione Implementata
### 1. Utilizzo dell'Action Esistente
L'Action `SafeStringCastAction` esisteva già in `Modules/Xot/app/Actions/String/SafeStringCastAction.php` ma non veniva utilizzata.
### 2. Aggiornamento dei File
Tutti i file sono stati aggiornati per utilizzare l'Action centralizzata:
```php
// ✅ CORRETTO - Dopo la correzione
use Modules\Xot\Actions\Cast\SafeStringCastAction;
$safeStringCastAction = app(SafeStringCastAction::class);
$result = $safeStringCastAction->execute($value);
// ❌ ERRATO - Prima della correzione
private function safeStringCast(mixed $value): string
{
    // Implementazione duplicata
}
```
### 3. Rimozione delle Funzioni Duplicate
Tutte le funzioni `safeStringCast()` private sono state rimosse dai file, eliminando la duplicazione.
## Regole Aggiornate
### Nuova Regola DRY
- **MAI** duplicare funzioni o logica comune
- **SEMPRE** controllare se esiste già un'Action prima di creare una nuova funzione
- **UTILIZZARE** Actions centralizzate per logica riutilizzabile
### Checklist Pre-Implementazione
1. Cercare nel modulo Xot: `Modules/Xot/app/Actions/`
2. Cercare nel modulo specifico: `Modules/{ModuleName}/app/Actions/`
3. Controllare la documentazione delle Actions
4. Se non esiste, creare Action centralizzata
## Benefici della Correzione
1. **Mantenibilità**: Un solo punto di verità per la logica di conversione
2. **Coerenza**: Comportamento uniforme in tutto il progetto
3. **Testabilità**: Testing centralizzato dell'Action
4. **Performance**: Riutilizzo dell'istanza Action tramite DI container
5. **Documentazione**: PHPDoc centralizzato e aggiornato
## Lezioni Apprese
1. **Controllo Pre-Implementazione**: Sempre verificare l'esistenza di Actions prima di creare nuove funzioni
2. **Documentazione**: Mantenere aggiornato il catalogo delle Actions disponibili
3. **Code Review**: Includere controlli DRY nelle review del codice
4. **Automazione**: Considerare tool automatici per rilevare duplicazioni
## Azioni Future
1. **Audit Completo**: Cercare altre funzioni duplicate nel progetto
2. **Documentazione**: Aggiornare il catalogo delle Actions in `Modules/Xot/docs/actions.md`
2. **Documentazione**: Aggiornare il catalogo delle Actions in `Modules/Xot/project_docs/actions.md`
3. **Tooling**: Implementare controlli automatici per violazioni DRY
4. **Training**: Formare il team sulle nuove regole DRY
## Collegamenti
- [Regola DRY Aggiornata](../.cursor/rules/dry-actions-rules.md)
- [SafeStringCastAction](../../Xot/app/Actions/String/SafeStringCastAction.php)
- [Documentazione Actions](../../xot/docs/actions.md)
- [Documentazione Actions](../../xot/project_docs/actions.md)
*Data correzione: [DATE]*
*Stato: ✅ Completato*

---

**Consolidated by:** Phase 2f intelligent merging
**Date:** 2026-08-04


---

## Fonte: `docs/wiki/integrations/git-consolidated.md`

---
title: "git — Consolidated Documentation"
module: user
type: integration
tags: [integrations, modules, user]
created: 2026-08-24
updated: 2026-12-02
qmd: "user git consolidated conflitti merge reset path our version resolution"
---

# git — Consolidated Documentation

Consolidated from **10** individual files (copie della cronaca conflitti rimosse, vedi story User 0175).

## Table of Contents

- [---](#git-conflict-resolution)
- [---](#git-conflicts-models-phpdoc)
- [---](#git-conflicts-resolution-summary)
- [---](#git-conflicts-resolution)
- [---](#git-path-does-not-have-our-version-fix)
- [---](#git-reset)
- [---](#git-resolution)
- [git_conflict_resolution - User](#git_conflict_resolution)
- [---](#gits-resolution-06cb77)
- [---](#gits-resolution)

---

## git-conflict-resolution

*Consolidated from: `git-conflict-resolution.md`*

title: "Gestione Avanzata dei Conflitti Git"
type: concept
tags: [git, conflict, resolution]
created: 2026-07-14
updated: 2026-07-14
qmd: "git-conflict-resolution gestione avanzata dei conflitti git"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Gestione Avanzata dei Conflitti Git

## Approccio Sicuro alla Risoluzione dei Conflitti

### 1. Strategie di Prevenzione

```bash

# Pre-commit hook per verificare conflitti potenziali
git diff --check

# Aggiornamento regolare del branch
git fetch origin
git rebase origin/main

# Verifica dello stato prima del merge
git status
git diff origin/main...HEAD
```

### 2. Risoluzione Intelligente

#### Metodo 1: Merge con Strategy
```bash

# Usa strategie di merge avanzate
git merge -X ours feature_branch    # Preferisci il branch corrente
git merge -X theirs feature_branch  # Preferisci il branch remoto
```

#### Metodo 2: Rebase Interattivo
```bash

# Riorganizza i commit per evitare conflitti
git rebase -i origin/main

# Opzioni disponibili:

# pick   - mantieni il commit

# edit   - modifica il commit

# pick   - mantieni il commit

# edit   - modifica il commit

# squash - unisci con il commit precedente
```

#### Metodo 3: Stash e Apply
```bash

# Salva le modifiche locali
git stash save "modifiche_importanti"

# Aggiorna il branch
git pull --rebase origin main

# Riapplica le modifiche
git stash pop
```

### 3. Strumenti di Merge

1. **Git Mergetool**
```bash

# Configura il tool preferito
git config --global merge.tool vscode

# Usa il mergetool
git mergetool
```

2. **Visual Studio Code**
```json
// settings.json
{
  "merge-conflict.autoNavigateNextConflict.enabled": true,
  "merge-conflict.codeLens.enabled": true
}
```

3. **PhpStorm**
```bash

# Usa il merge tool integrato
Tools -> Git -> Resolve Conflicts
```

### 4. Script di Automazione

```bash
#!/bin/bash

resolve_conflicts() {
    local branch=$1
    local strategy=${2:-"ours"}
    
    # Backup del branch corrente
    git branch "backup/$(date +%Y%m%d_%H%M%S)"
    
    # Merge con strategia specificata
    if [[ "$strategy" == "ours" ]]; then
        git merge -X ours "$branch"
    else
        git merge -X theirs "$branch"
    fi
    
    # Verifica risultato
    if git status | grep -q "conflict"; then
        echo "Risoluzione automatica fallita, necessario intervento manuale"
        return 1
    fi
    
    return 0
}

safe_merge() {
    local branch=$1
    
    # Verifica stato working directory
    if ! git diff-index --quiet HEAD --; then
        echo "Working directory non pulita. Commit o stash le modifiche."
        return 1
    fi
    
    # Backup
    git branch "backup/$(date +%Y%m%d_%H%M%S)"
    
    # Merge
    if ! git merge "$branch"; then
        echo "Conflitto rilevato, ripristino stato precedente"
        git merge --abort
        return 1
    fi
    
    return 0
}
```

### 5. Best Practices

1. **Prima del Merge**
   - Backup del branch corrente
   - Verifica dello stato Git
   - Pull delle ultime modifiche

2. **Durante il Merge**
   - Usa strumenti visuali
   - Verifica file per file
   - Mantieni la logica di business

3. **Dopo il Merge**
   - Test completi
   - Code review
   - Verifica funzionalità

### 6. Comandi Utili

```bash

# Verifica branch e modifiche
git branch -vv
git status -s

# Diff intelligente
git diff --word-diff
git diff --color-words

# Log grafico
git log --graph --oneline --all
```

### 7. Configurazione Git

```bash

# Configurazione globale
git config --global merge.conflictstyle diff3
git config --global merge.tool vscode
git config --global mergetool.keepBackup false

# Alias utili
git config --global alias.conflicts 'diff --name-only --diff-filter=U'
git config --global alias.ours '!f() { git checkout --ours "$@" && git add "$@"; }; f'
git config --global alias.theirs '!f() { git checkout --theirs "$@" && git add "$@"; }; f'
```

### 8. Prevenzione

1. **Organizzazione del Codice**
   - Moduli indipendenti
   - Interfacce chiare
   - Dependency injection

2. **Workflow Git**
   - Feature branch
   - Pull request
   - Code review

3. **Comunicazione**
   - Documentazione aggiornata
   - Standup meeting
   - Pair programming

### Note Importanti

1. Mai usare force push su branch condivisi
2. Mantenere commit atomici e descrittivi
3. Usare tag per le release
4. Documentare le decisioni di merge
5. Testare dopo ogni risoluzione 

---

## git-conflicts-models-phpdoc

*Consolidated from: `git-conflicts-models-phpdoc.md`*

title: "Risoluzione conflitti Git: PHPDoc modelli User"
type: concept
tags: [git, conflicts, models, phpdoc]
created: 2026-07-14
updated: 2026-07-14
qmd: "git-conflicts-models-phpdoc risoluzione conflitti git: phpdoc modelli user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Risoluzione conflitti Git: PHPDoc modelli User

## Contesto

Conflitti Git nei blocchi PHPDoc di 25+ modelli del modulo User, causati da merge tra branch con IdeHelper/PHPDoc aggiornati.

## File risolti

- Authentication, TeamPermission, Extra, DeviceUser, PasswordReset, Notification
- ProfileTeam, Role, SsoProvider, OauthClient, ModelRole, PersonalAccessToken
- OauthAccessToken, TenantUser, ModelHasRole, ModelHasPermission, TeamInvitation
- SocialiteUser, DeviceProfile, Feature, TeamUser, PermissionUser, Permission
- Passport/Client, Membership, OauthPersonalAccessClient, Tenant, OauthToken
- Geo: County
- _ide_helper_models.php

## Criteri di risoluzione

1. **ProfileContract vs Meetup\Profile**: mantenuto `ProfileContract` (modulo User generico, non dipende da Meetup)
2. **Formattazione**: preferita versione compatta (da38c10) senza righe vuote ridondanti
3. **property-read**: usato dove appropriato per proprietà di sola lettura (Passport Client)
4. **Factory**: mantenuto riferimento a factory del modulo User

## Riferimenti

- [git-conflicts-resolution](domain-05.md)
- [rules-index](rules-index.md)

---

## git-conflicts-resolution

Le 12 copie della cronaca "Risoluzione Conflitti Git - Modulo User (2025-01-27)" consolidate qui sono state rimosse: la pagina canonica è [git-conflicts-resolution.md](domain-05.md), la cronaca è in git.

---

## git-conflicts-resolution-summary

*Consolidated from: `git-conflicts-resolution-summary.md`*

title: "Risoluzione Conflitti Git - Modulo User"
type: concept
tags: [git, conflicts, resolution, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "git-conflicts-resolution-summary risoluzione conflitti git - modulo user"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Risoluzione Conflitti Git - Modulo User

## Data Risoluzione
4 Agosto 2025 - 11:23:36

## File Risolti

### File di Traduzione (10+ file)
- `lang/it/user.php` - Traduzioni utente complete
- `lang/it/role.php` - Traduzioni ruoli e permessi
- `lang/it/permission.php` - Traduzioni permessi
- `lang/it/profile.php` - Traduzioni profilo utente
- `lang/it/team.php` - Traduzioni team e gruppi
- `lang/it/tenant.php` - Traduzioni multi-tenancy
- `lang/it/device.php` - Traduzioni dispositivi
- `lang/it/feature.php` - Traduzioni funzionalità
- `lang/it/social_provider.php` - Traduzioni provider social
- `lang/it/login.php` - Traduzioni autenticazione
- `lang/en/login.php` - Traduzioni inglesi

### Modelli PHP
- `app/Models/BaseUser.php` - Modello base utente
- `app/Models/Traits/HasTeams.php` - Trait per gestione team

### Risorse Filament
- `app/Filament/Widgets/RegistrationWidget.php` - Widget registrazione
- `app/Filament/Resources/UserResource/Pages/BaseEditUser.php` - Pagina modifica
- `app/Filament/Resources/UserResource/Pages/BaseListUsers.php` - Pagina lista

### Views Blade
- `resources/views/pages/profile/edit.blade.php` - Modifica profilo
- `resources/views/pages/genesis/power-ups.blade.php` - Power-ups

### Documentazione
- `docs/README.md` - Documentazione principale
- `docs/baseuser.md` - Documentazione BaseUser
- `docs/registration-widget.md` - Widget registrazione
- `docs/phpstan-fixes.md` - Fix PHPStan
- `docs/filament/widgets/registration-widget.md` - Widget Filament

## Modifiche Applicate

### Traduzioni Complete
Tutti i file di traduzione ora utilizzano la struttura espansa:
```php
'fields' => [
    'campo' => [
        'label' => 'Etichetta',
        'placeholder' => 'Placeholder',
        'help' => 'Testo di aiuto'
    ]
]
```

### BaseUser Model
Il modello BaseUser è stato aggiornato con:
- PHPDoc completi per tutte le proprietà
- Tipizzazione rigorosa dei metodi
- Conformità PHPStan livello 9+

### HasTeams Trait
Il trait per la gestione team include:
- Relazioni tipizzate correttamente
- Metodi con return type espliciti
- Documentazione completa

### Widget Filament
Il RegistrationWidget è stato ottimizzato per:
- Estensione corretta delle classi base
- Utilizzo delle traduzioni invece di label hardcoded
- Conformità alle best practices Filament

## Conformità Standards

Tutti i file risolti rispettano:
- ✅ Struttura espansa per traduzioni
- ✅ Tipizzazione rigorosa PHP
- ✅ PHPDoc completi
- ✅ Naming convention corrette
- ✅ Principi DRY e KISS

## Impatto Architetturale

### Multi-Tenancy
Le traduzioni tenant supportano:
- Gestione domini multipli
- Configurazioni per tenant
- Isolamento dati

### Autenticazione
Sistema di login aggiornato con:
- Supporto provider social
- Gestione dispositivi
- Profili utente completi

### Team Management
Funzionalità team includono:
- Creazione e gestione team
- Assegnazione ruoli
- Permessi granulari

## Collegamenti

- [Documentazione Root User](../../../../docs/project/modules/user.md)
- [BaseUser Documentation](./baseuser.md)
- [Registration Widget](./registration-widget.md)
- [PHPStan Fixes](testing-quality-01.md)

---
*Aggiornato automaticamente dopo risoluzione conflitti Git*

---

## git-path-does-not-have-our-version-fix

*Consolidated from: `git-path-does-not-have-our-version-fix.md`*

title: "Fix: path does not have our version (rebase/merge)"
type: concept
tags: [git, path, does, not]
created: 2026-07-14
updated: 2026-07-14
qmd: "git-path-does-not-have-our-version-fix fix: path does not have our version (rebase/merge)"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Fix: path does not have our version (rebase/merge)

## Stato: ✅ RISOLTO

I file sono stati aggiunti correttamente nel commit `43418fb`:
- `OauthAccessTokenResource.php`
- `Pages/CreateOauthAccessToken.php`
- `Pages/EditOauthAccessToken.php`
- `Pages/ListOauthAccessTokens.php`
- `Pages/ViewOauthAccessToken.php`

## Errore (storico)

```
error: path 'app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Pages/EditOauthAccessToken.php' does not have our version
error: path 'app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Pages/ListOauthAccessTokens.php' does not have our version
error: path 'app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Pages/ViewOauthAccessToken.php' does not have our version
```

## Contesto

- **Modulo User** ha repository Git separato (`laravel/Modules/User/.git`)
- Errore durante **rebase** (o merge)
- I file risultano **"deleted by us"**: la base su cui si rebasa non li contiene

## Causa

Durante rebase:
- **Ours** (base 18e87d5): non ha questi file
- **Theirs** (commit b240be9): li aggiunge
- Git non può fare merge 3-way quando "ours" non ha il file → "path does not have our version"

## Soluzione

### 1. Verificare stato

```bash
cd laravel/Modules/User
git status
```

Se vedi `deleted by us` per i file OauthAccessToken pages.

### 2. Aggiungere i file (mantenerli)

```bash
git add app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Pages/EditOauthAccessToken.php
git add app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Pages/ListOauthAccessTokens.php
git add app/Filament/Clusters/Passport/Resources/OauthAccessTokenResource/Pages/ViewOauthAccessToken.php
```

### 3. Risolvere altri conflitti

Se c'è `both added` (es. docs/code-quality-analysis.md):

```bash
git add docs/code-quality-analysis.md
```

### 4. Continuare rebase

```bash
GIT_EDITOR="true" git rebase --continue
```

Oppure con messaggio esplicito:

```bash
git -c core.editor="echo" rebase --continue
```

## Regola

| Conflitto | Azione | Comando |
|-----------|--------|---------|
| `deleted by us` | Mantenere file (versione del commit) | `git add <file>` |
| `deleted by them` | Accettare cancellazione | `git rm <file>` |
| `both added` | Scegliere versione e add | `git add <file>` |

## Riferimenti

- [passport-pages-fix](../../../docs/FIX_REPORTS/passport-pages-fix.md)
- [oauth-access-token-removal](oauth-access-token-removal.md)

---

## git-reset

*Consolidated from: `git-reset.md`*

title: "Git Reset"
type: concept
tags: [git, reset]
created: 2026-07-14
updated: 2026-07-14
qmd: "git-reset git reset"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

#!/bin/sh
set -e
git config -f .gitmodules --get-regexp '^submodule\..*\.path$' |
    while read path_key path
    do
        url_key=$(echo $path_key | sed 's/\.path/.url/')
        url=$(git config -f .gitmodules --get "$url_key")
        echo $path
        echo $url
        
        
        
        git submodule add -f $url $path  
    done
    
---

## git-resolution

*Consolidated from: `git-resolution.md`*

title: "Gestione Avanzata dei Conflitti Git"
type: concept
tags: [git, resolution]
created: 2026-07-14
updated: 2026-07-14
qmd: "git-resolution gestione avanzata dei conflitti git"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Gestione Avanzata dei Conflitti Git

## Approccio Sicuro alla Risoluzione dei Conflitti

### 1. Strategie di Prevenzione

```bash

# Pre-commit hook per verificare conflitti potenziali
git diff --check

# Aggiornamento regolare del branch
git fetch origin
git rebase origin/main

# Verifica dello stato prima del merge
git status
git diff origin/main...HEAD
```

### 2. Risoluzione Intelligente

#### Metodo 1: Merge con Strategy
```bash

# Usa strategie di merge avanzate
git merge -X ours feature_branch    # Preferisci il branch corrente
git merge -X theirs feature_branch  # Preferisci il branch remoto
```

#### Metodo 2: Rebase Interattivo
```bash

# Riorganizza i commit per evitare conflitti
git rebase -i origin/main

# Opzioni disponibili:

# pick   - mantieni il commit

# edit   - modifica il commit

# pick   - mantieni il commit

# edit   - modifica il commit

# squash - unisci con il commit precedente
```

#### Metodo 3: Stash e Apply
```bash

# Salva le modifiche locali
git stash save "modifiche_importanti"

# Aggiorna il branch
git pull --rebase origin main

# Riapplica le modifiche
git stash pop
```

### 3. Strumenti di Merge

1. **Git Mergetool**
```bash

# Configura il tool preferito
git config --global merge.tool vscode

# Usa il mergetool
git mergetool
```

2. **Visual Studio Code**
```json
// settings.json
{
  "merge-conflict.autoNavigateNextConflict.enabled": true,
  "merge-conflict.codeLens.enabled": true
}
```

3. **PhpStorm**
```bash

# Usa il merge tool integrato
Tools -> Git -> Resolve Conflicts
```

### 4. Script di Automazione

```bash
#!/bin/bash

resolve_conflicts() {
    local branch=$1
    local strategy=${2:-"ours"}
    
    # Backup del branch corrente
    git branch "backup/$(date +%Y%m%d_%H%M%S)"
    
    # Merge con strategia specificata
    if [[ "$strategy" == "ours" ]]; then
        git merge -X ours "$branch"
    else
        git merge -X theirs "$branch"
    fi
    
    # Verifica risultato
    if git status | grep -q "conflict"; then
        echo "Risoluzione automatica fallita, necessario intervento manuale"
        return 1
    fi
    
    return 0
}

safe_merge() {
    local branch=$1
    
    # Verifica stato working directory
    if ! git diff-index --quiet HEAD --; then
        echo "Working directory non pulita. Commit o stash le modifiche."
        return 1
    fi
    
    # Backup
    git branch "backup/$(date +%Y%m%d_%H%M%S)"
    
    # Merge
    if ! git merge "$branch"; then
        echo "Conflitto rilevato, ripristino stato precedente"
        git merge --abort
        return 1
    fi
    
    return 0
}
```

### 5. Best Practices

1. **Prima del Merge**
   - Backup del branch corrente
   - Verifica dello stato Git
   - Pull delle ultime modifiche

2. **Durante il Merge**
   - Usa strumenti visuali
   - Verifica file per file
   - Mantieni la logica di business

3. **Dopo il Merge**
   - Test completi
   - Code review
   - Verifica funzionalità

### 6. Comandi Utili

```bash

# Verifica branch e modifiche
git branch -vv
git status -s

# Diff intelligente
git diff --word-diff
git diff --color-words

# Log grafico
git log --graph --oneline --all
```

### 7. Configurazione Git

```bash

# Configurazione globale
git config --global merge.conflictstyle diff3
git config --global merge.tool vscode
git config --global mergetool.keepBackup false

# Alias utili
git config --global alias.conflicts 'diff --name-only --diff-filter=U'
git config --global alias.ours '!f() { git checkout --ours "$@" && git add "$@"; }; f'
git config --global alias.theirs '!f() { git checkout --theirs "$@" && git add "$@"; }; f'
```

### 8. Prevenzione

1. **Organizzazione del Codice**
   - Moduli indipendenti
   - Interfacce chiare
   - Dependency injection

2. **Workflow Git**
   - Feature branch
   - Pull request
   - Code review

3. **Comunicazione**
   - Documentazione aggiornata
   - Standup meeting
   - Pair programming

### Note Importanti

1. Mai usare force push su branch condivisi
2. Mantenere commit atomici e descrittivi
3. Usare tag per le release
4. Documentare le decisioni di merge
5. Testare dopo ogni risoluzione 

---

## git_conflict_resolution

*Consolidated from: `git_conflict_resolution.md`*


## Overview

Documentazione per git_conflict_resolution nel modulo User.

## Dettagli

[Da completare]

## Collegamenti

- [Modulo Principale](../README.md)


---

## gits-resolution-06cb77

*Consolidated from: `gits-resolution-06cb77.md`*

title: "Risoluzione Conflitti Git - Modulo User ([DATE])"
type: concept
tags: [gits, resolution, 06cb77]
created: 2026-07-14
updated: 2026-07-14
qmd: "gits-resolution-06cb77 risoluzione conflitti git - modulo user ([date])"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Risoluzione Conflitti Git - Modulo User ([DATE])

## Data
[DATE]

## Riepilogo
Documentazione della risoluzione dei conflitti Git nel modulo User, inclusi i file modificati e le decisioni prese per migliorare la stabilità del sistema.

## Collegamenti correlati
- [Indice documentazione User](/laravel/modules/user/docs/index.md)
- [README User](/laravel/modules/user/docs/readme.md)
- [Auth Components Best Practices](/laravel/modules/user/docs/auth-components-best-practices.md)
- [Filament Widgets Structure](/laravel/modules/user/docs/widgets-structure-2.md)
- [BaseUser Documentation](/laravel/modules/user/docs/baseuser.md)
- [Indice documentazione User](/laravel/Modules/User/docs/index.md)
- [README User](/laravel/Modules/User/docs/README.md)
- [Auth Components Best Practices](/laravel/Modules/User/docs/auth-components-best-practices.md)
- [Filament Widgets Structure](/laravel/Modules/User/docs/widgets-structure-2.md)
- [BaseUser Documentation](/laravel/Modules/User/docs/baseuser.md)

## File Risolti

### 1. Modelli e Trait

#### BaseUser.php
**Percorso**: `app/Models/BaseUser.php`

**Conflitti risolti**:
- Metodo `notifications()` unificato
- Documentazione PHPDoc migliorata
- Gestione tipi generici ottimizzata

#### DeviceProfile.php
**Percorso**: `app/Models/DeviceProfile.php`

**Conflitti risolti**:
- Proprietà e metodi unificati
- Relazioni con modelli correlati
- Documentazione PHPDoc aggiornata

#### Profile.php
**Percorso**: `app/Models/Profile.php`

**Conflitti risolti**:
- Metodi di autenticazione unificati
- Gestione ruoli e permessi
- Relazioni con team e tenant

#### TeamPermission.php
**Percorso**: `app/Models/TeamPermission.php`

**Conflitti risolti**:
- Permessi team unificati
- Relazioni con modelli correlati

#### HasTeams.php
**Percorso**: `app/Models/Traits/HasTeams.php`

**Conflitti risolti**:
- Trait per gestione team unificato
- Metodi per team management
- Relazioni con modelli team

#### HasTenants.php
**Percorso**: `app/Models/Traits/HasTenants.php`

**Conflitti risolti**:
- Trait per gestione tenant unificato
- Metodi per multi-tenancy
- Relazioni con modelli tenant

#### IsProfileTrait.php
**Percorso**: `app/Models/Traits/IsProfileTrait.php`

**Conflitti risolti**:
- Trait per profili unificato
- Metodi per gestione profili
- Relazioni con modelli profilo

### 2. Widget Filament

#### RegistrationWidget.php
**Percorso**: `app/Filament/Widgets/RegistrationWidget.php`

**Conflitti risolti**:
- Widget di registrazione unificato
- Gestione form e validazione
- Integrazione con sistema auth

#### LoginWidget.php
**Percorso**: `app/Filament/Widgets/LoginWidget.php`

**Conflitti risolti**:
- Widget di login unificato
- Gestione autenticazione
- Integrazione con Filament

#### LogoutWidget.php
**Percorso**: `app/Filament/Widgets/LogoutWidget.php`

**Conflitti risolti**:
- Widget di logout unificato
- Gestione sessione
- Sicurezza logout

#### RegisterWidget.php
**Percorso**: `app/Filament/Widgets/Auth/RegisterWidget.php`

**Conflitti risolti**:
- Widget di registrazione auth unificato
- Gestione form registrazione
- Validazione dati utente

### 3. Livewire e Volt

#### Logout.php
**Percorso**: `app/Livewire/Logout.php`

**Conflitti risolti**:
- Componente Livewire logout unificato
- Gestione sessione
- Sicurezza logout

#### LogoutAction.php
**Percorso**: `app/Http/Volt/LogoutAction.php`

**Conflitti risolti**:
- Action Volt logout unificata
- Gestione autenticazione
- Sicurezza logout

#### LogoutListener.php
**Percorso**: `app/Listeners/LogoutListener.php`

**Conflitti risolti**:
- Listener logout unificato
- Gestione eventi logout
- Pulizia sessione

### 4. Service Provider

#### UserServiceProvider.php
**Percorso**: `app/Providers/UserServiceProvider.php`

**Conflitti risolti**:
- Service provider unificato
- Registrazione servizi
- Configurazione modulo

### 5. File di Traduzione

#### auth.php
**Percorso**: `lang/it/auth.php`

**Conflitti risolti**:
- Traduzioni autenticazione unificate
- Messaggi di errore
- Testi interfaccia

#### validation.php
**Percorso**: `lang/it/validation.php`

**Conflitti risolti**:
- Traduzioni validazione unificate
- Messaggi di errore
- Regole validazione

### 6. File Blade

#### login.blade.php
**Percorso**: `resources/views/filament/widgets/login.blade.php`

**Conflitti risolti**:
- Template login unificato
- Componenti UI
- Styling CSS

#### edit.blade.php
**Percorso**: `resources/views/pages/profile/edit.blade.php`

**Conflitti risolti**:
- Template modifica profilo unificato
- Form di modifica
- Validazione client-side

#### power-ups.blade.php
**Percorso**: `resources/views/pages/genesis/power-ups.blade.php`

**Conflitti risolti**:
- Template power-ups unificato
- Componenti Genesis
- Funzionalità avanzate

### 7. Seeder

#### RolesSeeder.php
**Percorso**: `database/seeders/RolesSeeder.php`

**Conflitti risolti**:
- Seeder ruoli unificato
- Creazione ruoli di default
- Gestione enum UserType

## Decisioni Tecniche

### 1. Gestione Import
- Mantenuti tutti gli import necessari
- Rimossi import duplicati
- Organizzati import per namespace

### 2. Autenticazione e Autorizzazione
- Unificata logica di autenticazione
- Migliorata gestione ruoli e permessi
- Ottimizzata sicurezza logout

### 3. Widget Filament
- Unificati widget di autenticazione
- Migliorata integrazione con Filament
- Ottimizzata gestione form

### 4. Trait e Modelli
- Unificati trait per funzionalità comuni
- Migliorata gestione relazioni
- Ottimizzata struttura modelli

### 5. Traduzioni
- Unificate traduzioni italiane
- Migliorata coerenza messaggi
- Ottimizzata gestione chiavi

## Testing

### Test da Eseguire
1. **Test Autenticazione**
   - Verificare login/logout
   - Testare registrazione utenti
   - Verificare gestione sessioni

2. **Test Widget Filament**
   - Verificare rendering widget
   - Testare interazioni utente
   - Verificare integrazione admin

3. **Test Modelli**
   - Verificare relazioni
   - Testare trait
   - Verificare permessi

4. **Test Traduzioni**
   - Verificare messaggi italiani
   - Testare validazioni
   - Verificare coerenza UI

## Note per Sviluppatori

### Best Practices
- Utilizzare sempre type hints
- Documentare metodi pubblici
- Gestire eccezioni specifiche
- Testare funzionalità critiche

### Sicurezza
- Validare sempre input utente
- Gestire correttamente sessioni
- Implementare logout sicuro
- Verificare permessi

### Performance
- Ottimizzare query database
- Utilizzare eager loading
- Implementare caching dove necessario
- Monitorare metriche performance

## Conclusioni

La risoluzione dei conflitti Git ha migliorato significativamente la stabilità e la manutenibilità del modulo User. Tutti i file sono ora coerenti e seguono le best practice del progetto.

### Prossimi Passi
1. Eseguire test completi di autenticazione
2. Verificare funzionalità critiche
3. Aggiornare documentazione correlata
4. Monitorare performance in produzione
5. Implementare test automatizzati
5. Implementare test automatizzati

## 🔥 **NUOVI CONFLITTI IDENTIFICATI - [DATE] 15:30**

### **File con Conflitti Attivi:**
1. `resources/views/pages/profile/edit.blade.php` - View profilo utente
2. `resources/views/pages/genesis/power-ups.blade.php` - View gamification
3. `app/Filament/Widgets/Auth/ResetPasswordWidget.php` - Widget reset password
4. `app/Filament/Widgets/Auth/RegisterWidget.php` - Widget registrazione
5. `app/Filament/Widgets/LogoutWidget.php` - Widget logout

### **Strategia di Risoluzione:**
- **Principio guida**: Mantenere coerenza architetturale con XotBaseWidget
- **View Blade**: Seguire convenzioni `user::` namespace per percorsi
- **Widget Auth**: Rispettare struttura directory `Auth/` per organizzazione
- **Traduzioni**: Assicurare struttura espansa completa
- **Tipizzazione**: PHPDoc rigorosi per conformità PHPStan

### **Documentazione Aggiornata:**
- [widgets-structure-2.md](./widgets-structure-user.md) - Regole per widget structure
- [widget-translation-rules.md](./widget-translation-rules.md) - Pattern traduzioni
- [path-conventions-2.md](./path-conventions-user.md) - Convenzioni percorsi
- [volt-blade-implementation-3.md](./volt-blade-implementation-3.md) - View patterns

### **Post-Risoluzione TODO:**
- [ ] Verificare funzionamento widget in contesto Filament panel
- [ ] Testare widget con direttiva @livewire nelle view Blade
- [ ] Validare traduzioni per tutti i widget
- [ ] Aggiornare esempi in documentazione
- [ ] Creare test di regressione per prevenire conflitti futuri

---

---

## gits-resolution

*Consolidated from: `gits-resolution.md`*

module: theme
topic: gits-resolution
canonical: ../../../Themes/docs/shared-components/gits-resolution-06cb77.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

See canonical documentation: ../../../Themes/docs/shared-components/gits-resolution-06cb77.md

---

**Consolidated by:** Phase 2f intelligent merging
**Date:** 2026-08-04


---

## Fonte: `docs/wiki/integrations/model-consolidated.md`

---
title: "model — Consolidated Documentation"
module: user
type: integration
tags: [integrations, modules, user]
created: 2026-08-24
updated: 2026-08-24
---

# model — Consolidated Documentation

Consolidated from **18** individual files.

## Table of Contents

- [---](#model-classification)
- [---](#model-inheritance-analysis-3)
- [---](#model-inheritance-analysis-4)
- [---](#model-inheritance-analysis-5)
- [---](#model-inheritance-analysis)
- [---](#model-inheritance-fixes-3)
- [---](#model-inheritance-fixes-4)
- [---](#model-inheritance-fixes-5)
- [---](#model-inheritance-fixes)
- [---](#model-inheritance-rules)
- [---](#model-inheritance)
- [---](#model-inheritancees)
- [Analisi Ereditarietà Modelli - Modulo User](#model_inheritance_analysis)
- [Correzioni Ereditarietà Modelli - Modulo User](#model_inheritance_fixes)
- [---](#modelli-factory-seeder-analisi)
- [Analisi Modelli, Factory e Seeder - Modulo User](#modelli_factory_seeder_analisi)
- [---](#models-analysis)
- [---](#models)

---

## model-classification

*Consolidated from: `model-classification.md`*

module: theme
topic: model-classification
canonical: ../../../Themes/docs/shared-components/model-classification-Modules.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

See canonical documentation: ../../../Themes/docs/shared-components/model-classification-Modules.md

---

## model-inheritance-analysis-3

*Consolidated from: `model-inheritance-analysis.md`*

title: "Analisi Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-analysis-3 analisi ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)

---

## model-inheritance-analysis-4

*Consolidated from: `model-inheritance-analysis.md`*

title: "Analisi Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-analysis-4 analisi ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)

---

## model-inheritance-analysis-5

*Consolidated from: `model-inheritance-analysis.md`*

title: "Analisi Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-analysis-5 analisi ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)

---

## model-inheritance-analysis

*Consolidated from: `model-inheritance-analysis.md`*

title: "Analisi Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-analysis analisi ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)

---

## model-inheritance-fixes-3

*Consolidated from: `model-inheritance-fixes.md`*

title: "Correzioni Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance, fixes]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-fixes-3 correzioni ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

**Motivazione:** Modello standard che rappresenta un'entità tenant.

---

### 2. TeamUser.php
**Prima:**
```php
class TeamUser extends Model
```

**Dopo:**
```php
class TeamUser extends BasePivot
```

**Motivazione:** Tabella pivot per la relazione many-to-many tra User e Team.

---

### 3. TeamInvitation.php
**Prima:**
```php
class TeamInvitation extends Model
```

**Dopo:**
```php
class TeamInvitation extends BaseModel
```

**Motivazione:** Modello standard per gli inviti ai team.

---

### 4. TeamPermission.php
**Prima:**
```php
class TeamPermission extends Model
```

**Dopo:**
```php
class TeamPermission extends BaseModel
```

**Motivazione:** Modello standard per i permessi dei team.

---

### 5. Authentication.php
**Prima:**
```php
class Authentication extends Model
```

**Dopo:**
```php
class Authentication extends BaseModel
```

**Motivazione:** Modello standard per il logging delle autenticazioni.

---

### 6. SsoProvider.php
**Prima:**
```php
class SsoProvider extends Model
```

**Dopo:**
```php
class SsoProvider extends BaseModel
```

**Motivazione:** Modello standard per i provider SSO.

---

### 7. OauthClient.php
**Prima:**
```php
class OauthClient extends Model
```

**Dopo:**
```php
class OauthClient extends BaseModel
```

**Motivazione:** Modello standard per i client OAuth.

---

## Modelli Già Corretti

- ✅ **ModelHasRole** → estende `BaseMorphPivot` (corretto, ha colonne morph)
- ✅ **PermissionUser** → estende `ModelHasPermission` (corretto, eredita da base corretta)

## Benefici delle Correzioni

### 1. Centralizzazione
- La proprietà `$connection = 'user'` è ora definita solo in `BaseModel`, `BasePivot` e `BaseMorphPivot`
- Non serve più ripeterla in ogni modello

### 2. Consistenza
- Tutti i modelli del modulo seguono la stessa gerarchia
- Cast e configurazioni comuni sono centralizzate

### 3. Manutenibilità
- Modifiche future alle configurazioni base si applicano automaticamente a tutti i modelli
- Riduzione della duplicazione del codice

### 4. PHPStan
- Migliore compatibilità con l'analisi statica
- Le classi base personalizzate sono riconosciute correttamente

## Gerarchia Finale

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel
            ├── Tenant
            ├── TeamInvitation
            ├── TeamPermission
            ├── Authentication
            ├── SsoProvider
            └── OauthClient

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot
            └── TeamUser

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            └── ModelHasRole
```

## Verifica

Per verificare che non ci siano più modelli che estendono direttamente `Model`:

```bash
cd /var/www/_bases/base_quaeris_fila5/laravel/Modules/User
grep -r "extends Model" app/Models/ --include="*.php" | grep -v "BaseModel\|BasePivot\|BaseMorphPivot"
```

## Test PHPStan

Dopo le modifiche, eseguire:

```bash
cd /var/www/_bases/base_quaeris_fila5/laravel/Modules/User
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Prossimi Passi

1. ✅ Verificare che tutti i modelli siano corretti
2. ⏳ Eseguire PHPStan per verificare assenza di errori
3. ⏳ Applicare lo stesso pattern agli altri moduli (Patient, Dental, ecc.)
4. ⏳ Aggiornare la documentazione dei moduli

## Collegamenti

- [Analisi Completa](integrations-03.md)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)

---

## model-inheritance-fixes-4

*Consolidated from: `model-inheritance-fixes-4.md`*

title: "Correzioni Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance, fixes]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-fixes-4 correzioni ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

**Motivazione:** Modello standard che rappresenta un'entità tenant.

---

### 2. TeamUser.php
**Prima:**
```php
class TeamUser extends Model
```

**Dopo:**
```php
class TeamUser extends BasePivot
```

**Motivazione:** Tabella pivot per la relazione many-to-many tra User e Team.

---

### 3. TeamInvitation.php
**Prima:**
```php
class TeamInvitation extends Model
```

**Dopo:**
```php
class TeamInvitation extends BaseModel
```

**Motivazione:** Modello standard per gli inviti ai team.

---

### 4. TeamPermission.php
**Prima:**
```php
class TeamPermission extends Model
```

**Dopo:**
```php
class TeamPermission extends BaseModel
```

**Motivazione:** Modello standard per i permessi dei team.

---

### 5. Authentication.php
**Prima:**
```php
class Authentication extends Model
```

**Dopo:**
```php
class Authentication extends BaseModel
```

**Motivazione:** Modello standard per il logging delle autenticazioni.

---

### 6. SsoProvider.php
**Prima:**
```php
class SsoProvider extends Model
```

**Dopo:**
```php
class SsoProvider extends BaseModel
```

**Motivazione:** Modello standard per i provider SSO.

---

### 7. OauthClient.php
**Prima:**
```php
class OauthClient extends Model
```

**Dopo:**
```php
class OauthClient extends BaseModel
```

**Motivazione:** Modello standard per i client OAuth.

---

## Modelli Già Corretti

- ✅ **ModelHasRole** → estende `BaseMorphPivot` (corretto, ha colonne morph)
- ✅ **PermissionUser** → estende `ModelHasPermission` (corretto, eredita da base corretta)

## Benefici delle Correzioni

### 1. Centralizzazione
- La proprietà `$connection = 'user'` è ora definita solo in `BaseModel`, `BasePivot` e `BaseMorphPivot`
- Non serve più ripeterla in ogni modello

### 2. Consistenza
- Tutti i modelli del modulo seguono la stessa gerarchia
- Cast e configurazioni comuni sono centralizzate

### 3. Manutenibilità
- Modifiche future alle configurazioni base si applicano automaticamente a tutti i modelli
- Riduzione della duplicazione del codice

### 4. PHPStan
- Migliore compatibilità con l'analisi statica
- Le classi base personalizzate sono riconosciute correttamente

## Gerarchia Finale

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel
            ├── Tenant
            ├── TeamInvitation
            ├── TeamPermission
            ├── Authentication
            ├── SsoProvider
            └── OauthClient

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot
            └── TeamUser

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            └── ModelHasRole
```

## Verifica

Per verificare che non ci siano più modelli che estendono direttamente `Model`:

```bash
cd /var/www/_bases/base_quaeris_fila4_mono/laravel/Modules/User
grep -r "extends Model" app/Models/ --include="*.php" | grep -v "BaseModel\|BasePivot\|BaseMorphPivot"
```

## Test PHPStan

Dopo le modifiche, eseguire:

```bash
cd /var/www/_bases/base_quaeris_fila4_mono/laravel/Modules/User
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Prossimi Passi

1. ✅ Verificare che tutti i modelli siano corretti
2. ⏳ Eseguire PHPStan per verificare assenza di errori
3. ⏳ Applicare lo stesso pattern agli altri moduli (Patient, Dental, ecc.)
4. ⏳ Aggiornare la documentazione dei moduli

## Collegamenti

- [Analisi Completa](integrations-03.md)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)

---

## model-inheritance-fixes-5

*Consolidated from: `model-inheritance-fixes-5.md`*

title: "Model Inheritance Fixes 5"
type: concept
tags: [model, inheritance, fixes]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-fixes-5 model inheritance fixes 5"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

- [Analisi Completa](integrations-03.md)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
---
module: theme
topic: model_inheritance_fixes
canonical: ../../../Themes/docs/shared-components/model-inheritance-fixes-5.md
---

See canonical documentation: ../../../Themes/docs/shared-components/model-inheritance-fixes-5.md
---

## model-inheritance-fixes

*Consolidated from: `model-inheritance-fixes.md`*

module: theme
topic: model-inheritance-fixes
canonical: ../../../Themes/docs/shared-components/model-inheritance-fixes.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

See canonical documentation: ../../../Themes/docs/shared-components/model-inheritance-fixes.md

---

## model-inheritance-rules

*Consolidated from: `model-inheritance-rules.md`*

title: "Regole di Ereditarietà dei Modelli - Modulo User"
type: rule
tags: [model, inheritance, rules]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance-rules regole di ereditarietà dei modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Regole di Ereditarietà dei Modelli - Modulo User

**Data**: 2025-10-15
**Contesto**: Refactoring per garantire la corretta gerarchia di ereditarietà dei modelli

## Regola Fondamentale

**NESSUN modello all'interno dei moduli deve estendere `Illuminate\Database\Eloquent\Model` direttamente.**

Tutti i modelli devono estendere una delle seguenti classi base:

### 1. BaseModel (per modelli standard)

I modelli Eloquent standard devono estendere `Modules\User\Models\BaseModel`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

/**
 * Tenant Model
 */
class Tenant extends BaseModel
{
    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'domain',
        'database',
        'is_active',
    ];
}
```

**Quando usare**: Modelli che rappresentano entità di business con proprie tabelle nel database.

**Esempi corretti**:
- `Tenant extends BaseModel` ✅
- `Team extends BaseModel` ✅
- `SsoProvider extends BaseModel` ✅
- `Authentication extends BaseModel` ✅

### 2. BasePivot (per tabelle pivot)

I modelli che rappresentano tabelle pivot (molti-a-molti) devono estendere `Modules\User\Models\BasePivot`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

/**
 * TeamUser Pivot Model
 */
class TeamUser extends BasePivot
{
    protected $table = 'team_user';

    protected $fillable = [
        'team_id',
        'user_id',
        'role',
    ];
}
```

**Quando usare**: Tabelle che collegano due modelli in una relazione molti-a-molti.

**Come riconoscerle**:
- Nome tabella di solito è `model1_model2` (es. `team_user`, `tenant_user`)
- Contiene almeno due foreign keys
- Può avere colonne aggiuntive (es. `role`, `permissions`)

**Esempi corretti**:
- `TeamUser extends BasePivot` ✅
- `TenantUser extends BasePivot` ✅
- `DeviceUser extends BasePivot` ✅
- `Membership extends BasePivot` ✅

### 3. BaseMorphPivot (per tabelle pivot polimorfiche)

I modelli che rappresentano relazioni polimorfiche devono estendere `Modules\User\Models\BaseMorphPivot`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

/**
 * ModelHasRole Polymorphic Pivot
 */
class ModelHasRole extends BaseMorphPivot
{
    protected $table = 'model_has_role';

    protected $fillable = [
        'id',
        'role_id',
        'model_type',
        'model_id',
        'team_id',
    ];
}
```

**Quando usare**: Tabelle pivot che collegano modelli tramite relazioni polimorfiche.

**Come riconoscerle**:
- Contengono colonne `*_type` e `*_id` (es. `model_type`, `model_id`)
- Permettono di collegare un modello a diversi tipi di modelli

**Esempi corretti**:
- `ModelHasRole extends BaseMorphPivot` ✅
- `ModelHasPermission extends BaseMorphPivot` ✅

## Gerarchia Completa

```
Illuminate\Database\Eloquent\Model
├── Modules\Xot\Models\XotBaseModel
│   └── Modules\User\Models\BaseModel
│       ├── Tenant
│       ├── Team
│       ├── SsoProvider
│       └── ... (altri modelli standard)
│
├── Illuminate\Database\Eloquent\Relations\Pivot
│   └── Modules\Xot\Models\XotBasePivot
│       └── Modules\User\Models\BasePivot
│           ├── TeamUser
│           ├── TenantUser
│           ├── DeviceUser
│           └── ... (altri pivot)
│
└── Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            ├── ModelHasRole
            ├── ModelHasPermission
            └── ... (altri morph pivot)
```

## Benefici dell'Approccio

### 1. Configurazione Centralizzata
- `BaseModel` imposta automaticamente `$connection = 'user'`
- Fornisce traits comuni: `HasXotFactory`, `RelationX`, `Updater`
- Cast standard per `created_at`, `updated_at`, `deleted_at`, ecc.

### 2. Coerenza
- Tutti i modelli del modulo seguono le stesse convenzioni
- Comportamento prevedibile e uniforme
- Facilita la manutenzione

### 3. DRY (Don't Repeat Yourself)
- Evita duplicazione di configurazioni
- Modifiche centralizzate nel BaseModel si propagano a tutti i modelli

### 4. Type Safety
- PHPStan livello 9+ compliant
- Migliore autocompletamento negli IDE

## Modifiche Effettuate (2025-10-15)

### Modelli Corretti

1. **Tenant**
   - Prima: `extends Model` ❌
   - Dopo: `extends BaseModel` ✅
   - Rimosse configurazioni duplicate (`$connection`, `HasXotFactory`)

2. **TeamUser**
   - Prima: `extends Model` ❌
   - Dopo: `extends BasePivot` ✅
   - Rimosse configurazioni duplicate (`$connection`)

3. **TenantUser**
   - Prima: `extends Model` ❌ (già in BasePivot ma importava Model)
   - Dopo: `extends BasePivot` ✅
   - Pulito imports non necessari

## Checklist per Nuovi Modelli

Prima di creare un nuovo modello, verifica:

- [ ] Il modello rappresenta un'entità di business? → Estendi `BaseModel`
- [ ] Il modello è una tabella pivot (molti-a-molti)? → Estendi `BasePivot`
- [ ] Il modello è una tabella pivot polimorfica? → Estendi `BaseMorphPivot`
- [ ] Il modello usa `Sushi` (dati in-memory)? → Può estendere `BaseModel` con trait `Sushi`
- [ ] Hai rimosso configurazioni duplicate già presenti nella base?
- [ ] Hai verificato con PHPStan livello 9+?

## Link Correlati

- [Documentazione Xot BaseModel](../../xot/docs/model-inheritance-rules.md)
- [Documentazione Geo Model Pattern](../../../../Geo/docs/models/model-inheritance-pattern.md)
- [Laravel Eloquent Documentation](https://laravel.com/docs/eloquent)

## Note Tecniche

### Perché Non Estendere Model Direttamente?

1. **Perdita di funzionalità comuni**: Traits come `Updater`, `RelationX`, `HasXotFactory`
2. **Duplicazione**: Ogni modello dovrebbe ridefinire `$connection`, cast, etc.
3. **Manutenzione**: Cambiamenti globali richiederebbero modifiche a tutti i modelli
4. **Convenzione**: L'intero monorepo segue questo pattern

### Cosa Fornisce BaseModel?

```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user';

    // Ereditato da XotBaseModel:
    // - Traits: HasXotFactory, RelationX, Updater
    // - $incrementing = true
    // - $timestamps = true
    // - $primaryKey = 'id'
    // - $keyType = 'string'
    // - Cast standard per date e audit fields
}
```

### Eccezioni Legittime

**TestSushiModel** nel modulo Tenant estende ancora `Model` direttamente perché:
- È un modello di test
- Usa il trait `Sushi` che richiede configurazioni speciali
- Non è un modello di produzione

## Validazione

Verifica che non ci siano violazioni:

```bash
# Trova modelli che estendono Model direttamente (escludendo Base*)
grep -r "extends Model$" Modules/*/app/Models/*.php | grep -v "BaseModel\|XotBase"
```

Il comando dovrebbe restituire solo:
- `XotBaseModel` (corretto, è la base di tutti)
- `XotBasePivot` (corretto, è la base dei pivot)
- `XotBaseMorphPivot` (corretto, è la base dei morph pivot)
- `TestSushiModel` (accettabile, è per test)
- `BaseModel` di ogni modulo (corretto, sono le basi modulo-specifiche)

---

*Autore: Refactoring automatico con Claude Code*

## Aggiornamento 2025-11

- `Modules\User\Models\Extra` usa ora `getConnectionName()` pubblico per forzare la connection `user` senza violare le proprietà @final ereditate.
- PHPStan L10 ✅, PHPMD ✅, PHPInsights ✅ (nessun avviso dopo refactor).
- Regola: quando serve una connection custom, override tramite metodo, mai riscrivere `$connection` nelle sottoclassi.


---

## model-inheritance

*Consolidated from: `model-inheritance.md`*

title: "Analisi Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritance]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritance analisi ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)

---

## model-inheritancees

*Consolidated from: `model-inheritancees.md`*

title: "Correzioni Ereditarietà Modelli - Modulo User"
type: concept
tags: [model, inheritancees]
created: 2026-07-14
updated: 2026-07-14
qmd: "model-inheritancees correzioni ereditarietà modelli - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

**Motivazione:** Modello standard che rappresenta un'entità tenant.

---

### 2. TeamUser.php
**Prima:**
```php
class TeamUser extends Model
```

**Dopo:**
```php
class TeamUser extends BasePivot
```

**Motivazione:** Tabella pivot per la relazione many-to-many tra User e Team.

---

### 3. TeamInvitation.php
**Prima:**
```php
class TeamInvitation extends Model
```

**Dopo:**
```php
class TeamInvitation extends BaseModel
```

**Motivazione:** Modello standard per gli inviti ai team.

---

### 4. TeamPermission.php
**Prima:**
```php
class TeamPermission extends Model
```

**Dopo:**
```php
class TeamPermission extends BaseModel
```

**Motivazione:** Modello standard per i permessi dei team.

---

### 5. Authentication.php
**Prima:**
```php
class Authentication extends Model
```

**Dopo:**
```php
class Authentication extends BaseModel
```

**Motivazione:** Modello standard per il logging delle autenticazioni.

---

### 6. SsoProvider.php
**Prima:**
```php
class SsoProvider extends Model
```

**Dopo:**
```php
class SsoProvider extends BaseModel
```

**Motivazione:** Modello standard per i provider SSO.

---

### 7. OauthClient.php
**Prima:**
```php
class OauthClient extends Model
```

**Dopo:**
```php
class OauthClient extends BaseModel
```

**Motivazione:** Modello standard per i client OAuth.

---

## Modelli Già Corretti

- ✅ **ModelHasRole** → estende `BaseMorphPivot` (corretto, ha colonne morph)
- ✅ **PermissionUser** → estende `ModelHasPermission` (corretto, eredita da base corretta)

## Benefici delle Correzioni

### 1. Centralizzazione
- La proprietà `$connection = 'user'` è ora definita solo in `BaseModel`, `BasePivot` e `BaseMorphPivot`
- Non serve più ripeterla in ogni modello

### 2. Consistenza
- Tutti i modelli del modulo seguono la stessa gerarchia
- Cast e configurazioni comuni sono centralizzate

### 3. Manutenibilità
- Modifiche future alle configurazioni base si applicano automaticamente a tutti i modelli
- Riduzione della duplicazione del codice

### 4. PHPStan
- Migliore compatibilità con l'analisi statica
- Le classi base personalizzate sono riconosciute correttamente

## Gerarchia Finale

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel
            ├── Tenant
            ├── TeamInvitation
            ├── TeamPermission
            ├── Authentication
            ├── SsoProvider
            └── OauthClient

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot
            └── TeamUser

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            └── ModelHasRole
```

## Verifica

Per verificare che non ci siano più modelli che estendono direttamente `Model`:

```bash
cd Modules/User
grep -r "extends Model" app/Models/ --include="*.php" | grep -v "BaseModel\|BasePivot\|BaseMorphPivot"
```

## Test PHPStan

Dopo le modifiche, eseguire:

```bash
cd Modules/User
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Prossimi Passi

1. ✅ Verificare che tutti i modelli siano corretti
2. ⏳ Eseguire PHPStan per verificare assenza di errori
3. ⏳ Applicare lo stesso pattern agli altri moduli (Patient, Dental, ecc.)
4. ⏳ Aggiornare la documentazione dei moduli

## Collegamenti

- [Analisi Completa](integrations-03.md)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

**Motivazione:** Modello standard che rappresenta un'entità tenant.

---

### 2. TeamUser.php
**Prima:**
```php
class TeamUser extends Model
```

**Dopo:**
```php
class TeamUser extends BasePivot
```

**Motivazione:** Tabella pivot per la relazione many-to-many tra User e Team.

---

### 3. TeamInvitation.php
**Prima:**
```php
class TeamInvitation extends Model
```

**Dopo:**
```php
class TeamInvitation extends BaseModel
```

**Motivazione:** Modello standard per gli inviti ai team.

---

### 4. TeamPermission.php
**Prima:**
```php
class TeamPermission extends Model
```

**Dopo:**
```php
class TeamPermission extends BaseModel
```

**Motivazione:** Modello standard per i permessi dei team.

---

### 5. Authentication.php
**Prima:**
```php
class Authentication extends Model
```

**Dopo:**
```php
class Authentication extends BaseModel
```

**Motivazione:** Modello standard per il logging delle autenticazioni.

---

### 6. SsoProvider.php
**Prima:**
```php
class SsoProvider extends Model
```

**Dopo:**
```php
class SsoProvider extends BaseModel
```

**Motivazione:** Modello standard per i provider SSO.

---

### 7. OauthClient.php
**Prima:**
```php
class OauthClient extends Model
```

**Dopo:**
```php
class OauthClient extends BaseModel
```

**Motivazione:** Modello standard per i client OAuth.

---

## Modelli Già Corretti

- ✅ **ModelHasRole** → estende `BaseMorphPivot` (corretto, ha colonne morph)
- ✅ **PermissionUser** → estende `ModelHasPermission` (corretto, eredita da base corretta)

## Benefici delle Correzioni

### 1. Centralizzazione
- La proprietà `$connection = 'user'` è ora definita solo in `BaseModel`, `BasePivot` e `BaseMorphPivot`
- Non serve più ripeterla in ogni modello

### 2. Consistenza
- Tutti i modelli del modulo seguono la stessa gerarchia
- Cast e configurazioni comuni sono centralizzate

### 3. Manutenibilità
- Modifiche future alle configurazioni base si applicano automaticamente a tutti i modelli
- Riduzione della duplicazione del codice

### 4. PHPStan
- Migliore compatibilità con l'analisi statica
- Le classi base personalizzate sono riconosciute correttamente

## Gerarchia Finale

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel
            ├── Tenant
            ├── TeamInvitation
            ├── TeamPermission
            ├── Authentication
            ├── SsoProvider
            └── OauthClient

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot
            └── TeamUser

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            └── ModelHasRole
```

## Verifica

Per verificare che non ci siano più modelli che estendono direttamente `Model`:

```bash
cd Modules/User
grep -r "extends Model" app/Models/ --include="*.php" | grep -v "BaseModel\|BasePivot\|BaseMorphPivot"
```

## Test PHPStan

Dopo le modifiche, eseguire:

```bash
cd Modules/User
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Prossimi Passi

1. ✅ Verificare che tutti i modelli siano corretti
2. ⏳ Eseguire PHPStan per verificare assenza di errori
3. ⏳ Applicare lo stesso pattern agli altri moduli (Patient, Dental, ecc.)
4. ⏳ Aggiornare la documentazione dei moduli

## Collegamenti

- [Analisi Completa](integrations-03.md)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
# Correzioni Ereditarietà Modelli - Modulo User

## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

**Motivazione:** Modello standard che rappresenta un'entità tenant.

---

### 2. TeamUser.php
**Prima:**
```php
class TeamUser extends Model
```

**Dopo:**
```php
class TeamUser extends BasePivot
```

**Motivazione:** Tabella pivot per la relazione many-to-many tra User e Team.

---

### 3. TeamInvitation.php
**Prima:**
```php
class TeamInvitation extends Model
```

**Dopo:**
```php
class TeamInvitation extends BaseModel
```

**Motivazione:** Modello standard per gli inviti ai team.

---

### 4. TeamPermission.php
**Prima:**
```php
class TeamPermission extends Model
```

**Dopo:**
```php
class TeamPermission extends BaseModel
```

**Motivazione:** Modello standard per i permessi dei team.

---

### 5. Authentication.php
**Prima:**
```php
class Authentication extends Model
```

**Dopo:**
```php
class Authentication extends BaseModel
```

**Motivazione:** Modello standard per il logging delle autenticazioni.

---

### 6. SsoProvider.php
**Prima:**
```php
class SsoProvider extends Model
```

**Dopo:**
```php
class SsoProvider extends BaseModel
```

**Motivazione:** Modello standard per i provider SSO.

---

### 7. OauthClient.php
**Prima:**
```php
class OauthClient extends Model
```

**Dopo:**
```php
class OauthClient extends BaseModel
```

**Motivazione:** Modello standard per i client OAuth.

---

## Modelli Già Corretti

- ✅ **ModelHasRole** → estende `BaseMorphPivot` (corretto, ha colonne morph)
- ✅ **PermissionUser** → estende `ModelHasPermission` (corretto, eredita da base corretta)

## Benefici delle Correzioni

### 1. Centralizzazione
- La proprietà `$connection = 'user'` è ora definita solo in `BaseModel`, `BasePivot` e `BaseMorphPivot`
- Non serve più ripeterla in ogni modello

### 2. Consistenza
- Tutti i modelli del modulo seguono la stessa gerarchia
- Cast e configurazioni comuni sono centralizzate

### 3. Manutenibilità
- Modifiche future alle configurazioni base si applicano automaticamente a tutti i modelli
- Riduzione della duplicazione del codice

### 4. PHPStan
- Migliore compatibilità con l'analisi statica
- Le classi base personalizzate sono riconosciute correttamente

## Gerarchia Finale

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel
            ├── Tenant
            ├── TeamInvitation
            ├── TeamPermission
            ├── Authentication
            ├── SsoProvider
            └── OauthClient

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot
            └── TeamUser

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            └── ModelHasRole
```

## Verifica

Per verificare che non ci siano più modelli che estendono direttamente `Model`:

```bash
cd Modules/User
grep -r "extends Model" app/Models/ --include="*.php" | grep -v "BaseModel\|BasePivot\|BaseMorphPivot"
```

## Test PHPStan

Dopo le modifiche, eseguire:

```bash
cd Modules/User
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Prossimi Passi

1. ✅ Verificare che tutti i modelli siano corretti
2. ⏳ Eseguire PHPStan per verificare assenza di errori
3. ⏳ Applicare lo stesso pattern agli altri moduli (Patient, Dental, ecc.)
4. ⏳ Aggiornare la documentazione dei moduli

## Collegamenti

- [Analisi Completa](integrations-03.md)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)

---

## model_inheritance_analysis

*Consolidated from: `model_inheritance_analysis.md`*


## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)

---

## model_inheritance_fixes

*Consolidated from: `model_inheritance_fixes.md`*


## Data Implementazione
15 Ottobre 2025

## Obiettivo
Correggere tutti i modelli del modulo User che estendevano direttamente `Illuminate\Database\Eloquent\Model` per farli estendere le classi base corrette del modulo.

## Modelli Corretti

### 1. Tenant.php
**Prima:**
```php
class Tenant extends Model
```

**Dopo:**
```php
class Tenant extends BaseModel
```

**Motivazione:** Modello standard che rappresenta un'entità tenant.

---

### 2. TeamUser.php
**Prima:**
```php
class TeamUser extends Model
```

**Dopo:**
```php
class TeamUser extends BasePivot
```

**Motivazione:** Tabella pivot per la relazione many-to-many tra User e Team.

---

### 3. TeamInvitation.php
**Prima:**
```php
class TeamInvitation extends Model
```

**Dopo:**
```php
class TeamInvitation extends BaseModel
```

**Motivazione:** Modello standard per gli inviti ai team.

---

### 4. TeamPermission.php
**Prima:**
```php
class TeamPermission extends Model
```

**Dopo:**
```php
class TeamPermission extends BaseModel
```

**Motivazione:** Modello standard per i permessi dei team.

---

### 5. Authentication.php
**Prima:**
```php
class Authentication extends Model
```

**Dopo:**
```php
class Authentication extends BaseModel
```

**Motivazione:** Modello standard per il logging delle autenticazioni.

---

### 6. SsoProvider.php
**Prima:**
```php
class SsoProvider extends Model
```

**Dopo:**
```php
class SsoProvider extends BaseModel
```

**Motivazione:** Modello standard per i provider SSO.

---

### 7. OauthClient.php
**Prima:**
```php
class OauthClient extends Model
```

**Dopo:**
```php
class OauthClient extends BaseModel
```

**Motivazione:** Modello standard per i client OAuth.

---

## Modelli Già Corretti

- ✅ **ModelHasRole** → estende `BaseMorphPivot` (corretto, ha colonne morph)
- ✅ **PermissionUser** → estende `ModelHasPermission` (corretto, eredita da base corretta)

## Benefici delle Correzioni

### 1. Centralizzazione
- La proprietà `$connection = 'user'` è ora definita solo in `BaseModel`, `BasePivot` e `BaseMorphPivot`
- Non serve più ripeterla in ogni modello

### 2. Consistenza
- Tutti i modelli del modulo seguono la stessa gerarchia
- Cast e configurazioni comuni sono centralizzate

### 3. Manutenibilità
- Modifiche future alle configurazioni base si applicano automaticamente a tutti i modelli
- Riduzione della duplicazione del codice

### 4. PHPStan
- Migliore compatibilità con l'analisi statica
- Le classi base personalizzate sono riconosciute correttamente

## Gerarchia Finale

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel
            ├── Tenant
            ├── TeamInvitation
            ├── TeamPermission
            ├── Authentication
            ├── SsoProvider
            └── OauthClient

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot
            └── TeamUser

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot
            └── ModelHasRole
```

## Verifica

Per verificare che non ci siano più modelli che estendono direttamente `Model`:

```bash
cd /var/www/_bases/base_quaeris_fila4_mono/laravel/Modules/User
grep -r "extends Model" app/Models/ --include="*.php" | grep -v "BaseModel\|BasePivot\|BaseMorphPivot"
```

## Test PHPStan

Dopo le modifiche, eseguire:

```bash
cd /var/www/_bases/base_quaeris_fila4_mono/laravel/Modules/User
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Prossimi Passi

1. ✅ Verificare che tutti i modelli siano corretti
2. ⏳ Eseguire PHPStan per verificare assenza di errori
3. ⏳ Applicare lo stesso pattern agli altri moduli (Patient, Dental, ecc.)
4. ⏳ Aggiornare la documentazione dei moduli

## Collegamenti

- [Analisi Completa](domain-13.md#model-inheritance-analysis-1592a7ce20)
- [Regole Qualità Codice](../../../.windsurf/rules/code-quality.md)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)

---

## modelli-factory-seeder-analisi

*Consolidated from: `modelli-factory-seeder-analisi.md`*

module: theme
topic: modelli-factory-seeder-analisi
canonical: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-Modules.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

See canonical documentation: ../../../Themes/docs/shared-components/modelli-factory-seeder-analisi-Modules.md

---

## modelli_factory_seeder_analisi

*Consolidated from: `modelli_factory_seeder_analisi.md`*


## Panoramica
Questo documento analizza tutti i modelli del modulo User verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

## Modelli Attivi e Business Logic

### Modelli Core Authentication (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **User** | ✅ UserFactory | ✅ UserSeeder | Core - Utente base del sistema |
| **Profile** | ✅ ProfileFactory | ❌ | Core - Profilo utente esteso |
| **Team** | ✅ TeamFactory | ❌ | Core - Team collaboration |
| **TeamUser** | ✅ TeamUserFactory | ❌ | Core - Relazione team-utente |
| **Tenant** | ✅ TenantFactory | ❌ | Core - Multi-tenancy |
| **TenantUser** | ✅ TenantUserFactory | ❌ | Core - Relazione tenant-utente |

### Modelli Permissions & Roles (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Permission** | ✅ PermissionFactory | ✅ PermissionsSeeder | Core - Sistema permessi |
| **Role** | ✅ RoleFactory | ✅ RolesSeeder | Core - Sistema ruoli |
| **ModelHasPermission** | ✅ ModelHasPermissionFactory | ❌ | Core - Permessi modello |
| **ModelHasRole** | ✅ ModelHasRoleFactory | ❌ | Core - Ruoli modello |
| **PermissionRole** | ✅ PermissionRoleFactory | ❌ | Core - Permessi-ruoli |
| **PermissionUser** | ✅ PermissionUserFactory | ❌ | Core - Permessi-utente |
| **RoleHasPermission** | ✅ RoleHasPermissionFactory | ❌ | Core - Ruoli-permessi |

### Modelli Authentication Logs (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Authentication** | ✅ AuthenticationFactory | ❌ | Security - Log autenticazione |
| **AuthenticationLog** | ✅ AuthenticationLogFactory | ❌ | Security - Log dettagliato auth |

### Modelli OAuth & Social (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **OauthAccessToken** | ✅ OauthAccessTokenFactory | ❌ | OAuth - Token accesso |
| **OauthAuthCode** | ✅ OauthAuthCodeFactory | ❌ | OAuth - Codici autorizzazione |
| **OauthClient** | ✅ OauthClientFactory | ❌ | OAuth - Client applicazioni |
| **OauthPersonalAccessClient** | ✅ OauthPersonalAccessClientFactory | ❌ | OAuth - Client personali |
| **OauthRefreshToken** | ✅ OauthRefreshTokenFactory | ❌ | OAuth - Token refresh |
| **SocialiteUser** | ✅ SocialiteUserFactory | ❌ | Social - Utenti social login |
| **SocialProvider** | ✅ SocialProviderFactory | ❌ | Social - Provider social |

### Modelli Utility (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **PasswordReset** | ✅ PasswordResetFactory | ❌ | Security - Reset password |
| **Notification** | ✅ NotificationFactory | ❌ | System - Notifiche utente |
| **Extra** | ✅ ExtraFactory | ❌ | System - Metadati extra |
| **Feature** | ✅ FeatureFactory | ❌ | System - Feature flags |

### Modelli Device Management (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Device** | ✅ DeviceFactory | ❌ | Security - Dispositivi utente |
| **DeviceUser** | ✅ DeviceUserFactory | ❌ | Security - Relazione device-user |
| **DeviceProfile** | ✅ DeviceProfileFactory | ❌ | Security - Profili dispositivi |

### Modelli Jetstream (Utilizzati Condizionalmente)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Membership** | ✅ MembershipFactory | ❌ | Jetstream - Membership team |
| **TeamInvitation** | ✅ TeamInvitationFactory | ❌ | Jetstream - Inviti team |
| **TeamPermission** | ✅ TeamPermissionFactory | ❌ | Jetstream - Permessi team |
| **ProfileTeam** | ✅ ProfileTeamFactory | ❌ | Jetstream - Profilo-team |

### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseUser** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseProfile** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseTeam** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseTenant** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseTeamUser** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BasePivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseUuidModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

### Modelli Trait/Behavior (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseInteractsWithExtra** | ❌ | ❌ | Trait - Non necessita factory/seeder |
| **BaseInteractsWithTenant** | ❌ | ❌ | Trait - Non necessita factory/seeder |
| **BaseIsTenant** | ❌ | ❌ | Trait - Non necessita factory/seeder |

## Modelli Non Utilizzati/Problematici

### File Jetstream Duplicati
| File | Stato | Motivazione |
|------|-------|-------------|
| **Membership.Jetstream** | ⚠️ Duplicato | File alternativo per Jetstream |
| **Team.Jetstream** | ⚠️ Duplicato | File alternativo per Jetstream |
| **TeamInvitation.Jetstream** | ⚠️ Duplicato | File alternativo per Jetstream |

### File Test/Temporanei
| File | Stato | Motivazione |
|------|-------|-------------|
| **Project.test** | 🗑️ Test File | File di test da rimuovere |

## Seeder Mancanti Necessari

### Seeder Core da Creare
1. **ProfileSeeder** - Per profili utente di base
2. **TeamSeeder** - Per team di collaborazione
3. **TenantSeeder** - Per tenant multi-tenancy
4. **AuthenticationLogSeeder** - Per log autenticazione (opzionale)

### Seeder Pivot da Creare
1. **TeamUserSeeder** - Per relazioni team-utente
2. **TenantUserSeeder** - Per relazioni tenant-utente
3. **ModelHasPermissionSeeder** - Per permessi modello
4. **ModelHasRoleSeeder** - Per ruoli modello
5. **PermissionRoleSeeder** - Per permessi-ruoli
6. **PermissionUserSeeder** - Per permessi-utente

### Seeder OAuth da Creare (Opzionali)
1. **OauthClientSeeder** - Per client OAuth predefiniti
2. **SocialProviderSeeder** - Per provider social configurati

## Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

## Raccomandazioni

### Azioni Immediate
1. **Pulizia file duplicati**: Decidere quale versione Jetstream mantenere
2. **Rimozione file test**: Eliminare Project.test
3. **Creare seeder core**: Implementare ProfileSeeder, TeamSeeder, TenantSeeder
4. **Creare seeder pivot**: Implementare i seeder per le relazioni principali

### Azioni Future
1. **Seeder OAuth**: Valutare necessità seeder per OAuth se utilizzato
2. **Consolidamento**: Unificare seeder simili dove possibile
3. **Test coverage**: Assicurare test per tutti i modelli attivi
4. **Documentazione traits**: Documentare utilizzo dei trait base

## Struttura Seeder Esistenti

### Seeder Principali
- **UserDatabaseSeeder** - Seeder principale del modulo
- **UserSeeder** - Utenti base del sistema
- **PermissionsSeeder** - Permessi di sistema
- **RolesSeeder** - Ruoli di sistema

## Note Tecniche

### Pattern Factory Utilizzati
- **GetFactoryAction**: Pattern moderno per risoluzione automatica namespace
- **OAuth Support**: Factory per completo supporto OAuth2
- **Multi-tenancy**: Factory supportano architettura multi-tenant
- **Security Features**: Factory per autenticazione e logging sicurezza

### Architettura Multi-Tenant
Il modulo User implementa multi-tenancy attraverso:
- **Tenant Model**: Gestione tenant
- **TenantUser Pivot**: Relazioni utente-tenant
- **Trait Support**: BaseInteractsWithTenant per comportamenti comuni

### Sistema Permessi
Implementazione completa sistema permessi con:
- **Role-Based Access Control (RBAC)**
- **Permission-Based Access Control (PBAC)**
- **Model-Level Permissions**
- **Team-Level Permissions** (Jetstream)

### Validazione PHPStan
Tutti i file factory devono essere validati con PHPStan livello 9:
```bash
./vendor/bin/phpstan analyze Modules/User/database/factories --level=9
```

## Collegamenti

### Documentazione Correlata
- [Authentication System](./authentication_system.md)
- [Multi-Tenant Architecture](./multi_tenant_architecture.md)
- [Permissions & Roles](./permissions_roles.md)
- [OAuth Integration](./oauth_integration.md)
- [Jetstream Integration](./jetstream_integration.md)

### Moduli Collegati
- [SaluteOra Module](../../SaluteOra/docs/modelli_factory_seeder_analisi.md)
- [Tenant Module](../../Tenant/docs/modelli_factory_seeder_analisi.md)
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f)

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 35+ modelli attivi, sistema completo authentication/authorization*

---

## models-analysis

*Consolidated from: `models-analysis.md`*

title: "Models Analysis - User Module"
type: concept
tags: [models, analysis]
created: 2026-07-14
updated: 2026-07-14
qmd: "models-analysis models analysis - user module"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# Models Analysis - User Module

## Factory e Seeder Status

### Models con Factory ✅ (33/56) - Excellent Coverage
Core business models have factories. Missing factories are mainly abstract base classes and policies.

### Models senza Factory ❌ (23/56) - Correctly Missing
- All `Base*` classes (abstract infrastructure)
- All `*Policy` classes (authorization logic) 
- `UserBasePolicy` (base authorization)
- Infrastructure models that don't need testing

## Models Business Logic Analysis

### 🟢 Core Business Models (CRITICAL)
1. **User** - Core user entity ✅
2. **Profile** - User profiles ✅
3. **Team** - User teams ✅
4. **TeamUser** - Team membership ✅
5. **Permission** - Authorization permissions ✅
6. **Role** - User roles ✅
7. **Tenant** - Multi-tenancy ✅

### 🟡 Support Models (USEFUL)
1. **Authentication** - Auth tracking ✅
2. **Device** - Device management ✅
3. **SocialProvider** - Social auth ✅
4. **Notification** - User notifications ✅
5. **OAuth*** models - API authentication ✅

### 🔴 Non-Business Models (Infrastructure)
- All `Base*` classes - Abstract foundations
- All `*Policy` classes - Authorization rules
- Internal relationship models (ModelHasPermission, etc.)

## Recommendations

### ✅ Excellent Factory Coverage
All business models have factories. Infrastructure correctly excluded.

### Model Architecture Quality
- **Clean Separation**: Business vs Infrastructure models
- **Multi-tenancy Ready**: Tenant models present
- **Team Support**: Collaborative features
- **OAuth Ready**: API authentication support
- **Social Auth**: Modern auth patterns
- **Device Tracking**: Security features

## Usage in Healthcare Application
- **Multi-tenant**: Different healthcare organizations
- **Teams**: Medical teams, departments
- **Roles**: Doctor, Patient, Admin, Staff
- **Permissions**: Fine-grained access control
- **Social Auth**: Easy patient registration

## Notes
- **Comprehensive**: Covers all user management aspects
- **Security Focused**: Authentication, authorization, devices
- **Modern Architecture**: Multi-tenancy, teams, social auth
- **Healthcare Ready**: Role-based access for medical data
---

## models

*Consolidated from: `models.md`*

module: theme
topic: models
canonical: ../../../Themes/docs/shared-components/models-analysis.md
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

See canonical documentation: ../../../Themes/docs/shared-components/models-analysis.md

---

**Consolidated by:** Phase 2f intelligent merging
**Date:** 2026-08-04


---

## Fonte: `docs/wiki/integrations/model-inheritance-analysis.md`

---
title: "Analisi Ereditarietà Modelli - Modulo User"
module: user
type: integration
tags: [integrations, modules, user]
created: 2026-08-24
updated: 2026-08-24
---

# Analisi Ereditarietà Modelli - Modulo User

## Regola Fondamentale

**Nessun modello dentro i moduli deve estendere direttamente `Illuminate\Database\Eloquent\Model`.**

Ogni modulo deve avere le proprie classi base che estendono le classi `XotBase*` del modulo Xot:

### Gerarchia Corretta

```
Illuminate\Database\Eloquent\Model
    └── Modules\Xot\Models\XotBaseModel
        └── Modules\User\Models\BaseModel (per modelli standard)

Illuminate\Database\Eloquent\Relations\Pivot
    └── Modules\Xot\Models\XotBasePivot
        └── Modules\User\Models\BasePivot (per tabelle pivot)

Illuminate\Database\Eloquent\Relations\MorphPivot
    └── Modules\Xot\Models\XotBaseMorphPivot
        └── Modules\User\Models\BaseMorphPivot (per tabelle pivot polimorfe)
```

## Motivazione

1. **Centralizzazione**: Comportamenti comuni e configurazioni specifiche del modulo
2. **Manutenibilità**: Modifiche in un solo punto invece di N modelli
3. **Coerenza**: Tutti i modelli del modulo seguono le stesse convenzioni
4. **PHPStan**: Evita errori di analisi statica con classi personalizzate

## Modelli Analizzati

### ✅ Corretti

- `ModelHasRole` → estende `BaseMorphPivot` ✓
- `PermissionUser` → estende `ModelHasPermission` (che a sua volta estende la base corretta) ✓

### ❌ Da Correggere

| Modello | Estende Attualmente | Deve Estendere | Tipo |
|---------|---------------------|----------------|------|
| `Tenant` | `Model` | `BaseModel` | Standard |
| `TeamUser` | `Model` | `BasePivot` | Pivot |
| `TeamInvitation` | `Model` | `BaseModel` | Standard |
| `TeamPermission` | `Model` | `BaseModel` | Standard |
| `Authentication` | `Model` | `BaseModel` | Standard |
| `SsoProvider` | `Model` | `BaseModel` | Standard |
| `OauthClient` | `Model` | `BaseModel` | Standard |

## Criteri di Classificazione

### BaseModel (Modelli Standard)
Modelli che rappresentano entità con tabella propria e non sono tabelle di relazione:
- `Tenant`: Entità tenant
- `TeamInvitation`: Inviti ai team
- `TeamPermission`: Permessi team
- `Authentication`: Log autenticazioni
- `SsoProvider`: Provider SSO
- `OauthClient`: Client OAuth

### BasePivot (Tabelle Pivot)
Tabelle di relazione many-to-many semplici:
- `TeamUser`: Relazione User ↔ Team (ha `team_id`, `user_id`, `role`)

### BaseMorphPivot (Tabelle Pivot Polimorfe)
Tabelle di relazione con colonne `*_type` e `*_id`:
- `ModelHasRole`: Ha `model_type` e `model_id` ✓ (già corretto)

## Benefici delle Classi Base

### BaseModel
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'user'; // ✓ Automatico per tutti
    
    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'verified_at' => 'datetime', // ✓ Cast specifici del modulo
        ]);
    }
}
```

### BasePivot
```php
abstract class BasePivot extends XotBasePivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i pivot
}
```

### BaseMorphPivot
```php
abstract class BaseMorphPivot extends XotBaseMorphPivot
{
    protected $connection = 'user'; // ✓ Automatico per tutti i morph pivot
    
    // ✓ Trait e configurazioni comuni
}
```

## Implementazione

### 1. Correzione Modelli Standard

```php
// Prima
class Tenant extends Model { ... }

// Dopo
class Tenant extends BaseModel { ... }
```

### 2. Correzione Pivot

```php
// Prima
class TeamUser extends Model { ... }

// Dopo
class TeamUser extends BasePivot { ... }
```

### 3. Rimozione Duplicazioni

Dopo l'estensione corretta, rimuovere:
- `protected $connection = 'user';` (già in BaseModel/BasePivot/BaseMorphPivot)
- Trait già presenti nelle classi base
- Cast già definiti nelle classi base

## Verifica PHPStan

Dopo le modifiche, eseguire:

```bash
./vendor/bin/phpstan analyse --memory-limit=2G
```

## Collegamenti

- [Regole Qualità Codice](domain-14.md#code-quality-ff51408f0b)
- [BaseModel](../../../app/Models/BaseModel.php)
- [BasePivot](../../../app/Models/BasePivot.php)
- [BaseMorphPivot](../../../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../../../Xot/app/Models/XotBaseMorphPivot.php)


---

## Fonte: `docs/wiki/integrations/readme.md`

---
title: "User Module - Authentication & Authorization"
type: concept
tags: [readme]
created: 2026-07-14
updated: 2026-07-14
qmd: "readme user module - authentication & authorization"
issues: ["https://github.com/provtv/<nome repository>/issues/124"]
discussions: ["https://github.com/provtv/<nome repository>/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

# User Module - Authentication & Authorization

**Last Update**: 2025-12-05
**Status**: ✅ Production Ready
**PHPStan Level**: 10
**Maintainers**: Laraxot Team

---

## 📋 Table of Contents

- [Business Overview](#-business-overview)
- [Architecture](#-architecture)
- [Core Components](#-core-components)
- [Quick Start](#-quick-start)
- [Development Guide](#-development-guide)
- [Security](#-security)
- [API & Integration](#-api--integration)
- [Testing](#-testing)
- [Documentation Index](#-documentation-index)

---

## 🏆 PHPStan Level 10 Compliance

**Status**: ✅ **0 Errori** (10 → 0)
**Data Achievement**: Dicembre 15, 2025
**Approccio**: Fix, Don't Ignore

### Metriche Achievement
- **Errori Iniziali**: 10
- **Errori Finali**: 0
- **File Modificati**: 1
- **Pattern Applicati**: Collection covariance fix

### Scoperta Tecnica: Collection Covariance

**Problema**: PHPStan strict covariance checking per Collection generics
**File**: IsProfileTrait.php - metodo `getMobileDeviceTokens()`

#### Fix Applicato
```php
// PRIMA
/**
 * @return Collection<int|string, string>
 */
public function getMobileDeviceTokens(): Collection
{
    $tokens = $this->mobileDeviceUsers()
        ->pluck('token')
        ->filter(static fn (mixed $value): bool => is_string($value) && '' !== $value)
        ->map(static fn (mixed $value): string => (string) $value);
    /* @var Collection<int|string, string> $tokens */
    return $tokens;
}

// DOPO
/**
 * @return Collection<int|string, non-empty-string>
 */
public function getMobileDeviceTokens(): Collection
{
    $tokens = $this->mobileDeviceUsers()
        ->pluck('token')
        ->filter(static fn (mixed $value): bool => is_string($value) && '' !== $value)
        ->map(static fn (mixed $value): string => (string) $value);
    /** @var Collection<int|string, non-empty-string> $tokens */
    return $tokens;
}
```

### Spiegazione Tecnica

**Root Cause**: Dopo `filter()` che rimuove stringhe vuote, PHPStan inferisce `non-empty-string`

**Covarianza**: `Collection<T>` è covariante in `T`, quindi:
- `Collection<int|string, non-empty-string>` **NON È** `Collection<int|string, string>`
- Ritornare `non-empty-string` quando dichiarato `string` viola covarianza

**Soluzione**: Allineare il return type PHPDoc al tipo inferito dopo il filter

### Lessons Learned
1. **Collection Generics**: PHPStan traccia precisamente i tipi attraverso operazioni Collection
2. **Covariance Matters**: Tipi dichiarati devono matchare esattamente i tipi inferiti
3. **Filter Narrows Types**: `filter()` che rimuove valori falsy produce `non-empty-string`
4. **PHPDoc Precision**: Usare `non-empty-string` quando appropriato, non solo `string`

### Documentazione Correlata
- [PHPStan Level 10 Success](../../../docs/phpstan-level-10-success.md) - Achievement generale progetto
- [Xot PHPStan Patterns](../../Xot/docs/phpstan-patterns-dec-2025.md) - Pattern comuni

---

## 🎯 Business Overview

### Purpose
The **User Module** provides comprehensive user management, authentication, and authorization infrastructure for the Laraxot PTVX ecosystem. It implements:
- **Multi-Authentication**: Support for multiple authentication methods (credentials, OAuth, SSO)
- **Role-Based Access Control**: Advanced permission system using Spatie Laravel Permission
- **Multi-Tenancy**: Complete tenant isolation and management
- **Team Collaboration**: Team-based user organization
- **Profile Management**: Flexible user profile system
- **Security Auditing**: Authentication logging and security monitoring

### Key Features
- **Flexible User Model**: BaseUser with Single Table Inheritance (STI) support
- **Advanced Permissions**: Granular role and permission management
- **OAuth Integration**: Social login (Google, Facebook, GitHub, etc.)
- **SSO Support**: Single Sign-On provider integration
- **Device Management**: Track and manage user devices
- **Authentication Logging**: Complete audit trail of login attempts
- **Password Security**: Advanced password policies and reset flows
- **Multi-Tenancy**: Tenant isolation with user-tenant associations

### Target Users
- **System Administrators**: Manage users, roles, and permissions
- **Application Users**: End users accessing the application
- **Team Managers**: Manage team members and collaborations
- **Tenant Administrators**: Manage tenant-specific users and settings
- **Security Officers**: Monitor authentication and security events

---

## 🏗️ Architecture

### Module Dependencies

```
User Module
├── Xot Module (Foundation) - REQUIRED
│   ├── XotBaseModel (Model foundation)
│   ├── XotBaseResource (Filament resources)
│   └── Core patterns and traits
├── Activity Module (Recommended)
│   └── User activity tracking
├── Lang Module (Recommended)
│   └── Translation and localization
└── Tenant Module (Optional)
    └── Enhanced multi-tenancy features
```

### Technology Stack
- **Laravel**: 12.x
- **Filament**: 4.x (for admin UI)
- **Spatie Laravel Permission**: 6.x
- **Laravel Sanctum**: API authentication
- **Laravel Socialite**: OAuth providers
- **PHP**: 8.3+
- **PHPStan**: Level 10

### Directory Structure

```
User/
├── app/
│   ├── Actions/              # Business actions
│   │   ├── Auth/             # Authentication actions
│   │   ├── User/             # User management actions
│   │   └── Team/             # Team management actions
│   ├── Events/               # Domain events
│   │   ├── UserCreated.php
│   │   ├── UserLoggedIn.php
│   │   └── PermissionGranted.php
│   ├── Filament/             # Filament resources
│   │   ├── Resources/        # User, Role, Team, Tenant resources
│   │   ├── Pages/            # Custom pages (EditProfile, etc.)
│   │   └── Widgets/          # User stats, security alerts
│   ├── Models/               # Eloquent models
│   │   ├── User.php          # Main user model
│   │   ├── BaseUser.php      # Base user class
│   │   ├── Profile.php       # User profile
│   │   ├── Role.php          # User roles
│   │   ├── Permission.php    # Permissions
│   │   ├── Team.php          # Teams
│   │   ├── Tenant.php        # Tenants
│   │   ├── Device.php        # User devices
│   │   └── AuthenticationLog.php  # Login audit
│   ├── Policies/             # Authorization policies
│   ├── Providers/            # Service providers
│   └── Services/             # Business logic services
│       ├── AuthService.php
│       ├── PermissionService.php
│       └── TenantService.php
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── docs/                     # Documentation
└── tests/                    # Tests
    ├── Feature/              # Feature tests
    └── Unit/                 # Unit tests
```

---

## 🔧 Core Components

### Models

#### User / BaseUser
**Purpose**: Core user model with authentication and authorization

**Key Features**:
- Single Table Inheritance (STI) support for different user types
- Integration with Spatie Laravel Permission
- Multi-tenancy support
- Team membership
- Device tracking
- OAuth connections

**Relationships**:
```php
// Core relationships
- hasOne(Profile::class)
- belongsToMany(Team::class)
- belongsToMany(Tenant::class)
- belongsToMany(Role::class)
- hasMany(Permission::class)
- hasMany(Device::class)
- hasMany(AuthenticationLog::class)
- hasMany(SocialProvider::class)
```

**Key Methods**:
```php
// Authorization
$user->hasRole('admin');
$user->can('edit-posts');
$user->givePermissionTo('edit-posts');

// Teams
$user->teams;
$user->currentTeam;
$user->switchTeam($team);

// Tenants
$user->tenant;
$user->switchTenant($tenant);

// Devices
$user->devices;
$user->revokeDevice($deviceId);
```

#### Profile / BaseProfile
**Purpose**: Extended user information and preferences

**Key Features**:
- Flexible schema using schemaless attributes
- Avatar management
- Preferences storage
- Localization settings

**Relationships**:
```php
- belongsTo(User::class)
- belongsToMany(Team::class)
```

#### Role
**Purpose**: User role definition with permissions

**Key Features**:
- Hierarchical roles support
- Permission association
- Scope management

**Relationships**:
```php
- belongsToMany(User::class)
- belongsToMany(Permission::class)
```

#### Permission
**Purpose**: Granular permission definition

**Key Features**:
- Action-based permissions
- Resource-based permissions
- Permission groups

**Relationships**:
```php
- belongsToMany(Role::class)
- belongsToMany(User::class) // Direct permissions
```

#### Team / BaseTeam
**Purpose**: Team collaboration and grouping

**Key Features**:
- Team ownership
- Member management
- Team invitations
- Role assignment within teams

**Relationships**:
```php
- belongsTo(User::class, 'user_id') // Team owner
- belongsToMany(User::class)
- hasMany(TeamInvitation::class)
```

#### Tenant / BaseTenant
**Purpose**: Multi-tenancy isolation

**Key Features**:
- Data isolation per tenant
- Tenant-specific configurations
- User-tenant associations

**Relationships**:
```php
- belongsToMany(User::class)
- hasMany(Team::class)
```

#### AuthenticationLog
**Purpose**: Security audit trail of login attempts

**Key Features**:
- Login success/failure tracking
- Device fingerprinting
- IP address logging
- User agent tracking

**Relationships**:
```php
- belongsTo(User::class)
```

#### Device / DeviceUser
**Purpose**: User device management and tracking

**Key Features**:
- Device registration
- Device verification
- Push notification support
- Device revocation

**Relationships**:
```php
- belongsToMany(User::class)
- belongsToMany(Profile::class)
```

### Filament Resources

#### UserResource
**Purpose**: Complete CRUD interface for user management

**Features**:
- User creation and editing
- Role and permission assignment
- Profile management
- Password management
- Team membership management
- Account status management

**Permissions Required**:
- `view_user`: View user list
- `create_user`: Create new users
- `edit_user`: Edit existing users
- `delete_user`: Delete users

#### RoleResource
**Purpose**: Role management interface

**Features**:
- Role creation and editing
- Permission assignment
- User assignment to roles
- Role hierarchy management

#### PermissionResource
**Purpose**: Permission management interface

**Features**:
- Permission creation
- Permission grouping
- Role assignment

#### TeamResource
**Purpose**: Team management interface

**Features**:
- Team creation and editing
- Member management
- Team invitations
- Team permissions

#### TenantResource
**Purpose**: Tenant management interface

**Features**:
- Tenant creation and configuration
- User assignment to tenants
- Tenant isolation settings

### Widgets & Pages

#### LoginWidget
**Purpose**: Multi-method login form

**Features**:
- Username/password login
- Social login buttons
- Remember me functionality
- Password reset link

#### UserStatsWidget
**Purpose**: Dashboard statistics for users

**Features**:
- Total users count
- New users this week/month
- Active users
- User growth charts

#### SecurityAlertsWidget
**Purpose**: Security monitoring dashboard

**Features**:
- Failed login attempts
- Suspicious activities
- Account lockouts
- Recent authentication logs

#### EditProfile Page
**Purpose**: User profile editing interface

**Features**:
- Personal information editing
- Avatar upload
- Password change
- Notification preferences
- Two-factor authentication setup

#### PasswordResetConfirmWidget
**Purpose**: Password reset confirmation flow

**Features**:
- Token validation
- New password setting
- Auto-login after reset
- Email confirmation

### Services

#### AuthService
**Purpose**: Authentication business logic

**Key Methods**:
```php
// Login operations
AuthService::login($credentials);
AuthService::loginViaOAuth($provider, $user);
AuthService::loginViaSso($token);

// Logout
AuthService::logout();

// Password operations
AuthService::resetPassword($email);
AuthService::changePassword($user, $newPassword);
```

#### PermissionService
**Purpose**: Permission management logic

**Key Methods**:
```php
// Role operations
PermissionService::assignRole($user, $role);
PermissionService::removeRole($user, $role);

// Permission operations
PermissionService::grantPermission($user, $permission);
PermissionService::revokePermission($user, $permission);

// Check permissions
PermissionService::userCan($user, $permission);
```

#### TenantService
**Purpose**: Multi-tenancy management

**Key Methods**:
```php
// Tenant operations
TenantService::createTenant($data);
TenantService::assignUserToTenant($user, $tenant);
TenantService::switchTenant($user, $tenant);

// Tenant context
TenantService::getCurrentTenant();
TenantService::setTenant($tenant);
```

---

## 🚀 Quick Start

### Prerequisites
1. Xot Module (foundation) - **REQUIRED**
2. Laravel Sanctum installed and configured
3. Spatie Laravel Permission installed
4. Database configured

### Installation

```bash
# 1. Ensure Xot module is installed and working
php artisan module:list

# 2. Run User module migrations
php artisan migrate --path=Modules/User/database/migrations

# 3. Seed default roles and permissions
php artisan db:seed --class=UserSeeder

# 4. Publish configuration (optional)
php artisan vendor:publish --tag=user-config

# 5. Clear caches
php artisan config:clear
php artisan cache:clear
```

### Configuration

```php
// config/user.php (after publishing)
return [
    // User model configuration
    'user_model' => \Modules\User\Models\User::class,

    // Profile configuration
    'profile_model' => \Modules\User\Models\Profile::class,

    // Authentication configuration
    'auth' => [
        'guards' => [
            'web' => 'web',
            'api' => 'sanctum',
        ],
        'password_reset_timeout' => 60, // minutes
        'max_login_attempts' => 5,
        'lockout_duration' => 15, // minutes
    ],

    // OAuth providers
    'oauth_providers' => [
        'google' => true,
        'facebook' => false,
        'github' => true,
    ],

    // Multi-tenancy
    'tenancy' => [
        'enabled' => true,
        'automatic_switching' => true,
    ],

    // Teams
    'teams' => [
        'enabled' => true,
        'invitations_enabled' => true,
    ],
];
```

### First Steps - Creating Users

#### Via Filament Admin Panel
1. Navigate to Users resource in Filament
2. Click "New User"
3. Fill in user details
4. Assign roles and permissions
5. Save

#### Via Code
```php
use Modules\User\Models\User;

// Create a user
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => Hash::make('password'),
]);

// Assign role
$user->assignRole('admin');

// Grant direct permission
$user->givePermissionTo('edit-posts');
```

#### Via Seeder
```php
// Create default admin user
php artisan db:seed --class=UserSeeder
```

---

## 💻 Development Guide

### Creating Custom User Types (STI)

```php
namespace Modules\YourModule\Models;

use Modules\User\Models\BaseUser;

class Doctor extends BaseUser
{
    protected static string $type = 'doctor';

    // Doctor-specific methods
    public function specializations()
    {
        return $this->hasMany(Specialization::class);
    }
}
```

### Custom Authentication

```php
namespace Modules\YourModule\Actions\Auth;

use Modules\User\Services\AuthService;

class CustomLoginAction
{
    public function execute(array $credentials): bool
    {
        // Custom authentication logic
        if ($this->validateCustomCredentials($credentials)) {
            return AuthService::login($credentials);
        }

        return false;
    }
}
```

### Permission Checking

```php
// In controllers
if ($user->can('edit-posts')) {
    // Allow editing
}

// In Blade
@can('edit-posts')
    <!-- Edit form -->
@endcan

// In Filament resources
public static function canViewAny(): bool
{
    return auth()->user()->can('view_users');
}

// In policies
public function update(User $user, Post $post): bool
{
    return $user->hasRole('admin') || $user->id === $post->user_id;
}
```

### Working with Teams

```php
// Create a team
$team = Team::create([
    'name' => 'Engineering Team',
    'user_id' => auth()->id(), // Team owner
]);

// Add members
$team->users()->attach($userId, [
    'role' => 'member',
]);

// Switch user's current team
$user->switchTeam($team);

// Check team membership
if ($user->belongsToTeam($team)) {
    // User is team member
}
```

### Working with Tenants

```php
// Create a tenant
$tenant = Tenant::create([
    'name' => 'Acme Corp',
    'domain' => 'acme',
]);

// Assign user to tenant
$tenant->users()->attach($userId);

// Switch user's tenant
$user->switchTenant($tenant);

// Scoped queries (automatic with tenancy enabled)
Post::all(); // Only returns posts from current tenant
```

### Code Standards
- **PHPStan Level**: 10
- **Security**: Follow OWASP best practices
- **Password Hashing**: Always use bcrypt/argon2
- **Authorization**: Always check permissions before actions
- **Validation**: Strict input validation required

### Best Practices

1. **Always Hash Passwords**
```php
// ✅ Correct
$user->password = Hash::make($password);

// ❌ Wrong
$user->password = $password;
```

2. **Use Policies for Authorization**
```php
// ✅ Correct
Gate::authorize('update', $post);

// ❌ Wrong
if ($user->id === $post->user_id) {
    // Direct check
}
```

3. **Validate User Input**
```php
// ✅ Correct
$validated = $request->validate([
    'email' => 'required|email|unique:users',
    'password' => 'required|min:8|confirmed',
]);

// ❌ Wrong
$user->email = $request->input('email');
```

4. **Log Security Events**
```php
// Always log authentication attempts
AuthenticationLog::create([
    'user_id' => $user->id,
    'ip_address' => $request->ip(),
    'success' => true,
]);
```

---

## 🔒 Security

### Password Policies
- Minimum length: 8 characters
- Complexity requirements configurable
- Password history tracking
- Periodic password expiration (optional)

### Authentication Security
- Rate limiting on login attempts
- Account lockout after failed attempts
- IP-based restrictions (optional)
- Two-factor authentication support
- Session management

### Authorization Security
- Role-based access control (RBAC)
- Permission-based access control
- Policy-based authorization
- Middleware protection
- API token management

### Audit & Monitoring
- Authentication log tracking
- Permission change logging
- User activity tracking (via Activity module)
- Security alert notifications

### Best Security Practices

```php
// 1. Always validate and sanitize input
$email = filter_var($request->email, FILTER_VALIDATE_EMAIL);

// 2. Use prepared statements (Eloquent does this automatically)
User::where('email', $email)->first();

// 3. Protect against mass assignment
protected $fillable = ['name', 'email']; // Explicitly list fillable fields

// 4. Use HTTPS in production
// Force HTTPS in middleware or app configuration

// 5. Implement CSRF protection (Laravel includes this)
@csrf // In forms

// 6. Implement rate limiting
Route::middleware('throttle:10,1')->group(function () {
    // Routes
});
```

---

## 🔗 API & Integration

### Authentication API

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}

Response:
{
    "token": "sanctum-token-here",
    "user": { ... }
}
```

#### OAuth Login
```http
GET /auth/google/redirect
GET /auth/google/callback

Response:
{
    "token": "sanctum-token-here",
    "user": { ... }
}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}

Response:
{
    "message": "Logged out successfully"
}
```

### User Management API

#### Get Current User
```http
GET /api/user
Authorization: Bearer {token}

Response:
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "roles": ["admin"],
    "permissions": ["edit-posts"]
}
```

#### Update Profile
```http
PUT /api/user/profile
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "John Updated",
    "avatar": "data:image/..."
}
```

### Events

The User module fires the following events:

- `UserCreated`: When a new user is created
- `UserUpdated`: When user details are updated
- `UserDeleted`: When a user is deleted
- `UserLoggedIn`: When user successfully logs in
- `UserLoggedOut`: When user logs out
- `PermissionGranted`: When permission is granted to user
- `PermissionRevoked`: When permission is revoked
- `RoleAssigned`: When role is assigned to user
- `RoleRemoved`: When role is removed from user

```php
// Listen to events
Event::listen(UserLoggedIn::class, function ($event) {
    Log::info('User logged in', ['user_id' => $event->user->id]);
});
```

---

## 🧪 Testing

### Test Coverage
- **Target**: 90%+
- **Current**: ~88%
- **Critical Components**: 95%+

### Running Tests

```bash
# All User module tests
./vendor/bin/pest Modules/User

# Authentication tests
./vendor/bin/pest Modules/User/tests/Feature/AuthenticationTest.php

# Permission tests
./vendor/bin/pest Modules/User/tests/Feature/PermissionTest.php

# With coverage
./vendor/bin/pest Modules/User --coverage --min=90
```

### Test Examples

#### Authentication Test
```php
test('user can login with valid credentials', function () {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});
```

#### Permission Test
```php
test('user with permission can perform action', function () {
    $user = User::factory()->create();
    $user->givePermissionTo('edit-posts');

    $this->actingAs($user);

    expect($user->can('edit-posts'))->toBeTrue();
});
```

#### Team Test
```php
test('user can switch teams', function () {
    $user = User::factory()->create();
    $team1 = Team::factory()->create();
    $team2 = Team::factory()->create();

    $user->teams()->attach([$team1->id, $team2->id]);
    $user->switchTeam($team2);

    expect($user->currentTeam->id)->toBe($team2->id);
});
```

---

## 📚 Documentation Index

### Architecture
- [User Model Architecture](./architecture/user-model.md) - User model design
- [Permission System](./architecture/permission-system.md) - RBAC architecture
- [Multi-Tenancy](./architecture/multi-tenancy.md) - Tenant isolation
- [Team System](./architecture/teams.md) - Team collaboration

### Authentication
- [Authentication Flow](./auth/authentication-flow.md) - Login/logout process
- [OAuth Integration](./auth/oauth.md) - Social login setup
- [SSO Integration](./auth/sso.md) - Single Sign-On
- [Two-Factor Auth](./auth/2fa.md) - 2FA implementation

### Authorization
- [Roles & Permissions](./authorization/roles-permissions.md) - RBAC guide
- [Policies](./authorization/policies.md) - Policy-based authorization
- [Permission Checking](./authorization/checking.md) - How to check permissions

### Development
- [Creating User Types](./development/user-types.md) - STI implementation
- [Custom Authentication](./development/custom-auth.md) - Custom auth methods
- [API Integration](./development/api.md) - API usage guide

### Security
- [Security Best Practices](./security/best-practices.md) - Security guidelines
- [Password Policies](./security/passwords.md) - Password requirements
- [Audit Logging](./security/audit-log.md) - Security audit trail

### Troubleshooting
- [Common Issues](./troubleshooting/common-issues.md) - Frequently encountered problems
- [Login Component Troubleshooting](./troubleshooting-login-component.md) - Login widget issues
- [FAQ](./troubleshooting/faq.md) - Frequently asked questions

---

## 🔄 Recent Updates

### v2.5.0 - 2025-12-05
- **Added**: Laravel 12 compatibility
- **Added**: Filament 4 support
- **Fixed**: Merge conflicts in EditProfile and PasswordResetConfirmWidget
- **Improved**: PHPStan Level 10 compliance

### v2.4.0 - 2025-11-04
- **Added**: Device management features
- **Added**: Enhanced authentication logging
- **Fixed**: File locking pattern implementation
- **Improved**: Security alert widgets

See [CHANGELOG.md](./CHANGELOG.md) for full history.

---

## 🗺️ Roadmap

### Next Release (v2.6.0)
- [ ] Enhanced two-factor authentication
- [ ] Biometric authentication support
- [ ] Advanced session management
- [ ] WebAuthn integration

### Future Plans
- Passwordless authentication
- Magic link login
- Social login enhancements
- Advanced audit reporting

See [roadmap.md](./roadmap.md) for details.

---

## 📖 Related Documentation

### Internal Modules
- [Xot Module](../../../../Xot/docs/README.md) - Core foundation
- [Activity Module](../../../../Activity/docs/README.md) - Activity tracking
- [Lang Module](../../../../Lang/docs/README.md) - Translations
- [Tenant Module](../../../../Tenant/docs/README.md) - Enhanced tenancy

### Project Documentation
- [CLAUDE.md](../../../../../CLAUDE.md) - Project architecture
- [Security Guidelines](../../../../../../docs/security.md)
- [CLAUDE.md](../../../../../claude.md) - Project architecture
- [Security Guidelines](../../../../../../docs/SECURITY.md)

### External Resources
- [Laravel Authentication](https://laravel.com/docs/12.x/authentication)
- [Laravel Authorization](https://laravel.com/docs/12.x/authorization)
- [Spatie Permission](https://spatie.be/docs/laravel-permission)
- [Laravel Sanctum](https://laravel.com/docs/12.x/sanctum)
- [Filament Authentication](https://filamentphp.com/docs/4.x/panels/users)

---

**Module**: User (Authentication & Authorization)
**Version**: 2.5.0
**Framework**: Laravel 12 + Filament 4
**PHPStan**: Level 10 ✅
**Test Coverage**: 88%+ ✅
**Security**: OWASP Compliant ✅