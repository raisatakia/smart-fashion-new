<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        if ($cartItems->isEmpty()) {
            return redirect()->route('frontend.cart.index')
                ->with('error', 'Your cart is empty. Please add some items before checkout.');
        }
        
        return view('frontend.checkout.index', compact('cartItems'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email',
            'shipping_phone' => 'nullable|string|max:50',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'payment_method' => 'required|string',
        ]);

        $userId = Auth::id();
        $cartItems = Cart::with('product')->where('user_id', $userId)->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('frontend.cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function ($i) { return (float)$i->price * (int)$i->quantity; });
        $shipping = 100; // BD delivery example
        $tax = 0;
        $total = $subtotal + $shipping + $tax;

        $order = Order::create([
            'user_id' => $userId,
            'customer_email' => $request->input('shipping_email'),
            'customer_name' => $request->input('shipping_name'),
            'customer_phone' => $request->input('shipping_phone'),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'shipping_amount' => $shipping,
            'discount_amount' => 0,
            'total_amount' => $total,
            'currency' => 'BDT',
            'shipping_address' => [
                'address' => $request->input('shipping_address'),
                'city' => $request->input('shipping_city'),
                'state' => $request->input('shipping_state'),
                'zip' => $request->input('shipping_zip'),
                'country' => 'Bangladesh',
            ],
            'billing_address' => [
                'address' => $request->input('shipping_address'),
                'city' => $request->input('shipping_city'),
                'state' => $request->input('shipping_state'),
                'zip' => $request->input('shipping_zip'),
                'country' => 'Bangladesh',
            ],
            'notes' => $request->input('notes'),
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => optional($item->product)->name ?? 'Product',
                'product_sku' => optional($item->product)->sku ?? 'SKU',
                'quantity' => (int)$item->quantity,
                'unit_price' => (float)$item->price,
                'total_price' => (float)$item->price * (int)$item->quantity,
                'product_attributes' => null,
            ]);
        }

        // Clear user's cart
        Cart::where('user_id', $userId)->delete();

        return redirect()->route('frontend.orders.index')->with('success', 'Order placed successfully!');
    }
}
