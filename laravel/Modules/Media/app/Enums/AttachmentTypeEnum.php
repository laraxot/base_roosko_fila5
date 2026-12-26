<?php

declare(strict_types=1);

namespace Modules\Media\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\Lang;
use Modules\Xot\Traits\EnumTrait;

enum AttachmentTypeEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case IMAGE = 'image';
    case VIDEO = 'video';
    case DOCUMENT = 'document';
    case MANUAL = 'manual';

    /**
     * @return array<string, string>
     */
    public static function getTypeNoteDescriptionsByValues(): array
    {
        /** @var array<string, string> $descriptions */
        $descriptions = [];

        foreach (self::cases() as $case) {
            $note = $case->getTypeNote();
            if ($note !== null) {
                $descriptions[$case->value] = $note;
            }
        }

        return $descriptions;
    }

    /* Method Modules\Media\Enums\AttachmentTypeEnum::operationCases() never returns null so it can be removed from the return type
     * public static function operationCases(): ?array
     * {
     * $originalCases = self::cases();
     * array_pop($originalCases);
     *
     * return $originalCases;
     * }
     */

    public function getTypeNote(): ?string
    {
        $translationKey = sprintf('media::attachments.type_notes.%s', $this->value);
        if (Lang::has($translationKey)) {
            return Lang::string($translationKey);
        }

        return null;
    }
}
