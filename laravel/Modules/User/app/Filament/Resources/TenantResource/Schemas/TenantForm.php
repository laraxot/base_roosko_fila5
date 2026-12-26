<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\TenantResource\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Str;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class TenantForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'main' => Section::make()
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->unique(
                            table: 'tenants',
                            ignoreRecord: true,
                        )
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (callable $set, ?string $state): void {
                            if (is_string($state)) {
                                $set('slug', Str::slug($state));
                                $set('domain', Str::slug($state));
                            }
                        })
                        ->columnSpanFull(),
                    TextInput::make('slug')
                        ->required()
                        ->disabled(fn (string $context) => $context !== 'create')
                        ->unique(
                            table: 'tenants',
                            ignoreRecord: true,
                        ),
                    TextInput::make('domain')
                        ->required()
                        ->visible(fn (string $context) => $context === 'create')
                        ->unique(
                            table: 'domains',
                            ignoreRecord: true,
                        )
                        ->prefix('https://')
                        ->suffix('.'.request()->getHost()),
                    TextInput::make('email_address')
                        ->email()
                        ->placeholder('email@example.com'),
                    TextInput::make('phone')
                        ->tel(),
                    TextInput::make('mobile')
                        ->tel(),
                    TextInput::make('address'),
                    ColorPicker::make('primary_color'),
                    ColorPicker::make('secondary_color'),
                ])
                ->columns(2),
        ];
    }
}
