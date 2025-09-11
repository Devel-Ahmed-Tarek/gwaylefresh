<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Models\BoxSize;
use App\Services\BoxSizeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BoxSizeController extends Controller
{
    protected BoxSizeService $boxSizeService;

    public function __construct(BoxSizeService $boxSizeService)
    {
        $this->boxSizeService = $boxSizeService;
    }

    /**
     * Display a listing of box sizes
     */
    public function index(Request $request): View
    {
        $filters  = $request->only(['box_id', 'size_code', 'is_active']);
        $boxSizes = $this->boxSizeService->getAllBoxSizes($filters);
        $boxes    = Box::active()->orderBy('name_ar')->get();

        return view('admin.box-sizes.index', compact('boxSizes', 'boxes'));
    }

    /**
     * Show the form for creating a new box size
     */
    public function create(): View
    {
        $boxes = Box::active()->orderBy('name_ar')->get();
        return view('admin.box-sizes.create', compact('boxes'));
    }

    /**
     * Store a newly created box size
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'box_id'            => 'required|exists:boxes,id',
            'size_code'         => 'required|in:small,medium,large,extra_large',
            'size_name'         => 'required|string|max:255',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'weight_multiplier' => 'required|numeric|min:0.1',
            'total_weight'      => 'nullable|numeric|min:0',
            'weight_unit'       => 'required|in:kg,g,lb',
            'description_ar'    => 'nullable|string',
            'description_en'    => 'nullable|string',
            'sort_order'        => 'integer|min:1',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
        ]);

        try {
            $boxSize = $this->boxSizeService->addSizeToBox(
                $request->box_id,
                $request->size_code,
                $request->price,
                $request->sale_price,
                [
                    'size_name'         => $request->size_name,
                    'weight_multiplier' => $request->weight_multiplier,
                    'total_weight'      => $request->total_weight,
                    'weight_unit'       => $request->weight_unit,
                    'description_ar'    => $request->description_ar,
                    'description_en'    => $request->description_en,
                    'sort_order'        => $request->sort_order ?? 1,
                    'is_active'         => $request->boolean('is_active', true),
                    'is_featured'       => $request->boolean('is_featured', false),
                ]
            );

            return redirect()->route('admin.box-sizes.index')
                ->with('success', 'تم إنشاء حجم الصندوق بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified box size
     */
    public function show(BoxSize $boxSize): View
    {
        $boxSize->load(['box', 'box.boxItems.product']);
        return view('admin.box-sizes.show', compact('boxSize'));
    }

    /**
     * Show box sizes for a specific box
     */
    public function showBoxSizes(Box $box): View
    {
        $boxSizes = $this->boxSizeService->getBoxSizesByBoxId($box->id);
        return view('admin.boxes.sizes', compact('box', 'boxSizes'));
    }

    /**
     * Show the form for editing the specified box size
     */
    public function edit(BoxSize $boxSize): View
    {
        $boxes = Box::active()->orderBy('name_ar')->get();
        return view('admin.box-sizes.edit', compact('boxSize', 'boxes'));
    }

    /**
     * Update the specified box size
     */
    public function update(Request $request, BoxSize $boxSize): RedirectResponse
    {
        $request->validate([
            'box_id'            => 'required|exists:boxes,id',
            'size_code'         => 'required|in:small,medium,large,extra_large',
            'size_name'         => 'required|string|max:255',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'weight_multiplier' => 'required|numeric|min:0.1',
            'total_weight'      => 'nullable|numeric|min:0',
            'weight_unit'       => 'required|in:kg,g,lb',
            'description_ar'    => 'nullable|string',
            'description_en'    => 'nullable|string',
            'sort_order'        => 'integer|min:1',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
        ]);

        try {
            $this->boxSizeService->updateBoxSize($boxSize, $request->all());

            return redirect()->route('admin.box-sizes.index')
                ->with('success', 'تم تحديث حجم الصندوق بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified box size
     */
    public function destroy(BoxSize $boxSize): RedirectResponse
    {
        try {
            $this->boxSizeService->deleteBoxSize($boxSize);

            return redirect()->route('admin.box-sizes.index')
                ->with('success', 'تم حذف حجم الصندوق بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * Toggle box size status
     */
    public function toggleStatus(Request $request, BoxSize $boxSize)
    {
        $request->validate([
            'is_active' => 'required|boolean',
        ]);

        try {
            $this->boxSizeService->updateBoxSize($boxSize, [
                'is_active' => $request->boolean('is_active'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الحالة بنجاح',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
            ], 500);
        }
    }
}
