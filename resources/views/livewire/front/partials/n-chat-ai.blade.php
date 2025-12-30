<div class="chat-ai-container">
    <!-- Floating Chat Button (Closed State) -->
    @if(!$isOpen)
        <button 
            wire:click="toggleChat"
            class="chat-toggle-btn"
            aria-label="{{ translate_inc('open_ai_capsule') }}"
        >
            <div class="chat-icon-wrapper">
                <svg class="chat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                <span class="ai-badge">AI</span>
            </div>
        </button>
    @endif

    <!-- Chat Window (Open State) -->
    @if($isOpen)
        <div class="chat-window" wire:poll.5s>
            <!-- Header Section -->
            <div class="chat-header">
                <div class="header-content">
                    <div class="header-left">
                        <div class="ai-avatar">
                            <svg class="avatar-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <div class="header-info">
                            <h3 class="chat-title">{{ translate_inc('ai_assistant') }}</h3>
                            <p class="chat-subtitle">
                                {{ $activeTab === 'ai' ? $this->getModelDisplayName($selectedModel) : translate_inc('interactive_survey') }}
                            </p>
                        </div>
                    </div>
                    <div class="header-actions">
                        @if($activeTab === 'ai')
                            <button 
                                wire:click="clearChat" 
                                class="header-btn"
                                title="{{ translate_inc('clear_chat') }}"
                            >
                                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        @else
                            <button 
                                wire:click="resetTree" 
                                class="header-btn"
                                title="{{ translate_inc('reset_survey') }}"
                            >
                                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </button>
                        @endif
                        <button 
                            wire:click="toggleChat"
                            class="header-btn"
                            title="{{ translate_inc('close') }}"
                        >
                            <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tab Navigation -->
                <div class="tab-navigation">
                    <button 
                        wire:click="switchTab('ai')"
                        class="tab-btn {{ $activeTab === 'ai' ? 'active' : '' }}"
                    >
                        <svg class="tab-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        {{ translate_inc('ai_chat') }}
                    </button>
                    <button 
                        wire:click="switchTab('tree')"
                        class="tab-btn {{ $activeTab === 'tree' ? 'active' : '' }}"
                    >
                        <svg class="tab-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        {{ translate_inc('survey') }}
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="chat-content">
                @if($activeTab === 'ai')
                    @include('livewire.front.partials.chat-ai-tab')
                @else
                    @include('livewire.front.partials.chat-tree-tab')
                @endif
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    .chat-ai-container {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    /* Floating Button Styles */
    .chat-toggle-btn {
        position: fixed;
        bottom: 1.5rem;
        left: 1.5rem;
        width: 4rem;
        height: 4rem;
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        border: none;
        border-radius: 50%;
        box-shadow: 0 10px 25px rgba(205, 42, 143, 0.3);
        cursor: pointer;
        z-index: 9999;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chat-toggle-btn:hover {
        transform: scale(1.1) translateY(-2px);
        box-shadow: 0 15px 35px rgba(205, 42, 143, 0.4);
    }

    .chat-icon-wrapper {
        position: relative;
    }

    .chat-icon {
        width: 2rem;
        height: 2rem;
        color: white;
        transition: transform 0.3s;
    }

    .chat-toggle-btn:hover .chat-icon {
        transform: scale(1.1);
    }

    .ai-badge {
        position: absolute;
        top: -0.25rem;
        right: -0.25rem;
        width: 1.25rem;
        height: 1.25rem;
        background: #ef4444;
        border-radius: 50%;
        color: white;
        font-size: 0.625rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
    }

    /* Chat Window Styles */
    .chat-window {
        position: fixed;
        bottom: 1.5rem;
        left: 1.5rem;
        width: 24rem;
        height: 37.5rem;
        background: white;
        border-radius: 1rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.3s ease-out;
    }

    @media (max-width: 640px) {
        .chat-window {
            width: calc(100vw - 2rem);
            height: calc(100vh - 2rem);
            bottom: 1rem;
            left: 1rem;
        }
    }

    /* Header Styles */
    .chat-header {
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        color: white;
        padding: 1rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.75rem;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ai-avatar {
        width: 2.5rem;
        height: 2.5rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }

    .avatar-icon {
        width: 1.5rem;
        height: 1.5rem;
    }

    .header-info {
        flex: 1;
    }

    .chat-title {
        font-size: 0.875rem;
        font-weight: 700;
        margin: 0;
    }

    .chat-subtitle {
        font-size: 0.75rem;
        opacity: 0.9;
        margin: 0;
    }

    .header-actions {
        display: flex;
        gap: 0.5rem;
    }

    .header-btn {
        padding: 0.5rem;
        background: rgba(255, 255, 255, 0.15);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .header-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }

    .btn-icon {
        width: 1.25rem;
        height: 1.25rem;
        color: white;
    }

    /* Tab Navigation */
    .tab-navigation {
        display: flex;
        gap: 0.5rem;
    }

    .tab-btn {
        flex: 1;
        padding: 0.625rem 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.15);
        color: white;
    }

    .tab-btn.active {
        background: white;
        color: #cd2a8f;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .tab-btn:hover:not(.active) {
        background: rgba(255, 255, 255, 0.25);
    }

    .tab-icon {
        width: 1rem;
        height: 1rem;
    }

    /* Content Area */
    .chat-content {
        flex: 1;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    /* Animations */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.8;
            transform: scale(1.1);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Scrollbar Styles */
    .chat-messages::-webkit-scrollbar {
        width: 6px;
    }

    .chat-messages::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .chat-messages::-webkit-scrollbar-thumb {
        background: #cd2a8f;
        border-radius: 10px;
    }

    .chat-messages::-webkit-scrollbar-thumb:hover {
        background: #a82273;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        // Auto-scroll to bottom on new messages
        Livewire.on('message-sent', () => {
            setTimeout(() => scrollToBottom(), 100);
        });

        Livewire.on('chat-opened', () => {
            setTimeout(() => scrollToBottom(), 200);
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
            if (e.target.matches('textarea[data-auto-resize]')) {
                e.target.style.height = 'auto';
                e.target.style.height = Math.min(e.target.scrollHeight, 120) + 'px';
            }
        });

        // Initial scroll on load
        setTimeout(() => scrollToBottom(), 300);
    });
</script>
@endpush