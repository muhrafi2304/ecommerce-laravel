@extends("layouts.app")

@section("title", " | Order Details")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <nav class="mb-8">
        <ol class="flex items-center gap-2 text-sm">
            <li><a href="{{ route("home") }}" class="text-on-surface-variant hover:text-primary">Home</a></li>
            <li class="text-outline">/</li>
            <li><a href="{{ route("orders.index") }}" class="text-on-surface-variant hover:text-primary">Orders</a></li>
            <li class="text-outline">/</li>
            <li class="text-on-surface">{{ $order->invoice_number ?? "Order" }}</li>
        </ol>
    </nav>

    @if($order)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="font-headline-md text-headline-md text-on-surface">Order {{ $order->invoice_number }}</h2>
                        <p class="text-on-surface-variant">{{ $order->created_at->format("F d, Y H:i") }}</p>
                    </div>
                    <x-status-badge :status="$order->status" />
                </div>

                {{-- Status Timeline --}}
                <div class="flex items-center gap-4 mb-8 overflow-x-auto">
                    @php $statuses = ["pending", "paid", "processing", "shipped", "delivered"]; $currentIndex = array_search(strtolower($order->status), $statuses); @endphp
                    @foreach($statuses as $index => $status)
                        <div class="flex items-center gap-2 {{ $index <= $currentIndex ? "text-primary" : "text-outline" }}">
                            <span class="w-8 h-8 rounded-full {{ $index <= $currentIndex ? "bg-primary text-on-primary" : "bg-surface-container-high" }} flex items-center justify-center text-sm">
                                @if($index < $currentIndex) <span class="material-symbols-outlined text-sm">check</span> @else {{ $index + 1 }} @endif
                            </span>
                            <span class="font-label-caps text-label-caps text-xs whitespace-nowrap">{{ ucfirst($status) }}</span>
                        </div>
                        @if(!$loop->last) <div class="flex-1 h-[2px] {{ $index < $currentIndex ? "bg-primary" : "bg-outline-variant/30" }}"></div> @endif
                    @endforeach
                </div>

                <h3 class="font-label-caps text-label-caps text-on-surface mb-4">Items</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 items-center">
                        @if($item->product && $item->product->thumbnail)
                        <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded-lg" loading="lazy"/>
                        @endif
                        <div class="flex-1">
                            <p class="font-bold text-on-surface">{{ $item->product->name ?? "Product" }}</p>
                            <p class="text-sm text-on-surface-variant">Size: {{ $item->size }} | Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-bold text-primary">${{ number_format($item->price * $item->quantity, 2) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Shipping Info --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8">
                <h3 class="font-label-caps text-label-caps text-on-surface mb-4">Shipping Address</h3>
                <p class="text-on-surface-variant">{{ $order->shipping_address }}</p>
            </div>
        </div>

        <div class="lg:col-span-4">
            <aside class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 sticky top-24">
                <h3 class="font-headline-md text-headline-md text-on-surface mb-6">Order Summary</h3>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-on-surface-variant"><span>Subtotal</span><span class="font-bold">${{ number_format($order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-on-surface-variant"><span>Shipping</span><span class="font-bold">${{ number_format($order->shipping_cost, 2) }}</span></div>
                    <div class="h-[1px] bg-outline-variant/30 my-4"></div>
                    <div class="flex justify-between text-on-surface"><span class="font-headline-md text-headline-md">Total</span><span class="font-headline-md text-headline-md text-primary">${{ number_format($order->total, 2) }}</span></div>
                </div>
                @if($order->payment_proof)
                <h4 class="font-label-caps text-label-caps text-on-surface mb-4">Payment Proof</h4>
                <img src="{{ $order->payment_proof }}" alt="Payment proof" class="w-full rounded-lg border border-outline-variant"/>
                @endif
            </aside>
        </div>
    </div>
    @endif
</main>
@endsection
