<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->latest()->paginate(10);
        return view('customer.orders.index', compact('orders'));
    }

    public function create()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $medicineId => $item) {
            $medicine = \App\Models\Medicine::find($medicineId);
            if ($medicine) {
                $item['medicine'] = $medicine;
                $item['subtotal'] = $medicine->price * $item['quantity'];
                $cartItems[$medicineId] = $item;
                $total += $item['subtotal'];
            }
        }

        return view('customer.orders.create', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'shipping_address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        
        try {
            // Calculate total
            $total = 0;
            foreach ($cart as $medicineId => $item) {
                $medicine = \App\Models\Medicine::find($medicineId);
                if (!$medicine) {
                    throw new \Exception('Medicine not found: ' . $medicineId);
                }
                if ($medicine->stock_quantity < $item['quantity']) {
                    throw new \Exception('Insufficient stock for: ' . $medicine->name);
                }
                $total += $medicine->price * $item['quantity'];
            }

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            // Create order items
            foreach ($cart as $medicineId => $item) {
                $medicine = \App\Models\Medicine::find($medicineId);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_id' => $medicineId,
                    'quantity' => $item['quantity'],
                    'price' => $medicine->price,
                ]);
            }

            // Clear cart
            session()->forget('cart');
            
            DB::commit();

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Order placed successfully. Your order number is: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Order failed: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.medicine']);
        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$order->isPending()) {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $order->cancel($request->cancellation_reason);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Order cancelled successfully.');
    }
}