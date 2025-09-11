<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Models\BoxItem;
use App\Models\Product;
use App\Services\BoxItemService;
use Illuminate\Http\Request;

class BoxItemController extends Controller
{
    protected BoxItemService $boxItemService;

    public function __construct(BoxItemService $boxItemService)
    {
        $this->boxItemService = $boxItemService;
    }

    /**
     * Display a listing of box items
     */
    public function index(Request $request)
    {
        $filters  = $request->only(['box_id', 'product_id', 'is_required']);
        $boxItems = $this->boxItemService->getAllBoxItems($filters, 15);

        $boxes    = Box::where('is_active', true)->orderBy('name_ar')->get();
        $products = Product::where('is_active', true)->orderBy('name_ar')->get();

        return view('admin.box-items.index', compact('boxItems', 'boxes', 'products'));
    }

    /**
     * Show box items for a specific box
     */
    public function showBoxItems(Box $box)
    {
        $boxItems          = $this->boxItemService->getBoxItemsByBoxId($box->id);
        $availableProducts = $this->boxItemService->getAvailableProductsForBox($box->id);

        return view('admin.box-items.box-items', compact('box', 'boxItems', 'availableProducts'));
    }

    /**
     * Show the form for creating a new box item
     */
    public function create(Request $request)
    {
        $boxId             = $request->get('box_id');
        $box               = $boxId ? Box::find($boxId) : null;
        $boxes             = Box::where('is_active', true)->orderBy('name_ar')->get();
        $availableProducts = $boxId ? $this->boxItemService->getAvailableProductsForBox($boxId) : collect();

        return view('admin.box-items.create', compact('boxes', 'availableProducts', 'box'));
    }

    /**
     * Store a newly created box item
     */
    public function store(Request $request)
    {
        $rules = $this->boxItemService->validateBoxItemData($request->all());
        $request->validate($rules);

        try {
            $this->boxItemService->addProductToBox(
                $request->box_id,
                $request->product_id,
                $request->quantity,
                $request->boolean('is_required'),
                $request->weight,
                $request->weight_unit ?? 'kg',
                $request->base_weight,
                $request->weight_per_unit,
                $request->box_price,
                $request->box_sale_price
            );

            return redirect()->route('admin.box-items.index')
                ->with('success', 'تم إضافة المنتج للبوكس بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified box item
     */
    public function show(BoxItem $boxItem)
    {
        $boxItem = $this->boxItemService->getBoxItemById($boxItem->id);
        return view('admin.box-items.show', compact('boxItem'));
    }

    /**
     * Show the form for editing the box item
     */
    public function edit(BoxItem $boxItem)
    {
        $boxItem           = $this->boxItemService->getBoxItemById($boxItem->id);
        $boxes             = Box::where('is_active', true)->orderBy('name_ar')->get();
        $availableProducts = $this->boxItemService->getAvailableProductsForBox($boxItem->box_id);

        return view('admin.box-items.edit', compact('boxItem', 'boxes', 'availableProducts'));
    }

    /**
     * Update the specified box item
     */
    public function update(Request $request, BoxItem $boxItem)
    {
        $rules = $this->boxItemService->validateBoxItemData($request->all());
        $request->validate($rules);

        try {
            $this->boxItemService->updateBoxItem($boxItem, $request->all());

            return redirect()->route('admin.box-items.index')
                ->with('success', 'تم تحديث المنتج في البوكس بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified box item
     */
    public function destroy(BoxItem $boxItem)
    {
        try {
            $this->boxItemService->deleteBoxItem($boxItem);

            return redirect()->route('admin.box-items.index')
                ->with('success', 'تم حذف المنتج من البوكس بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Add product to box via AJAX
     */
    public function addProduct(Request $request)
    {
        $request->validate([
            'box_id'      => 'required|exists:boxes,id',
            'product_id'  => 'required|exists:products,id',
            'quantity'    => 'required|numeric|min:0.01',
            'is_required' => 'boolean',
        ]);

        try {
            $boxItem = $this->boxItemService->addProductToBox(
                $request->box_id,
                $request->product_id,
                $request->quantity,
                $request->boolean('is_required'),
                $request->weight,
                $request->weight_unit ?? 'kg',
                $request->base_weight,
                $request->weight_per_unit,
                $request->box_price,
                $request->box_sale_price
            );

            return response()->json([
                'success'  => true,
                'message'  => 'تم إضافة المنتج للبوكس بنجاح',
                'box_item' => $boxItem->load('product'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Remove product from box via AJAX
     */
    public function removeProduct(Request $request)
    {
        $request->validate([
            'box_id'     => 'required|exists:boxes,id',
            'product_id' => 'required|exists:products,id',
        ]);

        try {
            $this->boxItemService->removeProductFromBox($request->box_id, $request->product_id);

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج من البوكس بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Update sort order via AJAX
     */
    public function updateSortOrder(Request $request)
    {
        $request->validate([
            'item_ids'   => 'required|array',
            'item_ids.*' => 'integer|exists:box_items,id',
        ]);

        try {
            $this->boxItemService->updateSortOrder($request->item_ids);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث ترتيب المنتجات بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get available products for box via AJAX
     */
    public function getAvailableProducts(Request $request)
    {
        $request->validate([
            'box_id' => 'required|exists:boxes,id',
        ]);

        $products = $this->boxItemService->getAvailableProductsForBox($request->box_id);

        return response()->json([
            'success'  => true,
            'products' => $products,
        ]);
    }
}
