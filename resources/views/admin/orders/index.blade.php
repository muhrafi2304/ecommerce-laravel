@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<header class="mb-10">
    <h2 class="font-headline-xl text-headline-xl text-on-surface">Orders</h2>
    <p class="text-on-surface-variant font-body-md mt-2">View and manage customer orders.</p>
</header>

<div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 mb-6">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex gap-4 flex-wrap items-center">
        <div class="flex gap-2">
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ !request('status') ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">All</a>
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ request('status') == 'pending' ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">Pending</a>
            <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ request('status') == 'paid' ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">Paid</a>
            <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ request('status') == 'processing' ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">Processing</a>
            <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ request('status') == 'shipped' ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">Shipped</a>
            <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ request('status') == 'delivered' ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">Delivered</a>
            <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" class="px-4 py-2 rounded-lg font-label-caps text-label-caps transition-all {{ request('status') == 'cancelled' ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant hover:bg-surface-container' }}">Cancelled</a>
        </div>
    </form>
</div>

<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low/50">
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Invoice</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Customer</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Date</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Items</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Total</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
            @forelse($orders ?? [] as $order)
            <tr class="hover:bg-surface-container-low/30 transition-colors">
                <td class="px-6 py-4 font-bold text-on-surface">{{ $order->invoice_number }}</td>
                <td class="px-6 py-4"><div><p class="text-on-surface">{{ $order->customer_name }}</p><p class="text-[12px] text-on-surface-variant">{{ $order->customer_email }}</p></div></td>
                <td class="px-6 py-4 text-on-surface-variant">{{ $order->created_at->format('M d, Y') }}</td>
                <td class="px-6 py-4 text-on-surface-variant">{{ $order->items->count() }}</td>
                <td class="px-6 py-4 font-bold text-on-surface">${{ number_format($order->total, 2) }}</td>
                <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                <td class="px-6 py-4"><a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary hover:underline font-label-caps text-label-caps">View</a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-12 text-center text-on-surface-variant">No orders found</td></tr>
            @endforelse
        </tbody>
    </table>
    @if(isset($orders) && $orders->hasPages())
    <div class="p-6 border-t border-outline-variant/30">{{ $orders->withQueryString()->links() }}</div>
    @endif
</div>
@endsection