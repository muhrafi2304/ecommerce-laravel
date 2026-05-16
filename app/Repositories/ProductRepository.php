<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository
{
    public function __construct(private Product $model) {}

    public function getActiveWithRelations(): Collection
    {
        return $this->model
            ->with(['brand', 'category', 'images'])
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getFiltered(array $filters): LengthAwarePaginator
    {
        $query = $this->model->with(['brand', 'category', 'images'])
            ->where('status', 'active');

        if (!empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';
        $query->orderBy($sortBy, $sortDir);

        $perPage = min(100, max(1, (int) ($filters['per_page'] ?? 12)));
        return $query->paginate($perPage);
    }

    public function getFeatured(): Collection
    {
        return $this->model
            ->with(['brand', 'category', 'images'])
            ->where('status', 'active')
            ->where('is_featured', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
    }

    public function search(string $query): Collection
    {
        return $this->model
            ->with(['brand', 'category', 'images'])
            ->where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    public function withPagination(array $filters = []): LengthAwarePaginator
    {
        return $this->getFiltered($filters);
    }
}
