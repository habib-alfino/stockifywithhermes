<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;

class CategoryService
{
    public function __construct(private CategoryRepository $categories) {}

    public function all()
    {
        return $this->categories->all();
    }

    public function list(?string $search = null)
    {
        return $this->categories->paginate($search);
    }

    public function create(array $data): Category
    {
        return $this->categories->create($data);
    }

    public function update(Category $category, array $data): Category
    {
        return $this->categories->update($category, $data);
    }

    public function delete(Category $category): void
    {
        $this->categories->delete($category);
    }
}
