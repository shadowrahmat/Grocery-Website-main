<template>
  <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-border z-40 md:hidden safe-area-pb">
    <div class="flex items-center justify-around py-2 px-4">
      <MobileNavItem href="/" icon="home" label="Home" />
      <MobileNavItem href="/shop" icon="shop" label="Shop" />

      <!-- Cart (center, prominent) -->
      <button
        @click="cartStore.toggleDrawer()"
        class="relative flex flex-col items-center justify-center -mt-6"
      >
        <div class="w-14 h-14 gradient-primary rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30">
          <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          <span v-if="$page.props.cart_count > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-orange text-white text-xs rounded-full flex items-center justify-center font-bold">
            {{ $page.props.cart_count }}
          </span>
        </div>
        <span class="text-xs font-medium text-primary mt-1">Cart</span>
      </button>

      <MobileNavItem href="/wishlist" icon="heart" label="Wishlist" />
      <MobileNavItem href="/account" icon="user" label="Account" />
    </div>
  </nav>
  <!-- Spacer for bottom nav -->
  <div class="h-16 md:hidden"></div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useCartStore } from '@/Stores/cartStore';
import MobileNavItem from '@/Components/MobileNavItem.vue';

const cartStore = useCartStore();
</script>
