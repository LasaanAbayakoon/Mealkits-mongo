<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OrderTracker extends Component
{
    public $selectedOrderId = null;
    public $orderDetails = null;
    public $trackingHistory = [];
    public $refreshInterval = 10000; // 10 seconds for real-time tracking
    public $lastUpdated;
    public $activeOrdersCount = 0;

    // Order status options for simulation
    public $statusOptions = [
        'pending' => 'Order Received',
        'confirmed' => 'Order Confirmed',
        'preparing' => 'Preparing Meal',
        'ready' => 'Ready for Pickup',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled'
    ];

    public function mount()
    {
        $this->lastUpdated = now()->format('g:i A');
        $this->refreshActiveOrdersCount();
        
        // Auto-select the most recent order if any
        if (Auth::check()) {
            $recentOrder = Order::where('user_id', Auth::id())
                              ->orderBy('created_at', 'desc')
                              ->first();
            
            if ($recentOrder) {
                $this->selectedOrderId = $recentOrder->_id;
                $this->loadOrderDetails();
            }
        }
    }

    public function refreshActiveOrdersCount()
    {
        if (Auth::check()) {
            $this->activeOrdersCount = Order::where('user_id', Auth::id())
                                           ->whereNotIn('status', ['delivered', 'cancelled'])
                                           ->count();
        }
    }

    public function selectOrder($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->loadOrderDetails();
    }

    public function loadOrderDetails()
    {
        if (!$this->selectedOrderId || !Auth::check()) {
            $this->orderDetails = null;
            $this->trackingHistory = [];
            return;
        }

        $order = Order::with('orderItems')->find($this->selectedOrderId);
        
        if (!$order || $order->user_id !== Auth::id()) {
            $this->orderDetails = null;
            $this->trackingHistory = [];
            return;
        }

        $this->orderDetails = $order;
        $this->generateTrackingHistory($order);
        $this->lastUpdated = now()->format('g:i A');
    }

    private function generateTrackingHistory($order)
    {
        $baseTime = $order->created_at;
        $currentStatus = $order->status ?? 'pending';
        
        $this->trackingHistory = [];
        
        // Generate realistic tracking timeline
        $statusFlow = ['pending', 'confirmed', 'preparing', 'ready', 'delivered'];
        $currentIndex = array_search($currentStatus, $statusFlow) ?: 0;
        
        foreach ($statusFlow as $index => $status) {
            $isCompleted = $index <= $currentIndex;
            $isCurrent = $index === $currentIndex;
            
            // Calculate realistic timestamps
            $timestamp = $baseTime->addMinutes($index * 15);
            
            $this->trackingHistory[] = [
                'status' => $status,
                'label' => $this->statusOptions[$status],
                'completed' => $isCompleted,
                'current' => $isCurrent,
                'timestamp' => $timestamp,
                'description' => $this->getStatusDescription($status, $isCompleted)
            ];
        }
    }

    private function getStatusDescription($status, $isCompleted)
    {
        $descriptions = [
            'pending' => $isCompleted ? 'Your order has been received and is being processed.' : 'Waiting for order confirmation...',
            'confirmed' => $isCompleted ? 'Order confirmed! Our kitchen team has been notified.' : 'Order will be confirmed shortly',
            'preparing' => $isCompleted ? 'Our chefs are preparing your delicious meal with care.' : 'Meal preparation will begin soon',
            'ready' => $isCompleted ? 'Your meal is ready for pickup or delivery!' : 'Meal will be ready for pickup soon',
            'delivered' => $isCompleted ? 'Order delivered successfully. Enjoy your meal!' : 'Order will be delivered to you'
        ];

        return $descriptions[$status] ?? 'Status update';
    }

    public function simulateStatusUpdate()
    {
        if (!$this->orderDetails) return;

        $statusFlow = ['pending', 'confirmed', 'preparing', 'ready', 'delivered'];
        $currentIndex = array_search($this->orderDetails->status, $statusFlow);
        
        if ($currentIndex !== false && $currentIndex < count($statusFlow) - 1) {
            $nextStatus = $statusFlow[$currentIndex + 1];
            
            // Update the order status in database
            $this->orderDetails->update(['status' => $nextStatus]);
            $this->orderDetails->refresh();
            
            // Reload tracking history
            $this->loadOrderDetails();
            
            // Show success message
            session()->flash('status-updated', 'Order status updated to: ' . $this->statusOptions[$nextStatus]);
        }
    }

    public function refreshTracking()
    {
        $this->loadOrderDetails();
        $this->refreshActiveOrdersCount();
        $this->dispatch('tracking-refreshed');
    }

    #[On('order-updated')]
    public function handleOrderUpdate()
    {
        $this->refreshTracking();
    }

    #[On('refresh-tracker')]
    public function handleRefreshTracker()
    {
        $this->refreshTracking();
    }

    public function getEstimatedDelivery()
    {
        if (!$this->orderDetails) return null;
        
        $status = $this->orderDetails->status;
        $created = $this->orderDetails->created_at;
        
        $estimatedMinutes = [
            'pending' => 45,
            'confirmed' => 40,
            'preparing' => 30,
            'ready' => 10,
            'delivered' => 0
        ];
        
        $minutes = $estimatedMinutes[$status] ?? 45;
        return $created->addMinutes($minutes);
    }

    public function render()
    {
        $userOrders = collect();
        
        if (Auth::check()) {
            $userOrders = Order::where('user_id', Auth::id())
                             ->orderBy('created_at', 'desc')
                             ->limit(10)
                             ->get();
        }
        
        return view('livewire.order-tracker', [
            'userOrders' => $userOrders,
            'estimatedDelivery' => $this->getEstimatedDelivery()
        ]);
    }
}
