@extends("layouts.app")

@section("title", " | {{ $product->name ?? 'Product' }}")

@section("content")
<main class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-12">
    {{-- Breadcrumb --}}
    <nav class="mb-6 md:mb-8">
        <ol class="flex items-center gap-2 text-sm">
            <li><a href="{{ route("home") }}" class="text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Home</a></li>
            <li class="text-[#44464f]">/</li>
            <li><a href="{{ route("shop") }}" class="text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Shop</a></li>
            <li class="text-[#44464f]">/</li>
            <li class="text-[#e5e2e1]">{{ $product->name ?? "Product" }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-gutter">
        {{-- Product Image --}}
        <div class="lg:col-span-7">
            <div class="bg-[#121217] border border-[#44464f] rounded-xl overflow-hidden aspect-[4/5] flex items-center justify-center p-6 md:p-8">
                @if($product && $product->thumbnail)
                    <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500" loading="lazy"/>
                @else
                    <span class="material-symbols-outlined text-[#cac5d5] text-6xl">image</span>
                @endif
            </div>
        </div>

        {{-- Product Info --}}
        <div class="lg:col-span-5 flex flex-col gap-6">
            {{-- Category Badge --}}
            @if($product && $product->category)
                <span class="inline-block px-3 py-1 bg-[#211f26] border border-[#44464f] rounded-full text-xs font-medium text-[#b7c4ff] uppercase tracking-wider w-fit">{{ $product->category->name }}</span>
            @endif

            {{-- Name & Price --}}
            <div>
                <h1 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-2">{{ $product->name ?? "Product Name" }}</h1>
                <p class="text-xl md:text-2xl font-semibold text-[#b7c4ff]">${{ number_format($product->price ?? 0, 2) }}</p>
            </div>

            {{-- Description --}}
            @if($product && $product->description)
            <div>
                <h3 class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Description</h3>
                <p class="text-sm text-[#cac5d5] leading-relaxed">{{ $product->description }}</p>
            </div>
            @endif

            {{-- Size Selection --}}
            @if($product && $product->sizes && $product->sizes->count() > 0)
            <div>
                <h3 class="font-medium text-xs text-[#cac5d5] mb-3 uppercase tracking-wider">Select Size</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($product->sizes as $size)
                        <button type="button" class="size-btn px-4 py-2 bg-[#211f26] border border-[#44464f] rounded-lg text-sm text-[#cac5d5] hover:border-[#b7c4ff] hover:text-[#e5e2e1] transition-all" data-size="{{ $size->size }}">
                            {{ $size->size }}
                        </button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Add to Cart --}}
            <div class="flex gap-3 mt-4">
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                    @csrf
                    <input type="hidden" name="size" id="selected-size" value="">
                    <button type="submit" class="w-full bg-[#b7c4ff] text-[#003ec7] py-3 md:py-4 rounded-full font-semibold text-sm md:text-base hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md">
                        Add to Cart
                    </button>
                </form>
                <form action="{{ route('wishlist.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-12 h-12 md:w-14 md:h-14 bg-[#211f26] border border-[#44464f] rounded-full flex items-center justify-center text-[#cac5d5] hover:text-[#ffb4aa] hover:border-[#ffb4aa] transition-all">
                        <span class="material-symbols-outlined text-xl md:text-2xl">favorite</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.size-btn').forEach(b => {
            b.classList.remove('border-[#b7c4ff]', 'text-[#e5e2e1]', 'bg-[#b7c4ff]/10');
        });
        this.classList.add('border-[#b7c4ff]', 'text-[#e5e2e1]', 'bg-[#b7c4ff]/10');
        document.getElementById('selected-size').value = this.dataset.size;
    });
});
</script>
@endsection