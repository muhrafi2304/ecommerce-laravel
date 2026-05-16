@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    .chart-gradient { background: linear-gradient(180deg, rgba(0, 76, 237, 0.1) 0%, rgba(0, 76, 237, 0) 100%); }
</style>
@endpush

@section('content')
<header class="mb-10 flex justify-between items-end flex-wrap gap-4">
    <div>
        <h2 class="font-headline-xl text-headline-xl text-on-surface">System Overview</h2>
        <p class="text-on-surface-variant font-body-md mt-2">Real-time performance metrics for SneakerID ecosystem.</p>
    </div>
</header>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-12">
    <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/30">
        <div class="flex justify-between items-start mb-4">
            <span class="p-2 bg-primary/10 rounded-lg text-primary"><span class="material-symbols-outlined">payments</span></span>
            <span class="text-secondary font-label-caps text-label-caps text-[10px]">+14%</span>
        </div>
        <p class="text-on-surface-variant font-label-caps text-label-caps mb-1">Total Revenue</p>
        <h3 class="font-headline-md text-headline-md text-on-surface">${{ number_format($stats['total_revenue'] ?? 0, 2) }}</h3>
    </div>
</div>

@endsection
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-12">
    <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/30">
        <div class="flex justify-between items-start mb-4">
            <span class="p-2 bg-primary/10 rounded-lg text-primary"><span class="material-symbols-outlined">local_mall</span></span>
            <span class="text-secondary font-label-caps text-label-caps text-[10px]">+8.2%</span>
        </div>
        <p class="text-on-surface-variant font-label-caps text-label-caps mb-1">Total Orders</p>
        <h3 class="font-headline-md text-headline-md text-on-surface">{{ number_format($stats['total_orders'] ?? 0) }}</h3>
    </div>
    <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/30">
        <div class="flex justify-between items-start mb-4">
            <span class="p-2 bg-primary/10 rounded-lg text-primary"><span class="material-symbols-outlined">inventory</span></span>
            <span class="text-on-surface-variant font-label-caps text-label-caps text-[10px]">Active</span>
        </div>
        <p class="text-on-surface-variant font-label-caps text-label-caps mb-1">Total Products</p>
        <h3 class="font-headline-md text-headline-md text-on-surface">{{ number_format($stats['total_products'] ?? 0) }}</h3>
    </div>
    <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/30">
        <div class="flex justify-between items-start mb-4">
            <span class="p-2 bg-primary/10 rounded-lg text-primary"><span class="material-symbols-outlined">person_add</span></span>
            <span class="text-secondary font-label-caps text-label-caps text-[10px]">+22%</span>
        </div>
        <p class="text-on-surface-variant font-label-caps text-label-caps mb-1">New Customers</p>
        <h3 class="font-headline-md text-headline-md text-on-surface">+{{ number_format($stats['total_customers'] ?? 0) }}</h3>
    </div>
</div>
<div class="grid grid-cols-12 gap-gutter mb-12">
    <div class="col-span-12 lg:col-span-8 bg-surface-container-lowest p-8 rounded-xl border border-outline-variant/30">
        <div class="flex justify-between items-center mb-8">
            <h4 class="font-headline-md text-headline-md text-on-surface">Revenue Growth</h4>
            <div class="flex gap-2"><span class="w-3 h-3 bg-primary rounded-full"></span><span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Last 7 Days</span></div>
        </div>
        <div class="relative h-[300px] w-full"><canvas id="revenueChart"></canvas></div>
    </div>
    <div class="col-span-12 lg:col-span-4">
        <div class="bg-secondary-fixed text-on-secondary-fixed p-6 rounded-xl h-full">
            <div class="flex items-center gap-3 mb-6">
                <span class="material-symbols-outlined text-secondary">warning</span>
                <h4 class="font-headline-md text-[20px] font-bold text-on-secondary-fixed">Low Stock Alert</h4>
            </div>
            <div class="space-y-4">
                @forelse($lowStockProducts ?? [] as $product)
                <div class="bg-surface-container-lowest/40 p-4 rounded-lg flex items-center justify-between backdrop-blur-sm">
                    <div class="flex items-center gap-3">
                        @if($product->thumbnail)
                        <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="w-12 h-12 rounded object-cover">
                        @else
                        <div class="w-12 h-12 rounded bg-surface-container flex items-center justify-center"><span class="material-symbols-outlined text-on-surface-variant">image</span></div>
                        @endif
                        <div><p class="font-bold text-[14px] text-on-secondary-fixed">{{ $product->name }}</p><p class="text-[12px] text-on-secondary-fixed/70">Size {{ $product->size ?? 'N/A' }}</p></div>
                    </div>
                    <span class="bg-secondary text-on-secondary text-[12px] px-2 py-1 rounded font-bold">{{ $product->stock }} Left</span>
                </div>
                @empty
                <p class="text-on-secondary-fixed/70 text-sm">No low stock products</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden">
    <div class="p-8 border-b border-outline-variant/30 flex justify-between items-center">
        <h4 class="font-headline-md text-headline-md text-on-surface">Latest Orders</h4>
        <a href="{{ route('admin.orders.index') }}" class="text-primary font-label-caps text-label-caps hover:underline">View All Orders</a>
    </div>
    <table class="w-full text-left">
        <thead><tr class="bg-surface-container-low/50">
            <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Invoice</th>
            <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Customer</th>
            <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Date</th>
            <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Total</th>
            <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Status</th>
            <th class="px-8 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Action</th>
        </tr></thead>
        <tbody class="divide-y divide-outline-variant/20">
            @forelse($latestOrders ?? [] as $order)
            <tr class="hover:bg-surface-container-low/30 transition-colors">
                <td class="px-8 py-5 font-bold text-on-surface">{{ $order->invoice_number }}</td>
                <td class="px-8 py-5 text-on-surface-variant">{{ $order->customer_name }}</td>
                <td class="px-8 py-5 text-on-surface-variant">{{ $order->created_at->format('M d, Y') }}</td>
                <td class="px-8 py-5 font-bold text-on-surface">${{ number_format($order->total, 2) }}</td>
                <td class="px-8 py-5"><x-status-badge :status="$order->status" /></td>
                <td class="px-8 py-5"><a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary hover:underline font-label-caps text-label-caps">View</a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-8 py-12 text-center text-on-surface-variant">No orders found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueData = {{ Js::from($revenueChartData ?? []) }};
    new Chart(ctx, {
        type: 'line',
        data: { labels: revenueData.labels, datasets: [{ label: 'Revenue', data: revenueData.values, borderColor: '#003ec7', backgroundColor: 'rgba(0, 76, 237, 0.1)', fill: true, tension: 0.4, pointBackgroundColor: '#003ec7', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 6, pointHoverRadius: 8 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: function(value) { return '$' + value.toLocaleString(); } } }, x: { grid: { display: false } } } }
    });
</script>
@endpush
