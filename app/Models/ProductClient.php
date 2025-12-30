<?php
// app/Models/ProductClient.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductClient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'name',
        'lang',
        'price',
        'by_what', // 
        'discount',
        'type',
        'quantity',
        'meta',
        'status',
    ];

    protected $casts = [
        'meta' => 'array',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    // علاقة المنتج بالعميل
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
