<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Admin Category Controller
 * 
 * Handles CRUD operations for categories in the admin panel
 */
class CategoryController extends Controller
{
    /**
     * Category repository instance.
     */
    protected CategoryRepositoryInterface $categoryRepository;

    /**
     * Constructor.
     */
    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Display a listing of the categories.
     */
    public function index(): Response
    {
        $categories = $this->categoryRepository->getWithProductsCount();
        
        return Inertia::render('Admin/Categories/Index', [
            'categories' => [
                'data' => $categories,
                'links' => [],
                'meta' => []
            ]
        ]);
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        try {
            $this->categoryRepository->create($request->validated());
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create category: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified category.
     */
    public function show(int $id): Response
    {
        $category = $this->categoryRepository->findById($id);
        
        if (!$category) {
            abort(404, 'Category not found');
        }
        
        return Inertia::render('Admin/Categories/Show', [
            'category' => $category->load('products'),
        ]);
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(int $id): Response
    {
        $category = $this->categoryRepository->findById($id);
        
        if (!$category) {
            abort(404, 'Category not found');
        }
        
        return Inertia::render('Admin/Categories/Edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update the specified category in storage.
     */
    public function update(UpdateCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            $updated = $this->categoryRepository->update($id, $request->validated());
            
            if (!$updated) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Category not found.');
            }
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update category: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $deleted = $this->categoryRepository->delete($id);
            
            if (!$deleted) {
                return redirect()
                    ->back()
                    ->with('error', 'Category not found.');
            }
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete category: ' . $e->getMessage());
        }
    }
}
