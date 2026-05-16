<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository
{
    public function __construct(private Category $model) {}

    public function getAll(): Collection
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    public function getBySlug(string $slug): ?Category
    {
        return $this->model->where('slug', $slug)->first();
    }
}
