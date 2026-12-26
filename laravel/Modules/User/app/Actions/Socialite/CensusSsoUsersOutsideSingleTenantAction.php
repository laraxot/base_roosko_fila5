<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Contracts\UserContract;

/**
 * Censimento prima di accendere `sso_require_single_tenant` (REQ-03, laraxot/module_quaeris_fila5#84).
 *
 * La chiave e' spenta di default (decisione D1, ADR User 0020): accenderla in produzione chiude fuori
 * chi entra via SSO con zero gestori o con piu' di uno. Questo conteggio dice quanti sono, prima, con
 * la stessa regola del login (`IsOutsideSingleTenantAction`). Sola lettura, nessun dato personale:
 * solo numeri e id. D49 (#84): duplicati con esiti contraddittori non risultano puliti sulla prima
 * copia e un id vuoto non deduplica utenti distinti: il censimento pulito deve esserlo davvero.
 */
final class CensusSsoUsersOutsideSingleTenantAction
{
    /**
     * @param  iterable<UserContract>  $ssoUsers  utenti con almeno un collegamento SSO
     * @return array{checked: int, zero: list<string>, many: list<string>}
     */
    public function execute(iterable $ssoUsers): array
    {
        $rule = app(IsOutsideSingleTenantAction::class);
        $checked = 0;
        $zero = [];
        $many = [];
        /** @var array<string, string> $seen id => esito della prima copia (super|ok|zero|many) */
        $seen = [];
        /** @var array<string, bool> $counted id gia' dentro $checked */
        $counted = [];

        foreach ($ssoUsers as $user) {
            $id = SafeStringCastAction::cast($user->getAuthIdentifier());
            // D49 (#84): un id vuoto non identifica nessuno: due utenti
            // senza id sono due controllati, non un duplicato. La
            // deduplica vale solo per un id vero.
            $key = $id === '' ? null : $id;
            $isSuperAdmin = $user->hasRole('super-admin');
            $bucket = $isSuperAdmin
                ? 'super'
                : (! $rule->execute($user) ? 'ok' : ($user->tenants()->count() === 0 ? 'zero' : 'many'));

            if ($key !== null && isset($seen[$key])) {
                if ($seen[$key] === $bucket) {
                    // Duplicato coerente (join): conta una volta sola (D34).
                    continue;
                }
                // D49 (#84): stesso id, esiti diversi (super-admin contro
                // no, un gestore contro zero): il censimento non puo'
                // dichiararlo pulito sulla prima copia. Resta controllato
                // una volta e finisce fra i bloccati finche' la riga vera
                // non torna una sola.
                $seen[$key] = 'many';
                $zero = array_values(array_diff($zero, [$id]));
                if (! in_array($id, $many, true)) {
                    $many[] = $id;
                }
                if (! ($counted[$key] ?? false)) {
                    // La prima copia era super-admin (fuori dal conteggio):
                    // ora l'utente entra fra i controllati.
                    $counted[$key] = true;
                    $checked++;
                }

                continue;
            }

            if ($key !== null) {
                $seen[$key] = $bucket;
            }
            if ($bucket === 'super') {
                continue;
            }
            if ($key !== null) {
                $counted[$key] = true;
            }
            $checked++;
            if ($bucket === 'zero') {
                $zero[] = $id;
            } elseif ($bucket === 'many') {
                $many[] = $id;
            }
        }

        return ['checked' => $checked, 'zero' => $zero, 'many' => $many];
    }
}
