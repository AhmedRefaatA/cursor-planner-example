<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Product Repository Interface
 */
interface ProductRepositoryInterface
{
    /**
     * Get all products.
     */
    public function getAll(): Collection;

    /**
     * Get paginated products.
     */
    public function getPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    /**
     * Find product by ID.
     */
    public function findById(int $id): ?Product;

    /**
     * Find product by ID with relationships.
     */
    public function findByIdWithRelations(int $id, array $relations = []): ?Product;

    /**
     * Create a new product.
     */
    public function create(array $data): Product;

    /**
     * Update product by ID.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete product by ID.
     */
    public function delete(int $id): bool;

    /**
     * Get active products.
     */
    public function getActive(): Collection;

    /**
     * Get products in stock.
     */
    public function getInStock(): Collection;

    /**
     * Get products by category.
     */
    public function getByCategory(int $categoryId): Collection;

    /**
     * Search products by name.
     */
    public function searchByName(string $query): Collection;

    /**
     * Update product stock.
     */
    public function updateStock(int $id, int $quantity): bool;

    /**
     * Get all products with category relationship.
     */
    public function getAllWithCategory(): Collection;
} 