<div>
    <!-- Floating Chat Button (when closed) -->
    @if(!$isOpen)
        <button 
            wire:click="toggleChat"
            class="fixed bottom-6 left-6 w-16 h-16 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-110 transition duration-300 flex items-center justify-center z-50 group"
        >
            <svg class="w-8 h-8 text-white group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
            <!-- Notification badge (optional) -->
            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full text-white text-xs flex items-center justify-center font-bold animate-pulse">
                !
            </span>
        </button>
    @endif

    <!-- Chat Window (when open) -->
    @if($isOpen)
        <div class="fixed bottom-6 left-6 w-96 h-[600px] bg-white rounded-2xl shadow-2xl z-50 flex flex-col overflow-hidden animate-slide-up">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white px-4 py-3 shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-sm">AI Assistant</h3>
                            <p class="text-xs text-pink-100">
                                @if($selectedModel === 'gpt-4') GPT-4
                                @elseif($selectedModel === 'gpt-4-turbo') GPT-4 Turbo
                                @elseif($selectedModel === 'gpt-3.5-turbo') GPT-3.5 Turbo
                                @elseif($selectedModel === 'gemini-1.5-flash') Gemini 1.5 Flash
                                @elseif($selectedModel === 'gemini-1.5-pro') Gemini 1.5 Pro
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button 
                            wire:click="clearChat" 
                            class="p-2 hover:bg-white/20 rounded-lg transition duration-200"
                            title="Clear Chat"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                        <button 
                            wire:click="toggleChat"
                            class="p-2 hover:bg-white/20 rounded-lg transition duration-200"
                            title="Close Chat"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Model Selector -->
                <div class="mt-2 flex items-center space-x-1 overflow-x-auto pb-1">
                    <button 
                        wire:click="changeModel('gpt-4')"
                        class="px-3 py-1 text-xs rounded-full transition duration-200 whitespace-nowrap {{ $selectedModel === 'gpt-4' ? 'bg-white text-[#cd2a8f] font-semibold' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        GPT-4
                    </button>
                    <button 
                        wire:click="changeModel('gpt-4-turbo')"
                        class="px-3 py-1 text-xs rounded-full transition duration-200 whitespace-nowrap {{ $selectedModel === 'gpt-4-turbo' ? 'bg-white text-[#cd2a8f] font-semibold' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        GPT-4 Turbo
                    </button>
                    <button 
                        wire:click="changeModel('gpt-3.5-turbo')"
                        class="px-3 py-1 text-xs rounded-full transition duration-200 whitespace-nowrap {{ $selectedModel === 'gpt-3.5-turbo' ? 'bg-white text-[#cd2a8f] font-semibold' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        GPT-3.5
                    </button>
                    <button 
                        wire:click="changeModel('gemini-1.5-flash')"
                        class="px-3 py-1 text-xs rounded-full transition duration-200 whitespace-nowrap {{ $selectedModel === 'gemini-1.5-flash' ? 'bg-white text-[#cd2a8f] font-semibold' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        Gemini Flash
                    </button>
                    <button 
                        wire:click="changeModel('gemini-1.5-pro')"
                        class="px-3 py-1 text-xs rounded-full transition duration-200 whitespace-nowrap {{ $selectedModel === 'gemini-1.5-pro' ? 'bg-white text-[#cd2a8f] font-semibold' : 'bg-white/20 hover:bg-white/30' }}"
                    >
                        Gemini Pro
                    </button>
                </div>
            </div>

            <!-- Messages Container -->
            <div class="flex-1 overflow-y-auto px-4 py-4 bg-gray-50" id="messages-container">
                <div class="space-y-3">
                    @foreach($messages as $message)
                        @if($message['role'] !== 'system')
                            <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                                <div class="flex items-start space-x-2 max-w-[85%] {{ $message['role'] === 'user' ? 'flex-row-reverse space-x-reverse' : '' }}">
                                    <!-- Avatar -->
                                    <div class="flex-shrink-0">
                                        @if($message['role'] === 'user')
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#cd2a8f] to-[#e94396] flex items-center justify-center text-white text-xs font-semibold shadow">
                                                U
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
                                            <p class="text-sm leading-relaxed whitespace-pre-wrap break-words">{{ $message['content'] }}</p>
                                        </div>
                                        <span class="text-xs text-gray-400 mt-1 {{ $message['role'] === 'user' ? 'text-right' : 'text-left' }} px-1">
                                            {{ $message['timestamp'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- System message (model switch) -->
                            <div class="flex justify-center my-2">
                                <div class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs">
                                    {{ $message['content'] }}
                                </div>
                            </div>
                        @endif
                    @endforeach

                    <!-- Loading indicator -->
                    @if($isLoading)
                        <div class="flex justify-start">
                            <div class="flex items-start space-x-2">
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
                    <div class="flex items-end space-x-2">
                        <div class="flex-1 relative">
                            <textarea 
                                wire:model="input"
                                wire:keydown.enter.prevent="sendMessage"
                                rows="1"
                                placeholder="Type a message..."
                                class="w-full px-3 py-2 text-sm rounded-xl border-2 border-gray-200 focus:border-[#cd2a8f] focus:ring-2 focus:ring-[#cd2a8f]/20 resize-none transition duration-200 outline-none"
                                style="min-height: 40px; max-height: 120px;"
                                @disabled($isLoading)
                            ></textarea>
                        </div>
                        <button 
                            type="submit"
                            @disabled($isLoading || empty(trim($input)))
                            class="p-2 bg-gradient-to-r from-[#cd2a8f] to-[#e94396] text-white rounded-xl shadow-md hover:shadow-lg transform hover:scale-105 transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </div>
                </form>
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
        .animate-slide-up {
            animation: slide-up 0.3s ease-out;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        // Auto-scroll to bottom when new messages arrive
        document.addEventListener('livewire:load', function () {
            Livewire.hook('message.processed', (message, component) => {
                const container = document.getElementById('messages-container');
                if (container) {
                    setTimeout(() => {
                        container.scrollTop = container.scrollHeight;
                    }, 100);
                }
            });
        });

        // Initial scroll to bottom when chat opens
        window.addEventListener('load', function() {
            const container = document.getElementById('messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        });

        // Auto-resize textarea
        document.addEventListener('livewire:load', function () {
            const textarea = document.querySelector('textarea');
            if (textarea) {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 120) + 'px';
                });
            }
        });
    </script>
    @endpush
</div>