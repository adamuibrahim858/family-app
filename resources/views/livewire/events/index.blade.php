<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Family Events & Meetings</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Schedule family reunions, funeral rites, weddings, and annual meetings.</p>
        </div>
        <button wire:click="openCreateModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Schedule Event</span>
        </button>
    </div>

    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search event title..." class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition">
            <select wire:model.live="type" class="w-full px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition">
                <option value="">All Event Types</option>
                <option value="reunion">Family Reunion</option>
                <option value="marriage">Marriage / Wedding</option>
                <option value="burial">Funeral / Burial Rites</option>
                <option value="birth">Birth Celebration</option>
                <option value="anniversary">Anniversary</option>
                <option value="other">Other Events</option>
            </select>
        </div>
    </x-card>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($events as $event)
            <x-card class="relative flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                            {{ $event->type }}
                        </span>
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wider
                                {{ $event->status === 'scheduled' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : '' }}
                                {{ $event->status === 'completed' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200 dark:border-blue-800' : '' }}
                                {{ $event->status === 'cancelled' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200 dark:border-rose-800' : '' }}">
                                {{ $event->status }}
                            </span>
                            
                            <!-- Action Dropdown / Edit & Delete Buttons -->
                            <div class="flex items-center space-x-1 pl-2 border-l border-slate-200 dark:border-slate-700">
                                <button wire:click="openEditModal({{ $event->id }})" title="Edit Event" class="p-1.5 text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $event->id }})" title="Delete Event" class="p-1.5 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-2">{{ $event->title }}</h3>
                    
                    <div class="mt-2 space-y-1 text-xs text-slate-500 dark:text-slate-400">
                        <p class="flex items-center space-x-2">
                            <span>📅 {{ $event->starts_at ? $event->starts_at->format('M d, Y @ h:i A') : 'TBD' }}</span>
                            @if($event->ends_at)
                                <span>- {{ $event->ends_at->format('M d, Y @ h:i A') }}</span>
                            @endif
                        </p>
                        <p class="flex items-center space-x-2">
                            <span>📍 {{ $event->location }}</span>
                        </p>
                    </div>
                    
                    @if($event->description)
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-3 line-clamp-2">{{ $event->description }}</p>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400">RSVP Attendance:</span>
                    <div class="flex space-x-2">
                        <button wire:click="rsvp({{ $event->id }}, 'attending')" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-lg text-[10px] shadow-xs transition">Going</button>
                        <button wire:click="rsvp({{ $event->id }}, 'declined')" class="px-3 py-1 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-lg text-[10px] transition">Can't Go</button>
                    </div>
                </div>
            </x-card>
        @empty
            <div class="col-span-2">
                <x-card class="text-center py-10 text-slate-400 text-xs">No family events scheduled.</x-card>
            </div>
        @endforelse
    </div>
    
    <div>
        {{ $events->links() }}
    </div>

    <!-- CREATE / EDIT EVENT MODAL -->
    <x-modal name="showModal" title="{{ $editingEventId ? 'Edit Family Event' : 'Schedule New Family Event' }}">
        <form wire:submit="saveEvent" class="space-y-4">
            <x-form.input label="Event Title *" name="title" wire:model="title" placeholder="e.g. 2026 Annual Heritage Gathering" />
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.select label="Event Type *" name="event_type" wire:model="event_type">
                    <option value="reunion">Family Reunion</option>
                    <option value="marriage">Marriage / Wedding</option>
                    <option value="burial">Funeral Rites</option>
                    <option value="birth">Birth Celebration</option>
                    <option value="anniversary">Anniversary</option>
                    <option value="other">Other / Executive Meeting</option>
                </x-form.select>

                <x-form.select label="Status *" name="status" wire:model="status">
                    <option value="scheduled">Scheduled</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </x-form.select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form.input type="datetime-local" label="Starts At *" name="starts_at" wire:model="starts_at" />
                <x-form.input type="datetime-local" label="Ends At" name="ends_at" wire:model="ends_at" />
            </div>

            <x-form.input label="Location / Venue *" name="location" wire:model="location" placeholder="Address or Online Meeting URL" />

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 uppercase">Description</label>
                <textarea wire:model="description" rows="3" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition" placeholder="Event details and notes..."></textarea>
                @error('description')
                    <p class="text-xs text-rose-600 dark:text-rose-400 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-300 transition">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-md transition">
                    {{ $editingEventId ? 'Update Event' : 'Schedule Event' }}
                </button>
            </div>
        </form>
    </x-modal>

    <!-- DELETE CONFIRMATION MODAL -->
    <x-modal name="showDeleteModal" title="Delete Family Event">
        <div class="space-y-4">
            <p class="text-xs text-slate-600 dark:text-slate-300">
                Are you sure you want to delete this event? This action cannot be undone.
            </p>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-300 transition">
                    Cancel
                </button>
                <button type="button" wire:click="deleteEvent" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow-md transition">
                    Yes, Delete Event
                </button>
            </div>
        </div>
    </x-modal>
</div>
