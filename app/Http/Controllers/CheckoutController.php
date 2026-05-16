<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService
    ) {}

    public function index(): View
    {
        $cart = $this->cartService->getCart(auth()->user());
        $totals = $this->cartService->getTotal($cart);

        return view('checkout.index', [
            'cart' => $cart,
            'totals' => $totals,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment-proofs', 'public');
            $data['payment_proof'] = $path;
        }

        $order = $this->orderService->checkout(auth()->user(), $data);

        return redirect()->route('orders.show', $order->invoice_number)
            ->with('success', 'Order placed successfully!');
    }
}
