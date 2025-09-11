<?php
namespace App\Services;

use App\Models\BoxSize;
use App\Repositories\BoxSizeRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BoxSizeService
{
    protected BoxSizeRepository $boxSizeRepository;

    public function __construct(BoxSizeRepository $boxSizeRepository)
    {
        $this->boxSizeRepository = $boxSizeRepository;
    }

    /**
     * Get all box sizes with filters
     */
    public function getAllBoxSizes(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->boxSizeRepository->getAll($filters, $perPage);
    }

    /**
     * Get box sizes by box ID
     */
    public function getBoxSizesByBoxId(int $boxId): Collection
    {
        return $this->boxSizeRepository->getByBoxId($boxId);
    }

    /**
     * Get active box sizes by box ID
     */
    public function getActiveBoxSizesByBoxId(int $boxId): Collection
    {
        return $this->boxSizeRepository->getActiveByBoxId($boxId);
    }

    /**
     * Get box size by ID
     */
    public function getBoxSizeById(int $id): ?BoxSize
    {
        return $this->boxSizeRepository->findById($id);
    }

    /**
     * Get box size by box ID and size code
     */
    public function getBoxSizeByBoxIdAndSizeCode(int $boxId, string $sizeCode): ?BoxSize
    {
        return $this->boxSizeRepository->findByBoxIdAndSizeCode($boxId, $sizeCode);
    }

    /**
     * Add size to box
     */
    public function addSizeToBox(int $boxId, string $sizeCode, float $price, ?float $salePrice = null, array $additionalData = []): BoxSize
    {
        // Check if size code already exists in box
        if ($this->boxSizeRepository->sizeCodeExistsInBox($boxId, $sizeCode)) {
            throw new \Exception('هذا الحجم موجود بالفعل في البوكس');
        }

        return DB::transaction(function () use ($boxId, $sizeCode, $price, $salePrice, $additionalData) {
            $sizeNameAr = $this->boxSizeRepository->getSizeNameAr($sizeCode);

            // Default weight multipliers for each size
            $weightMultipliers = [
                'small'       => 0.5,
                'medium'      => 1.0,
                'large'       => 1.5,
                'extra_large' => 2.0,
            ];

            return $this->boxSizeRepository->create(array_merge([
                'box_id'            => $boxId,
                'size_name'         => $sizeNameAr,
                'size_code'         => $sizeCode,
                'price'             => $price,
                'sale_price'        => $salePrice,
                'weight_multiplier' => $weightMultipliers[$sizeCode] ?? 1.0,
                'total_weight'      => null, // سيتم حسابه تلقائياً
                'weight_unit'       => 'kg',
                'sort_order'        => $this->boxSizeRepository->getNextSortOrder($boxId),
            ], $additionalData));
        });
    }

    /**
     * Update box size
     */
    public function updateBoxSize(BoxSize $boxSize, array $data): bool
    {
        return DB::transaction(function () use ($boxSize, $data) {
            // If changing size code, check if new code already exists in box
            if (isset($data['size_code']) && $data['size_code'] != $boxSize->size_code) {
                if ($this->boxSizeRepository->sizeCodeExistsInBox($boxSize->box_id, $data['size_code'], $boxSize->id)) {
                    throw new \Exception('هذا الحجم موجود بالفعل في البوكس');
                }
            }

            return $this->boxSizeRepository->update($boxSize, $data);
        });
    }

    /**
     * Remove size from box
     */
    public function removeSizeFromBox(int $boxId, string $sizeCode): bool
    {
        return DB::transaction(function () use ($boxId, $sizeCode) {
            $boxSize = $this->boxSizeRepository->findByBoxIdAndSizeCode($boxId, $sizeCode);

            if (! $boxSize) {
                throw new \Exception('هذا الحجم غير موجود في البوكس');
            }

            return $this->boxSizeRepository->delete($boxSize);
        });
    }

    /**
     * Delete box size
     */
    public function deleteBoxSize(BoxSize $boxSize): bool
    {
        return $this->boxSizeRepository->delete($boxSize);
    }

    /**
     * Delete all box sizes for a box
     */
    public function deleteAllBoxSizes(int $boxId): int
    {
        return $this->boxSizeRepository->deleteByBoxId($boxId);
    }

    /**
     * Update sort order for box sizes
     */
    public function updateSortOrder(array $sizeIds): bool
    {
        return $this->boxSizeRepository->updateSortOrder($sizeIds);
    }

    /**
     * Get box sizes statistics
     */
    public function getBoxSizesStatistics(): array
    {
        return $this->boxSizeRepository->getStatistics();
    }

    /**
     * Get available size codes for a box
     */
    public function getAvailableSizeCodes(int $boxId): array
    {
        return $this->boxSizeRepository->getAvailableSizeCodes($boxId);
    }

    /**
     * Validate box size data
     */
    public function validateBoxSizeData(array $data): array
    {
        $rules = [
            'box_id'         => 'required|exists:boxes,id',
            'size_code'      => 'required|string|max:50',
            'size_name'      => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'sort_order'     => 'integer|min:0',
            'is_active'      => 'boolean',
            'is_featured'    => 'boolean',
        ];

        return $rules;
    }

    /**
     * Bulk add sizes to box
     */
    public function bulkAddSizesToBox(int $boxId, array $sizes): array
    {
        $results = [];

        return DB::transaction(function () use ($boxId, $sizes, &$results) {
            foreach ($sizes as $sizeData) {
                try {
                    $boxSize = $this->addSizeToBox(
                        $boxId,
                        $sizeData['size_code'],
                        $sizeData['price'],
                        $sizeData['sale_price'] ?? null,
                        $sizeData
                    );
                    $results[] = [
                        'success'     => true,
                        'size_code'   => $sizeData['size_code'],
                        'box_size_id' => $boxSize->id,
                    ];
                } catch (\Exception $e) {
                    $results[] = [
                        'success'   => false,
                        'size_code' => $sizeData['size_code'],
                        'error'     => $e->getMessage(),
                    ];
                }
            }
            return $results;
        });
    }

    /**
     * Calculate total weight for a box size
     */
    public function calculateBoxSizeWeight(int $boxId, string $sizeCode): float
    {
        $boxSize = $this->getBoxSizeByBoxIdAndSizeCode($boxId, $sizeCode);
        if (! $boxSize) {
            return 0;
        }

        // Get box items and calculate total weight using new system
        $boxItems    = $boxSize->box->boxItems;
        $totalWeight = 0;

        foreach ($boxItems as $item) {
            // Use new weight calculation method
            $itemWeight = $item->getCalculatedWeightForSize($boxSize->weight_multiplier);
            $totalWeight += $itemWeight;
        }

        return round($totalWeight, 2);
    }

    /**
     * Get size display information
     */
    public function getSizeDisplayInfo(BoxSize $boxSize): array
    {
        return [
            'id'                  => $boxSize->id,
            'size_name'           => $boxSize->size_name,
            'size_code'           => $boxSize->size_code,
            'price'               => $boxSize->price,
            'sale_price'          => $boxSize->sale_price,
            'current_price'       => $boxSize->current_price,
            'formatted_price'     => $boxSize->formatted_price,
            'is_on_sale'          => $boxSize->is_on_sale,
            'discount_percentage' => $boxSize->discount_percentage,
            'weight_multiplier'   => $boxSize->weight_multiplier,
            'total_weight'        => $boxSize->total_weight,
            'weight_unit'         => $boxSize->weight_unit,
            'weight_display'      => $boxSize->weight_display,
            'calculated_weight'   => $this->calculateBoxSizeWeight($boxSize->box_id, $boxSize->size_code),
            'is_active'           => $boxSize->is_active,
            'is_featured'         => $boxSize->is_featured,
        ];
    }
}
