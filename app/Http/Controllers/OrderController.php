<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        // Get cart items for the current user
        $cartItems = Cart::with('meal')
            ->where('user_id', (string)Auth::id())
            ->get();
            
        if ($cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
            
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->meal->price ?? 0);
        });
        
        $cartCount = $cartItems->sum('quantity');
        $deliveryFee = 5.99;
        $tax = $cartTotal * 0.08;
        $grandTotal = $cartTotal + $deliveryFee + $tax;
        
        return view('checkout.index', compact('cartItems', 'cartTotal', 'cartCount', 'deliveryFee', 'tax', 'grandTotal'));
    }
    
    public function processOrder(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'zip' => 'required|string|max:10',
            'phone' => 'nullable|string|max:20'
        ]);
        
        // Get cart items
        $cartItems = Cart::with('meal')
            ->where('user_id', (string)Auth::id())
            ->get();
            
        if ($cartItems->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        // Calculate totals
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->meal->price ?? 0);
        });
        
        $deliveryFee = 5.99;
        $tax = $cartTotal * 0.08;
        $grandTotal = $cartTotal + $deliveryFee + $tax;
        
        // Combine address fields
        $fullAddress = $request->address . "\n" . 
                      $request->city . ", " . $request->state . " " . $request->zip;
        if ($request->phone) {
            $fullAddress .= "\nPhone: " . $request->phone;
        }
        
        try {
            // Create the order
            $order = Order::create([
                'user_id' => (string)Auth::id(),
                'name' => $request->name,
                'email' => $request->email,
                'address' => $fullAddress,
                'total_amount' => $grandTotal,
                'status' => 'pending',
                'order_date' => now()
            ]);
            
            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->_id,
                    'meal_id' => $cartItem->meal_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->meal->price ?? 0
                ]);
            }
            
            // Clear the cart
            Cart::where('user_id', (string)Auth::id())->delete();
            
            return redirect()->route('order.confirmation', $order->_id)
                ->with('success', 'Order placed successfully!');
                
        } catch (\Exception $e) {
            \Log::error('Order creation failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to place order. Please try again.');
        }
    }
    
    public function confirmation($orderId)
    {
        $order = Order::with(['orderItems.meal'])
            ->where('_id', $orderId)
            ->where('user_id', (string)Auth::id())
            ->firstOrFail();
            
        return view('checkout.confirmation', compact('order'));
    }
    
    public function myOrders()
    {
        $orders = Order::with(['orderItems.meal'])
            ->where('user_id', (string)Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }
}
