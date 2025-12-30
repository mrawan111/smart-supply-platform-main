<div>
    <div class="w-full mb-8">
    <h3 class="text-2xl font-black text-gray-900 mb-6">{{ translate_inc('customer_reviews') }}</h3>
    
    <!-- Rating Summary -->
    <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 mb-6">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Average Rating -->
            <div class="text-center">
                <div class="text-6xl font-black text-purple-600 mb-2">{{ $ratingSummary['average'] }}</div>
                <div class="flex items-center justify-center gap-1 mb-2">
                    <span class="text-yellow-500 text-2xl">{{ $this->getStarsHtml($ratingSummary['average']) }}</span>
                </div>
                <div class="text-sm text-gray-600">
                    {{ translate_inc('from_reviews', ['count' => number_format($ratingSummary['total'])]) }}
                </div>
            </div>
            
            <!-- Rating Breakdown -->
            <div class="flex-1 w-full">
                <div class="space-y-2">
                    @foreach($ratingSummary['breakdown'] as $stars => $data)
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-600 w-16">
                                {{ $stars }} {{ translate_inc($stars == 1 ? 'star' : 'stars') }}
                            </span>
                            <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-purple-500 to-pink-500 transition-all duration-500" 
                                     style="width: {{ $data['percentage'] }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-900 w-12">{{ number_format($data['count']) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-4 mb-6">
        <!-- Rating Filter -->
        <select wire:model.live="filterRating" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="">{{ translate_inc('all_ratings') }}</option>
            <option value="5">5 {{ translate_inc('stars') }}</option>
            <option value="4">4 {{ translate_inc('stars') }}</option>
            <option value="3">3 {{ translate_inc('stars') }}</option>
            <option value="2">2 {{ translate_inc('stars') }}</option>
            <option value="1">1 {{ translate_inc('star') }}</option>
        </select>

        <!-- Sort Filter -->
        <select wire:model.live="sortBy" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            <option value="recent">{{ translate_inc('most_recent') }}</option>
            <option value="helpful">{{ translate_inc('most_helpful') }}</option>
            <option value="highest_rating">{{ translate_inc('highest_rating') }}</option>
            <option value="lowest_rating">{{ translate_inc('lowest_rating') }}</option>
        </select>
    </div>

    <!-- Loading Indicator -->
    <div wire:loading class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
        <p class="mt-2 text-gray-600">{{ translate_inc('loading') }}...</p>
    </div>

    <!-- Individual Reviews -->
    <div wire:loading.remove class="space-y-4">
        @forelse($reviews as $review)
            @php
                $userName = $review->user->name ?? translate_inc('anonymous_user');
                $helpfulVotes = is_array($review->helpful_votes) ? $review->helpful_votes : json_decode($review->helpful_votes, true);
                $upVotes = $helpfulVotes['up'] ?? 0;
                $userVotes = session()->get('review_votes', []);
                $hasVoted = in_array($review->id, $userVotes);
            @endphp

            <div class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition-all">
                <div class="flex items-start gap-4 mb-4">
                    <!-- User Avatar -->
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($userName) }}&background=667eea&color=fff" 
                         class="w-12 h-12 rounded-full" 
                         alt="{{ $userName }}">
                    
                    <div class="flex-1">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-1 flex-wrap gap-2">
                            <h4 class="font-bold text-gray-900">{{ $userName }}</h4>
                            <span class="text-sm text-gray-500">{{ $this->getTimeAgo($review->created_at) }}</span>
                        </div>
                        
                        <!-- Rating & Verification Badge -->
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            <span class="text-yellow-500">{{ $this->getStarsHtml($review->rating) }}</span>
                            @if($review->is_verified)
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full font-semibold">
                                    {{ translate_inc('verified_buyer') }}
                                </span>
                            @endif
                        </div>

                        <!-- Review Title -->
                        @if($review->title)
                            <h5 class="font-bold text-gray-900 mb-2">{{ $review->title }}</h5>
                        @endif
                        
                        <!-- Review Comment -->
                        <p class="text-gray-700 mb-3 leading-relaxed">{{ $review->comment }}</p>

                        <!-- Product Name -->
                        @if($review->product)
                            @php
                                $productName = is_array($review->product->name) 
                                    ? ($review->product->name[app()->getLocale()] ?? $review->product->name['ar']) 
                                    : $review->product->name;
                            @endphp
                            <div class="mb-3">
                                <span class="text-sm text-gray-500">{{ translate_inc('product') }}: </span>
                                <span class="text-sm font-semibold text-purple-600">{{ $productName }}</span>
                            </div>
                        @endif

                        <!-- Review Images -->
                        @if($review->images)
                            @php
                                $images = is_array($review->images) ? $review->images : json_decode($review->images, true);
                            @endphp
                            @if(is_array($images) && count($images) > 0)
                                <div class="flex gap-2 mb-3">
                                    @foreach($images as $image)
                                        <img src="{{ asset('storage/' . $image) }}" 
                                             alt="Review image" 
                                             class="w-20 h-20 object-cover rounded-lg cursor-pointer hover:opacity-75 transition-opacity">
                                    @endforeach
                                </div>
                            @endif
                        @endif

                        <!-- Organization Response -->
                        @if($review->response)
                            <div class="bg-purple-50 border-l-4 border-purple-500 rounded-lg p-4 mt-3">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-purple-900 mb-1">
                                            {{ translate_inc('store_response') }}
                                        </p>
                                        <p class="text-sm text-gray-700">{{ $review->response }}</p>
                                        @if($review->response_date)
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $this->getTimeAgo($review->response_date) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Helpful Button -->
                        <div class="flex items-center gap-2 text-sm text-gray-500 mt-3">
                            <button 
                                wire:click="toggleHelpful({{ $review->id }})"
                                class="flex items-center gap-1 {{ $hasVoted ? 'text-purple-600 font-semibold' : 'hover:text-purple-600' }} transition-colors">
                                <svg class="w-4 h-4" fill="{{ $hasVoted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                                </svg>
                                {{ translate_inc('helpful') }} ({{ number_format($upVotes) }})
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
                <h3 class="text-xl font-bold text-gray-700 mb-2">{{ translate_inc('no_reviews_yet') }}</h3>
                <p class="text-gray-500">{{ translate_inc('be_first_to_review') }}</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($reviews->hasPages())
        <div class="mt-8">
            {{ $reviews->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('vote-updated', () => {
            // Optional: Show a notification
        });

        Livewire.on('show-login-modal', () => {
            alert('{{ translate_inc("please_login_first") }}');
        });
    });
</script>
@endpush
</div>