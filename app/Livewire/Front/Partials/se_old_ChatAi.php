<?php

namespace App\Livewire\Front\Partials;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\{Tree,TreeOption,TreeResult};

class ChatAi extends Component
{
    public $messages = [];
    public $input = '';
    public $isLoading = false;
    public $isOpen = false;
    public $selectedModel = 'gemini-pro'; // Default to free Gemini
    public $activeTab = 'ai';
    
    public $currentTree = null;
    public $treeAnswers = [];
    public $treeHistory = [];
    public $textAnswer = '';
    public $numberAnswer = '';
    
    protected $apiKeys = [];

    public function mount()
    {
        $this->loadApiKeys();
        
        $this->messages = [
            [
                'role' => 'assistant',
                'content' => 'Hello! How can I assist you today?',
                'timestamp' => now()->format('H:i')
            ]
        ];
        
        $this->loadFirstTreeQuestion();
    }

    private function loadApiKeys()
    {
        $this->apiKeys = [
            'openai' => config('services.openai.key', env('OPENAI_API_KEY')),
            'gemini' => config('services.gemini.key', env('GEMINI_API_KEY')),
            'claude' => config('services.claude.key', env('CLAUDE_API_KEY')),
        ];
        
        // Log which keys are available
        Log::info('API Keys loaded', [
            'openai' => !empty($this->apiKeys['openai']),
            'gemini' => !empty($this->apiKeys['gemini']),
            'claude' => !empty($this->apiKeys['claude']),
        ]);
    }

    public function toggleChat()
    {
        $this->isOpen = !$this->isOpen;
        
        if ($this->isOpen) {
            $this->loadApiKeys();
            $this->dispatch('chat-opened');
        }
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        
        if ($tab === 'tree' && !$this->currentTree) {
            $this->loadFirstTreeQuestion();
        }
    }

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
        
        session()->flash('tree-completed', 'شكراً! تم حفظ إجاباتك بنجاح');
        $this->resetTree();
    }

    public function changeModel($model)
    {
        $allowedModels = [
            'gpt-4o',
            'gpt-4o-mini',
            'gpt-3.5-turbo',
            'gemini-pro',
            'gemini-1.5-flash',
            'claude-3-haiku',
            'claude-3-sonnet'
        ];
        
        if (!in_array($model, $allowedModels)) {
            return;
        }
        
        $this->selectedModel = $model;
        $modelName = $this->getModelDisplayName($model);
        
        $this->messages[] = [
            'role' => 'system',
            'content' => "Switched to {$modelName}",
            'timestamp' => now()->format('H:i')
        ];
    }

    public function getModelDisplayName($model = null)
    {
        $model = $model ?? $this->selectedModel;
        
        return match($model) {
            'gpt-4o' => 'GPT-4o',
            'gpt-4o-mini' => 'GPT-4o Mini',
            'gpt-3.5-turbo' => 'GPT-3.5 Turbo',
            'gemini-pro' => 'Gemini Pro',
            'gemini-1.5-flash' => 'Gemini 1.5 Flash',
            'claude-3-haiku' => 'Claude 3 Haiku',
            'claude-3-sonnet' => 'Claude 3 Sonnet',
            default => $model
        };
    }

    public function sendMessage()
    {
        $this->validate([
            'input' => 'required|string|max:4000',
        ]);

        if (empty(trim($this->input))) {
            return;
        }

        $userMessage = [
            'role' => 'user',
            'content' => trim($this->input),
            'timestamp' => now()->format('H:i')
        ];
        $this->messages[] = $userMessage;

        $prompt = $this->input;
        $this->input = '';
        $this->isLoading = true;

        try {
            $response = $this->callAI($prompt);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $response,
                'timestamp' => now()->format('H:i')
            ];
        } catch (\Exception $e) {
            Log::error('ChatAI Error: ' . $e->getMessage());

            $errorMessage = $this->getErrorMessage($e);

            $this->messages[] = [
                'role' => 'assistant',
                'content' => $errorMessage,
                'timestamp' => now()->format('H:i')
            ];
        }

        $this->isLoading = false;
        $this->dispatch('message-sent');
    }

    private function callAI($prompt)
    {
        // Determine provider based on model
        if (str_starts_with($this->selectedModel, 'gpt')) {
            return $this->callOpenAI($prompt);
        } elseif (str_starts_with($this->selectedModel, 'gemini')) {
            return $this->callGemini($prompt);
        } elseif (str_starts_with($this->selectedModel, 'claude')) {
            return $this->callClaude($prompt);
        }
        
        throw new \Exception('Unsupported model selected');
    }

    private function callOpenAI($prompt)
    {
        $apiKey = $this->apiKeys['openai'];
        
        if (empty($apiKey)) {
            throw new \Exception('OpenAI API key not configured');
        }

        $apiMessages = $this->prepareMessages();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])
        ->timeout(60)
        ->post('https://api.openai.com/v1/chat/completions', [
            'model' => $this->selectedModel,
            'messages' => $apiMessages,
            'temperature' => 0.7,
            'max_tokens' => 1000,
        ]);

        if ($response->failed()) {
            $this->handleApiError($response, 'OpenAI');
        }

        $data = $response->json();
        return $data['choices'][0]['message']['content'] ?? 'No response received';
    }

    private function callGemini($prompt)
    {
        $apiKey = $this->apiKeys['gemini'];
        
        if (empty($apiKey)) {
            throw new \Exception('Gemini API key not configured. Get free key at: https://makersuite.google.com/app/apikey');
        }

        // Convert messages to Gemini format
        $conversationHistory = '';
        foreach ($this->messages as $msg) {
            if ($msg['role'] !== 'system') {
                $role = $msg['role'] === 'user' ? 'User' : 'Model';
                $conversationHistory .= "{$role}: {$msg['content']}\n\n";
            }
        }

        $model = $this->selectedModel === 'gemini-1.5-flash' ? 'gemini-1.5-flash' : 'gemini-pro';

        $response = Http::timeout(60)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $conversationHistory . "User: {$prompt}\n\nModel:"]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1000,
                ]
            ]);

        if ($response->failed()) {
            $this->handleApiError($response, 'Gemini');
        }

        $data = $response->json();
        return $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No response received';
    }

    private function callClaude($prompt)
    {
        $apiKey = $this->apiKeys['claude'];
        
        if (empty($apiKey)) {
            throw new \Exception('Claude API key not configured');
        }

        $apiMessages = $this->prepareMessages();

        $model = $this->selectedModel === 'claude-3-sonnet' ? 'claude-3-sonnet-20240229' : 'claude-3-haiku-20240307';

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])
        ->timeout(60)
        ->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'messages' => $apiMessages,
            'max_tokens' => 1000,
        ]);

        if ($response->failed()) {
            $this->handleApiError($response, 'Claude');
        }

        $data = $response->json();
        return $data['content'][0]['text'] ?? 'No response received';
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
        $errorMessage = $errorData['error']['message'] ?? $errorData['message'] ?? 'Unknown error';
        
        throw new \Exception("{$provider} Error: {$errorMessage} (Status: {$statusCode})");
    }

    private function getErrorMessage(\Exception $e)
    {
        $message = $e->getMessage();
        
        if (str_contains($message, 'insufficient_quota') || str_contains($message, '429')) {
            return "💳 **Quota Exceeded**\n\nYour OpenAI account has exceeded its quota.\n\n**Solutions:**\n1. Add billing details at: https://platform.openai.com/account/billing\n2. Switch to Gemini (FREE) or Claude\n3. Wait for quota reset\n\nTry switching to a different AI model!";
        }
        
        if (str_contains($message, 'Unauthorized') || str_contains($message, '401')) {
            return "🔑 **Authentication Failed**\n\nYour API key is invalid.\n\n**Fix:**\n1. Get new key from provider\n2. Update .env file\n3. Run: php artisan config:clear";
        }
        
        if (str_contains($message, 'rate_limit')) {
            return '⏱️ **Rate Limit**\n\nToo many requests. Please wait a moment and try again.';
        }
        
        if (str_contains($message, 'not configured')) {
            return "⚙️ **API Key Missing**\n\n{$message}\n\nAdd the required key to your .env file.";
        }
        
        return "❌ **Error**\n\n{$message}\n\nPlease try again or switch to a different AI model.";
    }

    public function clearChat()
    {
        $this->messages = [
            [
                'role' => 'assistant',
                'content' => 'Chat cleared. How can I assist you today?',
                'timestamp' => now()->format('H:i')
            ]
        ];
        
        $this->dispatch('chat-cleared');
    }

    public function render()
    {
        return view('livewire.front.partials.chat-ai');
    }
}