@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-100 to-green-200 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-green-700 mb-4">Our Meals</h1>
            <p class="text-xl text-gray-600">Discover delicious meal kits for every taste and lifestyle</p>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/home') }}" class="text-2xl font-bold text-green-600">MealKits</a>
            <div class="space-x-6">
                <a href="{{ url('/home') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Home</a>
                <a href="{{ url('/about') }}" class="text-lg text-gray-700 hover:text-green-600 transition">About Us</a>
                <a href="{{ url('/meals') }}" class="text-lg text-green-600 font-semibold">Meals</a>
                <a href="{{ url('/recipes') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Recipes</a>
                <a href="{{ url('/cart') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Cart (<span id="cart-badge">0</span>)</a>
                @if(auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="text-lg text-blue-600 hover:text-blue-800 transition font-semibold">Admin</a>
                @endif
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Meals Content -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        


        <!-- Available Meals from Database -->
        <section class="mb-16">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-green-600 mb-4">Available Meals</h2>
                <p class="text-lg text-gray-700">Fresh meals currently available for order</p>
            </div>

            @if($meals->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 px-4">
                    @foreach($meals as $meal)
                        <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col">
                            @if($meal->image)
                                <div class="meal-card-container bg-gray-100 flex-shrink-0">
                                    <img src="{{ $meal->image }}" 
                                         alt="{{ $meal->name }}" 
                                         class="meal-card-image transition-transform duration-300 hover:scale-105"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <!-- Fallback if image fails to load -->
                                    <div class="meal-card-container bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center" style="display: none;">
                                        <div class="text-white text-center px-4">
                                            <h4 class="text-lg font-semibold">{{ $meal->name }}</h4>
                                            <p class="text-xs mt-1">Image unavailable</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="meal-card-container bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center flex-shrink-0">
                                    <div class="text-white text-center px-4">
                                        <h4 class="text-lg font-semibold">{{ $meal->name }}</h4>
                                        <p class="text-xs mt-1">No image available</p>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="p-5 flex-grow flex flex-col">
                                <h3 class="text-lg font-semibold text-gray-800 mb-3">{{ $meal->name }}</h3>
                                
                                @if($meal->description)
                                    <p class="text-gray-600 mb-4 text-sm leading-relaxed flex-grow">{{ Str::limit($meal->description, 80) }}</p>
                                @endif

                                <div class="mt-auto">
                                    <div class="flex justify-between items-center mb-4">
                                        @if($meal->price)
                                            <span class="text-xl font-bold text-green-600">
                                                ${{ number_format($meal->price, 2) }}
                                            </span>
                                        @endif

                                        @if($meal->quantity)
                                            <div class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                                Qty: {{ $meal->quantity }}
                                            </div>
                                        @endif
                                    </div>

                                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition-all duration-200 font-medium w-full text-sm add-to-cart-btn" 
                                            data-meal-id="{{ $meal->_id }}" 
                                            data-meal-name="{{ $meal->name }}">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <div class="bg-white rounded-xl shadow-lg p-12 max-w-md mx-auto">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-6">No meals available yet</h3>
                        <p class="text-gray-600 leading-relaxed">Check back soon! We're constantly adding new delicious meals to our menu.</p>
                    </div>
                </div>
            @endif
        </section>

        <!-- How It Works -->
        <section class="mb-16">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-green-600 mb-8 text-center">How It Works</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-600">1</span>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-3">Choose Your Meals</h4>
                        <p class="text-gray-600">Browse our weekly menu and select the meals that appeal to you.</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-600">2</span>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-3">We Deliver</h4>
                        <p class="text-gray-600">Fresh ingredients arrive at your door with easy-to-follow recipe cards.</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-600">3</span>
                        </div>
                        <h4 class="font-semibold text-gray-800 mb-3">Cook & Enjoy</h4>
                        <p class="text-gray-600">Follow the simple instructions and enjoy your delicious homemade meal.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Back to Home Button -->
        <div class="text-center">
            <a href="{{ url('/home') }}" class="bg-white text-black border-2 border-green-600 py-3 px-8 rounded-lg hover:bg-green-50 transition text-lg font-semibold">
                Back to Home
            </a>
        </div>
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
    // Get CSRF token
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.csrfToken = token.getAttribute('content');
    }

    // Load cart count on page load
    loadCartCount();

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

    // Load cart count
    function loadCartCount() {
        fetch('/cart/count')
            .then(response => response.json())
            .then(data => {
                document.getElementById('cart-badge').textContent = data.cart_count;
            })
            .catch(error => {
                console.error('Error loading cart count:', error);
            });
    }

    // Add to cart functionality
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-to-cart-btn')) {
            const button = e.target;
            const mealId = button.dataset.mealId;
            const mealName = button.dataset.mealName;
            const originalText = button.textContent;

            // Disable button and show loading state
            button.disabled = true;
            button.textContent = 'Adding...';
            button.classList.add('opacity-75');

            // Add to cart
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    meal_id: mealId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                // Re-enable button
                button.disabled = false;
                button.textContent = originalText;
                button.classList.remove('opacity-75');

                if (data.success) {
                    showToast(`${mealName} added to cart!`);
                    document.getElementById('cart-badge').textContent = data.cart_count;
                } else {
                    showToast('Error adding to cart: ' + data.message);
                }
            })
            .catch(error => {
                // Re-enable button
                button.disabled = false;
                button.textContent = originalText;
                button.classList.remove('opacity-75');
                
                console.error('Error:', error);
                showToast('Error adding to cart');
            });
        }
    });
});
</script>

@endsection