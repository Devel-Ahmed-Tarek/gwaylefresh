<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    protected ResponseService $responseService;

    public function __construct(ResponseService $responseService)
    {
        $this->responseService = $responseService;
    }

    /**
     * Get all delivery zones
     */
    public function index(): JsonResponse
    {
        try {
            $deliveryZones = DeliveryZone::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get();

            return $this->responseService->collection($deliveryZones, 'مناطق التوصيل');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get single delivery zone
     */
    public function show(DeliveryZone $deliveryZone): JsonResponse
    {
        try {
            if (! $deliveryZone->is_active) {
                return $this->responseService->notFound('منطقة التوصيل غير موجودة');
            }

            return $this->responseService->item($deliveryZone, 'تفاصيل منطقة التوصيل');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Calculate delivery fee
     */
    public function calculateDeliveryFee(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'delivery_zone_id' => 'required|exists:delivery_zones,id',
                'subtotal'         => 'required|numeric|min:0',
            ]);

            $deliveryZone = DeliveryZone::find($request->delivery_zone_id);

            if (! $deliveryZone || ! $deliveryZone->is_active) {
                return $this->responseService->notFound('منطقة التوصيل غير موجودة');
            }

            $deliveryFee = 0;
            if ($request->subtotal < $deliveryZone->min_order_amount) {
                $deliveryFee = $deliveryZone->delivery_fee;
            }

            $data = [
                'delivery_zone'    => $deliveryZone,
                'subtotal'         => $request->subtotal,
                'delivery_fee'     => $deliveryFee,
                'min_order_amount' => $deliveryZone->min_order_amount,
                'total'            => $request->subtotal + $deliveryFee,
                'free_delivery'    => $request->subtotal >= $deliveryZone->min_order_amount,
            ];

            return $this->responseService->item($data, 'حساب رسوم التوصيل');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->responseService->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }
}
