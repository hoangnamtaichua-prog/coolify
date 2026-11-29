<?php

namespace App\Livewire\Team;

use App\Models\Project;
use App\Models\User;
use Livewire\Component;

class MemberAccess extends Component
{
    public User $user;
    public $team;
    public $projectUuids = [];
    public $canCreateProjects = false;
    public $allProjects;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->team = session('currentTeam') ?? auth()->user()->currentTeam();
        $this->allProjects = $this->team->projects;
        
        $membership = $user->teams()->where('team_id', $this->team->id)->first()->pivot;
        $access = data_get($membership, 'access');
        if (is_string($access)) {
            $access = json_decode($access, true);
        }
        $this->projectUuids = data_get($access, 'projects', []);
        $this->canCreateProjects = data_get($access, 'can_create_projects', false);
    }

    public function save()
    {
        $access = [
            'projects' => $this->projectUuids,
            'can_create_projects' => $this->canCreateProjects,
        ];
        
        $this->user->teams()->updateExistingPivot($this->team->id, ['access' => json_encode($access)]);
        $this->dispatch('success', 'Access updated successfully.');
    }

    public function render()
    {
        return view('livewire.team.member-access');
    }
}