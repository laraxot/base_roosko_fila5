<?php

declare(strict_types=1);

namespace Modules\Cms\Actions\Head;

use Spatie\QueueableAction\QueueableAction;

/**
 * Lingue in cui un oggetto (mercato, articolo...) e' davvero scritto: quelle con il campo tradotto non vuoto
 * (spatie/laravel-translatable). `null` se l'oggetto non e' traducibile: nessuna restrizione.
 *
 * Serve a <head> e sitemap: una pagina in una lingua non tradotta mostra il testo della lingua di riserva sotto
 * `lang="de"`; senza questo filtro finiva indicizzata e dichiarata come alternativa tedesca (contenuto duplicato).
 */
final class ResolveTranslatedLocalesAction
{
    use QueueableAction;

    /**
     * @return list<string>|null
     */
    public function execute(mixed $item, string $attribute = 'title'): ?array
    {
        if (! is_object($item) || ! method_exists($item, 'getTranslations')) {
            return null;
        }

        $translations = $item->getTranslations($attribute);
        if (! is_array($translations)) {
            return null;
        }

        $locales = [];
        foreach ($translations as $locale => $text) {
            if (is_string($text) && trim($text) !== '') {
                $locales[] = (string) $locale;
            }
        }

        return $locales;
    }
}
