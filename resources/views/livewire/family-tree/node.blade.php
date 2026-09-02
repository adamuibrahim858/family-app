<div class="flex flex-col items-center">
    <!-- Person Node Box -->
    <div wire:click="viewPersonProfile({{ $node['id'] }})" class="tree-node-card group">
        <div class="w-12 h-12 rounded-full mb-2 border-2 border-indigo-500 overflow-hidden bg-indigo-900 text-white flex items-center justify-center font-bold text-sm">
            @if(!empty($node['passport']))
                <img src="{{ $node['passport'] }}" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($node['first_name'] ?? 'P', 0, 1)) }}
            @endif
        </div>
        <span class="text-xs font-extrabold text-slate-900 dark:text-white text-center leading-tight group-hover:text-indigo-400">
            {{ $node['name'] }}
        </span>
        <span class="text-[10px] text-slate-400 capitalize mt-0.5">{{ $node['gender'] }}</span>

        @if(!empty($node['spouses']))
            <div class="mt-2 text-[9px] font-bold text-rose-400 bg-rose-950/60 px-2 py-0.5 rounded-full">
                ♥ Spouse: {{ $node['spouses'][0]['name'] }}
            </div>
        @endif
    </div>

    <!-- Children Connection Line & Subtree -->
    @if(!empty($node['children']))
        <div class="w-0.5 h-6 bg-indigo-500/40"></div>
        <div class="flex items-start space-x-6 relative pt-4 border-t border-indigo-500/40">
            @foreach($node['children'] as $childNode)
                @include('livewire.family-tree.node', ['node' => $childNode])
            @endforeach
        </div>
    @endif
</div>
