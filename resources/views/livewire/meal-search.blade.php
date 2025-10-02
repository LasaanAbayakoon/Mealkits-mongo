<div class="bg-white rounded-lg shadow-lg p-6">
    {{-- Search and Filter Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Search & Filter Meals</h2>
        
        {{-- Search Input --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
            <div class="col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Meals</label>
                <input type="text" 
                       wire:model.live="search" 
                       placeholder="Search by name or description..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label for="minPrice" class="block text-sm font-medium text-gray-700 mb-1">Min Price ($)</label>
                <input type="number" 
                       wire:model.live="minPrice" 
                       step="0.01"
                       placeholder="0.00"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            
            <div>
                <label for="maxPrice" class="block text-sm font-medium text-gray-700 mb-1">Max Price ($)</label>
                <input type="number" 
                       wire:model.live="maxPrice" 
                       step="0.01"
                       placeholder="100.00"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        {{-- Sorting and Results --}}
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">Sort by:</span>
                <button wire:click="sortBy('name')" 
                        class="px-3 py-1 text-sm rounded {{ $sortBy === 'name' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Name
                    @if($sortBy === 'name')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </button>
                <button wire:click="sortBy('price')" 
                        class="px-3 py-1 text-sm rounded {{ $sortBy === 'price' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Price
                    @if($sortBy === 'price')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </button>
            </div>
            
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">{{ $resultsCount }} results found</span>
                <button wire:click="clearFilters" 
                        class="px-3 py-2 bg-gray-500 text-white rounded text-sm hover:bg-gray-600 transition-colors">
                    Clear Filters
                </button>
            </div>
        </div>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading class="flex items-center justify-center py-4">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
        <span class="ml-2 text-gray-600">Searching...</span>
    </div>

    {{-- Results Grid --}}
    <div wire:loading.remove class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($meals as $meal)
            <div class="border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200">
                @if($meal->image)
                    <img src="{{ $meal->image }}" alt="{{ $meal->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">No Image</span>
                    </div>
                @endif
                
                <div class="p-4">
                    <h3 class="font-semibold text-lg mb-2">{{ $meal->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $meal->description }}</p>
                    
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-green-600">${{ number_format($meal->price, 2) }}</span>
                        <span class="text-sm text-gray-500">Qty: {{ $meal->quantity ?? 0 }}</span>
                    </div>
                    
                    <div class="mt-3 flex space-x-2">
                        <button class="flex-1 bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600 transition-colors text-sm">
                            View Details
                        </button>
                        <livewire:add-to-cart :meal-id="$meal->_id" :key="'cart-'.$meal->_id" />
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-8">
                <div class="text-gray-500 text-lg mb-2">No meals found</div>
                <p class="text-gray-400">Try adjusting your search criteria or clearing filters.</p>
            </div>
        @endforelse
    </div>

    {{-- Real-time Update Indicator --}}
    @if($search || $minPrice || $maxPrice)
        <div class="mt-6 p-3 bg-blue-50 border-l-4 border-blue-400 text-blue-700 text-sm">
            <strong>Live Search Active:</strong> Results update automatically as you type!
        </div>
    @endif
</div>
