<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductAlert extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'price',
        'quantity',
        'discount',
        'type',
        'by_what',
        'meta',
        'status',
        'order_it',
        'organization_id',
        'branch_id'
    ];

    protected $casts = [
        'meta' => 'array',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'quantity' => 'integer',
        'order_it' => 'integer'
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }

    public function scopeBuyType($query)
    {
        return $query->where('type', 'buy');
    }

    public function scopeSellType($query)
    {
        return $query->where('type', 'sell');
    }
}