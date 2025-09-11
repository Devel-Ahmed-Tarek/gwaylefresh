<?php
namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Get all products with filtering and pagination
     */
    public function getAllProducts(array $filters = []): LengthAwarePaginator
    {
        return $this->productRepository->getAll($filters);
    }

    /**
     * Get single product by ID
     */
    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Get single product by slug
     */
    public function getProductBySlug(string $slug): ?Product
    {
        return $this->productRepository->findBySlug($slug);
    }

    /**
     * Search products
     */
    public function searchProducts(string $query, int $limit = 10): Collection
    {
        return $this->productRepository->search($query, $limit);
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(int $limit = 10): Collection
    {
        return $this->productRepository->getFeatured($limit);
    }

    /**
     * Get products on sale
     */
    public function getProductsOnSale(int $limit = 10): Collection
    {
        return $this->productRepository->getOnSale($limit);
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId, array $filters = []): LengthAwarePaginator
    {
        return $this->productRepository->getByCategory($categoryId, $filters);
    }

    /**
     * Get related products
     */
    public function getRelatedProducts(int $productId, int $limit = 4): Collection
    {
        return $this->productRepository->getRelated($productId, $limit);
    }

    /**
     * Get product with related products
     */
    public function getProductWithRelated(int $id): ?array
    {
        $product = $this->getProductById($id);

        if (! $product) {
            return null;
        }

        $product->load('category');
        $relatedProducts = $this->getRelatedProducts($id);

        return [
            'product'          => $product,
            'related_products' => $relatedProducts,
        ];
    }

    /**
     * Check if product is available
     */
    public function isProductAvailable(int $id, int $quantity = 1): bool
    {
        $product = $this->getProductById($id);

        if (! $product) {
            return false;
        }

        return $product->stock_quantity >= $quantity;
    }

    /**
     * Get product price (current price with sale consideration)
     */
    public function getProductPrice(int $id): ?float
    {
        $product = $this->getProductById($id);

        if (! $product) {
            return null;
        }

        return $product->current_price;
    }
    public function createProduct(array $data): Product
    {
        return $this->productRepository->create($data);
    }

    public function updateProduct(Product $product, array $data): bool
    {
        return $this->productRepository->update($product, $data);
    }

    public function deleteProduct(Product $product): bool
    {
        return $this->productRepository->delete($product);
    }

}