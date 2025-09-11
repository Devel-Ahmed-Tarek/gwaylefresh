<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoxSize extends Model
{
    use HasFactory;

    protected $fillable = [
        'box_id',
        'size_name',
        'size_code',
        'price',
        'sale_price',
        'weight_multiplier',
        'total_weight',
        'weight_unit',
        'description_ar',
        'description_en',
        'sort_order',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'price'             => 'decimal:2',
        'sale_price'        => 'decimal:2',
        'weight_multiplier' => 'decimal:2',
        'total_weight'      => 'decimal:2',
        'is_active'         => 'boolean',
        'is_featured'       => 'boolean',
        'sort_order'        => 'integer',
    ];

    /**
     * Get the box that owns this size
     */
    public function box(): BelongsTo
    {
        return $this->belongsTo(Box::class);
    }

    /**
     * Get the current price (sale price if available, otherwise regular price)
     */
    public function getCurrentPriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentageAttribute(): ?float
    {
        if (! $this->sale_price || $this->sale_price >= $this->price) {
            return null;
        }

        return round((($this->price - $this->sale_price) / $this->price) * 100, 2);
    }

    /**
     * Check if this size is on sale
     */
    public function getIsOnSaleAttribute(): bool
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * Scope for active sizes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured sizes
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for specific size code
     */
    public function scopeBySizeCode($query, string $sizeCode)
    {
        return $query->where('size_code', $sizeCode);
    }

    /**
     * Scope ordered by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->current_price, 2) . ' ج.م';
    }

    /**
     * Get size display name
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->size_name . ' (' . $this->size_code . ')';
    }

    /**
     * Get the calculated weight for a box item based on this size
     */
    public function getCalculatedWeightForItem(BoxItem $boxItem): float
    {
        $baseWeight    = $boxItem->base_weight ?? 0;
        $weightPerUnit = $boxItem->weight_per_unit ?? 0;

        // Calculate total weight: (base_weight + (quantity * weight_per_unit)) * weight_multiplier
        $totalWeight = ($baseWeight + ($boxItem->quantity * $weightPerUnit)) * $this->weight_multiplier;

        return round($totalWeight, 2);
    }

    /**
     * Get the total calculated weight for all box items
     */
    public function getTotalCalculatedWeight(): float
    {
        $totalWeight = 0;

        foreach ($this->box->boxItems as $boxItem) {
            $totalWeight += $this->getCalculatedWeightForItem($boxItem);
        }

        return round($totalWeight, 2);
    }

    /**
     * Get weight display with unit
     */
    public function getWeightDisplayAttribute(): string
    {
        if ($this->total_weight) {
            return $this->total_weight . ' ' . $this->weight_unit;
        }

        return 'متغير حسب المحتويات';
    }
}
