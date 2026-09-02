<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Family Members</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Manage and explore multi-generational genealogy records.</p>
        </div>
        <div class="flex items-center space-x-3">
            <button wire:click="exportCsv" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl text-xs font-bold transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Export CSV</span>
            </button>
            <a href="{{ route('admin.family.persons.create') }}" wire:navigate class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Add New Member</span>
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            <div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search name, phone, village..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select wire:model.live="gender" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Genders</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div>
                <select wire:model.live="status" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="alive">Living</option>
                    <option value="dead">Deceased</option>
                </select>
            </div>
            <div>
                <select wire:model.live="marital_status" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Marital Status</option>
                    <option value="single">Single</option>
                    <option value="married">Married</option>
                    <option value="divorced">Divorced</option>
                    <option value="widowed">Widowed</option>
                </select>
            </div>
            <div>
                <select wire:model.live="trashed" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Active Records</option>
                    <option value="with">With Trashed</option>
                    <option value="only">Only Trashed</option>
                </select>
            </div>
        </div>
    </x-card>

    <!-- Bulk Actions Indicator -->
    @if(count($selectedPersons) > 0)
        <div class="bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 rounded-xl p-3 px-4 flex items-center justify-between text-xs text-indigo-700 dark:text-indigo-300 font-medium">
            <span>{{ count($selectedPersons) }} item(s) selected for bulk operations.</span>
            <button wire:click="bulkDelete" wire:confirm="Are you sure you want to delete selected records?" class="px-3 py-1 bg-rose-600 text-white font-bold rounded-lg hover:bg-rose-500 transition">
                Delete Selected
            </button>
        </div>
    @endif

    <!-- Loading Shimmer Indicator -->
    <div wire:loading.delay class="w-full bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-300 text-xs text-center py-2 rounded-xl font-bold animate-pulse">
        Updating records view...
    </div>

    <!-- Data Table -->
    <x-card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase font-bold border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3.5 px-4 w-10">
                            <input type="checkbox" wire:model.live="selectAll" class="rounded border-slate-300 dark:border-slate-700 text-indigo-600">
                        </th>
                        <th class="py-3.5 px-4 cursor-pointer" wire:click="sortBy('first_name')">
                            Name & Details
                        </th>
                        <th class="py-3.5 px-4">Gender</th>
                        <th class="py-3.5 px-4">Parents</th>
                        <th class="py-3.5 px-4">Village / State</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($persons as $person)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-4">
                                <input type="checkbox" wire:model.live="selectedPersons" value="{{ $person->id }}" class="rounded border-slate-300 dark:border-slate-700 text-indigo-600">
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-3">
                                    @if($person->passport)
                                        <img src="{{ $person->passport }}" class="w-9 h-9 rounded-full object-cover border border-slate-200 dark:border-slate-700 shadow-2xs" alt="passport">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-indigo-700 text-white font-bold flex items-center justify-center shadow-2xs">
                                            {{ strtoupper(substr($person->first_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.family.persons.show', $person->id) }}" wire:navigate class="font-bold text-slate-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400">
                                            {{ $person->full_name }}
                                        </a>
                                        <p class="text-[11px] text-slate-400">{{ $person->occupation ?? 'Unspecified' }} • {{ $person->phone ?? 'No phone' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 capitalize font-medium">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $person->gender === 'male' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' }}">
                                    {{ $person->gender }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                <p class="text-[11px]"><span class="text-slate-400 font-semibold">F:</span> {{ $person->father?->full_name ?? '—' }}</p>
                                <p class="text-[11px]"><span class="text-slate-400 font-semibold">M:</span> {{ $person->mother?->full_name ?? '—' }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                {{ $person->village ?? 'N/A' }}, {{ $person->state ?? 'N/A' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold capitalize {{ $person->status === 'alive' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $person->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-2">
                                <a href="{{ route('admin.family.persons.show', $person->id) }}" wire:navigate class="p-1.5 text-slate-500 hover:text-indigo-600 transition">View</a>
                                <a href="{{ route('admin.family.persons.edit', $person->id) }}" wire:navigate class="p-1.5 text-slate-500 hover:text-indigo-600 transition">Edit</a>
                                @if($person->trashed())
                                    <button wire:click="restorePerson({{ $person->id }})" class="text-emerald-600 font-bold hover:underline">Restore</button>
                                    <button wire:click="forceDeletePerson({{ $person->id }})" wire:confirm="Permanently delete this record?" class="text-rose-600 font-bold hover:underline">Delete</button>
                                @else
                                    <button wire:click="deletePerson({{ $person->id }})" wire:confirm="Move this record to trash?" class="text-rose-500 hover:text-rose-700 font-bold">Trash</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">No persons matching criteria found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $persons->links() }}
        </div>
    </x-card>
</div>
