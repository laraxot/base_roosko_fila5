# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/dry-kiss-analysis.md`

---
issues: []
discussions: []
title: "🐄 DRY & KISS Analysis - Lang"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
**Data:** 2025-10-15 | **Status:** ✅
# 🐄 DRY & KISS Analysis - Lang

**Data:** [DATE] | **Status:** ✅
# 🐄 DRY & KISS Analysis - Lang

**Data:** [DATE] | **Status:** ✅
# 🐄 DRY & KISS Analysis - Lang

**Data:** [DATE] | **Status:** ✅
**Data:** 2025-10-15 | **Status:** ✅

## 📊 Struttura
Models: 13 | Resources: 2 | Actions: 11 | Docs: 256 🟡

## 🎯 Score
DRY: 7/10 🟢 | KISS: 6/10 🟡 | **Overall: 6.5/10 🟡**

## ✅ PUNTI DI FORZA
- BaseModel: 73→44 LOC ✅
- Translation system centrale ⭐
- LangServiceProvider ben fatto ⭐

## ⚠️ MIGLIORAMENTI
1. **256 Docs**: Secondo posto! Consolidare → 180
2. **Resources** (2): Helpers (~40 LOC)
3. **11 Actions**: Verificare sovrapposizioni

## 🚀 PIANO
1. Docs cleanup (1 sett) 🔴
2. Resources refactoring (2 giorni)

**Status:** 🟡 Codice OK, troppi docs
# DRY & KISS Analysis - Modulo Lang

**Data:** 15 Ottobre 2025  
**DRY Score:** ✅ 98%  
**KISS Score:** ✅ 95%

## ✅ Stato Attuale

### BaseModel Eccellente
```php
abstract class BaseModel extends XotBaseModel
{
    protected $connection = 'lang';  // SOLO questo!
}
```

**Righe:** 6  
**DRY Level:** ✅ 99%

## 🎯 Raccomandazioni
- ✅ BaseModel: Perfetto, mantenere
- ✅ LangServiceProvider: Logica ben strutturata
- 🔄 RouteServiceProvider: Auto-detect nome

---
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)
[DRY/KISS Global](../../docs/DRY_KISS_ANALYSIS.md)


---

## Fonte: `docs/dry-kiss.md`

---
issues: []
discussions: []
title: "🐄 DRY & KISS Analysis - Lang"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
# 🐄 DRY & KISS Analysis - Lang

**Data:** [DATE] | **Status:** ✅

## 📊 Struttura
Models: 13 | Resources: 2 | Actions: 11 | Docs: 256 🟡

## 🎯 Score
DRY: 7/10 🟢 | KISS: 6/10 🟡 | **Overall: 6.5/10 🟡**

## ✅ PUNTI DI FORZA
- BaseModel: 73→44 LOC ✅
- Translation system centrale ⭐
- LangServiceProvider ben fatto ⭐

## ⚠️ MIGLIORAMENTI
1. **256 Docs**: Secondo posto! Consolidare → 180
2. **Resources** (2): Helpers (~40 LOC)
3. **11 Actions**: Verificare sovrapposizioni

## 🚀 PIANO
1. Docs cleanup (1 sett) 🔴
2. Resources refactoring (2 giorni)

**Status:** 🟡 Codice OK, troppi docs


---

## Fonte: `docs/duplicate_methods.md`

---
issues: []
discussions: []
title: "Metodi duplicati — Lang"
module: "Lang"
type: concept
tags: [google, translate]
created: 2026-07-14
updated: 2026-07-14
qmd: "google translate"
related:
  - "./italian-text-refined-audit-report.md"
---
# Metodi duplicati — Lang

Analisi sintetica dei metodi PHP con lo stesso nome all’interno di questo ambito.

- File PHP analizzati: **87**
- Metodi duplicati trovati: **32**

## Metodi duplicati

| Metodo | Occorrenze | Note |
|--------|----------|------|
| `execute` | 11 | candidato a trait/helper |
| `getHeaderActions` | 6 | candidato a trait/helper |
| `casts` | 5 | candidato a trait/helper |
| `getFormSchema` | 4 | candidato a trait/helper |
| `render` | 4 | candidato a trait/helper |
| `run` | 4 | candidato a trait/helper |
| `up` | 4 | candidato a trait/helper |
| `changeLanguage` | 3 | candidato a trait/helper |
| `create` | 3 | candidato a trait/helper |
| `definition` | 3 | candidato a trait/helper |
| `delete` | 3 | candidato a trait/helper |
| `forceDelete` | 3 | candidato a trait/helper |
| `getLanguageFromPath` | 3 | candidato a trait/helper |
| `getLanguageUrl` | 3 | candidato a trait/helper |
| `getTranslatableLocales` | 3 | candidato a trait/helper |
| `restore` | 3 | candidato a trait/helper |
| `setUp` | 3 | candidato a trait/helper |
| `update` | 3 | candidato a trait/helper |
| `view` | 3 | candidato a trait/helper |
| `viewAny` | 3 | candidato a trait/helper |

... altri 12 metodi duplicati non elencati per sintesi.

## Riflessioni

- I duplicati con nomi generici (`__construct`, `up`, `down`, `definition`) sono spesso inevitabili, ma vanno monitorati.
- Quando un metodo compare in più classi con firme simili, conviene valutare un trait o una classe base condivisa.
- Se il metodo ha firme diverse, meglio evitare l’ereditarietà implicita e preferire un service/helper dedicato.
- Per i metodi di tipo accessor/mutator, la duplicazione è spesso legata a pattern Eloquent ricorrenti.

> Documento generato il 2026-06-15 da Claude Code.


---

## Fonte: `docs/ecc/00-index.md`

---
title: "ECC — indice operativo Lang"
type: index
status: in-progress
updated: 2026-11-16
module: Lang
qmd: "ECC indice Lang stato controlli verification gates PHPStan Pest security"
---

# ECC — modulo Lang

Collega le verifiche ECC al workflow PTVX (BMAD → lock → fix → PHPStan/Pest → docs).

| Controllo | Stato | Evidenza |
|---|---|---|
| Inventario statico | verificato (2026-11-16) | [audit profondo](product-stories-01.md) |
| PHPStan `Modules/Lang` | **0 errori**; 0 anche sul tree `Modules` (2026-11-16) | comando in audit |
| Pest | parziale: `tests/Feature` 10 pass / 13 fail | [audit § Gate](product-stories-01.md#gate) |
| Security review | nessun P0/P1; P2 su `GetTransPathAction` | [finding](product-stories-01.md#finding) |
| Docs pack | aggiornato (gap-fill) | [audit](product-stories-01.md), [epics](product-stories-01.md), [architecture](product-stories-01.md) |

Dettaglio: [lang-ecc-audit.md](domain-03.md)


---

## Fonte: `docs/ecc/lang-ecc-audit.md`

---
title: "ECC audit operativo — Lang"
type: ecc-audit
status: review
updated: 2026-11-16
module: Lang
qmd: "ECC audit Lang verification security testing laravel checklist security-review clean-code verification-loop inventario misurato finding tracker chiavi mancanti test coverage"
related:
  - ./00-index.md
  - ../bmad/audits/lang-audit.md
  - ../bmad/audit.md
---

# ECC audit operativo — Lang

## Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Dettaglio: [audit profondo](product-stories-01.md).

## Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **aperto** | `Write/ReadTranslationFileAction` morte; `config/lang.php` mai letto; `TranslatorTraitPhpstanProbe` in `app/`; 3 generazioni di migration |
| `security-review` | **nessun P0/P1** | policy su `LangBasePolicy` senza `return true` fuori da `before()`; difesa in profondità mancante su `GetTransPathAction` (P2) |
| `laravel-verification` | **aperto** | `registerTranslator()` non chiamato (`LangServiceProvider.php:43`) |
| `verification-loop` | PHPStan: 0 errori — Pest: parziale (10 pass / 13 fail su `tests/Feature`) | |
| `tdd-workflow` | **aperto** | 4 test «coverage» (2.248 r.); due alberi `tests/Unit` e `tests/unit` |
| `documentation-sync` | **fatto in questo giro** | architecture riscritta, decision-log/epics/purpose gap-fill; 111/955 `.md` con nome non conforme |

## Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 72 |
| test PHP / `*Test.php` | 51 / 29 |
| Models / Policy / Resource | 7 / 4 / 2 |
| Pagine Resource / Widget | 9 / 1 |
| Actions / Services | 17 / 0 |
| Migration | 11 |
| Lang IT | 33 |
| `return true` in Policy | 2 (`before()`) |
| Marker conflitto | 0 |

## Gate osservati

- PHPStan `Modules/Lang` (`--no-progress`): **0 errori**.
- Pest `Modules/Lang/tests/Feature` su scratch DB: **10 pass, 13 fail** (errore `user_id` UUID in colonna bigint, vedi [P1-3](product-stories-01.md#p1-3--test-copertura-inseguita-e-suite-non-verde-su-scratch-db)).

## Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione
- test svuotati per silenziare errori
- `migrate:fresh` / `RefreshDatabase` / `--force`
- docs con date nel nome file
- comportamento o screenshot inventati

### Stato misurato

`migrate:fresh`: 0; `RefreshDatabase`: 0; `@phpstan-ignore`: 0; `dd()`: 0; `->label()` letterali: 2 (`LocaleSwitcherRefresh.php:34,45`).

## Riferimenti

- [00-index](domain-03.md)
- [BMAD audit](product-stories-01.md)


---

## Fonte: `docs/enum-translation-implementation.md`

---
issues: []
discussions: []
title: "Enum Translation Pattern - Implementazione Regola Critica"
module: "Lang"
type: concept
tags: [ottimizzazioni, correzioni]
created: 2026-07-14
updated: 2026-07-14
qmd: "ottimizzazioni correzioni"
related:
  - "./italian-text-refined-audit-report.md"
---
# Enum Translation Pattern - Implementazione Regola Critica

## Data: 27 Gennaio 2025

## Panoramica del Lavoro

Ho implementato e documentato la regola critica per le traduzioni degli enum usando `transClass()`, creando un sistema completo di regole, memorie e documentazione per garantire la conformità del progetto.

## Regola Critica Implementata

### ⚠️ REGOLA ASSOLUTA PER ENUM ⚠️

**SEMPRE** usare `transClass()` negli enum per le traduzioni. MAI usare `__()` o `trans()` direttamente.

### Pattern Corretto
```php
use Modules\Xot\Filament\Traits\TransTrait;

enum MyEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;
    
    case VALUE1 = 'value1';
    case VALUE2 = 'value2';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### Pattern Errato
```php
// ❌ ERRATO - MAI USARE __() O trans() DIRETTAMENTE
public function getLabel(): string
{
    return __('ui::enum.'.$this->value.'.label');  // ❌ ERRORE CRITICO
}
```

## File Creati/Aggiornati

### 1. Regole Cursor
- **`.cursor/rules/enum-translation-pattern.mdc`** - Regola critica per enum translation
- **`.cursor/memories/enum-translation-pattern.mdc`** - Memoria permanente per enum translation

### 2. Documentazione Root
- **`docs/enum-translation-pattern.md`** - Guida completa per enum translation pattern
- **`docs/indice-documentazione.md`** - Aggiornato con nuovo collegamento

### 3. Documentazione Modulo UI
- **`laravel/Modules/UI/docs/table-layout-enum-complete-guide.md`** - Aggiornato con best practices

## Motivazione della Regola

### 1. Type Safety
- `transClass()` è tipizzato e sicuro
- Evita errori di runtime
- Migliore supporto IDE

### 2. Namespace Automatico
- Usa automaticamente il namespace della classe
- Non serve specificare manualmente il modulo
- Riduce errori di digitazione

### 3. Consistenza
- Pattern uniforme in tutto il progetto
- Facile da mantenere e debuggare
- Standardizzazione delle traduzioni

### 4. Manutenibilità
- Facile da testare
- Override per temi/moduli specifici
- Struttura gerarchica chiara

### 5. Override
- Permette override delle traduzioni
- Supporto per temi personalizzati
- Flessibilità per moduli specifici

## Struttura File di Traduzione

### Posizionamento
- **Moduli**: `Modules/{ModuleName}/lang/{locale}/enum-name.php`
- **Temi**: `Themes/{ThemeName}/lang/{locale}/enum-name.php`

### Struttura Espansa Obbligatoria
```php
// laravel/Modules/UI/lang/it/table-layout.php
return [
    'list' => [
        'label' => 'Lista',
        'color' => 'primary',
        'icon' => 'heroicon-o-list-bullet',
        'description' => 'Visualizzazione tradizionale in formato tabella',
        'tooltip' => 'Mostra i dati in righe di tabella',
        'helper_text' => 'Layout ottimizzato per dati strutturati',
    ],
    'grid' => [
        'label' => 'Griglia',
        'color' => 'success',
        'icon' => 'heroicon-o-squares-2x2',
        'description' => 'Visualizzazione a griglia responsive',
        'tooltip' => 'Mostra i dati in formato griglia con carte',
        'helper_text' => 'Layout ottimizzato per contenuti multimediali',
    ],
];
```

## Regole Fondamentali

### 1. TransTrait Obbligatorio
- **SEMPRE** `use TransTrait;` negli enum
- **SEMPRE** `declare(strict_types=1);`
- **SEMPRE** interfacce Filament appropriate

### 2. Pattern transClass()
- **SEMPRE** `$this->transClass(self::class, $this->value.'.chiave')`
- **MAI** `__()` o `trans()` direttamente
- **MAI** concatenazione manuale di stringhe

### 3. Struttura Traduzioni
- **SEMPRE** struttura espansa per tutti i valori
- **SEMPRE** `label`, `color`, `icon` per ogni valore
- **SEMPRE** chiavi in inglese, valori nella lingua target

### 4. Naming Convention
- **SEMPRE** file di traduzione con nome dell'enum
- **SEMPRE** valori enum in minuscolo
- **SEMPRE** chiavi di traduzione coerenti

## Controllo Automatico

Prima di ogni commit, verificare:
- [ ] `use TransTrait;` presente negli enum
- [ ] `transClass()` usato in tutti i metodi di traduzione
- [ ] Nessun `__()` o `trans()` diretto negli enum
- [ ] Struttura espansa nei file di traduzione
- [ ] Sincronizzazione tra lingue

## Penalità per Violazioni

- ❌ Codice non conforme
- ❌ Difficoltà di manutenzione
- ❌ Inconsistenza nelle traduzioni
- ❌ Impossibilità di override
- ❌ Errori di type safety

## Esempi di Implementazione

### Enum Status
```php
enum StatusEnum: string implements HasColor, HasIcon, HasLabel
{
    use TransTrait;
    
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';

    public function getLabel(): string
    {
        return $this->transClass(self::class, $this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class, $this->value.'.color');
    }

    public function getIcon(): string
    {
        return $this->transClass(self::class, $this->value.'.icon');
    }
}
```

### File di Traduzione Status
```php
// laravel/Modules/ModuleName/lang/it/status-enum.php
return [
    'active' => [
        'label' => 'Attivo',
        'color' => 'success',
        'icon' => 'heroicon-o-check-circle',
    ],
    'inactive' => [
        'label' => 'Inattivo',
        'color' => 'danger',
        'icon' => 'heroicon-o-x-circle',
    ],
    'pending' => [
        'label' => 'In Attesa',
        'color' => 'warning',
        'icon' => 'heroicon-o-clock',
    ],
];
```

## Collegamenti

- [Enum Translation Pattern](domain-08.md#enum-translation-pattern-8ff930a277)
- [TableLayoutEnum Guide](../laravel/modules/ui/docs/table-layout-enum-complete-guide.md)
- [Translation Management](domain-21.md#translation-management-e8c2607011)

## Ultimo Aggiornamento
[DATE] - Implementazione completa regola critica enum translation pattern 


---

## Fonte: `docs/etichette-segnaposto.md`

---
title: "Etichette Segnaposto Nei File Di Lingua"
type: guide
module: Lang
tags: [i18n, lang, label, filament, autolabel]
created: 2026-12-23
updated: 2026-12-23
qmd: "etichette segnaposto label uguale al nome del campo check-lang-label-segnaposto correggi baseline AutoLabelAction"
issues: [1284]
discussions: []
related:
  - ./stories/0031-label-uguale-al-nome-del-campo.story.md
  - ./stories/0066-autolabel-non-scrive-segnaposto-a-ogni-visita.story.md
---

# Etichette segnaposto nei file di lingua

## Cos'e'

Una voce `'label' => 'nome_campo'` il cui valore e' **uguale alla chiave che la
contiene**:

```php
'fields' => [
    'submitdate' => [
        'label' => 'submitdate',   // segnaposto
    ],
],
```

La scrive `AutoLabelAction` in locale quando la traduzione manca (voluto,
story 0066). A runtime non viene applicata (story 0031): al suo posto si vede
l'etichetta che Filament ricava dal nome **inglese** del campo («Submitdate»),
anche nel pannello italiano e tedesco. Quindi non e' un testo rotto a vista, e'
una traduzione che manca.

## Il controllo

`.github/check-lang-label-segnaposto.php`, senza vendor ne' Laravel. Legge i
file con il tokenizzatore e **non li esegue**: un file che non e' un letterale
`return [...]` di soli dati (per esempio chi chiama `merge_translation_files()`)
e' contato come "non letto" e non viene toccato.

| Comando | Cosa fa |
|---|---|
| `php .github/check-lang-label-segnaposto.php` | gate: nessun file puo' avere piu' segnaposto di `.github/lang-label-segnaposto-baseline.txt`; l'elenco puo' solo accorciarsi |
| `... --conta` | conteggio per file, per modulo e lingua, totale |
| `... --correggi=Quaeris --prova` | elenca cosa correggerebbe e perche', e cosa resta e perche' |
| `... --correggi=Quaeris` | scrive i testi certi cambiando **solo** i valori delle etichette (il resto del file resta identico, commenti compresi) |
| `... --aggiorna-baseline` | riallinea l'elenco dopo una correzione |

Gira in `guard.yml` e in `.github/local-ci.sh`, con i suoi test in
`bin/test-check-lang-label-segnaposto.py` (alberi sintetici).

Perimetro: `laravel/Modules/<Modulo>/lang/<lingua>/<gruppo>.php`. Solo `label`:
`placeholder`, `helper_text` e `description` uguali alla chiave sono un altro
debito (story 0066) e qui non si contano.

## Quando la correzione e' certa

Nella stessa lingua e nello stesso modulo:

1. **Stessa chiave, stessa sezione.** Se tutte le etichette vere che il modulo
   usa gia' per `fields.col_size` dicono la stessa cosa («Dimensione colonna»),
   quella e' la traduzione. E' il caso del plurale (`question_charts.php`) che
   ha il segnaposto e del singolare che ha il testo.
2. **Parola ovvia**, da una tabella corta dentro lo script (`PAROLE_OVVIE`) per
   italiano, inglese e tedesco: `id`, `email`, `width`, `title`, `created_at`,
   le azioni `save`, `delete`, `edit`... Solo nomi il cui significato non cambia
   con la schermata. Vale anche quando il modulo usa due testi diversi
   («ID»/«Id»).

Non si correggono mai:

- le chiavi in `ESCLUSE`: le voci del menu utente `actions.billing/profile/register/logout`
  (cercate nel namespace della pagina da `AutoLabelAction`: e' un altro difetto
  della #1284, vanno tolte, non tradotte) e i nomi generici `fields.label`,
  `fields.value`, `fields.create`;
- i codici di domanda LimeSurvey (`739792X1740X40912`): il testo sta nel
  questionario, non nel file di lingua;
- le chiavi che nel modulo hanno due o piu' testi diversi, e quelle che il
  modulo non traduce da nessuna parte. Il significato di un campo che non si
  conosce non si inventa.

## Misura (Quaeris, 2026-12-23)

Prima: 2.529 etichette segnaposto nel modulo (it 1.260, en 986, de 283).
Corrette 692 (488 dalla stessa chiave nel modulo, 204 parole ovvie). Restano
1.837:

| Motivo | Voci |
|---|---|
| codice di domanda LimeSurvey | 658 |
| nessuna traduzione nel modulo | 563 |
| due o piu' testi diversi nel modulo | 353 |
| voci del menu utente (AutoLabel) | 241 |
| nomi generici esclusi | 22 |

Tutto il monorepo: 3.946 prima, 3.254 dopo, in 421 file; 22 file non letti.
Numeri riproducibili con `--conta` e `--correggi=Quaeris --prova`.

## Chi aggiunge un campo

Scrive l'etichetta vera nelle tre lingue. Se il gate segnala un file con piu'
segnaposto dell'elenco, la correzione e' il testo, non `--aggiorna-baseline`.


---

## Fonte: `docs/examples.md`

---
issues: []
discussions: []
title: "💡 **Esempi Pratici Modulo Lang - Laraxot**"
module: "Lang"
type: concept
tags: [git, conflicts, resolution, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "git conflicts resolution summary"
related:
  - "./italian-text-refined-audit-report.md"
---
# 💡 **Esempi Pratici Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo documento fornisce esempi pratici e casi d'uso reali per il modulo Lang, seguendo i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**. Ogni esempio è testato e validato.

---

## 🏗️ **Struttura File Traduzioni**

### **1. File Base - fields.php**

#### **Struttura Completa**
```php
<?php

declare(strict_types=1);

/**
 * Traduzioni per i campi del modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'name' => [
        'label' => 'Nome',
        'placeholder' => 'Inserisci il nome completo',
        'help' => 'Il nome verrà utilizzato per identificare l\'utente nel sistema',
        'validation' => [
            'required' => 'Il nome è obbligatorio',
            'string' => 'Il nome deve essere una stringa',
            'min' => 'Il nome deve essere di almeno :min caratteri',
            'max' => 'Il nome non può superare :max caratteri'
        ]
    ],

    'email' => [
        'label' => 'Indirizzo Email',
        'placeholder' => 'esempio@dominio.com',
        'help' => 'L\'email verrà utilizzata per l\'accesso al sistema',
        'validation' => [
            'required' => 'L\'email è obbligatoria',
            'email' => 'L\'email deve essere valida',
            'unique' => 'Questa email è già in uso',
            'max' => 'L\'email non può superare :max caratteri'
        ]
    ],

    'role' => [
        'label' => 'Ruolo',
        'placeholder' => 'Seleziona un ruolo',
        'help' => 'Il ruolo determina i permessi dell\'utente nel sistema',
        'options' => [
            'admin' => 'Amministratore',
            'manager' => 'Manager',
            'user' => 'Utente',
            'guest' => 'Ospite'
        ],
        'validation' => [
            'required' => 'Il ruolo è obbligatorio',
            'in' => 'Il ruolo selezionato non è valido'
        ]
    ],

    'password' => [
        'label' => 'Password',
        'placeholder' => 'Inserisci la password',
        'help' => 'La password deve contenere almeno 8 caratteri',
        'validation' => [
            'required' => 'La password è obbligatoria',
            'min' => 'La password deve essere di almeno :min caratteri',
            'confirmed' => 'La conferma password non corrisponde'
        ]
    ],

    'password_confirmation' => [
        'label' => 'Conferma Password',
        'placeholder' => 'Conferma la password inserita',
        'help' => 'Ripeti la password per confermare'
    ]
];
```

#### **Struttura Semplificata per Campi Semplici**
```php
<?php

declare(strict_types=1);

/**
 * Traduzioni per campi semplici.
 *
 * @return array<string, array<string, string>>
 */
return [
    'id' => [
        'label' => 'ID',
        'help' => 'Identificativo univoco'
    ],

    'created_at' => [
        'label' => 'Data Creazione',
        'help' => 'Data e ora di creazione del record'
    ],

    'updated_at' => [
        'label' => 'Data Aggiornamento',
        'help' => 'Data e ora dell\'ultimo aggiornamento'
    ]
];
```

---

### **2. File Azioni - actions.php**

#### **Azioni CRUD Standard**
```php
<?php

declare(strict_types=1);

/**
 * Traduzioni per le azioni del modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'create' => [
        'label' => 'Nuovo Utente',
        'icon' => 'heroicon-o-plus',
        'color' => 'primary',
        'tooltip' => 'Crea un nuovo utente nel sistema',
        'modal' => [
            'heading' => 'Crea Nuovo Utente',
            'description' => 'Inserisci i dati per creare un nuovo utente',
            'confirm' => 'Crea Utente',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente creato con successo',
            'error' => 'Si è verificato un errore durante la creazione dell\'utente'
        ]
    ],

    'edit' => [
        'label' => 'Modifica',
        'icon' => 'heroicon-o-pencil',
        'color' => 'warning',
        'tooltip' => 'Modifica i dati dell\'utente selezionato',
        'modal' => [
            'heading' => 'Modifica Utente',
            'description' => 'Modifica i dati dell\'utente selezionato',
            'confirm' => 'Salva Modifiche',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente modificato con successo',
            'error' => 'Si è verificato un errore durante la modifica dell\'utente'
        ]
    ],

    'delete' => [
        'label' => 'Elimina',
        'icon' => 'heroicon-o-trash',
        'color' => 'danger',
        'tooltip' => 'Elimina l\'utente selezionato',
        'modal' => [
            'heading' => 'Elimina Utente',
            'description' => 'Sei sicuro di voler eliminare questo utente? Questa azione è irreversibile.',
            'confirm' => 'Elimina Utente',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente eliminato con successo',
            'error' => 'Si è verificato un errore durante l\'eliminazione dell\'utente'
        ]
    ],

    'view' => [
        'label' => 'Visualizza',
        'icon' => 'heroicon-o-eye',
        'color' => 'info',
        'tooltip' => 'Visualizza i dettagli dell\'utente',
        'modal' => [
            'heading' => 'Dettagli Utente',
            'description' => 'Visualizza le informazioni complete dell\'utente'
        ]
    ]
];
```

#### **Azioni Personalizzate**
```php
<?php

declare(strict_types=1);

/**
 * Azioni personalizzate per il modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'approve' => [
        'label' => 'Approva Utente',
        'icon' => 'heroicon-o-check-circle',
        'color' => 'success',
        'tooltip' => 'Approva l\'utente per l\'accesso al sistema',
        'modal' => [
            'heading' => 'Approva Utente',
            'description' => 'Stai per approvare questo utente. Confermi?',
            'confirm' => 'Approva',
            'cancel' => 'Annulla'
        ],
        'messages' => [
            'success' => 'Utente approvato con successo',
            'error' => 'Si è verificato un errore durante l\'approvazione'
        ]
    ],

    'suspend' => [
        'label' => 'Sospendi Utente',
        'icon' => 'heroicon-o-pause-circle',
        'color' => 'warning',
        'tooltip' => 'Sospendi temporaneamente l\'utente',
        'modal' => [
            'heading' => 'Sospendi Utente',
            'description' => 'Stai per sospendere questo utente. Inserisci il motivo:',
            'confirm' => 'Sospendi',
            'cancel' => 'Annulla'
        ],
        'fields' => [
            'reason' => [
                'label' => 'Motivo Sospensione',
                'placeholder' => 'Inserisci il motivo della sospensione',
                'help' => 'Questo motivo verrà comunicato all\'utente'
            ],
            'duration' => [
                'label' => 'Durata Sospensione',
                'placeholder' => 'Seleziona la durata',
                'help' => 'Periodo di sospensione',
                'options' => [
                    '1_day' => '1 giorno',
                    '1_week' => '1 settimana',
                    '1_month' => '1 mese',
                    'permanent' => 'Permanente'
                ]
            ]
        ],
        'messages' => [
            'success' => 'Utente sospeso con successo',
            'error' => 'Si è verificato un errore durante la sospensione'
        ]
    ],

    'export' => [
        'label' => 'Esporta Utenti',
        'icon' => 'heroicon-o-document-download',
        'color' => 'info',
        'tooltip' => 'Esporta la lista degli utenti in formato CSV',
        'modal' => [
            'heading' => 'Esporta Utenti',
            'description' => 'Seleziona le opzioni di esportazione:',
            'confirm' => 'Esporta',
            'cancel' => 'Annulla'
        ],
        'fields' => [
            'format' => [
                'label' => 'Formato Esportazione',
                'options' => [
                    'csv' => 'CSV',
                    'xlsx' => 'Excel',
                    'pdf' => 'PDF'
                ]
            ],
            'filters' => [
                'label' => 'Filtri Applicati',
                'help' => 'I filtri attualmente applicati verranno inclusi nell\'esportazione'
            ]
        ],
        'messages' => [
            'success' => 'Esportazione completata con successo',
            'error' => 'Si è verificato un errore durante l\'esportazione'
        ]
    ]
];
```

---

### **3. File Messaggi - messages.php**

#### **Messaggi Generali**
```php
<?php

declare(strict_types=1);

/**
 * Messaggi generali del modulo User.
 *
 * @return array<string, string|array<string, string>>
 */
return [
    'welcome' => 'Benvenuto nel sistema di gestione utenti',

    'errors' => [
        'general' => 'Si è verificato un errore. Riprova più tardi.',
        'not_found' => 'L\'utente richiesto non è stato trovato.',
        'unauthorized' => 'Non sei autorizzato ad accedere a questa risorsa.',
        'validation' => 'Si sono verificati errori di validazione.',
        'database' => 'Errore di connessione al database.',
        'permission' => 'Non hai i permessi necessari per eseguire questa azione.'
    ],

    'notifications' => [
        'success' => 'Operazione completata con successo',
        'info' => 'Informazione importante',
        'warning' => 'Attenzione',
        'error' => 'Errore'
    ],

    'confirmations' => [
        'delete' => 'Sei sicuro di voler eliminare questo elemento?',
        'cancel' => 'Sei sicuro di voler annullare? Le modifiche non salvate andranno perse.',
        'discard' => 'Le modifiche non salvate andranno perse. Continuare?',
        'logout' => 'Sei sicuro di voler uscire dal sistema?'
    ],

    'empty_states' => [
        'default' => 'Nessun elemento trovato',
        'users' => 'Nessun utente trovato',
        'search' => 'Nessun risultato trovato per la ricerca',
        'filtered' => 'Nessun elemento corrisponde ai filtri applicati',
        'no_permissions' => 'Non hai i permessi per visualizzare questi elementi'
    ],

    'counts' => [
        'users' => '{0} Nessun utente|{1} Un utente|[2,*] :count utenti',
        'active_users' => '{0} Nessun utente attivo|{1} Un utente attivo|[2,*] :count utenti attivi',
        'inactive_users' => '{0} Nessun utente inattivo|{1} Un utente inattivo|[2,*] :count utenti inattivi'
    ]
];
```

---

### **4. File Validazione - validation.php**

#### **Messaggi di Validazione**
```php
<?php

declare(strict_types=1);

/**
 * Messaggi di validazione per il modulo User.
 *
 * @return array<string, array<string, string>>
 */
return [
    'attributes' => [
        'name' => 'nome',
        'email' => 'email',
        'password' => 'password',
        'password_confirmation' => 'conferma password',
        'role' => 'ruolo',
        'status' => 'stato'
    ],

    'custom' => [
        'email' => [
            'unique' => 'Questa email è già registrata nel sistema.',
            'regex' => 'L\'email deve essere in un formato valido.'
        ],
        'password' => [
            'strong' => 'La password deve contenere almeno una lettera maiuscola, una minuscola, un numero e un carattere speciale.'
        ],
        'role' => [
            'valid_role' => 'Il ruolo selezionato non è valido per il tuo account.'
        ]
    ],

    'values' => [
        'accepted' => 'deve essere accettato',
        'accepted_if' => 'deve essere accettato quando :other è :value',
        'active_url' => 'non è un URL valido',
        'after' => 'deve essere una data successiva al :date',
        'after_or_equal' => 'deve essere una data successiva o uguale al :date',
        'alpha' => 'può contenere solo lettere',
        'alpha_dash' => 'può contenere solo lettere, numeri, trattini e underscore',
        'alpha_num' => 'può contenere solo lettere e numeri',
        'array' => 'deve essere un array',
        'before' => 'deve essere una data precedente al :date',
        'before_or_equal' => 'deve essere una data precedente o uguale al :date',
        'between' => [
            'numeric' => 'deve essere compreso tra :min e :max',
            'file' => 'deve essere compreso tra :min e :max kilobyte',
            'string' => 'deve essere compreso tra :min e :max caratteri',
            'array' => 'deve avere tra :min e :max elementi'
        ],
        'boolean' => 'deve essere vero o falso',
        'confirmed' => 'la conferma non corrisponde',
        'current_password' => 'la password non è corretta',
        'date' => 'non è una data valida',
        'date_equals' => 'deve essere una data uguale a :date',
        'date_format' => 'non corrisponde al formato :format',
        'declined' => 'deve essere rifiutato',
        'declined_if' => 'deve essere rifiutato quando :other è :value',
        'different' => ':attribute e :other devono essere diversi',
        'digits' => 'deve essere di :digits cifre',
        'digits_between' => 'deve essere tra :min e :max cifre',
        'dimensions' => 'le dimensioni dell\'immagine non sono valide',
        'distinct' => 'ha un valore duplicato',
        'doesnt_end_with' => 'non può terminare con uno dei seguenti: :values',
        'doesnt_start_with' => 'non può iniziare con uno dei seguenti: :values',
        'email' => 'deve essere un indirizzo email valido',
        'ends_with' => 'deve terminare con uno dei seguenti: :values',
        'enum' => 'il valore selezionato non è valido',
        'exists' => 'il valore selezionato non è valido',
        'extensions' => 'deve avere una delle seguenti estensioni: :values',
        'file' => 'deve essere un file',
        'filled' => 'deve avere un valore',
        'gt' => [
            'numeric' => 'deve essere maggiore di :value',
            'file' => 'deve essere maggiore di :value kilobyte',
            'string' => 'deve essere maggiore di :value caratteri',
            'array' => 'deve avere più di :value elementi'
        ],
        'gte' => [
            'numeric' => 'deve essere maggiore o uguale a :value',
            'file' => 'deve essere maggiore o uguale a :value kilobyte',
            'string' => 'deve essere maggiore o uguale a :value caratteri',
            'array' => 'deve avere :value o più elementi'
        ],
        'image' => 'deve essere un\'immagine',
        'in' => 'il valore selezionato non è valido',
        'in_array' => 'non esiste in :other',
        'integer' => 'deve essere un numero intero',
        'ip' => 'deve essere un indirizzo IP valido',
        'ipv4' => 'deve essere un indirizzo IPv4 valido',
        'ipv6' => 'deve essere un indirizzo IPv6 valido',
        'json' => 'deve essere una stringa JSON valida',
        'lowercase' => 'deve essere minuscolo',
        'lt' => [
            'numeric' => 'deve essere minore di :value',
            'file' => 'deve essere minore di :value kilobyte',
            'string' => 'deve essere minore di :value caratteri',
            'array' => 'deve avere meno di :value elementi'
        ],
        'lte' => [
            'numeric' => 'deve essere minore o uguale a :value',
            'file' => 'deve essere minore o uguale a :value kilobyte',
            'string' => 'deve essere minore o uguale a :value caratteri',
            'array' => 'non deve avere più di :value elementi'
        ],
        'mac_address' => 'deve essere un indirizzo MAC valido',
        'max' => [
            'numeric' => 'non può essere maggiore di :max',
            'file' => 'non può essere maggiore di :max kilobyte',
            'string' => 'non può essere maggiore di :max caratteri',
            'array' => 'non può avere più di :max elementi'
        ],
        'max_digits' => 'non può avere più di :max cifre',
        'mimes' => 'deve essere un file di tipo: :values',
        'mimetypes' => 'deve essere un file di tipo: :values',
        'min' => [
            'numeric' => 'deve essere almeno :min',
            'file' => 'deve essere almeno :min kilobyte',
            'string' => 'deve essere almeno :min caratteri',
            'array' => 'deve avere almeno :min elementi'
        ],
        'min_digits' => 'deve avere almeno :min cifre',
        'missing' => 'deve essere mancante',
        'missing_if' => 'deve essere mancante quando :other è :value',
        'missing_unless' => 'deve essere mancante a meno che :other non sia :value',
        'missing_with' => 'deve essere mancante quando :values è presente',
        'missing_with_all' => 'deve essere mancante quando :values sono presenti',
        'multiple_of' => 'deve essere un multiplo di :value',
        'not_in' => 'il valore selezionato non è valido',
        'not_regex' => 'il formato non è valido',
        'numeric' => 'deve essere un numero',
        'password' => [
            'letters' => 'deve contenere almeno una lettera',
            'mixed' => 'deve contenere almeno una lettera maiuscola e una minuscola',
            'numbers' => 'deve contenere almeno un numero',
            'symbols' => 'deve contenere almeno un simbolo',
            'uncompromised' => 'il valore :attribute è apparso in una perdita di dati. Cambia :attribute.'
        ],
        'present' => 'deve essere presente',
        'present_if' => 'deve essere presente quando :other è :value',
        'present_unless' => 'deve essere presente a meno che :other non sia :value',
        'present_with' => 'deve essere presente quando :values è presente',
        'present_with_all' => 'deve essere presente quando :values sono presenti',
        'prohibited' => 'è proibito',
        'prohibited_if' => 'è proibito quando :other è :value',
        'prohibited_unless' => 'è proibito a meno che :other non sia in :values',
        'prohibits' => 'proibisce :other di essere presente',
        'regex' => 'il formato non è valido',
        'required' => 'è obbligatorio',
        'required_array_keys' => 'deve contenere voci per: :values',
        'required_if' => 'è obbligatorio quando :other è :value',
        'required_if_accepted' => 'è obbligatorio quando :other è accettato',
        'required_unless' => 'è obbligatorio a meno che :other non sia in :values',
        'required_with' => 'è obbligatorio quando :values è presente',
        'required_with_all' => 'è obbligatorio quando :values sono presenti',
        'required_without' => 'è obbligatorio quando :values non è presente',
        'required_without_all' => 'è obbligatorio quando nessuno di :values è presente',
        'same' => ':attribute e :other devono corrispondere',
        'size' => [
            'numeric' => 'deve essere :size',
            'file' => 'deve essere :size kilobyte',
            'string' => 'deve essere :size caratteri',
            'array' => 'deve contenere :size elementi'
        ],
        'starts_with' => 'deve iniziare con uno dei seguenti: :values',
        'string' => 'deve essere una stringa',
        'timezone' => 'deve essere un fuso orario valido',
        'unique' => 'è già stato preso',
        'uploaded' => 'il caricamento è fallito',
        'uppercase' => 'deve essere maiuscolo',
        'url' => 'il formato non è valido',
        'ulid' => 'deve essere un ULID valido',
        'uuid' => 'deve essere un UUID valido'
    ]
];
```

---

## 🎨 **Integrazione Filament**

### **1. Resource Base**

#### **UserResource.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Modules\Xot\Filament\Resources\XotBaseResource;

class UserResource extends XotBaseResource
{
    protected static ?string $model = \Modules\User\Models\User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Gestione Utenti';

    protected static ?int $navigationSort = 1;

    /**
     * @return array<int, \Filament\Forms\Components\Component>
     */
    public function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    Forms\Components\Select::make('role')
                        ->options([
                            'admin' => __('fields.role.options.admin'),
                            'manager' => __('fields.role.options.manager'),
                            'user' => __('fields.role.options.user'),
                            'guest' => __('fields.role.options.guest')
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->required(fn (string $context): bool => $context === 'create')
                        ->minLength(8)
                        ->confirmed(),

                    Forms\Components\TextInput::make('password_confirmation')
                        ->password()
                        ->required(fn (string $context): bool => $context === 'create')
                ])
        ];
    }

    /**
     * @return array<int, \Filament\Tables\Columns\Column>
     */
    public static function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('email')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('role')
                ->formatStateUsing(fn (string $state): string => __("fields.role.options.{$state}"))
                ->sortable(),

            Tables\Columns\IconColumn::make('email_verified_at')
                ->boolean()
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, \Filament\Tables\Actions\Action>
     */
    public static function getTableActions(): array
    {
        return [
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ];
    }

    /**
     * @return array<string, \Filament\Tables\Actions\BulkAction>
     */
    public static function getTableBulkActions(): array
    {
        return [
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ];
    }
}
```

### **2. Actions Personalizzate**

#### **ApproveUserAction.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Filament\Actions;

use Filament\Actions\Action;
use Filament\Support\Colors\Color;

class ApproveUserAction extends Action
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('actions.approve.label'))
            ->icon(__('actions.approve.icon'))
            ->color(Color::from(__('actions.approve.color')))
            ->requiresConfirmation()
            ->modalHeading(__('actions.approve.modal.heading'))
            ->modalDescription(__('actions.approve.modal.description'))
            ->modalSubmitActionLabel(__('actions.approve.modal.confirm'))
            ->modalCancelActionLabel(__('actions.approve.modal.cancel'))
            ->action(function ($record): void {
                $record->update(['status' => 'approved']);

                // Notifica successo
                $this->successNotificationTitle(__('actions.approve.messages.success'));
            });
    }
}
```

---

## 🔧 **Utilizzo nei Controller**

### **1. Controller Base**

#### **UserController.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\User\Models\User;
use Modules\User\Services\UserService;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $users = $this->userService->getPaginatedUsers($request);

        return response()->json([
            'success' => true,
            'data' => $users,
            'message' => __('messages.success.retrieved', ['resource' => __('messages.counts.users', ['count' => $users->count()])])
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,manager,user,guest'
        ]);

        $user = $this->userService->createUser($validated);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => __('messages.success.created', ['resource' => __('fields.name.label')])
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => __('messages.success.retrieved', ['resource' => __('fields.name.label')])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'role' => 'sometimes|in:admin,manager,user,guest'
        ]);

        $user = $this->userService->updateUser($user, $validated);

        return response()->json([
            'success' => true,
            'data' => $user,
            'message' => __('messages.success.updated', ['resource' => __('fields.name.label')])
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $this->userService->deleteUser($user);

        return response()->json([
            'success' => true,
            'message' => __('messages.success.deleted', ['resource' => __('fields.name.label')])
        ]);
    }
}
```

---

## 🧪 **Testing**

### **1. Test Unitari**

#### **UserTranslationTest.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserTranslationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_loads_user_field_translations(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Nome', __('fields.name.label'));
        $this->assertEquals('Inserisci il nome completo', __('fields.name.placeholder'));
        $this->assertEquals('Il nome verrà utilizzato per identificare l\'utente nel sistema', __('fields.name.help'));
    }

    /** @test */
    public function it_loads_user_action_translations(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Nuovo Utente', __('actions.create.label'));
        $this->assertEquals('Crea Nuovo Utente', __('actions.create.modal.heading'));
        $this->assertEquals('Utente creato con successo', __('actions.create.messages.success'));
    }

    /** @test */
    public function it_loads_user_validation_translations(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Il nome è obbligatorio', __('validation.custom.name.required'));
        $this->assertEquals('L\'email deve essere valida', __('validation.custom.email.email'));
    }

    /** @test */
    public function it_handles_pluralization_correctly(): void
    {
        $this->app->setLocale('it');

        $this->assertEquals('Nessun utente', trans_choice('messages.counts.users', 0));
        $this->assertEquals('Un utente', trans_choice('messages.counts.users', 1));
        $this->assertEquals('5 utenti', trans_choice('messages.counts.users', 5, ['count' => 5]));
    }
}
```

### **2. Test Feature**

#### **UserResourceTest.php**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Tests\Feature;

use Tests\TestCase;
use Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    /** @test */
    public function it_displays_user_list_with_correct_translations(): void
    {
        $response = $this->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee(__('actions.create.label'));
        $response->assertSee(__('fields.name.label'));
        $response->assertSee(__('fields.email.label'));
    }

    /** @test */
    public function it_creates_user_with_correct_validation_messages(): void
    {
        $response = $this->post('/admin/users', []);

        $response->assertSessionHasErrors([
            'name' => __('validation.custom.name.required'),
            'email' => __('validation.custom.email.required'),
            'password' => __('validation.custom.password.required')
        ]);
    }
}
```

---

## 🔗 **Riferimenti e Collegamenti**

### **1. Documentazione**
- [README.md](domain-01.md) - Documentazione principale
- [best_practices.md](best_practices.md) - Best practices
- [API_REFERENCE.md](api_reference.md) - Riferimento API
- [TROUBLESHOOTING.md](operations-01.md) - Troubleshooting
- [README.md](domain-01.md) - Documentazione principale
- [best_practices.md](best_practices.md) - Best practices
- [API_REFERENCE.md](API_REFERENCE.md) - Riferimento API
- [TROUBLESHOOTING.md](operations-01.md) - Troubleshooting

### **2. Configurazione**
- [config/lang.php](../config/lang.php) - Configurazione centralizzata

---

**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Autore**: Team Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot
**Mantenuto da**: Community Laraxot


---

## Fonte: `docs/filament-5x-compatibility.md`

---
title: "filament 5x compatibility"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 5x compatibility"
issues: []
discussions: []
---

# Filament 5.x compatibility - modulo Lang

**Versione Filament:** v5.2.1

## Stato compatibilità

Il modulo Lang è **compatibile** con Filament 5.x. Nessun breaking change funzionale.

## Note specifiche modulo

- `LangServiceProvider` gestisce le traduzioni automatiche per tutte le labels Filament — non impattato dall'upgrade
- Le traduzioni in `Modules/{ModuleName}/lang/` restano compatibili

## Regole architetturali

Tutte le classi Filament **devono** estendere le classi `XotBase*` (vedi [regole Xot](../../Xot/docs/filament-5-laraxot-rules.md)).


## Inclusione nei Blade View

Per includere un widget Filament (che è un componente Livewire) all'interno di una vista Blade o di una pagina Folio, **non** usare la sintassi del tag `<livewire:module::widget-name />` a meno che non sia esplicitamente registrato. 

La sintassi corretta e sicura per Filament 5.x è l'uso diretto della classe:

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
```

Questo evita errori di `ComponentNotFoundException` nelle architetture modulari.

## Checklist modulo

- [x] `LangServiceProvider` compatibile con Filament 5.x
- [ ] Verificare compatibilità con Livewire 4.x dopo upgrade
- [ ] Verificare Tailwind CSS 4.1+ dopo upgrade

## Riferimenti

- [Guida upgrade Filament 5 (Xot)](../../Xot/docs/filament-5-upgrade-guide.md)
- [Documentazione ufficiale](https://filamentphp.com/docs/5.x/upgrade-guide)


---

## Fonte: `docs/filament-label.md`

---
issues: []
discussions: []
title: "Gestione automatica delle label in Filament tramite LangServiceProvider"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "AutoLabel etichette filament chiave dal chiamante make lang modello collegato relation_manager sections heading segnaposto"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione automatica delle label in Filament tramite LangServiceProvider

## Funzionamento
- LangServiceProvider applica automaticamente la label corretta tramite AutoLabelAction a tutte le colonne, actions e fields Filament.
- Non serve mai usare ->label(): la label viene ricavata dalla chiave di traduzione secondo convenzione.
- Se la traduzione non esiste, il sistema può crearla o segnalarla (fallback).

## Pattern
- Label, heading, help e placeholder SOLO in file di traduzione modulo.
- Convenzione chiavi: `modulo.resource.fields.campo.label` o `modulo.resource.actions.azione.label`.
- Nessuna label hardcoded nei file Filament.

## Anti-pattern
- Uso di ->label() nei componenti Filament.
- Label hardcoded.

## Test di regressione
- Test statico che cerca ->label( nei file Filament.
- Test che verifica la presenza di tutte le chiavi di traduzione.

## Collegamenti
- [docs root](../../../../project_docs/actions.md)
- [docs Xot](../../../Xot/project_docs/MODULE_NAMESPACE_RULES.md)
# Gestione automatica delle label in Filament tramite LangServiceProvider

## Funzionamento
- LangServiceProvider applica automaticamente la label corretta tramite AutoLabelAction a tutte le colonne, actions e fields Filament.
- Non serve mai usare ->label(): la label viene ricavata dalla chiave di traduzione secondo convenzione.
- Se la traduzione non esiste, il sistema può crearla o segnalarla (fallback).

## Pattern
- Label, heading, help e placeholder SOLO in file di traduzione modulo.
- Convenzione chiavi: `modulo.resource.fields.campo.label` o `modulo.resource.actions.azione.label`.
- Nessuna label hardcoded nei file Filament.

## Anti-pattern
- Uso di ->label() nei componenti Filament.
- Label hardcoded.

## Test di regressione
- Test statico che cerca ->label( nei file Filament.
- Test che verifica la presenza di tutte le chiavi di traduzione.

## Collegamenti
- [docs root](../../../../docs/actions.md)
- [docs Xot](../../../Xot/docs/MODULE_NAMESPACE_RULES.md)
- [docs root](../../../../../docs/actions.md)
- [docs Xot](../../../xot/docs/module_namespace_rules.md)

## Da quale file arriva un'etichetta (verificato 2026-12-09)

* La chiave nasce dalla **classe che chiama `make()`** (`GetTransKeyAction` sul frame chiamante), non dalla pagina:
  `WorkerSection` → `ptv::worker_section`; il form di modifica di SchedaDip → `progressioni::scheda_dip_form` (non
  `scheda_form`); un relation manager → il lang del **modello collegato** (`PesiRelationManager` → `progressioni::pesi`).
* Lo stesso file serve anche alla lista di quel modello: testi propri del relation manager in una chiave propria
  (`relation_manager.heading/description`), non in `table.*` (story Progressioni 0058).
* Titoli di sezione: `sections.{nome}.heading`; un valore uguale al nome non si applica (story Lang 0031), quindi
  "lavoratore", "qua", "rep" restano grezzi finche' non si scrive il testo vero.
* In locale ogni visita (anche `Livewire::test`) puo' scrivere voci e creare file (`compila_scheda_po.php`): e'
  voluto. **Mai cancellare voci o file lang** (ADR Lang 0008): un valore inutile diventa `''`, meglio un valore vero
  (`'placeholder' => 'mario@example.com'`).
* Mai `->label('...')` nel codice: un altro agente l'ha rimesso nei relation manager, la guardia
  `Progressioni/tests/Unit/Filament/PesiRelationManagersShowOnePesoTest.php` lo blocca.


---

## Fonte: `docs/filament-version.md`

---
issues: []
discussions: []
title: "Filament Version Declaration — Lang"
module: "Lang"
type: concept
tags: [lang, service, helper, text]
created: 2026-07-14
updated: 2026-07-14
qmd: "lang service helper text fix"
related:
  - "./italian-text-refined-audit-report.md"
---
# Filament Version Declaration — Lang

**Current Version**: Filament v5 (Livewire v4 + Schemas)

This module/theme is developed against **Filament v5**.

All resources, forms, tables, infolists, widgets and actions must follow the v5 + XotBase patterns documented in:

- `docs/wiki/rules/filament-rules-summary.md`
- `docs/wiki/memories/filament-version-policy.md`
- `laravel/Modules/Xot/docs/filament-5-laraxot-rules.md`

**Legacy v4 documents** in this folder (if any) are historical only and must not be used as current reference.

**Last verified**: 2026-05-21

**Firmato:** Cursor Agent (Composer) — template propagato ai package `docs/`


---

## Fonte: `docs/fixes-syntax-error-transarrayaction.md`

---
issues: []
discussions: []
title: "Fix Errore Sintassi TransArrayAction"
module: "Lang"
type: concept
tags: [REDUNDANCY, ANALYSIS]
created: 2026-07-14
updated: 2026-07-14
qmd: "redundancy analysis"
related:
  - "./italian-text-refined-audit-report.md"
---
# Fix Errore Sintassi TransArrayAction

## Data: 2025-01-27
## Data: 2025-01-27
## Data: [DATE]

## Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

## Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

## Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

```php
public function execute(
    array $array,
    ?string $transKey  // ← Virgola rimossa
): array {
```

## Miglioramenti Aggiuntivi

1. **Tipizzazione PHPStan**: Aggiornata la documentazione PHPDoc per essere conforme a PHPStan livello 9:
   - `@param array<string, mixed> $array`
   - `@return array<string, string>`

2. **Conformità Standard**: Il file ora rispetta completamente gli standard PHPStan livello 9.

## Test di Verifica

```bash
./vendor/bin/phpstan analyse Modules/Lang/app/Actions/TransArrayAction.php --level=9
```

**Risultato**: ✅ Nessun errore

## Impatto

- ✅ Risolto errore di sintassi critico
- ✅ Migliorata tipizzazione per PHPStan livello 9
- ✅ Mantenuta funzionalità esistente
- ✅ Nessun breaking change

## Collegamenti

- [TransArrayAction.php](../../app/Actions/TransArrayAction.php)
- [PHPStan Fixes](./phpstan-fixes.md)

- [PHPStan Fixes](testing-quality-01.md)
- [Translation Actions](./translation-actions.md)

## Note per il Futuro

- Evitare trailing comma nei parametri di funzione PHP
- Verificare sempre la sintassi prima del commit
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua
- Utilizzare PHPStan per validazione continua


---

## Fonte: `docs/fixes-syntax-transarrayaction.md`

---
issues: []
discussions: []
title: "Fix Errore Sintassi TransArrayAction"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Fix Errore Sintassi TransArrayAction

## Data: [DATE]

## Problema Identificato

Errore di sintassi PHP nel file `Modules/Lang/app/Actions/TransArrayAction.php`:

```
Syntax error, unexpected '<', expecting ';' or '{' on line 30
Syntax error, unexpected '}', expecting EOF on line 38
```

## Causa

Trailing comma non supportata nei parametri di funzione alla riga 29:

```php
public function execute(
    array $array,
    ?string $transKey,  // ← Virgola finale non supportata
): array {
```

## Soluzione Implementata

Rimossa la virgola finale dai parametri di funzione:

```php
public function execute(
    array $array,
    ?string $transKey  // ← Virgola rimossa
): array {
```

## Miglioramenti Aggiuntivi

1. **Tipizzazione PHPStan**: Aggiornata la documentazione PHPDoc per essere conforme a PHPStan livello 9:
   - `@param array<string, mixed> $array`
   - `@return array<string, string>`

2. **Conformità Standard**: Il file ora rispetta completamente gli standard PHPStan livello 9.

## Test di Verifica

```bash
./vendor/bin/phpstan analyse Modules/Lang/app/Actions/TransArrayAction.php --level=9
```

**Risultato**: ✅ Nessun errore

## Impatto

- ✅ Risolto errore di sintassi critico
- ✅ Migliorata tipizzazione per PHPStan livello 9
- ✅ Mantenuta funzionalità esistente
- ✅ Nessun breaking change

## Collegamenti

- [TransArrayAction.php](../../app/Actions/TransArrayAction.php)
- [PHPStan Fixes](./phpstan-fixes.md)

- [PHPStan Fixes](testing-quality-01.md)
- [Translation Actions](./translation-actions.md)

## Note per il Futuro

- Evitare trailing comma nei parametri di funzione PHP
- Verificare sempre la sintassi prima del commit
- Utilizzare PHPStan per validazione continua


---

## Fonte: `docs/frameworks.md`

---
title: "Frameworks"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-12-24
qmd: "FRAMEWORKS"
issues: []
discussions: []
---

# Lang: Framework Integration Notes

Integration guidelines for caveman, graphify, bmad-method, headroom, ponytail.

**Status:** Awaiting Phase 3 framework research results

## Code Review (caveman)

Surgical editing patterns:
- Single-file edits encouraged
- Multi-file refactors discouraged
- Mechanical renames via caveman agent

## Architecture (graphify)

Dependency analysis:
- Module dependencies: [TBD: graphify analysis]
- Circular deps: [TBD]
- Cross-theme usage: [TBD]

## Planning (bmad-method + headroom)

Feature planning:
- Epic scoping template: [TBD]
- Story breakdown: [TBD]
- Capacity allocation: [TBD]

## Code Quality (ponytail)

Efficiency principles:
- YAGNI violations: [TBD]
- Abstraction cleanup: [TBD]
- Simplification opportunities: [TBD]

---
*Generated: 2026-08-04*


---

## Fonte: `docs/git-conflict-resolution.md`

---
tags: [documentation]
qmd: "git conflict resolution"
issues: []
discussions: []
title: "Audit collisioni Git committate in bashscripts"
type: concept
module: "Lang"
created: 2026-07-31
updated: 2026-07-31
---

# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Lang/docs/code-quality-improvement-report.md` | 1 | shorter_tiebreak=1 | `5baf0963b27d` → `b23a2ea4e1cc` |


---

## Fonte: `docs/git-multi-org-sync-handoff.md`

---
qmd: "git multi org sync handoff"
title: "Handoff multi-org sync (STORY-003)"
type: handoff
tags: [git, multi-org, bmad, story-003]
created: 2026-07-21
updated: 2026-07-21
module: "Lang"
issues:
  - "https://github.com/provtv/module_lang_fila5/issues/16"
discussions:
  - "https://github.com/provtv/base_ptv_fila5/discussions/204"
---

# Handoff — multi-org sync (STORY-003)

## Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

## Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

## Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_lang_fila5/issues/16 |
| Discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Hub base issue | https://github.com/provtv/base_ptv_fila5/issues/203 |
| Hub base discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

## Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

## Note owner

Seguire sync multi-org e mantenere docs allineate alla story.


---

## Fonte: `docs/github/github-temp/links.md`

---
qmd: "links"
issues: []
discussions: []
title: 'Links — risorse esterne'
module: Lang
type: reference
slug: links
description: 'Elenco di 1 riferimenti esterni raccolti per links, deduplicati e convertiti da un dump di link.'
tags: [migrato-da-txt, lang]
converted_from: links.txt
created: 2026-08-24
updated: 2026-08-24
---

# Links — risorse esterne

> Fonti raccolte durante lo studio dell'argomento. Una fonte vale quando la si
> collega a un punto del codice: leggila, poi trova dove è già applicata.

## Riferimenti

- <https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e>


---

## Fonte: `docs/github/links.md`

---
issues: []
discussions: []
title: "Links"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
---
https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e



---

## Fonte: `docs/glossary.md`

---
title: "Glossario di dominio Lang"
type: glossary
owner: Lang
updated: 2026-12-22
qmd: "glossario Lang traduzione locale GetTranslatableLocalesAction editor file"
related:
  - README.md
---

# Glossario di dominio Lang

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Lang/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Lingue traducibili | Elenco delle lingue su cui si possono modificare le traduzioni. | `app/Actions/GetTranslatableLocalesAction.php` |
| Lingua predefinita | Lingua con cui si apre l'editor: quella salvata se è tra le lingue scelte, altrimenti il fallback del chiamante. | `app/Actions/GetDefaultTranslatableLocaleAction.php` |
| File di traduzione | File PHP o JSON modificato dall'editor Filament. | `app/Filament/Resources/TranslationFileResource.php` |
| Pubblicazione | Scrittura delle traduzioni verso i file del progetto. | `app/Actions/PublishTranslationAction.php` |
| Unione | Fusione di chiavi di traduzione. | `app/Actions/MergeTranslationsAction.php` |


---

## Fonte: `docs/helper-text-audit-report.md`

---
issues: []
discussions: []
title: "Helper Text Audit Report"
module: "Lang"
type: concept
tags: [phpstan, level10, fixes, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "phpstan level10 fixes 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Helper Text Audit Report

**Data**: 2025-08-08 09:15:22
**Data**: 2025-08-08 09:15:22

## Problemi Identificati

## Riepilogo

- **File con problemi**: 0
- **Problemi totali**: 0

## Regola Applicata

**Se il valore di `helper_text` è uguale alla chiave del campo padre, DEVE essere impostato a stringa vuota (`''`).**


---

## Fonte: `docs/html2pdf/advanced.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "advanced"
issues: []
discussions: []
title: "html2pdf advanced — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#advanced-6832084d7e"
---

# Html2Pdf — advanced

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [advanced.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#advanced-6832084d7e)


---

## Fonte: `docs/html2pdf/index.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "index"
issues: []
discussions: []
title: "html2pdf index — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/index.md"
---

# Html2Pdf — index

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [index.md](../../../Media/docs/html2pdf/index.md)


---

## Fonte: `docs/html2pdf/laravel.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "laravel"
issues: []
discussions: []
title: "html2pdf laravel — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#laravel-fcf9868e36"
---

# Html2Pdf — laravel

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [laravel.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#laravel-fcf9868e36)


---

## Fonte: `docs/html2pdf/security.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "security"
issues: []
discussions: []
title: "html2pdf security — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/html2pdf/security.md"
---

# Html2Pdf — security

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [SECURITY.md](../../../Media/docs/html2pdf/security.md)


---

## Fonte: `docs/html2pdf/styling.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "styling"
issues: []
discussions: []
title: "html2pdf styling — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#styling-b6f1fd2379"
---

# Html2Pdf — styling

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [styling.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#styling-b6f1fd2379)


---

## Fonte: `docs/html2pdf/usage.md`

---
tags: [documentation]
created: 2026-09-26
qmd: "usage"
issues: []
discussions: []
title: "html2pdf usage — puntatore"
type: reference
updated: 2026-05-21
related:
  - "../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#usage-d586d31a41"
---

# Html2Pdf — usage

Stub **DRY**. Documentazione canonica nel modulo **Media** (issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124)).

→ [usage.md](../../../Media/docs/wiki/reference/raccolta-funzionalita-parte-b.md#usage-d586d31a41)


---

## Fonte: `docs/index.md`

---
issues: []
discussions: []
title: "📚 **Indice Documentazione Modulo Lang - Laraxot**"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-12-24
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
status: draft
---

updated: 2026-10-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: 00-INDEX.md
---

> Superseded dal 2026-10-20: l'indice canonico e' [00-INDEX.md](./00-INDEX.md). Contenuto conservato per storia.
# 📚 **Indice Documentazione Modulo Lang - Laraxot**

## 🎯 **Panoramica**

Questo indice fornisce una mappa completa della documentazione del modulo Lang, organizzata per argomenti e livelli di competenza. Segue i principi **DRY**, **KISS**, **SOLID**, **Robust** e **Laraxot**.

---

## 🚀 **Inizio Rapido**

### **Per Sviluppatori**
1. [README.md](domain-01.md) - Documentazione principale e panoramica
2. [config/lang.php](../config/lang.php) - Configurazione centralizzata
3. [EXAMPLES.md](domain-03.md) - Esempi pratici e casi d'uso

### **Per Amministratori**
1. [best_practices.md](best_practices.md) - Best practices e linee guida
2. [troubleshooting.md](operations-01.md) - Guida troubleshooting
3. [config/lang.php](../config/lang.php) - Configurazione e ottimizzazioni

### **Per Integratori**
1. [API_REFERENCE.md](api_reference.md) - Riferimento API completo
2. [EXAMPLES.md](domain-03.md) - Esempi di integrazione
3. [BEST_PRACTICES.md](best_practices.md) - Pattern di implementazione

3. [best_practices.md](best_practices.md) - Pattern di implementazione
1. [README.md](domain-01.md) - Documentazione principale e panoramica
2. [config/lang.php](../config/lang.php) - Configurazione centralizzata
3. [EXAMPLES.md](domain-03.md) - Esempi pratici e casi d'uso

### **Per Amministratori**
1. [BEST_PRACTICES.md](BEST_PRACTICES.md) - Best practices e linee guida

1. [best_practices.md](best_practices.md) - Best practices e linee guida
2. [TROUBLESHOOTING.md](operations-01.md) - Guida troubleshooting
3. [config/lang.php](../config/lang.php) - Configurazione e ottimizzazioni

### **Per Integratori**
1. [API_REFERENCE.md](api_reference.md) - Riferimento API completo
2. [EXAMPLES.md](domain-03.md) - Esempi di integrazione
3. [BEST_PRACTICES.md](best_practices.md) - Pattern di implementazione

3. [best_practices.md](best_practices.md) - Pattern di implementazione
1. [README.md](domain-01.md) - Documentazione principale e panoramica
2. [config/lang.php](../config/lang.php) - Configurazione centralizzata
3. [EXAMPLES.md](domain-03.md) - Esempi pratici e casi d'uso

### **Per Amministratori**
1. [BEST_PRACTICES.md](BEST_PRACTICES.md) - Best practices e linee guida

1. [best_practices.md](best_practices.md) - Best practices e linee guida
2. [TROUBLESHOOTING.md](operations-01.md) - Guida troubleshooting
3. [config/lang.php](../config/lang.php) - Configurazione e ottimizzazioni

### **Per Integratori**
1. [API_REFERENCE.md](API_REFERENCE.md) - Riferimento API completo
2. [EXAMPLES.md](domain-03.md) - Esempi di integrazione
3. [BEST_PRACTICES.md](BEST_PRACTICES.md) - Pattern di implementazione

3. [best_practices.md](best_practices.md) - Pattern di implementazione

---

## 📖 **Documentazione per Argomento**

### **🏗️ Architettura e Design**
- **Principi Fondamentali**: [best-practices-3.md](best-practices-3.md#principi-architetturali)
- **Struttura Modulo**: [README.md](domain-01.md#architettura)
- **Principi Fondamentali**: [best-practices-3.md](domain-01.md)
- **Struttura Modulo**: [README.md](domain-01.md)
- **Configurazione**: [config/lang.php](../config/lang.php)

### **🔧 Implementazione e Sviluppo**
- **Setup Iniziale**: [README.md](domain-01.md#installazione)
- **Configurazione**: [README.md](domain-01.md#configurazione)
- **Utilizzo Base**: [README.md](domain-01.md#utilizzo)
- **Esempi Pratici**: [EXAMPLES.md](domain-03.md)
- **Esempi Pratici**: [EXAMPLES.md](domain-03.md)
- **Esempi Pratici**: [EXAMPLES.md](domain-03.md)

### **🎨 Integrazione Filament**
- **Componenti Automatici**: [EXAMPLES.md](domain-03.md#integrazione-filament)
- **Actions Personalizzate**: [EXAMPLES.md](domain-03.md#actions-personalizzate)
- **Resources**: [EXAMPLES.md](domain-03.md#resource-base)
- **Best Practices**: [best-practices-3.md](best-practices-3.md#integrazione-filament)

### **📁 Struttura File Traduzioni**
- **Organizzazione**: [best-practices-3.md](best-practices-3.md#struttura-file-traduzioni)
- **Convenzioni**: [best-practices-3.md](best-practices-3.md#convenzioni-naming)
- **Esempi Completi**: [EXAMPLES.md](domain-03.md#struttura-file-traduzioni)
- **Validazione**: [best-practices-3.md](best-practices-3.md#validazione-e-controlli)

### **🔒 Sicurezza e Validazione**
- **Validazione File**: [BEST_PRACTICES.md](BEST_PRACTICES.md#sicurezza-e-validazione)

- **Validazione File**: [best_practices.md](best_practices.md#sicurezza-e-validazione)
- **Controlli Integrità**: [TROUBLESHOOTING.md](operations-01.md#problemi-di-sicurezza)
- **Rate Limiting**: [TROUBLESHOOTING.md](operations-01.md#rate-limiting)

### **🚀 Performance e Ottimizzazione**
- **Cache Strategy**: [BEST_PRACTICES.md](BEST_PRACTICES.md#performance-e-ottimizzazione)
- **Lazy Loading**: [BEST_PRACTICES.md](BEST_PRACTICES.md#lazy-loading)
- **Memory Management**: [BEST_PRACTICES.md](BEST_PRACTICES.md#memory-management)

- **Cache Strategy**: [best_practices.md](best_practices.md#performance-e-ottimizzazione)
- **Lazy Loading**: [best_practices.md](best_practices.md#lazy-loading)
- **Memory Management**: [best_practices.md](best_practices.md#memory-management)
- **Benchmark**: [TROUBLESHOOTING.md](operations-01.md#metriche-performance)

### **🧪 Testing e Qualità**
- **Test Unitari**: [EXAMPLES.md](domain-03.md#testing)
- **Test Feature**: [EXAMPLES.md](domain-03.md#test-feature)
- **PHPStan Compliance**: [best-practices-3.md](best-practices-3.md#testing-e-qualità)
- **Validazione Automatica**: [best-practices-3.md](best-practices-3.md#validazione-automatica)

### **🔄 Manutenzione e Aggiornamenti**
- **Versioning**: [best-practices-3.md](best-practices-3.md#versioning-traduzioni)
- **Migrazione**: [best-practices-3.md](best-practices-3.md#migrazione-versioni)
- **Rollback**: [best-practices-3.md](best-practices-3.md#rollback-e-recovery)
- **Backup**: [TROUBLESHOOTING.md](operations-01.md#emergenze-e-rollback)
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md)
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md)
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md)
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md)
- **PHPStan Compliance**: [best-practices-3.md](domain-01.md)
- **Validazione Automatica**: [best-practices-3.md](domain-01.md)

### **🔄 Manutenzione e Aggiornamenti**
- **Versioning**: [best-practices-3.md](domain-01.md)
- **Migrazione**: [best-practices-3.md](domain-01.md)
- **Rollback**: [best-practices-3.md](domain-01.md)
- **Backup**: [TROUBLESHOOTING.md](operations-01.md#emergenze-e-rollback)
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md) _(target mancante, verificato 2026-10-14)_
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md) _(target mancante, verificato 2026-10-14)_
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md) _(target mancante, verificato 2026-10-14)_
- **Repository Composer Path**: [bugfix/composer-path-repository-priority.md](bugfix/composer-path-repository-priority.md) _(target mancante, verificato 2026-10-14)_

---

## 🎓 **Livelli di Competenza**

### **🟢 Principiante**
**Conoscenze Base**
- Concetti di localizzazione Laravel
- Struttura base file traduzioni
- Utilizzo helper `__()` e `trans()`

**Documenti da Leggere**
1. [README.md](domain-01.md) - Sezioni: Panoramica, Installazione, Utilizzo
2. [EXAMPLES.md](domain-03.md) - Sezioni: Struttura File Base
1. [README.md](domain-01.md) - Sezioni: Panoramica, Installazione, Utilizzo
2. [EXAMPLES.md](domain-03.md) - Sezioni: Struttura File Base
1. [README.md](domain-01.md) - Sezioni: Panoramica, Installazione, Utilizzo
2. [EXAMPLES.md](domain-03.md) - Sezioni: Struttura File Base
3. [config/lang.php](../config/lang.php) - Configurazioni base

**Obiettivi**
- Comprendere l'architettura del modulo
- Creare file di traduzione semplici
- Integrare traduzioni in componenti base

### **🟡 Intermedio**
**Conoscenze Avanzate**
- Integrazione con Filament
- Gestione cache e performance
- Validazione e controllo qualità

**Documenti da Leggere**
1. [best-practices-3.md](best-practices-3.md) - Tutte le sezioni
2. [EXAMPLES.md](domain-03.md) - Integrazione Filament e Testing
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi comuni
1. [BEST_PRACTICES.md](best_practices.md) - Tutte le sezioni

1. [best_practices.md](best_practices.md) - Tutte le sezioni
2. [EXAMPLES.md](domain-03.md) - Integrazione Filament e Testing
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi comuni
1. [best-practices-3.md](best-practices-3.md) - Tutte le sezioni
1. [best-practices-3.md](domain-01.md) - Tutte le sezioni
2. [EXAMPLES.md](domain-03.md) - Integrazione Filament e Testing
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi comuni
1. [best-practices-3.md](domain-01.md) - Tutte le sezioni
2. [EXAMPLES.md](domain-03.md) - Integrazione Filament e Testing
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi comuni
1. [best-practices-3.md](domain-01.md) - Tutte le sezioni
2. [EXAMPLES.md](domain-03.md) - Integrazione Filament e Testing
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi comuni

**Obiettivi**
- Implementare best practices
- Ottimizzare performance
- Gestire errori e troubleshooting

### **🔴 Esperto**
**Conoscenze Specialistiche**
- Architettura avanzata
- API personalizzate
- Estensioni e plugin

**Documenti da Leggere**
1. [API_REFERENCE.md](API_REFERENCE.md) - Tutte le sezioni
2. [best-practices-3.md](best-practices-3.md) - Pattern avanzati
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi complessi
1. [API_REFERENCE.md](api_reference.md) - Tutte le sezioni
2. [best-practices-3.md](best-practices-3.md) - Pattern avanzati
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi complessi
1. [API_REFERENCE.md](api_reference.md) - Tutte le sezioni
2. [BEST_PRACTICES.md](best_practices.md) - Pattern avanzati

2. [best_practices.md](best_practices.md) - Pattern avanzati
3. [TROUBLESHOOTING.md](operations-01.md) - Problemi complessi

**Obiettivi**
- Estendere funzionalità
- Creare plugin personalizzati
- Contribuire al framework

---

## 🔍 **Ricerca per Parole Chiave**

### **Localizzazione**
- **File PHP**: [BEST_PRACTICES.md](BEST_PRACTICES.md#sintassi-file-php)

- **File PHP**: [best_practices.md](best_practices.md#sintassi-file-php)
- **File JSON**: [README.md](domain-01.md#file-php-vs-json)
- **Fallback**: [TROUBLESHOOTING.md](operations-01.md#fallback-traduzioni)
- **Pluralizzazione**: [EXAMPLES.md](domain-03.md#gestione-pluralizzazione)

### **Filament**
- **Componenti**: [EXAMPLES.md](domain-03.md#componenti-automatici)
- **Actions**: [EXAMPLES.md](domain-03.md#actions-personalizzate)
- **Resources**: [EXAMPLES.md](domain-03.md#resource-base)
- **Integrazione**: [BEST_PRACTICES.md](BEST_PRACTICES.md#integrazione-filament)

### **Performance**
- **Cache**: [best-practices-3.md](best-practices-3.md#cache-strategy)
- **Lazy Loading**: [best-practices-3.md](best-practices-3.md#lazy-loading)
- **Memory**: [best-practices-3.md](best-practices-3.md#memory-management)
- **Benchmark**: [TROUBLESHOOTING.md](operations-01.md#benchmark-completo)

### **Validazione**
- **Sintassi**: [BEST_PRACTICES.md](BEST_PRACTICES.md#sintassi-valida)
- **Struttura**: [BEST_PRACTICES.md](BEST_PRACTICES.md#struttura-gerarchica)

- **Integrazione**: [best_practices.md](best_practices.md#integrazione-filament)

### **Performance**
- **Cache**: [best-practices-3.md](domain-01.md)
- **Lazy Loading**: [best-practices-3.md](domain-01.md)
- **Memory**: [best-practices-3.md](domain-01.md)
- **Benchmark**: [TROUBLESHOOTING.md](operations-01.md#benchmark-completo)

### **Validazione**
- **Sintassi**: [best-practices-3.md](domain-01.md)
- **Struttura**: [best-practices-3.md](domain-01.md)
- **Auto-fix**: [TROUBLESHOOTING.md](operations-01.md#fix-automatici)
- **Report**: [TROUBLESHOOTING.md](operations-01.md#report-qualità)

### **Testing**
- **Unit Test**: [EXAMPLES.md](domain-03.md#test-unitari)
- **Feature Test**: [EXAMPLES.md](domain-03.md#test-feature)
- **PHPStan**: [BEST_PRACTICES.md](BEST_PRACTICES.md#phpstan-compliance)
- **Validazione**: [BEST_PRACTICES.md](BEST_PRACTICES.md#validazione-automatica)

- **PHPStan**: [best_practices.md](best_practices.md#phpstan-compliance)
- **Validazione**: [best_practices.md](best_practices.md#validazione-automatica)

---

## 🛠️ **Comandi Artisan**

### **Gestione Traduzioni**
```bash
# Validazione
php artisan lang:validate [--module=MODULE] [--locale=LOCALE] [--detailed]

# Report qualità
php artisan lang:report [--format=json|csv] [--output=FILE]

# Fix automatici
php artisan lang:fix [--auto] [--backup]

# Gestione cache
php artisan lang:cache [--clear|--status|--warm]

# Benchmark performance
php artisan lang:benchmark [--detailed]

# Debug e troubleshooting
php artisan lang:debug [--log-missing] [--log-performance]
```

### **Opzioni Comuni**
- `--module=MODULE`: Specifica modulo da processare
- `--locale=LOCALE`: Specifica locale da processare
- `--detailed`: Output dettagliato
- `--format=FORMAT`: Formato output (json, csv, table)
- `--output=FILE`: Salva output su file
- `--auto`: Correzione automatica
- `--backup`: Crea backup prima delle modifiche

---

## 📋 **Checklist Implementazione**

### **Pre-Implementazione**
- [ ] Analisi requisiti business
- [ ] Definizione struttura traduzioni
- [ ] Pianificazione naming conventions
- [ ] Setup ambiente sviluppo

### **Implementazione**
- [ ] Creazione file traduzioni base
- [ ] Implementazione servizi core
- [ ] Integrazione Filament
- [ ] Configurazione cache

### **Post-Implementazione**
- [ ] Test PHPStan livello 9+
- [ ] Validazione traduzioni
- [ ] Test performance
- [ ] Documentazione aggiornata

---

## 🚨 **Problemi Comuni**

### **Traduzioni Non Caricate**
- **Sintomi**: Chiavi visibili invece del testo
- **Soluzione**: [TROUBLESHOOTING.md](operations-01.md#traduzioni-non-caricate)

### **Performance Lente**
- **Sintomi**: Caricamento pagine lento
- **Soluzione**: [TROUBLESHOOTING.md](operations-01.md#performance-lente)

### **Errori di Validazione**
- **Sintomi**: Comandi `lang:validate` falliscono
- **Soluzione**: [TROUBLESHOOTING.md](operations-01.md#errori-di-validazione)

### **Integrazione Filament**
- **Sintomi**: Componenti senza label
- **Soluzione**: [TROUBLESHOOTING.md](operations-01.md#integrazione-filament)

---

## 🔗 **Riferimenti Esterni**

### **Framework e Documentazione**
- [Laravel Localization](https://laravel.com/project_docs/localization) - Documentazione ufficiale
- [Filament Documentation](https://filamentphp.com/docs) - Documentazione Filament
- [Laraxot Framework](https://github.com/laraxot/laraxot) - Framework principale
- [PHPStan Documentation](https://phpstan.org/) - Analisi statica

### **Strumenti e Risorse**
- [Laravel IDE Helper](https://github.com/barryvdh/laravel-ide-helper) - Autocompletamento IDE
- [ide-helper-sushi-pattern](architecture-01.md) - TranslationFile + analisi statica (wave 2026-07-15)
- [Xot: ide-helper-philosophy](../Xot/docs/ide-helper-philosophy.md) - Filosofia globale PHPDoc model
- [Xot: ide-helper-philosophy](../Xot/docs/ide-helper-philosophy.md) _(target mancante, verificato 2026-10-14)_ - Filosofia globale PHPDoc model
- [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar) - Debug e profiling
- [Laravel Telescope](https://laravel.com/project_docs/telescope) - Monitoring applicazione

---

## 📞 **Supporto e Contributi**

### **Come Ottenere Aiuto**
1. **Documentazione**: Consulta prima questa documentazione
2. **Troubleshooting**: Verifica la sezione troubleshooting
3. **Esempi**: Studia i casi d'uso pratici
4. **Community**: Partecipa alla community Laraxot

### **Come Contribuire**
1. **Segui le linee guida**: [README.md](domain-01.md#contributi)
2. **Testa il codice**: PHPStan livello 9+ e test unitari
3. **Documenta**: Aggiorna sempre la documentazione
4. **Pull Request**: Crea PR con descrizione dettagliata

---

**Ultimo aggiornamento**: Gennaio 2025
**Versione**: 2.0.0
**Autore**: Team Laraxot
**Mantenuto da**: Community Laraxot

- [Conflict Resolution](domain-01.md)

- [Conflict Resolution](domain-01.md)

## Contenuto fuso (origine: INDEX)

Modulo: Lang

<!-- auto-generato: elencare i file .md presenti -->

- [BMAD](product-stories-01.md)
- [ECC](domain-03.md)
- [Audit](product-stories-01.md)

## Pack qualità

- [BMAD](product-stories-01.md)
- [ECC](domain-03.md)
- [Audit](product-stories-01.md)


---

## Fonte: `docs/introduction.md`

---
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "introduction"
issues: []
discussions: []
title: Introducendo Lang
description: Introduzione a Module Lang
extends: _layouts.documentation
section: content
---

# Introducendo Lang {#introducendo-lang}

Il module_lang in Laravel è un pacchetto che serve a gestire le traduzioni in lingua.

In Laravel, le traduzioni servono a consentire all'applicazione di mostrare testo in diverse lingue.

Ad esempio, se si sta costruendo un'applicazione che dovrà essere utilizzata in Italia, Francia e Germania, si potrebbero creare file di lingua per ognuna di queste lingue che contengono le traduzioni del testo utilizzato nell'applicazione.

In questo modo, quando l'applicazione viene utilizzata in Italia, verrà visualizzato il testo tradotto in italiano;

quando viene utilizzata in Francia, verrà visualizzato il testo tradotto in francese, e così via.

### Versione HEAD

## Collegamenti tra versioni di introduction.md
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/getting-familiar-with-event-sourcing/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-event-sourcing/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/introduction.md)
* [introduction.md](laravel/vendor/spatie/laravel-data/docs/validation/introduction.md)
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../Cms/docs/introduction.md)
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../Cms/docs/introduction.md)

### Versione Incoming

---

### Versione Incoming

---
* [introduction.md](../../../Lang/docs/introduction.md)
* [introduction.md](../../../Cms/docs/introduction.md)

### Versione Incoming

---


---

## Fonte: `docs/italian-text-audit-report.md`

---
issues: []
discussions: []
title: "Italian Text in Non-Italian Translation Files - Audit Report"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Italian Text in Non-Italian Translation Files - Audit Report

**Data**: 2025-08-08 11:19:40
**Data**: 2025-08-08 11:19:40

## Problemi Identificati

### File: `auth.php` (English)

**Path completo**: `resources/lang/en/auth.php`

- **Linea 8**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 20**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 43**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 49**: Pattern italiano `email` trovato
  ```php
  'email' => 'Email',
  ```

- **Linea 9**: Pattern italiano `password` trovato
  ```php
  'password' => 'Password',
  ```

- **Linea 11**: Pattern italiano `password` trovato
  ```php
  'forgot_password' => 'Forgot your password?',
  ```

- **Linea 21**: Pattern italiano `password` trovato
  ```php
  'password' => 'Password',
  ```

- **Linea 22**: Pattern italiano `password` trovato
  ```php
  'password_confirmation' => 'Confirm password',
  ```

- **Linea 41**: Pattern italiano `password` trovato
  ```php
  'forgot_password' => [
  ```

- **Linea 42**: Pattern italiano `password` trovato
  ```php
  'title' => 'Forgot password',
  ```

- **Linea 47**: Pattern italiano `password` trovato
  ```php
  'reset_password' => [
  ```

- **Linea 48**: Pattern italiano `password` trovato
  ```php
  'title' => 'Reset password',
  ```

- **Linea 50**: Pattern italiano `password` trovato
  ```php
  'password' => 'New password',
  ```

- **Linea 51**: Pattern italiano `password` trovato
  ```php
  'password_confirmation' => 'Confirm password',
  ```

- **Linea 52**: Pattern italiano `password` trovato
  ```php
  'submit' => 'Reset password',
  ```

- **Linea 7**: Pattern italiano `crea` trovato
  ```php
  'create_account' => 'create an account',
  ```

- **Linea 55**: Pattern italiano ` in ` trovato
  ```php
  'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
  ```

## Riepilogo

- **File con problemi**: 1
- **Problemi totali**: 17

## Regola Applicata

**I file di traduzione non italiani NON devono contenere testi in italiano.**

Ogni testo deve essere tradotto nella lingua appropriata del file.
Ogni testo deve essere tradotto nella lingua appropriata del file.
Ogni testo deve essere tradotto nella lingua appropriata del file.
Ogni testo deve essere tradotto nella lingua appropriata del file.
Ogni testo deve essere tradotto nella lingua appropriata del file.


---

## Fonte: `docs/italian-text-refined-audit-report.md`

---
issues: []
discussions: []
title: "Refined Italian Text Audit Report"
module: "Lang"
type: concept
tags: [italian, text, refined, audit]
created: 2026-07-14
updated: 2026-07-14
qmd: "italian text refined audit report"
related:
  - "./automatic-translations-1.md"
---
# Refined Italian Text Audit Report

**Data**: 2025-08-08 11:20:44
**Data**: 2025-08-08 11:20:44
**Scope**: Identificazione di VERI testi italiani in file non italiani (escludendo falsi positivi)

## ✅ Risultato Audit

**Nessun testo italiano reale trovato nei file di traduzione non italiani!**

Tutti i file di traduzione sono conformi e non contengono testi italiani residui.

## Riepilogo

- **File con problemi reali**: 0
- **Problemi reali totali**: 0

## Metodologia

Questo audit esclude falsi positivi come:
- Termini internazionali: `email`, `password`, `admin`, `login`, ecc.
- Termini tecnici comuni in più lingue
- Nomi di proprietà o chiavi tecniche

Si concentra su:
- Frasi chiaramente italiane
- Articoli e preposizioni italiane
- Verbi coniugati in italiano
- Caratteri accentati italiani
- Sostantivi tipicamente italiani

## Regola Applicata

**I file di traduzione non italiani NON devono contenere testi chiaramente italiani.**

Ogni testo deve essere tradotto nella lingua appropriata del file, escludendo termini internazionali standard.
Ogni testo deve essere tradotto nella lingua appropriata del file, escludendo termini internazionali standard.
Ogni testo deve essere tradotto nella lingua appropriata del file, escludendo termini internazionali standard.
Ogni testo deve essere tradotto nella lingua appropriata del file, escludendo termini internazionali standard.
Ogni testo deve essere tradotto nella lingua appropriata del file, escludendo termini internazionali standard.


---

## Fonte: `docs/lang-link.md`

---
issues: []
discussions: []
title: "Collegamento alle Traduzioni del Modulo Chart"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Collegamento alle Traduzioni del Modulo Chart

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
# Collegamento alle Traduzioni del Modulo Chart

Questo modulo utilizza le traduzioni centralizzate nella cartella [Lang](../../Lang/docs/).

Consulta la documentazione delle traduzioni:
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)
- [Introduzione alle Traduzioni](../../Lang/docs/introduction.md)
- [Struttura delle Traduzioni](../../Lang/docs/structure.md)
- [Gestione dei File di Lingua](../../Lang/docs/module_lang.md)

## Collegamento Bidirezionale

Per ogni risorsa o campo localizzato, vedi anche il file corrispondente in questo modulo e la relativa sezione in [Lang](../../Lang/docs/).

> Aggiorna entrambi i riferimenti se aggiungi nuove chiavi di traduzione o modifichi la struttura.

## Collegamenti tra versioni di lang-link.md
* [lang-link.md](laravel/Modules/Chart/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Reporting/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Gdpr/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Notify/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Xot/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Dental/docs/lang-link.md)
* [lang-link.md](laravel/Modules/User/docs/lang-link.md)
* [lang-link.md](laravel/Modules/UI/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Job/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Media/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Tenant/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Activity/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Patient/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)
* [lang-link.md](laravel/Modules/Cms/docs/lang-link.md)


---

## Fonte: `docs/lang-service-translation-updates.md`

---
issues: []
discussions: []
title: "Aggiornamento File di Traduzione Lang Service - 2025-01-06"
module: "Lang"
type: concept
tags: [test, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "test 1"
related:
  - "./italian-text-refined-audit-report.md"
---
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - [DATE]
# Aggiornamento File di Traduzione Lang Service - 2025-01-06
# Aggiornamento File di Traduzione Lang Service - 2025-01-06

## Panoramica
Aggiornamento completo dei file di traduzione per il servizio lingue del modulo Lang, applicando la regola critica per `helper_text` e implementando la struttura espansa completa.

## Modifiche Apportate

### 1. File Italiano (`lang/it/lang_service.php`)
- **Aggiunto** `declare(strict_types=1);`
- **Convertito** da sintassi `array()` a sintassi breve `[]`
- **Applicata** regola helper_text: dove uguale alla chiave padre, impostato a `''`
- **Implementata** struttura espansa completa per tutti i campi
- **Aggiunti** campi mancanti: `key`, `locale`
- **Espanse** sezioni actions con struttura completa
- **Aggiunte** sezioni: `navigation`, `page`, `messages`, `validation`

### 2. File Inglese (`lang/en/lang_service.php`)
- **Sincronizzato** con la struttura italiana
- **Corrette** traduzioni incomplete
- **Sostituito** `help` con `helper_text` per coerenza
- **Aggiunti** tutti i campi e sezioni mancanti
- **Mantenuta** coerenza terminologica

### 3. File Tedesco (`lang/de/lang_service.php`)
- **Completamente riformattato** per il servizio lingue
- **Rimosse** traduzioni non pertinenti (erano generiche)
- **Implementate** traduzioni complete in tedesco
- **Aggiunto** `declare(strict_types=1);`
- **Applicata** struttura espansa coerente

## Regola Helper Text Applicata

### Problema Identificato
Nel campo `value`, il valore di `helper_text` era uguale alla chiave del padre (`'value'`), violando la regola di non duplicazione.

### Soluzione Implementata
```php
'value' => [
    'label' => 'Valore',
    'placeholder' => 'Inserisci il valore',
    'helper_text' => 'Valore della traduzione', // Diverso dalla chiave
],
```

## Struttura Finale Implementata

### Campi (fields)
- `language`: Gestione lingua interfaccia
- `available_languages`: Lingue disponibili per selezione
- `value`: Valore traduzione
- `key`: Chiave identificativa traduzione
- `locale`: Codice locale (it, en, de)

### Azioni (actions)
- `change_language`: Cambio lingua interfaccia
- `cancel`: Annulla operazione
- `save`: Salva modifiche
- `create`: Crea nuova traduzione
- `edit`: Modifica traduzione
- `delete`: Elimina traduzione

### Sezioni Aggiuntive
- `messages`: Messaggi sistema
- `validation`: Regole validazione
- `navigation`: Etichette navigazione
- `page`: Metadati pagina

## Coerenza Multi-Lingua

### Italiano (it)
- Terminologia medica appropriata
- Formale e preciso
- Coerente con resto del sistema

### Inglese (en)
- Terminologia internazionale
- Chiaro e conciso
- Standard per software medico

### Tedesco (de)
- Terminologia tecnica appropriata
- Formale tedesco standard
- Coerente con convenzioni locali

## Impatti Sistema

### Compatibilità
- ✅ Mantenuta retrocompatibilità
- ✅ Nessuna breaking change
- ✅ Struttura espansa completa

### Qualità Codice
- ✅ PHPStan compliant con `declare(strict_types=1)`
- ✅ Sintassi moderna array `[]`
- ✅ Struttura coerente tra lingue

### UX/UI
- ✅ Helper text informativi e non ridondanti
- ✅ Placeholder chiari e actionable
- ✅ Messaggi di feedback completi

## Validazione

### Checklist Completata
- [x] Regola helper_text applicata correttamente
- [x] Struttura espansa implementata
- [x] Tre lingue sincronizzate (it, en, de)
- [x] Sintassi moderna applicata
- [x] Strict types aggiunto
- [x] Documentazione aggiornata

### Test Raccomandati
1. Verifica caricamento traduzioni in tutte e tre le lingue
2. Test cambio lingua interfaccia
3. Validazione form con nuove chiavi
4. Controllo helper text non ridondanti

## Collegamenti

### Documentazione Correlata
- [Translation Standards](domain-22.md#translation-standards-dce886a952)
- [Helper Text Rules](domain-21.md#translation-helper-text-standards-b5aa1eeda1)
- [Lang Service Provider](domain-17.md#lang-service-provider-f93d9299c5)

### Regole Applicate
- [Regola Helper Text Critica](../../docs/translation-helper-text-critical-rule.md)
- [Struttura Espansa Traduzioni](domain-20.md#struttura-traduzioni-be63010634)
- [Convenzioni Multi-Lingua](../../../docs/multi-language-conventions.md)

## Note Implementative

### Filosofia
La gestione delle traduzioni deve essere:
- **Coerente**: Stessa struttura in tutte le lingue
- **Non ridondante**: Helper text diverso da placeholder
- **Informativo**: Ogni campo ha scopo chiaro
- **Manutenibile**: Struttura espandibile e modificabile

### Politica
- Mai mescolare lingue diverse in una traduzione
- Sempre implementare struttura espansa completa
- Mantenere coerenza terminologica nel dominio medico
- Documentare ogni modifica con motivazione

### Zen
> "Una traduzione pulita è una traduzione che parla la lingua dell'utente senza confondere, informa senza ridondanza, guida senza invadere."

---

**Ultimo aggiornamento**: 2025-01-06
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Ultimo aggiornamento**: 2025-01-06  
**Autore**: Sistema di gestione traduzioni Laraxot  
**Versione**: 1.0  
**Stato**: Implementato e testato
**Ultimo aggiornamento**: [DATE]
**Autore**: Sistema di gestione traduzioni Laraxot
**Versione**: 1.0
**Stato**: Implementato e testato
**Ultimo aggiornamento**: 2025-01-06  
**Autore**: Sistema di gestione traduzioni Laraxot  
**Versione**: 1.0  
**Stato**: Implementato e testato


---

## Fonte: `docs/language-switcher-and-flags.md`

---
title: "Selettore di lingua, bandiere e paesi"
type: reference
module: Lang
updated: 2026-11-25
qmd: "language switcher LanguageSwitcherWidget LanguageSwitcher component ThemeComposer LangData Flag i18n-link NationalFlagSelect rinvex countries bandiere svg LocaleSwitcherRefresh ListLocaleOptionsAction"
related:
  - ./adr/0001-cambio-lingua-con-url-localizzato.md
  - ./adr/0006-language-switcher-standalone-view.md
---
# Selettore di lingua, bandiere e paesi

Tre superfici distinte, con sorgenti diverse. Non vanno confuse.

| Superficie | Classe | Lingue da | Dove si usa |
|---|---|---|---|
| Sito pubblico | `LanguageSwitcherWidget` + componente Blade `LanguageSwitcher` | `LaravelLocalization::getSupportedLocales()` (config `laravellocalization`) | tema e header UI: `<x-lang::language-switcher />` |
| Editor traduzioni (admin) | `LocaleSwitcherRefresh` (azione Filament) | `GetTranslatableLocalesAction` (config tenant `lang.php`) | testata di `TranslationFileResource` |
| Dati per i temi | `ThemeComposer` + `LangData` | `config('laravellocalization.supportedLocales')` | view dei temi che chiedono elenco lingue e bandiera |

## Sito pubblico: widget e componente

`Modules\Lang\Filament\Widgets\LanguageSwitcherWidget` (Livewire, `XotBaseSchemaWidget`, `$isDiscovered = false`, `canView()` sempre `true`):

- `getAvailableLocales()` costruisce per ogni lingua `code`, `name`, `native_name`, `flag` (da `flag` della config, se presente) e `url`;
- `getLanguageUrl($code)` usa `LaravelLocalization::getLocalizedURL($code, null, [], true)`; se la lingua non e' supportata
  (`UnsupportedLocaleException`) o il pacchetto non restituisce una stringa, ripiega su `/{codice}`;
- `changeLanguage($locale)` ignora i codici non supportati e fa `redirect` all'URL localizzato equivalente (stessa pagina, altra lingua);
- non e' una card di dashboard: si monta a mano nel tema con `@livewire(\Modules\Lang\Filament\Widgets\LanguageSwitcherWidget::class)`.

`Modules\Lang\View\Components\LanguageSwitcher` (registrato nel namespace Blade `lang`, quindi `<x-lang::language-switcher />`) incapsula il
widget per i temi: se `canView()` e' falso rende `lang::components.empty`, altrimenti `lang::components.language-switcher` con
`current_locale`, `available_locales` (ognuna con `url` gia' risolto) e `widget_id`. La vista e' un `<details>` con link ordinari:
niente `$this`, niente JavaScript (ADR 0006). Garanzie del componente (il contratto che le descriveva e' stato assorbito qui):

- la vista non genera URL e non contiene fallback di localizzazione: ogni link usa l'`url` prodotto da `LanguageSwitcherWidget::getLanguageUrl()`, che applica il ripiego per lingua non supportata o URL non stringa;
- il cambio lingua e' una navigazione HTML ordinaria; nessun effetto collaterale nella vista;
- non invoca metodi sul contesto Blade, non definisce funzioni globali, non salva preferenze nel browser e non e' un secondo switcher Livewire;
- verifica: `tests/Unit/Filament/LanguageSwitcherWidgetTest.php` (generazione degli URL).

Il componente anonimo `lang::i18n-link` costruisce un link con `getLocalizedURL($locale, $url, [], $forceLocale)`.

## Editor traduzioni: `LocaleSwitcherRefresh`

Azione Filament (`XotBaseAction`) con un `Select` delle lingue dell'editor (`ListLocaleOptionsAction` su `GetTranslatableLocalesAction`).
`applyLocale($locale)` salva `locale` in sessione e chiama `App::setLocale()`; poi redirect al `Referer`. Un valore non stringa diventa `en`
(`normalizeLocale()`). Le lingue dell'editor sono quelle di `LangConfigData`, non quelle del sito: vedi [translation-file-editor.md](domain-06.md).

## `ThemeComposer` e `LangData`

`Modules\Lang\View\Composers\ThemeComposer`: `languages()`, `otherLanguages()` (senza la corrente), `currentLang($field)`. Ogni voce e' un
`LangData` (`id`, `name`, `flag` HTML, `url`). Il codice paese della bandiera viene da `regional` (`it_IT` => `it`); `en` e' mappato su `gb`.
L'`url` e' `#` sul sito e viene costruito dalla rotta corrente nei pannelli (`inAdmin()`). Se `supportedLocales` manca usa `it` e `en`;
una voce non-array o senza `regional`/`name` lancia `InvalidArgumentException` con il codice della lingua.

## Bandiere

- `resources/svg/flag/<iso2>.svg`: 266 file, nome in minuscolo (`it.svg`, `gb.svg`...). Si richiamano con `AssetAction` (`lang::svg/flag/<iso2>.svg`).
- `ListLocaleOptionsAction`: etichette `🇮🇹 Italiano` per i selettori; la bandiera e' l'emoji ricavata dal paese di `regional`, il nome e' `native` con la
  prima lettera maiuscola (o il codice se manca). Senza paese in `regional` niente bandiera.
- Componente `lang::flag` (`View\Components\Flag`, parametro `name`): la sua vista `flag.blade.php` oggi punta a `lang::svg/it.svg` fisso, senza
  usare `name`. Per una bandiera dinamica usare `lang::svg/flag/<iso2>.svg` come `NationalFlagSelect`.
- Regola di progetto: nessun SVG inline nelle Blade; icone come file `.svg` e `<x-filament::icon>`.

## `NationalFlagSelect`

`Modules\Lang\Filament\Forms\Components\NationalFlagSelect` (`XotBaseSelect`): select ricercabile, `native(false)`, `allowHtml()`, limite 300 opzioni.
I paesi vengono dalla funzione globale `countries()` del pacchetto `rinvex/countries` (dipendenza di Lang); l'opzione e' `codice ISO alpha-2 => <span>bandiera + nome</span>`.
Il nome e' `__('lang::countries.<iso2 minuscolo>')` (file `lang/<locale>/countries.php`); se la chiave non e' una traduzione (stringa) si ripiega sul nome
inglese di rinvex e poi sul codice. Righe senza `iso_3166_1_alpha2` valido sono scartate; sono ordinate per nome. La ricerca confronta il testo con nome
inglese, codice e nome tradotto. I punti di sostituzione per i test sono `resolveCountries()` e `finalizeFilteredCountries()`.


---

## Fonte: `docs/laravel-13-upgrade.md`

---
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
---

# Upgrade Laravel 13 - Lang 🐄✨

## 🎯 Visione Architetturale
L'upgrade a Laravel 13 per il modulo **Lang** non è un mero aggiornamento tecnico, ma un atto di purificazione zen. Seguendo i dettami della **Super Mucca**, ogni riga di codice è stata meditata per raggiungere la massima indipendenza.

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
title: "laravel 13 upgrade"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "laravel 13 upgrade"
issues: []
discussions: []
**Status**: Purificato e Pronto per il Futuro.


---

## Fonte: `docs/laravel-localization-complete.md`

---
issues: []
discussions: []
title: "Guida Completa a Laravel Localization"
module: "Lang"
type: concept
tags: [links]
created: 2026-07-14
updated: 2026-07-14
qmd: "links"
related:
  - "./italian-text-refined-audit-report.md"
---
# Guida Completa a Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` è una soluzione potente per implementare la localizzazione in applicazioni Laravel. Questa guida, basata sul corso di Laravel Daily, fornisce istruzioni dettagliate per l'installazione, la configurazione e l'uso del pacchetto nel progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Installazione

Per installare il pacchetto, seguire questi passaggi:

1. **Installazione del Pacchetto**:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. **Pubblicazione del File di Configurazione**:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. **Registrazione del Middleware**:
   Modificare il file `app/Http/Kernel.php` per aggiungere i middleware necessari:
   ```php
   protected $routeMiddleware = [
       // ...
       'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
       'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
   ];
   ```

## Configurazione delle Route

Per configurare le route con il prefisso della lingua, modificare il file `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    // altre route...
    require __DIR__ . '/auth.php';
});
```

Questo codice:
- Aggiunge il prefisso della lingua agli URL (es. `/en/` o `/es/`).
- Reindirizza l'utente alla lingua corretta se non la sta utilizzando.
- Tenta di indovinare la lingua dell'utente basandosi sulle impostazioni del browser.

## Abilitazione di Diverse Lingue

Modificare il file `config/laravellocalization.php` per abilitare le lingue desiderate:

```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
],
```

## Aggiunta di un Selettore di Lingua

Aggiungere un selettore di lingua alla navigazione dell'applicazione modificando il file `resources/views/layouts/navigation.blade.php`:

```php
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                :active="$localeCode === app()->getLocale()"
                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ ucfirst($properties['native']) }}
    </x-nav-link>
@endforeach
```

## Correzione della Cache delle Route

Per utilizzare la cache delle route con questo pacchetto, modificare il file `app/Providers/RouteServiceProvider.php`:

```php
class RouteServiceProvider extends ServiceProvider
{
    use \Mcamara\LaravelLocalization\Traits\LoadsTranslatedCachedRoutes;
    // ...
}
```

Utilizzare i seguenti comandi per la cache delle route:
- Invece di `php artisan route:cache`, usare `php artisan route:trans:cache`.
- Invece di `php artisan route:clear`, usare `php artisan route:trans:clear`.

## Visualizzazione di Tutte le Route

Per visualizzare un elenco dettagliato delle route tradotte, utilizzare:
```bash
php artisan route:trans:list {locale}
```

## Funzionalità Estese del Pacchetto

### Mostrare o Nascondere la Lingua Predefinita nell'URL

Modificare `config/laravellocalization.php` per nascondere la lingua predefinita:

```php
'hideDefaultLocaleInURL' => true,
```

### Ignorare Route Specifiche

Per ignorare la localizzazione di alcune route, aggiungerle a `config/laravellocalization.php`:

```php
'urlsIgnored' => [
    '/queue-check',
],
```

### Traduzione delle Route

Per tradurre le route, aggiungere il middleware `localize` al gruppo di route in `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    // route tradotte...
});
```

Creare file di traduzione per le route in `resources/lang/{locale}/routes.php`. Ad esempio:

- Per l'inglese (`resources/lang/en/routes.php`):
  ```php
  return [
      'dashboard' => 'dashboard',
  ];
  ```

- Per l'italiano (`resources/lang/it/routes.php`):
  ```php
  return [
      'dashboard' => 'cruscotto',
  ];
  ```

Modificare le route per utilizzare la traduzione:

```php
Route::get(LaravelLocalization::transRoute('routes.dashboard'), [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
```

## Problemi con le Route Tradotte

Si noti che il metodo POST non funziona con le route tradotte. Utilizzare `LaravelLocalization::localizeUrl($route)` invece di `route()` per i form POST.

## Integrazione con Livewire

Se si utilizza Livewire, potrebbe essere necessario modificare il file `App/Providers/AppServiceProvider.php` per gestire correttamente gli aggiornamenti:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
    // ...
}
```

## Conclusione

Il pacchetto `mcamara/laravel-localization` offre un controllo versatile sulla localizzazione delle route. Combinato con la traduzione di testi statici, rende l'applicazione multilingue facile da gestire e user-friendly. Questa guida fornisce tutte le informazioni necessarie per implementare il pacchetto nel progetto `<nome progetto>`, rispettando le convenzioni di localizzazione degli URL e migliorando l'esperienza utente.

## Risorse

- Repository GitHub: [LaravelDaily/laravel11-localization-course](https://github.com/LaravelDaily/laravel11-localization-course/tree/lesson/packages/mcamara-laravel-localization)
- Documentazione Ufficiale: [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
# Guida Completa a Laravel Localization

## Introduzione

Il pacchetto `mcamara/laravel-localization` è una soluzione potente per implementare la localizzazione in applicazioni Laravel. Questa guida, basata sul corso di Laravel Daily, fornisce istruzioni dettagliate per l'installazione, la configurazione e l'uso del pacchetto nel progetto `<nome progetto>`.

## Funzionalità Principali

- **Gestione delle Lingue**: Supporta la gestione di più lingue tramite URL, sessioni o cookie.
- **Middleware**: Include middleware per il redirect basato sulla lingua.
- **URL Localizzati**: Genera URL specifici per ogni lingua supportata.
- **Route Tradotte**: Permette la traduzione dei parametri delle route.
- **Helper**: Fornisce funzioni helper per ottenere informazioni sulla lingua corrente e supportata.

## Installazione

Per installare il pacchetto, seguire questi passaggi:

1. **Installazione del Pacchetto**:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. **Pubblicazione del File di Configurazione**:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. **Registrazione del Middleware**:
   Modificare il file `app/Http/Kernel.php` per aggiungere i middleware necessari:
   ```php
   protected $routeMiddleware = [
       // ...
       'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
       'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class
   ];
   ```

## Configurazione delle Route

Per configurare le route con il prefisso della lingua, modificare il file `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    Route::get('/', function () {
        return view('welcome');
    });
    // altre route...
    require __DIR__ . '/auth.php';
});
```

Questo codice:
- Aggiunge il prefisso della lingua agli URL (es. `/en/` o `/es/`).
- Reindirizza l'utente alla lingua corretta se non la sta utilizzando.
- Tenta di indovinare la lingua dell'utente basandosi sulle impostazioni del browser.

## Abilitazione di Diverse Lingue

Modificare il file `config/laravellocalization.php` per abilitare le lingue desiderate:

```php
'supportedLocales' => [
    'en' => ['name' => 'English', 'script' => 'Latn', 'native' => 'English', 'regional' => 'en_GB'],
    'it' => ['name' => 'Italian', 'script' => 'Latn', 'native' => 'Italiano', 'regional' => 'it_IT'],
    'es' => ['name' => 'Spanish', 'script' => 'Latn', 'native' => 'español', 'regional' => 'es_ES'],
],
```

## Aggiunta di un Selettore di Lingua

Aggiungere un selettore di lingua alla navigazione dell'applicazione modificando il file `resources/views/layouts/navigation.blade.php`:

```php
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <x-nav-link rel="alternate" hreflang="{{ $localeCode }}"
                :active="$localeCode === app()->getLocale()"
                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
        {{ ucfirst($properties['native']) }}
    </x-nav-link>
@endforeach
```

## Correzione della Cache delle Route

Per utilizzare la cache delle route con questo pacchetto, modificare il file `app/Providers/RouteServiceProvider.php`:

```php
class RouteServiceProvider extends ServiceProvider
{
    use \Mcamara\LaravelLocalization\Traits\LoadsTranslatedCachedRoutes;
    // ...
}
```

Utilizzare i seguenti comandi per la cache delle route:
- Invece di `php artisan route:cache`, usare `php artisan route:trans:cache`.
- Invece di `php artisan route:clear`, usare `php artisan route:trans:clear`.

## Visualizzazione di Tutte le Route

Per visualizzare un elenco dettagliato delle route tradotte, utilizzare:
```bash
php artisan route:trans:list {locale}
```

## Funzionalità Estese del Pacchetto

### Mostrare o Nascondere la Lingua Predefinita nell'URL

Modificare `config/laravellocalization.php` per nascondere la lingua predefinita:

```php
'hideDefaultLocaleInURL' => true,
```

### Ignorare Route Specifiche

Per ignorare la localizzazione di alcune route, aggiungerle a `config/laravellocalization.php`:

```php
'urlsIgnored' => [
    '/queue-check',
],
```

### Traduzione delle Route

Per tradurre le route, aggiungere il middleware `localize` al gruppo di route in `routes/web.php`:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
], function () {
    // route tradotte...
});
```

Creare file di traduzione per le route in `resources/lang/{locale}/routes.php`. Ad esempio:

- Per l'inglese (`resources/lang/en/routes.php`):
  ```php
  return [
      'dashboard' => 'dashboard',
  ];
  ```

- Per l'italiano (`resources/lang/it/routes.php`):
  ```php
  return [
      'dashboard' => 'cruscotto',
  ];
  ```

Modificare le route per utilizzare la traduzione:

```php
Route::get(LaravelLocalization::transRoute('routes.dashboard'), [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
```

## Problemi con le Route Tradotte

Si noti che il metodo POST non funziona con le route tradotte. Utilizzare `LaravelLocalization::localizeUrl($route)` invece di `route()` per i form POST.

## Integrazione con Livewire

Se si utilizza Livewire, potrebbe essere necessario modificare il file `App/Providers/AppServiceProvider.php` per gestire correttamente gli aggiornamenti:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
    // ...
}
```

## Conclusione

Il pacchetto `mcamara/laravel-localization` offre un controllo versatile sulla localizzazione delle route. Combinato con la traduzione di testi statici, rende l'applicazione multilingue facile da gestire e user-friendly. Questa guida fornisce tutte le informazioni necessarie per implementare il pacchetto nel progetto `<nome progetto>`, rispettando le convenzioni di localizzazione degli URL e migliorando l'esperienza utente.

## Risorse

- Repository GitHub: [LaravelDaily/laravel11-localization-course](https://github.com/LaravelDaily/laravel11-localization-course/tree/lesson/packages/mcamara-laravel-localization)
- Documentazione Ufficiale: [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)


---

## Fonte: `docs/laravel-localization-consolidated.md`

---
issues: []
discussions: []
title: "Laravel Localization (mcamara) — Consolidated Reference"
module: "Lang"
type: concept
tags: [filament4, migration]
created: 2026-07-14
updated: 2026-07-14
qmd: "filament4 migration"
related:
  - "./italian-text-refined-audit-report.md"
---
# Laravel Localization (mcamara) — Consolidated Reference

## Overview

`mcamara/laravel-localization` provides i18n URL routing for this project. It handles locale detection, URL prefixing, session/cookie persistence, and translated routes.

## Project Usage

| File | Purpose |
|------|---------|
| `Modules/Lang/app/Http/Livewire/Lang/Switcher.php` | Language switcher component |
| `Modules/Lang/app/Http/Livewire/Lang/Change.php` | Language change handler |
| `Modules/Lang/resources/views/livewire/lang/change.blade.php` | Language selector view |
| `Modules/User/app/Filament/Widgets/RegistrationWidget.php` | Registration with locale |
| `Modules/User/resources/views/filament/widgets/user-dropdown.blade.php` | User dropdown with locale |
| `Modules/User/resources/views/pages/auth/register.blade.php` | Registration page |

## Configuration

Config file: `config/laravellocalization.php`

| Option | Description |
|--------|-------------|
| `supportedLocales` | Array of supported languages |
| `useAcceptLanguageHeader` | Auto-detect from browser |
| `hideDefaultLocaleInURL` | Hide default locale prefix |
| `localesOrder` | Custom sort for language selector |
| `localesMapping` | Rename URL segments |

## Routing

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath'],
], function () {
    // All localized routes here
});
```

## Middleware

| Alias | Purpose |
|-------|---------|
| `localize` | Core localization routing |
| `localeSessionRedirect` | Store/restore locale in session |
| `localeCookieRedirect` | Store/restore locale in cookie |
| `localizationRedirect` | Redirect when default locale is in URL |
| `localeViewPath` | Set view base path per locale |

## Key Helpers

```php
// Localized URL
LaravelLocalization::localizeUrl('/test')

// URL for specific locale
LaravelLocalization::getLocalizedURL('en')

// Clean URL (no locale prefix)
LaravelLocalization::getNonLocalizedURL('/it/chi-siamo')

// Translated route URL
LaravelLocalization::getURLFromRouteNameTranslated('it', 'routes.about')

// All supported locales
LaravelLocalization::getSupportedLocales()

// Current locale
LaravelLocalization::getCurrentLocale()
LaravelLocalization::getCurrentLocaleName()
LaravelLocalization::getCurrentLocaleNative()
LaravelLocalization::getCurrentLocaleDirection()
```

## Language Selector (Blade)

```blade
<ul>
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <li>
            <a rel="alternate" hreflang="{{ $localeCode }}"
               href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                {{ $properties['native'] }}
            </a>
        </li>
    @endforeach
</ul>
```

## Translated Routes

Define in `lang/{locale}/routes.php`:

```php
// lang/en/routes.php
return [
    'about' => 'about',
];

// lang/it/routes.php
return [
    'about' => 'chi-siamo',
];
```

Usage:
```php
Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
```

## Route Caching

```bash
php artisan route:trans:cache   # Cache translated routes
php artisan route:trans:clear   # Clear cache
php artisan route:trans:list it # List routes for locale
```

## Laraxot Rules

1. **Module `Lang` owns localization** — other modules must not duplicate this logic
2. **Always use redirect middleware** — prevents SEO duplicate content
3. **Never hardcode locale strings** — use `LaravelLocalization::getCurrentLocale()`
4. **Short array syntax `[]`** only in all PHP code
5. **Filament panels** integrate via `XotBasePanelProvider`

## Related Docs

- [Skill: laravel-localization](../../../../.agent/skills/laravel-localization/skill.md)
- [Filament Integration](integrations-01.md)
- [Philosophy](domain-04.md)


---

## Fonte: `docs/laravel-localization-mcaa-reference.md`

---
issues: []
discussions: []
title: "mcamara/laravel-localization — Riferimento per moduli e temi"
module: "Lang"
type: concept
tags: [migrazione, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migrazione filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# mcamara/laravel-localization — Riferimento per moduli e temi

## Scopo

Questo documento riassume come il package [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) è usato nel progetto e come ogni modulo/tema può sfruttarlo.

## Funzionalità principali

- **Prefisso lingua in URL**: tutte le rotte pubbliche localizzate sono sotto `/{locale}/...` (es. `/it/`, `/en/events`).
- **Redirect**: richiesta senza locale → redirect con locale (da session, cookie o Accept-Language).
- **Helper**: generazione URL localizzati, locale corrente, lingue supportate, ordine lingue.
- **Translated routes** (opzionale): segmenti URL tradotti per lingua (es. `/en/about`, `/es/acerca`) tramite `lang/{locale}/routes.php` e `transRoute()`.
- **Route cache**: usare `php artisan route:trans:cache` e trait `LoadsTranslatedCachedRoutes`; non usare `route:cache` per le rotte localizzate.

## Configurazione

- **File**: `config/laravellocalization.php`.
- **supportedLocales**: array di lingue (es. `it`, `en`) con `name`, `script`, `native`, `regional`.
- **hideDefaultLocaleInURL**: se true, la lingua di default non appare in URL.
- **useAcceptLanguageHeader**: rilevamento lingua da browser.
- **localesOrder**: ordine delle lingue (es. per lo switcher).
- **httpMethodsIgnored**: metodi HTTP da non processare per redirect (es. POST, PUT, PATCH, DELETE).

## Uso obbligatorio in Blade (tutti i moduli e temi)

### Link

- Usare **sempre** `LaravelLocalization::localizeUrl($path)` per link verso pagine localizzate (path senza prefisso lingua).

```blade
<a href="{{ LaravelLocalization::localizeUrl('/') }}">Home</a>
<a href="{{ LaravelLocalization::localizeUrl('/events') }}">Events</a>
<a href="{{ LaravelLocalization::localizeUrl('/login') }}">Login</a>
```

### Form

- L’**action** di form (login, register, submit) deve essere localizzata, altrimenti il redirect cambia POST in GET e la validazione usa il locale sbagliato.

```blade
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">
```

### Language selector

- Per mantenere la pagina corrente e solo cambiare lingua: **`LaravelLocalization::getLocalizedURL($localeCode, null, [], true)`** (il quarto parametro `true` forza il locale in URL anche se `hideDefaultLocaleInURL` è true).
- Locale corrente: **`LaravelLocalization::getCurrentLocale()`**.
- Elenco lingue: **`LaravelLocalization::getSupportedLocales()`** o **`getLocalesOrder()`**.

## Come aiuta il modulo Lang

- Il modulo Lang **dipende** da mcamara/laravel-localization.
- Fornisce componenti Livewire/Blade per lo switcher lingua e le traduzioni.
- Tutte le view e i componenti che generano link devono usare gli helper sopra; non costruire URL a mano con `app()->getLocale()`.

## Come aiuta Cms (Folio + Volt)

- **FolioVoltServiceProvider** legge `config('laravellocalization.supportedLocales')` e registra Folio con **`->uri($locale)`** per ogni lingua.
- Middleware: **LocaleSessionRedirect**, **LaravelLocalizationRedirectFilter**; per ogni request viene impostato **`app()->setLocale($locale)`**.
- Le pagine pubbliche sono quindi sempre sotto `/{locale}/...`. Qualsiasi link da componenti (header, footer, blocchi) deve usare **`LaravelLocalization::localizeUrl($path)`**.

## Come aiuta Meetup (modulo e tema)

- Link a eventi, community, sponsors, login, register: **`LaravelLocalization::localizeUrl('/events')`** ecc.
- Header e footer: tutti i link già localizzati con `localizeUrl()`; language switcher con **getLocalizedURL($code, null, [], true)**.
- Nuovi link aggiunti in futuro devono seguire lo stesso pattern.

## Come aiuta User (auth)

- Form di login, registrazione, logout: **action** localizzata (es. `LaravelLocalization::localizeUrl('/login')`, `localizeUrl('/logout')`).
- Redirect dopo login/registrazione: verso URL localizzati.

## Test

- Nei test il package non conosce la rotta (bootstrap prima della request). Usare **refreshApplicationWithLocale($locale)**:
  - **putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale)** prima della request.
  - **tearDown** (o afterEach) per pulire l’env.
- Effettuare le request con prefisso locale (es. `$this->get('/en/')`).

Vedi README del package per PHPUnit e Pest.

## Riferimenti

- [Regola progetto](../../../../.cursor/rules/laravel-localization-mcamara.mdc)
- [Memoria](../../../../.cursor/memories/laravel-localization-mcamara.md)
- [README mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Meetup localization standard](../../meetup/docs/localization-standard.md)
- [Themes/Meetup localization standard](../../../themes/meetup/docs/localization-standard.md)


---

## Fonte: `docs/laravel-localization-mcamara-reference.md`

---
issues: []
discussions: []
title: "mcamara/laravel-localization — Riferimento per moduli e temi"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# mcamara/laravel-localization — Riferimento per moduli e temi

## Scopo

Questo documento riassume come il package [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization) è usato nel progetto e come ogni modulo/tema può sfruttarlo.

## Funzionalità principali

- **Prefisso lingua in URL**: tutte le rotte pubbliche localizzate sono sotto `/{locale}/...` (es. `/it/`, `/en/events`).
- **Redirect**: richiesta senza locale → redirect con locale (da session, cookie o Accept-Language).
- **Helper**: generazione URL localizzati, locale corrente, lingue supportate, ordine lingue.
- **Translated routes** (opzionale): segmenti URL tradotti per lingua (es. `/en/about`, `/es/acerca`) tramite `lang/{locale}/routes.php` e `transRoute()`.
- **Route cache**: usare `php artisan route:trans:cache` e trait `LoadsTranslatedCachedRoutes`; non usare `route:cache` per le rotte localizzate.

## Configurazione

- **File**: `config/laravellocalization.php`.
- **supportedLocales**: array di lingue (es. `it`, `en`) con `name`, `script`, `native`, `regional`.
- **hideDefaultLocaleInURL**: se true, la lingua di default non appare in URL.
- **useAcceptLanguageHeader**: rilevamento lingua da browser.
- **localesOrder**: ordine delle lingue (es. per lo switcher).
- **httpMethodsIgnored**: metodi HTTP da non processare per redirect (es. POST, PUT, PATCH, DELETE).

## Uso obbligatorio in Blade (tutti i moduli e temi)

### Link

- Usare **sempre** `LaravelLocalization::localizeUrl($path)` per link verso pagine localizzate (path senza prefisso lingua).

```blade
<a href="{{ LaravelLocalization::localizeUrl('/') }}">Home</a>
<a href="{{ LaravelLocalization::localizeUrl('/events') }}">Events</a>
<a href="{{ LaravelLocalization::localizeUrl('/login') }}">Login</a>
```

### Form

- L’**action** di form (login, register, submit) deve essere localizzata, altrimenti il redirect cambia POST in GET e la validazione usa il locale sbagliato.

```blade
<form action="{{ LaravelLocalization::localizeUrl('/login') }}" method="POST">
```

### Language selector

- Per mantenere la pagina corrente e solo cambiare lingua: **`LaravelLocalization::getLocalizedURL($localeCode, null, [], true)`** (il quarto parametro `true` forza il locale in URL anche se `hideDefaultLocaleInURL` è true).
- Locale corrente: **`LaravelLocalization::getCurrentLocale()`**.
- Elenco lingue: **`LaravelLocalization::getSupportedLocales()`** o **`getLocalesOrder()`**.

## Come aiuta il modulo Lang

- Il modulo Lang **dipende** da mcamara/laravel-localization.
- Fornisce componenti Livewire/Blade per lo switcher lingua e le traduzioni.
- Tutte le view e i componenti che generano link devono usare gli helper sopra; non costruire URL a mano con `app()->getLocale()`.

## Come aiuta Cms (Folio + Volt)

- **FolioVoltServiceProvider** legge `config('laravellocalization.supportedLocales')` e registra Folio con **`->uri($locale)`** per ogni lingua.
- Middleware: **LocaleSessionRedirect**, **LaravelLocalizationRedirectFilter**; per ogni request viene impostato **`app()->setLocale($locale)`**.
- Le pagine pubbliche sono quindi sempre sotto `/{locale}/...`. Qualsiasi link da componenti (header, footer, blocchi) deve usare **`LaravelLocalization::localizeUrl($path)`**.

## Come aiuta Meetup (modulo e tema)

- Link a eventi, community, sponsors, login, register: **`LaravelLocalization::localizeUrl('/events')`** ecc.
- Header e footer: tutti i link già localizzati con `localizeUrl()`; language switcher con **getLocalizedURL($code, null, [], true)**.
- Nuovi link aggiunti in futuro devono seguire lo stesso pattern.

## Come aiuta User (auth)

- Form di login, registrazione, logout: **action** localizzata (es. `LaravelLocalization::localizeUrl('/login')`, `localizeUrl('/logout')`).
- Redirect dopo login/registrazione: verso URL localizzati.

## Test

- Nei test il package non conosce la rotta (bootstrap prima della request). Usare **refreshApplicationWithLocale($locale)**:
  - **putenv(LaravelLocalization::ENV_ROUTE_KEY . '=' . $locale)** prima della request.
  - **tearDown** (o afterEach) per pulire l’env.
- Effettuare le request con prefisso locale (es. `$this->get('/en/')`).

Vedi README del package per PHPUnit e Pest.

## Riferimenti

- [Regola progetto](../../../../.cursor/rules/laravel-localization-mcamara.mdc)
- [Memoria](../../../../.cursor/memories/laravel-localization-mcamara.md)
- [README mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
- [Meetup localization standard](../../Meetup/docs/localization-standard.md)
- [Themes/Meetup localization standard](../../../Themes/Meetup/docs/localization-standard.md)


---

## Fonte: `docs/lessons-learned/helper-text-empty-when-redundant.md`

---
title: "helper text empty when redundant"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "helper text empty when redundant"
issues: []
discussions: []
name: helper-text-empty-when-redundant
description: "helper_text va svuotato quando coincide con la chiave dell'array (nome campo non tradotto); label/placeholder/description restano invariati"
metadata:
  type: lesson-learned
  created: 2026-09-15
  github_issues: []
---

# `helper_text` vuoto quando coincide con la chiave del campo

## L'errore che si è ripetuto (su scala)

In 410 file `lang/it/*.php` di 18 moduli diversi, questo pattern:

```php
'dal' => [
    'label' => 'dal',
    'placeholder' => 'dal',
    'helper_text' => 'dal',   // ← identico alla chiave 'dal'
    'description' => 'dal',
],
```

2805 occorrenze totali corrette.

## Perché è sbagliato

Root cause: un tool di generazione automatica delle traduzioni duplicava il nome del campo
su tutti e 4 gli attributi come placeholder iniziale, mai sostituito con una traduzione
reale per `helper_text`. Un `helper_text` che ripete solo il nome del campo non aggiunge
nessuna informazione all'utente — è rumore, non aiuto.

**Solo `helper_text` va svuotato**, non gli altri tre attributi: `label`, `placeholder` e
`description` restano visibili e utili come fallback UI anche se non ancora tradotti
(mostrano almeno il nome del campo), mentre `helper_text` è testo di aiuto supplementare —
se non aggiunge nulla oltre al nome, va tolto.

## Come si fa correttamente

```php
'dal' => [
    'label' => 'dal',
    'placeholder' => 'dal',
    'helper_text' => '',      // ← svuotato, nessuna informazione persa
    'description' => 'dal',
],
```

Il confronto è sempre fra `helper_text` e la **chiave dell'array** (`'dal'`), non fra
`helper_text` e gli altri attributi dello stesso blocco.

## Come riconoscerlo in futuro

Per un singolo file:

```bash
php -r '
$a = include "lang/it/esempio.php";
foreach ($a as $key => $v) {
    if (isset($v["helper_text"]) && $v["helper_text"] === (string) $key) {
        echo "$key: helper_text ridondante\n";
    }
}
'
```

Da applicare quando si genera una nuova traduzione o se ne importa una da un tool
automatico: verificare sempre che `helper_text` non sia un mero eco del nome campo.

## Riferimenti

- Memory: `helper-text-empty-when-equals-key.md`
- 18 commit, uno per modulo (Activity, Incentivi, IndennitaCondizioniLavoro,
  IndennitaResponsabilita, Job, Lang, Media, Notify, Pdnd, Performance, Progressioni, Ptv,
  Rating, Sigma, Tenant, UI, User, Xot)


---

## Fonte: `docs/lessons-learned/php-array-one-key-per-line.md`

---
title: "php array one key per line"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "php array one key per line"
issues: []
discussions: []
name: php-array-one-key-per-line
description: "Nei file lang/PHP ogni chiave di array sta su una riga; SavePhpArrayAction non deve usare VarExporter raw"
metadata:
  type: lesson-learned
  created: 2026-09-16
---

# Array lang: una chiave per riga

## Errore

File `lang/**/*.php` con nested inline:

```php
'navigation' => ['label' => 'Dipendenti', 'icon' => 'heroicon-o-user'],
```

## Causa

`SaveTransAction` → `SavePhpArrayAction` usava `VarExporter::export()`, che compatta.

## Fix

Exporter custom in `Modules\Xot\Actions\Arr\SavePhpArrayAction`.  
Tool: `bashscripts/tools/expand-lang-arrays-one-key-per-line.php`.  
Always-on: `.cursor/rules/php-array-one-key-per-line.mdc`.  
Story: `Xot/docs/bmad/stories/5.155-php-array-one-key-per-line.story.md`.


---

## Fonte: `docs/links.md`

---
issues: []
discussions: []
title: "Gestione delle Traduzioni in Laravel"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione delle Traduzioni in Laravel

## Pacchetti Raccomandati

### Gestione Base delle Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  > Pacchetto avanzato per la gestione delle traduzioni che permette di memorizzare le stringhe nel database. Ottimo per progetti che richiedono gestione dinamica delle traduzioni.

- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)
  > Interfaccia web per gestire le traduzioni. Ideale per team che necessitano di un'interfaccia user-friendly per gestire le stringhe di traduzione.

### Traduzioni Automatiche
- [tanmuhittin/laravel-google-translate](https://github.com/tanmuhittin/laravel-google-translate)
  > Integrazione con Google Translate per traduzioni automatiche. Utile per progetti che necessitano di traduzioni rapide e automatizzate.

### Gestione Modelli Multilingua
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable)
  > Soluzione moderna per gestire modelli multilingua. Offre un'API pulita e funzionalità avanzate per la gestione dei contenuti tradotti.

### Gestione UI Multilingua
- [statikbe/laravel-filament-chained-translation-manager](https://github.com/statikbe/laravel-filament-chained-translation-manager)
  > Manager delle traduzioni integrato con Filament. Perfetto per progetti che utilizzano Filament come pannello amministrativo.

## Risorse di Apprendimento

### Tutorial e Guide
- [Laravel Localization Course](https://github.com/LaravelDaily/laravel11-localization-course)
  > Corso completo sulla localizzazione in Laravel 11, con esempi pratici e best practices.

### Pacchetti per Route Multilingua
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
  > Gestione avanzata delle route multilingua. Essenziale per progetti che necessitano di URL localizzati.

## Implementazioni di Esempio

### Formattazione Valuta
```php
if(! function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'en_US', $currency = 'USD')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

### Middleware per Impostazione Locale
```php
use Auth;
use Carbon\Carbon;

public function handle(Request $request, Closure $next): Response
{
    if (Auth::check()) {
        app()->setLocale(Auth::user()->language);
        Carbon\Carbon::setLocale(Auth::user()->language);
    } else {
        app()->setLocale(session('locale', 'en'));
        Carbon\Carbon::setLocale(session('locale', 'en'));
    }

    return $next($request);
}
```

### Navigazione Multilingua con Blade
```php
@foreach(config('app.available_locales') as $locale)
    <x-nav-link
        :href="route('change-locale', $locale)"
        :active="app()->getLocale() == $locale">
        {{ strtoupper($locale) }}
    </x-nav-link>
@endforeach
```

## Collegamenti ai Moduli Correlati

### Moduli Core
- [Modulo GDPR](../../../Gdpr/docs/links.md)
  > Documentazione sulla gestione delle traduzioni per il modulo GDPR.

- [Modulo User](../../../User/docs/links.md)
  > Gestione delle traduzioni per l'interfaccia utente e le notifiche.

### Moduli di Supporto
- [Modulo Notify](../../../Notify/docs/links.md)
  > Sistema di notifiche multilingua.

- [Modulo CMS](../../../Cms/docs/links.md)
  > Gestione dei contenuti multilingua.

### Moduli Tematici
- [Theme One](../../../../Themes/One/docs/links.md)
  > Gestione delle traduzioni specifiche per il tema One.

## Best Practices

### 1. Organizzazione
- Utilizzare file di lingua separati per modulo
- Mantenere una struttura gerarchica chiara
- Documentare le chiavi di traduzione

### 2. Performance
- Implementare il caching delle traduzioni
- Utilizzare lazy loading quando possibile
- Ottimizzare le query al database

### 3. Manutenzione
- Mantenere un registro delle modifiche
- Implementare un sistema di backup
- Aggiornare regolarmente le traduzioni

### 4. Sicurezza
- Validare gli input di traduzione
- Implementare controlli di accesso
- Proteggere i file di traduzione

## Comandi Utili

```bash

# Lista delle route tradotte
php artisan route:trans:list {locale}

# Altri comandi utili per la gestione delle traduzioni
php artisan translations:import    # Importa traduzioni
php artisan translations:export    # Esporta traduzioni
php artisan translations:clean     # Pulisce le traduzioni non utilizzate
```

- [Gestione console commands: filosofia e tecnica](domain-17.md#lang-service-provider-f93d9299c5)
- [Filosofia Xot: zen e automazione](domain-04.md)
https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

https://gist.github.com/milon/5173255b58564a0e50548cfbe879181e

## Pacchetti Raccomandati

### Gestione Base delle Traduzioni
- [spatie/laravel-translation-loader](https://github.com/spatie/laravel-translation-loader)
  > Pacchetto avanzato per la gestione delle traduzioni che permette di memorizzare le stringhe nel database. Ottimo per progetti che richiedono gestione dinamica delle traduzioni.

- [barryvdh/laravel-translation-manager](https://github.com/barryvdh/laravel-translation-manager)
  > Interfaccia web per gestire le traduzioni. Ideale per team che necessitano di un'interfaccia user-friendly per gestire le stringhe di traduzione.

### Traduzioni Automatiche
- [tanmuhittin/laravel-google-translate](https://github.com/tanmuhittin/laravel-google-translate)
  > Integrazione con Google Translate per traduzioni automatiche. Utile per progetti che necessitano di traduzioni rapide e automatizzate.

### Gestione Modelli Multilingua
- [Astrotomic/laravel-translatable](https://github.com/Astrotomic/laravel-translatable)
  > Soluzione moderna per gestire modelli multilingua. Offre un'API pulita e funzionalità avanzate per la gestione dei contenuti tradotti.

### Gestione UI Multilingua
- [statikbe/laravel-filament-chained-translation-manager](https://github.com/statikbe/laravel-filament-chained-translation-manager)
  > Manager delle traduzioni integrato con Filament. Perfetto per progetti che utilizzano Filament come pannello amministrativo.

## Risorse di Apprendimento

### Tutorial e Guide
- [Laravel Localization Course](https://github.com/LaravelDaily/laravel11-localization-course)
  > Corso completo sulla localizzazione in Laravel 11, con esempi pratici e best practices.

### Pacchetti per Route Multilingua
- [mcamara/laravel-localization](https://github.com/mcamara/laravel-localization)
  > Gestione avanzata delle route multilingua. Essenziale per progetti che necessitano di URL localizzati.

## Implementazioni di Esempio

### Formattazione Valuta
```php
if(! function_exists('formatCurrency')) {
    function formatCurrency($amount, $locale = 'en_US', $currency = 'USD')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
}
```

### Middleware per Impostazione Locale
```php
use Auth;
use Carbon\Carbon;

public function handle(Request $request, Closure $next): Response
{
    if (Auth::check()) {
        app()->setLocale(Auth::user()->language);
        Carbon\Carbon::setLocale(Auth::user()->language);
    } else {
        app()->setLocale(session('locale', 'en'));
        Carbon\Carbon::setLocale(session('locale', 'en'));
    }

    return $next($request);
}
```

### Navigazione Multilingua con Blade
```php
@foreach(config('app.available_locales') as $locale)
    <x-nav-link
        :href="route('change-locale', $locale)"
        :active="app()->getLocale() == $locale">
        {{ strtoupper($locale) }}
    </x-nav-link>
@endforeach
```

## Collegamenti ai Moduli Correlati

### Moduli Core
- [Modulo GDPR](../../../Gdpr/docs/links.md)
  > Documentazione sulla gestione delle traduzioni per il modulo GDPR.

- [Modulo User](../../../User/docs/links.md)
  > Gestione delle traduzioni per l'interfaccia utente e le notifiche.

### Moduli di Supporto
- [Modulo Notify](../../../Notify/docs/links.md)
  > Sistema di notifiche multilingua.

- [Modulo CMS](../../../Cms/docs/links.md)
  > Gestione dei contenuti multilingua.

### Moduli Tematici
- [Theme One](../../../../Themes/One/docs/links.md)
  > Gestione delle traduzioni specifiche per il tema One.

## Best Practices

### 1. Organizzazione
- Utilizzare file di lingua separati per modulo
- Mantenere una struttura gerarchica chiara
- Documentare le chiavi di traduzione

### 2. Performance
- Implementare il caching delle traduzioni
- Utilizzare lazy loading quando possibile
- Ottimizzare le query al database

### 3. Manutenzione
- Mantenere un registro delle modifiche
- Implementare un sistema di backup
- Aggiornare regolarmente le traduzioni

### 4. Sicurezza
- Validare gli input di traduzione
- Implementare controlli di accesso
- Proteggere i file di traduzione

## Comandi Utili

```bash

# Lista delle route tradotte
php artisan route:trans:list {locale}

# Altri comandi utili per la gestione delle traduzioni
php artisan translations:import    # Importa traduzioni
php artisan translations:export    # Esporta traduzioni
php artisan translations:clean     # Pulisce le traduzioni non utilizzate
```

- [Gestione console commands: filosofia e tecnica](domain-17.md#lang-service-provider-f93d9299c5)
- [Filosofia Xot: zen e automazione](domain-04.md)


---

## Fonte: `docs/llm-wiki/AGENTS.md`

---
title: "Agenti: wiki Lang"
type: reference
created: 2026-07-14
updated: 2026-12-16
---

# AGENTS.md — wiki Lang

Fonte canonica: [istruzioni per le wiki di moduli e temi](../../../Xot/docs/wiki/AGENTS.md).


---

## Fonte: `docs/llm-wiki/_templates/concept.md`

---
qmd: "concept"
issues: []
discussions: []
title: "Untitled Concept"
type: concept
sources: ["raw/articles/source-filename.md"]
confidence: medium
created: {{date}}
updated: {{date}}
tags: [tag1, tag2]
related: []
---

# {{title}}

## Summary

_One-sentence description of this concept._

## Context

_Why this concept exists, what problem it addresses._

## Details

_Main content explaining the concept with examples and code snippets._

## Implementation

_How this concept is implemented in our codebase (with file references)._

## Benefits

- Benefit 1
- Benefit 2

## Related Concepts

- [[related-concept-1]]
- [[related-concept-2]]
- [docs/wiki/concepts/project-concept](../../wiki/concepts/project-concept.md)


---

## Fonte: `docs/llm-wiki/_templates/entity.md`

---
qmd: "entity"
issues: []
discussions: []
title: "Entity Name"
type: entity
sources: ["raw/articles/source-filename.md"]
confidence: high
created: {{date}}
updated: {{date}}
tags: [person, organization, module]
related: []
---

# {{title}}

## Summary

_One-sentence description of this entity (person, organization, module, etc.)._

## Type

_Person | Organization | Module | Technology_

## Description

_Detailed description of the entity._

## Role in Project

_How this entity relates to the project, what role it plays._

## Key Contributions

- Contribution 1
- Contribution 2

## Related Pages

- [[concept-related-1]]
- [[decision-related-2]]


---

## Fonte: `docs/llm-wiki/_templates/source.md`

---
qmd: "source"
issues: []
discussions: []
title: "Source Title"
type: source
sources: ["raw/articles/source-filename.md"]
confidence: high
created: {{date}}
updated: {{date}}
tags: [article, paper, documentation]
related: []
---

# {{title}}

## Source

- **URL**: _[original URL if applicable]_
- **Author**: _Author name_
- **Date**: _Publication date_
- **Type**: _Article | Paper | Documentation | Book Chapter_

## Summary

_2-3 sentence summary of what this source covers._

## Key Takeaways

1. **Takeaway 1**: Brief explanation
2. **Takeaway 2**: Brief explanation
3. **Takeaway 3**: Brief explanation

## Key Concepts Extracted

- [[concept-1]] - Concept created/updated from this source
- [[concept-2]] - Concept created/updated from this source

## Relevant Quotes

> "Important quote from source" (Section/Paragraph)

## Notes

_Any additional notes, context, or observations._

## Action Items

- [ ] Create concept page for: _concept name_
- [ ] Cross-reference with: _existing page_
- [ ] Verify claim: _specific claim that needs verification_


---

## Fonte: `docs/llm-wiki/index.md`

---
issues: []
discussions: []
title: "Lang Module Wiki Index"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Module Wiki Index

> **Module**: Lang
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

## Concepts

_No concept pages created yet_

## Entities

_No entity pages created yet_

## Sources

_No source summaries created yet_

## Patterns

_No pattern pages created yet_

## Decisions

_No architecture decision records yet_

## Troubleshooting

_No troubleshooting pages created yet_

---

## Statistics

- **Total Pages**: 0
- **Last Ingestion**: None yet
- **Last Lint**: None yet

## Project Wiki Cross-References

### Related Project Concepts

- [Laraxot Architecture](../../docs/wiki/concepts/laraxot-architecture.md)
- [Actions Over Services](../../docs/wiki/concepts/0017-actions-over-services.md)
- [PHPStan Level 10](../../docs/wiki/concepts/phpstan-level10.md)

## Module's Role in Project

_Lang provides specific functionality for the Laraxot ecosystem._

See [project wiki](../../docs/wiki/index.md) for cross-module integration.


---

## Fonte: `docs/llm-wiki/log.md`

---
issues: []
discussions: []
title: "Lang Activity Log"
module: "Lang"
type: concept
tags: [migration, filament]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament"
related:
  - "./italian-text-refined-audit-report.md"
---
# Lang Activity Log

> **Module**: Lang
> **Purpose**: Append-only chronological record of wiki activity
> **Created**: 2026-04-15

---

## [2026-04-15] maintenance | Initial wiki setup
- Created: llm-wiki/ directory structure
- Created: AGENTS.md (agent instructions)
- Created: index.md (content catalog)
- Created: log.md (this file)
- Directories initialized:
  - raw/{decisions,patterns,troubleshooting,articles}
  - concepts/, entities/, sources/, comparisons/
  - decisions/, troubleshooting/, _archive/, _templates/
- Commit: docs: initialize Lang module wiki

---

_Log entries appended chronologically below_


---

## Fonte: `docs/locale-management.md`

---
issues: []
discussions: []
title: "Gestione delle Lingue in Laravel"
module: "Lang"
type: concept
tags: [migration, filament, 4]
created: 2026-07-14
updated: 2026-07-14
qmd: "migration filament 4"
related:
  - "./italian-text-refined-audit-report.md"
---
# Gestione delle Lingue in Laravel

## Indice
1. [Configurazione Base](#configurazione-base)
2. [Gestione delle Lingue](#gestione-delle-lingue)
3. [Middleware per la Lingua](#middleware-per-la-lingua)
4. [Best Practice](#best-practice)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Risoluzione Problemi](#risoluzione-problemi)

## Configurazione Base

### File di Configurazione Principale

`config/app.php`:
```php
'locale' => 'it',  // Lingua predefinita
'fallback_locale' => 'en',  // Lingua di fallback
'faker_locale' => 'it_IT',  // Impostazioni localizzazione per Faker
```

### File di Configurazione mcamara/laravel-localization

`config/laravellocalization.php`:
```php
'supportedLocales' => [
    'it' => [
        'name' => 'Italiano',
        'script' => 'Latn',
        'native' => 'Italiano',
        'regional' => 'it_IT',
    ],
    'en' => [
        'name' => 'English',
        'script' => 'Latn',
        'native' => 'English',
        'regional' => 'en_GB',
    ],
],

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Lingue

### Impostare la Lingua Corrente

```php
use Illuminate\Support\Facades\App;

// Imposta la lingua
App::setLocale('it');

// Verifica la lingua corrente
$currentLocale = App::currentLocale();
```

### Ottenere l'Elenco delle Lingue Supportate

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$locales = LaravelLocalization::getSupportedLocales();
$locales = LaravelLocalization::getSupportedLanguagesKeys();
```

## Middleware per la Lingua

### Creazione del Middleware

`app/Http/Middleware/SetLocale.php`:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Verifica la lingua nella sessione
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }
        
        
        // 2. Verifica la lingua nell'URL (se usi mcamara/laravel-localization)
        $locale = $request->segment(1);
        if (in_array($locale, config('laravellocalization.supportedLocales'))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }
        
        
        // 3. Verifica l'header Accept-Language
        if (!$request->hasHeader('X-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );
            
            
            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }
        
        
        return $next($request);
    }
}
```

### Registrazione del Middleware

`app/Http/Kernel.php`:
```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \App\Http\Middleware\SetLocale::class,
    ],
];
```

## Best Practice

### 1. Struttura delle Cartelle
```
lang/
├── it/
│   ├── auth.php
│   ├── validation.php
│   └── modules/
│       ├── patient.php
│       └── doctor.php
└── en/
    └── ...
```

### 2. Convenzioni per le Chiavi
- Usa la notazione puntata per le gerarchie
- Prefissa con il nome del modulo
- Usa snake_case per le chiavi

### 3. Gestione delle Eccezioni
```php
try {
    // Codice che potrebbe generare eccezioni
} catch (\Exception $e) {
    if (App::isLocale('it')) {
        return response()->view('errors.custom', ['message' => 'Si è verificato un errore'], 500);
    }
    
    
    return response()->view('errors.custom', ['message' => 'An error occurred'], 500);
}
```

## Implementazione nel Progetto

### 1. Aggiornare il Service Provider

`Modules/Lang/Providers/LangServiceProvider.php`:
```php
public function boot()
{
    parent::boot();
    
    // Imposta la lingua all'avvio
    $this->app->setLocale(config('app.locale'));
    

    // Imposta la lingua all'avvio
    $this->app->setLocale(config('app.locale'));

    // Altri boot...
}
```

### 2. Creare un Helper per la Lingua

`Modules/Lang/Helpers/locale.php`:
```php
<?php

use Illuminate\Support\Facades\App;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

if (! function_exists('get_current_locale')) {
    function get_current_locale()
    {
        return App::getLocale();
    }
}

if (! function_exists('get_locale_name')) {
    function get_locale_name($locale = null, $displayLocale = null)
    {
        return LaravelLocalization::getSupportedLocales()[$locale ?? App::getLocale()]['name'] ?? $locale;
    }
}
```

## Risoluzione Problemi

### 1. Le traduzioni JSON non funzionano con il fallback
**Problema**: Le traduzioni JSON non rispettano il fallback_locale.

**Soluzione**: Usa file PHP per le traduzioni di sistema o implementa un meccanismo personalizzato:

```php
function translate_with_fallback($key, $replace = [], $locale = null)
{
    $translation = __($key, $replace, $locale);
    
    if ($translation === $key && App::getLocale() !== config('app.fallback_locale')) {
        $translation = __($key, $replace, config('app.fallback_locale'));
    }
    

    if ($translation === $key && App::getLocale() !== config('app.fallback_locale')) {
        $translation = __($key, $replace, config('app.fallback_locale'));
    }

    return $translation;
}
```

### 2. La lingua non viene mantenuta tra le richieste
**Problema**: La lingua viene reimpostata alla richiesta successiva.

**Soluzione**: Assicurati di salvare la lingua nella sessione:

```php
// Quando cambi lingua
App::setLocale($newLocale);
Session::put('locale', $newLocale);

// Nel middleware
if (Session::has('locale')) {
    App::setLocale(Session::get('locale'));
}
```

## Comandi Artisan Utili

```bash
# Pubblicare le traduzioni di Laravel
php artisan lang:publish

# Verificare le traduzioni mancanti
php artisan translations:missing it

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Configurazione per i Test

`phpunit.xml`:
```xml
<php>
    <env name="APP_LOCALE" value="it"/>
    <env name="APP_FALLBACK_LOCALE" value="en"/>
</php>
```

Questo documento fornisce una panoramica completa sulla gestione delle lingue in Laravel, con particolare attenzione alle esigenze del progetto <nome progetto>.

# Gestione delle Lingue in Laravel

## Indice
1. [Configurazione Base](#configurazione-base)
2. [Gestione delle Lingue](#gestione-delle-lingue)
3. [Middleware per la Lingua](#middleware-per-la-lingua)
4. [Best Practice](#best-practice)
5. [Implementazione nel Progetto](#implementazione-nel-progetto)
6. [Risoluzione Problemi](#risoluzione-problemi)

## Configurazione Base

### File di Configurazione Principale

`config/app.php`:
```php
'locale' => 'it',  // Lingua predefinita
'fallback_locale' => 'en',  // Lingua di fallback
'faker_locale' => 'it_IT',  // Impostazioni localizzazione per Faker
```

### File di Configurazione mcamara/laravel-localization

`config/laravellocalization.php`:
```php
'supportedLocales' => [
    'it' => [
        'name' => 'Italiano',
        'script' => 'Latn',
        'native' => 'Italiano',
        'regional' => 'it_IT',
    ],
    'en' => [
        'name' => 'English',
        'script' => 'Latn',
        'native' => 'English',
        'regional' => 'en_GB',
    ],
],

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Lingue

### Impostare la Lingua Corrente

```php
use Illuminate\Support\Facades\App;

// Imposta la lingua
App::setLocale('it');

// Verifica la lingua corrente
$currentLocale = App::currentLocale();
```

### Ottenere l'Elenco delle Lingue Supportate

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

$locales = LaravelLocalization::getSupportedLocales();
$locales = LaravelLocalization::getSupportedLanguagesKeys();
```

## Middleware per la Lingua

### Creazione del Middleware

`app/Http/Middleware/SetLocale.php`:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Verifica la lingua nella sessione
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        }

        // 2. Verifica la lingua nell'URL (se usi mcamara/laravel-localization)
        $locale = $request->segment(1);
        if (in_array($locale, config('laravellocalization.supportedLocales'))) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        }

        // 3. Verifica l'header Accept-Language
        if (!$request->hasHeader('X-Language')) {
            $preferredLanguage = $request->getPreferredLanguage(
                array_keys(config('laravellocalization.supportedLocales'))
            );

            if ($preferredLanguage) {
                App::setLocale($preferredLanguage);
                Session::put('locale', $preferredLanguage);
            }
        }

        return $next($request);
    }
}
```

### Registrazione del Middleware

`app/Http/Kernel.php`:
```php
protected $middlewareGroups = [
    'web' => [
        // ...
        \App\Http\Middleware\SetLocale::class,
    ],
];
```

## Best Practice

### 1. Struttura delle Cartelle
```
lang/
├── it/
│   ├── auth.php
│   ├── validation.php
│   └── modules/
│       ├── patient.php
│       └── doctor.php
└── en/
    └── ...
```

### 2. Convenzioni per le Chiavi
- Usa la notazione puntata per le gerarchie
- Prefissa con il nome del modulo
- Usa snake_case per le chiavi

### 3. Gestione delle Eccezioni
```php
try {
    // Codice che potrebbe generare eccezioni
} catch (\Exception $e) {
    if (App::isLocale('it')) {
        return response()->view('errors.custom', ['message' => 'Si è verificato un errore'], 500);
    }

    return response()->view('errors.custom', ['message' => 'An error occurred'], 500);
}
```

## Implementazione nel Progetto

### 1. Aggiornare il Service Provider

`Modules/Lang/Providers/LangServiceProvider.php`:
```php
public function boot()
{
    parent::boot();

    // Imposta la lingua all'avvio
    $this->app->setLocale(config('app.locale'));

    // Altri boot...
}
```

### 2. Creare un Helper per la Lingua

`Modules/Lang/Helpers/locale.php`:
```php
<?php

use Illuminate\Support\Facades\App;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

if (! function_exists('get_current_locale')) {
    function get_current_locale()
    {
        return App::getLocale();
    }
}

if (! function_exists('get_locale_name')) {
    function get_locale_name($locale = null, $displayLocale = null)
    {
        return LaravelLocalization::getSupportedLocales()[$locale ?? App::getLocale()]['name'] ?? $locale;
    }
}
```

## Risoluzione Problemi

### 1. Le traduzioni JSON non funzionano con il fallback
**Problema**: Le traduzioni JSON non rispettano il fallback_locale.

**Soluzione**: Usa file PHP per le traduzioni di sistema o implementa un meccanismo personalizzato:

```php
function translate_with_fallback($key, $replace = [], $locale = null)
{
    $translation = __($key, $replace, $locale);

    if ($translation === $key && App::getLocale() !== config('app.fallback_locale')) {
        $translation = __($key, $replace, config('app.fallback_locale'));
    }

    return $translation;
}
```

### 2. La lingua non viene mantenuta tra le richieste
**Problema**: La lingua viene reimpostata alla richiesta successiva.

**Soluzione**: Assicurati di salvare la lingua nella sessione:

```php
// Quando cambi lingua
App::setLocale($newLocale);
Session::put('locale', $newLocale);

// Nel middleware
if (Session::has('locale')) {
    App::setLocale(Session::get('locale'));
}
```

## Comandi Artisan Utili

```bash
# Pubblicare le traduzioni di Laravel
php artisan lang:publish

# Verificare le traduzioni mancanti
php artisan translations:missing it

# Pulire la cache delle traduzioni
php artisan view:clear
php artisan config:clear
```

## Configurazione per i Test

`phpunit.xml`:
```xml
<php>
    <env name="APP_LOCALE" value="it"/>
    <env name="APP_FALLBACK_LOCALE" value="en"/>
</php>
```

Questo documento fornisce una panoramica completa sulla gestione delle lingue in Laravel, con particolare attenzione alle esigenze del progetto <nome progetto>.


---

## Fonte: `docs/manuale-uso-attori.md`

---
title: "Lang — manuale d'uso per attori"
type: manual
---

# Scopo

Lang gestisce le lingue dell'interfaccia e le traduzioni nel backoffice. Il
selettore di lingua è invece una capacità front office disponibile anche senza
ruolo.

## Attori e capacità effettive

| Attore | Dominio | Capacità verificata |
| --- | --- | --- |
| Ospite | Cittadino/front office | Visualizza le lingue supportate e passa all'URL localizzato tramite il selettore. |
| Autenticato | Cittadino/front office | Come l'ospite; non è dichiarata una capacità linguistica aggiuntiva. |
| Gruppo/ruolo con permessi | Backoffice | Opera su traduzioni, file di traduzione e post con i permessi espliciti `translation.*`, `translation_file.*`, `post.*`. |
| `lang::admin` | Backoffice | Bypass delle policy dei modelli Lang. |
| `super-admin` | Backoffice | Bypass delle policy Lang e accesso alle impostazioni dichiarate super-admin-only. |
| Operatore/moderatore | — | N/A: il modulo non dichiara questi ruoli. |

## Flussi

Nel front office il widget legge le lingue da
`LaravelLocalization::getSupportedLocales()`, costruisce URL equivalenti con
`getLocalizedURL()` e reindirizza solo se il codice è supportato. Non è un
editor e non richiede autenticazione.

Nel backoffice l'accesso a ogni modello passa dalla policy: bypass per
`lang::admin`/`super-admin`, oppure permesso preciso per l'abilità richiesta.
Le impostazioni scelgono lingua predefinita e lingue supportate e sono
dichiarate nella fonte come solo super-admin. Le Action possono leggere,
validare, sincronizzare e scrivere file di traduzione; la scrittura deve
restare nel flusso amministrativo previsto, non è una capacità del selettore
cittadino.

## Prerequisiti e limiti

- Il locale deve appartenere alle lingue configurate; un locale non valido è
  ignorato dal widget.
- Il selettore è montato esplicitamente nel tema, non è auto-scoperto come
  card della dashboard Filament.
- I permessi CRUD non sono dedotti dal solo fatto di essere autenticati.
- La scrittura automatica delle chiavi mancanti è spenta in ogni ambiente
  (ADR 0010, #1284): si accende solo con `LANG_SAVE_MISSING_TRANSLATIONS=true`
  e non va considerata un diritto dell'utente.
- N/A: il modulo non gestisce registrazione, segnalazioni, mappe o code.

## Riferimenti verificabili

- `app/Models/Policies/LangBasePolicy.php:10-27` — ruoli bypass.
- `app/Models/Policies/TranslationPolicy.php:13-68` e
  `app/Models/Policies/TranslationFilePolicy.php:13-68` — permessi CRUD
  espliciti; `PostPolicy.php` applica la stessa forma a `post.*`.
- `app/Filament/Widgets/LanguageSwitcherWidget.php:24-41,64-103` — widget
  pubblico, lingue supportate e cambio URL.
- `app/Filament/Pages/SettingPage.php:13-31` — impostazioni delle lingue.
- `app/Actions/ReadTranslationFileAction.php:17-48` e
  `app/Actions/WriteTranslationFileAction.php:18-44` — contratto di lettura,
  validazione e scrittura dei file.


---

## Fonte: `docs/mcamara_implementation_guide.md`

---
issues: []
discussions: []
title: "Guida all'Implementazione di mcamara/laravel-localization"
module: "Lang"
type: how-to
tags: [git, conflicts, resolution, summary]
created: 2026-07-14
updated: 2026-07-14
qmd: "git conflicts resolution summary"
related:
  - "./italian-text-refined-audit-report.md"
status: superseded
superseded_by: wiki/integrations/_da-riconciliare/mcamara-implementation-guide.md
---
# Guida all'Implementazione di mcamara/laravel-localization

## Indice
1. [Panoramica](#panoramica)
2. [Installazione](#installazione)
3. [Configurazione](#configurazione)
4. [Gestione delle Route](#gestione-delle-route)
5. [Interruttore di Lingua](#interruttore-di-lingua)
6. [Traduzione delle Route](#traduzione-delle-route)
7. [Gestione della Cache](#gestione-della-cache)
8. [Risoluzione dei Problemi](#risoluzione-dei-problemi)
9. [Best Practice](#best-practice)

## Panoramica

Il pacchetto `mcamara/laravel-localization` fornisce un sistema completo per la gestione della localizzazione in Laravel, con particolare attenzione alla traduzione delle route e alla gestione delle lingue.

## Installazione

1. Installa il pacchetto tramite Composer:
   ```bash
   composer require mcamara/laravel-localization
   ```

2. Pubblica i file di configurazione:
   ```bash
   php artisan vendor:publish --provider="Mcamara\LaravelLocalization\LaravelLocalizationServiceProvider"
   ```

3. Registra i middleware in `app/Http/Kernel.php`:
   ```php
   protected $middleware = [
       // ...
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
       \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
       \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
   ];
   ```

## Configurazione

Modifica `config/laravellocalization.php` per definire le lingue supportate:

```php
'supportedLocales' => [
    'it' => [
        'name' => 'Italiano',
        'script' => 'Latn',
        'native' => 'Italiano',
        'regional' => 'it_IT',
    ],
    'en' => [
        'name' => 'English',
        'script' => 'Latn',
        'native' => 'English',
        'regional' => 'en_GB',
    ],
],

// Nascondi la lingua predefinita nell'URL
'hideDefaultLocaleInURL' => true,
```

## Gestione delle Route

Raggruppa le tue route web con il prefisso della lingua:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect']
], function () {
    // Le tue route qui
    Route::get('/', [HomeController::class, 'index'])->name('home');
});
```

## Interruttore di Lingua

Aggiungi un selettore di lingua alla tua vista:

```blade
@foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
    <a rel="alternate" hreflang="{{ $localeCode }}" 
       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
       class="{{ $localeCode === app()->getLocale() ? 'active' : '' }}">
        {{ strtoupper($localeCode) }}
    </a>
@endforeach
```

## Traduzione delle Route

1. Attiva il middleware `localize` nel gruppo di route:
   ```php
   'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localize']
   ```

2. Crea i file di traduzione per le route in `resources/lang/{locale}/routes.php`:
   ```php
   // resources/lang/it/routes.php
   return [
       'about' => 'chi-siamo',
       'contact' => 'contatti',
   ];
   ```

3. Usa le route tradotte:
   ```php
   Route::get(LaravelLocalization::transRoute('routes.about'), [AboutController::class, 'index']);
   ```

## Gestione della Cache

Per la cache delle route, utilizza i comandi dedicati:

```bash
# Cache delle route tradotte
php artisan route:trans:cache

# Pulizia della cache
php artisan route:trans:clear

# Visualizza le route tradotte
php artisan route:trans:list it
```

## Risoluzione dei Problemi

### Livewire e Route Localizzate

Per risolvere i problemi con Livewire, aggiungi nel `AppServiceProvider`:

```php
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

public function boot()
{
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle)
            ->middleware('web')
            ->prefix(LaravelLocalization::setLocale());
    });
}
```

### Route API

Per le route API, crea un gruppo separato senza middleware di localizzazione:

```php
Route::prefix('api')->group(function () {
    Route::post('/queue-check', [QueueController::class, 'check']);
});
```

## Best Practice

1. **Struttura delle Cartelle**
   - Mantieni le traduzioni in `resources/lang/{locale}/`
   - Organizza le traduzioni per modulo/funzionalità

2. **Gestione delle Chiavi**
   - Usa nomi descrittivi per le chiavi di traduzione
   - Raggruppa le chiavi correlate
   - Documenta le chiavi di traduzione

3. **Performance**
   - Abilita la cache in produzione
   - Usa `route:trans:cache` invece di `route:cache`
   - Monitora le traduzioni mancanti

4. **Manutenzione**
   - Aggiorna regolarmente il pacchetto
   - Verifica le traduzioni mancanti
   - Esegui test sulle diverse lingue

## Riferimenti

- [Documentazione Ufficiale](https://github.com/mcamara/laravel-localization)
- [Laravel Daily Tutorial](https://laraveldaily.com/lesson/multi-language-laravel/mcamara-laravel-localization)
