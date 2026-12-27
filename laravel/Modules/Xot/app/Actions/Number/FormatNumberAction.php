<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Number;

use Illuminate\Support\Number;
use Spatie\QueueableAction\QueueableAction;

/**
 * Numeri per le persone, nella lingua dell'utente: un solo percorso per testi, messaggi e viste.
 *
 * `Number::format()` senza `locale` usa la lingua di default di `Number` (`en`), non quella
 * dell'app: per questo una pagina in italiano mostrava «7,050 kg» accanto a «60.000 kg».
 * Qui la lingua e' sempre quella corrente (`app()->getLocale()`), salvo richiesta esplicita.
 *
 * Regola dei decimali: si danno al massimo `$maxDecimals` cifre e gli zeri finali cadono
 * (`60000.000` → «60.000», `12.5` → «12,5»). Per le colonne Filament la stessa regola e'
 * `->numeric(maxDecimalPlaces: N)`, che usa `Number::format()` con la lingua dell'app.
 *
 * - pesi singoli (unita', pesate, quantita' di un FIR): `KG_MAX_DECIMALS` (3, il grammo);
 * - totali e limiti in kg (riepiloghi, capacita'): `kilograms($kg, 0)`, il chilo intero;
 * - percentuali: `percentage()`, una cifra decimale al massimo, simbolo secondo la lingua.
 */
class FormatNumberAction
{
    use QueueableAction;

    /** Decimali massimi di un peso in kg: il grammo, la risoluzione delle bilance. */
    public const int KG_MAX_DECIMALS = 3;

    /** Decimali massimi di una percentuale. */
    public const int PERCENT_MAX_DECIMALS = 1;

    /**
     * Numero nella lingua dell'utente, con al massimo `$maxDecimals` decimali e senza zeri finali.
     */
    public function execute(float|int|string|null $value, int $maxDecimals = 0, ?string $locale = null): string
    {
        $formatted = Number::format($this->toNumber($value), maxPrecision: max(0, $maxDecimals), locale: $locale ?? app()->getLocale());

        return \is_string($formatted) ? $formatted : (string) $this->toNumber($value);
    }

    /**
     * Peso in kg con l'unita' («7.050 kg»). Per totali e limiti passare `$maxDecimals = 0`.
     */
    public function kilograms(float|int|string|null $kg, int $maxDecimals = self::KG_MAX_DECIMALS, ?string $locale = null): string
    {
        return $this->execute($kg, $maxDecimals, $locale).' kg';
    }

    /**
     * Percentuale gia' moltiplicata per 100 (`17.6` → «17,6%» in italiano, «17.6%» in inglese).
     */
    public function percentage(float|int|string|null $value, int $maxDecimals = self::PERCENT_MAX_DECIMALS, ?string $locale = null): string
    {
        $formatted = Number::percentage($this->toNumber($value), maxPrecision: max(0, $maxDecimals), locale: $locale ?? app()->getLocale());

        return \is_string($formatted) ? $formatted : $this->execute($value, $maxDecimals, $locale).'%';
    }

    private function toNumber(float|int|string|null $value): float|int
    {
        if (\is_int($value) || \is_float($value)) {
            return $value;
        }

        return is_numeric($value) ? (float) $value : 0;
    }
}
