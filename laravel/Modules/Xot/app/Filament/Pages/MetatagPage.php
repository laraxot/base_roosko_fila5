<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Modules\Tenant\Actions\Config\SaveTenantConfigAction;
use Modules\Xot\Datas\MetatagData;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;

/**
 * @property Schema $form
 */
class MetatagPage extends XotBasePage
{
    /**
     * Pagina di prova/sviluppo: solo in ambiente locale. In produzione non compare nel menu e l'indirizzo
     * risponde 403 (audit di rilascio 17/11/2026: la pagina andava in errore 500 o, per EnvPage, permetteva
     * di toccare il file .env dal pannello).
     */
    public static function canAccess(): bool
    {
        return app()->isLocal() && parent::canAccess();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return app()->isLocal() && parent::shouldRegisterNavigation();
    }

    use NavigationLabelTrait;

    public array $data = [];


    public function mount(): void
    {
        $config = config('metatag');
        if (! is_array($config)) {
            $config = [];
        }

        $state = [];
        foreach ($config as $key => $value) {
            if (! is_string($key)) {
                continue;
            }
            $state[$key] = $value;
        }

        $this->form->fill($state);
    }

    /**
     * Il form della pagina: senza `form()` Filament non usava `schema()` e i campi leggevano le
     * proprietà della pagina (`$title` è protetta → errore 500).
     */
    public function form(Schema $schema): Schema
    {
        return $this->schema($schema)->columns(2);
    }

    /**
     * @return array<string, Component|Field>
     */
    protected function getFormSchema(): array
    {
        $metatag = MetatagData::make();

        return [
            'title' => TextInput::make('title')->required(),
            'sitename' => TextInput::make('sitename'),
            'subtitle' => TextInput::make('subtitle'),
            'generator' => TextInput::make('generator'),
            'charset' => TextInput::make('charset'),
            'author' => TextInput::make('author'),
            'description' => TextInput::make('description'),
            'keywords' => TextInput::make('keywords'),
            'logo_header' => TextInput::make('logo_header'),
            'logo_header_dark' => TextInput::make('logo_header_dark'),
            'logo_height' => TextInput::make('logo_height'),
            'colors' => Repeater::make('colors')
                ->schema([
                    Select::make('key')
                        ->required()
                        ->options($metatag->getFilamentColors()),
                    Select::make('color')
                        ->options(array_combine(array_keys(Color::all()), array_keys(Color::all())))
                        ->live(),
                    ColorPicker::make('hex')
                        ->required(),
                ])
                ->columns(3),
        ];
    }

    public function save(): void
    {
        /** @var array<string, mixed> $data */
        $data = $this->form->getState();
        app(SaveTenantConfigAction::class)->execute('metatag', $data);

        Notification::make()
            ->success()
            ->title(__('xot::base_setting.messages.saved'))
            ->send();
    }

    /** @return list<Action> */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')->submit('save'),
        ];
    }
}
