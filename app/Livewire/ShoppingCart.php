<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Meal;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class ShoppingCart extends Component
{
    public $cartItems = [];
    public $totalAmount = 0;
    public $isUpdating = false;

    public function mount()
    {
        $this->loadCartItems();
    }

    public function loadCartItems()
    {
        if (!Auth::check()) {
            $this->cartItems = [];
            $this->totalAmount = 0;
            return;
        }

        $this->cartItems = Cart::where('user_id', Auth::id())
                              ->with('meal')
                              ->get()
                              ->map(function ($item) {
                                  return [
                                      'id' => $item->id ?? $item->_id,
                                      'meal_id' => $item->meal_id,
                                      'quantity' => $item->quantity,
                                      'meal' => $item->meal ? [
                                          'name' => $item->meal->name,
                                          'price' => $item->meal->price,
                                          'image' => $item->meal->image,
                                          'description' => $item->meal->description
                                      ] : null,
                                      'subtotal' => $item->meal ? $item->quantity * $item->meal->price : 0
                                  ];
                              })
                              ->toArray();

        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->totalAmount = collect($this->cartItems)->sum('subtotal');
    }

    public function updateQuantity($itemId, $newQuantity)
    {
        $this->isUpdating = true;

        try {
            if ($newQuantity <= 0) {
                $this->removeItem($itemId);
                return;
            }

            Cart::where('user_id', Auth::id())
                ->where(function($query) use ($itemId) {
                    $query->where('id', $itemId)->orWhere('_id', $itemId);
                })
                ->update(['quantity' => $newQuantity]);

            $this->loadCartItems();
            $this->dispatch('cart-updated');
            $this->dispatch('show-success', 'Cart updated successfully');

        } catch (\Exception $e) {
            $this->dispatch('show-error', 'Failed to update cart');
        } finally {
            $this->isUpdating = false;
        }
    }

    public function removeItem($itemId)
    {
        try {
            Cart::where('user_id', Auth::id())
                ->where(function($query) use ($itemId) {
                    $query->where('id', $itemId)->orWhere('_id', $itemId);
                })
                ->delete();

            $this->loadCartItems();
            $this->dispatch('cart-updated');
            $this->dispatch('show-success', 'Item removed from cart');

        } catch (\Exception $e) {
            $this->dispatch('show-error', 'Failed to remove item');
        }
    }

    public function clearCart()
    {
        try {
            Cart::where('user_id', Auth::id())->delete();
            $this->loadCartItems();
            $this->dispatch('cart-cleared');
            $this->dispatch('show-success', 'Cart cleared');

        } catch (\Exception $e) {
            $this->dispatch('show-error', 'Failed to clear cart');
        }
    }

    public function proceedToCheckout()
    {
        if (empty($this->cartItems)) {
            $this->dispatch('show-error', 'Your cart is empty');
            return;
        }

        // Redirect to checkout page
        return redirect()->route('checkout');
    }

    #[On('cart-updated')]
    public function refreshCart()
    {
        $this->loadCartItems();
    }

    #[On('user-logged-in')]
    public function userLoggedIn()
    {
        $this->loadCartItems();
    }

    #[On('user-logged-out')]
    public function userLoggedOut()
    {
        $this->cartItems = [];
        $this->totalAmount = 0;
    }

    public function getItemCount()
    {
        return collect($this->cartItems)->sum('quantity');
    }

    public function render()
    {
        return view('livewire.shopping-cart', [
            'itemCount' => $this->getItemCount()
        ]);
    }
}
