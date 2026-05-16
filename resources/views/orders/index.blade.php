@extends("layouts.app")

@section("title", " | My Orders")

@section("content")
<main class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    <h1 class="font-headline-xl text-headline-xl text-on-surface mb-8">My Orders</h1>

    @if($orders && $orders->count() > 0)
    <div class="grid grid-cols-1 gap-6">
        @foreach($orders as $order)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div>
                    <p class="font-label-caps text-label-caps text-on-surface-variant mb-1">INVOICE</p>
                    <p class="font-bold text-on-surface">{{ $order->invoice_number }}</p>
                    <p class="text-sm text-on-surface-variant">{{ $order->created_at->format("M d, Y H:i") }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <x-status-badge :status="$order->status" />
                    <a href="{{ route("orders.show", $order->invoice_number) }}" class="font-label-caps text-label-caps text-primary hover:underline">View Details</a>
                </div>
            </div>
            <div class="h-[1px] bg-outline-variant/30 mb-6"></div>
            <div class="flex flex-wrap gap-4">
                @foreach($order->items->take(3) as $item)
                    @if($item->product && $item->product->thumbnail)
                    <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-lg" loading="lazy"/>
                    @endif
                @endforeach
                @if($order->items->count() > 3)
                    <div class="w-16 h-16 bg-surface-container-high rounded-lg flex items-center justify-center text-on-surface-variant text-sm">+\{{ $order->items->count() - 3 }}</div>
                @endif
            </div>
            <div class="mt-6 flex justify-between items-center">
                <p class="text-on-surface-variant">{{ $order->items->count() }} item(s)</p>
                <p class="font-headline-md text-headline-md text-primary">${{ number_format($order->total, 2) }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16">
        <span class="material-symbols-outlined text-on-surface-variant text-6xl mb-4">receipt_long</span>
        <h2 class="font-headline-md text-headline-md text-on-surface mb-4">No orders yet</h2>
        <p class="text-on-surface-variant mb-8">Start shopping to see your orders here.</p>
        <a href="{{ route("shop") }}" class="inline-block bg-on-surface text-surface px-8 py-4 rounded-lg font-label-caps text-label-caps hover:bg-primary transition-all">Start Shopping</a>
    </div>
    @endif
</main>
@endsection
