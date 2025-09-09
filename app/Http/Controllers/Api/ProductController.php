<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $productService;
    protected ResponseService $responseService;

    public function __construct(ProductService $productService, ResponseService $responseService)
    {
        $this->productService  = $productService;
        $this->responseService = $responseService;
    }
    /**
     * Get all products with filtering and pagination
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only([
                'category_id', 'organic', 'featured', 'min_price',
                'max_price', 'search', 'sort_by', 'sort_order', 'per_page',
            ]);

            $products = $this->productService->getAllProducts($filters);

            return $this->responseService->paginated($products);
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get single product details
     */
    public function show(int $id): JsonResponse
    {
        try {
            $productData = $this->productService->getProductWithRelated($id);

            if (! $productData) {
                return $this->responseService->notFound('المنتج غير موجود');
            }

            return $this->responseService->item($productData);
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Search products
     */
    public function search(Request $request, string $query): JsonResponse
    {
        try {
            $products = $this->productService->searchProducts($query, 10);

            return $this->responseService->collection($products, 'تم البحث بنجاح');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get featured products
     */
    public function featured(): JsonResponse
    {
        try {
            $products = $this->productService->getFeaturedProducts(10);

            return $this->responseService->collection($products, 'المنتجات المميزة');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }

    /**
     * Get products on sale
     */
    public function onSale(): JsonResponse
    {
        try {
            $products = $this->productService->getProductsOnSale(10);

            return $this->responseService->collection($products, 'المنتجات في العروض');
        } catch (\Exception $e) {
            return $this->responseService->serverError($e->getMessage());
        }
    }
}