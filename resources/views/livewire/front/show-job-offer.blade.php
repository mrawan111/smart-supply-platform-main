<div dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" id="home" class="pt-12 sm:pt-20 lg:pt-32 pb-8 sm:pb-16 lg:pb-20 px-3 sm:px-6 lg:px-8">
    <main class="container mx-auto max-w-7xl px-4 py-8">
        <div class="grid lg:grid-cols-3 gap-8">
            
            <!-- Right Column - Main Details -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Hero Section -->
                <div class="section-card bg-white rounded-3xl p-8 shadow-lg animate-fade-in">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center gap-3">
                            @if($job_offer->is_active)
                            <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-bold flex items-center gap-2">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                {{ translate_inc('active_open_for_offers') }}
                            </span>
                            @else
                            <span class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full text-sm font-bold">
                                {{ translate_inc('closed') }}
                            </span>
                            @endif
                            
                            @if($job_offer->deadline && \Carbon\Carbon::parse($job_offer->deadline)->diffInDays(now()) <= 3)
                            <span class="px-4 py-2 bg-red-50 text-red-700 rounded-full text-sm font-bold">
                                🔥 {{ translate_inc('urgent') }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-start gap-6 mb-6">
                        <div class="h-20 w-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-xl">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h1 class="text-3xl lg:text-4xl font-black text-gray-900 mb-3">
                                {{ localize($job_offer->title) }}
                            </h1>
                            <div class="flex items-center gap-4 text-gray-600 flex-wrap">
                                <span class="flex items-center gap-2 font-semibold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    {{ localize($organization->name) }}
                                </span>
                                <span class="flex items-center gap-2 font-semibold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $job_offer->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1 font-semibold">{{ translate_inc('offer_number') }}</p>
                            <p class="text-xl font-black text-gray-900">#JO-{{ str_pad($job_offer->id, 4, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1 font-semibold">{{ translate_inc('submitted_offers') }}</p>
                            <p class="text-xl font-black text-gray-900">{{ $job_offer->applications()->count() }} {{ translate_inc('offer') }}</p>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1 font-semibold">{{ translate_inc('location') }}</p>
                            <p class="text-xl font-black text-gray-900">
                                @if($branch && $branch->city)
                                    {{ $branch->city }}
                                @else
                                    {{ localize($job_offer->location) ?? translate_inc('not_specified') }}
                                @endif
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-2xl p-4 text-center">
                            <p class="text-sm text-gray-600 mb-1 font-semibold">{{ translate_inc('ends_in') }}</p>
                            <p class="text-xl font-black text-gray-900">
                                @if($job_offer->deadline)
                                    @php
                                        $deadline = \Carbon\Carbon::parse($job_offer->deadline);
                                        $daysLeft = $deadline->diffInDays(now());
                                    @endphp
                                    @if($daysLeft > 0)
                                        {{ $daysLeft }} {{ translate_inc('days') }}
                                    @else
                                        {{ translate_inc('expired') }}
                                    @endif
                                @else
                                    {{ translate_inc('open') }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="section-card bg-white rounded-3xl p-8 shadow-lg animate-fade-in">
                    <h2 class="text-2xl font-black text-gray-900 mb-4 flex items-center gap-3">
                        <div class="h-10 w-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        {{ translate_inc('job_description') }}
                    </h2>
                    <div class="prose prose-lg max-w-none">
                        <div class="text-gray-700 leading-relaxed mb-4">
                            {!! nl2br(e(localize($job_offer->description))) !!}
                        </div>
                    </div>
                </div>

                <!-- Requirements -->
                @if($job_offer->requirements)
                    @php
                        $requirements = $job_offer->requirements;
                    @endphp
                    @if($requirements && is_array($requirements) && count($requirements) > 0)
                    <div class="section-card bg-white rounded-3xl p-8 shadow-lg animate-fade-in">
                        <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3">
                            <div class="h-10 w-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            {{ translate_inc('requirements') }}
                        </h2>
                        <ul class="space-y-3">
                            @foreach($requirements as $requirement)
                            <li class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-gray-700">{{ localize($requirement) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                @endif

                <!-- Job Details -->
                <div class="section-card bg-white rounded-3xl p-8 shadow-lg animate-fade-in">
                    <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3">
                        <div class="h-10 w-10 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        {{ translate_inc('job_details') }}
                    </h2>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <span class="font-semibold text-gray-900">{{ translate_inc('job_type') }}:</span>
                                <span class="text-gray-700"> {{ translate_inc($job_offer->type) }}</span>
                            </div>
                        </li>
                        
                        @if($job_offer->salary_min || $job_offer->salary_max)
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <span class="font-semibold text-gray-900">{{ translate_inc('salary_range') }}:</span>
                                <span class="text-gray-700">
                                    @if($job_offer->salary_min && $job_offer->salary_max)
                                        {{ number_format($job_offer->salary_min) }} - {{ number_format($job_offer->salary_max) }} {{ translate_inc('currency') }}
                                    @elseif($job_offer->salary_min)
                                        {{ translate_inc('from') }} {{ number_format($job_offer->salary_min) }} {{ translate_inc('currency') }}
                                    @else
                                        {{ translate_inc('up_to') }} {{ number_format($job_offer->salary_max) }} {{ translate_inc('currency') }}
                                    @endif
                                </span>
                            </div>
                        </li>
                        @endif

                        @if($branch)
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            </svg>
                            <div>
                                <span class="font-semibold text-gray-900">{{ translate_inc('branch') }}:</span>
                                <span class="text-gray-700"> {{ localize($branch->name) }}</span>
                                @if($branch->address)
                                    <br><span class="text-sm text-gray-600">{{ $branch->address }}</span>
                                @endif
                            </div>
                        </li>
                        @endif

                        @if($job_offer->deadline)
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-orange-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <span class="font-semibold text-gray-900">{{ translate_inc('application_deadline') }}:</span>
                                <span class="text-gray-700"> {{ \Carbon\Carbon::parse($job_offer->deadline)->format('Y-m-d') }}</span>
                            </div>
                        </li>
                        @endif

                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-purple-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            <div>
                                <span class="font-semibold text-gray-900">{{ translate_inc('category') }}:</span>
                                <span class="text-gray-700"> {{ localize($job_category->name) }}</span>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Left Column - Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Submit Proposal Card -->
                <div class="section-card bg-gradient-to-br from-indigo-600 to-purple-600 rounded-3xl p-8 shadow-2xl sticky top-24 animate-fade-in">
                    <div class="text-center mb-6">
                        <div class="inline-block p-4 bg-white/20 rounded-2xl mb-4">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-2">{{ translate_inc('salary_range') }}</h3>
                        @if($job_offer->salary_min || $job_offer->salary_max)
                            @if($job_offer->salary_min && $job_offer->salary_max)
                            <p class="text-5xl font-black text-white mb-2">{{ number_format(($job_offer->salary_min + $job_offer->salary_max) / 2) }}</p>
                            <p class="text-sm text-white/80">{{ number_format($job_offer->salary_min) }} - {{ number_format($job_offer->salary_max) }}</p>
                            @elseif($job_offer->salary_min)
                            <p class="text-4xl font-black text-white mb-2">{{ translate_inc('from') }} {{ number_format($job_offer->salary_min) }}</p>
                            @else
                            <p class="text-4xl font-black text-white mb-2">{{ translate_inc('up_to') }} {{ number_format($job_offer->salary_max) }}</p>
                            @endif
                        @else
                        <p class="text-3xl font-black text-white mb-2">{{ translate_inc('negotiable') }}</p>
                        @endif
                        <p class="text-xl text-white/90 font-bold">{{ translate_inc('currency') }}</p>
                    </div>
                    
                    <div class="space-y-3 mb-6">
                        @if($job_offer->deadline)
                        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 flex items-center justify-between">
                            <span class="text-white font-bold text-sm">⏰ {{ translate_inc('ends_in') }}</span>
                            <span class="text-white font-black">
                                @php
                                    $deadline = \Carbon\Carbon::parse($job_offer->deadline);
                                    $daysLeft = $deadline->diffInDays(now());
                                @endphp
                                {{ $daysLeft > 0 ? $daysLeft . ' ' . translate_inc('days') : translate_inc('expired') }}
                            </span>
                        </div>
                        @endif
                        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 flex items-center justify-between">
                            <span class="text-white font-bold text-sm">👥 {{ translate_inc('applications') }}</span>
                            <span class="text-white font-black">{{ $job_offer->applications()->count() }}</span>
                        </div>
                    </div>

                    @auth
                        @php
                            $hasApplied = $job_offer->applications()->where('user_id', auth()->id())->exists();
                        @endphp
                        @if($hasApplied)
                            <button disabled class="w-full py-4 bg-white/30 text-white font-black rounded-xl mb-3 cursor-not-allowed">
                                ✓ {{ translate_inc('already_applied') }}
                            </button>
                        @elseif($job_offer->is_active && (!$job_offer->deadline || \Carbon\Carbon::parse($job_offer->deadline)->isFuture()))
                            <button onclick="openApplicationModal()" class="w-full py-4 bg-white text-indigo-600 font-black rounded-xl hover:shadow-2xl transition-all transform hover:scale-105 mb-3">
                                📝 {{ translate_inc('apply_now') }}
                            </button>
                        @else
                            <button disabled class="w-full py-4 bg-white/30 text-white font-black rounded-xl mb-3 cursor-not-allowed">
                                {{ translate_inc('application_closed') }}
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block w-full py-4 bg-white text-indigo-600 font-black rounded-xl hover:shadow-2xl transition-all transform hover:scale-105 mb-3 text-center">
                            🔐 {{ translate_inc('login_to_apply') }}
                        </a>
                    @endauth
                    
                    <p class="text-white/80 text-sm text-center">
                        {{ translate_inc('submit_and_compete') }}
                    </p>
                </div>

                <!-- Company Info -->
                <div class="section-card bg-white rounded-3xl p-6 shadow-lg animate-fade-in">
                    <h3 class="text-xl font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        {{ translate_inc('company_info') }}
                    </h3>
                    
                    <div class="flex items-center gap-4 mb-4">
                        <div class="h-16 w-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <span class="text-white font-black text-2xl">{{ mb_substr(localize($organization->name), 0, 1) }}</span>
                        </div>
                        <div>
                            <h4 class="font-black text-gray-900">{{ localize($organization->name) }}</h4>
                            <span class="text-sm px-3 py-1 rounded-full 
                                @if($organization->status == 'approved') bg-green-100 text-green-700
                                @elseif($organization->status == 'pending') bg-yellow-100 text-yellow-700
                                @else bg-red-100 text-red-700
                                @endif">
                                {{ translate_inc($organization->status) }}
                            </span>
                        </div>
                    </div>

                    @if($organization->description)
                    <p class="text-gray-600 text-sm mb-4">{{ localize($organization->description) }}</p>
                    @endif

                    <div class="space-y-3">
                        @if($organization->type)
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="text-gray-700 font-semibold">{{ translate_inc($organization->type) }}</span>
                        </div>
                        @endif

                        @if($organization->address)
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            </svg>
                            <span class="text-gray-700 font-semibold">{{ $organization->address }}</span>
                        </div>
                        @endif

                        @if($organization->email)
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-gray-700 font-semibold">{{ $organization->email }}</span>
                        </div>
                        @endif

                        @if($organization->phone)
                        <div class="flex items-center gap-3 text-sm">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-gray-700 font-semibold">{{ $organization->phone }}</span>
                        </div>
                        @endif
                    </div>

                    @if($organization->status == 'approved')
                    <button class="w-full mt-4 py-3 border-2 border-indigo-600 text-indigo-600 font-bold rounded-xl hover:bg-indigo-600 hover:text-white transition-all">
                        {{ translate_inc('view_full_profile') }}
                    </button>
                    @endif
                </div>

                <!-- Category Tags -->
                <div class="section-card bg-white rounded-3xl p-6 shadow-lg animate-fade-in">
                    <h3 class="text-xl font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        {{ translate_inc('categories') }}
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-4 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 rounded-xl text-sm font-bold">
                            {{ localize($job_category->name) }}
                        </span>
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 rounded-xl text-sm font-bold">
                            {{ translate_inc($job_offer->type) }}
                        </span>
                        @if($job_offer->deadline && \Carbon\Carbon::parse($job_offer->deadline)->diffInDays(now()) <= 3)
                        <span class="px-4 py-2 bg-gradient-to-r from-red-50 to-pink-50 text-red-700 rounded-xl text-sm font-bold">
                            {{ translate_inc('urgent') }}
                        </span>
                        @endif
                        @if($organization->type)
                        <span class="px-4 py-2 bg-gradient-to-r from-green-50 to-emerald-50 text-green-700 rounded-xl text-sm font-bold">
                            {{ translate_inc($organization->type) }}
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Share -->
                <div class="section-card bg-white rounded-3xl p-6 shadow-lg animate-fade-in">
                    <h3 class="text-xl font-black text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                        </svg>
                        {{ translate_inc('share_offer') }}
                    </h3>
                    <div class="flex gap-3">
                        <button onclick="shareOnFacebook()" class="flex-1 py-3 bg-blue-500 text-white font-bold rounded-xl hover:bg-blue-600 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path>
                            </svg>
                        </button>
                        <button onclick="shareOnWhatsApp()" class="flex-1 py-3 bg-green-500 text-white font-bold rounded-xl hover:bg-green-600 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path>
                            </svg>
                        </button>
                        <button onclick="copyLink()" class="flex-1 py-3 bg-gray-700 text-white font-bold rounded-xl hover:bg-gray-800 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Application Modal -->
  <div  wire:ignore.self id="applicationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-black text-gray-900">{{ translate_inc('apply_for_job') }}</h2>
            <button onclick="closeApplicationModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Global Error Summary -->
        @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
            <div class="flex">
                <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="mr-3">
                    <h3 class="text-sm font-bold text-red-800">{{ translate_inc('form_has_errors') }}</h3>
                    <p class="text-sm text-red-700 mt-1">{{ translate_inc('please_review_fields') }}</p>
                </div>
            </div>
        </div>
        @endif

        <form wire:submit.prevent="submitApplication" class="space-y-6">
            <!-- Personal Information -->
            <div class="bg-gray-50 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">{{ translate_inc('personal_information') }}</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('full_name') }} *
                        </label>
                        <input type="text" 
                               wire:model.blur="full_name" 
                               class="w-full px-4 py-3 rounded-xl border @error('full_name') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('full_name')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('email') }} *
                        </label>
                        <input type="email" 
                               wire:model.blur="email" 
                               class="w-full px-4 py-3 rounded-xl border @error('email') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('phone') }} *
                        </label>
                        <input type="tel" 
                               wire:model.blur="phone" 
                               class="w-full px-4 py-3 rounded-xl border @error('phone') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- National ID -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('national_id') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="national_id" 
                               class="w-full px-4 py-3 rounded-xl border @error('national_id') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('national_id')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('date_of_birth') }}
                        </label>
                        <input type="date" 
                               wire:model.blur="date_of_birth" 
                               class="w-full px-4 py-3 rounded-xl border @error('date_of_birth') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('date_of_birth')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('gender') }}
                        </label>
                        <select wire:model.blur="gender" 
                                class="w-full px-4 py-3 rounded-xl border @error('gender') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">{{ translate_inc('select') }}</option>
                            <option value="male">{{ translate_inc('male') }}</option>
                            <option value="female">{{ translate_inc('female') }}</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('city') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="city" 
                               class="w-full px-4 py-3 rounded-xl border @error('city') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('city')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('address') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="address" 
                               class="w-full px-4 py-3 rounded-xl border @error('address') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('address')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="bg-gray-50 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">{{ translate_inc('professional_information') }}</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <!-- Years of Experience -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('years_of_experience') }}
                        </label>
                        <input type="number" 
                               wire:model.blur="years_of_experience" 
                               min="0" 
                               max="50"
                               class="w-full px-4 py-3 rounded-xl border @error('years_of_experience') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('years_of_experience')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Expected Salary -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('expected_salary') }}
                        </label>
                        <input type="number" 
                               wire:model.blur="expected_salary" 
                               min="0"
                               class="w-full px-4 py-3 rounded-xl border @error('expected_salary') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('expected_salary')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Current Job Title -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('current_job_title') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="current_job_title" 
                               class="w-full px-4 py-3 rounded-xl border @error('current_job_title') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('current_job_title')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Current Company -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('current_company') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="current_company" 
                               class="w-full px-4 py-3 rounded-xl border @error('current_company') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('current_company')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Education Level -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('education_level') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="education_level" 
                               class="w-full px-4 py-3 rounded-xl border @error('education_level') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('education_level')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Major -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ translate_inc('major') }}
                        </label>
                        <input type="text" 
                               wire:model.blur="major" 
                               class="w-full px-4 py-3 rounded-xl border @error('major') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('major')
                            <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="bg-gray-50 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">{{ translate_inc('cover_letter') }}</h3>
                <textarea wire:model.blur="cover_letter" 
                          rows="6" 
                          class="w-full px-4 py-3 rounded-xl border @error('cover_letter') border-red-500 bg-red-50 @else border-gray-300 @enderror focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                          placeholder="{{ translate_inc('cover_letter_placeholder') }}"></textarea>
                @error('cover_letter')
                    <p class="mt-1 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- CV Upload -->
            <div class="bg-gray-50 rounded-2xl p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">{{ translate_inc('upload_cv') }} *</h3>
                <div class="@error('cv') border-2 border-red-500 bg-red-50 rounded-xl p-4 @endif">
                    <input type="file" 
                           wire:model="cv" 
                           accept=".pdf,.doc,.docx" 
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="mt-2 text-xs text-gray-500">{{ translate_inc('allowed_formats') }}: PDF, DOC, DOCX ({{ translate_inc('max_size') }}: 5MB)</p>
                </div>
                @error('cv')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
                
                <div wire:loading wire:target="cv" class="mt-2">
                    <div class="flex items-center gap-2 text-indigo-600">
                        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-sm font-semibold">{{ translate_inc('uploading') }}...</span>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-4">
                <button type="submit" 
                        wire:loading.attr="disabled"
                        class="flex-1 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-black rounded-xl hover:shadow-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="submitApplication">{{ translate_inc('submit_application') }}</span>
                    <span wire:loading wire:target="submitApplication" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ translate_inc('submitting') }}...
                    </span>
                </button>
                <button type="button" 
                        onclick="closeApplicationModal()" 
                        class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all">
                    {{ translate_inc('cancel') }}
                </button>
            </div>
        </form>
    </div>
</div>


    <script>
        function openApplicationModal() {
            document.getElementById('applicationModal').classList.remove('hidden');
        }

        function closeApplicationModal() {
            document.getElementById('applicationModal').classList.add('hidden');
        }

        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function shareOnWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('{{ translate_inc("check_this_job") }}: {{ localize($job_offer->title) }}');
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('{{ translate_inc("link_copied") }}');
            });
        }


           document.addEventListener('livewire:init', () => {
        Livewire.on('application-submitted', () => {
            closeApplicationModal();
        });
    });
    </script>
</div>