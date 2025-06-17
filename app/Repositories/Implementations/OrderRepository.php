<?php

namespace App\Repositories\Implementations;

use App\Models\Order;
use App\Models\User;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Order Repository Implementation
 */
class OrderRepository implements OrderRepositoryInterface
{
    /**
     * Order model instance.
     */
    protected Order $model;

    /**
     * Constructor.
     */
    public function __construct(Order $model)
    {
        $this->model = $model;
    }

    /**
     * Get all orders.
     */
    public function getAll(): Collection
    {
        return $this->model->with(['user', 'orderItems.product'])->get();
    }

    /**
     * Get paginated orders.
     */
    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['user', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Find order by ID.
     */
    public function findById(int $id): ?Order
    {
        return $this->model->find($id);
    }

    /**
     * Find order by ID with items.
     */
    public function findByIdWithItems(int $id): ?Order
    {
        return $this->model->with(['orderItems.product', 'user'])->find($id);
    }

    /**
     * Create a new order.
     */
    public function create(array $data): Order
    {
        return $this->model->create($data);
    }

    /**
     * Update order by ID.
     */
    public function update(int $id, array $data): bool
    {
        $order = $this->findById($id);
        
        if (!$order) {
            return false;
        }

        return $order->update($data);
    }

    /**
     * Delete order by ID.
     */
    public function delete(int $id): bool
    {
        $order = $this->findById($id);
        
        if (!$order) {
            return false;
        }

        return $order->delete();
    }

    /**
     * Get orders by user.
     */
    public function getByUser(User $user): Collection
    {
        return $this->model->where('user_id', $user->id)
            ->with(['orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get orders by status.
     */
    public function getByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)
            ->with(['user', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get recent orders.
     */
    public function getRecent(int $limit = 10): Collection
    {
        return $this->model->with(['user', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Update order status.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $order = $this->findById($id);
        
        if (!$order) {
            return false;
        }

        return $order->update(['status' => $status]);
    }

    /**
     * Get all orders with relationships.
     */
    public function getAllWithRelations(array $relations = []): Collection
    {
        $defaultRelations = ['user', 'orderItems.product'];
        $relations = empty($relations) ? $defaultRelations : $relations;
        
        return $this->model->with($relations)->orderBy('created_at', 'desc')->get();
    }

    /**
     * Find order by ID with relationships.
     */
    public function findByIdWithRelations(int $id, array $relations = []): ?Order
    {
        $defaultRelations = ['user', 'orderItems.product'];
        $relations = empty($relations) ? $defaultRelations : $relations;
        
        return $this->model->with($relations)->find($id);
    }
} 