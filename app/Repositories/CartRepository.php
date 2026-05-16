<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;

class CartRepository
{
    public function __construct(private Cart $model) {}

    public function getByUser($user): ?Cart
    {
        return $this->model
            ->with(['items.product', 'items.product.images'])
            ->where('user_id', $user->id)
            ->first();
    }

    public function getOrCreateForUser($user): Cart
    {
        $cart = $this->model->where('user_id', $user->id)->first();

        if (!$cart) {
            $cart = $this->model->create(['user_id' => $user->id]);
        }

        return $cart->load(['items.product', 'items.product.images']);
    }

    public function sync($user, array $items): Cart
    {
        $cart = $this->getOrCreateForUser($user);

        // Clear existing items
        $cart->items()->delete();

        // Add new items
        foreach ($items as $item) {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'size' => $item['size'] ?? null,
            ]);
        }

        return $cart->load(['items.product', 'items.product.images']);
    }

    public function clear($user): void
    {
        $cart = $this->model->where('user_id', $user->id)->first();
        if ($cart) {
            $cart->items()->delete();
        }
    }
}
