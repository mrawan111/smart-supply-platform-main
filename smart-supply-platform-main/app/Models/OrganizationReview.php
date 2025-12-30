<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationReview extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'user_id',
        'product_id',
        // 'order_id',
        'rating',
        'title',
        'comment',
        'response',
        'response_date',
        'is_verified',
        'is_public',
        'images',
        'status',
        'helpful_votes',
    ];

    protected $casts = [
        'images' => 'array',
        'helpful_votes' => 'array',
        'is_verified' => 'boolean',
        'is_public' => 'boolean',
        'response_date' => 'datetime',
    ];

    // 🔗 Relationships
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // product_id
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    // public function order()
    // {
    //     return $this->belongsTo(Order::class);
    // }
}
