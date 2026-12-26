<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Modules\Xot\Actions\Auth\IsPrivilegedAccountAction as CanonicalIsPrivilegedAccountAction;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Account privilegiato ai fini della MFA (#331): delega alla regola
 * canonica in Xot (onda ZL), cosi' login API, password grant e
 * middleware dei pannelli non divergono.
 *
 * @see docs/sicurezza/mfa-account-privilegiati-331.md
 */
final class IsPrivilegedAccountAction
{
    use QueueableAction;

    /** @var list<string> */
    public const array PRIVILEGED_ROLES = CanonicalIsPrivilegedAccountAction::PRIVILEGED_ROLES;

    public function execute(UserContract $user): bool
    {
        return app(CanonicalIsPrivilegedAccountAction::class)->execute($user);
    }
}
