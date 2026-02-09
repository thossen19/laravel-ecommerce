<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        // Debug: Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Please login to proceed with checkout.');
        }

        // Get cart items
        $cartItems = $this->getCartQuery()
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.show')
                ->with('error', 'Your cart is empty. Please add items before checkout.');
        }

        // Check if all products are available and have sufficient stock
        foreach ($cartItems as $item) {
            if (!$item->product || !$item->product->is_active) {
                return redirect()->route('cart.show')
                    ->with('error', "Product '{$item->product->name}' is no longer available.");
            }
            
            if ($item->product->stock_quantity < $item->quantity) {
                return redirect()->route('cart.show')
                    ->with('error', "Insufficient stock for '{$item->product->name}'. Available: {$item->product->stock_quantity}");
            }
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $shipping = 0; // Free shipping for now
        $tax = $subtotal * 0.08; // 8% tax
        $total = $subtotal + $shipping + $tax;

        // Get user's information if authenticated
        $user = Auth::user();

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total,
            'user' => $user
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'billing_address' => 'required|array',
            'shipping_address' => 'required|array',
            'payment_method' => 'required|string|in:stripe,paypal,cod',
            'notes' => 'nullable|string|max:500'
        ]);

        // If shipping address is empty, use billing address
        $shippingAddress = $request->shipping_address;
        if (empty($shippingAddress['address'])) {
            $shippingAddress = $request->billing_address;
        }

        // Get cart items
        $cartItems = $this->getCartQuery()
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        // Validate stock again
        foreach ($cartItems as $item) {
            if (!$item->product || !$item->product->is_active) {
                return back()->with('error', "Product '{$item->product->name}' is no longer available.");
            }
            
            if ($item->product->stock_quantity < $item->quantity) {
                return back()->with('error', "Insufficient stock for '{$item->product->name}'.");
            }
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->price * $item->quantity;
            });
            $shipping = 0;
            $tax = $subtotal * 0.08;
            $total = $subtotal + $shipping + $tax;

            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'tax_amount' => $tax,
                'shipping_amount' => $shipping,
                'total_amount' => $total,
                'currency' => 'USD',
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_status' => 'pending',
                'billing_address' => $request->billing_address,
                'shipping_address' => $shippingAddress,
                'notes' => $request->notes
            ]);

            // Create order items and update stock
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->price * $item->quantity
                ]);

                // Update product stock
                $item->product->decrement('stock_quantity', $item->quantity);
            }

            // Clear cart
            $this->getCartQuery()->delete();

            DB::commit();

            // Redirect based on payment method
            if ($request->payment_method === 'cod') {
                return redirect()->route('checkout.success', $order->id)
                    ->with('success', 'Order placed successfully! You will pay on delivery.');
            } else {
                // Redirect to payment processing (would integrate with Stripe/PayPal here)
                return redirect()->route('checkout.payment', $order->id)
                    ->with('info', 'Please complete your payment to confirm the order.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout error: ' . $e->getMessage());
            
            return back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }

    public function success(Order $order)
    {
        // Verify user owns this order
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }

    public function payment(Order $order)
    {
        // Verify user owns this order
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->id);
        }

        return view('checkout.payment', compact('order'));
    }

    public function processPayment(Request $request, Order $order)
    {
        // Verify user owns this order
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->id);
        }

        $request->validate([
            'payment_method' => 'required|string|in:stripe,paypal,cod'
        ]);

        try {
            // In a real implementation, you would integrate with payment gateways here
            // For now, we'll simulate successful payment for non-COD methods
            if ($request->payment_method !== 'cod') {
                // Simulate payment processing
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing'
                ]);
            } else {
                // For COD, just mark as processing
                $order->update([
                    'status' => 'processing'
                ]);
            }

            return redirect()->route('checkout.success', $order->id)
                ->with('success', 'Payment processed successfully!');

        } catch (\Exception $e) {
            \Log::error('Payment processing error: ' . $e->getMessage());
            
            return back()->with('error', 'Payment processing failed. Please try again.');
        }
    }

    private function getCartQuery()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id());
        } else {
            return Cart::where('session_id', request()->session()->getId());
        }
    }
}
