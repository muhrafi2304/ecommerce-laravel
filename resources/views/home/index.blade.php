@extends("layouts.app")

@section("title", " | Home")

@section("content")
{{-- Hero Section --}}
<section class="relative w-full min-h-[70vh] md:min-h-[80vh] lg:min-h-[870px] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1920&q=80" alt="Premium sneakers" class="w-full h-full object-cover opacity-90 dark:brightness-75" loading="lazy"/>
        <div class="absolute inset-0 bg-gradient-to-r from-[#141316] via-[#141316]/40 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full py-12">
        <div class="max-w-xl">
            <span class="inline-block font-medium text-xs text-[#b7c4ff] tracking-[0.2em] mb-4 uppercase">Limited Release</span>
            <h1 class="font-bold text-4xl md:text-5xl lg:text-7xl text-[#e5e2e1] mb-4 md:mb-6 leading-tight">AIR MAX 270</h1>
            <p class="text-base md:text-lg text-[#cac5d5] mb-6 md:mb-10 max-w-md">Engineered for the next generation.</p>
            <a href="{{ route("shop") }}" class="inline-block bg-[#e5e2e1] text-[#313030] px-6 md:px-8 py-3 md:py-4 font-medium text-sm rounded-lg hover:bg-[#b7c4ff] hover:text-[#003ec7] transition-all">SHOP NOW</a>
        </div>
    </div>
</section>

{{-- Featured Products --}}
<section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12 md:py-section-gap">
    <h2 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-6 md:mb-8">Trending Now</h2>
    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-gutter">
        @forelse($featuredProducts ?? [] as $product)
            <x-product-card :product="$product" />
        @empty
            <div class="col-span-full text-center py-12">
                <span class="material-symbols-outlined text-[#cac5d5] text-5xl mb-4">inventory_2</span>
                <p class="text-[#cac5d5]">No products available.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection