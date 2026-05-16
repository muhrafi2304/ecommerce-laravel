@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<header class="mb-10 flex justify-between items-end flex-wrap gap-4">
    <div>
        <h2 class="font-headline-xl text-headline-xl text-on-surface">Products</h2>
        <p class="text-on-surface-variant font-body-md mt-2">Manage your sneaker inventory.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">
        <span class="material-symbols-outlined">add</span>
        Add Product
    </a>
</header>

<div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 mb-6">
    <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-4 flex-wrap items-center">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="w-full px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary focus:ring-0 outline-none transition-colors">
        </div>
        <select name="brand" class="px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary outline-none">
            <option value="">All Brands</option>
            @foreach($brands ?? [] as $brand)
            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-4 py-3 border border-outline-variant rounded-lg bg-surface focus:border-primary outline-none">
            <option value="">All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-caps text-label-caps hover:bg-primary/90 transition-all">Filter</button>
    </form>
</div>

<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface-container-low/50">
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Image</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Name</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Brand</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Category</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Price</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Stock</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 font-label-caps text-[10px] text-on-surface-variant uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
            @forelse($products ?? [] as $product)
            <tr class="hover:bg-surface-container-low/30 transition-colors">
                <td class="px-6 py-4">
                    @if($product->thumbnail)
                    <img src="{{ $product->thumbnail }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-lg object-cover">
                    @else
                    <div class="w-16 h-16 rounded-lg bg-surface-container flex items-center justify-center"><span class="material-symbols-outlined text-on-surface-variant">image</span></div>
                    @endif
                </td>
                <td class="px-6 py-4"><p class="font-bold text-on-surface">{{ $product->name }}</p><p class="text-[12px] text-on-surface-variant">{{ $product->sku }}</p></td>
                <td class="px-6 py-4 text-on-surface-variant">{{ $product->brand?->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 text-on-surface-variant">{{ $product->category?->name ?? 'N/A' }}</td>
                <td class="px-6 py-4 font-bold text-on-surface">${{ number_format($product->price, 2) }}</td>
                <td class="px-6 py-4"><span class="{{ $product->stock < 10 ? 'text-secondary font-bold' : 'text-on-surface-variant' }}">{{ $product->stock }}</span></td>
                <td class="px-6 py-4">
                    @if($product->status === 'active')
                    <span class="bg-primary/10 text-primary text-[11px] px-3 py-1 rounded-full font-bold">Active</span>
                    @else
                    <span class="bg-surface-container-high text-on-surface-variant text-[11px] px-3 py-1 rounded-full font-bold">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors" title="Edit"><span class="material-symbols-outlined text-on-surface-variant">edit</span></a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Are you sure?')">@csrf @method('DELETE') <button type="submit" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors" title="Delete"><span class="material-symbols-outlined text-secondary">delete</span></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-6 py-12 text-center text-on-surface-variant">No products found</td></tr>
            @endforelse
        </tbody>
    </table>
    @if(isset($products) && $products->hasPages())
    <div class="p-6 border-t border-outline-variant/30">{{ $products->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
