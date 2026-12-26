<?php

declare(strict_types=1);

namespace Modules\Xot\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Traits\EnumTrait;

/**
 * Come un dominio usa l'autenticazione a due fattori nei pannelli Filament.
 *
 * Si sceglie in `config/local/<dominio>/xra.php`, chiave `multi_factor_authentication`, e arriva al pannello
 * tramite {@see XotData}.
 *
 * @see Modules/Xot/docs/adr/0047-mfa-mode-per-domain.md
 */
enum MultiFactorAuthenticationModeEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    /** Nessun provider: niente pagina di set-up, niente challenge al login. */
    case Disabled = 'disabled';

    /** Provider attivo, l'utente sceglie se configurarlo (serve una pagina profilo nel pannello). */
    case Optional = 'optional';

    /** Ogni utente deve configurarlo prima di usare il pannello. */
    case Required = 'required';

    public function isEnabled(): bool
    {
        return $this !== self::Disabled;
    }

    public function isRequired(): bool
    {
        return $this === self::Required;
    }
}
