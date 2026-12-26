<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\UserResource\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Modules\User\Actions\Activity\ScopeAuthenticationLogsToViewerAction;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Statistiche di sintesi sugli utenti, mostrate in testa alla lista utenti
 * (`ListUsers::getHeaderWidgets()`).
 *
 * Sostituisce il precedente placeholder che mostrava solo `$record->name`:
 * su una pagina di elenco `$record` e' sempre `null`, quindi il widget
 * originale renderizzava staticamente "Utente" senza alcun valore informativo.
 */
class UserOverview extends XotBaseStatsOverviewWidget
{
    /**
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $userClass = XotData::make()->getUserClass();

        // Conteggio ristretto a chi guarda, come la lista sotto il widget:
        // il totale nudo sommava gli utenti di ogni gestore
        // (laraxot/module_quaeris_fila5#163, #72).
        $visibleUsers = static fn () => app(ScopeRecordsToViewerAction::class)
            ->execute($userClass::query(), userIdColumns: ['id']);
        $total = $visibleUsers()->count();
        $active = $visibleUsers()->where('is_active', true)->count();
        $verified = $visibleUsers()->whereNotNull('email_verified_at')->count();
        $verifiedPercent = $total > 0 ? (int) round(($verified / $total) * 100) : 0;
        // Dalla query ristretta a chi guarda, non da `AuthenticationLog::query()` nuda: quella
        // contava gli accessi riusciti di **tutti** i gestori nelle ultime 24 ore, cioe' il
        // volume di attivita' degli altri, in testa a una pagina che un gestore apre
        // (module_quaeris_fila5#165, #76). Stessa restrizione della risorsa, della tabella e di
        // RecentLoginsWidget.
        $recentLogins = app(ScopeAuthenticationLogsToViewerAction::class)->execute()
            ->where('login_successful', true)
            ->where('login_at', '>=', Carbon::now()->subDay())
            ->count();

        return [
            Stat::make(trans('user::user_overview_widget.total.label'), (string) $total)
                ->description(trans('user::user_overview_widget.total.description'))
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make(trans('user::user_overview_widget.active.label'), (string) $active)
                ->description(trans('user::user_overview_widget.active.description'))
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make(trans('user::user_overview_widget.verified.label'), $verifiedPercent.'%')
                ->description(trans('user::user_overview_widget.verified.description'))
                ->icon('heroicon-o-shield-check')
                ->color($verifiedPercent >= 80 ? 'success' : 'warning'),
            Stat::make(trans('user::user_overview_widget.recent_logins.label'), (string) $recentLogins)
                ->description(trans('user::user_overview_widget.recent_logins.description'))
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('info'),
        ];
    }
}
