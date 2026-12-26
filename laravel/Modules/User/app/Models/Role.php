<?php

declare(strict_types=1);
/**
 * ---.
 */

namespace Modules\User\Models;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\Traits\RoleRelationsTrait;
use Modules\Xot\Contracts\ProfileContract;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Traits\HasXotFactory;
use Modules\Xot\Models\Traits\RelationX;
use Modules\Xot\Traits\Updater;
use Spatie\Permission\Models\Role as SpatieRole;
use Webmozart\Assert\Assert;

/**
 * Modules\User\Models\Role.
 *
 * @property int $id
 * @property string $uuid
 * @property string|null $team_id
 * @property string $name
 * @property string $guard_name
 * @property string|null $display_name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $updated_by
 * @property string|null $created_by
 * @property EloquentCollection<int, Permission> $permissions
 * @property int|null $permissions_count
 * @property Team|null $team
 * @property EloquentCollection<int, Model&UserContract> $users
 * @property int|null $users_count
 * @property PermissionRole|null $pivot
 *
 * @method static Builder|Role newModelQuery()
 * @method static Builder|Role newQuery()
 * @method static Builder|Role permission($permissions)
 * @method static Builder|Role query()
 * @method static Builder|Role whereCreatedAt($value)
 * @method static Builder|Role whereGuardName($value)
 * @method static Builder|Role whereName($value)
 * @method static Builder|Role whereTeamId($value)
 * @method static Builder|Role whereUpdatedAt($value)
 * @method static Builder|Role whereId($value)
 * @method static Builder|Role whereCreatedBy($value)
 * @method static Builder|Role whereUpdatedBy($value)
 * @method static Builder|Role withoutPermission($permissions)
 * @method static Builder|Role whereDescription($value)
 * @method static Builder|Role whereDisplayName($value)
 * @method static static firstOrCreate(array<string, mixed> $attributes, array<string, mixed> $values = [])
 * @method static static updateOrCreate(array<string, mixed> $attributes, array<string, mixed> $values = [])
 *
 * @property ProfileContract|null $creator
 * @property ProfileContract|null $deleter
 * @property ProfileContract|null $updater
 *
 * @method static \Modules\User\Database\Factories\RoleFactory factory($count = null, $state = [])
 * @method static Builder<static>|Role whereUuid($value)
 *
 * @mixin \Eloquent
 */
class Role extends SpatieRole
{
    use HasXotFactory;
    use RelationX;
    use RoleRelationsTrait;
    use Updater;

    // use HasUuids;

    protected $connection = 'user';

    protected $keyType = 'int';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'description',
        'team_id',
        'created_by',
        'updated_by',
    ];

    /**
     * Ruolo che apre ogni porta: assegnarlo equivale a creare un super-admin.
     */
    public const string SUPER_ADMIN = 'super-admin';

    /**
     * Ruolo di chi ha spento il proprio super-admin: `toggleSuperAdmin()`
     * lo inverte di nuovo in `super-admin`, quindi assegnarlo equivale ad
     * assegnare `super-admin` (laraxot/module_quaeris_fila5#104).
     */
    public const string NEGATE_SUPER_ADMIN = 'negate-super-admin';

    /** I due nomi che valgono super-admin, acceso o spento. */
    public const array SUPER_ADMIN_NAMES = [self::SUPER_ADMIN, self::NEGATE_SUPER_ADMIN];

    /**
     * Si controlla qui e non in un listener: quello di spatie su `deleting` stacca utenti e
     * permessi prima di ogni listener registrato dal model.
     *
     * @param  array{touch?: bool|null}  $options
     */
    #[\Override]
    public function save(array $options = []): bool
    {
        $this->denyForeignSuperAdminChange(Auth::user());

        return parent::save($options);
    }

    #[\Override]
    public function delete(): ?bool
    {
        $this->denyForeignSuperAdminChange(Auth::user());

        return parent::delete();
    }

    public function getTable(): string
    {
        Assert::string($table = config('permission.table_names.roles'));

        return $table;
    }

    /**
     * Solo un super-admin ne crea un altro: `admin` e `user::admin` modificano gli utenti ma non si fanno super-admin.
     * Il resto della gerarchia (chi assegna quale ruolo) e' una decisione aperta: oggi e' l'unica regola.
     */
    public static function mayAssignSuperAdmin(?Authenticatable $actor): bool
    {
        return $actor instanceof UserContract && $actor->hasRole(self::SUPER_ADMIN);
    }

    /**
     * Chi puo' cambiare i ruoli di un utente dal pannello: chi amministra gli
     * utenti (`admin`, `user::admin`, vedi `BaseUserPolicy::ADMIN_ROLES`) e il
     * super-admin. Un admin di modulo o di gestore (`quaeris::admin`) no: senza
     * questa regola il form utente gli lasciava assegnare ruoli a se stesso,
     * super-admin compreso, aggirando `mayAssignSuperAdmin`
     * (laraxot/module_quaeris_fila5#104).
     */
    public static function mayManageRoles(?Authenticatable $actor): bool
    {
        return $actor instanceof UserContract
            && $actor->hasRole([self::SUPER_ADMIN, 'admin', 'user::admin']);
    }

    /** Human label of a role code; falls back to the code itself. */
    public static function displayName(string $name): string
    {
        $key = 'user::role.labels.'.str_replace('::', '__', $name);
        $label = trans($key);

        return $label === $key ? $name : $label;
    }

    /**
     * Rinominare un ruolo in `super-admin` vale quanto assegnarlo, e cancellare quello vero lo toglie
     * a tutti. Senza operatore (seeder, console, code) passa.
     *
     * @throws AuthorizationException
     */
    private function denyForeignSuperAdminChange(?Authenticatable $actor): void
    {
        if (! $actor instanceof UserContract || $actor->hasRole(self::SUPER_ADMIN_NAMES)) {
            return;
        }

        if (\in_array($this->getAttribute('name'), self::SUPER_ADMIN_NAMES, true)
            || \in_array($this->getOriginal('name'), self::SUPER_ADMIN_NAMES, true)) {
            throw new AuthorizationException;
        }
    }

    /**
     * Toglie dalla query i ruoli che `$actor` non puo' assegnare. Si applica alle opzioni e alla lettura del valore
     * ricevuto: il form e' controllato dal client, l'elenco filtrato da solo non basta.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public static function restrictAssignableBy(Builder $query, ?Authenticatable $actor): Builder
    {
        if (self::mayAssignSuperAdmin($actor)) {
            return $query;
        }

        // Anche `negate-super-admin`: chi lo riceve puo' invertirlo in
        // super-admin con toggleSuperAdmin(), quindi lasciarlo assegnabile
        // aggirava mayAssignSuperAdmin da form utente e AttachRole (#104).
        return $query->whereNotIn($query->qualifyColumn('name'), self::SUPER_ADMIN_NAMES);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'id' => 'int',
            'name' => 'string',
            'guard_name' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    use RoleRelationsTrait;
}
