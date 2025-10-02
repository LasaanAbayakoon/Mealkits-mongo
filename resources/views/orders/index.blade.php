@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-100 to-green-200 py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold text-green-700 mb-4">My Orders</h1>
            <p class="text-xl text-gray-600">Track your meal kit orders and delivery status</p>
        </div>
    </div>

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/home') }}" class="text-2xl font-bold text-green-600">MealKits</a>
            <div class="space-x-6">
                <a href="{{ url('/home') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Home</a>
                <a href="{{ url('/meals') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Meals</a>
                <a href="{{ url('/cart') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Cart</a>
                <a href="{{ url('/my-orders') }}" class="text-lg text-green-600 font-semibold">My Orders</a>
                @if(auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="text-lg text-blue-600 hover:text-blue-800 transition font-semibold">Admin</a>
                @endif
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Orders Content -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Order #{{ substr($order->_id, -8) }}</h3>
                                <p class="text-gray-600">Placed on {{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold text-green-600">${{ number_format($order->total_amount, 2) }}</p>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                    @elseif($order->status === 'completed') bg-green-100 text-green-800
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($order->status ?? 'pending') }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-800 mb-3">Order Items:</h4>
                            <div class="grid gap-3">
                                @foreach($order->orderItems as $item)
                                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded">
                                        <div class="flex items-center space-x-3">
                                            @if($item->meal && $item->meal->image)
                                                <img src="{{ $item->meal->image }}" alt="{{ $item->meal->name }}" class="w-12 h-12 rounded object-cover">
                                            @else
                                                <div class="w-12 h-12 bg-green-100 rounded flex items-center justify-center">
                                                    <span class="text-green-600 font-semibold text-xs">{{ substr($item->meal->name ?? 'Meal', 0, 2) }}</span>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-medium text-gray-800">{{ $item->meal->name ?? 'Meal' }}</p>
                                                <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-gray-800">${{ number_format($item->price * $item->quantity, 2) }}</p>
                                            <p class="text-sm text-gray-600">${{ number_format($item->price, 2) }} each</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="border-t pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm text-gray-600"><strong>Delivery Address:</strong></p>
                                    <p class="text-sm text-gray-800">{!! nl2br(e($order->address)) !!}</p>
                                </div>
                                <div class="space-x-3">
                                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-sm" 
                                            onclick="window.location='{{ route('order.confirmation', $order->_id) }}'">
                                        View Details
                                    </button>
                                    @if($order->status === 'pending')
                                        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-sm">
                                            Cancel Order
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="bg-white rounded-xl shadow-lg p-12 max-w-md mx-auto">
                    <div class="text-6xl mb-6">📦</div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6">No Orders Yet</h3>
                    <p class="text-gray-600 leading-relaxed mb-8">You haven't placed any orders yet. Browse our delicious meals and place your first order!</p>
                    <a href="{{ url('/meals') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-medium">
                        Browse Meals
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Logout Form (Hidden) -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
@endsection