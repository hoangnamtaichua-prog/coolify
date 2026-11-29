<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Project $project)
    {
        return $user->hasProjectAccess($project);
    }

    public function create(User $user)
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

    public function update(User $user, Project $project)
    {
        return $user->hasProjectAccess($project);
    }

    public function delete(User $user, Project $project)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        if (!$membership) return false;
        if ($membership->role === 'owner' || $membership->role === 'admin') {
            return true;
        }
        return false;
    }
}