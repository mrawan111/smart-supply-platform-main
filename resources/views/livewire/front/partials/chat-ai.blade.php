<div>
    <!-- Floating Chat Button (when closed) -->
    @if(!$isOpen)
        <button 
            wire:click="toggleChat"
            class="fixed bottom-6 left-6 w-16 h-16 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-110 transition-all duration-300 flex items-center justify-center z-50 group"
            aria-label="{{ translate_inc('open_ai_capsule') }}"
        >
            <svg class="w-8 h-8 text-white group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full text-white text-xs flex items-center justify-center font-bold animate-pulse">
                AI
            </span>
        </button>
    @endif

    <!-- Chat Window (when open) -->
    @if($isOpen)
        <div class="fixed bottom-6 left-6 w-96 h-[600px] bg-white rounded-2xl shadow-2xl z-50 flex flex-col overflow-hidden animate-slide-up">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white px-4 py-3 shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 rtl:space-x-reverse">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm">كبسولة AI</h3>
                            <p class="text-xs text-pink-100">{{ $activeTab === 'ai' ? $this->getModelDisplayName($selectedModel) : 'استبيان تفاعلي' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 rtl:space-x-reverse">
                        @if($activeTab === 'ai')
                            <button 
                                wire:click="clearChat" 
                                class="p-2 hover:bg-white/20 rounded-lg transition duration-200"
                                title="مسح المحادثة"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        @else
                            <button 
                                wire:click="resetTree" 
                                class="p-2 hover:bg-white/20 rounded-lg transition duration-200"
                                title="إعادة تعيين الاستبيان"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </button>
                        @endif
                        <button 
                            wire:click="toggleChat"
                            class="p-2 hover:bg-white/20 rounded-lg transition duration-200"
                            title="إغلاق"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="mt-3 flex gap-2">
                    <button 
                        wire:click="switchTab('ai')"
                        class="flex-1 px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ $activeTab === 'ai' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                            دردشة AI
                        </div>
                    </button>
                    <button 
                        wire:click="switchTab('tree')"
                        class="flex-1 px-3 py-2 text-sm rounded-lg transition-all duration-200 {{ $activeTab === 'tree' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        <div class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            استبيان
                        </div>
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-hidden">
                <!-- AI Chat Tab Content -->
                @if($activeTab === 'ai')
                    <div class="h-full flex flex-col">
                        <!-- Messages Container -->
                        <div 
                            class="flex-1 overflow-y-auto px-4 py-4 bg-gray-50 scroll-smooth" 
                            id="messages-container"
                            wire:poll.5s
                        >
                            <div class="space-y-3">
                                @foreach($messages as $index => $message)
                                    @if($message['role'] !== 'system')
                                        <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}" wire:key="message-{{ $index }}">
                                            <div class="flex items-start space-x-2 rtl:space-x-reverse max-w-[85%] {{ $message['role'] === 'user' ? 'flex-row-reverse' : '' }}">
                                                <!-- Avatar -->
                                                <div class="flex-shrink-0">
                                                    @if($message['role'] === 'user')
                                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#cd2a8f] to-[#e94396] flex items-center justify-center text-white text-xs font-semibold shadow">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                            </svg>
                                                        </div>
                                                    @else
                                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-[#cd2a8f] flex items-center justify-center text-white shadow">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Message Content -->
                                                <div class="flex flex-col w-full">
                                                    <div class="px-3 py-2 rounded-2xl {{ $message['role'] === 'user' ? 'bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-br-sm' : 'bg-white border border-gray-200 rounded-bl-sm' }} shadow-sm">
                                                        <p class="text-sm leading-relaxed whitespace-pre-wrap break-words">{!! nl2br(e($message['content'])) !!}</p>
                                                    </div>

                                                    <!-- Products Display -->
                                                    @if(isset($message['products']) && !empty($message['products']))
                                                        <div class="mt-2 space-y-2">
                                                            @foreach($message['products'] as $product)
                                                                <div class="bg-white border border-gray-200 rounded-lg p-3 hover:shadow-md transition-all duration-200 cursor-pointer group">
                                                                    <div class="flex gap-3">
                                                                        <!-- Product Image -->
                                                                        <div class="flex-shrink-0">
                                                                            @if(!empty($product['image']))
                                                                                <img 
                                                                                    src="{{ url_storage($product['image']) }}" 
                                                                                    alt="{{ is_array($product['product_name']) ? ($product['product_name']['en'] ?? $product['product_name']['ar']) : localize($product['product_name']) }}"
                                                                                    class="w-16 h-16 object-cover rounded-lg"
                                                                                    onerror="this.src='https://via.placeholder.com/64?text=No+Image'"
                                                                                >
                                                                            @else
                                                                                <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center">
                                                                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                                                    </svg>
                                                                                </div>
                                                                            @endif
                                                                        </div>

                                                                        <!-- Product Info -->
                                                                        <div class="flex-1 min-w-0">
                                                                            <h4 class="font-semibold text-sm text-gray-800 truncate group-hover:text-[#cd2a8f] transition-colors">
                                                                                {{  localize($product['product_name']) }}
                                                                            </h4>
                                                                            
                                                                            <!-- Category & Brand -->
                                                                            <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                                                                                @if(!empty($product['category']))
                                                                                    <span class="px-2 py-0.5 bg-gray-100 rounded">
                                                                                        {{ localize($product['category']) }}
                                                                                    </span>
                                                                                @endif
                                                                                @if(!empty($product['brand']))
                                                                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded">
                                                                                        {{ is_array($product['brand']) ? ($product['brand']['ar'] ?? $product['brand']['en']) : $product['brand'] }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>

                                                                            <!-- Price -->
                                                                            <div class="mt-2 flex items-center gap-2">
                                                                                @if($product['discount'] > 0)
                                                                                    <div class="flex items-center gap-2">
                                                                                        <span class="text-sm font-bold text-[#cd2a8f]">
                                                                                            ${{ number_format($product['product_price']??1, 2) }}
                                                                                        </span>
                                                                                        <span class="text-xs text-gray-400 line-through">
                                                                                            ${{ number_format($product['product_price']??0, 2) }}
                                                                                        </span>
                                                                                        <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded font-medium">
                                                                                            -${{ number_format($product['product_price_discount']??0, 2) }}
                                                                                        </span>
                                                                                    </div>
                                                                                @else
                                                                                    <span class="text-sm font-bold text-[#cd2a8f]">
                                                                                        ${{ number_format($product['product_price']??1, 2) }}
                                                                                    </span>
                                                                                @endif
                                                                            </div>

                                                                            <!-- SKU & Unit -->
                                                                            <div class="mt-1 flex items-center gap-3 text-xs text-gray-500">
                                                                                @if(!empty($product['sku']))
                                                                                    <span class="flex items-center gap-1">
                                                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                                                                        </svg>
                                                                                        {{ $product['sku'] }}
                                                                                    </span>
                                                                                @endif
                                                                                @if(!empty($product['unit']))
                                                                                    <span>{{ $product['unit'] }}</span>
                                                                                @endif
                                                                            </div>
                                                                        </div>

                                                                        <!-- View Button -->
                                                                        <div class="flex-shrink-0 flex items-center">
                                                                            <a 
                                                                                href="/customer/products/{{$product['unique_row_id']}}" 
                                                                                class="p-2 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-lg hover:shadow-lg transition-all opacity-0 group-hover:opacity-100"
                                                                                title="عرض المنتج"
                                                                            >
                                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                                                </svg>
                                                                            </a>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Featured Badge -->
                                                                    @if($product['is_feature'])
                                                                        <div class="mt-2 inline-flex items-center gap-1 px-2 py-1 bg-yellow-50 text-yellow-600 rounded text-xs font-medium">
                                                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                                            </svg>
                                                                            مميز
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif

                                                    <span class="text-xs text-gray-400 mt-1 {{ $message['role'] === 'user' ? 'text-right' : 'text-left' }} px-1">
                                                        {{ $message['timestamp'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex justify-center my-2" wire:key="message-{{ $index }}">
                                            <div class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-medium">
                                                {{ $message['content'] }}
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                <!-- Loading indicator -->
                                @if($isLoading)
                                    <div class="flex justify-start" wire:loading wire:target="sendMessage">
                                        <div class="flex items-start space-x-2 rtl:space-x-reverse">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-[#cd2a8f] flex items-center justify-center text-white shadow">
                                                <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                                </svg>
                                            </div>
                                            <div class="px-3 py-2 rounded-2xl bg-white border border-gray-200 shadow-sm rounded-bl-sm">
                                                <div class="flex space-x-1">
                                                    <div class="w-2 h-2 bg-[#cd2a8f] rounded-full animate-bounce"></div>
                                                    <div class="w-2 h-2 bg-[#cd2a8f] rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                                                    <div class="w-2 h-2 bg-[#cd2a8f] rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Input Area -->
                        <div class="bg-white border-t border-gray-200 px-3 py-3">
                            <form wire:submit.prevent="sendMessage">
                                <div class="flex items-end space-x-2 rtl:space-x-reverse">
                                    <div class="flex-1 relative">
                                        <textarea 
                                            wire:model.defer="input"
                                            wire:keydown.enter.prevent="$event.shiftKey || sendMessage()"
                                            rows="1"
                                            placeholder="اكتب رسالتك... (Enter للإرسال، Shift+Enter لسطر جديد)"
                                            class="w-full px-3 py-2 text-sm rounded-xl border-2 border-gray-200 focus:border-[#cd2a8f] focus:ring-2 focus:ring-[#cd2a8f]/20 resize-none transition-all duration-200 outline-none"
                                            style="min-height: 40px; max-height: 120px;"
                                            {{ $isLoading ? 'disabled' : '' }}
                                        ></textarea>
                                    </div>
                                    <button 
                                        type="submit"
                                        {{ ($isLoading || empty(trim($input))) ? 'disabled' : '' }}
                                        class="p-2 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-xl shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                                    >
                                        @if($isLoading)
                                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Tree Questions Tab Content -->
                @if($activeTab === 'tree')
                    <div class="h-full flex flex-col bg-gray-50">
                        <div class="flex-1 overflow-y-auto px-4 py-4" id="tree-container">
                            @if($currentTree)
                                <!-- Progress Bar -->
                                <div class="mb-4">
                                    <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                                        <span>التقدم</span>
                                        <span>{{ count($treeAnswers) }} / 30</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-[#cd2a8f] to-[#e94396] h-2 rounded-full transition-all duration-500" style="width: {{ (count($treeAnswers) / 30) * 100 }}%"></div>
                                    </div>
                                </div>

                                <!-- Question Card -->
                                <div class="bg-white rounded-lg shadow-md p-4 mb-4 animate-fade-in">
                                    <h3 class="text-lg font-bold text-gray-800 mb-3">{{ $currentTree->question_ar }}</h3>
                                    <p class="text-sm text-gray-500 mb-4">{{ $currentTree->question_en }}</p>

                                    @if($currentTree->type === 'choice')
                                        <!-- Choice Options -->
                                        <div class="space-y-2">
                                            @foreach($currentTree->options as $option)
                                                <button 
                                                    wire:click="selectTreeOption({{ $option->id }})"
                                                    class="w-full px-4 py-3 text-right bg-gray-50 hover:bg-gradient-to-r hover:from-[#cd2a8f] hover:to-[#e94396] hover:text-white rounded-lg border border-gray-200 hover:border-transparent transition-all duration-200 group"
                                                >
                                                    <div class="flex items-center justify-between">
                                                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                        </svg>
                                                        <div class="text-right">
                                                            <div class="font-semibold">{{ $option->option_ar }}</div>
                                                            <div class="text-xs opacity-75">{{ $option->option_en }}</div>
                                                        </div>
                                                    </div>
                                                </button>
                                            @endforeach
                                        </div>
                                    @elseif($currentTree->type === 'text')
                                        <!-- Text Input -->
                                        <form wire:submit.prevent="submitTextAnswer">
                                            <input 
                                                type="text" 
                                                wire:model.defer="textAnswer"
                                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-[#cd2a8f] focus:ring-2 focus:ring-[#cd2a8f]/20 outline-none transition-all"
                                                placeholder="اكتب إجابتك هنا..."
                                            >
                                            <button 
                                                type="submit"
                                                class="w-full mt-3 px-4 py-3 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-lg font-semibold hover:shadow-lg transition-all"
                                            >
                                                التالي
                                            </button>
                                        </form>
                                    @elseif($currentTree->type === 'number')
                                        <!-- Number Input -->
                                        <form wire:submit.prevent="submitNumberAnswer">
                                            <input 
                                                type="number" 
                                                wire:model.defer="numberAnswer"
                                                class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-[#cd2a8f] focus:ring-2 focus:ring-[#cd2a8f]/20 outline-none transition-all"
                                                placeholder="أدخل الرقم..."
                                            >
                                            <button 
                                                type="submit"
                                                class="w-full mt-3 px-4 py-3 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-lg font-semibold hover:shadow-lg transition-all"
                                            >
                                                التالي
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <!-- Back Button -->
                                @if(count($treeHistory) > 0)
                                    <button 
                                        wire:click="goBackTree"
                                        class="w-full px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-all flex items-center justify-center gap-2"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        رجوع للسؤال السابق
                                    </button>
                                @endif
                            @else
                                <!-- Completion Message -->
                                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mb-2">تم الانتهاء!</h3>
                                    <p class="text-gray-600 mb-4">شكراً لإكمال الاستبيان</p>
                                    
                                    @if(session('tree-completed'))
                                        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
                                            {{ session('tree-completed') }}
                                        </div>
                                    @endif
                                    
                                    <div class="space-y-2">
                                        <button 
                                            wire:click="completeTree"
                                            class="w-full px-4 py-3 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-lg font-semibold hover:shadow-lg transition-all"
                                        >
                                            حفظ الإجابات
                                        </button>
                                        <button 
                                            wire:click="resetTree"
                                            class="w-full px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-all"
                                        >
                                            إعادة البدء
                                        </button>
                                    </div>
                                </div>

                                <!-- Summary -->
                                @if(count($treeAnswers) > 0)
                                    <div class="mt-4 bg-white rounded-lg shadow-md p-4">
                                        <h4 class="font-bold text-gray-800 mb-3">ملخص الإجابات:</h4>
                                        <div class="space-y-2 max-h-60 overflow-y-auto">
                                            @foreach($treeAnswers as $answer)
                                                <div class="text-sm border-b border-gray-100 pb-2">
                                                    <div class="font-semibold text-gray-700">{{ $answer['question_ar'] }}</div>
                                                    <div class="text-gray-600">
                                                        @if(isset($answer['answer_ar']))
                                                            {{ $answer['answer_ar'] }}
                                                        @else
                                                            {{ $answer['answer'] }}
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @push('styles')
    <style>
        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes fade-in {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        .animate-slide-up {
            animation: slide-up 0.3s ease-out;
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        /* Auto-resize textarea */
        textarea {
            resize: none;
            overflow-y: auto;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('message-sent', () => {
                scrollToBottom();
            });

            Livewire.on('chat-opened', () => {
                setTimeout(() => scrollToBottom(), 100);
            });

            Livewire.on('chat-cleared', () => {
                setTimeout(() => scrollToBottom(), 100);
            });

            function scrollToBottom() {
                const container = document.getElementById('messages-container');
                if (container) {
                    container.scrollTo({
                        top: container.scrollHeight,
                        behavior: 'smooth'
                    });
                }
            }

            // Auto-resize textarea
            document.addEventListener('input', function(e) {
                if (e.target.tagName.toLowerCase() === 'textarea') {
                    e.target.style.height = 'auto';
                    e.target.style.height = Math.min(e.target.scrollHeight, 120) + 'px';
                }
            });

            // Initial scroll
            setTimeout(() => scrollToBottom(), 200);
        });
    </script>
    @endpush
</div>