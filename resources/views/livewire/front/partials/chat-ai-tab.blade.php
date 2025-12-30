<!-- AI Chat Tab Content -->
<div class="chat-tab-wrapper">
    <!-- Messages Container -->
    <div class="chat-messages" id="messages-container">
        <div class="messages-inner">
            @forelse($messages as $index => $message)
                @if($message['role'] !== 'system')
                    <div class="message-wrapper {{ $message['role'] }}" wire:key="msg-{{ $index }}">
                        <div class="message-content">
                            <!-- Avatar -->
                            <div class="message-avatar">
                                @if($message['role'] === 'user')
                                    <div class="avatar user-avatar">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                @else
                                    <div class="avatar ai-avatar">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Message Bubble -->
                            <div class="message-bubble-wrapper">
                                <div class="message-bubble {{ $message['role'] }}">
                                    <p class="message-text">{!! nl2br(e($message['content'])) !!}</p>
                                </div>

                                <!-- Products Display -->
                                @if(isset($message['products']) && !empty($message['products']))
                                    <div class="products-grid">
                                        @foreach($message['products'] as $product)
                                            <div class="product-card">
                                                <div class="product-card-inner">
                                                    <!-- Product Image -->
                                                    <div class="product-image">
                                                        @if(!empty($product['image']))
                                                            <img 
                                                                src="{{ url_storage($product['image']) }}" 
                                                                alt="{{ localize($product['product_name']) }}"
                                                                onerror="this.src='https://via.placeholder.com/80?text=No+Image'"
                                                            >
                                                        @else
                                                            <div class="product-placeholder">
                                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                                </svg>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($product['is_feature'])
                                                            <span class="featured-badge">
                                                                <svg fill="currentColor" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                                </svg>
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <!-- Product Info -->
                                                    <div class="product-info">
                                                        <h4 class="product-name">{{ localize($product['product_name']) }}</h4>
                                                        
                                                        <!-- Tags -->
                                                        <div class="product-tags">
                                                            @if(!empty($product['category']))
                                                                <span class="tag category">{{ localize($product['category']) }}</span>
                                                            @endif
                                                            @if(!empty($product['brand']))
                                                                <span class="tag brand">{{ localize($product['brand']) }}</span>
                                                            @endif
                                                        </div>

                                                        <!-- Price -->
                                                        <div class="product-price">
                                                            @if($product['has_discount'] && $product['discount'] > 0)
                                                                <span class="price-final">${{ number_format($product['final_price'], 2) }}</span>
                                                                <span class="price-original">${{ number_format($product['product_price'], 2) }}</span>
                                                                <span class="discount-badge">-{{ number_format($product['discount_percentage'], 0) }}%</span>
                                                            @else
                                                                <span class="price-final">${{ number_format($product['product_price'], 2) }}</span>
                                                            @endif
                                                        </div>

                                                        <!-- Stock & SKU -->
                                                        <div class="product-meta">
                                                            @if(!empty($product['sku']))
                                                                <span class="meta-item">
                                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                                                    </svg>
                                                                    {{ $product['sku'] }}
                                                                </span>
                                                            @endif
                                                            <span class="meta-item stock-{{ strtolower($product['stock_status']) }}">
                                                                {{ $product['stock_quantity'] }} {{ translate_inc('units') }}
                                                            </span>
                                                        </div>

                                                        <!-- Actions -->
                                                        <div class="product-actions">
                                                            <a 
                                                                href="/customer/products/{{ $product['unique_row_id'] }}" 
                                                                class="btn-view"
                                                                title="{{ translate_inc('view_product') }}"
                                                            >
                                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                                </svg>
                                                                {{ translate_inc('view') }}
                                                            </a>
                                                            @auth
                                                                <button 
                                                                    wire:click="addProductToOrder('{{ $product['unique_row_id'] }}', '{{ $product['product_id'] }}')"
                                                                    class="btn-add"
                                                                    title="{{ translate_inc('add_to_order') }}"
                                                                >
                                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                                    </svg>
                                                                    {{ translate_inc('add') }}
                                                                </button>
                                                            @endauth
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <span class="message-time">{{ $message['timestamp'] }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <p class="empty-text">{{ translate_inc('start_conversation') }}</p>
                </div>
            @endforelse

            <!-- Loading Indicator -->
            @if($isLoading)
                <div class="message-wrapper assistant" wire:loading wire:target="sendMessage">
                    <div class="message-content">
                        <div class="message-avatar">
                            <div class="avatar ai-avatar">
                                <svg class="animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="message-bubble-wrapper">
                            <div class="message-bubble assistant">
                                <div class="typing-indicator">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Input Area -->
    <div class="chat-input-wrapper">
        <form wire:submit.prevent="sendMessage" class="chat-form">
            <div class="input-container">
                <textarea 
                    wire:model.defer="input"
                    wire:keydown.enter.prevent="$event.shiftKey || sendMessage()"
                    data-auto-resize
                    rows="1"
                    placeholder="{{ translate_inc('type_message') }}..."
                    class="chat-input"
                    {{ $isLoading ? 'disabled' : '' }}
                ></textarea>
                <button 
                    type="submit"
                    class="send-btn"
                    {{ ($isLoading || empty(trim($input))) ? 'disabled' : '' }}
                >
                    @if($isLoading)
                        <svg class="animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    @else
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    @endif
                </button>
            </div>
            <p class="input-hint">{{ translate_inc('enter_to_send') }}, Shift+Enter {{ translate_inc('for_new_line') }}</p>
        </form>
    </div>
</div>

<style>
    .chat-tab-wrapper {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #f9fafb;
    }

    /* Messages Container */
    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
        scroll-behavior: smooth;
    }

    .messages-inner {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Message Wrapper */
    .message-wrapper {
        display: flex;
        animation: fadeIn 0.3s ease-out;
    }

    .message-wrapper.user {
        justify-content: flex-end;
    }

    .message-wrapper.assistant {
        justify-content: flex-start;
    }

    .message-content {
        display: flex;
        gap: 0.5rem;
        max-width: 85%;
        align-items: flex-start;
    }

    .message-wrapper.user .message-content {
        flex-direction: row-reverse;
    }

    /* Avatars */
    .message-avatar {
        flex-shrink: 0;
    }

    .avatar {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .user-avatar {
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        color: white;
    }

    .ai-avatar {
        background: linear-gradient(135deg, #9333ea 0%, #cd2a8f 100%);
        color: white;
    }

    .avatar svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    /* Message Bubbles */
    .message-bubble-wrapper {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        flex: 1;
    }

    .message-bubble {
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        word-wrap: break-word;
    }

    .message-bubble.user {
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        color: white;
        border-bottom-right-radius: 0.25rem;
    }

    .message-bubble.assistant {
        background: white;
        border: 1px solid #e5e7eb;
        color: #1f2937;
        border-bottom-left-radius: 0.25rem;
    }

    .message-text {
        font-size: 0.875rem;
        line-height: 1.5;
        margin: 0;
        white-space: pre-wrap;
    }

    .message-time {
        font-size: 0.7rem;
        color: #9ca3af;
        padding: 0 0.5rem;
    }

    .message-wrapper.user .message-time {
        text-align: right;
    }

    /* Products Grid */
    .products-grid {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }

    .product-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        overflow: hidden;
        transition: all 0.2s;
    }

    .product-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .product-card-inner {
        display: flex;
        gap: 0.75rem;
        padding: 0.75rem;
    }

    .product-image {
        position: relative;
        flex-shrink: 0;
        width: 5rem;
        height: 5rem;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0.5rem;
    }

    .product-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-placeholder svg {
        width: 2rem;
        height: 2rem;
        color: #9ca3af;
    }

    .featured-badge {
        position: absolute;
        top: 0.25rem;
        right: 0.25rem;
        width: 1.5rem;
        height: 1.5rem;
        background: #fef3c7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .featured-badge svg {
        width: 0.875rem;
        height: 0.875rem;
        color: #f59e0b;
    }

    .product-info {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .product-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .product-tags {
        display: flex;
        gap: 0.375rem;
        flex-wrap: wrap;
    }

    .tag {
        font-size: 0.7rem;
        padding: 0.125rem 0.5rem;
        border-radius: 0.25rem;
    }

    .tag.category {
        background: #f3f4f6;
        color: #6b7280;
    }

    .tag.brand {
        background: #dbeafe;
        color: #2563eb;
    }

    .product-price {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .price-final {
        font-size: 0.875rem;
        font-weight: 700;
        color: #cd2a8f;
    }

    .price-original {
        font-size: 0.75rem;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .discount-badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.125rem 0.375rem;
        background: #fee2e2;
        color: #dc2626;
        border-radius: 0.25rem;
    }

    .product-meta {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
        color: #6b7280;
    }

    .meta-item svg {
        width: 0.875rem;
        height: 0.875rem;
    }

    .meta-item.stock-in_stock {
        color: #10b981;
    }

    .meta-item.stock-low_stock {
        color: #f59e0b;
    }

    .meta-item.stock-out_of_stock {
        color: #ef4444;
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-view,
    .btn-add {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        padding: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-view {
        background: #f3f4f6;
        color: #4b5563;
    }

    .btn-view:hover {
        background: #e5e7eb;
    }

    .btn-add {
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        color: white;
    }

    .btn-add:hover {
        box-shadow: 0 4px 12px rgba(205, 42, 143, 0.3);
        transform: translateY(-1px);
    }

    .btn-view svg,
    .btn-add svg {
        width: 1rem;
        height: 1rem;
    }

    /* Typing Indicator */
    .typing-indicator {
        display: flex;
        gap: 0.375rem;
        padding: 0.25rem 0;
    }

    .typing-indicator span {
        width: 0.5rem;
        height: 0.5rem;
        background: #cd2a8f;
        border-radius: 50%;
        animation: bounce 1.4s infinite ease-in-out both;
    }

    .typing-indicator span:nth-child(1) {
        animation-delay: -0.32s;
    }

    .typing-indicator span:nth-child(2) {
        animation-delay: -0.16s;
    }

    @keyframes bounce {
        0%, 80%, 100% {
            transform: scale(0);
        }
        40% {
            transform: scale(1);
        }
    }

    /* Empty State */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-icon {
        width: 4rem;
        height: 4rem;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .empty-icon svg {
        width: 2rem;
        height: 2rem;
        color: #9ca3af;
    }

    .empty-text {
        font-size: 0.875rem;
        color: #6b7280;
        margin: 0;
    }

    /* Input Area */
    .chat-input-wrapper {
        background: white;
        border-top: 1px solid #e5e7eb;
        padding: 0.75rem;
    }

    .chat-form {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
    }

    .input-container {
        display: flex;
        gap: 0.5rem;
        align-items: flex-end;
    }

    .chat-input {
        flex: 1;
        padding: 0.75rem;
        font-size: 0.875rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        resize: none;
        outline: none;
        transition: all 0.2s;
        min-height: 2.5rem;
        max-height: 7.5rem;
        font-family: inherit;
    }

    .chat-input:focus {
        border-color: #cd2a8f;
        box-shadow: 0 0 0 3px rgba(205, 42, 143, 0.1);
    }

    .chat-input:disabled {
        background: #f9fafb;
        cursor: not-allowed;
    }

    .send-btn {
        flex-shrink: 0;
        width: 2.5rem;
        height: 2.5rem;
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        border: none;
        border-radius: 0.75rem;
        color: white;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(205, 42, 143, 0.2);
    }

    .send-btn:hover:not(:disabled) {
        box-shadow: 0 4px 12px rgba(205, 42, 143, 0.3);
        transform: scale(1.05);
    }

    .send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .send-btn svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    .input-hint {
        font-size: 0.7rem;
        color: #9ca3af;
        margin: 0;
        text-align: center;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(0.5rem);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
</style>