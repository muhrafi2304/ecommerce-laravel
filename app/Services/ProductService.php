<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function __construct(private ProductRepository $repo) {}

    public function getProducts(array $filters = []): LengthAwarePaginator
    {
        return $this->repo->getFiltered($filters);
    }

    public function getProduct(string $slug): ?\App\Models\Product
    {
        return \App\Models\Product::with(['brand', 'category', 'images'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->first();
    }

    public function getFeatured(): Collection
    {
        return $this->repo->getFeatured();
    }

    public function search(string $query): Collection
    {
        return $this->repo->search($query);
    }
}
