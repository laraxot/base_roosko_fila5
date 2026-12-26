<?php

declare(strict_types=1);

namespace Modules\Cms\Models\Policies;

use Modules\Cms\Models\Attachment;
use Modules\Xot\Contracts\UserContract;

/**
 * Allegati CMS: nessuna abilita' fuori da super-admin e `cms::admin`
 * (passano dal `before()` della base), laraxot/module_quaeris_fila5#104.
 *
 * Era l'unica risorsa del modulo senza policy: consentiva tutto
 * all'operatore del pannello, mentre Page/Menu/Section chiedono i loro
 * permessi. I deny sono espliciti.
 */
class AttachmentPolicy extends CmsBasePolicy
{
    public function viewAny(UserContract $_user): bool
    {
        return false;
    }

    public function view(UserContract $_user, Attachment $_record): bool
    {
        return false;
    }

    public function create(UserContract $_user): bool
    {
        return false;
    }

    public function update(UserContract $_user, Attachment $_record): bool
    {
        return false;
    }

    public function delete(UserContract $_user, Attachment $_record): bool
    {
        return false;
    }

    public function restore(UserContract $_user, Attachment $_record): bool
    {
        return false;
    }

    public function forceDelete(UserContract $_user, Attachment $_record): bool
    {
        return false;
    }
}
