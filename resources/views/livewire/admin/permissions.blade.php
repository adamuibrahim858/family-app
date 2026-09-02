<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Permission Matrix</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Define fine-grained permissions organized by system module.</p>
        </div>
        <button wire:click="openModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition">
            + Add Permission
        </button>
    </div>

    <!-- Permission Groups -->
    @foreach($groupedPermissions as $module => $perms)
        <x-card :title="ucfirst($module) . ' Module'" :subtitle="$perms->count() . ' permissions'">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($perms as $perm)
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl">
                        <div>
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $perm->name }}</span>
                            <p class="text-[10px] text-slate-400">Guard: {{ $perm->guard_name }}</p>
                        </div>
                        <button wire:click="deletePermission({{ $perm->id }})" wire:confirm="Remove this permission?" class="text-rose-400 hover:text-rose-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endforeach

    @if($groupedPermissions->isEmpty())
        <x-card class="text-center py-10 text-slate-400 text-xs">No permissions defined yet.</x-card>
    @endif

    <!-- Add Permission Modal -->
    <x-modal name="showModal" title="Add New Permission">
        <form wire:submit="savePermission" class="space-y-4">
            <x-form.input label="Permission Key *" name="name" wire:model="name" placeholder="e.g. persons.create, marriages.delete" />
            <x-form.input label="Module Name" name="module" wire:model="module" placeholder="e.g. persons, marriages, events" />
            <x-form.input label="Guard" name="guard_name" wire:model="guard_name" placeholder="web" />

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-md">Save Permission</button>
            </div>
        </form>
    </x-modal>
</div>
