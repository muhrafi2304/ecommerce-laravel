<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    public function index(): View
    {
        $orders = $this->orderService->getOrders(auth()->user());

        return view('orders.index', ['orders' => $orders]);
    }

    public function show(string $invoice): View
    {
        $order = $this->orderService->getOrder($invoice);

        if (!$order || $order->user_id !== auth()->id()) {
            abort(404);
        }

        return view('orders.show', ['order' => $order]);
    }
}
