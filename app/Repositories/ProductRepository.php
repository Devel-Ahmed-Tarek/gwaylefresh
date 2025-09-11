<?php
namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function getAll(array $filters = []): LengthAwarePaginator;
    public function findById(int $id): ?Product;
    public function findBySlug(string $slug): ?Product;
    public function search(string $query, int $limit = 10): Collection;
    public function getFeatured(int $limit = 10): Collection;
    public function getOnSale(int $limit = 10): Collection;
    public function getByCategory(int $categoryId, array $filters = []): LengthAwarePaginator;
    public function getRelated(int $productId, int $limit = 4): Collection;
    public function create(array $data): Product;
    public function update(Product $product, array $data): bool;
    public function delete(Product $product): bool;

}

class ProductRepository implements ProductRepositoryInterface
{
    protected Product $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with('category')
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters);

        $perPage = $filters['per_page'] ?? 12;
        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Product
    {
        return $this->model->where('is_active', true)->find($id);
    }

    public function findBySlug(string $slug): ?Product
    {
        return $this->model->where('is_active', true)
            ->where('slug', $slug)
            ->first();
    }

    public function search(string $query, int $limit = 10): Collection
    {
        return $this->model->with('category')
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name_ar', 'like', "%{$query}%")
                    ->orWhere('name_en', 'like', "%{$query}%")
                    ->orWhere('description_ar', 'like', "%{$query}%");
            })
            ->orderBy('sort_order', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getFeatured(int $limit = 10): Collection
    {
        return $this->model->with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->where('stock_quantity', '>', 0)
            ->orderBy('sort_order', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getOnSale(int $limit = 10): Collection
    {
        return $this->model->with('category')
            ->where('is_active', true)
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->where('stock_quantity', '>', 0)
            ->orderBy('sort_order', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getByCategory(int $categoryId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc');

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters);

        $perPage = $filters['per_page'] ?? 12;
        return $query->paginate($perPage);
    }

    public function getRelated(int $productId, int $limit = 4): Collection
    {
        $product = $this->model->find($productId);

        if (! $product) {
            return collect();
        }

        return $this->model->where('category_id', $product->category_id)
            ->where('id', '!=', $productId)
            ->where('is_active', true)
            ->limit($limit)
            ->get();
    }

    private function applyFilters($query, array $filters): void
    {
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['organic']) && $filters['organic']) {
            $query->where('is_organic', true);
        }

        if (isset($filters['featured']) && $filters['featured']) {
            $query->where('is_featured', true);
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            });
        }
    }

    private function applySorting($query, array $filters): void
    {
        $sortBy    = $filters['sort_by'] ?? 'sort_order';
        $sortOrder = $filters['sort_order'] ?? 'asc';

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
    }

    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }

}