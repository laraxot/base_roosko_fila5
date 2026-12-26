<?php

declare(strict_types=1);

namespace Modules\Notify\Models\Policies;

use Modules\Notify\Models\NotificationLog;
use Modules\Xot\Contracts\UserContract;

/**
 * Log di notifica: nessuna abilita' fuori da super-admin e
 * `notify::admin` (passano dal `before()` della base),
 * laraxot/module_quaeris_fila5#104, #163.
 *
 * La query della risorsa era gia' ristretta al gestore di chi guarda
 * (quarto giro #163), ma senza policy l'operatore del pannello poteva
 * creare, modificare, cancellare ed esportare i log del proprio gestore:
 * un registro che chi lo legge puo' riscrivere non prova niente.
 */
class NotificationLogPolicy extends NotifyBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, NotificationLog $_record): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, NotificationLog $_record): bool
    {
        return false;
    }

    public function delete(UserContract $_user, NotificationLog $_record): bool
    {
        return false;
    }

    public function restore(UserContract $_user, NotificationLog $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, NotificationLog $_record): bool
    {
        return false;
    }
}
