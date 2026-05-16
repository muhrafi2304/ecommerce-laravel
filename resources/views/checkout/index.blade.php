@extends("layouts.app")

@section("title", " | Checkout")

@section("content")
<main class="max-w-container-max mx-auto px-margin-desktop py-12">
    <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-12 lg:col-span-8 flex flex-col gap-12">
            <section>
                <div class="flex items-center gap-4 mb-8">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">1</span>
                    <h2 class="font-headline-md text-headline-md">Shipping Address</h2>
                </div>
                <form action="{{ route("checkout.store") }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-2 gap-6">
                        <div class="col-span-2 md:col-span-1 flex flex-col gap-2">
                            <label class="font-label-caps text-label-caps text-on-surface-variant">First Name</label>
                            <input name="first_name" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter first name" type="text" required/>
                        </div>
                        <div class="col-span-2 md:col-span-1 flex flex-col gap-2">
                            <label class="font-label-caps text-label-caps text-on-surface-variant">Last Name</label>
                            <input name="last_name" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter last name" type="text" required/>
                        </div>
                        <div class="col-span-2 flex flex-col gap-2">
                            <label class="font-label-caps text-label-caps text-on-surface-variant">Street Address</label>
                            <input name="address" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter street address" type="text" required/>
                        </div>
                        <div class="col-span-2 md:col-span-1 flex flex-col gap-2">
                            <label class="font-label-caps text-label-caps text-on-surface-variant">City</label>
                            <input name="city" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="Enter city" type="text" required/>
                        </div>
                        <div class="col-span-2 md:col-span-1 flex flex-col gap-2">
                            <label class="font-label-caps text-label-caps text-on-surface-variant">Postal Code</label>
                            <input name="postal_code" class="border-b-2 border-outline-variant bg-transparent py-3 focus:border-primary focus:ring-0 transition-colors outline-none" placeholder="00000" type="text" required/>
                        </div>
                    </div>
            </section>
            <section>
                <div class="flex items-center gap-4 mb-8 mt-8">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">2</span>
                    <h2 class="font-headline-md text-headline-md">Select Courier</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="relative flex items-center p-6 border border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-all duration-200 group">
                        <input checked class="hidden peer" name="courier" type="radio" value="express"/>
                        <div class="flex flex-col flex-1"><span class="font-bold text-on-surface">Express Delivery</span><span class="text-on-surface-variant text-sm">2-3 Business Days</span></div>
                        <span class="font-bold text-primary">$15.00</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-primary rounded-xl"></div>
                    </label>
                    <label class="relative flex items-center p-6 border border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-all duration-200 group">
                        <input class="hidden peer" name="courier" type="radio" value="next_day"/>
                        <div class="flex flex-col flex-1"><span class="font-bold text-on-surface">Next Day Air</span><span class="text-on-surface-variant text-sm">Guaranteed Tomorrow</span></div>
                        <span class="font-bold text-primary">$35.00</span>
                        <div class="absolute inset-0 border-2 border-transparent peer-checked:border-primary rounded-xl"></div>
                    </label>
                </div>
            </section>
            <section>
                <div class="flex items-center gap-4 mb-8 mt-8">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">3</span>
                    <h2 class="font-headline-md text-headline-md">Payment Proof</h2>
                </div>
                <div class="p-6 border border-outline-variant rounded-xl bg-surface-container-lowest">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="material-symbols-outlined text-primary">credit_card</span>
                        <span class="font-bold">Transfer Payment</span>
                    </div>
                    <p class="text-on-surface-variant text-sm mb-4">Upload your payment proof (transfer receipt).</p>
                    <input type="file" name="payment_proof" accept="image/*" class="w-full border border-outline-variant rounded-lg p-4 bg-transparent focus:border-primary focus:ring-0" required/>
                </div>
            </section>
        </div>
        <div class="col-span-12 lg:col-span-4">
            <aside class="sticky top-28 flex flex-col gap-8">
                <div class="bg-surface-container-lowest p-8 border border-outline-variant rounded-xl shadow-sm">
                    <h3 class="font-headline-md text-headline-md mb-6">Order Summary</h3>
                    <div class="h-[1px] bg-outline-variant/30 mb-6"></div>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-on-surface-variant"><span>Subtotal</span><span class="font-bold">${{ number_format($subtotal ?? 0, 2) }}</span></div>
                        <div class="flex justify-between text-on-surface-variant"><span>Shipping</span><span class="font-bold">$15.00</span></div>
                        <div class="h-[1px] bg-outline-variant/30 my-4"></div>
                        <div class="flex justify-between text-on-surface"><span class="font-headline-md text-headline-md">Total</span><span class="font-headline-md text-headline-md text-primary">${{ number_format(($subtotal ?? 0) + 15, 2) }}</span></div>
                    </div>
                    <button type="submit" class="w-full bg-primary text-on-primary py-5 rounded-full font-bold text-lg hover:bg-primary/90 transition-all shadow-lg active:scale-95">Place Order</button>
                </div>
            </aside>
        </div>
    </div>
</form>
</main>
@endsection
