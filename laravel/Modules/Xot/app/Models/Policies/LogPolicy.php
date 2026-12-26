<?php

declare(strict_types=1);

namespace Modules\Xot\Models\Policies;

use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Models\Log;
use Nwidart\Modules\Facades\Module;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class LogPolicy extends XotBasePolicy
{
    /**
     * D67 #49: Gate chiama before() prima dei metodi qui sotto, e
     * quello di XotBasePolicy concede tutto a `xot::admin` (il ruolo
     * `{modulo}::admin` ricavato dal namespace): scavalcava la
     * decisione D12/D58 `super_admin_only` e perfino i delete=false
     * di questa policy. Sui log passa solo il super-admin nominativo;
     * per gli altri decide canRead(), senza scorciatoia di modulo.
     * D81 #49: il true al super-admin vale solo per la lettura; prima
     * rispondeva per ogni ability e Gate concedeva anche
     * create/update/delete, scavalcando la sola lettura qui sotto.
     * Le scritture sono negate a tutti, super-admin compreso.
     */
    #[\Override]
    public function before(UserContract $user, string $ability): ?bool
    {
        // D106 #49: esplicito per ogni abilita' non-read Filament
        // (massiva, replica, riordino, relazioni, export), non solo
        // le cinque di D81: sui log la sola lettura non dipende dal
        // metodo ereditato che decide sul null.
        // D122 #49: la regola e' la sola lettura, non l'elenco: ogni
        // abilita' diversa da view/viewAny (anche futura o custom:
        // export, download, print, import) e' negata esplicitamente
        // a chi bypasserebbe, senza cadere sul null.
        if (! in_array($ability, ['viewAny', 'view'], true)) {
            // Negato esplicito a chi bypasserebbe (super-admin); per
            // gli altri decide il metodo della policy, gia' false.
            return $user->hasRole('super-admin') ? false : null;
        }

        return $user->hasRole('super-admin') ? true : null;
    }

    /**
     * Determine whether the user can view any models.
     */
    #[\Override]
    public function viewAny(UserContract $user): bool
    {
        return $this->canRead($user, 'log.viewAny');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(UserContract $user, Log $_log): bool
    {
        return $this->canRead($user, 'log.view');
    }

    /**
     * D58 #49: questa risorsa e' la superficie duplicata della pagina
     * canonica Activity\Filament\Pages\LogViewer e non deve aggirarne
     * la decisione D12: dove Activity e' abilitata, di default legge
     * solo il super-admin (`activity.log_viewer.access =
     * super_admin_only`); il permesso basta solo nel modo esplicito
     * `super_admin_or_permission`. Senza Activity (host condiviso Xot)
     * resta la regola storica del permesso. Permesso non seminato =
     * negato senza errore, come AuthorizeLogAccessAction; il
     * super-admin entra anche senza permesso seminato.
     */
    private function canRead(UserContract $user, string $permission): bool
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }

        $activity = Module::find('Activity');
        if ($activity?->isEnabled() === true
            && class_exists('Modules\\Activity\\Filament\\Pages\\LogViewer')
            && config('activity.log_viewer.access') !== 'super_admin_or_permission') {
            return false;
        }

        try {
            return $user->hasPermissionTo($permission);
        } catch (PermissionDoesNotExist) {
            return false;
        }
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(UserContract $_user): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(UserContract $_user, Log $_log): bool
    {
        return false; // Sola lettura (ADR Xot 0073): un log non si crea, modifica o cancella dal pannello.
    }
}
