<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\OrderRepository;
use App\Models\User;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private OrderRepository $orderRepo) {}

    public function index(): View
    {
        $stats = $this->orderRepo->getStats();
        $stats['total_customers'] = User::where('role', 'customer')->count();
        $stats['total_products'] = Product::where('status', 'active')->count();

        $recentOrders = $this->orderRepo->getRecent(5);
        $lowStockProducts = $this->orderRepo->getLowStockProducts(10);

        return view('admin.dashboard.index', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
