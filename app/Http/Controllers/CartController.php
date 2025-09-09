<?php
namespace App\Http\Controllers;

use App\Models\Box;
use App\Models\DeliveryZone;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart          = Session::get('cart', []);
        $deliveryZones = DeliveryZone::active()->get();

        return view('cart.index', compact('cart', 'deliveryZones'));
    }

    /**
     * Add product to cart.
     */
    public function addProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|numeric|min:0.1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (! $product->is_active || $product->stock_quantity < $request->quantity) {
            return response()->json(['error' => 'المنتج غير متوفر أو الكمية المطلوبة غير متوفرة'], 400);
        }

        $cart    = Session::get('cart', []);
        $cartKey = 'product_' . $product->id;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'type'     => 'product',
                'id'       => $product->id,
                'name'     => $product->name_ar,
                'price'    => $product->current_price,
                'quantity' => $request->quantity,
                'unit'     => $product->unit,
                'image'    => $product->image_url,
                'weight'   => $product->weight_per_unit * $request->quantity,
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'success'    => true,
            'message'    => 'تم إضافة المنتج إلى السلة',
            'cart_count' => count($cart),
            'cart_total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Add box to cart.
     */
    public function addBox(Request $request)
    {
        $request->validate([
            'box_id'   => 'required|exists:boxes,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        $box = Box::findOrFail($request->box_id);

        if (! $box->is_active) {
            return response()->json(['error' => 'البوكس غير متوفر'], 400);
        }

        $cart    = Session::get('cart', []);
        $cartKey = 'box_' . $box->id;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'type'     => 'box',
                'id'       => $box->id,
                'name'     => $box->name_ar,
                'price'    => $box->current_price,
                'quantity' => $request->quantity,
                'size'     => $box->size,
                'image'    => $box->image_url,
                'weight'   => 0, // Box weight will be calculated based on items
            ];
        }

        Session::put('cart', $cart);

        return response()->json([
            'success'    => true,
            'message'    => 'تم إضافة البوكس إلى السلة',
            'cart_count' => count($cart),
            'cart_total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Update cart item quantity.
     */
    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|numeric|min:0',
        ]);

        $cart = Session::get('cart', []);

        if (! isset($cart[$request->cart_key])) {
            return response()->json(['error' => 'العنصر غير موجود في السلة'], 404);
        }

        if ($request->quantity == 0) {
            unset($cart[$request->cart_key]);
        } else {
            $cart[$request->cart_key]['quantity'] = $request->quantity;
        }

        Session::put('cart', $cart);

        return response()->json([
            'success'    => true,
            'cart_count' => count($cart),
            'cart_total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
        ]);

        $cart = Session::get('cart', []);

        if (isset($cart[$request->cart_key])) {
            unset($cart[$request->cart_key]);
            Session::put('cart', $cart);
        }

        return response()->json([
            'success'    => true,
            'message'    => 'تم حذف العنصر من السلة',
            'cart_count' => count($cart),
            'cart_total' => $this->calculateCartTotal($cart),
        ]);
    }

    /**
     * Clear the entire cart.
     */
    public function clear()
    {
        Session::forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'تم مسح السلة بالكامل',
        ]);
    }

    /**
     * Get cart summary (AJAX).
     */
    public function getCartSummary()
    {
        $cart = Session::get('cart', []);

        return response()->json([
            'cart_count' => count($cart),
            'cart_total' => $this->calculateCartTotal($cart),
            'cart_items' => $cart,
        ]);
    }

    /**
     * Calculate cart total.
     */
    private function calculateCartTotal($cart)
    {
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    /**
     * Calculate delivery fee.
     */
    public function calculateDeliveryFee(Request $request)
    {
        $request->validate([
            'zone_id' => 'required|exists:delivery_zones,id',
        ]);

        $zone      = DeliveryZone::findOrFail($request->zone_id);
        $cart      = Session::get('cart', []);
        $cartTotal = $this->calculateCartTotal($cart);

        $deliveryFee = 0;
        if ($cartTotal < $zone->min_order_amount) {
            $deliveryFee = $zone->delivery_fee;
        }

        return response()->json([
            'delivery_fee'        => $deliveryFee,
            'min_order_amount'    => $zone->min_order_amount,
            'is_free_delivery'    => $deliveryFee == 0,
            'total_with_delivery' => $cartTotal + $deliveryFee,
        ]);
    }
}
