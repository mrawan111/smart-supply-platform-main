<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ChatConversation;
use Illuminate\Support\Facades\DB;

class ChatHistory extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = 'all'; // all, active, inactive
    public $sortBy = 'latest'; // latest, oldest, most_messages
    public $perPage = 15;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => 'all'],
        'sortBy' => ['except' => 'latest'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function deleteConversation($id)
    {
        $conversation = ChatConversation::findOrFail($id);
        
        // Delete all messages first
        $conversation->messages()->delete();
        
        // Delete the conversation
        $conversation->delete();
        
        session()->flash('message', translate_inc('conversation_deleted_successfully'));
    }

    public function toggleStatus($id)
    {
        $conversation = ChatConversation::findOrFail($id);
        $conversation->update(['is_active' => !$conversation->is_active]);
        
        session()->flash('message', translate_inc('status_updated_successfully'));
    }

    public function exportConversation($id)
    {
        $conversation = ChatConversation::with('messages', 'user')->findOrFail($id);
        
        $filename = 'conversation_' . $id . '_' . now()->format('Y-m-d_H-i-s') . '.json';
        
        $data = [
            'conversation_id' => $conversation->id,
            'title' => $conversation->title,
            'user' => [
                'id' => $conversation->user->id,
                'name' => $conversation->user->name,
                'email' => $conversation->user->email,
            ],
            'is_active' => $conversation->is_active,
            'created_at' => $conversation->created_at->toDateTimeString(),
            'messages' => $conversation->messages->map(function($message) {
                return [
                    'role' => $message->role,
                    'content' => $message->content,
                    'products' => $message->products,
                    'created_at' => $message->created_at->toDateTimeString(),
                ];
            })->toArray(),
        ];
        
        return response()->streamDownload(function() use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function render()
    {
        $query = ChatConversation::with(['user', 'messages'])
            ->withCount('messages');

        // Search filter
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Status filter
        if ($this->filterStatus === 'active') {
            $query->where('is_active', true);
        } elseif ($this->filterStatus === 'inactive') {
            $query->where('is_active', false);
        }

        // Sorting
        switch ($this->sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'most_messages':
                $query->orderBy('messages_count', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $conversations = $query->paginate($this->perPage);

        // Statistics
        $stats = [
            'total' => ChatConversation::count(),
            'active' => ChatConversation::where('is_active', true)->count(),
            'inactive' => ChatConversation::where('is_active', false)->count(),
            'total_messages' => DB::table('chat_messages')->count(),
            'avg_messages' => round(DB::table('chat_messages')
                ->select(DB::raw('COUNT(*) / COUNT(DISTINCT conversation_id) as avg'))
                ->value('avg') ?? 0, 1),
        ];

        return view('livewire.admin.chat-history', [
            'conversations' => $conversations,
            'stats' => $stats,
        ])->layout('components.layouts.admin');
    }
}