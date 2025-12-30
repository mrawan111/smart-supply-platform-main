<div class="min-h-screen bg-gradient-to-br from-blue-900 via-purple-900 to-pink-900 p-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-8 mb-8 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-bold text-white mb-2">{{ translate_inc('settings') }}</h1>
                <p class="text-xl text-white/90">{{ translate_inc('manage_your_preferences') }}</p>
            </div>
            <div class="text-6xl">⚙️</div>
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

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-6 shadow-xl space-y-2">
                <button wire:click="$set('currentTab', 'institutional_works')" 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition duration-300 {{ $currentTab === 'institutional_works' ? 'bg-purple-500/30 text-white' : 'text-gray-400 hover:bg-slate-700/50' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('institutional_works') }}</span>
                </button>

                <button wire:click="$set('currentTab', 'notifications')" 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition duration-300 {{ $currentTab === 'notifications' ? 'bg-purple-500/30 text-white' : 'text-gray-400 hover:bg-slate-700/50' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('notifications') }}</span>
                </button>

                <button wire:click="$set('currentTab', 'privacy')" 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition duration-300 {{ $currentTab === 'privacy' ? 'bg-purple-500/30 text-white' : 'text-gray-400 hover:bg-slate-700/50' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('privacy') }}</span>
                </button>

                <button wire:click="$set('currentTab', 'language')" 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition duration-300 {{ $currentTab === 'language' ? 'bg-purple-500/30 text-white' : 'text-gray-400 hover:bg-slate-700/50' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('language_locale') }}</span>
                </button>

                <button wire:click="$set('currentTab', 'danger')" 
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition duration-300 {{ $currentTab === 'danger' ? 'bg-red-500/30 text-white' : 'text-gray-400 hover:bg-slate-700/50' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span class="font-semibold">{{ translate_inc('danger_zone') }}</span>
                </button>
            </div>
        </div>

        <!-- Content Area -->
        <div class="lg:col-span-3">
            <div class="bg-slate-800/40 backdrop-blur-lg rounded-3xl p-8 shadow-xl">
                
                @if($currentTab === 'institutional_works')
                    <!-- Institutional Works Tab -->
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                            <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            {{ translate_inc('manage_institutional_works') }}
                        </h2>

                        <form wire:submit.prevent="updateInstitutionalWorks">
                            <p class="text-gray-400 mb-6">{{ translate_inc('select_institutional_works_that_match_your_expertise') }}</p>
                            
                            <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-6 mb-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($institutionalWorks as $work)
                                        @php
                                            $workTitle = is_string($work->title) 
                                                ? json_decode($work->title, true) 
                                                : $work->title;
                                            $workDesc = is_string($work->description) 
                                                ? json_decode($work->description, true) 
                                                : $work->description;
                                        @endphp
                                        <label class="flex items-start gap-3 cursor-pointer hover:bg-slate-600/30 p-4 rounded-xl transition group border border-transparent hover:border-purple-500/30">
                                            <input type="checkbox" 
                                                wire:model="selectedInstitutionalWorks" 
                                                value="{{ $work->id }}"
                                                class="mt-1 rounded border-slate-500 text-purple-500 focus:ring-purple-500 focus:ring-2">
                                            <div class="flex-1">
                                                <span class="text-white font-semibold text-lg group-hover:text-purple-300 transition block mb-1">
                                                    {{ localize($workTitle) }}
                                                </span>
                                                @if($workDesc)
                                                    <p class="text-gray-400 text-sm">{{ localize($workDesc) }}</p>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg flex items-center justify-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ translate_inc('save_changes') }}
                            </button>
                        </form>

                        <!-- Current Works Display -->
                        @if($user->institutionalWorks->count() > 0)
                            <div class="mt-8 pt-8 border-t border-slate-700">
                                <h3 class="text-xl font-bold text-white mb-4">{{ translate_inc('currently_selected') }}:</h3>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($user->institutionalWorks as $empWork)
                                        @php
                                            $workTitle = is_string($empWork->institutionalWork->title) 
                                                ? json_decode($empWork->institutionalWork->title, true) 
                                                : $empWork->institutionalWork->title;
                                        @endphp
                                        <span class="inline-flex items-center px-4 py-2 bg-purple-500/20 text-purple-300 rounded-xl font-semibold border border-purple-500/30">
                                            {{ localize($workTitle) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                @elseif($currentTab === 'notifications')
                    <!-- Notifications Tab -->
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                            <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            {{ translate_inc('notification_preferences') }}
                        </h2>

                        <form wire:submit.prevent="updateNotificationSettings">
                            <div class="space-y-6">
                                <!-- Email Notifications -->
                                <div class="flex items-center justify-between p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <div>
                                        <h3 class="text-white font-semibold text-lg mb-1">{{ translate_inc('email_notifications') }}</h3>
                                        <p class="text-gray-400 text-sm">{{ translate_inc('receive_updates_via_email') }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="email_notifications" class="sr-only peer">
                                        <div class="w-14 h-7 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-500/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-500"></div>
                                    </label>
                                </div>

                                <!-- SMS Notifications -->
                                <div class="flex items-center justify-between p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <div>
                                        <h3 class="text-white font-semibold text-lg mb-1">{{ translate_inc('sms_notifications') }}</h3>
                                        <p class="text-gray-400 text-sm">{{ translate_inc('receive_updates_via_sms') }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="sms_notifications" class="sr-only peer">
                                        <div class="w-14 h-7 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-500/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-500"></div>
                                    </label>
                                </div>

                                <!-- Marketing Emails -->
                                <div class="flex items-center justify-between p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <div>
                                        <h3 class="text-white font-semibold text-lg mb-1">{{ translate_inc('marketing_emails') }}</h3>
                                        <p class="text-gray-400 text-sm">{{ translate_inc('receive_promotional_content') }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="marketing_emails" class="sr-only peer">
                                        <div class="w-14 h-7 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-500/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-500"></div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full mt-6 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg">
                                {{ translate_inc('save_changes') }}
                            </button>
                        </form>
                    </div>

                @elseif($currentTab === 'privacy')
                    <!-- Privacy Tab -->
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                            <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            {{ translate_inc('privacy_settings') }}
                        </h2>

                        <form wire:submit.prevent="updatePrivacySettings">
                            <div class="space-y-6">
                                <!-- Profile Visibility -->
                                <div class="p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <h3 class="text-white font-semibold text-lg mb-3">{{ translate_inc('profile_visibility') }}</h3>
                                    <select wire:model="profile_visibility" 
                                        class="w-full bg-slate-600 text-white border border-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="public">{{ translate_inc('public') }}</option>
                                        <option value="private">{{ translate_inc('private') }}</option>
                                        <option value="friends">{{ translate_inc('friends_only') }}</option>
                                    </select>
                                </div>

                                <!-- Show Email -->
                                <div class="flex items-center justify-between p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <div>
                                        <h3 class="text-white font-semibold text-lg mb-1">{{ translate_inc('show_email_address') }}</h3>
                                        <p class="text-gray-400 text-sm">{{ translate_inc('allow_others_to_see_email') }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="show_email" class="sr-only peer">
                                        <div class="w-14 h-7 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-500/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-500"></div>
                                    </label>
                                </div>

                                <!-- Show Phone -->
                                <div class="flex items-center justify-between p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <div>
                                        <h3 class="text-white font-semibold text-lg mb-1">{{ translate_inc('show_phone_number') }}</h3>
                                        <p class="text-gray-400 text-sm">{{ translate_inc('allow_others_to_see_phone') }}</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" wire:model="show_phone" class="sr-only peer">
                                        <div class="w-14 h-7 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-500/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-purple-500"></div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full mt-6 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg">
                                {{ translate_inc('save_changes') }}
                            </button>
                        </form>
                    </div>

                @elseif($currentTab === 'language')
                    <!-- Language Tab -->
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                            <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                            </svg>
                            {{ translate_inc('language_and_locale') }}
                        </h2>

                        <form wire:submit.prevent="updateLanguageSettings">
                            <div class="space-y-6">
                                <!-- Language -->
                                <div class="p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <h3 class="text-white font-semibold text-lg mb-3">{{ translate_inc('preferred_language') }}</h3>
                                    <select wire:model="language" 
                                        class="w-full bg-slate-600 text-white border border-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="ar">العربية (Arabic)</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>

                                <!-- Timezone -->
                                <div class="p-4 bg-slate-700/50 rounded-xl border border-slate-600">
                                    <h3 class="text-white font-semibold text-lg mb-3">{{ translate_inc('timezone') }}</h3>
                                    <select wire:model="timezone" 
                                        class="w-full bg-slate-600 text-white border border-slate-500 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="Asia/Riyadh">Riyadh (GMT+3)</option>
                                        <option value="Asia/Dubai">Dubai (GMT+4)</option>
                                        <option value="Africa/Cairo">Cairo (GMT+2)</option>
                                        <option value="Europe/London">London (GMT+0)</option>
                                        <option value="America/New_York">New York (GMT-5)</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" 
                                class="w-full mt-6 bg-gradient-to-r from-purple-500 to-blue-500 hover:from-purple-600 hover:to-blue-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 shadow-lg">
                                {{ translate_inc('save_changes') }}
                            </button>
                        </form>
                    </div>

                @else
                    <!-- Danger Zone Tab -->
                    <div>
                        <h2 class="text-3xl font-bold text-red-400 mb-6 flex items-center gap-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            {{ translate_inc('danger_zone') }}
                        </h2>

                        <div class="bg-red-500/10 border-2 border-red-500/50 rounded-xl p-6">
                            <h3 class="text-white font-bold text-xl mb-3">{{ translate_inc('delete_account') }}</h3>
                            <p class="text-gray-300 mb-4">{{ translate_inc('delete_account_warning') }}</p>
                            <button wire:click="deleteAccount" 
                                wire:confirm="{{ translate_inc('confirm_delete_account') }}"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-xl transition duration-300 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                {{ translate_inc('permanently_delete_account') }}
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>