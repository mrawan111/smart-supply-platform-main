<div>
    <!-- Supplier Header Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8 animate-slide-in">
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Supplier Logo -->
                <div class="flex-shrink-0">
                    <div class="h-32 w-32 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-black text-5xl shadow-xl">
                          {{ substr(localize($organization->name??''),0,2) }}
                        
                          
                    </div>
                </div>

                <!-- Supplier Info -->
                <div class="flex-1">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-3xl font-black text-gray-900 mb-2">    {{ localize($organization->name??'') }}   ({{ $organization->organization_number??'' }})</h1>
                            <p class="text-gray-600 mb-3">  {{ localize($organization->description??'') }}      </p>
                            <div class="flex items-center gap-4 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-yellow-500 text-lg">
                                    @for ($i = 0; $i < $organization->review_count; $i++)
                                                                                ★
                                    @endfor

                                    </span>
                                    <span class="text-sm font-bold text-gray-700">({{ $organization->review_count }})</span>
                                    <span class="text-sm text-gray-500">{{ translate_inc('reviews_count') }}</span>
                                </div>
                                <div class="h-4 w-px bg-gray-300"></div>
                                {{-- <span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full font-semibold">{{ translate_inc('verified') }} ✓</span> --}}
                            </div>
                        </div>
                        <button class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            {{ translate_inc('follow_supplier') }}
                        </button>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4">
                            <div class="text-2xl font-black text-blue-600 mb-1"> {{ $organization->products->count()??0 }}+</div>
                            <div class="text-xs text-gray-600">{{ translate_inc('available_products') }}</div>
                        </div>
                        @php
    $avgRating = $organization->reviews()->avg('rating') ?? 0;
    $satisfaction = round(($avgRating / 5) * 100);
@endphp

                        @if ( $satisfaction !== 0)
                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 text-center shadow-sm">
                        <div class="text-2xl font-black text-green-600 mb-1">{{ $satisfaction }}%</div>
                        <div class="text-xs text-gray-600">{{ translate_inc('customer_satisfaction') }}</div>
                    </div>   
                        @endif                  

                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4">
                            <div class="text-2xl font-black text-purple-600 mb-1">12,500+</div>
                            <div class="text-xs text-gray-600">{{ translate_inc('completed_orders') }}</div>
                        </div>
                        <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-4">
                            <div class="text-2xl font-black text-orange-600 mb-1">{{ translate_inc('years_count') }}</div>
                            <div class="text-xs text-gray-600">{{ translate_inc('in_market') }}</div>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold">{{ translate_inc('electronics') }}</span>
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full font-semibold">{{ translate_inc('fast_delivery') }}</span>
                        <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-semibold">{{ translate_inc('comprehensive_warranty') }}</span>
                        <span class="px-3 py-1 bg-pink-100 text-pink-700 text-xs rounded-full font-semibold">{{ translate_inc('competitive_prices') }}</span>
                    </div>
                </div>
            </div>
        </div>    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}


               <!-- Contact Info -->
     <!-- Contact Info -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
            <h3 class="text-xl font-black text-gray-900 mb-4">{{ translate_inc('contact_info') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    @if ($organization->phone)
                        
                    <div>
                        <div class="text-xs text-gray-500 mb-1">{{ translate_inc('phone') }}</div>
                        <div class="font-bold text-gray-900" dir="rtl"> <a href="tel: {{ $organization->phone }}"> {{ $organization->phone }}</a> </div>
                    </div>
                    @endif


                </div>

                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                   

                       @if ($organization->email)
                        
                    <div>
                        <div class="text-xs text-gray-500 mb-1">{{ translate_inc('email') }}</div>
                        <div class="font-bold text-gray-900" dir="rtl"> <a href="mailto: {{ $organization->email }}"> {{ $organization->email }}</a> </div>
                    </div>
                    @endif


                </div>

                <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                   

                        @if ($organization->email)
                        
                    <div>
                        <div class="text-xs text-gray-500 mb-1">{{ translate_inc('address') }}</div>
                        <div class="font-bold text-gray-900" dir="rtl"> {{ $organization->address }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

</div>