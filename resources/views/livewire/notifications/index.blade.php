<div class="space-y-6">
    <!-- Page Header & Summary Badges -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Notification Center</h1>
                <div class="flex items-center space-x-2">
                    <span class="px-2.5 py-1 rounded-full text-xs font-black bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300">
                        {{ $totalCount }} Total
                    </span>
                    @if($unreadCount > 0)
                        <span class="px-2.5 py-1 rounded-full text-xs font-black bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-300 animate-pulse">
                            {{ $unreadCount }} Unread
                        </span>
                    @endif
                </div>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">View, manage, and broadcast family heritage system alerts.</p>
        </div>

        <div class="flex items-center space-x-3">
            @if($unreadCount > 0)
                <button wire:click="markAllRead" class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Mark All Read</span>
                </button>
            @endif

            <button wire:click="openCreateModal" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Send Notification</span>
            </button>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <x-card class="!p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
            <div class="md:col-span-2 relative">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search notification title or message..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition">
                <svg class="w-4 h-4 absolute left-3 top-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div>
                <select wire:model.live="status" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition">
                    <option value="">All Statuses</option>
                    <option value="unread">Unread Notifications</option>
                    <option value="read">Read Notifications</option>
                </select>
            </div>
        </div>
    </x-card>

    <!-- Notifications Feed List -->
    <div class="space-y-3">
        @forelse($notifications as $notif)
            <div class="p-4 rounded-2xl border transition-all duration-200 flex flex-col md:flex-row md:items-center justify-between gap-4
                {{ $notif->status === 'unread' 
                    ? 'bg-indigo-50/40 dark:bg-indigo-950/20 border-indigo-200 dark:border-indigo-800/80 border-l-4 border-l-indigo-600 shadow-sm' 
                    : 'bg-white dark:bg-slate-900 border-slate-200/80 dark:border-slate-800' }}">
                
                <div class="flex items-start space-x-3.5 flex-1">
                    <div class="mt-0.5 w-9 h-9 rounded-xl flex-shrink-0 flex items-center justify-center text-sm font-bold
                        {{ $notif->status === 'unread' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/30' : 'bg-slate-100 dark:bg-slate-800 text-slate-400' }}">
                        🔔
                    </div>

                    <div class="space-y-1 flex-1">
                        <div class="flex items-center flex-wrap gap-2">
                            <span class="font-bold text-sm text-slate-900 dark:text-white">
                                {{ $notif->title }}
                            </span>
                            
                            @if($notif->status === 'unread')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-rose-100 dark:bg-rose-950 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                    ● Unread
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-800 text-slate-500 border border-slate-200 dark:border-slate-700">
                                    Read
                                </span>
                            @endif

                            @if($notif->user)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
                                    To: {{ $notif->user->name }}
                                </span>
                            @elseif($notif->person)
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-300">
                                    To: {{ $notif->person->full_name }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-blue-100 dark:bg-blue-950 text-blue-700 dark:text-blue-300">
                                    Broadcast (All)
                                </span>
                            @endif
                        </div>

                        <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2">
                            {{ $notif->body }}
                        </p>

                        <p class="text-[11px] font-medium text-slate-400 dark:text-slate-500">
                            Sent {{ $notif->created_at->diffForHumans() }} ({{ $notif->created_at->format('M d, Y @ h:i A') }})
                        </p>
                    </div>
                </div>

                <div class="flex items-center space-x-2 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100 dark:border-slate-800 justify-end">
                    <button wire:click="viewNotification({{ $notif->id }})" class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold rounded-lg text-xs transition">
                        View
                    </button>

                    @if($notif->status === 'unread')
                        <button wire:click="markRead({{ $notif->id }})" class="px-3 py-1.5 bg-emerald-50 dark:bg-emerald-950/40 hover:bg-emerald-100 dark:hover:bg-emerald-900 text-emerald-700 dark:text-emerald-400 font-bold rounded-lg text-xs transition border border-emerald-200 dark:border-emerald-800">
                            Mark Read
                        </button>
                    @else
                        <button wire:click="markUnread({{ $notif->id }})" class="px-3 py-1.5 bg-slate-50 dark:bg-slate-800/60 hover:bg-slate-100 text-slate-500 dark:text-slate-400 font-semibold rounded-lg text-xs transition border border-slate-200 dark:border-slate-700">
                            Mark Unread
                        </button>
                    @endif

                    <button wire:click="confirmDelete({{ $notif->id }})" class="p-1.5 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg transition" title="Delete Notification">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </div>
        @empty
            <x-card class="text-center py-12">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 text-xl mb-3">
                    🔔
                </div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">No Notifications Found</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">
                    {{ $search || $status ? 'No notifications match your search or filter parameters. Try clearing your filters.' : 'You have no system notifications at this time.' }}
                </p>
            </x-card>
        @endforelse
    </div>

    <div>
        {{ $notifications->links() }}
    </div>

    <!-- VIEW NOTIFICATION MODAL -->
    <x-modal name="showViewModal" title="Notification Details">
        @if($viewingNotification)
            <div class="space-y-4">
                <div class="p-4 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Title</span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase {{ $viewingNotification->status === 'unread' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' }}">
                            {{ $viewingNotification->status }}
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">
                        {{ $viewingNotification->title }}
                    </h3>
                </div>

                <div class="p-4 bg-slate-50 dark:bg-slate-800/30 rounded-xl border border-slate-200 dark:border-slate-700">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Message Content</span>
                    <p class="text-xs text-slate-800 dark:text-slate-200 whitespace-pre-line leading-relaxed">
                        {{ $viewingNotification->body }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3 bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700">
                        <span class="text-slate-400 font-medium block text-[10px] uppercase">Recipient</span>
                        <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">
                            {{ $viewingNotification->user?->name ?? ($viewingNotification->person?->full_name ?? 'Broadcast (All Users)') }}
                        </span>
                    </div>

                    <div class="p-3 bg-slate-50 dark:bg-slate-800/40 rounded-xl border border-slate-200 dark:border-slate-700">
                        <span class="text-slate-400 font-medium block text-[10px] uppercase">Sent Time</span>
                        <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">
                            {{ $viewingNotification->created_at->format('M d, Y @ h:i A') }}
                        </span>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="button" @click="show = false" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-md transition">
                        Close
                    </button>
                </div>
            </div>
        @endif
    </x-modal>

    <!-- SEND NOTIFICATION MODAL -->
    <x-modal name="showModal" title="Send System Notification">
        <form wire:submit="sendNotification" class="space-y-4">
            <x-form.input label="Notification Title *" name="title" wire:model="title" placeholder="e.g. Upcoming Annual Family Gathering" />

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5 uppercase tracking-wider">Message Body *</label>
                <textarea wire:model="body" rows="4" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Write notification message body..."></textarea>
                @error('body') <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <x-form.select label="Target Audience *" name="target" wire:model.live="target">
                <option value="all">Broadcast to All Users</option>
                <option value="user">Send to Specific User</option>
                <option value="person">Send to Specific Person Record</option>
            </x-form.select>

            @if($target === 'user')
                <x-form.select label="Select User *" name="user_id" wire:model="user_id">
                    <option value="">Choose user recipient...</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </x-form.select>
            @elseif($target === 'person')
                <x-form.select label="Select Person Record *" name="person_id" wire:model="person_id">
                    <option value="">Choose person record...</option>
                    @foreach($persons as $p)
                        <option value="{{ $p->id }}">{{ $p->full_name }}</option>
                    @endforeach
                </x-form.select>
            @endif

            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl hover:bg-slate-300 transition">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-md transition">Send Notification</button>
            </div>
        </form>
    </x-modal>

    <!-- DELETE CONFIRMATION MODAL -->
    <x-modal name="showDeleteModal" title="Delete Notification">
        <div class="space-y-4">
            <p class="text-xs text-slate-600 dark:text-slate-300">
                Are you sure you want to delete this notification? This action cannot be undone.
            </p>
            <div class="flex justify-end space-x-3 pt-2">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl hover:bg-slate-300 transition">
                    Cancel
                </button>
                <button type="button" wire:click="deleteNotification" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold rounded-xl shadow-md transition">
                    Yes, Delete Notification
                </button>
            </div>
        </div>
    </x-modal>
</div>
