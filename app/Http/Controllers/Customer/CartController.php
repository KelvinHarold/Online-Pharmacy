<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class CartController extends Controller
{
 public function index()
{
    $cart = session()->get('cart', []);
    $cartItems = [];
    $total = 0;

    foreach ($cart as $medicineId => $item) {
        $medicine = Medicine::find($medicineId);
        if ($medicine) {
            // Calculate subtotal
            $subtotal = $medicine->price * $item['quantity'];
            
            // Add formatted subtotal to the item array
            $item['medicine'] = $medicine;
            $item['subtotal'] = $subtotal;
            $item['formatted_subtotal'] = '₹' . number_format($subtotal, 2); // Add this line
            
            $cartItems[$medicineId] = $item;
            $total += $subtotal;
        }
    }

    // Also format the total for display in the view
    $formatted_total = '₹' . number_format($total, 2);

    return view('customer.cart.index', compact('cartItems', 'total', 'formatted_total'));
}
    public function add(Request $request, $id)
    {
        $medicine = Medicine::active()->inStock()->findOrFail($id);
        
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $medicine->stock_quantity,
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $newQuantity = $cart[$id]['quantity'] + $request->quantity;
            if ($newQuantity > $medicine->stock_quantity) {
                return back()->with('error', 'Cannot add more than available stock.');
            }
            $cart[$id]['quantity'] = $newQuantity;
        } else {
            $cart[$id] = [
                'name' => $medicine->name,
                'quantity' => $request->quantity,
                'price' => $medicine->price,
                'image' => $medicine->image,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Medicine added to cart successfully.');
    }

    public function update(Request $request, $id)
    {
        $medicine = Medicine::active()->inStock()->findOrFail($id);
        
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $medicine->stock_quantity,
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('customer.cart.index')
            ->with('success', 'Cart updated successfully.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('customer.cart.index')
            ->with('success', 'Medicine removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('customer.cart.index')
            ->with('success', 'Cart cleared successfully.');
    }
}