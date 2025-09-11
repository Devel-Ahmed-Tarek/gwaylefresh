<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display a listing of orders
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'deliveryZone', 'orderItems']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }
        if ($request->filled('customer_name')) {
            $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
        }
        if ($request->filled('customer_phone')) {
            $query->where('customer_phone', 'like', '%' . $request->customer_phone . '%');
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order
     */
    public function create(): View
    {
        $products      = $this->orderService->getAvailableProducts();
        $boxes         = $this->orderService->getAvailableBoxes();
        $deliveryZones = $this->orderService->getDeliveryZones();
        $users         = User::orderBy('name')->get();

        return view('admin.orders.create', compact('products', 'boxes', 'deliveryZones', 'users'));
    }

    /**
     * Store a newly created order
     */
    public function store(Request $request): RedirectResponse
    {
        // Debug: طباعة البيانات المستلمة
        \Log::info('Order Store Request:', $request->all());

        // Check if this is a quick create request
        if ($request->has('items') && is_array($request->items)) {
            $rules = $this->getQuickCreateValidationRules($request->all());
        } else {
            $rules = $this->orderService->validateOrderData($request->all());
        }

        $request->validate($rules);

        try {
            $order = $this->orderService->createOrder($request->all());

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'تم إنشاء الطلب بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified order
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order
     */
    public function edit(Order $order): View
    {
        if (! $order->can_be_modified) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'لا يمكن تعديل هذا الطلب');
        }

        $products      = $this->orderService->getAvailableProducts();
        $boxes         = $this->orderService->getAvailableBoxes();
        $deliveryZones = $this->orderService->getDeliveryZones();
        $users         = User::orderBy('name')->get();

        return view('admin.orders.edit', compact('order', 'products', 'boxes', 'deliveryZones', 'users'));
    }

    /**
     * Update the specified order
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        if (! $order->can_be_modified) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'لا يمكن تعديل هذا الطلب');
        }

        // Validation rules for editing (different from creating)
        $request->validate([
            'status'           => 'required|in:pending,confirmed,preparing,ready,delivered,cancelled',
            'payment_status'   => 'required|in:pending,paid,failed,refunded',
            'delivery_date'    => 'nullable|date|after_or_equal:today',
            'delivery_time'    => 'nullable|date_format:H:i',
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'delivery_address' => 'required|string',
            'notes'            => 'nullable|string',
        ]);

        try {
            // Update order (without recalculating totals since we're not changing items)
            $order->update([
                'status'           => $request->status,
                'payment_status'   => $request->payment_status,
                'delivery_date'    => $request->delivery_date,
                'delivery_time'    => $request->delivery_time,
                'delivery_address' => ['address' => $request->delivery_address],
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'notes'            => $request->notes,
            ]);

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'تم تحديث الطلب بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified order
     */
    public function destroy(Order $order): RedirectResponse
    {
        if (! $order->can_be_cancelled) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'لا يمكن حذف هذا الطلب');
        }

        try {
            $order->delete();

            return redirect()->route('admin.orders.index')
                ->with('success', 'تم حذف الطلب بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,out_for_delivery,delivered,cancelled',
        ]);

        try {
            $this->orderService->updateOrderStatus($order->id, $request->status);

            return redirect()->route('admin.orders.index')
                ->with('success', 'تم تحديث حالة الطلب بنجاح');
        } catch (\Exception $e) {
            return redirect()->route('admin.orders.index')
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Update order type
     */
    public function updateType(Request $request, Order $order): RedirectResponse
    {
        // منع تعديل نوع الطلب للطلبات المؤكدة أو الأكثر تقدماً
        if ($order->status != 'pending') {
            return redirect()->route('admin.orders.index')
                ->with('error', 'لا يمكن تعديل نوع الطلب للطلبات المؤكدة أو الأكثر تقدماً');
        }

        $request->validate([
            'order_type' => 'required|in:individual,box,subscription,delivery,pickup',
        ]);

        try {
            $order->update(['order_type' => $request->order_type]);

            return redirect()->route('admin.orders.index')
                ->with('success', 'تم تحديث نوع الطلب بنجاح');
        } catch (\Exception $e) {
            return redirect()->route('admin.orders.index')
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Get order statistics
     */
    public function statistics(Request $request): View
    {
        $filters    = $request->only(['date_from', 'date_to', 'status', 'order_type']);
        $statistics = $this->orderService->getOrderStatistics($filters);

        return view('admin.orders.statistics', compact('statistics', 'filters'));
    }

    /**
     * Get product details for AJAX
     */
    public function getProductDetails(Request $request): JsonResponse
    {
        $product = Product::find($request->product_id);

        if (! $product) {
            return response()->json(['error' => 'المنتج غير موجود'], 404);
        }

        return response()->json([
            'id'              => $product->id,
            'name_ar'         => $product->name_ar,
            'name_en'         => $product->name_en,
            'price'           => $product->price,
            'sale_price'      => $product->sale_price,
            'current_price'   => $product->current_price,
            'unit'            => $product->unit,
            'weight_per_unit' => $product->weight_per_unit,
            'image'           => $product->image,
        ]);
    }

    /**
     * Get box details for AJAX
     */
    public function getBoxDetails(Request $request): JsonResponse
    {
        $box = Box::with('boxSizes')->find($request->box_id);

        if (! $box) {
            return response()->json(['error' => 'البوكس غير موجود'], 404);
        }

        return response()->json([
            'id'      => $box->id,
            'name_ar' => $box->name_ar,
            'name_en' => $box->name_en,
            'image'   => $box->image,
            'sizes'   => $box->boxSizes->map(function ($size) {
                return [
                    'size_code'     => $size->size_code,
                    'size_name'     => $size->size_name,
                    'price'         => $size->price,
                    'sale_price'    => $size->sale_price,
                    'current_price' => $size->current_price,
                ];
            }),
        ]);
    }

    /**
     * Calculate order totals for AJAX
     */
    public function calculateTotals(Request $request): JsonResponse
    {
        $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.type'     => 'required|in:product,box',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'delivery_zone_id' => 'nullable|exists:delivery_zones,id',
        ]);

        try {
            $totals = $this->orderService->calculateOrderTotals(
                $request->items,
                $request->delivery_zone_id
            );

            return response()->json($totals);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Print order
     */
    public function print(Order $order): View
    {
        $order->load(['user', 'deliveryZone', 'orderItems.product', 'orderItems.box']);

        return view('admin.orders.print', compact('order'));
    }

    /**
     * Show quick create form
     */
    public function quickCreate(): View
    {
        $products      = Product::where('is_active', true)->get();
        $boxes         = Box::where('is_active', true)->with('boxSizes')->get();
        $categories    = \App\Models\Category::where('is_active', true)->get();
        $deliveryZones = \App\Models\DeliveryZone::where('is_active', true)->get();

        return view('admin.orders.quick-create', compact('products', 'boxes', 'categories', 'deliveryZones'));
    }

    /**
     * Search customers
     */
    public function searchCustomers(Request $request): JsonResponse
    {
        try {
            $search = $request->get('search');

            if (empty($search)) {
                return response()->json(['customers' => []]);
            }

            $customers = User::where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })->limit(10)->get();

            return response()->json(['customers' => $customers]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'حدث خطأ في البحث'], 500);
        }
    }

    /**
     * Get box sizes
     */
    public function getBoxSizes(Request $request): JsonResponse
    {
        $boxId = $request->get('box_id');

        $box = Box::with('boxSizes')->find($boxId);

        if (! $box) {
            return response()->json(['error' => 'Box not found'], 404);
        }

        $sizes = $box->boxSizes->map(function ($size) {
            return [
                'code'       => $size->size_code,
                'size_name'  => $size->size_name,
                'price'      => $size->price,
                'sale_price' => $size->sale_price,
            ];
        });

        return response()->json(['sizes' => $sizes]);
    }

    /**
     * Get validation rules for quick create
     */
    private function getQuickCreateValidationRules(array $data): array
    {
        $rules = [
            'customer_id'      => 'required|exists:users,id',
            'order_type'       => 'required|in:delivery,pickup',
            'delivery_zone_id' => 'nullable|exists:delivery_zones,id',
            'items'            => 'required|array|min:1',
            'items.*.type'     => 'required|in:product,box',
            'items.*.quantity' => 'required|numeric|min:0.01',
        ];

        // Debug: طباعة البيانات والـ rules
        \Log::info('Quick Create Data:', $data);
        \Log::info('Items:', $data['items'] ?? []);

        // Add specific validation for product items
        foreach ($data['items'] ?? [] as $index => $item) {
            \Log::info("Item {$index}:", $item);

            if ($item['type'] === 'product') {
                $rules["items.{$index}.product_id"] = 'required|exists:products,id';
            } elseif ($item['type'] === 'box') {
                $rules["items.{$index}.box_id"]    = 'required|exists:boxes,id';
                $rules["items.{$index}.size_code"] = 'required|exists:box_sizes,size_code';

                // Debug: طباعة size_code المرسل
                \Log::info("Box size_code for item {$index}:", ['size_code' => $item['size_code'] ?? 'NOT_SET']);
            }
        }

        \Log::info('Validation Rules:', $rules);

        return $rules;
    }

}
