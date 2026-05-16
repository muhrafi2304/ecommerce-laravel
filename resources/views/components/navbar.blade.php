{{-- Navbar Component - Glassmorphism fixed top --}}
<header class="bg-surface/80 dark:bg-background/80 backdrop-blur-xl border-b border-outline-variant/30 docked full-width top-0 sticky z-50 shadow-sm">
    <nav class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-container-max mx-auto">
        {{-- Logo --}}
        <a href="/" class="font-headline-xl text-headline-xl tracking-tighter text-on-surface dark:text-surface-bright">SneakerID</a>

        {{-- Desktop Nav Links --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors duration-200 {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary pb-1' : '' }}">
                Home
            </a>
            <a href="{{ route('shop') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors duration-200 {{ request()->routeIs('shop.*') ? 'text-primary border-b-2 border-primary pb-1' : '' }}">
                Shop
            </a>
        </div>

        {{-- Right Icons --}}
        <div class="flex items-center gap-4">
            {{-- Search --}}
            <button class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-all duration-200 p-2 rounded-full" title="Search">
                search
            </button>

            {{-- Wishlist --}}
            <a href="{{ route('wishlist.index') }}" class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-all duration-200 p-2 rounded-full" title="Wishlist">
                favorite
            </a>

            {{-- Cart with Badge --}}
            <a href="{{ route('cart.index') }}" class="relative material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-all duration-200 p-2 rounded-full" title="Cart">
                shopping_cart
                @php $cartCount = \App\Services\CartService::getCartCount(auth()->user()); @endphp
                @if($cartCount > 0)
                    <span class="absolute top-1 right-1 bg-primary text-on-primary text-[10px] w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                @endif
            </a>

            {{-- Dark Mode Toggle --}}
            <x-dark-toggle />

            {{-- User Dropdown --}}
            @auth
                <div class="relative ml-2">
                    <button id="user-menu-button" class="w-8 h-8 rounded-full bg-surface-container-highest overflow-hidden border-2 border-outline-variant/30 hover:border-primary transition-all">
                        @if(auth()->user()->profile_photo)
                            <img src="{{ auth()->user()->profile_photo }}" alt="User profile" class="w-full h-full object-cover" />
                        @else
                            <span class="material-symbols-outlined text-on-surface-variant">person</span>
                        @endif
                    </button>
                    {{-- Dropdown Menu --}}
                    <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-surface-container-lowest border border-outline-variant rounded-xl shadow-lg overflow-hidden">
                        <div class="px-4 py-3 border-b border-outline-variant">
                            <p class="font-bold text-on-surface">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-on-surface-variant">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('orders.index') }}" class="block px-4 py-3 text-on-surface-variant hover:bg-surface-container-low transition-all">
                            My Orders
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-3 text-on-surface-variant hover:bg-surface-container-low transition-all">
                            Wishlist
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-secondary hover:bg-surface-container-low transition-all">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="font-label-caps text-label-caps text-primary hover:underline">Sign In</a>
            @endauth

            {{-- Mobile Menu Button --}}
            <button id="mobile-menu-button" class="md:hidden material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-all duration-200 p-2 rounded-full">
                menu
            </button>
        </div>
    </nav>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-outline-variant/30 bg-surface/95 dark:bg-background/95">
        <div class="px-margin-mobile py-4 flex flex-col gap-4">
            <a href="{{ route('home') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">
                Home
            </a>
            <a href="{{ route('shop') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">
                Shop
            </a>
            @auth
                <a href="{{ route('orders.index') }}" class="font-label-caps text-label-caps text-on-surface-variant hover:text-primary transition-colors">
                    My Orders
                </a>
            @endauth
        </div>
    </div>
</header>

<script>
    // User dropdown toggle
    document.getElementById('user-menu-button')?.addEventListener('click', function(e) {
        e.stopPropagation();
        const dropdown = document.getElementById('user-dropdown');
        dropdown.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        document.getElementById('user-dropdown')?.classList.add('hidden');
    });

    // Mobile menu toggle
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        document.getElementById('mobile-menu')?.classList.toggle('hidden');
    });
</script>
