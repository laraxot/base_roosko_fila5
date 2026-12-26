<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Auth\MultiFactor\Pages\SetUpRequiredMultiFactorAuthentication;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

/**
 * Pagina di enrollment obbligatorio: uguale a quella di Filament, ma il «continua» segna la
 * sessione come verificata. Il pulsante compare solo a fattore attivo, e il fattore si attiva
 * solo dopo che il codice di enrollment e' stato verificato: il segno arriva quindi dopo una
 * prova, non al login con la sola password (art. 6/8.1 Norme Tecniche,
 * laraxot/module_quaeris_fila5#84/#191, ADR Xot 0049).
 */
class XotSetUpRequiredMultiFactorAuthentication extends SetUpRequiredMultiFactorAuthentication
{
    public function getContinueAction(): Action
    {
        return parent::getContinueAction()
            ->action(static function (): mixed {
                $user = Filament::auth()->user();
                if ($user instanceof Authenticatable) {
                    EnsureMultiFactorChallengePassedMiddleware::markSessionAsVerified($user);
                }

                return redirect()->intended(Filament::getUrl());
            });
    }
}
