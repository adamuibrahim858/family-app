<div x-data="{ notifOpen: false }" class="relative">
    <button @click="notifOpen = !notifOpen"
            class="relative p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition flex items-center justify-center focus:outline-none"
            aria-label="Toggle Notifications">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>

        @if($unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-black text-white ring-2 ring-white dark:ring-slate-900 shadow-sm animate-pulse">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="notifOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 transform -translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 transform -translate-y-2"
         @click.away="notifOpen = false"
         class="absolute right-0 mt-3 w-80 sm:w-96 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl z-50 overflow-hidden"
         style="display: none;">
        
        <!-- Dropdown Header -->
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/80 dark:bg-slate-950/50">
            <div class="flex items-center space-x-2">
                <span class="text-xs font-extrabold text-slate-900 dark:text-white uppercase tracking-wider">Notifications</span>
                @if($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300">
                        {{ $unreadCount }} Unread
                    </span>
                @endif
            </div>

            @if($unreadCount > 0)
                <button wire:click="markAllRead" class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 hover:underline">
                    Mark all read
                </button>
            @endif
        </div>

        <!-- Recent Notifications List -->
        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($recentNotifications as $notif)
                <div class="p-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition flex items-start justify-between group {{ $notif->status === 'unread' ? 'bg-indigo-50/40 dark:bg-indigo-950/20' : '' }}">
                    <div class="space-y-0.5 flex-1 pr-2">
                        <div class="flex items-center space-x-1.5">
                            @if($notif->status === 'unread')
                                <span class="w-2 h-2 rounded-full bg-indigo-600 dark:bg-indigo-400 inline-block flex-shrink-0"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-slate-300 dark:bg-slate-700 inline-block flex-shrink-0"></span>
                            @endif
                            <p class="text-xs font-bold text-slate-900 dark:text-white line-clamp-1">
                                {{ $notif->title }}
                            </p>
                        </div>
                        <p class="text-[11px] text-slate-600 dark:text-slate-300 line-clamp-2 pl-3.5">
                            {{ $notif->body }}
                        </p>
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 pl-3.5 pt-0.5 font-medium">
                            {{ $notif->created_at->diffForHumans() }}
                        </p>
                    </div>

                    @if($notif->status === 'unread')
                        <button wire:click="markRead({{ $notif->id }})" title="Mark as read" class="text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 p-1 opacity-80 group-hover:opacity-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    @endif
                </div>
            @empty
                <div class="py-8 px-4 text-center">
                    <div class="w-10 h-10 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mb-2">
                        🔔
                    </div>
                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300">No Notifications</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">You're all caught up!</p>
                </div>
            @endforelse
        </div>

        <!-- Dropdown Footer -->
        <div class="p-2.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/80 text-center">
            <a href="{{ route('admin.communication.notifications.index') }}" wire:navigate @click="notifOpen = false" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 block py-1">
                View All Notifications →
            </a>
        </div>
    </div>
</div>
