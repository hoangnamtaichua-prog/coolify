<?php

namespace App\Livewire\Project;

use App\Models\Project;
use App\Models\User;
use Livewire\Component;

class Members extends Component
{
    public Project $project;
    public $members;
    public $teamMembers;
    public $newMemberId;

    public function mount(Project $project)
    {
        $this->project = $project;
        $this->loadMembers();
    }

    public function loadMembers()
    {
        $team = $this->project->team;
        $this->teamMembers = $team->members;
        $this->members = $team->members()->whereJsonContains('access->projects', $this->project->uuid)->get();
    }

    public function addMember()
    {
        $user = User::find($this->newMemberId);
        $team = $this->project->team;
        $membership = $user->teams()->where('team_id', $team->id)->first()->pivot;
        
        $access = data_get($membership, 'access');
        if (is_string($access)) {
            $access = json_decode($access, true);
        }
        $projects = data_get($access, 'projects', []);
        $projects[] = $this->project->uuid;
        $access['projects'] = array_unique($projects);
        
        $user->teams()->updateExistingPivot($team->id, ['access' => json_encode($access)]);
        $this->loadMembers();
    }

    public function removeMember($userId)
    {
        $user = User::find($userId);
        $team = $this->project->team;
        $membership = $user->teams()->where('team_id', $team->id)->first()->pivot;
        
        $access = data_get($membership, 'access');
        if (is_string($access)) {
            $access = json_decode($access, true);
        }
        $projects = data_get($access, 'projects', []);
        $projects = array_diff($projects, [$this->project->uuid]);
        $access['projects'] = array_values($projects);
        
        $user->teams()->updateExistingPivot($team->id, ['access' => json_encode($access)]);
        $this->loadMembers();
    }

    public function render()
    {
        return view('livewire.project.members');
    }
}