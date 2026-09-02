<div class="w-full max-w-md space-y-8">
    <!-- Brand Header -->
    <div class="text-center space-y-3">
        <div class="inline-flex w-16 h-16 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-emerald-400 items-center justify-center text-white shadow-2xl shadow-indigo-500/40">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-white">Sign In to Admin Portal</h2>
        <p class="text-xs text-slate-400">Family Heritage & Genealogy Management System</p>
    </div>

    <!-- Login Box -->
    <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6">
        <form wire:submit="login" class="space-y-5">
            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" id="email" wire:model="email" placeholder="admin@family.org" autocomplete="email" class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-xs font-medium text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('email') <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Password</label>
                <input type="password" id="password" wire:model="password" placeholder="••••••••" autocomplete="current-password" class="w-full px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-xl text-xs font-medium text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                @error('password') <span class="text-[11px] font-semibold text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" wire:model="remember" class="rounded border-slate-700 text-indigo-600 focus:ring-indigo-500 bg-slate-800">
                    <span class="text-slate-400 font-medium">Remember me</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-600/30 transition flex items-center justify-center space-x-2">
                <span wire:loading.remove>Sign In</span>
                <span wire:loading class="animate-spin text-white">⌛ Authenticating...</span>
            </button>
        </form>
    </div>

    <p class="text-center text-[11px] text-slate-500">&copy; {{ date('Y') }} Family Heritage System. Enterprise Admin Suite.</p>
</div>
