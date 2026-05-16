{{-- Product Card Component --}}
@props(['product'])

@php
    $hasNewBadge = $product->is_featured ?? false;
    $isLowStock = isset($product->stock) && $product->stock < 10;
    $stockLabel = $isLowStock ? 'Limited' : ($hasNewBadge ? 'New' : null);
    $badgeColor = $isLowStock ? 'bg-[#ffb4aa] text-[#410001]' : 'bg-[#b7c4ff] text-[#003ec7]';
@endphp

<div class="group relative bg-[#121217] border border-[#44464f] hover:border-[#9397a5] hover:scale-[1.02] transition-all duration-300 overflow-hidden rounded-xl">
    {{-- Image Container --}}
    <div class="relative aspect-square overflow-hidden bg-[#211f26]">
        @if($product->thumbnail)
            <img
                src="{{ $product->thumbnail }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover mix-blend-multiply dark:brightness-75 group-hover:scale-110 transition-transform duration-300"
                loading="lazy"
            />
        @else
            <div class="w-full h-full flex items-center justify-center">
                <span class="material-symbols-outlined text-[#cac5d5] text-4xl">image</span>
            </div>
        @endif

        {{-- Badge --}}
        @if($stockLabel)
            <span class="absolute top-3 right-3 {{ $badgeColor }} font-medium text-[10px] px-3 py-1 rounded-full uppercase tracking-wider">
                {{ $stockLabel }}
            </span>
        @endif

        {{-- Hover Actions --}}
        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
            <a href="{{ route('products.show', $product->slug) }}" class="bg-[#e5e2e1] p-3 rounded-full shadow-lg hover:scale-110 transition-transform" title="View Details">
                <span class="material-symbols-outlined text-[#313030]">visibility</span>
            </a>
            <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="bg-[#e5e2e1] p-3 rounded-full shadow-lg hover:scale-110 transition-transform" title="Add to Wishlist">
                    <span class="material-symbols-outlined text-[#313030]">favorite</span>
                </button>
            </form>
            <form action="{{ route('cart.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                <input type="hidden" name="quantity" value="1" />
                <button type="submit" class="bg-[#e5e2e1] p-3 rounded-full shadow-lg hover:scale-110 transition-transform" title="Add to Cart">
                    <span class="material-symbols-outlined text-[#313030]">shopping_cart</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Product Info --}}
    <div class="p-4 md:p-6">
        <p class="font-medium text-[10px] text-[#9397a5] mb-1 uppercase tracking-widest">
            {{ $product->brand->name ?? 'Brand' }}
        </p>
        <h4 class="font-semibold text-base md:text-lg text-[#e5e2e1] mb-2 truncate">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[#dde1ff] transition-colors">
                {{ $product->name }}
            </a>
        </h4>
        <p class="font-semibold text-base md:text-lg text-[#b7c4ff]">
            ${{ number_format($product->price, 2) }}
        </p>
    </div>
</div>