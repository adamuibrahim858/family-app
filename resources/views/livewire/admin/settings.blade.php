<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Global Settings</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Configure system-wide application defaults, branding, and feature toggles.</p>
        </div>
        <button wire:click="openModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition">
            + Add Setting
        </button>
    </div>

    @forelse($settings as $group => $items)
        <x-card :title="ucfirst($group) . ' Settings'" :subtitle="count($items) . ' configuration entries'">
            <div class="space-y-3">
                @foreach($items as $setting)
                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl group" x-data="{ editing: false, val: '{{ addslashes($setting['value'] ?? '') }}' }">
                        <div class="flex-1">
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $setting['key'] }}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">Type: {{ $setting['type'] ?? 'string' }}</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <template x-if="!editing">
                                <span class="text-xs font-medium text-indigo-600 dark:text-indigo-400 max-w-[200px] truncate cursor-pointer" @click="editing = true" title="Click to edit">
                                    {{ $setting['value'] ?? '(empty)' }}
                                </span>
                            </template>
                            <template x-if="editing">
                                <div class="flex items-center space-x-2">
                                    <input type="text" x-model="val" class="px-3 py-1.5 bg-white dark:bg-slate-900 border border-indigo-300 dark:border-indigo-700 rounded-lg text-xs w-48 focus:ring-2 focus:ring-indigo-500">
                                    <button @click="editing = false; $wire.updateSetting('{{ $setting['key'] }}', val)" class="px-2 py-1 bg-indigo-600 text-white rounded-lg text-[10px] font-bold">Save</button>
                                    <button @click="editing = false" class="px-2 py-1 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg text-[10px] font-bold">Cancel</button>
                                </div>
                            </template>
                            <button wire:click="deleteSetting({{ $setting['id'] }})" wire:confirm="Delete this setting?" class="text-rose-400 hover:text-rose-600 opacity-0 group-hover:opacity-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-card>
    @empty
        <x-card class="text-center py-10 text-slate-400 text-xs">No settings configured. Create your first setting above.</x-card>
    @endforelse

    <!-- Add Setting Modal -->
    <x-modal name="showModal" title="Add Configuration Setting">
        <form wire:submit="saveSetting" class="space-y-4">
            <x-form.input label="Setting Key *" name="key" wire:model="key" placeholder="e.g. app.family_name, features.tree_enabled" />
            <x-form.input label="Value" name="value" wire:model="value" placeholder="Setting value" />

            <div class="grid grid-cols-2 gap-4">
                <x-form.select label="Value Type" name="type" wire:model="type">
                    <option value="string">String</option>
                    <option value="boolean">Boolean</option>
                    <option value="integer">Integer</option>
                    <option value="json">JSON</option>
                </x-form.select>
                <x-form.select label="Group" name="group" wire:model="group">
                    <option value="general">General</option>
                    <option value="branding">Branding</option>
                    <option value="features">Features</option>
                    <option value="security">Security</option>
                    <option value="notifications">Notifications</option>
                </x-form.select>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-md">Save Setting</button>
            </div>
        </form>
    </x-modal>
</div>
