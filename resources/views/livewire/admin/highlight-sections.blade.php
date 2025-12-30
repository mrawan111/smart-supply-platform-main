<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                @if($viewMode === 'sections')
                    <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('highlight_sections') }}</h1>
                    <p class="text-xl text-white/90">{{ translate_inc('manage_highlight_sections') }}</p>
                @else
                    <div class="flex items-center gap-4">
                        <button wire:click="backToSections" class="bg-white/20 hover:bg-white/30 p-3 rounded-xl transition">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <div>
                            <h1 class="text-5xl font-bold text-white mb-2">{{ $activeSection->title }}</h1>
                            <p class="text-xl text-white/90">{{ translate_inc('manage_section_items') }}</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-6xl">✨</div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 shadow-lg">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/20 border border-red-500 text-red-200 px-6 py-4 rounded-2xl mb-6 shadow-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Toolbar -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 mb-6 shadow-xl">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex gap-4 w-full md:w-auto">
                <!-- Search -->
                <div class="flex-1 md:w-96">
                    <input wire:model.live="search" type="text" 
                        placeholder="{{ $viewMode === 'sections' ? translate_inc('search_sections') : translate_inc('search_items') }}" 
                        class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <!-- Organization Filter (only in sections view) -->
                @if($viewMode === 'sections')
                    <div class="flex-1 md:w-64">
                        <select wire:model.live="selectedOrgFilter" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('all_organizations') }}</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name['ar'] ?? $org->name['en'] }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <!-- Add Button -->
            <button wire:click="{{ $viewMode === 'sections' ? 'openSectionModal' : 'openItemModal' }}" 
                class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white px-6 py-3 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="font-semibold">
                    {{ $viewMode === 'sections' ? translate_inc('add_section') : translate_inc('add_item') }}
                </span>
            </button>
        </div>
    </div>

    <!-- Content Area -->
    @if($viewMode === 'sections')
        <!-- ========== SECTIONS LIST ========== -->
        <div class="space-y-4">
            @forelse($sections as $section)
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex items-start justify-between gap-6">
                        <!-- Icon -->
                        <div class="w-20 h-20 rounded-xl flex items-center justify-center text-4xl flex-shrink-0" 
                            style="background: {{ $section->color }}20; color: {{ $section->color }}">
                            @if($section->icon)
                                {!! $section->icon !!}
                            @else
                                ✨
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-2 flex-wrap">
                                <h3 class="text-2xl font-bold text-white">{{ $section->title }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" 
                                    style="background: {{ $section->color }}20; color: {{ $section->color }}">
                                    {{ ucfirst(str_replace('-', ' ', $section->type)) }}
                                </span>
                            </div>

                            <!-- Organization Name -->
                            @if($section->organization)
                                <p class="text-purple-300 text-sm mb-2 flex items-center gap-2">
                                    <span>🏢</span>
                                    <span>{{ $section->organization->name['ar'] ?? $section->organization->name['en'] }}</span>
                                </p>
                            @endif

                            @if($section->title_en)
                                <p class="text-gray-400 text-sm mb-2">{{ $section->title_en }}</p>
                            @endif

                            @if($section->description)
                                <p class="text-gray-300 text-sm mb-3 line-clamp-2">{{ Str::limit($section->description, 150) }}</p>
                            @endif

                            <div class="flex flex-wrap gap-2">
                                <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-xs flex items-center gap-1">
                                    <span>📦</span>
                                    <span>{{ $section->items_count }} {{ translate_inc('items') }}</span>
                                </span>
                                <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-xs">
                                    #{{ $section->sort_order }}
                                </span>
                                @if($section->is_active)
                                    <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-xs">
                                        ✓ {{ translate_inc('active') }}
                                    </span>
                                @else
                                    <span class="bg-gray-500/20 text-gray-300 px-3 py-1 rounded-full text-xs">
                                        ⏸ {{ translate_inc('inactive') }}
                                    </span>
                                @endif
                                @if($section->show_in_header)
                                    <span class="bg-yellow-500/20 text-yellow-300 px-3 py-1 rounded-full text-xs">
                                        📌 {{ translate_inc('header') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex gap-2 flex-shrink-0">
                            <button wire:click="viewSectionItems({{ $section->id }})" 
                                class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 p-3 rounded-xl transition duration-300"
                                title="{{ translate_inc('view_items') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                            <button wire:click="toggleSectionStatus({{ $section->id }})" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-300 p-3 rounded-xl transition duration-300"
                                title="{{ $section->is_active ? translate_inc('deactivate') : translate_inc('activate') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($section->is_active)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                    @endif
                                </svg>
                            </button>
                            <button wire:click="editSection({{ $section->id }})" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300"
                                title="{{ translate_inc('edit') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="deleteSection({{ $section->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_section') }}"
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300"
                                title="{{ translate_inc('delete') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">✨</div>
                    <p class="text-gray-400 text-xl mb-2">{{ translate_inc('no_sections') }}</p>
                    <p class="text-gray-500 text-sm">{{ translate_inc('click_add_to_create_first_section') }}</p>
                </div>
            @endforelse

            @if($sections->hasPages())
                <div class="mt-6">
                    {{ $sections->links() }}
                </div>
            @endif
        </div>

    @else
        <!-- ========== ITEMS LIST ========== -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($items as $item)
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300 flex flex-col">
                    <div class="w-full h-40 bg-gradient-to-br from-purple-500 to-blue-500 rounded-xl flex items-center justify-center text-6xl overflow-hidden mb-4">
                        @if($item->image)
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title['ar'] ?? '' }}" class="w-full h-full object-cover">
                        @elseif($item->icon)
                            <div class="text-white">{!! $item->icon !!}</div>
                        @else
                            <div class="text-white">💎</div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-xl font-bold text-white flex-1">{{ $item->title['ar'] ?? $item->title['en'] }}</h3>
                            <span class="bg-blue-500/20 text-blue-300 px-2 py-1 rounded-lg text-xs ml-2 flex-shrink-0">
                                {{ ucfirst($item->position) }}
                            </span>
                        </div>

                        @if($item->subtitle && ($item->subtitle['ar'] || $item->subtitle['en']))
                            <p class="text-gray-400 text-sm mb-2">{{ $item->subtitle['ar'] ?? $item->subtitle['en'] }}</p>
                        @endif

                        @if($item->value)
                            <div class="flex items-baseline gap-2 mb-3 bg-purple-500/10 rounded-lg p-3">
                                <span class="text-3xl font-bold text-purple-400">{{ $item->value }}</span>
                                @if($item->unit)
                                    <span class="text-gray-400 text-sm">{{ $item->unit }}</span>
                                @endif
                            </div>
                        @endif

                        @if($item->description && ($item->description['ar'] || $item->description['en']))
                            <p class="text-gray-300 text-sm mb-3 line-clamp-2">{{ $item->description['ar'] ?? $item->description['en'] }}</p>
                        @endif

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-purple-500/20 text-purple-300 px-2 py-1 rounded-full text-xs">
                                #{{ $item->order }}
                            </span>
                            @if($item->is_active)
                                <span class="bg-green-500/20 text-green-300 px-2 py-1 rounded-full text-xs">
                                    ✓ {{ translate_inc('active') }}
                                </span>
                            @else
                                <span class="bg-gray-500/20 text-gray-300 px-2 py-1 rounded-full text-xs">
                                    ⏸ {{ translate_inc('inactive') }}
                                </span>
                            @endif
                            @if($item->link)
                                <a href="{{ $item->link }}" target="_blank" class="bg-blue-500/20 text-blue-300 px-2 py-1 rounded-full text-xs hover:bg-blue-500/30 flex items-center gap-1">
                                    <span>🔗</span>
                                    <span>{{ translate_inc('link') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex gap-2 pt-4 border-t border-slate-700/50">
                        <button wire:click="toggleItemStatus({{ $item->id }})" 
                            class="flex-1 bg-green-500/20 hover:bg-green-500/30 text-green-300 p-2 rounded-lg transition duration-300 text-sm">
                            {{ $item->is_active ? translate_inc('deactivate') : translate_inc('activate') }}
                        </button>
                        <button wire:click="editItem({{ $item->id }})" 
                            class="flex-1 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-2 rounded-lg transition duration-300 text-sm">
                            {{ translate_inc('edit') }}
                        </button>
                        <button wire:click="deleteItem({{ $item->id }})" 
                            wire:confirm="{{ translate_inc('confirm_delete_item') }}"
                            class="flex-1 bg-red-500/20 hover:bg-red-500/30 text-red-300 p-2 rounded-lg transition duration-300 text-sm">
                            {{ translate_inc('delete') }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">💎</div>
                    <p class="text-gray-400 text-xl mb-2">{{ translate_inc('no_items') }}</p>
                    <p class="text-gray-500 text-sm">{{ translate_inc('click_add_to_create_first_item') }}</p>
                </div>
            @endforelse
        </div>

        @if($items->hasPages())
            <div class="mt-6">
                {{ $items->links() }}
            </div>
        @endif
    @endif

    <!-- ========== SECTION MODAL ========== -->
    @if($showSectionModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEditSection ? translate_inc('edit_section') : translate_inc('add_section') }}
                    </h3>
                    <button wire:click="closeSectionModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEditSection ? 'updateSection' : 'storeSection' }}">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Organization -->
                        <div class="col-span-2">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('organization') }} *</label>
                            <select wire:model="organization_id" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">{{ translate_inc('select_organization') }}</option>
                                @foreach($organizations as $org)
                                    <option value="{{ $org->id }}">{{ $org->name['ar'] ?? $org->name['en'] }}</option>
                                @endforeach
                            </select>
                            @error('organization_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Title AR -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_ar') }} *</label>
                            <input wire:model="title" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('title') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Title EN -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_en') }}</label>
                            <input wire:model="title_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('title_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Type -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('type') }} *</label>
                            <select wire:model="type" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="stats">📊 {{ translate_inc('stats') }}</option>
                                <option value="features">⭐ {{ translate_inc('features') }}</option>
                                <option value="services">🛠️ {{ translate_inc('services') }}</option>
                                <option value="about-us">ℹ️ {{ translate_inc('about_us') }}</option>
                                <option value="achievements">🏆 {{ translate_inc('achievements') }}</option>
                                <option value="certifications">🎓 {{ translate_inc('certifications') }}</option>
                                <option value="our_vision">🔭 {{ translate_inc('our_vision') }}</option>
                            </select>
                            @error('type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Color -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('color') }} *</label>
                            <input wire:model="color" type="color" 
                                class="w-full h-12 bg-slate-700/50 border border-slate-600 rounded-xl px-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('color') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Icon -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('icon') }}</label>
                            <input wire:model="icon" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="✨">
                            @error('icon') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Sort Order -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('sort_order') }}</label>
                            <input wire:model="sort_order" type="number" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('sort_order') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description AR -->
                        <div class="col-span-2">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="description" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            @error('description') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description EN -->
                        <div class="col-span-2">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="description_en" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            @error('description_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Toggles -->
                        <div class="col-span-2 flex gap-6">
                            <div class="flex items-center">
                                <input wire:model="is_active" type="checkbox" id="section_is_active"
                                    class="w-5 h-5 bg-slate-700 border-slate-600 rounded focus:ring-2 focus:ring-purple-500">
                                <label for="section_is_active" class="ml-2 text-white">{{ translate_inc('active') }}</label>
                            </div>
                            <div class="flex items-center">
                                <input wire:model="show_in_header" type="checkbox" id="show_in_header"
                                    class="w-5 h-5 bg-slate-700 border-slate-600 rounded focus:ring-2 focus:ring-purple-500">
                                <label for="show_in_header" class="ml-2 text-white">{{ translate_inc('show_in_header') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4 mt-6">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEditSection ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeSectionModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- ========== ITEM MODAL ========== -->
    @if($showItemModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEditItem ? translate_inc('edit_item') : translate_inc('add_item') }}
                    </h3>
                    <button wire:click="closeItemModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEditItem ? 'updateItem' : 'storeItem' }}">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Title AR -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_ar') }} *</label>
                            <input wire:model="item_title_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('item_title_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Title EN -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('title_en') }}</label>
                            <input wire:model="item_title_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('item_title_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Subtitle AR -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('subtitle_ar') }}</label>
                            <input wire:model="item_subtitle_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('item_subtitle_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Subtitle EN -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('subtitle_en') }}</label>
                            <input wire:model="item_subtitle_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('item_subtitle_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Value -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('value') }}</label>
                            <input wire:model="item_value" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="1000+">
                            @error('item_value') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Unit -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('unit') }}</label>
                            <input wire:model="item_unit" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Projects">
                            @error('item_unit') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Position -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('position') }} *</label>
                            <select wire:model="item_position" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="left">⬅️ {{ translate_inc('left') }}</option>
                                <option value="center">⬆️ {{ translate_inc('center') }}</option>
                                <option value="right">➡️ {{ translate_inc('right') }}</option>
                                <option value="top">⬆️ {{ translate_inc('top') }}</option>
                                <option value="bottom">⬇️ {{ translate_inc('bottom') }}</option>
                                <option value="other">📍 {{ translate_inc('other') }}</option>
                            </select>
                            @error('item_position') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Order -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('order') }}</label>
                            <input wire:model="item_order" type="number" min="0"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('item_order') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Icon -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('icon') }}</label>
                            <input wire:model="item_icon" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="💎">
                            @error('item_icon') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Image -->
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('image') }}</label>
                            <input wire:model="item_image" type="file" accept="image/*"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('item_image') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Link -->
                        <div class="col-span-2">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('link') }}</label>
                            <input wire:model="item_link" type="url" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="https://example.com">
                            @error('item_link') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description AR -->
                        <div class="col-span-2">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="item_description_ar" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            @error('item_description_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Description EN -->
                        <div class="col-span-2">
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="item_description_en" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                            @error('item_description_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Active Toggle -->
                        <div class="col-span-2">
                            <div class="flex items-center">
                                <input wire:model="item_is_active" type="checkbox" id="item_is_active"
                                    class="w-5 h-5 bg-slate-700 border-slate-600 rounded focus:ring-2 focus:ring-purple-500">
                                <label for="item_is_active" class="ml-2 text-white">{{ translate_inc('active') }}</label>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4 mt-6">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEditItem ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeItemModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
</div>