<?php
namespace App\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository
{
    protected Order $model;

    public function __construct(Order $model)
    {
        $this->model = $model;
    }

    /**
     * Get all orders with pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box']);

        // Apply filters
        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['delivery_type']) && $filters['delivery_type']) {
            $query->where('delivery_type', $filters['delivery_type']);
        }

        if (isset($filters['payment_status']) && $filters['payment_status']) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get orders by user ID
     */
    public function getByUserId(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('user_id', $userId)
            ->with(['deliveryZone', 'orderItems.product', 'orderItems.box'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get orders by status
     */
    public function getByStatus(string $status, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->byStatus($status)
            ->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get recent orders
     */
    public function getRecent(int $limit = 10): Collection
    {
        return $this->model->with(['user', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Find order by ID
     */
    public function findById(int $id): ?Order
    {
        return $this->model->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box'])->find($id);
    }

    /**
     * Find order by order number
     */
    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return $this->model->where('order_number', $orderNumber)
            ->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box'])
            ->first();
    }

    /**
     * Create new order
     */
    public function create(array $data): Order
    {
        return $this->model->create($data);
    }

    /**
     * Update order
     */
    public function update(Order $order, array $data): bool
    {
        return $order->update($data);
    }

    /**
     * Delete order
     */
    public function delete(Order $order): bool
    {
        return $order->delete();
    }

    /**
     * Get orders statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_orders'     => $this->model->count(),
            'pending_orders'   => $this->model->byStatus('pending')->count(),
            'confirmed_orders' => $this->model->byStatus('confirmed')->count(),
            'delivered_orders' => $this->model->byStatus('delivered')->count(),
            'cancelled_orders' => $this->model->byStatus('cancelled')->count(),
            'total_revenue'    => $this->model->where('status', '!=', 'cancelled')->sum('total_amount'),
            'orders_by_status' => $this->model->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'orders_by_type'   => $this->model->selectRaw('order_type, COUNT(*) as count')
                ->groupBy('order_type')
                ->pluck('count', 'order_type')
                ->toArray(),
        ];
    }

    /**
     * Get orders by date range
     */
    public function getByDateRange(string $from, string $to, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box'])
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get orders for delivery zone
     */
    public function getByDeliveryZone(int $zoneId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where('delivery_zone_id', $zoneId)
            ->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Search orders
     */
    public function search(string $term, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where(function ($query) use ($term) {
            $query->where('order_number', 'like', "%{$term}%")
                ->orWhere('customer_name', 'like', "%{$term}%")
                ->orWhere('customer_phone', 'like', "%{$term}%");
        })->with(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get orders count by status
     */
    public function getCountByStatus(string $status): int
    {
        return $this->model->byStatus($status)->count();
    }

    /**
     * Get total revenue
     */
    public function getTotalRevenue(): float
    {
        return $this->model->where('status', '!=', 'cancelled')->sum('total_amount');
    }

    /**
     * Get revenue by date range
     */
    public function getRevenueByDateRange(string $from, string $to): float
    {
        return $this->model->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$from, $to])
            ->sum('total_amount');
    }
}
