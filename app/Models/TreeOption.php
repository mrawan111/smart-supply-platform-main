<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TreeOption extends Model
{
  use HasFactory;

    protected $fillable = [
        'tree_id',
        'option_ar',
        'option_en',
        'next_tree_id',
    ];

    /**
     * Get the tree this option belongs to
     */
    public function tree()
    {
        return $this->belongsTo(Tree::class);
    }

    /**
     * Get the next tree this option points to
     */
    public function nextTree()
    {
        return $this->belongsTo(Tree::class, 'next_tree_id');
    }
}
