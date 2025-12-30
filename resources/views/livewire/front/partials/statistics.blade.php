@php
$mainstatsSection = get_highlight_section_by_key('main-stats');
$additionalstatsSection = get_highlight_section_by_key('additional-stats');
$partnersSection = get_highlight_section_by_key('partners');
@endphp
@if (!empty($mainstatsSection))
<section  dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"   class="py-20 px-4 lg:px-8 bg-white">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <div class="inline-block px-4 py-2 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full mb-4">
                <span class="text-green-600 font-bold text-sm">📊    {{ localize($mainstatsSection->subtitle)??'' }}</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
             {{ localize($mainstatsSection->title)??'' }}
                {{-- <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-600 to-emerald-600">عن نفسها</span> --}}
            </h2>
        </div>
        @if (!empty($mainstatsSection->sec_items('center')->get()))
        <div class="grid md:grid-cols-4 gap-8">
            @foreach ($mainstatsSection->sec_items('center')->get() as $key => $item)
                @php
                    $meta = is_string($item->meta) ? json_decode($item->meta, true) : $item->meta;
                    $title = is_string($item->title) ? json_decode($item->title, true) : $item->title;
                    $subtitle = is_string($item->subtitle) ? json_decode($item->subtitle, true) : $item->subtitle;
                    
                    // Get current locale (adjust based on your app's locale system)
                    $locale = app()->getLocale();
                    
                    // Extract gradient classes from meta
                    $gradient = $meta['gradient'] ?? 'from-blue-50 to-indigo-50';
                    $textGradient = $meta['text_gradient'] ?? 'from-blue-600 to-indigo-600';
                    $border = $meta['border'] ?? 'border-blue-100';
                    
                    // Check if subtitle contains stars (for satisfaction rate)
                    $hasStars = strpos($subtitle[$locale] ?? '', '⭐') !== false;
                @endphp
                
                <!-- Stat Card: {{ $title[$locale] ?? $title['en'] ?? '' }} -->
                <div class="bg-gradient-to-br {{ $gradient }} rounded-3xl p-8 text-center border-2 {{ $border }} hover:shadow-2xl transition-all transform hover:scale-105">
                    <div class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r {{ $textGradient }} mb-2">
                        {{ $item->value ?? '' }}{{ $item->unit ?? '' }}
                    </div>
                    <p class="text-gray-600 font-bold">{{ $title[$locale] ?? $title['en'] ?? '' }}</p>
                    
                    <div class="mt-4 flex items-center justify-center gap-1 {{ $hasStars ? '' : 'text-green-600' }} text-sm font-semibold">
                        @if ($hasStars)
                            <!-- Display stars for satisfaction rate -->
                            <div class="flex gap-0.5">
                                @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                @endfor
                            </div>
                        @else
                            <!-- Display growth indicator -->
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            <span>{{ $subtitle[$locale] ?? $subtitle['en'] ?? '' }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @endif

     


        @if (!empty($partnersSection))
            <!-- Partners Section -->
            <section class="mt-16 px-4">
                <div class="max-w-7xl mx-auto">
                    <!-- Section Title -->
                    @if (!empty($partnersSection->title))
                        <div class="text-center mb-8">
                            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                                {{ localize($partnersSection->title) }}
                            </h2>
                            <div class="w-20 h-1 bg-blue-600 mx-auto rounded-full"></div>
                        </div>
                    @endif

                    <!-- Partners Grid -->
                    @if (!empty($partnersSection->sec_items('center')->get()))
                        <div class="flex flex-wrap items-center justify-center gap-6 md:gap-8 lg:gap-10">
                            @foreach ($partnersSection->sec_items('center')->get() as $item)
                                <a 
                                    href="{{ $item->link }}" 
                                    class="group relative h-16 w-36 md:h-20 md:w-40 bg-white border-2 border-gray-200 rounded-xl 
                                        flex items-center justify-center p-4 transition-all duration-300 
                                        hover:border-blue-500 hover:shadow-lg hover:scale-105"
                                    title="{{ localize($item->title) }}"
                                >
                                    @if (!empty($item->image))
                                        <!-- Image Display -->
                                        <img 
                                            src="{{ url_storage($item->image) }}" 
                                            alt="{{ localize($item->title) }}" 
                                            class="max-h-full max-w-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300"
                                        />
                                    @else
                                        <!-- Fallback Text -->
                                        <span class="text-gray-600 font-semibold text-sm text-center group-hover:text-blue-600 transition-colors">
                                            {{ localize($item->title) }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif



    </div>
</section>
@endif