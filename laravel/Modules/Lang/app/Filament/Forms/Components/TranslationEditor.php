<?php

declare(strict_types=1);
// app/Filament/Components/TranslationEditor.php

namespace Modules\Lang\Filament\Forms\Components;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Forms\Components\XotBaseField;

class TranslationEditor extends XotBaseField
{
    protected function setUp(): void
    {
        parent::setUp();

        // `mixed` per contratto: lo stato di un campo Filament puo' essere un array, null o altro; si normalizza subito.
        $this->afterStateHydrated(function (TranslationEditor $component, mixed $state): void {
            $component->state($state ?? []);
        });
    }

    public function getDefaultChildComponents(?string $key = null): array
    {
        $components = [];
        $state = $this->getState() ?? [];
        if (! is_array($state)) {
            return $components;
        }

        foreach ($state as $key => $value) {
            $keyStr = (string) $key;
            if (is_array($value)) {
                // default(), non state(): il componente figlio appena creato non ha ancora un
                // container, e state() lo richiede (Filament 5) -> ogni sotto-gruppo di
                // traduzioni mandava in errore l'editor.
                $components[] = Section::make($keyStr)->schema([
                    TranslationEditor::make($keyStr)->label('')->default($value),
                ]);

                continue;
            }

            $label = str_replace('_', ' ', $keyStr);
            $components[] = TextInput::make($keyStr)->label($label)->default(SafeStringCastAction::cast($value));
        }

        return $components;
    }
}
