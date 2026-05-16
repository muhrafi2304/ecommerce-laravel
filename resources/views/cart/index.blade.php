@extends("layouts.app")

@section("title", " | Cart")

@section("content")
<main class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-12">
    <h1 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-6 md:mb-8">Shopping Cart</h1>

    @if($cart && $cart->items->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-gutter">
        {{-- Cart Items --}}
        <div class="lg:col-span-8">
            <div class="bg-[#121217] border border-[#44464f] rounded-xl overflow-hidden">
                {{-- Desktop Table Header --}}
                <div class="hidden md:grid grid-cols-6 gap-4 p-4 border-b border-[#44464f]">
                    <div class="col-span-2 font-medium text-xs text-[#cac5d5] uppercase tracking-wider">Product</div>
                    <div class="font-medium text-xs text-[#cac5d5] uppercase tracking-wider">Price</div>
                    <div class="font-medium text-xs text-[#cac5d5] uppercase tracking-wider">Qty</div>
                    <div class="font-medium text-xs text-[#cac5d5] uppercase tracking-wider">Subtotal</div>
                    <div></div>
                </div>

                {{-- Items --}}
                @foreach($cart->items as $item)
                <div class="grid grid-cols-3 md:grid-cols-6 gap-3 md:gap-4 p-4 border-b border-[#44464f] items-center">
                    {{-- Product Image & Name --}}
                    <div class="col-span-2 flex items-center gap-3">
                        @if($item->product && $item->product->thumbnail)
                        <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-lg" loading="lazy"/>
                        @endif
                        <div>
                            <p class="font-semibold text-sm md:text-base text-[#e5e2e1]">{{ $item->product->name ?? "Product" }}</p>
                            <p class="text-xs text-[#cac5d5] md:hidden">{{ $item->size ? 'Size: '.$item->size : '' }}</p>
                        </div>
                    </div>

                    {{-- Price --}}
                    <div class="text-right md:text-left">
                        <span class="font-semibold text-[#b7c4ff]">${{ number_format($item->product->price ?? 0, 2) }}</span>
                    </div>

                    {{-- Quantity --}}
                    <div class="flex items-center gap-2">
                        <form action="{{ route("cart.update", $item->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method("PATCH")
                            <button type="button" onclick="this.parentNode.querySelector('[name=quantity]').stepDown()" class="w-8 h-8 bg-[#211f26] border border-[#44464f] rounded-lg text-[#cac5d5] hover:text-[#e5e2e1] transition-all">-</button>
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-12 bg-[#211f26] border border-[#44464f] rounded-lg px-2 py-1 text-center text-[#e5e2e1] text-sm focus:border-[#b7c4ff] focus:ring-0 outline-none"/>
                            <button type="button" onclick="this.parentNode.querySelector('[name=quantity]').stepUp()" class="w-8 h-8 bg-[#211f26] border border-[#44464f] rounded-lg text-[#cac5d5] hover:text-[#e5e2e1] transition-all">+</button>
                            <button type="submit" class="text-xs text-[#b7c4ff] hover:text-[#dde1ff] transition-all">Update</button>
                        </form>
                    </div>

                    {{-- Subtotal --}}
                    <div class="text-right md:text-left">
                        <span class="font-semibold text-[#e5e2e1]">${{ number_format(($item->product->price ?? 0) * $item->quantity, 2) }}</span>
                    </div>

                    {{-- Delete --}}
                    <div class="text-right">
                        <form action="{{ route("cart.destroy", $item->id) }}" method="POST">
                            @csrf @method("DELETE")
                            <button type="submit" class="material-symbols-outlined text-[#ffb4aa] hover:text-[#ffb4ab] transition-all" title="Remove">delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-4">
            <aside class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 sticky top-24">
                <h3 class="font-semibold text-lg text-[#e5e2e1] mb-4 md:mb-6">Order Summary</h3>
                <div class="space-y-3 md:space-y-4 mb-6">
                    <div class="flex justify-between text-sm text-[#cac5d5]">
                        <span>Subtotal</span>
                        <span class="font-semibold text-[#e5e2e1]">${{ number_format($subtotal ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-[#cac5d5]">
                        <span>Shipping</span>
                        <span class="font-semibold text-[#e5e2e1]">$15.00</span>
                    </div>
                    <div class="h-px bg-[#44464f]"></div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-[#e5e2e1]">Total</span>
                        <span class="font-bold text-lg text-[#b7c4ff]">${{ number_format(($subtotal ?? 0) + 15, 2) }}</span>
                    </div>
                </div>
                <a href="{{ route("checkout.index") }}" class="block w-full bg-[#b7c4ff] text-[#003ec7] py-3 md:py-4 rounded-full font-semibold text-sm md:text-base text-center hover:bg-[#dde1ff] active:scale-[0.98] transition-all">
                    Proceed to Checkout
                </a>
            </aside>
        </div>
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-12 md:py-16">
        <span class="material-symbols-outlined text-[#cac5d5] text-5xl md:text-6xl mb-4">shopping_cart</span>
        <h2 class="font-semibold text-xl md:text-2xl text-[#e5e2e1] mb-3">Your cart is empty</h2>
        <p class="text-[#cac5d5] mb-6 md:mb-8">Looks like you have not added any items yet.</p>
        <a href="{{ route("shop") }}" class="inline-block bg-[#e5e2e1] text-[#313030] px-6 md:px-8 py-3 rounded-lg font-medium text-sm hover:bg-[#b7c4ff] hover:text-[#003ec7] transition-all">
            Continue Shopping
        </a>
    </div>
    @endif
</main>
@endsection