<?php

namespace App\Livewire\Front\Partials;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\{Tree, TreeOption, TreeResult, ProductView as Product, ChatConversation, ChatMessage};

class ChatAi extends Component
{
    public $messages = [];
    public $input = '';
    public $isLoading = false;
    public $isOpen = false;
    public $selectedModel = 'gpt-4o';
    public $activeTab = 'ai';
    
    public $currentTree = null;
    public $treeAnswers = [];
    public $treeHistory = [];
    public $textAnswer = '';
    public $numberAnswer = '';
    
    public $conversationId = null;
    public $selectedProducts = [];

    protected $listeners = ['productAddedToCart' => 'handleProductAdded'];

    /**
     * تهيئة المكون عند التحميل
     * Initialize component on load
     */
    public function mount()
    {
        $this->loadOrCreateConversation();
        $this->loadFirstTreeQuestion();
    }

    /**
     * تحميل محادثة موجودة أو إنشاء محادثة جديدة
     * Load existing conversation or create a new one
     * - للمستخدمين المسجلين: يتم التحميل من قاعدة البيانات
     * - للضيوف: يتم التحميل من الجلسة
     */
    private function loadOrCreateConversation()
    {
        if (auth()->check()) {
            $conversation = ChatConversation::where('user_id', auth()->id())
                ->where('is_active', true)
                ->latest()
                ->first();
            
            if (!$conversation) {
                $conversation = ChatConversation::create([
                    'user_id' => auth()->id(),
                    'title' => translate_inc('new_conversation'),
                    'is_active' => true,
                ]);
            }
            
            $this->conversationId = $conversation->id;
            
            $this->messages = $conversation->messages()
                ->orderBy('created_at')
                ->get()
                ->map(function($msg) {
                    return [
                        'role' => $msg->role,
                        'content' => $msg->content,
                        'timestamp' => $msg->created_at->format('H:i'),
                        'products' => $msg->products,
                    ];
                })
                ->toArray();
            
            if (empty($this->messages)) {
                $this->messages = [
                    [
                        'role' => 'assistant',
                        'content' => translate_inc('ai_welcome_message'),
                        'timestamp' => now()->format('H:i')
                    ]
                ];
            }
        } else {
            $sessionKey = 'chat_messages_' . session()->getId();
            $this->messages = session($sessionKey, [
                [
                    'role' => 'assistant',
                    'content' => translate_inc('ai_welcome_message'),
                    'timestamp' => now()->format('H:i')
                ]
            ]);
        }
    }

    /**
     * حفظ رسالة في المحادثة
     * Save a message to the conversation
     * @param string $role - دور المرسل (user/assistant/system)
     * @param string $content - محتوى الرسالة
     * @param array|null $products - المنتجات المرفقة بالرسالة
     */
    private function saveMessage($role, $content, $products = null)
    {
        if (auth()->check() && $this->conversationId) {
            ChatMessage::create([
                'conversation_id' => $this->conversationId,
                'role' => $role,
                'content' => $content,
                'products' => $products,
            ]);
            
            $conversation = ChatConversation::find($this->conversationId);
            if ($conversation->title === translate_inc('new_conversation') && $role === 'user') {
                $conversation->update([
                    'title' => \Str::limit($content, 50),
                    'updated_at' => now(),
                ]);
            } else {
                $conversation->touch();
            }
        } else {
            $sessionKey = 'chat_messages_' . session()->getId();
            $messages = session($sessionKey, []);
            $messages[] = [
                'role' => $role,
                'content' => $content,
                'timestamp' => now()->format('H:i'),
                'products' => $products,
            ];
            session([$sessionKey => $messages]);
        }
    }

    /**
     * فتح أو إغلاق نافذة الدردشة
     * Toggle chat window open/closed
     */
    public function toggleChat()
    {
        $this->isOpen = !$this->isOpen;
        
        if ($this->isOpen) {
            $this->dispatch('chat-opened');
        }
    }

    /**
     * التبديل بين تبويبات الواجهة (AI / Tree)
     * Switch between UI tabs (AI / Tree)
     * @param string $tab - اسم التبويب المطلوب
     */
    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        
        if ($tab === 'tree' && !$this->currentTree) {
            $this->loadFirstTreeQuestion();
        }
    }

    /**
     * تحميل أول سؤال من شجرة الأسئلة
     * Load the first question from the question tree
     */
    private function loadFirstTreeQuestion()
    {
        $this->currentTree = Tree::where('is_first', true)
            ->with('options')
            ->first();
    }

    public function selectTreeOption($optionId)
    {
        $option = TreeOption::with('nextTree.options')->find($optionId);
        
        if (!$option) return;

        $this->treeAnswers[$this->currentTree->id] = [
            'question_ar' => $this->currentTree->question_ar,
            'question_en' => $this->currentTree->question_en,
            'answer_ar' => $option->option_ar,
            'answer_en' => $option->option_en,
            'type' => $this->currentTree->type
        ];

        $this->treeHistory[] = $this->currentTree->id;

        if ($option->next_tree_id && $option->nextTree) {
            $this->currentTree = $option->nextTree;
        } else {
            $this->currentTree = null;
        }
    }

    public function submitTextAnswer()
    {
        if (empty(trim($this->textAnswer))) return;

        $this->treeAnswers[$this->currentTree->id] = [
            'question_ar' => $this->currentTree->question_ar,
            'question_en' => $this->currentTree->question_en,
            'answer' => $this->textAnswer,
            'type' => 'text'
        ];

        $this->treeHistory[] = $this->currentTree->id;
        $this->textAnswer = '';
        $this->currentTree = null;
    }

    public function submitNumberAnswer()
    {
        if (empty($this->numberAnswer)) return;

        $this->treeAnswers[$this->currentTree->id] = [
            'question_ar' => $this->currentTree->question_ar,
            'question_en' => $this->currentTree->question_en,
            'answer' => $this->numberAnswer,
            'type' => 'number'
        ];

        $this->treeHistory[] = $this->currentTree->id;
        $this->numberAnswer = '';
        $this->currentTree = null;
    }

    public function goBackTree()
    {
        if (empty($this->treeHistory)) return;

        array_pop($this->treeHistory);
        
        if (!empty($this->treeHistory)) {
            $previousTreeId = end($this->treeHistory);
            unset($this->treeAnswers[$previousTreeId]);
            $this->currentTree = Tree::with('options')->find($previousTreeId);
        } else {
            unset($this->treeAnswers[$this->currentTree->id]);
            $this->loadFirstTreeQuestion();
        }
    }

    public function resetTree()
    {
        $this->treeAnswers = [];
        $this->treeHistory = [];
        $this->textAnswer = '';
        $this->numberAnswer = '';
        $this->loadFirstTreeQuestion();
    }

    public function completeTree()
    {
        TreeResult::create([
            'user_id' => auth()->id(),
            'answers' => $this->treeAnswers,
        ]);
        
        session()->flash('tree-completed', translate_inc('tree_completed_success'));
        $this->resetTree();
    }

    public function changeModel($model)
    {
        $allowedModels = ['gpt-4o'];
        
        if (!in_array($model, $allowedModels)) {
            return;
        }
        
        $this->selectedModel = $model;
        
        $systemMessage = [
            'role' => 'system',
            'content' => translate_inc('switched_to_gpt4o'),
            'timestamp' => now()->format('H:i')
        ];
        
        $this->messages[] = $systemMessage;
        $this->saveMessage('system', $systemMessage['content']);
    }

    public function getModelDisplayName($model = null)
    {
        return 'GPT-4o';
    }

    public function sendMessage()
    {
        $this->validate([
            'input' => 'required|string|max:4000',
        ]);

        if (empty(trim($this->input))) {
            return;
        }
// dd($this->input);
        $userMessage = [
            'role' => 'user',
            'content' => trim($this->input),
            'timestamp' => now()->format('H:i')
        ];

        $this->messages[] = $userMessage;
        $this->saveMessage('user', $userMessage['content']);

        $prompt = $this->input;
        $this->input = '';
        $this->isLoading = true;

        try {
            // Check if user wants to add to cart
            if ($this->isAddToCartQuery($prompt)) {
                $response = $this->handleAddToCartRequest($prompt);
            }
            // Check if the user is asking about products
            elseif ($this->isProductQuery($prompt)) {
                $products = $this->searchProducts($prompt);
                $response = $this->generateProductResponse($products, $prompt);
            } else {
                // Use AI for general queries
                $response = $this->callGroq($prompt);
            }

            $assistantMessage = [
                'role' => 'assistant',
                'content' => $response,
                'timestamp' => now()->format('H:i'),
                'products' => isset($products) && $products->isNotEmpty() ? $products->toArray() : null
            ];
            
            $this->messages[] = $assistantMessage;
            $this->saveMessage('assistant', $response, $assistantMessage['products']);
        } catch (\Exception $e) {
            Log::error('ChatAI Error: ' . $e->getMessage());

            $errorMessage = [
                'role' => 'assistant',
                'content' => $this->getErrorMessage($e),
                'timestamp' => now()->format('H:i')
            ];
            
            $this->messages[] = $errorMessage;
            $this->saveMessage('assistant', $errorMessage['content']);
        }

        $this->isLoading = false;
        $this->dispatch('message-sent');
    }

    private function isAddToCartQuery($prompt)
    {
        $keywords = [
            translate_inc('keyword_add_to_cart'),
            translate_inc('keyword_add_cart'),
            translate_inc('keyword_buy'),
            translate_inc('keyword_purchase'),
            translate_inc('keyword_order')
        ];

        $lowerPrompt = strtolower($prompt);
        
        foreach ($keywords as $keyword) {
            if (str_contains($lowerPrompt, strtolower($keyword))) {
                return true;
            }
        }
        
        return false;
    }

    private function handleAddToCartRequest($prompt)
    {
        if (!Auth::check()) {
            return translate_inc('please_login_to_add_cart');
        }

        // Extract product information from prompt
        $searchTerm = $this->extractSearchTerm($prompt);
        
        if (empty($searchTerm)) {
            return translate_inc('please_specify_product_to_add');
        }

        // Find the product
        $product = Product::where('product_status', 'active')
            ->where(function($q) use ($searchTerm) {
                $q->where('product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%");
            })
            ->first();

        if (!$product) {
            return translate_inc('product_not_found_for_cart');
        }

        // Check stock status
        if ($product->stock_status === 'OUT_OF_STOCK') {
            return translate_inc('product_out_of_stock_cannot_add');
        }

        try {
            // Add to cart using the helper function
            add_to_cart(
                clientId: Auth::id(),
                productId: $product->product_id,
                quantity: 1, // Default quantity
                price: $product->product_price,
                stockId: $product->unique_row_id,
                meta: [
                    'product_name' => $product->product_name,
                    'product_image' => $product->product_image,
                    'category_name' => $product->category_name,
                    'brand_name' => $product->brand_name,
                    'warehouse_name' => $product->warehouse_name,
                    'branch_name' => $product->branch_name,
                ]
            );

            // Notify cart update
            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');

            $productName = is_array($product->product_name) 
                ? ($product->product_name['en'] ?? $product->product_name['ar'] ?? translate_inc('product'))
                : $product->product_name;

            return translate_inc('product_added_to_cart_success', [
                'product_name' => $productName,
                'price' => number_format($product->product_price, 2)
            ]);

        } catch (\Exception $e) {
            Log::error('Add to cart from chat error: ' . $e->getMessage());
            return translate_inc('error_adding_to_cart_try_again');
        }
    }

    public function addProductToCart($stockId, $productId)
    {
        if (!Auth::check()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('please_login_first')
            ]);
            return;
        }

        try {
            $product = Cache::remember(
                "product_stock_{$stockId}",
                60,
                fn() => Product::where('unique_row_id', $stockId)->first()
            );
            
            if (!$product) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_not_found')
                ]);
                return;
            }

            if ($product->stock_status === 'OUT_OF_STOCK') {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_out_of_stock')
                ]);
                return;
            }

            add_to_cart(
                clientId: Auth::id(),
                productId: $productId,
                quantity: 1,
                price: $product->product_price,
                stockId: $stockId,
                meta: [
                    'product_name' => $product->product_name,
                    'product_image' => $product->product_image,
                    'category_name' => $product->category_name,
                    'brand_name' => $product->brand_name,
                    'warehouse_name' => $product->warehouse_name,
                    'branch_name' => $product->branch_name,
                ]
            );

            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
            $this->dispatch('cartUpdated');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('product_added_to_cart')
            ]);

            // Add confirmation message to chat
            $productName = is_array($product->product_name) 
                ? ($product->product_name['en'] ?? $product->product_name['ar'])
                : $product->product_name;

            $confirmMessage = [
                'role' => 'assistant',
                'content' => translate_inc('product_added_confirmation', ['product' => $productName]),
                'timestamp' => now()->format('H:i')
            ];
            
            $this->messages[] = $confirmMessage;
            $this->saveMessage('assistant', $confirmMessage['content']);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_adding_to_cart')
            ]);
            Log::error('Add to cart error from chat: ' . $e->getMessage());
        }
    }

    public function handleProductAdded($data)
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => translate_inc('product_added_to_cart')
        ]);
    }

    private function isProductQuery($prompt)
    {
        $keywords = [
            translate_inc('keyword_product'),
            translate_inc('keyword_products'),
            translate_inc('keyword_price'),
            translate_inc('keyword_available'),
            translate_inc('keyword_search'),
            translate_inc('keyword_show'),
            translate_inc('keyword_find'),
            translate_inc('keyword_category'),
            translate_inc('keyword_brand'),
            translate_inc('keyword_stock')
        ];

        $lowerPrompt = strtolower($prompt);
        
        foreach ($keywords as $keyword) {
            if (str_contains($lowerPrompt, strtolower($keyword))) {
                return true;
            }
        }
        
        return false;
    }

    private function searchProducts($query)
    {
        $searchTerm = $this->extractSearchTerm($query);
        
        $products = Product::where('product_status', 'active')
            ->where(function($q) use ($searchTerm) {
                $q->where('product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_description->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_description->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('category_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('category_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('brand_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('brand_name->en', 'LIKE', "%{$searchTerm}%");
            })
            ->orderBy('is_feature', 'desc')
            ->orderBy('stock_quantity', 'desc')
            ->limit(10)
            ->get()
            ->map(function($product) {
                return [
                    'unique_row_id' => $product->unique_row_id,
                    'product_id' => $product->product_id,
                    'product_name' => localize($product->product_name),
                    'product_description' => $product->product_description,
                    'product_price' => $product->product_price,
                    'discount' => $product->discount,
                    'discount_percentage' => $product->discount_percentage,
                    'discount_amount' => $product->discount_amount,
                    'product_price_before_discount' => $product->product_price_before_discount,
                    'has_discount' => $product->has_discount,
                    'sku' => $product->sku,
                    'product_unit' => $product->product_unit,
                    'product_image' => $product->product_image,
                    'category_name' => localize($product->category_name),
                    'brand_name' => localize($product->brand_name),
                    'branch_name' => localize($product->branch_name),
                    'warehouse_name' => localize($product->warehouse_name),
                    'stock_quantity' => $product->stock_quantity,
                    'stock_status' => $product->stock_status,
                    'is_out_of_stock' => $product->is_out_of_stock,
                    'is_low_stock' => $product->is_low_stock,
                    'is_feature' => $product->is_feature,
                ];
            });

        return $products;
    }

    private function extractSearchTerm($query)
    {
        $stopWords = explode(',', translate_inc('search_stop_words'));
        
        $words = explode(' ', strtolower($query));
        $filtered = array_filter($words, function($word) use ($stopWords) {
            return !in_array($word, $stopWords) && strlen($word) > 2;
        });
        
        return implode(' ', $filtered);
    }

    private function generateProductResponse($products, $query)
    {
        if ($products->isEmpty()) {
            return translate_inc('no_products_found');
        }

        $count = $products->count();
        $response = translate_inc('found_products', ['count' => $count]) . "\n\n";

        foreach ($products as $product) {
            $name = is_array($product['product_name']) 
                ? ($product['product_name']['en'] ?? $product['product_name']['ar'] ?? translate_inc('not_available'))
                : localize($product['product_name']);
            
            $price = number_format($product['product_price'], 2);
            
            $response .= "🛍️ **{$name}**\n";
            
            // Price and discount info
            if ($product['has_discount']) {
                $originalPrice = number_format($product['product_price_before_discount'], 2);
                $discountPercent = $product['discount_percentage'];
                $response .= "   💰 " . translate_inc('price_with_discount', [
                    'original_price' => $originalPrice,
                    'final_price' => $price,
                    'discount' => $discountPercent . '%'
                ]) . "\n";
            } else {
                $response .= "   💰 " . translate_inc('price_label', ['price' => $price]) . "\n";
            }
            
            // SKU
            if ($product['sku']) {
                $response .= "   📦 " . translate_inc('sku_label', ['sku' => $product['sku']]) . "\n";
            }
            
            // Stock status
            $stockEmoji = match($product['stock_status']) {
                'IN_STOCK' => '✅',
                'LOW_STOCK' => '⚠️',
                'OUT_OF_STOCK' => '❌',
                default => '📊'
            };
            $response .= "   {$stockEmoji} " . translate_inc('stock_status_' . strtolower($product['stock_status'])) . " ({$product['stock_quantity']} " . translate_inc('units') . ")\n";
            
            // Category
            if ($product['category_name']) {
                $categoryName = is_array($product['category_name']) 
                    ? ($product['category_name']['en'] ?? $product['category_name']['ar'] ?? translate_inc('not_available'))
                    : localize($product['category_name']);
                $response .= "   📁 " . translate_inc('category_label', ['category' => $categoryName]) . "\n";
            }
            
            // Branch/Warehouse
            if ($product['branch_name']) {
                $branchName = is_array($product['branch_name']) 
                    ? ($product['branch_name']['en'] ?? $product['branch_name']['ar'] ?? translate_inc('not_available'))
                    : localize($product['branch_name']);
                $response .= "   🏢 " . translate_inc('branch_label', ['branch' => $branchName]) . "\n";
            }
            
            $response .= "\n";
        }

        $response .= "\n" . translate_inc('ask_add_to_cart_or_more_details');

        return $response;
    }

    private function callGroq($prompt)
    {
        $apiKey = env('GROQ_API_KEY');
        $apiMessages = $this->prepareMessages();
        $model = $this->selectedModel === 'llama-70b' 
            ? 'llama-3.1-70b-versatile' 
            : 'llama-3.1-8b-instant';

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type' => 'application/json',
        ])
        ->timeout(60)
        ->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $model,
            'messages' => $apiMessages,
            'max_tokens' => 1000,
        ]);

        if ($response->failed()) {
            $this->handleApiError($response, 'Groq');
        }

        $data = $response->json();
        return $data['choices'][0]['message']['content'] ?? translate_inc('no_response_received');
    }

    private function prepareMessages()
    {
        return array_values(
            array_filter(
                array_map(function($msg) {
                    if ($msg['role'] !== 'system') {
                        return [
                            'role' => $msg['role'],
                            'content' => $msg['content']
                        ];
                    }
                    return null;
                }, array_slice($this->messages, -20)),
                fn($msg) => $msg !== null
            )
        );
    }

    private function handleApiError($response, $provider)
    {
        $errorBody = $response->body();
        $statusCode = $response->status();
        
        Log::error("{$provider} API Error", [
            'status' => $statusCode,
            'body' => $errorBody,
            'model' => $this->selectedModel
        ]);
        
        $errorData = $response->json();
        $errorMessage = $errorData['error']['message'] ?? $errorData['message'] ?? translate_inc('unknown_error');
        
        throw new \Exception("{$provider} " . translate_inc('error_label') . ": {$errorMessage} (" . translate_inc('status_label') . ": {$statusCode})");
    }

    private function getErrorMessage(\Exception $e)
    {
        $message = $e->getMessage();
        
        if (str_contains($message, 'insufficient_quota') || str_contains($message, '429')) {
            return translate_inc('quota_exceeded_error');
        }
        
        if (str_contains($message, 'Unauthorized') || str_contains($message, '401')) {
            return translate_inc('authentication_failed_error');
        }
        
        if (str_contains($message, 'rate_limit')) {
            return translate_inc('rate_limit_error');
        }
        
        return translate_inc('general_error', ['message' => $message]);
    }

    public function clearChat()
    {
        if (auth()->check() && $this->conversationId) {
            $conversation = ChatConversation::find($this->conversationId);
            $conversation->update(['is_active' => false]);
            
            $newConversation = ChatConversation::create([
                'user_id' => auth()->id(),
                'title' => translate_inc('new_conversation'),
                'is_active' => true,
            ]);
            
            $this->conversationId = $newConversation->id;
        } else {
            $sessionKey = 'chat_messages_' . session()->getId();
            session()->forget($sessionKey);
        }
        
        $this->messages = [
            [
                'role' => 'assistant',
                'content' => translate_inc('chat_cleared_message'),
                'timestamp' => now()->format('H:i')
            ]
        ];
        
        $this->dispatch('chat-cleared');
    }

    public function loadConversation($conversationId)
    {
        if (!auth()->check()) return;
        
        $conversation = ChatConversation::where('id', $conversationId)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$conversation) return;
        
        ChatConversation::where('user_id', auth()->id())->update(['is_active' => false]);
        $conversation->update(['is_active' => true]);
        
        $this->conversationId = $conversation->id;
        
        $this->messages = $conversation->messages()
            ->orderBy('created_at')
            ->get()
            ->map(function($msg) {
                return [
                    'role' => $msg->role,
                    'content' => $msg->content,
                    'timestamp' => $msg->created_at->format('H:i'),
                    'products' => $msg->products,
                ];
            })
            ->toArray();
        
        $this->dispatch('conversation-loaded');
    }

    public function render()
    {
        return view('livewire.front.partials.chat-ai');
    }
}