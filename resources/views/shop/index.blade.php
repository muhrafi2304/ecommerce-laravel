@extends("layouts.app")

@section("title", " | Shop")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12">
    <div class="flex flex-col lg:flex-row gap-6 md:gap-gutter">
        {{-- Filter Sidebar - Mobile: Collapsible --}}
        <aside class="w-full lg:w-64 shrink-0">
            <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 sticky top-20">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-semibold text-lg text-[#e5e2e1]">Filters</h2>
                    <button id="filter-toggle" class="lg:hidden material-symbols-outlined text-[#cac5d5]">tune</button>
                </div>

                <div id="filter-content" class="hidden lg:block space-y-6">
                    {{-- Brand Filter --}}
                    <div>
                        <h3 class="font-medium text-xs text-[#cac5d5] mb-3 uppercase tracking-wider">Brand</h3>
                        <div class="space-y-2">
                            @foreach($brands ?? [] as $brand)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="brand[]" value="{{ $brand->id }}" class="w-4 h-4 rounded border-[#44464f] bg-[#211f26] text-[#b7c4ff] focus:ring-[#b7c4ff] focus:ring-offset-0"/>
                                    <span class="text-sm text-[#cac5d5]">{{ $brand->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Category Filter --}}
                    <div>
                        <h3 class="font-medium text-xs text-[#cac5d5] mb-3 uppercase tracking-wider">Category</h3>
                        <div class="space-y-2">
                            @foreach($categories ?? [] as $category)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="category[]" value="{{ $category->id }}" class="w-4 h-4 rounded border-[#44464f] bg-[#211f26] text-[#b7c4ff] focus:ring-[#b7c4ff] focus:ring-offset-0"/>
                                    <span class="text-sm text-[#cac5d5]">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <h3 class="font-medium text-xs text-[#cac5d5] mb-3 uppercase tracking-wider">Price Range</h3>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" placeholder="Min" value="{{ request("min_price") }}" class="flex-1 px-3 py-2 bg-[#211f26] border border-[#44464f] rounded-lg text-sm text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none"/>
                            <input type="number" name="max_price" placeholder="Max" value="{{ request("max_price") }}" class="flex-1 px-3 py-2 bg-[#211f26] border border-[#44464f] rounded-lg text-sm text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none"/>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#b7c4ff] text-[#003ec7] py-3 rounded-lg font-medium text-sm hover:bg-[#dde1ff] transition-all">Apply Filters</button>
                </div>
            </div>
        </aside>

        {{-- Product Grid --}}
        <div class="flex-1">
            {{-- Sort & Results --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 md:mb-8">
                <p class="text-sm text-[#cac5d5]">{{ $products->total() ?? 0 }} products</p>
                <select name="sort" class="px-4 py-2 bg-[#121217] border border-[#44464f] rounded-lg text-sm text-[#e5e2e1] focus:border-[#b7c4ff] focus:ring-0 outline-none">
                    <option value="latest" {{ request("sort") == "latest" ? "selected" : "" }}>Latest</option>
                    <option value="price_asc" {{ request("sort") == "price_asc" ? "selected" : "" }}>Price: Low to High</option>
                    <option value="price_desc" {{ request("sort") == "price_desc" ? "selected" : "" }}>Price: High to Low</option>
                </select>
            </div>

            {{-- Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-3 md:gap-gutter">
                @forelse($products ?? [] as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="col-span-full text-center py-12">
                        <span class="material-symbols-outlined text-[#cac5d5] text-5xl mb-4">inventory_2</span>
                        <p class="text-[#cac5d5]">No products found matching your criteria.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if(isset($products) && $products->hasPages())
                <div class="mt-8 md:mt-12 flex justify-center">
                    <div class="flex gap-2">
                        @if($products->onFirstPage())
                            <span class="px-4 py-2 bg-[#211f26] border border-[#44464f] rounded-lg text-[#cac5d5] cursor-not-allowed">Prev</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 bg-[#121217] border border-[#44464f] rounded-lg text-[#b7c4ff] hover:bg-[#211f26] transition-all">Prev</a>
                        @endif

                        @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if($page == $products->currentPage())
                                <span class="px-4 py-2 bg-[#b7c4ff] text-[#003ec7] rounded-lg font-medium">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-4 py-2 bg-[#121217] border border-[#44464f] rounded-lg text-[#cac5d5] hover:bg-[#211f26] transition-all">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 bg-[#121217] border border-[#44464f] rounded-lg text-[#b7c4ff] hover:bg-[#211f26] transition-all">Next</a>
                        @else
                            <span class="px-4 py-2 bg-[#211f26] border border-[#44464f] rounded-lg text-[#cac5d5] cursor-not-allowed">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>

<script>
    document.getElementById('filter-toggle')?.addEventListener('click', function() {
        const content = document.getElementById('filter-content');
        content.classList.toggle('hidden');
    });
</script>
@endsection