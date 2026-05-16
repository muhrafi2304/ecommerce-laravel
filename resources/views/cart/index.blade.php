@extends("layouts.app")

@section("title", " | Cart")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <h1 class="font-headline-xl text-headline-xl text-on-surface mb-8">Shopping Cart</h1>

    @if($cartItems && $cartItems->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-outline-variant">
                            <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant">Product</th>
                            <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant hidden md:table-cell">Size</th>
                            <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant">Price</th>
                            <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant">Qty</th>
                            <th class="text-left p-4 font-label-caps text-label-caps text-on-surface-variant">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                        <tr class="border-b border-outline-variant/30">
                            <td class="p-4">
                                <div class="flex gap-4 items-center">
                                    @if($item->product && $item->product->thumbnail)
                                    <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-lg" loading="lazy"/>
                                    @endif
                                    <div>
                                        <p class="font-bold text-on-surface">{{ $item->product->name ?? "Product" }}</p>
                                        <p class="text-sm text-on-surface-variant md:hidden">{{ $item->size }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 hidden md:table-cell">
                                <span class="text-on-surface-variant">{{ $item->size }}</span>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-primary">${{ number_format($item->product->price ?? 0, 2) }}</span>
                            </td>
                            <td class="p-4">
                                <form action="{{ route("cart.update", $item->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method("PATCH")
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-16 border border-outline-variant rounded-lg px-2 py-1 text-center bg-transparent focus:border-primary focus:ring-0"/>
                                    <button type="submit" class="text-primary font-bold text-sm">Update</button>
                                </form>
                            </td>
                            <td class="p-4">
                                <span class="font-bold text-on-surface">${{ number_format(($item->product->price ?? 0) * $item->quantity, 2) }}</span>
                            </td>
                            <td class="p-4">
                                <form action="{{ route("cart.destroy", $item->id) }}" method="POST">
                                    @csrf @method("DELETE")
                                    <button type="submit" class="material-symbols-outlined text-secondary hover:text-error">delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="lg:col-span-4">
            <aside class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 sticky top-24">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-6">Order Summary</h3>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-on-surface-variant"><span>Subtotal</span><span class="font-bold">${{ number_format($subtotal ?? 0, 2) }}</span></div>
                    <div class="flex justify-between text-on-surface-variant"><span>Shipping</span><span class="font-bold">$15.00</span></div>
                    <div class="h-[1px] bg-outline-variant/30 my-4"></div>
                    <div class="flex justify-between text-on-surface"><span class="font-headline-md text-headline-md">Total</span><span class="font-headline-md text-headline-md text-primary">${{ number_format(($subtotal ?? 0) + 15, 2) }}</span></div>
                </div>
                <a href="{{ route("checkout.index") }}" class="block w-full bg-primary text-on-primary py-5 rounded-full font-bold text-lg text-center hover:bg-primary/90 transition-all">Proceed to Checkout</a>
            </aside>
        </div>
    </div>
    @else
    <div class="text-center py-16">
        <span class="material-symbols-outlined text-on-surface-variant text-6xl mb-4">shopping_cart</span>
        <h2 class="font-headline-md text-headline-md text-on-surface mb-4">Your cart is empty</h2>
        <p class="text-on-surface-variant mb-8">Looks like you have not added any items yet.</p>
        <a href="{{ route("shop") }}" class="inline-block bg-on-surface text-surface px-8 py-4 rounded-lg font-label-caps text-label-caps hover:bg-primary transition-all">Continue Shopping</a>
    </div>
    @endif
</main>
@endsection
