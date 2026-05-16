@extends("layouts.app")

@section("title", " | Home")

@section("content")
<section class="relative h-[870px] w-full flex items-center overflow-hidden bg-surface-container-lowest">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1920&q=80" alt="Premium sneakers" class="w-full h-full object-cover opacity-90" loading="lazy"/>
        <div class="absolute inset-0 bg-gradient-to-r from-background via-background/40 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-container-max mx-auto px-margin-desktop w-full">
        <div class="max-w-2xl">
            <span class="font-label-caps text-label-caps text-primary tracking-[0.2em] mb-4 block">LIMITED RELEASE</span>
            <h1 class="font-display-lg text-display-lg text-on-surface mb-6">AIR MAX 270</h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-lg">Engineered for the next generation.</p>
            <div class="flex gap-4">
                <a href="{{ route("shop") }}" class="bg-on-surface text-surface px-8 py-4 font-label-caps rounded-lg">SHOP NOW</a>
            </div>
        </div>
    </div>
</section>
<section class="max-w-container-max mx-auto px-margin-desktop py-section-gap">
    <h2 class="font-headline-xl text-headline-xl text-on-surface mb-8">Trending Now</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
        @forelse($featuredProducts ?? [] as $product)
            <x-product-card :product="$product" />
        @empty
            <p class="text-on-surface-variant">No products available.</p>
        @endforelse
    </div>
</section>
@endsection
