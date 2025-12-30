<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'adv_orders';

    protected $fillable = [
        'organization_id',
        'order_number',
        'branch_id',
        'name',
        'user_id',
        'product_id',
        'price',
        'original_discount',
        'original_price',
        'discount',
        'quantity',
        'ip',
        'rating',
        'status',
    ];
 /**
 * أحداث الموديل (Boot)
 */
protected static function boot()
{
    parent::boot();

    /**
     * عند إنشاء طلب جديد
     */
    static::created(function ($order) {
        logActivity(
            'order_created',
            "تم إنشاء الطلب رقم #{$order->order_number}.",
            [
                'order_id'   => $order->id,
                'product_id' => $order->product_id,
                'price'      => $order->price,
                'quantity'   => $order->quantity
            ]
        );
    });

    /**
     * عند تحديث الطلب
     */
    static::updated(function ($order) {

        logActivity(
            'order_updated',
            "تم تحديث الطلب رقم #{$order->order_number}.",
            [
                'order_id' => $order->id,
                'changed'  => $order->getChanges()
            ]
        );
    });

    /**
     * عند حذف الطلب (حذف ناعم - Soft Delete)
     */
    static::deleted(function ($order) {

        logActivity(
            'order_deleted',
            "تم حذف الطلب رقم #{$order->order_number}.",
            [
                'order_id' => $order->id
            ]
        );
    });
}


    /**
     * Relationships
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
// client
  public function client()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(ProductView::class,'product_id','product_id');
    }

 
    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'order_id');
    }

}
