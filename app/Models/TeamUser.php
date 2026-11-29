<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use App\Models\User;
use App\Models\TeamInvitation;

class TeamUser extends Pivot
{
    protected $casts = [
        'access' => 'json',
    ];

    protected static function booted()
    {
        static::creating(function ($teamUser) {
            if (!$teamUser->access) {
                $user = User::find($teamUser->user_id);
                if ($user) {
                    $invitation = TeamInvitation::where('team_id', $teamUser->team_id)
                        ->where('email', $user->email)
                        ->first();
                    if ($invitation && $invitation->access) {
                        $teamUser->access = $invitation->access;
                    }
                }
            }
        });
    }
}