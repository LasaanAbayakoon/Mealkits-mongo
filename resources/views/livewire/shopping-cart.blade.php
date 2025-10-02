<div class="bg-white rounded-lg shadow-lg">
    {{-- Cart Header --}}
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800">Shopping Cart</h2>
            <div class="flex items-center space-x-4">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $itemCount }} {{ $itemCount === 1 ? 'item' : 'items' }}
                </span>
                @if(!empty($cartItems))
                    <button wire:click="clearCart" 
                            wire:confirm="Are you sure you want to clear your cart?"
                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                        Clear Cart
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Cart Items --}}
    <div class="p-6">
        @if(empty($cartItems))
            {{-- Empty Cart State --}}
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.1 5H17M9 19v-6a2 2 0 00-2-2H5m2 8h.01M19 19h.01"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Your cart is empty</h3>
                <p class="text-gray-500 mb-6">Add some delicious meals to get started!</p>
                <a href="{{ route('meals.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                    Browse Meals
                </a>
            </div>
        @else
            {{-- Loading Indicator --}}
            <div wire:loading wire:target="updateQuantity,removeItem,clearCart" 
                 class="fixed inset-0 bg-black bg-opacity-25 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                    <span class="text-gray-700">Updating cart...</span>
                </div>
            </div>

            {{-- Cart Items List --}}
            <div class="space-y-4" wire:loading.remove wire:target="updateQuantity,removeItem,clearCart">
                @foreach($cartItems as $index => $item)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        {{-- Meal Image --}}
                        @if(isset($item['image']) && $item['image'])
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-16 bg-gray-300 rounded-lg flex items-center justify-center">
                                <span class="text-gray-500 text-xs">No Image</span>
                            </div>
                        @endif
                        
                        {{-- Item Details --}}
                        <div class="flex-grow">
                            <h4 class="font-semibold text-gray-800">{{ $item['name'] ?? 'Unknown Meal' }}</h4>
                            <p class="text-sm text-gray-600">${{ number_format($item['price'] ?? 0, 2) }} each</p>
                        </div>
                        
                        {{-- Quantity Controls --}}
                        <div class="flex items-center space-x-2">
                            <button wire:click="updateQuantity({{ $index }}, {{ max(1, ($item['quantity'] ?? 1) - 1) }})"
                                    class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300 transition-colors"
                                    {{ ($item['quantity'] ?? 1) <= 1 ? 'disabled' : '' }}>
                                <span class="text-gray-600">-</span>
                            </button>
                            
                            <span class="w-8 text-center font-medium">{{ $item['quantity'] ?? 1 }}</span>
                            
                            <button wire:click="updateQuantity({{ $index }}, {{ ($item['quantity'] ?? 1) + 1 }})"
                                    class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300 transition-colors">
                                <span class="text-gray-600">+</span>
                            </button>
                        </div>
                        
                        {{-- Item Total --}}
                        <div class="text-right">
                            <span class="font-semibold text-gray-800">
                                ${{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}
                            </span>
                        </div>
                        
                        {{-- Remove Button --}}
                        <button wire:click="removeItem({{ $index }})"
                                wire:confirm="Remove this item from cart?"
                                class="text-red-500 hover:text-red-700 p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Cart Summary --}}
            <div class="mt-8 border-t pt-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <span class="text-lg text-gray-600">Total Items: {{ $itemCount }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-gray-800">${{ number_format($totalAmount, 2) }}</span>
                        <p class="text-gray-500 text-sm">Total Amount</p>
                    </div>
                </div>

                {{-- Checkout Button --}}
                <div class="flex space-x-3">
                    <button wire:click="proceedToCheckout"
                            class="flex-1 bg-blue-500 text-white py-3 px-6 rounded-lg font-medium hover:bg-blue-600 transition-colors">
                        Proceed to Checkout
                    </button>
                    <button wire:click="saveForLater"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                        Save for Later
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- Real-time Updates Indicator --}}
    <div class="px-6 pb-4">
        <div class="text-xs text-gray-500 flex items-center">
            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></div>
            Cart updates in real-time
        </div>
    </div>
</div>
