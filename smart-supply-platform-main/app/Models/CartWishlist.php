<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CartWishlist extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_id',
        'stock_id',
        'type',
        'quantity',
        'price',
        'subtotal',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeCart($query)
    {
        return $query->where('type', 'cart');
    }

    public function scopeWishlist($query)
    {
        return $query->where('type', 'wishlist');
    }


    /*
    |--------------------------------------------------------------------------
    | Booted (Auto subtotal + Activity Logs)
    |--------------------------------------------------------------------------
    */
/**
 * أحداث الموديل (Booted)
 */
protected static function booted()
{
    /**
     * قبل الحفظ – حساب المجموع الفرعي تلقائياً
     */
    static::saving(function ($item) {

        // حساب subtotal فقط إذا كان العنصر من السلة
        if ($item->type === 'cart' && $item->price && $item->quantity) {
            $item->subtotal = $item->price * $item->quantity;
        }
    });


    /*
    |--------------------------------------------------------------------------
    | تسجيل الأنشطة (Activity Logs)
    |--------------------------------------------------------------------------
    */

    /**
     * عند إضافة عنصر (إلى السلة أو المفضلة)
     */
    static::created(function ($item) {

        $action = $item->type === 'cart'
            ? 'cart_added'
            : 'wishlist_added';

        logActivity(
            $action,
            "تم إضافة عنصر إلى {$item->type}.",
            [
                'cart_id'    => $item->id,
                'user_id'    => $item->user_id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
            ]
        );
    });


    /**
     * عند تعديل العنصر
     */
    static::updated(function ($item) {

        $changes = $item->getChanges();

        logActivity(
            "cartwishlist_updated",
            "تم تحديث عنصر في {$item->type}.",
            [
                'cart_id' => $item->id,
                'changes' => $changes
            ]
        );
    });


    /**
     * عند حذف العنصر (حذف ناعم)
     */
    static::deleted(function ($item) {

        $action = $item->type === 'cart'
            ? 'cart_deleted'
            : 'wishlist_deleted';

        logActivity(
            $action,
            "تم حذف عنصر من {$item->type}.",
            [
                'cart_id'    => $item->id,
                'product_id' => $item->product_id
            ]
        );
    });
}

}
