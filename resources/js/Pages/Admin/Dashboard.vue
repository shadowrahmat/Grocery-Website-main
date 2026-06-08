<template>
  <AdminLayout title="Dashboard">
    <Head title="Admin Dashboard" />

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 min-[420px]:grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4 mb-6">
      <StatCard
        v-for="stat in stats"
        :key="stat.label"
        :value="stat.value"
        :label="stat.label"
        :icon="stat.icon"
        :color="stat.color"
        :trend="stat.trend"
      />
    </div>

    <div class="grid lg:grid-cols-3 gap-5 mb-5">
      <!-- Revenue Chart -->
      <div class="lg:col-span-2 bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
          <div>
            <h3 class="font-heading font-semibold text-slate-900 text-base">Monthly Revenue</h3>
            <p class="text-xs text-slate-400 mt-0.5">{{ new Date().getFullYear() }} overview</p>
          </div>
          <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">
            ৳{{ totalYearRevenue.toLocaleString() }} total
          </span>
        </div>

        <!-- Bar chart -->
        <div class="flex items-end gap-1.5 h-44">
          <div
            v-for="(month, i) in chartData"
            :key="i"
            class="flex-1 flex flex-col items-center gap-1.5 group"
          >
            <div class="w-full relative">
              <div
                class="w-full rounded-t-lg transition-all duration-500 cursor-default relative"
                :style="{ height: month.height + 'px' }"
                :class="month.isCurrent ? 'bg-emerald-500' : 'bg-slate-100 group-hover:bg-slate-200'"
              >
                <!-- Tooltip -->
                <div v-if="month.total > 0" class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-xs px-2 py-1 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-10">
                  ৳{{ Number(month.total).toLocaleString() }}
                </div>
              </div>
            </div>
            <span class="text-xs text-slate-400 font-medium" :class="month.isCurrent ? 'text-emerald-600' : ''">
              {{ month.label }}
            </span>
          </div>
        </div>
      </div>

      <!-- Right column: Quick Actions + Low Stock -->
      <div class="flex flex-col gap-5">

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
          <h3 class="font-heading font-semibold text-slate-900 text-base mb-4">Quick Actions</h3>
          <div class="space-y-2">
            <Link href="/admin/products/create"
              class="flex items-center gap-3 p-3 rounded-lg hover:bg-stone-50 transition-colors group border border-transparent hover:border-stone-200">
              <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-4.5 h-4.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
              </div>
              <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Add New Product</span>
              <svg class="w-4 h-4 text-slate-300 ml-auto group-hover:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </Link>

            <Link href="/admin/orders?status=pending"
              class="flex items-center gap-3 p-3 rounded-lg hover:bg-stone-50 transition-colors group border border-transparent hover:border-stone-200">
              <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                <svg class="w-4.5 h-4.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                </svg>
              </div>
              <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Pending Orders</span>
              <span v-if="pendingOrders > 0" class="ml-auto text-xs font-bold bg-amber-500 text-white px-2 py-0.5 rounded-full">
                {{ pendingOrders }}
              </span>
            </Link>

            <Link href="/admin/categories"
              class="flex items-center gap-3 p-3 rounded-lg hover:bg-stone-50 transition-colors group border border-transparent hover:border-stone-200">
              <div class="w-9 h-9 rounded-xl bg-sky-50 flex items-center justify-center shrink-0">
                <svg class="w-4.5 h-4.5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
              </div>
              <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">Manage Categories</span>
              <svg class="w-4 h-4 text-slate-300 ml-auto group-hover:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </Link>
          </div>
        </div>

        <!-- Low Stock Alert -->
        <div v-if="lowStockProducts > 0" class="bg-rose-50 border border-rose-100 rounded-lg p-4 sm:p-5">
          <div class="flex items-center gap-2.5 mb-1">
            <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
              </svg>
            </div>
            <h4 class="font-semibold text-rose-800 text-sm">Low Stock Alert</h4>
          </div>
          <p class="text-sm text-rose-600 ml-10.5">
            <span class="font-bold">{{ lowStockProducts }}</span> product{{ lowStockProducts > 1 ? 's' : '' }} running low (≤5 units)
          </p>
          <Link href="/admin/products" class="mt-3 ml-10.5 inline-flex text-xs font-semibold text-rose-700 hover:text-rose-900 underline underline-offset-2">
            Review products →
          </Link>
        </div>

      </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden">
      <div class="flex items-center justify-between gap-3 px-4 sm:px-5 py-4 border-b border-stone-200">
        <div>
          <h3 class="font-heading font-semibold text-slate-900 text-base">Recent Orders</h3>
          <p class="text-xs text-slate-400 mt-0.5">Last 10 orders across all statuses</p>
        </div>
        <Link href="/admin/orders"
          class="text-sm text-emerald-600 hover:text-emerald-700 font-semibold flex items-center gap-1 transition-colors">
          View All
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </Link>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100">
              <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3">Order</th>
              <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3">Customer</th>
              <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3">Total</th>
              <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3">Status</th>
              <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-3">Date</th>
              <th class="px-6 py-3"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-50">
            <tr v-for="order in recentOrders" :key="order.id"
              class="hover:bg-slate-50/60 transition-colors group border-l-2 border-transparent hover:border-emerald-400">
              <td class="px-6 py-4">
                <span class="text-sm font-mono font-semibold text-slate-700">{{ order.order_number }}</span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-700 font-medium">{{ order.customer_name }}</td>
              <td class="px-6 py-4 text-sm font-bold text-slate-900">৳{{ Number(order.total).toLocaleString() }}</td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold" :class="statusClass(order.status)">
                  {{ order.status_label || order.status }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-400">{{ formatDate(order.created_at) }}</td>
              <td class="px-6 py-4">
                <Link :href="`/admin/orders/${order.id}`"
                  class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors sm:opacity-0 sm:group-hover:opacity-100">
                  View →
                </Link>
              </td>
            </tr>
            <tr v-if="!recentOrders?.length">
              <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">No orders yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import StatCard from '@/Components/Admin/StatCard.vue';

const props = defineProps({
  totalOrders: Number,
  pendingOrders: Number,
  completedOrders: Number,
  totalRevenue: Number,
  totalCustomers: Number,
  totalProducts: Number,
  lowStockProducts: Number,
  recentOrders: Array,
  monthlySales: Array,
  unreadMessages: Number,
  pendingInquiries: Number,
});

const stats = computed(() => [
  { label: 'Total Orders',   value: props.totalOrders,                              icon: 'orders',    color: 'indigo'  },
  { label: 'Pending',        value: props.pendingOrders,                            icon: 'pending',   color: 'amber'   },
  { label: 'Delivered',      value: props.completedOrders,                          icon: 'completed', color: 'emerald' },
  { label: 'Revenue',        value: '৳' + Number(props.totalRevenue).toLocaleString(), icon: 'revenue',   color: 'emerald' },
  { label: 'Customers',      value: props.totalCustomers,                           icon: 'customers', color: 'sky'     },
  { label: 'Products',       value: props.totalProducts,                            icon: 'products',  color: 'violet'  },
]);

const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const currentMonth = new Date().getMonth() + 1;

const totalYearRevenue = computed(() =>
  props.monthlySales?.reduce((sum, m) => sum + Number(m.total), 0) || 0
);

const chartData = computed(() => {
  const maxVal = Math.max(...(props.monthlySales?.map(m => m.total) || []), 1);
  return months.map((label, i) => {
    const found = props.monthlySales?.find(m => m.month === i + 1);
    return {
      label,
      total: found?.total || 0,
      height: found ? Math.max((found.total / maxVal) * 152, 4) : 4,
      isCurrent: i + 1 === currentMonth,
    };
  });
});

const statusClass = (status) => ({
  pending:          'bg-amber-100 text-amber-700',
  confirmed:        'bg-blue-100 text-blue-700',
  processing:       'bg-violet-100 text-violet-700',
  shipped:          'bg-indigo-100 text-indigo-700',
  delivered:        'bg-emerald-100 text-emerald-700',
  cancelled:        'bg-rose-100 text-rose-700',
}[status] || 'bg-slate-100 text-slate-600');

const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
</script>
