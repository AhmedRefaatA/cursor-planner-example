<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
// Badge component removed - using custom CSS
import { Head, Link } from '@inertiajs/vue3';
import { Plus, Edit, Trash2, Package } from 'lucide-vue-next';

const props = defineProps({
    products: Object
});

const breadcrumbs = [
    { title: 'Admin', href: '/admin' },
    { title: 'Products', href: '/admin/products' },
];

const getStockBadgeVariant = (stock) => {
    if (stock === 0) return 'destructive';
    if (stock < 10) return 'secondary';
    return 'default';
};

const getStockBadgeText = (stock) => {
    if (stock === 0) return 'Out of Stock';
    if (stock < 10) return 'Low Stock';
    return 'In Stock';
};
</script>

<template>
    <Head title="Products" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Products</h1>
                    <p class="text-muted-foreground">Manage your product catalog</p>
                </div>
                <Button asChild>
                    <Link :href="route('admin.products.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        Add Product
                    </Link>
                </Button>
            </div>

            <!-- Products Grid -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="product in props.products.data" :key="product.id" class="relative">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <CardTitle class="text-lg">{{ product.name }}</CardTitle>
                                <p class="text-sm text-muted-foreground">{{ product.category.name }}</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span 
                                    :class="product.is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'"
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                                >
                                    {{ product.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <p class="text-sm text-muted-foreground line-clamp-2">
                                {{ product.description || 'No description available' }}
                            </p>
                            
                            <div class="flex items-center justify-between">
                                <div class="text-2xl font-bold">${{ product.price.toFixed(2) }}</div>
                                <span 
                                    :class="product.stock === 0 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' : 
                                           product.stock < 10 ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 
                                           'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'"
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                                >
                                    {{ getStockBadgeText(product.stock) }}
                                </span>
                            </div>

                            <div class="text-sm text-muted-foreground">
                                Stock: {{ product.stock }} units
                            </div>

                            <div class="flex items-center space-x-2 pt-2">
                                <Button variant="outline" size="sm" asChild>
                                    <Link :href="route('admin.products.edit', product.id)">
                                        <Edit class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button 
                                    variant="outline" 
                                    size="sm"
                                    @click="deleteProduct(product.id)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Empty State -->
                <Card v-if="props.products.data.length === 0" class="col-span-full">
                    <CardContent class="flex flex-col items-center justify-center py-12">
                        <Package class="h-12 w-12 text-muted-foreground mb-4" />
                        <h3 class="text-lg font-semibold">No products found</h3>
                        <p class="text-muted-foreground mb-4">Get started by creating your first product</p>
                        <Button asChild>
                            <Link :href="route('admin.products.create')">
                                <Plus class="mr-2 h-4 w-4" />
                                Add Product
                            </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>

<script>
import { router } from '@inertiajs/vue3';

export default {
    methods: {
        deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                router.delete(route('admin.products.destroy', id));
            }
        }
    }
}
</script> 