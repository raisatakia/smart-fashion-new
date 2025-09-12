<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        return view('frontend.cart.index', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $userId = Auth::id();
        $sessionId = session()->getId();
        $product = Product::findOrFail($request->input('product_id'));
        $quantity = max(1, (int) $request->input('quantity', 1));

        // Match existing cart item for logged-in user or guest session
        $match = [ 'product_id' => $product->id ];
        if ($userId) { $match['user_id'] = $userId; } else { $match['session_id'] = $sessionId; }
        $item = Cart::firstOrNew($match);
        $item->price = $product->current_price ?? $product->price;
        $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
        if ($userId) { $item->user_id = $userId; $item->session_id = null; }
        else { $item->session_id = $sessionId; $item->user_id = null; }
        $item->save();

        return redirect()->back()->with('success', 'Product added to cart successfully!')->with('open_cart', true);
    }

    public function items(): JsonResponse
    {
        $userId = Auth::id();
        $sessionId = session()->getId();
        $query = Cart::with('product');
        if ($userId) { $query->where('user_id', $userId); }
        else { $query->where('session_id', $sessionId); }
        $items = $query->get()->map(function($i){
            return [
                'id' => $i->id,
                'product' => [
                    'id' => optional($i->product)->id,
                    'name' => optional($i->product)->name,
                    'image_url' => optional($i->product)->first_image_url,
                    'sku' => optional($i->product)->sku,
                ],
                'quantity' => $i->quantity,
                'price' => (float)$i->price,
                'total_price' => (float)$i->price * (int)$i->quantity,
            ];
        });
        return response()->json($items);
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $ownerOk = ($cart->user_id && $cart->user_id === Auth::id()) || ($cart->session_id && $cart->session_id === session()->getId());
        abort_unless($ownerOk, 403);
        $cart->quantity = (int)$request->input('quantity');
        $cart->save();
        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    public function destroy(Cart $cart)
    {
        $ownerOk = ($cart->user_id && $cart->user_id === Auth::id()) || ($cart->session_id && $cart->session_id === session()->getId());
        abort_unless($ownerOk, 403);
        $cart->delete();
        return redirect()->back()->with('success', 'Item removed from cart!');
    }
}
