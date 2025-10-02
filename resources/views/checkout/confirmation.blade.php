@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-100 to-green-200 py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="text-6xl text-green-600 mb-4">🎉</div>
            <h1 class="text-4xl font-bold text-green-700 mb-4">Order Confirmed!</h1>
            <p class="text-xl text-gray-600">Thank you for your order. Your meals are being prepared!</p>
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
                <a href="{{ url('/cart') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Cart</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Order Confirmation Content -->
    <div class="max-w-4xl mx-auto px-4 py-12">
        
        <!-- Order Details -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Order #{{ substr($order->_id, -8) }}</h2>
                <p class="text-gray-600">Placed on {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Order Items -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
                    <div class="space-y-3">
                        @foreach($order->orderItems as $item)
                            <div class="flex justify-between items-center py-3 border-b border-gray-100 last:border-b-0">
                                <div class="flex-grow">
                                    <h4 class="font-medium text-gray-800">{{ $item->meal->name }}</h4>
                                    <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                                    <p class="text-sm text-gray-500">${{ number_format($item->price, 2) }} each</p>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold text-gray-800">${{ number_format($item->quantity * $item->price, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Delivery Information -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Information</h3>
                    <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Name:</span>
                            <span class="text-sm text-gray-600 ml-2">{{ $order->name }}</span>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-700">Email:</span>
                            <span class="text-sm text-gray-600 ml-2">{{ $order->email }}</span>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-700">Address:</span>
                            <div class="text-sm text-gray-600 ml-2 whitespace-pre-line">{{ $order->address }}</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Total -->
            <div class="border-t border-gray-200 mt-8 pt-6">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold text-gray-800">Total Paid</span>
                    <span class="text-xl font-bold text-green-600">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
        
        <!-- What's Next -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">What's Next?</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h2m0 0h2a2 2 0 002-2V7a2 2 0 00-2-2H9m0 0V3m0 2v2"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Order Confirmation</h4>
                    <p class="text-sm text-gray-600">You'll receive an email confirmation shortly with your order details.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Preparation</h4>
                    <p class="text-sm text-gray-600">Your meals are being carefully prepared and packaged by our chefs.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h4 class="font-semibold text-gray-800 mb-2">Delivery</h4>
                    <p class="text-sm text-gray-600">Your order will be delivered within 2-3 business days.</p>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="text-center space-y-4">
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/meals') }}" 
                   class="bg-green-500 text-white px-8 py-3 rounded-lg hover:bg-green-600 transition-colors font-medium">
                    Order More Meals
                </a>
                <a href="{{ route('orders.index') }}" 
                   class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors font-medium">
                    View My Orders
                </a>
                <a href="{{ url('/home') }}" 
                   class="bg-white text-gray-700 border-2 border-gray-300 px-8 py-3 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                    Back to Home
                </a>
            </div>
        </div>
        
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
        {{ session('success') }}
    </div>
@endif

<!-- Logout Form (Hidden) -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<!-- Auto-hide success message -->
<script>
setTimeout(() => {
    const messages = document.querySelectorAll('.fixed.top-4.right-4');
    messages.forEach(message => {
        message.style.opacity = '0';
        setTimeout(() => message.remove(), 300);
    });
}, 5000);
</script>

@endsection