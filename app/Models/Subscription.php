<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'box_id',
        'type',
        'status',
        'start_date',
        'end_date',
        'next_delivery_date',
        'delivery_days',
        'custom_items',
        'total_price',
    ];

    protected $casts = [
        'start_date'         => 'date',
        'end_date'           => 'date',
        'next_delivery_date' => 'date',
        'delivery_days'      => 'array',
        'custom_items'       => 'array',
        'total_price'        => 'decimal:2',
    ];

    /**
     * Get the user that owns the subscription.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the box for the subscription.
     */
    public function box(): BelongsTo
    {
        return $this->belongsTo(Box::class);
    }

    /**
     * Get the orders for the subscription.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'subscription_id');
    }

    /**
     * Scope a query to only include active subscriptions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include paused subscriptions.
     */
    public function scopePaused($query)
    {
        return $query->where('status', 'paused');
    }

    /**
     * Scope a query to only include cancelled subscriptions.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope a query to filter by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query to filter by delivery date.
     */
    public function scopeByDeliveryDate($query, $date)
    {
        return $query->where('next_delivery_date', $date);
    }

    /**
     * Get type name in Arabic.
     */
    public function getTypeNameArAttribute()
    {
        $types = [
            'weekly'    => 'أسبوعي',
            'bi_weekly' => 'نصف أسبوعي',
        ];

        return $types[$this->type] ?? $this->type;
    }

    /**
     * Get status name in Arabic.
     */
    public function getStatusNameArAttribute()
    {
        $statuses = [
            'active'    => 'نشط',
            'paused'    => 'متوقف',
            'cancelled' => 'ملغي',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Check if subscription is active.
     */
    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }

    /**
     * Check if subscription can be paused.
     */
    public function getCanBePausedAttribute()
    {
        return $this->status === 'active';
    }

    /**
     * Check if subscription can be cancelled.
     */
    public function getCanBeCancelledAttribute()
    {
        return in_array($this->status, ['active', 'paused']);
    }

    /**
     * Get delivery days names in Arabic.
     */
    public function getDeliveryDaysNamesArAttribute()
    {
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
}
