<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(): View
    {
        $cart = $this->cartService->getCart(auth()->user());
        $totals = $this->cartService->getTotal($cart);

        return view('cart.index', [
            'cart' => $cart,
            'totals' => $totals,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->cartService->addItem(auth()->user(), $request->only(['product_id', 'quantity', 'size']));

        return redirect()->route('cart.index')->with('success', 'Item added to cart');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->authorize('update', $cartItem);

        $this->cartService->updateItem($cartItem, $request->quantity ?? 0);

        return redirect()->route('cart.index')->with('success', 'Cart updated');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $this->authorize('delete', $cartItem);

        $this->cartService->removeItem($cartItem);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart');
    }
}
