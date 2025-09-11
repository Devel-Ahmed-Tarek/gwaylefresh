<?php
namespace App\Repositories;

use App\Models\BoxSize;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BoxSizeRepository
{
    protected BoxSize $model;

    public function __construct(BoxSize $model)
    {
        $this->model = $model;
    }

    /**
     * Get the model instance
     */
    public function getModel(): BoxSize
    {
        return $this->model;
    }

    /**
     * Get all box sizes with pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['box']);

        // Apply filters
        if (isset($filters['box_id']) && $filters['box_id']) {
            $query->where('box_id', $filters['box_id']);
        }

        if (isset($filters['size_code']) && $filters['size_code']) {
            $query->where('size_code', $filters['size_code']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_featured']) && $filters['is_featured']) {
            $query->featured();
        }

        return $query->orderBy('sort_order', 'asc')->paginate($perPage);
    }

    /**
     * Get box sizes by box ID
     */
    public function getByBoxId(int $boxId): Collection
    {
        return $this->model->where('box_id', $boxId)
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    /**
     * Get active box sizes by box ID
     */
    public function getActiveByBoxId(int $boxId): Collection
    {
        return $this->model->where('box_id', $boxId)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
    }

    /**
     * Find box size by ID
     */
    public function findById(int $id): ?BoxSize
    {
        return $this->model->with(['box'])->find($id);
    }

    /**
     * Find box size by box ID and size code
     */
    public function findByBoxIdAndSizeCode(int $boxId, string $sizeCode): ?BoxSize
    {
        return $this->model->where('box_id', $boxId)
            ->where('size_code', $sizeCode)
            ->first();
    }

    /**
     * Create new box size
     */
    public function create(array $data): BoxSize
    {
        return $this->model->create($data);
    }

    /**
     * Update box size
     */
    public function update(BoxSize $boxSize, array $data): bool
    {
        return $boxSize->update($data);
    }

    /**
     * Delete box size
     */
    public function delete(BoxSize $boxSize): bool
    {
        return $boxSize->delete();
    }

    /**
     * Delete all box sizes for a box
     */
    public function deleteByBoxId(int $boxId): int
    {
        return $this->model->where('box_id', $boxId)->delete();
    }

    /**
     * Get box sizes statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_sizes'    => $this->model->count(),
            'active_sizes'   => $this->model->where('is_active', true)->count(),
            'featured_sizes' => $this->model->where('is_featured', true)->count(),
            'sizes_by_box'   => $this->model->selectRaw('box_id, COUNT(*) as count')
                ->groupBy('box_id')
                ->pluck('count', 'box_id')
                ->toArray(),
        ];
    }

    /**
     * Check if size code exists in box
     */
    public function sizeCodeExistsInBox(int $boxId, string $sizeCode, ?int $excludeId = null): bool
    {
        $query = $this->model->where('box_id', $boxId)
            ->where('size_code', $sizeCode);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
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
     * Update sort order for box sizes
     */
    public function updateSortOrder(array $sizeIds): bool
    {
        foreach ($sizeIds as $index => $sizeId) {
            $this->model->where('id', $sizeId)->update(['sort_order' => $index + 1]);
        }
        return true;
    }

    /**
     * Get available size codes for a box
     */
    public function getAvailableSizeCodes(int $boxId): array
    {
        $existingCodes = $this->model->where('box_id', $boxId)
            ->pluck('size_code')
            ->toArray();

        $allCodes = ['small', 'medium', 'large', 'extra_large'];

        return array_diff($allCodes, $existingCodes);
    }

    /**
     * Get size name in Arabic
     */
    public function getSizeNameAr(string $sizeCode): string
    {
        $sizeNames = [
            'small'       => 'صغير',
            'medium'      => 'متوسط',
            'large'       => 'كبير',
            'extra_large' => 'كبير جداً',
        ];

        return $sizeNames[$sizeCode] ?? $sizeCode;
    }
}
