<template>
  <MainLayout>
    <Head title="My Account" />
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid lg:grid-cols-4 gap-6">
        <!-- Sidebar -->
        <AccountSidebar />

        <!-- Content -->
        <div class="lg:col-span-3 space-y-6">
          <!-- Welcome Card -->
          <div class="card p-6 gradient-hero text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 rounded-full bg-white/5 -translate-y-8 translate-x-8"></div>
            <div class="flex items-center gap-4 relative">
              <img :src="user.avatar_url" :alt="user.name" class="w-16 h-16 rounded-full border-2 border-white/30 shadow-md" />
              <div>
                <h2 class="text-2xl font-heading font-bold">Hello, {{ user.name.split(' ')[0] }}! 👋</h2>
                <p class="text-white/80 text-sm mt-0.5">Welcome to your account dashboard</p>
              </div>
            </div>
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-3 gap-4">
            <div class="card p-4 text-center">
              <div class="text-2xl font-bold text-charcoal font-heading">{{ totalOrders }}</div>
              <div class="text-xs text-muted mt-1">Total Orders</div>
            </div>
            <div class="card p-4 text-center">
              <div class="text-2xl font-bold text-primary font-heading">{{ completedOrders }}</div>
              <div class="text-xs text-muted mt-1">Completed</div>
            </div>
            <div class="card p-4 text-center">
              <div class="text-2xl font-bold text-orange font-heading">{{ totalOrders - completedOrders }}</div>
              <div class="text-xs text-muted mt-1">Pending</div>
            </div>
          </div>

          <!-- Recent Orders -->
          <div class="card">
            <div class="flex items-center justify-between p-5 border-b border-border">
              <h3 class="font-heading font-semibold text-charcoal">Recent Orders</h3>
              <Link href="/account/orders" class="text-sm text-primary hover:text-primary-dark transition-colors">View All</Link>
            </div>
            <div v-if="recentOrders.length === 0" class="p-8 text-center text-muted">No orders yet.</div>
            <div v-else class="divide-y divide-border">
              <div v-for="order in recentOrders" :key="order.id" class="flex items-center gap-4 p-4 hover:bg-light-bg transition-colors">
                <div class="w-10 h-10 rounded-xl gradient-primary flex items-center justify-center shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="flex-1">
                  <p class="font-medium text-charcoal text-sm">{{ order.order_number }}</p>
                  <p class="text-xs text-muted mt-0.5">{{ order.items?.length }} items · ৳{{ order.total }}</p>
                </div>
                <span class="text-xs font-medium px-2.5 py-1 rounded-full" :class="statusClass(order.status)">{{ order.status }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import AccountSidebar from '@/Components/AccountSidebar.vue';

defineProps({ user: Object, recentOrders: Array, totalOrders: Number, completedOrders: Number });

const statusClass = (s) => ({
  pending: 'bg-yellow-100 text-yellow-800',
  confirmed: 'bg-blue-100 text-blue-800',
  completed: 'bg-green-100 text-green-800',
  cancelled: 'bg-red-100 text-red-800',
}[s] || 'bg-gray-100 text-gray-700');
</script>
<style scoped>
.text-orange { color: var(--color-orange); }
</style>
