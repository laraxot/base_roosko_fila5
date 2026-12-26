<?php

declare(strict_types=1);

namespace Modules\User\Models;

use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Modules\User\Actions\Activity\LogUserActivationChangeAction;
use Modules\User\Actions\Auth\IsPrivilegedAccountAction;
use Modules\User\Actions\Auth\LogAppAuthenticationActivationAction;
use Modules\User\Actions\Auth\LogAppAuthenticationLifecycleAction;
use Modules\User\Actions\Auth\RevokeUserAccessAction;
use Modules\User\Contracts\HasAuthentications;
use Modules\User\Contracts\HasTeamsContract;
use Modules\User\Contracts\UserNotificationsContract;
use Modules\User\Models\Traits\BaseUserMutators;
use Modules\User\Models\Traits\BaseUserRelations;
use Modules\User\Models\Traits\HasAuthenticationLogTrait;
use Modules\User\Models\Traits\HasDevices;
use Modules\User\Models\Traits\HasModules;
use Modules\User\Models\Traits\HasPasswordExpiry;
use Modules\User\Models\Traits\HasSocialite;
use Modules\User\Models\Traits\HasSpatiePermission;
use Modules\User\Models\Traits\HasTeams;
use Modules\Xot\Actions\Model\ModelHasColumnAction;
use Modules\Xot\Contracts\ProfileContract;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Models\Traits as XotTraits;
use Modules\Xot\Models\Traits\HasXotFactory;
use Parental\HasChildren;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Models\Permission;

use function Safe\json_decode;

/**
 * Base User Model.
 *
 * @property EloquentCollection<int, OauthClient> $clients
 * @property int|null $clients_count
 * @property Team|null $currentTeam
 * @property EloquentCollection<int, Device> $devices
 * @property int|null $devices_count
 * @property string|null $full_name
 * @property DatabaseNotificationCollection<int, DatabaseNotification> $notifications
 * @property int|null $notifications_count
 * @property EloquentCollection<int, Team> $ownedTeams
 * @property int|null $owned_teams_count
 * @property EloquentCollection<int, Permission> $permissions
 * @property int|null $permissions_count
 * @property ProfileContract|null $profile
 * @property EloquentCollection<int, Role> $roles
 * @property int|null $roles_count
 * @property EloquentCollection<int, Team> $membershipTeams
 * @property int|null $membership_teams_count
 * @property EloquentCollection<int, Tenant> $tenants
 * @property int|null $tenants_count
 * @property EloquentCollection<int, OauthToken> $tokens
 * @property int|null $tokens_count
 * @property string $last_name
 * @property string|null $facebook_id
 * @property EloquentCollection<int, SocialiteUser> $socialiteUsers
 * @property int|null $socialite_users_count
 * @property string|null $name
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $email
 * @property string|null $password
 * @property string|null $lang
 * @property string|null $current_team_id
 * @property bool|null $is_active
 * @property bool|null $is_otp
 * @property string|null $type
 * @property \DateTime|null $password_expires_at
 * @property \DateTime|null $otp_expires_at
 * @property \DateTime|null $email_verified_at
 * @property string|null $remember_token
 * @property \DateTime|null $created_at
 * @property \DateTime|null $updated_at
 * @property \DateTime|null $deleted_at
 * @property string|null $created_by
 * @property string|null $updated_by
 * @property string|null $deleted_by
 * @property string|null $profile_photo_path
 * @property Pivot|null $pivot
 *
 * @mixin \Eloquent
 */
abstract class BaseUser extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, HasAuthentications, HasMedia, HasName, HasTeamsContract, HasTenants, MustVerifyEmail, OAuthenticatable, UserContract, UserNotificationsContract
{
    use BaseUserMutators, BaseUserRelations, HasAuthenticationLogTrait, HasSpatiePermission, HasTeams, Notifiable {
        HasSpatiePermission::teams insteadof HasTeams;
        HasTeams::teams as membershipTeams;
        BaseUserRelations::notifications insteadof Notifiable;
        BaseUserRelations::unreadNotifications insteadof Notifiable;
        BaseUserRelations::clients insteadof HasApiTokens;
        BaseUserRelations::latestAuthentication as baseUserRelationsLatestAuthentication;
        HasAuthenticationLogTrait::latestAuthentication insteadof BaseUserRelations;
    }
    use HasApiTokens;
    use HasChildren;
    use HasDevices;
    use HasModules;
    use HasPasswordExpiry;
    use HasSocialite;
    use HasUuids;
    use HasXotFactory;
    use InteractsWithAppAuthentication;
    use InteractsWithAppAuthenticationRecovery;
    use InteractsWithMedia;
    use Traits\HasTenants;
    use XotTraits\RelationX;

    public $incrementing = false;

    protected $connection = 'user';

    protected $primaryKey = 'id';

    protected $keyType = 'string';

    protected string $childColumn = 'type';

    protected $fillable = [
        'id',
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'lang',
        'current_team_id',
        'is_active',
        'is_otp',
        'otp_expires_at',
        'password_expires_at',
        'email_verified_at',
        'type',
        'state',
    ];

    /** @var list<string> */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /** @var list<string> */
    protected $with = [];

    /** @var list<string> */
    protected $appends = [];

    /** @var array<string, class-string> */
    protected $childTypes = [];

    protected $attributes = [
        'is_active' => true,
    ];

    protected string $guard_name = 'web';

    public function __construct(array $attributes = [])
    {
        try {
            $this->fillable = array_values(array_merge(parent::getFillable(), $this->getFillable()));
            parent::__construct($attributes);
        } catch (\Throwable $e) {
            $this->fillable = array_values($this->getFillable());
            foreach ($attributes as $key => $value) {
                $this->setAttribute($key, $value);
            }
        }
    }

    public function getProviderName(): string
    {
        $provider = $this->getAttribute('provider');
        if (\is_string($provider) && $provider !== '') {
            return $provider;
        }

        $configured = config('auth.guards.api.provider', 'users');

        return \is_string($configured) ? $configured : 'users';
    }

    public function getFilamentName(): string
    {
        $name = $this->name ?? '';
        $firstName = $this->first_name ?? '';
        $lastName = $this->last_name ?? '';

        $fullName = trim(\sprintf('%s %s %s', $name, $firstName, $lastName));

        if (empty($fullName)) {
            $email = $this->email ?? '';

            return ! empty($email) ? $email : 'User';
        }

        return $fullName;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    public function assignModule(string $module): void
    {
        $role_name = $module.'::admin';
        $role = Role::firstOrCreate(['name' => $role_name]);
        $this->assignRole($role);
    }

    /**
     * Ogni cambio di `is_active` finisce nell'audit; la disattivazione revoca token e remember.
     * Rif: module_quaeris_fila5#110.
     */
    protected static function booted(): void
    {
        static::updated(static function (self $user): void {
            if (! $user->wasChanged('is_active')) {
                return;
            }

            $isActive = (bool) $user->getAttribute('is_active');
            app(LogUserActivationChangeAction::class)->execute($user, $isActive);

            if (! $isActive) {
                app(RevokeUserAccessAction::class)->execute($user);
            }
        });

        // Attivazione dell'MFA (REQ-NT-098, VIV-NT-A08-06): profilo Filament ed enrollment amministrativo
        // salvano entrambi il segreto da `saveAppAuthenticationSecret()`. Vuoto -> valorizzato = attivazione.
        static::updated(static function (self $user): void {
            if ($user->wasChanged('app_authentication_secret')
                && blank($user->getOriginal('app_authentication_secret'))
                && filled($user->getAppAuthenticationSecret())) {
                app(LogAppAuthenticationActivationAction::class)->execute($user);
            }
        });

        // Ciclo di vita MFA oltre l'attivazione (VIV-NT-A08-06): disattivazione,
        // rigenerazione e uso dei codici di recupero lasciano la stessa traccia
        // verificabile, da qualunque strada salvi segreto o codici.
        static::updated(static function (self $user): void {
            $lifecycle = app(LogAppAuthenticationLifecycleAction::class);
            $remaining = $user->getAppAuthenticationRecoveryCodes();
            $remainingCount = is_array($remaining) ? count($remaining) : null;

            if ($user->wasChanged('app_authentication_secret')
                && filled($user->getOriginal('app_authentication_secret'))
                && blank($user->getAppAuthenticationSecret())) {
                $lifecycle->execute($user, LogAppAuthenticationLifecycleAction::EVENT_DISABLED, $remainingCount);

                return;
            }

            if (! $user->wasChanged('app_authentication_recovery_codes')
                || blank($user->getAppAuthenticationSecret())) {
                return;
            }

            $original = $user->getOriginal('app_authentication_recovery_codes');
            $originalCount = is_array($original) ? count($original) : null;
            if ($originalCount === null && is_string($original) && $original !== '') {
                try {
                    $decoded = json_decode(Crypt::decryptString($original), true);
                    $originalCount = is_array($decoded) ? count($decoded) : null;
                } catch (\Throwable) {
                    // Conteggio originale illeggibile: resta null, evento rigenerazione.
                }
            }

            $event = $originalCount !== null && $remainingCount !== null && $remainingCount < $originalCount
                ? LogAppAuthenticationLifecycleAction::EVENT_RECOVERY_USED
                : LogAppAuthenticationLifecycleAction::EVENT_RECOVERY_REGENERATED;
            $lifecycle->execute($user, $event, $remainingCount);
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        $deletedAt = $this->getAttribute('deleted_at');
        if (is_string($deletedAt) || $deletedAt instanceof \DateTimeInterface) {
            return false;
        }

        // Utente disattivato: nessun pannello (module_quaeris_fila5#110).
        // null = attivo (default colonna). Confronti multipli per driver/cast.
        $isActive = $this->getAttribute('is_active');
        if ($isActive === false || $isActive === 0 || $isActive === '0') {
            return false;
        }

        // Scadenza credenziali: NON e' un rifiuto. Una password scaduta (o un OTP da
        // sostituire) obbliga al cambio: `PasswordExpiryMiddleware`, registrato su tutti i
        // pannelli da XotBasePanelProvider, porta l'utente alla pagina `PasswordExpired`.
        // Rifiutare qui chiudeva la porta senza nessuna pagina dove arrivare
        // (module_quaeris_fila5#119, REQ-01 della gara Viveracqua).

        // Panel `access`: richiede almeno un ruolo applicativo (niente open-door).
        if ($panel->getId() === 'access') {
            return $this->roles()->exists();
        }

        if ($panel->getId() !== 'admin') {
            $role = $panel->getId();

            if ($this->hasRole('super-admin')) {
                return true;
            }

            $module = Str::before($role, '::');

            // Supervisore e lettore del capitolato (decisione D14,
            // module_quaeris_fila5#104) aprono il pannello del loro modulo a
            // minimo privilegio: senza, i ruoli della matrice sarebbero
            // seminati ma nessuno potrebbe entrare per usarli. Le policy e la
            // matrice restano a decidere cosa vedono.
            return $this->hasRole(Str::contains($role, '::')
                ? [$role, $module.'::operator', $module.'::supervisor', $module.'::reader']
                : $role);
        }

        if ($this->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }

        return $this->isModuleAdmin();
    }

    public function isModuleAdmin(): bool
    {
        return $this->roles()->where('name', 'like', '%::admin')->exists();
    }

    public function detach(Model $model): void
    {
        $this->membershipTeams()->detach($model);
    }

    public function attach(Model $model): void
    {
        $this->membershipTeams()->attach($model);
    }

    public function treeLabel(): string
    {
        return (string) ($this->name ?? $this->email);
    }

    /**
     * @return EloquentCollection<int, Team>
     */
    public function treeSons(): EloquentCollection
    {
        return $this->membershipTeams ?? new EloquentCollection;
    }

    public static function findForPassport(string $username): ?self
    {
        $query = static::query()->where('email', $username);
        $model = $query->getModel();

        if (app(ModelHasColumnAction::class)->execute($model, 'deleted_at')) {
            $query->whereNull($model->qualifyColumn('deleted_at'));
        }

        // Un account disattivato non deve ricevere nuovi token; NULL resta compatibile con schemi legacy.
        if (app(ModelHasColumnAction::class)->execute($model, 'is_active')) {
            $isActive = $model->qualifyColumn('is_active');
            $query->where(static fn (Builder $active): Builder => $active->whereNull($isActive)->orWhere($isActive, true));
        }

        $user = $query->first();

        return $user instanceof static ? $user : null;
    }

    public function validateForPassportPasswordGrant(string $password): bool
    {
        // MFA vincolo (art. 6/8.1 Norme Tecniche, laraxot/module_quaeris_fila5#84):
        // il password grant e' un login con la sola password che emette un token
        // auth:api. Chi ha un fattore attivo, o sta in un dominio dove la MFA e'
        // richiesta e non l'ha ancora configurata, non lo supera: stessa regola
        // fail-closed del login API, finche' non esiste una challenge MFA via API.
        // Il grant resta acceso per gli altri domini/utenti: non serve spegnerlo
        // in blocco ne' verificare prima i client, il rifiuto e' per utente.
        // Account privilegiati (#331): con MFA attiva nel dominio, anche `optional`,
        // niente token con la sola password. Con `disabled` non c'e' dove arruolarsi.
        $mode = XotData::make()->multi_factor_authentication;
        if (filled($this->getAppAuthenticationSecret())
            || $mode->isRequired()
            || ($mode->isEnabled() && app(IsPrivilegedAccountAction::class)->execute($this))) {
            return false;
        }

        return Hash::check($password, (string) $this->password);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'roles.pivot.id' => 'string',
            'is_otp' => 'boolean',
            'otp_expires_at' => 'datetime',
            'password_expires_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
            'updated_by' => 'string',
            'created_by' => 'string',
            'deleted_by' => 'string',
        ];
    }
}
