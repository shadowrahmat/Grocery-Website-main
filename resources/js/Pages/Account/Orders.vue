<template>
  <MainLayout title="My Orders">
    <div class="container mx-auto px-4 py-10">
      <div class="flex gap-8">
        <AccountSidebar class="hidden lg:block w-60 shrink-0" />

        <div class="flex-1 min-w-0">
          <h1 class="font-heading text-2xl font-bold text-charcoal mb-6">My Orders</h1>

          <div v-if="orders.data.length === 0" class="card p-12 text-center">
            <div class="w-16 h-16 bg-mint rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
              </svg>
            </div>
            <h3 class="font-heading text-xl font-semibold text-charcoal mb-2">No orders yet</h3>
            <p class="text-gray-500 mb-6">Start shopping to see your orders here.</p>
            <Link href="/shop" class="btn-primary inline-block">Browse Products</Link>
          </div>

          <div v-else class="space-y-4">
            <div
              v-for="order in orders.data"
              :key="order.id"
              class="card p-5 hover:shadow-card-hover transition-shadow"
            >
              <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div>
                  <p class="font-semibold text-charcoal">Order #{{ order.order_number }}</p>
                  <p class="text-sm text-gray-500">{{ formatDate(order.created_at) }}</p>
                </div>
                <span :class="statusClass(order.status)" class="px-3 py-1 rounded-full text-xs font-medium">
                  {{ order.status_label }}
                </span>
              </div>

              <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                <div class="text-gray-600">
                  <span>{{ order.items_count }} item(s)</span>
                  <span class="mx-2">·</span>
                  <span>Payment: {{ order.payment_method.toUpperCase() }}</span>
                </div>
                <div class="flex items-center gap-4">
                  <span class="font-bold text-primary">৳{{ order.total.toLocaleString() }}</span>
                  <Link :href="`/account/orders/${order.id}`" class="text-primary font-medium hover:underline">
                    View Details
                  </Link>
                </div>
              </div>
            </div>

            <!-- Pagination -->
            <div v-if="orders.last_page > 1" class="flex justify-center gap-2 pt-4">
              <Link
                v-for="link in orders.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 rounded-lg text-sm transition-colors',
                  link.active ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-mint',
                  !link.url ? 'opacity-40 pointer-events-none' : ''
                ]"
                v-html="link.label"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import AccountSidebar from '@/Components/AccountSidebar.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  orders: Object,
});

function formatDate(date) {
  return new Date(date).toLocaleDateString('en-BD', { year: 'numeric', month: 'long', day: 'numeric' });
}

function statusClass(status) {
  const map = {
    pending: 'bg-yellow-100 text-yellow-700',
    confirmed: 'bg-blue-100 text-blue-700',
    processing: 'bg-purple-100 text-purple-700',
    shipped: 'bg-indigo-100 text-indigo-700',
    delivered: 'bg-green-100 text-green-700',
    cancelled: 'bg-red-100 text-red-700',
  };
  return map[status] || 'bg-gray-100 text-gray-700';
}
</script>
