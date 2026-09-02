<div class="space-y-6">

    <!-- Top Header & Actions Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Family Histories</h1>
            <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-1">Preserve and share ancestral stories, chronicles, and historical milestones.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <!-- Debounced Livewire Search -->
            <div class="relative min-w-[240px] sm:min-w-[300px]">
                <input type="text"
                       wire:model.live.debounce.400ms="search"
                       placeholder="Search by title or content..."
                       class="w-full pl-10 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-xs transition">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                @if(!empty($search))
                    <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                @endif
            </div>

            <!-- Create New History Button -->
            @if(auth()->user()->role === 'super_admin' || auth()->user()->hasPermission('histories.create') || auth()->user()->hasPermission('history.create'))
                <button wire:click="openCreateModal"
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/20 transition-all duration-200 cursor-pointer">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    + Create New History
                </button>
            @endif
        </div>
    </div>

    <!-- Cards Grid Section -->
    @if($histories->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($histories as $history)
                <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between group">
                    
                    <div>
                        <!-- History Image Banner -->
                        <div class="h-48 w-full bg-slate-100 dark:bg-slate-800 relative overflow-hidden">
                            @if($history->image)
                                <img src="{{ Storage::url($history->image) }}" 
                                     alt="{{ $history->title }}" 
                                     loading="lazy" 
                                     class="w-full h-full object-cover rounded-t-2xl group-hover:scale-105 transition-transform duration-500">
                            @else
                                <!-- Default Image Placeholder -->
                                <div class="w-full h-full bg-gradient-to-br from-indigo-950 via-slate-900 to-slate-950 flex flex-col items-center justify-center p-6 text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center mb-2 shadow-inner">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    </div>
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-indigo-400/80">Family Chronicle</span>
                                </div>
                            @endif

                            <div class="absolute top-3 right-3 bg-slate-950/70 backdrop-blur-md px-2.5 py-1 rounded-full text-[10px] font-semibold text-slate-200 border border-slate-700/50">
                                {{ $history->created_at->format('M d, Y') }}
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 sm:p-7 space-y-3">
                            @if($history->person)
                                <div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ $history->person->full_name }}
                                    </span>
                                </div>
                            @endif

                            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $history->title }}
                            </h3>

                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($history->content), 130) }}
                            </p>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="px-6 py-4 bg-slate-50/80 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-end space-x-2.5">
                        <!-- View Button -->
                        <button wire:click="openViewModal({{ $history->id }})"
                                class="inline-flex items-center px-3 py-1.5 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-lg text-xs font-semibold border border-slate-200 dark:border-slate-700 transition">
                            <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            View
                        </button>

                        <!-- Edit Button -->
                        @if(auth()->user()->role === 'super_admin' || auth()->user()->hasPermission('histories.edit') || auth()->user()->hasPermission('history.edit') || auth()->user()->hasPermission('histories.update'))
                            <button wire:click="openEditModal({{ $history->id }})"
                                    class="inline-flex items-center px-3 py-1.5 bg-indigo-50 dark:bg-indigo-950 hover:bg-indigo-100 dark:hover:bg-indigo-900 text-indigo-600 dark:text-indigo-300 rounded-lg text-xs font-semibold border border-indigo-200 dark:border-indigo-800 transition">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Edit
                            </button>
                        @endif

                        <!-- Delete Button -->
                        @if(auth()->user()->role === 'super_admin' || auth()->user()->hasPermission('histories.delete') || auth()->user()->hasPermission('history.delete'))
                            <button wire:click="confirmDelete({{ $history->id }})"
                                    class="inline-flex items-center px-3 py-1.5 bg-rose-50 dark:bg-rose-950/60 hover:bg-rose-100 dark:hover:bg-rose-900 text-rose-600 dark:text-rose-400 rounded-lg text-xs font-semibold border border-rose-200 dark:border-rose-800 transition">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Delete
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $histories->links() }}
        </div>
    @else
        <!-- Professional Empty State -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-12 text-center shadow-xs">
            <div class="w-16 h-16 rounded-3xl bg-indigo-100 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">No Family Histories Yet</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
                Start preserving your family's stories and important memories for future generations.
            </p>
            @if(auth()->user()->role === 'super_admin' || auth()->user()->hasPermission('histories.create') || auth()->user()->hasPermission('history.create'))
                <button wire:click="openCreateModal"
                        class="mt-6 inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition cursor-pointer">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    + Create First History
                </button>
            @endif
        </div>
    @endif

    <!-- CREATE / EDIT HISTORY MODAL -->
    <x-modal name="showFormModal" title="{{ $editingHistoryId ? 'Edit Family History' : 'Create Family History' }}" maxWidth="3xl">
        <form wire:submit="saveHistory" class="space-y-5">
            
            <!-- Title Field -->
            <div>
                <label for="history-title" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Title <span class="text-rose-500">*</span>
                </label>
                <input type="text"
                       id="history-title"
                       wire:model="title"
                       placeholder="e.g. Migration & Settlement of the Ancestral Compound"
                       class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                @error('title')
                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content Editor (Word-Style Rich Text Editor) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Description / Content <span class="text-rose-500">*</span>
                </label>
                
                <div wire:ignore x-data="{
                    content: @entangle('content'),
                    init() {
                        this.$refs.editor.innerHTML = this.content || '';
                        this.$watch('content', (value) => {
                            if (this.$refs.editor.innerHTML !== value) {
                                this.$refs.editor.innerHTML = value || '';
                            }
                        });
                    },
                    exec(command, value = null) {
                        document.execCommand(command, false, value);
                        this.update();
                    },
                    update() {
                        this.content = this.$refs.editor.innerHTML;
                    }
                }" class="border border-slate-300 dark:border-slate-700 rounded-xl overflow-hidden bg-white dark:bg-slate-800/80 focus-within:ring-2 focus-within:ring-indigo-500">
                    
                    <!-- Editor Word-Style Toolbar -->
                    <div class="flex flex-wrap items-center gap-1 p-2 bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs">
                        
                        <!-- Undo & Redo -->
                        <button type="button" @click="exec('undo')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Undo">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                        </button>
                        <button type="button" @click="exec('redo')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Redo">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a8 8 0 00-8 8v2m18-10l-6 6m6-6l-6-6"></path></svg>
                        </button>

                        <div class="h-4 w-px bg-slate-300 dark:bg-slate-700 mx-1"></div>

                        <!-- Bold, Italic, Underline -->
                        <button type="button" @click="exec('bold')" class="p-1.5 font-bold hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition text-xs w-7 text-center" title="Bold">B</button>
                        <button type="button" @click="exec('italic')" class="p-1.5 italic hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition text-xs w-7 text-center" title="Italic">I</button>
                        <button type="button" @click="exec('underline')" class="p-1.5 underline hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition text-xs w-7 text-center" title="Underline">U</button>

                        <div class="h-4 w-px bg-slate-300 dark:bg-slate-700 mx-1"></div>

                        <!-- Headings -->
                        <button type="button" @click="exec('formatBlock', '<h2>')" class="px-2 py-1 font-bold hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition text-[11px]" title="Heading 2">H2</button>
                        <button type="button" @click="exec('formatBlock', '<h3>')" class="px-2 py-1 font-bold hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition text-[11px]" title="Heading 3">H3</button>
                        <button type="button" @click="exec('formatBlock', '<p>')" class="px-2 py-1 font-normal hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition text-[11px]" title="Normal Text">P</button>

                        <div class="h-4 w-px bg-slate-300 dark:bg-slate-700 mx-1"></div>

                        <!-- Lists -->
                        <button type="button" @click="exec('insertUnorderedList')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Bullet List">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        <button type="button" @click="exec('insertOrderedList')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Numbered List">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h13M7 12h13M7 16h13M3 8h.01M3 12h.01M3 16h.01"></path></svg>
                        </button>

                        <div class="h-4 w-px bg-slate-300 dark:bg-slate-700 mx-1"></div>

                        <!-- Alignment -->
                        <button type="button" @click="exec('justifyLeft')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Align Left">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h14"></path></svg>
                        </button>
                        <button type="button" @click="exec('justifyCenter')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Align Center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M7 12h10M5 18h14"></path></svg>
                        </button>
                        <button type="button" @click="exec('justifyRight')" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Align Right">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M10 12h10M6 18h14"></path></svg>
                        </button>

                        <div class="h-4 w-px bg-slate-300 dark:bg-slate-700 mx-1"></div>

                        <!-- Link -->
                        <button type="button" @click="let link = prompt('Enter URL link:'); if(link) exec('createLink', link);" class="p-1.5 hover:bg-slate-200 dark:hover:bg-slate-700 rounded transition" title="Insert Link">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        </button>
                    </div>

                    <!-- Editable Content Area -->
                    <div x-ref="editor"
                         contenteditable="true"
                         @input="update()"
                         @blur="update()"
                         class="p-4 min-h-[180px] max-h-[320px] overflow-y-auto text-xs sm:text-sm text-slate-900 dark:text-slate-100 focus:outline-none leading-relaxed prose dark:prose-invert max-w-none">
                    </div>
                </div>

                @error('content')
                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Single Image Upload -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                    Associated Image (Optional)
                </label>

                <div class="space-y-3">
                    <!-- Upload Box & Preview -->
                    <div class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl">
                        
                        <!-- Preview Thumbnail -->
                        <div class="w-28 h-28 rounded-xl bg-slate-200 dark:bg-slate-700 overflow-hidden relative flex-shrink-0 border border-slate-300 dark:border-slate-600 flex items-center justify-center">
                            @if($image)
                                <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                            @elseif($existingImage)
                                <img src="{{ Storage::url($existingImage) }}" alt="Existing Image" class="w-full h-full object-cover">
                            @else
                                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            @endif

                            <!-- Loading Overlay for Image Upload -->
                            <div wire:loading wire:target="image" class="absolute inset-0 bg-slate-950/70 backdrop-blur-xs flex flex-col items-center justify-center text-white text-[10px]">
                                <svg class="animate-spin w-5 h-5 mb-1" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Uploading...
                            </div>
                        </div>

                        <!-- Upload Input Controls -->
                        <div class="flex-1 text-center sm:text-left">
                            <label for="history-image-file" class="inline-flex items-center px-4 py-2 bg-indigo-50 dark:bg-indigo-950 hover:bg-indigo-100 dark:hover:bg-indigo-900 text-indigo-600 dark:text-indigo-300 rounded-xl text-xs font-bold border border-indigo-200 dark:border-indigo-800 transition cursor-pointer">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                {{ $image || $existingImage ? 'Replace Image' : 'Choose Image File' }}
                            </label>
                            <input type="file" id="history-image-file" wire:model="image" accept="image/png, image/jpeg, image/jpg, image/webp" class="hidden">
                            <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-2">
                                Single image only. PNG, JPG, JPEG, WEBP up to 5MB.
                            </p>
                        </div>
                    </div>
                </div>
                @error('image')
                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit & Action Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="button"
                        @click="show = false"
                        class="px-4 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition">
                    Cancel
                </button>
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/30 transition">
                    <span wire:loading.remove wire:target="saveHistory">
                        {{ $editingHistoryId ? 'Update History' : 'Save History' }}
                    </span>
                    <span wire:loading wire:target="saveHistory" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ $editingHistoryId ? 'Updating...' : 'Creating...' }}
                    </span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- VIEW HISTORY MODAL -->
    <x-modal name="showViewModal" title="Family History Details" maxWidth="3xl">
        @if($selectedHistory)
            <div class="space-y-6">
                <!-- Large Image Preview -->
                @if($selectedHistory->image)
                    <div class="w-full h-64 sm:h-80 bg-slate-100 dark:bg-slate-800 rounded-2xl overflow-hidden shadow-md">
                        <img src="{{ Storage::url($selectedHistory->image) }}" alt="{{ $selectedHistory->title }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-full h-40 bg-gradient-to-br from-indigo-950 via-slate-900 to-slate-950 rounded-2xl flex items-center justify-center text-slate-400">
                        <div class="text-center">
                            <svg class="w-10 h-10 mx-auto text-indigo-400 mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            <span class="text-xs font-semibold text-slate-300">No Image Uploaded for this Record</span>
                        </div>
                    </div>
                @endif

                <!-- Metadata Row -->
                <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center space-x-4">
                        <span>Created: <strong class="text-slate-800 dark:text-slate-200">{{ $selectedHistory->created_at->format('M d, Y g:i A') }}</strong></span>
                        <span>Updated: <strong class="text-slate-800 dark:text-slate-200">{{ $selectedHistory->updated_at->format('M d, Y g:i A') }}</strong></span>
                    </div>

                    @if($selectedHistory->person)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                            Member: {{ $selectedHistory->person->full_name }}
                        </span>
                    @endif
                </div>

                <!-- History Title -->
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white leading-tight">
                    {{ $selectedHistory->title }}
                </h2>

                <!-- Full Safe HTML Content -->
                <div class="prose dark:prose-invert max-w-none text-xs sm:text-sm text-slate-800 dark:text-slate-200 leading-relaxed py-2">
                    {!! $selectedHistory->content !!}
                </div>

                <!-- Footer Close Button -->
                <div class="flex justify-end pt-2">
                    <button type="button" @click="show = false" class="px-5 py-2 bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold rounded-xl transition">
                        Close
                    </button>
                </div>
            </div>
        @endif
    </x-modal>

    <!-- DELETE CONFIRMATION MODAL -->
    <x-modal name="showDeleteModal" title="Delete Family History" maxWidth="md">
        <div class="space-y-4 text-center sm:text-left">
            <div class="w-12 h-12 rounded-full bg-rose-100 dark:bg-rose-950/80 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto sm:mx-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>

            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Are you sure you want to delete this family history?</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                    This action will delete the family history record. You can restore it if soft-delete recovery is configured.
                </p>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="button"
                        @click="show = false"
                        class="px-4 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition">
                    Cancel
                </button>
                <button type="button"
                        wire:click="deleteHistory"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-500 disabled:opacity-50 text-white rounded-xl text-xs font-bold shadow-md shadow-rose-600/30 transition">
                    <span wire:loading.remove wire:target="deleteHistory">
                        Delete
                    </span>
                    <span wire:loading wire:target="deleteHistory" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Deleting...
                    </span>
                </button>
            </div>
        </div>
    </x-modal>

</div>
