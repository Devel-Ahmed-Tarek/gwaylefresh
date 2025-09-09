<?php
namespace App\Services;

use App\Models\Box;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Get cart contents with calculated totals
     */
    public function getCartContents(): array
    {
        $cart      = Session::get('cart', []);
        $cartItems = [];
        $total     = 0;

        foreach ($cart as $key => $item) {
            if (isset($item['product_id'])) {
                $product = Product::find($item['product_id']);
                if ($product && $product->is_active) {
                    $itemTotal = $product->current_price * $item['quantity'];
                    $total += $itemTotal;

                    $cartItems[] = [
                        'key'         => $key,
                        'type'        => 'product',
                        'product'     => $product,
                        'quantity'    => $item['quantity'],
                        'unit_price'  => $product->current_price,
                        'total_price' => $itemTotal,
                    ];
                }
            } elseif (isset($item['box_id'])) {
                $box = Box::find($item['box_id']);
                if ($box && $box->is_active) {
                    $itemTotal = $box->current_price * $item['quantity'];
                    $total += $itemTotal;

                    $cartItems[] = [
                        'key'         => $key,
                        'type'        => 'box',
                        'box'         => $box,
                        'quantity'    => $item['quantity'],
                        'unit_price'  => $box->current_price,
                        'total_price' => $itemTotal,
                    ];
                }
            }
        }

        return [
            'items'       => $cartItems,
            'subtotal'    => $total,
            'items_count' => count($cartItems),
        ];
    }

    /**
     * Add product to cart
     */
    public function addProduct(int $productId, int $quantity): array
    {
        $product = Product::find($productId);

        if (! $product || ! $product->is_active) {
            throw new \Exception('Product not found or not available');
        }

        if ($product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock');
        }

        $cart = Session::get('cart', []);
        $key  = 'product_' . $productId;

        if (isset($cart[$key])) {
            $newQuantity = $cart[$key]['quantity'] + $quantity;
            if ($newQuantity > $product->stock_quantity) {
                throw new \Exception('Insufficient stock');
            }
            $cart[$key]['quantity'] = $newQuantity;
        } else {
            $cart[$key] = [
                'product_id' => $productId,
                'quantity'   => $quantity,
            ];
        }

        Session::put('cart', $cart);

        return [
            'product'  => $product,
            'quantity' => $cart[$key]['quantity'],
        ];
    }

    /**
     * Add box to cart
     */
    public function addBox(int $boxId, int $quantity): array
    {
        $box = Box::find($boxId);

        if (! $box || ! $box->is_active) {
            throw new \Exception('Box not found or not available');
        }

        $cart = Session::get('cart', []);
        $key  = 'box_' . $boxId;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'box_id'   => $boxId,
                'quantity' => $quantity,
            ];
        }

        Session::put('cart', $cart);

        return [
            'box'      => $box,
            'quantity' => $cart[$key]['quantity'],
        ];
    }

    /**
     * Update item quantity
     */
    public function updateQuantity(string $key, int $quantity): void
    {
        $cart = Session::get('cart', []);

        if (! isset($cart[$key])) {
            throw new \Exception('Item not found in cart');
        }

        $item = $cart[$key];

        // Check stock for products
        if (isset($item['product_id'])) {
            $product = Product::find($item['product_id']);
            if ($product && $quantity > $product->stock_quantity) {
                throw new \Exception('Insufficient stock');
            }
        }

        $cart[$key]['quantity'] = $quantity;
        Session::put('cart', $cart);
    }

    /**
     * Remove item from cart
     */
    public function removeItem(string $key): void
    {
        $cart = Session::get('cart', []);

        if (! isset($cart[$key])) {
            throw new \Exception('Item not found in cart');
        }

        unset($cart[$key]);
        Session::put('cart', $cart);
    }

    /**
     * Clear entire cart
     */
    public function clearCart(): void
    {
        Session::forget('cart');
    }

    /**
     * Get cart summary
     */
    public function getCartSummary(): array
    {
        $cart       = Session::get('cart', []);
        $total      = 0;
        $itemsCount = 0;

        foreach ($cart as $item) {
            if (isset($item['product_id'])) {
                $product = Product::find($item['product_id']);
                if ($product && $product->is_active) {
                    $total += $product->current_price * $item['quantity'];
                    $itemsCount += $item['quantity'];
                }
            } elseif (isset($item['box_id'])) {
                $box = Box::find($item['box_id']);
                if ($box && $box->is_active) {
                    $total += $box->current_price * $item['quantity'];
                    $itemsCount += $item['quantity'];
                }
            }
        }

        return [
            'subtotal'     => $total,
            'items_count'  => $itemsCount,
            'unique_items' => count($cart),
        ];
    }
}