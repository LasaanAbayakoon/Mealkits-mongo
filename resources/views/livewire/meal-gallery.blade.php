<div class="space-y-6">
    {{-- Gallery Header --}}
    <div class="flex justify-between items-center bg-white p-6 rounded-lg shadow">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Meal Gallery</h2>
            <p class="text-gray-600 text-sm">Last updated: {{ $lastUpdated }}</p>
        </div>
        
        <div class="flex items-center space-x-4">
            {{-- Featured Toggle --}}
            <label class="flex items-center">
                <input type="checkbox" 
                       wire:model.live="showFeatured" 
                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <span class="ml-2 text-sm text-gray-700">Featured Only</span>
            </label>
            
            {{-- View Mode Toggle --}}
            <button wire:click="toggleViewMode" 
                    class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">
                @if($viewMode === 'grid')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                @endif
            </button>
            
            {{-- Refresh Button --}}
            <button wire:click="refreshMeals" 
                    class="p-2 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors">
                <svg wire:loading.remove wire:target="refreshMeals" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <div wire:loading wire:target="refreshMeals" class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
            </button>
        </div>
    </div>

    {{-- Real-time Updates Indicator --}}
    <div class="bg-green-50 border-l-4 border-green-400 p-4 text-green-700 text-sm">
        <div class="flex items-center">
            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></div>
            <strong>Live Updates:</strong> This gallery refreshes automatically and responds to real-time changes!
        </div>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading.delay wire:target="showFeatured,toggleViewMode" 
         class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500 mx-auto mb-2"></div>
        <span class="text-blue-700">Updating gallery...</span>
    </div>

    {{-- Gallery Content --}}
    @if($viewMode === 'grid')
        {{-- Grid View --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" wire:loading.remove wire:target="showFeatured,toggleViewMode">
            @forelse($meals as $meal)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-200 transform hover:scale-105">
                    @if($meal->image)
                        <img src="{{ $meal->image }}" alt="{{ $meal->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2 text-gray-800">{{ $meal->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($meal->description, 60) }}</p>
                        
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-2xl font-bold text-green-600">${{ number_format($meal->price, 2) }}</span>
                            @if($meal->price < 20)
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-medium">Featured</span>
                            @endif
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Qty: {{ $meal->quantity ?? 0 }}</span>
                            <livewire:add-to-cart :meal-id="$meal->_id" :key="'gallery-cart-'.$meal->_id" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No meals found</h3>
                    <p class="text-gray-500">{{ $showFeatured ? 'No featured meals available.' : 'No meals available at the moment.' }}</p>
                </div>
            @endforelse
        </div>
    @else
        {{-- List View --}}
        <div class="space-y-4" wire:loading.remove wire:target="showFeatured,toggleViewMode">
            @forelse($meals as $meal)
                <div class="bg-white rounded-lg shadow-md p-6 flex items-center space-x-6 hover:shadow-lg transition-shadow">
                    @if($meal->image)
                        <img src="{{ $meal->image }}" alt="{{ $meal->name }}" class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                    @else
                        <div class="w-24 h-24 bg-gray-200 rounded-lg flex-shrink-0 flex items-center justify-center">
                            <span class="text-gray-500 text-xs">No Image</span>
                        </div>
                    @endif
                    
                    <div class="flex-grow">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold text-xl text-gray-800 mb-2">{{ $meal->name }}</h3>
                                <p class="text-gray-600 mb-3">{{ $meal->description }}</p>
                                <div class="flex items-center space-x-4">
                                    <span class="text-2xl font-bold text-green-600">${{ number_format($meal->price, 2) }}</span>
                                    <span class="text-sm text-gray-500">Quantity: {{ $meal->quantity ?? 0 }}</span>
                                    @if($meal->price < 20)
                                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Featured</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex-shrink-0">
                                <livewire:add-to-cart :meal-id="$meal->_id" :key="'list-cart-'.$meal->_id" />
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No meals found</h3>
                    <p class="text-gray-500">{{ $showFeatured ? 'No featured meals available.' : 'No meals available at the moment.' }}</p>
                </div>
            @endforelse
        </div>
    @endif

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $meals->links() }}
    </div>

    {{-- Auto-refresh Script --}}
    <script>
        // Auto-refresh every 30 seconds for demo
        setInterval(function() {
            Livewire.dispatch('refreshGallery');
        }, {{ $refreshInterval }});
    </script>
</div>
