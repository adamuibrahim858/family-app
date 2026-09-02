<div class="space-y-8">
    <!-- Header Banner -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row items-center md:items-start justify-between gap-6">
        <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
            @if($person->passport)
                <img src="{{ $person->passport }}" class="w-24 h-24 rounded-full object-cover border-4 border-indigo-500 shadow-lg">
            @else
                <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-800 text-white font-extrabold text-3xl flex items-center justify-center shadow-lg">
                    {{ strtoupper(substr($person->first_name, 0, 1)) }}
                </div>
            @endif
            <div class="text-center md:text-left space-y-1">
                <div class="flex items-center justify-center md:justify-start space-x-2">
                    <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ $person->full_name }}</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold capitalize {{ $person->gender === 'male' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' }}">
                        {{ $person->gender }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $person->occupation ?? 'Unspecified Profession' }} • {{ $person->village ?? 'Village N/A' }}, {{ $person->state ?? 'State N/A' }}</p>
                <div class="flex items-center justify-center md:justify-start space-x-2 text-[11px] font-medium text-slate-400 pt-1">
                    <span>DOB: {{ $person->date_of_birth ? $person->date_of_birth->format('M d, Y') : 'Unknown' }}</span>
                    <span>•</span>
                    <span>Age: {{ $person->age ? $person->age . ' yrs' : 'N/A' }}</span>
                </div>
            </div>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.family.persons.edit', $person->id) }}" wire:navigate class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-md transition">
                Edit Profile
            </a>
            <a href="{{ route('admin.family.tree.index', ['root' => $person->id]) }}" wire:navigate class="px-4 py-2 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold rounded-xl hover:bg-slate-200 transition">
                View Tree Node
            </a>
        </div>
    </div>

    <!-- Main Grid: Demographics, Lineage, Children, Spouses -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Full Biography & Demographics -->
        <div class="lg:col-span-2 space-y-8">
            <x-card title="Biography & Historical Overview">
                <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $person->biography ?: 'No detailed biography recorded for this family member yet.' }}
                </p>
            </x-card>

            <x-card title="Extended Demographics & Medical">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Phone</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $person->phone ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Email</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $person->email ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Marital Status</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200 capitalize">{{ $person->marital_status }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Blood Group</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $person->blood_group ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Genotype</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $person->genotype ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tribe / Ethnicity</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $person->tribe ?: 'N/A' }}</span>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Right: Parents, Spouses & Descendants -->
        <div class="space-y-6">
            <x-card title="Parents & Ancestors">
                <div class="space-y-3 text-xs">
                    <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Father</span>
                        @if($person->father)
                            <a href="{{ route('admin.family.persons.show', $person->father->id) }}" wire:navigate class="font-bold text-indigo-600 dark:text-indigo-400">
                                {{ $person->father->full_name }}
                            </a>
                        @else
                            <span class="text-slate-400">Unspecified</span>
                        @endif
                    </div>
                    <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl">
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Mother</span>
                        @if($person->mother)
                            <a href="{{ route('admin.family.persons.show', $person->mother->id) }}" wire:navigate class="font-bold text-indigo-600 dark:text-indigo-400">
                                {{ $person->mother->full_name }}
                            </a>
                        @else
                            <span class="text-slate-400">Unspecified</span>
                        @endif
                    </div>
                </div>
            </x-card>

            <x-card title="Offspring / Children">
                <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @php
                        $allChildren = $person->gender === 'male' ? $person->fatheredChildren : $person->motheredChildren;
                    @endphp
                    @forelse($allChildren as $child)
                        <div class="py-2 flex items-center justify-between">
                            <a href="{{ route('admin.family.persons.show', $child->id) }}" wire:navigate class="font-bold text-slate-800 dark:text-slate-200 hover:text-indigo-600">
                                {{ $child->full_name }}
                            </a>
                            <span class="text-[10px] text-slate-400 capitalize">{{ $child->gender }}</span>
                        </div>
                    @empty
                        <p class="py-3 text-slate-400 text-center">No biological children linked yet.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
</div>
