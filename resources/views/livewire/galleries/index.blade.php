<div class="space-y-6">

    <!-- Top Header & Actions Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Media Gallery</h1>
            <p class="text-xs md:text-sm text-slate-500 dark:text-slate-400 mt-1">Multi-upload photo collections & ancestral media albums.</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <!-- Search Bar -->
            <div class="relative min-w-[240px] sm:min-w-[280px]">
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Search gallery title or owner..."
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

            <!-- Create Album Button -->
            <button wire:click="openUploadModal"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/20 transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                + Create Album
            </button>
        </div>
    </div>

    <!-- Gallery Responsive Grid View -->
    @if($galleries->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($galleries as $gallery)
                @php
                    $imagesCount = count($gallery->images_list);
                    $coverUrl = $gallery->cover_photo_url;
                @endphp
                <div wire:key="gallery-card-{{ $gallery->id }}"
                     class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between group">
                    
                    <div>
                        <!-- Cover Image Banner -->
                        <div class="h-52 w-full bg-slate-100 dark:bg-slate-800 relative overflow-hidden cursor-pointer"
                             wire:click="openGalleryModal({{ $gallery->id }})">
                            @if($coverUrl)
                                <img src="{{ $coverUrl }}" 
                                     alt="{{ $gallery->title }}" 
                                     loading="lazy" 
                                     class="w-full h-full object-cover rounded-t-2xl group-hover:scale-105 transition-transform duration-500">
                            @else
                                <!-- Default Camera Placeholder -->
                                <div class="w-full h-full bg-gradient-to-br from-indigo-950 via-slate-900 to-slate-950 flex flex-col items-center justify-center p-6 text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center mb-2 shadow-inner">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </div>
                                    <span class="text-[10px] uppercase font-bold tracking-widest text-indigo-400/80">Photo Album</span>
                                </div>
                            @endif

                            <!-- Image Count Badge -->
                            <div class="absolute top-3 right-3 bg-slate-950/75 backdrop-blur-md px-3 py-1 rounded-full text-[11px] font-bold text-white border border-slate-700/50 flex items-center space-x-1 shadow-md">
                                <span>📷</span>
                                <span>{{ $imagesCount }} {{ Str::plural('Image', $imagesCount) }}</span>
                            </div>
                        </div>

                        <!-- Card Body Content -->
                        <div class="p-6 space-y-2">
                            @if($gallery->person)
                                <div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ $gallery->person->full_name }}
                                    </span>
                                </div>
                            @endif

                            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white line-clamp-1 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors cursor-pointer"
                                wire:click="openGalleryModal({{ $gallery->id }})">
                                {{ $gallery->title }}
                            </h3>

                            @if($gallery->description)
                                <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                    {{ $gallery->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Card Actions & Date Footer -->
                    <div class="px-6 py-4 bg-slate-50/80 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                        <span class="text-[11px] font-medium text-slate-400">
                            {{ $gallery->created_at->format('M d, Y') }}
                        </span>

                        <div class="flex items-center space-x-2">
                            <!-- View Gallery Button -->
                            <button wire:click="openGalleryModal({{ $gallery->id }})"
                                    class="inline-flex items-center px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold shadow-xs transition">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View Gallery
                            </button>

                            <!-- Delete Button -->
                            @if(auth()->user()->role === 'super_admin' || auth()->user()->hasPermission('galleries.delete') || auth()->user()->hasPermission('gallery.delete'))
                                <button wire:click="deleteGallery({{ $gallery->id }})"
                                        wire:confirm="Are you sure you want to delete this media album?"
                                        class="p-1.5 text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 rounded-lg transition"
                                        title="Delete Album">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-4">
            {{ $galleries->links() }}
        </div>
    @else
        <!-- Professional Empty State -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-3xl p-12 text-center shadow-xs">
            <div class="w-16 h-16 rounded-3xl bg-indigo-100 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">No Media Galleries Available</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
                Create photo albums to organize and showcase family milestones, events, and historical collections.
            </p>
            <button wire:click="openUploadModal"
                    class="mt-6 inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-indigo-500/20 transition cursor-pointer">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                + Create First Album
            </button>
        </div>
    @endif


    <!-- FULLSCREEN GALLERY VIEWER / CAROUSEL LIGHTBOX MODAL -->
    <template x-teleport="body">
        <div x-data="{
                currentIndex: @entangle('currentImageIndex'),
                images: @entangle('activeImages'),
                show: @entangle('showGalleryModal').live,
                touchStartX: 0,
                touchEndX: 0,
                next() {
                    if (!this.images || !this.images.length) return;
                    this.currentIndex = (this.currentIndex + 1) % this.images.length;
                    this.preloadAdjacent();
                },
                prev() {
                    if (!this.images || !this.images.length) return;
                    this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                    this.preloadAdjacent();
                },
                goTo(index) {
                    if (index >= 0 && index < this.images.length) {
                        this.currentIndex = index;
                        this.preloadAdjacent();
                    }
                },
                preloadAdjacent() {
                    if (!this.images || this.images.length < 2) return;
                    let n = (this.currentIndex + 1) % this.images.length;
                    let p = (this.currentIndex - 1 + this.images.length) % this.images.length;
                    if (this.images[n]) (new Image()).src = this.images[n];
                    if (this.images[p]) (new Image()).src = this.images[p];
                },
                handleKeydown(e) {
                    if (!this.show) return;
                    if (e.key === 'ArrowRight') this.next();
                    if (e.key === 'ArrowLeft') this.prev();
                    if (e.key === 'Escape') $wire.closeGalleryModal();
                },
                handleTouchStart(e) {
                    this.touchStartX = e.changedTouches[0].screenX;
                },
                handleTouchEnd(e) {
                    this.touchEndX = e.changedTouches[0].screenX;
                    let diff = this.touchEndX - this.touchStartX;
                    if (diff < -40) this.next();
                    if (diff > 40) this.prev();
                }
            }"
             @keydown.window="handleKeydown($event)"
             x-show="show"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[99999] overflow-hidden bg-slate-950/95 backdrop-blur-md flex flex-col justify-between p-4 md:p-6"
             style="display: none;">

            <!-- Header Controls & Gallery Info -->
            <div class="flex items-center justify-between text-white border-b border-slate-800/80 pb-4 z-10">
                <div class="min-w-0 pr-4">
                    <h2 class="text-base sm:text-lg font-bold tracking-tight text-white truncate max-w-xl">
                        {{ $selectedGallery->title ?? 'Media Album' }}
                    </h2>
                    <div class="flex items-center space-x-3 text-xs text-slate-400 mt-0.5">
                        @if($selectedGallery && $selectedGallery->person)
                            <span class="truncate">Owner: <strong class="text-slate-200">{{ $selectedGallery->person->full_name }}</strong></span>
                        @endif
                        @if($selectedGallery)
                            <span class="flex-shrink-0">• {{ count($activeImages) }} {{ Str::plural('Photo', count($activeImages)) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Close Lightbox Button -->
                <button wire:click="closeGalleryModal"
                        class="p-2 text-slate-400 hover:text-white bg-slate-900/80 hover:bg-slate-800 border border-slate-800 rounded-xl transition cursor-pointer flex-shrink-0"
                        title="Close (Esc)">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Main Lightbox Display Area with Touch Support -->
            <div class="relative flex-1 flex items-center justify-center my-3 overflow-hidden"
                 @touchstart="handleTouchStart($event)"
                 @touchend="handleTouchEnd($event)">

                <!-- Active Gallery Images Present -->
                <template x-if="images && images.length > 0">
                    <div class="relative w-full h-full flex flex-col items-center justify-center">
                        
                        <!-- Previous Image Navigation Button -->
                        <button @click="prev()"
                                class="absolute left-2 sm:left-6 top-1/2 -translate-y-1/2 z-20 p-3 sm:p-4 bg-slate-900/80 hover:bg-indigo-600 text-white rounded-2xl border border-slate-800 hover:border-indigo-500 transition shadow-2xl backdrop-blur-md cursor-pointer group"
                                title="Previous Image (Left Arrow)">
                            <svg class="w-6 h-6 transform group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                        </button>

                        <!-- Main Image Render -->
                        <div class="relative max-h-[55vh] sm:max-h-[60vh] max-w-[75vw] sm:max-w-[70vw] flex items-center justify-center p-4 sm:p-8">
                            <img :src="images[currentIndex]"
                                 :key="currentIndex"
                                 alt="Gallery Image"
                                 class="max-h-[55vh] sm:max-h-[60vh] max-w-[75vw] sm:max-w-[70vw] object-contain rounded-2xl shadow-2xl border border-slate-800/60 transition-all duration-300 p-2 bg-slate-900/40"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511895426328-dc8714191300';">
                        </div>

                        <!-- Next Image Navigation Button -->
                        <button @click="next()"
                                class="absolute right-2 sm:right-6 top-1/2 -translate-y-1/2 z-20 p-3 sm:p-4 bg-slate-900/80 hover:bg-indigo-600 text-white rounded-2xl border border-slate-800 hover:border-indigo-500 transition shadow-2xl backdrop-blur-md cursor-pointer group"
                                title="Next Image (Right Arrow)">
                            <svg class="w-6 h-6 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <!-- Active Image Counter Badge -->
                        <div class="mt-2 inline-flex items-center px-4 py-1 rounded-full bg-slate-900/90 border border-slate-800 text-xs font-bold text-slate-200 tracking-wider">
                            <span x-text="(currentIndex + 1) + ' / ' + images.length"></span>
                        </div>
                    </div>
                </template>

                <!-- Empty Gallery Fallback State -->
                <template x-if="!images || images.length === 0">
                    <div class="text-center p-8 bg-slate-900/60 rounded-3xl border border-slate-800 max-w-md mx-auto">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-950 text-indigo-400 flex items-center justify-center mx-auto mb-3 border border-indigo-800">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-base font-bold text-white">No images available</h3>
                        <p class="text-xs text-slate-400 mt-1">This gallery does not contain any images yet.</p>
                        <button wire:click="closeGalleryModal" class="mt-5 px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition">
                            Close Viewer
                        </button>
                    </div>
                </template>
            </div>

            <!-- Bottom Thumbnails Strip -->
            <template x-if="images && images.length > 1">
                <div class="border-t border-slate-800/80 pt-2">
                    <div class="flex items-center justify-center gap-2 overflow-x-auto py-1 px-2 max-w-full">
                        <template x-for="(img, idx) in images" :key="idx">
                            <button @click="goTo(idx)"
                                    wire:key="thumb-item"
                                    class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden flex-shrink-0 transition-all duration-200 border-2 cursor-pointer focus:outline-none"
                                    :class="currentIndex === idx ? 'border-indigo-500 scale-105 opacity-100 ring-2 ring-indigo-500/50 shadow-lg shadow-indigo-500/20' : 'border-slate-800 opacity-50 hover:opacity-100 hover:border-slate-600'">
                                <img :src="img" alt="Thumbnail" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </template>

    <!-- Upload Album Modal -->
    <x-modal name="showUploadModal" title="Create Media Album" maxWidth="2xl">
        <form wire:submit="saveGallery" class="space-y-4">
            <x-form.select label="Owner Person *" name="person_id" wire:model="person_id">
                <option value="">Select Person...</option>
                @foreach($persons as $p)
                    <option value="{{ $p->id }}">{{ $p->full_name }}</option>
                @endforeach
            </x-form.select>

            <x-form.input label="Album Title *" name="title" wire:model="title" placeholder="e.g. 50th Wedding Anniversary" />
            
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 uppercase">Album Description</label>
                <textarea wire:model="description" rows="3" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 uppercase">Select Multiple Photos</label>
                <input type="file" wire:model="photos" multiple class="block w-full text-xs text-slate-500 border border-slate-300 dark:border-slate-700 rounded-xl p-2 bg-slate-50 dark:bg-slate-800">
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="button" @click="show = false" class="px-4 py-2 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl transition">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-xl shadow-md transition">Upload Album</button>
            </div>
        </form>
    </x-modal>

</div>
