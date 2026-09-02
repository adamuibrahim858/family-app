<div class="space-y-6" x-data="{ zoom: 1, panX: 0, panY: 0, isDragging: false, startX: 0, startY: 0 }">
    <!-- Tree Header Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Interactive Genealogy Tree</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Multi-generational lineage hierarchy with pan, zoom, expand and quick profile inspect.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button @click="zoom = Math.min(zoom + 0.15, 2)" class="px-3 py-2 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold shadow-xs">Zoom +</button>
            <button @click="zoom = Math.max(zoom - 0.15, 0.4)" class="px-3 py-2 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-bold shadow-xs">Zoom -</button>
            <button @click="zoom = 1; panX = 0; panY = 0" class="px-3 py-2 bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-slate-100 rounded-xl text-xs font-bold">Reset View</button>
            <button onclick="window.print()" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-md">Print Tree</button>
        </div>
    </div>

    <!-- Search Root Person -->
    <x-card class="!p-4 relative">
        <div class="max-w-md">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Set Tree Root Ancestor</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Type name to focus root..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            @if(count($searchResults) > 0)
                <div class="absolute z-50 left-4 right-4 mt-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-2xl divide-y divide-slate-100 dark:divide-slate-800 max-h-48 overflow-y-auto">
                    @foreach($searchResults as $person)
                        <button wire:click="selectRootPerson({{ $person->id }})" class="w-full text-left p-2.5 hover:bg-indigo-50 dark:hover:bg-indigo-950 text-xs font-bold text-slate-800 dark:text-slate-200">
                            {{ $person->full_name }} ({{ ucfirst($person->gender) }})
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </x-card>

    <!-- Canvas Container -->
    <div class="bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl p-8 overflow-hidden min-h-[600px] relative cursor-grab active:cursor-grabbing"
         @mousedown="isDragging = true; startX = $event.clientX - panX; startY = $event.clientY - panY"
         @mousemove="if(isDragging) { panX = $event.clientX - startX; panY = $event.clientY - startY; }"
         @mouseup="isDragging = false"
         @mouseleave="isDragging = false">
        
        <div class="transition-transform duration-75 origin-top" :style="`transform: translate(${panX}px, ${panY}px) scale(${zoom});`">
            @if(!empty($treeData['id']))
                <div class="flex flex-col items-center space-y-8">
                    <!-- Recursive Root Component View -->
                    @include('livewire.family-tree.node', ['node' => $treeData])
                </div>
            @else
                <p class="text-slate-500 text-center py-24 text-sm font-bold">No root person records available for tree generation.</p>
            @endif
        </div>
    </div>

    <!-- Quick Profile Inspector Modal -->
    <x-modal name="showProfileModal" title="Member Profile Summary">
        @if($selectedNodePerson)
            <div class="space-y-4 text-xs">
                <div class="flex items-center space-x-4">
                    @if($selectedNodePerson->passport)
                        <img src="{{ $selectedNodePerson->passport }}" class="w-16 h-16 rounded-full object-cover border-2 border-indigo-500">
                    @else
                        <div class="w-16 h-16 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center text-xl">
                            {{ strtoupper(substr($selectedNodePerson->first_name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $selectedNodePerson->full_name }}</h3>
                        <p class="text-slate-400 capitalize">{{ $selectedNodePerson->gender }} • {{ $selectedNodePerson->occupation ?? 'Unspecified' }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="p-2.5 bg-slate-50 dark:bg-slate-800 rounded-xl">
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Father</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $selectedNodePerson->father?->full_name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-2.5 bg-slate-50 dark:bg-slate-800 rounded-xl">
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Mother</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $selectedNodePerson->mother?->full_name ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="pt-4 flex justify-end">
                    <a href="{{ route('admin.family.persons.show', $selectedNodePerson->id) }}" wire:navigate class="px-4 py-2 bg-indigo-600 text-white font-bold rounded-xl">View Full Profile</a>
                </div>
            </div>
        @endif
    </x-modal>
</div>
