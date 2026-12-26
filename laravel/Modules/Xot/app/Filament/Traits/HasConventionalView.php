<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Traits;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

use function Safe\class_parents;

/**
 * View di una pagina per convenzione, unico punto di calcolo per le basi Xot delle Resource.
 *
 * `{modulo}::filament.pages.{classe-kebab}`, risalendo la gerarchia: la prima classe (fuori da Xot) che ha la sua
 * view vince, cosi' una base astratta condivisa serve tutte le sottoclassi e una sottoclasse la sostituisce creando
 * il file nel suo modulo. Se nessuna view convenzionale esiste: la `$view` dichiarata (legacy, da migrare) o il
 * default di Filament.
 *
 * @see Modules/Xot/docs/adr/0050-view-per-convenzione-mai-dichiarata.md
 */
trait HasConventionalView
{
    public function getView(): string
    {
        $views = [];
        foreach ([static::class, ...class_parents($this)] as $class) {
            if (is_string($class) && str_starts_with($class, 'Modules\\') && ! str_starts_with($class, 'Modules\\Xot\\')) {
                $views[] = self::conventionalView($class);
            }
        }

        return Arr::first($views, static fn (string $view): bool => view()->exists($view)) ?? $this->view;
    }

    /**
     * ...
     */
    public static function conventionalView(string $class): string
    {
        return Str::of($class)->after('Modules\\')->before('\\Filament\\')->lower()
            ->append('::filament.pages.', Str::of($class)->afterLast('\\')->kebab()->toString())
            ->toString();
    }
}
