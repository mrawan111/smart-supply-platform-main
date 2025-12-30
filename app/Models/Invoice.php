<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'details' => 'array',
        'due_date' => 'date',
    ];

    public function order()
    {
        return $this->belongsTo(AdvOrder::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }

    // public function payments()
    // {
    //     return $this->hasMany(Payment::class);
    // }

      /**
     * Get all payments for the invoice
     */
    public function payments()
    {
        return $this->hasMany(Payment::class)->orderBy('payment_date', 'desc');
    }

    /**
     * Get remaining balance
     */
    public function getRemainingBalanceAttribute()
    {
        return $this->amount - $this->paid_amount;
    }

    /**
     * Check if invoice is overdue
     */
    public function getIsOverdueAttribute()
    {
        return $this->due_date 
            && $this->status !== 'paid' 
            && $this->due_date < now();
    }
}
