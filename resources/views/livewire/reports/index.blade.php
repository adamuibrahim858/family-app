<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Reports & Data Exports</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Generate structured reports on persons, marriages, births, deaths, events and system audit.</p>
        </div>
    </div>

    <!-- Report Selector -->
    <x-card title="Select Report Type">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
            @foreach(['persons' => 'Persons & Lineage', 'marriages' => 'Marriages & Unions', 'births' => 'Birth Statistics', 'deaths' => 'Deceased Members', 'events' => 'Events & Attendance', 'audit' => 'System Audit'] as $key => $label)
                <button wire:click="$set('selectedReport', '{{ $key }}')"
                    class="p-3 rounded-xl text-xs font-bold border-2 transition-all duration-200 text-center
                    {{ $selectedReport === $key ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 shadow-md' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:border-indigo-300' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="flex items-center space-x-3 mt-6">
            <button wire:click="generateReport" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Generate Report</span>
            </button>
            @if($loaded)
                <button wire:click="exportCsv" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span>Export CSV</span>
                </button>
            @endif
        </div>
    </x-card>

    <!-- Loading -->
    <div wire:loading wire:target="generateReport" class="w-full bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-300 text-xs text-center py-3 rounded-xl font-bold animate-pulse">
        Generating report data...
    </div>

    <!-- Report Output Table -->
    @if($loaded && !empty($reportData))
        <x-card :title="$reportData['title']" :subtitle="count($reportData['data']) . ' records found'">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase font-bold border-b border-slate-200 dark:border-slate-800">
                        <tr>
                            @foreach($reportData['columns'] as $col)
                                <th class="py-3 px-4">{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($reportData['data'] as $row)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                                @foreach($row as $cell)
                                    <td class="py-2.5 px-4 text-slate-700 dark:text-slate-300">{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($reportData['columns']) }}" class="py-8 text-center text-slate-400">No data available for this report.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
</div>
