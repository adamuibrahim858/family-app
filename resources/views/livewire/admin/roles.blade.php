<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Roles & Access Control</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Define access roles and assign granular module permissions.</p>
        </div>
        <button wire:click="openCreateModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition">
            + Create Role
        </button>
    </div>

    <!-- Role Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($roles as $role)
            <x-card>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-100 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-300 font-bold flex items-center justify-center text-sm shadow-sm">
                            {{ strtoupper(substr($role->name, 0, 2)) }}
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white capitalize">{{ $role->name }}</h4>
                            <p class="text-[10px] text-slate-400">Guard: {{ $role->guard_name }}</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button wire:click="openEditModal({{ $role->id }})" class="text-indigo-600 hover:text-indigo-500 text-xs font-bold">Edit</button>
                        <button wire:click="deleteRole({{ $role->id }})" wire:confirm="Delete this role?" class="text-rose-500 hover:text-rose-400 text-xs font-bold">Delete</button>
                    </div>
                </div>
                @if($role->description)
                    <p class="text-[11px] text-slate-500 mt-2">{{ $role->description }}</p>
                @endif
                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <p class="text-[10px] font-bold uppercase text-slate-400 mb-2">Assigned Permissions ({{ $role->permissions->count() }})</p>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse($role->permissions->take(8) as $perm)
                            <span class="px-2 py-0.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[9px] font-bold rounded-md">{{ $perm->name }}</span>
                        @empty
                            <span class="text-[10px] text-slate-400">No permissions assigned.</span>
                        @endforelse
                        @if($role->permissions->count() > 8)
                            <span class="text-[10px] text-indigo-600 font-bold">+{{ $role->permissions->count() - 8 }} more</span>
                        @endif
                    </div>
                </div>
            </x-card>
        @empty
            <div class="col-span-3">
                <x-card class="text-center py-10 text-slate-400 text-xs">No roles defined.</x-card>
            </div>
        @endforelse
    </div>

    <!-- Create / Edit Role Modal -->
    <x-modal name="showModal" :title="$isEdit ? 'Edit Role' : 'Create New Role'" maxWidth="3xl">
        <form wire:submit="saveRole" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form.input label="Role Name *" name="name" wire:model="name" placeholder="e.g. editor, viewer, admin" />
                <x-form.input label="Guard Name" name="guard_name" wire:model="guard_name" placeholder="web" />
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5 uppercase tracking-wider">Description</label>
                <textarea wire:model="description" rows="2" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Brief role description..."></textarea>
            </div>

            <!-- Permission Matrix -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2 uppercase tracking-wider">Permission Matrix</label>
                <div class="max-h-64 overflow-y-auto space-y-4 pr-2">
                    @foreach($groupedPermissions as $module => $perms)
                        <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3">
                            <p class="text-[10px] font-extrabold uppercase text-indigo-600 dark:text-indigo-400 mb-2 tracking-wider">{{ ucfirst($module) }} Module</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($perms as $perm)
                                    <label class="flex items-center space-x-2 text-xs font-medium text-slate-700 dark:text-slate-300 cursor-pointer">
                                        <input type="checkbox" wire:model="selectedPermissions" value="{{ $perm->id }}" class="rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500">
                                        <span>{{ $perm->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-md">{{ $isEdit ? 'Update Role' : 'Create Role' }}</button>
            </div>
        </form>
    </x-modal>
</div>
