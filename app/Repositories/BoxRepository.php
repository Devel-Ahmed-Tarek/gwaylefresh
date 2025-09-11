<?php
namespace App\Repositories;

use App\Models\Box;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BoxRepository
{
    protected Box $model;

    public function __construct(Box $model)
    {
        $this->model = $model;
    }

    /**
     * Get the model instance
     */
    public function getModel(): Box
    {
        return $this->model;
    }

    /**
     * Get all boxes with pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        // Apply filters
        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $query->where('is_featured', $filters['is_featured']);
        }

        return $query->with('availableSizes')->orderBy('sort_order', 'asc')->paginate($perPage);
    }

    /**
     * Get active boxes
     */
    public function getActive(): Collection
    {
        return $this->model->active()->orderBy('sort_order', 'asc')->get();
    }

    /**
     * Get featured boxes
     */
    public function getFeatured(): Collection
    {
        return $this->model->featured()->orderBy('sort_order', 'asc')->get();
    }

    /**
     * Find box by ID
     */
    public function findById(int $id): ?Box
    {
        return $this->model->find($id);
    }

    /**
     * Find box by slug
     */
    public function findBySlug(string $slug): ?Box
    {
        return $this->model->where('slug', $slug)->first();
    }

    /**
     * Create new box
     */
    public function create(array $data): Box
    {
        return $this->model->create($data);
    }

    /**
     * Update box
     */
    public function update(Box $box, array $data): bool
    {
        return $box->update($data);
    }

    /**
     * Delete box
     */
    public function delete(Box $box): bool
    {
        return $box->delete();
    }

    /**
     * Get boxes with items
     */
    public function getWithItems(int $id): ?Box
    {
        return $this->model->with(['boxItems.product', 'boxSizes'])->find($id);
    }

    /**
     * Get boxes statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_boxes'      => $this->model->count(),
            'active_boxes'     => $this->model->active()->count(),
            'featured_boxes'   => $this->model->featured()->count(),
            'boxes_with_sizes' => $this->model->whereHas('boxSizes')->count(),
        ];
    }

    /**
     * Search boxes
     */
    public function search(string $term, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->where(function ($query) use ($term) {
            $query->where('name_ar', 'like', "%{$term}%")
                ->orWhere('name_en', 'like', "%{$term}%")
                ->orWhere('description_ar', 'like', "%{$term}%")
                ->orWhere('description_en', 'like', "%{$term}%");
        })->orderBy('sort_order', 'asc')->paginate($perPage);
    }
}
