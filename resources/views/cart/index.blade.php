@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-100 to-green-200 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-green-700 mb-4">Shopping Cart</h1>
            <p class="text-xl text-gray-600">Review your selected meals before checkout</p>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/home') }}" class="text-2xl font-bold text-green-600">MealKits</a>
            <div class="space-x-6">
                <a href="{{ url('/home') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Home</a>
                <a href="{{ url('/about') }}" class="text-lg text-gray-700 hover:text-green-600 transition">About Us</a>
                <a href="{{ url('/meals') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Meals</a>
                <a href="{{ url('/recipes') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Recipes</a>
                <a href="{{ url('/cart') }}" class="text-lg text-green-600 font-semibold">Cart (<span id="cart-badge">{{ $cartCount }}</span>)</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Cart Content -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        
        @if($cartItems->count() > 0)
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg p-5">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Your Items ({{ $cartCount }} {{ $cartCount == 1 ? 'item' : 'items' }})</h2>
                        
                        <div id="cart-items-container">
                            @foreach($cartItems as $item)
                                <div class="cart-item border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:mb-0" data-item-id="{{ $item->id }}">
                                    <div class="flex gap-3">
                                        <!-- Meal Image - Smaller -->
                                        <div class="bg-gray-100 flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden">
                                            @if($item->meal->image)
                                                <img src="{{ $item->meal->image }}" 
                                                     alt="{{ $item->meal->name }}" 
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center">
                                                    <span class="text-white font-semibold text-xs text-center px-1">{{ Str::limit($item->meal->name, 15) }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Meal Details - Compact -->
                                        <div class="flex-grow min-w-0">
                                            <div class="flex justify-between items-start mb-2">
                                                <div class="flex-grow pr-2">
                                                    <h3 class="text-base font-semibold text-gray-800 truncate">{{ $item->meal->name }}</h3>
                                                    <div class="text-sm text-gray-500">${{ number_format($item->meal->price, 2) }} each</div>
                                                </div>
                                                <button type="button" 
                                                        class="text-red-500 hover:text-red-700 transition-colors remove-item flex-shrink-0 ml-2"
                                                        data-item-id="{{ $item->id }}"
                                                        title="Remove item">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <!-- Quantity and Price Row -->
                                            <div class="flex justify-between items-center">
                                                <!-- Enhanced Quantity Controls -->
                                                <div class="flex items-center">
                                                    <span class="text-gray-600 text-sm mr-2">Qty:</span>
                                                    <div class="flex items-center border border-gray-300 rounded-md bg-white">
                                                        <button type="button" 
                                                                class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-l-md transition-colors decrease-qty"
                                                                data-item-id="{{ $item->id }}"
                                                                title="Decrease quantity">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                            </svg>
                                                        </button>
                                                        <input type="number" 
                                                               value="{{ $item->quantity }}" 
                                                               min="1" 
                                                               max="10"
                                                               class="w-12 h-8 text-center border-0 focus:outline-none focus:ring-1 focus:ring-green-500 text-sm font-medium quantity-input"
                                                               data-item-id="{{ $item->id }}">
                                                        <button type="button" 
                                                                class="w-8 h-8 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-r-md transition-colors increase-qty"
                                                                data-item-id="{{ $item->id }}"
                                                                title="Increase quantity">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                
                                                <!-- Item Total -->
                                                <div class="text-right">
                                                    <div class="text-base font-bold text-green-600 item-total">${{ number_format($item->quantity * $item->meal->price, 2) }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Cart Actions -->
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button type="button" 
                                        class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors font-medium clear-cart text-sm">
                                    Clear Cart
                                </button>
                                <a href="{{ url('/meals') }}" 
                                   class="flex-1 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-colors font-medium text-center text-sm">
                                    Continue Shopping
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Order Summary</h2>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Items ({{ $cartCount }})</span>
                                <span id="cart-subtotal">${{ number_format($cartTotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Delivery Fee</span>
                                <span>$5.99</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Tax (8%)</span>
                                <span id="cart-tax">${{ number_format($cartTotal * 0.08, 2) }}</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between text-lg font-bold text-gray-800">
                                    <span>Total</span>
                                    <span id="cart-grand-total">${{ number_format($cartTotal + 5.99 + ($cartTotal * 0.08), 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" 
                           class="w-full bg-green-500 text-white px-6 py-4 rounded-lg hover:bg-green-600 transition-colors font-bold text-lg text-center block">
                            Proceed to Checkout
                        </a>
                        
                        <div class="mt-4 text-center">
                            <p class="text-sm text-gray-500">Secure checkout with SSL encryption</p>
                        </div>
                        
                        <!-- Promo Code -->
                        <div class="mt-6 border-t border-gray-200 pt-6">
                            <h3 class="font-semibold text-gray-800 mb-3">Have a promo code?</h3>
                            <div class="flex gap-2">
                                <input type="text" 
                                       placeholder="Enter code" 
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <button type="button" 
                                        class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        @else
            <!-- Empty Cart -->
            <div class="text-center py-16">
                <div class="bg-white rounded-xl shadow-lg p-12 max-w-md mx-auto">
                    <div class="text-6xl mb-6">🛒</div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6">Your cart is empty</h3>
                    <p class="text-gray-600 leading-relaxed mb-8">Looks like you haven't added any meals to your cart yet. Browse our delicious selection and find your next favorite meal!</p>
                    <a href="{{ url('/meals') }}" 
                       class="bg-green-500 text-white px-8 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium inline-block">
                        Browse Meals
                    </a>
                </div>
            </div>
        @endif
        
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-500 mx-auto mb-4"></div>
        <p class="text-gray-600">Updating cart...</p>
    </div>
</div>

<!-- Success Toast -->
<div id="success-toast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300">
    <div class="flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span id="toast-message">Success!</span>
    </div>
</div>

<!-- Logout Form (Hidden) -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<!-- Cart JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // CSRF Token for Ajax requests
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.csrfToken = token.getAttribute('content');
    }

    // Show loading overlay
    function showLoading() {
        document.getElementById('loading-overlay').classList.remove('hidden');
    }

    // Hide loading overlay
    function hideLoading() {
        document.getElementById('loading-overlay').classList.add('hidden');
    }

    // Show success toast
    function showToast(message) {
        const toast = document.getElementById('success-toast');
        const messageSpan = document.getElementById('toast-message');
        messageSpan.textContent = message;
        toast.classList.remove('translate-x-full');
        setTimeout(() => {
            toast.classList.add('translate-x-full');
        }, 3000);
    }

    // Update cart totals
    function updateCartTotals(cartTotal, cartCount) {
        // Use raw number for accurate calculations
        const subtotal = parseFloat(cartTotal);
        const deliveryFee = 5.99;
        const tax = subtotal * 0.08;
        const grandTotal = subtotal + deliveryFee + tax;

        // Update all total displays with proper formatting
        document.getElementById('cart-subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('cart-tax').textContent = '$' + tax.toFixed(2);
        document.getElementById('cart-grand-total').textContent = '$' + grandTotal.toFixed(2);
        
        // Update cart badge
        const cartBadge = document.getElementById('cart-badge');
        if (cartBadge) {
            cartBadge.textContent = cartCount;
        }
        
        // Update items count in summary
        const itemsText = document.querySelector('.space-y-3 .flex:first-child span:first-child');
        if (itemsText) {
            itemsText.textContent = `Items (${cartCount})`;
        }
        
        console.log('Updated totals:', {
            subtotal: subtotal.toFixed(2),
            tax: tax.toFixed(2), 
            grandTotal: grandTotal.toFixed(2),
            cartCount
        });
    }

    // Enhanced Quantity controls
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('increase-qty') || e.target.closest('.increase-qty')) {
            const button = e.target.classList.contains('increase-qty') ? e.target : e.target.closest('.increase-qty');
            const input = button.previousElementSibling;
            const currentValue = parseInt(input.value) || 1;
            if (currentValue < 10) {
                const newValue = currentValue + 1;
                input.value = newValue;
                updateQuantity(input.dataset.itemId, newValue);
            }
        }

        if (e.target.classList.contains('decrease-qty') || e.target.closest('.decrease-qty')) {
            const button = e.target.classList.contains('decrease-qty') ? e.target : e.target.closest('.decrease-qty');
            const input = button.nextElementSibling;
            const currentValue = parseInt(input.value) || 1;
            if (currentValue > 1) {
                const newValue = currentValue - 1;
                input.value = newValue;
                updateQuantity(input.dataset.itemId, newValue);
            }
        }

        if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
            const button = e.target.classList.contains('remove-item') ? e.target : e.target.closest('.remove-item');
            if (confirm('Remove this item from your cart?')) {
                removeItem(button.dataset.itemId);
            }
        }

        if (e.target.classList.contains('clear-cart')) {
            if (confirm('Are you sure you want to clear your entire cart?')) {
                clearCart();
            }
        }
    });

    // Enhanced Quantity input validation and change
    let quantityTimeout;
    
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            const input = e.target;
            let quantity = parseInt(input.value);
            
            // Clear previous timeout
            if (quantityTimeout) {
                clearTimeout(quantityTimeout);
            }
            
            // Validate input
            if (isNaN(quantity) || quantity < 1) {
                quantity = 1;
                input.value = 1;
            } else if (quantity > 10) {
                quantity = 10;
                input.value = 10;
            }
            
            // Debounce the API call
            quantityTimeout = setTimeout(() => {
                updateQuantity(input.dataset.itemId, quantity);
            }, 500);
        }
    });

    // Handle blur event to ensure valid value
    document.addEventListener('blur', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            const input = e.target;
            let quantity = parseInt(input.value);
            
            if (isNaN(quantity) || quantity < 1) {
                input.value = 1;
                updateQuantity(input.dataset.itemId, 1);
            } else if (quantity > 10) {
                input.value = 10;
                updateQuantity(input.dataset.itemId, 10);
            }
        }
    });

    // Update quantity
    function updateQuantity(itemId, quantity) {
        showLoading();
        
        fetch(`/cart/update/${itemId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showToast(data.message);
                updateCartTotals(data.cart_total, data.cart_count);
                
                // Update item total
                const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);
                const itemTotal = cartItem.querySelector('.item-total');
                itemTotal.textContent = '$' + data.item_total;
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showToast('Error updating cart');
        });
    }

    // Remove item
    function removeItem(itemId) {
        showLoading();
        
        fetch(`/cart/remove/${itemId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showToast(data.message);
                
                // Remove item from DOM
                const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);
                cartItem.remove();
                
                updateCartTotals(data.cart_total, data.cart_count);
                
                // Check if cart is empty
                if (data.cart_count === 0) {
                    location.reload();
                }
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showToast('Error removing item');
        });
    }

    // Clear cart
    function clearCart() {
        showLoading();
        
        fetch('/cart/clear', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                showToast(data.message);
                location.reload();
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showToast('Error clearing cart');
        });
    }
});
</script>

@endsection
