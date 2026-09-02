<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Children & Offspring</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Track birth position, wedlock status, biological parents, and adoption status.</p>
        </div>
    </div>

    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search child name..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            <select wire:model.live="wedlock" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Birth Statuses</option>
                <option value="1">Born in Wedlock</option>
                <option value="0">Out of Wedlock</option>
            </select>
            <select wire:model.live="adopted" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">Biological / Adopted</option>
                <option value="0">Biological Child</option>
                <option value="1">Adopted Child</option>
            </select>
        </div>
    </x-card>

    <x-card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase font-bold border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3.5 px-4">Child Name</th>
                        <th class="py-3.5 px-4">Parents (Marriage Union)</th>
                        <th class="py-3.5 px-4">Birth Order</th>
                        <th class="py-3.5 px-4">Wedlock Status</th>
                        <th class="py-3.5 px-4">Adopted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($children as $c)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white">
                                <a href="{{ route('admin.family.persons.show', $c->person?->id ?? 0) }}" wire:navigate class="hover:text-indigo-600">
                                    {{ $c->person?->full_name }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                <p><span class="font-bold text-indigo-600">F:</span> {{ $c->marriage?->husband?->person?->full_name ?? 'N/A' }}</p>
                                <p><span class="font-bold text-rose-600">M:</span> {{ $c->marriage?->wife?->person?->full_name ?? 'N/A' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                    Position #{{ $c->birth_order ?? 1 }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $c->wedlock ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $c->wedlock ? 'Wedlock' : 'Out of Wedlock' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $c->adopted ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $c->adopted ? 'Yes (Adopted)' : 'Biological' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">No child records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $children->links() }}
        </div>
    </x-card>
</div>
