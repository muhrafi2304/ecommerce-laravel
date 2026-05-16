@extends("layouts.app")

@section("title", " | Product")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-unit*10">
    <nav class="mb-8">
        <ol class="flex items-center gap-2 text-sm">
            <li><a href="{{ route("home") }}" class="text-on-surface-variant hover:text-primary">Home</a></li>
            <li class="text-outline">/</li>
            <li><a href="{{ route("shop") }}" class="text-on-surface-variant hover:text-primary">Shop</a></li>
            <li class="text-outline">/</li>
            <li class="text-on-surface">{{ $product->name ?? "Product" }}</li>
        </ol>
    </nav>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter lg:gap-16 pt-8 pb-section-gap">
        <div class="lg:col-span-7 flex flex-col md:flex-row-reverse gap-4">
            <div class="flex-1 bg-surface-container-low rounded-xl overflow-hidden aspect-[4/5] flex items-center justify-center p-8 group">
                @if($product && $product->thumbnail)
                    <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500" loading="lazy"/>
                @else
                    <span class="material-symbols-outlined text-on-surface-variant text-6xl">image</span>
                @endif
            </div>
        </div>
        <div class="lg:col-span-5 flex flex-col gap-8">
            <div class="flex flex-col gap-2">
                @if($product && $product->category)
                    <span class="font-label-caps text-label-caps text-primary tracking-widest uppercase">{{ $product->category->name }}</span>
                @endif
                <h1 class="font-headline-xl text-headline-xl text-on-surface">{{ $product->name ?? "Product Name" }}</h1>
                <p class="font-headline-md text-headline-md text-on-surface-variant">${{ number_format($product->price ?? 0, 2) }}</p>
            </div>
        </div>
    </section>
</main>
@endsection
