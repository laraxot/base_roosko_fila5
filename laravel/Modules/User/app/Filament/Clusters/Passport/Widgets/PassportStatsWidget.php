<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters\Passport\Widgets;

use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\User\Filament\Clusters\Passport;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthRefreshTokenResource;
use Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget;

/**
 * Widget statistiche Passport per la dashboard OAuth.
 */
class PassportStatsWidget extends XotBaseStatsOverviewWidget
{
    protected static ?string $cluster = Passport::class;

    protected static ?int $sort = 1;

    protected ?string $heading = 'Statistiche OAuth';

    /**
     * @return array<Stat>
     */
    #[\Override]
    protected function getStats(): array
    {
        // Dalle query delle risorse, gia' ristrette a chi guarda: i conteggi
        // nudi sui modelli sommavano client e token di ogni gestore
        // (laraxot/module_quaeris_fila5#163, #72).
        $clientsTotal = OauthClientResource::getEloquentQuery()->count();
        $tokensTotal = OauthAccessTokenResource::getEloquentQuery()->count();
        $tokensRevoked = OauthAccessTokenResource::getEloquentQuery()->where('revoked', true)->count();
        $tokensValid = OauthAccessTokenResource::getEloquentQuery()
            ->where('revoked', false)
            ->where('expires_at', '>', now())
            ->count();
        $refreshTokensTotal = OauthRefreshTokenResource::getEloquentQuery()->count();

        return [
            Stat::make(__('user::passport.stats.clients_total'), (string) $clientsTotal)
                ->description(__('user::passport.stats.clients_description'))
                ->descriptionIcon('heroicon-m-identification')
                ->url(OauthClientResource::getUrl('index'))
                ->color('primary'),

            Stat::make(__('user::passport.stats.tokens_total'), (string) $tokensTotal)
                ->description(__('user::passport.stats.tokens_description'))
                ->descriptionIcon('heroicon-m-key')
                ->url(OauthAccessTokenResource::getUrl('index'))
                ->color('success'),

            Stat::make(__('user::passport.stats.tokens_valid'), (string) $tokensValid)
                ->description(__('user::passport.stats.tokens_valid_description'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make(__('user::passport.stats.tokens_revoked'), (string) $tokensRevoked)
                ->description(__('user::passport.stats.tokens_revoked_description'))
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make(__('user::passport.stats.refresh_tokens_total'), (string) $refreshTokensTotal)
                ->description(__('user::passport.stats.refresh_tokens_description'))
                ->descriptionIcon('heroicon-m-arrow-path')
                ->url(OauthRefreshTokenResource::getUrl('index'))
                ->color('warning'),
        ];
    }
}
