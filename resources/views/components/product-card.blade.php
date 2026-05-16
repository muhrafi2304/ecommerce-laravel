{{-- Product Card Component --}}
@props(['product'])

@php
    $hasNewBadge = $product->is_featured ?? false;
    $isLowStock = isset($product->stock) && $product->stock < 10;
    $stockLabel = $isLowStock ? 'Limited' : ($hasNewBadge ? 'New' : null);
    $badgeColor = $isLowStock ? 'bg-secondary' : 'bg-primary';
@endphp

<div class="group relative bg-surface dark:bg-inverse-surface border border-transparent hover:border-outline-variant/30 hover:scale-[1.02] transition-all duration-300 overflow-hidden rounded-xl">
    {{-- Image Container --}}
    <div class="relative aspect-square overflow-hidden bg-surface-container-highest">
        @if($product->thumbnail)
            <img 
                src="{{ $product->thumbnail }}" 
                alt="{{ $product->name }}" 
                class="w-full h-full object-cover mix-blend-multiply group-hover:scale-110 transition-transform duration-300"
                loading="lazy"
            />
        @else
            <div class="w-full h-full flex items-center justify-center">
                <span class="material-symbols-outlined text-on-surface-variant text-4xl">image</span>
            </div>
        @endif

        {{-- Badge --}}
        @if($stockLabel)
            <span class="absolute top-4 right-4 {{ $badgeColor }} text-white font-label-caps text-[10px] px-3 py-1 rounded-full uppercase">
                {{ $stockLabel }}
            </span>
        @endif

        {{-- Hover Actions --}}
        <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
            <a href="{{ route('shop.show', $product->slug) }}" class="bg-white p-3 rounded-full shadow-lg hover:scale-110 transition-transform" title="View Details">
                <span class="material-symbols-outlined text-black">visibility</span>
            </a>
            <form action="{{ route('wishlist.store', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="bg-white p-3 rounded-full shadow-lg hover:scale-110 transition-transform" title="Add to Wishlist">
                    <span class="material-symbols-outlined text-black">favorite</span>
                </button>
            </form>
            <form action="{{ route('cart.store', $product->id) }}" method="POST">
                @csrf
                <input type="hidden" name="quantity" value="1" />
                <button type="submit" class="bg-white p-3 rounded-full shadow-lg hover:scale-110 transition-transform" title="Add to Cart">
                    <span class="material-symbols-outlined text-black">shopping_cart</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Product Info --}}
    <div class="p-6">
        <p class="font-label-caps text-[10px] text-outline mb-1 uppercase tracking-widest">
            {{ $product->brand->name ?? 'Brand' }}
        </p>
        <h4 class="font-headline-md text-headline-md text-on-surface dark:text-inverse-on-surface mb-2 truncate">
            <a href="{{ route('shop.show', $product->slug) }}" class="hover:text-primary transition-colors">
                {{ $product->name }}
            </a>
        </h4>
        <p class="font-headline-md text-headline-md text-primary">
            ${{ number_format($product->price, 2) }}
        </p>
    </div>
</div>
