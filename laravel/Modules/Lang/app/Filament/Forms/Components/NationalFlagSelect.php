<?php

declare(strict_types=1);

namespace Modules\Lang\Filament\Forms\Components;

use Illuminate\Support\Arr;
use Modules\Xot\Actions\File\AssetAction;
use Modules\Xot\Filament\Forms\Components\XotBaseSelect;

/**
 * National Flag Select Component.
 *
 * A Filament Select component that displays countries with their flags
 * and supports searching by country name using localized translations.
 *
 * ## Le due liste e i due agganci
 *
 * L'elenco dei paesi arriva dalla funzione globale `countries()` (rinvex), non
 * da una dipendenza iniettata. Una funzione globale non si sostituisce in un
 * test, quindi i due punti di variazione — da dove arrivano le righe e cosa
 * succede dopo il filtro — sono metodi sovrascrivibili: {@see resolveCountries()}
 * e {@see finalizeFilteredCountries()}.
 *
 * Esistono perche' le fixture del modulo li sovrascrivevano **gia'**
 * (`Modules\Lang\Tests\Fixtures\NationalFlagSelectFinalStub`) mentre qui non
 * c'erano: le sovrascritture erano inerti e i test che dichiaravano una riga
 * sola giravano in silenzio su tutti i 250 paesi veri. Un test la cui fixture
 * e' morta passa o fallisce per ragioni che non c'entrano con quello che dice
 * (base_quaeris_fila5#234).
 */
class NationalFlagSelect extends XotBaseSelect
{
    /**
     * Set up the component configuration.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->searchable()
            ->allowHtml()
            ->optionsLimit(300)
            ->native(false)
            ->options($this->getCountryOptions(...))
            ->getSearchResultsUsing($this->getFilteredCountryOptions(...));
    }

    /**
     * Get all country options with flags and localized names.
     *
     * @return array<string, string>
     */
    protected function getCountryOptions(): array
    {
        return $this->buildOptions($this->resolveCountries());
    }

    /**
     * Get filtered country options based on search query.
     *
     * Cerca nel nome inglese, nel nome tradotto e nel codice ISO.
     *
     * @param  string  $search  The search query
     * @return array<string, string>
     */
    protected function getFilteredCountryOptions(string $search): array
    {
        if (trim($search) === '') {
            return $this->getCountryOptions();
        }

        $needle = mb_strtolower($search);

        $filtered = array_filter(
            $this->resolveCountries(),
            function (mixed $country) use ($needle): bool {
                $code = $this->countryCode($country);
                if ($code === null || ! is_array($country) || ! is_string($country['name'] ?? null)) {
                    return false;
                }

                return str_contains(mb_strtolower($country['name']), $needle)
                    || str_contains(mb_strtolower($this->localizedName($code, $country['name'])), $needle)
                    || str_contains(mb_strtolower($code), $needle);
            },
        );

        return $this->buildOptions($filtered);
    }

    /**
     * Elenco paesi del pacchetto `countries()`; separato per poterlo sostituire nei test.
     *
     * @return array<array-key, mixed>
     */
    protected function resolveCountries(): array
    {
        return countries();
    }

    /**
     * Una opzione HTML (bandiera + nome tradotto) per ogni paese con codice ISO valido.
     *
     * Prima la stessa costruzione era copiata in due metodi, ed entrambe concatenavano
     * il risultato di __() senza controllarlo: una chiave `countries.xx` che e' un gruppo
     * (array) dava "Array to string conversion" e rompeva la select.
     *
     * @param  array<array-key, mixed>  $countries
     * @return array<string, string>
     */
    private function buildOptions(array $countries): array
    {
        $countries = Arr::sort(
            $countries,
            static fn (mixed $c): string => is_array($c) && is_string($c['name'] ?? null) ? $c['name'] : '',
        );

        $options = [];
        foreach ($countries as $country) {
            $code = $this->countryCode($country);
            if ($code === null) {
                continue;
            }

            $englishName = is_array($country) && is_string($country['name'] ?? null) ? $country['name'] : $code;
            $flagName = strtolower($code);
            $flagSrc = app(AssetAction::class)->execute('lang::svg/flag/'.$flagName.'.svg');

            // allowHtml(): il testo va escapato, l'HTML e' solo quello della bandiera.
            $options[$code] = '<span class="flex items-center gap-2"><img src="'.e($flagSrc).'" class="h-4 w-6 mr-2 inline-block" />'
                .e($this->localizedName($code, $englishName)).'</span>';
        }

        return $options;
    }

    private function countryCode(mixed $country): ?string
    {
        if (! is_array($country)) {
            return null;
        }

        $code = $country['iso_3166_1_alpha2'] ?? null;

        return is_string($code) && $code !== '' ? $code : null;
    }

    /**
     * Nome del paese nella lingua corrente; se la traduzione non e' un testo usa il nome inglese.
     */
    private function localizedName(string $code, string $fallback): string
    {
        $localized = __('lang::countries.'.strtolower($code));

        return is_string($localized) ? $localized : $fallback;
    }
}
