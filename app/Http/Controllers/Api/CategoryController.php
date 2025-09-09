<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected ResponseService $responseService;

    public function __construct(ResponseService $responseService)
    {
        $this->responseService = $responseService;
    }

    /**
     * Get all categories
     */
    public function index(): JsonResponse
    {
        try {
            $categories = Category::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get();

            return $this->responseService->collection($categories, 'الفئات');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get single category
     */
    public function show(Category $category): JsonResponse
    {
        try {
            if (! $category->is_active) {
                return $this->responseService->notFound('الفئة غير موجودة');
            }

            $category->load('products');

            return $this->responseService->item($category, 'تفاصيل الفئة');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get products by category
     */
    public function products(Request $request, Category $category): JsonResponse
    {
        try {
            if (! $category->is_active) {
                return $this->responseService->notFound('الفئة غير موجودة');
            }

            $query = $category->products()->where('is_active', true);

            // Apply filters
            if ($request->has('organic') && $request->organic) {
                $query->where('is_organic', true);
            }

            if ($request->has('featured') && $request->featured) {
                $query->where('is_featured', true);
            }

            if ($request->has('min_price')) {
                $query->where('price', '>=', $request->min_price);
            }

            if ($request->has('max_price')) {
                $query->where('price', '<=', $request->max_price);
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
                case 'rating':
                    $query->orderBy('rating', 'desc');
                    break;
                default:
                    $query->orderBy('sort_order', 'asc');
            }

            $perPage  = $request->get('per_page', 12);
            $products = $query->paginate($perPage);

            return $this->responseService->paginated($products, null, 'منتجات الفئة');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }
}
