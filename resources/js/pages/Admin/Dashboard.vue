<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Head } from '@inertiajs/vue3';
import { Package, Folder, ShoppingCart, Users, Clock, DollarSign } from 'lucide-vue-next';

const props = defineProps({
    stats: Object,
    recent_orders: Array
});

const breadcrumbs = [
    { title: 'Admin', href: '/admin' },
    { title: 'Dashboard', href: '/admin' },
];

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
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
</script>

<template>
    <Head title="Admin Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-4">
            <!-- Header -->
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Dashboard</h1>
                <p class="text-muted-foreground">Welcome to your e-commerce admin panel</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <!-- Total Products -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Products</CardTitle>
                        <Package class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.total_products }}</div>
                        <p class="text-xs text-muted-foreground">Active products in catalog</p>
                    </CardContent>
                </Card>

                <!-- Total Categories -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Categories</CardTitle>
                        <Folder class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.total_categories }}</div>
                        <p class="text-xs text-muted-foreground">Product categories</p>
                    </CardContent>
                </Card>

                <!-- Total Orders -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Total Orders</CardTitle>
                        <ShoppingCart class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.total_orders }}</div>
                        <p class="text-xs text-muted-foreground">All time orders</p>
                    </CardContent>
                </Card>

                <!-- Total Customers -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Customers</CardTitle>
                        <Users class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.total_customers }}</div>
                        <p class="text-xs text-muted-foreground">Registered customers</p>
                    </CardContent>
                </Card>

                <!-- Pending Orders -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Pending Orders</CardTitle>
                        <Clock class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ props.stats.pending_orders }}</div>
                        <p class="text-xs text-muted-foreground">Awaiting processing</p>
                    </CardContent>
                </Card>

                <!-- Total Revenue -->
                <Card>
                    <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
                        <CardTitle class="text-sm font-medium">Revenue</CardTitle>
                        <DollarSign class="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div class="text-2xl font-bold">{{ formatCurrency(props.stats.total_revenue) }}</div>
                        <p class="text-xs text-muted-foreground">Total earnings</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Recent Orders -->
            <Card>
                <CardHeader>
                    <CardTitle>Recent Orders</CardTitle>
                </CardHeader>
                <CardContent>
                    <div v-if="props.recent_orders.length > 0" class="space-y-4">
                        <div v-for="order in props.recent_orders" :key="order.id" 
                             class="flex items-center justify-between border-b border-border pb-4 last:border-b-0 last:pb-0">
                            <div class="space-y-1">
                                <p class="text-sm font-medium">Order #{{ order.id }}</p>
                                <p class="text-xs text-muted-foreground">
                                    {{ order.user.name }} • {{ formatDate(order.created_at) }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium">{{ formatCurrency(order.total) }}</p>
                                <p class="text-xs" 
                                   :class="order.status === 'pending' ? 'text-yellow-600 dark:text-yellow-400' :
                                          order.status === 'processing' ? 'text-blue-600 dark:text-blue-400' :
                                          order.status === 'delivered' ? 'text-green-600 dark:text-green-400' :
                                          'text-gray-600 dark:text-gray-400'">
                                    {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8">
                        <ShoppingCart class="h-12 w-12 text-muted-foreground mx-auto mb-4" />
                        <p class="text-muted-foreground">No orders yet</p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template> 