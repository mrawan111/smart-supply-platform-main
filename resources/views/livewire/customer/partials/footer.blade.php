<div dir="{{ app() -> getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    @auth
        @livewire('front.partials.chat-ai')
        
    @endauth
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="px-4 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="font-black text-gray-900 mb-4">
                                                        {{ full_setting('site_name')?localize(full_setting('site_name')):translate_inc('smart_supply_market')  }}




                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        
                                                                             {{ full_setting('site_description')?localize(full_setting('site_description')):translate_inc('smart_supply_market')  }}
 
                    </p>
                     <div class="flex gap-3">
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

<div class="flex items-center gap-3">
    @foreach ($socialIcons as $key => $icon)
    
        @if (full_setting($key))
            <a href="{{ full_setting($key) }}" target="_blank" rel="noopener"
               class="p-2 bg-purple-100 text-purple-600 rounded-lg hover:bg-purple-200 transition-all">
                {!! $icon !!}
            </a>
        @endif
    @endforeach
 
</div>

                    </div>
                </div>
                <div>
                    <h3 class="font-black text-gray-900 mb-4">{{ translate_inc('quick_links') }}</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" wire:navigate class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('home') }}</a></li>
                         <li><a href="/job-offers" wire:navigate class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('jobs') }}</a></li>
                         <li><a href="/about-us" wire:navigate class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('about_us') }}</a></li>
                         <li><a href="/contact-us" wire:navigate class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('contact-us') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-black text-gray-900 mb-4">{{ translate_inc('support') }}</h3>
                    <ul class="space-y-2 text-sm">
                            @foreach (privacy_type() as $type)
        <li>
            <a 
                wire:navigate 
                href="/privacy-policie/{{ $type }}" 
               class="text-gray-600 hover:text-purple-600 transition-all">
                {{ translate_inc($type) }}
            </a>
        </li>
    @endforeach
                        {{-- <li><a href="#" class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('help_center') }}</a></li> --}}
                        {{-- <li><a href="#" class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('faq') }}</a></li> --}}
                        {{-- <li><a href="#" class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('privacy_policy') }}</a></li> --}}
                        {{-- <li><a href="#" class="text-gray-600 hover:text-purple-600 transition-all">{{ translate_inc('terms_conditions') }}</a></li> --}}

                     
                    </ul>
                </div>
                <div>
                    <h3 class="font-black text-gray-900 mb-4">{{ translate_inc('contact_us') }}</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        
                   <ul class="space-y-2 text-sm text-gray-700">
    {{-- Contact Email --}}
    @if(full_setting('contact_email'))
    <li class="flex items-center gap-2">
        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        {{ full_setting('contact_email') }}
    </li>
    @endif

    {{-- Phone Number --}}
    @if(full_setting('phone_number'))
    <li class="flex items-center gap-2">
        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
        </svg>
     <a href="tel:{{ full_setting('phone_number') }}">   {{ full_setting('phone_number') }}</a>
    </li>
    @endif

    {{-- WhatsApp --}}
    @if(full_setting('whatsapp'))
    <li class="flex items-center gap-2">
        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16.72 13.15a4.61 4.61 0 01-2.15-.58c-.31-.17-.65-.09-.88.19l-.74.91a.52.52 0 01-.64.16 8.07 8.07 0 01-3.77-3.77.52.52 0 01.16-.64l.91-.74a.73.73 0 00.19-.88 4.61 4.61 0 01-.58-2.15.74.74 0 00-.73-.73H7.5A1.5 1.5 0 006 7.5a10.5 10.5 0 1010.5 10.5 1.5 1.5 0 00-1.5-1.5h-1.28z"/>
        </svg>
        <a href="https://wa.me/{{ full_setting('whatsapp') }}" target="_blank" class="text-green-600 hover:underline">
            {{ full_setting('whatsapp') }}
        </a>
    </li>
    @endif

    {{-- Address --}}
    @if(full_setting('address'))
    <li class="flex items-center gap-2">
        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        {{ localize(full_setting('address')) ?? translate_inc('location_saudi') }}
    </li>
    @endif
</ul>

                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-200 pt-6 text-center">
                <p class="text-sm text-gray-600">© 2025 <a href="https://zynqor.org/" target="_blank" class="hover:text-purple-600 transition-all">Zynqore Tech Company</a>. {{ translate_inc('all_rights_reserved') }}</p>
            </div>
        </div>
    </footer>
</div>