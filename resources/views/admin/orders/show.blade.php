@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<header class="mb-10">
    <div class="flex items-center gap-4 mb-4">
        <a href="{{ route('admin.orders.index') }}" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors"><span class="material-symbols-outlined text-on-surface-variant">arrow_back</span></a>
        <div>
            <h2 class="font-headline-xl text-headline-xl text-on-surface">Order {{ $order->invoice_number ?? 'N/A' }}</h2>
            <p class="text-on-surface-variant font-body-md mt-1">Placed on {{ $order->created_at->format('F d, Y') }}</p>
        </div>
    </div>
</header>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
            <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Order Items</h4>
            <table class="w-full text-left">
                <thead><tr class="border-b border-outline-variant/30">
                    <th class="pb-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Product</th>
                    <th class="pb-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider text-right">Price</th>
                    <th class="pb-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider text-center">Qty</th>
                    <th class="pb-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider text-right">Subtotal</th>
                </tr></thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse($order->items ?? [] as $item)
                    <tr>
                        <td class="py-4"><div class="flex items-center gap-4">
                            @if($item->product?->thumbnail)
                            <img src="{{ $item->product->thumbnail }}" alt="{{ $item->product_name }}" class="w-16 h-16 rounded-lg object-cover">
                            @else
                            <div class="w-16 h-16 rounded-lg bg-surface-container flex items-center justify-center"><span class="material-symbols-outlined text-on-surface-variant">image</span></div>
                            @endif
                            <div><p class="font-bold text-on-surface">{{ $item->product_name }}</p><p class="text-[12px] text-on-surface-variant">{{ $item->product?->sku ?? 'N/A' }}</p></div>
                        </div></td>
                        <td class="py-4 text-right text-on-surface">${{ number_format($item->price, 2) }}</td>
                        <td class="py-4 text-center text-on-surface">{{ $item->quantity }}</td>
                        <td class="py-4 text-right font-bold text-on-surface">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-8 text-center text-on-surface-variant">No items found</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="border-t border-outline-variant/30">
                    <tr><td colspan="3" class="pt-6 text-right font-label-caps text-label-caps text-on-surface-variant">Subtotal</td><td class="pt-6 text-right font-bold text-on-surface">${{ number_format($order->subtotal ?? 0, 2) }}</td></tr>
                    <tr><td colspan="3" class="pt-2 text-right font-label-caps text-label-caps text-on-surface-variant">Shipping</td><td class="pt-2 text-right font-bold text-on-surface">${{ number_format($order->shipping ?? 0, 2) }}</td></tr>
                    <tr><td colspan="3" class="pt-2 text-right font-label-caps text-label-caps text-on-surface-variant">Tax</td><td class="pt-2 text-right font-bold text-on-surface">${{ number_format($order->tax ?? 0, 2) }}</td></tr>
                    <tr><td colspan="3" class="pt-4 text-right font-headline-md text-headline-md text-on-surface">Total</td><td class="pt-4 text-right font-headline-md text-headline-md text-primary">${{ number_format($order->total, 2) }}</td></tr>
                </tfoot>
            </table>
        </div>
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
            <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Shipping Information</h4>
            <div class="grid grid-cols-2 gap-6">
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Recipient</p><p class="font-bold text-on-surface">{{ $order->shipping_name ?? $order->customer_name }}</p></div>
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Phone</p><p class="text-on-surface">{{ $order->shipping_phone ?? 'N/A' }}</p></div>
                <div class="col-span-2"><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Address</p><p class="text-on-surface">{{ $order->shipping_address ?? 'N/A' }}</p></div>
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">City</p><p class="text-on-surface">{{ $order->shipping_city ?? 'N/A' }}</p></div>
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Postal Code</p><p class="text-on-surface">{{ $order->shipping_postal_code ?? 'N/A' }}</p></div>
            </div>
        </div>

        @if($order->payment_proof)
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
            <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Payment Proof</h4>
            <img src="{{ $order->payment_proof }}" alt="Payment proof" class="max-w-md rounded-lg border border-outline-variant/30">
        </div>
        @endif
    </div>

    <div class="lg:col-span-4 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
            <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Order Status</h4>
            <div class="mb-6"><x-status-badge :status="$order->status" /></div>
            <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block font-label-caps text-label-caps text-on-surface mb-2">Update Status</label>
                        <select id="status" name="status" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="returned" {{ $order->status == 'returned' ? 'selected' : '' }}>Returned</option>
                        </select>
                    </div>
                    <div>
                        <label for="note" class="block font-label-caps text-label-caps text-on-surface mb-2">Note (optional)</label>
                        <textarea id="note" name="note" rows="3" class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors resize-none" placeholder="Add a note about this status change..."></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">Update Status</button>
                </div>
            </form>
        </div>
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
            <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Status History</h4>
            <div class="space-y-4">
                @forelse($order->statusHistory ?? [] as $history)
                <div class="flex gap-4">
                    <div class="w-2 h-2 mt-2 rounded-full bg-primary"></div>
                    <div><p class="font-bold text-on-surface">{{ ucfirst($history->status) }}</p><p class="text-[12px] text-on-surface-variant">{{ $history->created_at->format('M d, Y h:i A') }}</p>@if($history->note)<p class="text-[14px] text-on-surface mt-1">{{ $history->note }}</p>@endif</div>
                </div>
                @empty
                <p class="text-on-surface-variant text-sm">No status history</p>
                @endforelse
            </div>
        </div>

        <div class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
            <h4 class="font-headline-md text-headline-md text-on-surface mb-6">Customer</h4>
            <div class="space-y-4">
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Name</p><p class="font-bold text-on-surface">{{ $order->customer_name }}</p></div>
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Email</p><p class="text-on-surface">{{ $order->customer_email }}</p></div>
                <div><p class="font-label-caps text-label-caps text-on-surface-variant mb-1">Phone</p><p class="text-on-surface">{{ $order->customer_phone ?? 'N/A' }}</p></div>
            </div>
        </div>
    </div>
</div>
@endsection
