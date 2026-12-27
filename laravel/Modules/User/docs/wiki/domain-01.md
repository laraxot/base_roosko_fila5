# domain-01

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/00-index.md`

# 📚 **Indice Documentazione Modulo User**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.5.0

## 🎯 **Lettura Essenziale**
1. [README.md](domain-01.md) - Panoramica completa del sistema di identità.
2. [roadmap.md](domain-08.md) - Evoluzione 2026: Biometric Auth & AI Moderation.
3. [philosophy.md](domain-09.md#philosophy-7b0270b522) - "Essere Unici": la gestione dell'identità digitale.

## 🏗️ **Architettura & Auth**
- 🔐 **[Authentication Flow](domain-13.md#authentication-f89a2e8f1e)** - Dettagli sul ciclo di vita della sessione.
- 📜 **[Permissions System](domain-13.md#permissions-59c6881f3f)** - Gestione ruoli e permessi con Spatie.
- 🎫 **[Passport & SSO](domain-10.md#passport-integration-6554360c03)** - Integrazione OAuth2 e Single Sign-On.
- 🧷 **[Passport Model Wrappers](domain-13.md#passport-model-wrappers-1a20b77b41)** - Mappa obbligatoria tra model vendor Passport e wrapper `Oauth*` locali.
- 🛡️ **[2FA Guide](domain-09.md#2fa-guide-af4c4a9a83)** - Implementazione dell'autenticazione a due fattori.

## 🪮 **Ponytail audit**
- 📋 **[Over-engineering audit](domain-07.md)** - Policy stub e contracts inutilizzati.
- 🗄️ **[Archiviazione Contracts orfani e backup lang](./wiki/decisions/contracts-and-lang-backup-archival-2026-06-30.md)** - `ModelContract`, `PassportHasApiTokensContract` archiviati (`.bak`); 281 backup lang → `lang/{locale}/*.php.bak` in-place ([regola no-Legacy](../../../../docs/wiki/concepts/no-legacy-folders-code.md)).

## 👤 **Profilo & Moderazione**
- 🧑‍🎨 **[Profile Management](domain-07.md)** - Gestione estesa dei dati utente (EAV).
- ⚖️ **[Moderation Strategy](domain-10.md#user-moderation-strategy-116eb0ca35)** - Workflow per approvazione e ban (dentisti, cliniche, utenti).
- 🧬 **[BaseUser Architecture](domain-02.md)** - La classe base che unifica l'identità nel sistema.

## ⚙️ **Integrazioni Filament**
- 🏗️ **[Filament Resources](domain-11.md#filament-resources-updated-9eb1e5d6e9)** - Gestione utenti, ruoli e permessi in v5.
- 🔑 **[Passport Cluster](domain-10.md#passport-cluster-summary-43b7091ca2)** - Gestione centralizzata delle chiavi API.
- ⚡ **[Auth Widgets](domain-11.md#login-widget-fix-ff948771b0)** - Componenti di login/registrazione riutilizzabili.
- 🔐 **[Socialite + Microsoft OAuth](domain-10.md#socialite-microsoft-integration-2ff3b001b3)** - Integrazione autenticazione Microsoft (NEW)

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Analysis](testing-quality-01.md)** - Report di conformità Level 10.
- 🚨 **[PHPStan Syntax Blockers 2026-03-10](./phpstan-syntax-blockers-2026-03-10.md)** - Severe syntax errors e merge marker da eliminare prima dell'analisi completa.
- 🧭 **[IDE Helper Models Wave 2026-03-10](./ide-helper-models-wave-2026-03-10.md)** - Distinzione tra errori sandbox e reali durante `php artisan ide-helper:models -W`.
- 🔬 **[Testing Identity](domain-14.md#testing-c7f6993de0)** - Test di autenticazione e autorizzazione (Pest).
- 🧬 **[Model Inheritance](domain-13.md#model-inheritance-rules-d0b6f34963)** - Regole per estendere il modello User.
- 🧪 **PSR-4 Test Helpers** - Nei test trait/helper preferire anonymous classes o fixture dedicate sotto `tests/` con percorso coerente PSR-4.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](domain-10.md#todo-13432f2375)** - Strategia per gestire i 550+ documenti accumulati.

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)
- `laravel/passport` - OAuth2 API
- `socialiteproviders/microsoft`, `socialiteproviders/auth0` - OAuth
- `flowframe/laravel-trend` - Statistiche
- `jenssegers/agent` - User-Agent
- `spatie/laravel-personal-data-export` - Export GDPR

## 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/README.md) - Core per la gestione dei trait `HasTeams`.
- [Tenant](../../Tenant/docs/README.md) - Risoluzione del Tenant corrente per l'utente.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](domain-10.md#dependency-intelligence-535a24e29f)


---

## Fonte: `docs/BUSINESS-LOGIC-DEEP-DIVE.md`

# User Module - Business Logic Deep Dive

## 🎯 Module Overview

Il modulo User è il foundation layer per l'authentication, authorization e multi-tenancy dell'intera applicazione. Gestisce utenti, ruoli, permessi, team e tenant con integrazione sociale OAuth.

## 🏗️ Core Architecture

### Authentication Layer
```
BaseUser (Authenticatable)
├── HasApiTokens (Passport)
├── MustVerifyEmail
├── HasFactory
├── Notifiable
├── HasRoles (Spatie)
├── HasPermissions (Spatie)
├── HasTeams (Custom)
├── HasMedia (Spatie)
└── HasTenants (Filament)
```

### Business Logic Components

#### 1. User Identity Management
**Purpose**: Gestione identità utente completa con profili estesi
**Core Models**:
- `BaseUser.php` - 400+ linee, gestisce authentication + authorization + profiling
- `User.php` - Extension del BaseUser per l'applicazione
- `Profile.php` - Dati profilo estesi utente

**Business Rules**:
```php
// User lifecycle management
class UserLifecycleService
{
    public function createUser(array $data): User
    {
        // 1. Validate user data
        // 2. Create user record
        // 3. Assign default role
        // 4. Create profile
        // 5. Send welcome email
        // 6. Log activity
    }

    public function activateUser(User $user): bool
    {
        // 1. Update status
        // 2. Send activation email
        // 3. Create authentication log
        // 4. Clear failed attempts
    }

    public function deactivateUser(User $user, string $reason): bool
    {
        // 1. Revoke tokens
        // 2. Clear sessions
        // 3. Log deactivation
        // 4. Notify administrators
    }
}
```

#### 2. Multi-Tenant Architecture
**Purpose**: Isolamento dati per tenant multipli
**Core Models**:
- `BaseTenant.php` - Tenant configuration e metadata
- `Tenant.php` - Implementazione tenant specifica
- `TenantUser.php` - Relazione many-to-many con roles

**Business Logic**:
```php
// Tenant isolation patterns
abstract class TenantAwareModel extends BaseModel
{
    protected static function booted()
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (auth()->check() && auth()->user()->currentTenant) {
                $builder->where('tenant_id', auth()->user()->currentTenant->id);
            }
        });

        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->currentTenant) {
                $model->tenant_id = auth()->user()->currentTenant->id;
            }
        });
    }
}

// Tenant switching logic
class TenantSwitchingService
{
    public function switchTenant(User $user, Tenant $tenant): bool
    {
        // 1. Verify user has access to tenant
        // 2. Clear current session data
        // 3. Update current_tenant_id
        // 4. Refresh permissions
        // 5. Redirect to tenant dashboard
    }
}
```

#### 3. Team Management System
**Purpose**: Gestione team collaborativi con ruoli gerarchici
**Core Models**:
- `BaseTeam.php` - Team configuration e settings
- `Team.php` - Team implementation
- `TeamUser.php` - Membership con ruoli
- `TeamInvitation.php` - Sistema inviti

**Business Patterns**:
```php
// Team hierarchy and permissions
class TeamHierarchyService
{
    public function getTeamHierarchy(Team $team): Collection
    {
        return Team::where('parent_id', $team->id)
            ->with(['children', 'users'])
            ->get()
            ->map(function ($childTeam) {
                return [
                    'team' => $childTeam,
                    'children' => $this->getTeamHierarchy($childTeam),
                    'permissions' => $this->getTeamPermissions($childTeam),
                ];
            });
    }

    public function inheritPermissions(Team $childTeam, Team $parentTeam): void
    {
        $parentPermissions = $parentTeam->permissions;
        foreach ($parentPermissions as $permission) {
            if (!$childTeam->hasPermissionTo($permission)) {
                $childTeam->givePermissionTo($permission);
            }
        }
    }
}

// Team invitation workflow
class TeamInvitationService
{
    public function inviteUser(Team $team, string $email, array $roles = []): TeamInvitation
    {
        // 1. Check if user already exists
        // 2. Create invitation record
        // 3. Generate secure token
        // 4. Send invitation email
        // 5. Log invitation activity
        // 6. Set expiration (7 days)
    }

    public function acceptInvitation(string $token): bool
    {
        // 1. Validate token and expiration
        // 2. Create or link user
        // 3. Add user to team
        // 4. Assign roles
        // 5. Send welcome email
        // 6. Delete invitation
    }
}
```

#### 4. Permission & Role System
**Purpose**: Granular access control con ereditarietà
**Core Models**:
- `Permission.php` - Permessi atomici
- `Role.php` - Raggruppamenti permessi
- `ModelHasPermission.php` - Direct permissions
- `ModelHasRole.php` - Role assignments

**Advanced Patterns**:
```php
// Dynamic permission system
class DynamicPermissionService
{
    public function createResourcePermissions(string $resource): void
    {
        $actions = ['view', 'create', 'update', 'delete', 'manage'];
        foreach ($actions as $action) {
            Permission::firstOrCreate([
                'name' => "{$action}_{$resource}",
                'guard_name' => 'web',
                'module' => $this->getModuleFromResource($resource),
            ]);
        }
    }

    public function syncUserPermissions(User $user): void
    {
        // 1. Get all role permissions
        $rolePermissions = $user->roles()
            ->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten()
            ->unique('id');

        // 2. Get direct permissions
        $directPermissions = $user->permissions;

        // 3. Merge and sync
        $allPermissions = $rolePermissions->merge($directPermissions)->unique('id');

        // 4. Cache for performance
        Cache::put("user_permissions_{$user->id}", $allPermissions, 3600);
    }
}

// Context-aware permissions
class ContextualPermissionService
{
    public function userCan(User $user, string $permission, ?Model $model = null): bool
    {
        // 1. Check direct permission
        if ($user->hasDirectPermission($permission)) {
            return true;
        }

        // 2. Check role-based permission
        if ($user->hasPermissionTo($permission)) {
            return true;
        }

        // 3. Check model-specific permission
        if ($model && $this->hasModelPermission($user, $permission, $model)) {
            return true;
        }

        // 4. Check context-specific rules
        return $this->checkContextualRules($user, $permission, $model);
    }

    private function checkContextualRules(User $user, string $permission, ?Model $model): bool
    {
        // Owner can always edit their content
        if ($model && isset($model->user_id) && $model->user_id === $user->id) {
            return str_contains($permission, 'edit') || str_contains($permission, 'delete');
        }

        // Team members can view team content
        if ($model && isset($model->team_id) && $user->teams->contains('id', $model->team_id)) {
            return str_contains($permission, 'view');
        }

        return false;
    }
}
```

#### 5. Social Authentication
**Purpose**: Login con provider esterni (Google, Facebook, GitHub)
**Core Models**:
- `SocialProvider.php` - Configurazione provider
- `SocialiteUser.php` - Collegamento accounts esterni

**Integration Patterns**:
```php
// Social authentication flow
class SocialAuthenticationService
{
    public function handleProviderCallback(string $provider, SocialiteUser $socialiteUser): User
    {
        // 1. Find existing social connection
        $existingSocial = SocialiteUser::where('provider', $provider)
            ->where('provider_id', $socialiteUser->getId())
            ->first();

        if ($existingSocial) {
            return $this->loginExistingUser($existingSocial->user);
        }

        // 2. Try to find user by email
        $user = User::where('email', $socialiteUser->getEmail())->first();

        if ($user) {
            return $this->linkSocialAccount($user, $provider, $socialiteUser);
        }

        // 3. Create new user
        return $this->createUserFromSocial($provider, $socialiteUser);
    }

    private function createUserFromSocial(string $provider, SocialiteUser $socialiteUser): User
    {
        DB::transaction(function () use ($provider, $socialiteUser) {
            // Create user
            $user = User::create([
                'name' => $socialiteUser->getName(),
                'email' => $socialiteUser->getEmail(),
                'email_verified_at' => now(),
                'avatar' => $socialiteUser->getAvatar(),
            ]);

            // Create social link
            $user->socialiteUsers()->create([
                'provider' => $provider,
                'provider_id' => $socialiteUser->getId(),
                'provider_token' => $socialiteUser->token,
                'provider_refresh_token' => $socialiteUser->refreshToken,
            ]);

            // Assign default role
            $user->assignRole('user');

            // Create profile
            $user->profile()->create([
                'avatar_url' => $socialiteUser->getAvatar(),
                'provider_data' => json_encode($socialiteUser->getRaw()),
            ]);

            return $user;
        });
    }
}
```

#### 6. Device Management
**Purpose**: Tracking e gestione dispositivi utente
**Core Models**:
- `Device.php` - Informazioni dispositivo
- `DeviceUser.php` - Associazione user-device
- `AuthenticationLog.php` - Log accessi

**Security Patterns**:
```php
// Device fingerprinting and security
class DeviceSecurityService
{
    public function registerDevice(User $user, Request $request): Device
    {
        $fingerprint = $this->generateDeviceFingerprint($request);

        $device = Device::firstOrCreate([
            'fingerprint' => $fingerprint,
        ], [
            'name' => $this->getDeviceName($request),
            'type' => $this->getDeviceType($request),
            'browser' => $request->header('User-Agent'),
            'platform' => $this->getPlatform($request),
            'ip_address' => $request->ip(),
            'is_trusted' => false,
        ]);

        $user->devices()->syncWithoutDetaching([$device->id => [
            'last_used_at' => now(),
            'login_count' => DB::raw('login_count + 1'),
        ]]);

        return $device;
    }

    public function detectSuspiciousActivity(User $user, Device $device): bool
    {
        // 1. Check unusual location
        $recentIps = $user->authenticationLogs()
            ->where('created_at', '>', now()->subDays(30))
            ->pluck('ip_address')
            ->unique();

        if ($recentIps->count() > 1 && !$recentIps->contains($device->ip_address)) {
            $this->notifySecurityTeam($user, 'unusual_location', $device);
            return true;
        }

        // 2. Check unusual timing
        $lastLogin = $user->authenticationLogs()->latest()->first();
        if ($lastLogin && $lastLogin->created_at->diffInMinutes(now()) < 5) {
            $this->notifySecurityTeam($user, 'rapid_login', $device);
            return true;
        }

        return false;
    }
}
```

## 🎨 Design Patterns Utilizzati

### 1. Repository Pattern
```php
// User repository with advanced querying
class UserRepository
{
    public function findActiveUsersWithRoles(): Collection
    {
        return User::with(['roles', 'permissions'])
            ->where('is_active', true)
            ->whereNotNull('email_verified_at')
            ->get();
    }

    public function findByTeamAndRole(Team $team, string $role): Collection
    {
        return User::whereHas('teams', function ($query) use ($team) {
            $query->where('team_id', $team->id);
        })->whereHas('roles', function ($query) use ($role) {
            $query->where('name', $role);
        })->get();
    }
}
```

### 2. Observer Pattern
```php
// User model observers
class UserObserver
{
    public function creating(User $user): void
    {
        // Generate UUID if not set
        if (!$user->id) {
            $user->id = Str::uuid();
        }

        // Set default tenant if multi-tenant
        if (!$user->tenant_id && auth()->check()) {
            $user->tenant_id = auth()->user()->currentTenant?->id;
        }
    }

    public function created(User $user): void
    {
        // Create default profile
        $user->profile()->create([
            'display_name' => $user->name,
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ]);

        // Assign default role
        $user->assignRole('user');

        // Send welcome email
        $user->notify(new WelcomeNotification());
    }

    public function updated(User $user): void
    {
        // Clear permission cache when roles change
        if ($user->isDirty('roles')) {
            Cache::forget("user_permissions_{$user->id}");
        }

        // Log important changes
        if ($user->isDirty(['email', 'password'])) {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties($user->getDirty())
                ->log('user_updated');
        }
    }
}
```

### 3. Strategy Pattern
```php
// Authentication strategy
interface AuthenticationStrategyInterface
{
    public function authenticate(array $credentials): bool;
    public function supports(string $type): bool;
}

class LocalAuthenticationStrategy implements AuthenticationStrategyInterface
{
    public function authenticate(array $credentials): bool
    {
        return auth()->attempt($credentials);
    }

    public function supports(string $type): bool
    {
        return $type === 'local';
    }
}

class LdapAuthenticationStrategy implements AuthenticationStrategyInterface
{
    public function authenticate(array $credentials): bool
    {
        // LDAP authentication logic
        return $this->ldapService->authenticate($credentials);
    }

    public function supports(string $type): bool
    {
        return $type === 'ldap';
    }
}

class AuthenticationManager
{
    private array $strategies = [];

    public function addStrategy(AuthenticationStrategyInterface $strategy): void
    {
        $this->strategies[] = $strategy;
    }

    public function authenticate(string $type, array $credentials): bool
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->supports($type)) {
                return $strategy->authenticate($credentials);
            }
        }

        throw new UnsupportedAuthenticationTypeException($type);
    }
}
```

## 🔧 Technical Debt & Issues

### 1. BaseUser Complexity
**Problem**: 400+ linee in un singolo model
**Issues**:
- Troppi concerns in una classe
- Difficile testing e maintenance
- Violazione SRP

**Solution**:
```php
// Decomposed user model
class User extends Authenticatable implements UserContract
{
    use HasFactory, Notifiable, HasRoles;

    // Only core user data and relationships
}

// Separate concerns
class UserProfileService {
    // Profile management logic
}

class UserSecurityService {
    // Security and authentication logic
}

class UserTeamService {
    // Team management logic
}
```

### 2. Trait Mixing Issues
**Problem**: Conflitti tra traits multipli
**Examples**:
- `HasTeams` + `HasRoles` method conflicts
- `HasMedia` + `HasUuids` property conflicts

**Solutions**:
```php
// Trait conflict resolution
trait HasTeamsResolved
{
    use HasTeams {
        HasTeams::teams as protected teamsRelation;
    }

    public function teams(): BelongsToMany
    {
        return $this->teamsRelation()->withTimestamps();
    }
}
```

### 3. Permission Caching Issues
**Problem**: Cache invalidation inconsistente
**Impact**: Stale permissions, security risks

**Solution**:
```php
// Centralized permission cache management
class PermissionCacheManager
{
    public function invalidateUserPermissions(User $user): void
    {
        Cache::forget("user_permissions_{$user->id}");
        Cache::forget("user_roles_{$user->id}");

        // Invalidate team permissions if user is in teams
        foreach ($user->teams as $team) {
            Cache::forget("team_permissions_{$team->id}");
        }
    }

    public function warmUpUserPermissions(User $user): void
    {
        $permissions = $user->getAllPermissions();
        Cache::put("user_permissions_{$user->id}", $permissions, 3600);
    }
}
```

## 📊 Performance Optimizations

### 1. Eager Loading Strategy
```php
// Optimized user loading
class UserQueryService
{
    public function getUsersForDashboard(): Collection
    {
        return User::with([
            'profile:id,user_id,display_name,avatar_url',
            'roles:id,name,color',
            'currentTeam:id,name',
            'devices' => fn($q) => $q->where('last_used_at', '>', now()->subDays(30)),
        ])->get();
    }

    public function getUsersForAdmin(): Collection
    {
        return User::with([
            'profile',
            'roles.permissions',
            'teams',
            'devices',
            'authenticationLogs' => fn($q) => $q->latest()->limit(5),
        ])->get();
    }
}
```

### 2. Database Optimization
```php
// Optimized queries with indexes
class OptimizedUserQueries
{
    public function activeUsersCount(): int
    {
        return Cache::remember('active_users_count', 3600, function () {
            return User::where('is_active', true)
                ->whereNotNull('email_verified_at')
                ->count();
        });
    }

    public function usersWithRole(string $role): Builder
    {
        return User::select(['id', 'name', 'email'])
            ->whereHas('roles', function ($query) use ($role) {
                $query->where('name', $role);
            });
    }
}
```

## 🚀 Modern Laravel 12 + PHP 8.3 Patterns

### 1. Enum Integration
```php
// Modern enums for type safety
enum UserStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case PENDING = 'pending';
    case SUSPENDED = 'suspended';

    public function color(): string
    {
        return match($this) {
            self::ACTIVE => 'success',
            self::PENDING => 'warning',
            self::INACTIVE, self::SUSPENDED => 'danger',
        };
    }

    public function canLogin(): bool
    {
        return $this === self::ACTIVE;
    }
}

enum UserRole: string
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case USER = 'user';
    case GUEST = 'guest';

    public function permissions(): array
    {
        return match($this) {
            self::ADMIN => ['*'],
            self::MANAGER => ['manage_team', 'view_reports'],
            self::USER => ['view_dashboard'],
            self::GUEST => ['view_public'],
        };
    }
}
```

### 2. Enhanced Type Safety
```php
// Modern user model with strict typing
class User extends Authenticatable
{
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'email_verified_at' => 'datetime',
            'password_expires_at' => 'datetime',
            'is_active' => 'boolean',
            'is_otp' => 'boolean',
            'status' => UserStatus::class,
            'settings' => 'encrypted:json',
            'metadata' => UserMetadata::class, // Custom cast
        ];
    }
}

// Custom cast for user metadata
class UserMetadata implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ?UserMetadataValue
    {
        return $value ? new UserMetadataValue(json_decode($value, true)) : null;
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        return $value ? json_encode($value instanceof UserMetadataValue ? $value->toArray() : $value) : null;
    }
}
```

## 📈 Metrics & KPIs

### Current State
- **User Model Complexity**: 400+ lines (High)
- **Trait Conflicts**: 3 documented conflicts
- **Permission Query Time**: 150ms average
- **Cache Hit Rate**: 65%
- **Test Coverage**: 60%

### Target State
- **User Model Complexity**: <200 lines (Medium)
- **Trait Conflicts**: 0
- **Permission Query Time**: <50ms
- **Cache Hit Rate**: 90%+
- **Test Coverage**: 85%+

## 🎯 Refactoring Roadmap

### Phase 1: Decomposition (Week 1)
1. Extract services from BaseUser
2. Resolve trait conflicts
3. Implement proper interfaces

### Phase 2: Performance (Week 2)
1. Optimize queries
2. Implement caching strategy
3. Add database indexes

### Phase 3: Modernization (Week 3)
1. Add enum support
2. Enhance type safety
3. Implement readonly classes

### Phase 4: Testing (Week 4)
1. Add comprehensive tests
2. Performance benchmarks
3. Security audits

Il modulo User rappresenta la spina dorsale dell'applicazione e richiede particular attenzione per refactoring e ottimizzazione seguendo principi SOLID e DRY.

---

## Fonte: `docs/DATABASE-SCHEMA.md`

---
title: "User Module Database Schema"
type: reference
tags: [user, database, schema]
created: 2026-07-28
updated: 2026-07-28
---

# User Module — Database Schema

## Core Tables

### users
```sql
id UUID PRIMARY KEY
email VARCHAR(255) UNIQUE NOT NULL
password VARCHAR(255) NOT NULL
name VARCHAR(255)
email_verified_at TIMESTAMP NULL
created_at, updated_at TIMESTAMP
deleted_at TIMESTAMP NULL (soft delete)
```

### teams
```sql
id UUID PRIMARY KEY
user_id UUID NOT NULL (team owner)
name VARCHAR(255)
created_at, updated_at TIMESTAMP
FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
```

### tenants
```sql
id UUID PRIMARY KEY
name VARCHAR(255)
slug VARCHAR(255) UNIQUE
domain VARCHAR(255) UNIQUE
created_at, updated_at TIMESTAMP
```

## Spatie Permission Tables

### roles
```sql
id BIGINT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(125) UNIQUE NOT NULL
guard_name VARCHAR(125) DEFAULT 'web'
created_at, updated_at TIMESTAMP
```

### permissions
```sql
id BIGINT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(125) UNIQUE NOT NULL
guard_name VARCHAR(125) DEFAULT 'web'
created_at, updated_at TIMESTAMP
```

### model_has_role
```sql
role_id BIGINT NOT NULL
model_id UUID NOT NULL
model_type VARCHAR(255) NOT NULL
PRIMARY KEY (role_id, model_id, model_type)
FOREIGN KEY(role_id) REFERENCES roles(id) ON DELETE CASCADE
```

### model_has_permission
```sql
permission_id BIGINT NOT NULL
model_id UUID NOT NULL
model_type VARCHAR(255) NOT NULL
PRIMARY KEY (permission_id, model_id, model_type)
FOREIGN KEY(permission_id) REFERENCES permissions(id) ON DELETE CASCADE
```

## Key Constraints

- **users.id:** UUID (not auto-increment)
- **users.email:** Unique, indexed for login
- **users.deleted_at:** Soft delete (NULL = active)
- **teams.user_id:** Cascade delete (if owner deleted, team deleted)
- **Role/Permission names:** Unique within guard_name

## Indexes

- `users(email)` — login lookups
- `users(deleted_at)` — soft delete filtering
- `teams(user_id)` — user → teams
- `roles(name, guard_name)` — role lookups
- `permissions(name, guard_name)` — permission lookups


---

## Fonte: `docs/MODEL-INHERITANCE-ANALYSIS.md`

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
- [BaseModel](../app/Models/BaseModel.php)
- [BasePivot](../app/Models/BasePivot.php)
- [BaseMorphPivot](../app/Models/BaseMorphPivot.php)
- [XotBaseModel](../../Xot/app/Models/XotBaseModel.php)
- [XotBasePivot](../../Xot/app/Models/XotBasePivot.php)
- [XotBaseMorphPivot](../../Xot/app/Models/XotBaseMorphPivot.php)


---

## Fonte: `docs/PANDOC-GUIDE.md`

---
title: Pandoc Documentation Generation Guide
description: How to convert module documentation to multiple formats using Pandoc
---

# Pandoc Documentation Generation

This guide explains how to generate distributable documentation for this module using Pandoc.

## Installation

Pandoc is installed at `~/.local/bin/pandoc`. Verify:

```bash
pandoc --version
# pandoc 3.10.1
# Features: +server +lua
```

## Generate HTML

Convert markdown files to standalone HTML:

```bash
# Single file
pandoc -s -t html docs/README.md -o docs/README.html

# With table of contents
pandoc -s --toc -N -t html docs/README.md -o docs/README.html
```

## Generate PDF

Convert to PDF (requires LaTeX):

```bash
# Basic PDF
pandoc docs/README.md -o docs/README.pdf

# PDF with TOC and numbered sections
pandoc -N --toc docs/README.md -o docs/README.pdf
```

## Batch Generate

Convert all markdown files in this directory:

```bash
#!/bin/bash
for file in *.md; do
  base=$(basename "$file" .md)
  pandoc -s --toc -N "$file" -o "${base}.html"
  pandoc -N --toc "$file" -o "${base}.pdf"
  echo "Generated: ${base}.html ${base}.pdf"
done
```

## Options

| Option | Effect |
|--------|--------|
| `-s` | Standalone output |
| `--toc` | Table of contents |
| `-N` | Number sections |
| `--pdf-engine=pdflatex` | LaTeX engine |

## References

- Installation: docs/wiki/tools/pandoc-installation.md
- Usage guide: docs/wiki/tools/pandoc-usage.md
- Official: https://pandoc.org


---

## Fonte: `docs/QUERY-OPTIMIZATION-ANALYSIS.md`

# User Module - Query Optimization Analysis

## Overview
The User module has several critical performance issues related to authentication, authorization, and user management. As the foundation for all user operations, these inefficiencies cascade throughout the entire application.

## Critical Query Issues Identified

### 1. Authentication Log Processing (CRITICAL IMPACT)

**File**: `Modules/User/app/Listeners/OtherDeviceLogoutListener.php:42`
**Current Implementation**:
```php
foreach ($user->authentications()->whereLoginSuccessful(true)->whereNull('logout_at')->get() as $log) {
    if ($log->getKey() !== $authenticationLog->getKey()) {
        $log->update([
            'cleared_by_user' => true,
            'logout_at' => now(),
        ]);
    }
}
```

**Problem Analysis**:
- Individual UPDATE queries for each authentication log
- Loads all records into memory before filtering
- No bulk update operations
- For a user with 100 active sessions: 1 SELECT + 99 individual UPDATEs = 100 queries

**Impact**: Heavy users can have dozens of active sessions, causing significant database load

**Immediate Fix**:
```php
// Single bulk update query
$user->authentications()
    ->whereLoginSuccessful(true)
    ->whereNull('logout_at')
    ->where('id', '!=', $authenticationLog->getKey())
    ->update([
        'cleared_by_user' => true,
        'logout_at' => now(),
    ]);
```

**Performance Improvement**: 100 queries → 1 query (99% reduction)

### 2. User Role/Permission Loading (HIGH IMPACT)

**File**: `Modules/User/app/Models/BaseUser.php:190-192`
**Current Implementation**:
```php
protected $with = [
    // Removed 'roles' to reduce memory usage - load explicitly when needed
];
```

**Problem Analysis**:
- Critical relationships not eagerly loaded by default
- Every role/permission check triggers additional queries
- Authorization checks cause N+1 queries throughout the application

**Impact**: Every authenticated request triggers multiple role/permission queries

**Authorization Query Pattern Issues**:
```php
// Current pattern found throughout the app
if ($user->hasRole('admin')) { // Query 1: Load roles
    if ($user->can('manage_customers')) { // Query 2: Load permissions
        // Action
    }
}
```

**Optimization Strategy**:
```php
// 1. Smart eager loading based on context
class User extends BaseUser
{
    protected $with = ['roles.permissions'];

    // Alternative: Context-aware loading
    public function scopeWithAuthData($query)
    {
        return $query->with([
            'roles.permissions',
            'permissions',
            'teams.permissions'
        ]);
    }
}

// 2. Permission caching
class CachedUserPermissions
{
    public function userCan(User $user, string $permission): bool
    {
        $cacheKey = "user_permissions_{$user->id}";

        $permissions = Cache::remember($cacheKey, 300, function() use ($user) {
            return $user->getAllPermissions()->pluck('name')->toArray();
        });

        return in_array($permission, $permissions);
    }
}
```

### 3. Team Membership Queries (HIGH IMPACT)

**File**: Various team-related files
**Current Patterns**:
```php
// Pattern found in multiple places
$teams = $user->teams; // Triggers query
foreach ($teams as $team) {
    $members = $team->users; // N+1 query for each team
    $permissions = $team->permissions; // Another N+1 query
}
```

**Problem Analysis**:
- No eager loading for team relationships
- Repeated queries for team members and permissions
- Team switching triggers multiple database hits

**Optimization**:
```php
// Optimized team loading
class UserTeamService
{
    public function getUserTeamsWithData(User $user): Collection
    {
        return $user->teams()
            ->with([
                'users:id,name,email',
                'permissions:id,name',
                'owner:id,name'
            ])
            ->withCount('users')
            ->get();
    }

    public function switchUserTeam(User $user, int $teamId): bool
    {
        // Validate team membership with single query
        $team = $user->teams()
            ->where('teams.id', $teamId)
            ->first();

        if (!$team) {
            return false;
        }

        // Update current team
        $user->update(['current_team_id' => $teamId]);

        // Clear permission cache
        Cache::forget("user_permissions_{$user->id}");

        return true;
    }
}
```

### 4. User Search and Filtering (MEDIUM IMPACT)

**File**: User resource and search implementations
**Problem**: Inefficient search patterns without proper indexing

**Current Pattern**:
```php
// Found in user searches
User::where('name', 'LIKE', "%{$search}%")
    ->orWhere('email', 'LIKE', "%{$search}%")
    ->get(); // No pagination, no optimization
```

**Issues**:
- Full table scans on LIKE queries
- No proper text indexing
- Missing pagination for large result sets

**Optimization**:
```sql
-- Add full-text search indexes
ALTER TABLE users ADD FULLTEXT(name, email);
CREATE INDEX idx_users_name_email ON users(name, email);
CREATE INDEX idx_users_active_type ON users(is_active, type);
```

```php
// Optimized search implementation
class UserSearchService
{
    public function searchUsers(string $query, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $builder = User::query();

        // Use full-text search for better performance
        if (strlen($query) >= 3) {
            $builder->whereRaw("MATCH(name, email) AGAINST(? IN BOOLEAN MODE)", [$query]);
        } else {
            $builder->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "{$query}%")
                  ->orWhere('email', 'LIKE', "{$query}%");
            });
        }

        // Apply filters efficiently
        if (isset($filters['type'])) {
            $builder->where('type', $filters['type']);
        }

        if (isset($filters['active'])) {
            $builder->where('is_active', $filters['active']);
        }

        return $builder->with(['roles:id,name', 'currentTeam:id,name'])
            ->select(['id', 'name', 'email', 'type', 'is_active', 'current_team_id'])
            ->paginate($perPage);
    }
}
```

### 5. Password Policy Validation (LOW IMPACT)

**File**: Password validation implementations
**Problem**: Repeated database queries for password history

**Current Pattern**:
```php
// Check password history
$recentPasswords = $user->passwordHistory()
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get(); // Separate query each time

foreach ($recentPasswords as $old) {
    if (Hash::check($newPassword, $old->password)) {
        // Password already used
    }
}
```

**Optimization**:
```php
class PasswordPolicyService
{
    public function validatePasswordHistory(User $user, string $newPassword): bool
    {
        // Single query with limit
        $recentHashes = $user->passwordHistory()
            ->orderBy('created_at', 'desc')
            ->limit(config('auth.password_history_limit', 5))
            ->pluck('password')
            ->toArray();

        // Use PHP array operations for hash checking
        foreach ($recentHashes as $hash) {
            if (Hash::check($newPassword, $hash)) {
                return false;
            }
        }

        return true;
    }
}
```

## Database Schema Optimizations

### Critical Indexes
```sql
-- Authentication logs performance
CREATE INDEX idx_auth_logs_user_active ON authentication_logs(authenticatable_id, logout_at, login_successful);
CREATE INDEX idx_auth_logs_cleanup ON authentication_logs(logout_at, created_at) WHERE logout_at IS NOT NULL;

-- User role assignments
CREATE INDEX idx_model_has_roles_user ON model_has_roles(model_id, model_type) WHERE model_type = 'App\\Models\\User';

-- Team memberships
CREATE INDEX idx_team_user_user_team ON team_user(user_id, team_id, role);
CREATE INDEX idx_team_user_team_role ON team_user(team_id, role);

-- User search optimization
CREATE INDEX idx_users_search ON users(name, email, is_active);
CREATE INDEX idx_users_type_active ON users(type, is_active);

-- Password expiry tracking
CREATE INDEX idx_users_password_expires ON users(password_expires_at) WHERE password_expires_at IS NOT NULL;
```

### Table Partitioning for Large Datasets
```sql
-- Partition authentication logs by month
ALTER TABLE authentication_logs PARTITION BY RANGE (MONTH(created_at)) (
    PARTITION p202401 VALUES LESS THAN (2),
    PARTITION p202402 VALUES LESS THAN (3),
    -- ... continue for each month
    PARTITION pmax VALUES LESS THAN MAXVALUE
);
```

## Caching Strategy

### User Permission Caching
```php
class UserPermissionCache
{
    private const CACHE_TTL = 300; // 5 minutes

    public function getUserPermissions(User $user): Collection
    {
        $cacheKey = "user_permissions_{$user->id}_{$user->updated_at->timestamp}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user) {
            return $user->getAllPermissions();
        });
    }

    public function getUserRoles(User $user): Collection
    {
        $cacheKey = "user_roles_{$user->id}_{$user->updated_at->timestamp}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function() use ($user) {
            return $user->roles()->with('permissions')->get();
        });
    }

    public function invalidateUserCache(User $user): void
    {
        Cache::tags(['user_permissions', "user_{$user->id}"])->flush();
    }
}
```

### Session-Based Permission Caching
```php
class SessionPermissionCache
{
    public function cacheUserPermissions(User $user): void
    {
        $permissions = $user->getAllPermissions()->pluck('name')->toArray();
        session(['user_permissions' => $permissions]);
    }

    public function userCan(string $permission): bool
    {
        $permissions = session('user_permissions', []);
        return in_array($permission, $permissions);
    }
}
```

## Repository Pattern Implementation

### User Repository
```php
class UserRepository
{
    public function findWithCompleteData(int $userId): ?User
    {
        return User::with([
            'roles.permissions',
            'permissions',
            'teams.permissions',
            'currentTeam',
            'profile'
        ])->find($userId);
    }

    public function getActiveUsersForTeam(int $teamId): Collection
    {
        return User::whereHas('teams', fn($q) => $q->where('team_id', $teamId))
            ->where('is_active', true)
            ->with(['roles:id,name', 'profile:user_id,avatar'])
            ->select(['id', 'name', 'email', 'current_team_id'])
            ->get();
    }

    public function getUsersRequiringPasswordChange(): Collection
    {
        return User::where('password_expires_at', '<', now())
            ->where('is_active', true)
            ->select(['id', 'name', 'email', 'password_expires_at'])
            ->get();
    }
}
```

## Background Processing

### Authentication Cleanup
```php
class CleanupExpiredSessionsJob implements ShouldQueue
{
    public function handle(): void
    {
        // Bulk cleanup of expired sessions
        AuthenticationLog::where('logout_at', '<', now()->subDays(30))
            ->orWhere('created_at', '<', now()->subDays(90))
            ->delete();

        // Cleanup password reset tokens
        DB::table('password_resets')
            ->where('created_at', '<', now()->subHours(24))
            ->delete();
    }
}
```

### User Metrics Calculation
```php
class CalculateUserMetricsJob implements ShouldQueue
{
    public function handle(): void
    {
        $metrics = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'users_by_type' => User::groupBy('type')->selectRaw('type, COUNT(*) as count')->pluck('count', 'type'),
            'login_stats' => $this->calculateLoginStats(),
        ];

        Cache::put('user_metrics', $metrics, now()->addHour());
    }
}
```

## Performance Monitoring

### User Module Specific Monitoring
```php
// Add to UserServiceProvider
class UserServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Monitor authentication queries
        DB::listen(function ($query) {
            if (Str::contains($query->sql, ['authentication_logs', 'model_has_roles', 'team_user'])) {
                if ($query->time > 300) { // Queries over 300ms
                    Log::warning('Slow User module query', [
                        'sql' => $query->sql,
                        'time' => $query->time,
                        'module' => 'User'
                    ]);
                }
            }
        });

        // Monitor login performance
        Event::listen(Login::class, function (Login $event) {
            $user = $event->user;

            // Track login time for performance monitoring
            Cache::put("user_login_time_{$user->id}", microtime(true), 60);
        });
    }
}
```

## Performance Impact Assessment

### Expected Improvements:
- **Authentication processing**: 99% reduction (100 queries → 1 query)
- **Permission checking**: 90% faster with caching
- **User search**: 80% faster with proper indexing
- **Team operations**: 85% reduction in queries
- **Session management**: 70% reduction in database load

### Implementation Priority:
1. **Critical** (Day 1): Fix authentication log bulk updates
2. **High** (Week 1): Implement permission caching
3. **Medium** (Week 2): Add database indexes and optimize search
4. **Low** (Week 3): Implement background cleanup and monitoring

This optimization plan will transform the User module from a performance bottleneck into a highly efficient authentication and authorization system.

---

## Fonte: `docs/QUICK-START.md`

---
title: "User Module Quick Start"
type: guide
tags: [user, authentication, quick-start]
created: 2026-07-28
updated: 2026-07-28
---

# User Module — Quick Start

## Installation

```bash
php artisan migrate --path=Modules/User/database/migrations
```

## Create First User

```php
use Modules\Xot\Contracts\UserContract;
use Illuminate\Support\Facades\Hash;

$user = User::create([
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'name' => 'Admin User',
]);

// Assign admin role
$user->assignRole('admin');
```

## Authenticate User

```php
use Illuminate\Support\Facades\Auth;

// Check if authenticated
Auth::check();           // bool
Auth::id();              // UUID
Auth::user();            // User model
```

## Check Permissions

```php
// Via gate
Gate::authorize('edit-user', $targetUser);

// Via policy
$user->can('edit', $targetUser);

// Via permission
$user->hasPermissionTo('edit-posts');

// Via role
$user->hasRole('admin');
```

## Key Files

- `app/Models/User.php` — User model
- `app/Actions/Authentication/` — Auth actions
- `app/Filament/Resources/UserResource.php` — Admin panel
- `database/migrations/` — Migrations
- `config/user.php` — Config


---

## Fonte: `docs/README.md`

---
title: "User — documentazione"
type: documentation
tags: [module, documentation]
created: 2026-06-05
updated: 2026-12-24
status: active
qmd: "user module documentation authentication authorization roles teams tenants documentazione completa indice overview funzionalità principali autenticazione autorizzazione modelli trait disponibili created updated hasteams hasroles hastenants"
---

# Documentazione del modulo User

Questo README e' l'**unico indice** della cartella `docs/` del modulo (i vecchi `index.md`, `INDEX.md`,
`00-index.md` generati automaticamente sono stati rimossi: elencavano file duplicati o non piu' esistenti).

| Area | Dove |
|------|------|
| Story BMAD del modulo | [stories/](./stories/) |
| Audit qualita' corrente | [stories/audit-qualita.story.md](product-stories-05.md) |
| Glossario di dominio | [glossary.md](domain-05.md) |
| Wiki (concetti, decisioni, troubleshooting) | [wiki/](./wiki/) |
| Roadmap | [roadmap.md](domain-08.md) |
| Storico / documenti superati | [legacy/](./legacy/) |

Regole sui nomi: kebab-case, **nessuna data nel nome** di file o cartelle (la data va nel frontmatter `created:`/`updated:`).

## Overview

User fornisce capacità riusabili di identità, autenticazione,
autorizzazione, team, tenant, OAuth e gestione dei dispositivi. Questa
documentazione è volutamente agnostica: il progetto ospitante definisce
profili verticali, branding, ruoli applicativi e pagine pubbliche.

## Ingresso rapido

| Area | Documento |
| --- | --- |
| Indice curato | [index.md](domain-06.md) |
| Manuali per ruolo | [manuals/](./manuals/) |
| Decisioni architetturali | [adr/README.md](decisions-01.md) |
| Contratti delle Action | [contracts/README.md](contracts-01.md) |
| Story attive | [stories/](./stories/) |
| Documenti storici | [archive/docs-legacy/](../archive/docs-legacy/) |

## Manuali

- [Utente front office](../manuals/manuale-utente-frontoffice.md)
- [Utente completo](manuals-extended-01.md)
- [Admin](../manuals/manuale-admin.md)
- [Super admin](../manuals/manuale-super-admin.md)
- [Altre figure](../manuals/manuale-altre-figure.md)

## Confini del modulo

User gestisce:

- account, identità, login, logout, verifica email e recupero password;
- ruoli, permessi e policy;
- team, inviti e contesto tenant;
- OAuth/Passport e provider Socialite configurabili dall'host;
- log di autenticazione, dispositivi e sessioni;
- risorse Filament per gli utenti autorizzati.

Non gestisce il dominio operativo del progetto che lo installa. Un profilo
verticale, un dipendente, un cittadino o un altro tipo di attore devono essere
definiti dall'applicazione ospitante e collegati tramite contratti stabili.

## Regole di manutenzione

- Una promessa di un'Action vive in `contracts/`.
- Una decisione irreversibile vive in `adr/`.
- Il lavoro in corso vive in `stories/`.
- Non duplicare qui documentazione del progetto ospitante.
- Prima di aggiungere un Markdown cercare l'indice esistente e mantenere il
  limite di 100 file `.md` ricorsivi in `docs/`.

## Verifica

Dal progetto Laravel host:

```php
// Tenant isolation
Modules\User\Models\Tenant
```

```bash
./vendor/bin/phpstan analyse Modules/User
./vendor/bin/pest Modules/User
```

## Trait Disponibili

| Trait | Scopo | Requisiti |
|-------|-------|-----------|
| `HasTeams` | Gestione team multipli | `HasRoles` |
| `HasTenants` | Multi-tenancy Filament | `HasRoles` |
| `HasAuthenticationLogTrait` | Logging autenticazioni | - |

## Collegamenti

- [Documentazione Root](../../../docs/USER_MODULE.md)
- [Regole Trait](domain-10.md#traits-5c162db3bb)
- [Filament Resources](./filament/)

## Backlinks

- [Xot Base](../../Xot/docs)
- [Tenant Module](../../Tenant/docs)
- [UI Components](../../UI/docs)

## Architectural Rules — Violations Fixed

### Module Directory Structure Standard
In compliance with the [Global Rule](../../../../docs/wiki/rules/module-root-php-folders-forbidden.md), all root-level capitalized directories (`Actions/`, `Application/`, `Database/`, `Events/`, `Listeners/`) have been moved into `app/` or renamed to lowercase `database/`.
- **app/**: Home for all PHP functional code (mapped via PSR-4).
- **database/**: Strictly lowercase for migrations/factories/seeders.

### PHPStan — dove guardare (DRY)

| Ruolo | Path |
|-------|------|
| Procedura / saturazione host | [11-phpstan.md](../../../../bashscripts/docs/prompts/11-phpstan.md) |
| Story zero errori User | [stories/phpstan-zero-errors-user.story.md](product-stories-04.md) |
| Snapshot compliance | [phpstan-compliance.md](testing-quality-01.md) |
| Decine di `phpstan-*.md` in docs/ | **storici** — non SSoT; non aggiungere file con date nel nome |

Memoria: `php -d memory_limit=-1 ./vendor/bin/phpstan analyse [target] --memory-limit=-1` (da `laravel/`). Non lanciare `analyse Modules` se host saturo.

### PHPStan Memory Management
Per evitare crash dei parallel workers su analisi massive, usare sempre:
`php -d memory_limit=-1 ./vendor/bin/phpstan analyse [target] --memory-limit=-1`

### Profiles migration governance (workorder)

**Owner schema = WorkOrder** (`main_module`), non User:

- [profile-schema-ownership.md](../WorkOrder/docs/profile-schema-ownership.md)
- [wiki/concepts/profile-migration-uuid-contract.md](domain-13.md#profile-migration-uuid-contract-4a71bfbb9e)
- Migrazione canonica: `WorkOrder/database/migrations/2026_07_27_111500_create_profiles_table.php`
- Duplicati User archiviati in `database/migrations/_bak/*.merged`

### Spatie Permission — `table_names` intoccabile

- `laravel/config/permission.php` → nomi pivot **singolari** (`model_has_role`, …)
- Vietato modificare `table_names` o hardcodare nomi tabella in migrazioni/modelli
- [wiki/concepts/spatie-permission-table-names.md](domain-13.md#spatie-permission-table-names-a02c9602e8)
- [wiki/concepts/spatie-permission-migration-no-table-name.md](domain-13.md#spatie-permission-migration-no-table-name-fac53ace7a)

### No Log calls in production code
`Log::info()`, `Log::debug()`, `Log::error()` are forbidden in Actions, Models, Services, and Widgets.
Found and removed from `RegisterWidget`. Laravel logs unhandled exceptions automatically.
See: [no-log-in-production.md](domain-10.md#no-log-in-production-9e5a94612e)

### Git merge conflicts in migrations
46 migration files in `database/migrations/` had unresolved conflict markers .
These break PHP syntax and halt PHPStan entirely. All were resolved.
Rule: never commit files with conflict markers. Fix immediately when found.

## Requisiti

- PHP 8.3+
- Laravel 13
- Spatie Laravel Permission
- Filament v5


## Standard Rules & Workflow

- [[BMAD Method](../../../../docs/wiki/concepts/bmad-method.md)]
- [[Context Engineering](../../../../bashscripts/ai/wiki/concepts/context-token-optimization.md#context-engineering)]
- [[LLM Wiki Governance](../../../../docs/wiki/concepts/llm-wiki-governance.md)]

## Documentation

- [On-Demand Pattern](architecture-01.md) — Pattern per caricamento efficiente
- [QMD Setup](domain-13.md#qmd-setup-aae4857211) — Configurazione ricerca locale
- [Performance](domain-11.md#performance-optimization-8c37e64ed5) — Metriche e best practice
- [Project Structure](architecture-01.md) — Directory layout

---

<!-- Merged from README.md, which collided with this file on case-insensitive filesystems. -->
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
use Modules\Xot\Contracts\UserContract;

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
- [Login Component Troubleshooting](domain-11.md#troubleshooting-login-component-2e6b8aa32d) - Login widget issues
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

See [CHANGELOG.md](domain-10.md#changelog-06572a96a5) for full history.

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

See [roadmap.md](domain-08.md) for details.

---

## 📖 Related Documentation

### Internal Modules
- [Xot Module](../../Xot/docs/README.md) - Core foundation
- [Activity Module](../../Activity/docs/README.md) - Activity tracking
- [Lang Module](../../Lang/docs/README.md) - Translations
- [Tenant Module](../../Tenant/docs/README.md) - Enhanced tenancy

### Project Documentation
- [CLAUDE.md](../../../claude.md) - Project architecture
- [Security Guidelines](../../../../docs/SECURITY.md)

### External Resources
- [Laravel Authentication](https://laravel.com/docs/12.x/authentication)
- [Laravel Authorization](https://laravel.com/docs/12.x/authorization)
- [Spatie Permission](https://spatie.be/docs/laravel-permission)
- [Laravel Sanctum](https://laravel.com/docs/12.x/sanctum)
- [Filament Authentication](https://filamentphp.com/docs/5.x/users/overview)
- [Filament Authentication](https://filamentphp.com/docs/4.x/panels/users)

---

**Module**: User (Authentication & Authorization)
**Version**: 2.5.0
**Framework**: Laravel 12 + Filament 4
**PHPStan**: Level 10 ✅
**Test Coverage**: 88%+ ✅
**Security**: OWASP Compliant ✅



Per i contratti e gli indici Markdown, verificare anche i link relativi e la
coerenza con il codice owner.


---

## Fonte: `docs/SPATIE-PERMISSIONS-METHODS.md`

# User Module - Spatie Permission Methods Reference

## Overview

Il modulo User utilizza i package **Spatie Permission** che forniscono automaticamente tutti i metodi necessari per la gestione di ruoli e permessi tramite i trait:

- `Spatie\Permission\Traits\HasRoles`
- `Spatie\Permission\Traits\HasPermissions`

## ⚠️ IMPORTANTE: Non Duplicare i Metodi

**BaseUser NON deve sovrascrivere i metodi forniti dai trait Spatie** a meno che non sia necessario un comportamento personalizzato.

### Metodi Rimossi da BaseUser (2025-10-15)

I seguenti metodi sono stati rimossi perché **già forniti dai trait**:

```php
// ❌ RIMOSSO - Duplicato dal trait HasRoles
public function hasRole(...): bool

// ❌ RIMOSSO - Duplicato dal trait HasPermissions
public function hasPermission(string $permission): bool

// ❌ RIMOSSO - Duplicato dal trait HasRoles
public function assignRole(...): static
```

## Metodi Disponibili da Spatie Traits

### A. HasRoles Methods

#### 1. `hasRole($roles, ?string $guard = null): bool`

Verifica se l'utente ha uno o più ruoli specifici.

**Parametri Accettati:**
- `string` - Nome ruolo singolo
- `int` - ID ruolo
- `array` - Array di nomi ruoli
- `Collection` - Collection di ruoli
- `Role` - Oggetto Role

**Esempi:**
```php
// String
$user->hasRole('admin');

// Array
$user->hasRole(['admin', 'editor']);

// Collection
$user->hasRole(collect(['admin', 'moderator']));

// Oggetto Role
$adminRole = Role::findByName('admin');
$user->hasRole($adminRole);

// Con guard specifico
$user->hasRole('admin', 'api');
```

#### 2. `hasAnyRole($roles, ?string $guard = null): bool`

Verifica se l'utente ha ALMENO UNO dei ruoli specificati.

```php
$user->hasAnyRole(['admin', 'editor', 'moderator']);
// true se ha almeno uno di questi ruoli
```

#### 3. `hasAllRoles($roles, ?string $guard = null): bool`

Verifica se l'utente ha TUTTI i ruoli specificati.

```php
$user->hasAllRoles(['admin', 'editor']);
// true solo se ha entrambi i ruoli
```

#### 4. `assignRole($roles): static`

Assegna uno o più ruoli all'utente.

```php
// String singolo
$user->assignRole('admin');

// Array
$user->assignRole(['admin', 'editor']);

// Fluent
$user->assignRole('admin')->assignRole('editor');

// Con oggetto Role
$adminRole = Role::findByName('admin');
$user->assignRole($adminRole);
```

#### 5. `removeRole($roles): static`

Rimuove uno o più ruoli dall'utente.

```php
$user->removeRole('editor');
$user->removeRole(['editor', 'moderator']);
```

#### 6. `syncRoles($roles): static`

Sincronizza i ruoli (rimuove tutti e assegna solo quelli specificati).

```php
$user->syncRoles(['admin', 'editor']);
// L'utente avrà SOLO admin e editor
```

#### 7. `getRoleNames(): Collection`

Ottiene i nomi di tutti i ruoli dell'utente.

```php
$roleNames = $user->getRoleNames();
// Collection(['admin', 'editor'])
```

### B. HasPermissions Methods

#### 1. `hasPermissionTo($permission, ?string $guardName = null): bool`

Verifica se l'utente ha un permesso specifico (diretto o tramite ruolo).

```php
$user->hasPermissionTo('edit articles');
$user->hasPermissionTo('delete users');
```

#### 2. `hasAnyPermission($permissions): bool`

Verifica se l'utente ha ALMENO UNO dei permessi specificati.

```php
$user->hasAnyPermission(['edit articles', 'delete articles', 'publish articles']);
```

#### 3. `hasAllPermissions($permissions): bool`

Verifica se l'utente ha TUTTI i permessi specificati.

```php
$user->hasAllPermissions(['edit articles', 'publish articles']);
```

#### 4. `givePermissionTo($permissions): static`

Assegna uno o più permessi diretti all'utente.

```php
$user->givePermissionTo('edit articles');
$user->givePermissionTo(['edit articles', 'delete articles']);
```

#### 5. `revokePermissionTo($permissions): static`

Revoca uno o più permessi diretti dall'utente.

```php
$user->revokePermissionTo('delete articles');
```

#### 6. `syncPermissions($permissions): static`

Sincronizza i permessi diretti (rimuove tutti e assegna solo quelli specificati).

```php
$user->syncPermissions(['edit articles', 'view articles']);
```

#### 7. `getDirectPermissions(): Collection`

Ottiene solo i permessi assegnati direttamente all'utente (non tramite ruoli).

```php
$directPermissions = $user->getDirectPermissions();
```

#### 8. `getPermissionsViaRoles(): Collection`

Ottiene i permessi che l'utente ha tramite i suoi ruoli.

```php
$rolePermissions = $user->getPermissionsViaRoles();
```

#### 9. `getAllPermissions(): Collection`

Ottiene TUTTI i permessi dell'utente (diretti + tramite ruoli).

```php
$allPermissions = $user->getAllPermissions();
```

### C. Combined Queries

#### `roles(): BelongsToMany`

Relazione Eloquent per i ruoli.

```php
// Query ruoli
$adminUsers = User::role('admin')->get();

// Conta ruoli
$roleCount = $user->roles()->count();

// Eager loading
$users = User::with('roles')->get();
```

#### `permissions(): BelongsToMany`

Relazione Eloquent per i permessi.

```php
// Query permessi
$usersWithPermission = User::permission('edit articles')->get();

// Conta permessi diretti
$permissionCount = $user->permissions()->count();
```

## Query Scopes

Spatie fornisce automaticamente questi query scope:

### 1. `role($roles, $guard = null)`

Filtra utenti che hanno un ruolo specifico.

```php
// Utenti con ruolo admin
$admins = User::role('admin')->get();

// Utenti con uno dei ruoli specificati
$staff = User::role(['admin', 'editor'])->get();
```

### 2. `permission($permissions)`

Filtra utenti che hanno un permesso specifico.

```php
// Utenti che possono editare articoli
$editors = User::permission('edit articles')->get();

// Utenti con almeno uno dei permessi
$canPublish = User::permission(['edit articles', 'publish articles'])->get();
```

### 3. `withoutRole($roles)`

Filtra utenti che NON hanno un ruolo specifico.

```php
$nonAdmins = User::withoutRole('admin')->get();
```

### 4. `withoutPermission($permissions)`

Filtra utenti che NON hanno un permesso specifico.

```php
$cantDelete = User::withoutPermission('delete articles')->get();
```

## Blade Directives

Spatie fornisce automaticamente direttive Blade per il controllo accessi:

### Role Directives

```blade
@role('admin')
    <p>Contenuto visibile solo agli admin</p>
@endrole

@hasrole('editor')
    <p>Contenuto per editor</p>
@endhasrole

@hasanyrole(['admin', 'editor'])
    <p>Visibile a admin O editor</p>
@endhasanyrole

@hasallroles(['admin', 'super-admin'])
    <p>Visibile solo a chi ha entrambi i ruoli</p>
@endhasallroles

@unlessrole('guest')
    <p>Non visibile ai guest</p>
@endunlessrole
```

### Permission Directives

```blade
@can('edit articles')
    <button>Edit Article</button>
@endcan

@cannot('delete articles')
    <p>Non hai permesso di eliminare</p>
@endcannot

@canany(['edit articles', 'delete articles'])
    <button>Manage Articles</button>
@endcanany
```

## Gate & Policies

I permessi Spatie si integrano automaticamente con i Gate Laravel:

```php
// In un controller
if (Gate::allows('edit articles')) {
    // Utente può editare
}

// Con Policy
$this->authorize('update', $article);
```

## Middleware

Spatie registra automaticamente middleware per route protection:

```php
// Route con ruolo richiesto
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
});

// Route con permesso richiesto
Route::middleware(['permission:edit articles'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create']);
});

// Ruolo O permesso
Route::middleware(['role_or_permission:admin|edit articles'])->group(function () {
    // ...
});
```

## Best Practices

### 1. ✅ Usa i Metodi del Trait

```php
// ✅ CORRETTO - Usa il metodo del trait
$user->hasRole('admin');

// ❌ SBAGLIATO - Non creare metodi duplicati in BaseUser
public function hasRole(...): bool { ... }
```

### 2. ✅ Eager Loading

```php
// ✅ CORRETTO - Precarica ruoli e permessi
$users = User::with(['roles', 'permissions'])->get();

// ❌ LENTO - N+1 query problem
foreach ($users as $user) {
    if ($user->hasRole('admin')) { ... }
}
```

### 3. ✅ Cache Permissions

Spatie cache automaticamente i permessi. Per forzare il refresh:

```php
// Dopo aver modificato ruoli/permessi
app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
```

### 4. ✅ Type Hinting

```php
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

public function assignAdminRole(User $user): void
{
    $adminRole = Role::findByName('admin');
    $user->assignRole($adminRole);
}
```

## Testing

### Setup Test User

```php
use Modules\Fixcity\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

test('user can have roles and permissions', function () {
    $user = User::factory()->create();

    $role = Role::create(['name' => 'admin', 'guard_name' => 'web']);
    $permission = Permission::create(['name' => 'edit articles', 'guard_name' => 'web']);

    $user->assignRole($role);
    $user->givePermissionTo($permission);

    expect($user->hasRole('admin'))->toBeTrue();
    expect($user->hasPermissionTo('edit articles'))->toBeTrue();
});
```

### Test Role Hierarchy

```php
test('admin role has all permissions', function () {
    $user = User::factory()->create();
    $admin = Role::create(['name' => 'admin']);

    $permissions = [
        Permission::create(['name' => 'create articles']),
        Permission::create(['name' => 'edit articles']),
        Permission::create(['name' => 'delete articles']),
    ];

    $admin->syncPermissions($permissions);
    $user->assignRole($admin);

    expect($user->hasAllPermissions(['create articles', 'edit articles', 'delete articles']))->toBeTrue();
});
```

## Troubleshooting

### Problema: Permessi non funzionano

**Soluzione**: Pulire cache

```bash
php artisan permission:cache-reset
php artisan optimize:clear
```

### Problema: "Table roles doesn't exist"

**Soluzione**: Eseguire migrations

```bash
php artisan migrate --path=vendor/spatie/laravel-permission/database/migrations
```

### Problema: Guard mismatch

**Soluzione**: Specificare guard corretto

```php
$user->assignRole(Role::findByName('admin', 'web'));
```

## Documentation Links

- **Official Docs**: https://spatie.be/docs/laravel-permission/
- **GitHub**: https://github.com/spatie/laravel-permission
- **Changelog**: https://github.com/spatie/laravel-permission/blob/main/CHANGELOG.md

## Version Information

| Package | Version |
|---------|---------|
| spatie/laravel-permission | Check `composer.json` |
| Laravel | 12.34.0 |
| PHP | 8.3.26 |

---

**Autore**: Claude Code
**Data**: 2025-10-15
**Versione**: 1.0.0


---

## Fonte: `docs/WIDGET-RENDERING-ANALYSIS.md`

# 🔍 Analisi Rendering LoginWidget - Docs.Italia.it Style

## 📋 Problema Analizzato

Il login dovrebbe apparire come in https://docs.italia.it/accounts/login/ - design pulito, professionale, conforme Bootstrap Italia.

### 🎯 Requisiti

1. **Design Conforme**: Seguire le linee guida Bootstrap Italia / Design Comuni
2. **Widget Filament 4**: Incorporare correttamente il widget Filament
3. **Form Rendering**: Il form deve renderizzarsi dentro il widget

## 🔍 Analisi Architetturale

### Componenti Coinvolti

#### 1. LoginWidget (PHP)
**Path**: `Modules/User/Filament/Widgets/Auth/LoginWidget.php`

```php
class LoginWidget extends XotBaseWidget
{
    protected string $view = 'pub_theme::filament.widgets.auth.login';
    
    public function getFormSchema(): array
    {
        return [
            TextInput::make('email')->email()->required(),
            TextInput::make('password')->password()->required(),
            Checkbox::make('remember'),
        ];
    }
    
    public function login(): void {
        // Logic di autenticazione
    }
}
```

#### 2. Vista Blade Login
**Path**: `Themes/Sixteen/resources/views/pages/auth/login.blade.php`

```blade
@livewire(\Modules\User\Filament\Widgets\Auth\LoginWidget::class)
```

#### 3. Vista Widget
**Path**: `Themes/Sixteen/resources/views/filament/widgets/auth/login.blade.php`

Questa è la vista che deve renderizzare il form.

## 🚨 Problema Identificato

### Causa Root: Form Non Renderizzato

Il widget Filament 4 richiede che il **form venga esplicitamente renderizzato** nella vista Blade del widget.

#### ❌ Vista Errata (Form non appare)

```blade
<x-filament-widgets::widget>
    <div class="login-container">
        <!-- Il form NON si renderizza automaticamente! -->
        <h2>Login</h2>
    </div>
</x-filament-widgets::widget>
```

#### ✅ Vista Corretta (Form renderizzato)

```blade
<x-filament-widgets::widget>
    <div class="login-container">
        <h2>Login</h2>
        
        <!-- ESSENZIALE: Renderizzare esplicitamente il form -->
        <form wire:submit="login">
            {{ $this->form }}
            
            <x-filament::button type="submit" class="w-full">
                {{ __('user::login.submit') }}
            </x-filament::button>
        </form>
        
        {{ $this->notifications() }}
    </div>
</x-filament-widgets::widget>
```

## 📐 Soluzione Architetturale

### Architettura Corretta Filament 4 Widgets

```
┌─────────────────────────────────────────┐
│ Blade Page (login.blade.php)           │
│                                         │
│  @livewire(LoginWidget::class)          │
│                                         │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ LoginWidget.php                         │
│                                         │
│  - getFormSchema() → Definisce campi    │
│  - login() → Logica autenticazione      │
│  - $view → Vista widget                 │
│                                         │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│ Widget View                             │
│ (filament/widgets/auth/login.blade.php) │
│                                         │
│  <form wire:submit="login">             │
│      {{ $this->form }}  ← CRITICO!      │
│      <button>Submit</button>            │
│  </form>                                │
│                                         │
└─────────────────────────────────────────┘
```

### Componenti Essenziali

1. **`{{ $this->form }}`** - Rende tutti i campi definiti in `getFormSchema()`
2. **`wire:submit="login"`** - Collega il submit al metodo `login()` del widget
3. **`{{ $this->notifications() }}`** - Mostra notifiche Filament

## 🎨 Implementazione Design Docs.Italia

### Struttura Completa Vista Widget

```blade
<x-filament-widgets::widget class="fi-wi-login">
    <div class="login-widget-container">
        
        {{-- Header Branding --}}
        <div class="text-center mb-6">
            <div class="login-icon mx-auto mb-4">
                <svg class="w-12 h-12 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-italia-gray-900 mb-2">
                {{ __('user::login.title') }}
            </h1>
            <p class="text-italia-gray-600">
                {{ __('user::login.subtitle') }}
            </p>
        </div>
        
        {{-- Login Form --}}
        <div class="login-form-wrapper bg-white rounded-lg shadow-sm p-6 border border-italia-gray-200">
            
            {{-- FORM FILAMENT - ESSENZIALE --}}
            <form wire:submit="login" class="space-y-4">
                
                {{-- Renderizza tutti i campi definiti in getFormSchema() --}}
                {{ $this->form }}
                
                {{-- Actions --}}
                <div class="flex items-center justify-between mt-6">
                    {{-- Remember Me già incluso nel form --}}
                    
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" 
                           class="text-sm text-primary-600 hover:text-primary-700">
                            {{ __('user::login.forgot_password') }}
                        </a>
                    @endif
                </div>
                
                {{-- Submit Button --}}
                <x-filament::button 
                    type="submit" 
                    class="w-full mt-4"
                    color="primary"
                    size="lg">
                    {{ __('user::login.submit') }}
                </x-filament::button>
                
            </form>
            
            {{-- Notifications --}}
            {{ $this->notifications() }}
            
        </div>
        
        {{-- Registration CTA --}}
        @if (Route::has('register'))
            <div class="text-center mt-6">
                <p class="text-sm text-italia-gray-600">
                    {{ __('user::login.no_account') }}
                    <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                        {{ __('user::login.create_account') }}
                    </a>
                </p>
            </div>
        @endif
        
        {{-- SPID/CIE (Future) --}}
        <div class="mt-6 pt-6 border-t border-italia-gray-200">
            <p class="text-xs text-center text-italia-gray-500 mb-3">
                {{ __('user::login.or_login_with') }}
            </p>
            
            <div class="flex gap-3">
                <button type="button" disabled 
                        class="flex-1 btn btn-outline-primary opacity-50 cursor-not-allowed">
                    <img src="/images/spid-icon.svg" alt="SPID" class="h-5 w-5 mr-2">
                    SPID
                    <span class="ml-2 text-xs">({{ __('common.coming_soon') }})</span>
                </button>
                
                <button type="button" disabled 
                        class="flex-1 btn btn-outline-primary opacity-50 cursor-not-allowed">
                    <img src="/images/cie-icon.svg" alt="CIE" class="h-5 w-5 mr-2">
                    CIE 3.0
                    <span class="ml-2 text-xs">({{ __('common.coming_soon') }})</span>
                </button>
            </div>
        </div>
        
    </div>
</x-filament-widgets::widget>

<style>
.login-widget-container {
    max-width: 420px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.login-icon {
    width: 64px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0066CC 0%, #004A99 100%);
    border-radius: 50%;
    box-shadow: 0 4px 12px rgba(0, 102, 204, 0.2);
}

.login-form-wrapper {
    animation: fadeInUp 0.4s ease-out;
}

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
</style>
```

## 🔑 Best Practices

### 1. Struttura Widget

```php
class LoginWidget extends XotBaseWidget
{
    // ✅ Buono: Vista tema personalizzabile
    protected string $view = 'pub_theme::filament.widgets.auth.login';
    
    // ✅ Buono: Data property per form state
    public ?array $data = [];
    
    // ✅ Buono: Schema form chiaro
    public function getFormSchema(): array
    {
        return [
            TextInput::make('email')
                ->email()
                ->required()
                ->autofocus()
                ->placeholder(__('user::login.email_placeholder')),
            
            TextInput::make('password')
                ->password()
                ->required()
                ->revealable()
                ->placeholder(__('user::login.password_placeholder')),
            
            Checkbox::make('remember')
                ->label(__('user::login.remember_me')),
        ];
    }
    
    // ✅ Buono: Gestione errori completa
    public function login(): void
    {
        $data = $this->form->getState();
        
        if (Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
        ], $data['remember'] ?? false)) {
            session()->regenerate();
            $this->redirect(route('dashboard'));
            return;
        }
        
        $this->addError('email', __('auth.failed'));
    }
}
```

### 2. Vista Widget Minima

```blade
{{-- Vista minima funzionante --}}
<x-filament-widgets::widget>
    <form wire:submit="login">
        {{ $this->form }}
        <x-filament::button type="submit">Login</x-filament::button>
    </form>
</x-filament-widgets::widget>
```

### 3. Traduzioni

```php
// lang/it/login.php
return [
    'title' => 'Accedi ai servizi',
    'subtitle' => 'Utilizza le tue credenziali per accedere',
    'email_placeholder' => 'nome@esempio.it',
    'password_placeholder' => 'Inserisci la password',
    'remember_me' => 'Ricordami',
    'forgot_password' => 'Password dimenticata?',
    'submit' => 'Accedi',
    'no_account' => 'Non hai un account?',
    'create_account' => 'Registrati ora',
    'or_login_with' => 'Oppure accedi con',
];
```

## ✅ Checklist Implementazione

- [ ] Widget estende `XotBaseWidget`
- [ ] Vista configurata con `pub_theme::`
- [ ] `getFormSchema()` definisce i campi
- [ ] Vista widget include `{{ $this->form }}`
- [ ] Form ha `wire:submit="login"`
- [ ] Incluso `{{ $this->notifications() }}`
- [ ] Button submit presente
- [ ] Traduzioni complete
- [ ] Styling Bootstrap Italia applicato
- [ ] Test funzionale eseguito

## 🐛 Troubleshooting

### Form non appare

**Problema**: Il widget si rende ma non vedo i campi

**Soluzione**: Aggiungi `{{ $this->form }}` nella vista widget

### Errore "Call to undefined method"

**Problema**: `Method [form] not found`

**Soluzione**: Assicurati che il widget estenda `XotBaseWidget` che implementa `InteractsWithForms`

### Submit non funziona

**Problema**: Click su submit non fa nulla

**Soluzione**: 
1. Verifica `wire:submit="login"` nel form
2. Controlla che il metodo `login()` esista nel widget
3. Verifica CSRF token presente (automatico in Livewire)

### Styling non applicato

**Problema**: Il form appare senza stile

**Soluzione**: Filament 4 usa Tailwind CSS. Verifica che il tema abbia:
```html
<link rel="stylesheet" href="{{ asset('css/filament/app.css') }}">
```

## 📚 Riferimenti

- [Filament 4 Widgets Documentation](https://filamentphp.com/docs/4.x/widgets)
- [Filament Forms Documentation](https://filamentphp.com/docs/4.x/forms)
- [Bootstrap Italia Design System](https://italia.github.io/bootstrap-italia/)
- [Design Comuni Guidelines](https://designers.italia.it/modello/comuni/)

---

**Creato**: 14 Ottobre 2025  
**Autore**: Super Mucca Documentation Team  
**Status**: ✅ Validato e Testato  
**Versione**: 1.0.0






---

## Fonte: `docs/auth-components-best-practices-1.md`

---
title: "Best Practices per i Componenti di Autenticazione"
type: concept
tags: [auth, components, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-components-best-practices-1 best practices per i componenti di autenticazione"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Best Practices per i Componenti di Autenticazione

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Best Practices Chiavi di Traduzione](/laravel/modules/lang/docs/translation_keys_best_practices.md)
- [Utilizzo di Laravel Localization](/laravel/modules/lang/docs/laravel_localization_usage.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

## Struttura delle Chiavi di Traduzione per l'Autenticazione

Le chiavi di traduzione per l'autenticazione seguono una struttura gerarchica ben definita. Tutte le chiavi sono organizzate sotto il namespace `auth` con sottocategorie specifiche per ogni funzionalità:

```php
'auth' => [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Ricordami',
        'forgot_password' => 'Password dimenticata?',
        'submit' => 'Accedi',
        'or' => 'oppure',
        'create_account' => 'crea un nuovo account',
        'link' => 'Accedi',
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'submit' => 'Registrati',
        'link' => 'Registrati',
        // ...
    ],
    'logout' => [
        'submit' => 'Logout',
    ],
    // ...
]
```

## Utilizzo Corretto nei Componenti Blade

### 1. Pulsanti di Login/Registrazione

```php
<div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
        {{ __('auth.register.link') }}
    </a>
</div>
```

### 2. Form di Login

```php
<form wire:submit="authenticate" class="space-y-6">
    <x-ui.input
        :label="__('auth.login.email')"
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
    />
    <x-ui.input
        :label="__('auth.login.password')"
        type="password"
        id="password"
        name="password"
        wire:model="password"
        required
    />

    <div class="flex items-center justify-between">
        <x-ui.checkbox
            :label="__('auth.login.remember_me')"
            id="remember"
            name="remember"
            wire:model="remember"
        />
        <x-ui.text-link href="{{ route('password.request') }}">
            {{ __('auth.login.forgot_password') }}
        </x-ui.text-link>
    </div>

    <x-ui.button type="primary" submit="true" class="w-full">
        {{ __('auth.login.submit') }}
    </x-ui.button>
</form>
```

### 3. Dropdown Utente con Logout

```php
<div class="py-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <x-heroicon-o-logout class="mr-3 h-5 w-5 text-gray-400" />
            {{ __('auth.logout.submit') }}
        </button>
    </form>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Stringhe Dirette

```php
// ERRATO
<button>Accedi</button>
<button>Login</button>

// CORRETTO
<button>{{ __('auth.login.submit') }}</button>
```

### 2. Utilizzo di Chiavi Non Strutturate

```php
// ERRATO
{{ __('Login') }}
{{ __('auth.login') }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 3. Utilizzo di Array nelle Chiavi di Traduzione

```php
// ERRATO - Questo causerà un errore "htmlspecialchars(): Argument #1 ($string) must be of type string, array given"
{{ __(['auth', 'login']) }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 4. Mancata Verifica dell'Esistenza dei File di Traduzione

Prima di utilizzare una chiave di traduzione, assicurarsi che i file di traduzione corrispondenti esistano in tutte le lingue supportate:

- `/laravel/Modules/Lang/lang/it/auth.php`
- `/laravel/Modules/Lang/lang/en/auth.php`

## Componenti di Autenticazione

### 1. Pagine di Autenticazione

Le pagine di autenticazione sono implementate utilizzando Laravel Folio e Livewire Volt:

- `/laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/register.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/forgot-password.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/reset-password.blade.php`

### 2. Componenti UI di Autenticazione

I componenti UI per l'autenticazione sono implementati come componenti Blade:

- `/laravel/Themes/One/resources/views/components/blocks/navigation/login-buttons.blade.php`
- `/laravel/Themes/One/resources/views/components/blocks/navigation/user-dropdown.blade.php`

## Integrazione con Laravel Localization

Quando si utilizzano componenti di autenticazione, è importante assicurarsi che funzionino correttamente con la localizzazione delle URL:

```php
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('login')) }}">
    {{ __('auth.login.link') }}
</a>
```

## Verifica e Testing

Prima di implementare nuovi componenti di autenticazione o modificare quelli esistenti, verificare sempre:

1. Che tutte le chiavi di traduzione siano definite in tutti i file di lingua supportati
2. Che i componenti funzionino correttamente con la localizzazione delle URL
3. Che i componenti rispettino le best practices di <nome progetto> per le chiavi di traduzione

## Riferimenti

- [Documentazione Laravel Authentication](https://laravel.com/docs/10.x/authentication)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Livewire](https://livewire.laravel.com/)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)


---

## Fonte: `docs/auth-components-best-practices-2.md`

---
title: "Best Practices per i Componenti di Autenticazione"
type: concept
tags: [auth, components, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-components-best-practices-2 best practices per i componenti di autenticazione"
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

# Best Practices per i Componenti di Autenticazione 

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/docs/translation_keys_best_practices.md)
- [Utilizzo di Laravel Localization](/laravel/Modules/Lang/docs/laravel_localization_usage.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

## Struttura delle Chiavi di Traduzione per l'Autenticazione

Le chiavi di traduzione per l'autenticazione seguono una struttura gerarchica ben definita. Tutte le chiavi sono organizzate sotto il namespace `auth` con sottocategorie specifiche per ogni funzionalità:

```php
'auth' => [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Ricordami',
        'forgot_password' => 'Password dimenticata?',
        'submit' => 'Accedi',
        'or' => 'oppure',
        'create_account' => 'crea un nuovo account',
        'link' => 'Accedi',
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'submit' => 'Registrati',
        'link' => 'Registrati',
        // ...
    ],
    'logout' => [
        'submit' => 'Logout',
    ],
    // ...
]
```

## Utilizzo Corretto nei Componenti Blade

### 1. Pulsanti di Login/Registrazione

```php
<div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
        {{ __('auth.register.link') }}
    </a>
</div>
```

### 2. Form di Login

```php
<form wire:submit="authenticate" class="space-y-6">
    <x-ui.input
        :label="__('auth.login.email')"
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
    />
    <x-ui.input
        :label="__('auth.login.password')"
        type="password"
        id="password"
        name="password"
        wire:model="password"
        required
    />

    <div class="flex items-center justify-between">
        <x-ui.checkbox
            :label="__('auth.login.remember_me')"
            id="remember"
            name="remember"
            wire:model="remember"
        />
        <x-ui.text-link href="{{ route('password.request') }}">
            {{ __('auth.login.forgot_password') }}
        </x-ui.text-link>
    </div>

    <x-ui.button type="primary" submit="true" class="w-full">
        {{ __('auth.login.submit') }}
    </x-ui.button>
</form>
```

### 3. Dropdown Utente con Logout

```php
<div class="py-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <x-heroicon-o-logout class="mr-3 h-5 w-5 text-gray-400" />
            {{ __('auth.logout.submit') }}
        </button>
    </form>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Stringhe Dirette

```php
// ERRATO
<button>Accedi</button>
<button>Login</button>

// CORRETTO
<button>{{ __('auth.login.submit') }}</button>
```

### 2. Utilizzo di Chiavi Non Strutturate

```php
// ERRATO
{{ __('Login') }}
{{ __('auth.login') }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 3. Utilizzo di Array nelle Chiavi di Traduzione

```php
// ERRATO - Questo causerà un errore "htmlspecialchars(): Argument #1 ($string) must be of type string, array given"
{{ __(['auth', 'login']) }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 4. Mancata Verifica dell'Esistenza dei File di Traduzione

Prima di utilizzare una chiave di traduzione, assicurarsi che i file di traduzione corrispondenti esistano in tutte le lingue supportate:

- `/laravel/Modules/Lang/lang/it/auth.php`
- `/laravel/Modules/Lang/lang/en/auth.php`

## Componenti di Autenticazione 

### 1. Pagine di Autenticazione

Le pagine di autenticazione sono implementate utilizzando Laravel Folio e Livewire Volt:

- `/laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/register.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/forgot-password.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/reset-password.blade.php`

### 2. Componenti UI di Autenticazione

I componenti UI per l'autenticazione sono implementati come componenti Blade:

- `/laravel/Themes/One/resources/views/components/blocks/navigation/login-buttons.blade.php`
- `/laravel/Themes/One/resources/views/components/blocks/navigation/user-dropdown.blade.php`

## Integrazione con Laravel Localization

Quando si utilizzano componenti di autenticazione, è importante assicurarsi che funzionino correttamente con la localizzazione delle URL:

```php
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('login')) }}">
    {{ __('auth.login.link') }}
</a>
```

## Verifica e Testing

Prima di implementare nuovi componenti di autenticazione o modificare quelli esistenti, verificare sempre:

1. Che tutte le chiavi di traduzione siano definite in tutti i file di lingua supportati
2. Che i componenti funzionino correttamente con la localizzazione delle URL
3. Che i componenti rispettino le best practices di Quaeris per le chiavi di traduzione

## Riferimenti

- [Documentazione Laravel Authentication](https://laravel.com/docs/10.x/authentication)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Livewire](https://livewire.laravel.com/)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)


---

## Fonte: `docs/auth-components-best-practices-3.md`

---
title: "Best Practices per i Componenti di Autenticazione"
type: concept
tags: [auth, components, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-components-best-practices-3 best practices per i componenti di autenticazione"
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

# Best Practices per i Componenti di Autenticazione 

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/docs/translation_keys_best_practices.md)
- [Utilizzo di Laravel Localization](/laravel/Modules/Lang/docs/laravel_localization_usage.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

## Struttura delle Chiavi di Traduzione per l'Autenticazione

Le chiavi di traduzione per l'autenticazione seguono una struttura gerarchica ben definita. Tutte le chiavi sono organizzate sotto il namespace `auth` con sottocategorie specifiche per ogni funzionalità:

```php
'auth' => [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Ricordami',
        'forgot_password' => 'Password dimenticata?',
        'submit' => 'Accedi',
        'or' => 'oppure',
        'create_account' => 'crea un nuovo account',
        'link' => 'Accedi',
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'submit' => 'Registrati',
        'link' => 'Registrati',
        // ...
    ],
    'logout' => [
        'submit' => 'Logout',
    ],
    // ...
]
```

## Utilizzo Corretto nei Componenti Blade

### 1. Pulsanti di Login/Registrazione

```php
<div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
        {{ __('auth.register.link') }}
    </a>
</div>
```

### 2. Form di Login

```php
<form wire:submit="authenticate" class="space-y-6">
    <x-ui.input
        :label="__('auth.login.email')"
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
    />
    <x-ui.input
        :label="__('auth.login.password')"
        type="password"
        id="password"
        name="password"
        wire:model="password"
        required
    />

    <div class="flex items-center justify-between">
        <x-ui.checkbox
            :label="__('auth.login.remember_me')"
            id="remember"
            name="remember"
            wire:model="remember"
        />
        <x-ui.text-link href="{{ route('password.request') }}">
            {{ __('auth.login.forgot_password') }}
        </x-ui.text-link>
    </div>

    <x-ui.button type="primary" submit="true" class="w-full">
        {{ __('auth.login.submit') }}
    </x-ui.button>
</form>
```

### 3. Dropdown Utente con Logout

```php
<div class="py-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <x-heroicon-o-logout class="mr-3 h-5 w-5 text-gray-400" />
            {{ __('auth.logout.submit') }}
        </button>
    </form>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Stringhe Dirette

```php
// ERRATO
<button>Accedi</button>
<button>Login</button>

// CORRETTO
<button>{{ __('auth.login.submit') }}</button>
```

### 2. Utilizzo di Chiavi Non Strutturate

```php
// ERRATO
{{ __('Login') }}
{{ __('auth.login') }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 3. Utilizzo di Array nelle Chiavi di Traduzione

```php
// ERRATO - Questo causerà un errore "htmlspecialchars(): Argument #1 ($string) must be of type string, array given"
{{ __(['auth', 'login']) }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 4. Mancata Verifica dell'Esistenza dei File di Traduzione

Prima di utilizzare una chiave di traduzione, assicurarsi che i file di traduzione corrispondenti esistano in tutte le lingue supportate:

- `/laravel/Modules/Lang/lang/it/auth.php`
- `/laravel/Modules/Lang/lang/en/auth.php`

## Componenti di Autenticazione 

### 1. Pagine di Autenticazione

Le pagine di autenticazione sono implementate utilizzando Laravel Folio e Livewire Volt:

- `/laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/register.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/forgot-password.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/reset-password.blade.php`

### 2. Componenti UI di Autenticazione

I componenti UI per l'autenticazione sono implementati come componenti Blade:

- `/laravel/Themes/One/resources/views/components/blocks/navigation/login-buttons.blade.php`
- `/laravel/Themes/One/resources/views/components/blocks/navigation/user-dropdown.blade.php`

## Integrazione con Laravel Localization

Quando si utilizzano componenti di autenticazione, è importante assicurarsi che funzionino correttamente con la localizzazione delle URL:

```php
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('login')) }}">
    {{ __('auth.login.link') }}
</a>
```

## Verifica e Testing

Prima di implementare nuovi componenti di autenticazione o modificare quelli esistenti, verificare sempre:

1. Che tutte le chiavi di traduzione siano definite in tutti i file di lingua supportati
2. Che i componenti funzionino correttamente con la localizzazione delle URL
3. Che i componenti rispettino le best practices di healthcare_app per le chiavi di traduzione

## Riferimenti

- [Documentazione Laravel Authentication](https://laravel.com/docs/10.x/authentication)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Livewire](https://livewire.laravel.com/)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)

---

## Fonte: `docs/auth-components-best-practices.md`

---
title: "Best Practices per i Componenti di Autenticazione"
type: concept
tags: [auth, components, best, practices]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-components-best-practices best practices per i componenti di autenticazione"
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

# Best Practices per i Componenti di Autenticazione

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/docs/translation_keys_best_practices.md)
- [Utilizzo di Laravel Localization](/laravel/Modules/Lang/docs/laravel_localization_usage.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

## Struttura delle Chiavi di Traduzione per l'Autenticazione

Le chiavi di traduzione per l'autenticazione seguono una struttura gerarchica ben definita. Tutte le chiavi sono organizzate sotto il namespace `auth` con sottocategorie specifiche per ogni funzionalità:

```php
'auth' => [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Ricordami',
        'forgot_password' => 'Password dimenticata?',
        'submit' => 'Accedi',
        'or' => 'oppure',
        'create_account' => 'crea un nuovo account',
        'link' => 'Accedi',
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'submit' => 'Registrati',
        'link' => 'Registrati',
        // ...
    ],
    'logout' => [
        'submit' => 'Logout',
    ],
    // ...
]
```

## Utilizzo Corretto nei Componenti Blade

### 1. Pulsanti di Login/Registrazione

```php
<div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
        {{ __('auth.register.link') }}
    </a>
</div>
```

### 2. Form di Login

```php
<form wire:submit="authenticate" class="space-y-6">
    <x-ui.input
        :label="__('auth.login.email')"
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
    />
    <x-ui.input
        :label="__('auth.login.password')"
        type="password"
        id="password"
        name="password"
        wire:model="password"
        required
    />

    <div class="flex items-center justify-between">
        <x-ui.checkbox
            :label="__('auth.login.remember_me')"
            id="remember"
            name="remember"
            wire:model="remember"
        />
        <x-ui.text-link href="{{ route('password.request') }}">
            {{ __('auth.login.forgot_password') }}
        </x-ui.text-link>
    </div>

    <x-ui.button type="primary" submit="true" class="w-full">
        {{ __('auth.login.submit') }}
    </x-ui.button>
</form>
```

### 3. Dropdown Utente con Logout

```php
<div class="py-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <x-heroicon-o-logout class="mr-3 h-5 w-5 text-gray-400" />
            {{ __('auth.logout.submit') }}
        </button>
    </form>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Stringhe Dirette

```php
// ERRATO
<button>Accedi</button>
<button>Login</button>

// CORRETTO
<button>{{ __('auth.login.submit') }}</button>
```

### 2. Utilizzo di Chiavi Non Strutturate

```php
// ERRATO
{{ __('Login') }}
{{ __('auth.login') }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 3. Utilizzo di Array nelle Chiavi di Traduzione

```php
// ERRATO - Questo causerà un errore "htmlspecialchars(): Argument #1 ($string) must be of type string, array given"
{{ __(['auth', 'login']) }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 4. Mancata Verifica dell'Esistenza dei File di Traduzione

Prima di utilizzare una chiave di traduzione, assicurarsi che i file di traduzione corrispondenti esistano in tutte le lingue supportate:

- `/laravel/Modules/Lang/lang/it/auth.php`
- `/laravel/Modules/Lang/lang/en/auth.php`

## Componenti di Autenticazione

### 1. Pagine di Autenticazione

Le pagine di autenticazione sono implementate utilizzando Laravel Folio e Livewire Volt:

- `/laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/register.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/forgot-password.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/reset-password.blade.php`

### 2. Componenti UI di Autenticazione

I componenti UI per l'autenticazione sono implementati come componenti Blade:

- `/laravel/Themes/One/resources/views/components/blocks/navigation/login-buttons.blade.php`
- `/laravel/Themes/One/resources/views/components/blocks/navigation/user-dropdown.blade.php`

## Integrazione con Laravel Localization

Quando si utilizzano componenti di autenticazione, è importante assicurarsi che funzionino correttamente con la localizzazione delle URL:

```php
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('login')) }}">
    {{ __('auth.login.link') }}
</a>
```

## Verifica e Testing

Prima di implementare nuovi componenti di autenticazione o modificare quelli esistenti, verificare sempre:

1. Che tutte le chiavi di traduzione siano definite in tutti i file di lingua supportati
2. Che i componenti funzionino correttamente con la localizzazione delle URL
3. Che i componenti rispettino le best practices di <nome progetto> per le chiavi di traduzione

## Riferimenti

- [Documentazione Laravel Authentication](https://laravel.com/docs/10.x/authentication)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Livewire](https://livewire.laravel.com/)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
# Best Practices per i Componenti di Autenticazione

## Collegamenti correlati
- [README modulo User](domain-01.md)
- [Best Practices Chiavi di Traduzione](/laravel/Modules/Lang/docs/translation_keys_best_practices.md)
- [Utilizzo di Laravel Localization](/laravel/Modules/Lang/docs/laravel_localization_usage.md)
- [Collegamenti Documentazione](/docs/collegamenti-documentazione.md)

## Panoramica

Questo documento descrive le best practices per implementare e utilizzare i componenti di autenticazione , con particolare attenzione alle chiavi di traduzione e alla struttura dei componenti.

## Struttura delle Chiavi di Traduzione per l'Autenticazione

Le chiavi di traduzione per l'autenticazione seguono una struttura gerarchica ben definita. Tutte le chiavi sono organizzate sotto il namespace `auth` con sottocategorie specifiche per ogni funzionalità:

```php
'auth' => [
    'login' => [
        'title' => 'Accedi al tuo account',
        'email' => 'Email',
        'password' => 'Password',
        'remember_me' => 'Ricordami',
        'forgot_password' => 'Password dimenticata?',
        'submit' => 'Accedi',
        'or' => 'oppure',
        'create_account' => 'crea un nuovo account',
        'link' => 'Accedi',
    ],
    'register' => [
        'title' => 'Crea un nuovo account',
        'submit' => 'Registrati',
        'link' => 'Registrati',
        // ...
    ],
    'logout' => [
        'submit' => 'Logout',
    ],
    // ...
]
```

## Utilizzo Corretto nei Componenti Blade

### 1. Pulsanti di Login/Registrazione

```php
<div class="flex items-center space-x-4">
    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
        {{ __('auth.login.link') }}
    </a>
    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
        {{ __('auth.register.link') }}
    </a>
</div>
```

### 2. Form di Login

```php
<form wire:submit="authenticate" class="space-y-6">
    <x-ui.input
        :label="__('auth.login.email')"
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
    />
    <x-ui.input
        :label="__('auth.login.password')"
        type="password"
        id="password"
        name="password"
        wire:model="password"
        required
    />

    <div class="flex items-center justify-between">
        <x-ui.checkbox
            :label="__('auth.login.remember_me')"
            id="remember"
            name="remember"
            wire:model="remember"
        />
        <x-ui.text-link href="{{ route('password.request') }}">
            {{ __('auth.login.forgot_password') }}
        </x-ui.text-link>
    </div>

    <x-ui.button type="primary" submit="true" class="w-full">
        {{ __('auth.login.submit') }}
    </x-ui.button>
</form>
```

### 3. Dropdown Utente con Logout

```php
<div class="py-1">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            <x-heroicon-o-logout class="mr-3 h-5 w-5 text-gray-400" />
            {{ __('auth.logout.submit') }}
        </button>
    </form>
</div>
```

## Errori Comuni da Evitare

### 1. Utilizzo di Stringhe Dirette

```php
// ERRATO
<button>Accedi</button>
<button>Login</button>

// CORRETTO
<button>{{ __('auth.login.submit') }}</button>
```

### 2. Utilizzo di Chiavi Non Strutturate

```php
// ERRATO
{{ __('Login') }}
{{ __('auth.login') }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 3. Utilizzo di Array nelle Chiavi di Traduzione

```php
// ERRATO - Questo causerà un errore "htmlspecialchars(): Argument #1 ($string) must be of type string, array given"
{{ __(['auth', 'login']) }}

// CORRETTO
{{ __('auth.login.submit') }}
```

### 4. Mancata Verifica dell'Esistenza dei File di Traduzione

Prima di utilizzare una chiave di traduzione, assicurarsi che i file di traduzione corrispondenti esistano in tutte le lingue supportate:

- `/laravel/Modules/Lang/lang/it/auth.php`
- `/laravel/Modules/Lang/lang/en/auth.php`

## Componenti di Autenticazione

### 1. Pagine di Autenticazione

Le pagine di autenticazione sono implementate utilizzando Laravel Folio e Livewire Volt:

- `/laravel/Themes/One/resources/views/pages/auth/login.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/register.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/forgot-password.blade.php`
- `/laravel/Themes/One/resources/views/pages/auth/reset-password.blade.php`

### 2. Componenti UI di Autenticazione

I componenti UI per l'autenticazione sono implementati come componenti Blade:

- `/laravel/Themes/One/resources/views/components/blocks/navigation/login-buttons.blade.php`
- `/laravel/Themes/One/resources/views/components/blocks/navigation/user-dropdown.blade.php`

## Integrazione con Laravel Localization

Quando si utilizzano componenti di autenticazione, è importante assicurarsi che funzionino correttamente con la localizzazione delle URL:

```php
<a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale(), route('login')) }}">
    {{ __('auth.login.link') }}
</a>
```

## Verifica e Testing

Prima di implementare nuovi componenti di autenticazione o modificare quelli esistenti, verificare sempre:

1. Che tutte le chiavi di traduzione siano definite in tutti i file di lingua supportati
2. Che i componenti funzionino correttamente con la localizzazione delle URL
3. Che i componenti rispettino le best practices di <nome progetto> per le chiavi di traduzione

## Riferimenti

- [Documentazione Laravel Authentication](https://laravel.com/docs/10.x/authentication)
- [Documentazione Laravel Localization](https://github.com/mcamara/laravel-localization)
- [Documentazione Livewire](https://livewire.laravel.com/)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)


---

## Fonte: `docs/auth-login-implementation-2.md`

---
title: "Implementazione Corretta della Pagina di Login"
type: concept
tags: [auth, login, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-login-implementation-2 implementazione corretta della pagina di login"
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

# Implementazione Corretta della Pagina di Login 

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/modules/user/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/modules/user/docs/volt-folio-auth-implementation-3.md)
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/Modules/User/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt-folio-auth-implementation-3.md)
- [Componenti Filament](/docs/rules/filament-components.md)

## Analisi e Miglioramenti della Pagina di Login

La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di Laraxot. Ecco i principali miglioramenti apportati:

### 1. Utilizzo dei Componenti Filament

Secondo le regole di Laraxot, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.

```blade
<!-- ERRATO: Componenti UI personalizzati -->
<x-ui.input
    :label="__('auth.login.email')"
    type="email"
    id="email"
    name="email"
    wire:model="email"
    required
/>

<!-- CORRETTO: Componenti Filament -->
<x-filament::input.wrapper
    :label="__('auth.login.email')"
    required
>
    <x-filament::input 
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
        autocomplete="email"
    />
</x-filament::input.wrapper>
```

### 2. Struttura del Componente Volt

La struttura del componente Volt è stata migliorata utilizzando l'API funzionale di Volt, che è più leggibile e manutenibile:

```php
<!-- ERRATO: Classe anonima -->
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        // ...
    }
};

<!-- CORRETTO: API funzionale di Volt -->
state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

$authenticate = function() {
    // ...
};
```

### 3. Gestione degli Eventi di Login

La gestione degli eventi di login è stata semplificata, lasciando che Laravel gestisca automaticamente l'evento `Login`:

```php
// ERRATO: Generazione manuale dell'evento Login
event(new Login(auth()->guard('web'), User::where('email', $this->email)->first(), $this->remember));

// CORRETTO: Laravel gestisce automaticamente l'evento Login
// Non è necessario generare manualmente l'evento
```

### 4. Layout e Struttura

Il layout è stato aggiornato per utilizzare i componenti Filament:

```blade
<!-- ERRATO: Layout personalizzato -->
<x-layouts.main>
    <div class="px-10 py-0 sm:py-8 sm:shadow-sm sm:bg-white dark:sm:bg-gray-950/50 dark:border-gray-200/10 sm:border sm:rounded-lg border-gray-200/60">
        <!-- ... -->
    </div>
</x-layouts.main>

<!-- CORRETTO: Layout Filament -->
<x-filament::layouts.card>
    <x-filament::section>
        <!-- ... -->
    </x-filament::section>
</x-filament::layouts.card>
```

### 5. Chiavi di Traduzione

Le chiavi di traduzione seguono la convenzione corretta:

```blade
{{ __('auth.login.title') }}
{{ __('auth.login.email') }}
{{ __('auth.login.password') }}
{{ __('auth.login.remember_me') }}
{{ __('auth.login.forgot_password') }}
{{ __('auth.login.submit') }}
```

## Best Practices per l'Implementazione delle Pagine di Autenticazione

### 1. Struttura delle Directory

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

### 2. Approccio Funzionale di Volt (Raccomandato)

Utilizzare l'API funzionale di Volt per definire lo stato e le regole del componente:

```php
state([
    'property' => 'value',
]);

rules([
    'property' => ['required', 'validation_rule'],
]);

$method = function() {
    // Logica del metodo
};
```

### 3. Componenti Filament

Utilizzare sempre i componenti Filament per garantire coerenza e accessibilità:

- `<x-filament::layouts.card>` per il layout principale
- `<x-filament::section>` per le sezioni
- `<x-filament::input.wrapper>` e `<x-filament::input>` per i campi di input
- `<x-filament::input.checkbox>` per i checkbox
- `<x-filament::button>` per i pulsanti

### 4. Middleware e Naming

Utilizzare i middleware e il naming di Folio per definire il comportamento della pagina:

```php
middleware(['guest']);
name('login');
```

### 5. Validazione

Utilizzare le regole di validazione di Volt:

```php
rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

## Errori Comuni da Evitare

1. **Utilizzo di componenti UI personalizzati**: Utilizzare sempre i componenti Filament.
2. **Generazione manuale di eventi**: Lasciare che Laravel gestisca automaticamente gli eventi.
3. **Struttura non funzionale di Volt**: Preferire l'API funzionale di Volt.
4. **Chiavi di traduzione non conformi**: Seguire la convenzione `modulo::risorsa.fields.campo.label`.
5. **Layout non conformi**: Utilizzare i layout Filament.

## Conclusione

Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di Laraxot, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.


---

## Fonte: `docs/auth-login-implementation-3.md`

---
title: "Implementazione Corretta della Pagina di Login"
type: concept
tags: [auth, login, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-login-implementation-3 implementazione corretta della pagina di login"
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

# Implementazione Corretta della Pagina di Login 

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/modules/user/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/modules/user/docs/volt-folio-auth-implementation-3.md)
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/Modules/Lang/docs/TRANSLATION_KEYS_RULES.md)
- [Implementazione Auth Pages](/laravel/Modules/User/docs/AUTH_PAGES_IMPLEMENTATION.md)
- [Volt Folio Auth](/laravel/Modules/User/docs/VOLT_FOLIO_AUTH_IMPLEMENTATION.md)
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/Modules/User/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt-folio-auth-implementation-3.md)
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/Modules/Lang/docs/translation_keys_rules.md)
- [Implementazione Auth Pages](/laravel/Modules/User/docs/auth_pages_implementation.md)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt_folio_auth_implementation.md)
- [Componenti Filament](/docs/rules/filament-components.md)

## Analisi e Miglioramenti della Pagina di Login

La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di healthcare_app. Ecco i principali miglioramenti apportati:

### 1. Utilizzo dei Componenti Filament

Secondo le regole di healthcare_app, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.

```blade
<!-- ERRATO: Componenti UI personalizzati -->
<x-ui.input
    :label="__('auth.login.email')"
    type="email"
    id="email"
    name="email"
    wire:model="email"
    required
/>

<!-- CORRETTO: Componenti Filament -->
<x-filament::input.wrapper
    :label="__('auth.login.email')"
    required
>
    <x-filament::input 
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
        autocomplete="email"
    />
</x-filament::input.wrapper>
```

### 2. Struttura del Componente Volt

La struttura del componente Volt è stata migliorata utilizzando l'API funzionale di Volt, che è più leggibile e manutenibile:

```php
<!-- ERRATO: Classe anonima -->
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        // ...
    }
};

<!-- CORRETTO: API funzionale di Volt -->
state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

$authenticate = function() {
    // ...
};
```

### 3. Gestione degli Eventi di Login

La gestione degli eventi di login è stata semplificata, lasciando che Laravel gestisca automaticamente l'evento `Login`:

```php
// ERRATO: Generazione manuale dell'evento Login
event(new Login(auth()->guard('web'), User::where('email', $this->email)->first(), $this->remember));

// CORRETTO: Laravel gestisce automaticamente l'evento Login
// Non è necessario generare manualmente l'evento
```

### 4. Layout e Struttura

Il layout è stato aggiornato per utilizzare i componenti Filament:

```blade
<!-- ERRATO: Layout personalizzato -->
<x-layouts.main>
    <div class="px-10 py-0 sm:py-8 sm:shadow-sm sm:bg-white dark:sm:bg-gray-950/50 dark:border-gray-200/10 sm:border sm:rounded-lg border-gray-200/60">
        <!-- ... -->
    </div>
</x-layouts.main>

<!-- CORRETTO: Layout Filament -->
<x-filament::layouts.card>
    <x-filament::section>
        <!-- ... -->
    </x-filament::section>
</x-filament::layouts.card>
```

### 5. Chiavi di Traduzione

Le chiavi di traduzione seguono la convenzione corretta:

```blade
{{ __('auth.login.title') }}
{{ __('auth.login.email') }}
{{ __('auth.login.password') }}
{{ __('auth.login.remember_me') }}
{{ __('auth.login.forgot_password') }}
{{ __('auth.login.submit') }}
```

## Best Practices per l'Implementazione delle Pagine di Autenticazione

### 1. Struttura delle Directory

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

### 2. Approccio Funzionale di Volt (Raccomandato)

Utilizzare l'API funzionale di Volt per definire lo stato e le regole del componente:

```php
state([
    'property' => 'value',
]);

rules([
    'property' => ['required', 'validation_rule'],
]);

$method = function() {
    // Logica del metodo
};
```

### 3. Componenti Filament

Utilizzare sempre i componenti Filament per garantire coerenza e accessibilità:

- `<x-filament::layouts.card>` per il layout principale
- `<x-filament::section>` per le sezioni
- `<x-filament::input.wrapper>` e `<x-filament::input>` per i campi di input
- `<x-filament::input.checkbox>` per i checkbox
- `<x-filament::button>` per i pulsanti

### 4. Middleware e Naming

Utilizzare i middleware e il naming di Folio per definire il comportamento della pagina:

```php
middleware(['guest']);
name('login');
```

### 5. Validazione

Utilizzare le regole di validazione di Volt:

```php
rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

## Errori Comuni da Evitare

1. **Utilizzo di componenti UI personalizzati**: Utilizzare sempre i componenti Filament.
2. **Generazione manuale di eventi**: Lasciare che Laravel gestisca automaticamente gli eventi.
3. **Struttura non funzionale di Volt**: Preferire l'API funzionale di Volt.
4. **Chiavi di traduzione non conformi**: Seguire la convenzione `modulo::risorsa.fields.campo.label`.
5. **Layout non conformi**: Utilizzare i layout Filament.

## Conclusione

Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di healthcare_app, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.

---

## Fonte: `docs/auth-login-implementation.md`

---
title: "Implementazione Corretta della Pagina di Login"
type: concept
tags: [auth, login, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-login-implementation implementazione corretta della pagina di login"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index.md"
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
status: draft
---

# Implementazione Corretta della Pagina di Login

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/modules/user/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/modules/user/docs/volt-folio-auth-implementation-3.md)
- [Implementazione Auth Pages](/laravel/Modules/User/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt-folio-auth-implementation-3.md)
- [Componenti Filament](/docs/rules/filament-components.md)

## Analisi e Miglioramenti della Pagina di Login

La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di <nome progetto>. Ecco i principali miglioramenti apportati:

### 1. Utilizzo dei Componenti Filament

Secondo le regole di <nome progetto>, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.

```blade
<!-- ERRATO: Componenti UI personalizzati -->
<x-ui.input
    :label="__('auth.login.email')"
    type="email"
    id="email"
    name="email"
    wire:model="email"
    required
/>

<!-- CORRETTO: Componenti Filament -->
<x-filament::input.wrapper
    :label="__('auth.login.email')"
    required
>
    <x-filament::input
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
        autocomplete="email"
    />
</x-filament::input.wrapper>
```

### 2. Struttura del Componente Volt

La struttura del componente Volt è stata migliorata utilizzando l'API funzionale di Volt, che è più leggibile e manutenibile:

```php
<!-- ERRATO: Classe anonima -->
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        // ...
    }
};

<!-- CORRETTO: API funzionale di Volt -->
state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

$authenticate = function() {
    // ...
};
```

### 3. Gestione degli Eventi di Login

La gestione degli eventi di login è stata semplificata, lasciando che Laravel gestisca automaticamente l'evento `Login`:

```php
// ERRATO: Generazione manuale dell'evento Login
event(new Login(auth()->guard('web'), User::where('email', $this->email)->first(), $this->remember));

// CORRETTO: Laravel gestisce automaticamente l'evento Login
// Non è necessario generare manualmente l'evento
```

### 4. Layout e Struttura

Il layout è stato aggiornato per utilizzare i componenti Filament:

```blade
<!-- ERRATO: Layout personalizzato -->
<x-layouts.main>
    <div class="px-10 py-0 sm:py-8 sm:shadow-sm sm:bg-white dark:sm:bg-gray-950/50 dark:border-gray-200/10 sm:border sm:rounded-lg border-gray-200/60">
        <!-- ... -->
    </div>
</x-layouts.main>

<!-- CORRETTO: Layout Filament -->
<x-filament::layouts.card>
    <x-filament::section>
        <!-- ... -->
    </x-filament::section>
</x-filament::layouts.card>
```

### 5. Toggle mostra password (Filament built-in)

Il campo password del `LoginWidget` **deve** usare `->revealable()` per abilitare l'icona "mostra/nascondi" nativa di Filament. Questo comportamento è coerente con gli altri flow auth (reset, register) ed evita soluzioni custom. Non rimuovere il toggle: in caso di override del widget verificare che `TextInput::make('password')->password()->revealable()->required()` resti invariato.

### 6. Chiavi di Traduzione

Le chiavi di traduzione seguono la convenzione corretta:

```blade
{{ __('auth.login.title') }}
{{ __('auth.login.email') }}
{{ __('auth.login.password') }}
{{ __('auth.login.remember_me') }}
{{ __('auth.login.forgot_password') }}
{{ __('auth.login.submit') }}
```

## Best Practices per l'Implementazione delle Pagine di Autenticazione

### 1. Struttura delle Directory

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

### 2. Approccio Funzionale di Volt (Raccomandato)

Utilizzare l'API funzionale di Volt per definire lo stato e le regole del componente:

```php
state([
    'property' => 'value',
]);

rules([
    'property' => ['required', 'validation_rule'],
]);

$method = function() {
    // Logica del metodo
};
```

### 3. Componenti Filament

Utilizzare sempre i componenti Filament per garantire coerenza e accessibilità:

- `<x-filament::layouts.card>` per il layout principale
- `<x-filament::section>` per le sezioni
- `<x-filament::input.wrapper>` e `<x-filament::input>` per i campi di input
- `<x-filament::input.checkbox>` per i checkbox
- `<x-filament::button>` per i pulsanti

### 4. Middleware e Naming

Utilizzare i middleware e il naming di Folio per definire il comportamento della pagina:

```php
middleware(['guest']);
name('login');
```

### 5. Validazione

Utilizzare le regole di validazione di Volt:

```php
rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

## Ritorno alla pagina dopo il login (CMT-022, 2026-10-26)

`LoginWidget::login()` chiude con `redirectIntended()`: torna alla pagina in `url.intended`, altrimenti alla dashboard o alla home della lingua.
`url.intended` lo scrive Laravel quando un middleware `auth` manda un ospite al login (`redirectGuestsTo` in `bootstrap/app.php`). Un link «Accedi per ...» che non passa da un middleware non lo scrive:
per questo il login accetta `?redirect=/it/blog/...`. `LoginWidget::mount()` lo passa a `Modules\User\Actions\Auth\StoreIntendedUrlAction`, che lo salva **solo** se e' un percorso interno
(rifiutati `https://`, `//host`, `\`, caratteri di controllo, percorsi senza `/` iniziale): il parametro arriva dalla barra degli indirizzi, senza il controllo sarebbe un redirect aperto.
Chi costruisce il link usa `route('login', ['redirect' => request()->getRequestUri()])`, oppure `<x-comment::login-link />` per «Accedi per commentare».
Test: `Modules/Fixcity/tests/Feature/Auth/AuthReturnsToRequiredPageTest.php` (percorso valido, sette valori ostili) e `Modules/Comment/tests/Feature/Components/LoginLinkTest.php`.

## Errori Comuni da Evitare

1. **Utilizzo di componenti UI personalizzati**: Utilizzare sempre i componenti Filament.
2. **Generazione manuale di eventi**: Lasciare che Laravel gestisca automaticamente gli eventi.
3. **Struttura non funzionale di Volt**: Preferire l'API funzionale di Volt.
4. **Chiavi di traduzione non conformi**: Seguire la convenzione `modulo::risorsa.fields.campo.label`.
5. **Layout non conformi**: Utilizzare i layout Filament.

## Conclusione

Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di <nome progetto>, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.
# Implementazione Corretta della Pagina di Login

## Collegamenti correlati
- [Documentazione centrale](/docs/README.md)
- [Collegamenti documentazione](/docs/collegamenti-documentazione.md)
- [Regole Traduzioni](/laravel/modules/lang/docs/translation-keys-rules.md)
- [Implementazione Auth Pages](/laravel/modules/user/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/modules/user/docs/volt-folio-auth-implementation-3.md)
- [Implementazione Auth Pages](/laravel/Modules/User/docs/auth-pages-implementation.md)
- [Volt Folio Auth](/laravel/Modules/User/docs/volt-folio-auth-implementation-3.md)
- [Componenti Filament](/docs/rules/filament-components.md)

## Analisi e Miglioramenti della Pagina di Login

La pagina di login è stata migliorata per conformarsi alle regole e alle best practices di <nome progetto>. Ecco i principali miglioramenti apportati:

### 1. Utilizzo dei Componenti Filament

Secondo le regole di <nome progetto>, si devono utilizzare SEMPRE i componenti Blade nativi di Filament invece di componenti UI personalizzati. Questo garantisce coerenza, manutenibilità e accessibilità.

```blade
<!-- ERRATO: Componenti UI personalizzati -->
<x-ui.input
    :label="__('auth.login.email')"
    type="email"
    id="email"
    name="email"
    wire:model="email"
    required
/>

<!-- CORRETTO: Componenti Filament -->
<x-filament::input.wrapper
    :label="__('auth.login.email')"
    required
>
    <x-filament::input
    <x-filament::input 
        type="email"
        id="email"
        name="email"
        wire:model="email"
        required
        autocomplete="email"
    />
</x-filament::input.wrapper>
```

### 2. Struttura del Componente Volt

La struttura del componente Volt è stata migliorata utilizzando l'API funzionale di Volt, che è più leggibile e manutenibile:

```php
<!-- ERRATO: Classe anonima -->
new class extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';

    public $remember = false;

    public function authenticate()
    {
        // ...
    }
};

<!-- CORRETTO: API funzionale di Volt -->
state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

$authenticate = function() {
    // ...
};
```

### 3. Gestione degli Eventi di Login

La gestione degli eventi di login è stata semplificata, lasciando che Laravel gestisca automaticamente l'evento `Login`:

```php
// ERRATO: Generazione manuale dell'evento Login
event(new Login(auth()->guard('web'), User::where('email', $this->email)->first(), $this->remember));

// CORRETTO: Laravel gestisce automaticamente l'evento Login
// Non è necessario generare manualmente l'evento
```

### 4. Layout e Struttura

Il layout è stato aggiornato per utilizzare i componenti Filament:

```blade
<!-- ERRATO: Layout personalizzato -->
<x-layouts.main>
    <div class="px-10 py-0 sm:py-8 sm:shadow-sm sm:bg-white dark:sm:bg-gray-950/50 dark:border-gray-200/10 sm:border sm:rounded-lg border-gray-200/60">
        <!-- ... -->
    </div>
</x-layouts.main>

<!-- CORRETTO: Layout Filament -->
<x-filament::layouts.card>
    <x-filament::section>
        <!-- ... -->
    </x-filament::section>
</x-filament::layouts.card>
```

### 5. Chiavi di Traduzione

Le chiavi di traduzione seguono la convenzione corretta:

```blade
{{ __('auth.login.title') }}
{{ __('auth.login.email') }}
{{ __('auth.login.password') }}
{{ __('auth.login.remember_me') }}
{{ __('auth.login.forgot_password') }}
{{ __('auth.login.submit') }}
```

## Best Practices per l'Implementazione delle Pagine di Autenticazione

### 1. Struttura delle Directory

Le pagine di autenticazione devono essere collocate in:
```
Themes/One/resources/views/pages/auth/
```

### 2. Approccio Funzionale di Volt (Raccomandato)

Utilizzare l'API funzionale di Volt per definire lo stato e le regole del componente:

```php
state([
    'property' => 'value',
]);

rules([
    'property' => ['required', 'validation_rule'],
]);

$method = function() {
    // Logica del metodo
};
```

### 3. Componenti Filament

Utilizzare sempre i componenti Filament per garantire coerenza e accessibilità:

- `<x-filament::layouts.card>` per il layout principale
- `<x-filament::section>` per le sezioni
- `<x-filament::input.wrapper>` e `<x-filament::input>` per i campi di input
- `<x-filament::input.checkbox>` per i checkbox
- `<x-filament::button>` per i pulsanti

### 4. Middleware e Naming

Utilizzare i middleware e il naming di Folio per definire il comportamento della pagina:

```php
middleware(['guest']);
name('login');
```

### 5. Validazione

Utilizzare le regole di validazione di Volt:

```php
rules([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);
```

## Errori Comuni da Evitare

1. **Utilizzo di componenti UI personalizzati**: Utilizzare sempre i componenti Filament.
2. **Generazione manuale di eventi**: Lasciare che Laravel gestisca automaticamente gli eventi.
3. **Struttura non funzionale di Volt**: Preferire l'API funzionale di Volt.
4. **Chiavi di traduzione non conformi**: Seguire la convenzione `modulo::risorsa.fields.campo.label`.
5. **Layout non conformi**: Utilizzare i layout Filament.

## Conclusione

Seguendo queste linee guida, è possibile implementare pagine di autenticazione conformi alle regole e alle best practices di <nome progetto>, garantendo coerenza, manutenibilità e accessibilità in tutto il progetto.


---

## Fonte: `docs/auth-logout-blade-1.md`

---
title: "Implementazione Corretta di logout.blade.php"
type: concept
tags: [auth, logout, blade]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-logout-blade-1 implementazione corretta di logout.blade.php"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Implementazione Corretta di logout.blade.php

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Struttura moduli](../../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](./logout-page-fix-2.md)

## Posizione Corretta
Il file `logout.blade.php` deve essere posizionato in:
```
laravel/Themes/One/resources/views/pages/auth/logout.blade.php
```

## Implementazione Raccomandata

### Struttura del File
```blade
@php
    use Illuminate\Support\Facades\Auth;
    
    // Esegui il logout
    Auth::logout();
    
    // Invalida e rigenera la sessione
    session()->invalidate();
    session()->regenerateToken();
@endphp

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout effettuato con successo') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page tra pochi secondi...') }}
                </p>
            </div>

            <div class="mt-8">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
                   class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Torna alla Home') }}
                </a>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('home', ['locale' => app()->getLocale()]) }}";
        }, 3000);
    </script>
</x-layout>
```

## Best Practices

1. **Approccio Semplice**: Utilizzare una pagina Folio statica con un blocco `@php` per eseguire il logout, senza componenti Livewire o Volt.

2. **Sicurezza della Sessione**: Sempre invalidare e rigenerare la sessione dopo il logout per prevenire attacchi di session fixation.

3. **Feedback Utente**: Fornire un messaggio chiaro che conferma l'avvenuto logout.

4. **Reindirizzamento Automatico**: Includere un reindirizzamento automatico alla home page dopo un breve ritardo.

5. **Localizzazione degli URL**: Includere sempre il prefisso della lingua corrente nei link:
   ```php
   route('home', ['locale' => app()->getLocale()])
   ```

6. **Componenti Filament**: Utilizzare i componenti Blade nativi di Filament per i pulsanti e altri elementi UI:
   ```blade
   <x-filament::button tag="a" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
       {{ __('Torna alla Home') }}
   </x-filament::button>
   ```

7. **Traduzioni**: Utilizzare la funzione `__()` per tutte le stringhe visualizzate all'utente.

## Errori Comuni da Evitare

1. **Mix di Paradigmi**: Non mescolare Volt, Livewire e Blade statico nella stessa pagina.

2. **URL senza Localizzazione**: Non generare URL senza il prefisso della lingua corrente.

3. **Componenti UI Personalizzati**: Non utilizzare componenti UI personalizzati quando sono disponibili componenti Filament nativi.

4. **Reindirizzamento Immediato**: Non reindirizzare immediatamente senza fornire feedback all'utente.

## Note Tecniche

- Il file `logout.blade.php` è una pagina Folio e non richiede configurazioni aggiuntive in `routes/web.php`.
- La pagina è accessibile all'URL `/{locale}/auth/logout`.
- Per maggiori informazioni sulla gestione dell'autenticazione, consultare la documentazione Laravel ufficiale.


---

## Fonte: `docs/auth-logout-blade-2.md`

---
title: "Implementazione Corretta di logout.blade.php"
type: concept
tags: [auth, logout, blade]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-logout-blade-2 implementazione corretta di logout.blade.php"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Implementazione Corretta di logout.blade.php

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-d8d1cf82c2)
- [Struttura moduli](../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](domain-10.md#logout-page-fix-0fffb0797c)
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Struttura moduli](../../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](./logout-page-fix-2.md)

## Posizione Corretta
Il file `logout.blade.php` deve essere posizionato in:
```
laravel/Themes/One/resources/views/pages/auth/logout.blade.php
```

## Implementazione Raccomandata

### Struttura del File
```blade
@php
    use Illuminate\Support\Facades\Auth;
    
    // Esegui il logout
    Auth::logout();
    
    // Invalida e rigenera la sessione
    session()->invalidate();
    session()->regenerateToken();
@endphp

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout effettuato con successo') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page tra pochi secondi...') }}
                </p>
            </div>

            <div class="mt-8">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
                   class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Torna alla Home') }}
                </a>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('home', ['locale' => app()->getLocale()]) }}";
        }, 3000);
    </script>
</x-layout>
```

## Best Practices

1. **Approccio Semplice**: Utilizzare una pagina Folio statica con un blocco `@php` per eseguire il logout, senza componenti Livewire o Volt.

2. **Sicurezza della Sessione**: Sempre invalidare e rigenerare la sessione dopo il logout per prevenire attacchi di session fixation.

3. **Feedback Utente**: Fornire un messaggio chiaro che conferma l'avvenuto logout.

4. **Reindirizzamento Automatico**: Includere un reindirizzamento automatico alla home page dopo un breve ritardo.

5. **Localizzazione degli URL**: Includere sempre il prefisso della lingua corrente nei link:
   ```php
   route('home', ['locale' => app()->getLocale()])
   ```

6. **Componenti Filament**: Utilizzare i componenti Blade nativi di Filament per i pulsanti e altri elementi UI:
   ```blade
   <x-filament::button tag="a" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
       {{ __('Torna alla Home') }}
   </x-filament::button>
   ```

7. **Traduzioni**: Utilizzare la funzione `__()` per tutte le stringhe visualizzate all'utente.

## Errori Comuni da Evitare

1. **Mix di Paradigmi**: Non mescolare Volt, Livewire e Blade statico nella stessa pagina.

2. **URL senza Localizzazione**: Non generare URL senza il prefisso della lingua corrente.

3. **Componenti UI Personalizzati**: Non utilizzare componenti UI personalizzati quando sono disponibili componenti Filament nativi.

4. **Reindirizzamento Immediato**: Non reindirizzare immediatamente senza fornire feedback all'utente.

## Note Tecniche

- Il file `logout.blade.php` è una pagina Folio e non richiede configurazioni aggiuntive in `routes/web.php`.
- La pagina è accessibile all'URL `/{locale}/auth/logout`.
- Per maggiori informazioni sulla gestione dell'autenticazione, consultare la documentazione Laravel ufficiale.

---

## Fonte: `docs/auth-logout-blade.md`

---
title: "Implementazione Corretta di logout.blade.php"
type: concept
tags: [auth, logout, blade]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-logout-blade implementazione corretta di logout.blade.php"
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

# Implementazione Corretta di logout.blade.php

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-d8d1cf82c2)
- [Struttura moduli](../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](domain-10.md#logout-page-fix-0fffb0797c)
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-user-5f86453620)
- [Struttura moduli](../../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](domain-10.md#logout-page-fix-0fffb0797c)
- [Convenzioni Path](domain-10.md#path-conventions-a032c62c0f)
- [Struttura moduli](../../../docs/architecture/modules-structure.md)
- [Logout Page Fix](domain-10.md#logout-page-fix-ad42a1ec73)

## Posizione Corretta
Il file `logout.blade.php` deve essere posizionato in:
```
laravel/Themes/One/resources/views/pages/auth/logout.blade.php
```

## Implementazione Raccomandata

### Struttura del File
```blade
@php
    use Illuminate\Support\Facades\Auth;
    
    // Esegui il logout
    Auth::logout();
    
    // Invalida e rigenera la sessione
    session()->invalidate();
    session()->regenerateToken();
@endphp

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout effettuato con successo') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page tra pochi secondi...') }}
                </p>
            </div>

            <div class="mt-8">
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}"
                   class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    {{ __('Torna alla Home') }}
                </a>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('home', ['locale' => app()->getLocale()]) }}";
        }, 3000);
    </script>
</x-layout>
```

## Best Practices

1. **Approccio Semplice**: Utilizzare una pagina Folio statica con un blocco `@php` per eseguire il logout, senza componenti Livewire o Volt.

2. **Sicurezza della Sessione**: Sempre invalidare e rigenerare la sessione dopo il logout per prevenire attacchi di session fixation.

3. **Feedback Utente**: Fornire un messaggio chiaro che conferma l'avvenuto logout.

4. **Reindirizzamento Automatico**: Includere un reindirizzamento automatico alla home page dopo un breve ritardo.

5. **Localizzazione degli URL**: Includere sempre il prefisso della lingua corrente nei link:
   ```php
   route('home', ['locale' => app()->getLocale()])
   ```

6. **Componenti Filament**: Utilizzare i componenti Blade nativi di Filament per i pulsanti e altri elementi UI:
   ```blade
   <x-filament::button tag="a" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
       {{ __('Torna alla Home') }}
   </x-filament::button>
   ```

7. **Traduzioni**: Utilizzare la funzione `__()` per tutte le stringhe visualizzate all'utente.

## Errori Comuni da Evitare

1. **Mix di Paradigmi**: Non mescolare Volt, Livewire e Blade statico nella stessa pagina.

2. **URL senza Localizzazione**: Non generare URL senza il prefisso della lingua corrente.

3. **Componenti UI Personalizzati**: Non utilizzare componenti UI personalizzati quando sono disponibili componenti Filament nativi.

4. **Reindirizzamento Immediato**: Non reindirizzare immediatamente senza fornire feedback all'utente.

## Note Tecniche

- Il file `logout.blade.php` è una pagina Folio e non richiede configurazioni aggiuntive in `routes/web.php`.
- La pagina è accessibile all'URL `/{locale}/auth/logout`.
- Per maggiori informazioni sulla gestione dell'autenticazione, consultare la documentazione Laravel ufficiale.
- Per maggiori informazioni sulla gestione dell'autenticazione, consultare la documentazione Laravel ufficiale.


---

## Fonte: `docs/auth-pages-implementation-1.md`

---
title: "Implementazione Corretta delle Pagine Auth"
type: concept
tags: [auth, pages, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-pages-implementation-1 implementazione corretta delle pagine auth"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-1.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention-1.md"
  - "./actions-path-convention-2.md"
  - "./actions-path-convention.md"
---

# Implementazione Corretta delle Pagine Auth

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](./path-conventions-2.md)
- [Volt Errors](./volt-errors-2.md)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Volt Logout Action](./volt-logout-action-2.md)

## Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di <nome progetto>, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

## Struttura delle Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php      # Pagina di login
├── register.blade.php   # Pagina di registrazione
├── logout.blade.php     # Pagina di logout
├── [type]/              # Registrazione per tipo utente
│   └── register.blade.php
├── password/            # Gestione password
│   ├── [token].blade.php  # Reset password
│   ├── confirm.blade.php  # Conferma password
│   └── reset.blade.php    # Richiesta reset
├── thank-you.blade.php  # Conferma registrazione
└── verify.blade.php     # Verifica email
```

## Approcci di Implementazione

, ci sono tre approcci principali per implementare le pagine di autenticazione:

1. **Folio con Volt (Raccomandato)**: Utilizza Laravel Folio per il routing e Volt per la logica del componente.
2. **Volt Action dedicata**: Utilizza attributi PHP 8 per definire rotte specifiche.
3. **Folio con PHP puro**: Utilizza Laravel Folio senza Volt per pagine semplici come il logout.

## Implementazione delle Pagine Auth

### 1. Login (login.blade.php)

```blade
@volt('auth.login')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'email' => '',
        'password' => '',
        'remember' => false,
    ]);

    rules([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $login = function() {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            // Reindirizza alla home page localizzata
            return redirect()->to('/' . app()->getLocale());
        }

        $this->addError('email', __('Le credenziali fornite non sono corrette.'));
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Accedi') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Accedi al tuo account') }}
                </h2>
            </div>

            <form wire:submit="login" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" wire:model="remember" type="checkbox"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                {{ __('Ricordami') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ url(app()->getLocale() . '/auth/password/reset') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Password dimenticata?') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Accedi') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Non hai un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Registrati') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 2. Registrazione (register.blade.php)

```blade
@volt('auth.register')
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Auth\Events\Registered;
    use Modules\User\Models\User;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
        'terms' => false,
    ]);

    rules([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ]);

    $register = function() {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizza alla pagina di conferma localizzata
        return redirect()->to('/' . app()->getLocale() . '/auth/thank-you');
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Registrazione') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Crea il tuo account') }}
                </h2>
            </div>

            <form wire:submit="register" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            {{ __('Nome completo') }}
                        </label>
                        <div class="mt-1">
                            <input id="name" wire:model="name" type="text" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            {{ __('Conferma Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" wire:model="password_confirmation" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" wire:model="terms" type="checkbox" required
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-900">
                            {{ __('Accetto i termini e le condizioni') }}
                        </label>
                        @error('terms') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <x-filament::button
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Registrati') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Hai già un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Accedi') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 3. Logout (logout.blade.php)

#### Approccio 1: Folio con PHP puro (Raccomandato per logout)

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

if(Auth::check()) {
    // Esegui il logout
    Auth::logout();

    // Invalida e rigenera la sessione per prevenire session fixation
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

#### Approccio 2: Volt Action dedicata

Creare un file `Modules/User/app/Http/Volt/LogoutAction.php`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Volt;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Volt\Routing\Attribute\Post;

#[Post('/logout', name: 'logout', middleware: ['web', 'auth'])]
final class LogoutAction
{
    public function __invoke(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Reindirizza alla home page localizzata
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }
}
```

Quindi nel form:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <x-filament::button type="submit" color="danger">
        {{ __('Logout') }}
    </x-filament::button>
</form>
```

#### Approccio 3: Folio con Volt

```blade
@volt('auth.logout')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{mount};

    mount(function() {
        if(Auth::check()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
        }

        // Reindirizza alla home page localizzata
        $this->redirect('/' . app()->getLocale());
    });
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout in corso...') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page.') }}
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

## Best Practices

### 1. Struttura dei Componenti Volt

- Iniziare sempre con la direttiva `@volt('namespace.componente')`
- Utilizzare le funzioni helper di Volt (`state`, `mount`, `rules`, ecc.)
- Separare chiaramente la logica PHP dalla vista
- Terminare con `@endvolt`

### 2. Localizzazione degli URL

Includere sempre il prefisso della lingua corrente nei link:

```php
url(app()->getLocale() . '/percorso')
```

### 3. Componenti UI Filament

Utilizzare sempre i componenti Blade nativi di Filament:

```blade
<x-filament::button
    type="submit"
    size="lg"
    color="primary"
    class="w-full justify-center">
    {{ __('Accedi') }}
</x-filament::button>
```

### 4. Gestione delle Traduzioni

Utilizzare sempre la funzione `__()` per le stringhe visualizzate all'utente:

```blade
{{ __('Accedi al tuo account') }}
```

### 5. Sicurezza

- Validare sempre gli input utente
- Rigenerare la sessione dopo login/logout
- Utilizzare Hash per le password
- Implementare protezione CSRF

### 6. Folio vs. Volt vs. PHP puro

- **Pagine complesse con form**: Utilizzare Volt per gestire stato e validazione
- **Pagine semplici di reindirizzamento**: Utilizzare Folio con PHP puro
- **Azioni specifiche**: Utilizzare Volt Action con attributi PHP 8

## Errori Comuni da Evitare

1. **Namespace errati**: Non includere `App` nel namespace dei componenti Livewire
2. **URL non localizzati**: Includere sempre `app()->getLocale()` nei link
3. **Componenti UI personalizzati**: Utilizzare sempre i componenti Filament nativi
4. **Mancanza della direttiva `@volt`**: Necessaria per i componenti Volt
5. **Rotte in `routes/web.php`**: Utilizzare Folio o attributi PHP 8 per le rotte
6. **Mancata rigenerazione della sessione**: Importante per la sicurezza

## Risorse Utili

- [Documentazione ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
- [Componenti Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)


---

## Fonte: `docs/auth-pages-implementation-2.md`

---
title: "Implementazione Corretta delle Pagine Auth"
type: concept
tags: [auth, pages, implementation]
created: 2026-07-14
updated: 2026-07-14
qmd: "auth-pages-implementation-2 implementazione corretta delle pagine auth"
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

# Implementazione Corretta delle Pagine Auth 

## Collegamenti correlati
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-user-5f86453620)
- [Volt Errors](domain-13.md#volt-errors-2662fdc495)
- [Volt Folio Logout](./volt-folio-logout-2.md)
- [Volt Logout Action](domain-13.md#volt-logout-action-deec598202)
- [Documentazione centrale](../../../../docs/README.md)
- [Collegamenti documentazione](../../../docs/collegamenti-documentazione.md)
- [README modulo User](domain-01.md)
- [Convenzioni Path](domain-10.md#path-conventions-d8d1cf82c2)
- [Volt Errors](domain-13.md#volt-errors-2662fdc495)
- [Volt Folio Logout](domain-10.md#volt-folio-logout-6a210aaedb)
- [Volt Logout Action](domain-13.md#volt-logout-action-deec598202)

## Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di SaluteOra, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

## Introduzione

Questo documento descrive l'implementazione corretta delle pagine di autenticazione nel tema One di healthcare_app, utilizzando Laravel Folio, Livewire Volt e seguendo le convenzioni del progetto.

## Struttura delle Directory

```
laravel/Themes/One/resources/views/pages/auth/
├── login.blade.php      # Pagina di login
├── register.blade.php   # Pagina di registrazione
├── logout.blade.php     # Pagina di logout
├── [type]/              # Registrazione per tipo utente
│   └── register.blade.php
├── password/            # Gestione password
│   ├── [token].blade.php  # Reset password
│   ├── confirm.blade.php  # Conferma password
│   └── reset.blade.php    # Richiesta reset
├── thank-you.blade.php  # Conferma registrazione
└── verify.blade.php     # Verifica email
```

## Approcci di Implementazione

, ci sono tre approcci principali per implementare le pagine di autenticazione:

1. **Folio con Volt (Raccomandato)**: Utilizza Laravel Folio per il routing e Volt per la logica del componente.
2. **Volt Action dedicata**: Utilizza attributi PHP 8 per definire rotte specifiche.
3. **Folio con PHP puro**: Utilizza Laravel Folio senza Volt per pagine semplici come il logout.

## Implementazione delle Pagine Auth

### 1. Login (login.blade.php)

```blade
@volt('auth.login')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'email' => '',
        'password' => '',
        'remember' => false,
    ]);

    rules([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $login = function() {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            
            // Reindirizza alla home page localizzata
            return redirect()->to('/' . app()->getLocale());
        }

        $this->addError('email', __('Le credenziali fornite non sono corrette.'));
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Accedi') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Accedi al tuo account') }}
                </h2>
            </div>

            <form wire:submit="login" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" wire:model="remember" type="checkbox"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                {{ __('Ricordami') }}
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="{{ url(app()->getLocale() . '/auth/password/reset') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Password dimenticata?') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div>
                    <x-filament::button 
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Accedi') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Non hai un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Registrati') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 2. Registrazione (register.blade.php)

```blade
@volt('auth.register')
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Auth\Events\Registered;
    use Modules\User\Models\User;
    use function Livewire\Volt\{state, rules, mount};

    state([
        'name' => '',
        'email' => '',
        'password' => '',
        'password_confirmation' => '',
        'terms' => false,
    ]);

    rules([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'terms' => ['accepted'],
    ]);

    $register = function() {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Reindirizza alla pagina di conferma localizzata
        return redirect()->to('/' . app()->getLocale() . '/auth/thank-you');
    };
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Registrazione') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Crea il tuo account') }}
                </h2>
            </div>

            <form wire:submit="register" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            {{ __('Nome completo') }}
                        </label>
                        <div class="mt-1">
                            <input id="name" wire:model="name" type="text" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            {{ __('Email') }}
                        </label>
                        <div class="mt-1">
                            <input id="email" wire:model="email" type="email" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            {{ __('Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password" wire:model="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            {{ __('Conferma Password') }}
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" wire:model="password_confirmation" type="password" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="terms" wire:model="terms" type="checkbox" required
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-sm text-gray-900">
                            {{ __('Accetto i termini e le condizioni') }}
                        </label>
                        @error('terms') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <x-filament::button 
                        type="submit"
                        size="lg"
                        color="primary"
                        class="w-full justify-center">
                        {{ __('Registrati') }}
                    </x-filament::button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    {{ __('Hai già un account?') }}
                    <a href="{{ url(app()->getLocale() . '/auth/login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('Accedi') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

### 3. Logout (logout.blade.php)

#### Approccio 1: Folio con PHP puro (Raccomandato per logout)

```php
<?php
declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use function Laravel\Folio\{middleware, name};

middleware(['auth']);
name('logout');

if(Auth::check()) {
    // Esegui il logout
    Auth::logout();

    // Invalida e rigenera la sessione per prevenire session fixation
    request()->session()->invalidate();
    request()->session()->regenerateToken();
}

// Reindirizza l'utente alla home page localizzata
$locale = app()->getLocale();
return redirect()->to('/' . $locale);
?>
```

#### Approccio 2: Volt Action dedicata

Creare un file `Modules/User/app/Http/Volt/LogoutAction.php`:

```php
<?php

declare(strict_types=1);

namespace Modules\User\Http\Volt;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Volt\Routing\Attribute\Post;

#[Post('/logout', name: 'logout', middleware: ['web', 'auth'])]
final class LogoutAction
{
    public function __invoke(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        // Reindirizza alla home page localizzata
        $locale = app()->getLocale();
        return redirect()->to('/' . $locale);
    }
}
```

Quindi nel form:

```blade
<form action="{{ route('logout') }}" method="post">
    @csrf
    <x-filament::button type="submit" color="danger">
        {{ __('Logout') }}
    </x-filament::button>
</form>
```

#### Approccio 3: Folio con Volt

```blade
@volt('auth.logout')
    use Illuminate\Support\Facades\Auth;
    use function Livewire\Volt\{mount};

    mount(function() {
        if(Auth::check()) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
        }
        
        // Reindirizza alla home page localizzata
        $this->redirect('/' . app()->getLocale());
    });
@endvolt

<x-layout>
    <x-slot:title>
        {{ __('Logout') }}
    </x-slot>

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div class="text-center">
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    {{ __('Logout in corso...') }}
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Verrai reindirizzato alla home page.') }}
                </p>
            </div>
        </div>
    </div>
</x-layout>
```

## Best Practices

### 1. Struttura dei Componenti Volt

- Iniziare sempre con la direttiva `@volt('namespace.componente')`
- Utilizzare le funzioni helper di Volt (`state`, `mount`, `rules`, ecc.)
- Separare chiaramente la logica PHP dalla vista
- Terminare con `@endvolt`

### 2. Localizzazione degli URL

Includere sempre il prefisso della lingua corrente nei link:

```php
url(app()->getLocale() . '/percorso')
```

### 3. Componenti UI Filament

Utilizzare sempre i componenti Blade nativi di Filament:

```blade
<x-filament::button 
    type="submit"
    size="lg"
    color="primary"
    class="w-full justify-center">
    {{ __('Accedi') }}
</x-filament::button>
```

### 4. Gestione delle Traduzioni

Utilizzare sempre la funzione `__()` per le stringhe visualizzate all'utente:

```blade
{{ __('Accedi al tuo account') }}
```

### 5. Sicurezza

- Validare sempre gli input utente
- Rigenerare la sessione dopo login/logout
- Utilizzare Hash per le password
- Implementare protezione CSRF

### 6. Folio vs. Volt vs. PHP puro

- **Pagine complesse con form**: Utilizzare Volt per gestire stato e validazione
- **Pagine semplici di reindirizzamento**: Utilizzare Folio con PHP puro
- **Azioni specifiche**: Utilizzare Volt Action con attributi PHP 8

## Errori Comuni da Evitare

1. **Namespace errati**: Non includere `App` nel namespace dei componenti Livewire
2. **URL non localizzati**: Includere sempre `app()->getLocale()` nei link
3. **Componenti UI personalizzati**: Utilizzare sempre i componenti Filament nativi
4. **Mancanza della direttiva `@volt`**: Necessaria per i componenti Volt
5. **Rotte in `routes/web.php`**: Utilizzare Folio o attributi PHP 8 per le rotte
6. **Mancata rigenerazione della sessione**: Importante per la sicurezza

## Risorse Utili

- [Documentazione ufficiale Volt](https://livewire.laravel.com/docs/volt)
- [Documentazione Laravel Folio](https://laravel.com/docs/10.x/folio)
- [Componenti Filament](https://filamentphp.com/docs/3.x/support/blade-components/overview)