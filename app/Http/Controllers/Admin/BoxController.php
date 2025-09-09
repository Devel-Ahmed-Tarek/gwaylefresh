<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Box;
use App\Services\FileService;
use Illuminate\Http\Request;

class BoxController extends Controller
{
    protected FileService $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    /**
     * Display a listing of boxes
     */
    public function index(Request $request)
    {
        $query = Box::query();

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('is_active') && $request->is_active !== '') {
            $query->where('is_active', $request->is_active);
        }

        $boxes = $query->orderBy('sort_order', 'asc')->paginate(15);

        return view('admin.boxes.index', compact('boxes'));
    }

    /**
     * Show the form for creating a new box
     */
    public function create()
    {
        return view('admin.boxes.create');
    }

    /**
     * Store a newly created box
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'size'           => 'required|in:small,medium,large,extra_large',
            'price'          => 'required|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery'        => 'nullable|array',
            'gallery.*'      => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'      => 'boolean',
            'is_featured'    => 'boolean',
            'sort_order'     => 'integer|min:0',
            'default_items'  => 'nullable|array',
        ]);

        $data = $request->except(['image', 'gallery']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $this->fileService->uploadBoxImage($request->file('image'));
        }

        // Handle gallery upload
        if ($request->hasFile('gallery')) {
            $data['gallery'] = $this->fileService->uploadBoxGallery($request->file('gallery'));
        }

        Box::create($data);

        return redirect()->route('admin.boxes.index')
            ->with('success', 'تم إنشاء البوكس بنجاح');
    }

    /**
     * Display the specified box
     */
    public function show(Box $box)
    {
        $box->load('boxItems.product');
        return view('admin.boxes.show', compact('box'));
    }

    /**
     * Show the form for editing the box
     */
    public function edit(Box $box)
    {
        $box->load('boxItems.product');
        return view('admin.boxes.edit', compact('box'));
    }

    /**
     * Update the specified box
     */
    public function update(Request $request, Box $box)
    {
        $request->validate([
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'size'           => 'required|in:small,medium,large,extra_large',
            'price'          => 'required|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery'        => 'nullable|array',
            'gallery.*'      => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'      => 'boolean',
            'is_featured'    => 'boolean',
            'sort_order'     => 'integer|min:0',
            'default_items'  => 'nullable|array',
        ]);

        $data = $request->except(['image', 'gallery']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($box->image) {
                $this->fileService->deleteFile($box->image);
            }
            $data['image'] = $this->fileService->uploadBoxImage($request->file('image'));
        }

        // Handle gallery upload
        if ($request->hasFile('gallery')) {
            // Delete old gallery
            if ($box->gallery) {
                $this->fileService->deleteMultipleFiles($box->gallery);
            }
            $data['gallery'] = $this->fileService->uploadBoxGallery($request->file('gallery'));
        }

        $box->update($data);

        return redirect()->route('admin.boxes.index')
            ->with('success', 'تم تحديث البوكس بنجاح');
    }

    /**
     * Remove the specified box
     */
    public function destroy(Box $box)
    {
        // Delete images
        if ($box->image) {
            $this->fileService->deleteFile($box->image);
        }
        if ($box->gallery) {
            $this->fileService->deleteMultipleFiles($box->gallery);
        }

        $box->delete();

        return redirect()->route('admin.boxes.index')
            ->with('success', 'تم حذف البوكس بنجاح');
    }
}
