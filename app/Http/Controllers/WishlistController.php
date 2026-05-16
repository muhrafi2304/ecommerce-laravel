<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(private WishlistService $wishlistService) {}

    public function index(): View
    {
        $wishlist = $this->wishlistService->getForUser(auth()->user());

        return view('wishlist.index', ['wishlist' => $wishlist]);
    }

    public function toggle(Product $product): RedirectResponse
    {
        $added = $this->wishlistService->toggle(auth()->user(), $product);

        $message = $added ? 'Added to wishlist' : 'Removed from wishlist';

        return redirect()->back()->with('success', $message);
    }
}
