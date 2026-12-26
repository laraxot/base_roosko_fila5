<?php

declare(strict_types=1);

namespace Modules\User\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Stringable;
use Modules\Xot\Traits\EnumTrait;

/**
 * Quale porzione di un nome completo ("Mario Rossi", "mario.rossi@...") estrarre.
 *
 * Il valore backed coincide con il metodo Stringable usato storicamente
 * (`before`/`after`), ma l'enum rende lo stato non valido irrappresentabile:
 * niente chiamate dinamiche `->$metodo()` ne' validazioni a runtime.
 */
enum NameSearchEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    /** Parte che precede il separatore (nome). */
    case Name = 'before';

    /** Parte che segue il separatore (cognome). */
    case Surname = 'after';

    public function applyTo(Stringable $value, string $separator): Stringable
    {
        return match ($this) {
            self::Name => $value->before($separator),
            self::Surname => $value->after($separator),
        };
    }
}
