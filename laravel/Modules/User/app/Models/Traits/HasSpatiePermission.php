<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use Illuminate\Support\Facades\Log;
use Modules\User\Models\Permission;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;

trait HasSpatiePermission
{
    use HasRoles;

    /**
     * Controlla un permesso senza mai far saltare la richiesta con un 500.
     *
     * Il catalogo dei permessi e' un contratto dichiarato (`PermissionSeeder`, vigilato da
     * `Issue104PermissionCatalogDriftTest`), non un effetto collaterale dei controlli
     * (laraxot/module_quaeris_fila5#104). Per questo, di default, un permesso assente dal
     * catalogo **non viene creato**: l'accesso e' negato e l'assenza finisce nel log, cosi'
     * un refuso o un permesso non seminato si vede invece di diventare una riga nuova.
     *
     * Il comportamento storico (creare il permesso al primo controllo) resta disponibile solo
     * se acceso in modo esplicito: `config('permission.auto_create_missing')`, spento di default.
     * Negare un permesso che nessuno ha e' lo stesso esito che aveva la creazione, quindi
     * spegnerla non toglie ne' concede accesso a nessuno.
     */
    public function hasPermissionToOrCreate(
        string $permission,
        ?string $guardName = null,
    ): bool {
        $guardName ??= $this->getDefaultGuardName();

        if (config('permission.auto_create_missing', false) === true) {
            Permission::findOrCreate($permission, $guardName);
        }

        try {
            return $this->hasPermissionTo($permission, $guardName);
        } catch (PermissionDoesNotExist) {
            static $segnalati = [];

            $chiave = $guardName.'|'.$permission;
            if (! isset($segnalati[$chiave])) {
                $segnalati[$chiave] = true;
                Log::warning('Permesso non presente nel catalogo: accesso negato, il permesso non viene creato.', [
                    'permission' => $permission,
                    'guard' => $guardName,
                ]);
            }

            return false;
        }
    }
}
