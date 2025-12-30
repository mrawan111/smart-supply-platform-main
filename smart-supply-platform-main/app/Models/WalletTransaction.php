<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WalletTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'amount',
        'type',
        'status',
        'info',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeDeposits($query)
    {
        return $query->where('type', 'deposit');
    }

    public function scopeWithdrawals($query)
    {
        return $query->where('type', 'withdrawal');
    }

    public function scopePurchases($query)
    {
        return $query->where('type', 'purchase');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return [
            'approved' => 'bg-green-500',
            'pending' => 'bg-yellow-500',
            'cancelled' => 'bg-red-500',
        ][$this->status] ?? 'bg-gray-500';
    }

    public function getTypeBadgeAttribute()
    {
        return [
            'deposit' => 'bg-blue-500',
            'withdrawal' => 'bg-purple-500',
            'purchase' => 'bg-indigo-500',
            'refund' => 'bg-green-500',
            'bonus' => 'bg-yellow-500',
            'penalty' => 'bg-red-500',
            'transfer_in' => 'bg-teal-500',
            'transfer_out' => 'bg-orange-500',
            'adjustment' => 'bg-gray-500',
            'other' => 'bg-slate-500',
        ][$this->type] ?? 'bg-gray-500';
    }

    public function getIsPositiveAttribute()
    {
        return $this->amount > 0;
    }

    public function getFormattedAmountAttribute()
    {
        $prefix = $this->is_positive ? '+' : '';
        return $prefix . number_format($this->amount, 2);
    }

     /**
     * Each transaction may be linked to a payment method.
     */
    public function paymentMethod()
    {
        return $this->belongsTo(UserPaymentMethod::class, 'user_payment_method_id');
    }
}