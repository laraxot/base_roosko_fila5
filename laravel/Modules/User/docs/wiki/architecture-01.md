# architecture-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/ARCHITECTURE.md`

---
title: "User Module Architecture"
type: architecture
tags: [module, architecture, design]
created: 2026-07-28
updated: 2026-07-28
---

# User Module — Architecture

## System Boundary

Il modulo **User** fornisce le fondamenta di autenticazione, autorizzazione e gestione identità per l'intera piattaforma Laraxot. È un **modulo core**, essenziale, separato dal resto solo per organizzazione logica.

```
┌─────────────────────────────────────────────────────────────┐
│                        User Module                          │
├─────────────────────────────────────────────────────────────┤
│ Authentication │ Authorization │ Identity │ Team/Tenant Mgmt│
│              (Spatie Permission)                             │
├─────────────────────────────────────────────────────────────┤
│ Dipendenze: Laravel 11/12, Spatie Permission, Filament v5   │
│ Dipendenti: 16+ moduli (Activity, Notify, Tenant, Lang...)  │
└─────────────────────────────────────────────────────────────┘
```

## Layer Architecture

### Layer 1: Models (Eloquent)
```
app/Models/
├── User                    # BaseModel → XotBaseModel (UUID, timestamps)
├── Team                    # Multi-team support
├── Tenant                  # Multi-tenancy isolation
├── Role                    # Spatie Permission wrapper
└── Permission              # Spatie Permission wrapper
```

**Relazioni Critiche:**
- `User` → `HasMany(Team)` — gestione team multipli
- `User` → `BelongsToMany(Role)` — via `model_has_role`
- `User` → `BelongsToMany(Tenant)` — isolamento multi-tenant
- `Team` → `HasMany(User)` — team members

### Layer 2: Actions (Reusable Business Logic)
```
app/Actions/
├── Authentication/
│   ├── LoginAction              # Validate + session creation
│   ├── LogoutAction             # Cleanup + logout
│   └── TwoFactorAction          # 2FA logic
├── Authorization/
│   ├── AssignRoleAction         # Attach role → user
│   ├── RevokePermissionAction   # Detach permission
│   └── CheckAccessAction        # Gate/policy enforcement
├── UserManagement/
│   ├── CreateUserAction         # User creation + defaults
│   ├── UpdateUserAction         # Profile edits
│   ├── DeleteUserAction         # Soft delete
│   └── ActivateUserAction       # Enable/disable toggle
└── TeamManagement/
    ├── CreateTeamAction
    ├── AddTeamMemberAction
    └── RemoveTeamMemberAction
```

### Layer 3: Traits (Reusable Behaviors)
```
app/Traits/
├── HasAuthenticationLogTrait    # Track login/logout events
├── HasTeams                     # Multi-team support (requires HasRoles)
└── HasTenants                   # Multi-tenancy isolation (requires HasRoles)
```

### Layer 4: Filament Resources (Admin UI)
```
app/Filament/Resources/
├── UserResource                 # CRUD users
├── TeamResource                 # Team management
├── RoleResource                 # Role configuration
└── PermissionResource           # Permission setup
```

### Layer 5: Configuration
```
config/user.php                  # Module-level settings
- authentication_timeout (minuti)
- two_factor_enabled (bool)
- team_limit_per_user (int)
- tenant_isolation_mode (enum: none|soft|hard)
```

## Dependency Graph

**Consumed by:** Activity, Notify, Tenant, Lang, Performance, UI, Progressioni, Rating, Sigma, Job, Media...  
**Depends on:** Xot (BaseModel), Spatie Permission, Laravel Auth

## Quality Gates

✅ **PHPStan L10:** Executed (2026-07-28)  
⚠️ **PHPMD:** Blocked (PDepend/Symfony conflict)  
⚠️ **PHP Insights:** Blocked (plugin allowlist)


---

## Fonte: `docs/PROJECT-STRUCTURE.md`

---
title: "Project Structure — Module User"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
---

# Project Structure — Module **User**

## Directory Structure

### ❌ Forbidden Root Folders

At module root level, these folders MUST NOT exist:
- ❌ `Actions/` (move to `app/Actions/`)
- ❌ `Application/` (move to `app/Application/`)
- ❌ `Events/` (move to `app/Events/`)
- ❌ `Listeners/` (move to `app/Listeners/`)
- ❌ `Database/` (rename to lowercase `database/`)

\`\`\`
./laravel/Modules/User/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── ON-DEMAND-PATTERN.md          # 🌟 QUESTO FILE — Pattern on-demand
├── QMD-SETUP.md                  # Configurazione QMD
├── PERFORMANCE-OPTIMIZATION.md    # Metriche e best practice
├── ARCHITECTURE.md               # (opzionale) Architettura modulo
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../../docs/wiki/)
- [Global Rules](wiki/rules)
- [Global Skills](wiki/skills)
- [Global Commands](wiki/commands)
- [Global Memories](wiki/memories)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for User"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


---

## Fonte: `docs/accessor-delegation-pattern.md`

---
title: "Accessor Delegation Pattern (SACRO)"
type: pattern
tags: [accessor, delegation, pattern]
created: 2026-07-14
updated: 2026-07-14
qmd: "accessor-delegation-pattern accessor delegation pattern (sacro)"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
  - "./actions-structure.md"
---

# Accessor Delegation Pattern (SACRO)

Questo documento descrive il pattern di delegazione per gli accessor Eloquent con auto-persistenza, utilizzato per garantire performance e pulizia nei modelli del modulo User (es. BaseUser).

## Descrizione

Il pattern separa l'orchestrazione dell'accessor dalla logica di calcolo pura. Questo garantisce testabilità, performance e pulizia del codice.

### Struttura

1.  **Accessor (`getSomeValueAttribute`)**: Gestisce il controllo della cache (DB), l'orchestrazione e la persistenza silenziosa.
2.  **Metodo Puro (`getSomeValue`)**: Contiene la logica di calcolo complessa, senza dipendenze dal DB o effetti collaterali. Deve essere posizionato **vicino** all'accessor per facilità di lettura.

## Esempio

```php
protected function getSomeValueAttribute(?float $value): ?float
{
    if (is_float($value)) {
        return $value;
    }

    $result = $this->getSomeValue();

    if ($this->exists) {
        static::withoutEvents(function () use ($result): void {
            $this->update(['some_value' => $result]);
        });
    }

    return $result;
}

protected function getSomeValue(): float
{
    // Logica complessa...
    return 42.0;
}
```

---
**Riferimenti**:
- [Documento Canonico AI Agents](../../../../.agents/docs/accessor-auto-persistence.md)
- [index.md](domain-06.md)


---

## Fonte: `docs/architecture/architecture-rules.md`

---
title: "Architectural Rules & Guidelines"
type: rule
tags: [architecture, rules]
created: 2026-07-14
updated: 2026-07-14
qmd: "architecture-rules architectural rules & guidelines"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./architecture.md"
  - "./auth-blade-structure.md"
  - "../wiki/reference/raccolta-interfaccia.md#component-registration-1cce033f7f"
  - "./README.md"
  - "./structure.md"
  - "../wiki/reference/raccolta-verifiche.md#testing-structure-1b52fe3671"
  - "../wiki/reference/raccolta-strumenti.md#user-gdpr-decoupling-ee07f8444a"
  - "../wiki/reference/raccolta-strumenti.md#user-gdpr-oupling-ca9c0ade92"
---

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
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


---

## Fonte: `docs/architecture/architecture.md`

---
title: "Architectural Rules & Guidelines"
type: concept
tags: [architecture]
created: 2026-07-14
updated: 2026-07-14
qmd: "architecture architectural rules & guidelines"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./auth-blade-structure.md"
  - "./README.md"
---

# Architectural Rules & Guidelines

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

- [Super Cow Methodology](../../xot/docs/super-cow-methodology.md)
- [PHP Quality Guide](../../xot/docs/php-quality-guide.md)
- [Filament Extension Rules](../../xot/docs/filament-extension-rules.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.


---

## Fonte: `docs/architecture/auth-blade-structure.md`

---
title: "Struttura delle Blade di Autenticazione con Volt"
type: concept
tags: [auth, blade, structure]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-blade-structure struttura delle blade di autenticazione con volt"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./architecture-rules.md"
  - "./architecture.md"
  - "../wiki/reference/raccolta-interfaccia.md#component-registration-1cce033f7f"
  - "./README.md"
  - "./structure.md"
  - "../wiki/reference/raccolta-verifiche.md#testing-structure-1b52fe3671"
  - "../wiki/reference/raccolta-strumenti.md#user-gdpr-decoupling-ee07f8444a"
  - "../wiki/reference/raccolta-strumenti.md#user-gdpr-oupling-ca9c0ade92"
---

# Struttura delle Blade di Autenticazione con Volt

## Introduzione

Le blade di autenticazione nel tema One devono seguire un pattern specifico che combina Volt, Folio e Livewire per garantire una gestione efficiente e sicura dell'autenticazione.

## Struttura Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php
├── register.blade.php
├── logout.blade.php
├── verify.blade.php
├── password/
│   ├── reset.blade.php
│   ├── confirm.blade.php
│   └── email.blade.php
└── [type]/
    └── index.blade.php
```

## Pattern Comune

Ogni blade di autenticazione deve seguire questo pattern:

```blade
@volt
class [NomePagina]Page
{
    // Proprietà pubbliche per il binding
    public $property = '';
    
    // Metodi pubblici per le azioni
    public function action()
    {
        // Logica dell'azione
    }
    
    // Hook del ciclo di vita
    public function mount()
    {
        // Inizializzazione
    }
}
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Titolo Pagina') }}
    </x-slot>
    
    <!-- Contenuto -->
</x-layout>
```

## Best Practices

### 1. Gestione dello Stato
- Utilizzare proprietà pubbliche per il binding bidirezionale
- Implementare validazione lato client e server
- Gestire correttamente il ciclo di vita del componente

### 2. Sicurezza
- Implementare CSRF protection
- Validare tutti gli input
- Gestire correttamente le sessioni
- Utilizzare middleware di autenticazione

### 3. UX/UI
- Fornire feedback immediato
- Implementare gestione errori
- Mantenere coerenza visiva
- Supportare responsive design

### 4. Performance
- Minimizzare le chiamate al server
- Ottimizzare il rendering
- Implementare caching quando appropriato

## Esempi Specifici

### Login
```blade
@volt
class LoginPage
{
    public $email = '';
    public $password = '';
    public $remember = false;
    
    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            return redirect()->intended(route('dashboard'));
        }
        
        $this->addError('email', __('Credenziali non valide'));
    }
}
@endvolt
```

### Register
```blade
@volt
class RegisterPage
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    
    public function register()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);
        
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password)
        ]);
        
        Auth::login($user);
        return redirect()->route('dashboard');
    }
}
@endvolt
```

### Logout
```blade
@volt
class LogoutPage
{
    public function mount()
    {
        try {
            Event::dispatch('auth.logout.attempting', [auth()->user()]);
            
            auth()->logout();
            session()->invalidate();
            session()->regenerateToken();
            
            Event::dispatch('auth.logout.successful');
            
            Log::info('Utente disconnesso', [
                'user_id' => auth()->id(),
                'timestamp' => now()
            ]);
            
            return redirect()->route('home');
        } catch (\Exception $e) {
            Log::error('Errore durante il logout: ' . $e->getMessage());
            session()->flash('error', __('Si è verificato un errore durante il logout'));
            return redirect()->back();
        }
    }
}
@endvolt
```

## Eventi e Logging

Ogni azione di autenticazione deve:
1. Emettere eventi appropriati
2. Registrare log per audit
3. Gestire errori in modo appropriato

## Collegamenti

- [Documentazione Volt](./volt-logout-2.md)
- [Best Practices Routing](./routing-best-practices.md)
- [Struttura Directory](./directory-structure-checklist.md)
- [Gestione Errori](./error-handling.md) 
- [Documentazione Volt](./volt-logout.md)
- [Best Practices Routing](./routing-best-practices.md)
- [Struttura Directory](./directory-structure-checklist.md)
- [Gestione Errori](./error-handling.md) 
- [Documentazione Volt](./volt_logout.md)
- [Best Practices Routing](./routing_best_practices.md)
- [Struttura Directory](./directory_structure_checklist.md)
- [Gestione Errori](./error_handling.md) 


---

## Fonte: `docs/architecture/structure.md`

---
title: "Modulo User"
type: concept
tags: [structure]
created: 2026-07-14
updated: 2026-07-14
qmd: "structure modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./architecture-rules.md"
  - "./architecture.md"
  - "./auth-blade-structure.md"
  - "../wiki/reference/raccolta-interfaccia.md#component-registration-1cce033f7f"
  - "./README.md"
  - "../wiki/reference/raccolta-verifiche.md#testing-structure-1b52fe3671"
  - "../wiki/reference/raccolta-strumenti.md#user-gdpr-decoupling-ee07f8444a"
  - "../wiki/reference/raccolta-strumenti.md#user-gdpr-oupling-ca9c0ade92"
---

# Modulo User

Data: 2025-04-23 19:09:56

## Informazioni generali

- **Namespace principale**: Modules\\User
Modules\\User\\Database\\Factories
Modules\\User\\Database\\Seeders
- **Pacchetto Composer**: laraxot/module_user_fila5
Marco Sottana
- **Dipendenze**: flowframe/laravel-trend * jenssegers/agent * laravel/passport * socialiteproviders/auth0 * spatie/laravel-personal-data-export * repositories type path url ../Xot type path url ../Tenant type path url ../UI 
- **Totale file PHP**: 673
- **Totale classi/interfacce**: 300

## Struttura delle directory

```

.devcontainer
.git
.git/branches
.git/hooks
.git/info
.git/logs
.git/logs/refs
.git/logs/refs/heads
.git/logs/refs/remotes
.git/logs/refs/remotes/aurmich
.git/objects
.git/objects/00
.git/objects/01
.git/objects/02
.git/objects/03
.git/objects/04
.git/objects/05
.git/objects/06
.git/objects/07
.git/objects/08
.git/objects/09
.git/objects/0a
.git/objects/0b
.git/objects/0c
.git/objects/0d
.git/objects/0e
.git/objects/0f
.git/objects/10
.git/objects/11
.git/objects/12
.git/objects/13
.git/objects/14
.git/objects/15
.git/objects/16
.git/objects/17
.git/objects/18
.git/objects/19
.git/objects/1a
.git/objects/1b
.git/objects/1c
.git/objects/1d
.git/objects/1e
.git/objects/1f
.git/objects/20
.git/objects/21
.git/objects/22
.git/objects/23
.git/objects/24
.git/objects/25
.git/objects/26
.git/objects/27
.git/objects/28
.git/objects/29
.git/objects/2a
.git/objects/2b
.git/objects/2c
.git/objects/2d
.git/objects/2e
.git/objects/2f
.git/objects/30
.git/objects/31
.git/objects/32
.git/objects/33
.git/objects/34
.git/objects/35
.git/objects/36
.git/objects/37
.git/objects/38
.git/objects/39
.git/objects/3a
.git/objects/3b
.git/objects/3c
.git/objects/3d
.git/objects/3e
.git/objects/3f
.git/objects/40
.git/objects/41
.git/objects/42
.git/objects/43
.git/objects/44
.git/objects/45
.git/objects/46
.git/objects/47
.git/objects/48
.git/objects/49
.git/objects/4a
.git/objects/4b
.git/objects/4c
.git/objects/4d
.git/objects/4e
.git/objects/4f
.git/objects/50
.git/objects/51
.git/objects/52
.git/objects/53
.git/objects/54
.git/objects/55
.git/objects/56
.git/objects/57
.git/objects/58
.git/objects/59
.git/objects/5a
.git/objects/5b
.git/objects/5c
.git/objects/5d
.git/objects/5e
.git/objects/5f
.git/objects/60
.git/objects/61
.git/objects/62
.git/objects/63
.git/objects/64
.git/objects/65
.git/objects/66
.git/objects/67
.git/objects/68
.git/objects/69
.git/objects/6a
.git/objects/6b
.git/objects/6c
.git/objects/6d
.git/objects/6e
.git/objects/6f
.git/objects/70
.git/objects/71
.git/objects/72
.git/objects/73
.git/objects/74
.git/objects/75
.git/objects/76
.git/objects/77
.git/objects/78
.git/objects/79
.git/objects/7a
.git/objects/7b
.git/objects/7c
.git/objects/7d
.git/objects/7e
.git/objects/7f
.git/objects/80
.git/objects/81
.git/objects/82
.git/objects/83
.git/objects/84
.git/objects/85
.git/objects/86
.git/objects/87
.git/objects/88
.git/objects/89
.git/objects/8a
.git/objects/8b
.git/objects/8c
.git/objects/8d
.git/objects/8e
.git/objects/8f
.git/objects/90
.git/objects/91
.git/objects/92
.git/objects/93
.git/objects/94
.git/objects/95
.git/objects/96
.git/objects/97
.git/objects/98
.git/objects/99
.git/objects/9a
.git/objects/9b
.git/objects/9c
.git/objects/9d
.git/objects/9e
.git/objects/9f
.git/objects/a0
.git/objects/a1
.git/objects/a2
.git/objects/a3
.git/objects/a4
.git/objects/a5
.git/objects/a6
.git/objects/a7
.git/objects/a8
.git/objects/a9
.git/objects/aa
.git/objects/ab
.git/objects/ac
.git/objects/ad
.git/objects/ae
.git/objects/af
.git/objects/b0
.git/objects/b1
.git/objects/b2
.git/objects/b3
.git/objects/b4
.git/objects/b5
.git/objects/b6
.git/objects/b7
.git/objects/b8
.git/objects/b9
.git/objects/ba
.git/objects/bb
.git/objects/bc
.git/objects/bd
.git/objects/be
.git/objects/bf
.git/objects/c0
.git/objects/c1
.git/objects/c2
.git/objects/c3
.git/objects/c4
.git/objects/c5
.git/objects/c6
.git/objects/c7
.git/objects/c8
.git/objects/c9
.git/objects/ca
.git/objects/cb
.git/objects/cc
.git/objects/cd
.git/objects/ce
.git/objects/cf
.git/objects/d0
.git/objects/d1
.git/objects/d2
.git/objects/d3
.git/objects/d4
.git/objects/d5
.git/objects/d6
.git/objects/d7
.git/objects/d8
.git/objects/d9
.git/objects/da
.git/objects/db
.git/objects/dc
.git/objects/dd
.git/objects/de
.git/objects/df
.git/objects/e0
.git/objects/e1
.git/objects/e2
.git/objects/e3
.git/objects/e4
.git/objects/e5
.git/objects/e6
.git/objects/e7
.git/objects/e8
.git/objects/e9
.git/objects/ea
.git/objects/ec
.git/objects/ed
.git/objects/ee
.git/objects/ef
.git/objects/f0
.git/objects/f1
.git/objects/f2
.git/objects/f3
.git/objects/f4
.git/objects/f5
.git/objects/f6
.git/objects/f7
.git/objects/f8
.git/objects/f9
.git/objects/fa
.git/objects/fb
.git/objects/fc
.git/objects/fd
.git/objects/fe
.git/objects/ff
.git/objects/info
.git/objects/pack
.git/refs
.git/refs/heads
.git/refs/remotes
.git/refs/remotes/aurmich
.git/refs/tags
.github
.github/workflows
.vscode
_docs
app
app/Actions
app/Actions/Otp
app/Actions/Socialite
app/Actions/Socialite/Utils
app/Console
app/Console/Commands
app/Contracts
app/Datas
app/Enums
app/Enums/Enums
app/Events
app/Exceptions
app/Facades
app/Filament
app/Filament/Actions
app/Filament/Actions/Profile
app/Filament/Clusters
app/Filament/Clusters/Appearance
app/Filament/Clusters/Appearance/Pages
app/Filament/Forms
app/Filament/Forms/Components
app/Filament/Pages
app/Filament/Pages/Auth
app/Filament/Pages/Tenancy
app/Filament/Resources
app/Filament/Resources/BaseProfileResource
app/Filament/Resources/BaseProfileResource/Pages
app/Filament/Resources/DeviceResource
app/Filament/Resources/DeviceResource/Pages
app/Filament/Resources/DeviceResource/RelationManagers
app/Filament/Resources/FeatureResource
app/Filament/Resources/FeatureResource/Pages
app/Filament/Resources/PermissionResource
app/Filament/Resources/PermissionResource/Pages
app/Filament/Resources/PermissionResource/RelationManager
app/Filament/Resources/ProfileResource
app/Filament/Resources/ProfileResource/Pages
app/Filament/Resources/RoleResource
app/Filament/Resources/RoleResource/Pages
app/Filament/Resources/RoleResource/RelationManagers
app/Filament/Resources/SocialProviderResource
app/Filament/Resources/SocialProviderResource/Pages
app/Filament/Resources/TeamResource
app/Filament/Resources/TeamResource/Pages
app/Filament/Resources/TeamResource/RelationManagers
app/Filament/Resources/TenantResource
app/Filament/Resources/TenantResource/Pages
app/Filament/Resources/TenantResource/RelationManagers
app/Filament/Resources/UserResource
app/Filament/Resources/UserResource/Actions
app/Filament/Resources/UserResource/Pages
app/Filament/Resources/UserResource/RelationManagers
app/Filament/Resources/UserResource/Widgets
app/Filament/Traits
app/Filament/Widgets
app/Filament/Widgets/Auth
app/Http
app/Http/Controllers
app/Http/Controllers/Api
app/Http/Controllers/Auth
app/Http/Controllers/Socialite
app/Http/Livewire
app/Http/Livewire/Auth
app/Http/Livewire/Auth/Passwords
app/Http/Livewire/Modals
app/Http/Livewire/Profile
app/Http/Livewire/Socialite
app/Http/Livewire/Team
app/Http/Middleware
app/Http/Requests
app/Http/Response
app/Listeners
app/Listeners/Auth
app/Livewire
app/Mail
app/Models
app/Models/Models
app/Models/Policies
app/Models/Scopes
app/Models/Traits
app/Notifications
app/Notifications/Auth
app/Providers
app/Providers/Filament
app/Rules
app/Support
app/Traits
app/View
app/View/Components
app/View/Components/Mail
app/View/View
app/View/View/Components
app_old
config
config_old
database
database/factories
database/migrations
database/seeders
database_old
docs
docs/Contracts
docs/Models
docs/OAuth
docs/database
docs/database/migrations
docs/fixes
docs/img
docs/lang
docs/lang/en
docs/phpstan
docs/roadmap
docs/roadmap/features
docs/traits
lang
lang/ar
lang/cs
lang/de
lang/el
lang/en
lang/es
lang/fa
lang/fi
lang/fr
lang/he
lang/hu
lang/id
lang/it
lang/ja
lang/ko
lang/lang
lang/lang/ar
lang/lang/cs
lang/lang/de
lang/lang/el
lang/lang/en
lang/lang/es
lang/lang/fa
lang/lang/fi
lang/lang/fr
lang/lang/he
lang/lang/hu
lang/lang/id
lang/lang/it
lang/lang/ja
lang/lang/ko
lang/lang/ms
lang/lang/nl
lang/lang/pl
lang/lang/pt_BR
lang/lang/pt_PT
lang/lang/ro
lang/lang/ru
lang/lang/sk
lang/lang/sl
lang/lang/sq
lang/lang/tr
lang/lang/uk
lang/lang/vi
lang/lang/zh_TW
lang/ms
lang/nl
lang/pl
lang/pt_BR
lang/pt_PT
lang/ro
lang/ru
lang/sk
lang/sl
lang/sq
lang/tr
lang/uk
lang/vi
lang/zh_TW
resources
resources/assets
resources/assets/js
resources/assets/sass
resources/css
resources/dist
resources/dist/assets
resources/img
resources/js
resources/js/components
resources/svg
resources/svg/navigation
resources/views
resources/views/Http
resources/views/Http/Livewire
resources/views/assets
resources/views/assets/css
resources/views/assets/js
resources/views/auth
resources/views/badges
resources/views/components
resources/views/components/blocks
resources/views/components/blocks/booking_form
resources/views/components/blocks/cta
resources/views/components/blocks/faq_accordion
resources/views/components/blocks/feature_sections
resources/views/components/blocks/footer
resources/views/components/blocks/hero
resources/views/components/blocks/paragraph
resources/views/components/blocks/sidebar
resources/views/components/blocks/testimonial_carousel
resources/views/components/layouts
resources/views/components/mail
resources/views/components/mail/html
resources/views/components/mail/html/themes
resources/views/components/mail/text
resources/views/components/ui
resources/views/components/ui/app
resources/views/components/ui/marketing
resources/views/config
docs
resources/views/emails
resources/views/filament
resources/views/filament/auth
resources/views/filament/auth/pages
resources/views/filament/clusters
resources/views/filament/clusters/appearance
resources/views/filament/clusters/appearance/pages
resources/views/filament/layouts
resources/views/filament/pages
resources/views/filament/resources
resources/views/filament/resources/user-resource
resources/views/filament/resources/user-resource/widgets
resources/views/filament/widgets
resources/views/layouts
resources/views/livewire
resources/views/livewire/auth
resources/views/livewire/auth/passwords
resources/views/livewire/modals
resources/views/livewire/profile
resources/views/livewire/socialite
resources/views/livewire/team
resources/views/notifications
resources/views/pages
resources/views/pages/auth
resources/views/pages/auth/password
resources/views/pages/dashboard
resources/views/pages/errors
resources/views/pages/genesis
resources/views/pages/learn
resources/views/pages/pages
resources/views/pages/profile
resources/views/resources
resources/views/resources/views
resources/views/routes
resources/views/widgets
resources/views/widgets/auth
resources_old
routes
routes_old
tests
tests/Feature
tests/Unit
tests_old
```

## Namespace e autoload

```json
    "autoload": {
        "psr-4": {
            "Modules\\User\\": "app/",
            "Modules\\User\\Database\\Factories\\": "database/factories/",
            "Modules\\User\\Database\\Seeders\\": "database/seeders/"
        }
    },
    "require": {
        "flowframe/laravel-trend": "*",
        "jenssegers/agent": "*",
        "laravel/passport": "*",
        "socialiteproviders/auth0": "*",
        "spatie/laravel-personal-data-export": "*"
    },
    "require-dev": {},
    "repositories": [
--
        "post-autoload-dump1": [
            "@php vendor/bin/testbench package:discover --ansi"
        ],
        "post-update-cmd": [
            "Illuminate\\Foundation\\ComposerScripts::postUpdate"
        ],
        "analyse": "vendor/bin/phpstan analyse",
        "test": "./vendor/bin/pest --no-coverage",
        "test-coverage": "vendor/bin/pest --coverage-html coverage",
        "format": "vendor/bin/php-cs-fixer fix --allow-risky=yes"
    },
    "config": {
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "dealerdirect/phpcodesniffer-composer-installer": true,
```

## Dipendenze da altri moduli

-      58 Modules\Xot\Contracts\UserContract;
-      54 Modules\Xot\Datas\XotData;
-      43 Modules\Xot\Filament\Resources\XotBaseResource\RelationManager\XotBaseRelationManager;
-      25 Modules\Xot\Database\Migrations\XotBaseMigration;
-      10 Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
-      10 Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;
-       9 Modules\Xot\Filament\Resources\XotBaseResource;
-       8 Modules\Xot\Contracts\ProfileContract;
-       6 Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord;
-       5 Modules\Tenant\Services\TenantService;

## Collegamenti alla documentazione generale

- [Analisi strutturale complessiva](/project_docs/phpstan/modules_structure_analysis.md)
- [Report PHPStan](/project_docs/phpstan/)


## Collegamenti tra versioni di structure.md
* [structure.md](bashscripts/project_docs/structure.md)
* [structure.md](../../../gdpr/project_docs/structure.md)
* [structure.md](../../../notify/project_docs/structure.md)
* [structure.md](../../../xot/project_docs/structure.md)
* [structure.md](../../../xot/project_docs/base/structure.md)
* [structure.md](../../../xot/project_docs/config/structure.md)
* [structure.md](../../../user/project_docs/structure.md)
* [structure.md](../../../ui/project_docs/structure.md)
* [structure.md](../../../lang/project_docs/structure.md)
* [structure.md](../../../job/project_docs/structure.md)
* [structure.md](../../../media/project_docs/structure.md)
* [structure.md](../../../tenant/project_docs/structure.md)
* [structure.md](../../../activity/project_docs/structure.md)
* [structure.md](../../../cms/project_docs/structure.md)
* [structure.md](../../../cms/project_docs/themes/structure.md)
* [structure.md](../../../cms/project_docs/components/structure.md)



---

## Fonte: `docs/core/architecture.md`

---
title: "Architettura Modulo User"
type: concept
tags: [architecture]
created: 2026-07-14
updated: 2026-07-14
qmd: "architecture architettura modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
---

# Architettura Modulo User

## 🏗️ Panoramica Architetturale

Il modulo User è il **modulo fondamentale** per la gestione degli utenti, autenticazione e autorizzazione nel sistema Laraxot.

## 🎯 Principi Fondamentali

### **DRY (Don't Repeat Yourself)**
- **Classe Base Unica:** Ogni modello estende solo il proprio BaseModel
- **Service Provider Centralizzati:** Funzionalità comuni in XotBaseServiceProvider
- **Template Standardizzati:** Strutture uniformi per tutti i componenti

### **KISS (Keep It Simple, Stupid)**
- **Ereditarietà Lineare:** Struttura semplice e prevedibile
- **Convenzioni Uniche:** Una sola convenzione per tutto il sistema
- **Interfacce Minimali:** Solo i metodi essenziali nelle classi base

## 🏛️ Struttura delle Classi Base

### **BaseModel (Modulo User)**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\Xot\Models\XotBaseModel;

abstract class BaseModel extends XotBaseModel
{
    // Funzionalità specifiche per tutti i modelli del modulo User
}
```

### **User Model**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User model.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $email_verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Team> $teams
 * @property-read Collection<int, Permission> $permissions
 */
class User extends BaseModel
{
    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** @var list<string> */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get user teams.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Team>
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_user')
                    ->withTimestamps();
    }

    /**
     * Get user permissions.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Permission>
     */
    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }
}
```

## 🔄 Flusso di Ereditarietà

```
XotBaseModel → BaseModel (User) → User concreto
XotBaseResource → Resource (User) → UserResource concreta
XotBaseRelationManager → RelationManager (User) → RelationManager concreto
XotBaseServiceProvider → ServiceProvider (User) → UserServiceProvider concreto
```

## 📋 Regole di Implementazione

### **1. Estensione Obbligatoria**
- **MAI** estendere direttamente `Illuminate\Database\Eloquent\Model`
- **MAI** estendere direttamente `Filament\Resources\Resource`
- **SEMPRE** estendere le classi base appropriate del modulo

### **2. Naming Conventions**
- **File:** lowercase con hyphens (`user-model.md`)
- **Cartelle:** lowercase con hyphens (`filament-resources/`)
- **Classi:** PascalCase (`UserModel`)
- **Metodi:** camelCase (`getUserData`)

### **3. Struttura Standard**
```
app/
├── models/          # Modelli dati
├── services/        # Servizi business
├── actions/         # Azioni specifiche
├── traits/          # Trait e comportamenti
├── notifications/   # Notifiche
├── mail/            # Mail e comunicazioni
├── datas/           # DTO e oggetti dati
├── enums/           # Enum e costanti
├── view/            # View e componenti
├── http/            # Controller e middleware
├── console/         # Comandi console
└── providers/       # Service provider
```

## 🚫 Anti-pattern da Evitare

### **1. Estensione Diretta**
```php
// MAI fare questo
class User extends \Illuminate\Database\Eloquent\Model
{
    // ...
}
```

### **2. Duplicazione Funzionalità**
```php
// MAI duplicare funzionalità già presenti nelle classi base
class CustomUser extends BaseModel
{
    public function getTableName() // Già presente in XotBaseModel
    {
        return $this->table;
    }
}
```

### **3. Convenzioni Inconsistenti**
```php
// MAI usare convenzioni diverse
class UserModel extends BaseModel // ✅ Corretto
class user_model extends BaseModel // ❌ Sbagliato
```

## ✅ Best Practices

### **1. Utilizzo Classi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\User\Models\BaseModel;

class Profile extends BaseModel
{
    // Implementazione specifica del modulo User
}
```

### **2. Override Metodi Base**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\User\Models\BaseModel;

class Profile extends BaseModel
{
    /**
     * Override del metodo base per personalizzazione
     */
    protected function getTableName(): string
    {
        return 'user_profiles';
    }
}
```

### **3. Estensione Funzionalità**
```php
<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Modules\User\Models\BaseModel;

class Profile extends BaseModel
{
    /**
     * Nuova funzionalità specifica del modulo User
     */
    public function getFullName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
```

## 🔧 Configurazione e Setup

### **1. Autoload Composer**
```json
{
    "autoload": {
        "psr-4": {
            "Modules\\User\\": "Modules/User/"
        }
    }
}
```

### **2. Service Provider Registration**
```php
// config/app.php
'providers' => [
    // ...
    Modules\User\Providers\UserServiceProvider::class,
],
```

### **3. Configurazione Modulo**
```php
// Modules/User/config/config.php
return [
    'name' => 'User Module',
    'version' => '1.0.0',
    // ...
];
```

## 📊 Metriche di Qualità

### **PHPStan Compliance**
- **Livello Minimo:** 9
- **Livello Target:** 10
- **Tipizzazione:** 100% esplicita
- **PHPDoc:** Completo per tutte le classi

### **Code Coverage**
- **Test Unitari:** 100% delle classi base
- **Test di Integrazione:** 100% delle funzionalità core
- **Test di Regressione:** Dopo ogni modifica

## 🔗 Collegamenti

- [Best Practices Sistema](../../../../docs/core/best-practices.md)
- [Convenzioni Sistema](../../../../docs/core/conventions.md)
- [Template Modulo](../../../../docs/templates/module-template.md)
- [PHPStan Guide](../development/phpstan-guide.md)

---

**Ultimo aggiornamento:** Gennaio 2025  
**Versione:** 2.0 - Consolidata DRY + KISS


---

## Fonte: `docs/wiki/Architecture.md`

---
module: User
concept: Architecture
last_updated: 2026-04-15
---

# User Module Architecture

The **User** module manages authentication, authorization, and profile data. It is a critical component that interacts with almost every other module in the system.

## 1. Core Responsibilities
- **Authentication**: Handling login, logout, and registration.
- **Authorization**: Managing roles and permissions (integrates with Spatie).
- **Security**: Multi-factor authentication (2FA) and SSO.
- **Profile Management**: Separating core auth data from user-specific details.

## 2. The Sacred Inheritance Chain
Following the [[BaseModel]] pattern, the user models follow this structure:

```text
User Model → BaseUser → XotBaseModel → Laravel Authenticatable
```

- **BaseUser**: Located in `Modules/User/Models/BaseUser.php`. It adds auth-specific traits and common user logic.

## 3. Directory Structure
The module follows the standard Laraxot structure:
- `app/Actions`: Core business logic (e.g., `CreateUserAction`, `Enable2FAAction`).
- `app/Filament`: Resources for managing Users, Roles, Permissions, and Tenants.
- `app/Contracts`: Interfaces like `UserContract` and `ProfileContract` for cross-module type safety.

## 4. Key Dependencies
- `laravel/passport`: OAuth2 server implementation.
- `spatie/laravel-permission`: Role-based access control.
- `pragmarx/google2fa-laravel`: TOTP implementation for 2FA.
- `socialiteproviders/auth0`: SSO integration.

---
**Related Pages:**
- [[User vs Profile]]
- [[Two-Factor Authentication]]
- [[Roles and Permissions]]


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/project-structure.DIVERGENZA.md`

---
title: "Divergenza da riconciliare: project-structure.md"
module: User
type: note
tags: [xot-5.39, riconciliazione, docs-ownership]
created: 2026-08-24
updated: 2026-08-24
---

# Divergenza: `project-structure.md`

Questo file veniva da `docs/wiki/integrations/modules/user/project-structure.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/User/docs/project-structure.md`
- versione recuperata: `laravel/Modules/User/docs/wiki/integrations/_da-riconciliare/project-structure.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../../stories/5.39.wiki-integrations-ownership.story.md).


---

## Fonte: `docs/wiki/integrations/_da-riconciliare/project-structure.md`

---
title: "Project Structure — Module User"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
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

# Project Structure — Module **User**

## Directory Structure

### ❌ Forbidden Root Folders

At module root level, these folders MUST NOT exist:
- ❌ `Actions/` (move to `app/Actions/`)
- ❌ `Application/` (move to `app/Application/`)
- ❌ `Events/` (move to `app/Events/`)
- ❌ `Listeners/` (move to `app/Listeners/`)
- ❌ `Database/` (rename to lowercase `database/`)

\`\`\`
./laravel/Modules/User/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index-1.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../..)
- [Global Rules](../../rules)
- [Global Skills](../../skills)
- [Global Commands](../../commands)
- [Global Memories](../../memories)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for User"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*

---

<!-- Merged from project-structure.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Project Structure — Module User"
type: documentation
created: 2026-05-11
updated: 2026-05-11
tags: [structure, architecture, module]
---

# Project Structure — Module **User**

## Directory Structure

### ❌ Forbidden Root Folders

At module root level, these folders MUST NOT exist:
- ❌ `Actions/` (move to `app/Actions/`)
- ❌ `Application/` (move to `app/Application/`)
- ❌ `Events/` (move to `app/Events/`)
- ❌ `Listeners/` (move to `app/Listeners/`)
- ❌ `Database/` (rename to lowercase `database/`)

\`\`\`
./laravel/Modules/User/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── memories/                 # Memorie progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── decisions/                # Architecture decision records
│   └── troubleshooting/          # Bug fixes, error resolutions
├── ON-DEMAND-PATTERN.md          # 🌟 QUESTO FILE — Pattern on-demand
├── QMD-SETUP.md                  # Configurazione QMD
├── PERFORMANCE-OPTIMIZATION.md    # Metriche e best practice
├── ARCHITECTURE.md               # (opzionale) Architettura modulo
├── on-demand-pattern.md          # 🌟 QUESTO FILE — Pattern on-demand
├── qmd-setup.md                  # Configurazione QMD
├── performance-optimization.md    # Metriche e best practice
├── architecture.md               # (opzionale) Architettura modulo
└── README.md                     # (opzionale) Overview modulo
\`\`\`

## File Chiave

| File | Purpose |
|------|---------|
| `wiki/index.md` | Catalogo di tutto il sapere del modulo |
| `wiki/log.md` | Storico attività (ingest/query/lint) |
| `wiki/rules/` | Regole + trigger map locale |
| `wiki/concepts/` | Concetti specifici del modulo |
| `on-demand-pattern.md` | **Leggi prima** — pattern da seguire |

## Convenzioni

### Naming

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

### Frontmatter Schema

\`\`\`yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: []  # Solo per raw sources
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - ../concepts/related.md
---
\`\`\`

### Link Rules

- **Interno modulo**: `[[concepts/page]]` o `[link](./concepts/page.md)`
- **Modulo altro**: `[[../../OtherModule/docs/wiki/concepts/page]]`
- **Project wiki**: `[Global rule](../../docs/wiki/rules/rule.md)`

## Workflow con On-Demand Pattern

\`\`\`mermaid
graph TD
    A[Task Received] --> B{Has trigger?}
    B -->|Yes| C[Read trigger_map]
    C --> D[Load specific file]
    B -->|No| E[qmd search]
    E --> D
    D --> F[Apply knowledge]
    F --> G[Update wiki/log]
\`\`\`

## Riferimenti Globali

- [Project Wiki Root](../..)
- [Global Rules](../../rules)
- [Global Skills](../../skills)
- [Global Commands](../../commands)
- [Global Memories](../../memories)

## Setup Iniziale (per nuovi moduli)

\`\`\`bash
# 1. Crea struttura wiki
mkdir -p docs/wiki/{rules,skills,commands,memories,concepts,entities,decisions,troubleshooting}

# 2. Crea INDEX files (già creati)
cp docs/wiki/rules/index.md docs/wiki/rules/
# ... etc

# 3. Aggiungi a QMD collection (opzionale, già incluso global)
# Il .qmd/index.yml include automaticamente docs/**/wiki/

# 4. Committa
git add docs/
git commit -m "docs: add wiki structure for User"
\`\`\`

---
*Pattern: On-Demand | Source: docs/wiki/*


---

## Fonte: `docs/wiki/integrations/on-demand-pattern.md`

---
title: "On-Demand Pattern — Module User"
type: documentation
created: 2026-05-11
updated: 2026-12-24
tags: [on-demand, pattern, wiki, qmd]
related:
  - ../../docs/wiki/rules/on-demand-pattern.md
  - ../../docs/wiki/concepts/llm-wiki-operational-discipline.md
---

# On-Demand Pattern — Module **User**

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](architecture-01.md)

## Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

## Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

## Come Funziona

### Step-by-Step

\`\`\`bash
# 1. Identifico il trigger nel task
# 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

# 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
# OPPURE
qmd search "<topic>"

# 4. Applico la regola/skill/command/memory
\`\`\`

### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

## Struttura di Questo Module

\`\`\`
./laravel/Modules/User/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/index.md      # Indice rules modulo-specifiche
    ├── skills/index.md     # Indice skills modulo-specifiche
    ├── commands/index.md   # Indici commands
    └── memories/index.md   # Indice memories
\`\`\`

## Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c user` |
| Wiki locale | `Read ./laravel/Modules/User/docs/wiki/index.md` |

## Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in agents.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/User/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

## Riferimenti

- [Global On-Demand Pattern](architecture-01.md)
- [LLM Wiki Operational Discipline](../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](./wiki/index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*
