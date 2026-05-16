@extends("layouts.app")

@section("title", " | Shop")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-unit*10">
    <div class="flex flex-col lg:flex-row gap-gutter">
        {{-- Filter Sidebar --}}
        <aside class="w-full lg:w-64 shrink-0">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sticky top-24">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-6">Filters</h2>
                
                {{-- Brand Filter --}}
                <div class="mb-6">
                    <h3 class="font-label-caps text-label-caps text-on-surface mb-3">Brand</h3>
                    <div class="space-y-2">
                        @foreach($brands ?? [] as $brand)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="brand[]" value="{{ $brand->id }}" class="rounded border-outline-variant text-primary focus:ring-primary" {{ request("brand") && in_array($brand->id, request("brand")) ? "checked" : "" }}/>
                                <span class="text-on-surface-variant">{{ $brand->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Category Filter --}}
                <div class="mb-6">
                    <h3 class="font-label-caps text-label-caps text-on-surface mb-3">Category</h3>
                    <div class="space-y-2">
                        @foreach($categories ?? [] as $category)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="category[]" value="{{ $category->id }}" class="rounded border-outline-variant text-primary focus:ring-primary" {{ request("category") && in_array($category->id, request("category")) ? "checked" : "" }}/>
                                <span class="text-on-surface-variant">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Price Range --}}
                <div class="mb-6">
                    <h3 class="font-label-caps text-label-caps text-on-surface mb-3">Price Range</h3>
                    <div class="flex gap-2">
                        <input type="number" name="min_price" placeholder="Min" value="{{ request("min_price") }}" class="w-full border border-outline-variant rounded-lg px-3 py-2 text-on-surface bg-transparent focus:border-primary focus:ring-0"/>
                        <input type="number" name="max_price" placeholder="Max" value="{{ request("max_price") }}" class="w-full border border-outline-variant rounded-lg px-3 py-2 text-on-surface bg-transparent focus:border-primary focus:ring-0"/>
                    </div>
                </div>

                <button type="submit" class="w-full bg-on-surface text-surface py-3 rounded-lg font-label-caps text-label-caps hover:opacity-90 transition-all">Apply Filters</button>
            </div>
        </aside>

        {{-- Product Grid --}}
        <div class="flex-1">
            {{-- Sort & Results --}}
            <div class="flex justify-between items-center mb-8">
                <p class="text-on-surface-variant">{{ $products->total() ?? 0 }} products</p>
                <select name="sort" class="border border-outline-variant rounded-lg px-4 py-2 bg-surface-container-lowest text-on-surface focus:border-primary focus:ring-0">
                    <option value="latest" {{ request("sort") == "latest" ? "selected" : "" }}>Latest</option>
                    <option value="price_asc" {{ request("sort") == "price_asc" ? "selected" : "" }}>Price: Low to High</option>
                    <option value="price_desc" {{ request("sort") == "price_desc" ? "selected" : "" }}>Price: High to Low</option>
                </select>
            </div>

            {{-- Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                @forelse($products ?? [] as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <span class="material-symbols-outlined text-on-surface-variant text-5xl mb-4">inventory_2</span>
                        <p class="text-on-surface-variant">No products found matching your criteria.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if(isset($products) && $products->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
