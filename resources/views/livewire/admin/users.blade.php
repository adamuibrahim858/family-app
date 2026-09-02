<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">System Users</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage admin accounts, assign roles, and control access credentials.</p>
        </div>
        <button wire:click="openCreateModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
            <span>Create User</span>
        </button>
    </div>

    <x-card class="!p-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name or email..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
    </x-card>

    <x-card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase font-bold border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3.5 px-4">User</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4">Assigned Role</th>
                        <th class="py-3.5 px-4">Registered</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-800 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">{{ $user->email }}</td>
                            <td class="py-3.5 px-4">
                                @if($user->roles->count())
                                    @foreach($user->roles as $role)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 capitalize">{{ $role->name }}</span>
                                    @endforeach
                                @else
                                    <span class="text-[10px] text-slate-400 font-medium">No Role</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-400">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <button wire:click="openEditModal({{ $user->id }})" class="text-indigo-600 font-bold hover:underline">Edit</button>
                                <button wire:click="deleteUser({{ $user->id }})" wire:confirm="Are you sure you want to delete this user?" class="text-rose-500 font-bold hover:underline">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No system users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $users->links() }}
        </div>
    </x-card>

    <!-- Create / Edit User Modal -->
    <x-modal name="showModal" :title="$isEdit ? 'Edit User Account' : 'Create New User'">
        <form wire:submit="saveUser" class="space-y-4">
            <x-form.input label="Full Name *" name="name" wire:model="name" placeholder="John Doe" />
            <x-form.input type="email" label="Email Address *" name="email" wire:model="email" placeholder="user@family.org" />
            <x-form.input type="password" label="{{ $isEdit ? 'New Password (leave empty to keep)' : 'Password *' }}" name="password" wire:model="password" placeholder="Min 8 characters" />
            <x-form.input label="Phone Number" name="phone" wire:model="phone" placeholder="+234..." />

            <x-form.select label="Assign Role" name="role_id" wire:model="role_id">
                <option value="">No Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                @endforeach
            </x-form.select>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-md">{{ $isEdit ? 'Update User' : 'Create User' }}</button>
            </div>
        </form>
    </x-modal>
</div>
