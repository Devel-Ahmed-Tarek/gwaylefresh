<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->active()->inStock();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by search term
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name_ar', 'like', "%{$searchTerm}%")
                    ->orWhere('description_ar', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by organic products
        if ($request->boolean('organic')) {
            $query->organic();
        }

        // Filter by featured products
        if ($request->boolean('featured')) {
            $query->featured();
        }

        // Sort products
        $sortBy    = $request->get('sort', 'name_ar');
        $sortOrder = $request->get('order', 'asc');

        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'rating':
                $query->orderBy('rating', $sortOrder);
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('name_ar', $sortOrder);
        }

        $products   = $query->paginate(12);
        $categories = Category::active()->ordered()->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        // Check if product is active
        if (! $product->is_active) {
            abort(404);
        }

        // Get related products from the same category
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Display products by category.
     */
    public function category(Category $category)
    {
        if (! $category->is_active) {
            abort(404);
        }

        $products = $category->activeProducts()
            ->inStock()
            ->orderBy('name_ar')
            ->paginate(12);

        return view('products.category', compact('category', 'products'));
    }

    /**
     * Search products (AJAX).
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json(['products' => []]);
        }

        $products = Product::with('category')
            ->active()
            ->inStock()
            ->where('name_ar', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json(['products' => $products]);
    }

    /**
     * Get product details (AJAX).
     */
    public function getProductDetails(Product $product)
    {
        if (! $product->is_active) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json([
            'id'                  => $product->id,
            'name'                => $product->name_ar,
            'price'               => $product->current_price,
            'sale_price'          => $product->sale_price,
            'unit'                => $product->unit,
            'image'               => $product->image_url,
            'stock'               => $product->stock_quantity,
            'is_on_sale'          => $product->is_on_sale,
            'discount_percentage' => $product->discount_percentage,
        ]);
    }
}
