<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Models\Product;
use App\Services\BoxService;
use Illuminate\Http\Request;

class BoxController extends Controller
{
    protected BoxService $boxService;

    public function __construct(BoxService $boxService)
    {
        $this->boxService = $boxService;
    }

    /**
     * Display a listing of boxes
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'size', 'is_active', 'is_featured']);
        $boxes   = $this->boxService->getAllBoxes($filters, 15);

        return view('admin.boxes.index', compact('boxes'));
    }

    /**
     * Show the form for creating a new box
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name_ar')->get();
        return view('admin.boxes.create', compact('products'));
    }

    /**
     * Store a newly created box
     */
    public function store(Request $request)
    {
        $rules = $this->boxService->validateBoxData($request->all());
        $request->validate($rules);

        $data = $request->except(['image', 'gallery']);

        // Handle file uploads
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }
        if ($request->hasFile('gallery')) {
            $data['gallery'] = $request->file('gallery');
        }

        $this->boxService->createBox($data);

        return redirect()->route('admin.boxes.index')
            ->with('success', 'تم إنشاء البوكس بنجاح');
    }

    /**
     * Display the specified box
     */
    public function show(Box $box)
    {
        $box = $this->boxService->getBoxWithItems($box->id);
        return view('admin.boxes.show', compact('box'));
    }

    /**
     * Show the form for editing the box
     */
    public function edit(Box $box)
    {
        $box      = $this->boxService->getBoxWithItems($box->id);
        $products = Product::where('is_active', true)->orderBy('name_ar')->get();
        return view('admin.boxes.edit', compact('box', 'products'));
    }

    /**
     * Update the specified box
     */
    public function update(Request $request, Box $box)
    {
        $rules = $this->boxService->validateBoxData($request->all());
        $request->validate($rules);

        $data = $request->except(['image', 'gallery']);

        // Handle file uploads
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }
        if ($request->hasFile('gallery')) {
            $data['gallery'] = $request->file('gallery');
        }

        $this->boxService->updateBox($box, $data);

        return redirect()->route('admin.boxes.index')
            ->with('success', 'تم تحديث البوكس بنجاح');
    }

    /**
     * Remove the specified box
     */
    public function destroy(Box $box)
    {
        $this->boxService->deleteBox($box);

        return redirect()->route('admin.boxes.index')
            ->with('success', 'تم حذف البوكس بنجاح');
    }
}
