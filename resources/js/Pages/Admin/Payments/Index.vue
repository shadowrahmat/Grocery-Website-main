<template>
  <AdminLayout title="Payments">
    <Head title="Payment Management" />

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-5">
        <p class="text-sm text-slate-400 font-medium mb-1">Total Revenue</p>
        <p class="text-2xl font-bold text-slate-900">৳{{ Number(stats.total_revenue).toLocaleString() }}</p>
      </div>
      <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-5">
        <p class="text-sm text-slate-400 font-medium mb-1">Pending Amount</p>
        <p class="text-2xl font-bold text-amber-600">৳{{ Number(stats.pending_amount).toLocaleString() }}</p>
      </div>
      <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-5">
        <p class="text-sm text-slate-400 font-medium mb-1">Total Payments</p>
        <p class="text-2xl font-bold text-slate-900">{{ stats.total_payments }}</p>
      </div>
      <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-5">
        <p class="text-sm text-slate-400 font-medium mb-1">Success Rate</p>
        <p class="text-2xl font-bold text-emerald-600">{{ stats.success_rate }}%</p>
      </div>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
      <div>
        <h1 class="font-heading text-2xl font-bold text-slate-900">Payments</h1>
        <p class="text-sm text-slate-400 mt-0.5">Manage all payment transactions</p>
      </div>
      <div class="flex gap-2">
        <select v-model="statusFilter" @change="applyFilters"
          class="border border-stone-200 rounded-lg px-4 py-2.5 text-sm bg-white">
          <option value="">All Status</option>
          <option value="completed">Completed</option>
          <option value="pending">Pending</option>
          <option value="failed">Failed</option>
        </select>
        <select v-model="methodFilter" @change="applyFilters"
          class="border border-stone-200 rounded-lg px-4 py-2.5 text-sm bg-white">
          <option value="">All Methods</option>
          <option v-for="method in methods" :key="method" :value="method">{{ method }}</option>
        </select>
      </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase">Transaction ID</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase">Order</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase">Amount</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase">Method</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase">Status</th>
              <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr v-for="payment in payments.data" :key="payment.id" class="hover:bg-slate-50">
              <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-700">{{ payment.transaction_id }}</td>
              <td class="px-5 py-4">
                <Link :href="`/admin/orders/${payment.order_id}`" class="text-emerald-600 hover:underline">
                  #{{ payment.order?.order_number }}
                </Link>
              </td>
              <td class="px-5 py-4 font-bold text-slate-900">৳{{ Number(payment.amount).toLocaleString() }}</td>
              <td class="px-5 py-4">
                <span class="text-sm font-medium bg-slate-100 px-2.5 py-1 rounded-lg">{{ payment.payment_method }}</span>
              </td>
              <td class="px-5 py-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold" :class="statusBadge(payment.status)">
                  {{ payment.status }}
                </span>
              </td>
              <td class="px-5 py-4 text-slate-400 text-xs">{{ formatDate(payment.created_at) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="payments.last_page > 1" class="flex justify-center gap-1.5 p-4 border-t border-slate-100">
        <Link
          v-for="link in payments.links"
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
  payments: Object,
  stats: Object,
  methods: Array,
  filters: Object,
});

const statusFilter = ref(props.filters?.status || '');
const methodFilter = ref(props.filters?.method || '');

function applyFilters() {
  router.get('/admin/payments', { status: statusFilter.value, method: methodFilter.value }, { preserveState: true });
}

function statusBadge(status) {
  const map = {
    completed: 'bg-emerald-100 text-emerald-700',
    pending: 'bg-amber-100 text-amber-700',
    failed: 'bg-rose-100 text-rose-700',
  };
  return map[status] || 'bg-slate-100 text-slate-600';
}

function formatDate(date) {
  return new Date(date).toLocaleDateString('en-BD', { 
    month: 'short', day: 'numeric', year: 'numeric',
    hour: '2-digit', minute: '2-digit'
  });
}
</script>
