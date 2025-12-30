<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
   protected $table = 'chat_messages';

    protected $fillable = [
        'conversation_id',
        'role',
        'content',
        'products',
    ];

    protected $casts = [
        'products' => 'array',
    ];

    /**
     * Message belongs to a conversation
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatConversation::class, 'conversation_id');
    }
}
