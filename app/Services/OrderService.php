<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Order Service
 * 
 * Handles order creation and processing logic
 */
class OrderService
{
    /**
     * Order repository instance.
     */
    protected OrderRepositoryInterface $orderRepository;

    /**
     * Product repository instance.
     */
    protected ProductRepositoryInterface $productRepository;

    /**
     * Cart service instance.
     */
    protected CartService $cartService;

    /**
     * Constructor.
     */
    public function __construct(
        OrderRepositoryInterface $orderRepository,
        ProductRepositoryInterface $productRepository,
        CartService $cartService
    ) {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
        $this->cartService = $cartService;
    }

    /**
     * Create order from cart.
     */
    public function createOrderFromCart(User $user): array
    {
        $cart = $this->cartService->getCart();
        
        if (empty($cart)) {
            return ['success' => false, 'message' => 'Cart is empty'];
        }

        // Validate cart before processing
        $cartErrors = $this->cartService->validateCart();
        if (!empty($cartErrors)) {
            return ['success' => false, 'message' => 'Cart validation failed', 'errors' => $cartErrors];
        }

        DB::beginTransaction();
        
        try {
            // Calculate total
            $total = $this->cartService->getCartTotal();
            
            // Create order
            $order = $this->orderRepository->create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => Order::STATUS_PENDING,
                'placed_at' => Carbon::now(),
            ]);

            // Create order items and update stock
            foreach ($cart as $productId => $item) {
                $product = $this->productRepository->findById($productId);
                
                if (!$product) {
                    throw new \Exception("Product not found: {$productId}");
                }

                // Check stock availability again
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                // Create order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price_at_time' => $product->price,
                ]);

                // Update product stock
                $this->productRepository->updateStock($productId, $product->stock - $item['quantity']);
            }

            // Clear cart
            $this->cartService->clearCart();

            DB::commit();

            return [
                'success' => true,
                'message' => 'Order created successfully',
                'order' => $order
            ];

        } catch (\Exception $e) {
            DB::rollback();
            
            return [
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get user orders.
     */
    public function getUserOrders(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return $this->orderRepository->getByUser($user);
    }

    /**
     * Get order details.
     */
    public function getOrderDetails(int $orderId): ?Order
    {
        return $this->orderRepository->findByIdWithItems($orderId);
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(int $orderId, string $status): bool
    {
        // Validate status
        if (!in_array($status, Order::getStatuses())) {
            return false;
        }

        return $this->orderRepository->updateStatus($orderId, $status);
    }

    /**
     * Cancel order.
     */
    public function cancelOrder(int $orderId): array
    {
        $order = $this->orderRepository->findByIdWithItems($orderId);
        
        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        if (!$order->canBeCancelled()) {
            return ['success' => false, 'message' => 'Order cannot be cancelled'];
        }

        DB::beginTransaction();
        
        try {
            // Restore product stock
            foreach ($order->orderItems as $orderItem) {
                $product = $this->productRepository->findById($orderItem->product_id);
                if ($product) {
                    $this->productRepository->updateStock(
                        $orderItem->product_id,
                        $product->stock + $orderItem->quantity
                    );
                }
            }

            // Update order status
            $this->orderRepository->updateStatus($orderId, Order::STATUS_CANCELLED);

            DB::commit();

            return ['success' => true, 'message' => 'Order cancelled successfully'];

        } catch (\Exception $e) {
            DB::rollback();
            
            return ['success' => false, 'message' => 'Failed to cancel order: ' . $e->getMessage()];
        }
    }

    /**
     * Get order statistics.
     */
    public function getOrderStatistics(): array
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', Order::STATUS_PENDING)->count();
        $completedOrders = Order::where('status', Order::STATUS_DELIVERED)->count();
        $totalRevenue = Order::whereIn('status', [
            Order::STATUS_PAID,
            Order::STATUS_SHIPPED,
            Order::STATUS_DELIVERED
        ])->sum('total');

        return [
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'completed_orders' => $completedOrders,
            'total_revenue' => $totalRevenue,
        ];
    }

    /**
     * Get recent orders for dashboard.
     */
    public function getRecentOrders(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $this->orderRepository->getRecent($limit);
    }
} 