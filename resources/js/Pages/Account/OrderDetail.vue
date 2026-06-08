<template>
  <MainLayout :title="`Order #${order.order_number}`">
    <div class="container mx-auto px-4 py-10">
      <div class="flex gap-8">
        <AccountSidebar class="hidden lg:block w-60 shrink-0" />

        <div class="flex-1 min-w-0">
          <div class="flex items-center gap-3 mb-6">
            <Link href="/account/orders" class="text-gray-500 hover:text-primary transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
            </Link>
            <h1 class="font-heading text-2xl font-bold text-charcoal">Order #{{ order.order_number }}</h1>
            <span :class="statusClass(order.status)" class="px-3 py-1 rounded-full text-xs font-medium">
              {{ order.status_label }}
            </span>
          </div>

          <!-- Order Progress -->
          <div class="card p-6 mb-6">
            <div class="flex items-center justify-between relative">
              <div class="absolute top-4 left-0 right-0 h-0.5 bg-gray-200 z-0"></div>
              <div
                class="absolute top-4 left-0 h-0.5 bg-primary z-0 transition-all"
                :style="{ width: progressWidth }"
              ></div>
              <div
                v-for="step in steps"
                :key="step.key"
                class="flex flex-col items-center z-10"
              >
                <div :class="[
                  'w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all',
                  isStepDone(step.key) ? 'bg-primary text-white' : 'bg-gray-200 text-gray-400'
                ]">
                  <svg v-if="isStepDone(step.key)" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                  <span v-else>{{ step.num }}</span>
                </div>
                <span class="text-xs mt-2 text-gray-500 text-center hidden sm:block">{{ step.label }}</span>
              </div>
            </div>
          </div>

          <div class="grid md:grid-cols-2 gap-6 mb-6">
            <!-- Delivery Info -->
            <div class="card p-5">
              <h2 class="font-semibold text-charcoal mb-3">Delivery Address</h2>
              <p class="text-gray-700 font-medium">{{ order.customer_name }}</p>
              <p class="text-gray-600 text-sm">{{ order.phone }}</p>
              <p class="text-gray-600 text-sm mt-1">{{ order.shipping_address }}</p>
              <p class="text-gray-600 text-sm">{{ order.city }}, {{ order.state }}</p>
            </div>

            <!-- Payment Info -->
            <div class="card p-5">
              <h2 class="font-semibold text-charcoal mb-3">Payment Info</h2>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-500">Method</span>
                  <span class="font-medium">{{ order.payment_method.toUpperCase() }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500">Status</span>
                  <span :class="order.payment_status === 'paid' ? 'text-green-600 font-medium' : 'text-yellow-600 font-medium'">
                    {{ order.payment_status.charAt(0).toUpperCase() + order.payment_status.slice(1) }}
                  </span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-500">Date</span>
                  <span>{{ formatDate(order.created_at) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Items -->
          <div class="card p-5 mb-6">
            <h2 class="font-semibold text-charcoal mb-4">Order Items</h2>
            <div class="divide-y divide-gray-100">
              <div v-for="item in order.items" :key="item.id" class="py-4 flex items-center gap-4">
                <img
                  :src="item.product_image || '/images/placeholder.jpg'"
                  :alt="item.product_name"
                  class="w-16 h-16 object-cover rounded-xl"
                />
                <div class="flex-1 min-w-0">
                  <p class="font-medium text-charcoal truncate">{{ item.product_name }}</p>
                  <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                </div>
                <div class="text-right">
                  <p class="font-semibold text-charcoal">৳{{ item.subtotal.toLocaleString() }}</p>
                  <p class="text-xs text-gray-400">৳{{ item.price }} each</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Order Summary -->
          <div class="card p-5">
            <h2 class="font-semibold text-charcoal mb-4">Order Summary</h2>
            <div class="space-y-2 text-sm">
              <div class="flex justify-between">
                <span class="text-gray-500">Subtotal</span>
                <span>৳{{ order.subtotal.toLocaleString() }}</span>
              </div>
              <div v-if="order.discount > 0" class="flex justify-between text-green-600">
                <span>Discount ({{ order.coupon_code }})</span>
                <span>-৳{{ order.discount.toLocaleString() }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Delivery Charge</span>
                <span :class="order.delivery_charge === 0 ? 'text-green-600' : ''">
                  {{ order.delivery_charge === 0 ? 'FREE' : '৳' + order.delivery_charge }}
                </span>
              </div>
              <div class="flex justify-between font-bold text-base pt-2 border-t border-gray-100">
                <span class="text-charcoal">Total</span>
                <span class="text-primary">৳{{ order.total.toLocaleString() }}</span>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { computed } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import AccountSidebar from '@/Components/AccountSidebar.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  order: Object,
});

const steps = [
  { key: 'pending', label: 'Placed', num: 1 },
  { key: 'confirmed', label: 'Confirmed', num: 2 },
  { key: 'processing', label: 'Processing', num: 3 },
  { key: 'shipped', label: 'Shipped', num: 4 },
  { key: 'delivered', label: 'Delivered', num: 5 },
];

const stepOrder = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];

const currentStepIndex = computed(() => {
  const idx = stepOrder.indexOf(props.order.status);
  return idx === -1 ? 0 : idx;
});

const progressWidth = computed(() => {
  if (props.order.status === 'cancelled') return '0%';
  const pct = (currentStepIndex.value / (steps.length - 1)) * 100;
  return `${pct}%`;
});

function isStepDone(key) {
  if (props.order.status === 'cancelled') return false;
  return stepOrder.indexOf(key) <= currentStepIndex.value;
}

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
