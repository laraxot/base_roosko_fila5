<?php

declare(strict_types=1);

namespace Modules\Lang\Models\Traits\Mutators;

use Illuminate\Support\Str;

/**
 * Attribute mutators and accessors for the Post model.
 */
trait PostMutators
{
    public function setTitleAttribute(string $value): void
    {
        $this->attributes['title'] = $value;
        $this->attributes['guid'] = Str::slug($value);
    }

    public function getTitleAttribute(?string $value): ?string
    {
        if ($value !== null) {
            return $value;
        }

        $value = $this->typeAndIdTitle();
        $this->title = $value;

        if ($this->getKey() !== null) {
            $this->update(['title' => $value]);
        }

        return $value;
    }

    /**
     * Il guid del post, ricalcolato quando quello salvato non e' utilizzabile.
     *
     * ## Il difetto che aveva
     *
     * `Str::slug($this->title ?? '')` di un titolo vuoto e' la stringa vuota, e
     * la stringa vuota non supera mai il controllo qui sopra. Il risultato erano
     * due cose insieme:
     *
     * - un guid vuoto **scritto sul database**, cioe' una URL rotta resa
     *   permanente;
     * - una `update()` a **ogni lettura** di quel post, per sempre, perche' il
     *   valore ricalcolato continuava a non superare il controllo.
     *
     * Ora il ripiego non e' mai vuoto, quindi il valore scritto supera il
     * controllo alla lettura successiva e il ciclo si chiude.
     *
     * ## Quello che resta da decidere
     *
     * Questo accessor **scrive**: leggere `$post->guid` emette una `UPDATE`.
     * Elencare cinquanta post puo' emettere cinquanta scritture, e dentro una
     * transazione modifica lo stato di righe che il chiamante credeva di stare
     * solo leggendo. `getTitleAttribute()`, qui sopra, fa la stessa cosa.
     *
     * Non lo si tocca in questa correzione perche' la scrittura ha uno scopo —
     * riparare le righe vecchie con guid mancante — e toglierla cambia il
     * comportamento delle rotte che su quel guid si appoggiano. La scelta sta in
     * base_quaeris_fila5#235.
     */
    public function getGuidAttribute(?string $value): ?string
    {
        if (is_string($value) && $value !== '' && ! str_contains($value, ' ')) {
            return $value;
        }

        // Il guid e' lo slug usato negli URL: vuoto, la pagina non sarebbe raggiungibile
        // e piu' post senza titolo collidevano sullo stesso guid ''.
        $value = Str::slug($this->titleForGuid() ?? '');
        if ($value === '') {
            $value = Str::uuid()->toString();
        }
        $this->guid = $value;

        if ($this->getKey() !== null) {
            $this->update(['guid' => $value]);
        }

        return $value;
    }

    /**
     * Testo da cui ricavare il guid: il titolo, oppure "tipo id" se il titolo e' vuoto.
     */
    protected function titleForGuid(): ?string
    {
        $title = $this->title;
        if (is_string($title) && trim($title) !== '') {
            return $title;
        }

        $fallback = trim($this->typeAndIdTitle());

        return $fallback === '' ? null : $fallback;
    }

    /**
     * Titolo di ripiego "tipo id" (es. `article 9`), condiviso da titolo e guid.
     */
    private function typeAndIdTitle(): string
    {
        $postType = is_string($this->attributes['post_type'] ?? null) ? $this->attributes['post_type'] : '';
        $postId = $this->attributes['post_id'] ?? null;
        $postId = is_string($postId) || is_int($postId) ? (string) $postId : '';

        return $postType.' '.$postId;
    }

    public function getTxtAttribute(?string $value): ?string
    {
        return $value ?? '';
    }
}
