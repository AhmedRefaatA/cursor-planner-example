<?php

namespace App\Repositories\Interfaces;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

/**
 * Category Repository Interface
 */
interface CategoryRepositoryInterface
{
    /**
     * Get all categories.
     */
    public function getAll(): Collection;

    /**
     * Find category by ID.
     */
    public function findById(int $id): ?Category;

    /**
     * Create a new category.
     */
    public function create(array $data): Category;

    /**
     * Update category by ID.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete category by ID.
     */
    public function delete(int $id): bool;

    /**
     * Get categories with products count.
     */
    public function getWithProductsCount(): Collection;
} 