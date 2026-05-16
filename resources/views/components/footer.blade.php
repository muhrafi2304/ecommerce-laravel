{{-- Footer Component - Mobile First --}}
<footer class="bg-[#211f26] dark:bg-[#121217] border-t border-[#44464f] w-full mt-12 md:mt-section-gap">
    {{-- Main Footer Content --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-gutter px-4 md:px-margin-desktop py-8 md:py-section-gap max-w-container-max mx-auto">
        {{-- Brand Column --}}
        <div class="col-span-2 md:col-span-1">
            <span class="font-bold text-xl md:text-2xl text-[#e5e2e1] block mb-4 md:mb-6">SneakerID</span>
            <p class="text-sm text-[#cac5d5] mb-6 hidden md:block">
                The premier destination for high-heat sneakers and exclusive drops.
            </p>
            <div class="flex gap-3">
                <a href="#" class="w-9 h-9 rounded-full border border-[#44464f] flex items-center justify-center hover:bg-[#e5e2e1] hover:text-[#313030] dark:hover:bg-[#36343b] dark:hover:text-[#e5e2e1] transition-all">
                    <span class="material-symbols-outlined text-sm">public</span>
                </a>
                <a href="#" class="w-9 h-9 rounded-full border border-[#44464f] flex items-center justify-center hover:bg-[#e5e2e1] hover:text-[#313030] dark:hover:bg-[#36343b] dark:hover:text-[#e5e2e1] transition-all">
                    <span class="material-symbols-outlined text-sm">alternate_email</span>
                </a>
            </div>
        </div>

        {{-- Shop Column --}}
        <div>
            <h4 class="font-medium text-xs text-[#e5e2e1] mb-4 md:mb-6 uppercase tracking-wider">Shop</h4>
            <ul class="flex flex-col gap-3">
                <li><a href="{{ route('shop') }}" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Drops</a></li>
                <li><a href="{{ route('shop') }}" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">New Arrivals</a></li>
                <li><a href="{{ route('shop') }}" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Resale Market</a></li>
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Gift Cards</a></li>
            </ul>
        </div>

        {{-- Support Column --}}
        <div>
            <h4 class="font-medium text-xs text-[#e5e2e1] mb-4 md:mb-6 uppercase tracking-wider">Support</h4>
            <ul class="flex flex-col gap-3">
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Returns</a></li>
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Shipping</a></li>
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Track Order</a></li>
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Contact</a></li>
            </ul>
        </div>

        {{-- Legal Column --}}
        <div>
            <h4 class="font-medium text-xs text-[#e5e2e1] mb-4 md:mb-6 uppercase tracking-wider">Legal</h4>
            <ul class="flex flex-col gap-3">
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Privacy Policy</a></li>
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Terms of Service</a></li>
                <li><a href="#" class="text-sm text-[#cac5d5] hover:text-[#dde1ff] transition-colors">Cookie Policy</a></li>
            </ul>
        </div>
    </div>

    {{-- Copyright --}}
    <div class="border-t border-[#44464f] py-4 md:py-6 px-4 md:px-margin-desktop max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-3">
        <p class="font-medium text-[10px] text-[#cac5d5] uppercase tracking-wider">© 2024 SneakerID</p>
        <div class="flex items-center gap-4">
            <span class="material-symbols-outlined text-[#cac5d5] text-sm">credit_card</span>
            <span class="material-symbols-outlined text-[#cac5d5] text-sm">account_balance_wallet</span>
            <span class="material-symbols-outlined text-[#cac5d5] text-sm">local_atm</span>
        </div>
    </div>
</footer>