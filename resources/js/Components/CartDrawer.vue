<template>
  <!-- Backdrop -->
  <Transition name="fade">
    <div v-if="cartStore.drawerOpen" class="fixed inset-0 bg-black/40 z-50 backdrop-blur-sm" @click="cartStore.toggleDrawer()" />
  </Transition>

  <!-- Drawer -->
  <Transition name="slide-right">
    <div v-if="cartStore.drawerOpen" class="fixed right-0 top-0 bottom-0 w-full max-w-md bg-white z-50 flex flex-col shadow-2xl">
      <!-- Header -->
      <div class="flex items-center justify-between p-5 border-b border-border">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-lg gradient-primary flex items-center justify-center">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <h2 class="font-heading font-semibold text-charcoal text-lg">Your Cart</h2>
          <span class="px-2 py-0.5 bg-primary text-white text-xs font-bold rounded-full">{{ $page.props.cart_count }}</span>
        </div>
        <button @click="cartStore.toggleDrawer()" class="p-2 hover:bg-mint rounded-xl transition-colors">
          <svg class="w-5 h-5 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Empty State -->
      <div v-if="$page.props.cart_count === 0" class="flex-1 flex flex-col items-center justify-center gap-4 p-6">
        <div class="w-24 h-24 rounded-full bg-mint flex items-center justify-center">
          <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
        <p class="font-heading font-semibold text-charcoal text-lg">Your cart is empty</p>
        <p class="text-muted text-sm text-center">Add fresh groceries to your cart and start shopping!</p>
        <Link href="/shop" @click="cartStore.toggleDrawer()" class="btn-primary mt-2">
          Browse Products
        </Link>
      </div>

      <!-- Cart Content shown when navigating to cart page -->
      <div v-else class="flex-1 flex flex-col items-center justify-center gap-4 p-6">
        <p class="text-muted text-sm">{{ $page.props.cart_count }} item(s) in your cart</p>
        <Link href="/cart" @click="cartStore.toggleDrawer()" class="btn-primary w-full text-center">
          View Full Cart
        </Link>
        <Link href="/checkout" @click="cartStore.toggleDrawer()" class="btn-outline w-full text-center">
          Checkout Now
        </Link>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore';

const cartStore = useCartStore();
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
.slide-right-enter-active, .slide-right-leave-active { transition: transform 0.35s cubic-bezier(0.4,0,0.2,1); }
.slide-right-enter-from, .slide-right-leave-to { transform: translateX(100%); }
</style>
