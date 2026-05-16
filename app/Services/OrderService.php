<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public function __construct(private OrderRepository $repo) {}

    public function checkout($user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cart = Cart::with(['items.product'])->where('user_id', $user->id)->firstOrFail();

            if ($cart->items->isEmpty()) {
                throw new \Exception('Cart is empty');
            }

            // Calculate total
            $totalAmount = 0;
            foreach ($cart->items as $item) {
                $totalAmount += $item->product->price * $item->quantity;
            }

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'invoice_number' => $this->generateInvoiceNumber(),
                'total_amount' => $totalAmount,
                'shipping_address' => $data['shipping_address'],
                'courier' => $data['courier'],
                'status' => 'pending',
                'payment_proof' => $data['payment_proof'] ?? null,
            ]);

            // Create order items and decrement stock
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'size' => $item->size,
                    'price' => $item->product->price,
                ]);

                // Decrement stock with lockForUpdate
                Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->decrement('stock', $item->quantity);
            }

            // Create status history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'note' => 'Order created',
            ]);

            // Clear cart
            $cart->items()->delete();

            return $order->load(['items.product', 'statusHistories']);
        });
    }

    public function generateInvoiceNumber(): string
    {
        $date = date('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        return "INV-{$date}-{$random}";
    }

    public function getOrders($user)
    {
        return $this->repo->getByUser($user);
    }

    public function getOrder(string $invoice)
    {
        return $this->repo->getByInvoice($invoice);
    }

    public function updateStatus(Order $order, string $status, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $status, $note) {
            $order->update(['status' => $status]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $status,
                'note' => $note,
            ]);

            return $order->fresh(['items.product', 'statusHistories']);
        });
    }
}
