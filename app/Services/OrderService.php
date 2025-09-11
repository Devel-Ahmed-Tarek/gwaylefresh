<?php
namespace App\Services;

use App\Models\Box;
use App\Models\BoxSize;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new order
     */
    public function createOrder(array $orderData): Order
    {
        \Log::info('OrderService::createOrder called with:', $orderData);

        return DB::transaction(function () use ($orderData) {
            \Log::info('Starting order creation transaction');
            // Calculate totals
            \Log::info('Calculating totals for items:', $orderData['items']);
            $totals = $this->calculateOrderTotals($orderData['items'], $orderData['delivery_zone_id'] ?? null);
            \Log::info('Calculated totals:', $totals);

            // Get customer info if customer_id is provided (quick create)
            $customerInfo = [];
            if (isset($orderData['customer_id'])) {
                $customer = \App\Models\User::find($orderData['customer_id']);
                if ($customer) {
                    $customerInfo = [
                        'customer_name'    => $customer->name,
                        'customer_phone'   => $customer->email,                           // Using email as phone since phone field doesn't exist
                        'delivery_address' => ['address' => 'عنوان افتراضي'], // Default address
                    ];
                }
            }

            // Create order
            \Log::info('Creating order with data:', [
                'user_id'          => $orderData['user_id'] ?? $orderData['customer_id'],
                'order_type'       => $orderData['order_type'] ?? 'individual',
                'delivery_type'    => $orderData['delivery_type'] ?? 'instant',
                'delivery_zone_id' => $orderData['delivery_zone_id'],
                'subtotal'         => $totals['subtotal'],
                'delivery_fee'     => $totals['delivery_fee'],
                'total_amount'     => $totals['total_amount'],
            ]);

            $orderDataToCreate = [
                'order_number'     => 'ORD-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT),
                'user_id'          => $orderData['user_id'] ?? $orderData['customer_id'],
                'order_type'       => $orderData['order_type'] ?? 'individual',
                'delivery_type'    => $orderData['delivery_type'] ?? 'instant',
                'delivery_zone_id' => $orderData['delivery_zone_id'],
                'delivery_date'    => $orderData['delivery_date'] ?? null,
                'delivery_time'    => $orderData['delivery_time'] ?? null,
                'status'           => $orderData['status'] ?? 'pending',
                'subtotal'         => $totals['subtotal'],
                'delivery_fee'     => $totals['delivery_fee'],
                'discount_amount'  => $totals['discount_amount'],
                'total_amount'     => $totals['total_amount'],
                'delivery_address' => $orderData['delivery_address'] ?? $customerInfo['delivery_address'] ?? ['address' => 'عنوان افتراضي'],
                'customer_name'    => $orderData['customer_name'] ?? $customerInfo['customer_name'] ?? 'عميل غير محدد',
                'customer_phone'   => $orderData['customer_phone'] ?? $customerInfo['customer_phone'] ?? 'غير محدد',
                'notes'            => $orderData['notes'] ?? null,
                'payment_info'     => $orderData['payment_info'] ?? null,
                'payment_status'   => $orderData['payment_status'] ?? 'pending',
            ];

            \Log::info('Order data to create:', $orderDataToCreate);

            try {
                $order = Order::create($orderDataToCreate);
                \Log::info('Order created successfully with ID:', ['id' => $order->id]);
            } catch (\Exception $e) {
                \Log::error('Error creating order:', ['error' => $e->getMessage(), 'data' => $orderDataToCreate]);
                throw $e;
            }

            // Create order items
            foreach ($orderData['items'] as $index => $itemData) {
                \Log::info("Creating order item {$index}:", $itemData);
                $this->createOrderItem($order->id, $itemData);
            }

            \Log::info('Order creation completed successfully');
            return $order->load('orderItems');
        });
    }

    /**
     * Create order item
     */
    public function createOrderItem(int $orderId, array $itemData): OrderItem
    {
        $product    = null;
        $box        = null;
        $boxSize    = null;
        $itemName   = '';
        $unitPrice  = 0;
        $totalPrice = 0;

        if ($itemData['type'] === 'product') {
            $product = Product::find($itemData['product_id']);
            if (! $product) {
                throw new \Exception('المنتج غير موجود');
            }

            $itemName   = $product->name_ar;
            $unitPrice  = $product->current_price;
            $totalPrice = $unitPrice * $itemData['quantity'];
        } elseif ($itemData['type'] === 'box') {
            $box = Box::find($itemData['box_id']);
            if (! $box) {
                throw new \Exception('البوكس غير موجود');
            }

            $boxSize = BoxSize::where('box_id', $itemData['box_id'])
                ->where('size_code', $itemData['size_code'])
                ->first();

            if (! $boxSize) {
                throw new \Exception('حجم البوكس غير موجود');
            }

            $itemName   = $box->name_ar . ' - ' . $boxSize->size_name;
            $unitPrice  = $boxSize->current_price;
            $totalPrice = $unitPrice * $itemData['quantity'];
        }

        return OrderItem::create([
            'order_id'         => $orderId,
            'product_id'       => $product?->id,
            'box_id'           => $box?->id,
            'item_name'        => $itemName,
            'quantity'         => $itemData['quantity'],
            'unit'             => $itemData['unit'] ?? ($product?->unit ?? 'كيلو'),
            'unit_price'       => $unitPrice,
            'total_price'      => $totalPrice,
            'product_snapshot' => $this->createProductSnapshot($product, $box, $boxSize),
        ]);
    }

    /**
     * Calculate order totals
     */
    public function calculateOrderTotals(array $items, ?int $deliveryZoneId = null): array
    {
        \Log::info('calculateOrderTotals called with:', ['items' => $items, 'deliveryZoneId' => $deliveryZoneId]);

        $subtotal       = 0;
        $discountAmount = 0;

        foreach ($items as $index => $item) {
            \Log::info("Processing item {$index}:", $item);
            if ($item['type'] === 'product') {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $itemTotal = $product->current_price * $item['quantity'];
                    $subtotal += $itemTotal;
                }
            } elseif ($item['type'] === 'box') {
                $boxSize = BoxSize::where('box_id', $item['box_id'])
                    ->where('size_code', $item['size_code'])
                    ->first();

                if ($boxSize) {
                    $itemTotal = $boxSize->current_price * $item['quantity'];
                    $subtotal += $itemTotal;
                }
            }
        }

        // Calculate delivery fee
        $deliveryFee = $this->calculateDeliveryFee($subtotal, $deliveryZoneId);

        // Calculate total
        $totalAmount = $subtotal + $deliveryFee - $discountAmount;

        $result = [
            'subtotal'        => round($subtotal, 2),
            'delivery_fee'    => round($deliveryFee, 2),
            'discount_amount' => round($discountAmount, 2),
            'total_amount'    => round($totalAmount, 2),
        ];

        \Log::info('calculateOrderTotals result:', $result);
        return $result;
    }

    /**
     * Calculate delivery fee
     */
    public function calculateDeliveryFee(float $subtotal, ?int $deliveryZoneId = null): float
    {
        if (! $deliveryZoneId) {
            return 0;
        }

        $deliveryZone = DeliveryZone::find($deliveryZoneId);
        if (! $deliveryZone) {
            return 0;
        }

        // Free delivery for orders above certain amount
        if ($deliveryZone->min_order_amount && $subtotal >= $deliveryZone->min_order_amount) {
            return 0;
        }

        return $deliveryZone->delivery_fee ?? 0;
    }

    /**
     * Create product snapshot
     */
    private function createProductSnapshot(?Product $product, ?Box $box, ?BoxSize $boxSize): ?array
    {
        if ($product) {
            return [
                'type'            => 'product',
                'product_id'      => $product->id,
                'name_ar'         => $product->name_ar,
                'name_en'         => $product->name_en,
                'price'           => $product->price,
                'sale_price'      => $product->sale_price,
                'unit'            => $product->unit,
                'weight_per_unit' => $product->weight_per_unit,
                'image'           => $product->image,
            ];
        }

        if ($box && $boxSize) {
            return [
                'type'        => 'box',
                'box_id'      => $box->id,
                'box_size_id' => $boxSize->id,
                'box_name_ar' => $box->name_ar,
                'box_name_en' => $box->name_en,
                'size_name'   => $boxSize->size_name,
                'size_code'   => $boxSize->size_code,
                'price'       => $boxSize->price,
                'sale_price'  => $boxSize->sale_price,
                'image'       => $box->image,
            ];
        }

        return null;
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(int $orderId, string $status): Order
    {
        $order = Order::findOrFail($orderId);

        // Validate status transition
        if (! $this->canUpdateStatus($order->status, $status)) {
            throw new \Exception('لا يمكن تحديث حالة الطلب إلى ' . $status);
        }

        $order->update(['status' => $status]);

        return $order;
    }

    /**
     * Check if status can be updated
     */
    private function canUpdateStatus(string $currentStatus, string $newStatus): bool
    {
        $allowedTransitions = [
            'pending'          => ['confirmed', 'cancelled'],
            'confirmed'        => ['preparing', 'cancelled'],
            'preparing'        => ['out_for_delivery', 'cancelled'],
            'out_for_delivery' => ['delivered'],
            'delivered'        => [],
            'cancelled'        => [],
        ];

        return in_array($newStatus, $allowedTransitions[$currentStatus] ?? []);
    }

    /**
     * Get order statistics
     */
    public function getOrderStatistics(array $filters = []): array
    {
        $query = Order::query();

        // Apply filters
        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (isset($filters['order_type'])) {
            $query->where('order_type', $filters['order_type']);
        }

        $orders = $query->get();

        return [
            'total_orders'        => $orders->count(),
            'total_revenue'       => $orders->sum('total_amount'),
            'average_order_value' => $orders->avg('total_amount'),
            'completed_orders'    => $orders->where('status', 'delivered')->count(),
            'orders_by_status'    => $orders->groupBy('status')->map->count(),
            'orders_by_type'      => $orders->groupBy('order_type')->map->count(),
            'revenue_by_status'   => $orders->groupBy('status')->map->sum('total_amount'),
            'revenue_by_type'     => $orders->groupBy('order_type')->map->sum('total_amount'),
            'recent_orders'       => $orders->sortByDesc('created_at')->take(10),
        ];
    }

    /**
     * Get available products for order
     */
    public function getAvailableProducts(): Collection
    {
        return Product::where('is_active', true)
            ->orderBy('name_ar')
            ->get();
    }

    /**
     * Get available boxes for order
     */
    public function getAvailableBoxes(): Collection
    {
        return Box::where('is_active', true)
            ->with('boxSizes')
            ->orderBy('name_ar')
            ->get();
    }

    /**
     * Get delivery zones
     */
    public function getDeliveryZones(): Collection
    {
        return DeliveryZone::where('is_active', true)
            ->orderBy('name_ar')
            ->get();
    }

    /**
     * Validate order data
     */
    public function validateOrderData(array $data): array
    {
        $rules = [
            'user_id'          => 'required|exists:users,id',
            'order_type'       => 'required|in:individual,box,subscription',
            'delivery_type'    => 'required|in:instant,scheduled',
            'delivery_zone_id' => 'nullable|exists:delivery_zones,id',
            'delivery_date'    => 'nullable|date|after_or_equal:today',
            'delivery_time'    => 'nullable|date_format:H:i',
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'delivery_address' => 'required|array',
            'items'            => 'required|array|min:1',
            'items.*.type'     => 'required|in:product,box',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ];

        // Add specific validation for product items
        foreach ($data['items'] ?? [] as $index => $item) {
            if ($item['type'] === 'product') {
                $rules["items.{$index}.product_id"] = 'required|exists:products,id';
            } elseif ($item['type'] === 'box') {
                $rules["items.{$index}.box_id"]    = 'required|exists:boxes,id';
                $rules["items.{$index}.size_code"] = 'required|exists:box_sizes,size_code';
            }
        }

        return $rules;
    }
}
