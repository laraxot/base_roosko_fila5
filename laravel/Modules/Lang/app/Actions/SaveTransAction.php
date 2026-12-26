<?php

declare(strict_types=1);

namespace Modules\Lang\Actions;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Xot\Actions\Arr\SaveArrayAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Scrive una chiave nel file di lingua del modulo: `execute()` per le chiavi mancanti (solo dove l'interruttore lo
 * permette), `persist()` per il salvataggio voluto dal pannello di traduzione.
 *
 * @see docs/wiki/topics/translation-files.md
 * @see docs/contracts/save-trans-action.md
 *
 * @contract docs/contracts/save-trans-action.md
 */
class SaveTransAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>|int|string|Htmlable|null  $data
     */
    public function execute(string $key, int|string|array|Htmlable|null $data): void
    {
        // Spento di default in ogni ambiente, locale compreso (#1284, VIV-NT): i file di lingua stanno
        // nel repository, e una visita non deve modificarli. Prima il default era `app()->isLocal()`:
        // ogni pagina aperta in locale scriveva le chiavi mancanti, riscriveva il file togliendo i
        // commenti e lasciava in `git status` voci come `actions.logout.label => 'logout'` (rimosse
        // da 171 file). Chi vuole raccogliere le chiavi mancanti lo chiede in modo esplicito con
        // `LANG_SAVE_MISSING_TRANSLATIONS=true` (laravel/config/lang.php) e rilegge il diff.
        // In produzione una riscrittura a meta' manda in 500 ogni pagina che carica il file (C-05).
        if (Config::get('lang.save_missing_translations', false) !== true) {
            return;
        }

        if ($this->wouldReplaceText($key)) {
            return;
        }

        $this->persist($key, $data);
    }

    /**
     * La chiave cade sotto un testo gia' tradotto? Con `actions.compare => 'Confronta'`
     * nel file, salvare `actions.compare.label` trasformava la traduzione in un array: la
     * pagina, che legge `actions.compare`, rispondeva 500 dalla visita dopo (#1279).
     * Una chiave mancante si aggiunge, un testo esistente non si sostituisce.
     */
    private function wouldReplaceText(string $key): bool
    {
        $filename = app(GetTransPathAction::class)->execute($key);
        if (! File::exists($filename)) {
            return false;
        }

        try {
            $node = File::getRequire($filename);
        } catch (\Throwable $e) {
            report($e);

            return true;
        }

        foreach (array_slice(explode('.', $key), 1) as $segment) {
            if (! is_array($node)) {
                return true;
            }
            if (! array_key_exists($segment, $node)) {
                return false;
            }
            $node = $node[$segment];
        }

        return false;
    }

    /**
     * Scrive davvero nel file di lingua, senza il filtro sulle chiavi mancanti.
     * Lo usa il pannello Lang quando il traduttore preme "Salva": li' la scrittura e'
     * voluta anche in produzione (prima il salvataggio era ignorato fuori da `local`).
     *
     * @param  array<string, mixed>|int|string|Htmlable|null  $data
     */
    public function persist(string $key, int|string|array|Htmlable|null $data): void
    {
        // Chiave senza nome file (`modulo::` o `modulo::.x`): GetTransPathAction darebbe `lang/it/.php`,
        // un file che nessun `trans()` legge. Segnalarlo e non scrivere (era successo in 14 moduli).
        if (Str::of($key)->after('::')->before('.')->toString() === '') {
            report(new \InvalidArgumentException('Chiave di lingua senza nome file: '.$key));

            return;
        }

        $cont = [];

        $filename = app(GetTransPathAction::class)->execute($key);

        if (! File::exists($filename)) {
            app(SaveArrayAction::class)->execute(
                data: $cont,
                filename: $filename,
            );
        }

        try {
            $cont = File::getRequire($filename);
        } catch (\Exception $e) {
            // File di lingua illeggibile: segnalarlo e non riscriverlo, altrimenti
            // il salvataggio sotto lo sostituirebbe con la sola chiave nuova.
            report($e);

            return;
        }

        if (! is_array($cont)) {
            $cont = [];
        }

        $piece = implode('.', array_slice(explode('.', $key), 1));
        if ($piece !== '') {
            Arr::set($cont, $piece, $data);
        } else {
            $cont = $data;
        }

        if (! is_array($cont)) {
            throw new \Exception('Error in SaveTransAction');
        }

        /** @var array<string, mixed> $saveData */
        $saveData = $cont;

        app(SaveArrayAction::class)->execute(
            data: $saveData,
            filename: $filename,
        );
    }
}
