<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Modules\Cms\Actions\ListInstalledThemesAction;
use Modules\Cms\Datas\CmsConfigData;
use Modules\Xot\Filament\Pages\BaseSettingPage;

/**
 * Impostazioni di Cms: tema del sito pubblico e registrazione del tema.
 *
 * Salva in `config/{tenant}/xra.php` (le chiavi vivono lì per compatibilità con XotData).
 *
 * @see CmsConfigData
 */
class SettingPage extends BaseSettingPage
{
    /**
     * Senza questa riga vale il difetto di `BaseSettingPage::getConfigName()`,
     * `Str::lower(static::getModuleName())` = `'cms'`, e la pagina scriveva in
     * `config/{tenant}/cms.php` — un file che **nessuno legge**: `XotData` e
     * `CmsConfigData::tenantConfigName()` puntano entrambi a `xra`. Misurato:
     * `config('xra.pub_theme')` = `'Zero'`, `config('cms.pub_theme')` = `null`.
     * Il cambio di tema dalla pagina non aveva quindi alcun effetto, e lo stesso
     * nome sbagliato valeva anche in lettura, quindi il form si ripresentava
     * sempre coi valori di difetto (#239).
     *
     * Il docblock di questa classe dichiarava `xra.php` da prima: era il codice a
     * non farlo.
     */
    public static function getConfigName(): string
    {
        return CmsConfigData::tenantConfigName();
    }

    /**
     * @return array<string, Select|Toggle>
     */
    protected function getFormSchema(): array
    {
        $themes = $this->getAvailableThemes();

        return [
            'pub_theme' => Select::make('pub_theme')
                ->options($themes)
                ->searchable()
                ->required(),

            'register_pub_theme' => Toggle::make('register_pub_theme'),

        ];
    }

    /**
     * Temi disponibili: le directory di `Themes/` che esistono fisicamente.
     *
     * @return array<string, string>
     */
    private function getAvailableThemes(): array
    {
        return app(ListInstalledThemesAction::class)->execute();
    }
}
