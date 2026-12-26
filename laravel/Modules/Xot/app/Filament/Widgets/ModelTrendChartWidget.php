<?php

declare(strict_types=1);

namespace Modules\Xot\Filament\Widgets;

use Carbon\Carbon;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Locked;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Contracts\UserContract;

class ModelTrendChartWidget extends XotBaseChartWidget
{
    /**
     * Classe modello impostata dal server al montaggio: senza `#[Locked]` il
     * client Livewire la sostituiva con qualunque modello (contatti, gestori,
     * utenti) e il grafico ne contava le righe fuori da ogni scope di pagina
     * (module_quaeris_fila5#163, #72, REQ-17).
     */
    #[Locked]
    public string $model;

    protected ?string $heading = null;

    protected static ?int $sort = 5;

    protected ?string $pollingInterval = '300s'; // 5 minuti

    #[\Override]
    public function getHeading(): ?string
    {
        return static::transClass($this->model, 'widgets.model_trend_chart.heading');
    }

    #[\Override]
    protected function getData(): array
    {
        try {
            if (! is_subclass_of($this->model, Model::class)) {
                return ['datasets' => [['label' => '', 'data' => []]], 'labels' => []];
            }

            // La query parte dal modello, quindi i suoi global scope (per
            // gestore dove esistono) si applicano. Il modello utente non ne ha:
            // li' il conteggio si restringe agli utenti visibili a chi guarda,
            // e senza principale riconosciuto non si conta niente.
            $query = $this->model::query();
            if (is_subclass_of($this->model, UserContract::class)) {
                $visibleUserIds = app(GetUserIdsVisibleToViewerAction::class)->execute();
                if ($visibleUserIds === []) {
                    return ['datasets' => [['label' => '', 'data' => []]], 'labels' => []];
                }
                if ($visibleUserIds !== null) {
                    $query->whereIn($query->getModel()->getQualifiedKeyName(), $visibleUserIds);
                }
            }

            $data = Trend::query($query)
                ->between(
                    start: now()->subDays(30),
                    end: now(),
                )
                ->perDay()
                ->count();

            return [
                'datasets' => [
                    [
                        'label' => __('<nome modulo>::widgets.appointment_creation_chart.label'),
                        'data' => $data->map(fn (mixed $value) => $value instanceof TrendValue
                            ? $value->aggregate
                            : 0),
                        'backgroundColor' => 'rgba(139, 92, 246, 0.5)',
                        'borderColor' => 'rgb(139, 92, 246)',
                        'borderWidth' => 2,
                        'tension' => 0.4,
                    ],
                ],
                'labels' => $data->map(fn (mixed $value) => $value instanceof TrendValue
                    ? Carbon::parse($value->date)->format('d/m')
                    : ''),
            ];
        } catch (\Exception $e) {
            // Fallback appropriato senza logging inutile
            return [
                'datasets' => [
                    [
                        'label' => __('<nome modulo>::widgets.appointment_creation_chart.label'),
                        'data' => [],
                        'backgroundColor' => 'rgba(139, 92, 246, 0.5)',
                        'borderColor' => 'rgb(139, 92, 246)',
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
}
