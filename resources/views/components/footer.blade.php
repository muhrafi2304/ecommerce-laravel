{{-- Footer Component --}}
<footer class="bg-surface-container-highest dark:bg-inverse-surface w-full relative mt-section-gap">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop py-section-gap max-w-container-max mx-auto">
        {{-- Brand Column --}}
        <div class="col-span-1 md:col-span-1">
            <span class="font-headline-xl text-headline-xl text-on-surface dark:text-surface-bright block mb-6">SneakerID</span>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8">
                The premier destination for high-heat sneakers and exclusive drops. Built for the modern collector.
            </p>
            <div class="flex gap-4">
                <a href="#" class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-on-surface hover:text-surface transition-all">
                    <span class="material-symbols-outlined">public</span>
                </a>
                <a href="#" class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-on-surface hover:text-surface transition-all">
                    <span class="material-symbols-outlined">alternate_email</span>
                </a>
            </div>
        </div>

        {{-- Shop Column --}}
        <div>
            <h4 class="font-label-caps text-label-caps text-on-surface dark:text-surface-bright mb-6">SHOP</h4>
            <ul class="flex flex-col gap-4">
                <li><a href="{{ route('shop') }}" class="text-on-surface-variant hover:text-primary transition-colors">Drops</a></li>
                <li><a href="{{ route('shop') }}" class="text-on-surface-variant hover:text-primary transition-colors">New Arrivals</a></li>
                <li><a href="{{ route('shop') }}" class="text-on-surface-variant hover:text-primary transition-colors">Resale Market</a></li>
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Gift Cards</a></li>
            </ul>
        </div>

        {{-- Support Column --}}
        <div>
            <h4 class="font-label-caps text-label-caps text-on-surface dark:text-surface-bright mb-6">SUPPORT</h4>
            <ul class="flex flex-col gap-4">
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Returns</a></li>
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Shipping</a></li>
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Track Order</a></li>
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Contact</a></li>
            </ul>
        </div>

        {{-- Legal Column --}}
        <div>
            <h4 class="font-label-caps text-label-caps text-on-surface dark:text-surface-bright mb-6">LEGAL</h4>
            <ul class="flex flex-col gap-4">
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Privacy Policy</a></li>
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Terms of Service</a></li>
                <li><a href="#" class="text-on-surface-variant hover:text-primary transition-colors">Cookie Policy</a></li>
            </ul>
        </div>
    </div>

    {{-- Copyright --}}
    <div class="border-t border-outline-variant/30 py-8 px-margin-desktop max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-label-caps text-[10px] text-on-surface-variant">© 2024 SneakerID. Built for the High-Heat Collector.</p>
        <div class="flex items-center gap-6">
            <span class="material-symbols-outlined text-on-surface-variant">credit_card</span>
            <span class="material-symbols-outlined text-on-surface-variant">account_balance_wallet</span>
            <span class="material-symbols-outlined text-on-surface-variant">local_atm</span>
        </div>
    </div>
</footer>
