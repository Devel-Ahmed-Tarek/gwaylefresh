<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Models\Product;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BoxController extends Controller
{
    protected ResponseService $responseService;

    public function __construct(ResponseService $responseService)
    {
        $this->responseService = $responseService;
    }

    /**
     * Get all boxes
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Box::where('is_active', true);

            // Filter by size
            if ($request->has('size')) {
                $query->where('size', $request->size);
            }

            // Filter by featured
            if ($request->has('featured') && $request->featured) {
                $query->where('is_featured', true);
            }

            // Search
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name_ar', 'like', "%{$search}%")
                        ->orWhere('name_en', 'like', "%{$search}%");
                });
            }

            // Sort options
            $sortBy    = $request->get('sort_by', 'sort_order');
            $sortOrder = $request->get('sort_order', 'asc');

            switch ($sortBy) {
                case 'price':
                    $query->orderBy('price', $sortOrder);
                    break;
                case 'name':
                    $query->orderBy('name_ar', $sortOrder);
                    break;
                default:
                    $query->orderBy('sort_order', 'asc');
            }

            $perPage = $request->get('per_page', 12);
            $boxes   = $query->paginate($perPage);

            return $this->responseService->paginated($boxes, null, 'البوكسات');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get single box
     */
    public function show(Box $box): JsonResponse
    {
        try {
            if (! $box->is_active) {
                return $this->responseService->notFound('البوكس غير موجود');
            }

            $box->load('boxItems.product');

            return $this->responseService->item($box, 'تفاصيل البوكس');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get box builder options
     */
    public function builderOptions(): JsonResponse
    {
        try {
            $products = Product::where('is_active', true)
                ->where('stock_quantity', '>', 0)
                ->with('category')
                ->orderBy('sort_order', 'asc')
                ->get()
                ->groupBy('category.name_ar');

            $sizes = [
                'small'       => 'صغير',
                'medium'      => 'متوسط',
                'large'       => 'كبير',
                'extra_large' => 'كبير جداً',
            ];

            $data = [
                'products_by_category' => $products,
                'available_sizes'      => $sizes,
            ];

            return $this->responseService->item($data, 'خيارات بناء البوكس');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Calculate custom box price
     */
    public function calculateCustomBoxPrice(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'items'              => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity'   => 'required|integer|min:1|max:10',
                'size'               => 'required|in:small,medium,large,extra_large',
            ]);

            $totalPrice = 0;
            $items      = [];

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if (! $product || ! $product->is_active || $product->stock_quantity < $item['quantity']) {
                    return $this->responseService->error('منتج غير متوفر أو كمية غير كافية', 400);
                }

                $itemTotal = $product->current_price * $item['quantity'];
                $totalPrice += $itemTotal;

                $items[] = [
                    'product'     => $product,
                    'quantity'    => $item['quantity'],
                    'unit_price'  => $product->current_price,
                    'total_price' => $itemTotal,
                ];
            }

            // Apply size-based pricing
            $sizeMultiplier = [
                'small'       => 1.0,
                'medium'      => 1.2,
                'large'       => 1.5,
                'extra_large' => 2.0,
            ];

            $finalPrice = $totalPrice * $sizeMultiplier[$request->size];

            $data = [
                'items'           => $items,
                'size'            => $request->size,
                'subtotal'        => $totalPrice,
                'size_multiplier' => $sizeMultiplier[$request->size],
                'total_price'     => $finalPrice,
            ];

            return $this->responseService->item($data, 'حساب سعر البوكس المخصص');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->responseService->validationError($e->errors());
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get family boxes
     */
    public function familyBoxes(): JsonResponse
    {
        try {
            $boxes = Box::where('is_active', true)
                ->where('name_ar', 'like', '%عائلة%')
                ->orWhere('name_en', 'like', '%family%')
                ->orderBy('sort_order', 'asc')
                ->get();

            return $this->responseService->collection($boxes, 'بوكسات العائلة');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get organic boxes
     */
    public function organicBoxes(): JsonResponse
    {
        try {
            $boxes = Box::where('is_active', true)
                ->where('name_ar', 'like', '%عضوي%')
                ->orWhere('name_en', 'like', '%organic%')
                ->orderBy('sort_order', 'asc')
                ->get();

            return $this->responseService->collection($boxes, 'البوكسات العضوية');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }
}
