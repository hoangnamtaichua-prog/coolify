<div class="p-4 border rounded shadow mt-4">
    <h3 class="text-lg font-semibold mb-2">Project Access for {{ $user->name }}</h3>
    <div class="mb-4">
        <label class="block mb-1 font-bold">Assigned Projects</label>
        <div class="grid grid-cols-2 gap-2">
            @foreach($allProjects as $project)
                <div class="flex items-center mb-1">
                    <input type="checkbox" wire:model="projectUuids" value="{{ $project->uuid }}" class="checkbox checkbox-sm mr-2">
                    <span>{{ $project->name }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="mb-4">
        <label class="flex items-center">
            <input type="checkbox" wire:model="canCreateProjects" class="checkbox checkbox-sm mr-2">
            <span class="font-bold">Can create new projects</span>
        </label>
    </div>
    <button wire:click="save" class="btn btn-primary btn-sm">Save Access</button>
</div>