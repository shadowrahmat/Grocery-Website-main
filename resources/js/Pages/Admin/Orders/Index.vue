<template>
  <AdminLayout title="Orders">
    <Head title="Orders" />

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-xl sm:text-2xl font-bold text-slate-900">Orders</h1>
        <p class="text-sm text-stone-400 mt-0.5">{{ orders.total ?? 0 }} total orders</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-2.5">
        <div class="relative">
          <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input v-model="search" type="search" placeholder="Search order #..."
            class="pl-10 pr-4 py-2.5 text-sm bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors w-full sm:w-56"
            @keyup.enter="applyFilters" />
        </div>
        <select v-model="statusFilter" @change="applyFilters"
          class="px-4 py-2.5 text-sm bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors">
          <option value="">All Statuses</option>
          <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
        </select>
      </div>
    </div>

    <!-- Status Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
      <button v-for="(label, key) in statuses" :key="key"
        @click="toggleStatus(key)"
        class="bg-white rounded-2xl border p-4 text-left cursor-pointer transition-all hover:shadow-sm group"
        :class="statusFilter === key
          ? 'border-emerald-500 ring-2 ring-emerald-500/15 shadow-sm'
          : 'border-stone-200 hover:border-stone-300'">
        <div class="flex items-center justify-between mb-1.5">
          <span class="w-2 h-2 rounded-full shrink-0" :class="statusDot(key)"></span>
          <span v-if="statusFilter === key"
            class="text-[9px] font-bold uppercase tracking-widest text-emerald-600">Active</span>
        </div>
        <p class="text-xl font-bold text-slate-900">{{ statusCounts[key] || 0 }}</p>
        <p class="text-xs text-stone-400 font-medium mt-0.5 truncate">{{ label }}</p>
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-stone-100">
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5">Order</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5">Customer</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5 hidden sm:table-cell">Items</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5">Total</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5 hidden md:table-cell">Payment</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5">Status</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 py-3.5 hidden lg:table-cell">Date</th>
              <th class="px-5 py-3.5 w-10"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-50">
            <tr v-for="order in orders.data" :key="order.id"
              class="hover:bg-stone-50/80 transition-colors group">
              <td class="px-5 py-3.5">
                <span class="text-xs font-mono font-bold text-slate-700">{{ order.order_number }}</span>
              </td>
              <td class="px-5 py-3.5">
                <p class="font-semibold text-slate-800 text-sm">{{ order.customer_name }}</p>
                <p v-if="order.phone" class="text-xs text-stone-400 mt-0.5">{{ order.phone }}</p>
              </td>
              <td class="px-5 py-3.5 hidden sm:table-cell">
                <span class="text-sm text-slate-600">
                  <span class="font-semibold text-slate-800">{{ order.items_count }}</span>
                  <span class="text-stone-400 ml-1 text-xs">items</span>
                </span>
              </td>
              <td class="px-5 py-3.5">
                <span class="font-bold text-slate-900">৳{{ Number(order.total).toLocaleString() }}</span>
              </td>
              <td class="px-5 py-3.5 hidden md:table-cell">
                <span class="text-xs font-semibold uppercase tracking-wide bg-stone-100 text-slate-600 px-2.5 py-1 rounded-lg">
                  {{ order.payment_method }}
                </span>
              </td>
              <td class="px-5 py-3.5">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold" :class="statusClass(order.status)">
                  {{ order.status_label }}
                </span>
              </td>
              <td class="px-5 py-3.5 hidden lg:table-cell">
                <span class="text-xs text-stone-400">{{ formatDate(order.created_at) }}</span>
              </td>
              <td class="px-5 py-3.5">
                <Link :href="`/admin/orders/${order.id}`"
                  class="w-8 h-8 rounded-lg bg-stone-100 hover:bg-emerald-100 text-stone-400 hover:text-emerald-600 flex items-center justify-center transition-colors opacity-0 group-hover:opacity-100">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                  </svg>
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-if="orders.data?.length === 0" class="py-20 text-center">
        <div class="w-14 h-14 bg-stone-100 rounded-2xl mx-auto flex items-center justify-center mb-4">
          <svg class="w-7 h-7 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
        </div>
        <p class="font-semibold text-slate-700 mb-1">No orders found</p>
        <p class="text-sm text-stone-400">{{ statusFilter ? 'No orders with this status' : 'Orders will appear here when customers check out' }}</p>
      </div>

      <!-- Pagination -->
      <div v-if="orders.last_page > 1" class="flex items-center justify-between px-5 py-3.5 border-t border-stone-100">
        <p class="text-xs text-stone-400">
          Showing {{ orders.from }}–{{ orders.to }} of {{ orders.total }}
        </p>
        <div class="flex gap-1">
          <Link v-for="link in orders.links" :key="link.label"
            :href="link.url || '#'"
            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors"
            :class="[
              link.active ? 'bg-emerald-600 text-white' : 'bg-stone-100 text-slate-600 hover:bg-stone-200',
              !link.url ? 'opacity-40 pointer-events-none' : '',
            ]"
            v-html="link.label"
          />
        </div>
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

function toggleStatus(key) {
  statusFilter.value = statusFilter.value === key ? '' : key;
  applyFilters();
}

function formatDate(date) {
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function statusClass(status) {
  return {
    pending:    'bg-amber-100 text-amber-700',
    confirmed:  'bg-blue-100 text-blue-700',
    processing: 'bg-violet-100 text-violet-700',
    shipped:    'bg-indigo-100 text-indigo-700',
    delivered:  'bg-emerald-100 text-emerald-700',
    cancelled:  'bg-rose-100 text-rose-700',
  }[status] || 'bg-stone-100 text-stone-600';
}

function statusDot(status) {
  return {
    pending:    'bg-amber-400',
    confirmed:  'bg-blue-400',
    processing: 'bg-violet-400',
    shipped:    'bg-indigo-400',
    delivered:  'bg-emerald-400',
    cancelled:  'bg-rose-400',
  }[status] || 'bg-stone-400';
}
</script>
