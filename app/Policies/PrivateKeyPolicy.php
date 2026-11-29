<?php

namespace App\Policies;

use App\Models\PrivateKey;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PrivateKeyPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        return $membership && ($membership->role === 'owner' || $membership->role === 'admin');
    }

    public function view(User $user, PrivateKey $privateKey)
    {
        $team = session('currentTeam') ?? $user->currentTeam();
        if (!$team) return false;
        $membership = $user->teams()->where('team_id', $team->id)->first()?->pivot;
        return $membership && ($membership->role === 'owner' || $membership->role === 'admin');
    }
}