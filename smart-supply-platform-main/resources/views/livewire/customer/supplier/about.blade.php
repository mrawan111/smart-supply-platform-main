<div class="prose max-w-none">
    {{-- About Us Section --}}
    @if ($aboutSections = get_organization_highlight_sections($organization_id, 'about-us'))
        @foreach ($aboutSections as $section)
            @foreach ($section->items as $item)
                <h3 class="text-2xl font-black text-gray-900 mb-4">
                    {{ localize($item->title) }}
                </h3>
                
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 mb-6">
                    <p class="text-gray-700 leading-relaxed mb-4">
                        {!! localize($item->description) !!}
                    </p>
                </div>
            @endforeach
        @endforeach
    @endif

    {{-- Features Section --}}
    @if ($featureSections = get_organization_highlight_sections($organization_id, 'features'))
        @foreach ($featureSections as $section)
            <h4 class="text-xl font-black text-gray-900 mb-4">
                {!! localize($section->title) !!}
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach ($section->items as $item)
                    <div class="flex items-start gap-3 p-4 bg-orange-50 rounded-xl">
                        <div class="p-2 rounded-lg flex-shrink-0">
                            {{ $item->icon }}
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-900 mb-1">
                                {!! localize($item->title) !!}
                            </h5>
                            <p class="text-sm text-gray-600">
                                {!! localize($item->subtitle) !!}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @endif

    {{-- Services Section --}}
    @if ($serviceSections = get_organization_highlight_sections($organization_id, 'services'))
        <h4 class="text-xl font-black text-gray-900 mb-4">خدماتنا</h4>
        
        @foreach ($serviceSections as $section)
            <ul class="space-y-3 mb-6">
                @foreach ($section->items as $item)
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-purple-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-gray-700">
                            {!! localize($item->title) !!}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endforeach
    @endif

    {{-- Vision Section --}}
    @if ($visionSections = get_organization_highlight_sections($organization_id, 'our_vision'))
        @foreach ($visionSections as $section)
            @foreach ($section->items as $item)
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl p-6 text-white mb-6">
                    <h4 class="text-xl font-black mb-2">
                        {!! localize($item->title) !!}
                    </h4>
                    <p class="leading-relaxed">
                        {!! localize($item->subtitle) !!}
                    </p>
                </div>
            @endforeach
        @endforeach
    @endif

  
</div>