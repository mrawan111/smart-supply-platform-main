<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('my_profile') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_your_account') }}</p>
            </div>
            <div class="text-6xl">👤</div>
        </div>
    </div>


    @if (session()->has('message'))
        <div class="bg-green-500/20 border border-green-500 text-green-200 px-6 py-4 rounded-2xl mb-6 flex items-center gap-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl">
            <div class="text-center mb-6">
                <div class="relative inline-block mb-4">
                    @if($user->avatar)
                        <img src="{{ url_storage($user->avatar) }}" 
                            alt="{{ $user->name }}" 
                            class="w-32 h-32 rounded-full object-cover border-4 border-purple-500 shadow-2xl">
                    @else
                        <div class="w-32 h-32 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-5xl font-bold border-4 border-purple-500 shadow-2xl">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="absolute bottom-0 right-0 w-10 h-10 bg-green-500 rounded-full border-4 border-slate-800"></div>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">{{ $user->name }}</h2>
                <p class="text-gray-400">{{ $user->email }}</p>
                <p class="text-gray-400">#{{ $user->number }}</p>
            </div>

            <!-- Quick Actions -->
            <div class="space-y-3">
                <button wire:click="openPasswordModal" 
                    class="w-full flex items-center gap-3 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-6 py-4 rounded-xl transition duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('change_password') }}</span>
                </button>

                <button wire:click="openInstitutionalWorksModal" 
                    class="w-full flex items-center gap-3 bg-purple-500/20 hover:bg-purple-500/30 text-purple-300 px-6 py-4 rounded-xl transition duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('manage_institutional_works') }}</span>
                </button>
            </div>

            <!-- Institutional Works Display -->
            @if($user->institutionalWorks->count() > 0)
                <div class="mt-6 pt-6 border-t border-slate-700">
                    <h3 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        {{ translate_inc('my_institutional_works') }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($user->institutionalWorks as $empWork)
                            @php
                                $workTitle = is_string($empWork->institutionalWork->title) 
                                    ? json_decode($empWork->institutionalWork->title, true) 
                                    : $empWork->institutionalWork->title;
                            @endphp
                            <span class="inline-flex items-center px-3 py-1.5 bg-purple-500/20 text-purple-300 rounded-lg text-sm font-semibold">
                                {{ localize($workTitle) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Profile Form -->
        <div class="lg:col-span-2 bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl">
            <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                {{ translate_inc('profile_information') }}
            </h2>

            <form wire:submit.prevent="updateProfile">
                <div class="space-y-6">
                    <!-- Avatar Upload -->
                    <div>
                        <label class="block text-white mb-3 font-semibold">{{ translate_inc('profile_picture') }}</label>
                        <div class="flex items-center gap-4">
                            @if($user->avatar)
                                <img src="{{ url_storage($user->avatar) }}" 
                                    alt="{{ $user->name }}" 
                                    class="w-20 h-20 rounded-full object-cover border-2 border-purple-500">
                            @else
                                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-3xl font-bold border-2 border-purple-500">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <input type="file" wire:model="avatar" 
                                class="flex-1 bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        @error('avatar') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Name -->
                    <div>
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('full_name') }} *</label>
                        <input wire:model="name" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('enter_your_name') }}">
                        @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('email_address') }} *</label>
                        <input wire:model="email" type="email" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('enter_your_email') }}">
                        @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
    <!-- number -->
                    <div>
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('number') }} *</label>
                        <input wire:model="number" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('number') }}">
                        @error('number') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    

                    <!-- Phone -->
                    <div>
                        <label class="block text-white mb-2 font-semibold">{{ translate_inc('phone_number') }}</label>
                        <input wire:model="phone" type="text" 
                            class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="{{ translate_inc('enter_your_phone') }}">
                        @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ translate_inc('save_changes') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Modal -->
    @if($showPasswordModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-lg w-full shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('change_password') }}</h3>
                    <button wire:click="closePasswordModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="updatePassword">
                    <div class="space-y-4">
                        <!-- Current Password -->
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('current_password') }} *</label>
                            <input wire:model="current_password" type="password" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('current_password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('new_password') }} *</label>
                            <input wire:model="new_password" type="password" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('new_password') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label class="block text-white mb-2 font-semibold">{{ translate_inc('confirm_new_password') }} *</label>
                            <input wire:model="new_password_confirmation" type="password" 
                                class="w-full bg-slate-700/50 text-white border border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-4 pt-4">
                            <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                                {{ translate_inc('update_password') }}
                            </button>
                            <button type="button" wire:click="closePasswordModal"
                                class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                {{ translate_inc('cancel') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Institutional Works Modal -->
    @if($showInstitutionalWorksModal)
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
            <div class="bg-slate-800 rounded-3xl p-8 max-w-3xl w-full max-h-[80vh] overflow-y-auto shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-3xl font-bold text-white">{{ translate_inc('manage_institutional_works') }}</h3>
                    <button wire:click="closeInstitutionalWorksModal" class="text-gray-400 hover:text-white transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="updateInstitutionalWorks">
                    <div class="mb-6">
                        <p class="text-gray-400 mb-4">{{ translate_inc('select_institutional_works_description') }}</p>
                        <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-4 max-h-96 overflow-y-auto">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($institutionalWorks as $work)
                                    @php
                                        $workTitle = is_string($work->title) 
                                            ? json_decode($work->title, true) 
                                            : $work->title;
                                        $workDesc = is_string($work->description) 
                                            ? json_decode($work->description, true) 
                                            : $work->description;
                                    @endphp
                                    <label class="flex items-start gap-3 cursor-pointer hover:bg-slate-600/30 p-3 rounded-lg transition group">
                                        <input type="checkbox" 
                                            wire:model="selectedInstitutionalWorks" 
                                            value="{{ $work->id }}"
                                            class="mt-1 rounded border-slate-500 text-purple-500 focus:ring-purple-500 focus:ring-2">
                                        <div class="flex-1">
                                            <span class="text-white font-semibold group-hover:text-purple-300 transition">
                                                {{ localize($workTitle) }}
                                            </span>
                                            @if($workDesc)
                                                <p class="text-gray-400 text-sm mt-1">{{ Str::limit(localize($workDesc), 60) }}</p>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">
                        <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-lg">
                            {{ translate_inc('save_changes') }}
                        </button>
                        <button type="button" wire:click="closeInstitutionalWorksModal"
                            class="flex-1 bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                            {{ translate_inc('cancel') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>