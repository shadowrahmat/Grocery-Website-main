<template>
  <AdminLayout title="Dashboard">
    <Head title="Dashboard — Admin" />

    <!-- Welcome Banner -->
    <div class="bg-white rounded-2xl border border-stone-200 px-5 sm:px-6 py-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="font-heading text-xl font-bold text-slate-900">{{ greeting }}, {{ firstName }} 👋</h1>
        <p class="text-sm text-stone-400 mt-0.5">{{ todayLabel }} — here's what's happening in your store.</p>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <Link href="/admin/orders?status=pending"
          class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 hover:bg-stone-100 text-sm font-medium text-slate-700 transition-colors">
          <span v-if="pendingOrders > 0" class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
          {{ pendingOrders }} Pending
        </Link>
        <Link href="/admin/products/create"
          class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors shadow-sm">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          New Product
        </Link>
      </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4 mb-6">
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

    <!-- Main Content Grid -->
    <div class="grid lg:grid-cols-3 gap-5 mb-5">

      <!-- Revenue Chart -->
      <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
          <div>
            <h3 class="font-semibold text-slate-900">Revenue Overview</h3>
            <p class="text-xs text-stone-400 mt-0.5">Monthly revenue for {{ currentYear }}</p>
          </div>
          <div class="flex items-center gap-3">
            <div class="flex items-center gap-1.5 text-xs text-stone-400">
              <span class="w-2.5 h-2.5 rounded-sm bg-emerald-500 inline-block"></span>
              Current month
            </div>
            <span class="text-sm font-bold text-slate-800 bg-emerald-50 px-2.5 py-1 rounded-full">
              ৳{{ totalYearRevenue.toLocaleString() }}
            </span>
          </div>
        </div>

        <!-- Bar Chart -->
        <div class="flex items-end gap-1.5 h-40 mb-2">
          <div v-for="(month, i) in chartData" :key="i" class="flex-1 flex flex-col items-center gap-1.5 group cursor-default">
            <div class="relative w-full">
              <!-- Tooltip -->
              <div v-if="month.total > 0"
                class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-xs px-2 py-1 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-all pointer-events-none z-10 shadow-lg">
                ৳{{ Number(month.total).toLocaleString() }}
              </div>
              <div
                class="w-full rounded-t-md transition-all duration-500"
                :style="{ height: month.height + 'px' }"
                :class="month.isCurrent
                  ? 'bg-emerald-500 shadow-sm shadow-emerald-300'
                  : 'bg-stone-100 group-hover:bg-stone-200'"
              ></div>
            </div>
            <span class="text-[10px] font-medium" :class="month.isCurrent ? 'text-emerald-600 font-bold' : 'text-stone-400'">
              {{ month.label }}
            </span>
          </div>
        </div>
      </div>

      <!-- Right Panel -->
      <div class="flex flex-col gap-4">

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5">
          <h3 class="font-semibold text-slate-900 mb-3">Quick Actions</h3>
          <div class="space-y-1.5">
            <Link v-for="action in quickActions" :key="action.href" :href="action.href"
              class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-stone-50 transition-colors group border border-transparent hover:border-stone-200">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0" :class="action.bg">
                <svg class="w-4 h-4" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" :d="action.icon"/>
                </svg>
              </div>
              <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900 flex-1">{{ action.label }}</span>
              <span v-if="action.badge" class="text-xs font-bold bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full shrink-0">{{ action.badge }}</span>
              <svg v-else class="w-3.5 h-3.5 text-stone-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </Link>
          </div>
        </div>

        <!-- Low Stock Alert -->
        <div v-if="lowStockProducts > 0" class="bg-rose-50 border border-rose-200 rounded-2xl p-5">
          <div class="flex items-center gap-2.5 mb-2">
            <div class="w-8 h-8 bg-rose-100 rounded-xl flex items-center justify-center shrink-0">
              <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
              </svg>
            </div>
            <h4 class="font-semibold text-rose-800 text-sm">Low Stock Alert</h4>
          </div>
          <p class="text-sm text-rose-700">
            <span class="font-bold">{{ lowStockProducts }}</span> product{{ lowStockProducts > 1 ? 's' : '' }} running low on stock (≤5 units).
          </p>
          <Link href="/admin/products" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-rose-700 hover:text-rose-900 transition-colors">
            Review products
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
          </Link>
        </div>

        <!-- Revenue Split -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5">
          <h3 class="font-semibold text-slate-900 mb-3">Order Status</h3>
          <div class="space-y-3">
            <div v-for="item in orderStatusSplit" :key="item.label" class="flex items-center gap-3">
              <span class="w-2 h-2 rounded-full shrink-0" :class="item.dot"></span>
              <span class="text-xs text-slate-600 flex-1">{{ item.label }}</span>
              <span class="text-xs font-semibold text-slate-700">{{ item.count }}</span>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
      <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-stone-100">
        <div>
          <h3 class="font-semibold text-slate-900">Recent Orders</h3>
          <p class="text-xs text-stone-400 mt-0.5">Latest 10 orders</p>
        </div>
        <Link href="/admin/orders"
          class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-600 hover:text-emerald-700 transition-colors">
          View all
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </Link>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-stone-100">
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 sm:px-6 py-3">Order</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 sm:px-6 py-3">Customer</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 sm:px-6 py-3">Total</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 sm:px-6 py-3">Status</th>
              <th class="text-left text-[10px] font-bold text-stone-400 uppercase tracking-widest px-5 sm:px-6 py-3 hidden sm:table-cell">Date</th>
              <th class="px-5 sm:px-6 py-3 w-8"></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-50">
            <tr v-for="order in recentOrders" :key="order.id"
              class="hover:bg-stone-50/70 transition-colors group">
              <td class="px-5 sm:px-6 py-3.5">
                <span class="text-xs font-mono font-bold text-slate-700">{{ order.order_number }}</span>
              </td>
              <td class="px-5 sm:px-6 py-3.5 text-sm font-medium text-slate-800">{{ order.customer_name }}</td>
              <td class="px-5 sm:px-6 py-3.5 text-sm font-bold text-slate-900">৳{{ Number(order.total).toLocaleString() }}</td>
              <td class="px-5 sm:px-6 py-3.5">
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold" :class="statusClass(order.status)">
                  {{ order.status_label || order.status }}
                </span>
              </td>
              <td class="px-5 sm:px-6 py-3.5 text-xs text-stone-400 hidden sm:table-cell">{{ formatDate(order.created_at) }}</td>
              <td class="px-5 sm:px-6 py-3.5">
                <Link :href="`/admin/orders/${order.id}`"
                  class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 opacity-0 group-hover:opacity-100 transition-opacity">
                  View
                </Link>
              </td>
            </tr>
            <tr v-if="!recentOrders?.length">
              <td colspan="6" class="px-6 py-12 text-center text-sm text-stone-400">No orders yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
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

const page = usePage();
const currentYear = new Date().getFullYear();
const currentMonth = new Date().getMonth() + 1;
const hour = new Date().getHours();

const firstName = computed(() => (page.props.auth?.user?.name || 'Admin').split(' ')[0]);
const greeting = computed(() => hour < 12 ? 'Good morning' : hour < 17 ? 'Good afternoon' : 'Good evening');
const todayLabel = computed(() => new Date().toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' }));

const stats = computed(() => [
  { label: 'Revenue',    value: '৳' + Number(props.totalRevenue || 0).toLocaleString(), icon: 'revenue',   color: 'emerald', trend: 12 },
  { label: 'Orders',     value: props.totalOrders,                                       icon: 'orders',    color: 'indigo',  trend: 8  },
  { label: 'Pending',    value: props.pendingOrders,                                     icon: 'pending',   color: 'amber',   trend: null },
  { label: 'Delivered',  value: props.completedOrders,                                   icon: 'completed', color: 'sky',     trend: 15 },
  { label: 'Customers',  value: props.totalCustomers,                                    icon: 'customers', color: 'violet',  trend: 6  },
  { label: 'Products',   value: props.totalProducts,                                     icon: 'products',  color: 'rose',    trend: 3  },
]);

const quickActions = computed(() => [
  { href: '/admin/products/create', label: 'Add New Product', bg: 'bg-emerald-100', color: 'text-emerald-600', icon: 'M12 4v16m8-8H4' },
  { href: '/admin/orders?status=pending', label: 'Pending Orders', bg: 'bg-amber-100', color: 'text-amber-600', icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', badge: props.pendingOrders || null },
  { href: '/admin/categories', label: 'Manage Categories', bg: 'bg-sky-100', color: 'text-sky-600', icon: 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10' },
  { href: '/admin/media', label: 'Media Library', bg: 'bg-violet-100', color: 'text-violet-600', icon: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z' },
]);

const orderStatusSplit = computed(() => [
  { label: 'Pending',    count: props.pendingOrders || 0,    dot: 'bg-amber-400'   },
  { label: 'Delivered',  count: props.completedOrders || 0,  dot: 'bg-emerald-400' },
  { label: 'Cancelled',  count: 0,                           dot: 'bg-rose-400'    },
]);

const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

const totalYearRevenue = computed(() =>
  props.monthlySales?.reduce((sum, m) => sum + Number(m.total), 0) || 0
);

const chartData = computed(() => {
  const maxVal = Math.max(...(props.monthlySales?.map(m => Number(m.total)) || []), 1);
  return months.map((label, i) => {
    const found = props.monthlySales?.find(m => m.month === i + 1);
    return {
      label,
      total: found?.total || 0,
      height: found ? Math.max((Number(found.total) / maxVal) * 136, 4) : 4,
      isCurrent: i + 1 === currentMonth,
    };
  });
});

const statusClass = (status) => ({
  pending:    'bg-amber-100 text-amber-700',
  confirmed:  'bg-blue-100 text-blue-700',
  processing: 'bg-violet-100 text-violet-700',
  shipped:    'bg-indigo-100 text-indigo-700',
  delivered:  'bg-emerald-100 text-emerald-700',
  cancelled:  'bg-rose-100 text-rose-700',
}[status] || 'bg-stone-100 text-stone-600');

const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
</script>
