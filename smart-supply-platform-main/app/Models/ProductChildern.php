<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductChildern extends Model
{
    use HasFactory;

    protected $table = 'product_childerns';

    protected $fillable = [
        'organization_id',
        'product_id',
        'name',
        'price',
        'discount',
        'sku',
        'unit',
        'image',
        'status',
        'is_feature',

        
    ];

    protected $casts = [
        'name' => 'array',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'final_price',
        'discount_percentage',
    ];

    /**
     * Get the organization that owns the product.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the parent product (from admin).
     */
    public function product(): BelongsTo
    {
            return $this->belongsTo(ProductView::class, 'product_id', 'product_id');

        // return $this->belongsTo(Product::class);
    }

    /**
     * Get all stocks for this product.
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'product_childern_id');
    }

    /**
     * Get total stock quantity across all warehouses.
     */
    public function getTotalStockAttribute(): int
    {
        return $this->stocks()->sum('quantity');
    }

    /**
     * Get final price after discount.
     */
    public function getFinalPriceAttribute(): float
    {
        return max(0, $this->price - $this->discount);
    }

    /**
     * Get discount as percentage.
     */
    public function getDiscountPercentageAttribute(): float
    {
        if ($this->price <= 0) {
            return 0;
        }
        return round(($this->discount / $this->price) * 100, 2);
    }

    /**
     * Check if product is in stock.
     */
    public function isInStock(): bool
    {
        return $this->total_stock > 0;
    }

    /**
     * Check if product is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get stock for specific warehouse.
     */
    public function getStockForWarehouse(int $warehouseId): ?Stock
    {
        return $this->stocks()->where('warehouse_id', $warehouseId)->first();
    }

    /**
     * Scope to filter active products.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter inactive products.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope to filter by organization.
     */
    public function scopeForOrganization($query, int $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    /**
     * Scope to filter products in stock.
     */
    public function scopeInStock($query)
    {
        return $query->whereHas('stocks', function($q) {
            $q->where('quantity', '>', 0);
        });
    }

    /**
     * Scope to filter products out of stock.
     */
    public function scopeOutOfStock($query)
    {
        return $query->whereDoesntHave('stocks', function($q) {
            $q->where('quantity', '>', 0);
        });
    }

    /**
     * Scope to search products.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%");
        });
    }

    /**
     * Scope to filter by parent product.
     */
    public function scopeByParentProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Get products with low stock (below minimum threshold).
     */
    public function scopeLowStock($query)
    {
        return $query->whereHas('stocks', function($q) {
            $q->whereRaw('quantity <= min_threshold');
        });
    }

    /**
     * Get products with discount.
     */
    public function scopeWithDiscount($query)
    {
        return $query->where('discount', '>', 0);
    }

    /**
     * Boot method for model events.
     */
    protected static function boot()
    {
        parent::boot();

        // Ensure name is always an array
        static::creating(function ($model) {
            if (is_string($model->name)) {
                $model->name = json_decode($model->name, true);
            }
            
            // Set default name if empty
            if (empty($model->name)) {
                $model->name = [
                    'ar' => '',
                    'en' => ''
                ];
            }
        });

        static::updating(function ($model) {
            if (is_string($model->name)) {
                $model->name = json_decode($model->name, true);
            }
        });

        // When deleting a product, delete its stocks
        static::deleting(function ($model) {
            $model->stocks()->delete();
        });
    }

    /**
     * Get localized name.
     */
    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        $name = is_array($this->name) ? $this->name : json_decode($this->name, true);
        return $name[$locale] ?? $name['en'] ?? $name['ar'] ?? '';
    }

    /**
     * Check if product has custom image.
     */
    public function hasCustomImage(): bool
    {
        return $this->image && $this->image !== $this->product?->image;
    }

    /**
     * Get image URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return url_storage($this->image);
        }
        return null;
    }

    /**
     * Calculate profit margin.
     */
    public function getProfitMarginAttribute(): float
    {
        if (!$this->product || $this->product->price <= 0) {
            return 0;
        }
        
        $profit = $this->final_price - $this->product->price;
        return round(($profit / $this->product->price) * 100, 2);
    }

    /**
     * Get warehouses that have this product.
     */
    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'stocks', 'product_childern_id', 'warehouse_id')
            ->withPivot('quantity', 'min_threshold', 'negotiation')
            ->withTimestamps();
    }
}