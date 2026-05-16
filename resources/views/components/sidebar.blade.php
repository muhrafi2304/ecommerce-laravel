{{-- Admin Sidebar Component --}}
<aside class="bg-surface-container-lowest dark:bg-inverse-surface h-screen w-64 fixed left-0 top-0 border-r border-outline-variant flex flex-col gap-unit p-6 z-50">
    {{-- Logo --}}
    <div class="mb-10">
        <a href="/" class="font-headline-md text-headline-md font-black text-on-surface dark:text-surface-bright">
            SneakerID <span class="text-primary">Admin</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-grow space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-high' }} font-bold rounded-lg px-4 py-3 transition-all">
            <span class="material-symbols-outlined">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 {{ request()->routeIs('admin.products.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-high' }} font-bold rounded-lg px-4 py-3 transition-all">
            <span class="material-symbols-outlined">inventory_2</span>
            <span>Products</span>
        </a>
        <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 {{ request()->routeIs('admin.brands.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-high' }} font-bold rounded-lg px-4 py-3 transition-all">
            <span class="material-symbols-outlined">label</span>
            <span>Brands</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 {{ request()->routeIs('admin.categories.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-high' }} font-bold rounded-lg px-4 py-3 transition-all">
            <span class="material-symbols-outlined">category</span>
            <span>Categories</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 {{ request()->routeIs('admin.orders.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-container-high' }} font-bold rounded-lg px-4 py-3 transition-all">
            <span class="material-symbols-outlined">receipt_long</span>
            <span>Orders</span>
        </a>
    </nav>

    {{-- Bottom Section --}}
    <div class="mt-auto pt-6 border-t border-outline-variant">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg px-4 py-3 transition-all mb-2">
            <span class="material-symbols-outlined">store</span>
            <span>View Store</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 text-secondary hover:bg-surface-container-high rounded-lg px-4 py-3 transition-all">
                <span class="material-symbols-outlined">logout</span>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>
