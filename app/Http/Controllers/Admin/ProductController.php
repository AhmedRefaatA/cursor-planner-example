<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin Product Controller
 * 
 * Handles CRUD operations for products in the admin panel
 */
class ProductController extends Controller
{
    /**
     * Product repository instance.
     */
    protected ProductRepositoryInterface $productRepository;

    /**
     * Category repository instance.
     */
    protected CategoryRepositoryInterface $categoryRepository;

    /**
     * Constructor.
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        CategoryRepositoryInterface $categoryRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Display a listing of the products.
     */
    public function index(): Response
    {
        $products = $this->productRepository->getAllWithCategory();
        
        return Inertia::render('Admin/Products/Index', [
            'products' => [
                'data' => $products,
                'links' => [],
                'meta' => []
            ]
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): Response
    {
        $categories = $this->categoryRepository->getAll();
        
        return Inertia::render('Admin/Products/Create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        try {
            $this->productRepository->create($request->validated());
            
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create product: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified product.
     */
    public function show(int $id): Response
    {
        $product = $this->productRepository->findById($id);
        
        if (!$product) {
            abort(404, 'Product not found');
        }
        
        return Inertia::render('Admin/Products/Show', [
            'product' => $product->load(['category', 'images']),
        ]);
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(int $id): Response
    {
        $product = $this->productRepository->findById($id);
        $categories = $this->categoryRepository->getAll();
        
        if (!$product) {
            abort(404, 'Product not found');
        }
        
        return Inertia::render('Admin/Products/Edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        try {
            $updated = $this->productRepository->update($id, $request->validated());
            
            if (!$updated) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Product not found.');
            }
            
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $deleted = $this->productRepository->delete($id);
            
            if (!$deleted) {
                return redirect()
                    ->back()
                    ->with('error', 'Product not found.');
            }
            
            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }
}
