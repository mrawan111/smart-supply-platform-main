<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tree extends Model
{
      use HasFactory;

 protected $fillable = [
        'question_ar',
        'question_en',
        'type',
        'is_first',
    ];

    protected $casts = [
        'is_first' => 'boolean',
    ];

    /**
     * Get the options for this tree question
     */
    public function options()
    {
        return $this->hasMany(TreeOption::class);
    }

    /**
     * Get tree options that point to this tree as next
     */
    public function previousOptions()
    {
        return $this->hasMany(TreeOption::class, 'next_tree_id');
    }

}
