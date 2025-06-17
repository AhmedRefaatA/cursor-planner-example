<?php

namespace App\Repositories\Implementations;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Product Repository Implementation
 */
class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Product model instance.
     */
    protected Product $model;

    /**
     * Constructor.
     */
    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    /**
     * Get all products.
     */
    public function getAll(): Collection
    {
        return $this->model->with(['category', 'images'])->get();
    }

    /**
     * Get paginated products.
     */
    public function getPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with(['category', 'images']);

        // Apply filters
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Find product by ID.
     */
    public function findById(int $id): ?Product
    {
        return $this->model->find($id);
    }

    /**
     * Find product by ID with relationships.
     */
    public function findByIdWithRelations(int $id, array $relations = []): ?Product
    {
        $defaultRelations = ['category', 'images'];
        $relations = empty($relations) ? $defaultRelations : $relations;
        
        return $this->model->with($relations)->find($id);
    }

    /**
     * Create a new product.
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * Update product by ID.
     */
    public function update(int $id, array $data): bool
    {
        $product = $this->findById($id);
        
        if (!$product) {
            return false;
        }

        return $product->update($data);
    }

    /**
     * Delete product by ID.
     */
    public function delete(int $id): bool
    {
        $product = $this->findById($id);
        
        if (!$product) {
            return false;
        }

        return $product->delete();
    }

    /**
     * Get active products.
     */
    public function getActive(): Collection
    {
        return $this->model->active()->with(['category', 'images'])->get();
    }

    /**
     * Get products in stock.
     */
    public function getInStock(): Collection
    {
        return $this->model->inStock()->with(['category', 'images'])->get();
    }

    /**
     * Get products by category.
     */
    public function getByCategory(int $categoryId): Collection
    {
        return $this->model->where('category_id', $categoryId)
            ->with(['category', 'images'])
            ->get();
    }

    /**
     * Search products by name.
     */
    public function searchByName(string $query): Collection
    {
        return $this->model->where('name', 'like', '%' . $query . '%')
            ->with(['category', 'images'])
            ->get();
    }

    /**
     * Update product stock.
     */
    public function updateStock(int $id, int $quantity): bool
    {
        $product = $this->findById($id);
        
        if (!$product) {
            return false;
        }

        return $product->update(['stock' => $quantity]);
    }

    /**
     * Get all products with category relationship.
     */
    public function getAllWithCategory(): Collection
    {
        return $this->model->with('category')->get();
    }
} 