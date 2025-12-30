<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierTracking extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'user_id',
        'ip_address',
        'user_agent',
        'tracking_products',
        'referrer',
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
}
