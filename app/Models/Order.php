<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'order_type',
        'delivery_type',
        'delivery_zone_id',
        'delivery_date',
        'delivery_time',
        'status',
        'subtotal',
        'delivery_fee',
        'discount_amount',
        'total_amount',
        'delivery_address',
        'customer_name',
        'customer_phone',
        'notes',
        'payment_info',
        'payment_status',
    ];

    protected $casts = [
        'delivery_date'    => 'date',
        'delivery_time'    => 'datetime:H:i',
        'subtotal'         => 'decimal:2',
        'delivery_fee'     => 'decimal:2',
        'discount_amount'  => 'decimal:2',
        'total_amount'     => 'decimal:2',
        'delivery_address' => 'array',
        'payment_info'     => 'array',
    ];

    /**
     * Get the user that owns the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the delivery zone for the order.
     */
    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    /**
     * Get the order items for the order.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter by order type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('order_type', $type);
    }

    /**
     * Scope a query to filter by delivery type.
     */
    public function scopeByDeliveryType($query, $type)
    {
        return $query->where('delivery_type', $type);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Get status name in Arabic.
     */
    public function getStatusNameArAttribute()
    {
        $statuses = [
            'pending'          => 'في الانتظار',
            'confirmed'        => 'مؤكد',
            'preparing'        => 'قيد التحضير',
            'out_for_delivery' => 'في الطريق',
            'delivered'        => 'تم التسليم',
            'cancelled'        => 'ملغي',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get order type name in Arabic.
     */
    public function getOrderTypeNameArAttribute()
    {
        $types = [
            'individual'   => 'منتجات فردية',
            'box'          => 'بوكس',
            'subscription' => 'اشتراك',
            'delivery'     => 'توصيل',
            'pickup'       => 'استلام',
        ];

        return $types[$this->order_type] ?? $this->order_type;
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
     * Get payment status name in Arabic.
     */
    public function getPaymentStatusNameArAttribute()
    {
        $statuses = [
            'pending'  => 'في الانتظار',
            'paid'     => 'مدفوع',
            'failed'   => 'فشل',
            'refunded' => 'مسترد',
        ];

        return $statuses[$this->payment_status] ?? $this->payment_status;
    }

    /**
     * Check if order can be cancelled.
     */
    public function getCanBeCancelledAttribute()
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    /**
     * Check if order can be modified.
     */
    public function getCanBeModifiedAttribute()
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
