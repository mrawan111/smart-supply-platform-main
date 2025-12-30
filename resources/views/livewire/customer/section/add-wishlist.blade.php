<div>
@if($showAsButton)
    {{-- Button style with text --}}
    <button 
        wire:click.prevent="toggleWishlist" 
        class="{{ $buttonClass }}"
        @if($disabled) disabled @endif
    >
        <svg 
            class="{{ $iconClass }} {{ $isInWishlist ? $iconColorActive : $iconColorDefault }}" 
            fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        {{ $isInWishlist ? translate_inc('remove_from_wishlist') : $buttonText }}
    </button>
@else
    {{-- Icon only style --}}
    <button 
        wire:click.prevent="toggleWishlist" 
        class="{{ $buttonClass }}"
        @if($disabled) disabled @endif
        title="{{ $isInWishlist ? translate_inc('remove_from_wishlist') : translate_inc('add_to_wishlist') }}"
    >
        <svg 
            class="{{ $iconClass }} {{ $isInWishlist ? $iconColorActive : $iconColorDefault }}" 
            fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
    </button>
@endif
</div>
