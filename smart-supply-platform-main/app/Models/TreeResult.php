<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreeResult extends Model
{
     protected $fillable = ['user_id', 'answers'];

    protected $casts = [
        'answers' => 'array', // 👈 يسترجعها تلقائيًا كـ array
    ];
}
