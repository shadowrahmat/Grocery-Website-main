<template>
  <MainLayout>
    <Head title="Shopping Cart" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-3xl font-display font-bold text-charcoal mb-8">Shopping Cart</h1>

      <div v-if="cartItems.length === 0" class="text-center py-24">
        <div class="w-28 h-28 rounded-full bg-mint mx-auto flex items-center justify-center mb-6">
          <svg class="w-14 h-14 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
        <h2 class="font-heading font-semibold text-charcoal text-2xl mb-3">Your cart is empty</h2>
        <p class="text-muted mb-6">Browse our fresh groceries and add items to your cart.</p>
        <Link href="/shop" class="btn-primary text-lg px-8 py-4">Browse Products</Link>
      </div>

      <div v-else class="grid lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
          <div v-for="item in cartItems" :key="item.id" class="card p-4 flex gap-4">
            <img
              :src="item.product?.featured_image_url || '/images/placeholder.jpg'"
              :alt="item.product?.name"
              class="w-20 h-20 rounded-xl object-cover bg-mint/30"
            />
            <div class="flex-1">
              <div class="flex items-start justify-between gap-2">
                <div>
                  <h3 class="font-semibold text-charcoal text-sm">{{ item.product?.name }}</h3>
                  <p class="text-xs text-muted mt-0.5">{{ item.product?.unit }}</p>
                </div>
                <Link :href="`/cart/${item.id}`" method="delete" as="button" class="text-muted hover:text-red-500 transition-colors p-1">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </Link>
              </div>
              <div class="flex items-center justify-between mt-3">
                <!-- Qty -->
                <div class="flex items-center gap-2 bg-light-bg rounded-xl p-1">
                  <button @click="updateQty(item, item.quantity - 1)" :disabled="item.quantity <= 1" class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-white transition-colors disabled:opacity-40">
                    <svg class="w-3 h-3 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                  </button>
                  <span class="w-8 text-center font-semibold text-charcoal text-sm">{{ item.quantity }}</span>
                  <button @click="updateQty(item, item.quantity + 1)" class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-white transition-colors">
                    <svg class="w-3 h-3 text-charcoal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                  </button>
                </div>
                <span class="font-bold text-charcoal">৳{{ (item.price * item.quantity).toFixed(2) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Summary -->
        <div class="space-y-4">
          <!-- Coupon -->
          <div class="card p-5">
            <h3 class="font-heading font-semibold text-charcoal mb-3">Coupon Code</h3>
            <div v-if="couponCode" class="flex items-center gap-2 p-3 bg-mint rounded-xl">
              <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
              <span class="text-sm font-medium text-primary flex-1">{{ couponCode }} applied!</span>
              <Link href="/cart/coupon" method="delete" as="button" class="text-muted hover:text-red-500 text-xs">Remove</Link>
            </div>
            <form v-else @submit.prevent="applyCoupon" class="flex gap-2">
              <input v-model="couponInput" type="text" placeholder="Enter coupon code" class="flex-1 px-3 py-2.5 rounded-xl border border-border text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 uppercase" />
              <button type="submit" class="btn-primary text-sm py-2.5 px-4">Apply</button>
            </form>
          </div>

          <!-- Order Summary -->
          <div class="card p-5">
            <h3 class="font-heading font-semibold text-charcoal mb-4">Order Summary</h3>
            <div class="space-y-3 text-sm">
              <div class="flex justify-between text-charcoal">
                <span class="text-muted">Subtotal</span>
                <span>৳{{ subtotal.toFixed(2) }}</span>
              </div>
              <div v-if="discount > 0" class="flex justify-between text-green-600">
                <span>Discount</span>
                <span>-৳{{ discount.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between text-charcoal">
                <span class="text-muted">Delivery</span>
                <span :class="deliveryCharge === 0 ? 'text-primary font-medium' : ''">
                  {{ deliveryCharge === 0 ? 'FREE' : '৳' + deliveryCharge }}
                </span>
              </div>
              <div v-if="deliveryCharge > 0" class="text-xs text-muted bg-mint p-2 rounded-lg">
                Add ৳{{ (500 - subtotal).toFixed(0) }} more for free delivery!
              </div>
              <div class="border-t border-border pt-3 flex justify-between font-bold text-charcoal text-base">
                <span>Total</span>
                <span>৳{{ total.toFixed(2) }}</span>
              </div>
            </div>
            <Link href="/checkout" class="btn-primary w-full mt-4 py-3 text-base justify-center">
              Proceed to Checkout
              <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </Link>
            <Link href="/shop" class="text-center block text-sm text-muted hover:text-primary mt-3 transition-colors">Continue Shopping</Link>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';

const props = defineProps({
  cartItems: Array,
  subtotal: Number,
  deliveryCharge: Number,
  discount: Number,
  total: Number,
  couponCode: String,
});

const couponInput = ref('');

const updateQty = (item, qty) => {
  if (qty < 1) return;
  router.patch(`/cart/${item.id}`, { quantity: qty }, { preserveScroll: true });
};

const applyCoupon = () => {
  if (!couponInput.value) return;
  router.post('/cart/coupon', { code: couponInput.value }, { preserveScroll: true });
};
</script>
