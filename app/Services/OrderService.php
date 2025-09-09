<?php
namespace App\Services;

use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Create order from cart
     */
    public function createOrder(array $orderData, ?int $userId = null): Order
    {
        return DB::transaction(function () use ($orderData, $userId) {
            $cart = $this->cartService->getCartContents();

            if (empty($cart['items'])) {
                throw new \Exception('Cart is empty');
            }

            // Calculate totals
            $subtotal    = $cart['subtotal'];
            $deliveryFee = $this->calculateDeliveryFee($orderData['delivery_zone_id'], $subtotal);
            $total       = $subtotal + $deliveryFee;

            // Create order
            $order = Order::create([
                'user_id'          => $userId,
                'order_type'       => $orderData['order_type'] ?? 'regular',
                'delivery_type'    => $orderData['delivery_type'] ?? 'standard',
                'delivery_zone_id' => $orderData['delivery_zone_id'],
                'delivery_date'    => $orderData['delivery_date'] ?? now()->addDay(),
                'delivery_time'    => $orderData['delivery_time'] ?? '09:00-12:00',
                'status'           => 'pending',
                'subtotal'         => $subtotal,
                'delivery_fee'     => $deliveryFee,
                'discount_amount'  => 0,
                'total_amount'     => $total,
                'delivery_address' => $orderData['delivery_address'],
                'customer_name'    => $orderData['customer_name'],
                'customer_phone'   => $orderData['customer_phone'],
                'notes'            => $orderData['notes'] ?? null,
                'payment_info'     => $orderData['payment_info'] ?? null,
                'payment_status'   => 'pending',
            ]);

            // Create order items
            foreach ($cart['items'] as $item) {
                $this->createOrderItem($order, $item);
            }

            // Clear cart
            $this->cartService->clearCart();

            return $order->load('orderItems.product', 'orderItems.box', 'deliveryZone');
        });
    }

    /**
     * Create guest order
     */
    public function createGuestOrder(array $orderData): Order
    {
        return $this->createOrder($orderData, null);
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Order $order, string $status): Order
    {
        $order->update(['status' => $status]);

        return $order->fresh();
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Order $order): Order
    {
        if (! $order->can_be_cancelled) {
            throw new \Exception('Order cannot be cancelled');
        }

        return $this->updateOrderStatus($order, 'cancelled');
    }

    /**
     * Get order by order number
     */
    public function getOrderByNumber(string $orderNumber): ?Order
    {
        return Order::where('order_number', $orderNumber)
            ->with('orderItems.product', 'orderItems.box', 'deliveryZone')
            ->first();
    }

    /**
     * Get user orders
     */
    public function getUserOrders(int $userId, int $perPage = 10)
    {
        return Order::where('user_id', $userId)
            ->with('orderItems.product', 'orderItems.box', 'deliveryZone')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Calculate delivery fee
     */
    protected function calculateDeliveryFee(int $deliveryZoneId, float $subtotal): float
    {
        $deliveryZone = DeliveryZone::find($deliveryZoneId);

        if (! $deliveryZone || ! $deliveryZone->is_active) {
            throw new \Exception('Delivery zone not found');
        }

        if ($subtotal >= $deliveryZone->min_order_amount) {
            return 0;
        }

        return $deliveryZone->delivery_fee;
    }

    /**
     * Create order item
     */
    protected function createOrderItem(Order $order, array $item): OrderItem
    {
        $orderItemData = [
            'order_id'    => $order->id,
            'quantity'    => $item['quantity'],
            'unit_price'  => $item['unit_price'],
            'total_price' => $item['total_price'],
        ];

        if ($item['type'] === 'product') {
            $product                           = $item['product'];
            $orderItemData['product_id']       = $product->id;
            $orderItemData['item_name']        = $product->name_ar;
            $orderItemData['unit']             = $product->unit;
            $orderItemData['product_snapshot'] = [
                'name_ar'    => $product->name_ar,
                'name_en'    => $product->name_en,
                'price'      => $product->price,
                'sale_price' => $product->sale_price,
                'unit'       => $product->unit,
                'image'      => $product->image,
            ];

            // Update stock
            $product->decrement('stock_quantity', $item['quantity']);
        } else {
            $box                               = $item['box'];
            $orderItemData['box_id']           = $box->id;
            $orderItemData['item_name']        = $box->name_ar;
            $orderItemData['unit']             = 'بوكس';
            $orderItemData['product_snapshot'] = [
                'name_ar'    => $box->name_ar,
                'name_en'    => $box->name_en,
                'price'      => $box->price,
                'sale_price' => $box->sale_price,
                'size'       => $box->size,
                'image'      => $box->image,
            ];
        }

        return OrderItem::create($orderItemData);
    }
}
