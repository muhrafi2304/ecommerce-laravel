@extends("layouts.app")

@section("title", " | Checkout")

@section("content")
<main class="max-w-container-max mx-auto px-4 md:px-margin-desktop py-8 md:py-12">
    <h1 class="font-bold text-2xl md:text-3xl text-[#e5e2e1] mb-6 md:mb-8">Checkout</h1>

    <form action="{{ route("checkout.store") }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-gutter">
            {{-- Main Content --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Shipping Address --}}
                <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 rounded-full bg-[#b7c4ff] text-[#003ec7] flex items-center justify-center font-bold text-sm">1</span>
                        <h2 class="font-semibold text-lg text-[#e5e2e1]">Shipping Address</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">First Name</label>
                            <input name="first_name" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter first name" type="text" required/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Last Name</label>
                            <input name="last_name" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter last name" type="text" required/>
                        </div>
                        <div class="md:col-span-2 flex flex-col gap-2">
                            <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Street Address</label>
                            <input name="address" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter street address" type="text" required/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">City</label>
                            <input name="city" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="Enter city" type="text" required/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-medium text-xs text-[#cac5d5] mb-2 uppercase tracking-wider">Postal Code</label>
                            <input name="postal_code" class="w-full px-4 py-3 bg-[#211f26] border border-[#44464f] rounded-lg text-[#e5e2e1] placeholder-[#cac5d5]/50 focus:border-[#b7c4ff] focus:ring-0 outline-none transition-all text-sm" placeholder="00000" type="text" required/>
                        </div>
                    </div>
                </div>

                {{-- Select Courier --}}
                <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 rounded-full bg-[#b7c4ff] text-[#003ec7] flex items-center justify-center font-bold text-sm">2</span>
                        <h2 class="font-semibold text-lg text-[#e5e2e1]">Select Courier</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="relative flex items-center p-4 md:p-6 border border-[#44464f] rounded-xl cursor-pointer hover:border-[#b7c4ff] transition-all peer-checked:border-[#b7c4ff]">
                            <input checked class="absolute opacity-0" name="courier" type="radio" value="express"/>
                            <div class="flex flex-col flex-1">
                                <span class="font-semibold text-[#e5e2e1]">Express Delivery</span>
                                <span class="text-sm text-[#cac5d5]">2-3 Business Days</span>
                            </div>
                            <span class="font-semibold text-[#b7c4ff]">$15.00</span>
                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-[#b7c4ff] rounded-xl pointer-events-none"></div>
                        </label>
                        <label class="relative flex items-center p-4 md:p-6 border border-[#44464f] rounded-xl cursor-pointer hover:border-[#b7c4ff] transition-all">
                            <input class="absolute opacity-0" name="courier" type="radio" value="next_day"/>
                            <div class="flex flex-col flex-1">
                                <span class="font-semibold text-[#e5e2e1]">Next Day Air</span>
                                <span class="text-sm text-[#cac5d5]">Guaranteed Tomorrow</span>
                            </div>
                            <span class="font-semibold text-[#b7c4ff]">$35.00</span>
                            <div class="absolute inset-0 border-2 border-transparent peer-checked:border-[#b7c4ff] rounded-xl pointer-events-none"></div>
                        </label>
                    </div>
                </div>

                {{-- Payment Proof --}}
                <div class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-8 rounded-full bg-[#b7c4ff] text-[#003ec7] flex items-center justify-center font-bold text-sm">3</span>
                        <h2 class="font-semibold text-lg text-[#e5e2e1]">Payment Proof</h2>
                    </div>
                    <div class="p-4 md:p-6 border border-[#44464f] rounded-xl bg-[#211f26]">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-[#b7c4ff]">credit_card</span>
                            <span class="font-semibold text-[#e5e2e1]">Transfer Payment</span>
                        </div>
                        <p class="text-sm text-[#cac5d5] mb-4">Upload your payment proof (transfer receipt).</p>
                        <input type="file" name="payment_proof" accept="image/*" class="w-full px-4 py-3 bg-[#121217] border border-[#44464f] rounded-lg text-[#cac5d5] text-sm file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:bg-[#b7c4ff] file:text-[#003ec7] file:font-medium file:text-sm hover:file:bg-[#dde1ff] transition-all cursor-pointer" required/>
                    </div>
                </div>
            </div>

            {{-- Order Summary Sidebar --}}
            <div class="lg:col-span-4">
                <aside class="bg-[#121217] border border-[#44464f] rounded-xl p-4 md:p-6 sticky top-24">
                    <h3 class="font-semibold text-lg text-[#e5e2e1] mb-4 md:mb-6">Order Summary</h3>
                    <div class="space-y-3 md:space-y-4 mb-6">
                        <div class="flex justify-between text-sm text-[#cac5d5]">
                            <span>Subtotal</span>
                            <span class="font-semibold text-[#e5e2e1]">${{ number_format($subtotal ?? 0, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-[#cac5d5]">
                            <span>Shipping</span>
                            <span class="font-semibold text-[#e5e2e1]">$15.00</span>
                        </div>
                        <div class="h-px bg-[#44464f]"></div>
                        <div class="flex justify-between">
                            <span class="font-semibold text-[#e5e2e1]">Total</span>
                            <span class="font-bold text-lg text-[#b7c4ff]">${{ number_format(($subtotal ?? 0) + 15, 2) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-[#b7c4ff] text-[#003ec7] py-3 md:py-4 rounded-full font-semibold text-sm md:text-base hover:bg-[#dde1ff] active:scale-[0.98] transition-all shadow-md">
                        Place Order
                    </button>
                </aside>
            </div>
        </div>
    </form>
</main>
@endsection