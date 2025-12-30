@php
$featuresSection = get_highlight_section_by_key('features');
@endphp
@if (!empty($featuresSection))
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

<section  dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"  id="features" class="py-20 px-4 lg:px-8 bg-white">
    <div class="container mx-auto">
        <div class="text-center mb-16">
            <div class="inline-block px-4 py-2 bg-indigo-100 rounded-full mb-4">
                <span class="text-indigo-600 font-bold text-sm">✨  


                      {{ localize($featuresSection->subtitle)??'' }}
                </span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
     
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">   
{{ localize($featuresSection->title)??'' }}

                </span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
{{ localize($featuresSection->description)??'' }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
              @foreach ($featuresSection->sec_items('other')->get() as $key => $item)
                        @php
                            $scheme = $colorSchemes[$key % count($colorSchemes)];
                        @endphp

            <!-- Goal Card -->
            <div class="bg-gradient-to-br  {{ $scheme['bg_from'] }} {{ $scheme['bg_to'] }}  rounded-3xl p-8 border-2 border-blue-100 hover:shadow-2xl transition-all">
                <div class="h-16 w-16 bg-gradient-to-br  {{ $scheme['icon_from'] }} {{ $scheme['icon_to'] }}  rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                   {!! $item->icon !!}
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4"> 
                {{ localize($item->title)??'' }}
    
                </h3>
                <p class="text-gray-600 leading-relaxed">
                 {!! localize($item->description)??'' !!}
                </p>
            </div>
            @endforeach

            
        </div>
    </div>
</section>
@endif
