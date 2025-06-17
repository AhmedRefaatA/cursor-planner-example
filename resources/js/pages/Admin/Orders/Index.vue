<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
// Badge component removed - using custom CSS
import { Head, Link } from '@inertiajs/vue3';
import { Eye, ShoppingCart, Calendar, DollarSign } from 'lucide-vue-next';

const props = defineProps({
    orders: Object
});

const breadcrumbs = [
    { title: 'Admin', href: '/admin' },
    { title: 'Orders', href: '/admin/orders' },
];

const getStatusBadgeVariant = (status) => {
    switch(status) {
        case 'pending': return 'secondary';
        case 'processing': return 'default';
        case 'shipped': return 'outline';
        case 'delivered': return 'default';
        case 'cancelled': return 'destructive';
        default: return 'secondary';
    }
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
};
</script>

<template>
    <Head title="Orders" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">Orders</h1>
                    <p class="text-muted-foreground">Manage customer orders and transactions</p>
                </div>
            </div>

            <!-- Orders List -->
            <div class="grid gap-4">
                <Card v-for="order in props.orders.data" :key="order.id" class="relative">
                    <CardHeader>
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <CardTitle class="text-lg">Order #{{ order.id }}</CardTitle>
                                <p class="text-sm text-muted-foreground">
                                    {{ order.user.name }} • {{ order.user.email }}
                                </p>
                            </div>
                            <span 
                                :class="order.status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' :
                                       order.status === 'processing' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' :
                                       order.status === 'shipped' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300' :
                                       order.status === 'delivered' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' :
                                       order.status === 'cancelled' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' :
                                       'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'"
                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                            >
                                {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
                            </span>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div class="grid gap-4 md:grid-cols-3">
                            <!-- Order Details -->
                            <div class="space-y-2">
                                <div class="flex items-center text-sm text-muted-foreground">
                                    <Calendar class="mr-2 h-4 w-4" />
                                    {{ formatDate(order.created_at) }}
                                </div>
                                <div class="flex items-center text-sm text-muted-foreground">
                                    <ShoppingCart class="mr-2 h-4 w-4" />
                                    {{ order.items.length }} items
                                </div>
                            </div>

                            <!-- Order Total -->
                            <div class="space-y-2">
                                <div class="flex items-center text-lg font-semibold">
                                    <DollarSign class="mr-2 h-4 w-4" />
                                    {{ formatCurrency(order.total) }}
                                </div>
                                <div class="text-sm text-muted-foreground">
                                    Total Amount
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center justify-end space-x-2">
                                <Button variant="outline" size="sm" asChild>
                                    <Link :href="route('admin.orders.show', order.id)">
                                        <Eye class="h-4 w-4 mr-2" />
                                        View Details
                                    </Link>
                                </Button>
                            </div>
                        </div>

                        <!-- Order Items Preview -->
                        <div class="mt-4 pt-4 border-t border-border">
                            <h4 class="text-sm font-medium mb-2">Items:</h4>
                            <div class="space-y-1">
                                <div v-for="item in order.items.slice(0, 3)" :key="item.id" class="flex justify-between text-sm">
                                    <span>{{ item.product.name }} × {{ item.quantity }}</span>
                                    <span class="text-muted-foreground">{{ formatCurrency(item.price * item.quantity) }}</span>
                                </div>
                                <div v-if="order.items.length > 3" class="text-sm text-muted-foreground">
                                    +{{ order.items.length - 3 }} more items
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Empty State -->
                <Card v-if="props.orders.data.length === 0">
                    <CardContent class="flex flex-col items-center justify-center py-12">
                        <ShoppingCart class="h-12 w-12 text-muted-foreground mb-4" />
                        <h3 class="text-lg font-semibold">No orders found</h3>
                        <p class="text-muted-foreground">Orders will appear here once customers start purchasing</p>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template> 