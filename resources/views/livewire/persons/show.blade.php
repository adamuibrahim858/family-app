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
                <div class="space-y-4 text-xs">
                    <!-- Father Section -->
                    <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-800 transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                Father
                            </span>
                            @if($person->father)
                                <button type="button" wire:click="openAssignModal('father')" class="px-2.5 py-1 text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/60 rounded-lg transition border border-indigo-200 dark:border-indigo-900/50">
                                    Update
                                </button>
                            @endif
                        </div>

                        @if($person->father)
                            <div class="flex items-center space-x-3">
                                @if($person->father->passport)
                                    <img src="{{ $person->father->passport }}" alt="{{ $person->father->full_name }}" class="w-12 h-12 rounded-full object-cover border-2 border-indigo-500/80 shadow-sm flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-800 text-white font-bold text-sm flex items-center justify-center shadow-sm flex-shrink-0">
                                        {{ strtoupper(substr($person->father->first_name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('admin.family.persons.show', $person->father->id) }}" wire:navigate class="font-bold text-slate-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 text-xs truncate block">
                                        {{ $person->father->full_name }}
                                    </a>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                        {{ $person->father->occupation ?? 'Unspecified' }} • {{ $person->father->age ? $person->father->age . ' yrs' : 'Age N/A' }}
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center justify-between pt-1">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-750 border border-dashed border-slate-300 dark:border-slate-700 flex items-center justify-center text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span class="text-slate-400 dark:text-slate-500 italic">No father assigned.</span>
                                </div>
                                <button type="button" wire:click="openAssignModal('father')" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-[11px] rounded-xl shadow-xs transition">
                                    Assign Father
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Mother Section -->
                    <div class="p-3.5 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-100 dark:border-slate-800 transition">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Mother
                            </span>
                            @if($person->mother)
                                <button type="button" wire:click="openAssignModal('mother')" class="px-2.5 py-1 text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 rounded-lg transition border border-rose-200 dark:border-rose-900/50">
                                    Update
                                </button>
                            @endif
                        </div>

                        @if($person->mother)
                            <div class="flex items-center space-x-3">
                                @if($person->mother->passport)
                                    <img src="{{ $person->mother->passport }}" alt="{{ $person->mother->full_name }}" class="w-12 h-12 rounded-full object-cover border-2 border-rose-500/80 shadow-sm flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-rose-500 to-rose-700 text-white font-bold text-sm flex items-center justify-center shadow-sm flex-shrink-0">
                                        {{ strtoupper(substr($person->mother->first_name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('admin.family.persons.show', $person->mother->id) }}" wire:navigate class="font-bold text-slate-900 dark:text-white hover:text-rose-600 dark:hover:text-rose-400 text-xs truncate block">
                                        {{ $person->mother->full_name }}
                                    </a>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                        {{ $person->mother->occupation ?? 'Unspecified' }} • {{ $person->mother->age ? $person->mother->age . ' yrs' : 'Age N/A' }}
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center justify-between pt-1">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-750 border border-dashed border-slate-300 dark:border-slate-700 flex items-center justify-center text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span class="text-slate-400 dark:text-slate-500 italic">No mother assigned.</span>
                                </div>
                                <button type="button" wire:click="openAssignModal('mother')" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-500 text-white font-bold text-[11px] rounded-xl shadow-xs transition">
                                    Assign Mother
                                </button>
                            </div>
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

    <!-- Reusable Parent Selection Modal -->
    <x-modal name="showParentModal" :title="($parentType && !empty($person->{$parentType . '_id'}) ? 'Update ' : 'Assign ') . ucfirst($parentType ?? 'Parent')" maxWidth="2xl">
        <div class="space-y-4">
            <!-- Context Header -->
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Select a person to assign as the <strong class="text-slate-700 dark:text-slate-200 capitalize">{{ $parentType }}</strong> of:
                </p>
                <p class="text-sm font-extrabold text-indigo-600 dark:text-indigo-400 mt-0.5">
                    {{ $person->full_name }}
                </p>
            </div>

            <!-- Search Persons Input -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" 
                       wire:model.live.debounce.300ms="parentSearch" 
                       placeholder="Search persons by name, phone, email, village..." 
                       class="w-full pl-9 pr-28 py-2 text-xs bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-none dark:text-white">
                <div wire:loading wire:target="parentSearch" class="absolute inset-y-0 right-0 pr-3 flex items-center text-xs text-indigo-500">
                    <svg class="animate-spin h-3.5 w-3.5 text-indigo-500 mr-1" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span class="text-[11px] font-semibold text-slate-400">Searching...</span>
                </div>
            </div>

            <!-- Candidate List -->
            <div class="space-y-1.5">
                <div class="flex items-center justify-between text-[10px] font-extrabold uppercase text-slate-400 tracking-wider px-1">
                    <span>Available {{ ucfirst($parentType ?? '') }} Candidates</span>
                    <span>{{ count($availableParents) }} Found</span>
                </div>

                <div class="max-h-48 overflow-y-auto space-y-1.5 pr-1">
                    @forelse($availableParents as $candidate)
                        <div wire:click="selectParent({{ $candidate->id }})" 
                             class="p-2.5 rounded-xl border transition cursor-pointer flex items-center justify-between {{ $selectedParentId === $candidate->id ? 'border-indigo-500 bg-indigo-50/70 dark:bg-indigo-950/40 ring-1 ring-indigo-500' : 'border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                            <div class="flex items-center space-x-3 min-w-0">
                                @if($candidate->passport)
                                    <img src="{{ $candidate->passport }}" alt="{{ $candidate->full_name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 dark:border-slate-700 shadow-2xs flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-indigo-700 text-white font-bold text-xs flex items-center justify-center shadow-2xs flex-shrink-0">
                                        {{ strtoupper(substr($candidate->first_name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 dark:text-white text-xs truncate">{{ $candidate->full_name }}</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                        <span class="capitalize">{{ $candidate->gender }}</span> • {{ $candidate->age ? 'Age ' . $candidate->age : 'Age N/A' }} • {{ $candidate->occupation ?? 'Unspecified' }}
                                    </p>
                                </div>
                            </div>
                            <div>
                                @if($selectedParentId === $candidate->id)
                                    <span class="px-2 py-1 text-[10px] font-extrabold bg-indigo-600 text-white rounded-lg shadow-xs flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        Selected
                                    </span>
                                @else
                                    <button type="button" class="px-2.5 py-1 text-[10px] font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 bg-slate-100 dark:bg-slate-800 rounded-lg transition">
                                        Select
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-xs text-slate-400 bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
                            No matching {{ $parentType ?? 'parent' }} candidates found. Try a different search term.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Error message if validation failed -->
            @error('selectedParentId')
                <div class="p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-900 text-rose-600 dark:text-rose-400 text-xs font-semibold flex items-center space-x-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <!-- Selected Person Details (Requirement 7) -->
            @if($selectedParentModel)
                <div class="pt-3 border-t border-slate-200 dark:border-slate-800">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Selected Person Details</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Ready to Save</span>
                    </div>

                    <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-2xl border border-slate-200 dark:border-slate-700/70 flex flex-col sm:flex-row items-center sm:items-start gap-4">
                        @if($selectedParentModel->passport)
                            <img src="{{ $selectedParentModel->passport }}" alt="{{ $selectedParentModel->full_name }}" class="w-16 h-16 rounded-full object-cover border-2 border-indigo-500 shadow-md flex-shrink-0">
                        @else
                            <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-800 text-white font-extrabold text-xl flex items-center justify-center shadow-md flex-shrink-0">
                                {{ strtoupper(substr($selectedParentModel->first_name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="flex-1 text-center sm:text-left space-y-1 w-full min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <h4 class="font-extrabold text-slate-900 dark:text-white text-sm truncate">{{ $selectedParentModel->full_name }}</h4>
                                <span class="text-[10px] font-bold capitalize px-2 py-0.5 rounded-full w-fit mx-auto sm:mx-0 {{ $selectedParentModel->gender === 'male' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' }}">
                                    {{ $selectedParentModel->gender }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 pt-2 text-[11px] text-slate-600 dark:text-slate-300">
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block">DOB / Age</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200">
                                        {{ $selectedParentModel->date_of_birth ? $selectedParentModel->date_of_birth->format('M d, Y') : 'Unknown' }}
                                        @if($selectedParentModel->age)
                                            ({{ $selectedParentModel->age }} yrs)
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block">Occupation</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $selectedParentModel->occupation ?: 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block">Location</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200 truncate block">{{ $selectedParentModel->village ?: ($selectedParentModel->state ?: 'N/A') }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block">Phone</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $selectedParentModel->phone ?: 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block">Email</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200 truncate block">{{ $selectedParentModel->email ?: 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block">Marital Status</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200 capitalize">{{ $selectedParentModel->marital_status ?: 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Modal Footer Actions -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    @if($parentType && !empty($person->{$parentType . '_id'}))
                        <button type="button" 
                                wire:click="removeParent('{{ $parentType }}')" 
                                wire:confirm="Are you sure you want to unassign this {{ $parentType }}?"
                                class="text-[11px] font-bold text-rose-600 hover:text-rose-700 dark:hover:text-rose-400 transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Unassign {{ ucfirst($parentType) }}
                        </button>
                    @endif
                </div>

                <div class="flex items-center space-x-3">
                    <button type="button" 
                            wire:click="closeParentModal" 
                            class="px-4 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition">
                        Cancel
                    </button>
                    <button type="button" 
                            wire:click="saveParent" 
                            wire:loading.attr="disabled"
                            wire:target="saveParent"
                            @if(!$selectedParentId) disabled @endif
                            class="px-5 py-2 text-xs font-bold text-white rounded-xl shadow-md transition flex items-center space-x-2 {{ !$selectedParentId ? 'bg-indigo-400 dark:bg-indigo-800 opacity-60 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-500 cursor-pointer' }}">
                        <span wire:loading.remove wire:target="saveParent">
                            {{ $parentType && !empty($person->{$parentType . '_id'}) ? 'Update ' . ucfirst($parentType) : 'Save ' . ucfirst($parentType ?? 'Parent') }}
                        </span>
                        <span wire:loading wire:target="saveParent" class="flex items-center space-x-1.5">
                            <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span>Saving...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </x-modal>
</div>

