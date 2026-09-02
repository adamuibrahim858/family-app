@props([
    'title',
    'value',
    'icon' => 'user',
    'trend' => null,
    'trendUp' => true,
    'color' => 'indigo',
])

@php
$colorClasses = match($color) {
    'emerald' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20',
    'rose' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20',
    'amber' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
    'blue' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20',
    default => 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20',
};
@endphp

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 flex items-center justify-between transition-all duration-300 hover:shadow-md">
    <div>
        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ $title }}</p>
        <h4 class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ $value }}</h4>
        @if($trend)
            <div class="flex items-center mt-2 text-[11px] font-bold {{ $trendUp ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                <span>{{ $trendUp ? '↑' : '↓' }} {{ $trend }}</span>
                <span class="text-slate-400 font-normal ml-1">vs last month</span>
            </div>
        @endif
    </div>
    <div class="w-12 h-12 rounded-2xl flex items-center justify-center border {{ $colorClasses }}">
        @if($icon === 'user')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        @elseif($icon === 'heart')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        @elseif($icon === 'calendar')
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 0v4m-9 4h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 00-2-2z"></path></svg>
        @endif
    </div>
</div>
