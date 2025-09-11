<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Box extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'sort_order',
        'is_active',
        'is_featured',
        'image',
        'gallery',
        'slug',
        'default_items',
    ];

    protected $casts = [
        'sort_order'    => 'integer',
        'is_active'     => 'boolean',
        'is_featured'   => 'boolean',
        'gallery'       => 'array',
        'default_items' => 'array',
    ];

    /**
     * Get the category that owns the box.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the box sizes for the box.
     */
    public function boxSizes(): HasMany
    {
        return $this->hasMany(BoxSize::class);
    }

    /**
     * Get the box items for the box.
     */
    public function boxItems(): HasMany
    {
        return $this->hasMany(BoxItem::class);
    }

    /**
     * Get the available box sizes for the box.
     */
    public function availableSizes(): HasMany
    {
        return $this->hasMany(BoxSize::class)->where('is_active', true);
    }

    /**
     * Scope a query to only include active boxes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include featured boxes.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get the current price for the box (lowest price among sizes).
     */
    public function getCurrentPriceAttribute(): float
    {
        return $this->boxSizes()->min('price') ?? 0;
    }

    /**
     * Get the current sale price for the box (lowest sale price among sizes).
     */
    public function getCurrentSalePriceAttribute(): ?float
    {
        return $this->boxSizes()->min('sale_price');
    }

    /**
     * Check if the box is on sale.
     */
    public function getIsOnSaleAttribute(): bool
    {
        return $this->boxSizes()->whereNotNull('sale_price')->exists();
    }

    /**
     * Get the discount percentage for the box.
     */
    public function getDiscountPercentageAttribute(): float
    {
        $currentPrice = $this->current_price;
        $salePrice    = $this->current_sale_price;

        if ($currentPrice > 0 && $salePrice && $salePrice < $currentPrice) {
            return round((($currentPrice - $salePrice) / $currentPrice) * 100, 2);
        }

        return 0;
    }
}
