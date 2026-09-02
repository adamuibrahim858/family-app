<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Audit Logs</h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Immutable record of data mutations — create, update, and delete events.</p>
    </div>

    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by user or event..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            <select wire:model.live="action" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Events</option>
                <option value="created">Created</option>
                <option value="updated">Updated</option>
                <option value="deleted">Deleted</option>
            </select>
        </div>
    </x-card>

    <x-card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase font-bold border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3.5 px-4">Timestamp</th>
                        <th class="py-3.5 px-4">User</th>
                        <th class="py-3.5 px-4">Event</th>
                        <th class="py-3.5 px-4">Model</th>
                        <th class="py-3.5 px-4">Old Values</th>
                        <th class="py-3.5 px-4">New Values</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3 px-4 text-slate-400 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="py-3 px-4">
                                @php
                                    $eventColor = match($log->event) {
                                        'created' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300',
                                        'updated' => 'bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300',
                                        'deleted' => 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $eventColor }}">
                                    {{ $log->event }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-mono text-[10px]">
                                {{ class_basename($log->auditable_type ?? '') }} #{{ $log->auditable_id }}
                            </td>
                            <td class="py-3 px-4">
                                @if($log->old_values)
                                    <button x-data="{ open: false }" @click="open = !open" class="text-[10px] font-bold text-indigo-600 hover:underline">
                                        <span x-show="!open">View Old →</span>
                                        <pre x-show="open" class="mt-1 text-[9px] bg-slate-50 dark:bg-slate-800 p-2 rounded-lg max-w-xs overflow-auto text-slate-600 dark:text-slate-300">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                                    </button>
                                @else
                                    <span class="text-[10px] text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($log->new_values)
                                    <button x-data="{ open: false }" @click="open = !open" class="text-[10px] font-bold text-emerald-600 hover:underline">
                                        <span x-show="!open">View New →</span>
                                        <pre x-show="open" class="mt-1 text-[9px] bg-slate-50 dark:bg-slate-800 p-2 rounded-lg max-w-xs overflow-auto text-slate-600 dark:text-slate-300">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                                    </button>
                                @else
                                    <span class="text-[10px] text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No audit records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $logs->links() }}
        </div>
    </x-card>
</div>
