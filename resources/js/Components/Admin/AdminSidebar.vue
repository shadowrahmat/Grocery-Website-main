<template>
  <!-- Mobile overlay handled by parent -->

  <aside
    :style="{ width: effectiveWidth }"
    class="fixed lg:sticky lg:top-0 inset-y-0 left-0 z-50 h-screen flex flex-col bg-white border-r border-stone-200 transition-[width] duration-300 ease-in-out overflow-hidden shrink-0"
    :class="mobileOpen ? 'translate-x-0 shadow-2xl lg:shadow-none' : '-translate-x-full lg:translate-x-0'"
  >
    <!-- Logo area -->
    <div class="h-14 border-b border-stone-100 flex items-center justify-between px-3.5 shrink-0">
      <!-- Full logo (expanded) -->
      <img
        src="/logo/logo.svg"
        alt="GroceryStore"
        class="h-7 w-auto transition-all duration-200"
        :class="collapsed ? 'lg:opacity-0 lg:w-0 lg:pointer-events-none' : 'opacity-100'"
      />

      <!-- Mini icon (collapsed, desktop only) -->
      <div
        class="transition-all duration-200 shrink-0"
        :class="collapsed ? 'lg:opacity-100 lg:flex items-center' : 'lg:opacity-0 lg:hidden'"
      >
        <svg width="28" height="28" viewBox="0 0 54 54" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M21.8 15.2H47C49.1 15.2 50.5 17.4 49.9 19.5L47.6 32.6C47.1 34 45.9 34.8 44.6 34.8H23C21.3 34.8 20 33.3 20.2 31.5L21.8 15.2Z" fill="#FAB529"/>
          <path d="M46.3 36.5C45.7 38.6 43.9 40 41.9 40H21.2C19.3 40 17.5 39.1 16.2 37.6C14.9 36.1 14.3 34.1 14.5 32.1L16.2 14.4C16.4 12.6 15.1 10.9 13.4 10.5L8.2 9.5C7.3 9.3 6.7 8.4 6.9 7.4C7.1 6.5 7.9 5.9 8.8 6.1L14 7.1C17.4 7.7 19.8 11.1 19.5 14.8L17.8 32.4C17.7 33.4 17.9 34.4 18.6 35.1C19.3 36 20.2 36.5 21.2 36.5H46.3Z" fill="#26901B"/>
          <circle cx="18.5" cy="44.5" r="2.5" fill="#26901B"/>
          <circle cx="36.5" cy="44.5" r="2.5" fill="#26901B"/>
        </svg>
      </div>

      <!-- Close button (mobile) -->
      <button
        @click="$emit('close')"
        class="lg:hidden w-7 h-7 rounded-lg flex items-center justify-center text-stone-400 hover:bg-stone-100 hover:text-stone-600 transition-colors shrink-0"
        aria-label="Close menu"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto overflow-x-hidden py-4 px-2 space-y-0.5">

      <SidebarItem href="/admin" icon="dashboard" label="Dashboard" exact />

      <!-- Catalog section -->
      <div class="pt-5 pb-2 px-2 overflow-hidden">
        <span :class="collapsed ? 'lg:hidden' : ''"
          class="text-[10px] font-bold text-stone-400 uppercase tracking-widest block transition-all">Catalog</span>
        <div :class="collapsed ? 'lg:block' : 'hidden'" class="hidden w-5 h-px bg-stone-200 mx-auto mt-1"></div>
      </div>
      <SidebarItem href="/admin/products" icon="products" label="Products" />
      <SidebarItem href="/admin/categories" icon="categories" label="Categories" />
      <SidebarItem href="/admin/media" icon="media" label="Media" />

      <!-- Sales section -->
      <div class="pt-5 pb-2 px-2 overflow-hidden">
        <span :class="collapsed ? 'lg:hidden' : ''"
          class="text-[10px] font-bold text-stone-400 uppercase tracking-widest block transition-all">Sales</span>
        <div :class="collapsed ? 'lg:block' : 'hidden'" class="hidden w-5 h-px bg-stone-200 mx-auto mt-1"></div>
      </div>
      <SidebarItem href="/admin/orders" icon="orders" label="Orders" :badge="pendingOrders" />
      <SidebarItem href="/admin/payments" icon="payments" label="Payments" />

    </nav>

    <!-- User footer -->
    <div class="p-3 border-t border-stone-100 shrink-0">
      <div
        class="flex items-center gap-3 rounded-xl transition-all duration-200"
        :class="collapsed ? 'lg:justify-center lg:p-1.5' : 'p-2.5 bg-stone-50 border border-stone-200'"
      >
        <img
          :src="$page.props.auth.user?.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent($page.props.auth.user?.name || 'A')}&background=16a34a&color=fff&size=64`"
          class="w-8 h-8 rounded-full object-cover shrink-0"
          :alt="$page.props.auth.user?.name"
        />
        <div class="flex-1 min-w-0 overflow-hidden" :class="collapsed ? 'lg:hidden' : ''">
          <p class="text-xs font-semibold text-slate-800 truncate leading-tight">{{ $page.props.auth.user?.name }}</p>
          <p class="text-[10px] text-stone-400 leading-tight mt-0.5">Administrator</p>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { provide, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import SidebarItem from './SidebarItem.vue';

const props = defineProps({
  collapsed: Boolean,
  mobileOpen: Boolean,
  pendingOrders: { type: Number, default: 0 },
});
defineEmits(['close']);

const $page = usePage();

// Provide collapsed state to all SidebarItem children
provide('sidebarCollapsed', computed(() => props.collapsed));

const effectiveWidth = computed(() => {
  // On mobile always show full sidebar when open (handled by translate)
  // On desktop: 68px collapsed, 256px expanded
  return props.collapsed ? '68px' : '256px';
});
</script>
