<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderService $orderService;
    protected ResponseService $responseService;

    public function __construct(OrderService $orderService, ResponseService $responseService)
    {
        $this->orderService    = $orderService;
        $this->responseService = $responseService;
    }

    /**
     * Get user orders
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $userId  = auth()->id();
            $perPage = $request->get('per_page', 10);

            $orders = $this->orderService->getUserOrders($userId, $perPage);

            return $this->responseService->paginated($orders, null, 'طلبات المستخدم');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get single order
     */
    public function show(int $id): JsonResponse
    {
        try {
            $order = $this->orderService->getOrderByNumber($id);

            if (! $order) {
                return $this->responseService->notFound('الطلب غير موجود');
            }

            // Check if user owns this order
            if (auth()->id() !== $order->user_id) {
                return $this->responseService->forbidden('غير مصرح لك بالوصول لهذا الطلب');
            }

            return $this->responseService->item($order, 'تفاصيل الطلب');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Create new order
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'delivery_zone_id' => 'required|exists:delivery_zones,id',
                'delivery_type'    => 'required|in:instant,weekly',
                'delivery_date'    => 'nullable|date|after:today',
                'delivery_time'    => 'nullable|string',
                'delivery_address' => 'required|string|max:500',
                'customer_name'    => 'required|string|max:255',
                'customer_phone'   => 'required|string|max:20',
                'notes'            => 'nullable|string|max:1000',
                'payment_info'     => 'nullable|array',
            ]);

            $orderData = $request->only([
                'delivery_zone_id', 'delivery_type', 'delivery_date',
                'delivery_time', 'delivery_address', 'customer_name',
                'customer_phone', 'notes', 'payment_info',
            ]);

            $order = $this->orderService->createOrder($orderData, auth()->id());

            return $this->responseService->created($order, 'تم إنشاء الطلب بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->responseService->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }

    /**
     * Update order
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $order = $this->orderService->getOrderByNumber($id);

            if (! $order) {
                return $this->responseService->notFound('الطلب غير موجود');
            }

            // Check if user owns this order
            if (auth()->id() !== $order->user_id) {
                return $this->responseService->forbidden('غير مصرح لك بتعديل هذا الطلب');
            }

            $request->validate([
                'delivery_date'    => 'nullable|date|after:today',
                'delivery_time'    => 'nullable|string',
                'delivery_address' => 'nullable|string|max:500',
                'customer_name'    => 'nullable|string|max:255',
                'customer_phone'   => 'nullable|string|max:20',
                'notes'            => 'nullable|string|max:1000',
            ]);

            $order->update($request->only([
                'delivery_date', 'delivery_time', 'delivery_address',
                'customer_name', 'customer_phone', 'notes',
            ]));

            return $this->responseService->updated($order, 'تم تحديث الطلب بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->responseService->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Cancel order
     */
    public function cancel(int $id): JsonResponse
    {
        try {
            $order = $this->orderService->getOrderByNumber($id);

            if (! $order) {
                return $this->responseService->notFound('الطلب غير موجود');
            }

            // Check if user owns this order
            if (auth()->id() !== $order->user_id) {
                return $this->responseService->forbidden('غير مصرح لك بإلغاء هذا الطلب');
            }

            $cancelledOrder = $this->orderService->cancelOrder($order);

            return $this->responseService->success('تم إلغاء الطلب بنجاح', $cancelledOrder);
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }

    /**
     * Create guest order
     */
    public function storeGuestOrder(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'delivery_zone_id' => 'required|exists:delivery_zones,id',
                'delivery_type'    => 'required|in:instant,weekly',
                'delivery_date'    => 'nullable|date|after:today',
                'delivery_time'    => 'nullable|string',
                'delivery_address' => 'required|string|max:500',
                'customer_name'    => 'required|string|max:255',
                'customer_phone'   => 'required|string|max:20',
                'customer_email'   => 'nullable|email|max:255',
                'notes'            => 'nullable|string|max:1000',
                'payment_info'     => 'nullable|array',
            ]);

            $orderData = $request->only([
                'delivery_zone_id', 'delivery_type', 'delivery_date',
                'delivery_time', 'delivery_address', 'customer_name',
                'customer_phone', 'customer_email', 'notes', 'payment_info',
            ]);

            $order = $this->orderService->createGuestOrder($orderData);

            return $this->responseService->created($order, 'تم إنشاء الطلب بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->responseService->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }
}