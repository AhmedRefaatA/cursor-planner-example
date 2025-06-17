<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\Session;

/**
 * Cart Service
 * 
 * Handles cart operations using session storage
 */
class CartService
{
    /**
     * Product repository instance.
     */
    protected ProductRepositoryInterface $productRepository;

    /**
     * Cart session key.
     */
    protected string $cartSessionKey = 'shopping_cart';

    /**
     * Constructor.
     */
    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Add product to cart.
     */
    public function addToCart(int $productId, int $quantity = 1): bool
    {
        $product = $this->productRepository->findById($productId);
        
        if (!$product || !$product->is_active || $product->stock < $quantity) {
            return false;
        }

        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->images->first()?->image_path,
            ];
        }

        // Check if requested quantity exceeds stock
        if ($cart[$productId]['quantity'] > $product->stock) {
            $cart[$productId]['quantity'] = $product->stock;
        }

        Session::put($this->cartSessionKey, $cart);
        
        return true;
    }

    /**
     * Remove product from cart.
     */
    public function removeFromCart(int $productId): bool
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put($this->cartSessionKey, $cart);
            return true;
        }
        
        return false;
    }

    /**
     * Update product quantity in cart.
     */
    public function updateQuantity(int $productId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $this->removeFromCart($productId);
        }

        $product = $this->productRepository->findById($productId);
        
        if (!$product || $quantity > $product->stock) {
            return false;
        }

        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            Session::put($this->cartSessionKey, $cart);
            return true;
        }
        
        return false;
    }

    /**
     * Get cart contents.
     */
    public function getCart(): array
    {
        return Session::get($this->cartSessionKey, []);
    }

    /**
     * Get cart items count.
     */
    public function getCartItemsCount(): int
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    /**
     * Get cart total.
     */
    public function getCartTotal(): float
    {
        $cart = $this->getCart();
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return $total;
    }

    /**
     * Clear cart.
     */
    public function clearCart(): void
    {
        Session::forget($this->cartSessionKey);
    }

    /**
     * Get cart items with full product details.
     */
    public function getCartWithDetails(): array
    {
        $cart = $this->getCart();
        $cartItems = [];
        
        foreach ($cart as $item) {
            $product = $this->productRepository->findById($item['product_id']);
            
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ];
            }
        }
        
        return $cartItems;
    }

    /**
     * Validate cart items against current stock.
     */
    public function validateCart(): array
    {
        $cart = $this->getCart();
        $errors = [];
        
        foreach ($cart as $productId => $item) {
            $product = $this->productRepository->findById($productId);
            
            if (!$product) {
                $errors[] = "Product '{$item['name']}' is no longer available";
                $this->removeFromCart($productId);
                continue;
            }
            
            if (!$product->is_active) {
                $errors[] = "Product '{$product->name}' is no longer active";
                $this->removeFromCart($productId);
                continue;
            }
            
            if ($item['quantity'] > $product->stock) {
                $errors[] = "Only {$product->stock} units of '{$product->name}' are available";
                $this->updateQuantity($productId, $product->stock);
            }
        }
        
        return $errors;
    }
} 