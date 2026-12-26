<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Forms\Components;

use BladeUI\Icons\Factory;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Arr;
use Modules\UI\Actions\Icon\GetAllIconsAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Forms\Components\XotBaseTextInput;
use Webmozart\Assert\Assert;

class IconPicker extends XotBaseTextInput
{
    protected function setUp(): void
    {
        parent::setUp();

        $icons = app(GetAllIconsAction::class)->execute();

        $packs = array_keys($icons);
        /** @var list<int|string> $packsKeys */
        $packsKeys = $packs;
        $packsCombined = array_combine($packsKeys, $packsKeys);
        /** @var array<string, string> $packs */
        $packs = $packsCombined ?: [];

        $this->suffixAction(
            Action::make('icon')
                // Il valore puo' essere un'emoji o un nome di icona inesistente (es. categorie con ⚽): mostrarlo come
                // icona SVG mandava la pagina in 500 ("Svg by name ... not found"). Si usa solo se l'icona esiste.
                ->icon(static fn (?string $state): string => self::existingIcon($state))
                ->schema([
                    Select::make('pack')
                        ->options(static function () use ($packs): array {
                            return $packs;
                        })
                        ->live(),
                    RadioIcon::make('newstate')
                        ->options(function (Get $get) use ($icons): array {
                            $pack = $get('pack');
                            if (! \is_string($pack)) {
                                return [];
                            }
                            $key = $pack.'.icons';
                            $optsRaw = Arr::get($icons, $key, []);
                            Assert::isArray(
                                $optsRaw,
                                '['.__LINE__.']['.class_basename($this).']',
                            );
                            /** @var array<int|string, mixed> $optsRaw */
                            $optsValues = array_map(
                                SafeStringCastAction::cast(...),
                                array_values($optsRaw),
                            );
                            /** @var array<int|string> $optsKeys */
                            $optsKeys = array_map(
                                static fn (int|string $k): string => SafeStringCastAction::cast($k),
                                array_keys($optsRaw),
                            );
                            $optsCombined = array_combine($optsKeys, $optsValues);

                            return $optsCombined ? $optsCombined : [];
                        })
                        ->inline()
                        ->inlineLabel(false),
                ])
                ->action(static function (array $data, Set $set): void {
                    $set('icon', $data['newstate']);
                }),
        );
    }

    public static function existingIcon(?string $state): string
    {
        $fallback = 'heroicon-o-photo';
        if (! \is_string($state) || $state === '' || \Safe\preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)+$/', $state) !== 1) {
            return $fallback;
        }
        try {
            app(Factory::class)->svg($state);

            return $state;
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
