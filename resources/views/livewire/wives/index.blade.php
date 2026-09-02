<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Wives Management</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Track wife records and marriage bonds.</p>
        </div>
        <div class="flex space-x-2">
            <select wire:model="selectedPersonId" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs">
                <option value="">Select Female Person...</option>
                @foreach($eligibleFemalePersons as $female)
                    <option value="{{ $female->id }}">{{ $female->full_name }}</option>
                @endforeach
            </select>
            <button wire:click="createWife" class="px-4 py-2 bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs rounded-xl shadow-md transition">
                Assign Wife
            </button>
        </div>
    </div>

    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search wife name..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            <select wire:model.live="status" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </x-card>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($wives as $wife)
            <x-card>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white font-bold flex items-center justify-center text-base shadow-md">
                        {{ strtoupper(substr($wife->person?->first_name ?? 'W', 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ $wife->person?->full_name }}</h4>
                        <p class="text-xs text-slate-400">Total Unions: {{ $wife->marriages->count() }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Spouse / Husband:</p>
                    @forelse($wife->marriages as $marriage)
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $marriage->husband?->person?->full_name ?? 'N/A' }}</span>
                            <span class="text-[10px] px-2 py-0.5 bg-rose-100 dark:bg-rose-950 text-rose-600 rounded capitalize">{{ $marriage->marriage_type }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No active marriages linked.</p>
                    @endforelse
                </div>
            </x-card>
        @empty
            <div class="col-span-3">
                <x-card class="text-center py-8 text-slate-400 text-xs">
                    No wife records found.
                </x-card>
            </div>
        @endforelse
    </div>
    <div>
        {{ $wives->links() }}
    </div>
</div>
