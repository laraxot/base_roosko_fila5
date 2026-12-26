<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Clusters\Appearance\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Arr;
use Modules\Cms\Filament\Clusters\Appearance;
use Modules\Tenant\Actions\Config\GetTenantConfigValueAction;
use Modules\Tenant\Actions\Config\SaveTenantConfigAction;
use Modules\Xot\Filament\Pages\XotBasePage;
use Webmozart\Assert\Assert;

/**
 * Class Breadcrumb.
 *
 * @property Schema $form
 */
class Breadcrumb extends XotBasePage
{
    /**
     * Data for the form state.
     *
     * @var array<string, mixed>
     */
    public array $data = [];

    protected static ?string $cluster = Appearance::class;

    protected static ?int $navigationSort = 2;

    /**
     * Mount the page and initialize the form state.
     */
    public function mount(): void
    {
        $this->fillForms();
    }

    /**
     * Define the form schema.
     */
    public function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('class'),
                TextInput::make('style'),
            ])
            ->columns(2)
            ->statePath('data');
    }

    /**
     * Update the breadcrumb data.
     */
    public function updateData(): void
    {
        try {
            $data = $this->form->getState();

            // Persist via SaveTenantConfigAction (ex TenantService::saveConfig)
            $up = [
                'breadcrumb' => $data,
            ];
            app(SaveTenantConfigAction::class)->execute('appearance', $up);

            Notification::make()
                ->title(static::trans('messages.saved'))
                ->success()
                ->send();
        } catch (Halt $exception) {
            Notification::make()
                ->title(static::trans('messages.error'))
                ->danger()
                ->body($exception->getMessage())
                ->persistent()
                ->send();
        }
    }

    /**
     * Fill the form with initial data.
     */
    protected function fillForms(): void
    {
        $appearanceConfig = app(GetTenantConfigValueAction::class)->execute('appearance');
        Assert::isArray($appearanceConfig);

        /** @var array<string, mixed> */
        $breadcrumbData = Arr::get($appearanceConfig, 'breadcrumb', []);
        Assert::isArray($breadcrumbData);

        $this->form->fill($breadcrumbData);
    }

    /**
     * Get the actions for updating the form.
     *
     * @return array<Action>
     */
    protected function getUpdateFormActions(): array
    {
        return [
            Action::make('updateAction')->submit('updateData'),
        ];
    }
}
