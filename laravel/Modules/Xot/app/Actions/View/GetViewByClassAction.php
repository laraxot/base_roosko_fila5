<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\View;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\GetViewByClass;
use Modules\Xot\Filament\Widgets\XotBaseWidget;
use Spatie\QueueableAction\QueueableAction;

use function Safe\class_parents;

/**
 * Classe per la conversione di nomi di classi in nomi di viste.
 */
class GetViewByClassAction
{
    use QueueableAction;

    /**
     * Converte un nome di classe in un nome di vista.
     * Esempio: "Modules\UI\Filament\Widgets\GroupWidget" => "ui::filament.widgets.group".
     *
     * @param  string  $class  Il nome della classe da convertire
     * @param  string  $suffix  Suffisso opzionale da aggiungere al nome della vista
     * @return view-string
     *
     * @throws \Exception Se la vista non esiste
     */
    public function execute(string $class, string $suffix = ''): string
    {
        $module = Str::of($class)->betweenFirst('Modules\\', '\\')->toString();
        $module_low = Str::of($module)->lower()->toString();
        $after = explode('\\', Str::of($class)->after('Modules\\'.$module.'\\')->toString());

        $mapped = Arr::map($after, function (string $value, int $key) use ($after) {
            if ($key > 0 && isset($after[$key - 1])) {
                $prevValue = $after[$key - 1];
                $prevValueStr = SafeStringCastAction::cast($prevValue);

                $value = $this->checkPrev($value, $prevValueStr);
            }
            if ($key > 0 && isset($after[$key - 2])) {
                $prevValue = $after[$key - 2];
                $prevValueStr = SafeStringCastAction::cast($prevValue);

                $value = $this->checkPrev($value, $prevValueStr);
            }

            return Str::of($value)->kebab()->slug()->toString();
        });

        $implode = Arr::join(array_values($mapped), '.');
        // Ripiego: il nome con il suffisso. `GeoMapWidget` ha `geo-map-widget.blade.php`, ma checkPrev toglie `Widget` e
        // cerca `geo-map`: senza questo candidato la classe cadeva sulla vista generica (10 widget, 2026-12-10).
        // Viene dopo, quindi non scavalca mai un nome senza suffisso che esiste.
        $withSuffix = Str::contains($implode, '.') ? Str::beforeLast($implode, '.').'.' : '';
        $withSuffix .= Str::of(class_basename($class))->kebab()->slug()->toString();
        $views = array_values(array_unique([
            'pub_theme::'.$implode.$suffix,
            $module_low.'::'.$implode.$suffix,
            'pub_theme::'.$withSuffix.$suffix,
            $module_low.'::'.$withSuffix.$suffix,
        ]));
        $view = Arr::first($views, view()->exists(...));
        if ($view === null) {
            throw new \Exception('View not found: '.implode(', ', $views));
        }

        if (view()->exists($view)) {
            /* @var view-string $view */
            return $view;
        }
        throw new \Exception('View not found: '.$view);
    }

    /**
     * Come {@see execute()}, ma una classe senza vista propria usa quella del genitore piu' vicino che ce l'ha:
     * `BaseSettingPage` serve le sue 13 figlie, `RowWidget` i suoi widget, una base astratta di famiglia le sue pagine.
     *
     * Contano solo le classi `Modules\*` che non sono `XotBase*`: la vista di una base XotBase e' il ripiego
     * (`GENERIC_VIEW`, `xot::filament.widgets.base`), non una vista da ereditare.
     *
     * @return view-string
     *
     * @throws \Exception se nessuna classe della gerarchia ha una vista
     *
     * @see XotBasePage::getView()
     * @see XotBaseWidget
     * @see GetViewByClass
     */
    public function executeInHierarchy(string $class, string $suffix = ''): string
    {
        $firstError = null;
        // Safe\class_parents() e' tipizzata `array` senza tipo dei valori: la guardia is_string() e' la stessa di
        // XotBasePage::getView() e vale con ogni versione di thecodingmachine/safe.
        foreach ([$class, ...array_values(class_parents($class))] as $candidate) {
            if (! is_string($candidate)
                || ! str_starts_with($candidate, 'Modules\\')
                || str_starts_with(class_basename($candidate), 'XotBase')) {
                continue;
            }
            try {
                return $this->execute($candidate, $suffix);
            } catch (\Exception $e) {
                $firstError ??= $e;
            }
        }

        throw $firstError ?? new \Exception('View not found: '.$class);
    }

    public function checkPrev(string $value, string $prevValue): string
    {
        $singular = Str::of($prevValue)->singular()->toString();

        if (Str::endsWith($value, $singular)) {
            $value = Str::of($value)->beforeLast($singular)->toString();
        }

        return $value;
    }
}
