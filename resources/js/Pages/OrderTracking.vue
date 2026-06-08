<template>
  <MainLayout>
    <Head title="Track Your Order" />
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="text-center mb-10">
        <span class="inline-block text-sm font-semibold text-primary bg-mint px-4 py-1.5 rounded-full mb-3">Order Tracking</span>
        <h1 class="text-4xl font-display font-bold text-charcoal mb-3">Track Your Order</h1>
        <p class="text-muted text-lg">Enter your order number to see the latest status.</p>
      </div>

      <!-- Search -->
      <form @submit.prevent="trackOrder" class="flex gap-3 mb-10">
        <input v-model="orderNumber" type="text" placeholder="Enter order number (e.g. ORD-XXXXXX)"
          class="flex-1 px-4 py-3.5 rounded-2xl border border-border bg-white text-sm focus:outline-none focus:ring-2 transition-all"
          style="--tw-ring-color: rgba(46,157,99,0.2);" />
        <button type="submit" class="btn-primary px-6 py-3.5">Track</button>
      </form>

      <!-- Order Found -->
      <div v-if="order" class="card p-8">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="font-heading font-semibold text-charcoal text-xl">{{ order.order_number }}</h3>
            <p class="text-muted text-sm mt-1">Placed: {{ formatDate(order.created_at) }}</p>
          </div>
          <span class="px-3 py-1.5 rounded-full text-sm font-semibold" :class="statusClass(order.status)">
            {{ order.status_label || order.status }}
          </span>
        </div>

        <!-- Progress -->
        <div class="relative mb-8">
          <div class="flex justify-between items-center relative">
            <div class="absolute top-4 left-0 right-0 h-1 bg-border z-0"></div>
            <div
              class="absolute top-4 left-0 h-1 bg-primary z-0 transition-all duration-500"
              :style="{ width: progressWidth + '%' }"
            ></div>
            <div v-for="(step, i) in steps" :key="i" class="relative z-10 flex flex-col items-center gap-2">
              <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center transition-all duration-300"
                :class="step.done ? 'bg-primary border-primary text-white' : step.current ? 'bg-white border-primary text-primary' : 'bg-white border-border text-muted'"
              >
                <svg v-if="step.done" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span v-else class="text-xs font-bold">{{ i + 1 }}</span>
              </div>
              <span class="text-xs font-medium text-center max-w-16" :class="step.done || step.current ? 'text-primary' : 'text-muted'">{{ step.label }}</span>
            </div>
          </div>
        </div>

        <!-- Items -->
        <div class="border-t border-border pt-4">
          <h4 class="font-semibold text-charcoal mb-3 text-sm">Order Items</h4>
          <div class="space-y-2">
            <div v-for="item in order.items" :key="item.id" class="flex justify-between text-sm">
              <span class="text-charcoal">{{ item.product_name }} <span class="text-muted">x{{ item.quantity }}</span></span>
              <span class="font-medium text-charcoal">৳{{ item.subtotal }}</span>
            </div>
          </div>
          <div class="border-t border-border mt-3 pt-3 flex justify-between font-bold text-charcoal">
            <span>Total</span>
            <span>৳{{ order.total }}</span>
          </div>
        </div>
      </div>

      <!-- Not found -->
      <div v-else-if="searched" class="text-center py-12 card p-8">
        <div class="w-16 h-16 rounded-full bg-red-50 mx-auto flex items-center justify-center mb-4">
          <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </div>
        <h3 class="font-semibold text-charcoal mb-2">Order not found</h3>
        <p class="text-muted text-sm">Please check the order number and try again.</p>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const props = defineProps({ order: Object });
const orderNumber = ref('');
const searched = ref(!!props.order);

const trackOrder = () => {
  searched.value = true;
  router.get('/track-order', { order_number: orderNumber.value }, { preserveScroll: true });
};

const statusOrder = ['pending', 'confirmed', 'processing', 'out_for_delivery', 'completed'];

const steps = computed(() => {
  if (!props.order) return [];
  const currentIndex = statusOrder.indexOf(props.order.status);
  return [
    { label: 'Pending', done: currentIndex > 0, current: currentIndex === 0 },
    { label: 'Confirmed', done: currentIndex > 1, current: currentIndex === 1 },
    { label: 'Processing', done: currentIndex > 2, current: currentIndex === 2 },
    { label: 'Out for Delivery', done: currentIndex > 3, current: currentIndex === 3 },
    { label: 'Completed', done: currentIndex >= 4, current: false },
  ];
});

const progressWidth = computed(() => {
  if (!props.order) return 0;
  const idx = statusOrder.indexOf(props.order.status);
  return Math.max(0, (idx / (statusOrder.length - 1)) * 100);
});

const statusClass = (s) => ({
  pending: 'bg-yellow-100 text-yellow-800',
  confirmed: 'bg-blue-100 text-blue-800',
  processing: 'bg-purple-100 text-purple-800',
  out_for_delivery: 'bg-orange-100 text-orange-800',
  completed: 'bg-green-100 text-green-800',
  cancelled: 'bg-red-100 text-red-800',
}[s] || 'bg-gray-100 text-gray-800');

const formatDate = (d) => new Date(d).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
</script>
