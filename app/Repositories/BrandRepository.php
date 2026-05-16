<?php

namespace App\Repositories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Collection;

class BrandRepository
{
    public function __construct(private Brand $model) {}

    public function getAll(): Collection
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    public function getBySlug(string $slug): ?Brand
    {
        return $this->model->where('slug', $slug)->first();
    }
}
