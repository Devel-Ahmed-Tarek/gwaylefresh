<?php
namespace App\Repositories;

use App\Models\BoxItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BoxItemRepository
{
    protected BoxItem $model;

    public function __construct(BoxItem $model)
    {
        $this->model = $model;
    }

    /**
     * Get the model instance
     */
    public function getModel(): BoxItem
    {
        return $this->model;
    }

    /**
     * Get all box items with pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['box', 'product']);

        // Apply filters
        if (isset($filters['box_id']) && $filters['box_id']) {
            $query->where('box_id', $filters['box_id']);
        }

        if (isset($filters['product_id']) && $filters['product_id']) {
            $query->where('product_id', $filters['product_id']);
        }

        if (isset($filters['is_required']) && $filters['is_required'] !== '') {
            $query->where('is_required', $filters['is_required']);
        }

        return $query->orderBy('sort_order', 'asc')->paginate($perPage);
    }

    /**
     * Get box items by box ID
     */
    public function getByBoxId(int $boxId): Collection
    {
        return $this->model->where('box_id', $boxId)
            ->with('product')
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    /**
     * Get required box items by box ID
     */
    public function getRequiredByBoxId(int $boxId): Collection
    {
        return $this->model->where('box_id', $boxId)
            ->where('is_required', true)
            ->with('product')
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    /**
     * Get optional box items by box ID
     */
    public function getOptionalByBoxId(int $boxId): Collection
    {
        return $this->model->where('box_id', $boxId)
            ->where('is_required', false)
            ->with('product')
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    /**
     * Find box item by ID
     */
    public function findById(int $id): ?BoxItem
    {
        return $this->model->with(['box', 'product'])->find($id);
    }

    /**
     * Create new box item
     */
    public function create(array $data): BoxItem
    {
        return $this->model->create($data);
    }

    /**
     * Update box item
     */
    public function update(BoxItem $boxItem, array $data): bool
    {
        return $boxItem->update($data);
    }

    /**
     * Delete box item
     */
    public function delete(BoxItem $boxItem): bool
    {
        return $boxItem->delete();
    }

    /**
     * Delete all box items for a box
     */
    public function deleteByBoxId(int $boxId): int
    {
        return $this->model->where('box_id', $boxId)->delete();
    }

    /**
     * Get box items statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_items'    => $this->model->count(),
            'required_items' => $this->model->where('is_required', true)->count(),
            'optional_items' => $this->model->where('is_required', false)->count(),
            'items_by_box'   => $this->model->selectRaw('box_id, COUNT(*) as count')
                ->groupBy('box_id')
                ->pluck('count', 'box_id')
                ->toArray(),
        ];
    }

    /**
     * Check if product exists in box
     */
    public function productExistsInBox(int $boxId, int $productId): bool
    {
        return $this->model->where('box_id', $boxId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Get next sort order for box
     */
    public function getNextSortOrder(int $boxId): int
    {
        $maxOrder = $this->model->where('box_id', $boxId)->max('sort_order') ?? 0;
        return $maxOrder + 1;
    }

    /**
     * Update sort order for box items
     */
    public function updateSortOrder(array $itemIds): bool
    {
        foreach ($itemIds as $index => $itemId) {
            $this->model->where('id', $itemId)->update(['sort_order' => $index + 1]);
        }
        return true;
    }
}
