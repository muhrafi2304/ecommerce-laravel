@extends("layouts.app")

@section("title", " | My Orders")

@section("content")
<main class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-12">
    <h1 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-6 md:mb-8">My Orders</h1>

    @if($orders && $orders->count() > 0)
    <div class="grid grid-cols-1 gap-4 md:gap-6">
        @foreach($orders as $order)
        <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6">
            {{-- Order Header --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 md:gap-4 mb-4 md:mb-6">
                <div>
                    <p class="font-medium text-xs text-[#cac5d5] mb-1 uppercase tracking-wider">Invoice</p>
                    <p class="font-bold text-[#e5e2e1]">{{ $order->invoice_number }}</p>
                    <p class="text-sm text-[#cac5d5]">{{ $order->created_at->format("M d, Y H:i") }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <x-status-badge :status="$order->status" />
                    <a href="{{ route("orders.show", $order->invoice_number) }}" class="font-medium text-xs text-[#b7c4ff] hover:text-[#dde1ff] transition-all">View Details</a>
                </div>
            </div>

            <div class="h-px bg-[#44464f] mb-4 md:mb-6"></div>

            {{-- Product Thumbnails --}}
            <div class="flex flex-wrap gap-3">
                @foreach($order->items->take(3) as $item)
                    @if($item->product && $item->product->thumbnail)
                    <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-14 h-14 md:w-16 md:h-16 object-cover rounded-lg" loading="lazy"/>
                    @endif
                @endforeach
                @if($order->items->count() > 3)
                    <div class="w-14 h-14 md:w-16 md:h-16 bg-[#211f26] rounded-lg flex items-center justify-center text-[#cac5d5] text-sm">+{{ $order->items->count() - 3 }}</div>
                @endif
            </div>

            {{-- Order Footer --}}
            <div class="mt-4 md:mt-6 flex justify-between items-center">
                <p class="text-sm text-[#cac5d5]">{{ $order->items->count() }} item(s)</p>
                <p class="font-semibold text-lg text-[#b7c4ff]">${{ number_format($order->total, 2) }}</p>
            </div>
        </div>
        @endforeach
    </div>
    @else
    {{-- Empty State --}}
    <div class="text-center py-12 md:py-16">
        <span class="material-symbols-outlined text-[#cac5d5] text-5xl md:text-6xl mb-4">receipt_long</span>
        <h2 class="font-semibold text-xl md:text-2xl text-[#e5e2e1] mb-3">No orders yet</h2>
        <p class="text-[#cac5d5] mb-6 md:mb-8">Start shopping to see your orders here.</p>
        <a href="{{ route("shop") }}" class="inline-block bg-[#e5e2e1] text-[#313030] px-6 md:px-8 py-3 rounded-lg font-medium text-sm hover:bg-[#b7c4ff] hover:text-[#003ec7] transition-all">
            Start Shopping
        </a>
    </div>
    @endif
</main>
@endsection