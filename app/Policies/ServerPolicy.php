<?php

namespace App\Policies;

use App\Models\Server;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ServerPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        if (!$membership) return false;
        if ($membership->role === 'owner' || $membership->role === 'admin') {
            return true;
        }
        $access = data_get($membership, 'access');
        if (is_string($access)) {
            $access = json_decode($access, true);
        }
        return (bool) data_get($access, 'can_create_projects', false);
    }

    public function view(User $user, Server $server)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        if (!$membership) return false;
        if ($membership->role === 'owner' || $membership->role === 'admin') {
            return true;
        }
        $access = data_get($membership, 'access');
        if (is_string($access)) {
            $access = json_decode($access, true);
        }
        return $server->team_id === $team->id && (bool) data_get($access, 'can_create_projects', false);
    }

    public function create(User $user)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        return $membership && ($membership->role === 'owner' || $membership->role === 'admin');
    }

    public function update(User $user, Server $server)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        return $membership && ($membership->role === 'owner' || $membership->role === 'admin');
    }

    public function delete(User $user, Server $server)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        return $membership && ($membership->role === 'owner' || $membership->role === 'admin');
    }
}