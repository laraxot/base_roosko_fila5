<?php

declare(strict_types=1);

namespace Modules\Cms\Actions\Head;

use Illuminate\Support\Str;
use Modules\Cms\Models\Page;
use Spatie\QueueableAction\QueueableAction;

/**
 * Descrizione di una pagina CMS, ricavata dal suo stesso testo: il primo `subtitle` (o `description`) dei blocchi
 * nella lingua richiesta, di solito quello dell'hero. Non si inventa nulla e non si ripiega su un'altra lingua:
 * senza testo adatto restituisce `null` e il chiamante usa la descrizione del sito.
 */
final class ResolvePageDescriptionAction
{
    use QueueableAction;

    /** Oltre ~160 caratteri i motori accorciano la descrizione da soli. */
    private const int LIMIT = 160;

    /** Sotto questa lunghezza il testo è un'etichetta, non una descrizione. */
    private const int MINIMUM = 20;

    /** In ordine: sottotitolo (dell'hero o del blocco), descrizione, primo testo in prosa. */
    /** @var list<string> */
    private const array KEYS = ['subtitle', 'hero_subtitle', 'description', 'text'];

    public function execute(Page $page, string $locale): ?string
    {
        return $this->fromRaw($page->getRawOriginal('content_blocks'), $locale);
    }

    public function fromRaw(mixed $rawBlocks, string $locale): ?string
    {
        $map = (new ResolveWrittenLocalesAction)->localeMap($rawBlocks);
        $blocks = $map !== null ? ($map[$locale] ?? null) : null;
        if (! is_array($blocks)) {
            return null;
        }

        foreach ($blocks as $block) {
            $data = is_array($block) ? ($block['data'] ?? null) : null;
            if (! is_array($data)) {
                continue;
            }

            foreach (self::KEYS as $key) {
                $text = $this->clean($this->inLocale($data[$key] ?? null, $locale));
                if ($text !== null) {
                    return $this->truncate($text);
                }
            }
        }

        return null;
    }

    /** Alcuni blocchi tengono le traduzioni nel campo stesso (`{"it": "...", "en": "..."}`): si prende solo la lingua chiesta. */
    private function inLocale(mixed $value, string $locale): mixed
    {
        return is_array($value) ? ($value[$locale] ?? null) : $value;
    }

    private function clean(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        // i paragrafi diventano frasi separate da uno spazio, non parole incollate
        $text = Str::of(html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '<br/>', '<br />'], ' ', $value)), ENT_QUOTES | ENT_HTML5, 'UTF-8'))->replaceMatches('/\s+/u', ' ')->trim()->toString();

        // Una chiave di traduzione grezza («ns::file.chiave») non è testo da pubblicare.
        return mb_strlen($text) >= self::MINIMUM && ! str_contains($text, '::') ? $text : null;
    }

    private function truncate(string $text): string
    {
        if (mb_strlen($text) <= self::LIMIT) {
            return $text;
        }

        $cut = mb_substr($text, 0, self::LIMIT - 1);
        $space = mb_strrpos($cut, ' ');

        return rtrim($space !== false && $space > self::LIMIT / 2 ? mb_substr($cut, 0, $space) : $cut, ' ,.;:-').'…';
    }
}
