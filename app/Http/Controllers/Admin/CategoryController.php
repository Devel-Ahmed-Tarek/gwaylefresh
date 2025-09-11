<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CategoryService;
use App\Services\FileService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;
    protected FileService $fileService;

    public function __construct(CategoryService $categoryService, FileService $fileService)
    {
        $this->categoryService = $categoryService;
        $this->fileService     = $fileService;
    }

    public function index(Request $request)
    {
        $filters    = $request->only(['search', 'is_active', 'per_page']);
        $categories = $this->categoryService->getAll($filters);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'      => 'boolean',
            'sort_order'     => 'integer|min:0',
        ]);

        // ✅ رفع الصورة لو موجودة
        if ($request->hasFile('image')) {
            $validated['image'] = $this->fileService->uploadCategoryImage($request->file('image'));
        }

        $this->categoryService->create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم إنشاء الفئة بنجاح');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'      => 'boolean',
            'sort_order'     => 'integer|min:0',
        ]);

        // ✅ رفع الصورة لو موجودة
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة لو موجودة
            if ($category->image) {
                $this->fileService->deleteFile($category->image);
            }
            $validated['image'] = $this->fileService->uploadCategoryImage($request->file('image'));
        }

        $this->categoryService->update($category, $validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح');
    }

    public function destroy(Category $category)
    {
        if ($category->image) {
            $this->fileService->deleteFile($category->image);
        }

        $this->categoryService->delete($category);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف الفئة بنجاح');
    }
}