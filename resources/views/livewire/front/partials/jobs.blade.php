@if (!empty(all_job_offers(3)))
   @php
                        $colorSchemes = [
                        [
                        'bg_from' => 'from-blue-500',
                        'bg_to' => 'to-indigo-600',
                        'icon_from' => 'from-blue-500',
                        'icon_to' => 'to-indigo-600',
                        ],
                        [
                        'bg_from' => 'from-purple-500',
                        'bg_to' => 'to-pink-500',
                        'icon_from' => 'from-purple-500',
                        'icon_to' => 'to-pink-600',
                        ],
                        [
                        'bg_from' => 'from-green-500',
                        'bg_to' => 'to-emerald-500',
                        'icon_from' => 'from-green-500',
                        'icon_to' => 'to-emerald-600',
                        ],
                        ];
  @endphp   
<!-- Job Opportunities Section -->
        <section dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"  id="jobs" class="py-20 px-4 lg:px-8 bg-gradient-to-br from-slate-50 via-purple-50 to-pink-50">
            <div class="container mx-auto">
                <div class="text-center mb-16">
                    <div class="inline-block px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 rounded-full mb-4 animate-pulse">
                        <span class="text-purple-600 font-bold text-sm"> 
                                        {{ translate_inc('new_job_opportunities') }}

                                  </span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
        {{ translate_inc('supply_requests_current') }}
                        {{-- <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">الحالية</span> --}}
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        {{ translate_inc('browse_latest_requests') }}
                    </p>
                </div>

          

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                     @foreach (all_job_offers(3) as $key => $item)
                        @php
                            $scheme = $colorSchemes[$key % count($colorSchemes)];
                        @endphp
                    <!-- Job Card 1 -->
                    <div class="job-card-hover bg-white rounded-3xl p-6 border-2 border-gray-100 shadow-lg">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-4 py-1 bg-green-100 text-green-700 rounded-full text-sm font-bold"> 
    {{ translate_inc('new') }}


                            </span>
                            <span class="text-gray-500 text-sm font-semibold">   
                                @if (!empty($item->created_at))
                                  {{ $item->created_at->diffForHumans()??'' }}  
                                @endif
                            </span>
                        </div>

                        <div class="flex items-start gap-4 mb-4">
                            <div class="h-14 w-14 bg-gradient-to-br   {{ $scheme['bg_from'] }} {{ $scheme['bg_to'] }}  rounded-2xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 mb-1">
                                     {{ localize($item->title)??'' }}

                                </h3>
                                <p class="text-gray-600 text-sm font-semibold"> 
                                 @if (!empty($item->category))
                                     
                                    {{ localize($item->category?->name) }}    
                                 @endif

                                </p>
                            </div>
                        </div>

                        <p class="text-gray-600 mb-4 leading-relaxed">
                                     {{ localize($item->description)??'' }}

                        </p>

                        <div class="flex flex-wrap gap-2 mb-4">
                                
                               @if (!empty($item->category))
                            <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-lg text-xs font-bold"> 
                                     
                                    {{ localize($item->category?->name) }}    

                            </span>

                                 @endif
                        </div>
                           <div class="flex items-center gap-3 mb-5 text-sm">
                            <div class="flex items-center gap-1.5 text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span class="font-semibold">
                                     {{ localize($item->branch?->branch_city?->name) }}

                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 text-gray-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <span class="font-semibold"> {{ translate_inc('apply_work') }} ({{ $item->applications?->count() }}) </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div>
                                <p class="text-sm text-gray-500">
                                    
                                        {{ translate_inc('budget') }}

                                </p>

                                <p class="text-xl font-black text-gray-900"> {{ round_price($item->salary_min) }}    {{ translate_inc('egp_short') }}</p>
                                <p class="text-xl font-black text-gray-900"> {{ round_price($item->salary_max) }}    {{ translate_inc('egp_short') }}</p>
                            </div>
                            <a   href="/job-offers/{{ $item->id }}"   wire:navigate  class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:shadow-xl transition-all">
    {{ translate_inc('submit_offer') }}
                            </a>
                        </div>
                    </div>
                   @endforeach

 
                </div>

                <div class="text-center mt-12">
                    <a href="/job-offers"   wire:navigate class="px-10 py-4 bg-white border-2 border-gray-200 text-gray-700 font-bold rounded-xl hover:shadow-xl transition-all hover:border-indigo-600 hover:text-indigo-600">
                  {{ translate_inc('view_all_opportunities') }}  ({{ all_job_offers()->count() }})
                    </a>
                </div>
            </div>
        </section>

@endif
