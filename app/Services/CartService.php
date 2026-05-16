<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Repositories\CartRepository;
use Illuminate\Database\Eloquent\Collection;

class CartService
{
    public function __construct(private CartRepository $repo) {}

    public function getCart($user): Cart
    {
        return $this->repo->getOrCreateForUser($user);
    }

    public function addItem($user, array $data): CartItem
    {
        $cart = $this->repo->getOrCreateForUser($user);
        $product = Product::findOrFail($data['product_id']);

        // Check if item already exists in cart
        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('size', $data['size'] ?? null)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $data['quantity']);
            return $existingItem->fresh();
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
            'size' => $data['size'] ?? null,
        ]);
    }

    public function updateItem(CartItem $item, int $qty): CartItem
    {
        if ($qty <= 0) {
            $item->delete();
            return $item;
        }

        $item->update(['quantity' => $qty]);
        return $item->fresh();
    }

    public function removeItem(CartItem $item): bool
    {
        return $item->delete();
    }

    public function clearCart($user): void
    {
        $this->repo->clear($user);
    }

    public function getCount($user): int
    {
        $cart = $this->repo->getOrCreateForUser($user);
        return $cart->items->sum('quantity');
    }

    public function getTotal(Cart $cart): array
    {
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $subtotal += $item->product->price * $item->quantity;
        }

        return [
            'subtotal' => $subtotal,
            'item_count' => $cart->items->count(),
        ];
    }
}
