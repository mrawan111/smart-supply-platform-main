<div>
    <!-- Floating Chat Button (when closed) -->
    @if(!$isOpen)
        <button 
            wire:click="toggleChat"
            class="fixed bottom-6 left-6 w-16 h-16 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-110 transition-all duration-300 flex items-center justify-center z-50 group"
            aria-label="فتح كبسولة AI"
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

                <!-- Model Selector (only for AI tab) -->
                @if($activeTab === 'ai')
                    <div class="mt-2 flex items-center gap-1 overflow-x-auto pb-1 scrollbar-hide">
                        <button 
                            wire:click="changeModel('gpt-4o')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'gpt-4o' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            GPT-4o
                        </button>
                        <button 
                            wire:click="changeModel('gpt-4o-mini')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'gpt-4o-mini' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            GPT-4o Mini
                        </button>
                        <button 
                            wire:click="changeModel('gpt-3.5-turbo')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'gpt-3.5-turbo' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            GPT-3.5
                        </button>
                        <button 
                            wire:click="changeModel('gemini-pro')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'gemini-pro' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            Gemini Pro
                        </button>
                        <button 
                            wire:click="changeModel('gemini-1.5-flash')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'gemini-1.5-flash' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            Gemini Flash
                        </button>
                        <button 
                            wire:click="changeModel('claude-3-haiku')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'claude-3-haiku' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            Claude Haiku
                        </button>
                        <button 
                            wire:click="changeModel('claude-3-sonnet')"
                            class="px-3 py-1 text-xs rounded-full transition-all duration-200 whitespace-nowrap {{ $selectedModel === 'claude-3-sonnet' ? 'bg-white text-[#cd2a8f] font-semibold shadow-md' : 'bg-white/20 hover:bg-white/30' }}"
                        >
                            Claude Sonnet
                        </button>
                    </div>
                @endif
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
                                                <div class="flex flex-col">
                                                    <div class="px-3 py-2 rounded-2xl {{ $message['role'] === 'user' ? 'bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-br-sm' : 'bg-white border border-gray-200 rounded-bl-sm' }} shadow-sm">
                                                        <p class="text-sm leading-relaxed whitespace-pre-wrap break-words">{!! nl2br(e($message['content'])) !!}</p>
                                                    </div>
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