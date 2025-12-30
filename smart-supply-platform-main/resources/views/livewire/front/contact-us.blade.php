    <div dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" id="home" class="pt-12 sm:pt-20 lg:pt-32 pb-8 sm:pb-16 lg:pb-20 px-3 sm:px-6 lg:px-8">
   <section id="contact" class="page-content active">
        
        <!-- Hero Section -->
        <div class="text-center mb-12 animate-fade-in-up">
            <div class="inline-block px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-4">
                <span class="text-purple-600 font-bold text-sm">✉️ {{ translate_inc('we_are_waiting_for_you') }}</span>
            </div>
            <h2 class="text-4xl lg:text-6xl font-black text-gray-900 mb-4">
                {{ translate_inc('contact') }}
                <span class="gradient-text">{{ translate_inc('us') }}</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                {{ translate_inc('contact_hero_description') }}
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            
            <!-- Contact Form -->
            <div class="card-hover bg-white rounded-3xl p-8 shadow-2xl border-2 border-gray-100">
                <div class="mb-6">
                    <div class="inline-block p-3 bg-gradient-to-br from-purple-100 to-pink-100 rounded-2xl mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">{{ translate_inc('send_us_message') }}</h3>
                    <p class="text-gray-600">{{ translate_inc('we_will_reply_soon') }}</p>
                </div>

                <!-- Success/Error Messages -->
                @if (session()->has('success'))
                    <div class="mb-4 p-4 bg-green-100 border-2 border-green-500 rounded-xl text-green-800 font-bold">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-4 p-4 bg-red-100 border-2 border-red-500 rounded-xl text-red-800 font-bold">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                <form wire:submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">{{ translate_inc('full_name') }} *</label>
                        <input 
                            type="text" 
                            wire:model.blur="full_name"
                            placeholder="{{ translate_inc('enter_full_name') }}" 
                            class="input-field w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none @error('full_name') border-red-500 @enderror">
                        @error('full_name') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">{{ translate_inc('email') }} *</label>
                        <input 
                            type="email" 
                            wire:model.blur="email"
                            placeholder="example@email.com" 
                            class="input-field w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none @error('email') border-red-500 @enderror">
                        @error('email') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">{{ translate_inc('mobile_number') }}</label>
                        <input 
                            type="tel" 
                            wire:model.blur="mobile_number"
                            placeholder="+966 5XX XXX XXX" 
                            class="input-field w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none @error('mobile_number') border-red-500 @enderror">
                        @error('mobile_number') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">{{ translate_inc('subject') }} *</label>
                        <select 
                            wire:model.blur="subject"
                            class="input-field w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none @error('subject') border-red-500 @enderror">
                            <option value="">{{ translate_inc('choose_subject') }}</option>
                            <option value="general_inquiry">{{ translate_inc('general_inquiry') }}</option>
                            <option value="technical_support">{{ translate_inc('technical_support') }}</option>
                            <option value="complaint">{{ translate_inc('complaint') }}</option>
                            <option value="suggestion">{{ translate_inc('suggestion') }}</option>
                            <option value="business_partnership">{{ translate_inc('business_partnership') }}</option>
                        </select>
                        @error('subject') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">{{ translate_inc('message') }} *</label>
                        <textarea 
                            rows="5" 
                            wire:model.blur="message"
                            placeholder="{{ translate_inc('write_message_here') }}" 
                            class="input-field w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:outline-none resize-none @error('message') border-red-500 @enderror"></textarea>
                        @error('message') 
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button 
                        type="submit" 
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-50 cursor-not-allowed"
                        class="w-full py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-black text-lg rounded-xl hover:shadow-2xl transition-all transform hover:scale-105 disabled:transform-none">
                        <span wire:loading.remove>
                            {{ translate_inc('send_message') }}
                            <svg class="inline-block w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </span>
                        <span wire:loading>
                            <svg class="animate-spin inline-block w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ translate_inc('sending') }}...
                        </span>
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-6">
                
                <!-- Contact Cards -->
                <div class="card-hover bg-gradient-to-br from-blue-500 to-cyan-600 rounded-3xl p-8 text-white shadow-2xl">
                    <div class="flex items-start gap-4">
                        <div class="h-14 w-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0 animate-float">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xl font-black mb-2">{{ translate_inc('call_us') }}</h4>
                            <p class="text-white/90 mb-3">{{ translate_inc('available_24_7') }}</p>
                               <a class="text-lg font-bold hover:text-white/80 transition-colors" href="tel:{{ full_setting('phone_number') }}">   {{ full_setting('phone_number') }}</a>
            <br>
                         <a href="https://wa.me/{{ full_setting('whatsapp') }}" target="_blank" class="text-lg font-bold hover:text-white/80 transition-colors">
            {{ full_setting('whatsapp') }}
        </a>    </div>
                    </div>
                </div>

                <div class="card-hover bg-gradient-to-br from-purple-500 to-pink-600 rounded-3xl p-8 text-white shadow-2xl">
                    <div class="flex items-start gap-4">
                        <div class="h-14 w-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0 animate-float" style="animation-delay: 0.5s;">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xl font-black mb-2">{{ translate_inc('email') }}</h4>
                            <p class="text-white/90 mb-3">{{ translate_inc('reply_within_24_hours') }}</p>
                                <a  class="text-lg font-bold hover:text-white/80 transition-colors block" href="mailto:   {{ full_setting('contact_email') }}">   {{ full_setting('contact_email') }}</a>
                         </div>
                    </div>
                </div>

                <div class="card-hover bg-gradient-to-br from-green-500 to-emerald-600 rounded-3xl p-8 text-white shadow-2xl">
                    <div class="flex items-start gap-4">
                        <div class="h-14 w-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0 animate-float" style="animation-delay: 1s;">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xl font-black mb-2">{{ translate_inc('our_location') }}</h4>
                            <p class="text-white/90 mb-3">{{ translate_inc('main_headquarters') }}</p>
                            <p class="text-lg font-bold">         {{ localize(full_setting('address')) ?? translate_inc('location_saudi') }}
 </p>
 
                        </div>
                    </div>
                </div>

                <div class="card-hover bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl p-8 text-white shadow-2xl">
                    <div class="flex items-start gap-4">
                        <div class="h-14 w-14 bg-white/20 backdrop-blur-lg rounded-2xl flex items-center justify-center flex-shrink-0 animate-pulse-slow">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    <div class="flex-1">
    <h4 class="text-xl font-black mb-2">{{ translate_inc('working_hours') }}</h4>
    
    @if(is_currently_open())
        <div class="mb-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500/20 text-green-300 border border-green-500/30">
                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                {{ app()->getLocale() === 'ar' ? 'مفتوح الآن' : 'Open Now' }}
            </span>
        </div>
    @endif
    
    <div class="space-y-2 text-white/90">
        @foreach(get_work_times() as $workTime)
            <p class="flex justify-between">
                <span>{{ get_work_day_name($workTime) }}</span>
                <span class="font-bold">{{ format_work_time($workTime) }}</span>
            </p>
        @endforeach
    </div>
    
    <p class="text-sm mt-3 bg-white/20 p-2 rounded-lg text-center">
        {{ translate_inc('technical_support_available_24_7') }}
    </p>
</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Social Media -->
        <div class="card-hover bg-white rounded-3xl p-8 shadow-2xl border-2 border-gray-100 text-center">
            <h3 class="text-2xl font-black text-gray-900 mb-4">{{ translate_inc('follow_us_on_social_media') }}</h3>
            <p class="text-gray-600 mb-6">{{ translate_inc('stay_updated_news_offers') }}</p>
          @php
    $socialIcons = [
        'facebook_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'twitter_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>',
        'instagram_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>',
        'linkedin_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.226.792 24 1.771 24h20.451C23.2 24 24 23.226 24 22.271V1.729C24 .774 23.2 0 22.225 0zM7.09 20.452H3.544V9h3.545v11.452zM5.317 7.433c-1.137 0-2.06-.926-2.06-2.067 0-1.141.923-2.066 2.06-2.066 1.137 0 2.06.925 2.06 2.066 0 1.141-.923 2.067-2.06 2.067zM20.452 20.452h-3.545v-5.551c0-1.324-.027-3.027-1.845-3.027-1.847 0-2.13 1.44-2.13 2.926v5.652h-3.545V9h3.405v1.561h.049c.474-.898 1.634-1.845 3.363-1.845 3.597 0 4.26 2.368 4.26 5.448v6.288z"/></svg>',
        'youtube_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a2.998 2.998 0 00-2.115-2.121C19.506 3.5 12 3.5 12 3.5s-7.506 0-9.383.565A2.998 2.998 0 00.502 6.186C0 8.063 0 12 0 12s0 3.937.502 5.814a2.998 2.998 0 002.115 2.121C4.494 20.5 12 20.5 12 20.5s7.506 0 9.383-.565a2.998 2.998 0 002.115-2.121C24 15.937 24 12 24 12s0-3.937-.502-5.814zM9.75 15.02v-6.04L15.5 12l-5.75 3.02z"/></svg>',
        'tiktok_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.75 2a6.52 6.52 0 006.5 6.5v3.03a9.49 9.49 0 01-6.5-2.68v8.82a6.5 6.5 0 11-6.5-6.5h.03v3.03a3.47 3.47 0 103.47 3.47V2h3z"/></svg>',
        'snapchat_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.563 3.812 10.225 8.938 11.592-.124-.982-.237-2.49.05-3.564.258-.96 1.663-6.11 1.663-6.11s-.424-.847-.424-2.1c0-1.967 1.14-3.438 2.562-3.438 1.209 0 1.793.906 1.793 1.991 0 1.212-.772 3.027-1.17 4.711-.333 1.41.704 2.562 2.091 2.562 2.508 0 4.43-2.645 4.43-6.46C19.933 5.923 16.665 2 12 2z"/></svg>',
        'telegram_url' => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.18 3.293 9.566 7.857 11.167v-7.89H5.495v-3.277h2.362V9.69c0-2.337 1.392-3.625 3.525-3.625.995 0 2.034.177 2.034.177v2.247h-1.146c-1.129 0-1.481.7-1.481 1.416v1.701h2.52l-.403 3.277h-2.117v7.89C20.707 21.566 24 17.18 24 12 24 5.373 18.627 0 12 0z"/></svg>'
    ];
@endphp

<div class="flex flex-wrap justify-center gap-4">
            @foreach ($socialIcons as $key => $icon)
        @if (full_setting($key))
            <a href="{{ full_setting($key) }}" target="_blank" rel="noopener"
               class="p-2 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-200 transition-all flex items-center justify-center">
                {!! $icon !!}
            </a>
        @endif
    @endforeach     
            </div>
        </div>

    </section>




        @push('scripts')
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6914b0d42dd55f195fdea724/1j9sd5fjl';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
@endpush


    </div>
