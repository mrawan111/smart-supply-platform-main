<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('social_media_management') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_social_media_accounts') }}</p>
            </div>
            <div class="text-6xl">🌐</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Panel - Search & Add -->
        <div class="lg:col-span-1 bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">{{ translate_inc('add_social_media') }}</h2>
                <button wire:click="openModal" class="bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white p-4 rounded-2xl transition duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <!-- Search -->
            <div class="mb-6">
                <input wire:model.live="search" type="text" placeholder="{{ translate_inc('search_social_media') }}" 
                    class="w-full bg-slate-700/50 text-white placeholder-gray-400 border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            @if (session()->has('message'))
                <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Platform Guide -->
            <div class="bg-slate-700/30 rounded-xl p-4">
                <h3 class="text-white font-semibold mb-3">{{ translate_inc('available_platforms') }}</h3>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($platforms as $key => $platform)
                        <div class="flex items-center gap-2 text-gray-300 text-sm">
                            <span class="text-lg">{{ $platform['icon'] }}</span>
                            <span>{{ ucfirst($key) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Panel - Social Media List -->
        <div class="lg:col-span-2 space-y-4">
            @forelse($socialMedia as $social)
                @php
                    $platformInfo = $platforms[$social->platform] ?? ['icon' => '🌐', 'color' => 'gray'];
                @endphp
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-6 shadow-xl hover:shadow-2xl transition duration-300">
                    <div class="flex items-start justify-between">
                        <div class="flex gap-4 flex-1">
                            <!-- Platform Icon -->
                            <div class="w-20 h-20 bg-gradient-to-br from-{{ $platformInfo['color'] }}-500 to-{{ $platformInfo['color'] }}-700 rounded-xl flex items-center justify-center text-4xl">
                                {{ $platformInfo['icon'] }}
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-2xl font-bold text-white">{{ ucfirst($social->platform) }}</h3>
                                    @if($social->is_verified)
                                        <span class="text-blue-400" title="{{ translate_inc('verified_account') }}">✓</span>
                                    @endif
                                </div>

                                <div class="space-y-2 text-sm">
                                    @if($social->display_name)
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <span>👤</span>
                                            <span>{{ $social->display_name }}</span>
                                        </div>
                                    @endif

                                    @if($social->username)
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <span>@</span>
                                            <span class="font-mono">{{ $social->username }}</span>
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-2 text-gray-300">
                                        <span>🔗</span>
                                        <a href="{{ $social->url }}" target="_blank" class="text-blue-400 hover:text-blue-300 truncate max-w-xs">
                                            {{ Str::limit($social->url, 40) }}
                                        </a>
                                    </div>

                                    @if($social->followers_count > 0)
                                        <div class="flex items-center gap-2 text-gray-300">
                                            <span>👥</span>
                                            <span>{{ number_format($social->followers_count) }} {{ translate_inc('followers') }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-2 mt-3">
                                    @if($social->is_public)
                                        <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-xs">
                                            👁️ {{ translate_inc('public') }}
                                        </span>
                                    @else
                                        <span class="bg-gray-500/20 text-gray-300 px-3 py-1 rounded-full text-xs">
                                            🔒 {{ translate_inc('private') }}
                                        </span>
                                    @endif
                                    <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-xs">
                                        #{{ $social->sort_order }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex gap-2">
                            <button wire:click="togglePublic({{ $social->id }})" 
                                class="bg-green-500/20 hover:bg-green-500/30 text-green-300 p-3 rounded-xl transition duration-300"
                                title="{{ $social->is_public ? translate_inc('make_private') : translate_inc('make_public') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($social->is_public)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                    @endif
                                </svg>
                            </button>
                            <button wire:click="edit({{ $social->id }})" 
                                class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 p-3 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="delete({{ $social->id }})" 
                                wire:confirm="{{ translate_inc('confirm_delete_social_media') }}"
                                class="bg-red-500/20 hover:bg-red-500/30 text-red-300 p-3 rounded-xl transition duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-800/40 backdrop-blur-lg rounded-2xl p-12 text-center">
                    <div class="text-6xl mb-4">🌐</div>
                    <p class="text-gray-400 text-xl">{{ translate_inc('no_social_media') }}</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-6">
                {{ $socialMedia->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">
                        {{ $isEdit ? translate_inc('edit_social_media') : translate_inc('add_social_media') }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <!-- Platform Selection -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('platform') }} *</label>
                        <select wire:model="platform" {{ $isEdit ? 'disabled' : '' }}
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">{{ translate_inc('select_platform') }}</option>
                            @foreach($platforms as $key => $platformInfo)
                                <option value="{{ $key }}">{{ $platformInfo['icon'] }} {{ ucfirst($key) }}</option>
                            @endforeach
                        </select>
                        @error('platform') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- URL -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('url') }} *</label>
                        <input wire:model="url" type="url" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="https://facebook.com/yourpage">
                        @error('url') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Username -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('username') }}</label>
                        <input wire:model="username" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="@yourusername">
                        @error('username') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Display Name -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('display_name') }}</label>
                        <input wire:model="display_name" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('your_page_name') }}">
                        @error('display_name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Followers Count -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('followers_count') }}</label>
                        <input wire:model="followers_count" type="number" min="0"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="0">
                        @error('followers_count') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Sort Order -->
                    <div class="mb-4">
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('sort_order') }}</label>
                        <input wire:model="sort_order" type="number" min="0"
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="0">
                        @error('sort_order') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Checkboxes -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center">
                            <input wire:model="is_verified" type="checkbox" id="is_verified"
                                class="w-5 h-5 bg-slate-700 border-slate-600 rounded focus:ring-2 focus:ring-purple-500">
                            <label for="is_verified" class="ml-2 text-white">{{ translate_inc('verified_account') }}</label>
                        </div>
                        <div class="flex items-center">
                            <input wire:model="is_public" type="checkbox" id="is_public"
                                class="w-5 h-5 bg-slate-700 border-slate-600 rounded focus:ring-2 focus:ring-purple-500">
                            <label for="is_public" class="ml-2 text-white">{{ translate_inc('public_visibility') }}</label>
                        </div>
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