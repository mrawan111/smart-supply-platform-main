<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ChatConversation;
use App\Models\ChatMessage;

class ChatHistoryShow extends Component
{
    public $conversationId;
    public $conversation;
    public $showDeleteModal = false;
    public $messageToDelete = null;
    public $showEditModal = false;
    public $editingMessage = null;
    public $editContent = '';

    public function mount($id)
    {
        $this->conversationId = $id;
        $this->loadConversation();
    }

    public function loadConversation()
    {
        $this->conversation = ChatConversation::with(['user', 'messages' => function($query) {
            $query->orderBy('created_at', 'asc');
        }])->findOrFail($this->conversationId);
    }

    public function deleteMessage($messageId)
    {
        $this->messageToDelete = $messageId;
        $this->showDeleteModal = true;
    }

    public function confirmDeleteMessage()
    {
        if ($this->messageToDelete) {
            ChatMessage::findOrFail($this->messageToDelete)->delete();
            session()->flash('message', translate_inc('message_deleted_successfully'));
            $this->loadConversation();
        }
        
        $this->showDeleteModal = false;
        $this->messageToDelete = null;
    }

    public function editMessage($messageId)
    {
        $this->editingMessage = ChatMessage::findOrFail($messageId);
        $this->editContent = $this->editingMessage->content;
        $this->showEditModal = true;
    }

    public function saveEditMessage()
    {
        $this->validate([
            'editContent' => 'required|string|min:1',
        ]);

        if ($this->editingMessage) {
            $this->editingMessage->update([
                'content' => $this->editContent,
            ]);
            
            session()->flash('message', translate_inc('message_updated_successfully'));
            $this->loadConversation();
        }
        
        $this->closeEditModal();
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingMessage = null;
        $this->editContent = '';
    }

    public function toggleConversationStatus()
    {
        $this->conversation->update([
            'is_active' => !$this->conversation->is_active,
        ]);
        
        $this->loadConversation();
        session()->flash('message', translate_inc('status_updated_successfully'));
    }

    public function updateTitle($newTitle)
    {
        $this->validate([
            'conversation.title' => 'required|string|max:255',
        ]);

        $this->conversation->update([
            'title' => $newTitle,
        ]);
        
        session()->flash('message', translate_inc('title_updated_successfully'));
    }

    public function exportConversation()
    {
        $filename = 'conversation_' . $this->conversationId . '_' . now()->format('Y-m-d_H-i-s') . '.json';
        
        $data = [
            'conversation_id' => $this->conversation->id,
            'title' => $this->conversation->title,
            'user' => [
                'id' => $this->conversation->user->id,
                'name' => $this->conversation->user->name,
                'email' => $this->conversation->user->email,
            ],
            'is_active' => $this->conversation->is_active,
            'created_at' => $this->conversation->created_at->toDateTimeString(),
            'messages' => $this->conversation->messages->map(function($message) {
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

    public function exportAsText()
    {
        $filename = 'conversation_' . $this->conversationId . '_' . now()->format('Y-m-d_H-i-s') . '.txt';
        
        $content = "Conversation: {$this->conversation->title}\n";
        $content .= "User: {$this->conversation->user->name} ({$this->conversation->user->email})\n";
        $content .= "Date: {$this->conversation->created_at->format('Y-m-d H:i:s')}\n";
        $content .= str_repeat('=', 80) . "\n\n";
        
        foreach ($this->conversation->messages as $message) {
            $role = strtoupper($message->role);
            $timestamp = $message->created_at->format('Y-m-d H:i:s');
            $content .= "[{$role}] - {$timestamp}\n";
            $content .= "{$message->content}\n";
            
            if ($message->products) {
                $content .= "\nProducts: " . json_encode($message->products, JSON_UNESCAPED_UNICODE) . "\n";
            }
            
            $content .= "\n" . str_repeat('-', 80) . "\n\n";
        }
        
        return response()->streamDownload(function() use ($content) {
            echo $content;
        }, $filename, [
            'Content-Type' => 'text/plain',
        ]);
    }

    public function render()
    {
        return view('livewire.admin.chat-history-show')->layout('components.layouts.admin');
    }
}