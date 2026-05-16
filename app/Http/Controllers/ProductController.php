<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}

    public function index(): View
    {
        $filters = request()->only(['brand', 'category', 'gender', 'min_price', 'max_price', 'search', 'sort_by', 'sort_dir', 'per_page']);
        $products = $this->productService->getProducts($filters);

        return view('shop.index', ['products' => $products]);
    }

    public function show(string $slug): View
    {
        $product = $this->productService->getProduct($slug);

        if (!$product) {
            abort(404);
        }

        $ogImage = $product->thumbnail 
            ? Storage::disk('public')->url($product->thumbnail)
            : null;

        return view('shop.show', [
            'product' => $product,
            'seoTitle' => "{$product->name} - SneakerID",
            'seoDescription' => strip_tags($product->description),
            'ogImage' => $ogImage,
        ]);
    }
}
