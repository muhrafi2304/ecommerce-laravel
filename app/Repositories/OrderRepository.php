<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderRepository
{
    public function __construct(private Order $model) {}

    public function getByUser($user): Collection
    {
        return $this->model
            ->with(['items.product', 'statusHistories'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getByInvoice(string $invoice): ?Order
    {
        return $this->model
            ->with(['items.product', 'statusHistories'])
            ->where('invoice_number', $invoice)
            ->first();
    }

    public function getAllWithUsers(): Collection
    {
        return $this->model
            ->with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getStats(): array
    {
        $totalOrders = $this->model->count();
        $totalRevenue = $this->model->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'refunded')
            ->sum('total_amount');

        $pendingOrders = $this->model->where('status', 'pending')->count();
        $completedOrders = $this->model->where('status', 'completed')->count();

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'pending_orders' => $pendingOrders,
            'completed_orders' => $completedOrders,
        ];
    }

    public function getRecent(int $limit = 5): Collection
    {
        return $this->model
            ->with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getLowStockProducts(int $threshold = 10): Collection
    {
        return DB::table('products')
            ->where('stock', '<', $threshold)
            ->where('status', 'active')
            ->orderBy('stock', 'asc')
            ->limit(10)
            ->get();
    }
}
