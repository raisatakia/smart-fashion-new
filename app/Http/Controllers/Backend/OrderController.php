<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'orderItems.product'])->latest()->paginate(15);
        return view('backend.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.product', 'payments']);
        return view('backend.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->route('backend.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }
}
