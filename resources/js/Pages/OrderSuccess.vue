<template>
  <MainLayout>
    <Head title="Order Placed Successfully" />
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
      <!-- Success Animation -->
      <div class="w-24 h-24 rounded-full gradient-primary flex items-center justify-center mx-auto mb-6 shadow-lg shadow-primary/30 animate-bounce-once">
        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
      </div>

      <h1 class="text-3xl font-display font-bold text-charcoal mb-3">Order Placed Successfully! 🎉</h1>
      <p class="text-muted text-lg mb-2">Thank you for your order!</p>
      <p class="text-muted mb-8">Order number: <span class="font-bold text-primary">{{ order.order_number }}</span></p>

      <!-- Order Details -->
      <div class="card p-6 text-left mb-6">
        <h3 class="font-heading font-semibold text-charcoal mb-4">Order Details</h3>
        <div class="space-y-3">
          <div v-for="item in order.items" :key="item.id" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-mint flex items-center justify-center text-xl shrink-0">🛒</div>
            <div class="flex-1">
              <p class="text-sm font-medium text-charcoal">{{ item.product_name }}</p>
              <p class="text-xs text-muted">x{{ item.quantity }}</p>
            </div>
            <span class="font-semibold text-charcoal text-sm">৳{{ item.subtotal }}</span>
          </div>
        </div>
        <div class="border-t border-border mt-4 pt-4 flex justify-between font-bold text-charcoal">
          <span>Total</span>
          <span>৳{{ order.total }}</span>
        </div>
      </div>

      <!-- Status Info -->
      <div class="flex items-start gap-4 p-5 bg-mint rounded-2xl text-left mb-8">
        <svg class="w-6 h-6 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
          <p class="font-semibold text-primary text-sm">What happens next?</p>
          <p class="text-charcoal text-sm mt-1">Our team will confirm your order within 30 minutes. You'll receive an update on your order status shortly.</p>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <Link href="/shop" class="btn-primary px-8 py-3">Continue Shopping</Link>
        <Link v-if="$page.props.auth.user" href="/account/orders" class="btn-outline px-8 py-3">View My Orders</Link>
        <Link href="/track-order" class="btn-outline px-8 py-3">Track Order</Link>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

defineProps({ order: Object });
</script>
