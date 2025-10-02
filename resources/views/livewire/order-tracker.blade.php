<div class="space-y-6">
    {{-- Header Section --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Order Tracker</h2>
                <p class="text-gray-600 text-sm">Real-time order tracking • Last updated: {{ $lastUpdated }}</p>
            </div>
            
            <div class="flex items-center space-x-4">
                {{-- Active Orders Badge --}}
                @if($activeOrdersCount > 0)
                    <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $activeOrdersCount }} Active {{ Str::plural('Order', $activeOrdersCount) }}
                    </div>
                @endif
                
                {{-- Refresh Button --}}
                <button wire:click="refreshTracking" 
                        class="p-2 rounded-lg bg-green-500 text-white hover:bg-green-600 transition-colors">
                    <svg wire:loading.remove wire:target="refreshTracking" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <div wire:loading wire:target="refreshTracking" class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
                </button>
            </div>
        </div>

        {{-- Status Update Flash Message --}}
        @if(session('status-updated'))
            <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('status-updated') }}
                </div>
            </div>
        @endif

        {{-- Real-time Updates Indicator --}}
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 text-blue-700 text-sm">
            <div class="flex items-center">
                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse mr-2"></div>
                <strong>Live Tracking:</strong> Order status updates automatically every {{ $refreshInterval/1000 }} seconds
                @if($orderDetails && $estimatedDelivery)
                    • Estimated delivery: {{ $estimatedDelivery->format('g:i A') }}
                @endif
            </div>
        </div>
    </div>

    {{-- Order Selection --}}
    @if($userOrders->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Orders</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($userOrders as $order)
                    <div wire:click="selectOrder('{{ $order->_id }}')"
                         class="border rounded-lg p-4 cursor-pointer transition-all hover:shadow-md {{ $selectedOrderId === $order->_id ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300' }}">
                        
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-sm font-medium text-gray-800">
                                Order #{{ substr($order->_id, -8) }}
                            </span>
                            <span class="text-xs px-2 py-1 rounded-full 
                                {{ ($order->status === 'delivered') ? 'bg-green-100 text-green-800' : 
                                   (($order->status === 'cancelled') ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($order->status ?? 'pending') }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-2">
                            Total: ${{ number_format($order->total, 2) }}
                        </p>
                        
                        <p class="text-xs text-gray-500">
                            {{ $order->created_at->format('M j, Y g:i A') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Tracking Details --}}
    @if($orderDetails)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="text-xl font-semibold text-gray-800">
                        Order #{{ substr($orderDetails->_id, -8) }}
                    </h3>
                    <p class="text-gray-600">Placed on {{ $orderDetails->created_at->format('M j, Y \a\t g:i A') }}</p>
                </div>
                
                <div class="text-right">
                    <p class="text-2xl font-bold text-green-600">${{ number_format($orderDetails->total, 2) }}</p>
                    @if($orderDetails->status !== 'delivered' && $orderDetails->status !== 'cancelled')
                        <button wire:click="simulateStatusUpdate" 
                                class="mt-2 px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 transition-colors">
                            Simulate Update
                        </button>
                    @endif
                </div>
            </div>

            {{-- Progress Timeline --}}
            <div class="relative">
                <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                
                @foreach($trackingHistory as $index => $step)
                    <div class="relative flex items-start mb-8 last:mb-0">
                        {{-- Status Icon --}}
                        <div class="relative z-10 flex items-center justify-center w-12 h-12 rounded-full 
                            {{ $step['completed'] ? 'bg-green-500' : ($step['current'] ? 'bg-blue-500' : 'bg-gray-300') }} 
                            {{ $step['current'] ? 'ring-4 ring-blue-200' : '' }}">
                            
                            @if($step['completed'])
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            @elseif($step['current'])
                                <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                            @else
                                <div class="w-3 h-3 bg-white rounded-full"></div>
                            @endif
                        </div>
                        
                        {{-- Status Content --}}
                        <div class="ml-4 flex-grow">
                            <div class="flex justify-between items-center">
                                <h4 class="text-lg font-medium {{ $step['completed'] ? 'text-green-800' : ($step['current'] ? 'text-blue-800' : 'text-gray-500') }}">
                                    {{ $step['label'] }}
                                </h4>
                                
                                @if($step['completed'] || $step['current'])
                                    <span class="text-sm text-gray-500">
                                        {{ $step['timestamp']->format('g:i A') }}
                                    </span>
                                @endif
                            </div>
                            
                            <p class="text-gray-600 mt-1">{{ $step['description'] }}</p>
                            
                            @if($step['current'] && $step['status'] === 'preparing')
                                <div class="mt-2 flex items-center">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-500 mr-2"></div>
                                    <span class="text-sm text-blue-600">In progress...</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Order Items --}}
            @if($orderDetails->orderItems && count($orderDetails->orderItems) > 0)
                <div class="mt-8 pt-6 border-t">
                    <h4 class="font-semibold text-gray-800 mb-4">Order Items</h4>
                    
                    <div class="space-y-3">
                        @foreach($orderDetails->orderItems as $item)
                            <div class="flex justify-between items-center py-2 px-4 bg-gray-50 rounded-lg">
                                <div>
                                    <span class="font-medium">{{ $item['meal_name'] ?? 'Item' }}</span>
                                    <span class="text-gray-500 ml-2">× {{ $item['quantity'] ?? 1 }}</span>
                                </div>
                                <span class="font-semibold">${{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @else
        {{-- No Order Selected --}}
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            
            @auth
                @if($userOrders->count() > 0)
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Select an Order to Track</h3>
                    <p class="text-gray-500">Choose an order from above to view detailed tracking information.</p>
                @else
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Orders Found</h3>
                    <p class="text-gray-500 mb-4">You don't have any orders to track yet.</p>
                    <a href="{{ route('dashboard') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                        Start Shopping
                    </a>
                @endif
            @else
                <h3 class="text-lg font-medium text-gray-900 mb-2">Please Log In</h3>
                <p class="text-gray-500 mb-4">You need to be logged in to track your orders.</p>
                <a href="{{ route('login') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                    Log In
                </a>
            @endauth
        </div>
    @endif

    {{-- Auto-refresh Script --}}
    <script>
        // Auto-refresh tracking every interval
        setInterval(function() {
            if (@json($selectedOrderId)) {
                Livewire.dispatch('refresh-tracker');
            }
        }, @json($refreshInterval));

        // Listen for order updates from other components
        document.addEventListener('livewire:init', () => {
            Livewire.on('order-placed', (event) => {
                Livewire.dispatch('refresh-tracker');
            });
        });
    </script>
</div>
