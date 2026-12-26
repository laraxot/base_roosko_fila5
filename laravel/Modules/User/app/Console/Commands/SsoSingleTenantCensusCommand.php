<?php

declare(strict_types=1);

namespace Modules\User\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Actions\Socialite\CensusSsoUsersOutsideSingleTenantAction;
use Modules\User\Datas\UserConfigData;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;

/**
 * Quanti utenti SSO resterebbero fuori accendendo `sso_require_single_tenant` (laraxot/module_quaeris_fila5#84).
 *
 * Sola lettura. Stampa numeri e id, mai email o nomi. Esce con 1 se qualcuno resterebbe fuori:
 * prima di accendere la chiave in produzione quegli utenti vanno associati a un solo gestore.
 */
class SsoSingleTenantCensusCommand extends Command
{
    protected $signature = 'user:sso-single-tenant-census';

    protected $description = 'Censimento in sola lettura: utenti SSO con zero o piu\' gestori, prima di accendere sso_require_single_tenant';

    public function handle(): int
    {
        $userClass = XotData::make()->getUserClass();

        /** @var Builder<Model> $query */
        $query = $userClass::query()->whereHas('socialiteUsers');

        $census = app(CensusSsoUsersOutsideSingleTenantAction::class)->execute($this->ssoUsers($query));

        $this->line('chiave sso_require_single_tenant: '.(UserConfigData::make()->sso_require_single_tenant ? 'accesa' : 'spenta'));
        $this->line('utenti SSO controllati (super-admin esclusi dalla regola): '.$census['checked']);
        $this->line('senza gestore: '.\count($census['zero']).($census['zero'] === [] ? '' : ' (id: '.implode(', ', $census['zero']).')'));
        $this->line('con piu\' gestori: '.\count($census['many']).($census['many'] === [] ? '' : ' (id: '.implode(', ', $census['many']).')'));

        return $census['zero'] === [] && $census['many'] === [] ? self::SUCCESS : self::FAILURE;
    }

    /**
     * @param  Builder<Model>  $query
     * @return \Generator<int, UserContract>
     */
    private function ssoUsers(Builder $query): \Generator
    {
        foreach ($query->lazy() as $user) {
            if ($user instanceof UserContract) {
                yield $user;
            }
        }
    }
}
