<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'areas',
        'delivery_type',
        'delivery_days',
        'delivery_start_time',
        'delivery_end_time',
        'delivery_fee',
        'min_order_amount',
        'delivery_time_minutes',
        'is_active',
    ];

    protected $casts = [
        'areas'                 => 'array',
        'delivery_days'         => 'array',
        'delivery_start_time'   => 'datetime:H:i',
        'delivery_end_time'     => 'datetime:H:i',
        'delivery_fee'          => 'decimal:2',
        'min_order_amount'      => 'decimal:2',
        'delivery_time_minutes' => 'integer',
        'is_active'             => 'boolean',
    ];

    /**
     * Get the orders for the delivery zone.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope a query to only include active delivery zones.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by delivery type.
     */
    public function scopeByDeliveryType($query, $type)
    {
        return $query->where('delivery_type', $type);
    }

    /**
     * Get delivery type name in Arabic.
     */
    public function getDeliveryTypeNameArAttribute()
    {
        $types = [
            'instant'   => 'توصيل فوري',
            'scheduled' => 'توصيل مجدول',
        ];

        return $types[$this->delivery_type] ?? $this->delivery_type;
    }

    /**
     * Get delivery days names in Arabic.
     */
    public function getDeliveryDaysNamesArAttribute()
    {
        if (! $this->delivery_days) {
            return [];
        }

        $days = [
            1 => 'الاثنين',
            2 => 'الثلاثاء',
            3 => 'الأربعاء',
            4 => 'الخميس',
            5 => 'الجمعة',
            6 => 'السبت',
            7 => 'الأحد',
        ];

        return collect($this->delivery_days)->map(function ($day) use ($days) {
            return $days[$day] ?? $day;
        })->toArray();
    }

    /**
     * Check if delivery is free.
     */
    public function getIsFreeDeliveryAttribute()
    {
        return $this->delivery_fee == 0;
    }

    /**
     * Get formatted delivery time.
     */
    public function getFormattedDeliveryTimeAttribute()
    {
        if ($this->delivery_time_minutes < 60) {
            return $this->delivery_time_minutes . ' دقيقة';
        }

        $hours   = floor($this->delivery_time_minutes / 60);
        $minutes = $this->delivery_time_minutes % 60;

        if ($minutes == 0) {
            return $hours . ' ساعة';
        }

        return $hours . ' ساعة و ' . $minutes . ' دقيقة';
    }
}
