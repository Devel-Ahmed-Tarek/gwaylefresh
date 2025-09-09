<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Box extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'slug',
        'description_ar',
        'description_en',
        'size',
        'price',
        'sale_price',
        'image',
        'gallery',
        'is_active',
        'is_featured',
        'sort_order',
        'default_items',
    ];

    protected $casts = [
        'price'         => 'decimal:2',
        'sale_price'    => 'decimal:2',
        'gallery'       => 'array',
        'is_active'     => 'boolean',
        'is_featured'   => 'boolean',
        'sort_order'    => 'integer',
        'default_items' => 'array',
    ];

    /**
     * Get the box items for the box.
     */
    public function boxItems(): HasMany
    {
        return $this->hasMany(BoxItem::class);
    }

    /**
     * Get the subscriptions for the box.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($box) {
            if (empty($box->slug)) {
                $box->slug = Str::slug($box->name_ar);
            }
        });

        static::updating(function ($box) {
            if ($box->isDirty('name_ar') && empty($box->slug)) {
                $box->slug = Str::slug($box->name_ar);
            }
        });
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
     * Scope a query to filter by size.
     */
    public function scopeBySize($query, $size)
    {
        return $query->where('size', $size);
    }

    /**
     * Get the current price (sale price if available, otherwise regular price).
     */
    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    /**
     * Get the discount percentage.
     */
    public function getDiscountPercentageAttribute()
    {
        if (! $this->sale_price || $this->sale_price >= $this->price) {
            return 0;
        }

        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    /**
     * Check if box is on sale.
     */
    public function getIsOnSaleAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * Get the main image URL.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-image.png');
    }

    /**
     * Get gallery images URLs.
     */
    public function getGalleryUrlsAttribute()
    {
        if (! $this->gallery) {
            return [];
        }

        return collect($this->gallery)->map(function ($image) {
            return asset('storage/' . $image);
        })->toArray();
    }

    /**
     * Get size name in Arabic.
     */
    public function getSizeNameArAttribute()
    {
        $sizes = [
            'small'  => 'صغير',
            'medium' => 'متوسط',
            'large'  => 'كبير',
            'xlarge' => 'كبير جداً',
        ];

        return $sizes[$this->size] ?? $this->size;
    }
}
