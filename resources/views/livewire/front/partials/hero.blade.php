@php
$heroSection = get_highlight_section_by_key('hero');
@endphp
@if (!empty($heroSection))
   
<section dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" id="home" class="pt-12 sm:pt-20 lg:pt-32 pb-8 sm:pb-16 lg:pb-20 px-3 sm:px-6 lg:px-8">
    
    <div class="max-w-7xl mx-auto">
        
        <div class="grid lg:grid-cols-2 gap-6 sm:gap-10 lg:gap-12 items-center">
            <!-- Right Content (RTL: displays on right) -->
            <div class="space-y-3 sm:space-y-5 lg:space-y-8 animate-fade-in-up">
                <div class="inline-block px-2.5 py-1 sm:px-4 sm:py-2 bg-indigo-100 rounded-full">
                    <span class="text-indigo-600 font-bold text-[10px] sm:text-sm">
                       {{ localize($heroSection->subtitle)??'' }}
                            </span>
                </div>

                <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 leading-tight">
                      {{ localize($heroSection->title)??'' }}
                    
                      
                 </h1>

                <p class="text-sm sm:text-lg lg:text-xl text-gray-600 leading-relaxed">
                   {{ localize($heroSection->description)??'' }}
 
                </p>
                   @if (!empty($heroSection->sec_items('center')->get()))

                <div class="flex flex-wrap gap-1.5 sm:gap-3">
                                         @foreach ($heroSection->sec_items('center')->get() as $item)

                    <div class="flex items-center gap-1 sm:gap-2 px-2 sm:px-3 py-1 sm:py-2 bg-white rounded-lg shadow-sm">
                                             {!!  $item->icon??'' !!}

                        <span class="font-semibold sm:font-bold text-[10px] sm:text-sm text-gray-700 whitespace-nowrap">  
                                                {{ localize($item->title??'' )}}

                        </span>
                    </div>
                     @endforeach
                </div>
                   @endif

                   @if (!empty($heroSection->sec_items('bottom')->get()))
                       
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 pt-1 sm:pt-4">
                     @foreach ($heroSection->sec_items('bottom')->get() as $item)
                    <a href="{{ $item->link }}" class="w-full sm:w-auto px-5 sm:px-8 py-2.5 sm:py-4 bg-white text-gray-700 font-bold rounded-lg sm:rounded-xl shadow-md hover:shadow-lg transition-all border-2 border-gray-200 text-xs sm:text-base text-center">
                    {{ localize($item->title??'' )}}
                    </a> 


                     @endforeach
                     
             
                </div>
                   @endif

            </div>

                               @if (!empty($heroSection->sec_items('right')->get()))

            <!-- Left Illustration (RTL: displays on left) -->
            <div class="relative animate-float mt-4 sm:mt-8 lg:mt-0 order-first lg:order-last">
                <div class="relative z-10 bg-white rounded-xl sm:rounded-2xl lg:rounded-3xl shadow-xl sm:shadow-2xl p-3 sm:p-6 lg:p-8 border border-gray-100">
                    <div class="space-y-2 sm:space-y-4 lg:space-y-6">
                        @php
                        $colorSchemes = [
                        [
                        'bg_from' => 'from-blue-50',
                        'bg_to' => 'to-indigo-50',
                        'icon_from' => 'from-blue-500',
                        'icon_to' => 'to-indigo-600',
                        ],
                        [
                        'bg_from' => 'from-purple-50',
                        'bg_to' => 'to-pink-50',
                        'icon_from' => 'from-purple-500',
                        'icon_to' => 'to-pink-600',
                        ],
                        [
                        'bg_from' => 'from-green-50',
                        'bg_to' => 'to-emerald-50',
                        'icon_from' => 'from-green-500',
                        'icon_to' => 'to-emerald-600',
                        ],
                        ];
                        @endphp

                    @foreach ($heroSection->sec_items('right')->get() as $key => $item)
                        @php
                            $scheme = $colorSchemes[$key % count($colorSchemes)];
                        @endphp

                        <div class="flex items-center gap-2 sm:gap-3 lg:gap-4 
                                    p-2 sm:p-3 lg:p-4 
                                    bg-gradient-to-r {{ $scheme['bg_from'] }} {{ $scheme['bg_to'] }} 
                                    rounded-lg sm:rounded-xl">
                            
                            <div class="h-9 w-9 sm:h-12 sm:w-12 lg:h-16 lg:w-16 
                                        bg-gradient-to-br {{ $scheme['icon_from'] }} {{ $scheme['icon_to'] }} 
                                        rounded-lg sm:rounded-xl lg:rounded-2xl 
                                        flex items-center justify-center 
                                        shadow-md sm:shadow-lg flex-shrink-0">
                                {!! $item->icon !!}
                            </div>

                            <div>
                                <p class="text-lg sm:text-2xl lg:text-3xl font-black text-gray-900">
                                    {{ $item->value }}
                                </p>
                                <p class="text-[10px] sm:text-sm font-semibold text-gray-600">
                                    {{ localize($item->title ?? '') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                    </div>
                </div>

                <!-- Background Decorations -->
                <div class="absolute -top-4 -left-4 sm:-top-10 sm:-left-10 w-20 h-20 sm:w-32 sm:h-32 lg:w-40 lg:h-40 bg-gradient-to-br from-indigo-400 to-purple-600 rounded-full opacity-20 blur-2xl sm:blur-3xl"></div>
                <div class="absolute -bottom-4 -right-4 sm:-bottom-10 sm:-right-10 w-20 h-20 sm:w-32 sm:h-32 lg:w-40 lg:h-40 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-full opacity-20 blur-2xl sm:blur-3xl"></div>
            </div>
                   @endif
        </div>
    </div>
</section>
@endif
