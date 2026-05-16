<?php

namespace App\Http\Controllers;

use App\Repositories\BrandRepository;
use App\Services\ProductService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private BrandRepository $brandRepo
    ) {}

    public function index(): View
    {
        $featuredProducts = $this->productService->getFeatured();
        $recentProducts = $this->productService->getProducts(['per_page' => 8]);
        $brands = $this->brandRepo->getAll();

        return view('home.index', [
            'featuredProducts' => $featuredProducts,
            'recentProducts' => $recentProducts,
            'brands' => $brands,
            'seoTitle' => 'SneakerID - Premium Sneakers & Streetwear',
            'seoDescription' => 'Discover the latest premium sneakers from Nike, Adidas, Jordan, New Balance, and more. Free shipping on orders over $150.',
        ]);
    }
}
