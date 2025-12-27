<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User; // Add this import
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request) // Add Request parameter
    {
        $query = Order::with('user')->latest();
        
        // Add filtering logic
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('user') && $request->user !== '') {
            $query->where('user_id', $request->user);
        }
        
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }
        
        $orders = $query->paginate(10);
        
        // Get users for the filter dropdown
        $users = User::whereHas('orders') // Only users who have orders
                    ->orderBy('name')
                    ->get();
        
        return view('admin.orders.index', compact('orders', 'users'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.medicine']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,cancelled,completed',
            'cancellation_reason' => 'required_if:status,cancelled|nullable|string|max:500',
        ]);

        if ($request->status === 'approved' && $order->status !== 'approved') {
            $order->approve();
        } elseif ($request->status === 'cancelled' && $order->status !== 'cancelled') {
            $order->cancel($request->cancellation_reason);
        } else {
            $order->update([
                'status' => $request->status,
                'cancellation_reason' => $request->cancellation_reason,
            ]);
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    public function approve(Order $order)
    {
        $order->approve();
        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order approved successfully.');
    }

    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $order->cancel($request->cancellation_reason);
        
        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order cancelled successfully.');
    }
}