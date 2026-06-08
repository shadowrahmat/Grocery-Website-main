<template>
  <AdminLayout title="Orders">
    <Head title="Orders" />

    <!-- Page Header -->
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-2xl font-bold text-slate-900">Orders</h1>
        <p class="text-sm text-slate-400 mt-0.5">Manage and track all customer orders</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3 w-full xl:w-auto">
        <div class="relative w-full sm:w-auto">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input
            v-model="search"
            type="search"
            placeholder="Search order #..."
            class="border border-stone-200 rounded-lg pl-9 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 w-full sm:w-64 bg-white"
            @keyup.enter="applyFilters"
          />
        </div>
        <select v-model="statusFilter" @change="applyFilters"
          class="border border-stone-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 bg-white w-full sm:w-auto">
          <option value="">All Statuses</option>
          <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
        </select>
      </div>
    </div>

    <!-- Status Filter Chips -->
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 mb-6">
      <button
        v-for="(label, key) in statuses"
        :key="key"
        @click="statusFilter = statusFilter === key ? '' : key; applyFilters()"
        class="bg-white rounded-lg border p-3 text-center cursor-pointer transition-all hover:shadow-md"
        :class="statusFilter === key
          ? 'border-emerald-500 ring-2 ring-emerald-500/20 shadow-sm'
          : 'border-slate-100 shadow-sm'"
      >
        <p class="text-xl font-bold text-slate-900">{{ statusCounts[key] || 0 }}</p>
        <p class="text-xs text-slate-500 mt-0.5 font-medium">{{ label }}</p>
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Order #</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Customer</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Items</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Total</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Payment</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Date</th>
              <th class="px-5 py-3.5"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr v-for="order in orders.data" :key="order.id"
              class="hover:bg-slate-50/60 transition-colors group border-l-2 border-transparent hover:border-emerald-400">
              <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-700">{{ order.order_number }}</td>
              <td class="px-5 py-4">
                <p class="font-semibold text-slate-800">{{ order.customer_name }}</p>
                <p class="text-xs text-slate-400">{{ order.phone }}</p>
              </td>
              <td class="px-5 py-4 text-slate-600">
                <span class="font-medium">{{ order.items_count }}</span>
                <span class="text-slate-400 text-xs ml-1">items</span>
              </td>
              <td class="px-5 py-4 font-bold text-slate-900">৳{{ order.total.toLocaleString() }}</td>
              <td class="px-5 py-4">
                <span class="text-xs uppercase font-semibold tracking-wide px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">
                  {{ order.payment_method }}
                </span>
              </td>
              <td class="px-5 py-4">
                <span :class="statusClass(order.status)" class="px-2.5 py-1 rounded-full text-xs font-semibold">
                  {{ order.status_label }}
                </span>
              </td>
              <td class="px-5 py-4 text-slate-400 text-xs">{{ formatDate(order.created_at) }}</td>
              <td class="px-5 py-4">
                <Link :href="`/admin/orders/${order.id}`"
                  class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 sm:opacity-0 sm:group-hover:opacity-100 transition-all">
                  View →
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="orders.data.length === 0" class="py-16 text-center">
        <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="text-slate-400 font-medium">No orders found</p>
      </div>

      <!-- Pagination -->
      <div v-if="orders.last_page > 1" class="flex justify-center gap-1.5 p-4 border-t border-slate-100">
        <Link
          v-for="link in orders.links"
          :key="link.label"
          :href="link.url || '#'"
          class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors"
          :class="[
            link.active ? 'bg-emerald-500 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200',
            !link.url ? 'opacity-40 pointer-events-none' : ''
          ]"
          v-html="link.label"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  orders: Object,
  filters: Object,
  statuses: Object,
  statusCounts: Object,
});

const search = ref(props.filters?.search || '');
const statusFilter = ref(props.filters?.status || '');

function applyFilters() {
  router.get('/admin/orders', { search: search.value, status: statusFilter.value }, { preserveState: true });
}

function formatDate(date) {
  return new Date(date).toLocaleDateString('en-BD', { month: 'short', day: 'numeric', year: 'numeric' });
}

function statusClass(status) {
  const map = {
    pending:   'bg-amber-100 text-amber-700',
    confirmed: 'bg-blue-100 text-blue-700',
    processing:'bg-violet-100 text-violet-700',
    shipped:   'bg-indigo-100 text-indigo-700',
    delivered: 'bg-emerald-100 text-emerald-700',
    cancelled: 'bg-rose-100 text-rose-700',
  };
  return map[status] || 'bg-slate-100 text-slate-600';
}
</script>
