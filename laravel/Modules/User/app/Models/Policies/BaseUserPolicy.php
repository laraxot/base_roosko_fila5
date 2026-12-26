<?php

declare(strict_types=1);

namespace Modules\User\Models\Policies;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Modules\User\Models\BaseUser as Model;
use Modules\User\Models\Role;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Policies\XotBasePolicy;

/**
 * Autorizzazione sugli utenti (DCP-285, D-06).
 *
 * `super-admin` passa da `XotBasePolicy::before()`. Gli altri ruoli che amministrano gli utenti sono `admin` e `user::admin`
 * (il ruolo che apre il pannello del modulo User, vedi `BaseUser::canAccessPanel`). Chiunque altro vede e aggiorna solo se stesso.
 * Nessuno cancella se stesso, nemmeno il super-admin: la regola sta in `before()`, che per il super-admin altrimenti direbbe sempre si'.
 */
class BaseUserPolicy extends XotBasePolicy
{
    /**
     * Ruoli User che amministrano gli utenti, oltre a `super-admin`.
     *
     * @var list<string>
     */
    public const array ADMIN_ROLES = ['admin', 'user::admin'];

    /**
     * Abilita' che non si esercitano mai sul proprio utente.
     *
     * @var list<string>
     */
    private const array NEVER_ON_SELF = ['delete', 'forceDelete', 'resetTwoFactor'];

    public function before(UserContract $user, string $ability, mixed ...$arguments): ?bool
    {
        $target = $arguments[0] ?? null;
        if ($target instanceof Model && \in_array($ability, self::NEVER_ON_SELF, true) && $this->isSelf($user, $target)) {
            return false;
        }

        // Solo il super-admin passa a priori. Il bypass generico di XotBasePolicy per il ruolo `{modulo}::admin`
        // qui non vale: `user::admin` e' un amministratore come `admin` (ADMIN_ROLES) e le regole sotto
        // gli vietano di toccare un super-admin, di ripristinare o eliminare definitivamente.
        return $user->hasRole('super-admin') ? true : null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(UserContract $user): bool
    {
        return $this->isUserAdmin($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $user, Model $model): bool
    {
        return $this->isSelf($user, $model) || ($this->isUserAdmin($user) && $this->inSameTenantScope($user, $model));
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserContract $user): bool
    {
        return $this->isUserAdmin($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserContract $user, Model $model): bool
    {
        $isAdminOfTarget = $this->isUserAdmin($user) && $this->inSameTenantScope($user, $model);

        // Chi ha spento il proprio super-admin continua a modificare il proprio profilo.
        if ($this->isSelf($user, $model)) {
            return ! $model->hasRole(Role::SUPER_ADMIN);
        }

        return $isAdminOfTarget && ! $this->isSuperAdmin($model);
    }

    /**
     * Recovery MFA di un altro utente (telefono e codici persi): solo un amministratore
     * utenti, nello stesso ambito gestore, mai su se stessi e mai su un super-admin
     * (il super-admin lo resetta un altro super-admin, via `before()`, o la console).
     * `update` non basta: vale anche per se stessi, e un auto-reset senza codice
     * trasformerebbe una sessione rubata in un enrollment dell'attaccante
     * (art. 6/8.1 Norme Tecniche, laraxot/module_quaeris_fila5#84/#191). Chi ha ancora
     * il fattore lo disattiva dal profilo con password e codice.
     */
    public function resetTwoFactor(UserContract $user, Model $model): bool
    {
        return $this->isUserAdmin($user)
            && $this->inSameTenantScope($user, $model)
            && ! $this->isSelf($user, $model)
            && ! $this->isSuperAdmin($model);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserContract $user, Model $model): bool
    {
        return $this->isUserAdmin($user)
            && $this->inSameTenantScope($user, $model)
            && ! $this->isSelf($user, $model)
            && ! $this->isSuperAdmin($model);
    }

    /**
     * Self-service account deletion from the front office (GDPR art. 17): only the own account.
     * `delete` stays the back-office ability (an admin removes other users, never themselves).
     */
    public function deleteOwnAccount(UserContract $user, Model $model): bool
    {
        return $this->isSelf($user, $model);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(UserContract $user, Model $model): bool
    {
        return $user->hasRole('super-admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(UserContract $user, Model $model): bool
    {
        return $user->hasRole('super-admin') && ! $this->isSelf($user, $model);
    }

    /**
     * Cancellazione in blocco: ogni record passa comunque da {@see self::delete()}, qui decide solo chi vede l'azione.
     */
    public function deleteAny(UserContract $user): bool
    {
        return $this->isUserAdmin($user);
    }

    /**
     * Abilita' secondarie: Filament, senza il metodo sulla policy, le considera consentite. Solo il super-admin (via before()).
     */
    public function restoreAny(UserContract $user): bool
    {
        return false;
    }

    public function forceDeleteAny(UserContract $user): bool
    {
        return false;
    }

    /**
     * Replication is intentionally denied for every Eloquent model in this policy.
     * Keep the base-policy parameter broad so the override remains substitutable.
     */
    public function replicate(UserContract $user, EloquentModel $model): bool
    {
        return false;
    }

    public function reorder(UserContract $user): bool
    {
        return false;
    }

    protected function isUserAdmin(UserContract $user): bool
    {
        return $user->hasRole(self::ADMIN_ROLES);
    }

    /**
     * Un amministratore di modulo non modifica ne' cancella un super-admin, anche spento: altrimenti cambiandone la password lo diventa.
     */
    protected function isSuperAdmin(Model $model): bool
    {
        return $model->hasRole(Role::SUPER_ADMIN_NAMES);
    }

    /**
     * Un amministratore legato a uno o piu' gestori agisce solo sugli utenti dei propri (module_quaeris_fila5#110).
     *
     * Senza gestori (installazione non multi-tenant, amministratore di piattaforma) la regola resta quella di prima:
     * un `admin` agisce su tutti. Un utente senza gestore non e' "del proprio gestore" di nessuno, quindi un
     * amministratore legato a un gestore non lo tocca.
     */
    protected function inSameTenantScope(UserContract $actor, Model $target): bool
    {
        $actorTenants = $this->tenantKeys($actor);

        return $actorTenants === [] || array_intersect($actorTenants, $this->tenantKeys($target)) !== [];
    }

    /**
     * Chiavi di tutti i gestori dell'utente, senza lo scope di tenancy del pannello: la policy deve dare la stessa
     * risposta in qualunque pannello, non solo in quello del gestore corrente.
     *
     * @return list<int|string>
     */
    protected function tenantKeys(UserContract $user): array
    {
        $relation = $user->tenants();
        $keys = [];
        foreach ($relation->withoutGlobalScopes()->pluck($relation->getRelated()->getQualifiedKeyName()) as $key) {
            if (\is_int($key) || \is_string($key)) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    protected function isSelf(UserContract $user, Model $model): bool
    {
        $id = SafeStringCastAction::cast($user->getAuthIdentifier());

        return $id !== '' && $id === SafeStringCastAction::cast($model->getAuthIdentifier());
    }
}
