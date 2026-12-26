<?php

declare(strict_types=1);

namespace Modules\User\Http\Livewire\Volt\Auth;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

/**
 * Avviso «verifica la tua email» (`verification.notice`), comune a tutti i temi. Il pulsante rimanda il link;
 * l'evento Verified lo emette solo il link stesso, non il reinvio.
 */
abstract class VerifyEmailComponent extends Component
{
    public bool $resent = false;

    public function resend(): ?RedirectResponse
    {
        $user = Auth::user();
        if (! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail()) {
            return redirect(url('/'.app()->getLocale()));
        }

        $user->sendEmailVerificationNotification();
        $this->resent = true;

        return null;
    }
}
