<?php

declare(strict_types=1);

namespace Modules\Media\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Tipo di documento di dominio conservato in Media: foto di
 * cantiere, schizzo quotato, documento, firma, scontrino, rapportino.
 * Documents e Signatures stanno dentro Media, mai moduli top-level.
 * Label/color/icon/description nelle traduzioni
 * document_kind_enum.php (it/en/es), mai hardcoded.
 *
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso
 * dell'autore, adattato ai confini Laraxot.
 */
enum DocumentKindEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case Photo = 'photo';
    case Sketch = 'sketch';
    case Document = 'document';
    case Signature = 'signature';
    case Receipt = 'receipt';
    case Report = 'report';
    case Other = 'other';
}
