<?php

namespace App\Repositories\Interfaces;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Order Repository Interface
 */
interface OrderRepositoryInterface
{
    /**
     * Get all orders.
     */
    public function getAll(): Collection;

    /**
     * Get paginated orders.
     */
    public function getPaginated(int $perPage = 15): LengthAwarePaginator;

    /**
     * Find order by ID.
     */
    public function findById(int $id): ?Order;

    /**
     * Find order by ID with items.
     */
    public function findByIdWithItems(int $id): ?Order;

    /**
     * Create a new order.
     */
    public function create(array $data): Order;

    /**
     * Update order by ID.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete order by ID.
     */
    public function delete(int $id): bool;

    /**
     * Get orders by user.
     */
    public function getByUser(User $user): Collection;

    /**
     * Get orders by status.
     */
    public function getByStatus(string $status): Collection;

    /**
     * Get recent orders.
     */
    public function getRecent(int $limit = 10): Collection;

    /**
     * Update order status.
     */
    public function updateStatus(int $id, string $status): bool;

    /**
     * Get all orders with relationships.
     */
    public function getAllWithRelations(array $relations = []): Collection;

    /**
     * Find order by ID with relationships.
     */
    public function findByIdWithRelations(int $id, array $relations = []): ?Order;
} 