<?php
namespace App\Services;

use App\Models\BoxItem;
use App\Models\BoxSize;
use App\Models\Product;
use App\Repositories\BoxItemRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BoxItemService
{
    protected BoxItemRepository $boxItemRepository;

    public function __construct(BoxItemRepository $boxItemRepository)
    {
        $this->boxItemRepository = $boxItemRepository;
    }

    /**
     * Get all box items with filters
     */
    public function getAllBoxItems(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->boxItemRepository->getAll($filters, $perPage);
    }

    /**
     * Get box items by box ID
     */
    public function getBoxItemsByBoxId(int $boxId): Collection
    {
        return $this->boxItemRepository->getByBoxId($boxId);
    }

    /**
     * Get required box items by box ID
     */
    public function getRequiredBoxItemsByBoxId(int $boxId): Collection
    {
        return $this->boxItemRepository->getRequiredByBoxId($boxId);
    }

    /**
     * Get optional box items by box ID
     */
    public function getOptionalBoxItemsByBoxId(int $boxId): Collection
    {
        return $this->boxItemRepository->getOptionalByBoxId($boxId);
    }

    /**
     * Get box item by ID
     */
    public function getBoxItemById(int $id): ?BoxItem
    {
        return $this->boxItemRepository->findById($id);
    }

    /**
     * Add product to box
     */
    public function addProductToBox(int $boxId, int $productId, float $quantity = 1, bool $isRequired = true, ?float $weight = null, string $weightUnit = 'kg', ?float $baseWeight = null, ?float $weightPerUnit = null, ?float $boxPrice = null, ?float $boxSalePrice = null): BoxItem
    {
        // Check if product already exists in box
        if ($this->boxItemRepository->productExistsInBox($boxId, $productId)) {
            throw new \Exception('المنتج موجود بالفعل في هذا البوكس');
        }

        // Check if product is active
        $product = Product::find($productId);
        if (! $product || ! $product->is_active) {
            throw new \Exception('المنتج غير متاح أو غير نشط');
        }

        return DB::transaction(function () use ($boxId, $productId, $quantity, $isRequired, $weight, $weightUnit, $baseWeight, $weightPerUnit, $boxPrice, $boxSalePrice) {
            return $this->boxItemRepository->create([
                'box_id'          => $boxId,
                'product_id'      => $productId,
                'quantity'        => $quantity,
                'base_weight'     => $baseWeight ?? 0,
                'weight_per_unit' => $weightPerUnit,
                'weight'          => $weight,
                'weight_unit'     => $weightUnit,
                'box_price'       => $boxPrice,
                'box_sale_price'  => $boxSalePrice,
                'is_required'     => $isRequired,
                'sort_order'      => $this->boxItemRepository->getNextSortOrder($boxId),
            ]);
        });
    }

    /**
     * Update box item
     */
    public function updateBoxItem(BoxItem $boxItem, array $data): bool
    {
        return DB::transaction(function () use ($boxItem, $data) {
            // If changing product, check if new product already exists in box
            if (isset($data['product_id']) && $data['product_id'] != $boxItem->product_id) {
                if ($this->boxItemRepository->productExistsInBox($boxItem->box_id, $data['product_id'])) {
                    throw new \Exception('المنتج موجود بالفعل في هذا البوكس');
                }
            }

            return $this->boxItemRepository->update($boxItem, $data);
        });
    }

    /**
     * Remove product from box
     */
    public function removeProductFromBox(int $boxId, int $productId): bool
    {
        return DB::transaction(function () use ($boxId, $productId) {
            $boxItem = $this->boxItemRepository->getModel()
                ->where('box_id', $boxId)
                ->where('product_id', $productId)
                ->first();

            if (! $boxItem) {
                throw new \Exception('المنتج غير موجود في هذا البوكس');
            }

            return $this->boxItemRepository->delete($boxItem);
        });
    }

    /**
     * Delete box item
     */
    public function deleteBoxItem(BoxItem $boxItem): bool
    {
        return $this->boxItemRepository->delete($boxItem);
    }

    /**
     * Delete all box items for a box
     */
    public function deleteAllBoxItems(int $boxId): int
    {
        return $this->boxItemRepository->deleteByBoxId($boxId);
    }

    /**
     * Update sort order for box items
     */
    public function updateSortOrder(array $itemIds): bool
    {
        return $this->boxItemRepository->updateSortOrder($itemIds);
    }

    /**
     * Get box items statistics
     */
    public function getBoxItemsStatistics(): array
    {
        return $this->boxItemRepository->getStatistics();
    }

    /**
     * Calculate box total value
     */
    public function calculateBoxValue(int $boxId): float
    {
        $boxItems = $this->getBoxItemsByBoxId($boxId);
        $total    = 0;

        foreach ($boxItems as $item) {
            if ($item->product && $item->product->is_active) {
                $price = $item->product->sale_price ?? $item->product->price;
                $total += $price * $item->quantity;
            }
        }

        return $total;
    }

    /**
     * Get available products for box (not already in box)
     */
    public function getAvailableProductsForBox(int $boxId): Collection
    {
        $existingProductIds = $this->boxItemRepository->getModel()
            ->where('box_id', $boxId)
            ->pluck('product_id')
            ->toArray();

        return Product::where('is_active', true)
            ->whereNotIn('id', $existingProductIds)
            ->orderBy('name_ar')
            ->get();
    }

    /**
     * Calculate total price for box items
     */
    public function calculateBoxItemsTotalPrice(int $boxId): float
    {
        $boxItems   = $this->boxItemRepository->getByBoxId($boxId);
        $totalPrice = 0;

        foreach ($boxItems as $item) {
            $totalPrice += $item->total_box_price;
        }

        return round($totalPrice, 2);
    }

    /**
     * Calculate total price for box items by size
     */
    public function calculateBoxItemsTotalPriceBySize(int $boxId, string $sizeCode): float
    {
        $boxSize = BoxSize::where('box_id', $boxId)
            ->where('size_code', $sizeCode)
            ->first();

        if (! $boxSize) {
            return 0;
        }

        $boxItems   = $this->boxItemRepository->getByBoxId($boxId);
        $totalPrice = 0;

        foreach ($boxItems as $item) {
            // Use box price if available, otherwise use product price
            $itemPrice = $item->current_box_price;
            $totalPrice += $itemPrice * $item->quantity;
        }

        return round($totalPrice, 2);
    }

    /**
     * Validate box item data
     */
    public function validateBoxItemData(array $data): array
    {
        $rules = [
            'box_id'      => 'required|exists:boxes,id',
            'product_id'  => 'required|exists:products,id',
            'quantity'    => 'required|numeric|min:0.01',
            'is_required' => 'boolean',
            'sort_order'  => 'integer|min:0',
        ];

        return $rules;
    }

    /**
     * Bulk add products to box
     */
    public function bulkAddProductsToBox(int $boxId, array $products): array
    {
        $results = [];

        return DB::transaction(function () use ($boxId, $products, &$results) {
            foreach ($products as $productData) {
                try {
                    $boxItem = $this->addProductToBox(
                        $boxId,
                        $productData['product_id'],
                        $productData['quantity'] ?? 1,
                        $productData['is_required'] ?? true
                    );
                    $results[] = [
                        'success'     => true,
                        'product_id'  => $productData['product_id'],
                        'box_item_id' => $boxItem->id,
                    ];
                } catch (\Exception $e) {
                    $results[] = [
                        'success'    => false,
                        'product_id' => $productData['product_id'],
                        'error'      => $e->getMessage(),
                    ];
                }
            }
            return $results;
        });
    }
}
