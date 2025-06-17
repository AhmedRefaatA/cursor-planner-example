<?php

namespace App\Repositories\Implementations;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Category Repository Implementation
 */
class CategoryRepository implements CategoryRepositoryInterface
{
    /**
     * Category model instance.
     */
    protected Category $model;

    /**
     * Constructor.
     */
    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    /**
     * Get all categories.
     */
    public function getAll(): Collection
    {
        return $this->model->orderBy('name')->get();
    }

    /**
     * Find category by ID.
     */
    public function findById(int $id): ?Category
    {
        return $this->model->find($id);
    }

    /**
     * Create a new category.
     */
    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    /**
     * Update category by ID.
     */
    public function update(int $id, array $data): bool
    {
        $category = $this->findById($id);
        
        if (!$category) {
            return false;
        }

        return $category->update($data);
    }

    /**
     * Delete category by ID.
     */
    public function delete(int $id): bool
    {
        $category = $this->findById($id);
        
        if (!$category) {
            return false;
        }

        return $category->delete();
    }

    /**
     * Get categories with products count.
     */
    public function getWithProductsCount(): Collection
    {
        return $this->model->withCount('products')->orderBy('name')->get();
    }
} 