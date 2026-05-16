@extends("layouts.app")

@section("title", " | Order Details")

@section("content")
    {{-- Breadcrumb --}}
    <nav class="mb-6 md:mb-8">
        <ol class="flex items-center gap-2 text-sm">
            <li><a href="{{ route("home") }}" class="text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Home</a></li>
            <li class="text-[#44464f]">/</li>
            <li><a href="{{ route("orders.index") }}" class="text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Orders</a></li>
            <li class="text-[#44464f]">/</li>
            <li class="text-[#e5e2e1]">{{ $order->invoice_number ?? "Order" }}</li>
        </ol>
    </nav>

    @if($order)
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-gutter">
        {{-- Main Content --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Order Info Card --}}
            <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-6">
                    <div>
                        <h2 class="font-semibold text-lg md:text-xl text-[#e5e2e1] mb-1">Order {{ $order->invoice_number }}</h2>
                        <p class="text-sm text-[#cac5d5]">{{ $order->created_at->format("F d, Y H:i") }}</p>
                    </div>
                    <x-status-badge :status="$order->status" />
                </div>

                {{-- Status Timeline --}}
                <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8 overflow-x-auto pb-2">
                    @php $statuses = ["pending", "paid", "processing", "shipped", "delivered"]; $currentIndex = array_search(strtolower($order->status), $statuses); @endphp
                    @foreach($statuses as $index => $status)
                        <div class="flex items-center gap-2 {{ $index <= $currentIndex ? "text-[#b7c4ff]" : "text-[#44464f]" }}">
                            <span class="w-7 h-7 md:w-8 md:h-8 rounded-full {{ $index <= $currentIndex ? "bg-[#b7c4ff] text-[#003ec7]" : "bg-[#211f26]" }} flex items-center justify-center text-xs font-medium">
                                @if($index < $currentIndex) <span class="material-symbols-outlined text-sm">check</span> @else {{ $index + 1 }} @endif
                            </span>
                            <span class="font-medium text-xs whitespace-nowrap hidden sm:inline">{{ ucfirst($status) }}</span>
                        </div>
                        @if(!$loop->last) <div class="flex-1 h-[2px] min-w-[20px] {{ $index < $currentIndex ? "bg-[#b7c4ff]" : "bg-[#44464f]" }}"></div> @endif
                    @endforeach
                </div>

                {{-- Items --}}
                <h3 class="font-medium text-xs text-[#cac5d5] mb-4 uppercase tracking-wider">Items</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex gap-3 md:gap-4 items-center">
                        @if($item->product && $item->product->thumbnail)
                        <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product->name }}" class="w-16 h-16 md:w-20 md:h-20 object-cover rounded-lg" loading="lazy"/>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-[#e5e2e1] truncate">{{ $item->product->name ?? "Product" }}</p>
                            <p class="text-sm text-[#cac5d5]">Size: {{ $item->size }} | Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold text-[#b7c4ff]">${{ number_format($item->price * $item->quantity, 2) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Shipping Address Card --}}
            <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
                <h3 class="font-medium text-xs text-[#cac5d5] mb-3 uppercase tracking-wider">Shipping Address</h3>
                <p class="text-[#e5e2e1] whitespace-pre-line">{{ $order->shipping_address }}</p>
            </div>
        </div>

        {{-- Order Summary Sidebar --}}
        <div class="lg:col-span-4">
            <aside class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8 sticky top-24">
                <h3 class="font-semibold text-lg text-[#e5e2e1] mb-4 md:mb-6">Order Summary</h3>
                <div class="space-y-3 md:space-y-4 mb-6">
                    <div class="flex justify-between text-sm text-[#cac5d5]">
                        <span>Subtotal</span>
                        <span class="font-semibold text-[#e5e2e1]">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-[#cac5d5]">
                        <span>Shipping</span>
                        <span class="font-semibold text-[#e5e2e1]">${{ number_format($order->shipping_cost, 2) }}</span>
                    </div>
                    <div class="h-px bg-[#44464f]"></div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-[#e5e2e1]">Total</span>
                        <span class="font-bold text-lg text-[#b7c4ff]">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
                @if($order->payment_proof)
                <h4 class="font-medium text-xs text-[#cac5d5] mb-3 uppercase tracking-wider">Payment Proof</h4>
                <img src="{{ $order->payment_proof }}" alt="Payment proof" class="w-full rounded-lg border border-[#44464f]"/>
                @endif
            </aside>
        </div>
    </div>
    @endif
@endsection