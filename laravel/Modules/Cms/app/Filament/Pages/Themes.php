<?php

declare(strict_types=1);

/**
 * @see https://github.com/3x1io/filament-themes/blob/main/src/Pages/Themes.php
 */

namespace Modules\Cms\Filament\Pages;

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\File;
use Modules\Cms\Datas\ThemeData;
use Modules\Tenant\Actions\Config\SaveTenantConfigAction;
use Modules\Xot\Filament\Pages\XotBasePage;
use Webmozart\Assert\Assert;

use function Safe\json_decode;

class Themes extends XotBasePage
{
    /** @var array<int, array<string, mixed>> */
    public array $themes = [];

    public function changePubTheme(string $name): void
    {
        $data = [];
        $data['pub_theme'] = $name;
        app(SaveTenantConfigAction::class)->execute('xra', $data);
        Notification::make()
            ->title(__('cms::themes_page.notifications.saved.title'))
            ->success()
            ->send();
    }

    /**
     * I temi installati in `Themes/`, letti dal loro `theme.json` (o dal solo nome della cartella).
     *
     * La chiave e' `themes` e non `data`: `XotBasePage` ha la proprieta' pubblica `$data` (stato
     * dei form) e Livewire la passa alla vista sopra i dati di `getViewData()`, quindi la pagina
     * riceveva un array vuoto e diceva «nessun tema trovato» (#114). Leggere la pagina non scrive
     * piu' un `theme.json` nelle cartelle dei temi che non lo hanno.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $directories = File::directories(base_path('Themes'));
        Assert::allString($directories);

        $this->themes = [];
        foreach ($directories as $key => $item) {
            $filename = $item.DIRECTORY_SEPARATOR.'theme.json';
            $info = File::exists($filename)
                ? ThemeData::from(json_decode(File::get($filename), true))
                : ThemeData::from(['name' => basename($item)]);

            $this->themes[] = [
                'id' => $key + 1,
                'path' => $item,
                'info' => $info->toArray(),
            ];
        }

        return ['themes' => $this->themes];
    }

    /*
     * protected static function shouldRegisterNavigation(): bool
     * {
     * return auth()->user()->can('page_Themes');
     * }
     *
     *
     * public function mount(): void
     * {
     * abort_unless(auth()->user()->can('page_Themes'), 403);
     * }
     */
}
