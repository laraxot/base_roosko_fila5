<?php

declare(strict_types=1);

namespace Modules\User\Models\Traits;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Modules\User\Contracts\TeamContract;
use Modules\Xot\Contracts\UserContract as XotUserContract;

/**
 * @phpstan-ignore trait.unused (API del modulo User: gestione membership team. Nessun consumer in questo repo, riusato in altri progetti Laraxot. Si rimuove solo se il trait viene ritirato.)
 */
trait HasTeamsMembershipAdministration
{
    public function inviteToTeam(XotUserContract $user, TeamContract $team): bool
    {
        if (! $this->ownsTeam($team)) {
            return false;
        }

        $team->members()->attach($user->id, ['role' => 'member']);

        return true;
    }

    public function removeFromTeam(XotUserContract $user, TeamContract $team): bool
    {
        if (! $this->ownsTeam($team)) {
            return false;
        }

        $team->members()->detach($user->id);

        return true;
    }

    public function isOwnerOrMember(TeamContract $team): bool
    {
        return $this->ownsTeam($team) || $this->belongsToTeam($team);
    }

    public function promoteToAdmin(XotUserContract $user, TeamContract $team): bool
    {
        if (! $this->ownsTeam($team)) {
            return false;
        }

        $team->members()->updateExistingPivot($user->id, ['role' => 'admin']);

        return true;
    }

    public function demoteFromAdmin(XotUserContract $user, TeamContract $team): bool
    {
        if (! $this->ownsTeam($team)) {
            return false;
        }

        $team->members()->updateExistingPivot($user->id, ['role' => 'member']);

        return true;
    }

    /**
     * @return EloquentCollection<int, Model>
     */
    public function getTeamAdmins(TeamContract $team): EloquentCollection
    {
        /** @var EloquentCollection<int, Model> $admins */
        $admins = $team->members()->wherePivot('role', 'admin')->get();

        return $admins;
    }

    /**
     * @return EloquentCollection<int, Model>
     */
    public function getTeamMembers(TeamContract $team): EloquentCollection
    {
        /** @var EloquentCollection<int, Model> $members */
        $members = $team->members()->wherePivot('role', 'member')->get();

        return $members;
    }

    public function checkTeamOwnership(TeamContract $team): bool
    {
        return $this->ownsTeam($team);
    }
}
