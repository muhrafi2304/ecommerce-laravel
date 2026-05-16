{{-- Navbar Component - Mobile First --}}
<header class="bg-[#141316] dark:bg-[#1c1b1f] border-b border-[#44464f] fixed w-full top-0 left-0 right-0 z-50">
    <nav class="flex justify-between items-center w-full px-4 md:px-margin-desktop py-3 md:py-4 max-w-container-max mx-auto">
        {{-- Logo --}}
        <a href="/" class="font-bold text-xl md:text-2xl text-[#e5e2e1]">SneakerID</a>

        {{-- Desktop Nav Links --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="font-medium text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors {{ request()->routeIs('home') ? 'text-[#dde1ff] border-b-2 border-[#b7c4ff] pb-1' : '' }}">
                Home
            </a>
            <a href="{{ route('shop') }}" class="font-medium text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors {{ request()->routeIs('shop.*') ? 'text-[#dde1ff] border-b-2 border-[#b7c4ff] pb-1' : '' }}">
                Shop
            </a>
        </div>

        {{-- Right Icons --}}
        <div class="flex items-center gap-1 md:gap-2">
            {{-- Search - Desktop Only --}}
            <form action="{{ route('shop') }}" method="GET" class="hidden md:relative md:flex">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="w-48 lg:w-64 pl-10 pr-4 py-2 bg-[#211f26] border border-[#44464f] rounded-full text-sm text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-2 focus:ring-[#b7c4ff]/20 outline-none transition-all"/>
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5] text-xl">search</span>
            </form>

            {{-- Search Toggle - Mobile --}}
            <button id="search-toggle" class="md:hidden material-symbols-outlined text-[#cac5d5] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all p-2 rounded-full">
                search
            </button>

            {{-- Wishlist --}}
            <a href="{{ route('wishlist.index') }}" class="relative material-symbols-outlined text-[#cac5d5] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all p-2 rounded-full" title="Wishlist">
                favorite
                @php $wishlistCount = auth()->check() ? \App\Models\Wishlist::where('user_id', auth()->id())->count() : 0; @endphp
                @if($wishlistCount > 0)
                    <span class="absolute top-1 right-1 bg-[#ffb4aa] text-[#410001] text-[10px] w-4 h-4 flex items-center justify-center rounded-full">{{ $wishlistCount }}</span>
                @endif
            </a>

            {{-- Cart --}}
            <a href="{{ route('cart.index') }}" class="relative material-symbols-outlined text-[#cac5d5] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all p-2 rounded-full" title="Cart">
                shopping_cart
                @php $cartCount = auth()->check() ? app(\App\Services\CartService::class)->getCount(auth()->user()) : 0; @endphp
                @if($cartCount > 0)
                    <span class="absolute top-1 right-1 bg-[#b7c4ff] text-[#003ec7] text-[10px] w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                @endif
            </a>

            {{-- Dark Mode Toggle --}}
            <x-dark-toggle />

            {{-- User Menu --}}
            @auth
                <div class="relative ml-1 md:ml-2">
                    <button id="user-menu-button" class="w-8 h-8 rounded-full bg-[#36343b] dark:bg-[#1c1b1f] overflow-hidden border-2 border-[#44464f] hover:border-[#b7c4ff] transition-all">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ auth()->user()->profile_photo }}" alt="User" class="w-full h-full object-cover" />
                        @else
                            <span class="material-symbols-outlined text-[#cac5d5] text-sm">person</span>
                        @endif
                    </button>
                    <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-[#121217] dark:bg-[#121217] border border-[#44464f] rounded-xl shadow-lg overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-[#44464f]">
                            <p class="font-bold text-[#e5e2e1]">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-[#cac5d5]">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('orders.index') }}" class="block px-4 py-3 text-sm text-[#cac5d5] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all">My Orders</a>
                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-3 text-sm text-[#cac5d5] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all">Wishlist</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-sm text-[#ffb4aa] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all">Sign Out</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="font-medium text-sm text-[#b7c4ff] hover:underline ml-2">Sign In</a>
            @endauth

            {{-- Mobile Menu Button --}}
            <button id="mobile-menu-button" class="md:hidden material-symbols-outlined text-[#cac5d5] hover:bg-[#211f26] dark:hover:bg-[#121217] transition-all p-2 rounded-full">
                menu
            </button>
        </div>
    </nav>

    {{-- Mobile Search Bar --}}
    <div id="mobile-search" class="hidden px-4 pb-4 md:hidden bg-[#141316] dark:bg-[#1c1b1f] border-t border-[#44464f]">
        <form action="{{ route('shop') }}" method="GET" class="relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search sneakers..." class="w-full pl-10 pr-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] outline-none"/>
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#cac5d5]">search</span>
        </form>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-[#141316] dark:bg-[#1c1b1f] border-t border-[#44464f]">
        <div class="px-4 py-4 flex flex-col gap-3">
            <a href="{{ route('home') }}" class="font-medium text-[#cac5d5] hover:text-[#dde1ff] transition-colors {{ request()->routeIs('home') ? 'text-[#dde1ff]' : '' }}">Home</a>
            <a href="{{ route('shop') }}" class="font-medium text-[#cac5d5] hover:text-[#dde1ff] transition-colors {{ request()->routeIs('shop.*') ? 'text-[#dde1ff]' : '' }}">Shop</a>
            @auth
                <a href="{{ route('orders.index') }}" class="font-medium text-[#cac5d5] hover:text-[#dde1ff] transition-colors">My Orders</a>
                <a href="{{ route('wishlist.index') }}" class="font-medium text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Wishlist</a>
                <a href="{{ route('cart.index') }}" class="font-medium text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Cart</a>
            @endauth
        </div>
    </div>
</header>

{{-- Spacer for fixed header --}}
<div class="h-16 md:h-20"></div>

<script>
    document.getElementById('user-menu-button')?.addEventListener('click', function(e) {
        e.stopPropagation();
        document.getElementById('user-dropdown').classList.toggle('hidden');
    });

    document.addEventListener('click', function() {
        document.getElementById('user-dropdown')?.classList.add('hidden');
    });

    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    document.getElementById('search-toggle')?.addEventListener('click', function() {
        document.getElementById('mobile-search').classList.toggle('hidden');
    });
</script>