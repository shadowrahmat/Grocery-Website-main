<template>
  <div class="min-h-screen flex flex-col">
    <AppNavbar />
    <main class="flex-1">
      <slot />
    </main>
    <AppFooter />
    <MobileBottomNav />
    <CartDrawer />
    <ToastNotifications />
  </div>
</template>

<script setup>
import AppNavbar from '@/Components/AppNavbar.vue';
import AppFooter from '@/Components/AppFooter.vue';
import MobileBottomNav from '@/Components/MobileBottomNav.vue';
import CartDrawer from '@/Components/CartDrawer.vue';
import ToastNotifications from '@/Components/ToastNotifications.vue';
</script>
