<div>
    <main class="px-4 lg:px-8 py-8">
        <div class="animate-slide-in">
            <!-- Welcome Banner -->
            <div class="mb-8 bg-gradient-to-r from-purple-600 via-pink-500 to-red-500 rounded-2xl shadow-xl p-8 text-white overflow-hidden relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div>
                            <h2 class="text-3xl font-black mb-3">{{ translate_inc('welcome_user') }} {{ $user->name }}! 👋</h2>
                            <p class="text-white/90 text-lg mb-4">{{ translate_inc('discover_products') }}</p>
                            <div class="flex gap-3 flex-wrap">
                                <a href ="/customer/products" wire:navigate class="px-6 py-3 bg-white text-purple-600 rounded-lg font-bold hover:shadow-lg transition-all flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    {{ translate_inc('browse_products') }}
                                </a>
                                <a href="/customer/offers" wire:navigate class="px-6 py-3 bg-white/20 backdrop-blur-sm text-white rounded-lg font-bold hover:bg-white/30 transition-all flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                    </svg>
                                    {{ translate_inc('special_offers') }}
                                </a>
                            </div>
                        </div>
                        <div class="hidden lg:block">
                            <svg class="w-40 h-40 text-white/20 animate-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 uppercase mb-2">{{ translate_inc('active_orders') }}</p>
                    <h3 class="text-3xl font-black text-gray-900 mb-2">{{ $stats['active_orders'] }}</h3>
                    <p class="text-sm text-gray-600">{{ translate_inc('in_progress') }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 uppercase mb-2">{{ translate_inc('completed_orders') }}</p>
                    <h3 class="text-3xl font-black text-gray-900 mb-2">{{ $stats['completed_orders'] }}</h3>
                    <p class="text-sm text-gray-600">{{ translate_inc('this_month') }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-pink-500 to-red-600 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 uppercase mb-2">{{ translate_inc('favorites') }}</p>
                    <h3 class="text-3xl font-black text-gray-900 mb-2">{{ $stats['favorites'] }}</h3>
                    <p class="text-sm text-gray-600">{{ translate_inc('favorite_product') }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-sm font-semibold text-gray-600 uppercase mb-2">{{ translate_inc('monthly_spending') }}</p>
                    <h3 class="text-3xl font-black text-gray-900 mb-2">{{ number_format($stats['monthly_spending'], 0) }}</h3>
                    <p class="text-sm text-gray-600">{{ translate_inc('currency') }}</p>
                </div>
            </div>

            <!-- Product Offers Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('special_offers_for_you') }} 🎁</h2>
                        <p class="text-gray-600">{{ translate_inc('exclusive_limited_offers') }}</p>
                    </div>
                    <a  href="/customer/offers" wire:navigate class="text-purple-600 hover:text-purple-700 font-bold text-sm flex items-center gap-2">
                        {{ translate_inc('view_all') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                </div>

              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    @forelse($s_offers as $offer)

        @php
            $title        =   localize($offer->title)??'';
            $description  =   localize($offer->description)??'';

            // Defaults if not provided
            $color  = $offer->meta['color'] ?? 'blue';
            $badge  = $offer->meta['badge'] ?? translate_inc('special_offer');

            // Prices
            $originalPrice = $offer->original_price ?? null;
            $finalPrice    = $offer->final_price ?? null;

            // Min order
            $minOrder = $offer->min_order_amount ?? null;

            // Deadline formatting
            $deadline = $offer->end_date ? \Carbon\Carbon::parse($offer->end_date)->format('Y-m-d') : null;
        @endphp

        <div class="bg-gradient-to-br from-{{ $color }}-50 to-{{ $color }}-50 rounded-2xl shadow-lg border-2 border-{{ $color }}-200 overflow-hidden hover-lift">
            <div class="p-6">

                {{-- Badge & Deadline --}}
                <div class="flex items-center justify-between mb-4">
                    <span class="px-4 py-2 bg-{{ $color }}-500 text-white text-sm font-black rounded-full shadow-md">
                        {{ $badge }}
                    </span>

                    @if($deadline)
                        <span class="text-xs text-gray-600 font-semibold">{{ $deadline }}</span>
                    @endif
                </div>

                {{-- Image or Placeholder --}}
                <div class="mb-4">
                    @if($offer->image)
                        <div class="w-full h-40 bg-white rounded-xl overflow-hidden mb-4">
                            <img src="{{ url_storage($offer->image) }}" 
                                 alt="{{ $title }}" 
                                 class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-full h-40 bg-white rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
            </svg>
                        </div>
                    @endif

                    {{-- Title & Description --}}
                    <h3 class="text-lg font-black text-gray-900 mb-2">{{ $title }}</h3>
                    <p class="text-sm text-gray-600 mb-3">{{ $description }}</p>
 <span class="text-xl font-black">
                                                  {{ number_format($offer['total_price'], 0) }}  {{ translate_inc('currency') }}
                                            </span>
                    {{-- Price Section --}}
                    @if($originalPrice && $finalPrice)
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs text-gray-500 line-through">
                                {{ $originalPrice }} {{ translate_inc('currency') }}
                            </span>
                            <span class="text-xl font-black text-{{ $color }}-600">
                                {{ $finalPrice }} {{ translate_inc('currency') }}
                            </span>
                        </div>
                    @elseif($minOrder)
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xl font-black text-{{ $color }}-600">
                                {{ translate_inc('from') }} {{ $minOrder }} {{ translate_inc('currency') }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Action --}}
                <button 
                    wire:click="viewOffer({{ $offer->id }})"
                    class="w-full px-4 py-3 bg-gradient-to-r from-{{ $color }}-500 to-{{ $color }}-600 text-white rounded-xl font-bold hover:shadow-xl transition-all"
                >
                    {{ translate_inc('benefit_now') }}
                </button>
            </div>
        </div>

    @empty

        {{-- Empty State --}}
        <div class="col-span-3 text-center py-12">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
            </svg>
            <p class="text-gray-500 text-lg">{{ translate_inc('no_offers_available') }}</p>
        </div>

    @endforelse
    
</div>

            </div>

            <!-- Job Offers Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('job_opportunities') }} 💼</h2>
                        <p class="text-gray-600">{{ translate_inc('career_opportunities') }}</p>
                    </div>
                    <a  href="/customer/job-opportunities" wire:navigate class="text-purple-600 hover:text-purple-700 font-bold text-sm flex items-center gap-2">
                        {{ translate_inc('view_all') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($jobOffers as $job)
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover-lift">
                            <div class="p-6">
                                <!-- Header with Category Badge -->
                                <div class="flex items-start justify-between mb-4">
                                    <span class="px-3 py-1 bg-{{ $job['color'] }}-100 text-{{ $job['color'] }}-700 text-xs rounded-full font-semibold">
                                        {{ $job['category'] }}
                                    </span>
                                    @if($job['days_remaining'] !== null && $job['days_remaining'] > 0)
                                    <span class="text-xs text-red-600 font-semibold">
                                        {{ round($job['days_remaining'],1) }} {{ translate_inc('days_left') }}
                                    </span>
                                    @endif
                                </div>

                                <!-- Job Title -->
                                <h3 class="text-lg font-black text-gray-900 mb-2">{{ $job['title'] }}</h3>
                                
                                <!-- Organization -->
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="text-sm text-gray-600">{{ $job['organization'] }}</span>
                                </div>

                                <!-- Description -->
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $job['description'] }}</p>

                                <!-- Job Details -->
                                <div class="space-y-2 mb-4">
                                    <!-- Location -->
                                    @if($job['location'])
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-gray-600">{{ $job['location'] }}</span>
                                    </div>
                                    @endif

                                    <!-- Job Type -->
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="text-gray-600">{{ $job['type_label'] }}</span>
                                    </div>

                                    <!-- Salary Range -->
                                    @if($job['salary_min'] || $job['salary_max'])
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="text-gray-600 font-semibold">
                                            @if($job['salary_min'] && $job['salary_max'])
                                                {{ number_format($job['salary_min'], 0) }} - {{ number_format($job['salary_max'], 0) }} {{ translate_inc('currency') }}
                                            @elseif($job['salary_min'])
                                                {{ translate_inc('from') }} {{ number_format($job['salary_min'], 0) }} {{ translate_inc('currency') }}
                                            @else
                                                {{ translate_inc('up_to') }} {{ number_format($job['salary_max'], 0) }} {{ translate_inc('currency') }}
                                            @endif
                                        </span>
                                    </div>
                                    @endif
                                </div>

                                <!-- Action Button -->
                                <button wire:click="viewJobOffer({{ $job['id'] }})" class="w-full px-4 py-3 bg-gradient-to-r from-{{ $job['color'] }}-600 to-{{ $job['color'] }}-700 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    {{ translate_inc('view_details') }}
                                </button>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-3 text-center py-12">
                            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-gray-500 text-lg">{{ translate_inc('no_jobs_available') }}</p>
                        </div>
                        @endforelse
                    </div>
            </div>

            <!-- Medical Products Section -->
            @livewire('customer.section.products')
          

            <!-- Featured Vendors Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('featured_vendors') }} ⭐</h2>
                        <p class="text-gray-600">{{ translate_inc('trusted_suppliers_high_ratings') }}</p>
                    </div>
                    <a wire:navigate href="/customer/suppliers" class="text-purple-600 hover:text-purple-700 font-bold text-sm flex items-center gap-2">
                        {{ translate_inc('view_all') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($featuredVendors as $vendor)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift cursor-pointer">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-{{ $vendor['color'] }}-500 to-{{ $vendor['color'] }}-600 flex items-center justify-center text-white font-black text-2xl shadow-md">
                                {{ $vendor['initials'] }}
                            </div>
                            <div class="flex-1">
                                <h4 class="font-black text-gray-900 text-sm mb-1">{{ $vendor['name'] }}</h4>
                                <div class="flex items-center gap-1">
                                    @php
                                        $fullStars = floor($vendor['rating']);
                                        $halfStar = ($vendor['rating'] - $fullStars) >= 0.5;
                                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                    @endphp
                                    <span class="text-yellow-500 text-sm">
                                        @for($i = 0; $i < $fullStars; $i++)★@endfor
                                        @if($halfStar)☆@endif
                                        @for($i = 0; $i < $emptyStars; $i++)☆@endfor
                                    </span>
                                    <span class="text-xs text-gray-500">({{ $vendor['rating'] }})</span>
                                </div>
                                @if(isset($vendor['review_count']) && $vendor['review_count'] > 0)
                                <p class="text-xs text-gray-400">{{ $vendor['review_count'] }} {{ translate_inc('reviews') }}</p>
                                @endif
                            </div>
                        </div>
                        
                        @if($vendor['description'])
                        <p class="text-xs text-gray-600 mb-4 line-clamp-2">{{ $vendor['description'] }}</p>
                        @endif
                        
                        @if(isset($vendor['products_count']))
                        <p class="text-xs text-gray-500 mb-4">{{ $vendor['products_count'] }} {{ translate_inc('products') }}</p>
                        @endif
                        
                        @if(!empty($vendor['tags']))
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($vendor['tags'] as $tag)
                            <span class="px-2 py-1 bg-{{ $vendor['color'] }}-100 text-{{ $vendor['color'] }}-700 text-xs rounded-full font-semibold">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                        
                    <a  href="/customer/suppliers/{{ $vendor['id']  }}" wire:navigate  
                            class="w-full px-4 py-2 bg-gradient-to-r from-{{ $vendor['color'] }}-600 to-{{ $vendor['color'] }}-700 text-white rounded-lg font-bold hover:shadow-lg transition-all text-sm">
                            {{ translate_inc('visit_store') }}
                        </a>
                    </div>
                    @empty
                    <div class="col-span-4 text-center py-8">
                        <p class="text-gray-500">{{ translate_inc('no_vendors_available') }}</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Featured Vendors & Orders Section -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Recent Orders Table -->
                <div class="xl:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                            <h3 class="text-xl font-black text-gray-900">{{ translate_inc('recent_orders') }} 📦</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">{{ translate_inc('order_number') }}</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">{{ translate_inc('supplier') }}</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">{{ translate_inc('amount') }}</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">{{ translate_inc('status') }}</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">{{ translate_inc('action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach($recentOrders as $order)
                                    <tr class="hover:bg-gray-50 transition-all">
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-bold text-purple-600">#{{ $order['order_number'] }}</p>
                                            <p class="text-xs text-gray-500">{{ $order['date'] }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-md">
                                                    {{ substr($order['supplier'], 0, 2) }}
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-gray-900">{{ $order['supplier'] }}</p>
                                                    <p class="text-xs text-gray-500">{{ $order['supplier_type'] }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-black text-gray-900">{{ number_format($order['amount'], 0) }} {{ translate_inc('currency') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold 
                                                @if($order['status'] == 'completed') bg-green-100 text-green-700
                                                @elseif($order['status'] == 'processing') bg-blue-100 text-blue-700
                                                @else bg-yellow-100 text-yellow-700 @endif">
                                                <span class="h-2 w-2 rounded-full animate-pulse 
                                                    @if($order['status'] == 'completed') bg-green-500
                                                    @elseif($order['status'] == 'processing') bg-blue-500
                                                    @else bg-yellow-500 @endif"></span>
                                                {{ $order['status_ar'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a   href ="/customer/orders/{{  $order['id'] }}" wire:navigate  class="text-purple-600 hover:text-purple-700 font-bold text-xs">{{ translate_inc('track') }}</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-lg font-black text-gray-900 mb-4">{{ translate_inc('quick_actions') }}</h3>
                        <div class="space-y-3">
                            <a href="/customer/purchase-request" wire:navigate class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all shadow-sm hover:shadow-md bg-gradient-to-r from-purple-600 to-pink-600 text-white">
                                <div class="bg-white/20 p-2 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                </div>
                                <span class="font-bold text-sm">{{ translate_inc('new_order') }}</span>
                            </a>
                            <a href="/customer/suppliers" wire:navigate class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all shadow-sm hover:shadow-md bg-white border-2 border-purple-600 text-purple-600">
                                <div class="bg-purple-100 p-2 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <span class="font-bold text-sm">{{ translate_inc('browse_suppliers') }}</span>
                            </a>
                            
                        </div>
                    </div>

                    <!-- Activity Feed -->
                  <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-4">
        <h4 class="text-lg font-black text-gray-900">{{ translate_inc('recent_activity') }}</h4>
        <span class="text-xs text-gray-500 font-medium">{{ count($activityFeed) }} {{ translate_inc('activities') }}</span>
    </div>
    
    <div class="space-y-3 max-h-96 overflow-y-auto custom-scrollbar">
        @forelse($activityFeed as $activity)
            <div class="flex gap-3 p-3 rounded-xl hover:bg-gray-50 transition-all duration-200 group cursor-pointer">
                {{-- Status Indicator --}}
                <div class="relative flex-shrink-0">
                    <div class="h-10 w-10 rounded-full flex items-center justify-center bg-{{ $activity['color'] }}-100 ring-4 ring-{{ $activity['color'] }}-50 group-hover:ring-{{ $activity['color'] }}-100 transition-all">
                        <svg class="h-5 w-5 text-{{ $activity['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($activity['icon'] === 'check-circle')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @elseif($activity['icon'] === 'clock')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @elseif($activity['icon'] === 'x-circle')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            @endif
                        </svg>
                    </div>
                </div>

                {{-- Activity Content --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-900 font-semibold truncate">
                        {{ $activity['message'] }}
                    </p>
                    <div class="flex items-center gap-2 mt-1">
                        <p class="text-xs text-gray-500">{{ $activity['time'] }}</p>
                        @if(isset($activity['data']['quantity']) && isset($activity['data']['price']))
                            <span class="text-xs text-gray-400">•</span>
                            <p class="text-xs text-gray-600 font-medium">
                                {{ $activity['data']['quantity'] }} {{ translate_inc('items') }} 
                                • {{ number_format($activity['data']['price'] * $activity['data']['quantity'], 2) }} {{ translate_inc('currency') }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Arrow Indicator --}}
                <div class="flex items-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>
        @empty
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <p class="mt-2 text-sm text-gray-500">{{ translate_inc('no_recent_activity') }}</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

                    <!-- Wallet Card -->
                    <div class="bg-gradient-to-br from-purple-600 via-pink-500 to-red-500 rounded-2xl shadow-lg p-6 text-white">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold">{{ translate_inc('wallet') }}</h4>
                        </div>
                        <div class="mb-4">
                            <p class="text-sm text-white/80 mb-1">{{ translate_inc('available_balance') }}</p>
                            <h3 class="text-3xl font-black">{{ number_format($user->wallet ?? 0, 0) }} {{ translate_inc('currency') }}</h3>
                        </div>
                        <div class="flex gap-2">
                            <button class="flex-1 px-4 py-2 bg-white text-purple-600 rounded-lg font-bold hover:shadow-lg transition-all text-sm">
                                {{ translate_inc('recharge') }}
                            </button>
                            <button class="flex-1 px-4 py-2 bg-white/20 backdrop-blur-sm text-white rounded-lg font-bold hover:bg-white/30 transition-all text-sm">
                                {{ translate_inc('withdraw') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>