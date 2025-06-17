<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin Order Controller
 * 
 * Handles CRUD operations for orders in the admin panel
 */
class OrderController extends Controller
{
    /**
     * Order repository instance.
     */
    protected OrderRepositoryInterface $orderRepository;

    /**
     * Constructor.
     */
    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Display a listing of the orders.
     */
    public function index(): Response
    {
        $orders = $this->orderRepository->getAllWithRelations(['user', 'orderItems.product']);
        
        return Inertia::render('Admin/Orders/Index', [
            'orders' => [
                'data' => $orders,
                'links' => [],
                'meta' => []
            ]
        ]);
    }

    /**
     * Display the specified order.
     */
    public function show(int $id): Response
    {
        $order = $this->orderRepository->findByIdWithRelations($id, ['user', 'orderItems.product']);
        
        if (!$order) {
            abort(404, 'Order not found');
        }
        
        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Update the order status.
     */
    public function updateStatus(int $id, string $status): RedirectResponse
    {
        try {
            $updated = $this->orderRepository->updateStatus($id, $status);
            
            if (!$updated) {
                return redirect()
                    ->back()
                    ->with('error', 'Order not found.');
            }
            
            return redirect()
                ->route('admin.orders.index')
                ->with('success', 'Order status updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }
}
