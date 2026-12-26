<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Panel;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Panel;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use Modules\Xot\Filament\Pages\Auth\XotSetUpRequiredMultiFactorAuthentication;
use Spatie\QueueableAction\QueueableAction;

/**
 * Applica al pannello la modalita' MFA scelta dal dominio (`xra.php` → `XotData::$multi_factor_authentication`).
 *
 * `Disabled` non registra provider: Filament non crea le rotte di set-up e non chiede il codice al login.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 * @see Modules/Xot/docs/digests/stories-log.md
 */
final class ApplyMultiFactorAuthenticationToPanelAction
{
    use QueueableAction;

    public function execute(Panel $panel, MultiFactorAuthenticationModeEnum $mode): Panel
    {
        if (! $mode->isEnabled()) {
            return $panel;
        }

        return $panel->multiFactorAuthentication(
            [AppAuthentication::make()->recoverable()],
            // Il «continua» del set-up segna la sessione verificata dopo il codice di enrollment.
            setUpRequiredAction: XotSetUpRequiredMultiFactorAuthentication::class,
            isRequired: $mode->isRequired(),
        );
    }
}
