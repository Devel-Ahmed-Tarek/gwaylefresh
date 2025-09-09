<?php
namespace App\Http\Controllers;

use App\Models\Box;
use App\Models\Product;
use Illuminate\Http\Request;

class BoxController extends Controller
{
    /**
     * Display a listing of boxes.
     */
    public function index(Request $request)
    {
        $query = Box::active();

        // Filter by size
        if ($request->filled('size')) {
            $query->bySize($request->size);
        }

        // Filter by featured boxes
        if ($request->boolean('featured')) {
            $query->featured();
        }

        // Sort boxes
        $sortBy    = $request->get('sort', 'sort_order');
        $sortOrder = $request->get('order', 'asc');

        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'name':
                $query->orderBy('name_ar', $sortOrder);
                break;
            default:
                $query->orderBy('sort_order', $sortOrder);
        }

        $boxes = $query->paginate(12);

        return view('boxes.index', compact('boxes'));
    }

    /**
     * Display the specified box.
     */
    public function show(Box $box)
    {
        if (! $box->is_active) {
            abort(404);
        }

        // Get box items with products
        $boxItems = $box->boxItems()
            ->with('product')
            ->ordered()
            ->get();

        // Get other boxes of the same size
        $relatedBoxes = Box::active()
            ->where('size', $box->size)
            ->where('id', '!=', $box->id)
            ->limit(3)
            ->get();

        return view('boxes.show', compact('box', 'boxItems', 'relatedBoxes'));
    }

    /**
     * Display box builder page.
     */
    public function builder()
    {
        $products = Product::with('category')
            ->active()
            ->inStock()
            ->orderBy('name_ar')
            ->get()
            ->groupBy('category.name_ar');

        return view('boxes.builder', compact('products'));
    }

    /**
     * Get box details (AJAX).
     */
    public function getBoxDetails(Box $box)
    {
        if (! $box->is_active) {
            return response()->json(['error' => 'Box not found'], 404);
        }

        $boxItems = $box->boxItems()
            ->with('product')
            ->ordered()
            ->get();

        return response()->json([
            'id'                  => $box->id,
            'name'                => $box->name_ar,
            'description'         => $box->description_ar,
            'price'               => $box->current_price,
            'sale_price'          => $box->sale_price,
            'size'                => $box->size,
            'size_name'           => $box->size_name_ar,
            'image'               => $box->image_url,
            'is_on_sale'          => $box->is_on_sale,
            'discount_percentage' => $box->discount_percentage,
            'items'               => $boxItems->map(function ($item) {
                return [
                    'id'            => $item->id,
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product->name_ar,
                    'quantity'      => $item->quantity,
                    'unit'          => $item->product->unit,
                    'is_required'   => $item->is_required,
                    'product_image' => $item->product->image_url,
                ];
            }),
        ]);
    }

    /**
     * Calculate custom box price (AJAX).
     */
    public function calculateCustomBoxPrice(Request $request)
    {
        $items      = $request->input('items', []);
        $totalPrice = 0;

        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            if ($product && $product->is_active) {
                $totalPrice += $product->current_price * $item['quantity'];
            }
        }

        return response()->json([
            'total_price'     => $totalPrice,
            'formatted_price' => number_format($totalPrice, 2) . ' جنيه',
        ]);
    }

    /**
     * Display family boxes.
     */
    public function familyBoxes()
    {
        $boxes = Box::active()
            ->where('name_ar', 'like', '%عيلة%')
            ->orWhere('name_ar', 'like', '%عائلة%')
            ->orderBy('sort_order')
            ->get();

        return view('boxes.family', compact('boxes'));
    }

    /**
     * Display organic boxes.
     */
    public function organicBoxes()
    {
        $boxes = Box::active()
            ->where('name_ar', 'like', '%عضوي%')
            ->orWhere('name_ar', 'like', '%طبيعي%')
            ->orderBy('sort_order')
            ->get();

        return view('boxes.organic', compact('boxes'));
    }
}
