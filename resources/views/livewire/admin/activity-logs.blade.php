<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Activity Logs</h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">System-wide activity feed — logins, page views, and admin operations.</p>
    </div>

    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by user or action..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            <select wire:model.live="action" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Actions</option>
                <option value="login">Login</option>
                <option value="logout">Logout</option>
                <option value="create">Create</option>
                <option value="update">Update</option>
                <option value="delete">Delete</option>
                <option value="view">View</option>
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
                        <th class="py-3.5 px-4">Action</th>
                        <th class="py-3.5 px-4">Subject</th>
                        <th class="py-3.5 px-4">IP Address</th>
                        <th class="py-3.5 px-4">User Agent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3 px-4 text-slate-400 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300 uppercase">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-mono text-[10px]">
                                {{ class_basename($log->subject_type ?? '') }} #{{ $log->subject_id }}
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-400 text-[10px]">{{ $log->ip_address ?? '—' }}</td>
                            <td class="py-3 px-4 text-slate-400 text-[10px] max-w-[200px] truncate">{{ $log->user_agent ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No activity records found.</td>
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
