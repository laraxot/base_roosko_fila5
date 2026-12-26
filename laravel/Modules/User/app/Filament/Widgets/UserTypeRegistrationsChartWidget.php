<?php

declare(strict_types=1);

namespace Modules\User\Filament\Widgets;

use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Locked;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Widgets\XotBaseChartWidget;

final class UserTypeRegistrationsChartWidget extends XotBaseChartWidget
{
    /**
     * Classe modello impostata dal server al montaggio: senza `#[Locked]` il
     * client Livewire la sostituiva con qualunque modello e il grafico ne
     * contava le righe di ogni gestore (#163, #72, REQ-17).
     *
     * @var class-string
     */
    #[Locked]
    public string $model;

    protected ?string $heading = null;

    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = true;

    #[\Override]
    public function getHeading(): string
    {
        return self::transClass($this->model, 'widgets.user_type_registrations_chart.heading');
    }

    #[\Override]
    protected function getData(): array
    {
        // Debug: Verifica se i filtri sono disponibili
        $filters = $this->getFilters();

        // Accesso sicuro ai filtri della pagina con fallback appropriati
        $startDate = null;
        $endDate = null;

        // Verifica se i filtri sono disponibili e validi
        if (is_array($filters) && ! empty($filters)) {
            $startDate = self::parseFilterDateFromFilters($filters, 'startDate');
            $endDate = self::parseFilterDateFromFilters($filters, 'endDate');
        }

        // Fallback ai valori di default se i filtri non sono disponibili
        if ($startDate === null) {
            $startDate = now()->subDays(30);
        }
        if ($endDate === null) {
            $endDate = now();
        }

        try {
            // `Trend::query()` su una query gia' ristretta, non `Trend::model()`:
            // il modello utente non ha scope per gestore, quindi il conteggio
            // sommava le registrazioni di tutti i gestori. Modello non utente o
            // nessun utente visibile: niente grafico, fail-closed.
            if (! is_subclass_of($this->model, Model::class) || ! is_subclass_of($this->model, UserContract::class)) {
                return ['datasets' => [['label' => '', 'data' => []]], 'labels' => []];
            }

            $visibleUserIds = app(GetUserIdsVisibleToViewerAction::class)->execute();
            if ($visibleUserIds === []) {
                return ['datasets' => [['label' => '', 'data' => []]], 'labels' => []];
            }

            $query = $this->model::query();
            if ($visibleUserIds !== null) {
                $query->whereIn($query->getModel()->getQualifiedKeyName(), $visibleUserIds);
            }

            $data = Trend::query($query)
                ->between(
                    start: $startDate,
                    end: $endDate,
                )
                ->perDay()
                ->count();

            return [
                'datasets' => [
                    [
                        'label' => self::transClass($this->model, 'widgets.user_type_registrations_chart.label'),
                        'data' => $data->map(fn (mixed $value) => $value instanceof TrendValue
                            ? $value->aggregate
                            : 0),
                        'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                        'borderColor' => 'rgb(59, 130, 246)',
                        'borderWidth' => 2,
                        'tension' => 0.4,
                    ],
                ],
                'labels' => $data->map(fn (mixed $value) => $value instanceof TrendValue
                    ? \Carbon\Carbon::parse($value->date)->format('d/m')
                    : ''),
            ];
        } catch (\Exception $e) {
            // Fallback appropriato senza logging inutile
            return [
                'datasets' => [
                    [
                        'label' => self::transClass($this->model, 'widgets.user_type_registrations_chart.label'),
                        'data' => [],
                        'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                        'borderColor' => 'rgb(59, 130, 246)',
                        'borderWidth' => 2,
                        'tension' => 0.4,
                    ],
                ],
                'labels' => [],
            ];
        }
    }

    #[\Override]
    protected function getType(): string
    {
        return 'line';
    }

    /**
     * @param  array<scalar, scalar>  $filters
     */
    private static function parseFilterDateFromFilters(array $filters, string $key): ?Carbon
    {
        if (! array_key_exists($key, $filters)) {
            return null;
        }

        $raw = $filters[$key];
        if (! is_string($raw) && ! is_int($raw)) {
            return null;
        }

        return self::parseFilterDate($raw);
    }

    private static function parseFilterDate(string|int|null $value): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        return Carbon::parse($value);
    }
}
