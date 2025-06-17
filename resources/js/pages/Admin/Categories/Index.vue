<template>
    <Head title="Categories" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Categories</h1>
                    <p class="text-muted-foreground">Organize your products into categories</p>
                </div>
                <Button asChild>
                    <Link :href="route('admin.categories.create')">
                        <Plus class="mr-2 h-4 w-4" />
                        Add Category
                    </Link>
                </Button>
            </div>

            <!-- Categories Grid -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <Card v-for="category in props.categories.data" :key="category.id" class="relative">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <CardTitle class="text-lg">{{ category.name }}</CardTitle>
                                <div class="flex items-center space-x-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                        {{ category.products_count || 0 }} products
                                    </span>
                                </div>
                            </div>
                            <Folder class="h-8 w-8 text-muted-foreground" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="space-y-4">
                            <p class="text-sm text-muted-foreground line-clamp-3">
                                {{ category.description || 'No description available' }}
                            </p>
                            
                            <div class="text-xs text-muted-foreground">
                                Created {{ new Date(category.created_at).toLocaleDateString() }}
                            </div>

                            <div class="flex items-center space-x-2 pt-2">
                                <Button variant="outline" size="sm" asChild>
                                    <Link :href="route('admin.categories.edit', category.id)">
                                        <Edit class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button 
                                    variant="outline" 
                                    size="sm"
                                    @click="deleteCategory(category.id)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Empty State -->
                <Card v-if="props.categories.data.length === 0" class="col-span-full">
                    <CardContent class="flex flex-col items-center justify-center py-12">
                        <Folder class="h-12 w-12 text-muted-foreground mb-4" />
                        <h3 class="text-lg font-semibold">No categories found</h3>
                        <p class="text-muted-foreground mb-4">Get started by creating your first category</p>
                        <Button asChild>
                            <Link :href="route('admin.categories.create')">
                                <Plus class="mr-2 h-4 w-4" />
                                Add Category
                            </Link>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
// Badge component removed - using custom CSS
import { Head, Link } from '@inertiajs/vue3';
import { Plus, Edit, Trash2, Folder } from 'lucide-vue-next';

const props = defineProps({
    categories: Object
});

const breadcrumbs = [
    { title: 'Admin', href: '/admin' },
    { title: 'Categories', href: '/admin/categories' },
];
</script>

<script>
import { router } from '@inertiajs/vue3';

export default {
    methods: {
        deleteCategory(id) {
            if (confirm('Are you sure you want to delete this category?')) {
                router.delete(route('admin.categories.destroy', id));
            }
        }
    }
}
</script> 