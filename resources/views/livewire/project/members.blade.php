<div class="mt-10">
    <h2 class="text-2xl font-bold mb-4">Project Members</h2>
    <div class="mb-4 flex gap-2">
        <select wire:model="newMemberId" class="select select-bordered">
            <option value="">Select a team member to add</option>
            @foreach($teamMembers as $member)
                <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
            @endforeach
        </select>
        <button wire:click="addMember" class="btn btn-primary">Add to Project</button>
    </div>
    <table class="table w-full">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>
                        <button wire:click="removeMember({{ $member->id }})" class="btn btn-error btn-sm">Remove</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>