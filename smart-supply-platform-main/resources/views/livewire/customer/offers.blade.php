<div>
    <main class="px-4 lg:px-8 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-black text-gray-900">عروض خاصة لك 🎁</h2>
                    <p class="text-gray-600">عروض حصرية ولفترة محدودة</p>
                </div>
            </div>

            @if(session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('message') }}
                </div>
            @endif

            @if($offers->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                    </svg>
                    <p class="text-gray-500 text-lg">لا توجد عروض متاحة حالياً</p>
                    <p class="text-gray-400 text-sm mt-2">تابعنا للحصول على أحدث العروض</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($offers as $index => $offer)
                        <div class="bg-gradient-to-br {{ $this->getCardColorClass($index) }} rounded-2xl shadow-lg border-2 overflow-hidden hover-lift transition-transform hover:scale-105">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="px-4 py-2 {{ $this->getBadgeColorClass($index) }} text-white text-sm font-black rounded-full shadow-md">
                                        {{ $this->getDiscountLabel($offer) }}
                                    </span>
                                    <span class="text-xs text-gray-600 font-semibold">
                                        {{ $this->getTimeLabel($offer) }}
                                    </span>
                                </div>
                                
                                <div class="mb-4">
                                    <!-- Image Section -->
                                    <div class="w-full h-40 bg-white rounded-xl flex items-center justify-center mb-4 overflow-hidden">
                                        @if($offer['image'])
                                            <img src="{{ Storage::url($offer['image']) }}" 
                                                 alt="{{ $offer['title'] }}" 
                                                 class="w-full h-full object-cover">
                                        @else
                                            <!-- Default Icon based on offer type -->
                                            @if($offer['has_percentage_discount'])
                                                <svg class="w-24 h-24 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @elseif($offer['has_free_shipping'])
                                                <svg class="w-24 h-24 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                                </svg>
                                            @else
                                                <svg class="w-24 h-24 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                                </svg>
                                            @endif
                                        @endif
                                    </div>
                                    
                                    <h3 class="text-lg font-black text-gray-900 mb-2">{{ $offer['title'] }}</h3>
                                    <p class="text-sm text-gray-600 mb-3">{{ $offer['description'] }}</p>
                                    
                                    <div class="flex items-center gap-2 mb-3">
                                        
                                         <span class="text-xl font-black">
                                                  {{ number_format($offer['total_price'], 0) }}  {{ translate_inc('currency') }}
                                            </span>
                                        @if($offer['has_percentage_discount'])
                                            <span class="text-xl font-black text-{{ $index % 6 == 0 ? 'red' : ($index % 6 == 1 ? 'green' : 'blue') }}-600">
                                                خصم {{ $offer['discount_percentage'] }}%
                                            </span>
                                        @elseif($offer['has_amount_discount'])
                                            <span class="text-xl font-black text-{{ $index % 6 == 0 ? 'red' : ($index % 6 == 1 ? 'green' : 'blue') }}-600">
                                                خصم {{ number_format($offer['discount_amount'], 0) }} {{ translate_inc('currency') }}
                                            </span>
                                        @elseif($offer['has_free_shipping'])
                                            <span class="text-xl font-black text-{{ $index % 6 == 0 ? 'red' : ($index % 6 == 1 ? 'green' : 'blue') }}-600">
                                                من {{ number_format($offer['min_order_amount'], 0) }} {{ translate_inc('currency') }}
                                            </span>
                                        @else
                                            <span class="text-xl font-black text-{{ $index % 6 == 0 ? 'red' : ($index % 6 == 1 ? 'green' : 'blue') }}-600">
                                                عرض خاص
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <a 
                                    wire:navigate href="/customer/offers/{{ $offer['id'] }}"
                                    class="w-full px-4 py-3 bg-gradient-to-r {{ $this->getButtonGradientClass($index) }} text-white rounded-xl font-bold hover:shadow-xl transition-all">
                                    استفد الآن
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <style>
        .hover-lift {
            transition: transform 0.3s ease;
        }
    </style>
</div>