<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Husbands Management</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Track husband records and their polygamous or monogamous unions.</p>
        </div>
        <div class="flex space-x-2">
            <select wire:model="selectedPersonId" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs">
                <option value="">Select Male Person...</option>
                @foreach($eligibleMalePersons as $male)
                    <option value="{{ $male->id }}">{{ $male->full_name }}</option>
                @endforeach
            </select>
            <button wire:click="createHusband" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl shadow-md transition">
                Assign Husband
            </button>
        </div>
    </div>

    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search husband name..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            <select wire:model.live="status" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </x-card>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($husbands as $husband)
            <x-card>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-bold flex items-center justify-center text-base shadow-md">
                        {{ strtoupper(substr($husband->person?->first_name ?? 'H', 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">{{ $husband->person?->full_name }}</h4>
                        <p class="text-xs text-slate-400">Total Unions: {{ $husband->marriages->count() }}</p>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                    <p class="text-[11px] font-bold text-slate-400 uppercase">Spouses / Wives:</p>
                    @forelse($husband->marriages as $marriage)
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $marriage->wife?->person?->full_name ?? 'N/A' }}</span>
                            <span class="text-[10px] px-2 py-0.5 bg-indigo-100 dark:bg-indigo-950 text-indigo-600 rounded capitalize">{{ $marriage->marriage_type }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No active marriages linked.</p>
                    @endforelse
                </div>
            </x-card>
        @empty
            <div class="col-span-3">
                <x-card class="text-center py-8 text-slate-400 text-xs">
                    No husband records found.
                </x-card>
            </div>
        @endforelse
    </div>
    <div>
        {{ $husbands->links() }}
    </div>
</div>
