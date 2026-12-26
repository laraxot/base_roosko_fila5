<?php

declare(strict_types=1);

namespace Modules\User\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\User\Models\Permission;
use Modules\User\Models\Role;
use Modules\Xot\Actions\Cast\SafeStringCastAction;

/**
 * Matrice ruolo → permesso, in sola lettura (REQ-18 della gara Viveracqua; l'issue #104 lo chiama REQ-20 nella numerazione della mappa dell'altra sessione).
 *
 * L'offerta non si risponde dicendo che c'è `spatie/laravel-permission`: si allega la
 * matrice. Questa è quella che il database ha oggi, non quella che qualcuno ricorda.
 *
 * Non scrive niente. Dei ruoli che saltano la matrice (`super-admin` e `{modulo}::admin`,
 * vedi `XotBasePolicy::before()`) dice quanti utenti li hanno, non chi.
 *
 * @see docs/stories/0236-gara-registro-accessi-append-only-e-matrice-permessi.story.md
 */
class PermissionMatrixCommand extends Command
{
    protected $signature = 'user:permission-matrix
        {--guard=web : guard dei ruoli e dei permessi}
        {--csv : scrive CSV su stdout invece della tabella (il riepilogo va su stderr)}';

    protected $description = 'Matrice ruolo → permesso, in sola lettura';

    public function handle(): int
    {
        $guardOption = $this->option('guard');
        $guard = \is_string($guardOption) && $guardOption !== '' ? $guardOption : 'web';

        $roles = Role::query()
            ->where('guard_name', $guard)
            ->with('permissions:id,name')
            ->orderBy('name')
            ->get();

        $names = array_values(
            Permission::query()
                ->where('guard_name', $guard)
                ->orderBy('name')
                ->pluck('name')
                ->map(static fn (mixed $name): string => SafeStringCastAction::cast($name))
                ->all(),
        );

        ['header' => $header, 'rows' => $rows, 'orphans' => $orphans] = $this->buildMatrix($roles, $names);

        if ((bool) $this->option('csv')) {
            foreach ([$header, ...$rows] as $line) {
                $this->line(implode(',', array_map(
                    static fn (string $cell): string => '"'.str_replace('"', '""', $cell).'"',
                    $line,
                )));
            }
        } else {
            $this->table($header, $rows);
        }

        $this->getOutput()->getErrorStyle()->writeln($this->summary($roles, \count($rows), $orphans, $guard));

        return self::SUCCESS;
    }

    /**
     * Una riga per permesso, una colonna per ruolo, `X` dove il ruolo ha il permesso.
     * `orphans` conta i permessi che nessun ruolo ha: quelli nati da `hasPermissionToOrCreate()`.
     *
     * @param  EloquentCollection<int, Role>  $roles  con la relazione `permissions` caricata
     * @param  list<string>  $permissionNames
     * @return array{header: list<string>, rows: list<list<string>>, orphans: int}
     */
    public function buildMatrix(EloquentCollection $roles, array $permissionNames): array
    {
        /** @var array<int, array<string, true>> $grants permessi concessi, per id del ruolo */
        $grants = [];
        $header = ['permesso'];
        foreach ($roles as $role) {
            $granted = [];
            foreach ($role->permissions as $permission) {
                $granted[$permission->name] = true;
            }
            $grants[$role->id] = $granted;
            $header[] = $role->name;
        }

        $rows = [];
        $orphans = 0;
        foreach ($permissionNames as $name) {
            $row = [$name];
            $assigned = false;
            foreach ($roles as $role) {
                $has = isset($grants[$role->id][$name]);
                $assigned = $assigned || $has;
                $row[] = $has ? 'X' : '';
            }
            $orphans += $assigned ? 0 : 1;
            $rows[] = $row;
        }

        return ['header' => $header, 'rows' => $rows, 'orphans' => $orphans];
    }

    /**
     * @param  EloquentCollection<int, Role>  $roles
     */
    private function summary(EloquentCollection $roles, int $permissions, int $orphans, string $guard): string
    {
        $table = SafeStringCastAction::cast(config('permission.table_names.model_has_roles', 'model_has_roles'));
        // I modelli di User stanno sulla connessione `user`, non su quella di default: DB::table() guarderebbe il database sbagliato.
        /** @var array<int|string, int|string> $usersByRole */
        $usersByRole = (new Role)->getConnection()->table($table)
            ->selectRaw('role_id, count(*) as users')
            ->groupBy('role_id')
            ->pluck('users', 'role_id')
            ->all();

        $bypass = [];
        foreach ($roles as $role) {
            if ($role->name === 'super-admin' || str_ends_with($role->name, '::admin')) {
                $bypass[] = $role->name.'='.($usersByRole[$role->id] ?? 0);
            }
        }

        return \sprintf(
            "guard=%s ruoli=%d permessi=%d senza_ruolo=%d\nbypass della matrice (utenti per ruolo): %s",
            $guard,
            \count($roles),
            $permissions,
            $orphans,
            $bypass === [] ? 'nessuno' : implode(', ', $bypass),
        );
    }
}
