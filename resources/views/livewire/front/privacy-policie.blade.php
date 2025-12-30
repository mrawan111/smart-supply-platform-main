<div>
    <div dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" id="home" class="pt-6 sm:pt-20 lg:pt-32 pb-8 sm:pb-16 lg:pb-20 px-3 sm:px-6 lg:px-8">
    <div class="sticky-nav">
        <div class="container mx-auto max-w-7xl px-4 py-4">
            <div class="flex flex-wrap gap-3 justify-center">
                <!-- FAQ Link -->
                <a wire:navigate href="/privacy-policie/faq" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'faq' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ translate_inc('faq') }}
                </a>

                <!-- Privacy Policy -->
                <a wire:navigate href="/privacy-policie/privacy-policy" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'privacy-policy' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    {{ translate_inc('privacy-policy') }}
                </a>

                <!-- Terms and Conditions -->
                <a wire:navigate href="/privacy-policie/terms-and-conditions" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'terms-and-conditions' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    {{ translate_inc('terms-and-conditions') }}
                </a>

                <!-- Refund Policy -->
                <a wire:navigate href="/privacy-policie/refund-policy" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'refund-policy' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                    </svg>
                    {{ translate_inc('refund-policy') }}
                </a>

                <!-- Shipping Policy -->
                <a wire:navigate href="/privacy-policie/shipping-policy" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'shipping-policy' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                    </svg>
                    {{ translate_inc('shipping-policy') }}
                </a>

                <!-- Cancellation Policy -->
                <a wire:navigate href="/privacy-policie/cancellation-policy" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'cancellation-policy' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ translate_inc('cancellation-policy') }}
                </a>

                <!-- Cookies Policy -->
                <a wire:navigate href="/privacy-policie/cookies-policy" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'cookies-policy' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    {{ translate_inc('cookies-policy') }}
                </a>

                <!-- Payment Policy -->
                <a wire:navigate href="/privacy-policie/payment-policy" class="tab-button px-6 py-3 bg-white text-gray-700 rounded-xl font-bold shadow-md hover:shadow-lg transition-all {{ $type == 'payment-policy' ? 'active' : '' }}">
                    <svg class="inline-block w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    {{ translate_inc('payment-policy') }}
                </a>
            </div>
        </div>
    </div>

    <main class="container mx-auto max-w-7xl px-4 py-12">
        @if(count($list_privacy_list) > 0)
            <!-- Policy Content Section -->
            <section class="section-content active">
                <div class="text-center mb-12 animate-fade-in-up">
                    <div class="inline-block px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-4">
                        <span class="text-purple-600 font-bold text-sm">
                            @if($type == 'privacy-policy')
                                🔒 {{ translate_inc('data-protection') }}
                            @elseif($type == 'terms-and-conditions')
                                📋 {{ translate_inc('legal-terms') }}
                            @elseif($type == 'refund-policy')
                                💰 {{ translate_inc('refund-policy') }}
                            @elseif($type == 'shipping-policy')
                                🚚 {{ translate_inc('shipping-delivery') }}
                            @elseif($type == 'cancellation-policy')
                                ❌ {{ translate_inc('cancellation-policy') }}
                            @elseif($type == 'cookies-policy')
                                🍪 {{ translate_inc('cookies') }}
                            @elseif($type == 'payment-policy')
                                💳 {{ translate_inc('payment-policy') }}
                            @elseif($type == 'faq')
                                💡 {{ translate_inc('frequent-questions') }}
                            @endif
                        </span>
                    </div>
                    
                    <h2 class="text-3xl lg:text-5xl font-black text-gray-900 mb-4">
                        <span class="gradient-text">{{ translate_inc($type) }}</span>
                    </h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ translate_inc('last-update') }}: {{ now()->format('Y-m-d') }}
                    </p>
                </div>

                <div class="max-w-4xl mx-auto space-y-6">
                    @foreach($list_privacy_list as $index => $item)
                        <!-- Policy Item (Accordion) -->
                        <div class="bg-white rounded-2xl border-2 border-gray-100 shadow-lg overflow-hidden accordion-item">
                            <button 
                                onclick="toggleAccordion({{ $index }})" 
                                class="w-full flex items-center justify-between p-6 text-left hover:bg-gray-50 transition-colors accordion-trigger"
                                aria-expanded="false"
                                aria-controls="accordion-content-{{ $index }}"
                            >
                                <div class="flex items-start flex-1">
                                    <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                        <span class="text-purple-600 font-bold">{{ $index + 1 }}</span>
                                    </div>
                                    <h3 class="text-xl font-black text-gray-900">
                                        {{ localize($item->title) }}
                                    </h3>
                                </div>
                                <svg class="w-6 h-6 text-purple-600 transition-transform duration-300 accordion-icon {{ app()->getLocale() == 'ar' ? 'mr-4' : 'ml-4' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <div 
                                id="accordion-content-{{ $index }}" 
                                class="accordion-content"
                                style="max-height: 0; overflow: hidden; transition: max-height 0.3s ease-out;"
                            >
                                <div class="px-6 pb-6 {{ app()->getLocale() == 'ar' ? 'pr-18' : 'pl-18' }}">
                                    <div class="text-gray-600 leading-relaxed prose prose-lg max-w-none">
                                        {!! localize($item->content) !!}

                                   
                                    </div>
                                    @if($item->created_at)
                                        <p class="text-sm text-gray-400 mt-3">
                                            {{ translate_inc('date-added') }}: {{ $item->created_at?->diffForHumans() }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ translate_inc('no-data-available') }}</h3>
                <p class="text-gray-600">{{ translate_inc('no-content-added-yet') }}</p>
            </div>
        @endif

        <!-- Contact Support Card -->
        <div class="max-w-4xl mx-auto mt-12">
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-3xl p-8 text-white text-center">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <h3 class="text-2xl font-black mb-2">{{ translate_inc('have-question') }}</h3>
                <p class="mb-6 opacity-90">{{ translate_inc('support-available-24-7') }}</p>
                <div class="flex flex-wrap gap-3 justify-center">
                    <button class="px-6 py-3 bg-white text-purple-600 font-bold rounded-xl hover:shadow-2xl transition-all">
                        {{ translate_inc('contact-us') }}
                    </button>
                    <button class="px-6 py-3 bg-purple-800 text-white font-bold rounded-xl hover:bg-purple-900 transition-all">
                        {{ translate_inc('live-chat') }}
                    </button>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.tab-button.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.sticky-nav {
    position: sticky;
    top: 0;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.accordion-item.active .accordion-icon {
    transform: rotate(180deg);
}

.accordion-trigger:focus {
    outline: 2px solid #667eea;
    outline-offset: 2px;
}
</style>

<script>
function toggleAccordion(index) {
    const content = document.getElementById(`accordion-content-${index}`);
    const item = content.closest('.accordion-item');
    const icon = item.querySelector('.accordion-icon');
    const trigger = item.querySelector('.accordion-trigger');
    
    // Check if already open
    const isOpen = item.classList.contains('active');
    
    if (isOpen) {
        // Close
        content.style.maxHeight = '0px';
        item.classList.remove('active');
        trigger.setAttribute('aria-expanded', 'false');
    } else {
        // Open
        content.style.maxHeight = content.scrollHeight + 'px';
        item.classList.add('active');
        trigger.setAttribute('aria-expanded', 'true');
    }
}
</script>
</div