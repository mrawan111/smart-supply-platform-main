<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPaymentMethod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'method_type',
        'provider_name',
        'account_name',
        'account_number',
        'expiry_date',
        'swift_code',
        'iban',
        'currency',
        'is_default',
        'country',
        'extra_info',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Each payment method belongs to one user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Payment method can have multiple wallet transactions.
     */
    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'user_payment_method_id');
    }
}
