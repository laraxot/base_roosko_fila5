<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Module;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Spatie\QueueableAction\QueueableAction;

/**
 * Nome e descrizione di un modulo come li legge una persona, nella lingua corrente.
 *
 * Convenzione: ogni modulo che compare nel pannello principale traduce sé stesso in
 * `lang/{lingua}/module.php`, con le chiavi `name` (il nome del lavoro: «Magazzino», non «Warehouse»)
 * e `description` (una riga su cosa ci si fa). Senza traduzione si ripiega su `name` e `description`
 * della configurazione del modulo (`config/config.php`), poi sul nome tecnico.
 * Facoltativa `panels.<tipo>` (es. `panels.customer` => «Area clienti»): il nome dell'area sul login del pannello
 * `<modulo>::<tipo>` (vedi XotBaseLogin::getSubheading()).
 *
 * @see ../../../docs/filament/main-panel-hub.md
 */
class GetModuleLabelAction
{
    use QueueableAction;

    public const string NAME = 'name';

    public const string DESCRIPTION = 'description';

    /**
     * @param  self::NAME|self::DESCRIPTION  $key
     */
    public function execute(string $module, string $key = self::NAME): string
    {
        $translated = $this->translation($module, $key);
        if ($translated !== null) {
            return $translated;
        }

        $configured = Config::get(Str::lower($module).'.'.$key);
        if (\is_string($configured) && $configured !== '') {
            return $configured;
        }

        return $key === self::NAME ? $module : '';
    }

    /**
     * La riga `<modulo>::module.<chiave>` nella lingua corrente, o null se il modulo non la traduce.
     * Per le chiavi senza ripiego, es. `panels.<tipo>`: il nome dell'area mostrato sul login del pannello.
     */
    public function translation(string $module, string $key): ?string
    {
        $translationKey = Str::lower($module).'::module.'.$key;
        $translated = __($translationKey);

        return \is_string($translated) && $translated !== '' && $translated !== $translationKey ? $translated : null;
    }
}
