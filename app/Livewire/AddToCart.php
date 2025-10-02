<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use App\Models\Meal;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class AddToCart extends Component
{
    public $mealId;
    public $quantity = 1;
    public $isAdding = false;
    public $isInCart = false;

    public function mount($mealId)
    {
        $this->mealId = $mealId;
        $this->checkIfInCart();
    }

    public function checkIfInCart()
    {
        if (Auth::check()) {
            $this->isInCart = Cart::where('user_id', (string)Auth::id())
                                 ->where('meal_id', (string)$this->mealId)
                                 ->exists();
        }
    }

    public function addToCart()
    {
        if (!Auth::check()) {
            $this->dispatch('show-login-modal');
            return;
        }

        $this->isAdding = true;

        try {
            // Convert string ID to MongoDB ObjectId if needed
            $meal = Meal::where('_id', $this->mealId)->first();
            
            if (!$meal) {
                $this->dispatch('show-error', 'Meal not found. ID: ' . $this->mealId);
                return;
            }

            // Check if already in cart
            $existingCartItem = Cart::where('user_id', (string)Auth::id())
                                   ->where('meal_id', (string)$this->mealId)
                                   ->first();

            if ($existingCartItem) {
                // Update quantity
                $existingCartItem->update([
                    'quantity' => $existingCartItem->quantity + $this->quantity
                ]);
                $message = 'Quantity updated in cart';
            } else {
                // Add new item to cart
                Cart::create([
                    'user_id' => (string)Auth::id(),
                    'meal_id' => (string)$this->mealId,
                    'quantity' => $this->quantity,
                    'added_at' => now()
                ]);
                $message = 'Added to cart successfully';
            }

            $this->isInCart = true;
            $this->dispatch('cart-updated');
            $this->dispatch('show-success', $message);

        } catch (\Exception $e) {
            $this->dispatch('show-error', 'Failed to add to cart: ' . $e->getMessage());
        } finally {
            $this->isAdding = false;
        }
    }

    public function removeFromCart()
    {
        if (!Auth::check()) {
            return;
        }

        try {
            Cart::where('user_id', (string)Auth::id())
                ->where('meal_id', (string)$this->mealId)
                ->delete();

            $this->isInCart = false;
            $this->dispatch('cart-updated');
            $this->dispatch('show-success', 'Removed from cart');

        } catch (\Exception $e) {
            $this->dispatch('show-error', 'Failed to remove from cart');
        }
    }

    #[On('user-logged-in')]
    public function userLoggedIn()
    {
        $this->checkIfInCart();
    }

    #[On('cart-cleared')]
    public function cartCleared()
    {
        $this->isInCart = false;
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
