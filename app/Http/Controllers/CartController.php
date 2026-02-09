<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        try {
            // Check if product exists and has stock
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            // Get or create cart item
            $cartItem = $this->getCartQuery()
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                // Update quantity if item already exists
                $cartItem->quantity += 1;
                $cartItem->save();
            } else {
                // Create new cart item
                $cartItem = new Cart();
                $cartItem->product_id = $product->id;
                $cartItem->quantity = 1;
                $cartItem->price = $product->price;

                if (Auth::check()) {
                    $cartItem->user_id = Auth::id();
                } else {
                    $cartItem->session_id = request()->session()->getId();
                }

                $cartItem->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_count' => $this->getCartCount()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding product to cart'
            ], 500);
        }
    }

    public function show(Request $request)
    {
        $cartItems = $this->getCartQuery()
            ->with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product' => $item->product,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->price * $item->quantity,
                ];
            });

        $total = $cartItems->sum('subtotal');

        // Return JSON for AJAX requests, view for direct navigation
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'items' => $cartItems,
                'total' => $total,
                'count' => $cartItems->sum('quantity')
            ]);
        }

        return view('cart.index', [
            'cartItems' => $cartItems,
            'total' => $total,
            'count' => $cartItems->sum('quantity')
        ]);
    }

    public function update(Request $request, Cart $cart)
    {
        $this->authorizeCartAccess($cart);

        $quantity = $request->input('quantity', 1);
        
        if ($quantity < 1) {
            return response()->json(['error' => 'Quantity must be at least 1'], 400);
        }

        $cart->quantity = $quantity;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully!',
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function remove(Cart $cart)
    {
        $this->authorizeCartAccess($cart);
        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function count()
    {
        return response()->json([
            'count' => $this->getCartCount()
        ]);
    }

    private function getCartQuery()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id());
        } else {
            return Cart::where('session_id', request()->session()->getId());
        }
    }

    private function getCartCount()
    {
        return $this->getCartQuery()->sum('quantity');
    }

    private function authorizeCartAccess(Cart $cart)
    {
        if (Auth::check()) {
            if ($cart->user_id !== Auth::id()) {
                abort(403, 'Unauthorized');
            }
        } else {
            if ($cart->session_id !== request()->session()->getId()) {
                abort(403, 'Unauthorized');
            }
        }
    }
}
