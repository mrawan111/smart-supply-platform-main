<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('brands_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_brands') }}</p>
            </div>
            <div class="text-6xl">🏢</div>
        </div>
    </div>

    <!-- Controls Bar -->
    <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 mb-6 shadow-xl">
        <div class="flex items-center justify-between gap-4">
            <!-- Search -->
            <div class="flex-1">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_brand') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
            
            <!-- Add Button -->
            <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white px-6 py-3 rounded-xl transition duration-300 shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="font-semibold">{{ translate_inc('add_brand') }}</span>
            </button>
        </div>

        @if (session()->has('message'))
            <div class="mt-4 bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl">
                {{ session('message') }}
            </div>
        @endif
    </div>

    <!-- Brands Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($brands as $brand)
            @php
                $name = is_string($brand->name) ? json_decode($brand->name, true) : $brand->name;
                $description = is_string($brand->description) ? json_decode($brand->description, true) : $brand->description;
            @endphp
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300 relative">
                <!-- Status Badge -->
                <div class="absolute top-4 right-4">
                    @if($brand->status === 'active')
                        <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-xs font-medium">{{ translate_inc('active') }}</span>
                    @else
                        <span class="bg-red-500/20 text-red-300 px-3 py-1 rounded-full text-xs font-medium">{{ translate_inc('inactive') }}</span>
                    @endif
                </div>

                <!-- Brand Image -->
                <div class="mb-4">
                    @if($brand->image)
                        <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ localize($name) }}" 
                            class="w-full h-40 object-cover rounded-xl border-2 border-slate-600">
                    @else
                        <div class="w-full h-40 bg-slate-700 rounded-xl flex items-center justify-center text-6xl">
                            🏢
                        </div>
                    @endif
                </div>

                <!-- Brand Info -->
                <div class="mb-4">
                    <h3 class="text-xl font-bold text-white mb-2">{{ localize($name) ?? translate_inc('not_specified') }}</h3>
                    @if($description && (localize($description)))
                        <p class="text-gray-400 text-sm line-clamp-2">{{ localize($description) }}</p>
                    @endif
                </div>

                <!-- Actions -->
                <div class="flex gap-2">
                    <button wire:click="edit({{ $brand->id }})" 
                        class="flex-1 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 py-2 rounded-xl transition duration-300 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="text-sm font-medium">{{ translate_inc('edit') }}</span>
                    </button>
                    <button wire:click="delete({{ $brand->id }})" 
                        wire:confirm="{{ translate_inc('confirm_delete_brand') }}"
                        class="flex-1 bg-red-500/20 hover:bg-red-500/30 text-red-300 py-2 rounded-xl transition duration-300 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span class="text-sm font-medium">{{ translate_inc('delete') }}</span>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                <div class="text-6xl mb-4">🏢</div>
                <p class="text-gray-400 text-xl">{{ translate_inc('no_brands') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $brands->links() }}
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_brand') : translate_inc('add_new_brand') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Name Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('brand_name_ar') }} *</label>
                            <input wire:model="name_ar" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="سامسونج">
                            @error('name_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('brand_name_en') }} *</label>
                            <input wire:model="name_en" type="text" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Samsung">
                            @error('name_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Description Fields -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_ar') }}</label>
                            <textarea wire:model="description_ar" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="وصف العلامة التجارية بالعربية"></textarea>
                            @error('description_ar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('description_en') }}</label>
                            <textarea wire:model="description_en" rows="3"
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Brand description in English"></textarea>
                            @error('description_en') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('brand_logo') }}</label>
                        <input wire:model="image" type="file" accept="image/*"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('image') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        
                        <div class="flex gap-4 mt-3">
                            @if($isEdit && $existing_image)
                                <div>
                                    <p class="text-white text-sm mb-2">{{ translate_inc('current_image') }}</p>
                                    <img src="{{ asset('storage/' . $existing_image) }}" alt="Current" class="w-32 h-32 object-cover rounded-lg border-2 border-slate-600">
                                </div>
                            @endif
                            
                            @if($image)
                                <div>
                                    <p class="text-white text-sm mb-2">{{ translate_inc('new_image') }}</p>
                                    <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="w-32 h-32 object-cover rounded-lg border-2 border-purple-500">
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('status') }}</label>
                        <select wire:model="status" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="active">{{ translate_inc('active') }}</option>
                            <option value="inactive">{{ translate_inc('inactive') }}</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ $isEdit ? translate_inc('update') : translate_inc('save') }}
                        </button>
                        <button type="button" wire:click="closeModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>