<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;
    protected ResponseService $responseService;

    public function __construct(CartService $cartService, ResponseService $responseService)
    {
        $this->cartService     = $cartService;
        $this->responseService = $responseService;
    }
    /**
     * Get cart contents
     */
    public function index(): JsonResponse
    {
        try {
            $cartData = $this->cartService->getCartContents();

            return $this->responseService->item($cartData, 'محتوى السلة');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Add product to cart
     */
    public function addProduct(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:10',
        ]);

        try {
            $result = $this->cartService->addProduct(
                $request->product_id,
                $request->quantity
            );

            return $this->responseService->success('تم إضافة المنتج للسلة بنجاح', $result);
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }

    /**
     * Add box to cart
     */
    public function addBox(Request $request): JsonResponse
    {
        $request->validate([
            'box_id'   => 'required|exists:boxes,id',
            'quantity' => 'required|integer|min:1|max:5',
        ]);

        try {
            $result = $this->cartService->addBox(
                $request->box_id,
                $request->quantity
            );

            return $this->responseService->success('تم إضافة البوكس للسلة بنجاح', $result);
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }

    /**
     * Update item quantity in cart
     */
    public function updateQuantity(Request $request): JsonResponse
    {
        $request->validate([
            'key'      => 'required|string',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        try {
            $this->cartService->updateQuantity($request->key, $request->quantity);

            return $this->responseService->success('تم تحديث الكمية بنجاح');
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }

    /**
     * Remove item from cart
     */
    public function removeItem(Request $request): JsonResponse
    {
        $request->validate([
            'key' => 'required|string',
        ]);

        try {
            $this->cartService->removeItem($request->key);

            return $this->responseService->success('تم حذف العنصر من السلة بنجاح');
        } catch (\Exception $e) {
            return $this->responseService->error($e->getMessage(), 400);
        }
    }

    /**
     * Clear entire cart
     */
    public function clear(): JsonResponse
    {
        try {
            $this->cartService->clearCart();

            return $this->responseService->success('تم مسح السلة بنجاح');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get cart summary
     */
    public function getCartSummary(): JsonResponse
    {
        try {
            $summary = $this->cartService->getCartSummary();

            return $this->responseService->item($summary, 'ملخص السلة');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Calculate delivery fee
     */
    public function calculateDeliveryFee(Request $request): JsonResponse
    {
        $request->validate([
            'delivery_zone_id' => 'required|exists:delivery_zones,id',
        ]);

        try {
            $cartSummary = $this->cartService->getCartSummary();
            $subtotal    = $cartSummary['subtotal'];

            $deliveryZone = \App\Models\DeliveryZone::find($request->delivery_zone_id);

            if (! $deliveryZone || ! $deliveryZone->is_active) {
                return $this->responseService->notFound('منطقة التوصيل غير موجودة');
            }

            $deliveryFee = 0;
            if ($subtotal < $deliveryZone->min_order_amount) {
                $deliveryFee = $deliveryZone->delivery_fee;
            }

            $data = [
                'subtotal'         => $subtotal,
                'delivery_fee'     => $deliveryFee,
                'min_order_amount' => $deliveryZone->min_order_amount,
                'total'            => $subtotal + $deliveryFee,
            ];

            return $this->responseService->item($data, 'حساب رسوم التوصيل');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }
}
