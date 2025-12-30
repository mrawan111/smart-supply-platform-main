<div>
    <div>
  <div class="mb-8">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-black text-gray-900">{{ translate_inc('medical_products') }} 💊</h2>
        <p class="text-gray-600">{{ translate_inc('approved_medical_supplies') }}</p>
      </div>
      <a href="/customer/products" wire:navigate class="text-purple-600 hover:text-purple-700 font-bold text-sm flex items-center gap-2">
        {{ translate_inc('view_all') }}
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      @foreach($medicalProducts as $product)
      <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover-lift cursor-pointer">
        <div class="relative">
          <div class="h-48 bg-gradient-to-br from-blue-50 to-indigo-50 flex items-center justify-center p-6">
            @if($product->product_image)
            <img src="{{ url_storage($product->product_image) }}" alt="{{ localize($product->product_name) }}" class="w-32 h-32 object-contain">
            @else
            <svg class="w-32 h-32 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
            </svg>
            @endif
          </div>
          <span class="absolute top-3 right-3 px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">
            {{ translate_inc('available') }}
          </span>
          
          <!-- Wishlist Button with Wire:Click -->
          <button 
            wire:click="addToWishlist('{{ $product->unique_row_id }}', '{{ $product->product_id }}')"
            class="absolute top-3 left-3 p-2 bg-white rounded-full shadow-md hover:bg-red-50 transition-all"
            wire:loading.attr="disabled"
            wire:target="addToWishlist('{{ $product->unique_row_id }}', '{{ $product->product_id }}')">
            <svg class="w-5 h-5 text-gray-400 hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
          </button>
        </div>
        
        <div class="p-5">
          <div class="flex items-center gap-2 mb-2">
            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-semibold">
              {{ localize($product->category_name ?? '') }}
            </span>
          </div>
          <h3 class="text-lg font-black text-gray-900 mb-1">{{ localize($product->product_name) }}</h3>
          <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ localize($product->product_description) }}</p>
          
          <div class="flex items-center gap-1 mb-3">
            <span class="text-yellow-500 text-sm">★★★★★</span>
            <span class="text-xs text-gray-500">({{ rand(50, 300) }})</span>
          </div>
          
          <div class="flex items-center justify-between mb-4">
            <div>
              <span class="text-2xl font-black text-blue-600 block">
                {{ number_format($product->product_price, 0) }} {{ translate_inc('currency') }}
              </span>
            </div>
          </div>
          
          <!-- Add to Cart Button with Wire:Click -->
          <button 
            wire:click="addToCart('{{ $product->unique_row_id }}', '{{ $product->product_id }}', 1)"
            class="w-full px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
            wire:loading.attr="disabled"
            wire:target="addToCart('{{ $product->unique_row_id }}', '{{ $product->product_id }}', 1)">
            
            <!-- Loading Spinner -->
            <span wire:loading wire:target="addToCart('{{ $product->unique_row_id }}', '{{ $product->product_id }}', 1)">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
            </span>
            
            <!-- Cart Icon -->
            <span wire:loading.remove wire:target="addToCart('{{ $product->unique_row_id }}', '{{ $product->product_id }}', 1)">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
            </span>
            
            {{ translate_inc('add_to_cart') }}
          </button>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<!-- Notification Toast (Add this at the bottom of your layout or component) -->
<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('notify', (event) => {
        const data = event[0] || event;
        const type = data.type || 'info';
        const message = data.message || '';
        
        // You can use your preferred notification library here
        // Example with basic alert (replace with toast library like Toastr, SweetAlert, etc.)
        if (type === 'success') {
            alert('✓ ' + message);
        } else if (type === 'error') {
            alert('✗ ' + message);
        }
    });
});
</script>
</div>