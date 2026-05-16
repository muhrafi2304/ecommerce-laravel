@extends("layouts.app")

@section("title", " | Wishlist")

@section("content")
<main class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-12">
    <h1 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-6 md:mb-8">My Wishlist</h1>

    @if($wishlist && $wishlist->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-gutter">
        @foreach($wishlist as $item)
            @if($item->product)
                <x-product-card :product="$item->product" />
            @endif
        @endforeach
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-12 md:py-16">
        <span class="material-symbols-outlined text-[#cac5d5] text-5xl md:text-6xl mb-4">favorite</span>
        <h2 class="font-semibold text-xl md:text-2xl text-[#e5e2e1] mb-3">Your wishlist is empty</h2>
        <p class="text-[#cac5d5] mb-6 md:mb-8">Save items you love to your wishlist.</p>
        <a href="{{ route("shop") }}" class="inline-block bg-[#e5e2e1] text-[#313030] px-6 md:px-8 py-3 rounded-lg font-medium text-sm hover:bg-[#b7c4ff] hover:text-[#003ec7] transition-all">
            Browse Products
        </a>
    </div>
    @endif
</main>
@endsection