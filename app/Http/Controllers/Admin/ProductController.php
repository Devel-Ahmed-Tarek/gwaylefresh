<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\FileService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected FileService $fileService;

    public function __construct(FileService $fileService)
    {
        $this->fileService = $fileService;
    }

    /**
     * Display a listing of products
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->has('is_active') && $request->is_active !== '') {
            $query->where('is_active', $request->is_active);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        $products   = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name_ar'          => 'required|string|max:255',
            'name_en'          => 'required|string|max:255',
            'description_ar'   => 'nullable|string',
            'description_en'   => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0',
            'unit'             => 'required|string|max:50',
            'weight_per_unit'  => 'nullable|numeric|min:0',
            'stock_quantity'   => 'required|integer|min:0',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery'          => 'nullable|array',
            'gallery.*'        => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
            'is_organic'       => 'boolean',
            'nutritional_info' => 'nullable|array',
            'origin'           => 'nullable|string|max:255',
        ]);

        $data = $request->except(['image', 'gallery']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $this->fileService->uploadProductImage($request->file('image'));
        }

        // Handle gallery upload
        if ($request->hasFile('gallery')) {
            $data['gallery'] = $this->fileService->uploadProductGallery($request->file('gallery'));
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم إنشاء المنتج بنجاح');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product)
    {
        $product->load('category');
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the product
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'name_ar'          => 'required|string|max:255',
            'name_en'          => 'required|string|max:255',
            'description_ar'   => 'nullable|string',
            'description_en'   => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'sale_price'       => 'nullable|numeric|min:0',
            'unit'             => 'required|string|max:50',
            'weight_per_unit'  => 'nullable|numeric|min:0',
            'stock_quantity'   => 'required|integer|min:0',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery'          => 'nullable|array',
            'gallery.*'        => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
            'is_organic'       => 'boolean',
            'nutritional_info' => 'nullable|array',
            'origin'           => 'nullable|string|max:255',
        ]);

        $data = $request->except(['image', 'gallery']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                $this->fileService->deleteFile($product->image);
            }
            $data['image'] = $this->fileService->uploadProductImage($request->file('image'));
        }

        // Handle gallery upload
        if ($request->hasFile('gallery')) {
            // Delete old gallery
            if ($product->gallery) {
                $this->fileService->deleteMultipleFiles($product->gallery);
            }
            $data['gallery'] = $this->fileService->uploadProductGallery($request->file('gallery'));
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        // Delete images
        if ($product->image) {
            $this->fileService->deleteFile($product->image);
        }
        if ($product->gallery) {
            $this->fileService->deleteMultipleFiles($product->gallery);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح');
    }
}
