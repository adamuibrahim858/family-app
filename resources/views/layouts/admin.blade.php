<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full" x-data x-init="$store.theme.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Admin Portal' }} - {{ config('app.name', 'Family Heritage System') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 flex flex-col min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Toast Notifications Stack -->
    <div class="fixed top-5 right-5 z-50 flex flex-col space-y-3 max-w-sm w-full pointer-events-none">
        <template x-for="t in $store.toast.toasts" :key="t.id">
            <div class="pointer-events-auto flex items-center justify-between p-4 rounded-xl shadow-xl text-sm font-medium transition-all duration-300 transform translate-y-0"
                 :class="{
                     'bg-emerald-600 text-white': t.type === 'success',
                     'bg-rose-600 text-white': t.type === 'error',
                     'bg-amber-500 text-white': t.type === 'warning',
                     'bg-indigo-600 text-white': t.type === 'info'
                 }">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span x-text="t.message"></span>
                </div>
                <button @click="$store.toast.remove(t.id)" class="ml-4 opacity-75 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </template>
    </div>

    <div class="flex h-screen overflow-hidden">

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>

        <!-- Sidebar Navigation Component -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
               class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 shadow-2xl border-r border-slate-800">
            
            <!-- Brand Logo -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800 bg-slate-950/50">
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-emerald-400 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-white block leading-tight">Heritage Admin</span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-400">Genealogy Portal</span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
                <!-- Dashboard Section -->
                <div>
                    <a href="{{ route('admin.dashboard') }}" wire:navigate 
                       class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Dashboard
                    </a>
                </div>

                <!-- Family Module -->
                <div x-data="{ open: true }">
                    <div class="px-4 text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 flex items-center justify-between cursor-pointer" @click="open = !open">
                        <span>Family Records</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    <div x-show="open" class="space-y-1 pl-2">
                        <a href="{{ route('admin.family.persons.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.family.persons*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.family.persons*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Persons
                        </a>
                        <a href="{{ route('admin.family.husbands.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.family.husbands*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.family.husbands*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Husbands
                        </a>
                        <a href="{{ route('admin.family.wives.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.family.wives*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.family.wives*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Wives
                        </a>
                        <a href="{{ route('admin.family.marriages.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.family.marriages*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.family.marriages*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Marriages
                        </a>
                        <a href="{{ route('admin.family.children.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.family.children*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.family.children*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Children
                        </a>
                        <a href="{{ route('admin.family.tree.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.family.tree*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.family.tree*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Interactive Tree
                        </a>
                    </div>
                </div>

                <!-- Content Module -->
                <div x-data="{ open: true }">
                    <div class="px-4 text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 flex items-center justify-between cursor-pointer" @click="open = !open">
                        <span>Heritage Content</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    <div x-show="open" class="space-y-1 pl-2">
                        <a href="{{ route('admin.content.histories.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.content.histories*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.content.histories*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Family Histories
                        </a>
                        <a href="{{ route('admin.content.galleries.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.content.galleries*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.content.galleries*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Media Galleries
                        </a>
                        <a href="{{ route('admin.content.documentaries.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.content.documentaries*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.content.documentaries*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Documentaries
                        </a>
                    </div>
                </div>

                <!-- Communication -->
                <div x-data="{ open: true }">
                    <div class="px-4 text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 flex items-center justify-between cursor-pointer" @click="open = !open">
                        <span>Communication</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    <div x-show="open" class="space-y-1 pl-2">
                        <a href="{{ route('admin.communication.events.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.communication.events*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.communication.events*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Events & RSVPs
                        </a>
                        <a href="{{ route('admin.communication.notifications.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.communication.notifications*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.communication.notifications*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Broadcast Notifications
                        </a>
                    </div>
                </div>

                <!-- Reports & Administration -->
                <div x-data="{ open: true }">
                    <div class="px-4 text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 flex items-center justify-between cursor-pointer" @click="open = !open">
                        <span>Administration & System</span>
                        <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    <div x-show="open" class="space-y-1 pl-2">
                        <a href="{{ route('admin.reports.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.reports*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.reports*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Reports & Exports
                        </a>
                        <a href="{{ route('admin.admin.users.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.admin.users*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.admin.users*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            System Users
                        </a>
                        <a href="{{ route('admin.admin.roles.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.admin.roles*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.admin.roles*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Roles
                        </a>
                        <a href="{{ route('admin.admin.permissions.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.admin.permissions*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.admin.permissions*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Permission Matrix
                        </a>
                        <a href="{{ route('admin.admin.audit-logs.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.admin.audit-logs*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.admin.audit-logs*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Audit Logs
                        </a>
                        <a href="{{ route('admin.admin.activity-logs.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.admin.activity-logs*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.admin.activity-logs*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Activity Logs
                        </a>
                        <a href="{{ route('admin.admin.settings.index') }}" wire:navigate class="flex items-center px-3 py-2.5 text-xs font-medium rounded-lg transition-colors {{ request()->routeIs('admin.admin.settings*') ? 'bg-indigo-900/40 text-indigo-300 font-bold border-l-2 border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-slate-800/40' }}">
                            <span class="w-2 h-2 rounded-full mr-3 {{ request()->routeIs('admin.admin.settings*') ? 'bg-indigo-400' : 'bg-slate-600' }}"></span>
                            Global Settings
                        </a>
                    </div>
                </div>
            </nav>

            <!-- User Footer Profile Card -->
            <div class="p-4 border-t border-slate-800 bg-slate-950/60 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@family.org' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- Top Header Navigation -->
            <header class="h-20 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between px-6 z-30 shadow-xs">
                
                <!-- Left: Sidebar Toggle & Breadcrumb -->
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-700 dark:hover:text-slate-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    
                    <div class="hidden sm:flex items-center space-x-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                        <span>Portal</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-indigo-600 dark:text-indigo-400 font-bold capitalize">{{ request()->segment(2) ?? 'Dashboard' }}</span>
                        @if(request()->segment(3))
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            <span class="text-slate-800 dark:text-slate-200 capitalize">{{ request()->segment(3) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Right Header Actions -->
                <div class="flex items-center space-x-4">
                    
                    <!-- Global Search Button / Live Search Modal -->
                    <div x-data="{ searchOpen: false }" class="relative">
                        <button @click="searchOpen = true" class="flex items-center space-x-2 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-3 py-2 rounded-xl text-xs font-medium hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <span class="hidden md:inline">Search genealogy...</span>
                            <kbd class="hidden md:inline-block px-1.5 py-0.5 text-[10px] bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded shadow-2xs">⌘K</kbd>
                        </button>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button @click="$store.theme.toggle()" class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                        <template x-if="!$store.theme.dark">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        </template>
                        <template x-if="$store.theme.dark">
                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </template>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div x-data="{ notifOpen: false }" class="relative">
                        <button @click="notifOpen = !notifOpen" class="relative p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white dark:ring-slate-900"></span>
                        </button>
                        <div x-show="notifOpen" @click.away="notifOpen = false" class="absolute right-0 mt-3 w-80 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl py-3 z-50">
                            <div class="px-4 pb-2 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">Notifications</span>
                                <span class="text-[10px] bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-300 font-bold px-2 py-0.5 rounded-full">New</span>
                            </div>
                            <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                                <div class="p-3 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">New Family Event Scheduled</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Annual Family Reunion set for Dec 2026.</p>
                                </div>
                                <div class="p-3 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">Marriage Record Added</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Chief Adewale linked with Funke Adeyemi.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Dropdown -->
                    <div x-data="{ profileOpen: false }" class="relative">
                        <button @click="profileOpen = !profileOpen" class="flex items-center space-x-3 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-indigo-800 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="hidden md:inline text-xs font-bold text-slate-700 dark:text-slate-200">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="profileOpen" @click.away="profileOpen = false" class="absolute right-0 mt-3 w-56 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl py-2 z-50 text-xs">
                            <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                                <p class="font-bold text-slate-900 dark:text-white">{{ auth()->user()->name ?? 'System Admin' }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email ?? 'admin@family.org' }}</p>
                            </div>
                            <a href="{{ route('admin.admin.settings.index') }}" wire:navigate class="block px-4 py-2 text-slate-700 dark:text-slate-300 hover:bg-indigo-50 dark:hover:bg-indigo-950 hover:text-indigo-600">Settings & Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950 font-bold">Logout</button>
                            </form>
                        </div>
                    </div>

                </div>
            </header>

            <!-- Main Dynamic Slot -->
            <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-slate-50 dark:bg-slate-950">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="h-12 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 flex items-center justify-between px-6 text-[11px] text-slate-500">
                <p>&copy; {{ date('Y') }} Family Heritage & Genealogy Management System. All rights reserved.</p>
                <div class="flex space-x-4">
                    <span>Version 1.0.0</span>
                    <span>•</span>
                    <span class="text-emerald-500 font-semibold">Livewire 3 SPA</span>
                </div>
            </footer>
        </div>
    </div>

    @livewireScripts
</body>
</html>
