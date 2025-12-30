<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
 
class PaymentHistory extends Model
{
    use HasFactory, SoftDeletes;
// payment_histories
    protected $table = "payment_histories";
    protected $fillable = [
        'order_id',
        'user_id',
        'payment_integration_id',
        'amount',
        'method',
        'status',
        'transaction_id',
        'reference_number',
        'notes',
        'transaction_reference',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // 🔗 Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentIntegration()
    {
        return $this->belongsTo(PaymentIntegration::class);
    }
}
