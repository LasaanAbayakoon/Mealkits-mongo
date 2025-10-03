@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50">
    <!-- Header -->
    <div class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Order Management</h1>
                    <p class="text-gray-600 mt-1">View and monitor all customer orders</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">All Orders ({{ $orders->total() }})</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">Order ID</th>
                            <th class="px-6 py-3">Customer</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Items</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                #{{ $order->order_id ?? $order->_id }}
                            </td>
                            <td class="px-6 py-4">{{ $order->user ? $order->user->name : 'Deleted User' }}</td>
                            <td class="px-6 py-4">{{ $order->user ? $order->user->email : 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $order->orderItems->count() }} items</td>
                            <td class="px-6 py-4 font-semibold">${{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <button onclick="viewOrder('{{ $order->_id }}')" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition-colors">
                                    View Details
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                No orders found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div id="orderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-10 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Order Details</h3>
                <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div id="orderDetails" class="space-y-6">
                <!-- Order details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
async function viewOrder(orderId) {
    try {
        const response = await fetch(`/admin/orders/${orderId}/view`);
        const data = await response.json();
        
        if (data.success) {
            document.getElementById('orderDetails').innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Information -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-3">Customer Information</h4>
                        <p><strong>Name:</strong> ${data.order.user.name}</p>
                        <p><strong>Email:</strong> ${data.order.user.email}</p>
                        <p><strong>Phone:</strong> ${data.order.phone || 'N/A'}</p>
                    </div>
                    
                    <!-- Delivery Address -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-3">Delivery Address</h4>
                        <p>${data.order.address}</p>
                        <p>${data.order.city}, ${data.order.state} ${data.order.postal_code}</p>
                        <p>${data.order.country}</p>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-3">Order Items</h4>
                    <div class="space-y-2">
                        ${data.order.order_items.map(item => `
                            <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                <div>
                                    <span class="font-medium">${item.meal.meal_name}</span>
                                    <span class="text-gray-600 ml-2">x${item.quantity}</span>
                                </div>
                                <div class="text-right">
                                    <p>$${(item.price * item.quantity).toFixed(2)}</p>
                                    <p class="text-xs text-gray-500">$${item.price} each</p>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-300">
                        <div class="flex justify-between items-center font-semibold text-lg">
                            <span>Total Amount:</span>
                            <span>$${data.order.total_amount}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Order Status -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-3">Order Status</h4>
                    <p><strong>Status:</strong> <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">${data.order.status}</span></p>
                    <p><strong>Order Date:</strong> ${new Date(data.order.created_at).toLocaleDateString()}</p>
                </div>
            `;
            
            document.getElementById('orderModal').classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error loading order details:', error);
        alert('Error loading order details. Please try again.');
    }
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('orderModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderModal();
    }
});
</script>
@endsection