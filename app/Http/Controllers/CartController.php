<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Meal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('meal')
            ->where('user_id', (string)Auth::id())
            ->get();
            
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->meal->price ?? 0);
        });
        
        $cartCount = $cartItems->sum('quantity');
        
        return view('cart.index', compact('cartItems', 'cartTotal', 'cartCount'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'meal_id' => 'required|string',
            'quantity' => 'integer|min:1|max:10'
        ]);
        
        $mealId = $request->meal_id;
        $quantity = $request->quantity ?? 1;
        $userId = (string)Auth::id();
        
        // Check if meal exists
        $meal = Meal::where('_id', $mealId)->first();
        if (!$meal) {
            return response()->json([
                'success' => false,
                'message' => 'Meal not found. ID: ' . $mealId
            ], 404);
        }
        
        // Check if item already exists in cart
        $existingItem = Cart::where('user_id', $userId)
            ->where('meal_id', $mealId)
            ->first();
            
        if ($existingItem) {
            // Update quantity
            $existingItem->quantity += $quantity;
            $existingItem->save();
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => $userId,
                'meal_id' => $mealId,
                'quantity' => $quantity,
                'added_at' => now()
            ]);
        }
        
        // Get updated cart count
        $cartCount = Cart::where('user_id', $userId)->sum('quantity');
        
        return response()->json([
            'success' => true,
            'message' => 'Item added to cart!',
            'cart_count' => $cartCount
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);
        
        $cartItem = Cart::where('_id', $id)
            ->where('user_id', (string)Auth::id())
            ->first();
            
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }
        
        $cartItem->quantity = $request->quantity;
        $cartItem->save();
        
        // Recalculate totals
        $cartItems = Cart::with('meal')->where('user_id', (string)Auth::id())->get();
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->meal->price ?? 0);
        });
        $cartCount = $cartItems->sum('quantity');
        
        return response()->json([
            'success' => true,
            'message' => 'Cart updated!',
            'cart_total' => $cartTotal, // Raw number for calculations
            'cart_total_formatted' => number_format($cartTotal, 2),
            'cart_count' => $cartCount,
            'item_total' => number_format($cartItem->quantity * ($cartItem->meal->price ?? 0), 2)
        ]);
    }
    
    public function remove($id)
    {
        $cartItem = Cart::where('_id', $id)
            ->where('user_id', (string)Auth::id())
            ->first();
            
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }
        
        $cartItem->delete();
        
        // Recalculate totals
        $cartItems = Cart::with('meal')->where('user_id', (string)Auth::id())->get();
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->meal->price ?? 0);
        });
        $cartCount = $cartItems->sum('quantity');
        
        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
            'cart_total' => $cartTotal, // Raw number for calculations
            'cart_total_formatted' => number_format($cartTotal, 2),
            'cart_count' => $cartCount
        ]);
    }
    
    public function clear()
    {
        Cart::where('user_id', (string)Auth::id())->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared!',
            'cart_total' => 0, // Raw number for calculations
            'cart_total_formatted' => '0.00',
            'cart_count' => 0
        ]);
    }
    
    public function getCartCount()
    {
        $cartCount = Cart::where('user_id', (string)Auth::id())->sum('quantity');
        
        return response()->json([
            'cart_count' => $cartCount
        ]);
    }
}
