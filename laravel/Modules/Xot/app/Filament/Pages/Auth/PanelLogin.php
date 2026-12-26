<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages\Auth;

/**
 * Pagina di login usata da tutti i pannelli che estendono XotBasePanelProvider.
 * Il limite tentativi per IP + email è in XotBaseLogin.
 */
final class PanelLogin extends XotBaseLogin
{
    // ...
}
