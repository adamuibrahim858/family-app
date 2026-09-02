<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Marriages & Family Bonds</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Record customary, traditional, religious and court marriage contracts.</p>
        </div>
        <button wire:click="openCreateModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Record New Marriage</span>
        </button>
    </div>

    <!-- Filters -->
    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search spouse names..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
            <select wire:model.live="marriage_type" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Marriage Types</option>
                <option value="traditional">Traditional</option>
                <option value="court">Court Marriage</option>
                <option value="religious">Religious / Church / Nikkah</option>
                <option value="customary">Customary Law</option>
            </select>
            <select wire:model.live="status" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white">
                <option value="">All Statuses</option>
                <option value="in_marriage">In Marriage (Active)</option>
                <option value="in_divorce">Divorced</option>
                <option value="widowed">Widowed</option>
            </select>
        </div>
    </x-card>

    <!-- Marriages Table -->
    <x-card class="!p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-500 dark:text-slate-400 uppercase font-bold border-b border-slate-200 dark:border-slate-800">
                    <tr>
                        <th class="py-3.5 px-4">Husband</th>
                        <th class="py-3.5 px-4">Wife</th>
                        <th class="py-3.5 px-4">Type & Status</th>
                        <th class="py-3.5 px-4">Marriage Date & Place</th>
                        <th class="py-3.5 px-4">Offspring / Children</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($marriages as $m)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-4 font-bold text-indigo-600 dark:text-indigo-400">
                                {{ $m->husband?->person?->full_name ?? 'Unspecified' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-rose-600 dark:text-rose-400">
                                {{ $m->wife?->person?->full_name ?? 'Unspecified' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300 capitalize">
                                    {{ $m->marriage_type }}
                                </span>
                                <span class="block text-[10px] text-slate-400 mt-0.5 capitalize">{{ str_replace('_', ' ', $m->status) }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                <p>{{ $m->marriage_date ? $m->marriage_date->format('M d, Y') : 'Date N/A' }}</p>
                                <p class="text-[10px] text-slate-400">{{ $m->marriage_place ?? 'Location N/A' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 bg-emerald-100 dark:bg-emerald-950 text-emerald-600 font-extrabold rounded-md text-[10px]">
                                        {{ $m->children->count() }} Children
                                    </span>
                                    <button wire:click="openAddChildModal({{ $m->id }})" class="text-[10px] font-bold text-indigo-600 hover:underline">+ Add Child</button>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if($m->marriage_certificate)
                                    <a href="{{ $m->marriage_certificate }}" target="_blank" class="text-indigo-600 font-bold hover:underline mr-2">Certificate</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No marriage records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $marriages->links() }}
        </div>
    </x-card>

    <!-- Create Marriage Modal -->
    <x-modal name="showModal" title="Record Marriage Contract">
        <form wire:submit="saveMarriage" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form.select label="Husband *" name="husband_id" wire:model="husband_id">
                    <option value="">Select Husband...</option>
                    @foreach($husbands as $h)
                        <option value="{{ $h->id }}">{{ $h->person?->full_name }}</option>
                    @endforeach
                </x-form.select>

                <x-form.select label="Wife *" name="wife_id" wire:model="wife_id">
                    <option value="">Select Wife...</option>
                    @foreach($wives as $w)
                        <option value="{{ $w->id }}">{{ $w->person?->full_name }}</option>
                    @endforeach
                </x-form.select>

                <x-form.select label="Marriage Type *" name="type" wire:model="type">
                    <option value="traditional">Traditional</option>
                    <option value="court">Court Marriage</option>
                    <option value="religious">Religious (Church / Nikkah)</option>
                    <option value="customary">Customary Law</option>
                </x-form.select>

                <x-form.select label="Status *" name="marriage_status" wire:model="marriage_status">
                    <option value="in_marriage">In Marriage</option>
                    <option value="in_divorce">Divorced</option>
                    <option value="widowed">Widowed</option>
                </x-form.select>

                <x-form.input type="date" label="Marriage Date" name="marriage_date" wire:model="marriage_date" />
                <x-form.input label="Marriage Location / Venue" name="marriage_place" wire:model="marriage_place" placeholder="City / Church / Court" />
                <x-form.input type="number" step="0.01" label="Dowry / Bride Price (₦)" name="dowry" wire:model="dowry" placeholder="0.00" />
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5 uppercase">Marriage Certificate</label>
                    <input type="file" wire:model="certificate" class="block w-full text-xs text-slate-500">
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-md">Save Union</button>
            </div>
        </form>
    </x-modal>

    <!-- Add Child Modal -->
    <x-modal name="showChildModal" title="Link Child to Marriage Union">
        <form wire:submit="saveChild" class="space-y-4">
            <x-form.select label="Select Person (Child) *" name="selectedChildPersonId" wire:model="selectedChildPersonId">
                <option value="">Select Child Person...</option>
                @foreach($unlinkedPersons as $p)
                    <option value="{{ $p->id }}">{{ $p->full_name }} ({{ $p->gender }})</option>
                @endforeach
            </x-form.select>

            <x-form.input type="number" label="Birth Order Position" name="birth_order" wire:model="birth_order" placeholder="1" />

            <div class="flex space-x-6 pt-2">
                <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                    <input type="checkbox" wire:model="wedlock" class="rounded border-slate-300 text-indigo-600">
                    <span>Born in Wedlock</span>
                </label>
                <label class="flex items-center space-x-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                    <input type="checkbox" wire:model="adopted" class="rounded border-slate-300 text-indigo-600">
                    <span>Adopted Child</span>
                </label>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-xl">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl shadow-md">Link Child</button>
            </div>
        </form>
    </x-modal>
</div>
