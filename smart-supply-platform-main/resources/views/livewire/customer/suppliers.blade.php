   <div class="mb-8">
                     <main class="px-4 lg:px-8 py-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('featured_vendors') }} ⭐</h2>
                        <p class="text-gray-600">{{ translate_inc('trusted_suppliers_high_ratings') }}</p>
                    </div>
                    {{-- <a wire:navigate href="/customer/suppliers" class="text-purple-600 hover:text-purple-700 font-bold text-sm flex items-center gap-2">
                        {{ translate_inc('view_all') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a> --}}
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse($featuredVendors as $vendor)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hover-lift cursor-pointer">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-{{ $vendor['color'] }}-500 to-{{ $vendor['color'] }}-600 flex items-center justify-center text-white font-black text-2xl shadow-md">
                                {{ $vendor['initials'] }}
                            </div>
                            <div class="flex-1">
                                <h4 class="font-black text-gray-900 text-sm mb-1">{{ $vendor['name'] }} ({{ $vendor['organization_number'] }})</h4>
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
                     </main> </div>
            