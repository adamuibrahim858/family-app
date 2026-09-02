@props(['label' => null, 'name', 'type' => 'text', 'placeholder' => ''])

<div>
    @if($label)
        <label for="{{ $name }}" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5 uppercase tracking-wider">{{ $label }}</label>
    @endif
    <input type="{{ $type }}" 
           id="{{ $name }}"
           placeholder="{{ $placeholder }}"
           {{ $attributes->merge(['class' => 'w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all']) }}>
    @error($name)
        <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span>
    @enderror
</div>
