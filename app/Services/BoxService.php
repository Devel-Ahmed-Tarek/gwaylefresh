<?php
namespace App\Services;

use App\Models\Box;
use App\Models\BoxItem;
use App\Models\Product;
use App\Repositories\BoxRepository;
use App\Services\FileService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class BoxService
{
    protected BoxRepository $boxRepository;
    protected FileService $fileService;

    public function __construct(BoxRepository $boxRepository, FileService $fileService)
    {
        $this->boxRepository = $boxRepository;
        $this->fileService   = $fileService;
    }

    /**
     * Get all boxes with filters
     */
    public function getAllBoxes(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->boxRepository->getAll($filters, $perPage);
    }

    /**
     * Get active boxes
     */
    public function getActiveBoxes(): Collection
    {
        return $this->boxRepository->getActive();
    }

    /**
     * Get featured boxes
     */
    public function getFeaturedBoxes(): Collection
    {
        return $this->boxRepository->getFeatured();
    }

    /**
     * Get boxes by size
     */
    public function getBoxesBySize(string $size): Collection
    {
        return $this->boxRepository->getBySize($size);
    }

    /**
     * Get box by ID
     */
    public function getBoxById(int $id): ?Box
    {
        return $this->boxRepository->findById($id);
    }

    /**
     * Get box with items
     */
    public function getBoxWithItems(int $id): ?Box
    {
        return $this->boxRepository->getWithItems($id);
    }

    /**
     * Create new box
     */
    public function createBox(array $data): Box
    {
        return DB::transaction(function () use ($data) {
            // Handle image upload
            if (isset($data['image']) && $data['image']) {
                $data['image'] = $this->fileService->uploadBoxImage($data['image']);
            }

            // Handle gallery upload
            if (isset($data['gallery']) && $data['gallery']) {
                $data['gallery'] = $this->fileService->uploadBoxGallery($data['gallery']);
            }

            // Set default sort order if not provided
            if (! isset($data['sort_order'])) {
                $data['sort_order'] = $this->getNextSortOrder();
            }

            return $this->boxRepository->create($data);
        });
    }

    /**
     * Update box
     */
    public function updateBox(Box $box, array $data): bool
    {
        return DB::transaction(function () use ($box, $data) {
            // Handle image upload
            if (isset($data['image']) && $data['image']) {
                // Delete old image
                if ($box->image) {
                    $this->fileService->deleteFile($box->image);
                }
                $data['image'] = $this->fileService->uploadBoxImage($data['image']);
            }

            // Handle gallery upload
            if (isset($data['gallery']) && $data['gallery']) {
                // Delete old gallery
                if ($box->gallery) {
                    $this->fileService->deleteMultipleFiles($box->gallery);
                }
                $data['gallery'] = $this->fileService->uploadBoxGallery($data['gallery']);
            }

            return $this->boxRepository->update($box, $data);
        });
    }

    /**
     * Delete box
     */
    public function deleteBox(Box $box): bool
    {
        return DB::transaction(function () use ($box) {
            // Delete images
            if ($box->image) {
                $this->fileService->deleteFile($box->image);
            }
            if ($box->gallery) {
                $this->fileService->deleteMultipleFiles($box->gallery);
            }

            // Delete box items
            $box->boxItems()->delete();

            return $this->boxRepository->delete($box);
        });
    }

    /**
     * Add product to box
     */
    public function addProductToBox(Box $box, int $productId, float $quantity = 1, bool $isRequired = true): BoxItem
    {
        return BoxItem::create([
            'box_id'      => $box->id,
            'product_id'  => $productId,
            'quantity'    => $quantity,
            'is_required' => $isRequired,
            'sort_order'  => $this->getNextBoxItemSortOrder($box->id),
        ]);
    }

    /**
     * Remove product from box
     */
    public function removeProductFromBox(Box $box, int $productId): bool
    {
        return $box->boxItems()->where('product_id', $productId)->delete() > 0;
    }

    /**
     * Update box item
     */
    public function updateBoxItem(BoxItem $boxItem, array $data): bool
    {
        return $boxItem->update($data);
    }

    /**
     * Get box statistics
     */
    public function getBoxStatistics(): array
    {
        return $this->boxRepository->getStatistics();
    }

    /**
     * Search boxes
     */
    public function searchBoxes(string $term, int $perPage = 15): LengthAwarePaginator
    {
        return $this->boxRepository->search($term, $perPage);
    }

    /**
     * Calculate box total value
     */
    public function calculateBoxValue(Box $box): float
    {
        $total = 0;

        foreach ($box->boxItems as $item) {
            $product = $item->product;
            if ($product && $product->is_active) {
                $price = $product->sale_price ?? $product->price;
                $total += $price * $item->quantity;
            }
        }

        return $total;
    }

    /**
     * Get next sort order
     */
    private function getNextSortOrder(): int
    {
        $maxOrder = Box::max('sort_order') ?? 0;
        return $maxOrder + 1;
    }

    /**
     * Get next box item sort order
     */
    private function getNextBoxItemSortOrder(int $boxId): int
    {
        $maxOrder = BoxItem::where('box_id', $boxId)->max('sort_order') ?? 0;
        return $maxOrder + 1;
    }

    /**
     * Validate box data
     */
    public function validateBoxData(array $data): array
    {
        $rules = [
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery'        => 'nullable|array',
            'gallery.*'      => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'      => 'boolean',
            'is_featured'    => 'boolean',
            'sort_order'     => 'integer|min:0',
            'default_items'  => 'nullable|array',
        ];

        return $rules;
    }
}
