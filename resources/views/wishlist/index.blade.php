@extends("layouts.app")

@section("title", " | Wishlist")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <h1 class="font-headline-xl text-headline-xl text-on-surface mb-8">My Wishlist</h1>

    @if($wishlistItems && $wishlistItems->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
        @foreach($wishlistItems as $item)
            @if($item->product)
                <x-product-card :product="$item->product" />
            @endif
        @endforeach
    </div>
    @else
    <div class="text-center py-16">
        <span class="material-symbols-outlined text-on-surface-variant text-6xl mb-4">favorite</span>
        <h2 class="font-headline-md text-headline-md text-on-surface mb-4">Your wishlist is empty</h2>
        <p class="text-on-surface-variant mb-8">Save items you love to your wishlist.</p>
        <a href="{{ route("shop") }}" class="inline-block bg-on-surface text-surface px-8 py-4 rounded-lg font-label-caps text-label-caps hover:bg-primary transition-all">Browse Products</a>
    </div>
    @endif
</main>
@endsection
