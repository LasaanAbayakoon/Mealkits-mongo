<div>
    @if($isInCart)
        <button wire:click="removeFromCart" 
                class="bg-red-500 text-white py-2 px-3 rounded text-sm hover:bg-red-600 transition-colors flex items-center justify-center"
                title="Remove from cart">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            Remove
        </button>
    @else
        <div class="flex items-center space-x-2">
            <input type="number" 
                   wire:model="quantity" 
                   min="1" 
                   max="10"
                   class="w-16 px-2 py-1 border border-gray-300 rounded text-sm focus:ring-1 focus:ring-blue-500 focus:border-transparent">
            
            <button wire:click="addToCart" 
                    wire:loading.attr="disabled"
                    wire:target="addToCart"
                    class="bg-green-500 text-white py-2 px-3 rounded text-sm hover:bg-green-600 transition-colors flex items-center justify-center disabled:opacity-50"
                    title="Add to cart">
                
                <div wire:loading wire:target="addToCart" class="animate-spin rounded-full h-3 w-3 border-b-2 border-white mr-1"></div>
                
                <svg wire:loading.remove wire:target="addToCart" class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.1 5H17M9 19v-6a2 2 0 00-2-2H5m2 8h.01M19 19h.01"></path>
                </svg>
                
                <span wire:loading.remove wire:target="addToCart">Add</span>
                <span wire:loading wire:target="addToCart">Adding...</span>
            </button>
        </div>
    @endif
</div>
