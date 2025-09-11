<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoxItem extends Model
{
    protected $fillable = [
        'box_id',
        'product_id',
        'quantity',              // عدد الوحدات من المنتج داخل البوكس
        'base_weight',           // الوزن الأساسي للمنتج
        'weight_per_unit',       // الوزن لكل وحدة إضافية
        'weight',                // الوزن بالكيلو لكل وحدة (legacy)
        'weight_unit',           // وحدة الوزن (kg, g, lb)
        'box_price',             // سعر المنتج داخل البوكس
        'box_sale_price',        // سعر التخفيض داخل البوكس
        'price_before_discount', // سعر المنتج قبل الخصم (legacy)
        'price_after_discount',  // سعر المنتج بعد الخصم (legacy)
        'is_required',           // هل هذا المنتج إلزامي في البوكس
        'sort_order',            // ترتيب العرض
    ];

    protected $casts = [
        'quantity'              => 'decimal:2',
        'base_weight'           => 'decimal:2',
        'weight_per_unit'       => 'decimal:2',
        'weight'                => 'decimal:2',
        'box_price'             => 'decimal:2',
        'box_sale_price'        => 'decimal:2',
        'price_before_discount' => 'decimal:2',
        'price_after_discount'  => 'decimal:2',
        'is_required'           => 'boolean',
        'sort_order'            => 'integer',
    ];

    /**
     * Get the box that owns the box item.
     */
    public function box(): BelongsTo
    {
        return $this->belongsTo(Box::class);
    }

    /**
     * Get the product for the box item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope a query to only include required items.
     */
    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    /**
     * Scope a query to only include optional items.
     */
    public function scopeOptional($query)
    {
        return $query->where('is_required', false);
    }

    /**
     * Scope a query to order by sort order and product.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('product_id');
    }

    /**
     * Get total price for this item (quantity * price_after_discount) - legacy method
     */
    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->price_after_discount;
    }

    /**
     * Get the current price for this item in the box
     */
    public function getCurrentBoxPriceAttribute()
    {
        return $this->box_sale_price ?? $this->box_price ?? $this->product->current_price;
    }

    /**
     * Get total price for this item in the box (quantity * current_box_price)
     */
    public function getTotalBoxPriceAttribute()
    {
        return $this->quantity * $this->current_box_price;
    }

    /**
     * Check if this item has a special box price
     */
    public function getHasBoxPriceAttribute()
    {
        return $this->box_price !== null;
    }

    /**
     * Check if this item is on sale in the box
     */
    public function getIsOnSaleInBoxAttribute()
    {
        return $this->box_sale_price && $this->box_sale_price < $this->box_price;
    }

    /**
     * Get discount percentage for box price
     */
    public function getBoxDiscountPercentageAttribute()
    {
        if (! $this->box_sale_price || ! $this->box_price || $this->box_sale_price >= $this->box_price) {
            return 0;
        }

        return round((($this->box_price - $this->box_sale_price) / $this->box_price) * 100);
    }

    /**
     * Get total weight for this item (quantity * weight) - legacy method
     */
    public function getTotalWeightAttribute()
    {
        return $this->quantity * $this->weight;
    }

    /**
     * Get calculated weight for a specific box size
     */
    public function getCalculatedWeightForSize($weightMultiplier = 1.0): float
    {
        $baseWeight    = $this->base_weight ?? 0;
        $weightPerUnit = $this->weight_per_unit ?? 0;

        // Calculate: (base_weight + (quantity * weight_per_unit)) * weight_multiplier
        $totalWeight = ($baseWeight + ($this->quantity * $weightPerUnit)) * $weightMultiplier;

        return round($totalWeight, 2);
    }

    /**
     * Get weight display for this item
     */
    public function getWeightDisplayAttribute(): string
    {
        if ($this->base_weight || $this->weight_per_unit) {
            $display = '';
            if ($this->base_weight) {
                $display .= $this->base_weight . ' ' . ($this->weight_unit ?? 'kg');
            }
            if ($this->weight_per_unit) {
                if ($display) {
                    $display .= ' + ';
                }

                $display .= $this->weight_per_unit . ' ' . ($this->weight_unit ?? 'kg') . '/وحدة';
            }
            return $display;
        }

        return 'غير محدد';
    }
}
