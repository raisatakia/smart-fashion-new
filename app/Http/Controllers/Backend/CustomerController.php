<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->withCount('orders')->paginate(15);
        return view('backend.customers.index', compact('customers'));
    }
    
    public function show(User $user)
    {
        $user->load(['orders.orderItems.product']);
        return view('backend.customers.show', compact('user'));
    }
    
    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);
        
        $user->update(['is_active' => $request->is_active]);
        
        return redirect()->route('backend.customers.show', $user)
            ->with('success', 'Customer status updated successfully.');
    }
}
