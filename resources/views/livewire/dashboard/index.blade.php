<div class="space-y-8" wire:poll.30s>
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between">
        <div class="relative z-10 space-y-2 text-center md:text-left">
            <span class="text-xs font-bold uppercase tracking-widest bg-indigo-500/30 text-indigo-300 px-3 py-1 rounded-full border border-indigo-400/20">Executive Dashboard</span>
            <h1 class="text-3xl font-extrabold tracking-tight">Family Heritage & Genealogy Portal</h1>
            <p class="text-sm text-slate-300 max-w-xl">Welcome back, {{ auth()->user()->name ?? 'Admin' }}! Track lineagical growth, events, oral histories, and family records in real-time.</p>
        </div>
        <div class="mt-6 md:mt-0 relative z-10 flex space-x-3">
            <a href="{{ route('admin.family.persons.create') }}" wire:navigate class="px-5 py-3 bg-indigo-500 hover:bg-indigo-400 text-white font-bold text-xs rounded-xl shadow-lg transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Add Person</span>
            </a>
            <a href="{{ route('admin.family.tree.index') }}" wire:navigate class="px-5 py-3 bg-white/10 hover:bg-white/20 text-white font-bold text-xs rounded-xl border border-white/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                <span>View Tree</span>
            </a>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Total Persons" :value="$totalPersons" icon="user" color="indigo" trend="+12%" />
        <x-stat-card title="Living Members" :value="$livingMembers" icon="heart" color="emerald" trend="+8%" />
        <x-stat-card title="Total Marriages" :value="$totalMarriages" icon="heart" color="rose" />
        <x-stat-card title="Total Children" :value="$totalChildren" icon="user" color="amber" />
    </div>

    <!-- Charts & Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Gender Distribution -->
        <x-card title="Gender Demographics" subtitle="Ratio of male vs female members">
            <div class="space-y-4 py-2">
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1">
                        <span class="text-slate-700 dark:text-slate-300">Male Members</span>
                        <span class="text-indigo-600 dark:text-indigo-400">{{ $genderDistribution['male'] }}</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-3 rounded-full overflow-hidden">
                        <div class="bg-indigo-600 h-full rounded-full" style="width: {{ $totalPersons > 0 ? ($genderDistribution['male'] / $totalPersons) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-bold mb-1">
                        <span class="text-slate-700 dark:text-slate-300">Female Members</span>
                        <span class="text-rose-500">{{ $genderDistribution['female'] }}</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-3 rounded-full overflow-hidden">
                        <div class="bg-rose-500 h-full rounded-full" style="width: {{ $totalPersons > 0 ? ($genderDistribution['female'] / $totalPersons) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex justify-around text-center">
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400">Living</p>
                        <p class="text-lg font-extrabold text-emerald-600 dark:text-emerald-400">{{ $livingMembers }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase font-bold text-slate-400">Deceased</p>
                        <p class="text-lg font-extrabold text-slate-500">{{ $deceasedMembers }}</p>
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Marriage Breakdown -->
        <x-card title="Marriage Types" subtitle="Customary, traditional & court unions">
            <div class="space-y-3 py-2">
                @foreach($marriageTypes as $type => $count)
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl">
                        <span class="text-xs font-bold capitalize text-slate-700 dark:text-slate-200">{{ $type }} Marriage</span>
                        <span class="px-2.5 py-1 text-xs font-extrabold bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-300 rounded-lg">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>

        <!-- Upcoming Birthdays -->
        <x-card title="Upcoming Birthdays" subtitle="Family members celebrating soon">
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($upcomingBirthdays as $person)
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-300 font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($person->first_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900 dark:text-white">{{ $person->full_name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $person->date_of_birth ? $person->date_of_birth->format('M d') : 'N/A' }}</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-1 bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 rounded-md">Celebration</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">No upcoming birthdays found.</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <!-- Recent System Audit & Activities -->
    <x-card title="Recent Activity Stream" subtitle="Audit records and admin actions">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-slate-400 border-b border-slate-100 dark:border-slate-800 uppercase font-bold text-[10px]">
                        <th class="py-3 px-4">User</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Subject</th>
                        <th class="py-3 px-4">IP Address</th>
                        <th class="py-3 px-4">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentActivities as $log)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="py-3 px-4"><span class="px-2 py-0.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded font-semibold">{{ $log->action }}</span></td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</td>
                            <td class="py-3 px-4 font-mono text-slate-400">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                            <td class="py-3 px-4 text-slate-400">{{ $log->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">No activity recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
