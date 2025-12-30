<div>
  <div>
    <main class="px-4 lg:px-8 py-8">
        
        <!-- Back Button -->
        <div class="mb-6">
            <a wire:navigate href="{{ route('customer.job-opportunities') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="font-semibold">{{ translate_inc('back_to_jobs') }}</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Job Header Card -->
                <div class="bg-gradient-to-br from-{{ $jobOffer['color'] }}-600 to-{{ $jobOffer['color'] }}-800 rounded-3xl shadow-2xl p-8 text-white">
                    <div class="flex items-start justify-between mb-6">
                        <span class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm rounded-full font-bold">
                            {{ $jobOffer['category'] }}
                        </span>
                        @if($jobOffer['days_remaining'] !== null && $jobOffer['days_remaining'] > 0)
                        <div class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                            <span class="text-sm font-bold">⏰ {{ round($jobOffer['days_remaining'], 1) }} {{ translate_inc('days_left') }}</span>
                        </div>
                        @endif
                    </div>

                    <h1 class="text-4xl font-black mb-4">{{ $jobOffer['title'] }}</h1>
                    
                    <div class="flex flex-wrap items-center gap-4 text-white/90">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="font-semibold">{{ $jobOffer['organization'] }}</span>
                        </div>
                        
                        @if($jobOffer['location'])
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>{{ $jobOffer['location'] }}</span>
                        </div>
                        @endif
                        
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $jobOffer['type_label'] }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-white/20">
                        <div class="flex flex-wrap items-center gap-6">
                            @if($jobOffer['salary_min'] || $jobOffer['salary_max'])
                            <div>
                                <div class="text-sm text-white/70 mb-1">{{ translate_inc('salary') }}</div>
                                <div class="text-2xl font-black">
                                    @if($jobOffer['salary_min'] && $jobOffer['salary_max'])
                                        {{ number_format($jobOffer['salary_min'], 0) }} - {{ number_format($jobOffer['salary_max'], 0) }}
                                    @elseif($jobOffer['salary_min'])
                                        {{ translate_inc('from') }} {{ number_format($jobOffer['salary_min'], 0) }}
                                    @else
                                        {{ translate_inc('up_to') }} {{ number_format($jobOffer['salary_max'], 0) }}
                                    @endif
                                    <span class="text-lg">{{ translate_inc('sar') }}</span>
                                </div>
                            </div>
                            @endif

                            @if($jobOffer['experience_years'])
                            <div>
                                <div class="text-sm text-white/70 mb-1">{{ translate_inc('experience') }}</div>
                                <div class="text-2xl font-black">{{ $jobOffer['experience_years'] }} {{ translate_inc('years') }}</div>
                            </div>
                            @endif

                            <div>
                                <div class="text-sm text-white/70 mb-1">{{ translate_inc('posted') }}</div>
                                <div class="text-lg font-bold">{{ $jobOffer['created_at'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                @if($jobOffer['description'])
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-{{ $jobOffer['color'] }}-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-{{ $jobOffer['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('job_description') }}</h2>
                    </div>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($jobOffer['description'])) !!}
                    </div>
                </div>
                @endif

                <!-- Responsibilities -->
                @if($jobOffer['responsibilities'])
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('responsibilities') }}</h2>
                    </div>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($jobOffer['responsibilities'])) !!}
                    </div>
                </div>
                @endif

                <!-- Requirements -->
                @if($jobOffer['requirements'])
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('requirements') }}</h2>
                    </div>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">

 
 
    <ul class="list-disc pl-6">
        @foreach ($jobOffer['requirements'] as $item)
                <li> {{  $item }}</li>
        @endforeach
         
       
    </ul>
 
                   
                    </div>
                </div>
                @endif

                <!-- Benefits -->
                @if($jobOffer['benefits'])
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl shadow-lg border border-green-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('benefits') }}</h2>
                    </div>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($jobOffer['benefits'])) !!}
                    </div>
                </div>
                @endif

            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Apply Card -->
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 sticky top-6">
                    <button wire:click="applyForJob" class="w-full px-6 py-4 bg-gradient-to-r from-{{ $jobOffer['color'] }}-600 to-{{ $jobOffer['color'] }}-700 text-white rounded-xl font-black text-lg hover:shadow-2xl transition-all transform hover:scale-105 flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ translate_inc('apply_now') }}
                    </button>

                    @if($jobOffer['deadline_formatted'])
                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                        <div class="flex items-center gap-2 text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <div class="text-xs font-semibold">{{ translate_inc('application_deadline') }}</div>
                                <div class="font-black">{{ $jobOffer['deadline_formatted'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-6 pt-6 border-t border-gray-200 space-y-3">
                        <button class="w-full px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                            {{ translate_inc('save_job') }}
                        </button>
                        
                        <button class="w-full px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            {{ translate_inc('share_job') }}
                        </button>
                    </div>
                </div>

                <!-- Similar Jobs -->
                @if(count($jobOffers) > 0)
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-xl font-black text-gray-900 mb-4">{{ translate_inc('similar_jobs') }}</h3>
                    <div class="space-y-4">
                        @foreach($jobOffers as $job)
                        <div wire:click="viewJob({{ $job['id'] }})" class="p-4 border border-gray-200 rounded-xl hover:border-{{ $job['color'] }}-500 hover:shadow-lg transition-all cursor-pointer">
                            <div class="flex items-start justify-between mb-2">
                                <span class="px-2 py-1 bg-{{ $job['color'] }}-100 text-{{ $job['color'] }}-700 text-xs rounded-full font-bold">
                                    {{ $job['category'] }}
                                </span>
                            </div>
                            <h4 class="font-black text-gray-900 mb-1">{{ $job['title'] }}</h4>
                            <p class="text-sm text-gray-600 mb-2">{{ $job['organization'] }}</p>
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <span>{{ $job['type_label'] }}</span>
                                @if($job['location'])
                                <span>•</span>
                                <span>{{ $job['location'] }}</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

        </div>

    </main>

    @if(session()->has('message'))
    <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 animate-bounce">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="font-bold">{{ session('message') }}</span>
    </div>
    @endif
</div>

<style>
.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
}

.prose {
    line-height: 1.8;
}

.prose p {
    margin-bottom: 1rem;
}
</style>  {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
</div>
