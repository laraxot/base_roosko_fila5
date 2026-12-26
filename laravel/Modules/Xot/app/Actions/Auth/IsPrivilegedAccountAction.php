<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Auth;

use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Account privilegiato ai fini della MFA (quaeris-tv/base_quaeris_fila5#331,
 * Norme Tecniche artt. 6 e 8.1): gli stessi ruoli che aprono il pannello
 * `admin` — `super-admin`, `admin` e ogni `<modulo>::admin`.
 *
 * Regola canonica in Xot (onda ZL #331): la usano login API e password
 * grant (via delega in Modules\User) e il middleware dei pannelli, che
 * in modalita' `optional` deve riconoscere il privilegiato senza
 * fattore senza dipendere dal modulo User. Un solo posto, non copie.
 */
final class IsPrivilegedAccountAction
{
    use QueueableAction;

    /** @var list<string> */
    public const array PRIVILEGED_ROLES = ['super-admin', 'admin'];

    public function execute(UserContract $user): bool
    {
        if ($user->hasRole(self::PRIVILEGED_ROLES)) {
            return true;
        }

        return $user->roles()->where('name', 'like', '%::admin')->exists();
    }
}
