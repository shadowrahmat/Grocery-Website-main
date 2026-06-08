<template>
  <AdminLayout :title="`Order #${order.order_number}`">
    <Head :title="`Order #${order.order_number}`" />

    <!-- Back + Header -->
    <div class="flex items-center gap-3 mb-6">
      <Link href="/admin/orders"
        class="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center hover:bg-slate-50 transition-colors shadow-sm">
        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </Link>
      <div class="flex-1">
        <div class="flex items-center gap-3">
          <h1 class="font-heading text-2xl font-bold text-slate-900">Order #{{ order.order_number }}</h1>
          <span :class="statusClass(order.status)" class="px-3 py-1 rounded-full text-xs font-semibold">
            {{ order.status_label }}
          </span>
        </div>
        <p class="text-sm text-slate-400 mt-0.5">Placed on {{ formatDate(order.created_at) }}</p>
      </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-5">
      <!-- Left: Items + Delivery -->
      <div class="lg:col-span-2 space-y-5">

        <!-- Order Items -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
          <h2 class="font-semibold text-slate-900 mb-4 text-base">Order Items</h2>
          <div class="divide-y divide-slate-50">
            <div v-for="item in order.items" :key="item.id" class="py-4 flex items-center gap-4">
              <img :src="item.product_image_url || '/images/placeholder.jpg'" :alt="item.product_name"
                class="w-14 h-14 object-cover rounded-xl border border-slate-100 shrink-0" />
              <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 text-sm truncate">{{ item.product_name }}</p>
                <p class="text-xs text-slate-400 mt-0.5">Qty: {{ item.quantity }} × ৳{{ item.price }}</p>
              </div>
              <div class="text-right shrink-0">
                <p class="font-bold text-slate-900 text-sm">৳{{ item.subtotal.toLocaleString() }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Delivery Info -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
          <h2 class="font-semibold text-slate-900 mb-4 text-base">Delivery Information</h2>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="bg-slate-50 rounded-xl p-3">
              <p class="text-xs font-medium text-slate-400 mb-1">Customer</p>
              <p class="font-semibold text-slate-800 text-sm">{{ order.customer_name }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3">
              <p class="text-xs font-medium text-slate-400 mb-1">Phone</p>
              <p class="font-semibold text-slate-800 text-sm">{{ order.phone }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-3 sm:col-span-2">
              <p class="text-xs font-medium text-slate-400 mb-1">Delivery Address</p>
              <p class="text-slate-800 text-sm">{{ order.shipping_address }}, {{ order.city }}, {{ order.state }}</p>
            </div>
            <div v-if="order.notes" class="bg-amber-50 border border-amber-100 rounded-xl p-3 sm:col-span-2">
              <p class="text-xs font-medium text-amber-500 mb-1">Customer Note</p>
              <p class="text-amber-800 text-sm italic">{{ order.notes }}</p>
            </div>
          </div>
        </div>

      </div>

      <!-- Right: Actions + Payment + Summary -->
      <div class="space-y-5">

        <!-- Update Status -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
          <h2 class="font-semibold text-slate-900 mb-4 text-base">Update Status</h2>
          <form @submit.prevent="updateStatus">
            <select v-model="statusForm.status"
              class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 mb-3 bg-slate-50">
              <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
            </select>
            <button type="submit"
              class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors disabled:opacity-60"
              :disabled="statusForm.processing">
              {{ statusForm.processing ? 'Updating...' : 'Update Status' }}
            </button>
          </form>
        </div>

        <!-- Payment -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
          <h2 class="font-semibold text-slate-900 mb-4 text-base">Payment</h2>
          <div class="space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-slate-50">
              <span class="text-sm text-slate-500">Method</span>
              <span class="text-sm font-semibold uppercase tracking-wide text-slate-800 bg-slate-100 px-2.5 py-0.5 rounded-lg">
                {{ order.payment_method }}
              </span>
            </div>
            <div class="flex items-center justify-between py-2">
              <span class="text-sm text-slate-500">Status</span>
              <span class="text-sm font-semibold capitalize px-2.5 py-0.5 rounded-full"
                :class="order.payment_status === 'paid'
                  ? 'bg-emerald-100 text-emerald-700'
                  : 'bg-amber-100 text-amber-700'">
                {{ order.payment_status }}
              </span>
            </div>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-4 sm:p-5">
          <h2 class="font-semibold text-slate-900 mb-4 text-base">Summary</h2>
          <div class="space-y-2.5 text-sm">
            <div class="flex justify-between text-slate-600">
              <span>Subtotal</span>
              <span>৳{{ order.subtotal.toLocaleString() }}</span>
            </div>
            <div v-if="order.discount > 0" class="flex justify-between text-emerald-600 font-medium">
              <span>Discount</span>
              <span>−৳{{ order.discount.toLocaleString() }}</span>
            </div>
            <div class="flex justify-between text-slate-600">
              <span>Delivery</span>
              <span>{{ order.delivery_charge === 0 ? 'FREE' : '৳' + order.delivery_charge }}</span>
            </div>
            <div class="flex justify-between font-bold text-base pt-3 mt-1 border-t border-slate-100">
              <span class="text-slate-900">Total</span>
              <span class="text-emerald-600">৳{{ order.total.toLocaleString() }}</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  order: Object,
  statuses: Object,
});

const statusForm = useForm({ status: props.order.status });

function updateStatus() {
  statusForm.patch(`/admin/orders/${props.order.id}/status`);
}

function formatDate(date) {
  return new Date(date).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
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
