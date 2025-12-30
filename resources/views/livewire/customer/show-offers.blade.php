<div class="bg-gray-50 min-h-screen">
    <main class="px-4 lg:px-8 py-8  mx-auto">
        
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center gap-2 text-gray-600">
                <li><a  wire:navigate href="/" class="hover:text-blue-600">الرئيسية</a></li>
                <li>/</li>
                <li><a  wire:navigate href="/customer/offers" class="hover:text-blue-600">العروض</a></li>
                <li>/</li>
                <li class="text-gray-900 font-semibold">{{ Str::limit($this->getTitle(), 30) }}</li>
            </ol>
        </nav>

        <!-- Flash Messages -->
        @if(session()->has('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Offer Header Card -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <!-- Hero Image -->
                    <div class="relative h-64 md:h-96 bg-gradient-to-br from-blue-500 to-purple-600">
                        @if($offer->image)
                            <img src="{{ Storage::url($offer->image) }}" 
                                 alt="{{ $this->getTitle() }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center h-full">
                                <svg class="w-32 h-32 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                </svg>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        @if($isExpired)
                            <div class="absolute top-4 right-4 px-4 py-2 bg-red-500 text-white rounded-full font-bold shadow-lg">
                                منتهي الصلاحية
                            </div>
                        @else
                            <div class="absolute top-4 right-4 px-4 py-2 bg-green-500 text-white rounded-full font-bold shadow-lg animate-pulse">
                                عرض نشط
                            </div>
                        @endif
                    </div>

                    <!-- Offer Details -->
                    <div class="p-6 md:p-8">
                        <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">
                            {{ $this->getTitle() }}
                        </h1>
                        
                        <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                            {{ $this->getDescription() }}
                        </p>

                        <!-- Offer Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            @if($offer->discount_percentage)
                                <div class="bg-red-50 rounded-xl p-4 text-center border-2 border-red-200">
                                    <div class="text-3xl font-black text-red-600 mb-1">
                                        {{ $offer->discount_percentage }}%
                                    </div>
                                    <div class="text-sm text-gray-600">نسبة الخصم</div>
                                </div>
                            @endif

                            @if($offer->discount_amount)
                                <div class="bg-green-50 rounded-xl p-4 text-center border-2 border-green-200">
                                    <div class="text-3xl font-black text-green-600 mb-1">
                                        {{ number_format($offer->discount_amount, 0) }}
                                    </div>
                                    <div class="text-sm text-gray-600">ريال خصم</div>
                                </div>
                            @endif

                            @if($offer->min_order_amount)
                                <div class="bg-blue-50 rounded-xl p-4 text-center border-2 border-blue-200">
                                    <div class="text-3xl font-black text-blue-600 mb-1">
                                        {{ number_format($offer->min_order_amount, 0) }}
                                    </div>
                                    <div class="text-sm text-gray-600">الحد الأدنى</div>
                                </div>
                            @endif

                            @if($daysRemaining !== null)
                                <div class="bg-purple-50 rounded-xl p-4 text-center border-2 border-purple-200">
                                    <div class="text-3xl font-black text-purple-600 mb-1">
                                        {{ round($daysRemaining,2) }}
                                    </div>
                                    <div class="text-sm text-gray-600">يوم متبقي</div>
                                </div>
                            @endif
   <div class="bg-purple-50 rounded-xl p-4 text-center border-2 border-purple-200">
                                    <div class="text-3xl font-black text-purple-600 mb-1">
                                                                              {{ number_format($offer['total_price'], 0) }}  {{ translate_inc('currency') }}
                                    </div>
                                    <div class="text-sm text-gray-600">   </div>
                                </div>

                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3">
                            @if(!$isExpired)
                                <button 
                                    wire:click="applyOffer"
                                    class="flex-1 px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-xl font-bold hover:shadow-xl transition-all transform hover:scale-105">
                                    <span class="flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        استفد من العرض الآن
                                    </span>
                                </button>
                            @endif
                            
                            {{-- <button 
                                wire:click="shareOffer"
                                class="px-6 py-4 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                            </button> --}}
                        </div>
                    </div>
                </div>

                <!-- Products Section -->
                @if($offerProducts->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
                        <h2 class="text-2xl font-black text-gray-900 mb-6">المنتجات المشمولة في العرض</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($offerProducts as $product)
                                <div class="border-2 border-gray-200 rounded-xl p-4 hover:border-blue-400 transition-all hover:shadow-lg">
                                    <div class="flex gap-4">
                                        <!-- Product Image -->
                                        <div class="w-24 h-24 bg-gray-100 rounded-lg flex-shrink-0 overflow-hidden">
                                            @if($product['image'])
                                                <img src="{{ Storage::url($product['image']) }}" 
                                                     alt="{{ $product['name'] }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Product Info -->
                                        <div class="flex-1">
                                            <h3 class="font-bold text-gray-900 mb-1">{{ $product['name'] }}</h3>
                                            
                                            @if($product['description'])
                                                <p class="text-xs text-gray-600 mb-2 line-clamp-2">{{ $product['description'] }}</p>
                                            @endif

                                            <!-- Pricing -->
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="text-lg font-black text-blue-600">
                                                    {{ number_format($product['discounted_price'], 2) }} ريال
                                                </span>
                                                @if($product['savings'] > 0)
                                                    <span class="text-sm text-gray-500 line-through">
                                                        {{ number_format($product['original_price'], 2) }}
                                                    </span>
                                                    <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full font-bold">
                                                        -{{ number_format($product['savings_percentage'], 0) }}%
                                                    </span>
                                                @endif
                                            </div>

                                        

                                            
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Countdown Timer -->
                @if(!$isExpired && $offer->end_date)
                    <div class="bg-gradient-to-br from-red-500 to-pink-600 rounded-2xl shadow-lg p-6 text-white">
                        <h3 class="text-xl font-black mb-4 text-center">⏰ الوقت المتبقي</h3>
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div class="bg-white/20 backdrop-blur rounded-xl p-4">
                                <div class="text-3xl font-black">{{ $daysRemaining }}</div>
                                <div class="text-sm">يوم</div>
                            </div>
                            <div class="bg-white/20 backdrop-blur rounded-xl p-4">
                                <div class="text-3xl font-black">{{ $hoursRemaining }}</div>
                                <div class="text-sm">ساعة</div>
                            </div>
                        </div>
                        <div class="mt-4 text-center text-sm opacity-90">
                            ينتهي في: {{ Carbon\Carbon::parse($offer->end_date)->format('Y/m/d') }}
                        </div>
                    </div>
                @endif

                <!-- Offer Details Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-black text-gray-900 mb-4">تفاصيل العرض</h3>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <div class="font-semibold text-gray-900">تاريخ البدء</div>
                                <div class="text-sm text-gray-600">{{ Carbon\Carbon::parse($offer->start_date)->format('Y/m/d') }}</div>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <div class="font-semibold text-gray-900">تاريخ الانتهاء</div>
                                <div class="text-sm text-gray-600">{{ Carbon\Carbon::parse($offer->end_date)->format('Y/m/d') }}</div>
                            </div>
                        </div>

                        @if($offer->branch)
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <div class="font-semibold text-gray-900">الفرع</div>
                                    <div class="text-sm text-gray-600">{{ localize($offer->branch->name) ?? 'جميع الفروع' }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Related Offers -->
                @if($relatedOffers->isNotEmpty())
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-black text-gray-900 mb-4">عروض أخرى قد تهمك</h3>
                        <div class="space-y-3">
                            @foreach($relatedOffers as $related)
                                <a href="{{ route('offers.show', $related['id']) }}" 
                                   class="block p-3 border-2 border-gray-200 rounded-xl hover:border-blue-400 transition-all">
                                    <div class="flex gap-3">
                                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0 overflow-hidden">
                                            @if($related['image'])
                                                <img src="{{ Storage::url($related['image']) }}" 
                                                     alt="{{ $related['title'] }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900 text-sm mb-1 line-clamp-2">{{ $related['title'] }}</h4>
                                            @if($related['discount_percentage'])
                                                <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full font-bold">
                                                    خصم {{ $related['discount_percentage'] }}%
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>